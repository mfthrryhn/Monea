<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Kategori;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class LaporanController extends Controller
{
    /**
     * Palet warna cadangan bila kategori tidak memiliki warna.
     *
     * @var list<string>
     */
    private const PALET_WARNA = ['#10B981', '#0EA5E9', '#F59E0B', '#8B5CF6', '#F43F5E'];

    public function index(Request $request): View
    {
        $data = $this->siapkanData($request);

        $data['transaksi'] = $this->queryTransaksi($data['periode'])
            ->paginate(10)
            ->withQueryString();

        return view('laporan.index', $data);
    }

    public function export(Request $request): Response
    {
        $data = $this->siapkanData($request);
        $data['transaksi'] = $this->queryTransaksi($data['periode'])->get();

        $pdf = Pdf::loadView('laporan.pdf', $data)->setPaper('a4');

        return $pdf->download('laporan-monea-'.$data['periode']->format('Y-m').'.pdf');
    }

    /**
     * @return Builder<Transaksi>
     */
    private function queryTransaksi(Carbon $periode): Builder
    {
        return Transaksi::query()
            ->with('kategori')
            ->whereBetween('tanggal', [
                $periode->copy()->startOfMonth()->toDateString(),
                $periode->copy()->endOfMonth()->toDateString(),
            ])
            ->orderByDesc('tanggal')
            ->orderByDesc('id');
    }

    /**
     * @return array<string, mixed>
     */
    private function siapkanData(Request $request): array
    {
        $periode = $this->tentukanPeriode($request);
        $awal = $periode->copy()->startOfMonth();
        $akhir = $periode->copy()->endOfMonth();
        $bulan = (int) $periode->month;
        $tahun = (int) $periode->year;

        $totalPemasukan = (float) Transaksi::query()
            ->where('tipe', 'pemasukan')
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->sum('jumlah');

        $totalPengeluaran = (float) Transaksi::query()
            ->where('tipe', 'pengeluaran')
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->sum('jumlah');

        $jumlahTransaksiPengeluaran = Transaksi::query()
            ->where('tipe', 'pengeluaran')
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->count();

        $bulanLalu = $awal->copy()->subMonth();
        $pemasukanBulanLalu = (float) Transaksi::query()
            ->where('tipe', 'pemasukan')
            ->whereBetween('tanggal', [
                $bulanLalu->copy()->startOfMonth()->toDateString(),
                $bulanLalu->copy()->endOfMonth()->toDateString(),
            ])
            ->sum('jumlah');

        $saldoBersih = $totalPemasukan - $totalPengeluaran;

        return [
            'periode' => $periode,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'labelPeriode' => $awal->copy()->locale('id')->translatedFormat('j M Y')
                .' – '.$akhir->copy()->locale('id')->translatedFormat('j M Y'),
            'daftarBulan' => $this->daftarBulan(),
            'daftarTahun' => $this->daftarTahun($tahun),
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'saldoBersih' => $saldoBersih,
            'rasioTabungan' => $totalPemasukan > 0 ? ($saldoBersih / $totalPemasukan) * 100 : 0.0,
            'persenPemasukan' => $pemasukanBulanLalu > 0
                ? (($totalPemasukan - $pemasukanBulanLalu) / $pemasukanBulanLalu) * 100
                : null,
            'jumlahTransaksiPengeluaran' => $jumlahTransaksiPengeluaran,
            'chartBulan' => $this->chartEnamBulan($periode),
            'kategoriPengeluaran' => $this->pengeluaranPerKategori($awal, $akhir, $totalPengeluaran),
            'realisasiBudget' => $this->realisasiBudget($bulan, $tahun),
        ];
    }

    private function tentukanPeriode(Request $request): Carbon
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $bulan = (int) ($validated['bulan'] ?? now()->month);
        $tahun = (int) ($validated['tahun'] ?? now()->year);

        return Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
    }

    /**
     * @return array<int, string>
     */
    private function daftarBulan(): array
    {
        $daftar = [];

        foreach (range(1, 12) as $bulan) {
            $daftar[$bulan] = Carbon::createFromDate(2000, $bulan, 1)
                ->locale('id')
                ->translatedFormat('F');
        }

        return $daftar;
    }

    /**
     * @return list<int>
     */
    private function daftarTahun(int $tahunTerpilih): array
    {
        $tahunSekarang = (int) now()->year;
        $daftar = range($tahunSekarang - 2, $tahunSekarang + 1);

        if (! in_array($tahunTerpilih, $daftar, true)) {
            $daftar[] = $tahunTerpilih;
        }

        sort($daftar);

        return $daftar;
    }

    /**
     * @return array{labels: list<string>, pemasukan: list<float>, pengeluaran: list<float>}
     */
    private function chartEnamBulan(Carbon $periode): array
    {
        $bulanAwal = $periode->copy()->startOfMonth()->subMonths(5);

        $transaksi = Transaksi::query()
            ->whereBetween('tanggal', [
                $bulanAwal->toDateString(),
                $periode->copy()->endOfMonth()->toDateString(),
            ])
            ->get(['tipe', 'jumlah', 'tanggal']);

        $labels = [];
        $pemasukan = [];
        $pengeluaran = [];

        foreach (range(0, 5) as $offset) {
            $bulan = $bulanAwal->copy()->addMonths($offset);

            $labels[] = $bulan->copy()->locale('id')->translatedFormat('M Y');
            $pemasukan[] = (float) $transaksi
                ->filter(fn (Transaksi $item): bool => $item->tipe === 'pemasukan' && $item->tanggal->isSameMonth($bulan))
                ->sum('jumlah');
            $pengeluaran[] = (float) $transaksi
                ->filter(fn (Transaksi $item): bool => $item->tipe === 'pengeluaran' && $item->tanggal->isSameMonth($bulan))
                ->sum('jumlah');
        }

        return [
            'labels' => $labels,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
        ];
    }

    /**
     * @return Collection<int, array{nama: string, total: float, persen: float, warna: string}>
     */
    private function pengeluaranPerKategori(Carbon $awal, Carbon $akhir, float $totalPengeluaran): Collection
    {
        $baris = Transaksi::query()
            ->selectRaw('kategori_id, SUM(jumlah) as total')
            ->where('tipe', 'pengeluaran')
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->groupBy('kategori_id')
            ->orderByDesc('total')
            ->get();

        $kategori = Kategori::query()
            ->whereIn('id', $baris->pluck('kategori_id'))
            ->get()
            ->keyBy('id');

        return $baris->values()->map(function ($baris, int $index) use ($kategori, $totalPengeluaran): array {
            $dataKategori = $kategori->get($baris->kategori_id);
            $total = (float) $baris->total;

            return [
                'nama' => $dataKategori?->nama ?? 'Tanpa kategori',
                'total' => $total,
                'persen' => $totalPengeluaran > 0 ? ($total / $totalPengeluaran) * 100 : 0.0,
                'warna' => $dataKategori?->warna ?: self::PALET_WARNA[$index % count(self::PALET_WARNA)],
            ];
        });
    }

    /**
     * @return Collection<int, array{nama: string, terpakai: float, batas: float, persen: float, status: string, lebih: float}>
     */
    private function realisasiBudget(int $bulan, int $tahun): Collection
    {
        $terpakaiPerKategori = Transaksi::query()
            ->selectRaw('kategori_id, SUM(jumlah) as total')
            ->where('tipe', 'pengeluaran')
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->groupBy('kategori_id')
            ->get()
            ->pluck('total', 'kategori_id');

        return Budget::query()
            ->with('kategori')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get()
            ->map(function (Budget $budget) use ($terpakaiPerKategori): array {
                $terpakai = (float) ($terpakaiPerKategori[$budget->kategori_id] ?? 0);
                $batas = (float) $budget->jumlah;
                $persen = $batas > 0 ? ($terpakai / $batas) * 100 : 0.0;

                return [
                    'nama' => $budget->kategori?->nama ?? 'Tanpa kategori',
                    'terpakai' => $terpakai,
                    'batas' => $batas,
                    'persen' => $persen,
                    'status' => match (true) {
                        $persen > 100 => 'merah',
                        $persen >= 70 => 'oranye',
                        default => 'hijau',
                    },
                    'lebih' => max(0.0, $terpakai - $batas),
                ];
            })
            ->sortByDesc('persen')
            ->values();
    }
}
