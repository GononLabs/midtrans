<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Shared;

use Gonon\Core\DTO\AbstractData;

final readonly class CustomerDetails extends AbstractData
{
    public function __construct(
        public string $firstName,
        public ?string $lastName = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?Address $billingAddress = null,
        public ?Address $shippingAddress = null,
    ) {}

    public static function fromArray(array $data): static
    {
        $billingData = isset($data['billing_address']) && is_array($data['billing_address']) ? $data['billing_address'] : null;
        $shippingData = isset($data['shipping_address']) && is_array($data['shipping_address']) ? $data['shipping_address'] : null;

        return new self(
            firstName: isset($data['first_name']) && is_string($data['first_name']) ? $data['first_name'] : '',
            lastName: isset($data['last_name']) && is_string($data['last_name']) ? $data['last_name'] : null,
            email: isset($data['email']) && is_string($data['email']) ? $data['email'] : null,
            phone: isset($data['phone']) && is_string($data['phone']) ? $data['phone'] : null,
            billingAddress: $billingData !== null ? Address::fromArray($billingData) : null,
            shippingAddress: $shippingData !== null ? Address::fromArray($shippingData) : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'billing_address' => $this->billingAddress?->toArray(),
            'shipping_address' => $this->shippingAddress?->toArray(),
        ], fn ($value) => $value !== null);
    }
}
