@extends('pakar.layout')

@section('title', 'Data Gejala')

@section('content')

<style>
    .gejala-page {
        width: 100%;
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

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        background: #087e8b;
        color: white;
        border-radius: 7px;
        font-size: 13px;
        font-weight: bold;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-add:hover {
        background: #066875;
    }

    .alert-success {
        background: #e8f7ef;
        color: #187344;
        border: 1px solid #b8e5ca;
        padding: 13px 16px;
        border-radius: 7px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .alert-error {
        background: #fff0f0;
        color: #b42318;
        border: 1px solid #f5c2c0;
        padding: 13px 16px;
        border-radius: 7px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .table-card {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 10px;
        overflow: hidden;
    }

    .table-card-header {
        padding: 19px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        border-bottom: 1px solid #e5eaf0;
    }

    .table-card-header h3 {
        color: #173b50;
        font-size: 16px;
    }

    .table-card-header span {
        color: #64748b;
        font-size: 12px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .gejala-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .gejala-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: bold;
        text-align: left;
        padding: 15px 18px;
        border-bottom: 1px solid #e5eaf0;
        white-space: nowrap;
    }

    .gejala-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #edf0f4;
        color: #475569;
        font-size: 13px;
        vertical-align: middle;
    }

    .gejala-table tbody tr:hover {
        background: #f8fbfd;
    }

    .gejala-table tbody tr:last-child td {
        border-bottom: none;
    }

    .number-cell {
        width: 55px;
        color: #94a3b8 !important;
    }

    .kode-badge {
        display: inline-block;
        padding: 5px 10px;
        background: #e8f4f6;
        color: #087e8b;
        border-radius: 5px;
        font-weight: bold;
        font-size: 12px;
    }

    .nama-gejala {
        color: #334155;
        line-height: 1.6;
        min-width: 250px;
    }

    .bobot-value {
        font-weight: bold;
        color: #173b50;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .btn-action {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: bold;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background: #eaf2ff;
        color: #2459a6;
    }

    .btn-edit:hover {
        background: #d9e8ff;
    }

    .btn-delete {
        background: #fff0f0;
        color: #c0392b;
    }

    .btn-delete:hover {
        background: #ffdddd;
    }

    .delete-form {
        display: inline;
        margin: 0;
    }

    .empty-state {
        padding: 45px 20px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    .pagination-wrapper {
        padding: 17px 20px;
        border-top: 1px solid #e5eaf0;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: center;
    }

    .pagination-wrapper svg {
        width: 18px;
        height: 18px;
    }

    @media (max-width: 600px) {
        .page-heading h2 {
            font-size: 20px;
        }

        .btn-add {
            width: 100%;
            justify-content: center;
        }

        .table-card-header {
            padding: 15px;
        }
    }
</style>

<div class="gejala-page">

    <!-- Judul halaman -->
    <div class="page-heading">
        <div>
            <h2>Data Gejala</h2>
            <p>Kelola data gejala dan bobot kepercayaan sistem pakar BDD.</p>
        </div>

        <a href="{{ route('pakar.gejala.create') }}" class="btn-add">
            <span>＋</span>
            Tambah Gejala
        </a>
    </div>

    <!-- Notifikasi -->
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 7px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tabel gejala -->
    <div class="table-card">

        <div class="table-card-header">
            <h3>Daftar Gejala BDD</h3>

            <span>
                Total: {{ $gejalas->total() }} data
            </span>
        </div>

        <div class="table-responsive">
            <table class="gejala-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Gejala</th>
                        <th>Bobot</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($gejalas as $index => $gejala)
                        <tr>
                            <td class="number-cell">
                                {{ $gejalas->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="kode-badge">
                                    {{ $gejala->kode_gejala }}
                                </span>
                            </td>

                            <td>
                                <div class="nama-gejala">
                                    {{ $gejala->nama_gejala }}
                                </div>
                            </td>

                            <td>
                                <span class="bobot-value">
                                    {{ number_format((float) $gejala->bobot, 2) }}
                                </span>
                            </td>

                            <td>
                                <div class="action-group">

                                    <a
                                        href="{{ route('pakar.gejala.edit', $gejala->id_gejala) }}"
                                        class="btn-action btn-edit">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('pakar.gejala.destroy', $gejala->id_gejala) }}"
                                        method="POST"
                                        class="delete-form"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus gejala ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-action btn-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                Belum ada data gejala.
                                <br>
                                Silakan klik tombol Tambah Gejala untuk menambahkan data.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($gejalas->hasPages())
            <div class="pagination-wrapper">
                {{ $gejalas->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
