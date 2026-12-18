<header class="site-header bg-white pt-4 pb-3 xl:pt-6" x-data="{ open: false }"
        @resize.window="if (window.matchMedia('(min-width: 80rem)').matches) open = false"
        @keydown.escape="if (open) { open = false; $refs.toggle.focus() }">
    <nav aria-label="Glavna navigacija" class="site-wrap flex flex-wrap items-center justify-between rounded-xl border border-[#e6e6ec] px-4 py-2 font-body font-medium xl:px-8 xl:py-1">
        <a href="{{ route('home') }}" aria-label="Reunion – početna" @if(request()->routeIs('home')) aria-current="page" @endif>
            <img src="{{ asset('images/logo.png') }}" width="2492" height="847" alt="Reunion" class="-ml-3 w-40 xl:w-52">
        </a>
        <button type="button" x-ref="toggle" aria-controls="site-menu" aria-expanded="false" :aria-expanded="open"
                aria-label="Glavni meni" @click="open = !open" class="grid size-11 cursor-pointer place-items-center xl:hidden">
            <svg aria-hidden="true" width="26" height="26" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                <path :d="open ? 'M5 5L19 19 M5 19L19 5' : 'M2 6H22 M2 12H22 M2 18H22'" />
            </svg>
        </button>
        <div id="site-menu" :data-open="open" class="w-full pb-4 xl:contents xl:pb-0">
            <ul class="mb-4 flex flex-col xl:mb-0 xl:flex-row xl:gap-8">
                @foreach (['o-nama' => 'O nama', 'services' => 'Usluge', 'b4b' => 'B4B', 'portfolio' => 'Portfolio', 'post' => 'Novosti', 'contact' => 'Kontakt'] as $routeName => $label)
                    <li>
                        <a href="{{ route($routeName) }}" @if(request()->routeIs($routeName)) aria-current="page" @endif
                           class="block py-3 hover:text-[#5030e8] aria-[current=page]:text-[#5030e8]">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
            <a data-quote="header" href="{{ route('project-inquiry') }}" @if(request()->routeIs('project-inquiry')) aria-current="page" @endif class="site-quote hidden xl:inline-flex">Zatraži ponudu <span aria-hidden="true">→</span></a>
            <a data-quote="mobile_menu" href="{{ route('project-inquiry') }}" @if(request()->routeIs('project-inquiry')) aria-current="page" @endif class="site-quote inline-flex xl:hidden">Zatraži ponudu <span aria-hidden="true">→</span></a>
        </div>
    </nav>
</header>
