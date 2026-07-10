<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Testing\Core;

use Gonon\Midtrans\DTO\Core\BankTransferDetails;
use Gonon\Midtrans\DTO\Core\CreateChargeRequest;
use Gonon\Midtrans\DTO\Shared\TransactionDetails;
use PHPUnit\Framework\TestCase;

class CreateChargeRequestTest extends TestCase
{
    public function test_to_array_serializes_correctly(): void
    {
        $request = new CreateChargeRequest(
            paymentType: 'bank_transfer',
            transactionDetails: new TransactionDetails('order-core-1', 50000),
            bankTransfer: new BankTransferDetails(
                bank: 'bca',
                vaNumber: '123456789'
            )
        );

        $array = $request->toArray();

        $this->assertEquals('bank_transfer', $array['payment_type']);

        $this->assertIsArray($array['transaction_details']);
        $this->assertEquals('order-core-1', $array['transaction_details']['order_id']);
        $this->assertEquals(50000, $array['transaction_details']['gross_amount']);

        $this->assertIsArray($array['bank_transfer']);
        $this->assertEquals('bca', $array['bank_transfer']['bank']);
        $this->assertEquals('123456789', $array['bank_transfer']['va_number']);

        $this->assertArrayNotHasKey('credit_card', $array);
        $this->assertArrayNotHasKey('item_details', $array);
    }
}
