<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi BDD | Sistem Pakar</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f7fa;
            color: #263445;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid #e5eaf0;
        }

        .nav-inner {
            max-width: 1150px;
            margin: auto;
            padding: 18px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-weight: bold;
            color: #087e8b;
            font-size: 19px;
        }

        .back-link {
            color: #526477;
            font-size: 14px;
            font-weight: 600;
        }

        .back-link:hover {
            color: #087e8b;
        }

        .page {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 22px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .eyebrow {
            color: #087e8b;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .heading h1 {
            color: #173b50;
            font-size: clamp(25px, 4vw, 34px);
            margin: 8px 0;
        }

        .heading p {
            color: #64748b;
            max-width: 700px;
            font-size: 14px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 310px minmax(0, 1fr);
            gap: 22px;
            align-items: start;
        }

        .panel {
            background: white;
            border: 1px solid #e4eaf0;
            border-radius: 13px;
            overflow: hidden;
        }

        .panel-header {
            padding: 20px 22px;
            border-bottom: 1px solid #edf0f4;
        }

        .panel-header h2 {
            color: #173b50;
            font-size: 17px;
            margin-bottom: 4px;
        }

        .panel-header p {
            color: #8492a2;
            font-size: 12px;
        }

        .panel-body {
            padding: 22px;
        }

        .field {
            margin-bottom: 19px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-weight: 600;
            font-size: 13px;
        }

        .field input,
        .field select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dce4eb;
            border-radius: 8px;
            outline: none;
            background: white;
            color: #263445;
            font-size: 14px;
            transition: 0.2s;
        }

        .field input:focus,
        .field select:focus {
            border-color: #087e8b;
            box-shadow: 0 0 0 3px rgba(8,126,139,0.1);
        }

        .field input::placeholder {
            color: #a0acb8;
        }

        .info-box {
            padding: 13px;
            background: #edf7f8;
            border-radius: 8px;
            color: #426b75;
            font-size: 12px;
        }

        .symptom-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .counter {
            background: #e8f5f6;
            color: #087e8b;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .symptom-instruction {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .symptom-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .symptom-option {
            display: block;
            position: relative;
            cursor: pointer;
        }

        .symptom-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .symptom-card {
            min-height: 115px;
            height: 100%;
            padding: 16px;
            border: 1px solid #e1e8ee;
            border-radius: 10px;
            background: #ffffff;
            transition: 0.2s;
        }

        .symptom-card:hover {
            border-color: #8bbfc5;
            background: #fbfefe;
        }

        .symptom-option input:checked + .symptom-card {
            border: 2px solid #087e8b;
            background: #eff9fa;
            padding: 15px;
        }

        .symptom-option input:focus-visible + .symptom-card {
            outline: 3px solid rgba(8,126,139,0.25);
        }

        .symptom-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .symptom-code {
            color: #087e8b;
            font-size: 11px;
            font-weight: bold;
            background: #e8f5f6;
            padding: 4px 8px;
            border-radius: 5px;
        }

        .check-indicator {
            width: 19px;
            height: 19px;
            border: 1.5px solid #cbd5e1;
            border-radius: 5px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 12px;
        }

        .symptom-option input:checked + .symptom-card .check-indicator {
            background: #087e8b;
            border-color: #087e8b;
        }

        .symptom-option input:checked + .symptom-card .check-indicator::after {
            content: "✓";
        }

        .symptom-name {
            font-size: 13px;
            color: #475569;
            line-height: 1.55;
        }

        .error-box {
            background: #fff1f1;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 13px 16px;
            margin-bottom: 18px;
            color: #b42318;
            font-size: 13px;
        }

        .error-box ul {
            padding-left: 18px;
        }

        .submit-area {
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid #edf0f4;
        }

        .submit-button {
            width: 100%;
            border: none;
            border-radius: 8px;
            background: #087e8b;
            color: white;
            padding: 14px 20px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-button:hover {
            background: #066875;
        }

        .submit-button:disabled {
            background: #9aafb2;
            cursor: not-allowed;
        }

        .submit-note {
            margin-top: 10px;
            text-align: center;
            color: #8492a2;
            font-size: 11px;
        }

        .disclaimer {
            margin-top: 22px;
            padding: 15px;
            background: #fff8e7;
            border: 1px solid #f1dfb5;
            border-radius: 9px;
            color: #785b20;
            font-size: 12px;
        }

        @media (max-width: 850px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .symptom-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 520px) {
            .page {
                margin: 23px auto;
                padding: 0 14px;
            }

            .nav-inner {
                padding: 15px;
            }

            .brand {
                font-size: 16px;
            }

            .symptom-list {
                grid-template-columns: 1fr;
            }

            .panel-body {
                padding: 17px;
            }

            .panel-header {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="nav-inner">
        <a href="{{ url('/') }}" class="brand">
            SISTEM PAKAR BDD
        </a>

        <a href="{{ url('/') }}" class="back-link">
            &larr; Kembali ke Beranda
        </a>
    </div>
</header>

<main class="page">

    <div class="heading">
        <span class="eyebrow">Konsultasi Pengguna</span>

        <h1>Mulai Konsultasi BDD</h1>

        <p>
            Lengkapi identitas dan pilih gejala yang sesuai dengan
            pengalaman Anda. Pilih seluruh gejala yang dirasakan
            sebelum mengirimkan konsultasi.
        </p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <strong>Periksa kembali data Anda:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/konsultasi') }}" method="POST">
        @csrf

        <div class="content-grid">

            <!-- Identitas -->
            <section class="panel">
                <div class="panel-header">
                    <h2>Identitas Pengguna</h2>
                    <p>Lengkapi informasi diri Anda.</p>
                </div>

                <div class="panel-body">

                    <div class="field">
                        <label for="nama_pengguna">Nama Lengkap</label>

                        <input
                            type="text"
                            id="nama_pengguna"
                            name="nama_pengguna"
                            value="{{ old('nama_pengguna') }}"
                            placeholder="Masukkan nama Anda"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="gender">Jenis Kelamin</label>

                        <select id="gender" name="gender" required>
                            <option value="">Pilih jenis kelamin</option>

                            <option value="Laki-laki"
                                {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>
                                Laki-laki
                            </option>

                            <option value="Perempuan"
                                {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="umur">Umur</label>

                        <input
                            type="number"
                            id="umur"
                            name="umur"
                            value="{{ old('umur') }}"
                            placeholder="Masukkan umur"
                            min="1"
                            max="120"
                            required
                        >
                    </div>

                    <div class="info-box">
                        <strong>Informasi privasi</strong>
                        <p>
                            Informasi identitas digunakan untuk
                            menyimpan dan menampilkan hasil konsultasi.
                        </p>
                    </div>

                </div>
            </section>

            <!-- Pilihan Gejala -->
            <section class="panel">
                <div class="panel-header">
                    <div class="symptom-header">
                        <div>
                            <h2>Pilih Gejala</h2>
                            <p>Pilih gejala yang Anda rasakan.</p>
                        </div>

                        <div class="counter">
                            Dipilih: <span id="selectedCount">0</span>
                        </div>
                    </div>
                </div>

                <div class="panel-body">

                    <p class="symptom-instruction">
                        Klik untuk memilihnya. Anda dapat
                        memilih lebih dari satu gejala.
                    </p>

                    <div class="symptom-list">

                        @foreach ($gejalas as $gejala)
                            <label class="symptom-option">

                                <input
                                    type="checkbox"
                                    name="gejala_ids[]"
                                    value="{{ $gejala->id_gejala }}"
                                    {{ in_array(
                                        $gejala->id_gejala,
                                        is_array(old('gejala_ids')) ? old('gejala_ids') : []
                                    ) ? 'checked' : '' }}
                                >

                                <div class="symptom-card">

                                    <div class="symptom-top">
                                        <span class="symptom-code">
                                            {{ $gejala->kode_gejala }}
                                        </span>

                                        <span class="check-indicator"></span>
                                    </div>

                                    <p class="symptom-name">
                                        {{ $gejala->nama_gejala }}
                                    </p>

                                </div>
                            </label>
                        @endforeach

                    </div>

                    @if ($gejalas->isEmpty())
                        <p class="symptom-instruction">
                            Belum terdapat data gejala. Silakan hubungi
                            administrator atau pakar.
                        </p>
                    @endif

                    <div class="submit-area">
                        <button
                            type="submit"
                            class="submit-button"
                            id="submitButton"
                            {{ $gejalas->isEmpty() ? 'disabled' : '' }}
                        >
                            Proses Konsultasi &rarr;
                        </button>

                        <p class="submit-note">
                            Pastikan identitas dan gejala telah diisi
                            dengan benar.
                        </p>
                    </div>

                </div>
            </section>

        </div>

    </form>

    <div class="disclaimer">
        <strong>Catatan penting:</strong>
        Sistem ini merupakan alat bantu skrining awal berdasarkan
        gejala yang dipilih dan bukan pengganti pemeriksaan atau
        diagnosis dari tenaga profesional kesehatan mental.
    </div>

</main>

<script>
    const checkboxes = document.querySelectorAll(
        'input[name="gejala_ids[]"]'
    );

    const selectedCount = document.getElementById('selectedCount');
    const submitButton = document.getElementById('submitButton');

    function updateSelectedCount() {
        const total = document.querySelectorAll(
            'input[name="gejala_ids[]"]:checked'
        ).length;

        selectedCount.textContent = total;

        if (submitButton) {
            submitButton.disabled = total === 0;
        }
    }

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    updateSelectedCount();
</script>

</body>
</html>
