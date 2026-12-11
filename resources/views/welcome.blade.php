<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Sistem Pakar BDD</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #263445;
            background: #f8fafc;
            line-height: 1.7;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: 90%;
            max-width: 1150px;
            margin: auto;
        }

        /* Navbar */
        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5eaf0;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .nav-content {
            min-height: 75px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            color: #176b87;
            font-size: 20px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            color: #475569;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: #087e8b;
        }

        .nav-login {
            border: 1px solid #087e8b;
            color: #087e8b !important;
            padding: 9px 17px;
            border-radius: 7px;
        }

        /* Hero */
        .hero {
            background: linear-gradient(120deg, #e8f5f7, #f1f7fb);
            padding: 90px 0;
        }

        .hero-content {
            max-width: 760px;
        }

        .eyebrow {
            color: #087e8b;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 49px);
            line-height: 1.2;
            margin: 18px 0;
            color: #173b50;
        }

        .hero p {
            max-width: 680px;
            color: #526477;
            font-size: 17px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 13px 23px;
            border-radius: 7px;
            font-weight: bold;
            font-size: 14px;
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
            background: white;
            color: #087e8b;
            border: 1px solid #087e8b;
        }

        .btn-secondary:hover {
            background: #e9f5f6;
        }

        /* General sections */
        section {
            padding: 75px 0;
        }

        .section-heading {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 40px;
        }

        .section-heading h2 {
            color: #173b50;
            font-size: 30px;
            margin-bottom: 12px;
        }

        .section-heading p {
            color: #64748b;
        }

        /* Statistics */
        .statistics {
            background: white;
        }

        .stat-card {
            max-width: 650px;
            margin: auto;
            padding: 35px;
            text-align: center;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
        }

        .stat-number {
            color: #087e8b;
            font-size: 55px;
            font-weight: bold;
            line-height: 1.2;
        }

        .stat-card h3 {
            color: #173b50;
            margin: 12px 0;
            font-size: 20px;
        }

        .stat-card p {
            color: #64748b;
            font-size: 14px;
        }

        .source {
            display: block;
            margin-top: 15px;
            font-size: 12px;
            color: #64748b;
        }

        .source a {
            color: #087e8b;
            text-decoration: underline;
        }

        /* About */
        .about-content {
            max-width: 850px;
            margin: auto;
            color: #526477;
            text-align: center;
        }

        /* Symptoms */
        .symptoms {
            background: #ffffff;
        }

        .symptom-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .symptom-card {
            padding: 25px;
            border: 1px solid #e5eaf0;
            border-radius: 10px;
            background: #ffffff;
        }

        .symptom-number {
            display: inline-flex;
            width: 34px;
            height: 34px;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: #e5f3f5;
            color: #087e8b;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .symptom-card p {
            color: #526477;
            font-size: 14px;
        }

        /* How it works */
        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .step-card {
            text-align: center;
            padding: 25px;
            background: white;
            border: 1px solid #e5eaf0;
            border-radius: 10px;
        }

        .step-card h3 {
            color: #173b50;
            margin: 12px 0 8px;
        }

        .step-card p {
            color: #64748b;
            font-size: 14px;
        }

        .step-number {
            color: #087e8b;
            font-size: 28px;
            font-weight: bold;
        }

        /* CTA */
        .cta {
            background: #173b50;
            color: white;
            text-align: center;
        }

        .cta h2 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .cta p {
            color: #d5e3ec;
            margin-bottom: 25px;
        }

        .cta .btn {
            background: white;
            color: #087e8b;
        }

        /* Footer */
        footer {
            padding: 25px 0;
            background: #102c3d;
            color: #cbd5e1;
            text-align: center;
            font-size: 13px;
        }

        .disclaimer {
            max-width: 850px;
            margin: 25px auto 0;
            padding: 15px;
            background: #fff8e7;
            border: 1px solid #f3dfad;
            border-radius: 8px;
            color: #785b20;
            font-size: 13px;
            text-align: left;
        }

        @media (max-width: 768px) {
            .nav-content {
                padding: 15px 0;
                flex-direction: column;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

            .hero {
                padding: 65px 0;
            }

            .symptom-grid,
            .steps {
                grid-template-columns: 1fr;
            }

            section {
                padding: 55px 0;
            }

            .section-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <header class="navbar">
        <div class="container nav-content">
            <a href="{{ url('/') }}" class="brand">
                SISTEM PAKAR BDD
            </a>

            <nav class="nav-links">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="#tentang">Tentang BDD</a>
                <a href="#gejala">Gejala</a>
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="{{ url('/pakar/login') }}" class="nav-login">
                    Login Pakar
                </a>
            </nav>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span class="eyebrow">
                    Sistem Pakar Berbasis Web
                </span>

                <h1>
                    Kenali Body Dysmorphic Disorder Lebih Dini
                </h1>

                <p>
                    Sistem Pakar Diagnosis Dini Body Dysmorphic Disorder
                    (BDD) menggunakan metode Dempster-Shafer. Sistem ini
                    membantu pengguna mengenali indikasi BDD berdasarkan
                    gejala yang dirasakan.
                </p>

                <div class="hero-buttons">
                    <a href="{{ url('/konsultasi') }}" class="btn btn-primary">
                        Mulai Konsultasi
                    </a>

                    <a href="#tentang" class="btn btn-secondary">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="statistics">
        <div class="container">
            <div class="section-heading">
                <h2>BDD dalam Angka</h2>
                <p>
                    Gambaran umum mengenai prevalensi Body Dysmorphic Disorder
                    berdasarkan publikasi ilmiah.
                </p>
            </div>

            <div class="stat-card">
                <div class="stat-number">±2%</div>

                <h3>Populasi Orang Dewasa</h3>

                <p>
                    Diperkirakan sekitar 2% populasi orang dewasa mengalami
                    Body Dysmorphic Disorder. Angka prevalensi dapat berbeda
                    berdasarkan populasi, lokasi penelitian, dan metode
                    pengukuran yang digunakan.
                </p>

                <span class="source">
                    Sumber:
                    Rück et al. (2024), Nature Reviews Disease Primers.
                    <a href="https://www.nature.com/articles/s41572-024-00577-z"
                       target="_blank" rel="noopener noreferrer">
                        Baca penelitian
                    </a>
                </span>
            </div>
        </div>
    </section>

    <!-- About BDD -->
    <section id="tentang">
        <div class="container">
            <div class="section-heading">
                <h2>Apa Itu Body Dysmorphic Disorder?</h2>
            </div>

            <div class="about-content">
                <p>
                    <strong>Body Dysmorphic Disorder (BDD)</strong> atau
                    gangguan dismorfik tubuh merupakan kondisi kesehatan
                    mental ketika seseorang memiliki kekhawatiran atau
                    perhatian berlebihan terhadap kekurangan pada penampilan
                    fisik yang dirasakan, tetapi sering kali tidak terlihat
                    atau hanya tampak ringan bagi orang lain.
                </p>

                <br>

                <p>
                    Kekhawatiran tersebut dapat membuat seseorang terus
                    memikirkan bagian tubuh tertentu, membandingkan
                    penampilannya dengan orang lain, memeriksa cermin secara
                    berulang, atau berusaha menyamarkan bagian tubuh yang
                    dianggap memiliki kekurangan.
                </p>

                <div class="disclaimer">
                    <strong>Perlu diketahui:</strong>
                    Memiliki kekhawatiran terhadap penampilan tidak secara
                    otomatis berarti seseorang mengalami BDD. Penilaian
                    profesional diperlukan untuk menentukan diagnosis.
                </div>
            </div>
        </div>
    </section>

    <!-- Symptoms -->
    <section class="symptoms" id="gejala">
        <div class="container">
            <div class="section-heading">
                <h2>Gejala yang Perlu Dikenali</h2>
                <p>
                    Berikut gambaran sembilan gejala yang menjadi dasar
                    pengetahuan dalam sistem pakar ini.
                </p>
            </div>

            <div class="symptom-grid">
                <div class="symptom-card">
                    <span class="symptom-number">1</span>
                    <p>
                        Merasa terdapat kekurangan pada bagian tubuh tertentu.
                    </p>
                </div>

                <div class="symptom-card">
                    <span class="symptom-number">2</span>
                    <p>
                        Meyakini bagian tubuh tertentu tampak buruk, tidak
                        menarik, tidak normal, atau cacat meskipun orang lain
                        tidak melihatnya demikian.
                    </p>
                </div>

                <div class="symptom-card">
                    <span class="symptom-number">3</span>
                    <p>
                        Memiliki fokus intens pada bagian tubuh tertentu,
                        seperti kulit, rambut, hidung, mata, gigi, atau wajah.
                    </p>
                </div>

                <div class="symptom-card">
                    <span class="symptom-number">4</span>
                    <p>
                        Melakukan perilaku berulang, seperti bercermin,
                        membandingkan penampilan, merawat diri berlebihan,
                        atau mencari penegasan.
                    </p>
                </div>

                <div class="symptom-card">
                    <span class="symptom-number">5</span>
                    <p>
                        Mengalami aktivitas mental berulang terkait
                        penampilan, seperti terus memikirkan kekurangan
                        atau membandingkan diri dengan standar tertentu.
                    </p>
                </div>

                <div class="symptom-card">
                    <span class="symptom-number">6</span>
                    <p>
                        Berusaha menyamarkan atau memperbaiki bagian tubuh,
                        misalnya dengan kamuflase, menyentuh bagian tubuh
                        secara berulang, atau melakukan skin picking.
                    </p>
                </div>

                <div class="symptom-card">
                    <span class="symptom-number">7</span>
                    <p>
                        Mengalami tekanan psikologis atau gangguan fungsi
                        sosial, akademik, pekerjaan, maupun aktivitas
                        sehari-hari.
                    </p>
                </div>

                <div class="symptom-card">
                    <span class="symptom-number">8</span>
                    <p>
                        Menghindari interaksi sosial karena merasa malu
                        atau takut mendapatkan penilaian negatif.
                    </p>
                </div>

                <div class="symptom-card">
                    <span class="symptom-number">9</span>
                    <p>
                        Khawatir orang lain memperhatikan, mengejek, atau
                        menolak dirinya karena penampilan sehingga
                        menimbulkan kecemasan sosial.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section id="cara-kerja">
        <div class="container">
            <div class="section-heading">
                <h2>Bagaimana Sistem Bekerja?</h2>
                <p>
                    Pengguna dapat melakukan konsultasi tanpa harus
                    membuat akun.
                </p>
            </div>

            <div class="steps">
                <div class="step-card">
                    <div class="step-number">01</div>
                    <h3>Isi Identitas</h3>
                    <p>
                        Masukkan nama, jenis kelamin, dan umur sebelum
                        memulai konsultasi.
                    </p>
                </div>

                <div class="step-card">
                    <div class="step-number">02</div>
                    <h3>Pilih Gejala</h3>
                    <p>
                        Pilih gejala yang sesuai dengan kondisi atau
                        pengalaman yang dirasakan.
                    </p>
                </div>

                <div class="step-card">
                    <div class="step-number">03</div>
                    <h3>Lihat Hasil</h3>
                    <p>
                        Sistem mengolah gejala menggunakan metode
                        Dempster-Shafer dan menampilkan hasil perhitungan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta">
        <div class="container">
            <h2>Mulai Kenali Kondisi Anda</h2>

            <p>
                Lakukan konsultasi awal untuk memperoleh gambaran
                berdasarkan gejala yang Anda pilih.
            </p>

            <a href="{{ url('/konsultasi') }}" class="btn">
                Mulai Konsultasi Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>
                Sistem Pakar Diagnosis Dini Body Dysmorphic Disorder
            </p>

            <p>
                Studi Kasus: Dinas Kesehatan Kabupaten Sleman
            </p>

            <p style="margin-top: 8px;">
                &copy; {{ date('Y') }} Sistem Pakar BDD. All Rights Reserved.
            </p>
        </div>
    </footer>

</body>
</html>
