<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_id',
        'product_name',
        'product_sku',
        'quantity',
        'unit_price',
        'vat_rate',
        'discount_percent',
        'line_subtotal',
        'line_discount',
        'line_taxable',
        'line_vat',
        'line_total',
    ];

    protected function casts(): array
    {
        return [
            'quantity'         => 'decimal:3',
            'unit_price'       => 'decimal:4',
            'vat_rate'         => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'line_subtotal'    => 'decimal:2',
            'line_discount'    => 'decimal:2',
            'line_taxable'     => 'decimal:2',
            'line_vat'         => 'decimal:2',
            'line_total'       => 'decimal:2',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Calcola tutti i valori di riga dato unit_price, qty, vat_rate, discount_percent */
    public static function calculateLines(float $unitPrice, float $qty, float $vatRate, float $discountPercent = 0): array
    {
        $lineSubtotal  = round($unitPrice * $qty, 2);
        $lineDiscount  = round($lineSubtotal * $discountPercent / 100, 2);
        $lineTaxable   = round($lineSubtotal - $lineDiscount, 2);
        $lineVat       = round($lineTaxable * $vatRate / 100, 2);
        $lineTotal     = round($lineTaxable + $lineVat, 2);

        return compact('lineSubtotal', 'lineDiscount', 'lineTaxable', 'lineVat', 'lineTotal');
    }
}
