<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\Mobil;
use App\Models\Penilaian;
use App\Models\PermintaanRekomendasi;
use App\Models\Subkriteria;
use App\Services\KelayakanMobilService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(KelayakanMobilService $kelayakan): View
    {
        $kriteria = Kriteria::query()->aktif()->orderBy('kode')->get();
        $totalBobot = (float) $kriteria->sum('bobot');
        $konfigurasiValid = $kriteria->isNotEmpty() && abs($totalBobot - 1.0) <= 0.0001;

        $mobilAktif = Mobil::query()->aktif()->with(['penilaians', 'gambars'])->get();
        $siapProduksi = $mobilAktif->filter(fn (Mobil $mobil) => $kelayakan->siap($mobil, $kriteria))->count();

        $permintaanTerbaru = PermintaanRekomendasi::query()
            ->withCount('hasilRekomendasis')
            ->latest('tanggal_permintaan')
            ->limit(5)
            ->get();

        $topHasil = $permintaanTerbaru->first()
            ?->hasilRekomendasis()
            ->with('mobil')
            ->orderBy('peringkat')
            ->first();

        return view('admin.dashboard', [
            'totalMobil' => Mobil::query()->count(),
            'mobilAktif' => $mobilAktif->count(),
            'mobilTerverifikasi' => Mobil::query()->where('status_verifikasi', 'terverifikasi')->count(),
            'totalHargaPerluVerifikasi' => Mobil::query()->where('status_harga', 'perlu_verifikasi')->count(),
            'kriteriaAktif' => $kriteria->count(),
            'totalKriteria' => Kriteria::query()->count(),
            'totalSubkriteria' => Subkriteria::query()->count(),
            'totalPenilaian' => Penilaian::query()->count(),
            'totalPermintaan' => PermintaanRekomendasi::query()->count(),
            'perluVerifikasi' => Mobil::query()->where('status_verifikasi', 'draft')->count()
                + Penilaian::query()->where('status_verifikasi', 'belum_verifikasi')->count(),
            'dataKedaluwarsa' => Mobil::query()
                ->whereNotNull('kedaluwarsa_data')
                ->whereDate('kedaluwarsa_data', '<', today())
                ->count(),
            'galeriBelumAda' => Mobil::query()->doesntHave('gambars')->count(),
            'kriteria' => $kriteria,
            'totalBobot' => $totalBobot,
            'konfigurasiValid' => $konfigurasiValid,
            'siapProduksi' => $siapProduksi,
            'belumSiap' => $mobilAktif->count() - $siapProduksi,
            'permintaanTerbaru' => $permintaanTerbaru,
            'topHasil' => $topHasil,
            'pendingMobils' => Mobil::query()
                ->where('status_verifikasi', 'draft')
                ->latest()
                ->limit(4)
                ->get(),
            'pendingPenilaians' => Penilaian::query()
                ->where('status_verifikasi', 'belum_verifikasi')
                ->with(['mobil', 'kriteria'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
