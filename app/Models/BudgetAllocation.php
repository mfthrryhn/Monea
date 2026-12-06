<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BudgetAllocation extends Model
{
    protected $fillable = [
        'monthly_budget_id',
        'category_id',
        'jumlah_alokasi',
        'saldo',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_alokasi' => 'decimal:2',
            'saldo' => 'decimal:2',
        ];
    }

    // Alokasi terhubung dengan anggaran bulanan
    public function monthlyBudget(): BelongsTo
    {
        return $this->belongsTo(MonthlyBudget::class);
    }

    // Alokasi terhubung dengan kategori dompet
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Transaksi yang mengurangi saldo dompet
    public function outgoingTransactions(): HasMany
    {
        return $this->hasMany(
            Transaction::class,
            'from_allocation_id'
        );
    }

    // Transaksi yang menambah saldo dompet
    public function incomingTransactions(): HasMany
    {
        return $this->hasMany(
            Transaction::class,
            'to_allocation_id'
        );
    }
}

