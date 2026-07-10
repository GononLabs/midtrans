<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Testing\Snap;

use Gonon\Core\Http\Client;
use Gonon\Core\Testing\FakeHttpClient;
use Gonon\Core\Testing\ResponseFactory;
use Gonon\Midtrans\Authentication\MidtransAuthenticator;
use Gonon\Midtrans\Client\MidtransClient;
use Gonon\Midtrans\Config\MidtransConfig;
use Gonon\Midtrans\DTO\Shared\TransactionDetails;
use Gonon\Midtrans\DTO\Snap\CreateSnapTransactionRequest;
use Gonon\Midtrans\Exceptions\SnapException;
use Gonon\Midtrans\Resources\SnapResource;
use PHPUnit\Framework\TestCase;

class SnapResourceTest extends TestCase
{
    private FakeHttpClient $fakeAdapter;

    private MidtransClient $client;

    private SnapResource $resource;

    protected function setUp(): void
    {
        $this->fakeAdapter = new FakeHttpClient;
        $config = new MidtransConfig(serverKey: 'test-server-key');

        $coreClient = new Client(
            adapter: $this->fakeAdapter,
            logger: $config->getLogger(),
            middlewares: [new MidtransAuthenticator($config->getServerKey())]
        );

        $this->client = new MidtransClient(
            config: $config,
            client: $coreClient
        );

        $this->resource = clone new SnapResource($this->client);
    }

    public function test_create_transaction_returns_snap_token_data(): void
    {
        $this->fakeAdapter->queueResponse(ResponseFactory::json([
            'token' => 'dummy-snap-token',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/dummy-snap-token',
        ], 201));

        $request = new CreateSnapTransactionRequest(
            transactionDetails: new TransactionDetails('order-123', 10000)
        );

        $data = $this->resource->createTransaction($request);

        $this->assertEquals('dummy-snap-token', $data->token);
        $this->assertEquals('https://app.sandbox.midtrans.com/snap/v2/vtweb/dummy-snap-token', $data->redirectUrl);

        $recorder = $this->fakeAdapter->getRecorder();
        $this->assertEquals(1, count($recorder->all()));

        $httpRequest = $recorder->all()[0];
        $this->assertEquals('POST', $httpRequest->getMethod());
        $this->assertEquals('https://app.sandbox.midtrans.com/snap/v1/transactions', $httpRequest->getUri());

        $encodedKey = base64_encode('test-server-key:');
        $this->assertEquals(['Basic '.$encodedKey], $httpRequest->getHeaders()['Authorization']);
    }

    public function test_create_transaction_throws_snap_exception_on_error(): void
    {
        $this->fakeAdapter->queueResponse(ResponseFactory::json([
            'error_messages' => ['transaction_details.order_id is required'],
        ], 400));

        $request = new CreateSnapTransactionRequest(
            transactionDetails: new TransactionDetails('', 0)
        );

        $this->expectException(SnapException::class);
        $this->expectExceptionMessage('transaction_details.order_id is required');

        $this->resource->createTransaction($request);
    }
}
