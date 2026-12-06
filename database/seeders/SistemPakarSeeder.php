<?php

namespace Database\Seeders;

use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Penyebab;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SistemPakarSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan data lama supaya tidak dobel
        Schema::disableForeignKeyConstraints();
        DB::table('aturan_gejala')->truncate();
        DB::table('aturan')->truncate();
        DB::table('gejala')->truncate();
        DB::table('penyebab')->truncate();
        Schema::enableForeignKeyConstraints();

        // ---------- GEJALA (keluhan pengguna) ----------
        $gejala = [
            'G01' => 'Booting atau startup lama',
            'G02' => 'Aplikasi lama terbuka atau lag saat banyak aplikasi dan tab dibuka',
            'G03' => 'Sering hang atau tidak merespons',
            'G04' => 'Browser terasa berat',
            'G05' => 'Sering crash, blue screen, atau restart sendiri',
            'G06' => 'Kipas berisik terus',
            'G07' => 'Laptop panas saat dipakai tugas ringan',
            'G08' => 'Penyimpanan hampir penuh',
            'G09' => 'Disk usage 100% di Task Manager',
            'G10' => 'Masih memakai HDD (bukan SSD)',
            'G11' => 'Perangkat sudah tua',
            'G12' => 'Muncul pop-up, iklan berulang, atau peringatan palsu',
            'G13' => 'Homepage atau mesin pencari berubah sendiri',
            'G14' => 'CPU tinggi tanpa sebab di Task Manager',
            'G15' => 'Ada program asing yang terpasang sendiri',
            'G16' => 'Banyak program ikut menyala saat startup',
            'G17' => 'Hanya internet yang lambat, komputer lainnya lancar',
        ];

        foreach ($gejala as $kode => $nama) {
            Gejala::create(['kode' => $kode, 'nama' => $nama]);
        }

        // ---------- PENYEBAB + SOLUSI ----------
        $penyebab = [
            'P01' => ['Program startup terlalu banyak', 'Nonaktifkan program yang tidak perlu dari daftar startup lewat tab Startup di Task Manager.'],
            'P02' => ['RAM kurang', 'Tutup aplikasi dan tab yang tidak dipakai, cek pemakaian memori, dan pertimbangkan menambah kapasitas RAM.'],
            'P03' => ['Penyimpanan penuh atau banyak file sampah', 'Hapus file dan aplikasi yang tidak dipakai, kosongkan file sementara dan tempat sampah, atau pindahkan data ke penyimpanan lain.'],
            'P04' => ['HDD lambat atau drive bermasalah', 'Cek kesehatan drive, cadangkan data penting, dan pertimbangkan mengganti HDD dengan SSD.'],
            'P05' => ['Terinfeksi malware', 'Scan dengan antivirus tepercaya, hapus program yang mencurigakan, reset pengaturan browser, dan ganti password bila perlu.'],
            'P06' => ['Overheating (panas berlebih)', 'Bersihkan debu pada kipas dan ventilasi, pastikan sirkulasi udara lancar, pakai cooling pad, atau ganti thermal paste.'],
            'P07' => ['Browser kelebihan beban', 'Tutup tab yang tidak dipakai, nonaktifkan ekstensi yang berat, dan perbarui browser.'],
            'P08' => ['Hardware sudah usang', 'Pertimbangkan upgrade komponen (RAM atau SSD), atau ganti perangkat bila sudah tidak mencukupi kebutuhan.'],
            'P09' => ['Driver atau software bermasalah', 'Perbarui driver dan sistem operasi, hapus software baru yang bentrok, lalu periksa file sistem yang rusak.'],
            'P10' => ['Masalah jaringan (bukan komputernya)', 'Cek koneksi: restart router, coba jaringan lain, dan pastikan komputer sendiri memang tidak lambat.'],
        ];

        foreach ($penyebab as $kode => [$nama, $solusi]) {
            Penyebab::create(['kode' => $kode, 'nama' => $nama, 'solusi' => $solusi]);
        }

        $idG = Gejala::pluck('id', 'kode');
        $idP = Penyebab::pluck('id', 'kode');

        // ---------- ATURAN: [penyebab, CF, [gejala syarat]] ----------
        // CF: 0.2 petunjuk lemah, 0.5 sedang, 0.8 kuat (estimasi berdasarkan seberapa khas gejalanya)
        $aturan = [
            // Program startup terlalu banyak
            ['P01', 0.8, ['G16']],
            ['P01', 0.5, ['G01']],
            // RAM kurang
            ['P02', 0.5, ['G02']],
            ['P02', 0.3, ['G03']],
            ['P02', 0.3, ['G04']],
            ['P02', 0.3, ['G09']],
            // Penyimpanan penuh
            ['P03', 0.8, ['G08']],
            ['P03', 0.2, ['G01']],
            // HDD lambat atau drive bermasalah
            ['P04', 0.5, ['G10']],
            ['P04', 0.4, ['G01']],
            ['P04', 0.4, ['G09']],
            ['P04', 0.3, ['G02']],
            ['P04', 0.3, ['G11']],
            // Malware
            ['P05', 0.8, ['G12']],
            ['P05', 0.8, ['G13']],
            ['P05', 0.7, ['G15']],
            ['P05', 0.5, ['G14']],
            ['P05', 0.3, ['G07']],
            ['P05', 0.3, ['G09']],
            ['P05', 0.2, ['G06']],
            ['P05', 0.2, ['G03']],
            ['P05', 0.2, ['G05']],
            // Overheating
            ['P06', 0.6, ['G06']],
            ['P06', 0.6, ['G07']],
            ['P06', 0.4, ['G05']],
            ['P06', 0.2, ['G03']],
            // Browser kelebihan beban
            ['P07', 0.7, ['G04']],
            ['P07', 0.2, ['G02']],
            // Hardware usang
            ['P08', 0.6, ['G11']],
            ['P08', 0.3, ['G02']],
            ['P08', 0.3, ['G05']],
            ['P08', 0.2, ['G03']],
            // Driver atau software bermasalah
            ['P09', 0.5, ['G05']],
            ['P09', 0.3, ['G14']],
            ['P09', 0.3, ['G09']],
            ['P09', 0.2, ['G03']],
            // Masalah jaringan
            ['P10', 0.8, ['G17']],
            // Aturan gabungan: menyala hanya kalau KEDUA gejala dipilih
            ['P06', 0.5, ['G06', 'G07']],
            ['P04', 0.5, ['G09', 'G10']],
            ['P03', 0.5, ['G08', 'G09']],
        ];

        foreach ($aturan as $i => [$kodePenyebab, $cf, $kodeGejala]) {
            $r = Aturan::create([
                'kode'        => sprintf('R%02d', $i + 1),
                'penyebab_id' => $idP[$kodePenyebab],
                'cf'          => $cf,
            ]);

            $r->gejala()->attach(collect($kodeGejala)->map(fn ($k) => $idG[$k])->all());
        }
    }
}
