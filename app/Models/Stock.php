<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    protected $fillable = ['product_id', 'period_month', 'opening_stock', 'closing_stock'];

    protected $casts = [
        'period_month' => 'date',
        'opening_stock' => 'float',
        'closing_stock' => 'float',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getAverageStockAttribute(): float
    {
        return ((float) $this->opening_stock + (float) $this->closing_stock) / 2;
    }
}
