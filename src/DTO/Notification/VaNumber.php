<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Notification;

use Gonon\Core\DTO\AbstractData;

final readonly class VaNumber extends AbstractData
{
    public function __construct(
        public string $bank,
        public string $vaNumber,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            bank: isset($data['bank']) && is_string($data['bank']) ? $data['bank'] : '',
            vaNumber: isset($data['va_number']) && is_string($data['va_number']) ? $data['va_number'] : '',
        );
    }

    public function toArray(): array
    {
        return [
            'bank' => $this->bank,
            'va_number' => $this->vaNumber,
        ];
    }
}
