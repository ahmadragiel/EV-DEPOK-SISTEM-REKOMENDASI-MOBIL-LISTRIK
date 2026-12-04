<?php

namespace App\Http\Controllers;

use App\Exceptions\RecommendationException;
use App\Exceptions\SAWException;
use App\Models\Kriteria;
use App\Services\RecommendationService;
use Illuminate\Contracts\View\View;

class MetodeController extends Controller
{
    public function index(RecommendationService $recommendation): View
    {
        $kriteriaAktif = Kriteria::query()->aktif()->orderBy('kode')->get();
        $totalBobot = (float) $kriteriaAktif->sum('bobot');
        $konfigurasiSiap = $kriteriaAktif->isNotEmpty() && abs($totalBobot - 1.0) <= 0.0001;

        $contoh = null;
        $catatanKomparabilitas = [];
        $pesanContoh = null;

        try {
            $preview = $recommendation->preview(false);
            $contoh = $preview['result'];
            $catatanKomparabilitas = $preview['catatan_komparabilitas'];
        } catch (SAWException|RecommendationException $exception) {
            $pesanContoh = $exception->getMessage();
        }

        return view('metode', [
            'kriteriaAktif' => $kriteriaAktif,
            'totalBobot' => $totalBobot,
            'konfigurasiSiap' => $konfigurasiSiap,
            'contoh' => $contoh,
            'catatanKomparabilitas' => $catatanKomparabilitas,
            'pesanContoh' => $pesanContoh,
        ]);
    }
}
