@extends('pakar.layout')

@section('title', 'Tambah Data Gejala')

@section('content')

<style>
    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h2 {
        color: #173b50;
        font-size: 24px;
        margin-bottom: 6px;
    }

    .page-heading p {
        color: #64748b;
        font-size: 14px;
    }

    .form-container {
        max-width: 750px;
        background: #ffffff;
        border: 1px solid #e5eaf0;
        border-radius: 12px;
        overflow: hidden;
    }

    .form-header {
        padding: 22px 25px;
        border-bottom: 1px solid #e5eaf0;
        background: #ffffff;
    }

    .form-header h3 {
        color: #173b50;
        font-size: 17px;
        margin-bottom: 5px;
    }

    .form-header p {
        color: #64748b;
        font-size: 13px;
    }

    .form-body {
        padding: 25px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 14px;
        font-weight: 600;
    }

    .required {
        color: #dc2626;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        font-family: inherit;
        color: #334155;
        background: #ffffff;
        outline: none;
        transition: 0.2s;
    }

    .form-control:focus {
        border-color: #087e8b;
        box-shadow: 0 0 0 3px rgba(8, 126, 139, 0.10);
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
        line-height: 1.6;
    }

    .form-help {
        display: block;
        margin-top: 7px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.5;
    }

    .error-message {
        display: block;
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .input-error {
        border-color: #dc2626;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #e5eaf0;
    }

    .btn {
        display: inline-block;
        padding: 11px 20px;
        border-radius: 7px;
        border: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-primary {
        background: #087e8b;
        color: #ffffff;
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

    .info-box {
        padding: 13px 15px;
        margin-bottom: 23px;
        border-radius: 7px;
        background: #eff8fa;
        border: 1px solid #cce8ed;
        color: #315c69;
        font-size: 13px;
        line-height: 1.6;
    }

    @media (max-width: 600px) {
        .form-body {
            padding: 18px;
        }

        .form-header {
            padding: 18px;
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

<div class="page-heading">
    <h2>Tambah Data Gejala</h2>
    <p>Tambahkan gejala baru ke dalam basis pengetahuan sistem pakar BDD.</p>
</div>

<div class="form-container">

    <div class="form-header">
        <h3>Formulir Data Gejala</h3>
        <p>Lengkapi seluruh informasi gejala di bawah ini.</p>
    </div>

    <div class="form-body">

        <div class="info-box">
            <strong>Informasi:</strong>
            Pastikan kode gejala belum digunakan. Bobot harus berada
            pada rentang 0 sampai 1.
        </div>

        <form action="{{ route('pakar.gejala.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="kode_gejala">
                    Kode Gejala <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="kode_gejala"
                    id="kode_gejala"
                    class="form-control @error('kode_gejala') input-error @enderror"
                    value="{{ old('kode_gejala') }}"
                    placeholder="Contoh: G10"
                    maxlength="10"
                    required
                >

                @error('kode_gejala')
                    <span class="error-message">{{ $message }}</span>
                @enderror

                <small class="form-help">
                    Masukkan kode unik untuk setiap gejala, misalnya G1, G2, G10.
                </small>
            </div>

            <div class="form-group">
                <label for="nama_gejala">
                    Nama Gejala <span class="required">*</span>
                </label>

                <textarea
                    name="nama_gejala"
                    id="nama_gejala"
                    class="form-control @error('nama_gejala') input-error @enderror"
                    placeholder="Masukkan deskripsi gejala..."
                    required
                >{{ old('nama_gejala') }}</textarea>

                @error('nama_gejala')
                    <span class="error-message">{{ $message }}</span>
                @enderror

                <small class="form-help">
                    Tuliskan deskripsi gejala secara jelas dan sesuai
                    dengan basis pengetahuan penelitian.
                </small>
            </div>

            <div class="form-group">
                <label for="bobot">
                    Bobot Kepercayaan <span class="required">*</span>
                </label>

                <input
                    type="number"
                    name="bobot"
                    id="bobot"
                    class="form-control @error('bobot') input-error @enderror"
                    value="{{ old('bobot') }}"
                    placeholder="Contoh: 0.5"
                    min="0"
                    max="1"
                    step="0.01"
                    required
                >

                @error('bobot')
                    <span class="error-message">{{ $message }}</span>
                @enderror

                <small class="form-help">
                    Masukkan nilai desimal antara 0 dan 1.
                    Contoh: 0.5 berarti 50%.
                </small>
            </div>

            <div class="form-actions">
                <a href="{{ route('pakar.gejala.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Gejala
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
