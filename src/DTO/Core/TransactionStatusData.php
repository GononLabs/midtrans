<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Core;

use Gonon\Midtrans\DTO\BaseResponse;

final readonly class TransactionStatusData extends BaseResponse
{
    public function __construct(
        public string $transactionId,
        public string $orderId,
        public string $grossAmount,
        public string $paymentType,
        public string $transactionTime,
        public string $transactionStatus,
        public string $statusCode,
        public string $statusMessage,
        public ?string $fraudStatus = null,
        public ?string $approvalCode = null,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            transactionId: isset($data['transaction_id']) && is_string($data['transaction_id']) ? $data['transaction_id'] : '',
            orderId: isset($data['order_id']) && is_string($data['order_id']) ? $data['order_id'] : '',
            grossAmount: isset($data['gross_amount']) && is_string($data['gross_amount']) ? $data['gross_amount'] : '',
            paymentType: isset($data['payment_type']) && is_string($data['payment_type']) ? $data['payment_type'] : '',
            transactionTime: isset($data['transaction_time']) && is_string($data['transaction_time']) ? $data['transaction_time'] : '',
            transactionStatus: isset($data['transaction_status']) && is_string($data['transaction_status']) ? $data['transaction_status'] : '',
            statusCode: isset($data['status_code']) && is_string($data['status_code']) ? $data['status_code'] : '',
            statusMessage: isset($data['status_message']) && is_string($data['status_message']) ? $data['status_message'] : '',
            fraudStatus: isset($data['fraud_status']) && is_string($data['fraud_status']) ? $data['fraud_status'] : null,
            approvalCode: isset($data['approval_code']) && is_string($data['approval_code']) ? $data['approval_code'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'transaction_id' => $this->transactionId,
            'order_id' => $this->orderId,
            'gross_amount' => $this->grossAmount,
            'payment_type' => $this->paymentType,
            'transaction_time' => $this->transactionTime,
            'transaction_status' => $this->transactionStatus,
            'status_code' => $this->statusCode,
            'status_message' => $this->statusMessage,
            'fraud_status' => $this->fraudStatus,
            'approval_code' => $this->approvalCode,
        ], fn ($value) => $value !== null);
    }
}
