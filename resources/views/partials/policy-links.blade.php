@foreach (['privacy-policy' => 'Politika privatnosti', 'cookie-policy' => 'Politika kolačića'] as $policy => $label)
    <a href="{{ route($policy) }}" class="underline underline-offset-4"
       @if(($newTab ?? false) || request()->routeIs('project-inquiry')) target="_blank" rel="noopener" @endif>
        {{ $label }}
        @if(($newTab ?? false) || request()->routeIs('project-inquiry'))
            <span class="sr-only">(nova kartica)</span>
        @endif
    </a>
@endforeach
