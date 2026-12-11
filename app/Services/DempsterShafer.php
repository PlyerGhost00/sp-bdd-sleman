<?php

namespace App\Services;

use Illuminate\Support\Collection;
use InvalidArgumentException;

class DempsterShafer
{
    public function calculate(Collection $gejalas): array
    {
        $massaBDD = 0.0;
        $massaTheta = 1.0;
        $iterations = [];

        foreach ($gejalas as $index => $gejala) {
            $bobot = (float) $gejala->bobot;

            if ($bobot < 0 || $bobot > 1) {
                throw new InvalidArgumentException(
                    "Bobot gejala harus berada antara 0 dan 1."
                );
            }

            $massaBDDBefore = $massaBDD;
            $massaThetaBefore = $massaTheta;

            // Kombinasi evidence berdasarkan aturan Dempster
            $bddBdd = $massaBDD * $bobot;
            $bddTheta = $massaBDD * (1 - $bobot);
            $thetaBdd = $massaTheta * $bobot;
            $thetaTheta = $massaTheta * (1 - $bobot);

            // Tidak terdapat irisan kosong, sehingga K = 0
            $konflik = 0.0;

            // Massa hasil kombinasi
            $massaBDD = (
                $bddBdd + $bddTheta + $thetaBdd
            ) / (1 - $konflik);

            $massaTheta = $thetaTheta / (1 - $konflik);

            $iterations[] = [
                'nomor' => $index + 1,
                'kode_gejala' => $gejala->kode_gejala,
                'nama_gejala' => $gejala->nama_gejala,
                'bobot' => $bobot,

                'massa_bdd_sebelum' => $massaBDDBefore,
                'massa_theta_sebelum' => $massaThetaBefore,

                'bdd_bdd' => $bddBdd,
                'bdd_theta' => $bddTheta,
                'theta_bdd' => $thetaBdd,
                'theta_theta' => $thetaTheta,

                'konflik' => $konflik,

                'massa_bdd_sesudah' => $massaBDD,
                'massa_theta_sesudah' => $massaTheta,
            ];
        }

        return [
            'belief' => $massaBDD,
            'ignorance' => $massaTheta,
            'conflict' => 0.0,
            'percentage' => round($massaBDD * 100, 2),
            'iterations' => $iterations,
        ];
    }
}
