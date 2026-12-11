<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PakarAuthController extends Controller
{
    public function dashboard()
{
    $jumlahGejala = \App\Models\Gejala::count();

    $jumlahKonsultasi = \App\Models\Konsultasi::count();

    $rataRataPersentase = \App\Models\Konsultasi::avg('persentase_bdd');

    $konsultasiTerbaru = \App\Models\Konsultasi::latest(
        'tanggal_konsultasi'
    )->take(5)->get();

    return view('pakar.dashboard', compact(
        'jumlahGejala',
        'jumlahKonsultasi',
        'rataRataPersentase',
        'konsultasiTerbaru'
    ));
}


    public function showLogin()
    {
        if (Auth::guard('pakar')->check()) {
            return redirect()->route('pakar.dashboard');
        }

        return view('auth.pakar-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('pakar')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('pakar.dashboard'));
        }

        return back()
            ->withErrors([
                'username' => 'Username atau password salah.',
            ])
            ->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::guard('pakar')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pakar.login');
    }
}
