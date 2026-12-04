<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogFilterRequest;
use App\Models\Kriteria;
use App\Models\Mobil;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(CatalogFilterRequest $request): View
    {
        $filters = $request->validated();

        $query = Mobil::query()->tampilPublik()->with(['gambars'])->withCount('penilaians');

        if (! empty($filters['q'])) {
            $term = trim($filters['q']);
            $query->where(function ($subquery) use ($term) {
                $subquery->where('merek', 'like', "%{$term}%")
                    ->orWhere('model', 'like', "%{$term}%")
                    ->orWhere('varian', 'like', "%{$term}%")
                    ->orWhere('kode_alternatif', 'like', "%{$term}%");
            });
        }

        if (isset($filters['harga_max']) && $filters['harga_max'] !== null) {
            $query->where('harga', '<=', (float) $filters['harga_max'] * 1_000_000);
        }

        if (isset($filters['jarak_min']) && $filters['jarak_min'] !== null) {
            $query->where('jarak_tempuh', '>=', (int) $filters['jarak_min']);
        }

        if (! empty($filters['tipe_baterai'])) {
            $query->whereNotNull('tipe_baterai')
                ->whereRaw('LOWER(tipe_baterai) = LOWER(?)', [$filters['tipe_baterai']]);
        }

        if (! empty($filters['standar_jarak'])) {
            $query->where('standar_jarak', $filters['standar_jarak']);
        }

        match ($filters['sort'] ?? 'terbaru') {
            'harga_asc' => $query->orderBy('harga'),
            'harga_desc' => $query->orderByDesc('harga'),
            'jarak_asc' => $query->orderBy('jarak_tempuh'),
            'jarak_desc' => $query->orderByDesc('jarak_tempuh'),
            default => $query->latest(),
        };

        $mobils = $query->paginate(9)->withQueryString();

        $tipeBaterai = Mobil::query()
            ->tampilPublik()
            ->whereNotNull('tipe_baterai')
            ->distinct()
            ->orderBy('tipe_baterai')
            ->pluck('tipe_baterai');

        $standarJarak = Mobil::query()
            ->tampilPublik()
            ->whereNotNull('standar_jarak')
            ->distinct()
            ->orderBy('standar_jarak')
            ->pluck('standar_jarak');

        return view('katalog.index', [
            'mobils' => $mobils,
            'filters' => $filters,
            'tipeBaterai' => $tipeBaterai,
            'standarJarak' => $standarJarak,
            'totalPublik' => Mobil::query()->tampilPublik()->count(),
            'adaFilter' => collect($filters)->filter(fn ($value) => $value !== null && $value !== '')->isNotEmpty(),
        ]);
    }

    public function show(Request $request, Mobil $mobil): View
    {
        abort_unless($mobil->is_aktif && $mobil->status_verifikasi === 'terverifikasi', 404);

        $mobil->load(['penilaians.kriteria', 'gambars', 'sumberData', 'hargaRiwayats']);

        $kriteria = Kriteria::query()->aktif()->with('subkriterias')->orderBy('kode')->get();
        $penilaian = $mobil->penilaians->keyBy('kriteria_id');
        $c4 = $kriteria->firstWhere('kode', 'C4');
        $c4Score = $c4 ? $penilaian->get($c4->id)?->nilai : null;
        $rubrikC4 = $c4?->subkriterias->sortBy('skor') ?? collect();

        return view('katalog.show', [
            'mobil' => $mobil,
            'kriteria' => $kriteria,
            'penilaian' => $penilaian,
            'c4' => $c4,
            'c4Score' => $c4Score,
            'rubrikC4' => $rubrikC4,
            'mobilSerupa' => Mobil::query()
                ->tampilPublik()
                ->with('gambars')
                ->whereKeyNot($mobil->id)
                ->limit(3)
                ->get(),
        ]);
    }
}
