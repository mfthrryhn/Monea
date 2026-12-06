<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'from_allocation_id',
        'to_allocation_id',
        'savings_goal_id',
        'jenis',
        'nominal',
        'tanggal',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'tanggal' => 'date',
        ];
    }

    // Transaksi dimiliki oleh seorang pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Dompet asal transaksi
    public function fromAllocation(): BelongsTo
    {
        return $this->belongsTo(
            BudgetAllocation::class,
            'from_allocation_id'
        );
    }

    // Dompet tujuan transaksi
    public function toAllocation(): BelongsTo
    {
        return $this->belongsTo(
            BudgetAllocation::class,
            'to_allocation_id'
        );
    }

    // Target tabungan yang berkaitan dengan transaksi
    public function savingsGoal(): BelongsTo
    {
        return $this->belongsTo(
            SavingsGoal::class,
            'savings_goal_id'
        );
    }
}
