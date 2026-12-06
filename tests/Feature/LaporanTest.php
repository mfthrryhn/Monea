<?php

namespace Tests\Feature;

use App\Models\BudgetAllocation;
use App\Models\Category;
use App\Models\MonthlyBudget;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_laporan_menampilkan_ringkasan_sesuai_periode(): void
    {
        $user = $this->buatDataLaporan();

        $response = $this->actingAs($user)
            ->get('/laporan?bulan=12&tahun=2026');

        $response->assertOk()
            ->assertSee('Total Pemasukan')
            ->assertSee('Rp 8.000.000')
            ->assertSee('Rp 1.000.000')
            ->assertSee('Rp 7.000.000')
            ->assertSee('87,5%')
            ->assertSee('Melebihi budget Rp 100.000');
    }

    public function test_semua_halaman_laporan_dapat_diakses(): void
    {
        $user = $this->buatDataLaporan();

        foreach (['/laporan', '/laporan/pengeluaran', '/laporan/transaksi', '/laporan/detail'] as $url) {
            $this->actingAs($user)
                ->get($url.'?bulan=12&tahun=2026')
                ->assertOk();
        }
    }

    public function test_filter_periode_tidak_menampilkan_transaksi_bulan_lain(): void
    {
        $user = $this->buatDataLaporan();

        Transaction::create([
            'user_id' => $user->id,
            'jenis' => 'pengeluaran',
            'nominal' => 250_000,
            'keterangan' => 'Transaksi November',
            'tanggal' => '2026-11-15',
        ]);

        $response = $this->actingAs($user)
            ->get('/laporan?bulan=12&tahun=2026');

        $response->assertOk()
            ->assertDontSee('Transaksi November');
    }

    public function test_riwayat_transaksi_dapat_difilter_berdasarkan_jenis_dan_pencarian(): void
    {
        $user = $this->buatDataLaporan();

        $this->actingAs($user)
            ->get('/laporan/transaksi?bulan=12&tahun=2026&jenis=pemasukan')
            ->assertOk()
            ->assertSee('Gaji bulanan')
            ->assertDontSee('Belanja bulanan');

        $this->actingAs($user)
            ->get('/laporan/transaksi?bulan=12&tahun=2026&q=Makanan')
            ->assertOk()
            ->assertSee('Belanja bulanan')
            ->assertDontSee('Gaji bulanan');
    }

    public function test_laporan_tidak_menampilkan_transaksi_milik_pengguna_lain(): void
    {
        $user = $this->buatDataLaporan();

        $penggunaLain = User::factory()->create();

        Transaction::create([
            'user_id' => $penggunaLain->id,
            'jenis' => 'pemasukan',
            'nominal' => 99_000_000,
            'keterangan' => 'Transaksi rahasia pengguna lain',
            'tanggal' => '2026-12-10',
        ]);

        $this->actingAs($user)
            ->get('/laporan?bulan=12&tahun=2026')
            ->assertOk()
            ->assertDontSee('Transaksi rahasia pengguna lain')
            ->assertDontSee('Rp 99.000.000');
    }

    public function test_halaman_laporan_tetap_tampil_saat_belum_ada_data(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/laporan?bulan=12&tahun=2026')
            ->assertOk()
            ->assertSee('Belum ada transaksi pada periode ini.')
            ->assertSee('Belum ada budget untuk periode ini.')
            ->assertSee('Belum ada pengeluaran pada periode ini.');
    }

    public function test_laporan_dapat_diexport_ke_pdf(): void
    {
        $user = $this->buatDataLaporan();

        $response = $this->actingAs($user)
            ->get('/laporan/export?bulan=12&tahun=2026');

        $response->assertOk();

        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }

    public function test_halaman_laporan_memerlukan_login(): void
    {
        $this->get('/laporan')->assertRedirect('/login');
    }

    private function buatDataLaporan(): User
    {
        $user = User::factory()->create();

        $gaji = Category::create([
            'user_id' => $user->id,
            'nama' => 'Gaji',
            'warna' => '#16A34A',
        ]);

        $makanan = Category::create([
            'user_id' => $user->id,
            'nama' => 'Makanan',
            'warna' => '#EF4444',
        ]);

        $budget = MonthlyBudget::create([
            'user_id' => $user->id,
            'bulan' => 12,
            'tahun' => 2026,
            'total_uang' => 5_000_000,
            'status' => 'aktif',
        ]);

        $dompetGaji = BudgetAllocation::create([
            'monthly_budget_id' => $budget->id,
            'category_id' => $gaji->id,
            'jumlah_alokasi' => 3_000_000,
            'saldo' => 3_000_000,
        ]);

        $dompetMakanan = BudgetAllocation::create([
            'monthly_budget_id' => $budget->id,
            'category_id' => $makanan->id,
            'jumlah_alokasi' => 900_000,
            'saldo' => 900_000,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'to_allocation_id' => $dompetGaji->id,
            'jenis' => 'pemasukan',
            'nominal' => 8_000_000,
            'keterangan' => 'Gaji bulanan',
            'tanggal' => '2026-12-01',
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'from_allocation_id' => $dompetMakanan->id,
            'jenis' => 'pengeluaran',
            'nominal' => 1_000_000,
            'keterangan' => 'Belanja bulanan',
            'tanggal' => '2026-12-05',
        ]);

        return $user;
    }
}
