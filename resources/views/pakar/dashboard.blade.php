@extends('pakar.layout')

@section('title', 'Dashboard Pakar')

@section('content')

<style>
    .welcome {
        margin-bottom: 25px;
    }

    .welcome h2 {
        color: #173b50;
        font-size: 24px;
        margin-bottom: 7px;
    }

    .welcome p {
        color: #64748b;
        font-size: 14px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 23px;
        border-radius: 10px;
        border: 1px solid #e5eaf0;
    }

    .stat-card p {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .stat-card h3 {
        color: #087e8b;
        font-size: 30px;
    }

    .panel {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 10px;
        overflow: hidden;
    }

    .panel-header {
        padding: 20px;
        border-bottom: 1px solid #e5eaf0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .panel-header h3 {
        color: #173b50;
        font-size: 17px;
    }

    .panel-header a {
        color: #087e8b;
        font-size: 13px;
        text-decoration: none;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    th, td {
        padding: 14px 18px;
        text-align: left;
        border-bottom: 1px solid #edf0f4;
        font-size: 13px;
    }

    th {
        background: #f8fafc;
        color: #475569;
        font-weight: bold;
    }

    td {
        color: #475569;
    }

    .percentage {
        color: #087e8b;
        font-weight: bold;
    }

    .empty {
        text-align: center;
        padding: 30px;
        color: #94a3b8;
    }

    @media (max-width: 900px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="welcome">
    <h2>Selamat Datang, {{ Auth::guard('pakar')->user()->nama_pakar }}!</h2>
    <p>
        Berikut merupakan ringkasan informasi Sistem Pakar Diagnosis
        Dini Body Dysmorphic Disorder.
    </p>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <p>Total Data Gejala</p>
        <h3>{{ $jumlahGejala }}</h3>
    </div>

    <div class="stat-card">
        <p>Total Konsultasi</p>
        <h3>{{ $jumlahKonsultasi }}</h3>
    </div>

    <div class="stat-card">
        <p>Rata-rata Persentase BDD</p>
        <h3>{{ number_format((float) $rataRataPersentase, 2) }}%</h3>
    </div>

</div>

<div class="panel">
    <div class="panel-header">
        <h3>Konsultasi Terbaru</h3>

        <a href="{{ route('pakar.konsultasi.index') }}">
            Lihat Semua &rarr;
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pengguna</th>
                    <th>Jenis Kelamin</th>
                    <th>Umur</th>
                    <th>Persentase</th>
                    <th>Tanggal Konsultasi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($konsultasiTerbaru as $index => $konsultasi)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>{{ $konsultasi->nama_pengguna }}</td>

                        <td>{{ $konsultasi->gender }}</td>

                        <td>{{ $konsultasi->umur }} tahun</td>

                        <td class="percentage">
                            {{ number_format((float) $konsultasi->persentase_bdd, 2) }}%
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($konsultasi->tanggal_konsultasi)->format('d-m-Y H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum terdapat data konsultasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
