<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'session_id',
        'operator_id',
        'customer_id',
        'sale_number',
        'subtotal',
        'discount_amount',
        'discount_percent',
        'vat_breakdown',
        'total_taxable',
        'total_vat',
        'total',
        'payment_method',
        'status',
        'fiscal_receipt_number',
        'sdi_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'vat_breakdown'    => 'array',
            'subtotal'         => 'decimal:2',
            'discount_amount'  => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'total_taxable'    => 'decimal:2',
            'total_vat'        => 'decimal:2',
            'total'            => 'decimal:2',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(CashSession::class, 'session_id');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SalePayment::class);
    }

    public function fiscalReceipt(): HasOne
    {
        return $this->hasOne(FiscalReceipt::class);
    }

    /** Ricalcola i totali dai righe prodotto */
    public function recalculateTotals(): void
    {
        $items = $this->items;

        $subtotal     = $items->sum('line_subtotal');
        $vatBreakdown = [];

        foreach ($items as $item) {
            $rate = (string) $item->vat_rate;
            if (!isset($vatBreakdown[$rate])) {
                $vatBreakdown[$rate] = ['taxable' => 0, 'vat' => 0];
            }
            $vatBreakdown[$rate]['taxable'] += (float) $item->line_taxable;
            $vatBreakdown[$rate]['vat']     += (float) $item->line_vat;
        }

        $discountAmount = round($subtotal * $this->discount_percent / 100, 2);
        $totalTaxable   = $items->sum('line_taxable');
        $totalVat       = $items->sum('line_vat');

        $this->update([
            'subtotal'        => $subtotal,
            'discount_amount' => $discountAmount,
            'vat_breakdown'   => $vatBreakdown,
            'total_taxable'   => $totalTaxable,
            'total_vat'       => $totalVat,
            'total'           => $totalTaxable + $totalVat,
        ]);
    }
}
