<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman form login Admin & Mahasiswa.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (sudahLogin()) {
            $user = getAuthUser();
            if ($user !== false && $user->role_text === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        return view('auth.login');
    }

    /**
     * Memproses login manual menggunakan Auth::guard('web')->attempt().
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credential = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::guard('web')->attempt($credential, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = getAuthUser();

            if ($user !== false && $user->role_text === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang kembali, ' . $user->name . '.');
            }

            return redirect()->route('home')
                ->with('success', 'Berhasil masuk sebagai Mahasiswa (' . ($user !== false ? $user->name : '') . ').');
        }

        return redirect()->back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password yang Anda masukkan salah.');
    }

    /**
     * Menampilkan halaman registrasi akun Mahasiswa.
     */
    public function showRegister(): View|RedirectResponse
    {
        if (sudahLogin()) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    /**
     * Memproses pendaftaran akun baru Mahasiswa.
     */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'mahasiswa',
        ]);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Akun Mahasiswa berhasil dibuat. Anda akan menerima notifikasi pengumuman terbaru.');
    }

    /**
     * Mengakhiri sesi pengguna yang sedang login.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar dari sistem.');
    }
}
