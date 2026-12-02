<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} | Seleksi LKS Web Technology</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --navy-900: #0a1029;
            --navy-800: #111a3d;
            --navy-700: #1b2759;
            --orange: #ff6a1a;
            --orange-soft: #ff9a4d;
            --yellow: #ffc83d;
            --cyan: #35d0ff;
            --paper: #f5f7fc;
            --ink: #0e1330;
            --muted: #5d6585;
            --line: #e1e6f2;
            --radius: 18px;
        }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            overflow-x: hidden;
        }

        .font-tech { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; }

        a[href], button:not(:disabled) { cursor: pointer; }
        :focus-visible { outline: 3px solid var(--yellow); outline-offset: 3px; }

        /* ===== NAVBAR ===== */
        .nav-bar {
            position: absolute;
            top: 0; left: 0; right: 0;
            z-index: 5;
            padding: 1.1rem 0;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: .7rem;
            color: #fff;
            text-decoration: none;
            font-weight: 800;
            letter-spacing: -.01em;
        }
        .brand-badge {
            width: 40px; height: 40px;
            border-radius: 12px;
            display: grid; place-items: center;
            background: linear-gradient(135deg, var(--orange), var(--yellow));
            color: var(--navy-900);
            font-size: 1.2rem;
            box-shadow: 0 8px 24px rgba(255, 106, 26, .45);
        }
        .nav-link-ghost {
            color: rgba(255,255,255,.8);
            text-decoration: none;
            font-weight: 600;
            font-size: .92rem;
            padding: .6rem .9rem;
            border-radius: 10px;
            transition: background .2s, color .2s;
        }
        .nav-link-ghost:hover { background: rgba(255,255,255,.1); color: #fff; }

        /* ===== HERO ===== */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 7.5rem 0 5rem;
            color: #fff;
            background:
                radial-gradient(900px 500px at 85% 10%, rgba(255,106,26,.35), transparent 60%),
                radial-gradient(700px 500px at 5% 90%, rgba(53,208,255,.22), transparent 60%),
                linear-gradient(160deg, var(--navy-900), var(--navy-800) 55%, var(--navy-700));
            overflow: hidden;
        }
        .hero::before {
            content: "";
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
            background-size: 56px 56px;
            mask-image: radial-gradient(ellipse at 60% 40%, #000 20%, transparent 75%);
            -webkit-mask-image: radial-gradient(ellipse at 60% 40%, #000 20%, transparent 75%);
        }
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(2px);
            animation: floaty 7s ease-in-out infinite;
        }
        .orb.o1 { width: 220px; height: 220px; right: 8%; top: 18%; background: radial-gradient(circle at 30% 30%, var(--yellow), var(--orange) 60%, transparent 72%); opacity: .55; }
        .orb.o2 { width: 120px; height: 120px; right: 28%; bottom: 12%; background: radial-gradient(circle at 30% 30%, var(--cyan), transparent 70%); opacity: .5; animation-delay: -3s; }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            padding: .45rem 1rem;
            border-radius: 999px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            font-size: .85rem;
            font-weight: 600;
            backdrop-filter: blur(6px);
        }
        .pulse-dot {
            width: 9px; height: 9px;
            border-radius: 50%;
            background: #34e07a;
            box-shadow: 0 0 0 0 rgba(52,224,122,.7);
            animation: pulse 1.8s infinite;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 6.2vw, 4.9rem);
            font-weight: 900;
            line-height: 1.02;
            letter-spacing: -.035em;
            margin: 1.25rem 0 1.1rem;
        }
        .grad-text {
            background: linear-gradient(90deg, var(--orange-soft), var(--yellow), var(--cyan));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            background-size: 200% auto;
            animation: shine 6s linear infinite;
        }
        .hero .lead-text {
            font-size: clamp(1rem, 1.6vw, 1.2rem);
            color: rgba(255,255,255,.78);
            max-width: 56ch;
            line-height: 1.7;
        }

        .btn-go {
            display: inline-flex; align-items: center; justify-content: center; gap: .6rem;
            min-height: 52px;
            padding: 0 1.7rem;
            border: 0;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--orange), #ff8a2b);
            color: #fff;
            font-weight: 800;
            font-size: 1rem;
            text-decoration: none;
            box-shadow: 0 12px 30px rgba(255,106,26,.45);
            transition: transform .18s, box-shadow .18s;
        }
        .btn-go:hover { transform: translateY(-3px); box-shadow: 0 18px 38px rgba(255,106,26,.55); color: #fff; }
        .btn-go:active { transform: translateY(0); }
        .btn-go:disabled { opacity: .6; cursor: not-allowed; transform: none; }

        .btn-outline-light-x {
            display: inline-flex; align-items: center; justify-content: center; gap: .6rem;
            min-height: 52px;
            padding: 0 1.6rem;
            border-radius: 14px;
            border: 1.5px solid rgba(255,255,255,.35);
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s, border-color .2s;
        }
        .btn-outline-light-x:hover { background: rgba(255,255,255,.12); border-color: #fff; color: #fff; }

        /* Timer card */
        .timer-card {
            background: linear-gradient(160deg, rgba(255,255,255,.14), rgba(255,255,255,.05));
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 24px;
            padding: 1.6rem;
            backdrop-filter: blur(14px);
            box-shadow: 0 30px 70px rgba(0,0,0,.35);
        }
        .timer-label { font-size: .8rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: var(--yellow); }
        .timer-digits { display: flex; gap: .6rem; margin: 1rem 0 1.3rem; }
        .digit-box {
            flex: 1;
            text-align: center;
            padding: .9rem .2rem;
            border-radius: 14px;
            background: rgba(10,16,41,.55);
            border: 1px solid rgba(255,255,255,.12);
        }
        .digit-box b { display: block; font-size: clamp(1.7rem, 3.4vw, 2.3rem); font-weight: 800; line-height: 1; font-variant-numeric: tabular-nums; }
        .digit-box span { font-size: .7rem; color: rgba(255,255,255,.6); text-transform: uppercase; letter-spacing: .1em; }

        .progress-track { height: 10px; border-radius: 99px; background: rgba(255,255,255,.14); overflow: hidden; }
        .progress-fill { height: 100%; width: 0; border-radius: 99px; background: linear-gradient(90deg, var(--cyan), var(--yellow), var(--orange)); transition: width .5s ease; }

        .scroll-cue { position: absolute; left: 50%; bottom: 1.4rem; transform: translateX(-50%); color: rgba(255,255,255,.6); font-size: 1.4rem; animation: bounce 1.8s infinite; z-index: 2; }

        /* ===== STATS STRIP ===== */
        .stats-strip { margin-top: -3.2rem; position: relative; z-index: 3; }
        .stats-card {
            background: #fff;
            border-radius: 22px;
            box-shadow: 0 25px 60px rgba(14,19,48,.14);
            padding: 1.5rem 1rem;
            border: 1px solid var(--line);
        }
        .stat-item { text-align: center; padding: .6rem 1rem; }
        .stat-item .num { font-size: 1.9rem; font-weight: 900; letter-spacing: -.02em; color: var(--navy-800); }
        .stat-item .num em { font-style: normal; color: var(--orange); }
        .stat-item small { color: var(--muted); font-weight: 600; }

        /* ===== SECTIONS ===== */
        .section { padding: clamp(3.5rem, 8vw, 6rem) 0; }
        .eyebrow { display: inline-block; font-size: .8rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--orange); margin-bottom: .6rem; }
        .section h2 { font-size: clamp(1.8rem, 3.8vw, 2.7rem); font-weight: 900; letter-spacing: -.025em; margin-bottom: .8rem; }
        .section .sub { color: var(--muted); max-width: 58ch; line-height: 1.7; }

        .feature-card {
            height: 100%;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 1.7rem;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }
        .feature-card:hover { transform: translateY(-8px); box-shadow: 0 24px 50px rgba(14,19,48,.12); border-color: var(--orange-soft); }
        .feature-icon {
            width: 54px; height: 54px;
            display: grid; place-items: center;
            border-radius: 16px;
            font-size: 1.5rem;
            color: #fff;
            margin-bottom: 1.1rem;
        }
        .fi-1 { background: linear-gradient(135deg, var(--orange), var(--yellow)); }
        .fi-2 { background: linear-gradient(135deg, #4c6fff, var(--cyan)); }
        .fi-3 { background: linear-gradient(135deg, #8b5cf6, #ec4899); }
        .feature-card h3 { font-size: 1.2rem; font-weight: 800; margin-bottom: .5rem; }
        .feature-card p { color: var(--muted); line-height: 1.65; margin: 0; font-size: .95rem; }
        .feature-card code { color: var(--orange); background: #fff3ea; padding: .1rem .4rem; border-radius: 6px; font-size: .85em; }

        /* ===== ROADMAP ===== */
        .roadmap { background: linear-gradient(180deg, #fff, var(--paper)); }
        .step-list { list-style: none; margin: 2rem 0 0; padding: 0; position: relative; }
        .step-list::before { content: ""; position: absolute; left: 25px; top: 10px; bottom: 10px; width: 3px; background: linear-gradient(var(--orange), var(--cyan)); border-radius: 3px; opacity: .35; }
        .step-list li { position: relative; display: flex; gap: 1.1rem; padding: .9rem 0; }
        .step-no {
            flex: 0 0 52px; height: 52px;
            border-radius: 50%;
            display: grid; place-items: center;
            font-weight: 900;
            background: var(--navy-800);
            color: var(--yellow);
            border: 3px solid var(--paper);
            z-index: 1;
        }
        .step-body h4 { font-size: 1.05rem; font-weight: 800; margin: .15rem 0 .25rem; }
        .step-body p { margin: 0; color: var(--muted); font-size: .93rem; line-height: 1.6; }

        .quote-card {
            height: 100%;
            border-radius: 26px;
            padding: clamp(1.8rem, 4vw, 2.8rem);
            color: #fff;
            background:
                radial-gradient(400px 260px at 90% 0%, rgba(255,106,26,.5), transparent 70%),
                linear-gradient(150deg, var(--navy-800), var(--navy-700));
            display: flex; flex-direction: column; justify-content: space-between; gap: 2rem;
            box-shadow: 0 30px 60px rgba(14,19,48,.25);
        }
        .quote-card .qmark { font-size: 3rem; color: var(--yellow); line-height: 1; }
        .quote-card blockquote { font-size: clamp(1.25rem, 2.4vw, 1.7rem); font-weight: 800; line-height: 1.35; letter-spacing: -.01em; margin: 0; }

        /* ===== DIAGNOSTIC ===== */
        .diag-wrap { background: #fff; border: 1px solid var(--line); border-radius: 22px; padding: clamp(1.4rem, 3vw, 2.2rem); box-shadow: 0 18px 44px rgba(14,19,48,.07); }
        .diag-list { list-style: none; padding: 0; margin: 1.2rem 0 0; }
        .diag-list li { display: flex; flex-wrap: wrap; justify-content: space-between; gap: .5rem; padding: .85rem 1rem; border-radius: 12px; font-size: .93rem; }
        .diag-list li:nth-child(odd) { background: var(--paper); }
        .st-ok { color: #138a4a; font-weight: 800; }
        .st-warn { color: #b7791f; font-weight: 800; }
        .st-err { color: #c0392b; font-weight: 800; }

        /* ===== FOOTER ===== */
        .site-footer { background: var(--navy-900); color: rgba(255,255,255,.7); padding: 2rem 0; font-size: .9rem; }
        .site-footer strong { color: #fff; }

        /* ===== MOTION ===== */
        .reveal { opacity: 0; transform: translateY(26px); transition: opacity .7s ease, transform .7s cubic-bezier(.22,1,.36,1); }
        .reveal.in { opacity: 1; transform: none; }

        @keyframes floaty { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-22px); } }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(52,224,122,.7); } 70% { box-shadow: 0 0 0 10px rgba(52,224,122,0); } 100% { box-shadow: 0 0 0 0 rgba(52,224,122,0); } }
        @keyframes shine { to { background-position: 200% center; } }
        @keyframes bounce { 0%,100% { transform: translate(-50%, 0); } 50% { transform: translate(-50%, 8px); } }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .orb, .grad-text, .pulse-dot, .scroll-cue { animation: none !important; }
            .reveal { opacity: 1; transform: none; transition: none; }
            .progress-fill { transition: none; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header class="nav-bar">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="#atas" class="brand">
                <span class="brand-badge"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i></span>
                <span>LKS Web Technology</span>
            </a>
            <nav class="d-none d-md-flex align-items-center gap-1" aria-label="Navigasi utama">
                <a href="#fitur" class="nav-link-ghost">Stack</a>
                <a href="#strategi" class="nav-link-ghost">Strategi</a>
                <a href="#cek-lingkungan" class="nav-link-ghost">Cek Kesiapan</a>
            </nav>
        </div>
    </header>

    <main id="atas">
        <!-- HERO -->
        <section class="hero">
            <span class="orb o1" aria-hidden="true"></span>
            <span class="orb o2" aria-hidden="true"></span>

            <div class="container position-relative" style="z-index:2;">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-7">
                        <span class="pill"><span class="pulse-dot" aria-hidden="true"></span> Seleksi LKS Web Technology &middot; Siap Tempur</span>
                        <h1>Waktunya <span class="grad-text">Tunjukkan</span> Kemampuan Terbaikmu.</h1>
                        <p class="lead-text">
                            Satu hari untuk membuktikan semua latihanmu. Tarik napas, baca soal dengan teliti, kerjakan satu per satu, dan percayalah pada proses. Lingkungan Laravel &amp; Bootstrap sudah siap, tinggal kamu yang menyalakan apinya.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="#cek-lingkungan" class="btn-go"><i class="bi bi-rocket-takeoff-fill" aria-hidden="true"></i> Mulai Sekarang</a>
                            <a href="#fitur" class="btn-outline-light-x"><i class="bi bi-layers" aria-hidden="true"></i> Lihat Stack</a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <aside class="timer-card" aria-label="Jam dan progres hari ini">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="timer-label">Waktu Lokal</span>
                                <span class="font-tech small text-white-50" id="liveDate">--</span>
                            </div>
                            <div class="timer-digits" role="timer" aria-live="off">
                                <div class="digit-box"><b id="hh">00</b><span>Jam</span></div>
                                <div class="digit-box"><b id="mm">00</b><span>Menit</span></div>
                                <div class="digit-box"><b id="ss">00</b><span>Detik</span></div>
                            </div>
                            <div class="d-flex justify-content-between small mb-2">
                                <span class="text-white-50">Progres hari ini</span>
                                <span class="font-tech" id="dayPct">0%</span>
                            </div>
                            <div class="progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="dayBar">
                                <div class="progress-fill" id="dayFill"></div>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>

            <a href="#fitur" class="scroll-cue" aria-label="Gulir ke bawah"><i class="bi bi-chevron-double-down"></i></a>
        </section>

        <!-- STATS -->
        <section class="stats-strip" aria-label="Ringkasan lingkungan">
            <div class="container">
                <div class="stats-card">
                    <div class="row g-2 text-center">
                        <div class="col-6 col-md-3 stat-item">
                            <div class="num font-tech" style="font-size:1.5rem;">{{ app()->version() }}</div>
                            <small>Laravel</small>
                        </div>
                        <div class="col-6 col-md-3 stat-item">
                            <div class="num font-tech" style="font-size:1.5rem;">{{ PHP_VERSION }}</div>
                            <small>PHP</small>
                        </div>
                        <div class="col-6 col-md-3 stat-item">
                            <div class="num font-tech" style="font-size:1.5rem;">{{ strtoupper(config('database.default', 'mysql')) }}</div>
                            <small>Database</small>
                        </div>
                        <div class="col-6 col-md-3 stat-item">
                            <div class="num font-tech" style="font-size:1.5rem;">{{ app()->environment() }}</div>
                            <small>Mode Aplikasi</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FITUR / STACK -->
        <section id="fitur" class="section">
            <div class="container">
                <div class="mb-5 reveal">
                    <span class="eyebrow">Senjata Kamu</span>
                    <h2>Stack yang sudah siap pakai.</h2>
                    <p class="sub">Semua terpasang lokal tanpa CDN, jadi aman dipakai meski koneksi internet tidak stabil saat lomba.</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-4 reveal">
                        <article class="feature-card">
                            <div class="feature-icon fi-1"><i class="bi bi-braces-asterisk" aria-hidden="true"></i></div>
                            <h3>Backend Laravel {{ app()->version() }}</h3>
                            <p>Routing, migrasi, validasi, autentikasi, dan Eloquent ORM siap dipakai. Mulai dari <code class="font-tech">routes/web.php</code> dan <code class="font-tech">resources/views/</code>.</p>
                        </article>
                    </div>
                    <div class="col-md-4 reveal">
                        <article class="feature-card">
                            <div class="feature-icon fi-2"><i class="bi bi-bootstrap-fill" aria-hidden="true"></i></div>
                            <h3>Bootstrap 5 &amp; Icons</h3>
                            <p>Grid responsif, komponen, dan ikon sudah diimpor lewat <code class="font-tech">resources/css/app.css</code> dan dibundel oleh Vite.</p>
                        </article>
                    </div>
                    <div class="col-md-4 reveal">
                        <article class="feature-card">
                            <div class="feature-icon fi-3"><i class="bi bi-database-fill-gear" aria-hidden="true"></i></div>
                            <h3>Database {{ strtoupper(config('database.default', 'mysql')) }}</h3>
                            <p>Atur kredensial di <code class="font-tech">.env</code>, lalu jalankan migrasi dan seeder saat mulai mengerjakan soal.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- STRATEGI -->
        <section id="strategi" class="section roadmap">
            <div class="container">
                <div class="row g-5 align-items-stretch">
                    <div class="col-lg-7 reveal">
                        <span class="eyebrow">Strategi Juara</span>
                        <h2>Empat langkah menuju hasil terbaik.</h2>
                        <ol class="step-list">
                            <li>
                                <span class="step-no">1</span>
                                <div class="step-body"><h4>Baca soal sampai tuntas</h4><p>Catat semua kebutuhan dan batasan sebelum menulis satu baris kode pun.</p></div>
                            </li>
                            <li>
                                <span class="step-no">2</span>
                                <div class="step-body"><h4>Rancang struktur dulu</h4><p>Tentukan tabel, relasi, dan route. Fondasi yang rapi menghemat waktu di akhir.</p></div>
                            </li>
                            <li>
                                <span class="step-no">3</span>
                                <div class="step-body"><h4>Kerjakan fitur inti lebih dulu</h4><p>Selesaikan yang bernilai besar, lalu poles tampilan dan detail kecil.</p></div>
                            </li>
                            <li>
                                <span class="step-no">4</span>
                                <div class="step-body"><h4>Uji sebelum dikumpulkan</h4><p>Coba semua alur, cek validasi, dan pastikan tidak ada error yang tersisa.</p></div>
                            </li>
                        </ol>
                    </div>

                    <div class="col-lg-5 reveal">
                        <figure class="quote-card m-0">
                            <span class="qmark"><i class="bi bi-quote" aria-hidden="true"></i></span>
                            <blockquote>Persiapan matang membuat kamu tenang. Tenang membuat kodemu rapi.</blockquote>
                            <figcaption class="d-flex align-items-center gap-2 text-white-50">
                                <i class="bi bi-trophy-fill" style="color:var(--yellow);" aria-hidden="true"></i>
                                Semangat, kamu pasti bisa!
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </div>
        </section>

        <!-- DIAGNOSTIC -->
        <section id="cek-lingkungan" class="section">
            <div class="container">
                <div class="diag-wrap reveal">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <span class="eyebrow mb-1">Pemanasan</span>
                            <h2 class="h3 fw-bold mb-1">Cek kesiapan browser lokal</h2>
                            <p class="mb-0 text-secondary">Pastikan Bootstrap, penyimpanan browser, dan viewport berfungsi sebelum mulai.</p>
                        </div>
                        <button type="button" id="runDiagBtn" class="btn-go">
                            <i class="bi bi-play-circle-fill" aria-hidden="true"></i> Jalankan Cek
                        </button>
                    </div>
                    <div id="diagOutput" aria-live="polite" class="mt-3">
                        <p class="mb-0 text-secondary small">Belum ada pemeriksaan. Tekan tombol "Jalankan Cek" untuk memulai.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><strong>Seleksi LKS Web Technology</strong> &middot; Semoga sukses!</span>
            <span class="font-tech">Laravel {{ app()->version() }} &middot; PHP {{ PHP_VERSION }} &middot; Tanpa CDN</span>
        </div>
    </footer>

    <script>
        (() => {
            // 1. Jam, tanggal, dan progres hari
            const hh = document.getElementById('hh');
            const mm = document.getElementById('mm');
            const ss = document.getElementById('ss');
            const liveDate = document.getElementById('liveDate');
            const dayPct = document.getElementById('dayPct');
            const dayBar = document.getElementById('dayBar');
            const dayFill = document.getElementById('dayFill');
            const pad = (n) => String(n).padStart(2, '0');

            const tick = () => {
                const now = new Date();
                hh.textContent = pad(now.getHours());
                mm.textContent = pad(now.getMinutes());
                ss.textContent = pad(now.getSeconds());
                liveDate.textContent = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'short' });
                const secs = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
                const pct = Math.round((secs / 86400) * 100);
                dayPct.textContent = pct + '%';
                dayFill.style.width = pct + '%';
                dayBar.setAttribute('aria-valuenow', String(pct));
            };
            tick();
            setInterval(tick, 1000);

            // 2. Reveal saat scroll
            const items = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((e) => {
                        if (e.isIntersecting) {
                            e.target.classList.add('in');
                            io.unobserve(e.target);
                        }
                    });
                }, { threshold: 0.15 });
                items.forEach((el, i) => {
                    el.style.transitionDelay = (i % 3) * 90 + 'ms';
                    io.observe(el);
                });
            } else {
                items.forEach((el) => el.classList.add('in'));
            }

            // 3. Diagnostik kesiapan lokal
            const runBtn = document.getElementById('runDiagBtn');
            const out = document.getElementById('diagOutput');

            runBtn.addEventListener('click', () => {
                runBtn.disabled = true;
                out.innerHTML = '<p class="mb-0 text-secondary small font-tech">Memeriksa Bootstrap, localStorage, dan viewport...</p>';

                setTimeout(() => {
                    try {
                        const hasBootstrap = typeof window.bootstrap !== 'undefined';
                        let storageOk = false;
                        try {
                            localStorage.setItem('__lks_probe', '1');
                            localStorage.removeItem('__lks_probe');
                            storageOk = true;
                        } catch (_) {}
                        const cssOk = getComputedStyle(document.body).getPropertyValue('--bs-body-font-size') !== '';

                        out.innerHTML = `
                            <ul class="diag-list">
                                <li><span>CSS Bootstrap 5</span><span class="font-tech ${cssOk ? 'st-ok' : 'st-err'}">${cssOk ? 'Termuat' : 'Tidak terdeteksi'}</span></li>
                                <li><span>JavaScript Bootstrap</span><span class="font-tech ${hasBootstrap ? 'st-ok' : 'st-warn'}">${hasBootstrap ? 'Terdeteksi' : 'Belum diekspos ke window (opsional)'}</span></li>
                                <li><span>Penyimpanan lokal</span><span class="font-tech ${storageOk ? 'st-ok' : 'st-err'}">${storageOk ? 'Tersedia' : 'Diblokir browser'}</span></li>
                                <li><span>Ukuran viewport</span><span class="font-tech">${window.innerWidth} x ${window.innerHeight} px</span></li>
                                <li><span>Status jaringan</span><span class="font-tech">${navigator.onLine ? 'Online (tetap aman offline)' : 'Offline (siap dipakai)'}</span></li>
                            </ul>`;
                    } catch (err) {
                        out.innerHTML = '<p class="mb-0 st-err small">Pemeriksaan gagal (' + String(err) + '). Muat ulang halaman lalu coba lagi.</p>';
                    } finally {
                        runBtn.disabled = false;
                    }
                }, 300);
            });
        })();
    </script>
</body>
</html>
