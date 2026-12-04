<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermintaanRekomendasi;
use App\Services\HistoricalCalculationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request): View
    {
        $query = PermintaanRekomendasi::query()
            ->with(['hasilRekomendasis.mobil'])
            ->withCount('hasilRekomendasis')
            ->latest('tanggal_permintaan');

        if ($request->filled('q')) {
            $query->where('kode_permintaan', 'like', '%'.trim((string) $request->input('q')).'%');
        }

        return view('admin.riwayat.index', [
            'permintaan' => $query->paginate(15)->withQueryString(),
            'totalPermintaan' => PermintaanRekomendasi::query()->count(),
            'totalHariIni' => PermintaanRekomendasi::query()->whereDate('tanggal_permintaan', today())->count(),
            'totalKosong' => PermintaanRekomendasi::query()->where('total_alternatif', 0)->count(),
        ]);
    }

    public function show(PermintaanRekomendasi $permintaan, HistoricalCalculationService $historical): View
    {
        $permintaan->load(['hasilRekomendasis.mobil']);

        return view('admin.riwayat.show', [
            'permintaan' => $permintaan,
            'perhitungan' => $historical->fromRequest($permintaan),
        ]);
    }
}
