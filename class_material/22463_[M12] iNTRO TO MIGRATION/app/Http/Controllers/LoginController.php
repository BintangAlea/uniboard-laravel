<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        return view('auth.login');
    }
    public function doLogin(Request $request)
    {
        if ($request->role == 1) {
            //supplier
            $credential = [
                "supp_username" => $request->username,
                "password" => $request->password
            ];

            if (Auth::guard("satpam_supplier")->attempt($credential)) {
                // berhasil
                // dd(getAuthUser());
                return redirect('contoh/aboutme');
            } else {
                // gagal
                return redirect()->back()->with("pesan", 'Gagal login kawan');
            }
        } else {
            /**
             * 1. siapkan dulu credentials-nya
             * - siapkan "username"-nya TAPI nama kolomnya sesuai dengan yang kita mau
             * - siapkan "password"-nya TAPI TIDAK PEDULI DIDATABASE, NAMA KOLOMNYA APA, DISINI WAJIB MENULIS "password"
             */
            $credential = [
                "username" => $request->username,
                "password" => $request->password
            ];

            /**
             * 3. Minta Auth untuk mengecek loginnya kita
             * - Supaya aman, sebut nama satpam (guard) yang mau kita minta untuk cek
             */
            if (Auth::guard("web")->attempt($credential)) {
            // berhasil

                /**
                 * ASUMSIKAN ATTEMPT BERHASIL /LOGIN BERHASIL
                 * untuk mendapatkan data user, Auth::user()
                 */
                // dd(getAuthUser());
                if (getAuthUser()->role_text == "admin") {
                    return redirect('tutordb');
                } else {
                    return redirect('toko');
                }
            } else {
                // gagal
                return redirect()->back()->with("pesan", 'Gagal login kawan');
            }
        }
    }
    public function logout(Request $request)
    {
        Auth::guard("web")->logout();
        Auth::guard("satpam_supplier")->logout();
        return redirect('login');
    }


    public function kecualiSupplier(Request $request)
    {
        echo $request->katarahasia;
        echo "Halaman ini hanya boleh diakses oleh NON-SUPPLIER";
    }
}
