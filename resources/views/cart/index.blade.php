{{--
  resources/views/cart/drawer.blade.php
  ─────────────────────────────────────
  A slide-in cart drawer that opens from the right side.
  Include ONCE in your layout (add inside <body> in layouts/app.blade.php):

      @include('cart.drawer')

  Then trigger it from any "cart" icon with:
      onclick="CartDrawer.open()"
  Or let the AJAX add-to-cart JS open it automatically.

  The drawer fetches its own fresh contents via GET /cart/drawer-items
  every time it opens, so it's always up to date.
--}}

{{-- ── Backdrop ── --}}
<div id="fc-cart-backdrop"
     aria-hidden="true"
     style="
       position:fixed;inset:0;z-index:800;
       background:rgba(26,26,24,.45);
       backdrop-filter:blur(3px);
       opacity:0;pointer-events:none;
       transition:opacity .3s ease;
     ">
</div>

{{-- ── Drawer panel ── --}}
<aside id="fc-cart-drawer"
       role="dialog"
       aria-modal="true"
       aria-label="Shopping cart"
       style="
         position:fixed;top:0;right:0;bottom:0;z-index:801;
         width:min(420px,100vw);
         background:#faf8f4;
         display:flex;flex-direction:column;
         transform:translateX(100%);
         transition:transform .35s cubic-bezier(.4,0,.2,1);
         box-shadow:-8px 0 40px rgba(0,0,0,.12);
       ">

  {{-- ─ Drawer Head ─ --}}
  <div style="
    display:flex;align-items:center;justify-content:space-between;
    padding:20px 24px;
    border-bottom:1px solid #e4dfd6;
    background:#fff;
    flex-shrink:0;
  ">
    <div style="display:flex;align-items:center;gap:10px;">
      <svg width="20" height="20" fill="none" stroke="#5c8c6a" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/>
        <path d="M16 10a4 4 0 0 1-8 0"/>
      </svg>
      <span style="font-family:'Fraunces',serif;font-size:1.1rem;font-weight:700;color:#1a1a18;">
        Your Cart
      </span>
      <span id="fc-drawer-count" style="
        background:#5c8c6a;color:#fff;
        font-size:.7rem;font-weight:700;
        padding:2px 8px;border-radius:100px;
        font-family:'DM Sans',sans-serif;
      ">0</span>
    </div>

    <button id="fc-cart-close"
            aria-label="Close cart"
            style="
              width:36px;height:36px;border-radius:50%;
              display:flex;align-items:center;justify-content:center;
              color:#6b6660;border:1.5px solid #e4dfd6;
              background:#fff;cursor:pointer;
              transition:all .2s;
            "
            onmouseenter="this.style.borderColor='#5c8c6a';this.style.color='#5c8c6a';"
            onmouseleave="this.style.borderColor='#e4dfd6';this.style.color='#6b6660';">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
      </svg>
    </button>
  </div>

  {{-- ─ Free-shipping progress bar ─ --}}
  <div id="fc-shipping-bar" style="
    padding:12px 24px;
    background:#e8f2eb;
    border-bottom:1px solid #d0e5d8;
    flex-shrink:0;
    font-family:'DM Sans',sans-serif;
  ">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
      <span style="font-size:.78rem;font-weight:500;color:#4a7259;" id="fc-ship-msg">Add more to get free shipping!</span>
      <span style="font-size:.72rem;color:#5c8c6a;font-weight:600;" id="fc-ship-remaining"></span>
    </div>
    <div style="height:5px;background:#bcd9c6;border-radius:100px;overflow:hidden;">
      <div id="fc-ship-fill" style="height:100%;background:#5c8c6a;border-radius:100px;width:0%;transition:width .5s ease;"></div>
    </div>
  </div>

  {{-- ─ Items list ─ --}}
  <div id="fc-drawer-items" style="
    flex:1;overflow-y:auto;
    padding:16px 24px;
    display:flex;flex-direction:column;gap:12px;
  ">
    {{-- Populated by JS --}}
    <div id="fc-drawer-loading" style="
      display:flex;flex-direction:column;align-items:center;justify-content:center;
      height:100%;gap:12px;color:#9e9891;
    ">
      <div style="
        width:36px;height:36px;border-radius:50%;
        border:3px solid #e4dfd6;border-top-color:#5c8c6a;
        animation:fc-spin .7s linear infinite;
      "></div>
      <span style="font-size:.875rem;">Loading your cart…</span>
    </div>
  </div>

  {{-- ─ Empty state (hidden by default, shown via JS) ─ --}}
  <div id="fc-drawer-empty" style="
    display:none;flex:1;
    flex-direction:column;align-items:center;justify-content:center;
    padding:40px 24px;text-align:center;gap:12px;
    color:#9e9891;
  ">
    <div style="font-size:3rem;line-height:1;">🛒</div>
    <p style="font-family:'Fraunces',serif;font-size:1.1rem;color:#1a1a18;font-weight:600;">Your cart is empty</p>
    <p style="font-size:.875rem;line-height:1.6;">Looks like you haven't added anything yet. Let's fix that!</p>
    <a href="{{ route('products.shop') }}"
       onclick="CartDrawer.close()"
       style="
         margin-top:8px;
         padding:11px 28px;
         background:#5c8c6a;color:#fff;border-radius:100px;
         font-size:.875rem;font-weight:600;
         font-family:'DM Sans',sans-serif;
         transition:background .2s;
       "
       onmouseenter="this.style.background='#4a7259'"
       onmouseleave="this.style.background='#5c8c6a'">
      Browse Products
    </a>
  </div>

  {{-- ─ Footer / Order summary ─ --}}
  <div id="fc-drawer-footer" style="
    border-top:1px solid #e4dfd6;
    background:#fff;
    padding:20px 24px;
    flex-shrink:0;
    display:none;
  ">
    {{-- Subtotal rows --}}
    <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:16px;">
      <div style="display:flex;justify-content:space-between;font-size:.85rem;color:#6b6660;">
        <span>Subtotal</span>
        <span id="fc-subtotal">$0.00</span>
      </div>
      <div style="display:flex;justify-content:space-between;font-size:.85rem;color:#6b6660;">
        <span>Delivery</span>
        <span id="fc-delivery-fee" style="color:#5c8c6a;font-weight:600;">Free</span>
      </div>
      <div style="height:1px;background:#e4dfd6;margin:4px 0;"></div>
      <div style="display:flex;justify-content:space-between;font-size:1rem;font-weight:700;color:#1a1a18;">
        <span style="font-family:'Fraunces',serif;">Total</span>
        <span id="fc-total" style="font-family:'Fraunces',serif;color:#5c8c6a;font-size:1.15rem;">$0.00</span>
      </div>
    </div>

    {{-- Promo code --}}
    <div style="display:flex;gap:8px;margin-bottom:16px;">
      <input type="text"
             id="fc-promo-input"
             placeholder="Promo code"
             style="
               flex:1;height:38px;
               border:1.5px solid #e4dfd6;border-radius:100px;
               padding:0 16px;font-family:'DM Sans',sans-serif;font-size:.85rem;
               color:#1a1a18;outline:none;background:#f2efe9;
               transition:border-color .2s;
             "
             onfocus="this.style.borderColor='#5c8c6a';this.style.background='#fff';"
             onblur="this.style.borderColor='#e4dfd6';this.style.background='#f2efe9';">
      <button onclick="CartDrawer.applyPromo()"
              style="
                height:38px;padding:0 16px;
                background:#1a1a18;color:#fff;border-radius:100px;
                font-family:'DM Sans',sans-serif;font-size:.8rem;font-weight:600;
                cursor:pointer;transition:background .2s;white-space:nowrap;
              "
              onmouseenter="this.style.background='#5c8c6a'"
              onmouseleave="this.style.background='#1a1a18'">
        Apply
      </button>
    </div>
    <div id="fc-promo-msg" style="font-size:.78rem;margin:-10px 0 12px;display:none;"></div>

    {{-- CTA buttons --}}
    <div style="display:flex;flex-direction:column;gap:8px;">
      <a href=""
         id="fc-checkout-btn"
         style="
           display:flex;align-items:center;justify-content:center;gap:8px;
           height:46px;border-radius:100px;
           background:#5c8c6a;color:#fff;
           font-family:'DM Sans',sans-serif;font-size:.9rem;font-weight:700;
           transition:background .2s,transform .2s;
         "
         onmouseenter="this.style.background='#4a7259';this.style.transform='translateY(-1px)'"
         onmouseleave="this.style.background='#5c8c6a';this.style.transform='translateY(0)'">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        Checkout Securely
      </a>
      <a href="{{ route('cart.index') }}"
         onclick="CartDrawer.close()"
         style="
           display:flex;align-items:center;justify-content:center;height:38px;
           border:1.5px solid #e4dfd6;border-radius:100px;
           font-family:'DM Sans',sans-serif;font-size:.85rem;color:#6b6660;
           transition:border-color .2s,color .2s;
         "
         onmouseenter="this.style.borderColor='#5c8c6a';this.style.color='#5c8c6a'"
         onmouseleave="this.style.borderColor='#e4dfd6';this.style.color='#6b6660'">
        View Full Cart
      </a>
    </div>
  </div>

