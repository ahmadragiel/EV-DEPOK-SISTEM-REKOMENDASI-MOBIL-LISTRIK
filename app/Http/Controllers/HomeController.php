<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Mobil;
use App\Services\KelayakanMobilService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(KelayakanMobilService $kelayakan): View
    {
        $kriteria = Kriteria::query()->aktif()->orderBy('kode')->get();
        $totalBobot = (float) $kriteria->sum('bobot');
        $konfigurasiSiap = $kriteria->isNotEmpty() && abs($totalBobot - 1.0) <= 0.0001;

        $mobils = Mobil::query()
            ->tampilPublik()
            ->with(['gambars', 'penilaians'])
            ->orderByRaw('kode_alternatif IS NULL, kode_alternatif ASC')
            ->orderBy('id')
            ->limit(3)
            ->get();

        $semuaPublik = Mobil::query()->tampilPublik()->with('penilaians')->get();

        return view('home', [
            'kriteria' => $kriteria,
            'totalBobot' => $totalBobot,
            'konfigurasiSiap' => $konfigurasiSiap,
            'mobils' => $mobils,
            'totalMobilPublik' => $semuaPublik->count(),
            'totalSiapRekomendasi' => $semuaPublik->filter(
                fn (Mobil $mobil) => $kelayakan->siap($mobil, $kriteria)
            )->count(),
            'totalHargaPerluVerifikasi' => Mobil::query()
                ->tampilPublik()
                ->where('status_harga', 'perlu_verifikasi')
                ->count(),
        ]);
    }
}
