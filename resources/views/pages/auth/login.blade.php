<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sign In — AgriHer</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:          #0b1a0b;
            --surface:     #142214;
            --surface2:    #1c2e1c;
            --border:      rgba(76,175,80,0.18);
            --border-focus:rgba(76,175,80,0.6);
            --green:       #4caf50;
            --green-lt:    #8BC34A;
            --gold:        #D4A017;
            --text:        #e8f5e9;
            --muted:       #6a8a6a;
            --error:       #ef5350;
            --radius:      16px;
            --radius-sm:   10px;
        }

        html, body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        /* ── Background ── */
        .auth-bg {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
        }

        /* Left panel — decorative */
        .auth-panel-left {
            position: relative;
            overflow: hidden;
            background: linear-gradient(160deg, #0d230d 0%, #152815 50%, #0b1a0b 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
        }

        .auth-panel-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 80%, rgba(76,175,80,0.12) 0%, transparent 70%),
                radial-gradient(ellipse 50% 40% at 80% 20%, rgba(139,195,74,0.08) 0%, transparent 60%);
            pointer-events: none;
        }

        /* Animated leaf grid */
        .leaf-grid {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
        }
        .leaf {
            position: absolute;
            width: 1px;
            background: linear-gradient(to bottom, transparent, rgba(76,175,80,0.3), transparent);
            animation: leaffall linear infinite;
        }
        @keyframes leaffall {
            0%   { transform: translateY(-100px) rotate(var(--rot)); opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 0.6; }
            100% { transform: translateY(110vh) rotate(calc(var(--rot) + 45deg)); opacity: 0; }
        }

        .left-logo { position: relative; z-index: 2; }
        .left-logo a {
            display: flex; align-items: center; gap: .6rem;
            text-decoration: none; color: var(--text);
        }
        .logo-icon {
            width: 40px; height: 40px; border-radius: 50%;
            background: linear-gradient(135deg, var(--green), var(--green-lt));
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }
        .logo-name { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; }

        .left-content { position: relative; z-index: 2; }
        .left-quote {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.6rem, 2.5vw, 2.2rem);
            font-style: italic;
            line-height: 1.35;
            color: #c8e6c9;
            margin-bottom: 1.5rem;
        }
        .left-quote em { color: var(--green-lt); font-style: normal; }

        .left-stats {
            display: flex;
            gap: 1.5rem;
            margin-top: 1rem;
        }
        .left-stat {}
        .left-stat-num { display: block; font-size: 1.5rem; font-weight: 700; color: var(--gold); }
        .left-stat-lbl { font-size: .72rem; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); }

        /* Trace journey card on left */
        .left-journey {
            position: relative; z-index: 2;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem 1.5rem;
            backdrop-filter: blur(12px);
        }
        .journey-label {
            font-size: .65rem; letter-spacing: .15em; text-transform: uppercase;
            color: var(--green-lt); margin-bottom: 1rem;
            display: flex; align-items: center; gap: .4rem;
        }
        .journey-label::before {
            content: '';
            width: 6px; height: 6px; border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 8px var(--green);
            animation: pulse 2s infinite;
        }
        @keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:.4;} }

        .journey-step {
            display: flex; align-items: center; gap: .75rem;
            padding: .5rem 0;
            border-bottom: 1px solid var(--border);
        }
        .journey-step:last-child { border-bottom: none; }
        .journey-dot {
            width: 30px; height: 30px; border-radius: 50%;
            background: var(--surface2); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem; flex-shrink: 0;
        }
        .journey-dot.done { background: rgba(76,175,80,0.15); border-color: var(--green); }
        .journey-dot.moving { background: rgba(212,160,23,0.15); border-color: var(--gold); }
        .journey-text { flex: 1; }
        .journey-title { font-size: .8rem; font-weight: 500; color: var(--text); }
        .journey-sub { font-size: .7rem; color: var(--muted); }
        .journey-check { font-size: .7rem; color: var(--green); font-weight: 600; }

        /* ── Right panel — form ── */
        .auth-panel-right {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            background: var(--bg);
            position: relative;
        }

        .auth-panel-right::before {
            content: '';
            position: absolute;
            top: 0; bottom: 0; left: 0;
            width: 1px;
            background: linear-gradient(to bottom, transparent, var(--border), transparent);
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            animation: fadeUp .5s ease both;
        }
        @keyframes fadeUp {
            from { opacity:0; transform: translateY(20px); }
            to   { opacity:1; transform: translateY(0); }
        }

        .auth-card-header { margin-bottom: 2rem; }
        .auth-card-eyebrow {
            font-size: .7rem; letter-spacing: .18em; text-transform: uppercase;
            color: var(--green-lt); margin-bottom: .6rem;
            display: flex; align-items: center; gap: .5rem;
        }
        .auth-card-eyebrow::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }
        .auth-card-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem; font-weight: 700; color: #fff;
            line-height: 1.2;
        }
        .auth-card-sub { font-size: .875rem; color: var(--muted); margin-top: .4rem; }
        .auth-card-sub a { color: var(--green-lt); text-decoration: none; font-weight: 500; }
        .auth-card-sub a:hover { text-decoration: underline; }

        /* ── Form ── */
        .auth-form { display: flex; flex-direction: column; gap: 1.1rem; }

        .form-group { display: flex; flex-direction: column; gap: .4rem; }
        .form-label {
            font-size: .78rem; font-weight: 500; color: #a5c8a5;
            letter-spacing: .03em;
        }
        .form-input-wrap { position: relative; }
        .form-icon {
            position: absolute; left: .9rem; top: 50%; transform: translateY(-50%);
            color: var(--muted); pointer-events: none;
            display: flex; align-items: center;
        }
        .form-input {
            width: 100%; padding: .75rem .9rem .75rem 2.5rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--text); font-size: .9rem;
            font-family: 'DM Sans', sans-serif;
            outline: none; transition: border-color .2s, background .2s, box-shadow .2s;
        }
        .form-input::placeholder { color: var(--muted); }
        .form-input:focus {
            border-color: var(--green);
            background: var(--surface2);
            box-shadow: 0 0 0 3px rgba(76,175,80,0.12);
        }
        .form-input.error { border-color: var(--error); }

        /* Password toggle */
        .pw-toggle {
            position: absolute; right: .9rem; top: 50%; transform: translateY(-50%);
            background: none; border: none; color: var(--muted); cursor: pointer;
            display: flex; align-items: center; transition: color .2s;
        }
        .pw-toggle:hover { color: var(--green-lt); }

        /* Remember / forgot row */
        .form-row {
            display: flex; align-items: center; justify-content: space-between;
            font-size: .8rem;
        }
        .form-check {
            display: flex; align-items: center; gap: .5rem; cursor: pointer;
            color: var(--muted);
        }
        .form-check input[type="checkbox"] {
            width: 15px; height: 15px; accent-color: var(--green);
            cursor: pointer;
        }
        .form-link { color: var(--green-lt); text-decoration: none; font-weight: 500; }
        .form-link:hover { text-decoration: underline; }

        /* Error text */
        .form-error { font-size: .75rem; color: var(--error); margin-top: .2rem; }

        /* Submit button */
        .btn-primary {
            padding: .85rem 1.5rem;
            background: linear-gradient(135deg, var(--green) 0%, #388E3C 100%);
            color: #fff; border: none; border-radius: var(--radius-sm);
            font-size: .95rem; font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer; width: 100%;
            transition: opacity .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 4px 20px rgba(76,175,80,0.3);
            display: flex; align-items: center; justify-content: center; gap: .5rem;
        }
        .btn-primary:hover {
            opacity: .9; transform: translateY(-1px);
            box-shadow: 0 6px 28px rgba(76,175,80,0.4);
        }
        .btn-primary:active { transform: translateY(0); }

        /* Divider */
        .auth-divider {
            display: flex; align-items: center; gap: .75rem;
            font-size: .75rem; color: var(--muted); margin: .25rem 0;
        }
        .auth-divider::before, .auth-divider::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }

        /* Social buttons */
        .btn-social {
            display: flex; align-items: center; justify-content: center; gap: .6rem;
            padding: .7rem 1rem;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-sm); color: var(--text);
            font-size: .85rem; font-weight: 500; font-family: 'DM Sans', sans-serif;
            cursor: pointer; width: 100%; text-decoration: none;
            transition: border-color .2s, background .2s;
        }
        .btn-social:hover { border-color: var(--border-focus); background: var(--surface2); }

        /* Alert box */
        .auth-alert {
            padding: .75rem 1rem;
            background: rgba(239,83,80,0.1);
            border: 1px solid rgba(239,83,80,0.35);
            border-radius: var(--radius-sm);
            font-size: .82rem; color: #ef9a9a;
        }

        /* ── Mobile ── */
        @media (max-width: 768px) {
            .auth-bg { grid-template-columns: 1fr; }
            .auth-panel-left { display: none; }
            .auth-panel-right::before { display: none; }
        }
    </style>
