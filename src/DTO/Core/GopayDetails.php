<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Core;

use Gonon\Core\DTO\AbstractData;

final readonly class GopayDetails extends AbstractData
{
    public function __construct(
        public ?bool $enableCallback = null,
        public ?string $callbackUrl = null,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            enableCallback: isset($data['enable_callback']) && is_bool($data['enable_callback']) ? $data['enable_callback'] : null,
            callbackUrl: isset($data['callback_url']) && is_string($data['callback_url']) ? $data['callback_url'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'enable_callback' => $this->enableCallback,
            'callback_url' => $this->callbackUrl,
        ], fn ($value) => $value !== null);
    }
}
