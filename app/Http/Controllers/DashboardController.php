<?php

namespace App\Http\Controllers;

use App\Models\MonthlyBudget;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Mengambil anggaran bulan ini beserta dompet dan kategorinya.
        $monthlyBudget = MonthlyBudget::with('allocations.category')
            ->where('user_id', $userId)
            ->where('bulan', now()->month)
            ->where('tahun', now()->year)
            ->first();

        // Mengambil semua dompet dari anggaran bulan ini.
        $wallets = $monthlyBudget
            ? $monthlyBudget->allocations
            : collect();

        // Total saldo seluruh dompet.
        $totalSaldo = $wallets->sum('saldo');

        // Mengambil transaksi bulan ini milik pengguna yang sedang login.
        $transactions = Transaction::with([
                'fromAllocation.category',
                'toAllocation.category'
            ])
            ->where('user_id', $userId)
            ->whereBetween('tanggal', [
                now()->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString()
            ])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        // Menghitung pemasukan dan pengeluaran.
        $totalPemasukan = $transactions
            ->where('jenis', 'pemasukan')
            ->sum('nominal');

        $totalPengeluaran = $transactions
            ->where('jenis', 'pengeluaran')
            ->sum('nominal');

        // Mengelompokkan pengeluaran berdasarkan kategori dompet.
        $expenseByCategory = $transactions
            ->where('jenis', 'pengeluaran')
            ->groupBy(function ($transaction) {
                return $transaction->fromAllocation?->category?->nama
                    ?? 'Lainnya';
            })
            ->map(function ($items) {
                return $items->sum('nominal');
            });

        // Mengambil enam transaksi terbaru.
        $recentTransactions = $transactions->take(6);

        return view('dashboard', [
            'monthlyBudget' => $monthlyBudget,
            'wallets' => $wallets,
            'totalAnggaran' => $monthlyBudget?->total_uang ?? 0,
            'totalSaldo' => $totalSaldo,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'recentTransactions' => $recentTransactions,
            'expenseLabels' => $expenseByCategory->keys()->values(),
            'expenseValues' => $expenseByCategory->values(),
        ]);
    }
}
