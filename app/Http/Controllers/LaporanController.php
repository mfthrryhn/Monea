<?php

namespace App\Http\Controllers;

use App\Models\MonthlyBudget;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class LaporanController extends Controller
{
    // Menampilkan laporan pemasukan dan pengeluaran.
    public function index(Request $request): View
    {
        [$bulan, $tahun, $labelPeriode, $daftarBulan, $daftarTahun] = $this->resolvePeriode($request);
        $userId = auth()->id();

        $baseQuery = Transaction::query()
            ->where('user_id', $userId)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        $totalPemasukan = (float) (clone $baseQuery)->where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = (float) (clone $baseQuery)->where('jenis', 'pengeluaran')->sum('nominal');
        $saldoBersih = round($totalPemasukan - $totalPengeluaran, 2);

        $transaksi = (clone $baseQuery)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.index', compact(
            'bulan',
            'tahun',
            'labelPeriode',
            'daftarBulan',
            'daftarTahun',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoBersih',
            'transaksi'
        ));
    }

    // Menampilkan laporan alokasi bulanan.
    public function alokasi(Request $request): View
    {
        [$bulan, $tahun, $labelPeriode, $daftarBulan, $daftarTahun] = $this->resolvePeriode($request);
        $userId = auth()->id();

        $anggaran = MonthlyBudget::query()
            ->where('user_id', $userId)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->with(['allocations' => function ($query) {
                $query->with('category')
                    ->with(['outgoingTransactions' => function ($transactionQuery) {
                        $transactionQuery->where('jenis', 'pengeluaran')
                            ->orderByDesc('tanggal')
                            ->orderByDesc('id');
                    }])
                    ->orderBy('id');
            }])
            ->first();

        $totalAnggaran = (float) ($anggaran->total_uang ?? 0);
        $totalDialokasikan = (float) ($anggaran?->allocations->sum('jumlah_alokasi') ?? 0);
        $totalPengeluaran = (float) ($anggaran?->allocations->sum(fn ($allocation) => (float) $allocation->total_pengeluaran) ?? 0);
        $jumlahDompet = (int) ($anggaran?->allocations->count() ?? 0);

        $persenAlokasi = $totalAnggaran > 0 ? min(100, round(($totalDialokasikan / $totalAnggaran) * 100, 1)) : 0;
        $persenPengeluaran = $totalDialokasikan > 0 ? min(100, round(($totalPengeluaran / $totalDialokasikan) * 100, 1)) : 0;

        return view('laporan.alokasi', compact(
            'bulan',
            'tahun',
            'labelPeriode',
            'daftarBulan',
            'daftarTahun',
            'anggaran',
            'totalAnggaran',
            'totalDialokasikan',
            'totalPengeluaran',
            'jumlahDompet',
            'persenAlokasi',
            'persenPengeluaran'
        ));
    }

    // Mengekspor laporan pemasukan dan pengeluaran ke PDF.
    public function exportPemasukanPengeluaran(Request $request)
    {
        [$bulan, $tahun, $labelPeriode] = $this->resolvePeriode($request);
        $userId = auth()->id();

        $baseQuery = Transaction::query()
            ->where('user_id', $userId)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        $totalPemasukan = (float) (clone $baseQuery)->where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = (float) (clone $baseQuery)->where('jenis', 'pengeluaran')->sum('nominal');
        $saldoBersih = round($totalPemasukan - $totalPengeluaran, 2);

        $transaksi = (clone $baseQuery)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf.pemasukan-pengeluaran', [
            'labelPeriode' => $labelPeriode,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'saldoBersih' => $saldoBersih,
            'transaksi' => $transaksi,
        ])->setPaper('a4', 'portrait');

        $namaFile = 'laporan-pemasukan-pengeluaran-'.$tahun.'-'.str_pad((string) $bulan, 2, '0', STR_PAD_LEFT).'.pdf';

        return $pdf->download($namaFile);
    }

    // Mengekspor laporan alokasi bulanan ke PDF.
    public function exportAlokasi(Request $request)
    {
        [$bulan, $tahun, $labelPeriode] = $this->resolvePeriode($request);
        $userId = auth()->id();

        $anggaran = MonthlyBudget::query()
            ->where('user_id', $userId)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->with(['allocations' => function ($query) {
                $query->with('category')
                    ->with(['outgoingTransactions' => function ($transactionQuery) {
                        $transactionQuery->where('jenis', 'pengeluaran')
                            ->orderByDesc('tanggal')
                            ->orderByDesc('id');
                    }])
                    ->orderBy('id');
            }])
            ->first();

        $totalAnggaran = (float) ($anggaran->total_uang ?? 0);
        $totalDialokasikan = (float) ($anggaran?->allocations->sum('jumlah_alokasi') ?? 0);
        $totalPengeluaran = (float) ($anggaran?->allocations->sum(fn ($allocation) => (float) $allocation->total_pengeluaran) ?? 0);
        $jumlahDompet = (int) ($anggaran?->allocations->count() ?? 0);

        $pdf = Pdf::loadView('laporan.pdf.alokasi', [
            'labelPeriode' => $labelPeriode,
            'anggaran' => $anggaran,
            'totalAnggaran' => $totalAnggaran,
            'totalDialokasikan' => $totalDialokasikan,
            'totalPengeluaran' => $totalPengeluaran,
            'jumlahDompet' => $jumlahDompet,
        ])->setPaper('a4', 'portrait');

        $namaFile = 'laporan-alokasi-'.$tahun.'-'.str_pad((string) $bulan, 2, '0', STR_PAD_LEFT).'.pdf';

        return $pdf->download($namaFile);
    }

    // Menentukan periode laporan berdasarkan filter.
    private function resolvePeriode(Request $request): array
    {
        $bulan = (int) $request->integer('bulan', now()->month);
        $tahun = (int) $request->integer('tahun', now()->year);

        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }

        if ($tahun < 2020 || $tahun > 2100) {
            $tahun = now()->year;
        }

        $daftarBulan = collect(range(1, 12))
            ->mapWithKeys(fn (int $month) => [$month => Carbon::create(null, $month, 1)->locale('id')->translatedFormat('F')])
            ->all();

        $currentYear = (int) now()->year;
        $daftarTahun = collect(range($currentYear - 4, $currentYear + 1))->reverse()->values()->all();

        $labelPeriode = Carbon::create($tahun, $bulan, 1)->locale('id')->translatedFormat('F Y');

        return [$bulan, $tahun, $labelPeriode, $daftarBulan, $daftarTahun];
    }
}
