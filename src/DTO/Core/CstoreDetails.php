<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Core;

use Gonon\Core\DTO\AbstractData;

final readonly class CstoreDetails extends AbstractData
{
    public function __construct(
        public string $store,
        public ?string $message = null,
        public ?string $alfamartFreeText1 = null,
        public ?string $alfamartFreeText2 = null,
        public ?string $alfamartFreeText3 = null,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            store: isset($data['store']) && is_string($data['store']) ? $data['store'] : '',
            message: isset($data['message']) && is_string($data['message']) ? $data['message'] : null,
            alfamartFreeText1: isset($data['alfamart_free_text_1']) && is_string($data['alfamart_free_text_1']) ? $data['alfamart_free_text_1'] : null,
            alfamartFreeText2: isset($data['alfamart_free_text_2']) && is_string($data['alfamart_free_text_2']) ? $data['alfamart_free_text_2'] : null,
            alfamartFreeText3: isset($data['alfamart_free_text_3']) && is_string($data['alfamart_free_text_3']) ? $data['alfamart_free_text_3'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'store' => $this->store,
            'message' => $this->message,
            'alfamart_free_text_1' => $this->alfamartFreeText1,
            'alfamart_free_text_2' => $this->alfamartFreeText2,
            'alfamart_free_text_3' => $this->alfamartFreeText3,
        ], fn ($value) => $value !== null);
    }
}
