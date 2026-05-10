{{--
    resources/views/landing.blade.php
    Data passed from LandingController:
      $features, $steps, $stats, $products, $testimonials
--}}

@extends('layouts.landing')

@section('title', 'AgriHer — Empowering Women in Urban Agriculture')

@section('page-styles')
<style>
/* ═══════════════════════════════════════════════════════════════
   HERO
═══════════════════════════════════════════════════════════════ */
.hero {
    position: relative;
    min-height: 100svh;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: var(--forest);
    padding-top: 70px; /* navbar offset */
}

/* Background image layer */
.hero__bg {
    position: absolute;
    inset: 0;
    background:
        url('https://images.unsplash.com/photo-1589923188900-85dae523342b?w=1600&q=80')
        center / cover no-repeat;
    filter: brightness(.45) saturate(1.2);
    transform: scale(1.05);
    animation: hero-drift 18s ease-in-out infinite alternate;
}
@keyframes hero-drift {
    from { transform: scale(1.05) translateX(0);   }
    to   { transform: scale(1.08) translateX(-1%); }
}

/* Gradient overlays */
.hero__overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(to right, rgba(15,26,15,.75) 40%, transparent 100%),
        linear-gradient(to top,   rgba(15,26,15,.6)  0%,  transparent 60%);
}

/* Botanical SVG grain texture */
.hero__grain {
    position: absolute;
    inset: 0;
    opacity: .04;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='200' height='200' filter='url(%23noise)' opacity='1'/%3E%3C/svg%3E");
    background-size: 200px;
    pointer-events: none;
}

.hero__inner {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: clamp(48px, 10vw, 120px) clamp(20px, 5vw, 48px);
    display: grid;
    grid-template-columns: 1fr 420px;
    gap: 64px;
    align-items: center;
}

/* ── Hero copy ── */
.hero__copy { max-width: 640px; }

.hero__pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: .73rem;
    font-weight: 700;
    letter-spacing: .15em;
    text-transform: uppercase;
    color: var(--moss);
    border: 1px solid rgba(149,213,178,.4);
    background: rgba(149,213,178,.1);
    backdrop-filter: blur(8px);
    padding: 7px 18px;
    border-radius: var(--r-full);
    margin-bottom: 28px;
    animation: fade-up .8s var(--ease-out) both;
}
.hero__pill-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: var(--fern);
    animation: pulse-dot 2s ease-in-out infinite;
}
@keyframes pulse-dot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: .5; transform: scale(.7); }
}

.hero__title {
    font-family: var(--font-display);
    font-size: clamp(3rem, 6vw, 5rem);
    font-weight: 700;
    line-height: 1.05;
    color: var(--white);
    margin-bottom: 24px;
    animation: fade-up .8s var(--ease-out) .1s both;
}
.hero__title em {
    font-style: italic;
    color: var(--moss);
}

.hero__sub {
    font-size: clamp(1rem, 1.5vw, 1.15rem);
    color: rgba(255,255,255,.72);
    line-height: 1.8;
    max-width: 500px;
    margin-bottom: 40px;
    animation: fade-up .8s var(--ease-out) .2s both;
}

.hero__actions {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    animation: fade-up .8s var(--ease-out) .3s both;
}

.hero__trust {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 48px;
    animation: fade-up .8s var(--ease-out) .4s both;
}
.hero__avatars {
    display: flex;
}
.hero__avatars img {
    width: 38px; height: 38px;
    border-radius: 50%;
    border: 2.5px solid var(--white);
    object-fit: cover;
    margin-left: -10px;
}
.hero__avatars img:first-child { margin-left: 0; }
.hero__trust-text {
    font-size: .82rem;
    color: rgba(255,255,255,.65);
}
.hero__trust-text strong {
    display: block;
    color: var(--white);
    font-weight: 600;
    margin-bottom: 2px;
}

/* ── Hero card (traceability live widget) ── */
.hero__card {
    background: rgba(255,255,255,.08);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border: 1px solid rgba(255,255,255,.18);
    border-radius: var(--r-lg);
    padding: 28px;
    animation: fade-left .9s var(--ease-out) .25s both;
}
.hero__card-label {
    font-size: .75rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--moss);
    margin-bottom: 20px;
}
.trace-chain { display: flex; flex-direction: column; gap: 0; }
.trace-node {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 14px 16px;
    border-radius: var(--r-md);
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.1);
    transition: background var(--t-base);
}
.trace-node:hover { background: rgba(255,255,255,.12); }
.trace-node__icon {
    width: 38px; height: 38px;
    border-radius: 50%;
    background: var(--canopy);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}
