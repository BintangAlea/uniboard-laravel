<?php

use Illuminate\Support\Facades\Auth;

function sudahLogin()
{
    if (Auth::guard('web')->check() || Auth::guard('satpam_supplier')->check()) {
        return true;
    } else {
        return false;
    }
}

function getAuthUser()
{
    if (sudahLogin() == false) {
        // return false, karena setelah tanya ke 2 satpam ternyata belum pernah ada yang login
        return false;
    } else {
        if (Auth::guard('web')->check()) {
            return Auth::guard('web')->user();
        } else {
            return Auth::guard('satpam_supplier')->user();
        }
    }
}

function tambah($a, $b)
{
    return $a + $b;
}


/**
 * Setelah membuat helper, jangan lupa di daftarkan di composer.json
 * 
 * composer dump-autoload
 * composer du
 * 
 * baru dijalankan ulang server
 */
