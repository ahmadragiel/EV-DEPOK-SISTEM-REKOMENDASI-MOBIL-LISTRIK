<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PenilaianRequest;
use App\Models\Kriteria;
use App\Models\Mobil;
use App\Models\Penilaian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index(Request $request): View
    {
        $query = Penilaian::query()->with(['mobil', 'kriteria'])->latest();

        if ($request->filled('mobil_id')) {
            $query->where('mobil_id', $request->input('mobil_id'));
        }

        if ($request->filled('kriteria_id')) {
            $query->where('kriteria_id', $request->input('kriteria_id'));
        }

        if (in_array($request->input('status'), ['belum_verifikasi', 'terverifikasi'], true)) {
            $query->where('status_verifikasi', $request->input('status'));
        }

        return view('admin.penilaian.index', [
            'penilaians' => $query->paginate(15)->withQueryString(),
            'mobils' => Mobil::query()->orderBy('merek')->orderBy('model')->get(),
            'kriterias' => Kriteria::query()->orderBy('kode')->get(),
            'totalPenilaian' => Penilaian::query()->count(),
            'totalTerverifikasi' => Penilaian::query()->where('status_verifikasi', 'terverifikasi')->count(),
            'totalBelum' => Penilaian::query()->where('status_verifikasi', 'belum_verifikasi')->count(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.penilaian.create', [
            'penilaian' => new Penilaian([
                'mobil_id' => $request->input('mobil_id'),
                'kriteria_id' => $request->input('kriteria_id'),
                'status_verifikasi' => 'belum_verifikasi',
            ]),
            'mobils' => Mobil::query()->orderBy('merek')->orderBy('model')->get(),
            'kriterias' => Kriteria::query()->orderBy('kode')->get(),
        ]);
    }

    public function store(PenilaianRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Penilaian::create($data);

        return redirect()->route('admin.penilaian.index')->with('status', 'Penilaian berhasil ditambahkan.');
    }

    public function edit(Penilaian $penilaian): View
    {
        return view('admin.penilaian.edit', [
            'penilaian' => $penilaian,
            'mobils' => Mobil::query()->orderBy('merek')->orderBy('model')->get(),
            'kriterias' => Kriteria::query()->orderBy('kode')->get(),
        ]);
    }

    public function update(PenilaianRequest $request, Penilaian $penilaian): RedirectResponse
    {
        $data = $request->validated();

        $penilaian->update($data);

        return redirect()->route('admin.penilaian.index')->with('status', 'Penilaian berhasil diperbarui.');
    }

    public function destroy(Penilaian $penilaian): RedirectResponse
    {
        $penilaian->delete();

        return redirect()->route('admin.penilaian.index')->with('status', 'Penilaian dihapus. Snapshot riwayat rekomendasi tidak berubah.');
    }
}
