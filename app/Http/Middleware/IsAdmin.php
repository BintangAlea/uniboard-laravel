<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Pastikan hanya user dengan role admin yang dapat mengakses rute admin.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = getAuthUser();

        if ($user === false) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengakses Dashboard Admin.');
        }

        if ($user->role_text !== 'admin') {
            return redirect()->route('home')
                ->with('error', 'Akses ditolak. Halaman tersebut hanya dapat diakses oleh Admin.');
        }

        return $next($request);
    }
}
