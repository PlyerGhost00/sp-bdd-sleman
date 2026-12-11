<?php

namespace App\Http\Controllers\Pakar;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GejalaController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala')->paginate(10);

        return view('pakar.gejala.index', compact('gejalas'));
    }

    public function create()
    {
        return view('pakar.gejala.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_gejala' => [
                'required',
                'string',
                'max:10',
                'unique:gejala,kode_gejala',
            ],
            'nama_gejala' => [
                'required',
                'string',
            ],
            'bobot' => [
                'required',
                'numeric',
                'between:0,1',
            ],
        ]);

        Gejala::create($validated);

        return redirect()->route('pakar.gejala.index')
            ->with('success', 'Data gejala berhasil ditambahkan.');
    }

    public function edit(Gejala $gejala)
    {
        return view('pakar.gejala.edit', compact('gejala'));
    }

    public function update(Request $request, Gejala $gejala)
    {
        $validated = $request->validate([
            'kode_gejala' => [
                'required',
                'string',
                'max:10',
                Rule::unique('gejala', 'kode_gejala')
                    ->ignore($gejala->id_gejala, 'id_gejala'),
            ],
            'nama_gejala' => [
                'required',
                'string',
            ],
            'bobot' => [
                'required',
                'numeric',
                'between:0,1',
            ],
        ]);

        $gejala->update($validated);

        return redirect()->route('pakar.gejala.index')
            ->with('success', 'Data gejala berhasil diperbarui.');
    }

    public function destroy(Gejala $gejala)
    {
        $hasil = DB::transaction(function () use ($gejala) {

            $gejalaTerkunci = Gejala::where(
                'id_gejala',
                $gejala->id_gejala
            )
                ->lockForUpdate()
                ->first();

            if (!$gejalaTerkunci) {
                return false;
            }

            if ($gejalaTerkunci->detailKonsultasi()->exists()) {
                return false;
            }

            $gejalaTerkunci->delete();

            return true;
        });

        if (!$hasil) {
            return back()->with(
                'error',
                'Gejala tidak dapat dihapus karena sudah digunakan dalam konsultasi atau datanya tidak tersedia.'
            );
        }

        return redirect()->route('pakar.gejala.index')
            ->with('success', 'Data gejala berhasil dihapus.');
    }
}