.trace-node__text { flex: 1; }
.trace-node__step {
    font-size: .68rem;
    font-weight: 600;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: rgba(255,255,255,.45);
    margin-bottom: 2px;
}
.trace-node__val {
    font-size: .88rem;
    font-weight: 600;
    color: var(--white);
}
.trace-line {
    width: 1.5px; height: 14px;
    background: rgba(255,255,255,.15);
    margin-left: 34px;
}
.hero__card-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,.12);
}
.card-stat { text-align: center; }
.card-stat__num {
    font-family: var(--font-display);
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gold);
    line-height: 1;
}
.card-stat__lbl {
    font-size: .67rem;
    color: rgba(255,255,255,.45);
    margin-top: 4px;
    text-transform: uppercase;
    letter-spacing: .07em;
}

/* ── Scroll indicator ── */
.hero__scroll {
    position: absolute;
    bottom: 32px; left: 50%;
    transform: translateX(-50%);
    z-index: 2;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: rgba(255,255,255,.4);
    font-size: .72rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    animation: fade-up 1s var(--ease-out) .8s both;
}
.scroll-mouse {
    width: 22px; height: 34px;
    border: 1.5px solid rgba(255,255,255,.3);
    border-radius: var(--r-full);
    display: flex; justify-content: center; padding-top: 5px;
}
.scroll-mouse__wheel {
    width: 3px; height: 6px;
    background: rgba(255,255,255,.5);
    border-radius: var(--r-full);
    animation: scroll-wheel 1.6s ease-in-out infinite;
}
@keyframes scroll-wheel {
    0%   { opacity: 1; transform: translateY(0); }
    100% { opacity: 0; transform: translateY(10px); }
}

@keyframes fade-up {
    from { opacity: 0; transform: translateY(32px); }
    to   { opacity: 1; transform: none; }
}
@keyframes fade-left {
    from { opacity: 0; transform: translateX(32px); }
    to   { opacity: 1; transform: none; }
}

/* ═══════════════════════════════════════════════════════════════
   FEATURES
═══════════════════════════════════════════════════════════════ */
.features-section {
    padding: clamp(72px, 10vw, 112px) 0;
    background: var(--cream);
}
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 24px;
    margin-top: 56px;
}
.feature-card {
    background: var(--white);
    border: 1px solid rgba(45,106,79,.1);
    border-radius: var(--r-lg);
    padding: clamp(28px, 4vw, 40px);
    transition: box-shadow var(--t-base) var(--ease),
                transform    var(--t-base) var(--ease);
    position: relative;
    overflow: hidden;
}
.feature-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--canopy), var(--fern));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform var(--t-slow) var(--ease);
}
.feature-card:hover {
    box-shadow: var(--shadow-md);
    transform: translateY(-5px);
}
.feature-card:hover::before { transform: scaleX(1); }
.feature-icon {
    width: 56px; height: 56px;
    border-radius: var(--r-sm);
    background: var(--mist);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem;
    margin-bottom: 22px;
    transition: background var(--t-base), transform var(--t-base);
}
.feature-card:hover .feature-icon {
    background: var(--canopy);
    transform: scale(1.08) rotate(-3deg);
}
.feature-card h3 {
    font-family: var(--font-display);
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--forest);
    margin-bottom: 10px;
}
.feature-card p {
    font-size: .93rem;
    color: var(--text-muted);
    line-height: 1.75;
}
.feature-more {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: .85rem;
    font-weight: 600;
    color: var(--canopy);
    margin-top: 18px;
    transition: gap var(--t-fast);
}
.feature-more:hover { gap: 10px; }

