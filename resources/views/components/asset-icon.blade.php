@props(['name'])
@php
    // Trusted SVGs from public/assets only (never user uploads). The green/gold
    // strokes are swapped for currentColor so the icon follows the text colour.
    $svg = '';
    if (preg_match('/^[a-z0-9\/_-]+$/i', $name) && is_file($file = public_path("assets/{$name}.svg"))) {
        $svg = trim(file_get_contents($file));
        $svg = preg_replace('/#05392c|#ffcd73/i', 'currentColor', $svg);
        $svg = preg_replace('/^<svg /', '<svg aria-hidden="true" focusable="false" ', $svg);
    }
@endphp
{!! $svg !!}
