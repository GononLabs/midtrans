<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Resources;

use Gonon\Core\Http\Request;
use Gonon\Midtrans\DTO\Core\CreateChargeRequest;
use Gonon\Midtrans\DTO\Core\TransactionStatusData;
use Gonon\Midtrans\Exceptions\ChargeException;

final readonly class ChargeResource extends BaseResource
{
    /**
     * @throws ChargeException
     */
    public function charge(CreateChargeRequest $request): TransactionStatusData
    {
        $url = $this->client->getConfig()->getBaseUrl().'/v2/charge';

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
                $message = 'Failed to create Core API charge';
                if ($bodyString !== '') {
                    $decoded = json_decode($bodyString, true);
                    if (is_array($decoded) && isset($decoded['status_message'])) {
                        $message = (string) $decoded['status_message'];
                    }
                }
                throw new ChargeException($message, $response->getStatusCode());
            }

            $bodyArray = $bodyString !== '' ? json_decode($bodyString, true, 512, JSON_THROW_ON_ERROR) : [];
            /** @var array<string, mixed> $bodyArrayCasted */
            $bodyArrayCasted = is_array($bodyArray) ? $bodyArray : [];

            return TransactionStatusData::fromArray($bodyArrayCasted);
        } catch (\Throwable $e) {
            if ($e instanceof ChargeException) {
                throw $e;
            }
            throw clone new ChargeException('Core API charge request failed: '.$e->getMessage(), 0, $e);
        }
    }
}
