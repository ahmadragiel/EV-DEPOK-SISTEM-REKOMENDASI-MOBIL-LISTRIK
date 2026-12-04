<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MobilGambarRequest;
use App\Models\Mobil;
use App\Models\MobilGambar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MobilGambarController extends Controller
{
    public function store(MobilGambarRequest $request, Mobil $mobil): RedirectResponse
    {
        $data = $request->validated();
        unset($data['gambar']);

        if (! $request->hasFile('gambar')) {
            return back()->withInput()->withErrors(['gambar' => 'Pilih berkas gambar yang akan diunggah.']);
        }

        $path = $request->file('gambar')->store('mobil/'.$mobil->id, 'public');
        $data['path'] = $path;
        $data['urutan'] = $data['urutan'] ?? (((int) $mobil->gambars()->max('urutan')) + 1);
        $data['is_utama'] = $data['is_utama'] || ! $mobil->gambars()->exists();

        try {
            DB::transaction(function () use ($mobil, $data) {
                if ($data['is_utama']) {
                    $mobil->gambars()->update(['is_utama' => false]);
                }

                $gambar = $mobil->gambars()->create($data);

                if ($gambar->is_utama) {
                    $mobil->update(['gambar' => $gambar->path]);
                }
            });
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($path);

            throw $exception;
        }

        return back()->with('status', 'Gambar galeri berhasil ditambahkan.');
    }

    public function update(MobilGambarRequest $request, Mobil $mobil, MobilGambar $gambar): RedirectResponse
    {
        abort_unless($gambar->mobil_id === $mobil->id, 404);

        $data = $request->validated();
        unset($data['gambar']);

        $oldPath = $gambar->path;
        $newPath = null;

        if ($request->hasFile('gambar')) {
            $newPath = $request->file('gambar')->store('mobil/'.$mobil->id, 'public');
            $data['path'] = $newPath;
        }

        $wasMain = $mobil->gambar_utama?->is($gambar) ?? false;

        try {
            DB::transaction(function () use ($mobil, $gambar, $data, $wasMain) {
                if ($data['is_utama']) {
                    $mobil->gambars()->whereKeyNot($gambar->id)->update(['is_utama' => false]);
                }

                $gambar->update($data);

                if ($gambar->is_utama) {
                    $mobil->update(['gambar' => $gambar->path]);
                } elseif ($wasMain) {
                    $berikutnya = $mobil->gambars()->whereKeyNot($gambar->id)->first();

                    if ($berikutnya) {
                        $berikutnya->update(['is_utama' => true]);
                        $mobil->update(['gambar' => $berikutnya->path]);
                    } else {
                        $gambar->update(['is_utama' => true]);
                        $mobil->update(['gambar' => $gambar->path]);
                    }
                }
            });
        } catch (\Throwable $exception) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            throw $exception;
        }

        if ($newPath && $oldPath && ! str_starts_with($oldPath, 'images/')) {
            Storage::disk('public')->delete($oldPath);
        }

        return back()->with('status', 'Gambar galeri berhasil diperbarui.');
    }

    public function destroy(Mobil $mobil, MobilGambar $gambar): RedirectResponse
    {
        abort_unless($gambar->mobil_id === $mobil->id, 404);

        $oldPath = $gambar->path;
        $wasMain = ($mobil->gambar_utama?->is($gambar) ?? false) || $mobil->gambar === $gambar->path;

        DB::transaction(function () use ($mobil, $gambar, $wasMain) {
            $gambar->delete();

            if ($wasMain) {
                $berikutnya = $mobil->gambars()->first();
                $berikutnya?->update(['is_utama' => true]);
                $mobil->update(['gambar' => $berikutnya?->path]);
            }
        });

        if ($oldPath && ! str_starts_with($oldPath, 'images/')) {
            Storage::disk('public')->delete($oldPath);
        }

        return back()->with('status', 'Gambar galeri dihapus.');
    }

    public function utama(Mobil $mobil, MobilGambar $gambar): RedirectResponse
    {
        abort_unless($gambar->mobil_id === $mobil->id, 404);

        DB::transaction(function () use ($mobil, $gambar) {
            $mobil->gambars()->update(['is_utama' => false]);
            $gambar->refresh()->update(['is_utama' => true]);
            $mobil->update(['gambar' => $gambar->path]);
        });

        return back()->with('status', 'Gambar utama diperbarui.');
    }
}
