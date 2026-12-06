{{--
    LAYOUT UTAMA. Semua halaman memakai kerangka ini lewat @extends('layouts.app').
    - @yield('nama')   : lubang yang diisi halaman anak lewat @section('nama')
    - @include('...')  : menyisipkan potongan view (partial)
    - @stack('nama')   : tempat menampung konten dari @push('nama') di halaman anak
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Pakar') | {{ config('carepc.nama') }}</title>

    {{-- Penanda untuk CSS: animasi dan elemen interaktif hanya aktif kalau JavaScript berjalan --}}
    <script>document.documentElement.classList.add('js');</script>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    @include('partials.navbar')

    <main class="container">
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
