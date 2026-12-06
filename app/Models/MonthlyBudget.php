<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonthlyBudget extends Model
{
    protected $fillable = [
        'user_id',
        'bulan',
        'tahun',
        'total_uang',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_uang' => 'decimal:2',
        ];
    }

    // Anggaran dimiliki oleh seorang pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Anggaran memiliki banyak alokasi dompet
    public function allocations(): HasMany
    {
        return $this->hasMany(BudgetAllocation::class);
    }
}

