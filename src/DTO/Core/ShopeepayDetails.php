<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Core;

use Gonon\Core\DTO\AbstractData;

final readonly class ShopeepayDetails extends AbstractData
{
    public function __construct(
        public ?string $callbackUrl = null,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            callbackUrl: isset($data['callback_url']) && is_string($data['callback_url']) ? $data['callback_url'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'callback_url' => $this->callbackUrl,
        ], fn ($value) => $value !== null);
    }
}
