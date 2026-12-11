<?php

namespace App\Services;

use App\Models\MonthlyBudget;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MonthlyBudgetService
{
    /**
     * Menutup anggaran yang periodenya sudah berlalu.
     * Sisa seluruh dompet dikembalikan ke Saldo Utama.
     */
    public function closeExpiredBudgets(int $userId): void
    {
        DB::transaction(function () use ($userId) {

            // Kunci data pengguna agar saldo tidak berubah bersamaan.
            $user = User::whereKey($userId)
                ->lockForUpdate()
                ->firstOrFail();

            $periodeSekarang = now()->year * 100 + now()->month;

            $budgets = MonthlyBudget::where('user_id', $user->id)
                ->where('status', 'aktif')
                ->whereRaw('(tahun * 100 + bulan) < ?', [$periodeSekarang])
                ->orderBy('tahun')
                ->orderBy('bulan')
                ->lockForUpdate()
                ->get();

            foreach ($budgets as $budget) {

                // Kunci anggaran dan dompetnya.
                $budget = MonthlyBudget::whereKey($budget->id)
                    ->lockForUpdate()
                    ->first();

                if (!$budget || $budget->status !== 'aktif') {
                    continue;
                }

                $totalSisa = $budget->allocations()
                    ->lockForUpdate()
                    ->get()
                    ->sum('saldo');

                // Kembalikan sisa saldo dompet ke Saldo Utama.
                $user->saldo_utama =
                    (float) $user->saldo_utama + (float) $totalSisa;

                $user->save();

                // Tandai selesai agar tidak dikembalikan dua kali.
                $budget->update([
                    'status' => 'selesai',
                ]);
            }
        });
    }
}