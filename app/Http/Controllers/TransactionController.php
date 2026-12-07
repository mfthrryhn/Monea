<?php

namespace App\Http\Controllers;

use App\Models\BudgetAllocation;
use App\Models\MonthlyBudget;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    // Mengambil dompet dari anggaran bulan berjalan.
    private function getWallets()
    {
        $budget = MonthlyBudget::with('allocations.category')
            ->where('user_id', auth()->id())
            ->where('bulan', now()->month)
            ->where('tahun', now()->year)
            ->first();

        return $budget ? $budget->allocations : collect();
    }

    // Menampilkan daftar riwayat transaksi.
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

    // Menampilkan halaman tambah transaksi.
    public function create()
    {
        $wallets = $this->getWallets();

        return view('transactions.create', compact('wallets'));
    }

    // Menampilkan detail transaksi.
    public function show($id)
    {
        $transaction = Transaction::with([
                'fromAllocation.category',
                'toAllocation.category'
            ])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('transactions.show', compact('transaction'));
    }

    // Menyimpan transaksi.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:pemasukan,pengeluaran,transfer',
            'from_allocation_id' => 'nullable|integer',
            'to_allocation_id' => 'nullable|integer',
            'nominal' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'jenis.required' => 'Jenis transaksi harus dipilih.',
            'jenis.in' => 'Jenis transaksi tidak valid.',
            'nominal.required' => 'Nominal harus diisi.',
            'nominal.numeric' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal minimal Rp1.',
            'tanggal.required' => 'Tanggal transaksi harus diisi.',
            'tanggal.date' => 'Tanggal transaksi tidak valid.',
        ]);

        $jenis = $validated['jenis'];

        // Memastikan dompet sesuai dengan jenis transaksi.
        if ($jenis === 'pemasukan' && empty($validated['to_allocation_id'])) {
            throw ValidationException::withMessages([
                'to_allocation_id' => 'Pilih dompet tujuan pemasukan.',
            ]);
        }

        if ($jenis === 'pengeluaran' && empty($validated['from_allocation_id'])) {
            throw ValidationException::withMessages([
                'from_allocation_id' => 'Pilih dompet sumber pengeluaran.',
            ]);
        }

        if ($jenis === 'transfer') {
            if (
                empty($validated['from_allocation_id']) ||
                empty($validated['to_allocation_id'])
            ) {
                throw ValidationException::withMessages([
                    'from_allocation_id' => 'Pilih dompet asal dan tujuan transfer.',
                ]);
            }

            if ($validated['from_allocation_id'] == $validated['to_allocation_id']) {
                throw ValidationException::withMessages([
                    'to_allocation_id' => 'Dompet asal dan tujuan harus berbeda.',
                ]);
            }
        }

        $userId = auth()->id();

        DB::transaction(function () use ($validated, $jenis, $userId) {

            $from = null;
            $to = null;

            // Mengunci dan mengambil dompet asal jika diperlukan.
            if (in_array($jenis, ['pengeluaran', 'transfer'])) {
                $from = BudgetAllocation::whereKey(
                        $validated['from_allocation_id']
                    )
                    ->whereHas('monthlyBudget', function ($query) use ($userId) {
                        $query->where('user_id', $userId);
                    })
                    ->lockForUpdate()
                    ->first();

                if (!$from) {
                    throw ValidationException::withMessages([
                        'from_allocation_id' => 'Dompet asal tidak ditemukan.',
                    ]);
                }
            }

            // Mengunci dan mengambil dompet tujuan jika diperlukan.
            if (in_array($jenis, ['pemasukan', 'transfer'])) {
                $to = BudgetAllocation::whereKey(
                        $validated['to_allocation_id']
                    )
                    ->whereHas('monthlyBudget', function ($query) use ($userId) {
                        $query->where('user_id', $userId);
                    })
                    ->lockForUpdate()
                    ->first();

                if (!$to) {
                    throw ValidationException::withMessages([
                        'to_allocation_id' => 'Dompet tujuan tidak ditemukan.',
                    ]);
                }
            }

            // Transfer hanya boleh dilakukan dalam anggaran bulanan yang sama.
            if (
                $jenis === 'transfer' &&
                $from->monthly_budget_id !== $to->monthly_budget_id
            ) {
                throw ValidationException::withMessages([
                    'to_allocation_id' => 'Transfer hanya dapat dilakukan antar dompet dalam anggaran bulan yang sama.',
                ]);
            }

            $nominal = (float) $validated['nominal'];

            // Memastikan saldo cukup untuk pengeluaran atau transfer.
            if (
                in_array($jenis, ['pengeluaran', 'transfer']) &&
                (float) $from->saldo < $nominal
            ) {
                throw ValidationException::withMessages([
                    'nominal' => 'Saldo dompet tidak mencukupi.',
                ]);
            }

            // Memperbarui saldo dompet.
            if ($jenis === 'pemasukan') {
                $to->saldo = (float) $to->saldo + $nominal;
                $to->save();
            }

            if ($jenis === 'pengeluaran') {
                $from->saldo = (float) $from->saldo - $nominal;
                $from->save();
            }

            if ($jenis === 'transfer') {
                $from->saldo = (float) $from->saldo - $nominal;
                $to->saldo = (float) $to->saldo + $nominal;

                $from->save();
                $to->save();
            }

            // Menyimpan catatan transaksi.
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

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan dan saldo dompet telah diperbarui.');
    }
}
