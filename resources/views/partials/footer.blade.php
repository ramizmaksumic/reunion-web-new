<footer class="site-footer">
    <div class="site-wrap">
        <div class="footer-brand">
            <div>
                <img src="{{ asset('images/logo-white.png') }}" alt="Reunion" width="2492" height="847" loading="lazy">
                <p>Digitalna rješenja prilagođena potrebama vašeg poslovanja.</p>
            </div>
            <p class="footer-tagline">WEB / TECHNOLOGY / MARKETING</p>
        </div>

        <div class="footer-columns">
            @foreach(config('homepage.services') as $group => $links)
                <nav aria-labelledby="footer-group-{{ $loop->iteration }}">
                    <span class="footer-number" aria-hidden="true">0{{ $loop->iteration }}</span>
                    <h2 id="footer-group-{{ $loop->iteration }}">{{ $group }}</h2>
                    <ul>
                        @foreach($links as $routeName => $label)
                            <li><a href="{{ route($routeName) }}">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach
            <section aria-labelledby="footer-contact">
                <span class="footer-number" aria-hidden="true">04</span>
                <h2 id="footer-contact">Kontakt</h2>
                <address>
                    <p>Blagaj bb, 88 000 Mostar</p>
                    <a href="tel:+38761091118">+387 61 091 118</a>
                    <a href="tel:+38761910161">+387 61 910 161</a>
                    <a href="mailto:info@reunionagencija.com">info@reunionagencija.com</a>
                </address>
            </section>
        </div>

        <div class="footer-row footer-social">
            <nav aria-label="Društvene mreže">
                <a href="https://www.facebook.com/Reunionmarketingagencija">Facebook <span aria-hidden="true">↗</span></a>
                <a href="https://www.instagram.com/reunion_agencija/">Instagram <span aria-hidden="true">↗</span></a>
                <a href="https://www.linkedin.com/company/reunion-marketing-agencija/">LinkedIn <span aria-hidden="true">↗</span></a>
            </nav>
            <a href="#site-top">Nazad na vrh <span aria-hidden="true">↑</span></a>
        </div>

        <div class="footer-row footer-legal">
            <p>© {{ now()->year }} Reunion d.o.o. | developed by Reunion</p>
            <div>
                @include('partials.policy-links')
                @if($showCookieConsent ?? false)
                    <button type="button" data-consent-open aria-haspopup="dialog" aria-controls="cookie-consent-settings">
                        Postavke kolačića
                    </button>
                @endif
            </div>
        </div>
    </div>
</footer>
