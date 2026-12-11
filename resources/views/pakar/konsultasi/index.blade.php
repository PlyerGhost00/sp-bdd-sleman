@extends('pakar.layout')

@section('title', 'Riwayat Konsultasi')

@section('content')

<style>
    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h2 {
        color: #173b50;
        font-size: 24px;
        margin-bottom: 7px;
    }

    .page-heading p {
        color: #64748b;
        font-size: 14px;
    }

    .history-summary {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 10px;
        padding: 20px 24px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .summary-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .summary-value {
        color: #173b50;
        font-size: 25px;
        font-weight: bold;
    }

    .summary-info {
        color: #94a3b8;
        font-size: 12px;
    }

    .history-panel {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 10px;
        overflow: hidden;
    }

    .panel-heading {
        padding: 20px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid #e5eaf0;
    }

    .panel-heading h3 {
        color: #173b50;
        font-size: 17px;
    }

    .panel-heading p {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 4px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .history-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 15px 16px;
        text-align: left;
        white-space: nowrap;
    }

    .history-table td {
        padding: 16px;
        border-bottom: 1px solid #edf0f4;
        color: #475569;
        font-size: 13px;
        vertical-align: middle;
    }

    .history-table tbody tr:hover {
        background: #f8fbfc;
    }

    .history-table tbody tr:last-child td {
        border-bottom: none;
    }

    .number-cell {
        color: #94a3b8 !important;
        width: 55px;
    }

    .user-name {
        color: #173b50;
        font-weight: bold;
    }

    .gender-label {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 5px;
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
    }

    .percentage-label {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        background: #e5f3f5;
        color: #087e8b;
        font-weight: bold;
        font-size: 12px;
        white-space: nowrap;
    }

    .date-cell {
        white-space: nowrap;
        color: #64748b !important;
    }

    .btn-detail {
        display: inline-block;
        padding: 8px 13px;
        background: #087e8b;
        color: white;
        border-radius: 6px;
        font-size: 12px;
        font-weight: bold;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-detail:hover {
        background: #066875;
    }

    .empty-state {
        text-align: center;
        padding: 45px 20px !important;
        color: #94a3b8 !important;
    }

    .empty-state strong {
        display: block;
        color: #475569;
        margin-bottom: 5px;
    }

    .pagination-wrapper {
        padding: 18px 22px;
        border-top: 1px solid #e5eaf0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .pagination-info {
        color: #64748b;
        font-size: 12px;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: flex-end;
    }

    .pagination-wrapper nav > div:first-child {
        display: none;
    }

    .pagination-wrapper nav > div:last-child {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 4px;
    }

    .pagination-wrapper nav span,
    .pagination-wrapper nav a {
        display: inline-block;
        padding: 7px 11px;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
        color: #475569;
        text-decoration: none;
        font-size: 12px;
    }

    .pagination-wrapper nav span[aria-current="page"] {
        background: #087e8b;
        color: white;
        border-color: #087e8b;
    }

    .pagination-wrapper nav a:hover {
        background: #e5f3f5;
    }

    @media (max-width: 600px) {
        .history-summary {
            align-items: flex-start;
            flex-direction: column;
        }

        .panel-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .pagination-wrapper {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="page-heading">
    <h2>Riwayat Konsultasi</h2>
    <p>
        Informasi seluruh konsultasi pengguna yang tersimpan
        dalam sistem pakar BDD.
    </p>
</div>

<div class="history-summary">
    <div>
        <div class="summary-label">Total Konsultasi Tersimpan</div>

        <div class="summary-value">
            {{ $konsultasis->total() }}
        </div>

        <div class="summary-info">
            Seluruh data konsultasi
        </div>
    </div>
</div>

<div class="history-panel">

    <div class="panel-heading">
        <div>
            <h3>Daftar Konsultasi</h3>
            <p>Data konsultasi diurutkan dari yang terbaru.</p>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="history-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pengguna</th>
                    <th>Jenis Kelamin</th>
                    <th>Umur</th>
                    <th>Persentase BDD</th>
                    <th>Tanggal Konsultasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($konsultasis as $index => $konsultasi)
                    <tr>
                        <td class="number-cell">
                            {{ $konsultasis->firstItem() + $index }}
                        </td>

                        <td>
                            <span class="user-name">
                                {{ $konsultasi->nama_pengguna }}
                            </span>
                        </td>

                        <td>
                            <span class="gender-label">
                                {{ $konsultasi->gender }}
                            </span>
                        </td>

                        <td>
                            {{ $konsultasi->umur }} tahun
                        </td>

                        <td>
                            <span class="percentage-label">
                                {{ number_format((float) $konsultasi->persentase_bdd, 2) }}%
                            </span>
                        </td>

                        <td class="date-cell">
                            {{ \Carbon\Carbon::parse($konsultasi->tanggal_konsultasi)->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            <a
                                href="{{ route('pakar.konsultasi.show', $konsultasi->id_konsultasi) }}"
                                class="btn-detail"
                            >
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            <strong>Belum Ada Data Konsultasi</strong>
                            Data konsultasi pengguna akan muncul di halaman ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($konsultasis->hasPages())
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Menampilkan {{ $konsultasis->firstItem() ?? 0 }}
                sampai {{ $konsultasis->lastItem() ?? 0 }}
                dari {{ $konsultasis->total() }} data
            </div>

            {{ $konsultasis->links() }}
        </div>
    @endif

</div>

@endsection
