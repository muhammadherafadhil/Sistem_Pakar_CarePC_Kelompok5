{{--
    COMPONENT dengan SLOT:
    <x-kartu judul="Judul" tipe="hasil" class="reveal"> isi kartu </x-kartu>

    - $slot       : isi di antara tag pembuka dan penutup.
    - $sisi       : slot BERNAMA (opsional), diisi lewat <x-slot:sisi> ... </x-slot:sisi>.
                    @isset mengecek apakah slot itu diisi.
    - $attributes : atribut tambahan dari pemanggil (misalnya class="reveal") digabung ke tag section.
--}}
@props(['judul', 'tipe' => 'biasa'])

<section {{ $attributes->class(['kartu', 'kartu-' . $tipe]) }}>
    <div class="kartu-kepala">
        <h2>{{ $judul }}</h2>

        @isset($sisi)
            <div class="kartu-sisi">{{ $sisi }}</div>
        @endisset
    </div>

    {{ $slot }}
</section>
