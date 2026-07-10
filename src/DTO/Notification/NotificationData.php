<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Notification;

use Gonon\Core\DTO\AbstractData;
use Gonon\Midtrans\Collections\VaNumberCollection;

final readonly class NotificationData extends AbstractData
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
        public string $signatureKey,
        public ?string $fraudStatus = null,
        public ?string $currency = null,
        public ?string $approvalCode = null,
        public ?string $settlementTime = null,
        public ?VaNumberCollection $vaNumbers = null,
        public ?string $bcaVaNumber = null,
        public ?string $permataVaNumber = null,
        public ?string $billKey = null,
        public ?string $billerCode = null,
    ) {}

    public static function fromArray(array $data): static
    {
        $vaNumbers = null;
        if (isset($data['va_numbers']) && is_array($data['va_numbers'])) {
            $items = [];
            /** @var array<string, mixed> $item */
            foreach ($data['va_numbers'] as $item) {
                if (is_array($item)) {
                    $items[] = VaNumber::fromArray($item);
                }
            }
            $vaNumbers = new VaNumberCollection($items);
        }

        return new self(
            transactionId: isset($data['transaction_id']) && is_string($data['transaction_id']) ? $data['transaction_id'] : '',
            orderId: isset($data['order_id']) && is_string($data['order_id']) ? $data['order_id'] : '',
            grossAmount: isset($data['gross_amount']) && is_string($data['gross_amount']) ? $data['gross_amount'] : '',
            paymentType: isset($data['payment_type']) && is_string($data['payment_type']) ? $data['payment_type'] : '',
            transactionTime: isset($data['transaction_time']) && is_string($data['transaction_time']) ? $data['transaction_time'] : '',
            transactionStatus: isset($data['transaction_status']) && is_string($data['transaction_status']) ? $data['transaction_status'] : '',
            statusCode: isset($data['status_code']) && is_string($data['status_code']) ? $data['status_code'] : '',
            statusMessage: isset($data['status_message']) && is_string($data['status_message']) ? $data['status_message'] : '',
            signatureKey: isset($data['signature_key']) && is_string($data['signature_key']) ? $data['signature_key'] : '',
            fraudStatus: isset($data['fraud_status']) && is_string($data['fraud_status']) ? $data['fraud_status'] : null,
            currency: isset($data['currency']) && is_string($data['currency']) ? $data['currency'] : null,
            approvalCode: isset($data['approval_code']) && is_string($data['approval_code']) ? $data['approval_code'] : null,
            settlementTime: isset($data['settlement_time']) && is_string($data['settlement_time']) ? $data['settlement_time'] : null,
            vaNumbers: $vaNumbers,
            bcaVaNumber: isset($data['bca_va_number']) && is_string($data['bca_va_number']) ? $data['bca_va_number'] : null,
            permataVaNumber: isset($data['permata_va_number']) && is_string($data['permata_va_number']) ? $data['permata_va_number'] : null,
            billKey: isset($data['bill_key']) && is_string($data['bill_key']) ? $data['bill_key'] : null,
            billerCode: isset($data['biller_code']) && is_string($data['biller_code']) ? $data['biller_code'] : null,
        );
    }

    public function toArray(): array
    {
        $vaNumbers = null;
        if ($this->vaNumbers !== null) {
            $vaNumbers = array_map(fn (VaNumber $va) => $va->toArray(), $this->vaNumbers->toArray());
            $vaNumbers = array_values($vaNumbers);
        }

        return array_filter([
            'transaction_id' => $this->transactionId,
            'order_id' => $this->orderId,
            'gross_amount' => $this->grossAmount,
            'payment_type' => $this->paymentType,
            'transaction_time' => $this->transactionTime,
            'transaction_status' => $this->transactionStatus,
            'status_code' => $this->statusCode,
            'status_message' => $this->statusMessage,
            'signature_key' => $this->signatureKey,
            'fraud_status' => $this->fraudStatus,
            'currency' => $this->currency,
            'approval_code' => $this->approvalCode,
            'settlement_time' => $this->settlementTime,
            'va_numbers' => $vaNumbers,
            'bca_va_number' => $this->bcaVaNumber,
            'permata_va_number' => $this->permataVaNumber,
            'bill_key' => $this->billKey,
            'biller_code' => $this->billerCode,
        ], fn ($value) => $value !== null);
    }
}
