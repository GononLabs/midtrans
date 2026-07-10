<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Testing\Snap;

use Gonon\Midtrans\Collections\ItemCollection;
use Gonon\Midtrans\DTO\Shared\Address;
use Gonon\Midtrans\DTO\Shared\CustomerDetails;
use Gonon\Midtrans\DTO\Shared\ItemDetails;
use Gonon\Midtrans\DTO\Shared\TransactionDetails;
use Gonon\Midtrans\DTO\Snap\Callbacks;
use Gonon\Midtrans\DTO\Snap\CreateSnapTransactionRequest;
use PHPUnit\Framework\TestCase;

class CreateSnapTransactionRequestTest extends TestCase
{
    public function test_to_array_serializes_correctly(): void
    {
        $request = new CreateSnapTransactionRequest(
            transactionDetails: new TransactionDetails('order-123', 10000),
            customerDetails: new CustomerDetails(
                firstName: 'John',
                lastName: 'Doe',
                email: 'john@example.com',
                phone: '+62812345678',
                billingAddress: new Address(
                    firstName: 'John',
                    lastName: 'Doe',
                    address: 'Sudirman Street',
                    city: 'Jakarta',
                    postalCode: '12190',
                    countryCode: 'IDN'
                )
            ),
            itemDetails: new ItemCollection([
                new ItemDetails('item-1', 10000, 1, 'Product A'),
            ]),
            callbacks: new Callbacks(
                finish: 'https://example.com/finish'
            )
        );

        $array = $request->toArray();

        $this->assertIsArray($array['transaction_details']);
        $this->assertEquals('order-123', $array['transaction_details']['order_id']);
        $this->assertEquals(10000, $array['transaction_details']['gross_amount']);

        $this->assertIsArray($array['customer_details']);
        $this->assertEquals('John', $array['customer_details']['first_name']);
        $this->assertEquals('john@example.com', $array['customer_details']['email']);
        $this->assertIsArray($array['customer_details']['billing_address']);
        $this->assertEquals('Jakarta', $array['customer_details']['billing_address']['city']);

        $this->assertIsArray($array['item_details']);
        $this->assertCount(1, $array['item_details']);
        $this->assertIsArray($array['item_details'][0]);
        $this->assertEquals('item-1', $array['item_details'][0]['id']);

        $this->assertIsArray($array['callbacks']);
        $this->assertEquals('https://example.com/finish', $array['callbacks']['finish']);
    }

    public function test_from_array_deserializes_correctly(): void
    {
        $json = '{
            "transaction_details": {
                "order_id": "order-123",
                "gross_amount": 10000
            },
            "customer_details": {
                "first_name": "Jane",
                "billing_address": {
                    "city": "Bandung"
                }
            },
            "item_details": [
                {
                    "id": "item-1",
                    "price": 10000,
                    "quantity": 1,
                    "name": "Product A"
                }
            ]
        }';

        /** @var array<string, mixed> $array */
        $array = json_decode($json, true);
        $request = CreateSnapTransactionRequest::fromArray($array);

        $this->assertEquals('order-123', $request->transactionDetails->orderId);
        $this->assertEquals(10000, $request->transactionDetails->grossAmount);

        $this->assertNotNull($request->customerDetails);
        $this->assertEquals('Jane', $request->customerDetails->firstName);
        $this->assertNotNull($request->customerDetails->billingAddress);
        $this->assertEquals('Bandung', $request->customerDetails->billingAddress->city);

        $this->assertNotNull($request->itemDetails);
        $this->assertEquals(1, $request->itemDetails->count());
        $firstItem = $request->itemDetails->first();
        $this->assertInstanceOf(ItemDetails::class, $firstItem);
        $this->assertEquals('item-1', $firstItem->id);

        $this->assertNull($request->callbacks);
    }
}
