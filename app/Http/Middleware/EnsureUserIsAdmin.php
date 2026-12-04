<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check() || ! Auth::user() instanceof Admin) {
            Auth::logout();

            return redirect()
                ->route('admin.login')
                ->withErrors(['username' => 'Silakan masuk sebagai administrator untuk membuka halaman tersebut.']);
        }

        return $next($request);
    }
}
