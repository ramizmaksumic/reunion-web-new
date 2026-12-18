@props(['card', 'project'])
@php($image = asset('images/homepage/'.$card['image']))
<article>
    <img src="{{ $image }}-400.webp" srcset="{{ $image }}-300.webp 300w, {{ $image }}-400.webp 400w"
         sizes="(min-width: 1280px) 295px, (min-width: 900px) 400px, (min-width: 640px) 45vw, min(92vw, 400px)"
         width="400" height="600" loading="lazy" decoding="async" alt="">
    <h3>
        @if($project)
            <a href="{{ route('single-portfolio', $project->slug) }}">{{ $card['name'] }} <span aria-hidden="true">↗</span></a>
        @else
            {{ $card['name'] }}
        @endif
    </h3>
    <p>{{ $card['category'] }}</p>
</article>
