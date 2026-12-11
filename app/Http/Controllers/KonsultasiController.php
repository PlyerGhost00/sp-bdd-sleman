<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\DetailKonsultasi;
use App\Services\DempsterShafer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KonsultasiController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala')->get();

        return view('konsultasi.index', compact('gejalas'));
    }

    public function store(Request $request, DempsterShafer $ds)
    {
        $validated = $request->validate([
            'nama_pengguna' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            'umur' => ['required', 'integer', 'min:1', 'max:120'],
            'gejala_ids' => ['required', 'array', 'min:1'],
            'gejala_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:gejala,id_gejala',
            ],
        ]);

        $hasil = DB::transaction(function () use ($validated, $ds) {
            $gejalas = Gejala::whereIn(
                'id_gejala',
                $validated['gejala_ids']
            )
                ->orderBy('kode_gejala')
                ->lockForUpdate()
                ->get();

            if ($gejalas->count() !== count($validated['gejala_ids'])) {
                throw ValidationException::withMessages([
                    'gejala_ids' => 'Sebagian gejala tidak tersedia. Silakan ulangi konsultasi.',
                ]);
            }

            $perhitungan = $ds->calculate($gejalas);

            $konsultasi = Konsultasi::create([
                'nama_pengguna' => $validated['nama_pengguna'],
                'gender' => $validated['gender'],
                'umur' => $validated['umur'],
                'persentase_bdd' => $perhitungan['percentage'],
                'hasil_diagnosis' => null,
                'tanggal_konsultasi' => now(),
            ]);

            foreach ($gejalas as $gejala) {
                DetailKonsultasi::create([
                    'id_konsultasi' => $konsultasi->id_konsultasi,
                    'id_gejala' => $gejala->id_gejala,
                    'kode_gejala_snapshot' => $gejala->kode_gejala,
                    'nama_gejala_snapshot' => $gejala->nama_gejala,
                    'bobot_snapshot' => $gejala->bobot,
                ]);
            }

            return [
                'konsultasi' => $konsultasi,
                'gejalas' => $gejalas,
                'perhitungan' => $perhitungan,
            ];
        });

        return view('konsultasi.hasil', [
            'konsultasi' => $hasil['konsultasi'],
            'gejalas' => $hasil['gejalas'],
            'perhitungan' => $hasil['perhitungan'],
        ]);
    }
}
