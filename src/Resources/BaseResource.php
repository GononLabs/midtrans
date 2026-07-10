<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Resources;

use Gonon\Core\Contracts\ResourceInterface;
use Gonon\Midtrans\Client\MidtransClient;

abstract readonly class BaseResource implements ResourceInterface
{
    public function __construct(
        protected MidtransClient $client,
    ) {}
}
