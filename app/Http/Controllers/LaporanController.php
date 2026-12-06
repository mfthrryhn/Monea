<?php

namespace App\Http\Controllers;

use App\Models\BudgetAllocation;
use App\Models\MonthlyBudget;
use App\Models\Transaction;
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
    private const PALET_WARNA = ['#2878D0', '#16A34A', '#F59E0B', '#8B5CF6', '#EF4444', '#0D9488'];

    public function index(Request $request): View
    {
        $data = $this->siapkanData($request);

        $data['transaksi'] = $this->queryTransaksi($data['periode'])
            ->paginate(10)
            ->withQueryString();

        return view('laporan.index', $data);
    }

    public function expenses(Request $request): View
    {
        $data = $this->siapkanData($request);

        $data['transaksi'] = $this->queryTransaksi($data['periode'])
            ->where('jenis', 'pengeluaran')
            ->paginate(15)
            ->withQueryString();

        return view('laporan.expenses', $data);
    }

    public function transactions(Request $request): View
    {
        $data = $this->siapkanData($request);

        $jenis = (string) $request->input('jenis', '');
        $pencarian = trim((string) $request->input('q', ''));

        $query = $this->queryTransaksi($data['periode']);

        if (in_array($jenis, ['pemasukan', 'pengeluaran', 'transfer'], true)) {
            $query->where('jenis', $jenis);
        }

        if ($pencarian !== '') {
            $query->where(function (Builder $query) use ($pencarian): void {
                $query->where('keterangan', 'like', '%'.$pencarian.'%')
                    ->orWhereHas('fromAllocation.category', function (Builder $query) use ($pencarian): void {
                        $query->where('nama', 'like', '%'.$pencarian.'%');
                    })
                    ->orWhereHas('toAllocation.category', function (Builder $query) use ($pencarian): void {
                        $query->where('nama', 'like', '%'.$pencarian.'%');
                    });
            });
        }

        $data['transaksi'] = $query->paginate(15)->withQueryString();
        $data['filterJenis'] = $jenis;
        $data['pencarian'] = $pencarian;

        return view('laporan.transactions', $data);
    }

    public function detail(Request $request): View
    {
        $data = $this->siapkanData($request);
        $data['transaksi'] = $this->queryTransaksi($data['periode'])->get();

        return view('laporan.detail', $data);
    }

    public function export(Request $request): Response
    {
        $data = $this->siapkanData($request);
        $data['transaksi'] = $this->queryTransaksi($data['periode'])->get();

        $pdf = Pdf::loadView('laporan.pdf', $data)->setPaper('a4');

        return $pdf->download('laporan-monea-'.$data['periode']->format('Y-m').'.pdf');
    }

    /**
     * @return Builder<Transaction>
     */
    private function queryTransaksi(Carbon $periode): Builder
    {
        return Transaction::query()
            ->with(['fromAllocation.category', 'toAllocation.category', 'savingsGoal'])
            ->where('user_id', auth()->id())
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
        $userId = (int) auth()->id();

        $ringkasan = Transaction::query()
            ->where('user_id', $userId)
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->selectRaw("
                COALESCE(SUM(CASE WHEN jenis = 'pemasukan' THEN nominal ELSE 0 END), 0) as pemasukan,
                COALESCE(SUM(CASE WHEN jenis = 'pengeluaran' THEN nominal ELSE 0 END), 0) as pengeluaran,
                COALESCE(SUM(CASE WHEN jenis = 'transfer' THEN nominal ELSE 0 END), 0) as transfer,
                COUNT(*) as jumlah,
                SUM(CASE WHEN jenis = 'pengeluaran' THEN 1 ELSE 0 END) as jumlah_pengeluaran
            ")
            ->first();

        $totalPemasukan = (float) ($ringkasan->pemasukan ?? 0);
        $totalPengeluaran = (float) ($ringkasan->pengeluaran ?? 0);
        $totalTransfer = (float) ($ringkasan->transfer ?? 0);
        $jumlahTransaksi = (int) ($ringkasan->jumlah ?? 0);
        $jumlahTransaksiPengeluaran = (int) ($ringkasan->jumlah_pengeluaran ?? 0);
        $saldoBersih = $totalPemasukan - $totalPengeluaran;

        $bulanLalu = $awal->copy()->subMonth();
        $pemasukanBulanLalu = (float) Transaction::query()
            ->where('user_id', $userId)
            ->where('jenis', 'pemasukan')
            ->whereBetween('tanggal', [
                $bulanLalu->copy()->startOfMonth()->toDateString(),
                $bulanLalu->copy()->endOfMonth()->toDateString(),
            ])
            ->sum('nominal');

        $anggaran = MonthlyBudget::query()
            ->with('allocations.category')
            ->where('user_id', $userId)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        return [
            'periode' => $periode,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'labelPeriode' => $awal->copy()->locale('id')->translatedFormat('j F Y')
                .' – '.$akhir->copy()->locale('id')->translatedFormat('j F Y'),
            'daftarBulan' => $this->daftarBulan(),
            'daftarTahun' => $this->daftarTahun($tahun),
            'anggaran' => $anggaran,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'totalTransfer' => $totalTransfer,
            'saldoBersih' => $saldoBersih,
            'rasioTabungan' => $totalPemasukan > 0 ? ($saldoBersih / $totalPemasukan) * 100 : 0.0,
            'persenPemasukan' => $pemasukanBulanLalu > 0
                ? (($totalPemasukan - $pemasukanBulanLalu) / $pemasukanBulanLalu) * 100
                : null,
            'jumlahTransaksi' => $jumlahTransaksi,
            'jumlahTransaksiPengeluaran' => $jumlahTransaksiPengeluaran,
            'chartBulan' => $this->chartEnamBulan($periode),
            'kategoriPengeluaran' => $this->kategoriTransaksi('pengeluaran', $awal, $akhir, $totalPengeluaran),
            'kategoriPemasukan' => $this->kategoriTransaksi('pemasukan', $awal, $akhir, $totalPemasukan),
            'realisasiBudget' => $this->realisasiBudget($anggaran, $awal, $akhir),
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
        $daftar = range($tahunSekarang - 5, $tahunSekarang + 1);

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

        $transaksi = Transaction::query()
            ->where('user_id', auth()->id())
            ->whereBetween('tanggal', [
                $bulanAwal->toDateString(),
                $periode->copy()->endOfMonth()->toDateString(),
            ])
            ->get(['jenis', 'nominal', 'tanggal'])
            ->groupBy(fn (Transaction $item): string => $item->tanggal->format('Y-m'));

        $labels = [];
        $pemasukan = [];
        $pengeluaran = [];

        foreach (range(0, 5) as $offset) {
            $bulan = $bulanAwal->copy()->addMonths($offset);
            $dataBulan = $transaksi->get($bulan->format('Y-m')) ?? collect();

            $labels[] = $bulan->copy()->locale('id')->translatedFormat('M Y');
            $pemasukan[] = (float) $dataBulan->where('jenis', 'pemasukan')->sum('nominal');
            $pengeluaran[] = (float) $dataBulan->where('jenis', 'pengeluaran')->sum('nominal');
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
    private function kategoriTransaksi(string $jenis, Carbon $awal, Carbon $akhir, float $total): Collection
    {
        $kolom = $jenis === 'pemasukan' ? 'to_allocation_id' : 'from_allocation_id';

        $baris = Transaction::query()
            ->where('transactions.user_id', auth()->id())
            ->where('transactions.jenis', $jenis)
            ->whereBetween('transactions.tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->whereNotNull('transactions.'.$kolom)
            ->join('budget_allocations', 'budget_allocations.id', '=', 'transactions.'.$kolom)
            ->join('categories', 'categories.id', '=', 'budget_allocations.category_id')
            ->selectRaw('categories.nama as nama, categories.warna as warna, SUM(transactions.nominal) as total')
            ->groupBy('categories.id', 'categories.nama', 'categories.warna')
            ->orderByDesc('total')
            ->get();

        return $baris->values()->map(function (Transaction $baris, int $index) use ($total): array {
            $nilai = (float) $baris->total;

            return [
                'nama' => (string) $baris->nama,
                'total' => $nilai,
                'persen' => $total > 0 ? ($nilai / $total) * 100 : 0.0,
                'warna' => $baris->warna ?: self::PALET_WARNA[$index % count(self::PALET_WARNA)],
            ];
        });
    }

    /**
     * @return Collection<int, array{nama: string, terpakai: float, batas: float, saldo: float, persen: float, status: string, lebih: float}>
     */
    private function realisasiBudget(?MonthlyBudget $anggaran, Carbon $awal, Carbon $akhir): Collection
    {
        if (! $anggaran || $anggaran->allocations->isEmpty()) {
            return collect();
        }

        $allocationIds = $anggaran->allocations->pluck('id');

        $terpakaiPerAlokasi = Transaction::query()
            ->where('user_id', auth()->id())
            ->where('jenis', 'pengeluaran')
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->whereIn('from_allocation_id', $allocationIds)
            ->selectRaw('from_allocation_id, SUM(nominal) as total')
            ->groupBy('from_allocation_id')
            ->pluck('total', 'from_allocation_id');

        return $anggaran->allocations
            ->map(function (BudgetAllocation $alokasi) use ($terpakaiPerAlokasi): array {
                $terpakai = (float) ($terpakaiPerAlokasi[$alokasi->id] ?? 0);
                $batas = (float) $alokasi->jumlah_alokasi;
                $persen = $batas > 0 ? ($terpakai / $batas) * 100 : 0.0;

                return [
                    'nama' => $alokasi->category?->nama ?? 'Tanpa kategori',
                    'terpakai' => $terpakai,
                    'batas' => $batas,
                    'saldo' => (float) $alokasi->saldo,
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
