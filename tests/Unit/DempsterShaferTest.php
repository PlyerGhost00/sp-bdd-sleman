<?php

namespace Tests\Unit;

use App\Services\DempsterShafer;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DempsterShaferTest extends TestCase
{
    private DempsterShafer $ds;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ds = new DempsterShafer();
    }

    private function gejala(float $bobot, string $kode = 'G1'): object
    {
        return (object) [
            'kode_gejala' => $kode,
            'nama_gejala' => 'Gejala pengujian ' . $kode,
            'bobot' => $bobot,
        ];
    }

    public function test_satu_gejala_menghasilkan_lima_puluh_persen(): void
    {
        $hasil = $this->ds->calculate(
            new Collection([
                $this->gejala(0.5),
            ])
        );

        $this->assertEqualsWithDelta(0.5, $hasil['belief'], 0.000001);
        $this->assertEqualsWithDelta(0.5, $hasil['ignorance'], 0.000001);
        $this->assertEquals(50.0, $hasil['percentage']);
    }

    public function test_dua_gejala_menghasilkan_tujuh_puluh_lima_persen(): void
    {
        $hasil = $this->ds->calculate(
            new Collection([
                $this->gejala(0.5, 'G1'),
                $this->gejala(0.5, 'G2'),
            ])
        );

        $this->assertEqualsWithDelta(0.75, $hasil['belief'], 0.000001);
        $this->assertEqualsWithDelta(0.25, $hasil['ignorance'], 0.000001);
        $this->assertEquals(75.0, $hasil['percentage']);
    }

    public function test_tiga_gejala_menghasilkan_delapan_puluh_tujuh_koma_lima_persen(): void
    {
        $hasil = $this->ds->calculate(
            new Collection([
                $this->gejala(0.5, 'G1'),
                $this->gejala(0.5, 'G2'),
                $this->gejala(0.5, 'G3'),
            ])
        );

        $this->assertEqualsWithDelta(0.875, $hasil['belief'], 0.000001);
        $this->assertEqualsWithDelta(0.125, $hasil['ignorance'], 0.000001);
        $this->assertEquals(87.5, $hasil['percentage']);
    }

    public function test_bobot_nol_menghasilkan_nol_persen(): void
    {
        $hasil = $this->ds->calculate(
            new Collection([
                $this->gejala(0),
            ])
        );

        $this->assertEqualsWithDelta(0, $hasil['belief'], 0.000001);
        $this->assertEqualsWithDelta(1, $hasil['ignorance'], 0.000001);
        $this->assertEquals(0.0, $hasil['percentage']);
    }

    public function test_bobot_satu_menghasilkan_seratus_persen(): void
    {
        $hasil = $this->ds->calculate(
            new Collection([
                $this->gejala(1),
            ])
        );

        $this->assertEqualsWithDelta(1, $hasil['belief'], 0.000001);
        $this->assertEqualsWithDelta(0, $hasil['ignorance'], 0.000001);
        $this->assertEquals(100.0, $hasil['percentage']);
    }

    public function test_total_massa_selalu_satu(): void
    {
        $hasil = $this->ds->calculate(
            new Collection([
                $this->gejala(0.3, 'G1'),
                $this->gejala(0.6, 'G2'),
                $this->gejala(0.8, 'G3'),
                $this->gejala(0.4, 'G4'),
            ])
        );

        $totalMassa = $hasil['belief'] + $hasil['ignorance'];

        $this->assertEqualsWithDelta(1, $totalMassa, 0.000001);
    }

    public function test_bobot_di_luar_rentang_ditolak(): void
    {
        foreach ([-0.1, 1.1] as $bobot) {
            try {
                $this->ds->calculate(
                    new Collection([
                        $this->gejala($bobot),
                    ])
                );

                $this->fail("Bobot {$bobot} seharusnya ditolak.");
            } catch (InvalidArgumentException $exception) {
                $this->assertSame(
                    'Bobot gejala harus berada antara 0 dan 1.',
                    $exception->getMessage()
                );
            }
        }
    }
}
