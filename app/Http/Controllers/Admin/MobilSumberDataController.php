<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MobilSumberDataRequest;
use App\Models\Mobil;
use App\Models\MobilSumberData;
use Illuminate\Http\RedirectResponse;

class MobilSumberDataController extends Controller
{
    public function store(MobilSumberDataRequest $request, Mobil $mobil): RedirectResponse
    {
        $mobil->sumberData()->create($request->validated());

        return back()->with('status', 'Sumber data atribut berhasil ditambahkan.');
    }

    public function update(MobilSumberDataRequest $request, Mobil $mobil, MobilSumberData $sumber): RedirectResponse
    {
        abort_unless($sumber->mobil_id === $mobil->id, 404);

        $sumber->update($request->validated());

        return back()->with('status', 'Sumber data atribut berhasil diperbarui.');
    }

    public function destroy(Mobil $mobil, MobilSumberData $sumber): RedirectResponse
    {
        abort_unless($sumber->mobil_id === $mobil->id, 404);

        $sumber->delete();

        return back()->with('status', 'Sumber data atribut dihapus.');
    }
}
