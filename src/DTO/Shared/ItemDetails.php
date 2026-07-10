<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Shared;

use Gonon\Core\DTO\AbstractData;

final readonly class ItemDetails extends AbstractData
{
    public function __construct(
        public string $id,
        public int $price,
        public int $quantity,
        public string $name,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            id: isset($data['id']) && is_string($data['id']) ? $data['id'] : '',
            price: isset($data['price']) && is_numeric($data['price']) ? (int) $data['price'] : 0,
            quantity: isset($data['quantity']) && is_numeric($data['quantity']) ? (int) $data['quantity'] : 0,
            name: isset($data['name']) && is_string($data['name']) ? $data['name'] : '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'name' => $this->name,
        ];
    }
}
