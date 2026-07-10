<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Testing\Notifications;

use Gonon\Midtrans\Exceptions\NotificationException;
use Gonon\Midtrans\Notifications\NotificationParser;
use PHPUnit\Framework\TestCase;

class NotificationParserTest extends TestCase
{
    private NotificationParser $parser;

    private string $serverKey = 'test-server-key';

    protected function setUp(): void
    {
        $this->parser = new NotificationParser($this->serverKey);
    }

    public function test_parse_valid_payload_string_returns_notification_data(): void
    {
        $orderId = 'order-101';
        $statusCode = '200';
        $grossAmount = '15000.00';

        $signature = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        $jsonPayload = json_encode([
            'transaction_time' => '2023-01-01 10:00:00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'tx-999',
            'status_message' => 'midtrans payment notification',
            'status_code' => $statusCode,
            'signature_key' => $signature,
            'payment_type' => 'bank_transfer',
            'order_id' => $orderId,
            'merchant_id' => 'G123',
            'gross_amount' => $grossAmount,
            'fraud_status' => 'accept',
            'currency' => 'IDR',
            'va_numbers' => [
                [
                    'bank' => 'bca',
                    'va_number' => '123456789',
                ],
            ],
        ], JSON_THROW_ON_ERROR);

        $notificationData = $this->parser->parse($jsonPayload);

        $this->assertEquals('order-101', $notificationData->orderId);
        $this->assertEquals('settlement', $notificationData->transactionStatus);
        $this->assertNotNull($notificationData->vaNumbers);
        $this->assertEquals(1, $notificationData->vaNumbers->count());
        $firstVa = $notificationData->vaNumbers->first();
        $this->assertNotNull($firstVa);
        $this->assertEquals('bca', $firstVa->bank);
    }

    public function test_parse_valid_payload_array_returns_notification_data(): void
    {
        $orderId = 'order-102';
        $statusCode = '201';
        $grossAmount = '25000.00';

        $signature = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        $arrayPayload = [
            'transaction_status' => 'pending',
            'transaction_id' => 'tx-1000',
            'status_code' => $statusCode,
            'signature_key' => $signature,
            'payment_type' => 'credit_card',
            'order_id' => $orderId,
            'gross_amount' => $grossAmount,
        ];

        $notificationData = $this->parser->parse($arrayPayload);

        $this->assertEquals('order-102', $notificationData->orderId);
        $this->assertEquals('pending', $notificationData->transactionStatus);
    }

    public function test_parse_throws_exception_on_invalid_signature(): void
    {
        $orderId = 'order-103';
        $statusCode = '200';
        $grossAmount = '15000.00';

        $invalidSignature = hash('sha512', $orderId.$statusCode.$grossAmount.'wrong-key');

        $arrayPayload = [
            'transaction_status' => 'settlement',
            'status_code' => $statusCode,
            'signature_key' => $invalidSignature,
            'order_id' => $orderId,
            'gross_amount' => $grossAmount,
        ];

        $this->expectException(NotificationException::class);
        $this->expectExceptionMessage('Invalid signature key');

        $this->parser->parse($arrayPayload);
    }

    public function test_parse_throws_exception_on_missing_signature(): void
    {
        $arrayPayload = [
            'transaction_status' => 'settlement',
            'status_code' => '200',
            'order_id' => 'order-104',
            'gross_amount' => '10000.00',
        ];

        $this->expectException(NotificationException::class);
        $this->expectExceptionMessage('Signature key is missing from payload');

        $this->parser->parse($arrayPayload);
    }

    public function test_parse_throws_exception_on_invalid_json(): void
    {
        $invalidJson = '{ "order_id": "order-105", '; // Malformed

        $this->expectException(NotificationException::class);
        $this->expectExceptionMessage('Invalid JSON payload provided');

        $this->parser->parse($invalidJson);
    }
}
