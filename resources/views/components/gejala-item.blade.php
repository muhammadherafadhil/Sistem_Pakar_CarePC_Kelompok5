{{--
    COMPONENT: <x-gejala-item :gejala="$g" :checked="true" />
    @props mendefinisikan data yang diterima component (boleh punya nilai default).
    data-teks dipakai JavaScript (public/js/diagnosis.js) untuk fitur pencarian gejala.
    Kode gejala (G01, dst.) tetap ada di database, tapi tidak ditampilkan ke pengguna.
    data-kode dipakai JavaScript untuk aturan pembatasan pilihan (batas jumlah dan gejala tunggal).
--}}
@props(['gejala', 'checked' => false])

<label class="chip" data-teks="{{ mb_strtolower($gejala->nama) }}">
    <input type="checkbox" name="gejala[]" value="{{ $gejala->id }}" data-kode="{{ $gejala->kode }}" {{ $checked ? 'checked' : '' }}>
    <span>{{ $gejala->nama }}</span>
</label>
