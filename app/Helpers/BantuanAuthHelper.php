<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

if (! function_exists('sudahLogin')) {
    /**
     * Mengecek apakah pengguna sedang terautentikasi pada guard web.
     */
    function sudahLogin(): bool
    {
        return Auth::guard('web')->check();
    }
}

if (! function_exists('getAuthUser')) {
    /**
     * Mengambil model User yang sedang login, atau false jika belum login.
     */
    function getAuthUser(): User|false
    {
        if (! sudahLogin()) {
            return false;
        }

        /** @var User|null $user */
        $user = Auth::guard('web')->user();

        return $user ?? false;
    }
}
