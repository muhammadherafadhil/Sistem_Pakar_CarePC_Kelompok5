{{-- PARTIAL: dipanggil dengan @include('partials.navbar') di layout --}}
<header class="site">
    <div class="container nav">
        <a class="brand" href="{{ route('diagnosis.index') }}">
            @include('partials.logo')
            <span>{{ config('carepc.nama') }}</span>
        </a>

        <nav aria-label="Menu utama">
            {{-- request()->routeIs() dipakai untuk menandai menu yang sedang aktif --}}
            <a href="{{ route('diagnosis.index') }}"
               class="{{ request()->routeIs('diagnosis.*') ? 'aktif' : '' }}">Diagnosis</a>
            <a href="{{ route('tentang') }}"
               class="{{ request()->routeIs('tentang') ? 'aktif' : '' }}">Tentang</a>
        </nav>
    </div>
</header>
