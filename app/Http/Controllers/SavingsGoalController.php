<?php

namespace App\Http\Controllers;

use App\Models\BudgetAllocation;
use App\Models\MonthlyBudget;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class SavingsGoalController extends Controller
{
    // Menampilkan daftar target tabungan
    public function index()
    {
        $goals = SavingsGoal::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('savings.index', compact('goals'));
    }

    // Menampilkan form tambah target
    public function create()
    {
        return view('savings.create');
    }

    // Menyimpan target tabungan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_target' => 'required|string|max:255',
            'target_nominal' => 'required|numeric|min:1',
            'tanggal_target' => 'nullable|date|after_or_equal:today',
        ], [
            'nama_target.required' => 'Nama target harus diisi.',
            'target_nominal.required' => 'Nominal target harus diisi.',
            'target_nominal.min' => 'Nominal target minimal Rp1.',
            'tanggal_target.after_or_equal' => 'Tanggal target tidak boleh sebelum hari ini.',
        ]);

        SavingsGoal::create([
            'user_id' => auth()->id(),
            'nama_target' => $validated['nama_target'],
            'target_nominal' => $validated['target_nominal'],
            'terkumpul' => 0,
            'tanggal_target' => $validated['tanggal_target'] ?? null,
            'status' => 'aktif',
        ]);

        return redirect()
            ->route('savings.index')
            ->with('success', 'Target tabungan berhasil dibuat.');
    }

    // Menampilkan detail target dan riwayat setoran
    public function show($id)
    {
        $userId = auth()->id();

        $goal = SavingsGoal::where('user_id', $userId)
            ->findOrFail($id);

        $transactions = Transaction::where('user_id', $userId)
            ->where('savings_goal_id', $goal->id)
            ->where('jenis', 'pengeluaran')
            ->latest('tanggal')
            ->latest('id')
            ->get();

        return view('savings.show', compact(
            'goal',
            'transactions'
        ));
    }

    // Mengunduh kwitansi PDF setoran tabungan
    public function kwitansiSetoran($id)
    {
        $transaction = Transaction::with([
            'fromAllocation.category',
        ])
            ->where('user_id', auth()->id())
            ->whereNotNull('savings_goal_id')
            ->where('jenis', 'pengeluaran')
            ->findOrFail($id);

        $goal = SavingsGoal::where('user_id', auth()->id())
            ->findOrFail($transaction->savings_goal_id);

        $pengguna = auth()->user();

        $nomorKwitansi = 'MNE-SETOR-' .
            $transaction->tanggal->format('Ymd') . '-' .
            str_pad($transaction->id, 6, '0', STR_PAD_LEFT);

        $pdf = Pdf::loadView('savings.pdf.kwitansi-setoran', compact(
            'transaction',
            'goal',
            'pengguna',
            'nomorKwitansi'
        ));

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download(
            'kwitansi-setoran-' . $transaction->id . '.pdf'
        );
    }

    // Menampilkan form tambah setoran
    public function contributeForm($id)
    {
        $goal = SavingsGoal::where('user_id', auth()->id())
            ->findOrFail($id);

        if ($goal->status === 'tercapai') {
            return redirect()
                ->route('savings.show', $goal->id)
                ->with('success', 'Target tabungan ini sudah tercapai.');
        }

        $budget = MonthlyBudget::with('allocations.category')
            ->where('user_id', auth()->id())
            ->where('bulan', now()->month)
            ->where('tahun', now()->year)
            ->first();

        $wallets = $budget
            ? $budget->allocations
            : collect();

        return view('savings.contribute', compact(
            'goal',
            'wallets'
        ));
    }

    // Memproses setoran tabungan
    public function contribute(Request $request, $id)
    {
        $validated = $request->validate([
            'allocation_id' => 'required|integer',
            'nominal' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'allocation_id.required' => 'Pilih dompet sumber.',
            'nominal.required' => 'Nominal setoran harus diisi.',
            'nominal.min' => 'Setoran minimal Rp1.',
            'tanggal.required' => 'Tanggal setoran harus diisi.',
        ]);

        $userId = auth()->id();

        DB::transaction(function () use ($validated, $id, $userId) {

            // Mengunci target tabungan
            $goal = SavingsGoal::where('id', $id)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($goal->status === 'tercapai') {
                throw ValidationException::withMessages([
                    'nominal' => 'Target tabungan ini sudah tercapai.',
                ]);
            }

            // Mengambil dompet milik pengguna pada bulan berjalan
            $wallet = BudgetAllocation::where('id', $validated['allocation_id'])
                ->whereHas('monthlyBudget', function ($query) use ($userId) {
                    $query->where('user_id', $userId)
                        ->where('bulan', now()->month)
                        ->where('tahun', now()->year);
                })
                ->lockForUpdate()
                ->first();

            if (!$wallet) {
                throw ValidationException::withMessages([
                    'allocation_id' => 'Dompet tidak ditemukan.',
                ]);
            }

            $nominal = (float) $validated['nominal'];
            $saldo = (float) $wallet->saldo;
            $target = (float) $goal->target_nominal;
            $terkumpul = (float) $goal->terkumpul;

            // Memastikan saldo dompet mencukupi
            if ($nominal > $saldo) {
                throw ValidationException::withMessages([
                    'nominal' => 'Saldo dompet tidak mencukupi.',
                ]);
            }

            // Memastikan setoran tidak melebihi target
            $sisaTarget = $target - $terkumpul;

            if ($nominal > $sisaTarget) {
                throw ValidationException::withMessages([
                    'nominal' => 'Setoran melebihi sisa target tabungan. Sisa target: Rp ' .
                        number_format($sisaTarget, 0, ',', '.'),
                ]);
            }

            // Mengurangi saldo dompet
            $wallet->saldo = $saldo - $nominal;
            $wallet->save();

            // Menambahkan saldo tabungan
            $goal->terkumpul = $terkumpul + $nominal;

            // Mengubah status jika target tercapai
            if ((float) $goal->terkumpul >= $target) {
                $goal->status = 'tercapai';
            }

            $goal->save();

            // Mencatat transaksi setoran dan menghubungkannya dengan target
            $transaction = new Transaction();

            $transaction->user_id = $userId;
            $transaction->from_allocation_id = $wallet->id;
            $transaction->to_allocation_id = null;
            $transaction->savings_goal_id = $goal->id;
            $transaction->jenis = 'pengeluaran';
            $transaction->nominal = $nominal;
            $transaction->tanggal = $validated['tanggal'];
            $transaction->keterangan = $validated['keterangan']
                ?: 'Setoran tabungan: ' . $goal->nama_target;

            $transaction->save();
        });

        return redirect()
            ->route('savings.show', $id)
            ->with('success', 'Setoran tabungan berhasil ditambahkan.');
    }
}