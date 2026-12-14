<footer class="bg-primary text-default">
    <div class="max-w-screen-2xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-10">
        <!-- Logo + opis -->
        <div>
            <picture>
                <!-- mobile -->
                <source
                    srcset="{{ URL::asset('images/Reunion-footer-logo-mobile.png') }}"
                    media="(max-width: 768px)">

                <!-- desktop fallback -->
                <img
                    src="{{ URL::asset('images/Reunion-footer-logo-mobile.png') }}"
                    width="300"
                    height="102"
                    alt="Reunion logo"
                    class="w-[200px] h-[68px]  md:w-[300px] md:h-[102px]"
                    loading="eager"
                    fetchpriority="high">
            </picture>
            <p class="text-sm leading-relaxed max-w-md font-body">
                Reunion web & marketing agencija se bavi dizajnom i izradom web stranica, web aplikacija, kao i digitalnlim marketingom.
                Vezane usluge su oglašavanje (Google ads, Facebook & Instagram ads), kao i profesionalna fotografija.
            </p>
        </div>

        <!-- Usluge -->
        <div class="md:text-center font-heading">
            <p class="text-2xl mb-4">Usluge</p>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('web-design') }}" class="hover:underline">Izrada web stranica</a></li>
                <li><a href="{{ route('web-dev') }}" class="hover:underline">Izrada web aplikacija</a></li>
                <li><a href="{{ route('social-media') }}" class="hover:underline">Digitalni marketing</a></li>
                <li><a href="{{ route('google-ads') }}" class="hover:underline">Google & Meta ads</a></li>
                <li><a href="{{ route('pr-komunikacija') }}" class="hover:underline">PR & Eventi</a></li>
                <li><a href="{{ route('branding') }}" class="hover:underline">Branding & dizajn</a></li>
            </ul>
        </div>

        <!-- Kontakt podaci -->
        <div class="md:text-right font-heading">
            <p class="text-2xl mb-4">Kontakt podaci</p>
            <p class="font-heading text-sm">Adresa: Blagaj bb, 88 000 Mostar</p>
            <p class="font-heading text-sm">Telefon: +387 61 091 118</p>
            <p class="font-heading text-sm">Telefon: +387 61 910 161</p>
            <p class="font-heading text-sm">Email: info@reunionagencija.com</p>
            <div class="mt-4 flex md:justify-end gap-4 text-sm">
                <a href="#">Facebook</a>|
                <a href="#">Instagram</a>
            </div>
        </div>
    </div>

    <!-- Donji red -->
    <div class=" border-t border-white/20 mt-8">
        <div class="max-w-screen-2xl mx-auto px-6 py-4 flex flex-col md:flex-row justify-between items-center text-xs font-heading">
            <p>© 2025 Reunion d.o.o. | developed by Reunion</p>
            <div class="flex flex-wrap justify-center gap-4 mt-2 md:mt-0">
                @include('partials.policy-links')
                @if($showCookieConsent ?? false)
                    <button type="button" data-consent-open aria-haspopup="dialog" aria-controls="cookie-consent-settings"
                            class="underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-4">
                        Postavke kolačića
                    </button>
                @endif
            </div>
        </div>
    </div>
</footer>
