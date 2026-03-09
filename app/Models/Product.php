<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'sku',
        'barcode',
        'description',
        'image',
        'purchase_price',
        'sale_price',
        'vat_rate',
        'unit',
        'stock_quantity',
        'track_stock',
        'min_stock_alert',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price'  => 'decimal:4',
            'sale_price'      => 'decimal:4',
            'vat_rate'        => 'decimal:2',
            'stock_quantity'  => 'integer',
            'track_stock'     => 'boolean',
            'active'          => 'boolean',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    /** Prezzo IVA inclusa */
    public function getPriceWithVatAttribute(): float
    {
        return round((float) $this->sale_price * (1 + (float) $this->vat_rate / 100), 2);
    }
}
