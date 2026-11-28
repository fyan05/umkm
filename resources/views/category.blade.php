@extends('template')

@section('title', 'Tentang Kami - Dreborn')

@push('styles')
<style>
    :root {
        --dr-sea-deep: #071f28;
        --dr-muted: #52666d;
        --dr-soft: #e6f4f2;
        --dr-rebon-text: #c93f2f;
    }

    /* ================= KEYFRAMES ================= */
    @keyframes naik {
        from { opacity: 0; transform: translateY(26px); }
        to   { opacity: 1; transform: none; }
    }
    @keyframes melayang {
        0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
        50%      { transform: translate3d(0, -20px, 0) scale(1.05); }
    }
    @keyframes denyut {
        0%   { box-shadow: 0 0 0 0 rgba(255,111,97,.55); }
        70%  { box-shadow: 0 0 0 14px rgba(255,111,97,0); }
        100% { box-shadow: 0 0 0 0 rgba(255,111,97,0); }
    }
    @keyframes berenang {
        0%, 100% { transform: translateX(0) rotate(-4deg); }
        50%      { transform: translateX(14px) rotate(5deg); }
    }
    @keyframes geser {
        to { transform: translateX(-50%); }
    }

    .ab-page { font-family: 'Figtree', system-ui, sans-serif; color: var(--dr-ink); overflow-x: clip; }
    .ab-page h1, .ab-page h2, .ab-page h3, .ab-page h5 {
        font-family: 'Bricolage Grotesque', 'Figtree', sans-serif;
        letter-spacing: -0.02em;
    }

    /* ================= SCROLL REVEAL ================= */
    /* hanya aktif kalau JS berjalan (class reveal-ready), jadi konten tidak pernah hilang */
    .reveal-ready .reveal {
        opacity: 0; transform: translateY(30px);
        transition: opacity .7s ease, transform .7s cubic-bezier(.2,.7,.2,1);
        transition-delay: var(--d, 0s);
    }
    .reveal-ready .reveal.dari-kiri  { transform: translateX(-34px); }
    .reveal-ready .reveal.dari-kanan { transform: translateX(34px); }
    .reveal-ready .reveal.zoom       { transform: scale(.94); }
    .reveal-ready .reveal.tampil     { opacity: 1; transform: none; }

    /* ================= UMUM ================= */
    .ab-section { padding: 5.5rem 0; }
    .ab-soft { background: var(--dr-soft); }
    .ab-eyebrow {
        display: inline-block; font-size: .78rem; font-weight: 700; letter-spacing: .12em;
        text-transform: uppercase; color: var(--dr-rebon-text); margin-bottom: .6rem;
    }
    .ab-eyebrow::before {
        content: ""; display: inline-block; width: 28px; height: 2px;
        background: var(--dr-rebon); vertical-align: middle; margin-right: .6rem;
    }
    .ab-title {
        font-weight: 800; color: var(--dr-sea);
        font-size: clamp(1.8rem, 3.6vw, 2.7rem); line-height: 1.08;
    }
    .ab-text { color: var(--dr-muted); font-size: 1.07rem; line-height: 1.8; max-width: 60ch; }

    .btn-dr {
        background: var(--dr-rebon); color: var(--dr-sea-deep);
        font-weight: 700; border: 0; border-radius: 999px; padding: .85rem 1.8rem;
        transition: background .2s, color .2s, transform .2s, box-shadow .2s;
    }
    .btn-dr:hover { background: var(--dr-rebon-dark); color: #fff; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(255,111,97,.4); }
    .btn-dr-ghost {
        color: #fff; border: 1.5px solid rgba(255,255,255,.5); border-radius: 999px;
        padding: .85rem 1.8rem; font-weight: 600; text-decoration: none;
        transition: background .2s, transform .2s;
    }
    .btn-dr-ghost:hover { background: rgba(255,255,255,.12); color: #fff; transform: translateY(-2px); }

    /* ================= HERO (sama seperti halaman Kontak) ================= */
    .ab-hero {
        position: relative; overflow: hidden;
        background: var(--dr-sea); color: #fff;
        padding: 4.5rem 0 7rem;
    }
    .ab-hero .container { position: relative; z-index: 1; }
    /* lingkaran dekoratif yang melayang pelan */
    .ab-hero::before,
    .ab-hero::after {
        content: ""; position: absolute; border-radius: 50%;
        background: var(--dr-rebon); opacity: .16; pointer-events: none;
        animation: melayang 7s ease-in-out infinite;
    }
    .ab-hero::before { width: 260px; height: 260px; right: -60px; top: -70px; }
    .ab-hero::after  { width: 150px; height: 150px; right: 22%; bottom: 10px; animation-duration: 9s; animation-delay: -3s; }

    .ab-hero-mark {
        position: absolute; right: 6%; top: 50%; width: 230px; height: 230px; margin-top: -115px;
        opacity: .9; pointer-events: none; z-index: 1;
        animation: berenang 6s ease-in-out infinite;
    }
    .ab-wave { position: absolute; left: 0; bottom: -1px; width: 100%; height: 56px; color: var(--dr-foam); display: block; z-index: 2; }

    .ab-hero .ab-eyebrow { color: var(--dr-rebon); margin-bottom: .75rem; animation: naik .8s both; }
    .ab-hero h1 {
        font-weight: 800; line-height: 1.04;
        font-size: clamp(2.2rem, 5.2vw, 3.8rem); max-width: 17ch;
        animation: naik .8s .08s cubic-bezier(.2,.7,.2,1) both;
    }
    .ab-hero p {
        max-width: 44ch; color: rgba(255,255,255,.85); font-size: 1.1rem;
        animation: naik .8s .2s cubic-bezier(.2,.7,.2,1) both;
    }
    .ab-hero-actions { animation: naik .8s .32s cubic-bezier(.2,.7,.2,1) both; }

    /* ================= CERITA ================= */
    .ab-visual { position: relative; padding: 0 0 20px 20px; }
    .ab-visual::before {
        content: ""; position: absolute; inset: 20px 20px 0 0; z-index: 0;
        background: rgba(255,111,97,.25); border-radius: 32px 6px 32px 6px; transform: rotate(-2.5deg);
    }
    .ab-photo-wrap { position: relative; z-index: 1; overflow: hidden; border-radius: 32px 6px 32px 6px; box-shadow: 0 24px 50px rgba(11,47,58,.2); }
    .ab-photo {
        display: block; width: 100%; aspect-ratio: 4 / 3.2; object-fit: cover;
        transition: transform .8s cubic-bezier(.2,.7,.2,1);
    }
    .ab-photo-wrap:hover .ab-photo { transform: scale(1.07); }
    .ab-badge {
        position: absolute; z-index: 2; left: -.5rem; bottom: 2.2rem;
        display: flex; align-items: center; gap: .8rem;
        background: #fff; border-radius: 18px; padding: .85rem 1.15rem;
        box-shadow: 0 16px 34px rgba(11,47,58,.22);
    }
    @media (min-width: 992px) { .ab-badge { left: -1.8rem; } }
    .ab-badge-icon {
        width: 44px; height: 44px; border-radius: 50%; flex: none;
        background: var(--dr-sea); color: var(--dr-rebon);
        display: inline-flex; align-items: center; justify-content: center;
    }
    .ab-badge strong { display: block; font-size: .95rem; line-height: 1.2; }
    .ab-badge small { color: var(--dr-muted); }

    .ab-pills span {
        display: inline-block; margin: 0 .4rem .5rem 0; padding: .4rem 1.05rem;
        border: 1.5px solid var(--dr-sea); border-radius: 999px;
        color: var(--dr-sea); font-weight: 600; font-size: .88rem;
    }

    /* ================= MISI ================= */
    .ab-card {
        position: relative; height: 100%; overflow: hidden;
        background: #fff; border: 1px solid var(--dr-line); border-radius: 24px; padding: 2rem 1.9rem;
        transition: background .3s, color .3s, transform .3s, border-color .3s, box-shadow .3s;
    }
    .ab-card:hover { background: var(--dr-sea); border-color: var(--dr-sea); color: #fff; transform: translateY(-6px); box-shadow: 0 20px 40px rgba(11,47,58,.2); }
    .ab-card-num {
        position: absolute; top: .6rem; right: 1.3rem; line-height: 1; pointer-events: none;
        font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: 4.6rem;
        color: transparent; -webkit-text-stroke: 1.5px var(--dr-line); transition: -webkit-text-stroke-color .3s;
    }
    .ab-card:hover .ab-card-num { -webkit-text-stroke-color: rgba(255,255,255,.25); }
    .ab-card-icon {
        width: 60px; height: 60px; border-radius: 50%; margin-bottom: 1.2rem;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--dr-shell); color: var(--dr-rebon-text); font-size: 1.4rem;
        transition: transform .35s cubic-bezier(.3,1.6,.5,1), background .3s, color .3s;
    }
    .ab-card:hover .ab-card-icon { transform: scale(1.1) rotate(-8deg); background: var(--dr-rebon); color: var(--dr-sea-deep); }
    .ab-card h5 { font-weight: 700; margin-bottom: .35rem; }
    .ab-card p { color: var(--dr-muted); margin: 0; transition: color .3s; }
    .ab-card:hover p { color: rgba(255,255,255,.82); }

    /* ================= PITA SLOGAN ================= */
    .ab-band { background: var(--dr-sea); color: #fff; overflow: hidden; padding: 1.1rem 0; }
    .ab-band-track {
        display: flex; align-items: center; width: max-content; animation: geser 38s linear infinite;
        font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: clamp(1.3rem, 2.6vw, 1.9rem); letter-spacing: -0.01em;
    }
    .ab-band-track span { white-space: nowrap; }
    .ab-band-track svg { width: 44px; height: 44px; margin: 0 1.8rem; flex: none; }

    /* ================= UNTUK SIAPA SAJA ================= */
    .ab-who {
        height: 100%; display: flex; gap: 1rem; align-items: flex-start;
        padding: 1.4rem 1.5rem; background: #fff; border: 1px solid var(--dr-line); border-radius: 20px;
        transition: transform .3s, border-color .3s, box-shadow .3s;
    }
    .ab-who:hover { transform: translateY(-4px); border-color: var(--dr-rebon); box-shadow: 0 14px 30px rgba(11,47,58,.12); }
    .ab-who-icon {
        flex: 0 0 48px; height: 48px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--dr-sea); color: var(--dr-rebon); font-size: 1.1rem;
        transition: transform .35s cubic-bezier(.3,1.6,.5,1);
    }
    .ab-who:hover .ab-who-icon { transform: scale(1.14) rotate(-8deg); }
    .ab-who h5 { font-weight: 700; margin-bottom: .2rem; font-size: 1.1rem; }
    .ab-who p { color: var(--dr-muted); margin: 0; font-size: .95rem; line-height: 1.55; }

    /* ================= ALUR ================= */
    .ab-steps { counter-reset: step; list-style: none; padding: 0; margin: 0; }
    .ab-steps li { counter-increment: step; position: relative; padding: 0 0 2.2rem 4.4rem; }
    .ab-steps li:last-child { padding-bottom: 0; }
    .ab-steps li::before {
        content: counter(step);
        position: absolute; left: 0; top: 0; width: 2.9rem; height: 2.9rem; border-radius: 50%;
        background: var(--dr-rebon); color: var(--dr-sea-deep);
        font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: 1.15rem;
        display: flex; align-items: center; justify-content: center;
    }
    .ab-steps li::after {
        content: ""; position: absolute; left: 1.43rem; top: 3.1rem; bottom: .2rem;
        width: 2px; background: var(--dr-line);
    }
    .ab-steps li:last-child::after { display: none; }
    .ab-steps h5 { font-weight: 700; margin-bottom: .2rem; }
    .ab-steps p { color: var(--dr-muted); margin: 0; }

    .reveal-ready .ab-steps li::before { transform: scale(0); transition: transform .5s cubic-bezier(.3,1.6,.5,1); transition-delay: calc(var(--d, 0s) + .15s); }
    .reveal-ready .ab-steps li::after  { transform: scaleY(0); transform-origin: top; transition: transform .7s ease; transition-delay: calc(var(--d, 0s) + .35s); }
    .reveal-ready .ab-steps li.tampil::before,
    .reveal-ready .ab-steps li.tampil::after { transform: none; }

    /* ================= FAQ ================= */
    .ab-faq { max-width: 820px; margin: 0 auto; display: grid; gap: .85rem; }
    .ab-faq details {
        background: #fff; border: 1px solid var(--dr-line); border-radius: 18px; padding: 0 1.4rem;
        transition: border-color .25s, box-shadow .25s;
    }
    .ab-faq details[open] { border-color: var(--dr-rebon); box-shadow: 0 12px 28px rgba(11,47,58,.1); }
    .ab-faq summary {
        list-style: none; cursor: pointer; padding: 1.15rem 0;
        display: flex; align-items: center; justify-content: space-between; gap: 1rem;
        font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 1.1rem; color: var(--dr-sea);
    }
    .ab-faq summary::-webkit-details-marker { display: none; }
    .ab-faq summary::after {
        content: "+"; flex: none; width: 34px; height: 34px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--dr-shell); color: var(--dr-rebon-text); font-size: 1.3rem; line-height: 1;
        transition: transform .3s, background .3s, color .3s;
    }
    .ab-faq details[open] summary::after { transform: rotate(45deg); background: var(--dr-rebon); color: var(--dr-sea-deep); }
    .ab-faq summary:focus-visible { outline: 3px solid var(--dr-rebon); outline-offset: 2px; border-radius: 8px; }
    .ab-faq details p { color: var(--dr-muted); line-height: 1.75; margin: 0; padding: 0 0 1.3rem; max-width: 62ch; }

    /* ================= CTA ================= */
    .ab-cta {
        position: relative; overflow: hidden;
        background: var(--dr-sea); color: #fff; border-radius: 28px; padding: 4rem 2rem;
    }
    .ab-cta > * { position: relative; z-index: 1; }
    .ab-cta::before,
    .ab-cta::after {
        content: ""; position: absolute; border-radius: 50%;
        background: var(--dr-rebon); opacity: .15; pointer-events: none;
        animation: melayang 8s ease-in-out infinite;
    }
    .ab-cta::before { width: 220px; height: 220px; left: -60px; top: -80px; }
    .ab-cta::after  { width: 140px; height: 140px; right: 8%; bottom: -55px; animation-duration: 10s; animation-delay: -4s; }
    .ab-cta-mark { position: absolute !important; z-index: 0 !important; right: -30px; bottom: -40px; width: 240px; height: 240px; opacity: .08; pointer-events: none; }
    .ab-cta h2 { color: #fff; max-width: 20ch; margin-left: auto; margin-right: auto; }
    .ab-cta p { color: rgba(255,255,255,.8); }
    .btn-cta-main { animation: denyut 2.4s infinite; }
    .btn-cta-main:hover { animation-play-state: paused; }

    @media (max-width: 767.98px) {
        .ab-section { padding: 3.5rem 0; }
        .ab-hero { padding: 3rem 0 5.5rem; }
        .ab-hero::before { width: 170px; height: 170px; }
        .ab-hero-mark { display: none; }
        .ab-cta { padding: 3rem 1.4rem; }
    }

    /* hormati pengguna yang mematikan animasi di perangkatnya */
    @media (prefers-reduced-motion: reduce) {
        .ab-hero::before, .ab-hero::after, .ab-hero-mark, .ab-hero .ab-eyebrow, .ab-hero h1, .ab-hero p, .ab-hero-actions,
        .ab-band-track, .ab-cta::before, .ab-cta::after, .btn-cta-main { animation: none !important; }
        .reveal-ready .reveal,
        .reveal-ready .ab-steps li::before,
        .reveal-ready .ab-steps li::after { opacity: 1 !important; transform: none !important; transition: none !important; }
        .ab-photo, .ab-card, .ab-card-icon, .ab-who, .ab-who-icon, .btn-dr, .btn-dr-ghost { transition: none !important; }
    }
</style>
@endpush

@section('content')
<div class="ab-page">

    {{-- HERO --}}
    <section class="ab-hero">
        <svg class="ab-hero-mark" aria-hidden="true"><use href="#rebon-shrimp"/></svg>
        <div class="container">
            <span class="ab-eyebrow">Tentang Dreborn</span>
            <h1>Rasa tradisional Tasikmalaya, dikenalkan dengan cara anak muda.</h1>
            <p class="mt-3 mb-4">Kami menghadirkan cemilan khas Tasikmalaya agar bisa dinikmati siapa saja, di mana saja.</p>
            <div class="ab-hero-actions d-flex flex-wrap gap-2">
                <a href="{{ url('/') }}#produk" class="btn btn-dr btn-lg">Lihat produk</a>
                <a href="#cerita" class="btn-dr-ghost btn-lg d-inline-flex align-items-center">Baca cerita kami</a>
            </div>
        </div>
        <svg class="ab-wave" viewBox="0 0 1440 56" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor" d="M0 56V28c120 20 240 26 360 18S600 6 720 10s240 36 360 36 240-8 360-26v36z"/>
        </svg>
    </section>

    {{-- CERITA --}}
    <section id="cerita" class="ab-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 order-lg-2">
                    <div class="ab-visual reveal dari-kanan">
                        <div class="ab-photo-wrap">
                            <img src="{{ asset('assets/logo/agung.jpeg') }}" alt="Rengginang cemilan khas Tasikmalaya" class="ab-photo" loading="lazy">
                        </div>
                        <div class="ab-badge">
                            <span class="ab-badge-icon"><i class="fas fa-people-group"></i></span>
                            <div><strong>Dikembangkan anak muda</strong><small>Untuk rasa khas Tasikmalaya</small></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <span class="ab-eyebrow reveal dari-kiri">Kisah kami</span>
                    <h2 class="ab-title mb-3 reveal dari-kiri" style="--d:.05s">Cerita Dreborn</h2>
                    <p class="ab-text mb-3 reveal dari-kiri" style="--d:.12s">
                        Dreborn adalah reseller cemilan khas Tasikmalaya. Kami mengumpulkan rengginang, keripik,
                        dan camilan tradisional dari pembuat lokal, lalu menghadirkannya dalam satu toko yang mudah dijangkau.
                    </p>
                    <p class="ab-text mb-4 reveal dari-kiri" style="--d:.2s">
                        Dreborn dikembangkan oleh anak muda yang ingin mengenalkan makanan tradisional Tasikmalaya
                        kepada siapa saja. Bagi kami, rasa yang sudah dikenal turun-temurun layak dinikmati lebih banyak orang,
                        dari yang tinggal dekat Mangunreja sampai yang jauh dari kampung halaman.
                    </p>
                    <div class="ab-pills reveal dari-kiri" style="--d:.28s">
                        <span>Rengginang</span><span>Keripik</span><span>Camilan tradisional</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MISI --}}
    <section class="ab-section ab-soft">
        <div class="container">
            <div class="mb-5 reveal">
                <span class="ab-eyebrow">Yang kami kerjakan</span>
                <h2 class="ab-title mb-0">Kenapa Dreborn ada</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6 reveal" style="--d:.05s">
                    <div class="ab-card">
                        <span class="ab-card-num">01</span>
                        <div class="ab-card-icon"><i class="fas fa-bullhorn"></i></div>
                        <h5>Mengenalkan</h5>
                        <p>Memperkenalkan cemilan tradisional Tasikmalaya ke lebih banyak orang, termasuk generasi muda.</p>
                    </div>
                </div>
                <div class="col-md-6 reveal" style="--d:.15s">
                    <div class="ab-card">
                        <span class="ab-card-num">02</span>
                        <div class="ab-card-icon"><i class="fas fa-seedling"></i></div>
                        <h5>Menjaga rasa asli</h5>
                        <p>Memilih produk yang rasanya masih setia pada resep tradisional, supaya warisan kuliner daerah tidak hilang.</p>
                    </div>
                </div>
                <div class="col-md-6 reveal" style="--d:.25s">
                    <div class="ab-card">
                        <span class="ab-card-num">03</span>
                        <div class="ab-card-icon"><i class="fas fa-hand-holding-heart"></i></div>
                        <h5>Mendukung pembuat lokal</h5>
                        <p>Setiap pembelian membantu pembuat cemilan lokal terus berkarya dan dikenal lebih luas.</p>
                    </div>
                </div>
                <div class="col-md-6 reveal" style="--d:.35s">
                    <div class="ab-card">
                        <span class="ab-card-num">04</span>
                        <div class="ab-card-icon"><i class="fab fa-whatsapp"></i></div>
                        <h5>Mudah dijangkau</h5>
                        <p>Pesan lewat WhatsApp, lalu cemilan dikirim ke rumah Anda tanpa perlu repot mencari.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- UNTUK SIAPA SAJA --}}
    <section class="ab-section">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-4">
                    <span class="ab-eyebrow reveal dari-kiri">Untuk semua kalangan</span>
                    <h2 class="ab-title mb-3 reveal dari-kiri" style="--d:.06s">Siapa saja boleh menikmati</h2>
                    <p class="ab-text mb-0 reveal dari-kiri" style="--d:.14s">
                        Cemilan tradisional bukan hanya untuk satu generasi. Dreborn dibuat supaya
                        siapa pun bisa mengenal dan jatuh cinta pada rasanya.
                    </p>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-sm-6 reveal" style="--d:.05s">
                            <div class="ab-who">
                                <span class="ab-who-icon"><i class="fas fa-face-smile"></i></span>
                                <div><h5>Anak muda</h5><p>Yang penasaran dan ingin mencoba jajanan tradisional dengan cara yang praktis.</p></div>
                            </div>
                        </div>
                        <div class="col-sm-6 reveal" style="--d:.15s">
                            <div class="ab-who">
                                <span class="ab-who-icon"><i class="fas fa-house"></i></span>
                                <div><h5>Keluarga</h5><p>Yang mencari camilan untuk menemani waktu santai di rumah.</p></div>
                            </div>
                        </div>
                        <div class="col-sm-6 reveal" style="--d:.25s">
                            <div class="ab-who">
                                <span class="ab-who-icon"><i class="fas fa-suitcase-rolling"></i></span>
                                <div><h5>Perantau</h5><p>Yang rindu rasa kampung halaman dan ingin merasakannya lagi.</p></div>
                            </div>
                        </div>
                        <div class="col-sm-6 reveal" style="--d:.35s">
                            <div class="ab-who">
                                <span class="ab-who-icon"><i class="fas fa-gift"></i></span>
                                <div><h5>Pencari oleh-oleh</h5><p>Yang ingin membawa atau mengirim cemilan khas Tasikmalaya untuk orang tersayang.</p></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ALUR --}}
    <section class="ab-section ab-soft">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <span class="ab-eyebrow reveal dari-kiri">Cara kerja kami</span>
                    <h2 class="ab-title mb-3 reveal dari-kiri" style="--d:.06s">Dari pembuat lokal sampai di rumah Anda</h2>
                    <p class="ab-text mb-0 reveal dari-kiri" style="--d:.14s">Tiga langkah singkat supaya cemilan khas Tasikmalaya sampai dengan baik.</p>
                </div>
                <div class="col-lg-7">
                    <ol class="ab-steps">
                        <li class="reveal" style="--d:.05s">
                            <h5>Memilih dari pembuat lokal</h5>
                            <p>Kami memilih cemilan dari pembuat lokal Tasikmalaya yang rasanya sudah dikenal.</p>
                        </li>
                        <li class="reveal" style="--d:.25s">
                            <h5>Dicek dan disiapkan</h5>
                            <p>Pesanan Anda dicek dan disiapkan dengan rapi supaya sampai dalam kondisi baik.</p>
                        </li>
                        <li class="reveal" style="--d:.45s">
                            <h5>Dikirim ke rumah Anda</h5>
                            <p>Pesanan dikirim ke alamat Anda dan dikonfirmasi lewat WhatsApp.</p>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="ab-section">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="ab-eyebrow">Pertanyaan umum</span>
                <h2 class="ab-title mb-0">Sering ditanyakan</h2>
            </div>
            <div class="ab-faq">
                <details class="reveal" style="--d:.05s">
                    <summary>Apa itu Dreborn?</summary>
                    <p>Dreborn adalah reseller cemilan khas Tasikmalaya yang dikembangkan oleh anak muda. Kami menyediakan rengginang, keripik, dan camilan tradisional dari pembuat lokal.</p>
                </details>
                <details class="reveal" style="--d:.12s">
                    <summary>Apakah Dreborn yang membuat produknya?</summary>
                    <p>Tidak. Dreborn adalah reseller. Produk berasal dari pembuat cemilan lokal, dan tugas kami memilih, menyiapkan, serta mengirimkannya kepada Anda.</p>
                </details>
                <details class="reveal" style="--d:.19s">
                    <summary>Bagaimana cara memesan?</summary>
                    <p>Pilih produk di halaman beranda, klik tombol pesan, lalu WhatsApp akan terbuka dengan format pesan yang sudah siap. Isi data pesanan dan kirim.</p>
                </details>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="pb-5">
        <div class="container">
            <div class="ab-cta text-center reveal zoom">
                <svg class="ab-cta-mark" aria-hidden="true"><use href="#rebon-shrimp"/></svg>
                <h2 class="ab-title mb-2">Kenalan dengan rasa Tasikmalaya.</h2>
                <p class="mb-4">Setiap pembelian membantu pembuat lokal tetap berkarya dan memperkenalkan cemilan tradisional ke lebih banyak orang.</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ url('/') }}#produk" class="btn btn-dr btn-lg btn-cta-main">Belanja sekarang</a>
                    <a href="{{ url('/') }}#kontak" class="btn-dr-ghost btn-lg d-inline-flex align-items-center">Hubungi kami</a>
                </div>
            </div>
        </div>
    </section>
        {{-- PITA SLOGAN --}}
    <div class="ab-band" aria-hidden="true">
        <div class="ab-band-track">
            @for($i = 0; $i < 6; $i++)
                <span>Rasa tradisional, cara anak muda.</span>
                <svg viewBox="0 0 64 64"><use href="#rebon-shrimp"/></svg>
            @endfor
        </div>
    </div>


</div>
@endsection

@push('scripts')
<script>
    (function () {
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce || !('IntersectionObserver' in window)) return;

        document.documentElement.classList.add('reveal-ready');

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) {
                    en.target.classList.add('tampil');
                    io.unobserve(en.target);
                }
            });
        }, { threshold: 0.15 });

        document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
    })();
</script>
@endpush