</aside>

{{-- ── Item template (cloned by JS) ── --}}
<template id="fc-item-tpl">
  <div class="fc-cart-item" data-id="" style="
    display:flex;gap:14px;align-items:flex-start;
    background:#fff;border:1px solid #e4dfd6;border-radius:14px;
    padding:14px;animation:fc-item-in .25s ease both;
  ">
    <a class="fc-item-link" href="#" style="flex-shrink:0;">
      <img class="fc-item-img" src="" alt=""
           style="width:70px;height:70px;object-fit:cover;border-radius:10px;background:#f2efe9;">
    </a>
    <div style="flex:1;min-width:0;">
      <a class="fc-item-link" href="#">
        <p class="fc-item-name" style="
          font-family:'Fraunces',serif;font-size:.88rem;font-weight:600;
          color:#1a1a18;line-height:1.3;margin-bottom:3px;
          white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
        "></p>
      </a>
      <p class="fc-item-variant" style="font-size:.75rem;color:#9e9891;margin-bottom:8px;"></p>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
        {{-- Qty stepper --}}
        <div style="display:flex;align-items:center;gap:0;border:1.5px solid #e4dfd6;border-radius:100px;overflow:hidden;">
          <button class="fc-qty-btn fc-qty-minus"
                  style="width:30px;height:30px;display:flex;align-items:center;justify-content:center;color:#6b6660;cursor:pointer;transition:background .15s;"
                  onmouseenter="this.style.background='#f2efe9'" onmouseleave="this.style.background='transparent'">
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/></svg>
          </button>
          <span class="fc-item-qty" style="min-width:28px;text-align:center;font-size:.85rem;font-weight:600;color:#1a1a18;pointer-events:none;"></span>
          <button class="fc-qty-btn fc-qty-plus"
                  style="width:30px;height:30px;display:flex;align-items:center;justify-content:center;color:#6b6660;cursor:pointer;transition:background .15s;"
                  onmouseenter="this.style.background='#f2efe9'" onmouseleave="this.style.background='transparent'">
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          </button>
        </div>
        {{-- Price --}}
        <span class="fc-item-price" style="font-family:'Fraunces',serif;font-size:.95rem;font-weight:700;color:#5c8c6a;white-space:nowrap;"></span>
      </div>
    </div>
    {{-- Remove --}}
    <button class="fc-item-remove"
            aria-label="Remove item"
            style="
              width:28px;height:28px;border-radius:50%;flex-shrink:0;
              display:flex;align-items:center;justify-content:center;
              color:#9e9891;cursor:pointer;
              transition:background .15s,color .15s;
            "
            onmouseenter="this.style.background='#fef2f2';this.style.color='#b91c1c'"
            onmouseleave="this.style.background='transparent';this.style.color='#9e9891'">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/>
      </svg>
    </button>
  </div>
