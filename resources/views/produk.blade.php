@extends('template')

@section('title', 'Kontak - Dreborn')

@php
    // ====== ISI DATA ASLI DI SINI ======
    $wa       = '6285185691357';           // format internasional tanpa + atau 0 di depan
    $waTampil = '0851-8569-1357';
    $email    = '';                        // isi kalau ada, mis. 'halo@dreborn.id' (kosong = tidak ditampilkan)
    $jam      = 'Setiap hari, 08.00 - 17.00 WIB';

    // Alamat
    $plusCode      = 'J473+MCG';
    $alamatBaris1  = 'Unnamed Road, Margajaya';
    $alamatBaris2  = 'Kec. Mangunreja, Kabupaten Tasikmalaya';
    $alamatBaris3  = 'Jawa Barat 46462';
    $alamatLengkap = "{$plusCode}, {$alamatBaris1}, {$alamatBaris2}, {$alamatBaris3}";

    $mapsQuery = $plusCode . ' Margajaya, Mangunreja, Tasikmalaya';
    $mapsUrl   = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($mapsQuery);
    $mapsEmbed = 'https://www.google.com/maps?q=' . rawurlencode($mapsQuery) . '&output=embed';
@endphp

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
        50%      { transform: translate3d(0, -22px, 0) scale(1.05); }
    }
    @keyframes denyut {
        0%   { box-shadow: 0 0 0 0 rgba(255,111,97,.55); }
        70%  { box-shadow: 0 0 0 14px rgba(255,111,97,0); }
        100% { box-shadow: 0 0 0 0 rgba(255,111,97,0); }
    }
    @keyframes goyang {
        0%, 100% { transform: rotate(0); }
        25%      { transform: rotate(-14deg); }
        75%      { transform: rotate(14deg); }
    }
    @keyframes getar {
        10%, 90% { transform: translateX(-2px); }
        20%, 80% { transform: translateX(4px); }
        30%, 50%, 70% { transform: translateX(-6px); }
        40%, 60% { transform: translateX(6px); }
    }
    @keyframes berenang {
        0%, 100% { transform: translateX(0) rotate(-4deg); }
        50%      { transform: translateX(14px) rotate(5deg); }
    }

    .k-page { font-family: 'Figtree', system-ui, sans-serif; color: var(--dr-ink); overflow-x: clip; }
    .k-page h1, .k-page h2, .k-page h3, .k-page h6 {
        font-family: 'Bricolage Grotesque', 'Figtree', sans-serif;
        letter-spacing: -0.02em;
    }

    /* ================= HERO ================= */
    .kontak-hero {
        position: relative; overflow: hidden;
        background: var(--dr-sea); color: #fff;
        padding: 4.5rem 0 7rem;
    }
    .kontak-hero .container { position: relative; z-index: 1; }
    .kontak-hero::before,
    .kontak-hero::after {
        content: ""; position: absolute; border-radius: 50%;
        background: var(--dr-rebon); opacity: .16; pointer-events: none;
        animation: melayang 7s ease-in-out infinite;
    }
    .kontak-hero::before { width: 260px; height: 260px; right: -60px; top: -70px; }
    .kontak-hero::after  { width: 150px; height: 150px; right: 22%; bottom: 10px; animation-duration: 9s; animation-delay: -3s; }

    .kontak-hero-mark {
        position: absolute; right: 6%; top: 50%; width: 230px; height: 230px; margin-top: -115px;
        opacity: .9; pointer-events: none; z-index: 1;
        animation: berenang 6s ease-in-out infinite;
    }
    .kontak-wave { position: absolute; left: 0; bottom: -1px; width: 100%; height: 56px; color: var(--dr-foam); display: block; z-index: 2; }

    .k-eyebrow {
        display: inline-block; font-size: .78rem; font-weight: 700; letter-spacing: .12em;
        text-transform: uppercase; color: var(--dr-rebon); margin-bottom: .75rem;
        animation: naik .8s both;
    }
    .k-eyebrow::before {
        content: ""; display: inline-block; width: 28px; height: 2px;
        background: var(--dr-rebon); vertical-align: middle; margin-right: .6rem;
    }
    .kontak-hero h1 {
        font-weight: 800; line-height: 1.04;
        font-size: clamp(2.2rem, 5.2vw, 3.8rem); max-width: 14ch;
        animation: naik .8s .08s cubic-bezier(.2,.7,.2,1) both;
    }
    .kontak-hero p {
        max-width: 44ch; color: rgba(255,255,255,.85); font-size: 1.1rem;
        animation: naik .8s .2s cubic-bezier(.2,.7,.2,1) both;
    }
    .kontak-quick { animation: naik .8s .32s cubic-bezier(.2,.7,.2,1) both; }

    .btn-dr {
        background: var(--dr-rebon); color: var(--dr-sea-deep);
        font-weight: 700; border: 0; border-radius: 999px; padding: .8rem 1.7rem;
        transition: background .2s, color .2s, transform .2s, box-shadow .2s;
    }
    .btn-dr:hover { background: var(--dr-rebon-dark); color: #fff; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(255,111,97,.4); }
    .btn-dr-ghost {
        color: #fff; border: 1.5px solid rgba(255,255,255,.5); border-radius: 999px;
        padding: .8rem 1.7rem; font-weight: 600; text-decoration: none;
        transition: background .2s, transform .2s;
    }
    .btn-dr-ghost:hover { background: rgba(255,255,255,.12); color: #fff; transform: translateY(-2px); }

    .kontak-wrap { margin-top: -3.5rem; position: relative; z-index: 3; }

    /* ================= SCROLL REVEAL ================= */
    .reveal-ready .reveal {
        opacity: 0; transform: translateY(28px);
        transition: opacity .7s ease, transform .7s cubic-bezier(.2,.7,.2,1);
        transition-delay: var(--d, 0s);
    }
    .reveal-ready .reveal.dari-kiri  { transform: translateX(-32px); }
    .reveal-ready .reveal.dari-kanan { transform: translateX(32px); }
    .reveal-ready .reveal.tampil     { opacity: 1; transform: none; }

    /* ================= KARTU INFO ================= */
    .k-stack { display: grid; gap: 1rem; height: 100%; align-content: start; }
    .k-card {
        display: flex; align-items: center; gap: 1rem;
        background: #fff; border: 1px solid var(--dr-line); border-radius: 20px;
        padding: 1.15rem 1.3rem; text-decoration: none; color: inherit;
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    }
    .k-card:hover { transform: translateY(-4px); border-color: var(--dr-rebon); box-shadow: 0 14px 30px rgba(11,47,58,.12); color: inherit; }
    .k-icon {
        flex: 0 0 50px; height: 50px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--dr-shell); color: var(--dr-rebon-text); font-size: 1.15rem;
        transition: transform .3s cubic-bezier(.3,1.6,.5,1), background .3s, color .3s;
    }
    .k-card:hover .k-icon { transform: scale(1.12) rotate(-8deg); background: var(--dr-rebon); color: var(--dr-sea-deep); }
    .k-card h6 { margin: 0 0 .1rem; font-weight: 700; font-size: 1.02rem; }
    .k-card span.k-val { color: var(--dr-muted); word-break: break-word; }
    .k-arrow { margin-left: auto; color: var(--dr-muted); transition: transform .25s, color .25s; }
    .k-card:hover .k-arrow { transform: translateX(4px); color: var(--dr-rebon-text); }

    /* kartu WhatsApp (utama) */
    .k-card.k-main { background: var(--dr-sea); border-color: var(--dr-sea); color: #fff; }
    .k-card.k-main:hover { border-color: var(--dr-rebon); color: #fff; }
    .k-card.k-main .k-icon { background: var(--dr-rebon); color: var(--dr-sea-deep); }
    .k-card.k-main span.k-val { color: rgba(255,255,255,.8); }
    .k-card.k-main .k-arrow { color: var(--dr-rebon); }
    .k-main-label { font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--dr-rebon); }

    /* ================= FORM ================= */
    .kontak-form {
        background: #fff; border: 1px solid var(--dr-line); border-radius: 24px; padding: 2.2rem;
        box-shadow: 0 18px 44px rgba(11,47,58,.1);
    }
    .kontak-form h2 { font-weight: 700; font-size: 1.7rem; color: var(--dr-sea); }
    .kontak-form .form-control, .kontak-form .form-select {
        border-radius: 12px; padding: .75rem 1rem; border: 1.5px solid var(--dr-line); background-color: var(--dr-foam);
        transition: border-color .2s, box-shadow .2s, background-color .2s;
    }
    .kontak-form .form-control:focus, .kontak-form .form-select:focus {
        background-color: #fff; border-color: var(--dr-sea); box-shadow: 0 0 0 4px rgba(255,111,97,.28);
    }
    .kontak-form .getar { animation: getar .5s both; border-color: #dc3545; }

    .btn-kirim {
        background: var(--dr-rebon); color: var(--dr-sea-deep);
        font-weight: 700; border: 0; border-radius: 999px; padding: .85rem 1.8rem;
        transition: background .2s, color .2s, transform .2s;
        animation: denyut 2.4s infinite;
    }
    .btn-kirim:hover { background: var(--dr-rebon-dark); color: #fff; transform: translateY(-2px); animation-play-state: paused; }
    .btn-kirim:active { transform: translateY(0) scale(.97); }
    .btn-kirim:hover .fa-whatsapp { display: inline-block; animation: goyang .5s; }

    .btn-wa-langsung {
        border: 1.5px solid var(--dr-sea); color: var(--dr-sea);
        border-radius: 999px; font-weight: 600; padding: .65rem 1.4rem;
        transition: background .25s, color .25s, transform .2s;
    }
    .btn-wa-langsung:hover { background: var(--dr-sea); color: #fff; transform: translateY(-2px); }

    /* ================= LOKASI ================= */
    .lokasi { padding: 5rem 0 5.5rem; }
    .lokasi-title { font-weight: 800; font-size: clamp(1.9rem, 3.8vw, 2.7rem); color: var(--dr-sea); }
    .lokasi-title-eyebrow { color: var(--dr-rebon-text); display: inline-block; font-size: .78rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; margin-bottom: .5rem; }
    .lokasi-title-eyebrow::before { content: ""; display: inline-block; width: 28px; height: 2px; background: var(--dr-rebon); vertical-align: middle; margin-right: .6rem; }

    .lokasi-card {
        position: relative; overflow: hidden; height: 100%;
        background: var(--dr-sea); color: #fff; border-radius: 28px; padding: 2.4rem 2.2rem;
        display: flex; flex-direction: column;
    }
    .lokasi-card-mark { position: absolute; right: -50px; bottom: -50px; width: 260px; height: 260px; opacity: .07; pointer-events: none; }
    .lokasi-card > * { position: relative; z-index: 1; }
    .lokasi-card > .lokasi-card-mark { position: absolute; z-index: 0; }

    .lokasi-pin {
        width: 62px; height: 62px; border-radius: 50%; margin-bottom: 1.4rem;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--dr-rebon); color: var(--dr-sea-deep); font-size: 1.5rem;
        animation: denyut 2.6s infinite;
    }
    .lokasi-code {
        align-self: flex-start; display: inline-flex; align-items: center; gap: .5rem;
        font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; letter-spacing: .06em; font-size: 1.15rem;
        padding: .35rem 1rem; border-radius: 999px;
        background: rgba(255,255,255,.1); border: 1.5px dashed rgba(255,255,255,.4);
        margin-bottom: 1rem;
    }
    .lokasi-code small { font-family: 'Figtree', sans-serif; font-weight: 600; letter-spacing: .08em; font-size: .68rem; text-transform: uppercase; color: var(--dr-rebon); }
    .lokasi-alamat { font-size: 1.35rem; line-height: 1.45; font-weight: 600; margin: 0 0 .35rem; font-family: 'Bricolage Grotesque', sans-serif; }
    .lokasi-sub { color: rgba(255,255,255,.75); margin-bottom: 1.8rem; }
    .lokasi-actions { margin-top: auto; display: flex; flex-wrap: wrap; gap: .75rem; }
    .btn-copy {
        color: #fff; background: transparent; border: 1.5px solid rgba(255,255,255,.5);
        border-radius: 999px; padding: .8rem 1.5rem; font-weight: 600;
        transition: background .2s, transform .2s, border-color .2s;
    }
    .btn-copy:hover { background: rgba(255,255,255,.12); transform: translateY(-2px); }
    .btn-copy.is-done { background: #fff; color: var(--dr-sea); border-color: #fff; }

    .peta { position: relative; height: 100%; min-height: 420px; padding: 0 0 18px 18px; }
    .peta::before {
        content: ""; position: absolute; inset: 18px 18px 0 0; z-index: 0;
        background: rgba(255,111,97,.22); border-radius: 28px;
    }
    .peta-frame {
        position: relative; z-index: 1; height: 100%; min-height: 402px;
        border-radius: 28px; overflow: hidden; background: var(--dr-soft);
        box-shadow: 0 24px 50px rgba(11,47,58,.2); border: 6px solid #fff;
    }
    .peta-frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; display: block; }

    @media (max-width: 767.98px) {
        .kontak-hero { padding: 3rem 0 5.5rem; }
        .kontak-hero-mark { display: none; }
        .kontak-form { padding: 1.4rem; }
        .lokasi { padding: 3.5rem 0 4rem; }
        .lokasi-card { padding: 1.8rem 1.4rem; }
        .peta, .peta-frame { min-height: 320px; }
    }

    /* hormati pengguna yang mematikan animasi di perangkatnya */
    @media (prefers-reduced-motion: reduce) {
        .kontak-hero::before, .kontak-hero::after, .kontak-hero-mark,
        .k-eyebrow, .kontak-hero h1, .kontak-hero p, .kontak-quick,
        .btn-kirim, .lokasi-pin, .kontak-form .getar { animation: none !important; }
        .reveal-ready .reveal { opacity: 1 !important; transform: none !important; transition: none !important; }
        .k-card, .k-icon, .btn-kirim, .btn-wa-langsung, .btn-dr, .btn-dr-ghost, .btn-copy { transition: none !important; }
    }
</style>
@endpush

@section('content')
<div class="k-page">

    {{-- HERO --}}
    <section class="kontak-hero">
        <svg class="kontak-hero-mark" aria-hidden="true"><use href="#rebon-shrimp"/></svg>
        <div class="container">
            <span class="k-eyebrow">Hubungi kami</span>
            <h1>Ada yang ingin ditanyakan?</h1>
            <p class="mt-3 mb-4">Tanya produk, cara pesan, atau pengiriman. Kami balas lewat WhatsApp.</p>
            <div class="kontak-quick d-flex flex-wrap gap-2">
                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="btn btn-dr d-inline-flex align-items-center gap-2">
                    <i class="fab fa-whatsapp"></i> Chat sekarang
                </a>
                <a href="#lokasi" class="btn-dr-ghost d-inline-flex align-items-center gap-2">
                    <i class="fas fa-location-dot"></i> Lihat lokasi
                </a>
            </div>
        </div>
        <svg class="kontak-wave" viewBox="0 0 1440 56" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor" d="M0 56V28c120 20 240 26 360 18S600 6 720 10s240 36 360 36 240-8 360-26v36z"/>
        </svg>
    </section>

    {{-- INFO + FORM --}}
    <section class="kontak-wrap">
        <div class="container">
            <div class="row g-4">

                {{-- INFO KONTAK --}}
                <div class="col-lg-5">
                    <div class="k-stack">
                        <a class="k-card k-main reveal dari-kiri" style="--d:.05s"
                           href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">
                            <span class="k-icon"><i class="fab fa-whatsapp"></i></span>
                            <div>
                                <span class="k-main-label">Cara termudah</span>
                                <h6>WhatsApp</h6>
                                <span class="k-val">{{ $waTampil }}</span>
                            </div>
                            <i class="fas fa-arrow-right k-arrow" aria-hidden="true"></i>
                        </a>

                        @if(trim($email) !== '')
                        <a class="k-card reveal dari-kiri" style="--d:.15s" href="mailto:{{ $email }}">
                            <span class="k-icon"><i class="fas fa-envelope"></i></span>
                            <div>
                                <h6>Email</h6>
                                <span class="k-val">{{ $email }}</span>
                            </div>
                            <i class="fas fa-arrow-right k-arrow" aria-hidden="true"></i>
                        </a>
                        @endif

                        <a class="k-card reveal dari-kiri" style="--d:.25s" href="#lokasi">
                            <span class="k-icon"><i class="fas fa-location-dot"></i></span>
                            <div>
                                <h6>Alamat</h6>
                                <span class="k-val">Margajaya, Kec. Mangunreja, Kab. Tasikmalaya</span>
                            </div>
                            <i class="fas fa-arrow-right k-arrow" aria-hidden="true"></i>
                        </a>

                        <div class="k-card reveal dari-kiri" style="--d:.35s">
                            <span class="k-icon"><i class="fas fa-clock"></i></span>
                            <div>
                                <h6>Jam layanan</h6>
                                <span class="k-val">{{ $jam }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FORM --}}
                <div class="col-lg-7">
                    <div class="kontak-form reveal dari-kanan" style="--d:.2s">
                        <h2 class="mb-1">Kirim pesan</h2>
                        <p class="text-muted mb-4">Pesan Anda akan terbuka di WhatsApp, tinggal tekan kirim.</p>

                        <form id="formKontak" class="needs-validation" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama" class="form-label fw-semibold">Nama</label>
                                    <input type="text" class="form-control" id="nama" autocomplete="name" required>
                                    <div class="invalid-feedback">Isi nama Anda.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="topik" class="form-label fw-semibold">Keperluan</label>
                                    <select class="form-select" id="topik" required>
                                        <option value="" selected disabled>Pilih keperluan</option>
                                        <option>Tanya produk</option>
                                        <option>Pesan produk</option>
                                        <option>Pengiriman</option>
                                        <option>Lainnya</option>
                                    </select>
                                    <div class="invalid-feedback">Pilih salah satu keperluan.</div>
                                </div>
                                <div class="col-12">
                                    <label for="pesan" class="form-label fw-semibold">Pesan</label>
                                    <textarea class="form-control" id="pesan" rows="5" required></textarea>
                                    <div class="invalid-feedback">Tulis pesan Anda.</div>
                                </div>
                                <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
                                    <button type="submit" class="btn btn-kirim">
                                        <i class="fab fa-whatsapp me-1"></i> Kirim lewat WhatsApp
                                    </button>
                                    <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="btn btn-wa-langsung">Chat langsung</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- LOKASI --}}
    <section id="lokasi" class="lokasi">
        <div class="container">
            <div class="mb-5 reveal">
                <span class="lokasi-title-eyebrow">Temukan kami</span>
                <h2 class="lokasi-title mb-0">Lokasi Dreborn</h2>
            </div>

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5 reveal dari-kiri">
                    <div class="lokasi-card">
                        <svg class="lokasi-card-mark" aria-hidden="true"><use href="#rebon-shrimp"/></svg>

                        <span class="lokasi-pin"><i class="fas fa-location-dot"></i></span>

                        <span class="lokasi-code"><small>Plus Code</small> {{ $plusCode }}</span>

                        <p class="lokasi-alamat">{{ $alamatBaris1 }}</p>
                        <p class="lokasi-sub">
                            {{ $alamatBaris2 }}<br>
                            {{ $alamatBaris3 }}
                        </p>

                        <div class="lokasi-actions">
                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="btn btn-dr d-inline-flex align-items-center gap-2">
                                <i class="fas fa-diamond-turn-right"></i> Buka di Google Maps
                            </a>
                            <button type="button" class="btn-copy d-inline-flex align-items-center gap-2" id="btnSalin">
                                <i class="far fa-copy"></i> <span>Salin alamat</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 reveal dari-kanan" style="--d:.15s">
                    <div class="peta">
                        <div class="peta-frame">
                            <iframe src="{{ $mapsEmbed }}"
                                    title="Peta lokasi Dreborn"
                                    loading="lazy"
                                    allowfullscreen
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    (function () {
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // ---------- Scroll reveal ----------
        var items = document.querySelectorAll('.reveal');
        if (!reduce && 'IntersectionObserver' in window) {
            document.documentElement.classList.add('reveal-ready');
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) {
                        en.target.classList.add('tampil');
                        io.unobserve(en.target);
                    }
                });
            }, { threshold: 0.15 });
            items.forEach(function (el) { io.observe(el); });
        }

        // ---------- Form ----------
        var form = document.getElementById('formKontak');
        var nomor = '{{ $wa }}';

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                form.querySelectorAll(':invalid').forEach(function (el) {
                    el.classList.remove('getar');
                    void el.offsetWidth; // restart animasi
                    el.classList.add('getar');
                    el.addEventListener('animationend', function () { el.classList.remove('getar'); }, { once: true });
                });
                return;
            }
            var teks =
                'Halo Dreborn, saya ' + document.getElementById('nama').value.trim() + '.\n' +
                'Keperluan: ' + document.getElementById('topik').value + '\n\n' +
                document.getElementById('pesan').value.trim();

            window.open('https://wa.me/' + nomor + '?text=' + encodeURIComponent(teks), '_blank', 'noopener');
        });

        // ---------- Salin alamat ----------
        var btnSalin = document.getElementById('btnSalin');
        var alamat = @json($alamatLengkap);

        function tandaiSelesai() {
            var label = btnSalin.querySelector('span');
            var ikon = btnSalin.querySelector('i');
            btnSalin.classList.add('is-done');
            label.textContent = 'Tersalin';
            ikon.className = 'fas fa-check';
            setTimeout(function () {
                btnSalin.classList.remove('is-done');
                label.textContent = 'Salin alamat';
                ikon.className = 'far fa-copy';
            }, 2000);
        }

        btnSalin.addEventListener('click', function () {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(alamat).then(tandaiSelesai);
            } else {
                var ta = document.createElement('textarea');
                ta.value = alamat; ta.style.position = 'fixed'; ta.style.opacity = '0';
                document.body.appendChild(ta); ta.select();
                try { document.execCommand('copy'); tandaiSelesai(); } catch (err) {}
                document.body.removeChild(ta);
            }
        });
    })();
</script>
@endpush
