@extends('pakar.layout')

@section('title', 'Detail Konsultasi')

@section('content')

<style>
    .detail-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-heading h2 {
        color: #173b50;
        font-size: 23px;
        margin-bottom: 5px;
    }

    .page-heading p {
        color: #64748b;
        font-size: 13px;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
    }

    .btn {
        display: inline-block;
        padding: 10px 17px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: bold;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-back {
        background: #e8eef3;
        color: #334155;
    }

    .btn-print {
        background: #087e8b;
        color: white;
    }

    .btn:hover {
        opacity: 0.85;
    }

    .detail-card {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 11px;
        margin-bottom: 22px;
        overflow: hidden;
    }

    .card-heading {
        padding: 18px 22px;
        border-bottom: 1px solid #e5eaf0;
        background: #fbfcfd;
    }

    .card-heading h3 {
        color: #173b50;
        font-size: 16px;
    }

    .card-body {
        padding: 22px;
    }

    .identity-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px 35px;
    }

    .identity-item small {
        display: block;
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .identity-item strong {
        display: block;
        color: #334155;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .result-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 24px;
        background: #eaf5f6;
        border: 1px solid #d1e9eb;
        border-radius: 9px;
    }

    .result-box small {
        color: #52727a;
        font-size: 13px;
    }

    .result-box h2 {
        color: #087e8b;
        font-size: 36px;
        margin-top: 5px;
    }

    .result-note {
        color: #52727a;
        font-size: 12px;
        max-width: 400px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .symptom-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .symptom-table th {
        padding: 14px 16px;
        background: #f1f6f9;
        color: #475569;
        font-size: 12px;
        text-align: left;
        white-space: nowrap;
    }

    .symptom-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #edf0f4;
        color: #475569;
        font-size: 13px;
        vertical-align: top;
    }

    .symptom-table tbody tr:last-child td {
        border-bottom: none;
    }

    .symptom-table tbody tr:hover {
        background: #fafcfd;
    }

    .code-label {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 5px;
        background: #e8f3f5;
        color: #087e8b;
        font-weight: bold;
        font-size: 12px;
    }

    .weight-label {
        font-weight: bold;
        color: #334155;
    }

    .empty-data {
        padding: 25px;
        text-align: center;
        color: #94a3b8;
    }

    .disclaimer {
        padding: 16px 18px;
        border-radius: 8px;
        background: #fff8e7;
        border: 1px solid #f3dfad;
        color: #785b20;
        font-size: 12px;
        line-height: 1.7;
    }

    @media (max-width: 600px) {
        .identity-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .card-body {
            padding: 17px;
        }

        .result-box h2 {
            font-size: 30px;
        }

        .page-heading h2 {
            font-size: 20px;
        }
    }

    .calculation-info {
    padding: 18px;
    background: #f0f7fa;
    border: 1px solid #d9e9ef;
    border-radius: 8px;
    margin-bottom: 20px;
    color: #475569;
    font-size: 13px;
    line-height: 1.7;
}

.calculation-summary {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-bottom: 20px;
}

.calculation-summary div {
    padding: 18px;
    background: #eaf5f6;
    border: 1px solid #d1e9eb;
    border-radius: 8px;
}

.calculation-summary small {
    display: block;
    color: #52727a;
    font-size: 12px;
}

.calculation-summary strong {
    display: block;
    color: #087e8b;
    font-size: 22px;
    margin-top: 5px;
}

.formula-box {
    padding: 18px;
    background: #f8fafc;
    border: 1px solid #e5eaf0;
    border-radius: 8px;
    margin-bottom: 20px;
    color: #475569;
    font-size: 13px;
    line-height: 2;
    overflow-wrap: anywhere;
}

.calculation-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1150px;
}

.calculation-table th {
    padding: 13px 12px;
    background: #f1f6f9;
    color: #475569;
    font-size: 12px;
    text-align: center;
    border: 1px solid #e5eaf0;
}

.calculation-table td {
    padding: 12px;
    color: #475569;
    font-size: 12px;
    text-align: center;
    border: 1px solid #edf0f4;
    white-space: nowrap;
}

.calculation-table tbody tr:hover {
    background: #fafcfd;
}

.calculation-table .highlight {
    font-weight: bold;
    color: #087e8b;
}

.calculation-note {
    margin-top: 15px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.7;
}

@media (max-width: 600px) {
    .calculation-summary {
        grid-template-columns: 1fr;
    }
}

