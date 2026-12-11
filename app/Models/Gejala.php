<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gejala extends Model
{
    protected $table = 'gejala';

    protected $primaryKey = 'id_gejala';

    protected $fillable = [
        'kode_gejala',
        'nama_gejala',
        'bobot',
    ];

    public function detailKonsultasi(): HasMany
    {
        return $this->hasMany(
            DetailKonsultasi::class,
            'id_gejala',
            'id_gejala'
        );
    }
}
