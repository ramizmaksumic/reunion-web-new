@extends('layouts.site')

@section('title', 'Kontakt | Reunion web & marketing agencija Mostar')
@section('meta_description', 'Kontaktirajte Reunion agenciju za izradu web stranica, digitalni marketing ili oglašavanje. Javite nam se telefonom, emailom ili putem forme.')
@section('meta_keywords', 'kontakt, reunion agencija mostar')

@section('og_title', 'Kontakt | Reunion agencija')
@section('og_description', 'Kontaktirajte nas za više informacija o našim uslugama.')

@section('content')

<x-page-hero-section title="Kontakt" description="kontaktirajte nas za više informacija" />

<section class="bg-secondary">


    <div class="grid grid-cols-1 md:grid-cols-2 mx-auto px-5 md:px-16 max-w-screen-2xl justify-between ">
        <div>
            <h2 class="font-heading text-4xl mt-5">Kontakt informacije</h2>
            <div class="flex flex-col mt-10">
                <div class="flex mt-8 gap-x-5">
                    <i class="fa fa-home text-2xl"></i>
                    <p class="font-body text-xl">Blagaj bb, 88 201 Blagaj, Bosna i Hercegovina</p>
                </div>
                <div class="flex mt-8 gap-x-5">
                    <i class="fa fa-phone text-2xl"></i>
                    <p class="font-body text-xl">+387 61 091 118</p>
                </div>
                <div class="flex mt-8 gap-x-5">
                    <i class="fa fa-phone text-2xl"></i>
                    <p class="font-body text-xl">+387 61 910 161</p>
                </div>
                <div class="flex mt-8 gap-x-2 sm:gap-x-5">
                    <i class="fa fa-envelope text-2xl"></i>
                    <p class="font-body text-xl [overflow-wrap:anywhere]">info@reunionagencija.com</p>
                </div>
                <div class="flex flex-wrap justify-center mt-8 gap-x-5 gap-y-2">
                    <a href="https://www.facebook.com/Reunionmarketingagencija" target="_blank" class="font-heading text-base sm:text-xl hover:text-primary transition">
                        Facebook
                    </a>

                    <span class="opacity-40 hidden sm:inline">|</span>

                    <a href="https://www.instagram.com/reunion_agencija/" target="_blank" class="font-heading text-base sm:text-xl hover:text-primary transition">
                        Instagram
                    </a>

                    <span class="opacity-40 hidden sm:inline">|</span>

                    <a href="https://www.linkedin.com/company/reunion-marketing-agencija/" target="_blank" class="font-heading text-base sm:text-xl hover:text-primary transition">
                        LinkedIn
                    </a>
                </div>

            </div>
        </div>
        <div data-consent-map class="h-[350px] w-full overflow-hidden rounded-2xl md:h-[450px]">
            <div data-map-placeholder class="h-full overflow-y-auto rounded-2xl border border-primary/20 bg-white p-4 sm:p-6">
                <div class="flex min-h-full flex-col items-start justify-center gap-3 font-body">
                    <h2 class="font-heading text-lg">Pronađite nas na mapi</h2>
                    <p>Za prikaz Google Maps sadržaja potrebna je vaša saglasnost za vanjske servise.</p>
                    <p id="map-consent-description" class="text-sm">Klikom odobravate kategoriju vanjskog sadržaja. Vaš izbor se pamti.</p>
                    <button type="button" data-map-allow aria-describedby="map-consent-description"
                            class="rounded-xl bg-primary px-4 py-2 text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                        Učitaj Google Maps
                    </button>
                    <a href="https://www.google.com/maps/search/?api=1&amp;query=Reunion%20agencija%2C%20Blagaj%20bb%2C%20Mostar"
                       class="text-primary underline underline-offset-4">Otvori lokaciju u Google Maps</a>
                </div>
            </div>
            <div data-map-mount hidden tabindex="-1" role="region" aria-label="Google Maps" class="h-full"></div>
            <template>
                <iframe
                    data-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2903.35978041275!2d17.819022012382117!3d43.30672737464943!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x134b6706878eca97%3A0xfed58d681b154295!2sReunion%20agencija!5e0!3m2!1sbs!2sba!4v1755677570750!5m2!1sbs!2sba"
                    title="Google Maps — lokacija Reunion agencije"
                    class="h-full w-full border-0" allowfullscreen loading="lazy" referrerpolicy="no-referrer"></iframe>
            </template>
        </div>



    </div>
</section>



<div class="mx-auto max-w-4xl px-5 py-6">
    @include('partials.privacy-notice')
</div>
<x-project-inquiry-cta />
















@endsection
