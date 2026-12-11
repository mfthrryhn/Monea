<?php

namespace App\Http\Controllers;

use App\Models\MonthlyBudget;
use App\Models\Transaction;
use App\Services\MonthlyBudgetService;

class DashboardController extends Controller
{
    public function index(MonthlyBudgetService $monthlyBudgetService)
    {
        $userId = auth()->id();

        // Menutup anggaran bulan sebelumnya jika masih aktif.
        // Sisa saldo dompet akan dikembalikan ke Saldo Utama.
        $monthlyBudgetService->closeExpiredBudgets($userId);

        // Mengambil data pengguna terbaru.
        $user = auth()->user()->fresh();

        // Saldo Utama pengguna.
        $saldoUtama = $user->saldo_utama ?? 0;

        // Mengambil anggaran bulan ini beserta dompet dan kategorinya.
        $monthlyBudget = MonthlyBudget::with('allocations.category')
            ->where('user_id', $userId)
            ->where('bulan', now()->month)
            ->where('tahun', now()->year)
            ->where('status', 'aktif')
            ->first();

        // Mengambil semua dompet dari anggaran bulan ini.
        $wallets = $monthlyBudget
            ? $monthlyBudget->allocations
            : collect();

        // Total saldo seluruh dompet bulan ini.
        $totalSaldoDompet = $wallets->sum('saldo');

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

        // Menghitung total pemasukan bulan ini.
        $totalPemasukan = $transactions
            ->where('jenis', 'pemasukan')
            ->sum('nominal');

        // Menghitung total pengeluaran bulan ini.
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

            // Data Saldo Utama.
            'saldoUtama' => $saldoUtama,

            // Total saldo seluruh dompet.
            'totalSaldoDompet' => $totalSaldoDompet,

            'totalAnggaran' => $monthlyBudget?->total_uang ?? 0,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,

            'recentTransactions' => $recentTransactions,
            'expenseLabels' => $expenseByCategory->keys()->values(),
            'expenseValues' => $expenseByCategory->values(),
        ]);
    }
}
