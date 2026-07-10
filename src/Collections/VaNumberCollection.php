<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Collections;

use Gonon\Core\Collections\AbstractCollection;
use Gonon\Midtrans\DTO\Notification\VaNumber;

/**
 * @extends AbstractCollection<int, VaNumber>
 */
final readonly class VaNumberCollection extends AbstractCollection
{
    /**
     * @param  array<int, VaNumber>  $items
     */
    public function __construct(array $items = [])
    {
        parent::__construct($items);
    }
}
