@extends('pakar.layout')

@section('title', 'Edit Data Gejala')

@section('content')

<style>
    .edit-container {
        max-width: 850px;
        margin: 0 auto;
    }

    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h2 {
        font-size: 23px;
        color: #173b50;
        margin-bottom: 6px;
    }

    .page-heading p {
        font-size: 14px;
        color: #64748b;
    }

    .breadcrumb {
        display: flex;
        gap: 8px;
        align-items: center;
        margin-bottom: 18px;
        font-size: 13px;
        color: #94a3b8;
    }

    .breadcrumb a {
        color: #087e8b;
        text-decoration: none;
    }

    .form-card {
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 12px;
        overflow: hidden;
    }

    .form-card-header {
        padding: 22px 28px;
        border-bottom: 1px solid #e5eaf0;
    }

    .form-card-header h3 {
        font-size: 17px;
        color: #173b50;
        margin-bottom: 5px;
    }

    .form-card-header p {
        color: #64748b;
        font-size: 13px;
    }

    .form-body {
        padding: 28px;
    }

    .form-group {
        margin-bottom: 23px;
    }

    .form-group label {
        display: block;
        color: #334155;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .required {
        color: #dc2626;
    }

    .form-control {
        display: block;
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        outline: none;
        font-family: inherit;
        font-size: 14px;
        color: #334155;
        background: #ffffff;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-control:focus {
        border-color: #087e8b;
        box-shadow: 0 0 0 3px rgba(8, 126, 139, 0.12);
    }

    .form-control.is-invalid {
        border-color: #dc2626;
    }

    textarea.form-control {
        min-height: 115px;
        resize: vertical;
        line-height: 1.6;
    }

    .form-help {
        display: block;
        color: #94a3b8;
        font-size: 12px;
        margin-top: 7px;
    }

    .error-message {
        display: block;
        color: #dc2626;
        font-size: 12px;
        margin-top: 7px;
    }

    .info-box {
        padding: 14px 16px;
        margin-bottom: 25px;
        border-radius: 8px;
        background: #eff8fa;
        border: 1px solid #d5edf0;
        color: #32616c;
        font-size: 13px;
        line-height: 1.6;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding-top: 22px;
        border-top: 1px solid #e5eaf0;
    }

    .btn {
        display: inline-block;
        padding: 11px 20px;
        border-radius: 7px;
        border: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-primary {
        background: #087e8b;
        color: white;
    }

    .btn-primary:hover {
        background: #066875;
    }

    .btn-secondary {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
    }

    @media (max-width: 600px) {
        .form-card-header,
        .form-body {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="edit-container">

    <div class="breadcrumb">
        <a href="{{ route('pakar.dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('pakar.gejala.index') }}">Data Gejala</a>
        <span>/</span>
        <span>Edit</span>
    </div>

    <div class="page-heading">
        <h2>Edit Data Gejala</h2>
        <p>Perbarui informasi gejala dalam basis pengetahuan sistem pakar.</p>
    </div>

    <div class="form-card">

        <div class="form-card-header">
            <h3>Formulir Perubahan Gejala</h3>
            <p>Ubah informasi pada kolom yang tersedia, kemudian simpan perubahan.</p>
        </div>

        <div class="form-body">

            <div class="info-box">
                <strong>Informasi:</strong>
                Perubahan bobot gejala akan memengaruhi hasil perhitungan
                Dempster-Shafer pada konsultasi berikutnya.
            </div>

            <form action="{{ route('pakar.gejala.update', $gejala->id_gejala) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="kode_gejala">
                        Kode Gejala <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="kode_gejala"
                        name="kode_gejala"
                        class="form-control @error('kode_gejala') is-invalid @enderror"
                        value="{{ old('kode_gejala', $gejala->kode_gejala) }}"
                        maxlength="10"
                        placeholder="Contoh: G1"
                        required
                    >

                    @error('kode_gejala')
                        <span class="error-message">{{ $message }}</span>
                    @enderror

                    <small class="form-help">
                        Masukkan kode unik untuk mengidentifikasi gejala.
                    </small>
                </div>

                <div class="form-group">
                    <label for="nama_gejala">
                        Nama Gejala <span class="required">*</span>
                    </label>

                    <textarea
                        id="nama_gejala"
                        name="nama_gejala"
                        class="form-control @error('nama_gejala') is-invalid @enderror"
                        placeholder="Masukkan deskripsi gejala..."
                        required
                    >{{ old('nama_gejala', $gejala->nama_gejala) }}</textarea>

                    @error('nama_gejala')
                        <span class="error-message">{{ $message }}</span>
                    @enderror

                    <small class="form-help">
                        Tuliskan deskripsi gejala secara jelas dan sesuai
                        basis pengetahuan penelitian.
                    </small>
                </div>

                <div class="form-group">
                    <label for="bobot">
                        Bobot Kepercayaan <span class="required">*</span>
                    </label>

                    <input
                        type="number"
                        id="bobot"
                        name="bobot"
                        class="form-control @error('bobot') is-invalid @enderror"
                        value="{{ old('bobot', $gejala->bobot) }}"
                        min="0"
                        max="1"
                        step="0.01"
                        placeholder="Contoh: 0.50"
                        required
                    >

                    @error('bobot')
                        <span class="error-message">{{ $message }}</span>
                    @enderror

                    <small class="form-help">
                        Masukkan nilai antara 0 sampai 1. Contoh: 0.50.
                    </small>
                </div>

                <div class="form-actions">
                    <a href="{{ route('pakar.gejala.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection
