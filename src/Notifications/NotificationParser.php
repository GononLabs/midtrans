<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Notifications;

use Gonon\Midtrans\DTO\Notification\NotificationData;
use Gonon\Midtrans\Exceptions\NotificationException;

final readonly class NotificationParser
{
    public function __construct(
        private string $serverKey
    ) {}

    /**
     * @param  string|array<string, mixed>  $payload
     *
     * @throws NotificationException
     */
    public function parse(string|array $payload): NotificationData
    {
        if (is_string($payload)) {
            try {
                $payload = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException $e) {
                throw new NotificationException('Invalid JSON payload provided: '.$e->getMessage(), 0, $e);
            }
        }

        if (!is_array($payload)) {
            throw new NotificationException('Payload must be a JSON object string or an associative array');
        }

        $this->verifySignature($payload);

        return NotificationData::fromArray($payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     *
     * @throws NotificationException
     */
    private function verifySignature(array $payload): void
    {
        $orderId = isset($payload['order_id']) && is_string($payload['order_id']) ? $payload['order_id'] : '';
        $statusCode = isset($payload['status_code']) && is_string($payload['status_code']) ? $payload['status_code'] : '';
        $grossAmount = isset($payload['gross_amount']) && is_string($payload['gross_amount']) ? $payload['gross_amount'] : '';
        $providedSignature = isset($payload['signature_key']) && is_string($payload['signature_key']) ? $payload['signature_key'] : '';

        if ($providedSignature === '') {
            throw new NotificationException('Signature key is missing from payload');
        }

        $input = $orderId.$statusCode.$grossAmount.$this->serverKey;
        $computedSignature = hash('sha512', $input);

        if (!hash_equals($computedSignature, $providedSignature)) {
            throw new NotificationException('Invalid signature key');
        }
    }
}
