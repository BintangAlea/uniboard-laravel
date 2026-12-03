<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// buat pakai php artisan make:middleware CekRole

/**
 * Middleware : program kecil antara route dan controller
 * 
 * Tugas Middleware:
 * 1. Menolak Request
 * 2. Meneruskan Request
 * 3. Meneruskan Request + Mengubah isi request
 * 
 * 
 * HTTP CODE:
 * 1. 1xx : INFO
 * 2. 2xx : Success contoh 200 (OK) 204 (OK tanpa isi)
 * 3. 3xx : Redirect
 * 4. 4xx : Error Salah User Contohnya 404 NOT FOUND, 403 Forbidden, 401 Unauthorized
 * 5. 5xx : Error Salah Program Contohnya 502 Bad Gateway, 500 Server Error
 */

class CekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$boleh): Response
    {
        if (getAuthUser() == false) {
            return redirect('login');
        }

        foreach ($boleh as $b) {
            if (getAuthUser()->role_text == $b) {
                // role cocok 
                $request['katarahasia'] = "Hidup jo....";
                return $next($request);
            }
        }

        // menolak request karena role tidak benar
        abort(403);
    }
}
