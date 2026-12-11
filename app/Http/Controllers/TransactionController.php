<?php

namespace App\Http\Controllers;

use App\Models\BudgetAllocation;
use App\Models\MonthlyBudget;
use App\Models\Transaction;
use App\Models\User;
use App\Services\MonthlyBudgetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    // Mengambil dompet dari anggaran bulan berjalan yang masih aktif.
    private function getWallets()
    {
        $budget = MonthlyBudget::with('allocations.category')
            ->where('user_id', auth()->id())
            ->where('bulan', now()->month)
            ->where('tahun', now()->year)
            ->where('status', 'aktif')
            ->first();

        return $budget ? $budget->allocations : collect();
    }

    // Menampilkan daftar riwayat transactions.
    public function index()
    {
        $transactions = Transaction::with([
                'fromAllocation.category',
                'toAllocation.category'
            ])
            ->where('user_id', auth()->id())
            ->latest('tanggal')
            ->latest('id')
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    // Menampilkan halaman tambah transactions.
    public function create(MonthlyBudgetService $budgetService)
    {
        $budgetService->closeExpiredBudgets(auth()->id());

        $wallets = $this->getWallets();
        $saldoUtama = auth()->user()->fresh()->saldo_utama;

        return view('transactions.create', compact(
            'wallets',
            'saldoUtama'
        ));
    }

    // Mengunduh kwitansi transactions dalam bentuk PDF.
    public function kwitansi($id)
    {
        $transaction = Transaction::with([
                'fromAllocation.category',
                'toAllocation.category'
            ])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        $pengguna = auth()->user();

        $nomorKwitansi = 'MNE-' .
            $transaction->tanggal->format('Ymd') . '-' .
            str_pad($transaction->id, 6, '0', STR_PAD_LEFT);

        $pdf = Pdf::loadView('transactions.pdf.kwitansi', compact(
            'transaction',
            'pengguna',
            'nomorKwitansi'
        ));

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download(
            'kwitansi-transactions-' . $transaction->id . '.pdf'
        );
    }

    // Menyimpan transactions.
    public function store(
        Request $request,
        MonthlyBudgetService $budgetService
    ) {
        $validated = $request->validate([
            'jenis' => 'required|in:pemasukan,pengeluaran,transfer',
            'from_allocation_id' => 'nullable|integer',
            'to_allocation_id' => 'nullable|integer',
            'nominal' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'jenis.required' => 'Jenis transactions harus dipilih.',
            'jenis.in' => 'Jenis transactions tidak valid.',
            'nominal.required' => 'Nominal harus diisi.',
            'nominal.numeric' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal minimal Rp1.',
            'tanggal.required' => 'Tanggal transactions harus diisi.',
            'tanggal.date' => 'Tanggal transactions tidak valid.',
        ]);

        $jenis = $validated['jenis'];
        $userId = auth()->id();

        // Pemasukan tidak membutuhkan dompet.
        if ($jenis === 'pemasukan') {
            $validated['from_allocation_id'] = null;
            $validated['to_allocation_id'] = null;
        }

        // Pengeluaran membutuhkan dompet asal.
        if (
            $jenis === 'pengeluaran' &&
            empty($validated['from_allocation_id'])
        ) {
            throw ValidationException::withMessages([
                'from_allocation_id' => 'Pilih dompet sumber pengeluaran.',
            ]);
        }

        // Transfer membutuhkan dompet asal dan tujuan.
        if ($jenis === 'transfer') {
            if (
                empty($validated['from_allocation_id']) ||
                empty($validated['to_allocation_id'])
            ) {
                throw ValidationException::withMessages([
                    'from_allocation_id' => 'Pilih dompet asal dan tujuan transfer.',
                ]);
            }

            if (
                (int) $validated['from_allocation_id'] ===
                (int) $validated['to_allocation_id']
            ) {
                throw ValidationException::withMessages([
                    'to_allocation_id' => 'Dompet asal dan tujuan harus berbeda.',
                ]);
            }
        }

        // Tutup anggaran lama sebelum memproses transactions baru.
        $budgetService->closeExpiredBudgets($userId);

        DB::transaction(function () use (
            $validated,
            $jenis,
            $userId
        ) {
            $user = User::whereKey($userId)
                ->lockForUpdate()
                ->firstOrFail();

            $from = null;
            $to = null;

            // Ambil dompet asal untuk pengeluaran dan transfer.
            if (in_array($jenis, ['pengeluaran', 'transfer'])) {
                $from = BudgetAllocation::whereKey(
                        $validated['from_allocation_id']
                    )
                    ->whereHas('monthlyBudget', function ($query) use ($userId) {
                        $query->where('user_id', $userId)
                            ->where('bulan', now()->month)
                            ->where('tahun', now()->year)
                            ->where('status', 'aktif');
                    })
                    ->lockForUpdate()
                    ->first();

                if (!$from) {
                    throw ValidationException::withMessages([
                        'from_allocation_id' => 'Dompet asal tidak ditemukan atau anggarannya sudah selesai.',
                    ]);
                }
            }

            // Ambil dompet tujuan untuk transfer.
            if ($jenis === 'transfer') {
                $to = BudgetAllocation::whereKey(
                        $validated['to_allocation_id']
                    )
                    ->whereHas('monthlyBudget', function ($query) use ($userId) {
                        $query->where('user_id', $userId)
                            ->where('bulan', now()->month)
                            ->where('tahun', now()->year)
                            ->where('status', 'aktif');
                    })
                    ->lockForUpdate()
                    ->first();

                if (!$to) {
                    throw ValidationException::withMessages([
                        'to_allocation_id' => 'Dompet tujuan tidak ditemukan atau anggarannya sudah selesai.',
                    ]);
                }
            }

            // Transfer hanya boleh dilakukan dalam anggaran yang sama.
            if (
                $jenis === 'transfer' &&
                (int) $from->monthly_budget_id !==
                (int) $to->monthly_budget_id
            ) {
                throw ValidationException::withMessages([
                    'to_allocation_id' => 'Transfer hanya dapat dilakukan antar dompet dalam anggaran bulan yang sama.',
                ]);
            }

            $nominal = round((float) $validated['nominal'], 2);

            // Pemasukan menambah Saldo Utama.
            if ($jenis === 'pemasukan') {
                $user->saldo_utama = round(
                    (float) $user->saldo_utama + $nominal,
                    2
                );

                $user->save();
            }

            // Pengeluaran mengurangi saldo dompet asal.
            if ($jenis === 'pengeluaran') {
                if ((float) $from->saldo < $nominal) {
                    throw ValidationException::withMessages([
                        'nominal' => 'Saldo dompet tidak mencukupi.',
                    ]);
                }

                $from->saldo = round(
                    (float) $from->saldo - $nominal,
                    2
                );

                $from->save();
            }

            // Transfer memindahkan saldo antar dompet.
            if ($jenis === 'transfer') {
                if ((float) $from->saldo < $nominal) {
                    throw ValidationException::withMessages([
                        'nominal' => 'Saldo dompet asal tidak mencukupi.',
                    ]);
                }

                $from->saldo = round(
                    (float) $from->saldo - $nominal,
                    2
                );

                $to->saldo = round(
                    (float) $to->saldo + $nominal,
                    2
                );

                $from->save();
                $to->save();
            }

            // Simpan riwayat transactions.
            Transaction::create([
                'user_id' => $userId,
                'from_allocation_id' => $from?->id,
                'to_allocation_id' => $to?->id,
                'jenis' => $jenis,
                'nominal' => $nominal,
                'tanggal' => $validated['tanggal'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        $pesan = $jenis === 'pemasukan'
            ? 'Pemasukan berhasil ditambahkan ke Saldo Utama.'
            : ($jenis === 'pengeluaran'
                ? 'Pengeluaran berhasil disimpan dan saldo dompet telah diperbarui.'
                : 'Transfer antar dompet berhasil dilakukan.');

        return redirect()
            ->route('transactions.index')
            ->with('success', $pesan);
    }
}
