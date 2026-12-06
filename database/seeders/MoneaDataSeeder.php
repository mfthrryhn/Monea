<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class MoneaDataSeeder extends Seeder
{
    /**
     * Seed data contoh agar halaman laporan langsung terisi.
     */
    public function run(): void
    {
        Transaksi::query()->delete();
        Budget::query()->delete();
        Kategori::query()->delete();

        $kategori = collect([
            ['nama' => 'Makanan', 'tipe' => 'pengeluaran', 'warna' => '#10B981'],
            ['nama' => 'Transportasi', 'tipe' => 'pengeluaran', 'warna' => '#0EA5E9'],
            ['nama' => 'Hiburan', 'tipe' => 'pengeluaran', 'warna' => '#F59E0B'],
            ['nama' => 'Belanja', 'tipe' => 'pengeluaran', 'warna' => '#8B5CF6'],
            ['nama' => 'Pendidikan', 'tipe' => 'pengeluaran', 'warna' => '#F43F5E'],
            ['nama' => 'Gaji', 'tipe' => 'pemasukan', 'warna' => '#10B981'],
            ['nama' => 'Freelance', 'tipe' => 'pemasukan', 'warna' => '#0EA5E9'],
        ])->mapWithKeys(function (array $data): array {
            $model = Kategori::query()->create($data);

            return [$data['nama'] => $model];
        });

        $this->buatTransaksi($kategori, [
            // Desember 2026 — total pemasukan Rp 8.200.000, pengeluaran Rp 3.750.000.
            ['tanggal' => '2026-12-01', 'kategori' => 'Gaji', 'keterangan' => 'Gaji bulanan', 'jumlah' => 8_000_000],
            ['tanggal' => '2026-12-05', 'kategori' => 'Freelance', 'keterangan' => 'Freelance desain poster', 'jumlah' => 200_000],

            ['tanggal' => '2026-12-03', 'kategori' => 'Makanan', 'keterangan' => 'Belanja mingguan', 'jumlah' => 450_000],
            ['tanggal' => '2026-12-04', 'kategori' => 'Makanan', 'keterangan' => 'Makan siang kampus', 'jumlah' => 150_000],
            ['tanggal' => '2026-12-06', 'kategori' => 'Makanan', 'keterangan' => 'Makan malam bareng teman', 'jumlah' => 200_000],
            ['tanggal' => '2026-12-09', 'kategori' => 'Makanan', 'keterangan' => 'Belanja bahan masakan', 'jumlah' => 120_000],
            ['tanggal' => '2026-12-12', 'kategori' => 'Makanan', 'keterangan' => 'Makan siang kampus', 'jumlah' => 180_000],
            ['tanggal' => '2026-12-15', 'kategori' => 'Makanan', 'keterangan' => 'Jajan & kopi', 'jumlah' => 100_000],
            ['tanggal' => '2026-12-19', 'kategori' => 'Makanan', 'keterangan' => 'Belanja mingguan', 'jumlah' => 150_000],
            ['tanggal' => '2026-12-24', 'kategori' => 'Makanan', 'keterangan' => 'Makan malam keluarga', 'jumlah' => 100_000],

            ['tanggal' => '2026-12-02', 'kategori' => 'Transportasi', 'keterangan' => 'Bensin motor', 'jumlah' => 120_000],
            ['tanggal' => '2026-12-08', 'kategori' => 'Transportasi', 'keterangan' => 'Servis motor', 'jumlah' => 150_000],
            ['tanggal' => '2026-12-11', 'kategori' => 'Transportasi', 'keterangan' => 'Parkir & tol', 'jumlah' => 30_000],
            ['tanggal' => '2026-12-17', 'kategori' => 'Transportasi', 'keterangan' => 'Ojek online', 'jumlah' => 120_000],

            ['tanggal' => '2026-12-05', 'kategori' => 'Hiburan', 'keterangan' => 'Kopi & snack', 'jumlah' => 85_000],
            ['tanggal' => '2026-12-13', 'kategori' => 'Hiburan', 'keterangan' => 'Nonton bioskop', 'jumlah' => 75_000],
            ['tanggal' => '2026-12-20', 'kategori' => 'Hiburan', 'keterangan' => 'Langganan streaming', 'jumlah' => 150_000],

            ['tanggal' => '2026-12-07', 'kategori' => 'Belanja', 'keterangan' => 'Belanja online', 'jumlah' => 480_000],
            ['tanggal' => '2026-12-14', 'kategori' => 'Belanja', 'keterangan' => 'Skincare', 'jumlah' => 200_000],
            ['tanggal' => '2026-12-21', 'kategori' => 'Belanja', 'keterangan' => 'Alat tulis', 'jumlah' => 100_000],

            ['tanggal' => '2026-12-10', 'kategori' => 'Pendidikan', 'keterangan' => 'Buku kuliah', 'jumlah' => 290_000],
            ['tanggal' => '2026-12-22', 'kategori' => 'Pendidikan', 'keterangan' => 'Kursus online', 'jumlah' => 500_000],

            // Riwayat 5 bulan sebelumnya untuk grafik.
            ['tanggal' => '2026-07-01', 'kategori' => 'Gaji', 'keterangan' => 'Gaji bulanan', 'jumlah' => 6_500_000],
            ['tanggal' => '2026-07-10', 'kategori' => 'Makanan', 'keterangan' => 'Belanja bulanan', 'jumlah' => 1_200_000],
            ['tanggal' => '2026-07-12', 'kategori' => 'Transportasi', 'keterangan' => 'Bensin & servis', 'jumlah' => 350_000],
            ['tanggal' => '2026-07-18', 'kategori' => 'Hiburan', 'keterangan' => 'Jalan-jalan akhir pekan', 'jumlah' => 250_000],

            ['tanggal' => '2026-08-01', 'kategori' => 'Gaji', 'keterangan' => 'Gaji bulanan', 'jumlah' => 7_000_000],
            ['tanggal' => '2026-08-09', 'kategori' => 'Makanan', 'keterangan' => 'Belanja bulanan', 'jumlah' => 1_300_000],
            ['tanggal' => '2026-08-16', 'kategori' => 'Belanja', 'keterangan' => 'Perlengkapan kamar', 'jumlah' => 450_000],
            ['tanggal' => '2026-08-23', 'kategori' => 'Pendidikan', 'keterangan' => 'Workshop kampus', 'jumlah' => 600_000],

            ['tanggal' => '2026-09-01', 'kategori' => 'Gaji', 'keterangan' => 'Gaji bulanan', 'jumlah' => 7_500_000],
            ['tanggal' => '2026-09-07', 'kategori' => 'Makanan', 'keterangan' => 'Belanja bulanan', 'jumlah' => 1_250_000],
            ['tanggal' => '2026-09-14', 'kategori' => 'Transportasi', 'keterangan' => 'Bensin & parkir', 'jumlah' => 380_000],
            ['tanggal' => '2026-09-21', 'kategori' => 'Hiburan', 'keterangan' => 'Konser kampus', 'jumlah' => 300_000],

            ['tanggal' => '2026-10-01', 'kategori' => 'Gaji', 'keterangan' => 'Gaji bulanan', 'jumlah' => 7_500_000],
            ['tanggal' => '2026-10-08', 'kategori' => 'Freelance', 'keterangan' => 'Freelance editing video', 'jumlah' => 500_000],
            ['tanggal' => '2026-10-10', 'kategori' => 'Makanan', 'keterangan' => 'Belanja bulanan', 'jumlah' => 1_400_000],
            ['tanggal' => '2026-10-15', 'kategori' => 'Transportasi', 'keterangan' => 'Bensin & servis', 'jumlah' => 400_000],
            ['tanggal' => '2026-10-22', 'kategori' => 'Belanja', 'keterangan' => 'Sepatu baru', 'jumlah' => 520_000],

            ['tanggal' => '2026-11-01', 'kategori' => 'Gaji', 'keterangan' => 'Gaji bulanan', 'jumlah' => 8_000_000],
            ['tanggal' => '2026-11-06', 'kategori' => 'Makanan', 'keterangan' => 'Belanja bulanan', 'jumlah' => 1_350_000],
            ['tanggal' => '2026-11-13', 'kategori' => 'Transportasi', 'keterangan' => 'Bensin & parkir', 'jumlah' => 410_000],
            ['tanggal' => '2026-11-19', 'kategori' => 'Hiburan', 'keterangan' => 'Nonton & makan', 'jumlah' => 280_000],
            ['tanggal' => '2026-11-25', 'kategori' => 'Belanja', 'keterangan' => 'Belanja online', 'jumlah' => 650_000],
        ]);

        $batasBudget = [
            'Makanan' => 2_000_000,
            'Transportasi' => 800_000,
            'Hiburan' => 500_000,
            'Belanja' => 600_000,
            'Pendidikan' => 1_000_000,
        ];

        foreach ([[12, 2026], [11, 2026]] as [$bulan, $tahun]) {
            foreach ($batasBudget as $namaKategori => $jumlah) {
                Budget::query()->create([
                    'kategori_id' => $kategori->get($namaKategori)->id,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'jumlah' => $jumlah,
                ]);
            }
        }
    }

    /**
     * @param  Collection<string, Kategori>  $kategori
     * @param  list<array{tanggal: string, kategori: string, keterangan: string, jumlah: int}>  $daftar
     */
    private function buatTransaksi(Collection $kategori, array $daftar): void
    {
        foreach ($daftar as $item) {
            $modelKategori = $kategori->get($item['kategori']);

            Transaksi::query()->create([
                'kategori_id' => $modelKategori->id,
                'tipe' => $modelKategori->tipe,
                'jumlah' => $item['jumlah'],
                'keterangan' => $item['keterangan'],
                'tanggal' => $item['tanggal'],
            ]);
        }
    }
}
