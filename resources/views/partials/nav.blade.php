<header class="mt-4" x-data="{ open: false }">
    <div class="container mx-auto flex items-center justify-between py-2 md:shadow-xl md:px-5 md:rounded-2xl">
        <!-- Logo -->
        <div>
            <a href="/">
                <picture>
                    <!-- mobile -->
                    <source
                        srcset="{{ URL::asset('images/Reunion-logo-mobile.png') }}"
                        media="(max-width: 768px)">

                    <!-- desktop fallback -->
                    <img
                        src="{{ URL::asset('images/logo.png') }}"
                        width="300"
                        height="102"
                        alt="Reunion logo"
                        class="w-[200px] h-full md:w-[300px]"
                        loading="eager"
                        fetchpriority="high">
                </picture>
            </a>
        </div>

        <!-- Navigacija (desktop) -->
        <nav class="hidden md:flex">
            <ul class="flex gap-3 font-heading font-bold">
                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default {{ (request()->routeIs('o-nama')) ? 'bg-primary text-default' : '' }}"><a href="{{ route('o-nama')}}">O nama</a></li>
                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default {{ (request()->routeIs('services')) ? 'bg-primary text-default' : '' }}"><a href="{{ route('services') }}">Usluge</a></li>
                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default {{ (request()->routeIs('b4b')) ? 'bg-primary text-default' : '' }}"><a href="{{ route('b4b') }}">B4B</a></li>

                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default {{ (request()->routeIs('portfolio')) ? 'bg-primary text-default' : '' }}"><a href="{{ route('portfolio') }}">Portfolio</a></li>
                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default {{ (request()->routeIs('post')) ? 'bg-primary text-default' : '' }}"><a href="{{ route('post') }}">Novosti</a></li>
                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default {{ (request()->routeIs('contact')) ? 'bg-primary text-default' : '' }}"><a href="{{ route('contact') }}">Kontakt</a></li>
            </ul>
        </nav>

        <!-- Dugme (desktop) -->
        <div class="hidden md:inline-block">
            <a data-quote="header" href="{{ route('project-inquiry') }}" class="font-heading bg-primary
text-xs sm:text-sm md:text-sm lg:text-md
px-3 sm:px-4 md:px-4 lg:px-8
py-2 md:py-3 lg:py-4
rounded-2xl text-default whitespace-nowrap">
                Zatraži ponudu &rarr;
            </a>
        </div>

        <!-- Hamburger (mobile) -->
        <div class="md:hidden">
            <button @click="open = ! open" class="font-heading px-8 py-4 rounded-2xl text-default cursor-pointer" aria-label="mobile-btn">
                <i class="fa-solid fa-bars text-black text-2xl"></i>
            </button>
        </div>
    </div>

    <!-- Mobilni meni -->
    <div x-show="open" x-transition class="md:hidden">
        <nav>
            <ul class="flex flex-col w-full min-h-screen gap-3 font-heading font-bold text-center leading-10 px-5">
                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default"><a href="{{ route('o-nama') }}">O nama</a></li>
                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default"><a href="{{ route('services') }}">Usluge</a></li>
                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default"><a href="{{ route('b4b') }}">B4B</a></li>

                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default"><a href="{{ route('portfolio') }}">Portfolio</a></li>
                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default"><a href="{{ route('post') }}">Novosti</a></li>
                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default"><a href="{{ route('contact') }}">Kontakt</a></li>
                <li class="py-2 px-4 hover:bg-primary rounded-xl transition duration-350 hover:text-default"><a data-quote="mobile_menu" href="{{ route('project-inquiry') }}">Zatraži ponudu</a></li>
                <div class="flex text-center mt-10">
                    <ul class="flex font-heading gap-x-2 text-center mx-auto">
                        <li><a href="" class="hover:text-primary">facebook</a></li>|
                        <li><a href="" class="hover:text-primary">instagram</a></li>|
                        <li><a href="" class="hover:text-primary">linkedIn</a></li>
                    </ul>

                </div>

            </ul>

        </nav>
    </div>
</header>