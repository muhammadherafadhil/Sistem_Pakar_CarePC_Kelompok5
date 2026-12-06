@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
    <section class="hero">
        <p class="eyebrow">Tentang</p>
        <h1>Tentang {{ config('carepc.nama') }}</h1>
        <p class="sub">{{ config('carepc.nama') }} adalah sistem pakar sederhana untuk membantu menemukan penyebab komputer yang berjalan lambat.</p>
    </section>

    <x-kartu judul="Cara kerja">
        <p>
            Pengguna memilih gejala yang dialami komputernya. Sistem memakai metode <strong>forward chaining</strong>:
            aturan JIKA-MAKA yang seluruh syaratnya terpenuhi akan diaktifkan. Setiap aturan memiliki nilai keyakinan
            (<strong>certainty factor</strong>). Jika beberapa aturan mengarah ke penyebab yang sama,
            nilainya digabungkan sehingga keyakinan meningkat seiring bertambahnya gejala yang cocok.
        </p>
        <p>
            Agar hasilnya tetap bermakna, pilihan dibatasi paling banyak {{ config('carepc.batas_gejala') }} gejala.
            Gejala "Hanya internet yang lambat" hanya dapat dipilih sendiri karena bertentangan dengan gejala komputer lainnya.
        </p>
    </x-kartu>

    <x-kartu judul="Cara penilaian">
        <p>
            Angka persen pada hasil diagnosis adalah <strong>tingkat keyakinan</strong> sistem terhadap sebuah
            penyebab, bukan peluang statistik dan bukan tingkat akurasi. Angka itu dihitung dalam empat langkah.
        </p>

        <ol class="langkah">
            <li><strong>Gejala menjadi fakta.</strong> Gejala yang dipilih pengguna menjadi fakta awal.</li>
            <li>
                <strong>Aturan diaktifkan (forward chaining).</strong> Sistem memeriksa setiap aturan JIKA-MAKA.
                Sebuah aturan menyala bila seluruh gejala syaratnya ada pada fakta. Contoh: JIKA muncul pop-up
                berulang MAKA terinfeksi malware.
            </li>
            <li>
                <strong>Setiap aturan punya nilai keyakinan (CF).</strong> Nilainya antara 0 dan 1 dan menunjukkan
                seberapa khas sebuah gejala bagi penyebabnya.
            </li>
            <li>
                <strong>Nilai digabungkan per penyebab.</strong> Bila beberapa aturan menyala dan menunjuk ke
                penyebab yang sama, nilainya digabungkan dengan rumus di bawah, lalu dikalikan 100 menjadi persentase.
            </li>
        </ol>

        <p class="rumus">CF gabungan = CF1 + CF2 &times; (1 &minus; CF1)</p>

        <p><strong>Contoh perhitungan</strong></p>
        <div class="tabel-gulir">
            <table class="tabel">
                <thead>
                    <tr><th>Gejala yang dipilih</th><th>Perhitungan</th><th>Hasil</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pop-up atau iklan berulang</td>
                        <td>0,8</td>
                        <td>Terinfeksi malware 80%</td>
                    </tr>
                    <tr>
                        <td>Pop-up + CPU tinggi tanpa sebab</td>
                        <td>0,8 + 0,5 &times; (1 &minus; 0,8) = 0,9</td>
                        <td>Terinfeksi malware 90%</td>
                    </tr>
                    <tr>
                        <td>Kipas berisik + laptop panas</td>
                        <td>0,6, lalu 0,6 + 0,6 &times; 0,4 = 0,84, lalu 0,84 + 0,5 &times; 0,16 = 0,92</td>
                        <td>Overheating 92%</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="catatan">
            Pada contoh ketiga, aturan terakhir (0,5) adalah aturan gabungan yang hanya menyala bila kedua gejala
            dipilih bersamaan.
        </p>

        <p><strong>Tingkat keyakinan</strong></p>
        <div class="tabel-gulir">
            <table class="tabel">
                <thead>
                    <tr><th>Nilai gabungan</th><th>Label</th></tr>
                </thead>
                <tbody>
                    <tr><td>0,8 ke atas</td><td>Sangat mungkin</td></tr>
                    <tr><td>0,6 sampai di bawah 0,8</td><td>Mungkin</td></tr>
                    <tr><td>0,4 sampai di bawah 0,6</td><td>Kemungkinan sedang</td></tr>
                    <tr><td>Di bawah 0,4</td><td>Petunjuk lemah (ditampilkan terpisah)</td></tr>
                </tbody>
            </table>
        </div>

        <p><strong>Dari mana nilai CF tiap aturan?</strong></p>
        <p>
            Nilai 0,8 diberikan pada gejala yang sangat khas, misalnya pop-up berulang untuk malware. Nilai 0,5
            sampai 0,6 untuk gejala yang cukup khas, dan 0,2 sampai 0,3 untuk gejala umum yang dapat berasal dari
            banyak penyebab, seperti sering hang. Nilai ini merupakan estimasi pengembang berdasarkan artikel
            referensi, bukan hasil pengukuran, dan dapat diperbarui melalui usulan pengguna.
        </p>
    </x-kartu>

    <x-kartu judul="Dasar pengetahuan">
        <p>
            Daftar gejala dan penyebab disusun dari artikel referensi populer berikut.
            Nilai keyakinan setiap aturan merupakan estimasi berdasarkan seberapa khas suatu gejala
            terhadap penyebabnya, bukan hasil pengukuran, sehingga hasil diagnosis bersifat perkiraan.
        </p>
        <ul class="daftar-sumber">
            <li><a href="https://www.lenovo.com/sg/en/glossary/reasons-why-your-computer-is-running-slowly/" target="_blank" rel="noopener">Lenovo: Why is my computer running slowly?</a></li>
            <li><a href="https://hp.com/id-id/shop/tech-takes/post/10-penyebab-mengapa-komputer-anda-lemot" target="_blank" rel="noopener">HP: 10 Penyebab Mengapa Komputer Anda Lemot</a></li>
            <li><a href="https://www.antaranews.com/berita/5781848/penyebab-laptop-cepat-lemot-dan-cara-mengatasinya" target="_blank" rel="noopener">ANTARA: Penyebab laptop cepat lemot dan cara mengatasinya</a></li>
            <li><a href="https://us.norton.com/blog/performance-tips/check-cpu-temperature" target="_blank" rel="noopener">Norton: Keep your computer cool</a></li>
            <li><a href="https://blog.gridinsoft.com/100-disk-usage-windows-10/" target="_blank" rel="noopener">Gridinsoft: 100% Disk Usage in Windows 10</a></li>
        </ul>
    </x-kartu>

    <x-kartu judul="Usulkan penyebab atau gejala baru">
        <p>
            Punya pengalaman tentang penyebab komputer lambat yang belum ada di {{ config('carepc.nama') }}?
            Kirimkan usulan penyebab, gejala yang dialami, dan solusinya melalui formulir berikut.
            Setiap usulan diperiksa terlebih dahulu sebelum dipakai.
        </p>
        <a href="{{ config('carepc.form_usulan') }}" target="_blank" rel="noopener" class="tombol">Isi formulir usulan</a>
    </x-kartu>

    <p class="kembali"><a href="{{ route('diagnosis.index') }}" class="tombol tombol-garis">Mulai diagnosis</a></p>
@endsection
