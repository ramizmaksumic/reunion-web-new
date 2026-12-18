@props(['post'])
<article>
    <div class="post-cover">
        @if($post->image && Storage::disk('public')->exists($post->image))
            <img src="{{ asset('storage/'.$post->image) }}" width="400" height="230" loading="lazy" decoding="async" alt="">
        @endif
    </div>
    @if($post->category)
        <p class="home-index">{{ $post->category->name }}</p>
    @endif
    <h3>{{ $post->title }}</h3>
    <a href="{{ route('single-post', $post) }}" class="home-link">
        Pročitaj članak <span class="sr-only">{{ $post->title }}</span><span aria-hidden="true">↗</span>
    </a>
</article>
