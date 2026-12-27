<?php

namespace Gigerit\PostcardApi\Connectors;

use Gigerit\PostcardApi\Services\OAuth2Service;
use Saloon\Contracts\Authenticator;
use Saloon\Http\PendingRequest;

/**
 * Looks the token up for every request, because tokens expire within the lifetime of a queue worker.
 */
class CachedTokenAuthenticator implements Authenticator
{
    public function set(PendingRequest $pendingRequest): void
    {
        // Authenticators run after the headers are merged and would replace one the caller set
        if (array_key_exists('authorization', array_change_key_case($pendingRequest->headers()->all()))) {
            return;
        }

        $pendingRequest->headers()->add('Authorization', 'Bearer '.OAuth2Service::getAccessToken());
    }
}
