<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Handle an incoming request berdasarkan daftar role yang diizinkan.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next, string ...$boleh): Response
    {
        $user = getAuthUser();

        if ($user === false) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
        }

        foreach ($boleh as $role) {
            if ($user->role_text === $role) {
                return $next($request);
            }
        }

        return redirect()->route('home')
            ->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
    }
}
