<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\RecommendationException;
use App\Exceptions\SAWException;
use App\Http\Controllers\Controller;
use App\Http\Requests\PerhitunganPreviewRequest;
use App\Models\Kriteria;
use App\Models\Mobil;
use App\Services\KelayakanMobilService;
use App\Services\RecommendationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PerhitunganController extends Controller
{
    public function index(KelayakanMobilService $kelayakan): View
    {
        $kriteria = Kriteria::query()->aktif()->orderBy('kode')->get();
        $totalBobot = (float) $kriteria->sum('bobot');
        $mobilAktif = Mobil::query()->aktif()->with('penilaians')->get();

        $siap = $mobilAktif->filter(fn (Mobil $mobil) => $kelayakan->siap($mobil, $kriteria))->count();

        return view('admin.perhitungan.index', [
            'kriteria' => $kriteria,
            'totalBobot' => $totalBobot,
            'konfigurasiValid' => $kriteria->isNotEmpty() && abs($totalBobot - 1.0) <= 0.0001,
            'totalAktif' => $mobilAktif->count(),
            'totalTerverifikasi' => $mobilAktif->where('status_verifikasi', 'terverifikasi')->count(),
            'totalSiap' => $siap,
            'totalPerluVerifikasi' => $mobilAktif->where('status_harga', 'perlu_verifikasi')->count(),
        ]);
    }

    public function preview(PerhitunganPreviewRequest $request, RecommendationService $service): View|RedirectResponse
    {
        try {
            $preview = $service->preview(true);
        } catch (SAWException|RecommendationException $exception) {
            return back()->withInput()->withErrors(['perhitungan' => $exception->getMessage()]);
        }

        return view('admin.perhitungan.hasil', [
            'preview' => $preview,
        ]);
    }
}
