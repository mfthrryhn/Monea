<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingsGoal extends Model
{
    protected $fillable = [
        'user_id',
        'nama_target',
        'target_nominal',
        'terkumpul',
        'tanggal_target',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'target_nominal' => 'decimal:2',
            'terkumpul' => 'decimal:2',
            'tanggal_target' => 'date',
        ];
    }

    // Target tabungan dimiliki oleh seorang pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
