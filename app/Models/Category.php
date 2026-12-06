<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'icon',
        'warna',
    ];

    // Kategori dimiliki oleh seorang pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Kategori dapat digunakan pada banyak alokasi
    public function allocations(): HasMany
    {
        return $this->hasMany(BudgetAllocation::class);
    }
}

