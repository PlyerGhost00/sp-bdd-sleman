<?php

namespace App\Http\Controllers\Pakar;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\DetailKonsultasi;
use App\Services\DempsterShafer;

class RiwayatKonsultasiController extends Controller
{
    public function index()
    {
        $konsultasis = Konsultasi::orderBy(
            'tanggal_konsultasi',
            'desc'
        )->paginate(10);

        return view('pakar.konsultasi.index', compact('konsultasis'));
    }

    public function show($id, DempsterShafer $ds)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        $detailGejala = DetailKonsultasi::with('gejala')
            ->where('id_konsultasi', $id)
            ->get();

        // Periksa apakah seluruh detail memiliki snapshot lengkap.
        $hasSnapshot = $detailGejala->isNotEmpty()
            && $detailGejala->every(function ($detail) {
                return $detail->kode_gejala_snapshot !== null
                    && $detail->nama_gejala_snapshot !== null
                    && $detail->bobot_snapshot !== null;
            });

        $perhitungan = null;

        if ($hasSnapshot) {
            // Bangun objek gejala berdasarkan snapshot historis.
            $gejalas = $detailGejala->map(function ($detail) {
                return new Gejala([
                    'kode_gejala' => $detail->kode_gejala_snapshot,
                    'nama_gejala' => $detail->nama_gejala_snapshot,
                    'bobot' => $detail->bobot_snapshot,
                ]);
            });

            $perhitungan = $ds->calculate($gejalas);
        }

        return view('pakar.konsultasi.show', compact(
            'konsultasi',
            'detailGejala',
            'perhitungan',
            'hasSnapshot'
        ));
    }
}
