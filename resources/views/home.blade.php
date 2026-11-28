@extends('template')

@section('title', 'Beranda - Dreborn')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap');

    /* Warna utama (--dr-sea, --dr-rebon, --dr-ink, --dr-line, dll.) berasal dari layout/navbar */
    :root {
        --dr-sea-deep: #071f28;
        --dr-muted: #52666d;
        --dr-soft: #e6f4f2;
        --dr-rebon-text: #c93f2f; /* koral lebih gelap untuk teks kecil */
    }

    .bim-page { font-family: 'Figtree', system-ui, sans-serif; color: var(--dr-ink); overflow-x: clip; }
    .bim-page h1, .bim-page h2, .bim-page h3, .bim-page h5, .bim-page h6 {
        font-family: 'Bricolage Grotesque', 'Figtree', sans-serif;
        letter-spacing: -0.02em;
    }

    /* ===== Tombol ===== */
    .btn-bim {
        background: var(--dr-rebon); color: var(--dr-sea-deep);
        font-weight: 700; border: 0; border-radius: 999px; padding: .85rem 1.8rem;
    }
    .btn-bim:hover { background: var(--dr-rebon-dark); color: #fff; }
    .btn-bim-outline {
        border: 1.5px solid var(--dr-sea); color: var(--dr-sea);
        border-radius: 999px; font-weight: 600; padding: .6rem 1.4rem;
    }
    .btn-bim-outline:hover { background: var(--dr-sea); color: #fff; }

    /* =========================================================
       HERO
       ========================================================= */
    @keyframes hxRise   { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: none; } }
    @keyframes hxPop    { from { opacity: 0; transform: scale(.85); } to { opacity: 1; transform: none; } }
    @keyframes hxFloat  { 0%, 100% { translate: 0 0; } 50% { translate: 0 -10px; } }
    @keyframes hxSpin   { to { transform: rotate(360deg); } }
    @keyframes hxSwim   { 0%, 100% { transform: translateX(0) rotate(-6deg); } 50% { transform: translateX(10px) rotate(6deg); } }
    @keyframes hxBob    { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
    @keyframes hxWave   { 0%, 100% { transform: rotate(0deg); } 25% { transform: rotate(7deg); } 75% { transform: rotate(-5deg); } }
    @keyframes hxBounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(8px); } }

    .hx-hero {
        position: relative; overflow: hidden; color: #fff;
        min-height: 92vh; display: flex; align-items: center;
        padding: 112px 0 5rem;
        background:
            radial-gradient(60% 70% at 82% 45%, rgba(255,111,97,.24), transparent 70%),
            radial-gradient(50% 60% at 0% 100%, rgba(20,72,90,.9), transparent 70%),
            linear-gradient(160deg, #071f28 0%, #0b2f3a 100%);
    }
    .hx-hero::before {
        content: ""; position: absolute; inset: 0; pointer-events: none; opacity: .5;
        background-image: radial-gradient(rgba(255,255,255,.12) 1.2px, transparent 1.2px);
        background-size: 26px 26px;
        -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 60%);
                mask-image: linear-gradient(90deg, transparent 0%, #000 60%);
    }
    .hx-hero .container { position: relative; z-index: 1; }

    /* ----- Teks ----- */
    .hx-pill {
        display: inline-flex; align-items: center; gap: .55rem;
        padding: .4rem 1rem .4rem .5rem; border-radius: 999px;
        background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18);
        font-size: .85rem; font-weight: 600; letter-spacing: .02em; margin-bottom: 1.4rem;
    }
    .hx-pill i { width: 26px; height: 26px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background: var(--dr-rebon); color: var(--dr-sea-deep); font-size: .75rem; }
    .hx-hero h1 {
        font-family: 'Bricolage Grotesque', 'Figtree', sans-serif; letter-spacing: -0.03em;
        font-size: clamp(2.4rem, 5.4vw, 4.3rem); font-weight: 800; line-height: 1.02; max-width: 15ch;
    }
    .hx-hero h1 em { font-style: normal; color: var(--dr-rebon); }
    .hx-lead { font-size: 1.2rem; max-width: 40ch; color: rgba(255,255,255,.85); line-height: 1.6; }

    .hx-btn {
        background: var(--dr-rebon); color: var(--dr-sea-deep); font-weight: 700; border: 0;
        border-radius: 999px; padding: .85rem 1.8rem;
        transition: background .2s, color .2s, transform .2s, box-shadow .2s;
    }
    .hx-btn:hover { background: var(--dr-rebon-dark); color: #fff; transform: translateY(-2px); box-shadow: 0 8px 18px rgba(255,111,97,.4); }
    .hx-btn-ghost {
        color: #fff; border: 1.5px solid rgba(255,255,255,.5); border-radius: 999px;
        padding: .85rem 1.8rem; font-weight: 600; text-decoration: none;
        transition: background .2s, transform .2s;
    }
    .hx-btn-ghost:hover { background: rgba(255,255,255,.12); color: #fff; transform: translateY(-2px); }

    .hx-trust { list-style: none; padding: 0; margin: 2.2rem 0 0; display: flex; flex-wrap: wrap; gap: .6rem 1.6rem; color: rgba(255,255,255,.8); font-size: .92rem; }
    .hx-trust li { display: inline-flex; align-items: center; gap: .5rem; }
    .hx-trust i { color: var(--dr-rebon); }

    .hx-copy > * { animation: hxRise .8s cubic-bezier(.2,.7,.2,1) both; }
    .hx-copy > :nth-child(2) { animation-delay: .1s; }
    .hx-copy > :nth-child(3) { animation-delay: .2s; }
    .hx-copy > :nth-child(4) { animation-delay: .3s; }
    .hx-copy > :nth-child(5) { animation-delay: .4s; }

    /* ----- Visual utama: piringan produk ----- */
    .hx-stage { position: relative; width: 100%; max-width: 520px; aspect-ratio: 1; margin: 0 auto; }
    .hx-glow {
        position: absolute; inset: 8%; border-radius: 50%;
        background: radial-gradient(circle, rgba(255,111,97,.4), transparent 68%); filter: blur(22px);
    }
    .hx-ring { position: absolute; border-radius: 50%; pointer-events: none; }
    .hx-ring.dash { inset: 2%; border: 1.5px dashed rgba(255,255,255,.3); animation: hxSpin 60s linear infinite; }
    .hx-ring.thin { inset: 6%; border: 1px solid rgba(255,255,255,.14); }

    .hx-disc {
        position: absolute; inset: 12%; display: block; border-radius: 50%; overflow: hidden;
        border: 8px solid #fff; background: var(--dr-shell);
        box-shadow: 0 30px 60px rgba(0,0,0,.4), 0 0 0 10px rgba(255,255,255,.08);
        animation: hxPop .9s .2s cubic-bezier(.2,.8,.2,1) both;
    }
    .hx-char { width: 100%; height: 100%; display: block; }
    .hx-bob  { animation: hxBob 5s ease-in-out infinite; }
    .hx-wave { animation: hxWave 2.4s ease-in-out infinite; }

    .hx-chip {
        position: absolute; z-index: 4; display: flex; align-items: center; gap: .7rem;
        background: #fff; color: var(--dr-ink); border-radius: 18px; padding: .6rem .95rem;
        box-shadow: 0 16px 34px rgba(0,0,0,.3); text-decoration: none; font-size: .85rem; line-height: 1.25;
        animation: hxPop .8s cubic-bezier(.2,.8,.2,1) both;
    }
    .hx-chip .hx-chip-in { display: flex; align-items: center; gap: .7rem; animation: hxFloat 6s ease-in-out infinite; }
    .hx-chip i.hx-ci {
        width: 36px; height: 36px; border-radius: 50%; flex: none;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--dr-sea); color: var(--dr-rebon); font-size: .95rem;
    }
    .hx-chip b { display: block; font-weight: 700; font-size: .92rem; max-width: 16ch; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .hx-chip small { color: var(--dr-muted); }
    .hx-chip .hx-price { color: var(--dr-rebon-text); font-weight: 800; font-family: 'Bricolage Grotesque', sans-serif; font-size: 1.05rem; }
    a.hx-chip:hover { color: var(--dr-ink); }

    .hx-chip.price { left: -2%; bottom: 14%; animation-delay: .6s; }
    .hx-chip.wa    { right: -3%; top: 46%; animation-delay: .8s; }
    .hx-chip.wa .hx-chip-in { animation-duration: 7s; animation-delay: -3s; }
    .hx-chip.price .hx-chip-in { animation-duration: 5.5s; animation-delay: -1s; }

    .hx-stamp {
        position: absolute; z-index: 4; top: 5%; right: 8%; width: 112px; height: 112px; border-radius: 50%;
        background: var(--dr-rebon); color: var(--dr-sea-deep); display: flex; align-items: center; justify-content: center;
        box-shadow: 0 12px 28px rgba(229,80,63,.4);
        animation: hxPop .8s .7s cubic-bezier(.2,.8,.2,1) both;
    }
    .hx-stamp svg { position: absolute; inset: 0; width: 100%; height: 100%; animation: hxSpin 18s linear infinite; }
    .hx-stamp text { font-family: 'Figtree', sans-serif; font-size: 9px; font-weight: 700; letter-spacing: .5px; fill: currentColor; }
    .hx-stamp i { position: relative; font-size: 1.4rem; }

    .hx-mark {
        position: absolute; right: 12%; bottom: 3%; z-index: 4; width: 92px; height: 92px; border-radius: 50%;
        background: var(--dr-shell); display: grid; place-items: center;
        border: 4px solid rgba(255,255,255,.9); box-shadow: 0 14px 30px rgba(0,0,0,.35);
        animation: hxPop .8s .9s cubic-bezier(.2,.8,.2,1) both;
    }
    .hx-mark svg { width: 70px; height: 70px; animation: hxSwim 6s ease-in-out infinite; }

    .hx-scroll {
        position: absolute; left: 50%; bottom: 1.5rem; margin-left: -22px; z-index: 2;
        width: 44px; height: 44px; border-radius: 50%; color: #fff; text-decoration: none;
        border: 1.5px solid rgba(255,255,255,.45); display: flex; align-items: center; justify-content: center;
        animation: hxBounce 1.8s ease-in-out 1.4s infinite;
    }
    .hx-scroll:hover { background: rgba(255,255,255,.14); color: #fff; }

    @media (max-width: 991.98px) {
        .hx-hero { min-height: 0; padding: 104px 0 5.5rem; }
        .hx-stage { max-width: 440px; margin-top: 2.5rem; }
        .hx-scroll { display: none; }
        .hx-chip.price { left: 0; }
        .hx-chip.wa { right: 0; }
    }
    @media (max-width: 575.98px) {
        .hx-stage { max-width: 360px; }
        .hx-stamp { width: 86px; height: 86px; }
        .hx-stamp i { font-size: 1.1rem; }
        .hx-mark { width: 72px; height: 72px; }
        .hx-mark svg { width: 54px; height: 54px; }
        .hx-chip { padding: .45rem .75rem; font-size: .78rem; }
        .hx-chip i.hx-ci { width: 30px; height: 30px; font-size: .8rem; }
        .hx-chip.wa { top: 52%; }
    }

    /* ===== Products ===== */
    .bim-section { padding: 5.5rem 0; }
    .bim-section-title { font-size: clamp(1.8rem, 3.5vw, 2.6rem); font-weight: 700; color: var(--dr-sea); }
    .bim-eyebrow {
        display: inline-block; font-size: .78rem; font-weight: 700; letter-spacing: .12em;
        text-transform: uppercase; color: var(--dr-rebon-text); margin-bottom: .5rem;
    }
    .bim-eyebrow::before {
        content: ""; display: inline-block; width: 28px; height: 2px;
        background: var(--dr-rebon); vertical-align: middle; margin-right: .6rem;
    }

    .bim-product {
        position: relative;
        background: #fff;
        border: 1px solid var(--dr-line);
        border-radius: 18px;
        overflow: hidden;
        display: flex; flex-direction: column; height: 100%;
        transition: border-color .2s ease, box-shadow .2s ease, transform .25s ease;
    }
    .bim-product:hover {
        border-color: var(--dr-rebon);
        box-shadow: 0 14px 34px rgba(11,47,58,.14);
        transform: translateY(-5px);
    }

    .bim-product-media { position: relative; overflow: hidden; background: var(--dr-soft); }
    .bim-product-img {
        aspect-ratio: 1 / 1; width: 100%; object-fit: cover; display: block;
        transition: transform .5s ease;
    }
    .bim-product:hover .bim-product-img { transform: scale(1.06); }
    .bim-product-media::after {
        content: ""; position: absolute; inset: auto 0 0 0; height: 45%;
        background: linear-gradient(0deg, rgba(11,47,58,.35), transparent);
        opacity: 0; transition: opacity .3s ease; pointer-events: none;
    }
    .bim-product:hover .bim-product-media::after { opacity: 1; }

    .bim-badge {
        position: absolute; top: .75rem; left: .75rem; z-index: 2;
        background: var(--dr-rebon); color: var(--dr-sea-deep);
        font-size: .72rem; font-weight: 700; letter-spacing: .04em;
        padding: .25rem .7rem; border-radius: 999px;
    }

    .bim-product-body { padding: 1rem 1.15rem 1.2rem; display: flex; flex-direction: column; flex-grow: 1; }
    .bim-product-name {
        font-size: 1.05rem; font-weight: 700; margin-bottom: .3rem; color: var(--dr-ink);
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .bim-product-desc { color: var(--dr-muted); font-size: .88rem; line-height: 1.5; min-height: 2.6em; margin-bottom: 1rem; }

    .bim-product-foot {
        margin-top: auto; padding-top: .9rem; border-top: 1px dashed var(--dr-line);
        display: flex; align-items: center; justify-content: space-between; gap: .5rem;
    }
    .bim-price-label { display: block; font-size: .7rem; color: var(--dr-muted); text-transform: uppercase; letter-spacing: .08em; }
    .bim-price { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 1.2rem; color: var(--dr-sea); line-height: 1.1; }

    .bim-go {
        flex: 0 0 auto; width: 42px; height: 42px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--dr-shell); color: var(--dr-rebon-text); font-size: .9rem;
        transition: background .25s ease, color .25s ease, transform .25s ease;
    }
    .bim-product:hover .bim-go { background: var(--dr-sea); color: var(--dr-rebon); transform: translateX(3px); }

    .bim-product a.bim-product-link { color: inherit; text-decoration: none; }
    .bim-product a.bim-product-link:focus-visible { outline: 3px solid var(--dr-rebon); outline-offset: -3px; }

    /* Produk tunggal (tampilan besar) */
    .bim-feature { position: relative; }
    .bim-feature-grid { display: grid; grid-template-columns: 1fr; gap: 3rem; align-items: center; }
    @media (min-width: 992px) { .bim-feature-grid { grid-template-columns: 5fr 6fr; gap: 4.5rem; } }

    .bim-feature-visual { position: relative; width: 100%; max-width: 380px; margin: 0 auto; padding: 0 0 18px 18px; }
    .bim-frame {
        position: absolute; left: 0; bottom: 0; right: 18px; top: 18px;
        background: rgba(255,111,97,.2); border-radius: 999px 999px 28px 28px;
    }
    .bim-arch {
        position: relative; aspect-ratio: 1 / 1.1; overflow: hidden; background: var(--dr-soft);
        border-radius: 999px 999px 28px 28px; box-shadow: 0 24px 50px rgba(11,47,58,.2);
    }
    .bim-feature-img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .6s ease; }
    .bim-feature:hover .bim-feature-img { transform: scale(1.06); }

    .bim-stamp {
        position: absolute; top: 10%; right: -22px; z-index: 3; width: 112px; height: 112px; border-radius: 50%;
        background: var(--dr-rebon); color: var(--dr-sea-deep);
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 10px 24px rgba(229,80,63,.35);
    }
    .bim-stamp svg { position: absolute; inset: 0; width: 100%; height: 100%; animation: bimSpin 18s linear infinite; }
    .bim-stamp text { font-family: 'Figtree', sans-serif; font-size: 9px; font-weight: 700; letter-spacing: .5px; fill: currentColor; }
    .bim-stamp i { position: relative; font-size: 1.4rem; }
    @keyframes bimSpin { to { transform: rotate(360deg); } }

    .bim-chip {
        position: absolute; left: 32px; bottom: 34px; z-index: 3;
        display: flex; align-items: center; gap: .55rem;
        background: #fff; border-radius: 999px; padding: .55rem 1rem;
        font-size: .85rem; font-weight: 600; box-shadow: 0 10px 26px rgba(11,47,58,.18);
    }
    .bim-chip i { color: var(--dr-rebon-text); }

    .bim-feature-body { position: relative; }
    .bim-feature-content { position: relative; z-index: 1; }
    .bim-feature-body .bim-badge { position: static; display: inline-block; margin-left: .6rem; vertical-align: middle; }
    .bim-feature-name { font-size: clamp(2.2rem, 4.5vw, 3.6rem); font-weight: 800; line-height: 1; margin: .2rem 0 1rem; color: var(--dr-sea); }
    .bim-feature-desc { color: var(--dr-muted); font-size: 1.1rem; line-height: 1.75; max-width: 44ch; margin-bottom: 1.25rem; }
    .bim-feature-points { list-style: none; padding: 0; margin: 0 0 1.75rem; display: flex; flex-wrap: wrap; gap: .5rem 1.25rem; color: var(--dr-muted); font-size: .92rem; }
    .bim-feature-points i { color: var(--dr-rebon-text); margin-right: .4rem; }
    .bim-feature-buy { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem 2rem; padding-top: 1.5rem; border-top: 1px dashed var(--dr-line); }
    .bim-feature-price { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: clamp(2rem, 4vw, 2.8rem); color: var(--dr-sea); line-height: 1; }

    /* Pita berjalan: udang rebon sebagai pemisah */
    .bim-marquee { background: var(--dr-sea); color: #fff; overflow: hidden; padding: 1rem 0; }
    .bim-marquee-track {
        display: flex; align-items: center; width: max-content; animation: bimMarquee 36s linear infinite;
        font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: 1.2rem; text-transform: uppercase; letter-spacing: .04em;
    }
    .bim-marquee-track span { display: inline-flex; align-items: center; white-space: nowrap; }
    .bim-marquee-track svg { width: 40px; height: 40px; margin: 0 1.6rem; flex: none; }
    @keyframes bimMarquee { to { transform: translateX(-50%); } }

    /* ===== About ===== */
    .bim-about { background: var(--dr-soft); overflow: hidden; }
    .bim-about-visual { position: relative; }
    .bim-about-visual::before {
        content: ""; position: absolute; z-index: 0; inset: 1.25rem -1.1rem -1.1rem 1.25rem;
        background: var(--dr-sea); border-radius: 28px 4px 28px 4px; transform: rotate(3deg);
    }
    .bim-about-img {
        position: relative; z-index: 1; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block;
        border-radius: 28px 4px 28px 4px;
    }
    .bim-about-card {
        position: absolute; z-index: 2; left: .75rem; bottom: 1.5rem;
        display: flex; align-items: center; gap: .8rem; background: #fff; border-radius: 16px;
        padding: .85rem 1.1rem; box-shadow: 0 14px 30px rgba(11,47,58,.22);
    }
    @media (min-width: 992px) { .bim-about-card { left: -1.5rem; } }
    .bim-about-card-icon {
        width: 42px; height: 42px; border-radius: 50%; background: var(--dr-sea); color: var(--dr-rebon);
        display: inline-flex; align-items: center; justify-content: center;
    }
    .bim-about-card strong { display: block; font-size: .95rem; line-height: 1.2; }
    .bim-about-card small { color: var(--dr-muted); }
    .bim-about p { color: var(--dr-muted); font-size: 1.05rem; line-height: 1.75; max-width: 60ch; }
    .bim-about .bim-lead { color: var(--dr-ink); font-size: 1.25rem; line-height: 1.6; }
    .bim-pills span {
        display: inline-block; margin: 0 .4rem .4rem 0; padding: .4rem 1rem;
        border: 1.5px solid var(--dr-sea); border-radius: 999px;
        color: var(--dr-sea); font-weight: 600; font-size: .85rem;
    }

    /* ===== Values ===== */
    .bim-value {
        position: relative; height: 100%; overflow: hidden; text-align: left;
        padding: 2rem 1.75rem; background: #fff; border: 1px solid var(--dr-line); border-radius: 22px;
        transition: background .3s ease, color .3s ease, transform .3s ease, border-color .3s ease;
    }
    .bim-value:hover { background: var(--dr-sea); border-color: var(--dr-sea); color: #fff; transform: translateY(-6px); }
    .bim-value-num {
        position: absolute; top: .5rem; right: 1.25rem; line-height: 1; pointer-events: none;
        font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: 4.5rem;
        color: transparent; -webkit-text-stroke: 1.5px var(--dr-line); transition: -webkit-text-stroke-color .3s ease;
    }
    .bim-value:hover .bim-value-num { -webkit-text-stroke-color: rgba(255,255,255,.25); }
    .bim-value-icon {
        width: 64px; height: 64px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--dr-shell); color: var(--dr-rebon-text); font-size: 1.5rem;
        margin-bottom: 1.25rem; transition: background .3s ease, color .3s ease;
    }
    .bim-value:hover .bim-value-icon { background: var(--dr-rebon); color: var(--dr-sea-deep); }
    .bim-value-text { color: var(--dr-muted); margin: 0; transition: color .3s ease; }
    .bim-value:hover .bim-value-text { color: rgba(255,255,255,.82); }

    /* ===== CTA band ===== */
    .bim-cta { position: relative; overflow: hidden; background: var(--dr-sea); color: #fff; border-radius: 24px; padding: 3.5rem 2rem; }
    .bim-cta > * { position: relative; z-index: 1; }
    .bim-cta-mark { position: absolute !important; z-index: 0 !important; right: -50px; top: -50px; width: 260px; height: 260px; opacity: .07; pointer-events: none; }
    .bim-cta p { color: rgba(255,255,255,.8); }
    .bim-step-num {
        width: 52px; height: 52px; border-radius: 50%; margin-bottom: 1rem;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--dr-rebon); color: var(--dr-sea-deep);
        font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: 1.3rem;
    }
    .bim-step p { font-size: .95rem; line-height: 1.6; }

    @media (max-width: 767.98px) {
        .bim-section { padding: 3.5rem 0; }
    }

    /* ===== Animasi scroll ===== */
    @media (scripting: enabled) {
        .reveal {
            opacity: 0; transform: translateY(32px);
            transition: opacity .7s ease, transform .7s cubic-bezier(.2,.7,.2,1);
            transition-delay: var(--d, 0ms);
        }
        .reveal-left { transform: translateX(-36px); }
        .reveal-right { transform: translateX(36px); }
        .reveal.is-visible { opacity: 1; transform: none; }

        .reveal .bim-value-icon {
            transform: scale(.55);
            transition: transform .6s cubic-bezier(.3,1.6,.5,1) calc(var(--d, 0ms) + 150ms);
        }
        .reveal.is-visible .bim-value-icon { transform: none; }
    }

    .btn-bim, .btn-bim-outline { transition: background .2s ease, color .2s ease, transform .2s ease, box-shadow .2s ease; }
    .btn-bim:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(255,111,97,.4); }
    .btn-bim-outline:hover { transform: translateY(-2px); }

    @media (prefers-reduced-motion: reduce) {
        .hx-copy > *, .hx-disc, .hx-chip, .hx-chip .hx-chip-in, .hx-stamp, .hx-stamp svg, .hx-mark, .hx-mark svg,
        .hx-bob, .hx-wave, .hx-ring.dash, .hx-scroll, .bim-stamp svg, .bim-marquee-track { animation: none !important; }
        .hx-btn, .hx-btn-ghost { transition: none !important; }
        .reveal, .reveal .bim-value-icon, .bim-value, .bim-feature-img, .bim-product, .bim-product-img, .bim-go, .btn-bim, .btn-bim-outline {
            transition: none !important; transform: none !important;
        }
        .reveal { opacity: 1 !important; }
    }
</style>

<div class="bim-page">

    {{-- HERO --}}
    <section class="hx-hero">
        <div class="container">
            <div class="row align-items-center g-5">

                {{-- Teks --}}
                <div class="col-lg-6">
                    <div class="hx-copy">
                        <span class="hx-pill"><i class="fas fa-cookie-bite"></i> Cemilan khas Tasikmalaya</span>
                        <h1>Aneka cemilan khas Tasikmalaya, dalam <em>satu toko.</em></h1>
                        <p class="hx-lead mt-3 mb-4">Rengginang, keripik, dan camilan tradisional pilihan dari pembuat lokal, dikenalkan dengan cara anak muda.</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="#produk" class="btn hx-btn btn-lg">Belanja sekarang</a>
                            <a href="#about" class="hx-btn-ghost btn-lg d-inline-flex align-items-center">Kenali Dreborn</a>
                        </div>
                        <ul class="hx-trust">
                            <li><i class="fas fa-seedling"></i> Dari pembuat lokal</li>
                            <li><i class="fab fa-whatsapp"></i> Pesan lewat WhatsApp</li>
                            <li><i class="fas fa-box-open"></i> Dikirim ke rumah</li>
                        </ul>
                    </div>
                </div>

                {{-- Visual --}}
                <div class="col-lg-6">
                    <div class="hx-stage">
                        <span class="hx-glow" aria-hidden="true"></span>
                        <span class="hx-ring dash" aria-hidden="true"></span>
                        <span class="hx-ring thin" aria-hidden="true"></span>

                        <div class="hx-disc" role="img" aria-label="Ilustrasi anak muda memegang kantong cemilan Dreborn">
                            <svg class="hx-char" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                              <!-- latar -->
                              <rect width="400" height="400" fill="#ffe4de"/>
                              <circle cx="318" cy="86" r="70" fill="#ffd0c7"/>
                              <circle cx="64" cy="318" r="48" fill="#ffd0c7"/>
                              <circle cx="70" cy="92" r="9" fill="#ff6f61" opacity=".55"/>
                              <circle cx="352" cy="214" r="6" fill="#0b2f3a" opacity=".25"/>
                              <path d="M36 150l5 12 12 5-12 5-5 12-5-12-12-5 12-5z" fill="#ff6f61" opacity=".7"/>
                              <path d="M344 316l4 9 9 4-9 4-4 9-4-9-9-4 9-4z" fill="#fff" opacity=".9"/>

                              <g class="hx-bob">
                                <!-- lengan kanan (memegang kantong) -->
                                <path d="M374 410 C374 340 352 296 330 266" fill="none" stroke="#14485a" stroke-width="42" stroke-linecap="round"/>

                                <!-- badan -->
                                <path d="M30 410 C30 338 84 304 146 296 L254 296 C316 304 370 338 370 410 Z" fill="#14485a"/>
                                <ellipse cx="200" cy="298" rx="64" ry="22" fill="#0f3a49"/>
                                <!-- leher -->
                                <path d="M176 246 H224 V300 C214 312 186 312 176 300 Z" fill="#c98156"/>
                                <!-- tali hoodie -->
                                <path d="M186 312 L183 352 M214 312 L217 352" stroke="#fff" stroke-width="3.5" stroke-linecap="round"/>
                                <circle cx="183" cy="354" r="4" fill="#ff6f61"/><circle cx="217" cy="354" r="4" fill="#ff6f61"/>

                                <!-- telinga -->
                                <circle cx="130" cy="196" r="14" fill="#d4925f"/><circle cx="131" cy="196" r="7" fill="#c07a4d"/>
                                <circle cx="270" cy="196" r="14" fill="#d4925f"/><circle cx="269" cy="196" r="7" fill="#c07a4d"/>
                                <!-- kepala -->
                                <ellipse cx="200" cy="192" rx="70" ry="78" fill="#e0a074"/>
                                <!-- rambut samping -->
                                <path d="M131 158 C122 176 124 194 132 204 L140 168 Z" fill="#1f1612"/>
                                <path d="M269 158 C278 176 276 194 268 204 L260 168 Z" fill="#1f1612"/>
                                <!-- topi -->
                                <path d="M126 156 C124 82 276 82 274 156 C244 142 156 142 126 156 Z" fill="#ff6f61"/>
                                <path d="M118 154 C160 166 260 166 306 150 C308 168 252 178 190 174 C150 172 124 166 118 154 Z" fill="#e5503f"/>
                                <circle cx="200" cy="88" r="7" fill="#e5503f"/>
                                <circle cx="200" cy="121" r="17" fill="#fff"/>
                                <use href="#rebon-shrimp" x="185" y="106" width="30" height="30"/>

                                <!-- alis -->
                                <path d="M168 184 Q179 177 191 182" fill="none" stroke="#1f1612" stroke-width="4.5" stroke-linecap="round"/>
                                <path d="M209 182 Q221 177 232 184" fill="none" stroke="#1f1612" stroke-width="4.5" stroke-linecap="round"/>
                                <!-- mata -->
                                <ellipse cx="179" cy="200" rx="7" ry="9" fill="#1f1612"/><circle cx="181.5" cy="196.5" r="2.6" fill="#fff"/>
                                <ellipse cx="221" cy="200" rx="7" ry="9" fill="#1f1612"/><circle cx="223.5" cy="196.5" r="2.6" fill="#fff"/>
                                <!-- pipi -->
                                <circle cx="158" cy="220" r="10" fill="#ff8f84" opacity=".6"/>
                                <circle cx="242" cy="220" r="10" fill="#ff8f84" opacity=".6"/>
                                <!-- hidung -->
                                <path d="M199 205 Q205 218 197 220" fill="none" stroke="#c47a4f" stroke-width="3" stroke-linecap="round"/>
                                <!-- mulut -->
                                <path d="M178 230 Q200 258 222 230 Q200 238 178 230 Z" fill="#8f2d2a"/>
                                <path d="M186 238 Q200 252 214 238 Q200 244 186 238 Z" fill="#ff9a8d"/>

                                <!-- lengan kiri melambai -->
                                <g class="hx-wave" style="transform-box: view-box; transform-origin: 104px 340px;">
                                  <path d="M104 344 C70 322 58 288 72 254" fill="none" stroke="#14485a" stroke-width="42" stroke-linecap="round"/>
                                  <g fill="#e0a074">
                                    <ellipse cx="55" cy="216" rx="6" ry="14" transform="rotate(-24 55 216)"/>
                                    <ellipse cx="67" cy="208" rx="6" ry="15" transform="rotate(-8 67 208)"/>
                                    <ellipse cx="80" cy="208" rx="6" ry="15" transform="rotate(8 80 208)"/>
                                    <ellipse cx="92" cy="216" rx="6" ry="14" transform="rotate(24 92 216)"/>
                                    <circle cx="73" cy="238" r="22"/>
                                    <ellipse cx="50" cy="244" rx="6" ry="12" transform="rotate(-50 50 244)"/>
                                  </g>
                                  <path d="M34 214 Q24 230 34 248" fill="none" stroke="#ff6f61" stroke-width="4" stroke-linecap="round"/>
                                  <path d="M20 204 Q6 230 20 258" fill="none" stroke="#ff6f61" stroke-width="4" stroke-linecap="round" opacity=".55"/>
                                </g>

                                <!-- kantong cemilan -->
                                <g transform="rotate(5 322 292)">
                                  <rect x="284" y="242" width="76" height="102" rx="7" fill="#e9c58f"/>
                                  <path d="M284 242 h76 v18 l-6 -4 -6 4 -6 -4 -6 4 -6 -4 -6 4 -6 -4 -6 4 -6 -4 -6 4 z" fill="#d6ab6c"/>
                                  <rect x="296" y="272" width="52" height="58" rx="10" fill="#fff"/>
                                  <use href="#rebon-shrimp" x="301" y="274" width="42" height="42"/>
                                  <text x="322" y="326" text-anchor="middle" font-family="Figtree, sans-serif" font-weight="800" font-size="10.5" fill="#0b2f3a">Dreborn</text>
                                  <!-- tangan memegang -->
                                  <circle cx="322" cy="254" r="15" fill="#e0a074"/>
                                  <ellipse cx="306" cy="264" rx="6.5" ry="9" fill="#e0a074"/>
                                  <ellipse cx="322" cy="268" rx="6.5" ry="9" fill="#e0a074"/>
                                  <ellipse cx="338" cy="264" rx="6.5" ry="9" fill="#e0a074"/>
                                </g>
                              </g>
                            </svg>
                        </div>

                        {{-- stempel --}}
                        <div class="hx-stamp" aria-hidden="true">
                            <svg viewBox="0 0 120 120">
                                <defs><path id="hxCircle" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs>
                                <text><textPath href="#hxCircle" textLength="285" lengthAdjust="spacing">KHAS TASIKMALAYA • PILIHAN LOKAL • </textPath></text>
                            </svg>
                            <i class="fas fa-leaf"></i>
                        </div>

                        {{-- chip anak muda --}}
                        <div class="hx-chip price">
                            <span class="hx-chip-in">
                                <i class="hx-ci fas fa-people-group"></i>
                                <span>
                                    <small>Dikembangkan oleh</small>
                                    <b>Anak muda</b>
                                </span>
                            </span>
                        </div>

                        {{-- chip WhatsApp --}}
                        <a class="hx-chip wa" href="https://wa.me/6285185691357?text={{ rawurlencode('Halo Dreborn, saya ingin memesan cemilan.') }}" target="_blank" rel="noopener">
                            <span class="hx-chip-in">
                                <i class="hx-ci fab fa-whatsapp"></i>
                                <span><b>Pesan mudah</b><small>Lewat WhatsApp</small></span>
                            </span>
                        </a>

                        <div class="hx-mark" aria-hidden="true">
                            <svg viewBox="0 0 64 64"><use href="#rebon-shrimp"/></svg>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <a href="#produk" class="hx-scroll" aria-label="Lihat produk"><i class="fas fa-chevron-down"></i></a>
    </section>

    {{-- PRODUK --}}
    <section id="produk" class="bim-section">
        <div class="container">
            <div class="mb-5 reveal">
                <span class="bim-eyebrow">Pilihan favorit</span>
                <h2 class="bim-section-title mb-2">Produk unggulan</h2>
                <p class="text-muted mb-0">Pilih rengginang, keripik, dan camilan favorit keluarga.</p>
            </div>

            @if($produk->count() === 1)
                {{-- Hanya 1 produk: tampil besar --}}
                @php
                    $item = $produk->first();
                    $isNew = optional($item->created_at)->gt(now()->subDays(14));
                    $deskripsi = trim((string) $item->deskripsi) !== ''
                        ? Str::limit($item->deskripsi, 220)
                        : 'Camilan tradisional khas Mangunreja, dibuat langsung oleh UMKM lokal dan siap menemani waktu santai Anda.';

                    // WhatsApp: 085185691357 -> format internasional 6285185691357
                    $waNumber = '6285185691357';
                    $waText = "Halo Dreborn, saya ingin memesan {$item->name}.\n\n"
                            . "Nama:\n"
                            . "Alamat:\n"
                            . "Beli berapa bungkus:";
                    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waText);
                @endphp
                <article class="bim-feature reveal">
                    <div class="bim-feature-grid">
                        <div class="bim-feature-visual">
                            <span class="bim-frame"></span>
                            <div class="bim-arch">
                                <img src="{{ asset('storage/image-product/' . $item->image) }}"
                                     alt="{{ $item->name }}"
                                     class="bim-feature-img"
                                     onerror="this.onerror=null;this.src='{{ asset('assets/logo/Rengginang.jpg') }}'">
                            </div>
                            <div class="bim-stamp" aria-hidden="true">
                                <svg viewBox="0 0 120 120">
                                    <defs><path id="bimCircle" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs>
                                    <text><textPath href="#bimCircle" textLength="285" lengthAdjust="spacing">ASLI MANGUNREJA • UMKM LOKAL • </textPath></text>
                                </svg>
                                <i class="fas fa-leaf"></i>
                            </div>
                            <div class="bim-chip"><i class="fas fa-shipping-fast"></i> Dikirim ke rumah Anda</div>
                        </div>

                        <div class="bim-feature-body">
                            <div class="bim-feature-content">
                                <span class="bim-eyebrow">Andalan kami</span>
                                @if($isNew)<span class="bim-badge">Baru</span>@endif
                                <h3 class="bim-feature-name">{{ $item->name }}</h3>
                                <p class="bim-feature-desc">{{ $deskripsi }}</p>

                                <ul class="bim-feature-points">
                                    <li><i class="fas fa-check-circle"></i>Produk asli Mangunreja</li>
                                    <li><i class="fas fa-check-circle"></i>Dibuat UMKM lokal</li>
                                </ul>

                                <div class="bim-feature-buy">
                                    <div>
                                        <span class="bim-price-label">Harga</span>
                                        <span class="bim-feature-price">Rp{{ number_format($item->price, 0, ',', '.') }}</span>
                                    </div>
                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                                       class="btn btn-bim btn-lg d-inline-flex align-items-center gap-2">
                                        <i class="fab fa-whatsapp"></i> Pesan sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            @else
            <div class="row g-3 g-lg-4">
                @forelse($produk as $item)
                    @php
                        $isNew = optional($item->created_at)->gt(now()->subDays(14));
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3 reveal" style="--d: {{ ($loop->index % 4) * 90 }}ms">
                        <article class="bim-product">
                            @if($isNew)
                                <span class="bim-badge">Baru</span>
                            @endif

                            <div class="bim-product-media">
                                <img src="{{ asset('storage/image-product/' . $item->image) }}"
                                     alt="{{ $item->name }}"
                                     class="bim-product-img"
                                     loading="lazy"
                                     onerror="this.onerror=null;this.src='{{ asset('assets/logo/Rengginang.jpg') }}'">
                            </div>

                            <div class="bim-product-body">
                                <h6 class="bim-product-name">
                                    <a href="{{ route('produk.detail', Crypt::encrypt($item->id)) }}"
                                       class="bim-product-link stretched-link">{{ $item->name }}</a>
                                </h6>
                                <p class="bim-product-desc">{{ Str::limit($item->deskripsi, 60) }}</p>

                                <div class="bim-product-foot">
                                    <div>
                                        <span class="bim-price-label">Harga</span>
                                        <span class="bim-price">Rp{{ number_format($item->price, 0, ',', '.') }}</span>
                                    </div>
                                    <span class="bim-go" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 text-muted border rounded-4">
                            Belum ada produk. Tambahkan produk dari halaman admin.
                        </div>
                    </div>
                @endforelse
            </div>
            @endif
        </div>
    </section>

    {{-- SEJARAH --}}
    <section id="about" class="bim-section bim-about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 reveal reveal-left">
                    <div class="bim-about-visual">
                        <img src="{{ asset('assets/logo/gambar2.jpeg') }}" alt="Rengginang terasi merah khas Mangunreja" class="bim-about-img" loading="lazy">
                        <div class="bim-about-card">
                            <span class="bim-about-card-icon"><i class="fas fa-seedling"></i></span>
                            <div><strong>Warisan kuliner</strong><small>Asli Mangunreja</small></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 reveal reveal-right">
                    <span class="bim-eyebrow">Sejarah kami</span>
                    <h2 class="bim-section-title mb-3">Sejarah Rengginang Terasi Merah</h2>
                    <p class="bim-lead mb-3">
                        Rengginang lahir dari kebiasaan orang tua dulu yang tidak mau menyia-nyiakan nasi.
                        Nasi ketan sisa dijemur sampai kering, lalu digoreng hingga renyah menjadi camilan.
                    </p>
                    <p class="mb-3">
                        Di tanah Sunda, rengginang kemudian dipadukan dengan terasi, bumbu fermentasi dari udang rebon
                        yang sudah lama jadi cita rasa utama dapur tradisional. Perpaduan ketan yang gurih dan terasi
                        yang kaya rasa inilah yang melahirkan rengginang terasi merah, dengan warna dan aroma khasnya.
                    </p>
                    <p class="mb-4">
                        Di Mangunreja, resep ini diwariskan dari generasi ke generasi oleh para pembuat lokal.
                        Dreborn hadir untuk menjaga resep itu tetap hidup dan mengenalkannya ke lebih banyak orang.
                    </p>
                    <div class="bim-pills">
                        <span>Ketan pilihan</span><span>Terasi rebon</span><span>Resep turun-temurun</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KEUNGGULAN --}}
    <section class="bim-section">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="bim-eyebrow">Keunggulan kami</span>
                <h2 class="bim-section-title mb-0">Kenapa memilih Dreborn?</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4 reveal" style="--d: 0ms">
                    <div class="bim-value">
                        <span class="bim-value-num">01</span>
                        <div class="bim-value-icon"><i class="fas fa-shipping-fast"></i></div>
                        <h5 class="fw-bold">Pengiriman cepat</h5>
                        <p class="bim-value-text">Pesanan dikirim ke rumah Anda dan dikonfirmasi lewat WhatsApp.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal" style="--d: 120ms">
                    <div class="bim-value">
                        <span class="bim-value-num">02</span>
                        <div class="bim-value-icon"><i class="fas fa-hand-holding-heart"></i></div>
                        <h5 class="fw-bold">Produk lokal asli</h5>
                        <p class="bim-value-text">Dukung UMKM lokal dengan produk asli Mangunreja.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal" style="--d: 240ms">
                    <div class="bim-value">
                        <span class="bim-value-num">03</span>
                        <div class="bim-value-icon"><i class="fas fa-star"></i></div>
                        <h5 class="fw-bold">Kualitas terjamin</h5>
                        <p class="bim-value-text">Setiap produk kami seleksi ketat demi kualitas terbaik.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CARA PEMESANAN + KONTAK --}}
    @php
        $waKontakUrl = 'https://wa.me/6285185691357?text=' . rawurlencode('Halo Dreborn, saya ingin bertanya tentang produk.');
    @endphp
    <section id="kontak" class="pb-5">
        <div class="container">
            <div class="bim-cta text-center reveal">
                <svg class="bim-cta-mark" aria-hidden="true"><use href="#rebon-shrimp"/></svg>

                <h2 class="fw-bold mb-2">Cara pemesanan</h2>
                <p class="mb-5">Pesan cemilan khas Mangunreja dengan mudah lewat WhatsApp.</p>

                <div class="row g-4">
                    <div class="col-6 col-lg-3 bim-step">
                        <div class="bim-step-num">1</div>
                        <h5 class="fw-bold">Pilih produk</h5>
                        <p class="mb-0">Lihat produk unggulan di atas dan tentukan pilihan Anda.</p>
                    </div>
                    <div class="col-6 col-lg-3 bim-step">
                        <div class="bim-step-num">2</div>
                        <h5 class="fw-bold">Klik Pesan sekarang</h5>
                        <p class="mb-0">WhatsApp akan terbuka dengan format pesan yang sudah siap.</p>
                    </div>
                    <div class="col-6 col-lg-3 bim-step">
                        <div class="bim-step-num">3</div>
                        <h5 class="fw-bold">Isi data pesanan</h5>
                        <p class="mb-0">Tulis nama, alamat, dan jumlah bungkus, lalu kirim.</p>
                    </div>
                    <div class="col-6 col-lg-3 bim-step">
                        <div class="bim-step-num">4</div>
                        <h5 class="fw-bold">Pesanan diproses</h5>
                        <p class="mb-0">Kami konfirmasi lewat WhatsApp, lalu pesanan dikirim ke rumah Anda.</p>
                    </div>
                </div>

                <a href="{{ $waKontakUrl }}" target="_blank" rel="noopener"
                   class="btn btn-bim btn-lg mt-5 d-inline-flex align-items-center gap-2">
                    <i class="fab fa-whatsapp"></i> Hubungi kami di WhatsApp
                </a>
            </div>
        </div>
    </section>

    {{-- PITA BERJALAN --}}
    <div class="bim-marquee" aria-hidden="true">
        <div class="bim-marquee-track">
            @for($i = 0; $i < 4; $i++)
                @foreach(['Rengginang', 'Camilan tradisional', 'Khas Mangunreja', 'Dibuat UMKM lokal'] as $kata)
                    <span>{{ $kata }}</span>
                    <svg viewBox="0 0 64 64"><use href="#rebon-shrimp"/></svg>
                @endforeach
            @endfor
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    (function () {
        var els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) {
            els.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) {
                    en.target.classList.add('is-visible');
                    io.unobserve(en.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -6% 0px' });
        els.forEach(function (el) { io.observe(el); });
    })();
</script>
@endpush
