<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Testing\Core;

use Gonon\Core\Http\Client;
use Gonon\Core\Testing\FakeHttpClient;
use Gonon\Core\Testing\ResponseFactory;
use Gonon\Midtrans\Authentication\MidtransAuthenticator;
use Gonon\Midtrans\Client\MidtransClient;
use Gonon\Midtrans\Config\MidtransConfig;
use Gonon\Midtrans\Exceptions\TransactionException;
use Gonon\Midtrans\Resources\TransactionResource;
use PHPUnit\Framework\TestCase;

class TransactionResourceTest extends TestCase
{
    private FakeHttpClient $fakeAdapter;

    private TransactionResource $resource;

    protected function setUp(): void
    {
        $this->fakeAdapter = new FakeHttpClient;
        $config = new MidtransConfig(serverKey: 'test-server-key');

        $coreClient = new Client(
            adapter: $this->fakeAdapter,
            logger: $config->getLogger(),
            middlewares: [new MidtransAuthenticator($config->getServerKey())]
        );

        $client = new MidtransClient(
            config: $config,
            client: $coreClient
        );

        $this->resource = clone new TransactionResource($client);
    }

    public function test_status_check_returns_transaction_status_data(): void
    {
        $this->fakeAdapter->queueResponse(ResponseFactory::json([
            'transaction_id' => 'tx-123',
            'order_id' => 'order-1',
            'transaction_status' => 'settlement',
            'status_code' => '200',
        ], 200));

        $data = $this->resource->status('order-1');

        $this->assertEquals('settlement', $data->transactionStatus);

        $recorder = $this->fakeAdapter->getRecorder();
        $httpRequest = $recorder->all()[0];

        $this->assertEquals('GET', $httpRequest->getMethod());
        $this->assertEquals('https://api.sandbox.midtrans.com/v2/order-1/status', $httpRequest->getUri());
    }

    public function test_cancel_returns_transaction_status_data(): void
    {
        $this->fakeAdapter->queueResponse(ResponseFactory::json([
            'transaction_id' => 'tx-123',
            'order_id' => 'order-1',
            'transaction_status' => 'cancel',
            'status_code' => '200',
        ], 200));

        $data = $this->resource->cancel('order-1');

        $this->assertEquals('cancel', $data->transactionStatus);

        $recorder = $this->fakeAdapter->getRecorder();
        $httpRequest = $recorder->all()[0];
        $this->assertEquals('POST', $httpRequest->getMethod());
        $this->assertEquals('https://api.sandbox.midtrans.com/v2/order-1/cancel', $httpRequest->getUri());
    }

    public function test_approve_throws_transaction_exception_on_failure(): void
    {
        $this->fakeAdapter->queueResponse(ResponseFactory::json([
            'status_message' => 'Transaction cannot be approved',
        ], 412));

        $this->expectException(TransactionException::class);
        $this->expectExceptionMessage('Transaction cannot be approved');

        $this->resource->approve('order-2');
    }
}
