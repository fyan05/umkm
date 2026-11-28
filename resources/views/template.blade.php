<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Dreborn')</title>

    <link rel="stylesheet" href="{{ asset('bootstarp/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fontawesome-free-6.7.2-web/css/all.min.css') }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link rel="stylesheet" href="{{ asset('style.css') }}">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap');

        :root {
            --dr-sea: #0b2f3a;        /* biru laut tua */
            --dr-sea-soft: #14485a;
            --dr-rebon: #ff6f61;      /* merah muda-koral udang rebon */
            --dr-rebon-dark: #e5503f;
            --dr-shell: #ffe4de;      /* kulit udang pucat */
            --dr-foam: #f3fbfa;       /* buih laut */
            --dr-ink: #10222a;
            --dr-line: #d4e6e4;
        }

        html { scroll-behavior: smooth; scroll-padding-top: 80px; }
        body {
            font-family: 'Figtree', 'Segoe UI', sans-serif;
            color: var(--dr-ink);
            background: var(--dr-foam);
        }

        /* ===== Navbar: transparan di atas, putih saat di-scroll ===== */
        .dr-header {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1030;
            padding: 1rem 0;
            background: transparent;
            border-bottom: 1px solid transparent;
            transition: padding .3s ease, background .3s ease, box-shadow .3s ease, border-color .3s ease;
        }
        /* bayangan tipis di atas supaya teks putih tetap terbaca di foto terang */
        .dr-header::before {
            content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none;
            background: linear-gradient(to bottom, rgba(6, 24, 30, .55), rgba(6, 24, 30, 0));
            transition: opacity .3s ease;
        }
        .dr-header.is-scrolled,
        .dr-header.is-solid {
            background: rgba(255, 255, 255, .96);
            -webkit-backdrop-filter: blur(12px);
            backdrop-filter: blur(12px);
            border-bottom-color: var(--dr-line);
            box-shadow: 0 6px 24px rgba(11, 47, 58, .08);
        }
        .dr-header.is-scrolled { padding: .4rem 0; }
        .dr-header.is-scrolled .dr-logo { width: 48px; height: 48px; box-shadow: none; }
        .dr-header.is-scrolled .dr-logo svg { width: 38px; height: 38px; }
        .dr-logo { transition: transform .35s cubic-bezier(.3, 1.6, .5, 1), width .3s ease, height .3s ease; }
        .dr-header.is-scrolled::before,
        .dr-header.is-solid::before { opacity: 0; }

        .dr-progress {
            position: absolute; left: 0; bottom: -1px; height: 3px; width: 100%;
            background: var(--dr-rebon); transform: scaleX(0); transform-origin: left;
            pointer-events: none;
        }

        .dr-main-offset { padding-top: 92px; }

        .dr-nav { padding: 0; }

        /* Brand + logo udang */
        .dr-brand {
            display: flex; align-items: center; gap: .65rem;
            text-decoration: none; color: #fff;
            font-family: 'Bricolage Grotesque', sans-serif;
            font-weight: 800; font-size: 1.7rem; letter-spacing: -0.03em;
            transition: color .3s ease;
        }
        .dr-brand:hover { color: #fff; }
        .dr-logo {
            display: grid; place-items: center;
            width: 58px; height: 58px; flex: none;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, .28);
            background: var(--dr-shell);
            border-radius: 50%;
            transition: transform .35s cubic-bezier(.3, 1.6, .5, 1);
        }
        .dr-logo svg, .dr-logo img { width: 46px; height: 46px; object-fit: contain; }
        .dr-brand:hover .dr-logo { transform: rotate(-12deg) scale(1.06); }
        .dr-header.is-scrolled .dr-brand,
        .dr-header.is-solid .dr-brand { color: var(--dr-sea); }

        @keyframes dr-swim-in {
            0%   { opacity: 0; transform: translateX(-18px) rotate(-25deg); }
            70%  { opacity: 1; transform: translateX(3px) rotate(6deg); }
            100% { opacity: 1; transform: none; }
        }
        .dr-logo svg { animation: dr-swim-in .8s .15s cubic-bezier(.3, 1, .4, 1) both; }

        /* Link: teks polos, garis bawah koral untuk menu aktif/hover */
        .dr-nav .nav-link {
            position: relative;
            color: rgba(255, 255, 255, .92);
            font-weight: 600;
            padding: .5rem 1.05rem;
            font-size: 1.02rem;
            text-shadow: 0 1px 10px rgba(0, 0, 0, .35);
            transition: color .2s ease;
        }
        .dr-nav .nav-link::after {
            content: ""; position: absolute; left: 1rem; right: 1rem; bottom: .15rem;
            height: 2px; background: var(--dr-rebon);
            transform: scaleX(0); transform-origin: left;
            transition: transform .25s ease;
        }
        .dr-nav .nav-link:hover,
        .dr-nav .nav-link.active { color: #fff; }
        .dr-nav .nav-link:hover::after,
        .dr-nav .nav-link.active::after { transform: scaleX(1); }

        .dr-header.is-scrolled .dr-nav .nav-link,
        .dr-header.is-solid .dr-nav .nav-link { color: var(--dr-ink); text-shadow: none; }
        .dr-header.is-scrolled .dr-nav .nav-link:hover,
        .dr-header.is-scrolled .dr-nav .nav-link.active,
        .dr-header.is-solid .dr-nav .nav-link:hover,
        .dr-header.is-solid .dr-nav .nav-link.active { color: var(--dr-rebon-dark); }

        .dr-nav-cta {
            background: var(--dr-rebon); color: #fff;
            border-radius: 999px; font-weight: 700;
            padding: .6rem 1.4rem; border: 0; text-decoration: none;
            box-shadow: 0 6px 18px rgba(255, 111, 97, .35);
            transition: background .2s ease;
        }
        .dr-nav-cta:hover { background: var(--dr-rebon-dark); color: #fff; }

        .dr-toggler { border: 0; padding: .45rem .6rem; border-radius: 12px; }
        .dr-toggler .navbar-toggler-icon { filter: invert(1); }
        .dr-header.is-scrolled .dr-toggler .navbar-toggler-icon,
        .dr-header.is-solid .dr-toggler .navbar-toggler-icon { filter: none; }
        .dr-toggler:focus { box-shadow: 0 0 0 3px rgba(255, 111, 97, .45); }
        .dr-nav a:focus-visible { outline: 3px solid var(--dr-rebon); outline-offset: 2px; }

        @media (max-width: 991.98px) {
            .dr-nav .navbar-collapse {
                margin-top: .75rem; padding: .75rem 1rem 1rem;
                background: var(--dr-sea); border-radius: 18px;
            }
            .dr-header.is-scrolled .dr-nav .navbar-collapse,
            .dr-header.is-solid .dr-nav .navbar-collapse {
                background: transparent; border-radius: 0; padding-inline: 0;
                border-top: 1px solid var(--dr-line);
            }
            .dr-nav .nav-link { padding-inline: 0; }
            .dr-nav .nav-link::after { left: 0; right: auto; width: 32px; }
            .dr-nav-cta { display: block !important; text-align: center; margin-top: .5rem; }
        }

        /* ===== Footer ===== */
        .dr-footer {
            position: relative;
            background: var(--dr-sea);
            color: rgba(255, 255, 255, .78);
            padding: 5rem 0 1.5rem;
            margin-top: 3rem;
            overflow: hidden;
        }
        .dr-wave {
            position: absolute; top: -1px; left: 0; width: 100%; height: 44px;
            display: block; color: var(--dr-foam);
        }
        .dr-footer-mark {
            position: absolute; right: -40px; bottom: -50px;
            width: 280px; height: 280px; opacity: .07; pointer-events: none;
        }
        .dr-footer h6 { color: #fff; font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; }
        .dr-footer .dr-footer-brand { display: flex; align-items: center; gap: .6rem; margin-bottom: .75rem; }
        .dr-footer .dr-footer-brand .dr-logo { width: 42px; height: 42px; }
        .dr-footer .dr-footer-brand .dr-logo svg { width: 30px; height: 30px; }
        .dr-footer a { color: rgba(255, 255, 255, .78); text-decoration: none; transition: color .2s ease; }
        .dr-footer a:hover { color: var(--dr-rebon); }
        .dr-footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, .14);
            margin-top: 2.5rem; padding-top: 1.25rem; font-size: .9rem;
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .dr-header, .dr-header::before, .dr-brand, .dr-logo, .dr-nav .nav-link, .dr-nav .nav-link::after { transition: none; }
            .dr-brand:hover .dr-logo { transform: none; }
            .dr-logo svg { animation: none; }
        }
    </style>

    {{-- Logo udang rebon (SVG), dipakai di navbar & footer --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <symbol id="rebon-shrimp" viewBox="0 0 64 64"><path d="M19.2 18.1 C 14.2 6.1, 28.2 -1.9, 46.2 4.1" fill="none" stroke="#d9453a" stroke-width="1.2" stroke-linecap="round"/><path d="M17.2 20.1 C 4.2 12.1, 8.2 0.1, 20.2 -3.9" fill="none" stroke="#d9453a" stroke-width="1.2" stroke-linecap="round"/><ellipse cx="29.3" cy="55.6" rx="4.5" ry="3.3" transform="rotate(507.0 29.3 55.6)" fill="#ff9a8d" stroke="#d9453a" stroke-width="1"/><ellipse cx="28.9" cy="51.0" rx="4.5" ry="3.3" transform="rotate(563.0 28.9 51.0)" fill="#ff9a8d" stroke="#d9453a" stroke-width="1"/><ellipse cx="27.5" cy="53.5" rx="5.5" ry="3.3" transform="rotate(535.0 27.5 53.5)" fill="#ff9a8d" stroke="#d9453a" stroke-width="1"/><path d="M33.1 49.0 L32.9 46.4" stroke="#d9453a" stroke-width="1.3" stroke-linecap="round"/><ellipse cx="33.5" cy="52.9" rx="6.2" ry="4.0" transform="rotate(535.0 33.5 52.9)" fill="#ff9a8d" stroke="#d9453a" stroke-width="1"/><path d="M37.6 47.2 L36.4 44.8" stroke="#d9453a" stroke-width="1.3" stroke-linecap="round"/><ellipse cx="39.6" cy="51.2" rx="6.2" ry="4.4" transform="rotate(513.3 39.6 51.2)" fill="#ff7a6b" stroke="#d9453a" stroke-width="1"/><path d="M41.0 44.1 L38.9 42.1" stroke="#d9453a" stroke-width="1.3" stroke-linecap="round"/><ellipse cx="44.7" cy="47.3" rx="6.2" ry="4.9" transform="rotate(491.7 44.7 47.3)" fill="#ff9a8d" stroke="#d9453a" stroke-width="1"/><path d="M43.0 40.0 L40.1 38.9" stroke="#d9453a" stroke-width="1.3" stroke-linecap="round"/><ellipse cx="48.0" cy="41.8" rx="6.2" ry="5.3" transform="rotate(470.0 48.0 41.8)" fill="#ff7a6b" stroke="#d9453a" stroke-width="1"/><path d="M43.2 35.7 L40.0 35.8" stroke="#d9453a" stroke-width="1.3" stroke-linecap="round"/><ellipse cx="49.0" cy="35.5" rx="6.2" ry="5.8" transform="rotate(448.3 49.0 35.5)" fill="#ff9a8d" stroke="#d9453a" stroke-width="1"/><path d="M41.9 31.7 L38.7 33.1" stroke="#d9453a" stroke-width="1.3" stroke-linecap="round"/><ellipse cx="47.6" cy="29.3" rx="6.2" ry="6.2" transform="rotate(426.7 47.6 29.3)" fill="#ff7a6b" stroke="#d9453a" stroke-width="1"/><path d="M39.3 28.7 L36.7 31.3" stroke="#d9453a" stroke-width="1.3" stroke-linecap="round"/><ellipse cx="44.0" cy="24.0" rx="6.2" ry="6.7" transform="rotate(405.0 44.0 24.0)" fill="#ff9a8d" stroke="#d9453a" stroke-width="1"/><path d="M35.9 26.9 L34.4 30.4" stroke="#d9453a" stroke-width="1.3" stroke-linecap="round"/><ellipse cx="38.7" cy="20.4" rx="6.2" ry="7.1" transform="rotate(383.3 38.7 20.4)" fill="#ff7a6b" stroke="#d9453a" stroke-width="1"/><path d="M32.3 26.6 L32.2 30.6" stroke="#d9453a" stroke-width="1.3" stroke-linecap="round"/><ellipse cx="32.5" cy="19.0" rx="6.2" ry="7.6" transform="rotate(361.7 32.5 19.0)" fill="#ff9a8d" stroke="#d9453a" stroke-width="1"/><path d="M28.9 27.5 L30.4 31.5" stroke="#d9453a" stroke-width="1.3" stroke-linecap="round"/><ellipse cx="26.2" cy="20.0" rx="6.2" ry="8.0" transform="rotate(340.0 26.2 20.0)" fill="#ff7a6b" stroke="#d9453a" stroke-width="1"/><ellipse cx="21.7" cy="22.7" rx="10" ry="9" transform="rotate(-35 21.7 22.7)" fill="#ff7a6b" stroke="#d9453a" stroke-width="1"/><path d="M14.7 17.7 L5.7 14.7 L13.7 23.2 Z" fill="#d9453a"/><circle cx="17.7" cy="20.7" r="2.7" fill="#0b2f3a"/><circle cx="16.8" cy="19.8" r=".85" fill="#fff"/></symbol>
    </svg>

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <header class="dr-header {{ request()->is('/') ? '' : 'is-solid' }}" id="drHeader">
        <div class="container">
            <nav class="navbar navbar-expand-lg dr-nav">
                <a class="dr-brand" href="{{ url('/') }}">
                    <span class="dr-logo">
                        {{-- Mau pakai foto/gambar sendiri? Ganti <svg> di bawah dengan:
                             <img src="{{ asset('images/udang-rebon.png') }}" alt="Udang rebon"> --}}
                        <svg role="img" aria-label="Udang rebon"><use href="#rebon-shrimp"/></svg>
                    </span>
                    <span>Dreborn</span>
                </a>

                <button class="navbar-toggler dr-toggler ms-auto" type="button"
                        data-bs-toggle="collapse" data-bs-target="#mainNav"
                        aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/category') }}#about">Tentang kami</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="dr-nav-cta d-inline-block" href="{{ url('/produk') }}#kontak"><i class="fa-solid fa-phone me-2" aria-hidden="true"></i>Kontak</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <span class="dr-progress" id="drProgress"></span>
    </header>

    <main class="flex-grow-1 {{ request()->is('/') ? '' : 'dr-main-offset' }}">
        @yield('content')
    </main>

    <footer class="dr-footer">
        <svg class="dr-wave" viewBox="0 0 1440 44" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor" d="M0 0h1440v14c-120 22-240 30-360 22S840 4 720 8 480 40 360 40 120 22 0 14z"/>
        </svg>
        <svg class="dr-footer-mark" aria-hidden="true"><use href="#rebon-shrimp"/></svg>

        <div class="container position-relative">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="dr-footer-brand">
                        <span class="dr-logo"><svg aria-hidden="true"><use href="#rebon-shrimp"/></svg></span>
                        <h6 class="fs-4 mb-0">Dreborn</h6>
                    </div>
                    <p class="mb-0" style="max-width: 38ch;">
                        Cemilan khas Mangunreja langsung dari UMKM lokal: rengginang, keripik, dan camilan tradisional.
                    </p>
                </div>
                <div class="col-6 col-lg-3 offset-lg-1">
                    <h6 class="mb-3">Menu</h6>
                    <ul class="list-unstyled mb-0 d-grid gap-2">
                        <li><a href="{{ url('/') }}">Beranda</a></li>
                        <li><a href="{{ url('/category') }}#about">Tentang kami</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="mb-3">Belanja</h6>
                    <p class="mb-0">Dukung UMKM lokal dan warisan kuliner daerah.</p>
                </div>
            </div>
            <div class="dr-footer-bottom text-center">
                &copy; {{ date('Y') }} Dreborn. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="{{ asset('bootstarp/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        (function () {
            var header = document.getElementById('drHeader');
            var bar = document.getElementById('drProgress');
            function onScroll() {
                header.classList.toggle('is-scrolled', window.scrollY > 40);
                var max = document.documentElement.scrollHeight - window.innerHeight;
                bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(window.scrollY / max, 1) : 0) + ')';
            }
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });
        })();
    </script>
    @stack('scripts')
</body>
</html>
