<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['customer_name', 'items', 'total'])]
class Transaction extends Model
{
    /**
     * Items are a snapshot of the cart at checkout, so later price changes don't alter old receipts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'items' => 'array',
        ];
    }
}
