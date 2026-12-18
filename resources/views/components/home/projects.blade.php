@props(['projects'])
<section id="projekti" class="home-section home-projects">
    <div class="site-wrap">
        <p class="home-index">02 / ODABRANI PROJEKTI</p>
        <h2>Od ideje do realizacije.</h2>
        <p class="home-lead">Različiti izazovi. Rješenja prilagođena stvarnim potrebama.</p>
        <div class="project-grid">
            @foreach($projects as $card)
                <x-home.project-card :card="$card" :project="$card['project']" />
            @endforeach
        </div>
        <a class="home-link" href="{{ route('portfolio') }}">Pogledaj sve projekte <span aria-hidden="true">↗</span></a>
    </div>
</section>
