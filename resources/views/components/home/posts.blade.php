@props(['posts'])
<section class="home-section home-posts">
    <div class="site-wrap">
        <p class="home-index">05 / NOVOSTI I ZNANJE</p>
        <div class="posts-heading">
            <h2>Znanje i perspektive.</h2>
            <a class="home-link" href="{{ route('post') }}">Svi članci <span aria-hidden="true">↗</span></a>
        </div>
        <p class="home-lead">Razmišljanja, iskustva i praktični savjeti iz digitalnog svijeta.</p>
        @if($posts->isNotEmpty())
            <div class="post-grid">
                @foreach($posts as $post)
                    <x-home.post-card :post="$post" />
                @endforeach
            </div>
        @endif
    </div>
</section>