/* ═══════════════════════════════════════════════════════════════
   HOW IT WORKS
═══════════════════════════════════════════════════════════════ */
.hiw-section {
    padding: clamp(72px, 10vw, 112px) 0;
    background: var(--mist);
    position: relative;
    overflow: hidden;
}
.hiw-section::before {
    content: '';
    position: absolute;
    bottom: 0; right: 0;
    width: 500px; height: 500px;
    border-radius: 50%;
    background: rgba(45,106,79,.06);
    transform: translate(30%, 40%);
}
.hiw-steps {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 32px;
    margin-top: 56px;
    position: relative;
}
/* Connector line between steps */
.hiw-steps::before {
    content: '';
    position: absolute;
    top: 50px;
    left: calc(16.67% + 24px);
    right: calc(16.67% + 24px);
    height: 1.5px;
    background: linear-gradient(90deg, var(--canopy) 0%, var(--fern) 50%, var(--canopy) 100%);
    opacity: .3;
    z-index: 0;
}
.step-card {
    background: var(--white);
    border-radius: var(--r-lg);
    padding: clamp(28px, 4vw, 40px) 28px;
    text-align: center;
    box-shadow: var(--shadow-xs);
    position: relative;
    z-index: 1;
    border: 1px solid rgba(45,106,79,.08);
    transition: box-shadow var(--t-base) var(--ease),
                transform    var(--t-base) var(--ease);
}
.step-card:hover { box-shadow: var(--shadow-md); transform: translateY(-6px); }
.step-num {
    width: 64px; height: 64px;
    border-radius: 50%;
    background: var(--canopy);
    color: var(--white);
    font-family: var(--font-display);
    font-size: 1.8rem;
    font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 6px 24px rgba(45,106,79,.35);
    position: relative;
}
.step-num::after {
    content: '';
    position: absolute;
    inset: -4px;
    border-radius: 50%;
    border: 2px dashed rgba(45,106,79,.25);
    animation: spin-slow 12s linear infinite;
}
@keyframes spin-slow { to { transform: rotate(360deg); } }
.step-emoji { font-size: 2rem; margin-bottom: 14px; }
.step-card h3 {
    font-family: var(--font-display);
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--forest);
    margin-bottom: 10px;
}
.step-card p { font-size: .92rem; color: var(--text-muted); line-height: 1.75; }

/* ═══════════════════════════════════════════════════════════════
   IMPACT / STATS
═══════════════════════════════════════════════════════════════ */
.impact-section {
    padding: clamp(72px, 10vw, 112px) 0;
    background: var(--forest);
    position: relative;
    overflow: hidden;
}
.impact-section::before,
.impact-section::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    background: rgba(82,183,136,.06);
}
.impact-section::before { width: 600px; height: 600px; top: -200px; right: -100px; }
.impact-section::after  { width: 400px; height: 400px; bottom: -150px; left: -80px; }
.impact-section .section-eyebrow { color: var(--moss); background: rgba(149,213,178,.15); }
.impact-section .section-title   { color: var(--white); }
.impact-section .section-subtitle { color: rgba(255,255,255,.55); }
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 24px;
    margin-top: 56px;
    position: relative; z-index: 1;
}
.stat-card {
    text-align: center;
    padding: clamp(28px, 4vw, 44px) 24px;
    background: rgba(255,255,255,.05);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: var(--r-lg);
    transition: background var(--t-base), transform var(--t-base), box-shadow var(--t-base);
}
.stat-card:hover {
    background: rgba(255,255,255,.09);
    transform: translateY(-4px);
    box-shadow: var(--shadow-glow);
}
.stat-emoji { font-size: 2rem; margin-bottom: 12px; }
.stat-num {
    font-family: var(--font-display);
    font-size: clamp(2.6rem, 5vw, 3.8rem);
    font-weight: 700;
    color: var(--gold);
    line-height: 1;
    margin-bottom: 8px;
}
.stat-label {
    font-size: .95rem;
    font-weight: 600;
    color: rgba(255,255,255,.8);
    margin-bottom: 4px;
}
.stat-sub { font-size: .78rem; color: rgba(255,255,255,.4); }

