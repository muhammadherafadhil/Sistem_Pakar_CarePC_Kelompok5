<?php

namespace App\Http\Controllers;

use App\Models\Aturan;
use App\Models\Gejala;
use Illuminate\Http\Request;

class DiagnosisController extends Controller
{
    // Pengelompokan gejala untuk tampilan form (berdasarkan kode gejala)
    private const KELOMPOK = [
        'Kinerja dan startup'            => ['G01', 'G02', 'G03', 'G04', 'G16'],
        'Crash dan suhu'                 => ['G05', 'G06', 'G07'],
        'Penyimpanan dan usia perangkat' => ['G08', 'G09', 'G10', 'G11'],
        'Keamanan'                       => ['G12', 'G13', 'G14', 'G15'],
        'Jaringan'                       => ['G17'],
    ];

    // Halaman form: gejala ditampilkan per kelompok sebagai chip
    public function index()
    {
        $semua = Gejala::orderBy('kode')->get()->keyBy('kode');

        $kelompok = collect(self::KELOMPOK)
            ->map(fn ($daftarKode) => collect($daftarKode)
                ->map(fn ($kode) => $semua->get($kode))
                ->filter()
                ->values())
            ->filter(fn ($daftar) => $daftar->isNotEmpty());

        // Gejala yang belum masuk kelompok mana pun ditaruh di "Lainnya"
        $terpakai = collect(self::KELOMPOK)->flatten()->all();
        $sisa = $semua->reject(fn ($g) => in_array($g->kode, $terpakai))->values();

        if ($sisa->isNotEmpty()) {
            $kelompok->put('Lainnya', $sisa);
        }

        return view('diagnosis.index', compact('kelompok'));
    }

    // Diagnosis: forward chaining + certainty factor (CF)
    public function proses(Request $request)
    {
        $batas = config('carepc.batas_gejala');

        $request->validate([
            'gejala'   => 'required|array|min:1|max:' . $batas,
            'gejala.*' => 'exists:gejala,id',
        ], [
            'gejala.required' => 'Pilih minimal satu gejala.',
            'gejala.min'      => 'Pilih minimal satu gejala.',
            'gejala.max'      => "Pilih paling banyak {$batas} gejala.",
        ]);

        // Fakta awal (working memory): gejala yang dipilih pengguna
        $fakta = array_values(array_unique(array_map('intval', $request->gejala)));

        // Gejala tunggal (G17) bertentangan dengan gejala lain, jadi tidak boleh digabung
        $tunggal = Gejala::where('kode', config('carepc.gejala_tunggal'))->first();

        if ($tunggal && in_array($tunggal->id, $fakta) && count($fakta) > 1) {
            return back()->withInput()->withErrors([
                'gejala' => "Gejala \"{$tunggal->nama}\" hanya bisa dipilih sendiri, tidak bersama gejala lain.",
            ]);
        }

        $semuaAturan = Aturan::with(['gejala', 'penyebab'])->get();

        // 1. FORWARD CHAINING
        //    Aturan "menyala" kalau SEMUA gejala syaratnya ada di fakta.
        //    Aturan satu gejala menyala hanya dengan satu gejala.
        $menyala = $semuaAturan->filter(function ($aturan) use ($fakta) {
            return $aturan->gejala->isNotEmpty()
                && $aturan->gejala->pluck('id')->diff($fakta)->isEmpty();
        });

        // 2. GABUNGKAN CF per penyebab: CF = CF1 + CF2 * (1 - CF1)
        $hasil = $menyala->groupBy('penyebab_id')->map(function ($kelompok) use ($semuaAturan, $fakta) {
            $urut = $kelompok->sortByDesc('cf')->values();

            $cf = 0.0;
            foreach ($urut as $aturan) {
                $cf = $cf + $aturan->cf * (1 - $cf);
            }
            $cf = round($cf, 2);

            $penyebab = $urut->first()->penyebab;

            // Gejala lain yang bisa menguatkan penyebab ini (maks. 3, diurut dari CF tertinggi)
            $cek = $semuaAturan->where('penyebab_id', $penyebab->id)
                ->sortByDesc('cf')
                ->flatMap(fn ($a) => $a->gejala)
                ->unique('id')
                ->reject(fn ($g) => in_array($g->id, $fakta))
                ->take(3)
                ->values();

            return [
                'penyebab' => $penyebab,
                'cf'       => $cf,
                'persen'   => (int) round($cf * 100),
                'tingkat'  => match (true) {
                    $cf >= 0.8 => 'Sangat mungkin',
                    $cf >= 0.6 => 'Mungkin',
                    $cf >= 0.4 => 'Kemungkinan sedang',
                    default    => 'Petunjuk lemah',
                },
                'tipe'     => $cf >= 0.6 ? 'hasil' : 'sedang',
                'aturan'   => $urut,
                'cek'      => $cek,
            ];
        })->sortByDesc('cf')->values();

        $utama = $hasil->where('cf', '>=', 0.4)->values();
        $lemah = $hasil->where('cf', '<', 0.4)->values();

        $gejalaDipilih = Gejala::whereIn('id', $fakta)->orderBy('kode')->get();

        return view('diagnosis.hasil', compact('gejalaDipilih', 'utama', 'lemah'));
    }
}
