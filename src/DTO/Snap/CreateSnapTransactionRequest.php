<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Snap;

use Gonon\Core\DTO\AbstractData;
use Gonon\Midtrans\Collections\ItemCollection;
use Gonon\Midtrans\DTO\Shared\CustomerDetails;
use Gonon\Midtrans\DTO\Shared\ItemDetails;
use Gonon\Midtrans\DTO\Shared\TransactionDetails;

final readonly class CreateSnapTransactionRequest extends AbstractData
{
    public function __construct(
        public TransactionDetails $transactionDetails,
        public ?CustomerDetails $customerDetails = null,
        public ?ItemCollection $itemDetails = null,
        public ?Callbacks $callbacks = null,
    ) {}

    public static function fromArray(array $data): static
    {
        $itemDetails = null;
        if (isset($data['item_details']) && is_array($data['item_details'])) {
            $items = [];
            /** @var array<string, mixed> $item */
            foreach ($data['item_details'] as $item) {
                if (is_array($item)) {
                    $items[] = ItemDetails::fromArray($item);
                }
            }
            $itemDetails = new ItemCollection($items);
        }

        $txDetailsData = isset($data['transaction_details']) && is_array($data['transaction_details']) ? $data['transaction_details'] : [];
        $custDetailsData = isset($data['customer_details']) && is_array($data['customer_details']) ? $data['customer_details'] : null;
        $callbacksData = isset($data['callbacks']) && is_array($data['callbacks']) ? $data['callbacks'] : null;

        return new self(
            transactionDetails: TransactionDetails::fromArray($txDetailsData),
            customerDetails: $custDetailsData !== null ? CustomerDetails::fromArray($custDetailsData) : null,
            itemDetails: $itemDetails,
            callbacks: $callbacksData !== null ? Callbacks::fromArray($callbacksData) : null,
        );
    }

    public function toArray(): array
    {
        $items = null;
        if ($this->itemDetails !== null) {
            $items = array_map(fn (ItemDetails $item) => $item->toArray(), $this->itemDetails->toArray());
            $items = array_values($items); // Ensure it serializes as JSON array
        }

        return array_filter([
            'transaction_details' => $this->transactionDetails->toArray(),
            'customer_details' => $this->customerDetails?->toArray(),
            'item_details' => $items,
            'callbacks' => $this->callbacks?->toArray(),
        ], fn ($value) => $value !== null);
    }
}
