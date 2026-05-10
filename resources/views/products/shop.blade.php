{{-- resources/views/shop/index.blade.php --}}
@extends('layouts.product')

@section('title', 'Agriher  Shop')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
  /* ── Design Tokens ─────────────────────────────── */
  :root {
    --fc-sage:      #5c8c6a;
    --fc-sage-lt:   #e8f2eb;
    --fc-earth:     #c8956c;
    --fc-cream:     #faf8f4;
    --fc-ink:       #1a1a18;
    --fc-mist:      #f2efe9;
    --fc-border:    #e4dfd6;
    --fc-text-2:    #6b6660;
    --fc-text-3:    #9e9891;
    --fc-shadow:    0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.06);
    --fc-shadow-lg: 0 8px 32px rgba(0,0,0,.10);
    --fc-radius:    14px;
    --fc-transition: .22s cubic-bezier(.4,0,.2,1);
  }

  /* ── Reset & Base ──────────────────────────────── */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { background: var(--fc-cream); color: var(--fc-ink); font-family: 'DM Sans', sans-serif; }
  a { text-decoration: none; color: inherit; }
  button { cursor: pointer; border: none; background: none; }
  img { max-width: 100%; display: block; }

  /* ── Header ────────────────────────────────────── */
  .fc-header {
    position: sticky; top: 0; z-index: 100;
    background: rgba(250,248,244,.92);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--fc-border);
  }
  .fc-header__inner {
    max-width: 1320px; margin: 0 auto;
    display: flex; align-items: center; gap: 24px;
    padding: 14px 24px;
  }
  .fc-logo {
    font-family: 'Fraunces', serif;
    font-size: 1.55rem; font-weight: 700;
    color: var(--fc-sage); white-space: nowrap;
    letter-spacing: -.5px;
  }
  .fc-logo span { color: var(--fc-earth); }

  /* Search bar */
  .fc-search {
    flex: 1; position: relative; max-width: 520px; margin: 0 auto;
  }
  .fc-search input {
    width: 100%; height: 42px;
    background: var(--fc-mist); border: 1.5px solid var(--fc-border);
    border-radius: 100px; padding: 0 44px 0 18px;
    font-family: 'DM Sans', sans-serif; font-size: .9rem;
    color: var(--fc-ink); transition: border-color var(--fc-transition);
    outline: none;
  }
  .fc-search input:focus { border-color: var(--fc-sage); background: #fff; }
  .fc-search input::placeholder { color: var(--fc-text-3); }
  .fc-search__btn {
    position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
    color: var(--fc-text-2); transition: color var(--fc-transition);
  }
  .fc-search__btn:hover { color: var(--fc-sage); }

  /* Header actions */
  .fc-header__actions { display: flex; align-items: center; gap: 8px; }
  .fc-icon-btn {
    position: relative; width: 40px; height: 40px;
    border-radius: 100px; display: flex; align-items: center; justify-content: center;
    color: var(--fc-ink); transition: background var(--fc-transition), color var(--fc-transition);
  }
  .fc-icon-btn:hover { background: var(--fc-mist); color: var(--fc-sage); }
  .fc-badge {
    position: absolute; top: 4px; right: 4px;
    width: 18px; height: 18px; border-radius: 50%;
    background: var(--fc-earth); color: #fff;
    font-size: .65rem; font-weight: 600;
    display: flex; align-items: center; justify-content: center;
    border: 2px solid var(--fc-cream);
  }

  /* User dropdown */
  .fc-user-menu { position: relative; }
  .fc-user-menu__trigger {
    display: flex; align-items: center; gap: 8px;
    padding: 6px 14px 6px 6px;
    border-radius: 100px;
    border: 1.5px solid var(--fc-border);
    font-size: .85rem; font-weight: 500;
    transition: border-color var(--fc-transition), background var(--fc-transition);
    background: #fff;
  }
  .fc-user-menu__trigger:hover { border-color: var(--fc-sage); background: var(--fc-sage-lt); }
  .fc-avatar {
    width: 28px; height: 28px; border-radius: 50%;
    background: var(--fc-sage); color: #fff;
    font-size: .75rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
  }
  .fc-dropdown {
    display: none; position: absolute; right: 0; top: calc(100% + 8px);
    background: #fff; border: 1px solid var(--fc-border);
    border-radius: var(--fc-radius); min-width: 180px;
    box-shadow: var(--fc-shadow-lg); padding: 6px;
    z-index: 200;
  }
  .fc-user-menu:hover .fc-dropdown,
  .fc-user-menu:focus-within .fc-dropdown { display: block; }
  .fc-dropdown a {
    display: flex; align-items: center; gap: 10px;
    padding: 9px 12px; border-radius: 8px;
    font-size: .875rem; color: var(--fc-ink);
    transition: background var(--fc-transition);
  }
  .fc-dropdown a:hover { background: var(--fc-mist); }
  .fc-dropdown hr { border: none; border-top: 1px solid var(--fc-border); margin: 4px 0; }

  /* ── Page Layout ───────────────────────────────── */
  .fc-page {
    max-width: 1320px; margin: 0 auto;
    display: grid; grid-template-columns: 260px 1fr;
    gap: 32px; padding: 32px 24px 64px;
    align-items: start;
  }

  /* ── Sidebar ───────────────────────────────────── */
  .fc-sidebar {
    position: sticky; top: 80px;
    background: #fff; border: 1px solid var(--fc-border);
    border-radius: var(--fc-radius); padding: 24px;
    box-shadow: var(--fc-shadow);
  }
  .fc-sidebar__title {
    font-family: 'Fraunces', serif;
    font-size: 1.05rem; font-weight: 600; margin-bottom: 20px;
    color: var(--fc-ink);
  }
  .fc-filter-group { margin-bottom: 24px; }
  .fc-filter-group:last-child { margin-bottom: 0; }
  .fc-filter-label {
    font-size: .7rem; font-weight: 600; letter-spacing: .08em;
    text-transform: uppercase; color: var(--fc-text-3);
    margin-bottom: 12px; display: block;
  }

  /* Category chips */
  .fc-chips { display: flex; flex-direction: column; gap: 4px; }
  .fc-chip {
    display: flex; align-items: center; justify-content: space-between;
    padding: 8px 12px; border-radius: 8px;
    font-size: .875rem; font-weight: 400; color: var(--fc-ink);
    transition: background var(--fc-transition), color var(--fc-transition);
    cursor: pointer;
  }
  .fc-chip:hover { background: var(--fc-mist); }
  .fc-chip.active { background: var(--fc-sage-lt); color: var(--fc-sage); font-weight: 600; }
  .fc-chip__count {
    font-size: .75rem; background: var(--fc-mist); color: var(--fc-text-2);
    padding: 1px 7px; border-radius: 100px;
  }
  .fc-chip.active .fc-chip__count { background: var(--fc-sage); color: #fff; }

  /* Price slider */
  .fc-range-wrap { padding: 4px 0; }
  .fc-range { width: 100%; accent-color: var(--fc-sage); cursor: pointer; }
  .fc-range-vals {
    display: flex; justify-content: space-between;
    font-size: .8rem; color: var(--fc-text-2); margin-top: 6px;
  }

  /* Stock toggles */
  .fc-toggle-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 6px 0;
  }
  .fc-toggle-row label { font-size: .875rem; }
  .fc-toggle {
    position: relative; width: 36px; height: 20px;
  }
  .fc-toggle input { opacity: 0; width: 0; height: 0; }
  .fc-toggle__track {
    position: absolute; inset: 0;
    background: var(--fc-border); border-radius: 100px;
    transition: background var(--fc-transition);
  }
  .fc-toggle input:checked + .fc-toggle__track { background: var(--fc-sage); }
  .fc-toggle__thumb {
    position: absolute; left: 2px; top: 2px;
    width: 16px; height: 16px; border-radius: 50%;
    background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.2);
    transition: left var(--fc-transition);
    pointer-events: none;
  }
  .fc-toggle input:checked ~ .fc-toggle__thumb { left: 18px; }

  .fc-apply-btn {
    width: 100%; padding: 11px;
    background: var(--fc-sage); color: #fff;
    border-radius: 100px; font-family: 'DM Sans', sans-serif;
    font-size: .875rem; font-weight: 600;
    transition: background var(--fc-transition), transform var(--fc-transition);
    margin-top: 8px;
  }
  .fc-apply-btn:hover { background: #4a7259; transform: translateY(-1px); }

  /* ── Products area ─────────────────────────────── */
  .fc-products-area {}
  .fc-toolbar {
    display: flex; align-items: center; gap: 12px;
    flex-wrap: wrap; margin-bottom: 24px;
  }
  .fc-toolbar__heading {
    font-family: 'Fraunces', serif; font-size: 1.4rem;
    font-weight: 700; flex: 1;
  }
  .fc-toolbar__count { font-size: .85rem; color: var(--fc-text-2); }
  .fc-sort select {
    padding: 8px 32px 8px 14px;
    border: 1.5px solid var(--fc-border); border-radius: 100px;
    background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b6660' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 12px center;
    appearance: none; font-family: 'DM Sans', sans-serif;
    font-size: .875rem; color: var(--fc-ink);
    cursor: pointer; outline: none;
    transition: border-color var(--fc-transition);
  }
  .fc-sort select:focus { border-color: var(--fc-sage); }

  /* ── Product Grid ──────────────────────────────── */
  .fc-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
  }

  /* ── Product Card ──────────────────────────────── */
  .fc-card {
    background: #fff; border: 1px solid var(--fc-border);
    border-radius: var(--fc-radius);
    overflow: hidden; display: flex; flex-direction: column;
    box-shadow: var(--fc-shadow);
    transition: box-shadow var(--fc-transition), transform var(--fc-transition);
    position: relative;
  }
  .fc-card:hover {
    box-shadow: var(--fc-shadow-lg);
    transform: translateY(-3px);
  }

  .fc-card__img-wrap {
    position: relative; overflow: hidden;
    background: var(--fc-mist); aspect-ratio: 4/3;
  }
  .fc-card__img-wrap img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform .4s ease;
  }
  .fc-card:hover .fc-card__img-wrap img { transform: scale(1.04); }

  .fc-card__category {
    position: absolute; top: 10px; left: 10px;
    background: rgba(250,248,244,.9); backdrop-filter: blur(6px);
    border: 1px solid var(--fc-border);
    border-radius: 100px; padding: 3px 10px;
    font-size: .7rem; font-weight: 600; letter-spacing: .04em;
    text-transform: uppercase; color: var(--fc-text-2);
  }
  .fc-card__badge-oos {
    position: absolute; top: 10px; right: 10px;
    background: #fff0ec; color: #c0513a;
    border-radius: 100px; padding: 3px 10px;
    font-size: .7rem; font-weight: 700; letter-spacing: .04em;
    text-transform: uppercase;
  }
  .fc-card__badge-new {
    position: absolute; top: 10px; right: 10px;
    background: var(--fc-sage-lt); color: var(--fc-sage);
    border-radius: 100px; padding: 3px 10px;
    font-size: .7rem; font-weight: 700;
  }

  .fc-card__body { padding: 16px; display: flex; flex-direction: column; flex: 1; gap: 6px; }

  .fc-card__name {
    font-family: 'Fraunces', serif;
    font-size: .95rem; font-weight: 600; line-height: 1.35;
    color: var(--fc-ink);
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
  }

  /* Stars */
  .fc-stars { display: flex; align-items: center; gap: 4px; }
  .fc-stars__icons { display: flex; gap: 1px; }
  .fc-stars__icons svg { width: 13px; height: 13px; }
  .fc-stars__count { font-size: .75rem; color: var(--fc-text-3); }

  .fc-card__footer { padding: 0 16px 16px; margin-top: auto; }
  .fc-card__price-row { display: flex; align-items: baseline; gap: 6px; margin-bottom: 12px; }
  .fc-card__price {
    font-family: 'Fraunces', serif;
    font-size: 1.2rem; font-weight: 700; color: var(--fc-sage);
  }
  .fc-card__price-old {
    font-size: .82rem; color: var(--fc-text-3);
    text-decoration: line-through;
  }
  .fc-card__discount {
    font-size: .72rem; font-weight: 700;
    background: #fff0ec; color: #c0513a;
    padding: 1px 6px; border-radius: 4px;
  }

  .fc-card__actions { display: flex; gap: 8px; }
  .fc-btn {
    flex: 1; display: flex; align-items: center; justify-content: center; gap: 6px;
    height: 36px; border-radius: 100px;
    font-family: 'DM Sans', sans-serif; font-size: .8rem; font-weight: 600;
    transition: all var(--fc-transition);
  }
  .fc-btn--primary {
    background: var(--fc-sage); color: #fff;
  }
  .fc-btn--primary:hover { background: #4a7259; transform: translateY(-1px); }
  .fc-btn--primary:disabled {
    background: var(--fc-border); color: var(--fc-text-3); cursor: not-allowed; transform: none;
  }
  .fc-btn--outline {
    border: 1.5px solid var(--fc-border); color: var(--fc-ink);
    background: transparent; flex: 0; padding: 0 12px;
  }
  .fc-btn--outline:hover { border-color: var(--fc-sage); color: var(--fc-sage); background: var(--fc-sage-lt); }

  /* ── Empty State ───────────────────────────────── */
  .fc-empty {
    grid-column: 1/-1; text-align: center; padding: 80px 20px;
    color: var(--fc-text-2);
  }
  .fc-empty__icon { font-size: 3rem; margin-bottom: 16px; }
  .fc-empty h3 { font-family: 'Fraunces', serif; font-size: 1.4rem; margin-bottom: 8px; color: var(--fc-ink); }

  /* ── Pagination ─────────────────────────────────  */
  .fc-pagination {
    display: flex; justify-content: center; align-items: center;
    gap: 6px; margin-top: 40px;
  }
  .fc-pagination .page-item .page-link {
    width: 38px; height: 38px; border-radius: 100px;
    display: flex; align-items: center; justify-content: center;
    font-family: 'DM Sans', sans-serif; font-size: .875rem;
    border: 1.5px solid var(--fc-border); color: var(--fc-ink);
    background: #fff; transition: all var(--fc-transition);
    text-decoration: none;
  }
  .fc-pagination .page-item.active .page-link {
    background: var(--fc-sage); border-color: var(--fc-sage); color: #fff;
  }
  .fc-pagination .page-item .page-link:hover:not(.active) {
    border-color: var(--fc-sage); color: var(--fc-sage); background: var(--fc-sage-lt);
  }
  .fc-pagination .page-item.disabled .page-link {
    opacity: .4; pointer-events: none;
  }

  /* ── Toast notification ────────────────────────── */
  .fc-toast {
    position: fixed; bottom: 24px; right: 24px; z-index: 9999;
    background: var(--fc-ink); color: #fff;
    border-radius: 12px; padding: 14px 20px;
    font-size: .875rem; display: flex; align-items: center; gap: 10px;
    box-shadow: var(--fc-shadow-lg);
    transform: translateY(80px); opacity: 0; pointer-events: none;
    transition: transform .3s cubic-bezier(.34,1.56,.64,1), opacity .3s ease;
  }
  .fc-toast.show { transform: translateY(0); opacity: 1; pointer-events: auto; }
  .fc-toast__icon { font-size: 1.1rem; }

  /* ── Responsive ────────────────────────────────── */
  @media (max-width: 960px) {
    .fc-page { grid-template-columns: 1fr; }
    .fc-sidebar { position: static; }
    .fc-search { max-width: 100%; }
  }
  @media (max-width: 600px) {
    .fc-header__inner { padding: 12px 16px; gap: 12px; }
    .fc-page { padding: 20px 16px 48px; gap: 20px; }
    .fc-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .fc-card__body { padding: 12px 12px 0; }
    .fc-card__footer { padding: 0 12px 12px; }
    .fc-user-menu__trigger span { display: none; }
  }
  @media (max-width: 380px) {
    .fc-grid { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('content')

{{-- ───────── HEADER ───────── --}}
<header class="fc-header">
  <div class="fc-header__inner">

    {{-- Logo --}}
    <a href="{{ route('home') }}" class="fc-logo">Agri<span>Her</span></a>

    {{-- Search --}}
    <form class="fc-search" method="GET" action="{{ route('products.shop') }}" role="search">
      @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
      @if(request('max_price'))  <input type="hidden" name="max_price"  value="{{ request('max_price') }}"> @endif
      @if(request('in_stock'))   <input type="hidden" name="in_stock"   value="{{ request('in_stock') }}"> @endif
      <input
        type="search" name="q"
        value="{{ request('q') }}"
        placeholder="Search fresh products…"
        aria-label="Search products"
      >
      <button type="submit" class="fc-search__btn" aria-label="Submit search">
        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
        </svg>
      </button>
    </form>

    {{-- Actions --}}
    <div class="fc-header__actions">

      {{-- Cart --}}
      <a href="{{ route('cart.index') }}" class="fc-icon-btn" aria-label="Cart">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
          <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/>
          <path d="M16 10a4 4 0 0 1-8 0"/>
        </svg>
        @if(($cartCount ?? 0) > 0)
          <span class="fc-badge">{{ $cartCount }}</span>
        @endif
      </a>

      {{-- Wishlist --}}
      <a href="{{ route('wishlist.index') }}" class="fc-icon-btn" aria-label="Wishlist">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
          <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/>
        </svg>
      </a>

      {{-- User menu --}}
      <div class="fc-user-menu" tabindex="0">
        <button class="fc-user-menu__trigger" aria-haspopup="true">
          <div class="fc-avatar">
            {{ strtoupper(substr(Auth::user()->name ?? 'G', 0, 1)) }}
          </div>
          <span>{{ Auth::user()->name ?? 'Guest' }}</span>
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
        </button>

        <div class="fc-dropdown" role="menu">
          @auth
            <a href="{{ route('profile.edit') }}">
              <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              My Account
            </a>
            <a href="{{ route('orders.index') }}">
              <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
              My Orders
            </a>
            <hr>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
              Sign Out
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
          @else
            <a href="{{ route('login') }}">
              <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
              Sign In
            </a>
            <a href="{{ route('register') }}">
              <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
              Register
            </a>
          @endauth
        </div>
      </div>

    </div>
  </div>
</header>

{{-- ───────── FLASH MESSAGES ───────── --}}
@if(session('success'))
  <div id="fc-flash" class="fc-toast show">
    <span class="fc-toast__icon">🛒</span>
    {{ session('success') }}
  </div>
@endif

{{-- ───────── PAGE BODY ───────── --}}
<div class="fc-page">

  {{-- ─── SIDEBAR FILTERS ─── --}}
  <aside class="fc-sidebar" aria-label="Filters">
    <p class="fc-sidebar__title">Filters</p>

    <form method="GET" action="{{ route('products.shop') }}" id="filter-form">
      @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif

      {{-- Categories --}}
      <div class="fc-filter-group">
        <span class="fc-filter-label">Category</span>
        <div class="fc-chips">
          <label class="fc-chip {{ !request('category') ? 'active' : '' }}" tabindex="0">
            <input type="radio" name="category" value="" style="display:none" {{ !request('category') ? 'checked' : '' }} onchange="document.getElementById('filter-form').submit()">
            All Products
            <span class="fc-chip__count"></span>
          </label>
         
            <label class="fc-chip " tabindex="0">
              <input type="radio" name="category" value="" style="display:none"
                
                onchange="document.getElementById('filter-form').submit()">
             
              <span class="fc-chip__count"></span>
            </label>
        
        </div>
      </div>

      {{-- Price Range --}}
      <div class="fc-filter-group">
        <span class="fc-filter-label">Max Price</span>
        <div class="fc-range-wrap">
          <input type="range" class="fc-range" name="max_price"
            min="0" max="{{ $maxPrice ?? 500 }}"
            value="{{ request('max_price', $maxPrice ?? 500) }}"
            id="price-range"
            oninput="document.getElementById('price-val').textContent = this.value">
          <div class="fc-range-vals">
            <span>$0</span>
            <span>Up to $<span id="price-val">{{ request('max_price', $maxPrice ?? 500) }}</span></span>
          </div>
        </div>
      </div>

      {{-- Stock --}}
      <div class="fc-filter-group">
        <span class="fc-filter-label">Availability</span>

        <div class="fc-toggle-row">
          <label for="in-stock">In Stock Only</label>
          <label class="fc-toggle">
            <input type="checkbox" id="in-stock" name="in_stock" value="1"
              {{ request('in_stock') ? 'checked' : '' }}>
            <div class="fc-toggle__track"></div>
            <div class="fc-toggle__thumb"></div>
          </label>
        </div>

        <div class="fc-toggle-row">
          <label for="on-sale">On Sale</label>
          <label class="fc-toggle">
            <input type="checkbox" id="on-sale" name="on_sale" value="1"
              {{ request('on_sale') ? 'checked' : '' }}>
            <div class="fc-toggle__track"></div>
            <div class="fc-toggle__thumb"></div>
          </label>
        </div>
      </div>

      <button type="submit" class="fc-apply-btn">Apply Filters</button>
    </form>
  </aside>

  {{-- ─── PRODUCTS AREA ─── --}}
  <main>

    {{-- Toolbar --}}
    <div class="fc-toolbar">
      <div>
        <h1 class="fc-toolbar__heading">
          {{ request('category') ? ucfirst(str_replace('-', ' ', request('category'))) : 'All Products' }}
        </h1>
        <p class="fc-toolbar__count">{{ $products->total() }} items found</p>
      </div>

      <form class="fc-sort" method="GET" action="{{ route('products.shop') }}">
        @foreach(request()->except('sort') as $k => $v)
          <input type="hidden" name="{{ $k }}" value="{{ $v }}">
        @endforeach
        <select name="sort" onchange="this.form.submit()" aria-label="Sort products">
          <option value="newest"      {{ request('sort') === 'newest'     ? 'selected' : '' }}>Newest First</option>
          <option value="price_asc"   {{ request('sort') === 'price_asc'  ? 'selected' : '' }}>Price: Low → High</option>
          <option value="price_desc"  {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High → Low</option>
          <option value="rating"      {{ request('sort') === 'rating'     ? 'selected' : '' }}>Top Rated</option>
          <option value="popular"     {{ request('sort') === 'popular'    ? 'selected' : '' }}>Most Popular</option>
        </select>
      </form>
    </div>

    {{-- Product Grid --}}
    <div class="fc-grid">

      @forelse($products as $product)

        <article class="fc-card" itemscope itemtype="https://schema.org/Product">

          {{-- Image --}}
          <div class="fc-card__img-wrap">
            <a href="{{ route('products.show', $product) }}" aria-label="{{ $product->name }}">
              <img
                src="{{ $product->image_url ?? 'https://placehold.co/400x300/e8f2eb/5c8c6a?text=' . urlencode($product->name) }}"
                alt="{{ $product->name }}"
                loading="lazy"
                itemprop="image"
              >
            </a>
            <span class="fc-card__category">{{ $product->category->name ?? 'Uncategorized' }}</span>
            @if($product->stock <= 0)
              <span class="fc-card__badge-oos">Out of Stock</span>
            @elseif($product->created_at->diffInDays() < 14)
              <span class="fc-card__badge-new">New</span>
            @endif
          </div>

          {{-- Body --}}
          <div class="fc-card__body">
            <h2 class="fc-card__name" itemprop="name">
              <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
            </h2>

            {{-- Stars --}}
            @php
              $rating = round($product->rating ?? 0, 1);
              $full   = floor($rating);
              $half   = ($rating - $full) >= 0.5 ? 1 : 0;
              $empty  = 5 - $full - $half;
            @endphp
            <div class="fc-stars" aria-label="{{ $rating }} out of 5 stars">
              <div class="fc-stars__icons" aria-hidden="true">
                @for($i = 0; $i < $full; $i++)
                  <svg viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width=".5">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                  </svg>
                @endfor
                @if($half)
                  <svg viewBox="0 0 24 24" stroke="#f59e0b" stroke-width=".5">
                    <defs><linearGradient id="hg{{ $product->id }}"><stop offset="50%" stop-color="#f59e0b"/><stop offset="50%" stop-color="#e2e8f0"/></linearGradient></defs>
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" fill="url(#hg{{ $product->id }})"/>
                  </svg>
                @endif
                @for($i = 0; $i < $empty; $i++)
                  <svg viewBox="0 0 24 24" fill="#e2e8f0" stroke="#e2e8f0" stroke-width=".5">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                  </svg>
                @endfor
              </div>
              <span class="fc-stars__count">({{ $product->reviews_count ?? 0 }})</span>
            </div>
          </div>

          {{-- Footer --}}
          <div class="fc-card__footer">
            <div class="fc-card__price-row">
              <span class="fc-card__price" itemprop="price">${{ number_format($product->price, 2) }}</span>
              @if($product->original_price && $product->original_price > $product->price)
                <span class="fc-card__price-old">${{ number_format($product->original_price, 2) }}</span>
                <span class="fc-card__discount">
                  -{{ round((1 - $product->price / $product->original_price) * 100) }}%
                </span>
              @endif
            </div>

            <div class="fc-card__actions">
              {{-- Add to Cart --}}
              <form method="POST" action="{{ route('cart.add', $product) }}" class="fc-atc-form" style="flex:1;display:flex;">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button
                  type="submit"
                  class="fc-btn fc-btn--primary"
                  style="width:100%"
                  @disabled($product->stock <= 0)
                  data-name="{{ $product->name }}"
                >
                  <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                  </svg>
                  {{ $product->stock <= 0 ? 'Out of Stock' : 'Add' }}
                </button>
              </form>

              {{-- View --}}
              <a href="{{ route('products.show', $product) }}" class="fc-btn fc-btn--outline" aria-label="View {{ $product->name }}">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
              </a>
            </div>
          </div>

        </article>

      @empty
        <div class="fc-empty">
          <div class="fc-empty__icon">🌿</div>
          <h3>No products found</h3>
          <p>Try adjusting your filters or search term.</p>
        </div>
      @endforelse

    </div>

    {{-- Pagination --}}
    @if($products->hasPages())
      <nav class="fc-pagination" aria-label="Page navigation">
        {{-- Append current query params to pagination links --}}
        {{ $products->appends(request()->query())->links('vendor.pagination.freshcart') }}
      </nav>
    @endif

  </main>
</div>

{{-- Toast placeholder --}}
<div class="fc-toast" id="fc-toast" role="status" aria-live="polite">
  <span class="fc-toast__icon">✓</span>
  <span id="fc-toast-msg"></span>
</div>

@endsection

@push('scripts')
<script>
(function () {
  'use strict';

  /* ── Flash toast auto-dismiss ── */
  const flash = document.getElementById('fc-flash');
  if (flash) setTimeout(() => flash.classList.remove('show'), 3500);

  /* ── AJAX "Add to Cart" ── */
  const toast    = document.getElementById('fc-toast');
  const toastMsg = document.getElementById('fc-toast-msg');
  let toastTimer;

  function showToast(msg) {
    toastMsg.textContent = msg;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 3000);
  }

  document.querySelectorAll('.fc-atc-form').forEach(form => {
    form.addEventListener('submit', async function (e) {
      e.preventDefault();
      const btn  = form.querySelector('button[type="submit"]');
      const name = btn.dataset.name;
      const orig = btn.innerHTML;

      btn.disabled = true;
      btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>`;

      try {
        const res  = await fetch(form.action, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
          body: new FormData(form),
        });
        const data = await res.json();

        if (res.ok) {
          showToast(`"${name}" added to cart!`);
          // Update badge
          const badge = document.querySelector('.fc-badge');
          if (badge && data.cart_count !== undefined) badge.textContent = data.cart_count;
        } else {
          showToast(data.message || 'Something went wrong.');
        }
      } catch {
        showToast('Network error. Please try again.');
      } finally {
        btn.disabled = false;
        btn.innerHTML = orig;
      }
    });
  });

  /* ── Keyboard accessibility for sidebar chips ── */
  document.querySelectorAll('.fc-chip').forEach(chip => {
    chip.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        chip.querySelector('input').checked = true;
        document.getElementById('filter-form').submit();
      }
    });
  });

})();
</script>
@endpush