/* ═══════════════════════════════════════════════════════════════
   PRODUCTS
═══════════════════════════════════════════════════════════════ */
.products-section {
    padding: clamp(72px, 10vw, 112px) 0;
    background: var(--parchment);
}
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 28px;
    margin-top: 56px;
}
/* Product card styles (used by component) */
.product-card {
    background: var(--white);
    border-radius: var(--r-lg);
    overflow: hidden;
    border: 1px solid rgba(45,106,79,.08);
    box-shadow: var(--shadow-xs);
    transition: box-shadow var(--t-base) var(--ease),
                transform    var(--t-base) var(--ease);
}
.product-card:hover { box-shadow: var(--shadow-md); transform: translateY(-6px); }
.product-card__media {
    position: relative;
    aspect-ratio: 4 / 3;
    overflow: hidden;
}
.product-card__media img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform .6s var(--ease);
}
.product-card:hover .product-card__media img { transform: scale(1.07); }
.product-card__badge {
    position: absolute; top: 12px; left: 12px;
    font-size: .7rem; font-weight: 700;
    padding: 4px 12px; border-radius: var(--r-full);
    background: var(--gold); color: var(--forest);
}
.product-card__badge--organic    { background: var(--fern); color: var(--white); }
.product-card__badge--seasonal   { background: var(--terracotta); color: var(--white); }
.product-card__badge--new        { background: var(--forest); color: var(--white); }
.product-card__trace {
    position: absolute; top: 12px; right: 12px;
    display: flex; align-items: center; gap: 5px;
    font-size: .68rem; font-weight: 700;
    letter-spacing: .06em; text-transform: uppercase;
    background: rgba(15,26,15,.8);
    color: var(--moss);
    backdrop-filter: blur(8px);
    padding: 4px 12px;
    border-radius: var(--r-full);
}
.trace-pulse {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--fern);
    animation: pulse-dot 2s ease-in-out infinite;
}
.product-card__body { padding: 20px; }
.product-card__meta {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 8px;
}
.product-card__category {
    font-size: .7rem; font-weight: 700;
    color: var(--canopy); text-transform: uppercase; letter-spacing: .1em;
}
.product-card__location {
    display: flex; align-items: center; gap: 4px;
    font-size: .75rem; color: var(--text-faint);
}
.product-card__name {
    font-family: var(--font-display);
    font-size: 1.15rem; font-weight: 700;
    color: var(--forest); margin-bottom: 12px;
}
.product-card__seller {
    display: flex; align-items: center; gap: 8px;
    font-size: .8rem; color: var(--text-muted);
    margin-bottom: 16px;
}
.product-card__avatar {
    width: 28px; height: 28px; border-radius: 50%;
    border: 2px solid var(--mist); object-fit: cover;
}
.product-card__footer {
    display: flex; align-items: center; justify-content: space-between;
}
.product-card__price { display: flex; align-items: baseline; gap: 3px; }
.price-currency { font-size: .72rem; color: var(--text-faint); }
.price-amount {
    font-family: var(--font-display); font-size: 1.35rem;
    font-weight: 700; color: var(--forest);
}
.price-unit { font-size: .78rem; color: var(--text-faint); }
.product-card__order { border-radius: var(--r-full); }

/* ═══════════════════════════════════════════════════════════════
   TESTIMONIALS
═══════════════════════════════════════════════════════════════ */
.testimonials-section {
    padding: clamp(72px, 10vw, 112px) 0;
    background: var(--cream);
}
.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 28px;
    margin-top: 56px;
}
.testimonial-card {
    background: var(--white);
    border: 1px solid rgba(45,106,79,.08);
    border-radius: var(--r-lg);
    padding: clamp(28px, 4vw, 40px);
    position: relative;
    transition: box-shadow var(--t-base), transform var(--t-base);
}
.testimonial-card:hover { box-shadow: var(--shadow-md); transform: translateY(-4px); }
.testimonial-card::before {
    content: '\201C';
    position: absolute; top: 16px; right: 28px;
    font-family: var(--font-display);
    font-size: 6rem; line-height: 1;
    color: var(--mist);
    pointer-events: none;
}
.testimonial-stars {
    display: flex; gap: 3px; margin-bottom: 16px;
}
.testimonial-stars span { color: var(--saffron); font-size: 1rem; }
.testimonial-quote {
    font-size: .98rem;
    color: var(--text-muted);
    line-height: 1.8;
    font-style: italic;
    margin-bottom: 24px;
    position: relative; z-index: 1;
}
.testimonial-author { display: flex; align-items: center; gap: 14px; }
.testimonial-avatar {
    width: 52px; height: 52px; border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--mist);
    flex-shrink: 0;
}
.testimonial-name {
    font-weight: 700; font-size: .97rem;
    color: var(--forest); margin-bottom: 2px;
}
.testimonial-role { font-size: .78rem; color: var(--text-faint); }
.testimonial-income {
    display: inline-flex; align-items: center; gap: 5px;
    margin-top: 6px;
    font-size: .72rem; font-weight: 700;
    color: var(--canopy);
    background: var(--mist);
    padding: 3px 10px; border-radius: var(--r-full);
}

