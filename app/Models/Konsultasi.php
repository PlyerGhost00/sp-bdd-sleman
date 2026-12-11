<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Konsultasi extends Model
{
    protected $table = 'konsultasi';

    protected $primaryKey = 'id_konsultasi';

    public $timestamps = false;

    protected $fillable = [
        'nama_pengguna',
        'gender',
        'umur',
        'persentase_bdd',
        'hasil_diagnosis',
        'tanggal_konsultasi',
    ];

    protected $casts = [
        'umur' => 'integer',
        'persentase_bdd' => 'decimal:2',
        'tanggal_konsultasi' => 'datetime',
    ];

    public function detailKonsultasi(): HasMany
    {
        return $this->hasMany(
            DetailKonsultasi::class,
            'id_konsultasi',
            'id_konsultasi'
        );
    }
}
