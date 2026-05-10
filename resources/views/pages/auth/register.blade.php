<?php
namespace App\Livewire\Auth;
use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class Register extends Component
{
    public $name, $email, $password, $password_confirmation, $role;

    public function register()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:buyer,farmer',
        ]);

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'password' => Hash::make($this->password),
        ]);

        return redirect()->route('login');
    }

    public function render()
    {
        return view('pages.auth.register');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Create Account — AgriHer</title>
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

        /* ── Layout ── */
        .auth-bg {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* Left panel */
        .auth-panel-left {
            position: relative; overflow: hidden;
            background: linear-gradient(160deg, #0d230d 0%, #152815 50%, #0b1a0b 100%);
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 3rem;
        }
        .auth-panel-left::before {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 30% 70%, rgba(76,175,80,0.1) 0%, transparent 70%),
                radial-gradient(ellipse 50% 40% at 70% 20%, rgba(212,160,23,0.06) 0%, transparent 60%);
            pointer-events: none;
        }

        .leaf-grid { position: absolute; inset: 0; overflow: hidden; pointer-events: none; }
        .leaf {
            position: absolute; width: 1px;
            background: linear-gradient(to bottom, transparent, rgba(76,175,80,0.3), transparent);
            animation: leaffall linear infinite;
        }
        @keyframes leaffall {
            0%   { transform: translateY(-100px) rotate(var(--rot)); opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 0.6; }
            100% { transform: translateY(110vh) rotate(calc(var(--rot)+45deg)); opacity: 0; }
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
        .left-heading {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.5rem, 2.3vw, 2rem);
            color: #c8e6c9; line-height: 1.35; margin-bottom: 1.5rem;
        }
        .left-heading em { color: var(--green-lt); font-style: normal; }

        /* Benefits list */
        .benefits-list { display: flex; flex-direction: column; gap: .85rem; }
        .benefit {
            display: flex; align-items: flex-start; gap: .75rem;
        }
        .benefit-icon {
            width: 34px; height: 34px; border-radius: 8px;
            background: rgba(76,175,80,0.12); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            font-size: .95rem; flex-shrink: 0; margin-top: .1rem;
        }
        .benefit-text { font-size: .85rem; color: #a5c8a5; line-height: 1.45; }
        .benefit-text strong { color: var(--text); font-weight: 600; display: block; font-size: .88rem; }

        /* Testimonial */
        .left-testimonial {
            position: relative; z-index: 2;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem 1.5rem;
            backdrop-filter: blur(12px);
        }
        .testimonial-text {
            font-style: italic; font-size: .9rem;
            color: #c8e6c9; line-height: 1.55; margin-bottom: .85rem;
        }
        .testimonial-author { display: flex; align-items: center; gap: .6rem; }
        .testimonial-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, var(--green), #1b5e20);
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem; font-weight: 700; color: #fff;
        }
        .testimonial-name { font-size: .8rem; font-weight: 600; color: var(--text); }
        .testimonial-role { font-size: .72rem; color: var(--muted); }
        .testimonial-stars { margin-left: auto; color: var(--gold); font-size: .8rem; }

        /* ── Right panel ── */
        .auth-panel-right {
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 3rem 2rem;
            background: var(--bg);
            overflow-y: auto;
            position: relative;
        }
        .auth-panel-right::before {
            content: ''; position: absolute;
            top: 0; bottom: 0; left: 0; width: 1px;
            background: linear-gradient(to bottom, transparent, var(--border), transparent);
        }

        .auth-card {
            width: 100%; max-width: 440px;
            animation: fadeUp .5s ease both;
        }
        @keyframes fadeUp {
            from { opacity:0; transform: translateY(20px); }
            to   { opacity:1; transform: translateY(0); }
        }

        .auth-card-header { margin-bottom: 1.75rem; }
        .auth-card-eyebrow {
            font-size: .7rem; letter-spacing: .18em; text-transform: uppercase;
            color: var(--green-lt); margin-bottom: .6rem;
            display: flex; align-items: center; gap: .5rem;
        }
        .auth-card-eyebrow::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        .auth-card-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem; font-weight: 700; color: #fff; line-height: 1.2;
        }
        .auth-card-sub { font-size: .875rem; color: var(--muted); margin-top: .4rem; }
        .auth-card-sub a { color: var(--green-lt); text-decoration: none; font-weight: 500; }
        .auth-card-sub a:hover { text-decoration: underline; }

        /* ── Role selector ── */
        .role-selector { display: grid; grid-template-columns: 1fr 1fr; gap: .6rem; margin-bottom: .25rem; }
        .role-option { position: relative; }
        .role-option input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
        .role-label {
            display: flex; flex-direction: column; align-items: center; gap: .35rem;
            padding: .85rem .5rem;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-sm); cursor: pointer;
            transition: border-color .2s, background .2s;
            text-align: center;
        }
        .role-option input:checked + .role-label {
            border-color: var(--green); background: rgba(76,175,80,0.08);
        }
        .role-icon { font-size: 1.4rem; }
        .role-name { font-size: .82rem; font-weight: 600; color: var(--text); }
        .role-desc { font-size: .7rem; color: var(--muted); }

        /* ── Form ── */
        .auth-form { display: flex; flex-direction: column; gap: 1rem; }

        .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }

        .form-group { display: flex; flex-direction: column; gap: .35rem; }
        .form-label { font-size: .78rem; font-weight: 500; color: #a5c8a5; letter-spacing: .03em; }
        .form-input-wrap { position: relative; }
        .form-icon {
            position: absolute; left: .9rem; top: 50%; transform: translateY(-50%);
            color: var(--muted); pointer-events: none; display: flex; align-items: center;
        }
        .form-input {
            width: 100%; padding: .72rem .9rem .72rem 2.5rem;
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-sm); color: var(--text);
            font-size: .88rem; font-family: 'DM Sans', sans-serif;
            outline: none; transition: border-color .2s, background .2s, box-shadow .2s;
        }
        .form-input::placeholder { color: var(--muted); }
        .form-input:focus {
            border-color: var(--green); background: var(--surface2);
            box-shadow: 0 0 0 3px rgba(76,175,80,0.12);
        }
        .form-input.error { border-color: var(--error); }
        .form-input.no-icon { padding-left: .9rem; }

        .pw-toggle {
            position: absolute; right: .9rem; top: 50%; transform: translateY(-50%);
            background: none; border: none; color: var(--muted); cursor: pointer;
            display: flex; align-items: center; transition: color .2s;
        }
        .pw-toggle:hover { color: var(--green-lt); }

        /* Password strength */
        .pw-strength { margin-top: .35rem; }
        .pw-strength-bar {
            height: 3px; border-radius: 99px;
            background: var(--surface2); overflow: hidden;
        }
        .pw-strength-fill {
            height: 100%; border-radius: 99px;
            width: 0; transition: width .3s, background .3s;
        }
        .pw-strength-text { font-size: .7rem; color: var(--muted); margin-top: .25rem; }

        /* Terms checkbox */
        .form-terms {
            display: flex; align-items: flex-start; gap: .6rem;
            font-size: .8rem; color: var(--muted); cursor: pointer;
        }
        .form-terms input[type="checkbox"] {
            margin-top: .15rem; accent-color: var(--green); flex-shrink: 0; cursor: pointer;
        }
        .form-terms a { color: var(--green-lt); text-decoration: none; }
        .form-terms a:hover { text-decoration: underline; }

        .form-error { font-size: .75rem; color: var(--error); margin-top: .15rem; }

        .btn-primary {
            padding: .85rem 1.5rem;
            background: linear-gradient(135deg, var(--green) 0%, #388E3C 100%);
            color: #fff; border: none; border-radius: var(--radius-sm);
            font-size: .95rem; font-weight: 600; font-family: 'DM Sans', sans-serif;
            cursor: pointer; width: 100%;
            transition: opacity .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 4px 20px rgba(76,175,80,0.3);
            display: flex; align-items: center; justify-content: center; gap: .5rem;
        }
        .btn-primary:hover { opacity:.9; transform:translateY(-1px); box-shadow:0 6px 28px rgba(76,175,80,0.4); }
        .btn-primary:active { transform:translateY(0); }

        .auth-divider {
            display: flex; align-items: center; gap: .75rem;
            font-size: .75rem; color: var(--muted); margin: .1rem 0;
        }
        .auth-divider::before, .auth-divider::after { content:''; flex:1; height:1px; background:var(--border); }

        .btn-social {
            display:flex; align-items:center; justify-content:center; gap:.6rem;
            padding:.7rem 1rem;
            background:var(--surface); border:1px solid var(--border);
            border-radius:var(--radius-sm); color:var(--text);
            font-size:.85rem; font-weight:500; font-family:'DM Sans',sans-serif;
            cursor:pointer; width:100%; text-decoration:none;
            transition: border-color .2s, background .2s;
        }
        .btn-social:hover { border-color:var(--border-focus); background:var(--surface2); }

        .auth-alert {
            padding:.75rem 1rem; margin-bottom:1rem;
            background:rgba(239,83,80,0.1); border:1px solid rgba(239,83,80,0.35);
            border-radius:var(--radius-sm); font-size:.82rem; color:#ef9a9a;
        }

        @media (max-width: 768px) {
            .auth-bg { grid-template-columns: 1fr; }
            .auth-panel-left { display: none; }
            .auth-panel-right::before { display: none; }
            .form-row-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="auth-bg">

    {{-- ══════════ LEFT PANEL ══════════ --}}
    <div class="auth-panel-left">
        <div class="leaf-grid" id="leafGrid"></div>

        <div class="left-logo">
            <a href="{{ url('/') }}">
                <div class="logo-icon">🌿</div>
                <span class="logo-name">AgriHer</span>
            </a>
        </div>

        <div class="left-content">
            <h2 class="left-heading">
                Join <em>2,400+</em> women<br>
                growing East Africa's<br>
                <em>urban food future</em>
            </h2>

            <div class="benefits-list">
                <div class="benefit">
                    <div class="benefit-icon">🌱</div>
                    <div class="benefit-text">
                        <strong>Sell directly to conscious buyers</strong>
                        No middlemen. Keep more of what you earn.
                    </div>
                </div>
                <div class="benefit">
                    <div class="benefit-icon">🔍</div>
                    <div class="benefit-text">
                        <strong>Full supply-chain transparency</strong>
                        Every product traced from plot to plate.
                    </div>
                </div>
                <div class="benefit">
                    <div class="benefit-icon">📦</div>
                    <div class="benefit-text">
                        <strong>Logistics & delivery handled</strong>
                        We coordinate transit so you can focus on farming.
                    </div>
                </div>
                <div class="benefit">
                    <div class="benefit-icon">🏆</div>
                    <div class="benefit-text">
                        <strong>Organic certification support</strong>
                        Get verified and earn buyer trust instantly.
                    </div>
                </div>
            </div>
        </div>

        <div class="left-testimonial">
            <p class="testimonial-text">
                "Since joining AgriHer, my monthly income doubled.
                The traceability feature means buyers trust me — and pay premium prices."
            </p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">MG</div>
                <div>
                    <p class="testimonial-name">Mama Grace</p>
                    <p class="testimonial-role">Urban Farmer · Kinondoni</p>
                </div>
                <div class="testimonial-stars">★★★★★</div>
            </div>
        </div>

    </div>

    {{-- ══════════ RIGHT FORM PANEL ══════════ --}}
    <div class="auth-panel-right">
        <div class="auth-card">

            <div class="auth-card-header">
                <p class="auth-card-eyebrow">Get started free</p>
                <h1 class="auth-card-title">Create your<br>AgriHer account</h1>
                <p class="auth-card-sub">
                    Already have an account?
                    <a href="{{ route('login') }}">Sign in →</a>
                </p>
            </div>

            @if($errors->any())
                <div class="auth-alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf

                {{-- Role selector --}}
                <div class="form-group">
                    <label class="form-label">I am joining as…</label>
                    <div class="role-selector">
                        <div class="role-option">
                            <input type="radio" name="role" id="role_farmer" value="farmer"
                                   {{ old('role', 'farmer') === 'farmer' ? 'checked' : '' }}>
                            <label class="role-label" for="role_farmer">
                                <span class="role-icon">🌱</span>
                                <span class="role-name">Farmer</span>
                                <span class="role-desc">I grow & sell produce</span>
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" name="role" id="role_buyer" value="buyer"
                                   {{ old('role') === 'buyer' ? 'checked' : '' }}>
                            <label class="role-label" for="role_buyer">
                                <span class="role-icon">🛒</span>
                                <span class="role-name">Buyer</span>
                                <span class="role-desc">I buy fresh produce</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Name row --}}
                <div class="form-group">
                    <div class="form-group">
                        <label class="form-label" for="name">Full name</label>
                        <div class="form-input-wrap">
                            <span class="form-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </span>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Grace" required
                                   class="form-input @error('name') error @enderror"/>
                        </div>
                        @error('name') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                {{--  <div class="form-group">
                        <label class="form-label" for="last_name">Last name</label>
                        <div class="form-input-wrap">
                            <span class="form-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </span>
                            <input type="text" id="last_name" name="last_name"
                                   value="{{ old('last_name') }}"
                                   placeholder="Mama" required
                                   class="form-input @error('last_name') error @enderror"/>
                        </div>
                        @error('last_name') <span class="form-error">{{ $message }}</span> @enderror
                    </div>--}}
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <div class="form-input-wrap">
                        <span class="form-icon">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="you@example.com" required autocomplete="email"
                               class="form-input @error('email') error @enderror"/>
                    </div>
                    @error('email') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Phone (optional) --}}
              

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="form-input-wrap">
                        <span class="form-icon">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password"
                               placeholder="Min. 8 characters" required autocomplete="new-password"
                               oninput="updateStrength(this.value)"
                               class="form-input @error('password') error @enderror"/>
                        <button type="button" class="pw-toggle" onclick="togglePw('password', this)">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="pw-strength">
                        <div class="pw-strength-bar">
                            <div class="pw-strength-fill" id="pwFill"></div>
                        </div>
                        <p class="pw-strength-text" id="pwText">Enter a password</p>
                    </div>
                    @error('password') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Confirm password --}}
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirm password</label>
                    <div class="form-input-wrap">
                        <span class="form-icon">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </span>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Repeat your password" required autocomplete="new-password"
                               class="form-input"/>
                        <button type="button" class="pw-toggle" onclick="togglePw('password_confirmation', this)">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>
                  <div class="form-group">
                    <label class="form-label" for="phone">Phone number <span style="color:var(--muted);font-weight:400">(optional)</span></label>
                    <div class="form-input-wrap">
                        <span class="form-icon">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </span>
                        <input type="tel" id="phone" name="phone"
                               value="{{ old('phone') }}"
                               placeholder="+255 712 000 000"
                               class="form-input"/>
                    </div>
                </div>

                {{-- Terms --}}
                <label class="form-terms">
                    <input type="checkbox" name="terms" required {{ old('terms') ? 'checked' : '' }}>
                    I agree to AgriHer's
                    <a href="{{ url('/terms') }}" target="_blank">Terms of Service</a>
                    and
                    <a href="{{ url('/privacy') }}" target="_blank">Privacy Policy</a>
                </label>
                @error('terms') <span class="form-error">{{ $message }}</span> @enderror

                {{-- Submit --}}
                <button type="submit" class="btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Create Free Account
                </button>

                <div class="auth-divider">or sign up with</div>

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

function updateStrength(val) {
    const fill = document.getElementById('pwFill');
    const text = document.getElementById('pwText');
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
        { w: '0%',   c: 'transparent', t: 'Enter a password' },
        { w: '25%',  c: '#ef5350',     t: 'Weak' },
        { w: '50%',  c: '#FFA726',     t: 'Fair' },
        { w: '75%',  c: '#CDDC39',     t: 'Good' },
        { w: '100%', c: '#4caf50',     t: 'Strong ✓' },
    ];
    const lvl = val.length === 0 ? levels[0] : levels[score];
    fill.style.width = lvl.w;
    fill.style.background = lvl.c;
    text.textContent = lvl.t;
    text.style.color = lvl.c === 'transparent' ? 'var(--muted)' : lvl.c;
}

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
        line.style.cssText = `left:${left}%;height:${height}px;animation-duration:${dur}s;animation-delay:${delay}s;--rot:${rot}deg;opacity:${0.2+Math.random()*0.5};`;
        grid.appendChild(line);
    }
})();
</script>

</body>
</html>
