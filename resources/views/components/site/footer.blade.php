@props(['site', 'base' => '', 'has'])
@php
    $links = array_filter([
        ['therapy', ['en' => 'FAQ', 'id' => 'FAQ'], $has['faq']],
        ['video', ['en' => 'Video', 'id' => 'Video'], $has['video']],
        ['visit', ['en' => 'Visit us', 'id' => 'Lokasi'], true],
    ], fn ($i) => $i[2]);
@endphp
<footer class="site-footer">
    <div class="inner footer-row">
        <a class="brand" href="{{ $base }}#home">
            <x-asset-icon name="brand/heritage" />
            <span class="brand-text">
                <span class="brand-name">{{ $site['brand_top'] }}</span>
                <span class="brand-sub">{{ $site['brand_sub'] }}</span>
            </span>
            <span class="sr-only"> — {{ $site['name'] }}</span>
        </a>

        <nav {{ ta(['aria-label' => ['en' => 'Footer', 'id' => 'Footer']]) }}>
            @foreach ($links as [$key, $label])
                <a href="{{ $base }}#{{ $key }}">{{ t($label) }}</a>
            @endforeach
        </nav>

        <p class="copy">© {{ date('Y') }} {{ $site['name'] }}</p>
        <a class="link-under to-top" href="{{ $base }}#home">{{ t(['en' => 'Back to top', 'id' => 'Kembali ke atas']) }}</a>
    </div>
</footer>
