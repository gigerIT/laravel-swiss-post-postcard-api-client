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
        $pendingRequest->headers()->add('Authorization', 'Bearer '.OAuth2Service::getAccessToken());
    }
}
