@php
    $choiceButton = 'rounded-xl border border-primary px-4 py-2 text-sm font-medium text-primary hover:bg-primary hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary';
@endphp

<div data-cookie-consent class="font-body text-black">
    <section data-consent-banner hidden aria-labelledby="cookie-consent-title"
             class="fixed bottom-3 left-3 z-40 max-h-[calc(100dvh-1.5rem)] w-[calc(100%-1.5rem)] max-w-md overflow-y-auto rounded-2xl border border-primary/20 bg-secondary p-4 shadow-lg sm:bottom-5 sm:left-5 sm:p-6">
        <h2 id="cookie-consent-title" class="font-heading text-lg">Vaša privatnost</h2>
        <p class="mt-2 text-sm">Koristimo neophodne kolačiće za pravilno funkcionisanje web stranice. Uz vašu saglasnost možemo koristiti analitičke kolačiće i sadržaj vanjskih servisa.</p>
        <div class="mt-2 flex flex-wrap gap-3 text-sm text-primary">
            @include('partials.policy-links', ['newTab' => true])
        </div>
        <div class="mt-4 flex flex-wrap gap-2">
            <button type="button" data-consent-choice="all" class="{{ $choiceButton }}">Prihvati sve</button>
            <button type="button" data-consent-choice="none" class="{{ $choiceButton }}">Odbij neobavezne</button>
            <button type="button" data-consent-open aria-haspopup="dialog" aria-controls="cookie-consent-settings"
                    class="{{ $choiceButton }}">Prilagodi postavke</button>
        </div>
    </section>

    <dialog id="cookie-consent-settings" aria-labelledby="cookie-settings-title"
            class="m-auto max-h-[calc(100dvh-1.5rem)] w-[calc(100%-1.5rem)] max-w-lg overflow-y-auto rounded-2xl border border-primary/20 bg-secondary p-5 text-black shadow-lg backdrop:bg-black/30 sm:p-7">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <h2 id="cookie-settings-title" class="font-heading text-lg">Postavke kolačića</h2>
            <button type="button" data-consent-close autofocus class="{{ $choiceButton }}">Zatvori</button>
        </div>
        <div class="mt-4 flex flex-wrap gap-3 text-sm text-primary">
            @include('partials.policy-links', ['newTab' => true])
        </div>
        <fieldset class="mt-4 min-w-0 space-y-4">
            <legend class="sr-only">Kategorije kolačića</legend>
            <div class="rounded-xl border border-primary/20 p-3">
                <p class="font-medium">Neophodni <span class="text-sm font-normal">(uvijek aktivni)</span></p>
                <p class="mt-1 text-sm">Omogućavaju osnovne funkcionalnosti i sigurnost web stranice.</p>
            </div>
            <div class="rounded-xl border border-primary/20 p-3">
                <label class="flex items-center gap-3 font-medium">
                    <input type="checkbox" name="analytics" aria-describedby="cookie-analytics-description" class="rounded text-primary focus:ring-primary">
                    Analitički
                </label>
                <p id="cookie-analytics-description" class="mt-1 text-sm">Omogućavaju nam razumijevanje načina korištenja web stranice i unapređenje njenog sadržaja.</p>
            </div>
            <div class="rounded-xl border border-primary/20 p-3">
                <label class="flex items-center gap-3 font-medium">
                    <input type="checkbox" name="external" aria-describedby="cookie-external-description" class="rounded text-primary focus:ring-primary">
                    Vanjski sadržaj
                </label>
                <p id="cookie-external-description" class="mt-1 text-sm">Omogućava prikaz sadržaja vanjskih servisa, poput Google Maps.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" data-consent-save class="{{ $choiceButton }}">Sačuvaj postavke</button>
                <button type="button" data-consent-choice="all" class="{{ $choiceButton }}">Prihvati sve</button>
                <button type="button" data-consent-choice="none" class="{{ $choiceButton }}">Odbij neobavezne</button>
            </div>
        </fieldset>
    </dialog>

    <p role="status" data-consent-notice class="sr-only"></p>
</div>
