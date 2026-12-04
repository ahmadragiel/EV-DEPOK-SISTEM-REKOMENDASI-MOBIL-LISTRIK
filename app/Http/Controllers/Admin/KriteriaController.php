<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BobotKriteriaRequest;
use App\Http\Requests\KriteriaRequest;
use App\Models\Kriteria;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    public function index(): View
    {
        $kriteria = Kriteria::query()
            ->withCount(['penilaians', 'subkriterias'])
            ->orderBy('kode')
            ->get();

        $totalBobot = (float) $kriteria->where('is_aktif', true)->sum('bobot');

        return view('admin.kriteria.index', [
            'kriteria' => $kriteria,
            'totalBobot' => $totalBobot,
            'konfigurasiValid' => $kriteria->where('is_aktif', true)->isNotEmpty() && abs($totalBobot - 1.0) <= 0.0001,
        ]);
    }

    public function create(): View
    {
        return view('admin.kriteria.create', [
            'kriteria' => new Kriteria(['jenis' => 'benefit', 'is_aktif' => true, 'bobot' => 0]),
        ]);
    }

    public function store(KriteriaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['admin_id'] = $request->user()->id;
        $data['kode'] = strtoupper($data['kode']);
        $data['is_aktif'] = $request->boolean('is_aktif');

        Kriteria::create($data);

        $total = (float) Kriteria::query()->aktif()->sum('bobot');

        if (abs($total - 1.0) > 0.0001) {
            return redirect()
                ->route('admin.kriteria.index')
                ->with('warning', 'Kriteria tersimpan, tetapi total bobot aktif sekarang '.number_format($total, 4, ',', '.').'. Perhitungan SAW diblokir sampai total bobot 1,0000.');
        }

        return redirect()->route('admin.kriteria.index')->with('status', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria): View
    {
        return view('admin.kriteria.edit', [
            'kriteria' => $kriteria,
        ]);
    }

    public function update(KriteriaRequest $request, Kriteria $kriteria): RedirectResponse
    {
        $data = $request->validated();
        $data['kode'] = strtoupper($data['kode']);
        $data['is_aktif'] = $request->boolean('is_aktif');

        $kriteria->update($data);

        $total = (float) Kriteria::query()->aktif()->sum('bobot');

        if (abs($total - 1.0) > 0.0001) {
            return redirect()
                ->route('admin.kriteria.index')
                ->with('warning', 'Kriteria diperbarui, tetapi total bobot aktif sekarang '.number_format($total, 4, ',', '.').'. Perhitungan SAW diblokir sampai total bobot 1,0000.');
        }

        return redirect()->route('admin.kriteria.index')->with('status', 'Kriteria berhasil diperbarui.');
    }

    public function toggle(Kriteria $kriteria): RedirectResponse
    {
        $activate = ! $kriteria->is_aktif;

        $otherTotal = (float) Kriteria::query()
            ->aktif()
            ->whereKeyNot($kriteria->id)
            ->sum('bobot');

        $newTotal = $otherTotal + ($activate ? (float) $kriteria->bobot : 0.0);

        if (abs($newTotal - 1.0) > 0.0001) {
            return back()->withErrors([
                'kriteria' => 'Status tidak diubah. Total bobot aktif akan menjadi '.number_format($newTotal, 4, ',', '.').'. Sesuaikan bobot terlebih dahulu agar total tetap 1,0000.',
            ]);
        }

        $kriteria->update(['is_aktif' => $activate]);

        return back()->with('status', $activate ? 'Kriteria diaktifkan.' : 'Kriteria dinonaktifkan.');
    }

    public function updateBobot(BobotKriteriaRequest $request): RedirectResponse
    {
        $bobot = $request->validated()['bobot'];
        $criteria = Kriteria::query()->aktif()->get();

        DB::transaction(function () use ($criteria, $bobot) {
            foreach ($criteria as $criterion) {
                $criterion->update(['bobot' => $bobot[$criterion->id]]);
            }
        });

        return redirect()->route('admin.kriteria.index')->with('status', 'Bobot kriteria berhasil disimpan. Total bobot 1,0000.');
    }
}
