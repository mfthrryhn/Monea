<?php

namespace App\Http\Controllers;

use App\Models\BudgetAllocation;
use App\Models\Transaction;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    // Menampilkan riwayat transaksi pengguna.
    public function index(): View
    {
        $transactions = Transaction::query()
            ->where('user_id', auth()->id())
            ->with(['fromAllocation.category', 'toAllocation.category'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    // Menampilkan form tambah transaksi.
    public function create(): View
    {
        $user = auth()->user()->fresh();
        $saldoUtama = (float) $user->saldo_utama;

        $wallets = BudgetAllocation::query()
            ->whereHas('monthlyBudget', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('status', 'aktif');
            })
            ->with(['category', 'monthlyBudget'])
            ->get()
            ->sortBy(fn (BudgetAllocation $allocation) => $allocation->category->nama ?? '')
            ->values();

        return view('transactions.create', compact('saldoUtama', 'wallets'));
    }

    // Menyimpan transaksi baru dan memperbarui saldo terkait.
    public function store(Request $request): RedirectResponse
    {
        $userId = auth()->id();

        $validated = $request->validate([
            'jenis' => ['required', Rule::in(['pemasukan', 'pengeluaran', 'transfer'])],
            'from_allocation_id' => [
                'nullable',
                'integer',
                Rule::exists('budget_allocations', 'id'),
                'required_if:jenis,pengeluaran,transfer',
            ],
            'to_allocation_id' => [
                'nullable',
                'integer',
                Rule::exists('budget_allocations', 'id'),
                'required_if:jenis,transfer',
                'different:from_allocation_id',
            ],
            'nominal' => ['required', 'numeric', 'min:1'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'jenis.required' => 'Jenis transaksi wajib dipilih.',
            'jenis.in' => 'Jenis transaksi tidak valid.',
            'from_allocation_id.required_if' => 'Dompet asal wajib dipilih untuk transaksi ini.',
            'from_allocation_id.exists' => 'Dompet asal tidak valid.',
            'to_allocation_id.required_if' => 'Dompet tujuan wajib dipilih untuk transfer.',
            'to_allocation_id.exists' => 'Dompet tujuan tidak valid.',
            'to_allocation_id.different' => 'Dompet tujuan harus berbeda dari dompet asal.',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.numeric' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal minimal Rp1.',
            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ]);

        $jenis = $validated['jenis'];
        $nominal = round((float) $validated['nominal'], 2);
        $fromId = $jenis === 'pemasukan' ? null : ($validated['from_allocation_id'] ?? null);
        $toId = $jenis === 'transfer' ? ($validated['to_allocation_id'] ?? null) : null;
        $keterangan = isset($validated['keterangan']) ? trim((string) $validated['keterangan']) : null;
        $keterangan = $keterangan === '' ? null : $keterangan;

        try {
            DB::transaction(function () use ($userId, $jenis, $nominal, $fromId, $toId, $validated, $keterangan): void {
                $user = User::whereKey($userId)->lockForUpdate()->firstOrFail();

                $fromAllocation = null;
                $toAllocation = null;

                // Kunci dompet dengan urutan ID tetap untuk mencegah deadlock.
                $idsToLock = collect([$fromId, $toId])->filter()->unique()->sort()->values();
                $lockedAllocations = $idsToLock->isEmpty()
                    ? collect()
                    : BudgetAllocation::query()
                        ->whereIn('id', $idsToLock)
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

                if ($fromId) {
                    $fromAllocation = $lockedAllocations->get($fromId);
                    if (! $fromAllocation || $fromAllocation->monthlyBudget()->where('user_id', $userId)->doesntExist()) {
                        throw new \RuntimeException('Dompet asal tidak ditemukan atau tidak valid.');
                    }
                }

                if ($toId) {
                    $toAllocation = $lockedAllocations->get($toId);
                    if (! $toAllocation || $toAllocation->monthlyBudget()->where('user_id', $userId)->doesntExist()) {
                        throw new \RuntimeException('Dompet tujuan tidak ditemukan atau tidak valid.');
                    }
                }

                if ($jenis === 'pemasukan') {
                    $user->saldo_utama = round((float) $user->saldo_utama + $nominal, 2);
                    $user->save();
                }

                if ($jenis === 'pengeluaran') {
                    $saldoDompet = round((float) $fromAllocation->saldo, 2);
                    if ($nominal > $saldoDompet) {
                        throw new \RuntimeException('Saldo dompet asal tidak mencukupi untuk pengeluaran ini.');
                    }

                    $fromAllocation->saldo = round($saldoDompet - $nominal, 2);
                    $fromAllocation->save();
                }

                if ($jenis === 'transfer') {
                    $saldoAsal = round((float) $fromAllocation->saldo, 2);
                    if ($nominal > $saldoAsal) {
                        throw new \RuntimeException('Saldo dompet asal tidak mencukupi untuk transfer ini.');
                    }

                    $fromAllocation->saldo = round($saldoAsal - $nominal, 2);
                    $toAllocation->saldo = round((float) $toAllocation->saldo + $nominal, 2);

                    $fromAllocation->save();
                    $toAllocation->save();
                }

                Transaction::create([
                    'user_id' => $userId,
                    'from_allocation_id' => $fromId,
                    'to_allocation_id' => $toId,
                    'jenis' => $jenis,
                    'nominal' => $nominal,
                    'tanggal' => $validated['tanggal'],
                    'keterangan' => $keterangan,
                ]);
            });
        } catch (\RuntimeException $exception) {
            return back()->withInput()->withErrors([
                'nominal' => $exception->getMessage(),
            ]);
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    // Mengunduh kwitansi transaksi dalam format PDF.
    public function kwitansi(int $id)
    {
        $transaksi = Transaction::query()
            ->where('user_id', auth()->id())
            ->with(['user', 'fromAllocation.category', 'toAllocation.category'])
            ->findOrFail($id);

        $nomorKwitansi = 'KWT-'.$transaksi->tanggal->format('Ymd').'-'.str_pad((string) $transaksi->id, 5, '0', STR_PAD_LEFT);

        $pdf = Pdf::loadView('transactions.pdf.kwitansi', [
            'transaksi' => $transaksi,
            'nomorKwitansi' => $nomorKwitansi,
        ])->setPaper('a4', 'portrait');

        return $pdf->download($nomorKwitansi.'.pdf');
    }
}
