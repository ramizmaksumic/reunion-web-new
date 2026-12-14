@extends('layouts.site')

@section('title', $policyTitle . ' | Reunion')
@section('meta_description', $policyDescription)
@section('og_title', $policyTitle . ' | Reunion')
@section('og_description', $policyDescription)

@section('content')
    <article lang="bs" class="mx-auto max-w-4xl px-5 py-12 md:py-16 font-body text-lg leading-relaxed [overflow-wrap:anywhere]
        [&_h2]:font-heading [&_h2]:text-xl md:[&_h2]:text-2xl [&_h2]:mt-10 [&_h2]:leading-relaxed
        [&_h3]:mt-6 [&_h3]:font-semibold [&_p]:mt-4 [&_ul]:mt-3 [&_ul]:list-disc [&_ul]:pl-6
        [&_li]:mt-1 [&_a]:text-primary [&_a]:underline [&_a]:underline-offset-4">
        <x-page-hero-section :title="$policyTitle" description="" compact />
        @yield('policy')
    </article>
@endsection
