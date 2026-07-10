<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Client;

use Gonon\Core\Http\Client;
use Gonon\Core\Retry\ExponentialBackoffStrategy;
use Gonon\Http\Symfony\SymfonyHttpClient;
use Gonon\Midtrans\Authentication\MidtransAuthenticator;
use Gonon\Midtrans\Config\MidtransConfig;
use Gonon\Midtrans\Notifications\NotificationParser;
use Gonon\Midtrans\Resources\ChargeResource;
use Gonon\Midtrans\Resources\SnapResource;
use Gonon\Midtrans\Resources\TransactionResource;

final readonly class MidtransClient
{
    private MidtransAuthenticator $authenticator;

    private readonly Client $httpClient;

    public function __construct(
        private MidtransConfig $config,
        ?Client $client = null
    ) {
        $this->authenticator = new MidtransAuthenticator($this->config->getServerKey());

        if ($client === null) {
            $adapter = new SymfonyHttpClient;
            $retryStrategy = new ExponentialBackoffStrategy(maxAttempts: 3, baseDelayMs: 500);

            $this->httpClient = new Client(
                adapter: $adapter,
                logger: $this->config->getLogger(),
                retryStrategy: $retryStrategy,
                middlewares: [$this->authenticator],
                defaultHeaders: [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
            );
        } else {
            $this->httpClient = $client;
        }
    }

    public function getHttpClient(): Client
    {
        return $this->httpClient;
    }

    public function getConfig(): MidtransConfig
    {
        return $this->config;
    }

    public function snap(): SnapResource
    {
        return new SnapResource($this);
    }

    public function charge(): ChargeResource
    {
        return new ChargeResource($this);
    }

    public function transactions(): TransactionResource
    {
        return new TransactionResource($this);
    }

    public function notifications(): NotificationParser
    {
        return new NotificationParser($this->config->getServerKey());
    }
}
