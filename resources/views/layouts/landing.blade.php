 <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $metaDesc ?? 'AgriHer — Urban Agrifood Marketplace & Traceability Platform for Women Entrepreneurs' }}">
    <title>@yield('title', 'AgriHer — Urban Agrifood Marketplace')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ═══════════════════════════════════════════════
           DESIGN SYSTEM — CSS CUSTOM PROPERTIES
        ═══════════════════════════════════════════════ */
        :root {
            /* Palette — earth-toned, warm botanical */
            --ink:          #0f1a0f;
            --forest:       #1b4332;
            --canopy:       #2d6a4f;
            --fern:         #52b788;
            --moss:         #95d5b2;
            --mist:         #d8f3dc;
            --parchment:    #f7f3ee;
            --cream:        #fdfaf6;
            --terracotta:   #c1440e;
            --saffron:      #e9a010;
            --gold:         #f4c542;
            --white:        #ffffff;
            --text-body:    #2c3e2c;
            --text-muted:   #607060;
            --text-faint:   #9ab09a;

            /* Shadows */
            --shadow-xs:    0 1px 4px rgba(15,26,15,.06);
            --shadow-sm:    0 4px 16px rgba(15,26,15,.08);
            --shadow-md:    0 12px 40px rgba(15,26,15,.12);
            --shadow-lg:    0 32px 80px rgba(15,26,15,.18);
            --shadow-glow:  0 0 48px rgba(82,183,136,.25);

            /* Radii */
            --r-xs: 6px;
            --r-sm: 12px;
            --r-md: 20px;
            --r-lg: 32px;
            --r-xl: 48px;
            --r-full: 9999px;

            /* Typography */
            --font-display: 'Cormorant Garamond', Georgia, serif;
            --font-body:    'Plus Jakarta Sans', sans-serif;

            /* Transitions */
            --ease:     cubic-bezier(.4,0,.2,1);
            --ease-out: cubic-bezier(0,0,.2,1);
            --t-fast:   160ms;
            --t-base:   280ms;
            --t-slow:   500ms;
        }

        /* ═══ RESET ═══ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; }
        body {
            font-family: var(--font-body);
            font-size: 16px;
            line-height: 1.65;
            color: var(--text-body);
            background: var(--cream);
            overflow-x: hidden;
        }
        img, video { max-width: 100%; display: block; }
        a { text-decoration: none; color: inherit; transition: color var(--t-fast) var(--ease); }
        ul, ol { list-style: none; }
        button { cursor: pointer; border: none; background: none; font-family: inherit; }
        input, textarea { font-family: inherit; }

        /* ═══ UTILITIES ═══ */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 clamp(20px, 5vw, 48px); }
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); }
        .text-center { text-align: center; }

        /* Scroll-reveal */
        [data-reveal] {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .65s var(--ease-out), transform .65s var(--ease-out);
        }
        [data-reveal].revealed { opacity: 1; transform: none; }
        [data-reveal][data-delay="1"] { transition-delay: .08s; }
        [data-reveal][data-delay="2"] { transition-delay: .16s; }
        [data-reveal][data-delay="3"] { transition-delay: .24s; }
        [data-reveal][data-delay="4"] { transition-delay: .32s; }
        [data-reveal][data-delay="5"] { transition-delay: .40s; }

        /* ═══ SECTION LABELS ═══ */
        .section-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--canopy);
            background: var(--mist);
            padding: 6px 18px;
            border-radius: var(--r-full);
            margin-bottom: 18px;
        }
        .section-title {
            font-family: var(--font-display);
            font-size: clamp(2.2rem, 4.5vw, 3.4rem);
            font-weight: 700;
            line-height: 1.1;
            color: var(--forest);
        }
        .section-subtitle {
            font-size: 1.05rem;
            color: var(--text-muted);
            max-width: 540px;
            margin: 16px auto 0;
            line-height: 1.75;
        }

        /* ═══ BUTTON SYSTEM ═══ */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: var(--font-body);
            font-weight: 600;
            font-size: .95rem;
            border-radius: var(--r-full);
            padding: 13px 30px;
            transition: all var(--t-base) var(--ease);
            white-space: nowrap;
            position: relative;
            overflow: hidden;
        }
        .btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0);
            transition: background var(--t-fast);
        }
        .btn:hover::after { background: rgba(255,255,255,.12); }

        .btn-primary {
            background: var(--canopy);
            color: var(--white);
            box-shadow: 0 4px 24px rgba(45,106,79,.35);
        }
        .btn-primary:hover {
            background: var(--forest);
            box-shadow: 0 8px 36px rgba(27,67,50,.45);
            transform: translateY(-2px);
        }
        .btn-ghost-white {
            background: rgba(255,255,255,.14);
            color: var(--white);
            border: 1.5px solid rgba(255,255,255,.35);
            backdrop-filter: blur(12px);
        }
        .btn-ghost-white:hover {
            background: rgba(255,255,255,.25);
            border-color: rgba(255,255,255,.7);
            transform: translateY(-2px);
        }
        .btn-gold {
            background: var(--gold);
            color: var(--forest);
            box-shadow: 0 4px 24px rgba(244,197,66,.4);
        }
        .btn-gold:hover {
            background: var(--saffron);
            box-shadow: 0 8px 36px rgba(233,160,16,.5);
            transform: translateY(-2px);
        }
        .btn-outline-forest {
            border: 2px solid var(--canopy);
            color: var(--canopy);
        }
        .btn-outline-forest:hover {
            background: var(--canopy);
            color: var(--white);
        }
        .btn-lg { padding: 16px 40px; font-size: 1rem; }
        .btn-sm { padding: 9px 22px; font-size: .85rem; }
    </style>
    @yield('page-styles')
</head>
<body>
    @include('components.navbar')

    <main id="main-content">
        @yield('content')
    </main>

    @include('components.footer')

    <script>
        /* ═══ GLOBAL SCROLL REVEAL ═══ */
        (function() {
            const io = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('revealed');
                        io.unobserve(e.target);
                    }
                });
            }, { threshold: .1, rootMargin: '0px 0px -40px 0px' });
            document.querySelectorAll('[data-reveal]').forEach(el => io.observe(el));
        })();
    </script>
    @yield('page-scripts')
</body>
</html>