</head>
<body>

<div class="auth-bg">

    {{-- ══════════ LEFT DECORATIVE PANEL ══════════ --}}
    <div class="auth-panel-left">

        {{-- Animated lines --}}
        <div class="leaf-grid" id="leafGrid"></div>

        {{-- Logo --}}
        <div class="left-logo">
            <a href="{{ url('/') }}">
                <div class="logo-icon">🌿</div>
                <span class="logo-name">AgriHer</span>
            </a>
        </div>

        {{-- Quote --}}
        <div class="left-content">
            <p class="left-quote">
                "Growing <em>food</em> is growing<br>
                <em>community</em>."
            </p>
            <div class="left-stats">
                <div class="left-stat">
                    <span class="left-stat-num">2,400+</span>
                    <span class="left-stat-lbl">Women Enrolled</span>
                </div>
                <div class="left-stat">
                    <span class="left-stat-num">18</span>
                    <span class="left-stat-lbl">Urban Zones</span>
                </div>
                <div class="left-stat">
                    <span class="left-stat-num">100%</span>
                    <span class="left-stat-lbl">Traced</span>
                </div>
            </div>
        </div>

        {{-- Journey widget --}}
        <div class="left-journey">
            <p class="journey-label">🌿 Live Product Journey</p>
            <div class="journey-step">
                <div class="journey-dot done">🌱</div>
                <div class="journey-text">
                    <p class="journey-title">Mama Grace's Plot, Kinondoni</p>
                    <p class="journey-sub">Step 1 · Origin</p>
                </div>
                <span class="journey-check">✓</span>
            </div>
            <div class="journey-step">
                <div class="journey-dot done">✅</div>
                <div class="journey-text">
                    <p class="journey-title">Certified Organic</p>
                    <p class="journey-sub">Step 2 · Verified</p>
                </div>
                <span class="journey-check">✓</span>
            </div>
            <div class="journey-step">
                <div class="journey-dot moving">🚛</div>
                <div class="journey-text">
                    <p class="journey-title">Est. delivery today, 3:00 PM</p>
                    <p class="journey-sub">Step 3 · In Transit</p>
                </div>
            </div>
        </div>

    </div>

    {{-- ══════════ RIGHT FORM PANEL ══════════ --}}
    <div class="auth-panel-right">
        <div class="auth-card">

            <div class="auth-card-header">
                <p class="auth-card-eyebrow">Welcome back</p>
                <h1 class="auth-card-title">Sign in to<br>AgriHer</h1>
                <p class="auth-card-sub">
                    New to AgriHer?
                    <a href="{{ route('register') }}">Create a free account →</a>
                </p>
            </div>

            {{-- Session errors --}}
            @if($errors->any())
                <div class="auth-alert" style="margin-bottom:1rem">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('status'))
                <div class="auth-alert" style="margin-bottom:1rem; background:rgba(76,175,80,0.1); border-color:rgba(76,175,80,0.35); color:#a5d6a7;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <div class="form-input-wrap">
                        <span class="form-icon">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input
                            type="email" id="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            autocomplete="email"
                            class="form-input @error('email') error @enderror"
                            required autofocus
                        />
                    </div>
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="form-input-wrap">
                        <span class="form-icon">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input
                            type="password" id="password" name="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            class="form-input @error('password') error @enderror"
                            required
                        />
                        <button type="button" class="pw-toggle" onclick="togglePw('password', this)" aria-label="Show password">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Remember / Forgot --}}
                <div class="form-row">
                    <label class="form-check">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Remember me
                    </label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="form-link">Forgot password?</a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Sign In
                </button>

                <div class="auth-divider">or continue with</div>

                {{-- Google social (optional — wire up with Socialite) --}}
                <a href="{{ url('/auth/google') }}" class="btn-social">
                    <svg width="18" height="18" viewBox="0 0 48 48">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    Continue with Google
                </a>

            </form>

        </div>
    </div>
</div>

<script>
function togglePw(id, btn) {
    const input = document.getElementById(id);
    const isText = input.type === 'text';
    input.type = isText ? 'password' : 'text';
    btn.style.color = isText ? '' : 'var(--green-lt)';
}

// Generate animated vertical lines in left panel
(function() {
    const grid = document.getElementById('leafGrid');
    if (!grid) return;
    for (let i = 0; i < 18; i++) {
        const line = document.createElement('div');
        line.className = 'leaf';
        const left = Math.random() * 100;
        const height = 40 + Math.random() * 120;
        const dur = 6 + Math.random() * 8;
        const delay = -Math.random() * 12;
        const rot = (Math.random() - 0.5) * 20;
        line.style.cssText = `
            left: ${left}%;
            height: ${height}px;
            animation-duration: ${dur}s;
            animation-delay: ${delay}s;
            --rot: ${rot}deg;
            opacity: ${0.2 + Math.random() * 0.5};
        `;
        grid.appendChild(line);
    }
})();
</script>

</body>
</html>
