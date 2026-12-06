@extends('layouts.app')

@section('title', 'Hasil Diagnosis')

@section('content')
    <section class="hero">
        <p class="eyebrow">Hasil</p>
        <h1>Kemungkinan penyebabnya</h1>

        <div class="ringkas">
            @foreach ($gejalaDipilih as $g)
                <span class="tag">{{ $g->nama }}</span>
            @endforeach
        </div>
    </section>

    {{-- Hasil dengan keyakinan sedang sampai tinggi --}}
    @if ($utama->isNotEmpty())
        <h2 class="grup-judul">Hasil diagnosis</h2>

        @foreach ($utama as $h)
            @include('diagnosis._kartu-hasil', ['h' => $h])
        @endforeach
    @endif

    {{-- Hasil dengan keyakinan rendah --}}
    @if ($lemah->isNotEmpty())
        <h2 class="grup-judul">
            {{ $utama->isNotEmpty() ? 'Petunjuk lemah' : 'Belum jelas, tambahkan gejala lain' }}
        </h2>

        @if ($utama->isEmpty())
            <p class="kosong">
                Gejala yang kamu pilih bisa berasal dari banyak penyebab.
                Coba pilih gejala lain supaya hasilnya lebih tajam.
            </p>
        @endif

        @foreach ($lemah as $h)
            @include('diagnosis._kartu-hasil', ['h' => $h])
        @endforeach
    @endif

    @if ($utama->isEmpty() && $lemah->isEmpty())
        <div class="pesan pesan-info">
            Belum ada penyebab yang berkaitan dengan gejala yang dipilih.
            Coba tambahkan gejala lain yang kamu alami.
        </div>
    @endif

    <p class="kembali">
        <a href="{{ route('diagnosis.index') }}" class="tombol tombol-garis">Coba lagi</a>
        <a href="{{ config('carepc.form_usulan') }}" target="_blank" rel="noopener" class="tombol tombol-garis">Usulkan penyebab baru</a>
    </p>
@endsection

{{-- Script animasi hanya dimuat di halaman hasil --}}
@push('scripts')
    <script src="{{ asset('js/hasil.js') }}"></script>
@endpush