/* ═══════════════════════════════════════════════════════════════
   CTA BANNER
═══════════════════════════════════════════════════════════════ */
.cta-section {
    padding: clamp(72px, 10vw, 120px) 0;
    background: linear-gradient(135deg, var(--canopy) 0%, var(--forest) 60%, var(--ink) 100%);
    position: relative;
    overflow: hidden;
    text-align: center;
}
.cta-section::before {
    content: '';
    position: absolute;
    width: 700px; height: 700px;
    border-radius: 50%;
    background: rgba(82,183,136,.08);
    top: -300px; right: -200px;
}
.cta-section::after {
    content: '';
    position: absolute;
    width: 500px; height: 500px;
    border-radius: 50%;
    background: rgba(82,183,136,.06);
    bottom: -200px; left: -100px;
}
.cta-content { position: relative; z-index: 1; max-width: 700px; margin: 0 auto; }
.cta-section .section-eyebrow { color: var(--gold); background: rgba(244,197,66,.15); }
.cta-title {
    font-family: var(--font-display);
    font-size: clamp(2.4rem, 5vw, 3.8rem);
    font-weight: 700;
    color: var(--white);
    line-height: 1.1;
    margin-bottom: 20px;
}
.cta-sub {
    font-size: 1.05rem;
    color: rgba(255,255,255,.68);
    line-height: 1.75;
    margin-bottom: 40px;
}
.cta-actions {
    display: flex;
    justify-content: center;
    gap: 14px;
    flex-wrap: wrap;
}
.cta-note {
    margin-top: 20px;
    font-size: .82rem;
    color: rgba(255,255,255,.4);
}

