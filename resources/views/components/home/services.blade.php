<section id="usluge" class="home-section home-services">
    <div class="site-wrap">
        <p class="home-index">01 / NAŠE USLUGE</p>
        <h2>Od ideje do digitalnog sistema.</h2>
        <p class="home-lead">Tri povezane oblasti. Jedan pristup vašem poslovanju.</p>
        <div class="service-lines">
            @foreach(config('homepage.services') as $group => $links)
                <div class="service-line">
                    <span aria-hidden="true">0{{ $loop->iteration }}</span>
                    <h3>{{ $group }}</h3>
                    <ul>
                        @foreach($links as $routeName => $label)
                            <li><a href="{{ route($routeName) }}">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                    <span aria-hidden="true">↗</span>
                </div>
            @endforeach
        </div>
        <a class="home-link" href="{{ route('services') }}">Pogledaj sve usluge <span aria-hidden="true">→</span></a>
    </div>
</section>
