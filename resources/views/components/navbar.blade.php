{{-- resources/views/components/navbar.blade.php --}}
<header class="site-header" id="site-header">
    <nav class="navbar" aria-label="Main navigation">
        <div class="container navbar__inner">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="navbar__logo" aria-label="AgriHer Home">
               <div class="logo-icon">🌿</div>
                <span class="logo-text">Agri<strong>Her</strong></span>
            </a>

            {{-- Desktop nav links --}}
            <ul class="navbar__links" id="navbar-links" role="list">
                <li><a href="#features"     class="navbar__link">Features</a></li>
                <li><a href="{{ route('dashboard') }}" class="navbar__link">buyer</a></li>
                <li><a href="{{ route('products.shop') }}" class="navbar__link">Products</a></li>
                <li><a href="#testimonials" class="navbar__link">Stories</a></li>
                <li><a href="#contact"      class="navbar__link">Contact</a></li>
                 <li><a href="#about"      class="navbar__link">About</a></li>
                </li>
            </ul>

            {{-- Actions --}}
            <div class="navbar__actions">
                <a href="{{ route('login') }}" class="btn btn-sm navbar__login">Sign In</a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-primary navbar__cta">Join Free</a>
            </div>

            {{-- Mobile hamburger --}}
            <button class="navbar__burger" id="navbar-burger"
                    aria-controls="navbar-links"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>
    </nav>
</header>

<style>
.site-header {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 900;
    transition: background var(--t-base) var(--ease),
                box-shadow var(--t-base) var(--ease);
}
.site-header.scrolled {
    background: rgba(253,250,246,.96);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    box-shadow: var(--shadow-sm);
}
.navbar__inner {
    display: flex;
    align-items: center;
    height: 70px;
    gap: 32px;
}
.navbar__logo {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
    color: var(--white);
    transition: color var(--t-fast);
}
.site-header.scrolled .navbar__logo { color: var(--forest); }
.logo-text {
    font-family: var(--font-display);
    font-size: 1.45rem;
    font-weight: 400;
    letter-spacing: -.01em;
}
.logo-text strong { font-weight: 700; }
.navbar__links {
    display: flex;
    align-items: center;
    gap: 36px;
    flex: 1;
    justify-content: center;
}
.navbar__link {
    font-size: .9rem;
    font-weight: 500;
    color: rgba(255,255,255,.8);
    position: relative;
    transition: color var(--t-fast);
}
.site-header.scrolled .navbar__link { color: var(--text-muted); }
.navbar__link::after {
    content: '';
    position: absolute;
    bottom: -3px; left: 0; right: 0;
    height: 1.5px;
    background: var(--fern);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform var(--t-base) var(--ease);
}
.navbar__link:hover { color: var(--white); }
.site-header.scrolled .navbar__link:hover { color: var(--canopy); }
.navbar__link:hover::after { transform: scaleX(1); }
.navbar__actions {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-left: auto;
}
.navbar__login {
    color: rgba(255,255,255,.85);
    font-weight: 500;
}
.site-header.scrolled .navbar__login { color: var(--text-muted); }
.navbar__login:hover { color: var(--white); }
.site-header.scrolled .navbar__login:hover { color: var(--canopy); }
.navbar__burger {
    display: none;
    flex-direction: column;
    gap: 5px;
    padding: 6px;
    margin-left: 12px;
}
.navbar__burger span {
    display: block;
    width: 22px; height: 2px;
    background: var(--white);
    border-radius: 2px;
    transition: all var(--t-base) var(--ease);
}
.site-header.scrolled .navbar__burger span { background: var(--forest); }
.navbar__burger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.navbar__burger.open span:nth-child(2) { opacity: 0; transform: scaleX(0); }
.navbar__burger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

@media (max-width: 768px) {
    .navbar__burger { display: flex; }
    .navbar__links {
        position: fixed;
        inset: 0;
        background: var(--forest);
        flex-direction: column;
        justify-content: center;
        gap: 0;
        opacity: 0;
        pointer-events: none;
        transition: opacity var(--t-base) var(--ease);
        z-index: 800;
    }
    .navbar__links.open { opacity: 1; pointer-events: auto; }
    .navbar__link {
        display: block;
        padding: 18px 40px;
        font-size: 1.3rem;
        color: rgba(255,255,255,.7);
        width: 100%;
        text-align: center;
    }
    .navbar__link:hover { color: var(--white); }
    .navbar__actions { display: none; }
}
</style>

<script>
(function(){
    const header = document.getElementById('site-header');
    const burger = document.getElementById('navbar-burger');
    const links  = document.getElementById('navbar-links');

    /* Scroll state */
    function updateHeader() {
        header.classList.toggle('scrolled', window.scrollY > 50);
    }
    window.addEventListener('scroll', updateHeader, { passive: true });
    updateHeader();

    /* Mobile toggle */
    burger.addEventListener('click', () => {
        const open = burger.classList.toggle('open');
        links.classList.toggle('open', open);
        burger.setAttribute('aria-expanded', open);
        document.body.style.overflow = open ? 'hidden' : '';
    });

    /* Close on link click */
    links.querySelectorAll('.navbar__link').forEach(a => {
        a.addEventListener('click', () => {
            burger.classList.remove('open');
            links.classList.remove('open');
            burger.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        });
    });
})();
</script>
