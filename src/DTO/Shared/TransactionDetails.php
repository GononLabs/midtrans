<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Shared;

use Gonon\Core\DTO\AbstractData;

final readonly class TransactionDetails extends AbstractData
{
    public function __construct(
        public string $orderId,
        public int $grossAmount,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            orderId: isset($data['order_id']) && is_string($data['order_id']) ? $data['order_id'] : '',
            grossAmount: isset($data['gross_amount']) && is_numeric($data['gross_amount']) ? (int) $data['gross_amount'] : 0,
        );
    }

    public function toArray(): array
    {
        return [
            'order_id' => $this->orderId,
            'gross_amount' => $this->grossAmount,
        ];
    }
}
