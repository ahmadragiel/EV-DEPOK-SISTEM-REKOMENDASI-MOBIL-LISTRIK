<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubkriteriaRequest;
use App\Models\Kriteria;
use App\Models\Subkriteria;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubkriteriaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Subkriteria::query()->with('kriteria')->orderBy('kriteria_id')->orderBy('skor');

        if ($request->filled('kriteria_id')) {
            $query->where('kriteria_id', $request->input('kriteria_id'));
        }

        return view('admin.subkriteria.index', [
            'subkriteria' => $query->paginate(20)->withQueryString(),
            'kriteria' => Kriteria::query()->orderBy('kode')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $defaultKriteria = Kriteria::query()->where('kode', 'C4')->value('id')
            ?? Kriteria::query()->value('id');

        return view('admin.subkriteria.create', [
            'subkriteria' => new Subkriteria([
                'kriteria_id' => $request->input('kriteria_id', $defaultKriteria),
                'skor' => 1,
            ]),
            'kriteria' => Kriteria::query()->orderBy('kode')->get(),
        ]);
    }

    public function store(SubkriteriaRequest $request): RedirectResponse
    {
        Subkriteria::create($request->validated());

        return redirect()->route('admin.subkriteria.index')->with('status', 'Subkriteria berhasil ditambahkan.');
    }

    public function edit(Subkriteria $subkriteria): View
    {
        return view('admin.subkriteria.edit', [
            'subkriteria' => $subkriteria,
            'kriteria' => Kriteria::query()->orderBy('kode')->get(),
        ]);
    }

    public function update(SubkriteriaRequest $request, Subkriteria $subkriteria): RedirectResponse
    {
        $subkriteria->update($request->validated());

        return redirect()->route('admin.subkriteria.index')->with('status', 'Subkriteria berhasil diperbarui.');
    }

    public function destroy(Subkriteria $subkriteria): RedirectResponse
    {
        $subkriteria->delete();

        return redirect()->route('admin.subkriteria.index')->with('status', 'Subkriteria dihapus. Nilai penilaian numerik tidak berubah.');
    }
}
