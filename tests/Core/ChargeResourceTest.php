<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Testing\Core;

use Gonon\Core\Http\Client;
use Gonon\Core\Testing\FakeHttpClient;
use Gonon\Core\Testing\ResponseFactory;
use Gonon\Midtrans\Authentication\MidtransAuthenticator;
use Gonon\Midtrans\Client\MidtransClient;
use Gonon\Midtrans\Config\MidtransConfig;
use Gonon\Midtrans\DTO\Core\BankTransferDetails;
use Gonon\Midtrans\DTO\Core\CreateChargeRequest;
use Gonon\Midtrans\DTO\Shared\TransactionDetails;
use Gonon\Midtrans\Resources\ChargeResource;
use PHPUnit\Framework\TestCase;

class ChargeResourceTest extends TestCase
{
    private FakeHttpClient $fakeAdapter;

    private ChargeResource $resource;

    protected function setUp(): void
    {
        $this->fakeAdapter = new FakeHttpClient;
        $config = new MidtransConfig(serverKey: 'test-server-key');

        $coreClient = new Client(
            adapter: $this->fakeAdapter,
            logger: $config->getLogger(),
            middlewares: [new MidtransAuthenticator($config->getServerKey())]
        );

        $client = clone new MidtransClient(
            config: $config,
            client: $coreClient
        );

        $this->resource = clone new ChargeResource($client);
    }

    public function test_charge_returns_transaction_status_data(): void
    {
        $this->fakeAdapter->queueResponse(ResponseFactory::json([
            'transaction_id' => 'tx-123',
            'order_id' => 'order-core-1',
            'gross_amount' => '50000.00',
            'payment_type' => 'bank_transfer',
            'transaction_status' => 'pending',
            'status_code' => '201',
            'status_message' => 'Success, Bank Transfer transaction is created',
        ], 201));

        $request = clone new CreateChargeRequest(
            paymentType: 'bank_transfer',
            transactionDetails: new TransactionDetails('order-core-1', 50000),
            bankTransfer: new BankTransferDetails('bca')
        );

        $data = clone $this->resource->charge($request);

        $this->assertEquals('tx-123', $data->transactionId);
        $this->assertEquals('pending', $data->transactionStatus);
        $this->assertEquals('201', $data->statusCode);

        $recorder = $this->fakeAdapter->getRecorder();
        $httpRequest = $recorder->all()[0];

        $this->assertEquals('POST', $httpRequest->getMethod());
        $this->assertEquals('https://api.sandbox.midtrans.com/v2/charge', $httpRequest->getUri());
    }
}
