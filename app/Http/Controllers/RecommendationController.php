<?php

namespace App\Http\Controllers;

use App\Exceptions\RecommendationException;
use App\Exceptions\SAWException;
use App\Http\Requests\RekomendasiRequest;
use App\Models\Kriteria;
use App\Models\Mobil;
use App\Models\PermintaanRekomendasi;
use App\Services\HistoricalCalculationService;
use App\Services\KelayakanMobilService;
use App\Services\RecommendationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class RecommendationController extends Controller
{
    public function create(KelayakanMobilService $kelayakan): View
    {
        $kriteria = Kriteria::query()->aktif()->orderBy('kode')->get();
        $totalBobot = (float) $kriteria->sum('bobot');
        $konfigurasiSiap = $kriteria->isNotEmpty() && abs($totalBobot - 1.0) <= 0.0001;

        $mobilPublik = Mobil::query()->tampilPublik()->with('penilaians')->get();

        $tipeBaterai = $mobilPublik
            ->pluck('tipe_baterai')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $standarJarak = $mobilPublik
            ->pluck('standar_jarak')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $defaults = [
            'batas_anggaran_juta' => old('batas_anggaran_juta', request('batas_anggaran_juta', 500)),
            'jarak_minimum' => old('jarak_minimum', request('jarak_minimum', 400)),
            'preferensi_baterai' => old('preferensi_baterai', ''),
            'standar_jarak' => old('standar_jarak', ''),
            'wilayah' => old('wilayah', 'Kota Depok'),
        ];

        return view('rekomendasi.create', [
            'kriteria' => $kriteria,
            'totalBobot' => $totalBobot,
            'konfigurasiSiap' => $konfigurasiSiap,
            'tipeBaterai' => $tipeBaterai,
            'standarJarak' => $standarJarak,
            'defaults' => $defaults,
            'totalTerverifikasi' => $mobilPublik->count(),
            'totalSiapRekomendasi' => $mobilPublik->filter(
                fn (Mobil $mobil) => $kelayakan->siap($mobil, $kriteria)
            )->count(),
            'totalHargaPerluVerifikasi' => $mobilPublik->where('status_harga', 'perlu_verifikasi')->count(),
        ]);
    }

    public function store(RekomendasiRequest $request, RecommendationService $service): RedirectResponse
    {
        try {
            $permintaan = $service->recommend($request->validated());
        } catch (SAWException|RecommendationException $exception) {
            return back()
                ->withInput()
                ->withErrors(['rekomendasi' => $exception->getMessage()]);
        }

        if ($permintaan->total_alternatif === 0) {
            return redirect()
                ->route('rekomendasi.hasil', $permintaan)
                ->with('warning', 'Permintaan tersimpan, tetapi belum ada alternatif yang memenuhi kebutuhan Anda.');
        }

        return redirect()
            ->route('rekomendasi.hasil', $permintaan)
            ->with('status', 'Rekomendasi berhasil dihitung dari '.$permintaan->total_alternatif.' alternatif.');
    }

    public function hasil(PermintaanRekomendasi $permintaan): View
    {
        $permintaan->load(['hasilRekomendasis.mobil.gambars']);
        $top = $permintaan->hasilRekomendasis->first();

        return view('rekomendasi.hasil', [
            'permintaan' => $permintaan,
            'hasil' => $permintaan->hasilRekomendasis,
            'top' => $top,
        ]);
    }

    public function perhitungan(PermintaanRekomendasi $permintaan, HistoricalCalculationService $historical): View
    {
        return view('rekomendasi.perhitungan', [
            'permintaan' => $permintaan,
            'perhitungan' => $historical->fromRequest($permintaan),
        ]);
    }
}
