{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="@yield('meta_description', 'FreshCart — Farm-fresh groceries delivered to your door.')">
  <meta name="theme-color" content="#5c8c6a">

  {{-- Open Graph --}}
  <meta property="og:title"       content="@yield('title', 'FreshCart')">
  <meta property="og:description" content="@yield('meta_description', 'Fresh groceries, delivered.')">
  <meta property="og:type"        content="website">
  <meta property="og:url"         content="{{ url()->current() }}">

  <title>@yield('title', 'FreshCart') — Fresh Groceries Delivered</title>

  {{-- Favicon --}}
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛒</text></svg>">

  {{-- Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

  {{-- Vite assets (swap for CDN mix() if not using Vite) --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  {{-- Global base styles --}}
  <style>
    /* ── Design System Tokens ─────────────────────── */
    :root {
      --fc-sage:        #5c8c6a;
      --fc-sage-dk:     #4a7259;
      --fc-sage-lt:     #e8f2eb;
      --fc-earth:       #c8956c;
      --fc-earth-lt:    #fdf0e7;
      --fc-cream:       #faf8f4;
      --fc-mist:        #f2efe9;
      --fc-ink:         #1a1a18;
      --fc-border:      #e4dfd6;
      --fc-text-2:      #6b6660;
      --fc-text-3:      #9e9891;
      --fc-shadow-sm:   0 1px 3px rgba(0,0,0,.05), 0 2px 8px rgba(0,0,0,.05);
      --fc-shadow:      0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.06);
      --fc-shadow-lg:   0 8px 32px rgba(0,0,0,.10);
      --fc-radius-sm:   8px;
      --fc-radius:      14px;
      --fc-radius-lg:   20px;
      --fc-transition:  .22s cubic-bezier(.4,0,.2,1);
      --fc-font-sans:   'DM Sans', sans-serif;
      --fc-font-serif:  'Fraunces', serif;
    }

    /* ── Reset ─────────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { -webkit-text-size-adjust: 100%; }
    body {
      font-family: var(--fc-font-sans);
      background: var(--fc-cream);
      color: var(--fc-ink);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    main { flex: 1; }
    a { color: inherit; text-decoration: none; }
    img, svg { display: block; max-width: 100%; }
    button { cursor: pointer; border: none; background: none; font-family: inherit; }
    input, select, textarea { font-family: inherit; }
    ul, ol { list-style: none; }

    /* ── Utility classes ───────────────────────────── */
    .visually-hidden {
      position: absolute; width: 1px; height: 1px;
      padding: 0; margin: -1px; overflow: hidden;
      clip: rect(0,0,0,0); white-space: nowrap; border: 0;
    }
    .list-unstyled { list-style: none; padding: 0; margin: 0; }
    .d-flex { display: flex; }
    .flex-wrap { flex-wrap: wrap; }
    .gap-1 { gap: 4px; }
    .m-0 { margin: 0; }

    /* ── Skip link (accessibility) ─────────────────── */
    .fc-skip {
      position: absolute; left: -9999px; top: auto;
      width: 1px; height: 1px; overflow: hidden;
    }
    .fc-skip:focus {
      position: fixed; top: 12px; left: 12px;
      width: auto; height: auto; z-index: 9999;
      padding: 10px 18px; border-radius: 8px;
      background: var(--fc-ink); color: #fff;
      font-size: .875rem; font-weight: 600;
      box-shadow: var(--fc-shadow-lg);
    }

    /* ── Announcement bar ──────────────────────────── */
    .fc-announce {
      background: var(--fc-sage);
      color: #fff;
      text-align: center;
      padding: 9px 16px;
      font-size: .8rem;
      font-weight: 500;
      letter-spacing: .015em;
      position: relative;
    }
    .fc-announce a { color: #fff; font-weight: 700; text-decoration: underline; }
    .fc-announce__close {
      position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
      color: rgba(255,255,255,.7); transition: color var(--fc-transition);
      line-height: 1; font-size: 1.1rem;
    }
    .fc-announce__close:hover { color: #fff; }

    /* ── Nav breadcrumb ────────────────────────────── */
    .fc-breadcrumb {
      max-width: 1320px; margin: 0 auto;
      padding: 14px 24px 0;
      display: flex; align-items: center; gap: 6px;
      font-size: .8rem; color: var(--fc-text-3);
    }
    .fc-breadcrumb a:hover { color: var(--fc-sage); }
    .fc-breadcrumb__sep { color: var(--fc-border); }

    /* ── Footer ────────────────────────────────────── */
    .fc-footer {
      background: var(--fc-ink);
      color: rgba(255,255,255,.65);
      margin-top: auto;
    }
    .fc-footer__top {
      max-width: 1320px; margin: 0 auto;
      padding: 56px 24px 40px;
      display: grid;
      grid-template-columns: 1.8fr 1fr 1fr 1fr;
      gap: 40px;
    }
    .fc-footer__brand .fc-logo {
      font-family: var(--fc-font-serif);
      font-size: 1.5rem; font-weight: 700;
      color: #fff; display: inline-block; margin-bottom: 14px;
    }
    .fc-footer__brand .fc-logo span { color: var(--fc-earth); }
    .fc-footer__brand p {
      font-size: .875rem; line-height: 1.7; max-width: 280px;
    }
    .fc-footer__socials {
      display: flex; gap: 10px; margin-top: 20px;
    }
    .fc-footer__social {
      width: 36px; height: 36px; border-radius: 50%;
      border: 1px solid rgba(255,255,255,.15);
      display: flex; align-items: center; justify-content: center;
      color: rgba(255,255,255,.6);
      transition: border-color var(--fc-transition), color var(--fc-transition), background var(--fc-transition);
    }
    .fc-footer__social:hover {
      border-color: var(--fc-sage); color: #fff; background: var(--fc-sage);
    }
    .fc-footer__col h4 {
      color: #fff; font-size: .75rem; font-weight: 700;
      letter-spacing: .1em; text-transform: uppercase;
      margin-bottom: 16px;
    }
    .fc-footer__col ul li { margin-bottom: 10px; }
    .fc-footer__col ul a {
      font-size: .875rem;
      transition: color var(--fc-transition);
    }
    .fc-footer__col ul a:hover { color: #fff; }

    .fc-footer__bottom {
      border-top: 1px solid rgba(255,255,255,.08);
      max-width: 1320px; margin: 0 auto;
      padding: 20px 24px;
      display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 12px;
      font-size: .8rem;
    }
    .fc-footer__bottom a {
      transition: color var(--fc-transition);
    }
    .fc-footer__bottom a:hover { color: #fff; }
    .fc-footer__links { display: flex; gap: 20px; }

    /* ── Page-load progress bar ────────────────────── */
    #fc-progress {
      position: fixed; top: 0; left: 0; z-index: 9999;
      height: 3px; width: 0;
      background: linear-gradient(90deg, var(--fc-sage), var(--fc-earth));
      border-radius: 0 2px 2px 0;
      transition: width .25s ease, opacity .4s ease;
      pointer-events: none; opacity: 0;
    }

    /* ── Scroll-to-top button ──────────────────────── */
    #fc-back-top {
      position: fixed; bottom: 28px; right: 28px; z-index: 500;
      width: 44px; height: 44px; border-radius: 50%;
      background: var(--fc-ink); color: #fff;
      display: flex; align-items: center; justify-content: center;
      box-shadow: var(--fc-shadow-lg);
      opacity: 0; transform: translateY(12px); pointer-events: none;
      transition: opacity var(--fc-transition), transform var(--fc-transition);
    }
    #fc-back-top.visible { opacity: 1; transform: translateY(0); pointer-events: auto; }
    #fc-back-top:hover { background: var(--fc-sage); }

    /* ── Global alert/flash banner ─────────────────── */
    .fc-alert {
      max-width: 1320px; margin: 16px auto 0; padding: 0 24px;
    }
    .fc-alert__inner {
      display: flex; align-items: center; gap: 12px;
      padding: 13px 18px; border-radius: var(--fc-radius-sm);
      font-size: .875rem;
    }
    .fc-alert--success { background: var(--fc-sage-lt); color: var(--fc-sage-dk); border: 1px solid #bcd9c6; }
    .fc-alert--error   { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    .fc-alert--info    { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }

    /* ── Responsive footer ─────────────────────────── */
    @media (max-width: 900px) {
      .fc-footer__top { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 560px) {
      .fc-footer__top { grid-template-columns: 1fr; gap: 28px; padding: 36px 16px 28px; }
      .fc-footer__bottom { flex-direction: column; align-items: flex-start; padding: 16px; }
      .fc-breadcrumb { padding: 12px 16px 0; }
    }
  </style>

  {{-- Per-page styles injected via @push('styles') --}}
  @stack('styles')
</head>

<body>

  {{-- Skip navigation (accessibility) --}}
  <a href="#main-content" class="fc-skip">Skip to main content</a>

  {{-- Page load progress bar --}}
  <div id="fc-progress" role="progressbar" aria-hidden="true"></div>

  {{-- ── Announcement Bar ── --}}
  @php $announce = session('announcement', config('shop.announcement', null)); @endphp
  @if($announce)
    <div class="fc-announce" id="fc-announce" role="banner">
      {!! $announce !!}
      <button class="fc-announce__close" onclick="document.getElementById('fc-announce').remove()" aria-label="Dismiss announcement">✕</button>
    </div>
  @else
    <div class="fc-announce" id="fc-announce">
      🌿 Free delivery on orders over <strong>$49</strong> — Use code <strong>FRESH10</strong> for 10% off your first order!
      <button class="fc-announce__close" onclick="document.getElementById('fc-announce').remove()" aria-label="Dismiss">✕</button>
    </div>
  @endif

  {{-- ── Main content ── --}}
  <div id="main-content">

    {{-- Breadcrumbs (optional — child views can @section('breadcrumbs') to override) --}}
    @hasSection('breadcrumbs')
      <nav class="fc-breadcrumb" aria-label="Breadcrumb">
        @yield('breadcrumbs')
      </nav>
    @endif

    {{-- Flash messages --}}
    @if(session('success') || session('error') || session('info'))
      <div class="fc-alert" role="alert">
        @if(session('success'))
          <div class="fc-alert__inner fc-alert--success">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            {{ session('success') }}
          </div>
        @endif
        @if(session('error'))
          <div class="fc-alert__inner fc-alert--error">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
            {{ session('error') }}
          </div>
        @endif
        @if(session('info'))
          <div class="fc-alert__inner fc-alert--info">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ session('info') }}
          </div>
        @endif
      </div>
    @endif

    {{-- ★ Child page content ★ --}}
    @yield('content')
  </div>

  {{-- ── Footer ── --}}
  <footer class="fc-footer" aria-label="Site footer">
    <div class="fc-footer__top">

      {{-- Brand --}}
      <div class="fc-footer__brand">
        <a href="{{ route('home') }}" class="fc-logo">Fresh<span>Cart</span></a>
        <p>Farm-to-doorstep groceries. We partner with local farmers to bring you the freshest produce every single day.</p>
        <div class="fc-footer__socials">
          {{-- Instagram --}}
          <a href="#" class="fc-footer__social" aria-label="Instagram">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
            </svg>
          </a>
          {{-- Twitter/X --}}
          <a href="#" class="fc-footer__social" aria-label="Twitter">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/>
            </svg>
          </a>
          {{-- Facebook --}}
          <a href="#" class="fc-footer__social" aria-label="Facebook">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
            </svg>
          </a>
          {{-- YouTube --}}
          <a href="#" class="fc-footer__social" aria-label="YouTube">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/>
              <polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"/>
            </svg>
          </a>
        </div>
      </div>

      {{-- Shop --}}
      <div class="fc-footer__col">
        <h4>Shop</h4>
        <ul>
          <li><a href="{{ route('products.shop') }}">All Products</a></li>
          <li><a href="{{ route('products.shop', ['category' => 'vegetables']) }}">Vegetables</a></li>
          <li><a href="{{ route('products.shop', ['category' => 'fruits']) }}">Fruits</a></li>
          <li><a href="{{ route('products.shop', ['category' => 'dairy']) }}">Dairy & Eggs</a></li>
          <li><a href="{{ route('products.shop', ['on_sale' => 1]) }}">Deals & Offers</a></li>
          <li><a href="{{ route('products.shop', ['sort' => 'newest']) }}">New Arrivals</a></li>
        </ul>
      </div>

      {{-- Help --}}
      <div class="fc-footer__col">
        <h4>Help</h4>
        <ul>
          <li><a href="">FAQ</a></li>
          <li><a href="">Track Your Order</a></li>
          <li><a href="">Contact Us</a></li>
          <li><a href="#">Returns Policy</a></li>
          <li><a href="#">Delivery Info</a></li>
        </ul>
      </div>

      {{-- Company --}}
      <div class="fc-footer__col">
        <h4>Company</h4>
        <ul>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Our Farmers</a></li>
          <li><a href="#">Sustainability</a></li>
          <li><a href="#">Press</a></li>
          <li><a href="#">Careers</a></li>
        </ul>
      </div>

    </div>

    <div class="fc-footer__bottom">
      <p>© {{ date('Y') }} FreshCart. All rights reserved.</p>
      <div class="fc-footer__links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">Cookie Settings</a>
      </div>
    </div>
  </footer>

  {{-- ── Scroll-to-top ── --}}
  <button id="fc-back-top" aria-label="Back to top">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="m18 15-6-6-6 6"/></svg>
  </button>

  {{-- ── Global JS ── --}}
  <script>
  (function () {
    'use strict';

    /* ── Page-load progress bar ── */
    const bar = document.getElementById('fc-progress');
    let w = 0, raf;
    function step() {
      w = Math.min(w + (90 - w) * 0.08, 90);
      bar.style.width = w + '%';
      bar.style.opacity = '1';
      if (w < 90) raf = requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
    window.addEventListener('load', () => {
      cancelAnimationFrame(raf);
      bar.style.width = '100%';
      setTimeout(() => { bar.style.opacity = '0'; }, 300);
    });

    /* ── Scroll-to-top ── */
    const topBtn = document.getElementById('fc-back-top');
    window.addEventListener('scroll', () => {
      topBtn.classList.toggle('visible', window.scrollY > 400);
    }, { passive: true });
    topBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    /* ── CSRF meta tag helper (used by fetch calls in child pages) ── */
    window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

  })();
  </script>

  {{-- Per-page scripts injected via @push('scripts') --}}
  @stack('scripts')
@include('cart.index')
</body>
</html>
