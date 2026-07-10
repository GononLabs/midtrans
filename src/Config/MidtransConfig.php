<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Config;

use Gonon\Core\Configuration\Environment;
use Gonon\Core\Contracts\ConfigInterface;
use Psr\Log\LoggerInterface;

final readonly class MidtransConfig implements ConfigInterface
{
    public function __construct(
        private string $serverKey,
        private string $clientKey = '',
        private Environment $environment = Environment::Sandbox,
        private ?LoggerInterface $logger = null,
        private int $timeout = 30,
        private ?string $baseUrl = null,
    ) {}

    public function getServerKey(): string
    {
        return $this->serverKey;
    }

    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    public function getEnvironment(): string
    {
        return $this->environment->value;
    }

    public function isProduction(): bool
    {
        return $this->environment === Environment::Production;
    }

    public function getBaseUrl(): ?string
    {
        if ($this->baseUrl !== null) {
            return $this->baseUrl;
        }

        return $this->isProduction() ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
    }

    public function getSnapBaseUrl(): string
    {
        return $this->isProduction() ? 'https://app.midtrans.com/snap/v1' : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    public function getTimeout(): int
    {
        return $this->timeout;
    }

    public function getLogger(): ?LoggerInterface
    {
        return $this->logger;
    }
}