</template>

{{-- ── Keyframes ── --}}
<style>
@keyframes fc-spin    { to { transform: rotate(360deg); } }
@keyframes fc-item-in { from { opacity:0; transform:translateX(16px); } to { opacity:1; transform:none; } }
</style>

{{-- ── Cart Drawer JS ── --}}
<script>
const CartDrawer = (() => {
  'use strict';

  const FREE_SHIPPING_THRESHOLD = 49;

  const drawer    = document.getElementById('fc-cart-drawer');
  const backdrop  = document.getElementById('fc-cart-backdrop');
  const itemsList = document.getElementById('fc-drawer-items');
  const loading   = document.getElementById('fc-drawer-loading');
  const empty     = document.getElementById('fc-drawer-empty');
  const footer    = document.getElementById('fc-drawer-footer');
  const countBadge= document.getElementById('fc-drawer-count');

  /* header badges (global) */
  const allBadges = () => document.querySelectorAll('.fc-badge');

  let isOpen = false;

  /* ── Open / Close ── */
  function open() {
    drawer.style.transform    = 'translateX(0)';
    backdrop.style.opacity    = '1';
    backdrop.style.pointerEvents = 'auto';
    document.body.style.overflow  = 'hidden';
    drawer.removeAttribute('aria-hidden');
    isOpen = true;
    loadItems();
    // focus close button for accessibility
    setTimeout(() => document.getElementById('fc-cart-close')?.focus(), 350);
  }

  function close() {
    drawer.style.transform       = 'translateX(100%)';
    backdrop.style.opacity       = '0';
    backdrop.style.pointerEvents = 'none';
    document.body.style.overflow = '';
    drawer.setAttribute('aria-hidden', 'true');
    isOpen = false;
  }

  /* ── Fetch items from server ── */
  async function loadItems() {
    showLoading();
    try {
      const res  = await fetch('{{ route("cart.index") }}', {
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': window.csrfToken }
      });
      const data = await res.json();
      render(data);
    } catch {
      showError();
    }
  }

  /* ── Render items ── */
  function render(data) {
    const { items = [], subtotal = 0, total = 0, delivery_fee = 0, count = 0 } = data;

    loading.style.display = 'none';

    if (!items.length) {
      empty.style.display  = 'flex';
      footer.style.display = 'none';
      updateCount(0);
      return;
    }

    empty.style.display  = 'none';
    footer.style.display = 'block';

    // clear old items (keep loading/empty nodes)
    document.querySelectorAll('.fc-cart-item').forEach(el => el.remove());

    const tpl = document.getElementById('fc-item-tpl');
    items.forEach((item, i) => {
      const clone = tpl.content.cloneNode(true);
      const wrap  = clone.querySelector('.fc-cart-item');

      wrap.dataset.id = item.id;
      wrap.style.animationDelay = (i * 40) + 'ms';

      clone.querySelectorAll('.fc-item-link').forEach(a => a.href = item.url ?? '#');
      clone.querySelector('.fc-item-img').src     = item.image ?? '';
      clone.querySelector('.fc-item-img').alt     = item.name;
      clone.querySelector('.fc-item-name').textContent    = item.name;
      clone.querySelector('.fc-item-variant').textContent = item.variant ?? '';
      clone.querySelector('.fc-item-qty').textContent     = item.quantity;
      clone.querySelector('.fc-item-price').textContent   = '$' + (item.line_total ?? 0).toFixed(2);

      clone.querySelector('.fc-qty-minus').addEventListener('click', () => updateQty(item.id, item.quantity - 1));
      clone.querySelector('.fc-qty-plus').addEventListener('click',  () => updateQty(item.id, item.quantity + 1));
      clone.querySelector('.fc-item-remove').addEventListener('click', () => removeItem(item.id));

      itemsList.appendChild(clone);
    });

    // summary
    document.getElementById('fc-subtotal').textContent    = '$' + subtotal.toFixed(2);
    document.getElementById('fc-total').textContent       = '$' + total.toFixed(2);
    document.getElementById('fc-delivery-fee').textContent = delivery_fee > 0
      ? '$' + delivery_fee.toFixed(2) : 'Free';

    updateCount(count);
    updateShippingBar(subtotal);
  }

  /* ── Shipping progress bar ── */
  function updateShippingBar(subtotal) {
    const pct  = Math.min((subtotal / FREE_SHIPPING_THRESHOLD) * 100, 100);
    const left = Math.max(FREE_SHIPPING_THRESHOLD - subtotal, 0).toFixed(2);
    document.getElementById('fc-ship-fill').style.width = pct + '%';
    document.getElementById('fc-ship-msg').textContent  = pct >= 100
      ? '🎉 You have free shipping!'
      : `Add $${left} more for free shipping`;
    document.getElementById('fc-ship-remaining').textContent = pct >= 100 ? '' : `$${subtotal.toFixed(2)} / $${FREE_SHIPPING_THRESHOLD}`;
  }

  /* ── Update qty ── */
  async function updateQty(cartItemId, newQty) {
    if (newQty < 1) { removeItem(cartItemId); return; }
    await apiCall('{{ url("cart/update") }}/' + cartItemId, 'PATCH', { quantity: newQty });
    loadItems();
  }

  /* ── Remove item ── */
  async function removeItem(cartItemId) {
    // Animate out
    const el = itemsList.querySelector(`[data-id="${cartItemId}"]`);
    if (el) {
      el.style.transition = 'opacity .2s,transform .2s';
      el.style.opacity    = '0';
      el.style.transform  = 'translateX(30px)';
      await new Promise(r => setTimeout(r, 200));
    }
    await apiCall('{{ url("cart/remove") }}/' + cartItemId, 'DELETE');
    loadItems();
  }

  /* ── Promo code ── */
  async function applyPromo() {
    const code = document.getElementById('fc-promo-input').value.trim();
    if (!code) return;
    const msg = document.getElementById('fc-promo-msg');
    msg.style.display = 'block';
    try {
      const data = await apiCall('', 'POST', { code });
      msg.style.color = '#5c8c6a';
      msg.textContent = data.message ?? 'Promo applied!';
      loadItems();
    } catch {
      msg.style.color = '#b91c1c';
      msg.textContent = 'Invalid or expired promo code.';
    }
  }

  /* ── Generic API helper ── */
  async function apiCall(url, method, body) {
    const res = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'Accept':       'application/json',
        'X-CSRF-TOKEN': window.csrfToken,
      },
      body: body ? JSON.stringify(body) : undefined,
    });
    return res.json();
  }

  /* ── Update all cart count badges on page ── */
  function updateCount(n) {
    countBadge.textContent = n;
    allBadges().forEach(b => {
      b.textContent = n;
      b.style.display = n > 0 ? 'flex' : 'none';
    });
  }

  function showLoading() {
    document.querySelectorAll('.fc-cart-item').forEach(el => el.remove());
    loading.style.display = 'flex';
    empty.style.display   = 'none';
    footer.style.display  = 'none';
  }

  function showError() {
    loading.innerHTML = '<p style="font-size:.875rem;color:#b91c1c;">Failed to load cart. Please refresh.</p>';
  }

  /* ── Event wiring ── */
  document.getElementById('fc-cart-close').addEventListener('click', close);
  backdrop.addEventListener('click', close);

  // Close on Escape key
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && isOpen) close(); });

  // Wire up all cart icon buttons across the page
  document.querySelectorAll('[data-cart-open]').forEach(btn => btn.addEventListener('click', open));

  // Expose globally so shop JS can call CartDrawer.open() after add-to-cart
  return { open, close, loadItems, applyPromo };
})();
</script>
