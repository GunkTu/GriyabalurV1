<!DOCTYPE html>
<html lang="en" class="{{ $theme }} {{ $editing ? 'cms-on' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title['en'] }}</title>
    <meta name="description" content="{{ $description['en'] }}">
    {{-- Stays out of search engines until an admin allows indexing (PRD section 7). The editor never is. --}}
    @if ($editing || ! ($indexable ?? false))
        <meta name="robots" content="noindex,nofollow">
    @endif
    <link rel="icon" href="/assets/icon.svg" type="image/svg+xml">
    <link rel="preload" href="/assets/fonts/LibreBaskerville-Regular.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/Ranade-Variable.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/fonts/typography.css">
    <link rel="stylesheet" href="/assets/brand/ornaments.css">
    <script>
        // Runs before first paint so the saved language shows without a flash of English.
        (function () {
            var root = document.documentElement;
            root.classList.add('js');
            try {
                if (sessionStorage.getItem('mertasariLang') === 'id') root.lang = 'id';
            } catch (e) {}
        })();
    </script>
    @vite(array_merge(['resources/css/app.css', 'resources/js/app.js'], $editing ? ['resources/css/editor.css'] : []))
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body x-data="site(@js($js))"
      @keydown.escape.window="menuOpen = false"
      @scroll.window.passive="onScroll()"
      @resize.window.passive="onResize()">
    <a class="skip" href="#main" {{ ta(['aria-label' => ['en' => 'Skip to main content', 'id' => 'Lewati ke konten utama']]) }}>{{ t(['en' => 'Skip to main content', 'id' => 'Lewati ke konten utama']) }}</a>

    @if ($editing)
        <x-cms.bar :cms="$cms" />
    @elseif (! empty($previewBanner))
        <div class="cms-ui cms-preview-bar" role="status">
            <strong>Pratinjau · belum terbit</strong>
            <span>Begini tampilan draf ini bagi pengunjung setelah diterbitkan.</span>
            <a href="{{ $previewBanner['edit'] }}">Kembali ke editor</a>
        </div>
    @endif

    @yield('body')

    <x-site.dialog />

    @if (($canEdit ?? false) && ! $editing && empty($previewBanner))
        <a class="cms-ui cms-pill" href="{{ route('cms.edit') }}">Edit halaman</a>
    @endif
</body>
</html>
