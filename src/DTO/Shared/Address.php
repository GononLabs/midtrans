<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Shared;

use Gonon\Core\DTO\AbstractData;

final readonly class Address extends AbstractData
{
    public function __construct(
        public string $firstName,
        public ?string $lastName = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $address = null,
        public ?string $city = null,
        public ?string $postalCode = null,
        public ?string $countryCode = null,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            firstName: isset($data['first_name']) && is_string($data['first_name']) ? $data['first_name'] : '',
            lastName: isset($data['last_name']) && is_string($data['last_name']) ? $data['last_name'] : null,
            email: isset($data['email']) && is_string($data['email']) ? $data['email'] : null,
            phone: isset($data['phone']) && is_string($data['phone']) ? $data['phone'] : null,
            address: isset($data['address']) && is_string($data['address']) ? $data['address'] : null,
            city: isset($data['city']) && is_string($data['city']) ? $data['city'] : null,
            postalCode: isset($data['postal_code']) && is_string($data['postal_code']) ? $data['postal_code'] : null,
            countryCode: isset($data['country_code']) && is_string($data['country_code']) ? $data['country_code'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'city' => $this->city,
            'postal_code' => $this->postalCode,
            'country_code' => $this->countryCode,
        ], fn ($value) => $value !== null);
    }
}
