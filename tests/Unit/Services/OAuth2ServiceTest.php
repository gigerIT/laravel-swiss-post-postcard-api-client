<?php

namespace Gigerit\PostcardApi\Tests\Unit\Services;

use Gigerit\PostcardApi\Connectors\SwissPostConnector;
use Gigerit\PostcardApi\Exceptions\SwissPostApiException;
use Gigerit\PostcardApi\PostcardApi;
use Gigerit\PostcardApi\Requests\Postcards\ApprovePostcardRequest;
use Gigerit\PostcardApi\Requests\Postcards\GetPostcardStateRequest;
use Gigerit\PostcardApi\Services\OAuth2Service;
use Gigerit\PostcardApi\Tests\Fixtures\SampleResponses;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Saloon\Http\Auth\AccessTokenAuthenticator;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

beforeEach(function () {
    Cache::flush(); // Clear cache before each test
    $this->connector = new SwissPostConnector;
    $this->service = new OAuth2Service($this->connector);
    Http::preventStrayRequests(); // Prevent any real HTTP requests
});

describe('OAuth2Service', function () {
    describe('getAccessToken', function () {
        it('returns cached token when available', function () {
            Cache::put('swiss_post_postcard_api_oauth2_token', 'cached-token', now()->addHour());

            $token = $this->service->getAccessToken();

            expect($token)->toBe('cached-token');
        });

        it('fetches new token when cache is empty', function () {
            // Mock HTTP requests to the OAuth token endpoint
            Http::fake([
                'test.auth.example.com/token' => Http::response(SampleResponses::oauthTokenResponse(), 200),
            ]);

            $token = $this->service->getAccessToken();

            expect($token)->toBe('test-access-token-123');
            expect(Cache::has('swiss_post_postcard_api_oauth2_token'))->toBeTrue();
        });

        it('caches token with proper expiry', function () {
            // Mock HTTP requests to the OAuth token endpoint
            Http::fake([
                'test.auth.example.com/token' => Http::response(SampleResponses::oauthTokenResponse(), 200),
            ]);

            $token = $this->service->getAccessToken();

            expect($token)->toBe('test-access-token-123');

            // Token should be cached
            $cachedToken = Cache::get('swiss_post_postcard_api_oauth2_token');
            expect($cachedToken)->toBe('test-access-token-123');
        });

        it('stops using a token before it expires', function (int $expiresIn, int $stillValidAt) {
            $tokenResponse = ['access_token' => 'short-lived-token', 'token_type' => 'Bearer', 'expires_in' => $expiresIn];
            Http::fake(['test.auth.example.com/token' => Http::response($tokenResponse)]);

            OAuth2Service::getAccessToken();

            $this->travel($stillValidAt)->seconds();
            expect(Cache::has('swiss_post_postcard_api_oauth2_token'))->toBeTrue();

            $this->travelBack();
            $this->travel($expiresIn - 5)->seconds();
            expect(Cache::has('swiss_post_postcard_api_oauth2_token'))->toBeFalse();
        })->with([
            'documented 60 second token' => [60, 20],
            'token shorter than a minute' => [30, 10],
            'one hour token' => [3600, 3500],
        ]);

        it('assumes the documented lifetime when the response has none', function () {
            Http::fake(['test.auth.example.com/token' => Http::response(['access_token' => 'token'])]);

            OAuth2Service::getAccessToken();

            $this->travel(55)->seconds();
            expect(Cache::has('swiss_post_postcard_api_oauth2_token'))->toBeFalse();
        });

        it('throws exception on OAuth2 failure', function () {
            // Mock HTTP requests to return a failure response
            Http::fake([
                'test.auth.example.com/token' => Http::response([], 400),
            ]);

            expect(fn () => $this->service->getAccessToken())
                ->toThrow(SwissPostApiException::class, 'Failed to obtain OAuth2 token');
        });

        it('names missing credentials before any request', function (string $key) {
            Http::fake();
            config(["swiss-post-postcard-api-client.oauth.{$key}" => null]);

            expect(fn () => OAuth2Service::getAccessToken())
                ->toThrow(SwissPostApiException::class, 'OAuth2 configuration is incomplete. Please check your credentials.');
            Http::assertNothingSent();
        })->with(['client_id', 'client_secret', 'token_url']);

        it('uses a cached token without credentials', function () {
            config(['swiss-post-postcard-api-client.oauth' => []]);
            Cache::put('swiss_post_postcard_api_oauth2_token', 'cached-token', 60);

            expect(OAuth2Service::getAccessToken())->toBe('cached-token');
        });

        it('does not require a scope', function () {
            Http::fake(['test.auth.example.com/token' => Http::response(SampleResponses::oauthTokenResponse())]);
            config(['swiss-post-postcard-api-client.oauth.scope' => null]);

            expect(OAuth2Service::getAccessToken())->toBe('test-access-token-123');
        });

        it('handles invalid authenticator type', function () {
            // Mock HTTP requests to return invalid response (missing access_token)
            Http::fake([
                'test.auth.example.com/token' => Http::response(['invalid' => 'response'], 200),
            ]);

            expect(fn () => $this->service->getAccessToken())
                ->toThrow(SwissPostApiException::class);
        });
    });

    describe('getAuthenticator', function () {
        it('returns access token authenticator', function () {
            // Mock HTTP requests to the OAuth token endpoint
            Http::fake([
                'test.auth.example.com/token' => Http::response(SampleResponses::oauthTokenResponse(), 200),
            ]);

            $authenticator = $this->service->getAuthenticator();

            expect($authenticator)->toBeInstanceOf(AccessTokenAuthenticator::class)
                ->and($authenticator->getAccessToken())->toBe('test-access-token-123');
        });
    });

    describe('PostcardApi token', function () {
        it('is renewed on a long-lived instance after it expired', function () {
            Http::fakeSequence('test.auth.example.com/token')
                ->push(['access_token' => 'first', 'expires_in' => 60])
                ->push(['access_token' => 'second', 'expires_in' => 60]);
            $mockClient = new MockClient([
                GetPostcardStateRequest::class => MockResponse::make(SampleResponses::postcardStateResponse()),
                ApprovePostcardRequest::class => MockResponse::make(SampleResponses::successResponse()),
            ]);
            $api = app(PostcardApi::class);
            $api->connector()->withMockClient($mockClient);
            $postcards = $api->postcards();

            $postcards->getState('card');
            expect($mockClient->getLastPendingRequest()->headers()->get('Authorization'))->toBe('Bearer first');

            $this->travel(61)->seconds();

            $postcards->approve('card');
            expect($mockClient->getLastPendingRequest()->headers()->get('Authorization'))->toBe('Bearer second');
        });

        it('stays the one passed in by the caller', function (PostcardApi $api) {
            Http::fake();
            $mockClient = new MockClient([MockResponse::make(SampleResponses::postcardStateResponse())]);
            $api->connector()->withMockClient($mockClient);

            $api->postcards()->getState('card');

            expect($mockClient->getLastPendingRequest()->headers()->get('Authorization'))->toBe('Bearer own-token');
            Http::assertNothingSent();
        })->with([
            'constructor' => fn () => new PostcardApi('own-token'),
            'withAccessToken' => fn () => (new PostcardApi('other'))->withAccessToken('own-token'),
        ]);
    });

    describe('clearToken', function () {
        it('clears cached token', function () {
            Cache::put('swiss_post_postcard_api_oauth2_token', 'test-token', now()->addHour());

            expect(Cache::has('swiss_post_postcard_api_oauth2_token'))->toBeTrue();

            $this->service->clearToken();

            expect(Cache::has('swiss_post_postcard_api_oauth2_token'))->toBeFalse();
        });
    });

    describe('constructor', function () {
        it('can be created without connector', function () {
            $service = new OAuth2Service;

            expect($service)->toBeInstanceOf(OAuth2Service::class);
        });

        it('can be created with custom connector', function () {
            $customConnector = new SwissPostConnector;
            $service = new OAuth2Service($customConnector);

            expect($service)->toBeInstanceOf(OAuth2Service::class);
        });
    });
});
