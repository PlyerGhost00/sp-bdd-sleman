<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pakar extends Authenticatable
{
    protected $table = 'pakar';

    protected $primaryKey = 'id_pakar';

    protected $fillable = [
        'nama_pakar',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}
