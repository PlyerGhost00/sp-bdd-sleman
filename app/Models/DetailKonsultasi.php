<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailKonsultasi extends Model
{
    protected $table = 'detail_konsultasi';

    protected $primaryKey = 'id_detail';

    public $timestamps = false;

    protected $fillable = [
        'id_konsultasi',
        'id_gejala',
        'kode_gejala_snapshot',
        'nama_gejala_snapshot',
        'bobot_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'bobot_snapshot' => 'decimal:4',
        ];
    }

    public function konsultasi(): BelongsTo
    {
        return $this->belongsTo(
            Konsultasi::class,
            'id_konsultasi',
            'id_konsultasi'
        );
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(
            Gejala::class,
            'id_gejala',
            'id_gejala'
        );
    }
}
