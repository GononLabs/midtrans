<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Core;

use Gonon\Core\DTO\AbstractData;
use Gonon\Midtrans\Collections\ItemCollection;
use Gonon\Midtrans\DTO\Shared\CustomerDetails;
use Gonon\Midtrans\DTO\Shared\ItemDetails;
use Gonon\Midtrans\DTO\Shared\TransactionDetails;

final readonly class CreateChargeRequest extends AbstractData
{
    public function __construct(
        public string $paymentType,
        public TransactionDetails $transactionDetails,
        public ?CustomerDetails $customerDetails = null,
        public ?ItemCollection $itemDetails = null,
        public ?BankTransferDetails $bankTransfer = null,
        public ?CreditCardDetails $creditCard = null,
        public ?GopayDetails $gopay = null,
        public ?ShopeepayDetails $shopeepay = null,
        public ?CstoreDetails $cstore = null,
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
        $bankTransferData = isset($data['bank_transfer']) && is_array($data['bank_transfer']) ? $data['bank_transfer'] : null;
        $creditCardData = isset($data['credit_card']) && is_array($data['credit_card']) ? $data['credit_card'] : null;
        $gopayData = isset($data['gopay']) && is_array($data['gopay']) ? $data['gopay'] : null;
        $shopeepayData = isset($data['shopeepay']) && is_array($data['shopeepay']) ? $data['shopeepay'] : null;
        $cstoreData = isset($data['cstore']) && is_array($data['cstore']) ? $data['cstore'] : null;

        return new self(
            paymentType: isset($data['payment_type']) && is_string($data['payment_type']) ? $data['payment_type'] : '',
            transactionDetails: TransactionDetails::fromArray($txDetailsData),
            customerDetails: $custDetailsData !== null ? CustomerDetails::fromArray($custDetailsData) : null,
            itemDetails: $itemDetails,
            bankTransfer: $bankTransferData !== null ? BankTransferDetails::fromArray($bankTransferData) : null,
            creditCard: $creditCardData !== null ? CreditCardDetails::fromArray($creditCardData) : null,
            gopay: $gopayData !== null ? GopayDetails::fromArray($gopayData) : null,
            shopeepay: $shopeepayData !== null ? ShopeepayDetails::fromArray($shopeepayData) : null,
            cstore: $cstoreData !== null ? CstoreDetails::fromArray($cstoreData) : null,
        );
    }

    public function toArray(): array
    {
        $items = null;
        if ($this->itemDetails !== null) {
            $items = array_map(fn (ItemDetails $item) => $item->toArray(), $this->itemDetails->toArray());
            $items = array_values($items);
        }

        return array_filter([
            'payment_type' => $this->paymentType,
            'transaction_details' => $this->transactionDetails->toArray(),
            'customer_details' => $this->customerDetails?->toArray(),
            'item_details' => $items,
            'bank_transfer' => $this->bankTransfer?->toArray(),
            'credit_card' => $this->creditCard?->toArray(),
            'gopay' => $this->gopay?->toArray(),
            'shopeepay' => $this->shopeepay?->toArray(),
            'cstore' => $this->cstore?->toArray(),
        ], fn ($value) => $value !== null);
    }
}
