<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Resources;

use Gonon\Core\Http\Request;
use Gonon\Midtrans\DTO\Core\TransactionStatusData;
use Gonon\Midtrans\Exceptions\TransactionException;

final readonly class TransactionResource extends BaseResource
{
    /**
     * @throws TransactionException
     */
    private function executeRequest(string $method, string $path): TransactionStatusData
    {
        $url = $this->client->getConfig()->getBaseUrl().$path;

        $httpRequest = new Request(
            method: $method,
            uri: $url,
        );

        try {
            $response = $this->client->getHttpClient()->sendRequest($httpRequest);

            $bodyString = (string) $response->getBody();

            if ($response->getStatusCode() >= 400 && $response->getStatusCode() !== 404) {
                // 404 might be returned for status check on non-existent order.
                $message = "Transaction API request failed for path {$path}";
                if ($bodyString !== '') {
                    $decoded = json_decode($bodyString, true);
                    if (is_array($decoded) && isset($decoded['status_message'])) {
                        $message = (string) $decoded['status_message'];
                    }
                }
                throw new TransactionException($message, $response->getStatusCode());
            }

            $bodyArray = $bodyString !== '' ? json_decode($bodyString, true, 512, JSON_THROW_ON_ERROR) : [];
            /** @var array<string, mixed> $bodyArrayCasted */
            $bodyArrayCasted = is_array($bodyArray) ? $bodyArray : [];

            return TransactionStatusData::fromArray($bodyArrayCasted);
        } catch (\Throwable $e) {
            if ($e instanceof TransactionException) {
                throw $e;
            }
            throw clone new TransactionException('Transaction API request failed: '.$e->getMessage(), 0, $e);
        }
    }

    /**
     * @throws TransactionException
     */
    public function status(string $orderId): TransactionStatusData
    {
        return $this->executeRequest('GET', "/v2/{$orderId}/status");
    }

    /**
     * @throws TransactionException
     */
    public function statusB2b(string $orderId): TransactionStatusData
    {
        return $this->executeRequest('GET', "/v2/{$orderId}/status/b2b");
    }

    /**
     * @throws TransactionException
     */
    public function cancel(string $orderId): TransactionStatusData
    {
        return $this->executeRequest('POST', "/v2/{$orderId}/cancel");
    }

    /**
     * @throws TransactionException
     */
    public function expire(string $orderId): TransactionStatusData
    {
        return $this->executeRequest('POST', "/v2/{$orderId}/expire");
    }

    /**
     * @throws TransactionException
     */
    public function approve(string $orderId): TransactionStatusData
    {
        return $this->executeRequest('POST', "/v2/{$orderId}/approve");
    }

    /**
     * @throws TransactionException
     */
    public function deny(string $orderId): TransactionStatusData
    {
        return $this->executeRequest('POST', "/v2/{$orderId}/deny");
    }
}
