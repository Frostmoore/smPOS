<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'register_id',
        'store_id',
        'operator_id',
        'opened_at',
        'closed_at',
        'opening_balance',
        'closing_balance',
        'expected_cash',
        'difference',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'opened_at'       => 'datetime',
            'closed_at'       => 'datetime',
            'opening_balance' => 'decimal:2',
            'closing_balance' => 'decimal:2',
            'expected_cash'   => 'decimal:2',
            'difference'      => 'decimal:2',
        ];
    }

    public function register(): BelongsTo
    {
        return $this->belongsTo(CashRegister::class, 'register_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(CashMovement::class, 'session_id');
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'session_id');
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    /** Calcola il totale cassa atteso in base ai movimenti */
    public function calculateExpectedCash(): float
    {
        $inTypes  = ['opening', 'sale_in', 'cash_in'];
        $outTypes = ['closing', 'sale_refund', 'cash_out', 'supplier_payment'];

        $in  = $this->movements()->whereIn('type', $inTypes)->sum('amount');
        $out = $this->movements()->whereIn('type', $outTypes)->sum('amount');

        return round($in - $out, 2);
    }
}
