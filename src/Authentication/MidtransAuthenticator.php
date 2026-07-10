<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Authentication;

use Gonon\Core\Contracts\MiddlewareInterface;
use Gonon\Core\Contracts\RequestInterface;
use Gonon\Core\Contracts\ResponseInterface;

final readonly class MidtransAuthenticator implements MiddlewareInterface
{
    public function __construct(
        private string $serverKey,
    ) {}

    public function handle(RequestInterface $request, callable $next): ResponseInterface
    {
        $encodedKey = base64_encode($this->serverKey.':');
        $authenticatedRequest = $request->withHeader('Authorization', 'Basic '.$encodedKey);

        return $next($authenticatedRequest);
    }
}