@media print {
    .calculation-table th {
        background: #eeeeee !important;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }

    .calculation-summary div {
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }
}

    @media print {
        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            background: white !important;
            color: #222 !important;
            font-size: 11px;
        }

        .sidebar,
        .topbar,
        .no-print {
            display: none !important;
        }

        .main {
            margin: 0 !important;
            width: 100% !important;
            min-height: auto !important;
        }

        .content {
            padding: 0 !important;
        }

        .detail-container {
            max-width: 100%;
        }

        .detail-card {
            border: 1px solid #ddd;
            margin-bottom: 15px;
            break-inside: avoid;
        }

        .card-heading {
            background: #f5f5f5 !important;
        }

        .result-box {
            background: #f0f5f5 !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .symptom-table th {
            background: #eeeeee !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .symptom-table tr {
            break-inside: avoid;
        }

        .disclaimer {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>

<div class="detail-container">

    <div class="page-heading">
        <div>
            <h2>Detail Konsultasi</h2>
            <p>Informasi lengkap hasil konsultasi pengguna.</p>
        </div>

        <div class="action-buttons no-print">
            <a href="{{ route('pakar.konsultasi.index') }}" class="btn btn-back">
                &larr; Kembali
            </a>

            <button onclick="window.print()" class="btn btn-print">
                Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Identitas Pengguna -->
    <div class="detail-card">
        <div class="card-heading">
            <h3>Informasi Pengguna</h3>
        </div>

        <div class="card-body">
            <div class="identity-grid">

                <div class="identity-item">
                    <small>Nama Pengguna</small>
                    <strong>{{ $konsultasi->nama_pengguna }}</strong>
                </div>

                <div class="identity-item">
                    <small>Jenis Kelamin</small>
                    <strong>{{ $konsultasi->gender }}</strong>
                </div>

                <div class="identity-item">
                    <small>Umur</small>
                    <strong>{{ $konsultasi->umur }} tahun</strong>
                </div>

                <div class="identity-item">
                    <small>Tanggal Konsultasi</small>
                    <strong>
                        {{ \Carbon\Carbon::parse($konsultasi->tanggal_konsultasi)->format('d F Y, H:i') }}
                    </strong>
                </div>

                <div class="identity-item">
                    <small>ID Konsultasi</small>
                    <strong>#{{ $konsultasi->id_konsultasi }}</strong>
                </div>

            </div>
        </div>
    </div>

    <!-- Hasil Konsultasi -->
    <div class="detail-card">
        <div class="card-heading">
            <h3>Ringkasan Hasil Konsultasi</h3>
        </div>

        <div class="card-body">
            <div class="result-box">
                <div>
                    <small>Persentase Dukungan BDD</small>

                    <h2>
                        {{ number_format((float) $konsultasi->persentase_bdd, 2) }}%
                    </h2>
                </div>

                <div class="result-note">
                    Nilai ini merupakan persentase dukungan terhadap hipotesis BDD
                    yang tersimpan saat konsultasi dilakukan. Hasil ini merupakan
                    informasi skrining awal, bukan diagnosis medis.
                </div>
            </div>
        </div>
    </div>

    <!-- Gejala Terpilih -->
    <div class="detail-card">
        <div class="card-heading">
            <h3>Gejala yang Dipilih Pengguna</h3>
        </div>

        <div class="table-wrapper">
            <table class="symptom-table">
                <thead>
                    <tr>
                        <th style="width: 65px;">No.</th>
                        <th style="width: 120px;">Kode Gejala</th>
                        <th>Nama Gejala</th>
                        <th style="width: 120px;">Bobot</th>
                    </tr>
                </thead>
<tbody>
    @if ($detailGejala->isEmpty())
        <tr>
            <td colspan="4" class="empty-data">
                Tidak ada gejala yang tercatat.
            </td>
        </tr>

    @elseif ($hasSnapshot)

        @foreach ($detailGejala as $index => $detail)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>
                    <span class="code-label">
                        {{ $detail->kode_gejala_snapshot }}
                    </span>
                </td>

                <td>
                    {{ $detail->nama_gejala_snapshot }}
                </td>

                <td class="weight-label">
                    {{ number_format((float) $detail->bobot_snapshot, 4) }}
                </td>
            </tr>
        @endforeach

    @else
        <tr>
            <td colspan="4" class="empty-data">
                Data historis gejala dan bobot tidak tersedia
                karena konsultasi ini belum memiliki snapshot.
            </td>
        </tr>
    @endif
</tbody>


            </table>
        </div>
    </div>


    <!-- Detail Perhitungan Dempster-Shafer -->
<div class="detail-card">
    <div class="card-heading">
        <h3>Detail Perhitungan Metode Dempster-Shafer</h3>
    </div>

    <div class="card-body">
            @if ($hasSnapshot && $perhitungan)
        <div class="calculation-info">
            <strong>Proses Perhitungan</strong>

            <p>
                Perhitungan menggunakan bobot setiap gejala sebagai
                massa kepercayaan terhadap hipotesis BDD, sedangkan
                sisa bobot menjadi massa ketidaktahuan (Theta).
            </p>

            <p>
                Setiap gejala dikombinasikan secara berurutan
                menggunakan aturan kombinasi Dempster-Shafer.
            </p>
        </div>

        <!-- Ringkasan Massa -->
        <div class="calculation-summary">

            <div>
                <small>Massa Kepercayaan BDD</small>

                <strong>
                    {{ number_format($perhitungan['belief'], 4) }}
                </strong>
            </div>

            <div>
                <small>Massa Ketidaktahuan (Theta)</small>

                <strong>
                    {{ number_format($perhitungan['ignorance'], 4) }}
                </strong>
            </div>

        </div>

        <!-- Rumus -->
        <div class="formula-box">
            <strong>Rumus Kombinasi:</strong><br>

            m(BDD) baru =
            m(BDD) lama + m(Theta) lama × bobot gejala<br>

            m(Theta) baru =
            m(Theta) lama × (1 - bobot gejala)<br>

            <strong>Nilai konflik:</strong>
            K = {{ number_format($perhitungan['conflict'], 4) }}
        </div>

        <!-- Tabel Iterasi -->
        <h4 style="color:#173b50; margin-bottom:15px;">
            Tabel Proses Kombinasi Massa
        </h4>

        <div class="table-wrapper">
            <table class="calculation-table">
                <thead>
                    <tr>
                        <th rowspan="2">No.</th>
                        <th rowspan="2">Gejala</th>
                        <th rowspan="2">Bobot</th>
                        <th colspan="2">Massa Sebelum</th>
                        <th colspan="4">Hasil Perkalian Massa</th>
                        <th rowspan="2">K</th>
                        <th colspan="2">Massa Sesudah</th>
                    </tr>

                    <tr>
                        <th>BDD</th>
                        <th>Theta</th>
                        <th>BDD × BDD</th>
                        <th>BDD × Theta</th>
                        <th>Theta × BDD</th>
                        <th>Theta × Theta</th>
                        <th>BDD</th>
                        <th>Theta</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- Massa Awal -->
                    <tr>
                        <td>0</td>
                        <td><strong>Massa Awal</strong></td>
                        <td>-</td>
                        <td>0.0000</td>
                        <td>1.0000</td>
                        <td colspan="4">-</td>
                        <td>0.0000</td>
                        <td>0.0000</td>
                        <td>1.0000</td>
                    </tr>

                    @foreach ($perhitungan['iterations'] as $iterasi)
                        <tr>
                            <td>{{ $iterasi['nomor'] }}</td>

                            <td>
                                <strong>
                                    {{ $iterasi['kode_gejala'] }}
                                </strong>
                            </td>

                            <td>
                                {{ number_format($iterasi['bobot'], 4) }}
                            </td>

                            <td>
                                {{ number_format($iterasi['massa_bdd_sebelum'], 4) }}
                            </td>

                            <td>
                                {{ number_format($iterasi['massa_theta_sebelum'], 4) }}
                            </td>

                            <td>
                                {{ number_format($iterasi['bdd_bdd'], 4) }}
                            </td>

                            <td>
                                {{ number_format($iterasi['bdd_theta'], 4) }}
                            </td>

                            <td>
                                {{ number_format($iterasi['theta_bdd'], 4) }}
                            </td>

                            <td>
                                {{ number_format($iterasi['theta_theta'], 4) }}
                            </td>

                            <td>
                                {{ number_format($iterasi['konflik'], 4) }}
                            </td>

                            <td class="highlight">
                                {{ number_format($iterasi['massa_bdd_sesudah'], 4) }}
                            </td>

                            <td class="highlight">
                                {{ number_format($iterasi['massa_theta_sesudah'], 4) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Hasil Akhir -->
        <div class="formula-box" style="margin-top:20px;">
            <strong>Hasil Akhir Perhitungan:</strong><br>

            Massa BDD =
            {{ number_format($perhitungan['belief'], 4) }}<br>

            Massa Theta =
            {{ number_format($perhitungan['ignorance'], 4) }}<br>

            Persentase dukungan BDD =
            {{ number_format($perhitungan['percentage'], 2) }}%
        </div>

                <p class="calculation-note">
            Keterangan: BDD merupakan hipotesis yang didukung oleh
            evidensi, sedangkan Theta merupakan massa ketidaktahuan.
            Pada model alokasi massa yang digunakan, nilai konflik
            K adalah 0 karena irisan focal set yang dikombinasikan
            tidak kosong.
        </p>

    @else

        <div class="calculation-info">
            <strong>Rincian Perhitungan Historis Tidak Tersedia</strong>

            <p>
                Konsultasi ini belum memiliki snapshot gejala.
                Oleh karena itu, rincian bobot dan tahapan
                perhitungan pada saat konsultasi dilakukan
                tidak dapat ditampilkan secara historis.
            </p>

            <p>
                Persentase dukungan BDD yang ditampilkan pada
                ringkasan hasil merupakan nilai yang tersimpan
                ketika konsultasi dilakukan dan tidak dihitung
                ulang menggunakan bobot gejala terkini.
            </p>
        </div>

    @endif

    </div>
</div>


    <!-- Disclaimer -->
    <div class="disclaimer">
        <strong>Catatan:</strong>
        Hasil sistem ini merupakan informasi skrining atau indikasi awal
        berdasarkan gejala yang dipilih dan bukan diagnosis medis.
        Untuk memperoleh penilaian dan diagnosis yang tepat, pengguna
        perlu berkonsultasi dengan tenaga profesional kesehatan mental.
    </div>

</div>

@endsection
