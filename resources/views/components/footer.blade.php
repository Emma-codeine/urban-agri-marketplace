{{-- resources/views/components/footer.blade.php --}}
<footer class="site-footer" aria-label="Site footer">
    <div class="footer-top">
        <div class="container footer-top__inner">

            {{-- Brand column --}}
            <div class="footer-col footer-col--brand">
                <div class="footer-logo">
                    <svg width="28" height="28" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <circle cx="16" cy="16" r="14" fill="#52b788"/>
                        <path d="M16 8c0 0-6 5-6 10a6 6 0 0012 0c0-5-6-10-6-10z" fill="rgba(255,255,255,.3)"/>
                        <path d="M16 12v10M13 16l3-4 3 4" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Agri<strong>Her</strong></span>
                </div>
                <p>Transparent, traceable, and fair — a marketplace built by and for women in urban agriculture across East Africa.</p>
                <div class="footer-social" aria-label="Social media links">
                    <a href="#" aria-label="Instagram" class="social-btn">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="#" aria-label="X / Twitter" class="social-btn">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="#" aria-label="WhatsApp" class="social-btn">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                    <a href="#" aria-label="Facebook" class="social-btn">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Link columns --}}
            <div class="footer-col">
                <h3 class="footer-col__title">Platform</h3>
                <ul class="footer-links">
                    <li><a href="#">Marketplace</a></li>
                    <li><a href="#">Traceability</a></li>
                    <li><a href="#">Training Hub</a></li>
                    <li><a href="#">Analytics Dashboard</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3 class="footer-col__title">Community</h3>
                <ul class="footer-links">
                    <li><a href="#">Women Entrepreneurs</a></li>
                    <li><a href="#">Urban Farms</a></li>
                    <li><a href="#">Buyers Network</a></li>
                    <li><a href="#">NGO Partners</a></li>
                    <li><a href="#">Success Stories</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3 class="footer-col__title">Contact</h3>
                <ul class="footer-links">
                    <li>
                        <a href="mailto:hello@agriher.co">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/></svg>
                            hello@agriher.co
                        </a>
                    </li>
                    <li>
                        <a href="tel:+255000000000">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.82a19.79 19.79 0 01-3.07-8.67A2 2 0 012 1h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 8.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/></svg>
                            +255 000 000 000
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            Dar es Salaam, Tanzania
                        </a>
                    </li>
                    <li><a href="#">Support Center</a></li>
                </ul>
            </div>

        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom__inner">
            <p>&copy; {{ date('Y') }} AgriHer Platform. Made with for women in agriculture.</p>
            <nav aria-label="Legal links" class="footer-legal">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Use</a>
                <a href="#">Cookie Settings</a>
            </nav>
        </div>
    </div>
</footer>

<style>
.site-footer {
    background: var(--ink);
    color: rgba(255,255,255,.6);
    font-size: .9rem;
}
.footer-top { padding: clamp(48px, 8vw, 96px) 0 clamp(32px, 5vw, 56px); }
.footer-top__inner {
    display: grid;
    grid-template-columns: 1.6fr 1fr 1fr 1fr;
    gap: clamp(32px, 5vw, 56px);
}
.footer-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: var(--font-display);
    font-size: 1.4rem;
    color: var(--white);
    margin-bottom: 16px;
}
.footer-col--brand p {
    line-height: 1.75;
    margin-bottom: 24px;
    max-width: 280px;
}
.footer-social { display: flex; gap: 10px; }
.social-btn {
    display: flex; align-items: center; justify-content: center;
    width: 36px; height: 36px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
    color: rgba(255,255,255,.6);
    transition: all var(--t-base) var(--ease);
}
.social-btn svg { width: 15px; height: 15px; }
.social-btn:hover { background: var(--fern); color: var(--white); transform: translateY(-2px); }
.footer-col__title {
    font-family: var(--font-body);
    font-size: .75rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--white);
    margin-bottom: 20px;
}
.footer-links { display: flex; flex-direction: column; gap: 11px; }
.footer-links a {
    display: flex; align-items: center; gap: 7px;
    color: rgba(255,255,255,.55);
    transition: color var(--t-fast), padding-left var(--t-fast);
}
.footer-links a svg { opacity: .5; flex-shrink: 0; }
.footer-links a:hover { color: var(--white); padding-left: 4px; }
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,.07);
    padding: 24px 0;
}
.footer-bottom__inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
    font-size: .82rem;
}
.footer-legal { display: flex; gap: 24px; }
.footer-legal a { transition: color var(--t-fast); }
.footer-legal a:hover { color: var(--white); }

@media (max-width: 1024px) {
    .footer-top__inner { grid-template-columns: 1fr 1fr; }
    .footer-col--brand { grid-column: 1 / -1; }
}
@media (max-width: 600px) {
    .footer-top__inner { grid-template-columns: 1fr; }
    .footer-bottom__inner { flex-direction: column; text-align: center; }
}
</style>
