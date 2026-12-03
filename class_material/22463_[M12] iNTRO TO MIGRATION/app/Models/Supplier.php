<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Supplier extends Authenticatable
{
    protected $connection = "koneksi_supp";
    protected $table = "supplier";
    protected $primaryKey = 'supp_id';
    public $incrementing = true;
    public $timestamps = false;
    protected $appends = ["role_text", "emailnya"];

    public function getEmailnyaAttribute()
    {
        return $this->supp_email;
    }

    public function getRoleTextAttribute()
    {
        return "supplier";
    }

    public function getAuthPasswordName()
    {
        return "supp_password";
    }
}
