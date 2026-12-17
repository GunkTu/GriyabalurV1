@extends('layouts.public')

@section('body')
    <x-site.header :site="$site" :base="$base" :has="$has" />

    <main id="main">
        <x-site.hero-heritage :c="$hero" :faq="$render['faq']" />
        {{-- Everything after the hero slides up over it; the wave is this sheet's top edge. --}}
        <div class="sheet">
            <x-asset-icon name="brand/wave" />
        @if ($render['about'])
            <x-site.about :c="$about" />
        @endif
        @if ($render['pricing'])
            <x-site.pricing :c="$pricing" :faq="$render['faq']" />
        @endif
        @if ($render['faq'])
            <x-site.faq :c="$faq" />
        @endif
        @if ($render['facilities'])
            <x-site.facilities :c="$facilities" />
        @endif
        @if ($render['gallery'])
            <x-site.gallery :c="$gallery" :total="$photoCount" />
        @endif
        @if ($render['kopi'])
            <x-site.kopi :c="$kopi" />
        @endif
        @if ($render['research'])
            <x-site.research :c="$research" />
        @endif
        <x-site.visit :c="$visit" :site="$site" />
        </div>
    </main>

    <x-site.footer :site="$site" :base="$base" :has="$has" />
@endsection
