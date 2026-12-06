{{-- @extends: halaman ini memakai kerangka layouts/app.blade.php --}}
@extends('layouts.app')

{{-- @section satu baris: mengisi @yield('title') di layout --}}
@section('title', 'Diagnosis')

{{-- @section berblok: mengisi @yield('content') di layout --}}
@section('content')
    <section class="hero">
        <p class="eyebrow">Diagnosis komputer</p>
        <h1>Apa yang terasa lambat?</h1>
        <p class="sub">
            Pilih gejala yang kamu rasakan. Kami cari tahu kemungkinan penyebabnya
            dan apa yang bisa dicoba.
        </p>
    </section>

    @if ($errors->any())
        <div class="pesan pesan-error">{{ $errors->first() }}</div>
    @endif

    {{-- Kotak pencarian: hanya tampil kalau JavaScript aktif (lihat CSS .js .cari) --}}
    <div class="cari">
        <input type="search" id="cari" autocomplete="off" aria-label="Cari gejala"
               placeholder="Cari gejala, misalnya &quot;kipas&quot; atau &quot;pop-up&quot;">
    </div>

    <form method="POST" action="{{ route('diagnosis.proses') }}" id="form-diagnosis"
          data-batas="{{ config('carepc.batas_gejala') }}" data-tunggal="{{ config('carepc.gejala_tunggal') }}">
        @csrf

        {{-- $kelompok dikirim controller: nama kelompok => daftar gejala --}}
        @foreach ($kelompok as $judul => $daftar)
            <section class="grup">
                <h2 class="grup-judul">{{ $judul }}</h2>

                <div class="chips">
                    @foreach ($daftar as $g)
                        <x-gejala-item :gejala="$g" :checked="in_array($g->id, old('gejala', []))" />
                    @endforeach
                </div>
            </section>
        @endforeach

        <p class="kosong">
            Punya penyebab atau gejala yang belum ada?
            <a href="{{ config('carepc.form_usulan') }}" target="_blank" rel="noopener">Usulkan di sini</a>.
        </p>

        <p class="kosong" id="kosong" hidden>Tidak ada gejala yang cocok dengan pencarianmu.</p>

        <div class="aksi-bar" id="aksi-bar">
            <div class="container aksi-isi">
                <div class="aksi-info">
                    <p class="hitung" aria-live="polite"><strong id="jumlah">0</strong> dari {{ config('carepc.batas_gejala') }} gejala dipilih</p>
                    <p class="batas-info" id="batas-info" aria-live="polite" hidden></p>
                </div>

                <div class="aksi-tombol">
                    <button type="button" class="tautan" id="hapus" hidden>Hapus pilihan</button>
                    <button type="submit" class="tombol" id="kirim">Cari penyebabnya</button>
                </div>
            </div>
        </div>
    </form>
@endsection

{{-- @push mengirim tag script ini ke @stack('scripts') di layout (hanya halaman ini yang memuatnya) --}}
@push('scripts')
    <script src="{{ asset('js/diagnosis.js') }}"></script>
@endpush
