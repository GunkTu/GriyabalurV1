@props(['site', 'base' => '', 'has'])
@php
    $desktop = array_filter([
        ['about', ['en' => 'About', 'id' => 'Tentang'], $has['about']],
        ['pricing', ['en' => 'Pricing', 'id' => 'Harga'], $has['pricing']],
        ['facilities', ['en' => 'Facilities', 'id' => 'Fasilitas'], $has['facilities']],
        ['gallery', ['en' => 'Gallery', 'id' => 'Galeri'], $has['gallery']],
        ['kopi', ['en' => 'Kopi Balur', 'id' => 'Kopi Balur'], $has['kopi']],
        ['research', ['en' => 'Research', 'id' => 'Penelitian'], $has['research']],
    ], fn ($i) => $i[2]);

    $compact = array_filter([
        ['about', ['en' => 'About', 'id' => 'Tentang'], $has['about']],
        ['pricing', ['en' => 'Pricing', 'id' => 'Harga'], $has['pricing']],
        ['therapy', ['en' => 'Before your visit', 'id' => 'Panduan kunjungan'], $has['faq']],
        ['facilities', ['en' => 'Facilities', 'id' => 'Fasilitas'], $has['facilities']],
        ['gallery', ['en' => 'Gallery', 'id' => 'Galeri'], $has['gallery']],
        ['video', ['en' => 'Video tour', 'id' => 'Video'], $has['video']],
        ['kopi', ['en' => 'Kopi Balur', 'id' => 'Kopi Balur'], $has['kopi']],
        ['research', ['en' => 'Research', 'id' => 'Penelitian'], $has['research']],
        ['visit', ['en' => 'Visit us', 'id' => 'Lokasi'], true],
    ], fn ($i) => $i[2]);
@endphp

<div class="menu-scrim" x-show="menuOpen" x-cloak x-transition.opacity @click="menuOpen = false"></div>

<header class="site-header" :class="{ 'is-solid': scrolled || menuOpen }">
    <div class="nav-wrap">
        <a class="brand" href="{{ $base }}#home" @click="menuOpen = false">
            <x-asset-icon name="brand/heritage" />
            <span class="brand-text">
                <span class="brand-name">{{ $site['brand_top'] }}</span>
                <span class="brand-sub">{{ $site['brand_sub'] }}</span>
            </span>
            <span class="sr-only"> — {{ $site['name'] }}</span>
        </a>

        <nav class="menu" {{ ta(['aria-label' => ['en' => 'Main menu', 'id' => 'Menu utama']]) }}>
            @foreach ($desktop as [$key, $label])
                <a href="{{ $base }}#{{ $key }}" data-spy="{{ $key }}" :aria-current="spy === '{{ $key }}' ? 'true' : null">{{ t($label) }}</a>
            @endforeach
        </nav>

        <div class="nav-right">
            <div class="lang" role="group" {{ ta(['aria-label' => ['en' => 'Language', 'id' => 'Bahasa']]) }}>
                <button type="button" data-l="en" :aria-pressed="lang === 'en'" @click="setLang('en')">EN</button>
                <span class="lang-sep" aria-hidden="true"></span>
                <button type="button" data-l="id" :aria-pressed="lang === 'id'" @click="setLang('id')">ID</button>
            </div>
            <a class="btn btn-line contact-btn" href="{{ $base }}#visit">{{ t(['en' => 'Contact us', 'id' => 'Hubungi kami']) }}</a>
            <button type="button" class="burger" x-ref="burger" @click="menuOpen = !menuOpen"
                    :aria-expanded="menuOpen" aria-controls="mobile-menu"
                    {{ ta(['aria-label' => ['en' => 'Menu', 'id' => 'Menu']]) }}>
                <span x-show="!menuOpen"><x-asset-icon name="icons/menu" /></span>
                <span x-show="menuOpen" x-cloak><x-asset-icon name="icons/close" /></span>
            </button>
        </div>
    </div>

    <nav id="mobile-menu" class="mobile-menu" x-show="menuOpen" x-cloak x-transition.opacity.duration.200ms
         {{ ta(['aria-label' => ['en' => 'Compact menu', 'id' => 'Menu ringkas']]) }}>
        <ul>
            @foreach ($compact as [$key, $label])
                <li><a href="{{ $base }}#{{ $key }}" @click="menuOpen = false">{{ t($label) }}</a></li>
            @endforeach
        </ul>
        <button type="button" class="btn btn-cream" @click="menuOpen = false; openWa('general', $event)">
            <x-asset-icon name="icons/wa" />
            {{ t(['en' => 'Chat on WhatsApp', 'id' => 'Chat via WhatsApp']) }}
        </button>
    </nav>
</header>
