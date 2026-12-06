{{--
    PARTIAL dengan data. Dipanggil dari hasil.blade.php:
    @include('diagnosis._kartu-hasil', ['h' => $h])
    Dipakai dua kali (hasil utama dan petunjuk lemah) supaya kode tidak diulang.
    Memakai component <x-kartu> dengan slot bernama "sisi" untuk angka persentase.
--}}
<x-kartu :judul="$h['penyebab']->nama" :tipe="$h['tipe']" class="reveal">
    <x-slot:sisi>
        <span class="persen" data-target="{{ $h['persen'] }}">{{ $h['persen'] }}%</span>
    </x-slot:sisi>

    <p class="tingkat">{{ $h['tingkat'] }}</p>

    {{-- --lebar dibaca CSS; JavaScript menambah kelas "terisi" supaya bar bergerak --}}
    <div class="bar"><div class="bar-isi" style="--lebar: {{ $h['persen'] }}%"></div></div>

    <p class="solusi"><strong>Yang bisa dicoba</strong>{{ $h['penyebab']->solusi }}</p>

    @if ($h['cek']->isNotEmpty())
        <p class="cek-juga">
            Kalau kamu juga mengalami:
            @foreach ($h['cek'] as $g)
                <span class="tag">{{ $g->nama }}</span>
            @endforeach
            keyakinannya makin tinggi.
        </p>
    @endif

    <details class="alasan">
        <summary>Kenapa hasilnya ini?</summary>
        <ul class="jejak-daftar">
            @foreach ($h['aturan'] as $a)
                <li>
                    {{ $a->gejala->pluck('nama')->implode(' dan ') }}
                    &rarr; {{ $h['penyebab']->nama }}
                    (keyakinan aturan {{ (int) round($a->cf * 100) }}%)
                </li>
            @endforeach
        </ul>
    </details>
</x-kartu>