/* ═══════════════════════════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════════════════════════ */
@media (max-width: 1024px) {
    .hero__inner { grid-template-columns: 1fr; }
    .hero__card  { display: none; }
    .hiw-steps::before { display: none; }
}
@media (max-width: 768px) {
    .hiw-steps { grid-template-columns: 1fr; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
    .stats-grid { grid-template-columns: 1fr; }
    .hero__actions { flex-direction: column; align-items: flex-start; }
}
</style>
@endsection


@section('content')

{{-- ╔══════════════════════════════════════╗
     ║  1. HERO                             ║
     ╚══════════════════════════════════════╝ --}}
<section class="hero" id="hero" aria-label="Hero section">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="hero__overlay" aria-hidden="true"></div>
    <div class="hero__grain" aria-hidden="true"></div>

    <div class="hero__inner">

        {{-- Copy --}}
        <div class="hero__copy">
            <div class="hero__pill">
                <span class="hero__pill-dot" aria-hidden="true"></span>
                Farm-to-Consumer Transparency
            </div>

            <h1 class="hero__title">
                Empowering Women<br>in <em>Urban Agriculture</em>
            </h1>

            <p class="hero__sub">
                A marketplace and traceability platform built exclusively for women entrepreneurs —
                connecting urban farms directly to conscious consumers with full supply-chain transparency.
            </p>

            <div class="hero__actions">
                <a href="#join"     class="btn btn-lg btn-gold">
                    🌱 Get Started Free
                </a>
                <a href="#products" class="btn btn-lg btn-ghost-white">
                    🛒 Explore Products
                </a>
            </div>

            <div class="hero__trust">
                <div class="hero__avatars" aria-hidden="true">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="">
                    <img src="https://randomuser.me/api/portraits/women/55.jpg" alt="">
                    <img src="https://randomuser.me/api/portraits/women/63.jpg" alt="">
                    <img src="https://randomuser.me/api/portraits/women/72.jpg" alt="">
                </div>
                <div class="hero__trust-text">
                    <strong>2,400+ Women Enrolled</strong>
                    Across 18 urban zones in East Africa
                </div>
            </div>
        </div>

        {{-- Live traceability card --}}
        <div class="hero__card" aria-hidden="true">
            <div class="hero__card-label">📦 Live Product Journey</div>
            <div class="trace-chain">
                <div class="trace-node">
                    <div class="trace-node__icon">🌱</div>
                    <div class="trace-node__text">
                        <div class="trace-node__step">Step 1 · Origin</div>
                        <div class="trace-node__val">Mama Grace's Plot, Kinondoni</div>
                    </div>
                </div>
                <div class="trace-line"></div>
                <div class="trace-node">
                    <div class="trace-node__icon">✅</div>
                    <div class="trace-node__text">
                        <div class="trace-node__step">Step 2 · Verified</div>
                        <div class="trace-node__val">Certified Organic — </div>
                    </div>
                </div>
                <div class="trace-line"></div>
                <div class="trace-node">
                    <div class="trace-node__icon">🚚</div>
                    <div class="trace-node__text">
                        <div class="trace-node__step">Step 3 · In Transit</div>
                        <div class="trace-node__val">Est. delivery today, 3:00 PM</div>
                    </div>
                </div>
            </div>
            <div class="hero__card-stats">
                <div class="card-stat">
                    <div class="card-stat__num">2.4k</div>
                    <div class="card-stat__lbl">Farmers</div>
                </div>
                <div class="card-stat">
                    <div class="card-stat__num">98%</div>
                    <div class="card-stat__lbl">On-time</div>
                </div>
                <div class="card-stat">
                    <div class="card-stat__num">100%</div>
                    <div class="card-stat__lbl">Traced</div>
                </div>
            </div>
        </div>

    </div>

    <div class="hero__scroll" aria-hidden="true">
        <div class="scroll-mouse"><div class="scroll-mouse__wheel"></div></div>
        <span>Scroll</span>
    </div>
</section>


{{-- ╔══════════════════════════════════════╗
     ║  2. FEATURES                         ║
     ╚══════════════════════════════════════╝ --}}
<section class="features-section" id="features" aria-label="Platform features">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow" data-reveal>✦ Platform Features</div>
            <h2 class="section-title" data-reveal data-delay="1">Everything You Need to Grow</h2>
            <p class="section-subtitle" data-reveal data-delay="2">
                A complete ecosystem designed around the real needs of women in urban agriculture —
                from listing to delivery to payment.
            </p>
        </div>

        <div class="features-grid">
            
            <div class="feature-card" data-reveal data-delay="">
                <div class="feature-icon"></div>
                <h3></h3>
                <p></p>
                <a href="#" class="feature-more" aria-label="Learn more about ">
                    Learn more
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        
        </div>
    </div>
</section>


{{-- ╔══════════════════════════════════════╗
     ║  3. HOW IT WORKS                     ║
     ╚══════════════════════════════════════╝ --}}
<section class="hiw-section" id="how-it-works" aria-label="How it works">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow" data-reveal>🔍 The Process</div>
            <h2 class="section-title" data-reveal data-delay="1">How AgriHer Works</h2>
            <p class="section-subtitle" data-reveal data-delay="2">
                Three transparent steps — from farm listing to your table, with a full digital trail along the way.
            </p>
        </div>

        <div class="hiw-steps">
            
            <div class="step-card" data-reveal >
                <div class="step-num" ></div>
                <div class="step-emoji" aria-hidden="true"></div>
                <h3></h3>
                <p></p>
            </div>
           
        </div>
    </div>
</section>


{{-- ╔══════════════════════════════════════╗
     ║  4. IMPACT STATS                     ║
     ╚══════════════════════════════════════╝ --}}
<section class="impact-section" id="impact" aria-label="Platform impact">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow" data-reveal>📊 Our Impact</div>
            <h2 class="section-title" data-reveal data-delay="1">Numbers That Matter</h2>
            <p class="section-subtitle" data-reveal data-delay="2">
                Real change, measured in livelihoods, harvests, and families fed across East Africa.
            </p>
        </div>

        <div class="stats-grid" id="stats-grid">
            
            <div class="stat-card" data-reveal >
                <div class="stat-emoji" aria-hidden="true"></div>
                <div class="stat-num" data-target="">
                    
                </div>
                <div class="stat-label"></div>
                <div class="stat-sub"></div>
            </div>
           
        </div>
    </div>
</section>


{{-- ╔══════════════════════════════════════╗
     ║  5. FEATURED PRODUCTS                ║
     ╚══════════════════════════════════════╝ --}}
<section class="products-section" id="products" aria-label="Featured products">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow" data-reveal>🛒 Fresh From the Farm</div>
            <h2 class="section-title" data-reveal data-delay="1">Featured Products</h2>
            <p class="section-subtitle" data-reveal data-delay="2">
                Every item is fully traceable. Know exactly who grew it, where, and when — before you buy.
            </p>
        </div>

       
    </div>
</section>


{{-- ╔══════════════════════════════════════╗
     ║  6. TESTIMONIALS                     ║
     ╚══════════════════════════════════════╝ --}}
<section class="testimonials-section" id="testimonials" aria-label="Women's testimonials">
    <div class="container">
        <div class="text-center">
            <div class="section-eyebrow" data-reveal>👩‍🌾 Women's Stories</div>
            <h2 class="section-title" data-reveal data-delay="1">Voices From Our Community</h2>
            <p class="section-subtitle" data-reveal data-delay="2">
                Real stories from the women entrepreneurs who are building their futures on AgriHer.
            </p>
        </div>

        <div class="testimonials-grid">
           
            <article class="testimonial-card" data-reveal data-delay="">
                <div class="testimonial-stars" aria-label="5 out of 5 stars">
                   
                    <span aria-hidden="true">★</span>
                   
                </div>

                <p class="testimonial-quote"></p>

                <div class="testimonial-author">
                    <img
                        src=""
                        alt="Photo of "
                        class="testimonial-avatar"
                        loading="lazy"
                    >
                    <div>
                        <div class="testimonial-name"></div>
                        <div class="testimonial-role"></div>
                        <div class="testimonial-income">
                             income increase
                        </div>
                    </div>
                </div>
            </article>
           
        </div>
    </div>
</section>


{{-- ╔══════════════════════════════════════╗
     ║  7. CTA                              ║
     ╚══════════════════════════════════════╝ --}}
<section class="cta-section" id="join" aria-label="Join the platform">
    <div class="container">
        <div class="cta-content">
            <div class="section-eyebrow" data-reveal>🚀 Join Today — It's Free</div>
            <h2 class="cta-title" data-reveal data-delay="1">
                Join the Platform Today
            </h2>
            <p class="cta-sub" data-reveal data-delay="2">
                Whether you're a woman farmer ready to grow your business, or a buyer who cares about
                where their food comes from — AgriHer is built for you.
            </p>
            <div class="cta-actions" data-reveal data-delay="3">
                <a href="#" class="btn btn-lg btn-gold">
                    🌿 I'm a Woman Farmer
                </a>
                <a href="#" class="btn btn-lg btn-ghost-white">
                    🛒 I'm a Buyer
                </a>
            </div>
            <p class="cta-note" data-reveal data-delay="4">
                Free to join · No hidden fees · Full onboarding support provided
            </p>
        </div>
    </div>
</section>

@endsection


@section('page-scripts')
<script>
/* ═══════════════════════════════════════════════════════════════
   ANIMATED STAT COUNTERS
═══════════════════════════════════════════════════════════════ */
(function () {
    const statsGrid = document.getElementById('stats-grid');
    if (!statsGrid) return;

    function animateNum(el) {
        const target = parseFloat(el.dataset.target);
        const suffix = el.dataset.suffix || '';
        const isDecimal = target % 1 !== 0;
        const duration = 2000;
        const start = performance.now();

        function tick(now) {
            const progress = Math.min((now - start) / duration, 1);
            // Ease-out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            const val = target * eased;
            el.textContent = (isDecimal ? val.toFixed(1) : Math.round(val)) + suffix;
            if (progress < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }

    const io = new IntersectionObserver(entries => {
        if (entries[0].isIntersecting) {
            statsGrid.querySelectorAll('.stat-num[data-target]').forEach(animateNum);
            io.disconnect();
        }
    }, { threshold: .3 });

    io.observe(statsGrid);
})();
</script>
@endsection
