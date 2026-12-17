@props(['c', 'total'])
@php
    $video = $c['video'];
    $thumbs = $c['thumbs'];
    $viewAll = $total >= 2
        ? ['en' => "View all {$total} photos", 'id' => "Lihat {$total} foto"]
        : null;
@endphp
<section id="gallery" class="gallery cms-section {{ $c['hidden'] ? 'is-hidden' : '' }}">
    <x-cms.section-bar section="gallery" label="Galeri" :hidden="$c['hidden']" />
    <div class="inner reveal">
        <div class="sec-head">
            <div>
                <p class="label">{{ t($c['label'], 'gallery.label') }}</p>
                <h2>{{ t($c['title'], 'gallery.title') }}</h2>
            </div>
            @if ($viewAll)
                <button type="button" class="btn btn-green" @click="openPhoto(0, $event)">
                    <x-asset-icon name="icons/tiles" />
                    <span>{{ t($viewAll) }}</span>
                </button>
            @endif
        </div>

        <div class="media-grid {{ $video ? '' : 'no-video' }} {{ count($thumbs) ? '' : 'video-only' }}">
            @if ($video)
                <button type="button" id="video" class="poster" @click="openVideo($event)" {{ ta(['aria-label' => $video['label']]) }}>
                    <img src="{{ $video['poster']['src'] }}" width="{{ $video['poster']['width'] }}" height="{{ $video['poster']['height'] }}" loading="lazy" decoding="async" alt="">
                    <span class="poster-shade" aria-hidden="true"></span>
                    <span class="play" aria-hidden="true"><x-asset-icon name="icons/play" /></span>
                    <span class="poster-text">
                        <strong>{{ t($video['title'], 'gallery.video.title') }}</strong>
                        <span>{{ t($video['caption'], 'gallery.video.caption') }}</span>
                    </span>
                </button>
            @endif

            @if (count($thumbs))
                <div class="thumbs">
                    @foreach ($thumbs as $p)
                        <button type="button" class="photo-tile" @click="openPhoto('{{ $p['id'] }}', $event)">
                            <img src="{{ $p['src'] }}" width="{{ $p['width'] }}" height="{{ $p['height'] }}"
                                 loading="lazy" decoding="async" {{ ta(['alt' => $p['alt']]) }}>
                            <span class="tile-zoom" aria-hidden="true"><x-asset-icon name="icons/enlarge" /></span>
                            <span class="sr-only">{{ t($p['title']) }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
        @if (cms_editing())
            @if (! $video && ! count($thumbs))
                <p class="cms-empty">Galeri kosong. Tambahkan foto atau video di panel Foto &amp; video.</p>
            @endif
            <button type="button" class="cms-ui cms-add" @click="$store.cms.openPhotos()">Kelola foto &amp; video</button>
        @endif

        <p class="sec-note gallery-note">{{ t($c['note'], 'gallery.note') }}</p>
    </div>
</section>
