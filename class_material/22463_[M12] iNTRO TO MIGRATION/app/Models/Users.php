<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Users extends Authenticatable
{
    protected $table = "users";
    protected $connection = "mysql";
    protected $primaryKey = 'username';
    public $incrementing = false;
    public $timestamps = false;

    // virtual kolom, kolom yang tidak ada didatabase, tapi kita buatkan
    protected $appends = ["role_text", "emailnya"];

    public function getEmailnyaAttribute()
    {
        return $this->email;
    }

    public function getRoleTextAttribute()
    {
        // untuk membuat isi dari virtual kolom, nama function diawali get, diakhiri Attribute
        if ($this->role == 0) {
            return "admin";
        } else {
            return "pengguna";
        }
    }

    /**
     * 2. COCOKAN NAMA KOLOM PASSWORD DI DATABASE
     */
    public function getAuthPasswordName()
    {
        return "password";
    }

    public function Toko()
    {
        // balik saja kalau ketemunya NULL
        // return $this->hasOne(Toko::class, 'username', 'toko_owner'); // salah
        // return $this->hasOne(Toko::class, 'toko_owner', 'username'); // benar
        return $this->belongsTo(Toko::class, 'username', 'toko_owner'); // benar
    }
}
