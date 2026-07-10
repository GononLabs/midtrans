<?php

declare(strict_types=1);

namespace Gonon\Midtrans\Collections;

use Gonon\Core\Collections\AbstractCollection;
use Gonon\Midtrans\DTO\Shared\ItemDetails;

/**
 * @extends AbstractCollection<int, ItemDetails>
 */
final readonly class ItemCollection extends AbstractCollection
{
    /**
     * @param  array<int, ItemDetails>  $items
     */
    public function __construct(array $items = [])
    {
        parent::__construct($items);
    }
}
