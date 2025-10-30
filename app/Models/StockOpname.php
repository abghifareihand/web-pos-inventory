<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpname extends Model
{
    protected $fillable = [
        'product_id',
        'system_stock',
        'physical_stock',
        'difference',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
