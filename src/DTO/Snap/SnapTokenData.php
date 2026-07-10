<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Snap;

use Gonon\Midtrans\DTO\BaseResponse;

final readonly class SnapTokenData extends BaseResponse
{
    public function __construct(
        public string $token,
        public string $redirectUrl,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            token: isset($data['token']) && is_string($data['token']) ? $data['token'] : '',
            redirectUrl: isset($data['redirect_url']) && is_string($data['redirect_url']) ? $data['redirect_url'] : '',
        );
    }

    public function toArray(): array
    {
        return [
            'token' => $this->token,
            'redirect_url' => $this->redirectUrl,
        ];
    }
}
