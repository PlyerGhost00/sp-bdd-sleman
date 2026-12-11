<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Konsultasi | Sistem Pakar BDD</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            color: #263445;
            line-height: 1.6;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5eaf0;
            padding: 18px 0;
        }

        .container {
            width: 92%;
            max-width: 1050px;
            margin: auto;
        }

        .brand {
            color: #087e8b;
            font-size: 19px;
            font-weight: bold;
            text-decoration: none;
        }

        .page-header {
            padding: 35px 0 20px;
        }

        .page-header h1 {
            color: #173b50;
            font-size: 27px;
            margin-bottom: 5px;
        }

        .page-header p {
            color: #64748b;
            font-size: 14px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e5eaf0;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(15, 40, 60, 0.03);
        }

        .card-title {
            font-size: 18px;
            color: #173b50;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f4;
        }

        /* Result */
        .result-card {
            text-align: center;
            padding: 35px 25px;
            background: linear-gradient(135deg, #e8f5f7, #f7fbfc);
            border: 1px solid #d5e9ed;
        }

        .result-label {
            color: #526477;
            font-size: 14px;
            font-weight: bold;
        }

        .percentage {
            color: #087e8b;
            font-size: clamp(42px, 8vw, 65px);
            font-weight: bold;
            line-height: 1.3;
            margin: 10px 0;
        }

        .result-description {
            color: #526477;
            font-size: 14px;
            max-width: 650px;
            margin: auto;
        }

        .progress {
            width: 100%;
            max-width: 500px;
            height: 12px;
            background: #dce9ec;
            border-radius: 20px;
            margin: 22px auto 0;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: #087e8b;
            border-radius: 20px;
            width: {{ max(0, min(100, (float) $perhitungan['percentage'])) }}%;
        }

        /* Identity */
        .identity-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .identity-item {
            padding: 14px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .identity-item small {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .identity-item strong {
            color: #173b50;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        /* Symptoms */
        .symptom-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .symptom-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 13px;
            background: #f8fafc;
            border: 1px solid #edf0f4;
            border-radius: 8px;
            font-size: 13px;
            color: #475569;
        }

        .symptom-code {
            flex-shrink: 0;
            background: #e3f2f4;
            color: #087e8b;
            font-weight: bold;
            border-radius: 5px;
            padding: 3px 8px;
            font-size: 12px;
        }

        /* DS */
        .mass-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .mass-item {
            background: #f8fafc;
            border: 1px solid #e5eaf0;
            border-radius: 8px;
            padding: 17px;
        }

        .mass-item small {
            color: #64748b;
            display: block;
            margin-bottom: 5px;
        }

        .mass-item strong {
            color: #087e8b;
            font-size: 22px;
        }

        .formula {
            background: #f1f7fa;
            padding: 17px;
            border-left: 4px solid #087e8b;
            border-radius: 6px;
            color: #334155;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .formula p + p {
            margin-top: 7px;
        }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #e5eaf0;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th, td {
            padding: 12px 14px;
            text-align: center;
            border-bottom: 1px solid #edf0f4;
            font-size: 12px;
            white-space: nowrap;
        }

        th {
            background: #173b50;
            color: white;
            font-weight: bold;
        }

        td {
            color: #475569;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        td.text-left {
            text-align: left;
            white-space: normal;
            min-width: 190px;
        }

        .initial-row {
            background: #eaf5f6 !important;
            font-weight: bold;
        }

        .table-note {
            color: #64748b;
            font-size: 12px;
            margin-top: 12px;
        }

        /* Disclaimer */
        .disclaimer {
            background: #fff8e7;
            border: 1px solid #f1dfb3;
            border-radius: 9px;
            padding: 18px;
            color: #785b20;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .disclaimer strong {
            display: block;
            margin-bottom: 5px;
        }

        /* Buttons */
        .actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 40px;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: #087e8b;
            color: white;
        }

        .btn-primary:hover {
            background: #066875;
        }

        .btn-secondary {
            background: white;
            color: #087e8b;
            border: 1px solid #087e8b;
        }

        .btn-secondary:hover {
            background: #eaf5f6;
        }

        footer {
            background: #173b50;
            color: #cbd5e1;
            text-align: center;
            padding: 20px;
            font-size: 12px;
        }

        @media (max-width: 700px) {
            .identity-grid {
                grid-template-columns: 1fr;
            }

            .symptom-list {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 18px;
            }

            .page-header h1 {
                font-size: 23px;
            }
        }

        @media print {
            body {
                background: white;
            }

            .navbar,
            .actions,
            footer {
                display: none !important;
            }

            .container {
                width: 100%;
                max-width: none;
            }

            .card {
                box-shadow: none;
                break-inside: avoid;
            }

            .table-wrapper {
                overflow: visible;
            }

            table {
                min-width: 0;
                font-size: 9px;
            }

            th, td {
                padding: 6px;
                font-size: 9px;
                white-space: normal;
            }

            .result-card {
                background: white;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container">
            <a href="{{ url('/') }}" class="brand">
                SISTEM PAKAR BDD
            </a>
        </div>
    </nav>

    <main class="container">

        <div class="page-header">
            <h1>Hasil Konsultasi</h1>
            <p>
                Berikut merupakan hasil pengolahan gejala menggunakan
                metode Dempster-Shafer.
            </p>
        </div>

        <!-- Hasil utama -->
        <section class="card result-card">
            <div class="result-label">
                Nilai Dukungan terhadap Hipotesis BDD
            </div>

            <div class="percentage">
                {{ number_format((float) $perhitungan['percentage'], 2) }}%
            </div>

            <p class="result-description">
                Nilai tersebut merupakan hasil kombinasi massa kepercayaan
                dari gejala yang dipilih menggunakan metode Dempster-Shafer.
                Nilai ini bukan probabilitas klinis atau diagnosis medis.
            </p>

            <div class="progress">
                <div class="progress-fill"></div>
            </div>
        </section>

        <!-- Identitas -->
        <section class="card">
            <h2 class="card-title">Informasi Pengguna</h2>

            <div class="identity-grid">
                <div class="identity-item">
                    <small>Nama</small>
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
                        {{ \Carbon\Carbon::parse($konsultasi->tanggal_konsultasi)->format('d-m-Y H:i') }}
                    </strong>
                </div>

                <div class="identity-item">
                    <small>Jumlah Gejala Dipilih</small>
                    <strong>{{ $gejalas->count() }} gejala</strong>
                </div>

                <div class="identity-item">
                    <small>Metode Perhitungan</small>
                    <strong>Dempster-Shafer</strong>
                </div>
            </div>
        </section>

        <!-- Gejala -->
        <section class="card">
            <h2 class="card-title">Gejala yang Dipilih</h2>

            <div class="symptom-list">
                @foreach ($gejalas as $gejala)
                    <div class="symptom-item">
                        <span class="symptom-code">
                            {{ $gejala->kode_gejala }}
                        </span>

                        <span>{{ $gejala->nama_gejala }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Perhitungan -->
        <section class="card">
            <h2 class="card-title">
                Rincian Perhitungan Dempster-Shafer
            </h2>

            <div class="mass-grid">
                <div class="mass-item">
                    <small>Massa Kepercayaan BDD</small>
                    <strong>
                        {{ number_format((float) $perhitungan['belief'], 4) }}
                    </strong>
                </div>

                <div class="mass-item">
                    <small>Massa Ketidaktahuan (Θ)</small>
                    <strong>
                        {{ number_format((float) $perhitungan['ignorance'], 4) }}
                    </strong>
                </div>
            </div>

            <div class="formula">
                <strong>Rumus kombinasi massa:</strong>

                <p>
                    m(BDD) baru = m(BDD) lama + m(Θ) lama × w
                </p>

                <p>
                    m(Θ) baru = m(Θ) lama × (1 − w)
                </p>

                <p>
                    Nilai konflik (K) = 0
                </p>
            </div>

            <h3 style="font-size:15px; color:#173b50; margin-bottom:12px;">
                Tabel Proses Kombinasi Massa
            </h3>

            <div class="table-wrapper">
                <table>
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
                            <th>Θ</th>
                            <th>BDD × BDD</th>
                            <th>BDD × Θ</th>
                            <th>Θ × BDD</th>
                            <th>Θ × Θ</th>
                            <th>BDD</th>
                            <th>Θ</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr class="initial-row">
                            <td>-</td>
                            <td class="text-left">Massa Awal</td>
                            <td>-</td>
                            <td>0.0000</td>
                            <td>1.0000</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>0.0000</td>
                            <td>1.0000</td>
                        </tr>

                        @foreach ($perhitungan['iterations'] as $iterasi)
                            <tr>
                                <td>{{ $iterasi['nomor'] }}</td>

                                <td class="text-left">
                                    {{ $iterasi['kode_gejala'] }} -
                                    {{ $iterasi['nama_gejala'] }}
                                </td>

                                <td>{{ number_format($iterasi['bobot'], 4) }}</td>

                                <td>
                                    {{ number_format($iterasi['massa_bdd_sebelum'], 4) }}
                                </td>

                                <td>
                                    {{ number_format($iterasi['massa_theta_sebelum'], 4) }}
                                </td>

                                <td>{{ number_format($iterasi['bdd_bdd'], 4) }}</td>
                                <td>{{ number_format($iterasi['bdd_theta'], 4) }}</td>
                                <td>{{ number_format($iterasi['theta_bdd'], 4) }}</td>
                                <td>{{ number_format($iterasi['theta_theta'], 4) }}</td>

                                <td>{{ number_format($iterasi['konflik'], 4) }}</td>

                                <td>
                                    {{ number_format($iterasi['massa_bdd_sesudah'], 4) }}
                                </td>

                                <td>
                                    {{ number_format($iterasi['massa_theta_sesudah'], 4) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="table-note">
                Keterangan: Θ merupakan himpunan semesta atau massa
                ketidaktahuan. Nilai K menunjukkan konflik antar-evidence.
                Pada model massa yang digunakan, K = 0.
            </p>
        </section>

        <!-- Disclaimer -->
        <div class="disclaimer">
            <strong>Informasi Penting</strong>

            Sistem ini merupakan alat bantu skrining awal berdasarkan
            gejala yang dipilih dan metode Dempster-Shafer. Hasil yang
            ditampilkan tidak dapat digunakan sebagai diagnosis medis
            atau pengganti pemeriksaan oleh psikolog maupun psikiater.
            Jika mengalami kekhawatiran atau tekanan terkait kondisi
            psikologis, silakan berkonsultasi dengan tenaga profesional.
        </div>

        <!-- Actions -->
        <div class="actions">
            <a href="{{ url('/konsultasi') }}" class="btn btn-primary">
                Konsultasi Kembali
            </a>

            <button onclick="window.print()" class="btn btn-secondary">
                Cetak Hasil
            </button>

            <a href="{{ url('/') }}" class="btn btn-secondary">
                Kembali ke Beranda
            </a>
        </div>

    </main>

    <footer>
        Sistem Pakar Diagnosis Dini Body Dysmorphic Disorder
        <br>
        Studi Kasus: Dinas Kesehatan Kabupaten Sleman
        <br>
        &copy; {{ date('Y') }} Sistem Pakar BDD
    </footer>

</body>
</html>
