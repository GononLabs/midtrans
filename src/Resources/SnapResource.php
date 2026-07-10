<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Resources;

use Gonon\Core\Http\Request;
use Gonon\Midtrans\DTO\Snap\CreateSnapTransactionRequest;
use Gonon\Midtrans\DTO\Snap\SnapTokenData;
use Gonon\Midtrans\Exceptions\SnapException;

final readonly class SnapResource extends BaseResource
{
    /**
     * @throws SnapException
     */
    public function createTransaction(CreateSnapTransactionRequest $request): SnapTokenData
    {
        $url = $this->client->getConfig()->getSnapBaseUrl().'/transactions';

        $bodyJson = json_encode($request->toArray(), JSON_THROW_ON_ERROR);

        $httpRequest = new Request(
            method: 'POST',
            uri: $url,
            body: $bodyJson,
        );

        try {
            $response = $this->client->getHttpClient()->sendRequest($httpRequest);

            $bodyString = (string) $response->getBody();

            if ($response->getStatusCode() >= 400) {
                $message = 'Failed to create Snap transaction';
                if ($bodyString !== '') {
                    $decoded = json_decode($bodyString, true);
                    if (is_array($decoded) && isset($decoded['error_messages'])) {
                        $message = implode(', ', (array) $decoded['error_messages']);
                    }
                }
                throw new SnapException($message, $response->getStatusCode());
            }

            $bodyArray = $bodyString !== '' ? json_decode($bodyString, true, 512, JSON_THROW_ON_ERROR) : [];
            /** @var array<string, mixed> $bodyArrayCasted */
            $bodyArrayCasted = is_array($bodyArray) ? $bodyArray : [];

            return SnapTokenData::fromArray($bodyArrayCasted);
        } catch (\Throwable $e) {
            if ($e instanceof SnapException) {
                throw $e;
            }
            throw clone new SnapException('Snap API request failed: '.$e->getMessage(), 0, $e);
        }
    }

    /**
     * @throws SnapException
     */
    public function createRedirectUrl(CreateSnapTransactionRequest $request): string
    {
        return $this->createTransaction($request)->redirectUrl;
    }

    /**
     * @throws SnapException
     */
    public function createToken(CreateSnapTransactionRequest $request): string
    {
        return $this->createTransaction($request)->token;
    }
}
