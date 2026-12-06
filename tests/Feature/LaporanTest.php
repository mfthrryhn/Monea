<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_laporan_menampilkan_ringkasan_sesuai_periode(): void
    {
        $gaji = Kategori::factory()->create(['nama' => 'Gaji', 'tipe' => 'pemasukan']);
        $makanan = Kategori::factory()->create(['nama' => 'Makanan', 'tipe' => 'pengeluaran']);
        $belanja = Kategori::factory()->create(['nama' => 'Belanja', 'tipe' => 'pengeluaran']);

        Transaksi::factory()->create([
            'kategori_id' => $gaji->id,
            'tipe' => 'pemasukan',
            'jumlah' => 8_200_000,
            'keterangan' => 'Gaji bulanan',
            'tanggal' => '2026-12-01',
        ]);

        Transaksi::factory()->create([
            'kategori_id' => $makanan->id,
            'tipe' => 'pengeluaran',
            'jumlah' => 2_970_000,
            'keterangan' => 'Belanja makanan',
            'tanggal' => '2026-12-05',
        ]);

        Transaksi::factory()->create([
            'kategori_id' => $belanja->id,
            'tipe' => 'pengeluaran',
            'jumlah' => 780_000,
            'keterangan' => 'Belanja online',
            'tanggal' => '2026-12-06',
        ]);

        Budget::factory()->create([
            'kategori_id' => $belanja->id,
            'bulan' => 12,
            'tahun' => 2026,
            'jumlah' => 600_000,
        ]);

        $response = $this->get('/laporan?bulan=12&tahun=2026');

        $response->assertOk()
            ->assertSee('Analisis keuangan kamu.')
            ->assertSee('Rp 8.200.000')
            ->assertSee('Rp 3.750.000')
            ->assertSee('Rp 4.450.000')
            ->assertSee('54,3%')
            ->assertSee('Melebihi budget Rp 180.000');
    }

    public function test_filter_periode_tidak_menampilkan_transaksi_bulan_lain(): void
    {
        $kategori = Kategori::factory()->create(['nama' => 'Makanan', 'tipe' => 'pengeluaran']);

        Transaksi::factory()->create([
            'kategori_id' => $kategori->id,
            'tipe' => 'pengeluaran',
            'jumlah' => 100_000,
            'keterangan' => 'Transaksi November',
            'tanggal' => '2026-11-15',
        ]);

        $response = $this->get('/laporan?bulan=12&tahun=2026');

        $response->assertOk()
            ->assertDontSee('Transaksi November')
            ->assertSee('Belum ada transaksi pada periode ini.');
    }

    public function test_laporan_dapat_diexport_ke_pdf(): void
    {
        $kategori = Kategori::factory()->create(['nama' => 'Gaji', 'tipe' => 'pemasukan']);

        Transaksi::factory()->create([
            'kategori_id' => $kategori->id,
            'tipe' => 'pemasukan',
            'jumlah' => 1_000_000,
            'keterangan' => 'Gaji bulanan',
            'tanggal' => '2026-12-01',
        ]);

        $response = $this->get('/laporan/export?bulan=12&tahun=2026');

        $response->assertOk();

        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }
}
