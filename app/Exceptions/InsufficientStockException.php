<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    /** @param array<int, array{product_id:int, name:string, requested:int, available:int}> $issues */
    public function __construct(public readonly array $issues)
    {
        parent::__construct(__('Some products exceed the available stock. Please adjust your cart.'));
    }
}
