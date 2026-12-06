<?php

namespace App\Http\Controllers;

use App\Models\MonthlyBudget;

class WalletController extends Controller
{
    // Menampilkan dompet berdasarkan alokasi bulan ini
    public function index()
    {
        $userId = auth()->id();

        // Mengambil anggaran bulan dan tahun saat ini
        $budget = MonthlyBudget::with('allocations.category')
            ->where('user_id', $userId)
            ->where('bulan', now()->month)
            ->where('tahun', now()->year)
            ->first();

        $wallets = $budget
            ? $budget->allocations
            : collect();

        // Menghitung total alokasi dan saldo
        $totalAlokasi = $wallets->sum('jumlah_alokasi');
        $totalSaldo = $wallets->sum('saldo');
        $totalTerpakai = $totalAlokasi - $totalSaldo;

        return view('wallets.index', compact(
            'budget',
            'wallets',
            'totalAlokasi',
            'totalSaldo',
            'totalTerpakai'
        ));
    }
}
