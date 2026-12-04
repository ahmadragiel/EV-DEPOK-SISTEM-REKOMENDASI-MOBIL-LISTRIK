<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MobilRequest;
use App\Models\Kriteria;
use App\Models\Mobil;
use App\Services\KelayakanMobilService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MobilController extends Controller
{
    public function index(Request $request): View
    {
        $query = Mobil::query()->withCount(['penilaians', 'gambars'])->latest();

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($subquery) use ($term) {
                $subquery->where('merek', 'like', "%{$term}%")
                    ->orWhere('model', 'like', "%{$term}%")
                    ->orWhere('varian', 'like', "%{$term}%")
                    ->orWhere('kode_alternatif', 'like', "%{$term}%");
            });
        }

        if (in_array($request->input('status'), ['draft', 'terverifikasi'], true)) {
            $query->where('status_verifikasi', $request->input('status'));
        }

        if (in_array($request->input('status_harga'), ['terverifikasi', 'perlu_verifikasi'], true)) {
            $query->where('status_harga', $request->input('status_harga'));
        }

        if (in_array($request->input('aktif'), ['0', '1'], true)) {
            $query->where('is_aktif', $request->input('aktif') === '1');
        }

        if ($request->input('freshness') === 'kedaluwarsa') {
            $query->whereNotNull('kedaluwarsa_data')->whereDate('kedaluwarsa_data', '<', today());
        }

        return view('admin.mobil.index', [
            'mobils' => $query->paginate(10)->withQueryString(),
            'totalMobil' => Mobil::query()->count(),
            'totalTerverifikasi' => Mobil::query()->where('status_verifikasi', 'terverifikasi')->count(),
            'totalDraft' => Mobil::query()->where('status_verifikasi', 'draft')->count(),
            'totalHargaPerluVerifikasi' => Mobil::query()->where('status_harga', 'perlu_verifikasi')->count(),
            'totalNonaktif' => Mobil::query()->where('is_aktif', false)->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.mobil.create', [
            'mobil' => new Mobil([
                'status_verifikasi' => 'draft',
                'status_harga' => 'perlu_verifikasi',
                'is_aktif' => true,
            ]),
        ]);
    }

    public function store(MobilRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['admin_id'] = $request->user()->id;
        $data['is_aktif'] = $request->boolean('is_aktif');
        $data['slug'] = Mobil::buatSlug($data['merek'], $data['model'], $data['varian'], $data['kode_alternatif'] ?? null);

        $mobil = DB::transaction(function () use ($data) {
            $mobil = Mobil::create($data);
            $this->catatRiwayatHarga($mobil);

            return $mobil;
        });

        return redirect()
            ->route('admin.mobil.show', $mobil)
            ->with('status', 'Data mobil berhasil ditambahkan.');
    }

    public function show(Mobil $mobil, KelayakanMobilService $kelayakan): View
    {
        $mobil->load(['penilaians.kriteria', 'gambars', 'sumberData', 'hargaRiwayats']);
        $kriteria = Kriteria::query()->aktif()->orderBy('kode')->get();
        $penilaians = $mobil->penilaians->keyBy('kriteria_id');

        $missing = $kriteria->filter(function (Kriteria $criterion) use ($penilaians) {
            $penilaian = $penilaians->get($criterion->id);

            return $penilaian === null || ! is_numeric($penilaian->nilai);
        })->pluck('kode');

        return view('admin.mobil.show', [
            'mobil' => $mobil,
            'kriteria' => $kriteria,
            'penilaians' => $penilaians,
            'missing' => $missing,
            'alasanTidakSiap' => $kelayakan->alasan($mobil, $kriteria),
        ]);
    }

    public function edit(Mobil $mobil): View
    {
        return view('admin.mobil.edit', [
            'mobil' => $mobil,
        ]);
    }

    public function update(MobilRequest $request, Mobil $mobil): RedirectResponse
    {
        $data = $request->validated();
        $data['is_aktif'] = $request->boolean('is_aktif');

        DB::transaction(function () use ($mobil, $data) {
            $mobil->update($data);

            $identitasBerubah = $mobil->wasChanged(['merek', 'model', 'varian', 'kode_alternatif']);
            $hargaBerubah = $mobil->wasChanged(['harga', 'status_harga', 'tanggal_harga']);

            if ($identitasBerubah) {
                $mobil->slug = Mobil::buatSlug($mobil->merek, $mobil->model, $mobil->varian, $mobil->kode_alternatif, $mobil->id);
                $mobil->save();
            }

            if ($hargaBerubah) {
                $this->catatRiwayatHarga($mobil);
            }
        });

        return redirect()
            ->route('admin.mobil.show', $mobil)
            ->with('status', 'Data mobil berhasil diperbarui.');
    }

    public function review(Request $request, Mobil $mobil): RedirectResponse
    {
        $data = $request->validate([
            'terakhir_diperiksa' => ['required', 'date', 'before_or_equal:today'],
            'kedaluwarsa_data' => ['nullable', 'date', 'after:terakhir_diperiksa'],
            'status_verifikasi' => ['required', 'in:draft,terverifikasi'],
            'status_harga' => ['required', 'in:terverifikasi,perlu_verifikasi'],
            'tanggal_harga' => ['nullable', 'date', 'before_or_equal:today'],
            'kota_harga' => ['nullable', 'string', 'max:80'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($data['status_harga'] === 'terverifikasi') {
            $errors = [];

            if (empty($data['tanggal_harga'])) {
                $errors['tanggal_harga'] = 'Tanggal harga wajib diisi saat harga dinyatakan terverifikasi.';
            }
            if (empty($data['kota_harga'])) {
                $errors['kota_harga'] = 'Kota harga wajib diisi saat harga dinyatakan terverifikasi.';
            }
            if (! ($mobil->sumber_utama || $mobil->sumber_data)) {
                $errors['sumber_utama'] = 'Sumber harga resmi wajib tersedia sebelum harga dinyatakan terverifikasi.';
            }
            if (! ($mobil->url_sumber_utama ?: $mobil->url_sumber)) {
                $errors['url_sumber_utama'] = 'Tautan sumber harga resmi wajib tersedia sebelum harga dinyatakan terverifikasi.';
            }

            if ($errors !== []) {
                return back()->withInput()->withErrors($errors);
            }
        }

        if ($data['status_verifikasi'] === 'terverifikasi') {
            $required = [
                'sumber_data' => 'Sumber data',
                'sumber_utama' => 'Nama sumber utama',
                'tanggal_akses' => 'Tanggal akses sumber',
                'standar_jarak' => 'Standar jarak tempuh',
                'kapasitas_baterai' => 'Kapasitas baterai',
                'tipe_baterai' => 'Tipe baterai',
                'garansi_kendaraan_tahun' => 'Garansi kendaraan',
                'skor_layanan' => 'Skor layanan',
                'waktu_pengisian' => 'Waktu pengisian DC',
                'dc_soc_mulai' => 'SOC awal pengisian DC',
                'dc_soc_akhir' => 'SOC akhir pengisian DC',
            ];
            $errors = [];

            foreach ($required as $field => $label) {
                if ($mobil->{$field} === null || $mobil->{$field} === '') {
                    $errors[$field] = $label.' wajib tersedia sebelum kendaraan dinyatakan terverifikasi.';
                }
            }

            if (! ($mobil->url_sumber_utama ?: $mobil->url_sumber)) {
                $errors['url_sumber_utama'] = 'Tautan sumber utama wajib tersedia sebelum kendaraan dinyatakan terverifikasi.';
            }

            if ($errors !== []) {
                return back()->withInput()->withErrors($errors);
            }

            $data['tanggal_verifikasi'] = $data['terakhir_diperiksa'];
        }

        $mobil->update($data);

        if ($mobil->wasChanged(['status_harga', 'tanggal_harga'])) {
            $this->catatRiwayatHarga($mobil);
        }

        return back()->with('status', 'Pemeriksaan data tersimpan. Status dan tanggal freshness diperbarui.');
    }

    private function catatRiwayatHarga(Mobil $mobil): void
    {
        if ($mobil->tanggal_harga === null) {
            return;
        }

        $mobil->hargaRiwayats()->create([
            'harga' => $mobil->harga,
            'tanggal' => $mobil->tanggal_harga,
            'kota' => $mobil->kota_harga,
            'sumber' => $mobil->sumber_utama ?: ($mobil->sumber_data ?: 'Belum diverifikasi: input administrator'),
            'url_sumber' => $mobil->url_sumber_utama ?: $mobil->url_sumber,
            'status' => $mobil->status_harga,
            'catatan' => $mobil->catatan_verifikasi,
        ]);
    }

    public function nonaktif(Mobil $mobil): RedirectResponse
    {
        $mobil->update(['is_aktif' => false]);

        return back()->with('status', 'Mobil dinonaktifkan. Riwayat rekomendasi tetap tersimpan.');
    }

    public function aktifkan(Mobil $mobil): RedirectResponse
    {
        $mobil->update(['is_aktif' => true]);

        return back()->with('status', 'Mobil diaktifkan kembali.');
    }
}
