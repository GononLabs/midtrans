<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Snap;

use Gonon\Core\DTO\AbstractData;

final readonly class Callbacks extends AbstractData
{
    public function __construct(
        public ?string $finish = null,
        public ?string $unfinish = null,
        public ?string $error = null,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            finish: isset($data['finish']) && is_string($data['finish']) ? $data['finish'] : null,
            unfinish: isset($data['unfinish']) && is_string($data['unfinish']) ? $data['unfinish'] : null,
            error: isset($data['error']) && is_string($data['error']) ? $data['error'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'finish' => $this->finish,
            'unfinish' => $this->unfinish,
            'error' => $this->error,
        ], fn ($value) => $value !== null);
    }
}
