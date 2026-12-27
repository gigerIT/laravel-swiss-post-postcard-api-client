<?php

use Gigerit\PostcardApi\Connectors\SwissPostConnector;
use Gigerit\PostcardApi\Requests\Postcards\GetPostcardStateRequest;
use Gigerit\PostcardApi\Tests\Fixtures\SampleResponses;
use Illuminate\Support\Facades\Http;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

beforeEach(function () {
    Http::fakeSequence('test.auth.example.com/token')
        ->push(['access_token' => 'first', 'expires_in' => 60])
        ->push(['access_token' => 'second', 'expires_in' => 60]);

    $this->mockClient = new MockClient([
        GetPostcardStateRequest::class => MockResponse::make(SampleResponses::postcardStateResponse()),
    ]);
    $this->connector = (new SwissPostConnector)->withMockClient($this->mockClient);
    $this->sentAuthorization = function (): ?string {
        $this->connector->send(new GetPostcardStateRequest('card'));

        return $this->mockClient->getLastPendingRequest()->headers()->get('Authorization');
    };
});

it('authenticates with its own access token', function () {
    $this->connector->authenticate($this->connector->getAccessToken());

    expect(($this->sentAuthorization)())->toBe('Bearer first');
});

it('renews the token after withOAuth2', function () {
    $this->connector->withOAuth2();

    expect(($this->sentAuthorization)())->toBe('Bearer first');

    $this->travel(61)->seconds();

    expect(($this->sentAuthorization)())->toBe('Bearer second');
});

it('keeps an Authorization header the caller set', function (string $header) {
    $this->connector->withOAuth2()->headers()->add($header, 'Bearer own-token');

    $this->connector->send(new GetPostcardStateRequest('card'));

    $request = $this->mockClient->getLastPendingRequest()->createPsrRequest();
    expect($request->getHeader('Authorization'))->toBe(['Bearer own-token']);
    Http::assertNothingSent();
})->with(['Authorization', 'authorization']);

it('rejects token options the shared token cannot honor', function (array $arguments) {
    expect(fn () => $this->connector->getAccessToken(...$arguments))
        ->toThrow(InvalidArgumentException::class, 'OAuth2Service');

    Http::assertNothingSent();
})->with([
    'scopes' => [['scopes' => ['OTHER']]],
    'raw response' => [['returnResponse' => true]],
    'request modifier' => [['requestModifier' => fn () => null]],
]);
