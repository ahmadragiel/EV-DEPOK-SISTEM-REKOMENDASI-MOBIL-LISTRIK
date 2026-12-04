<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPasswordRequest;
use App\Http\Requests\AdminProfileRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.pengaturan.index', [
            'admin' => $request->user(),
        ]);
    }

    public function updateProfile(AdminProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()->route('admin.pengaturan.index')->with('status', 'Profil administrator berhasil diperbarui.');
    }

    public function updatePassword(AdminPasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated()['password'],
        ]);

        $request->session()->regenerate();

        return redirect()->route('admin.pengaturan.index')->with('status', 'Password berhasil diubah.');
    }
}
