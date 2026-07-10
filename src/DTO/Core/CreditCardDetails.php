<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Core;

use Gonon\Core\DTO\AbstractData;

final readonly class CreditCardDetails extends AbstractData
{
    public function __construct(
        public string $tokenId,
        public ?bool $secure = null,
        public ?string $bank = null,
        public ?bool $authentication = null,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            tokenId: isset($data['token_id']) && is_string($data['token_id']) ? $data['token_id'] : '',
            secure: isset($data['secure']) && is_bool($data['secure']) ? $data['secure'] : null,
            bank: isset($data['bank']) && is_string($data['bank']) ? $data['bank'] : null,
            authentication: isset($data['authentication']) && is_bool($data['authentication']) ? $data['authentication'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'token_id' => $this->tokenId,
            'secure' => $this->secure,
            'bank' => $this->bank,
            'authentication' => $this->authentication,
        ], fn ($value) => $value !== null);
    }
}
