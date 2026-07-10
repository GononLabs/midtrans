<?php

declare(strict_types=1);

namespace Gonon\Midtrans\DTO\Core;

use Gonon\Core\DTO\AbstractData;

final readonly class BankTransferDetails extends AbstractData
{
    public function __construct(
        public string $bank,
        public ?string $vaNumber = null,
        public ?string $bcaSubCompanyCode = null,
    ) {}

    public static function fromArray(array $data): static
    {
        return new self(
            bank: isset($data['bank']) && is_string($data['bank']) ? $data['bank'] : '',
            vaNumber: isset($data['va_number']) && is_string($data['va_number']) ? $data['va_number'] : null,
            bcaSubCompanyCode: isset($data['bca_sub_company_code']) && is_string($data['bca_sub_company_code']) ? $data['bca_sub_company_code'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'bank' => $this->bank,
            'va_number' => $this->vaNumber,
            'bca_sub_company_code' => $this->bcaSubCompanyCode,
        ], fn ($value) => $value !== null);
    }
}
