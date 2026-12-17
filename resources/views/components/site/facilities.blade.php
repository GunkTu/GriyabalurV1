@props(['c'])
@php $count = count($c['items']); @endphp
<section id="facilities" class="facilities cms-section {{ $c['hidden'] ? 'is-hidden' : '' }}">
    <x-cms.section-bar section="facilities" label="Fasilitas" :hidden="$c['hidden']" />
    <div class="inner reveal">
        <div class="sec-head">
            <div>
                <p class="label">{{ t($c['label'], 'facilities.label') }}</p>
                <h2>{{ t($c['title'], 'facilities.title') }}</h2>
            </div>
            <p class="sec-note">{{ t($c['note'], 'facilities.note') }}</p>
        </div>

        <div class="room-grid" data-count="{{ $count }}" x-ref="rooms" @scroll.passive="onRoomsScroll()">
            @foreach ($c['items'] as $item)
                <button type="button" class="photo-tile" @click="openPhoto('{{ $item['id'] }}', $event)">
                    <img src="{{ $item['src'] }}" width="{{ $item['width'] }}" height="{{ $item['height'] }}"
                         loading="lazy" decoding="async" {{ ta(['alt' => $item['alt']]) }}>
                    <span class="tile-shade" aria-hidden="true"></span>
                    <span class="tile-name">{{ t($item['title'], 'photos.@'.$item['id'].'.title') }}</span>
                    <span class="tile-zoom" aria-hidden="true"><x-asset-icon name="icons/enlarge" /></span>
                    <span class="sr-only">{{ t(['en' => '— open photo', 'id' => '— buka foto']) }}</span>
                </button>
            @endforeach
        </div>
        @if (cms_editing())
            <p class="cms-empty" @if ($count) hidden @endif>Belum ada foto fasilitas. Tandai foto sebagai "Fasilitas" di panel Foto &amp; video.</p>
            <button type="button" class="cms-ui cms-add" @click="$store.cms.openPhotos()">Kelola foto fasilitas</button>
        @endif

        @if ($count > 1)
            <div class="dots" {{ ta(['aria-label' => ['en' => 'Facility photos', 'id' => 'Foto fasilitas']]) }}>
                @foreach ($c['items'] as $item)
                    <button type="button" :aria-pressed="room === {{ $loop->index }}" @click="goRoom({{ $loop->index }})"
                            {{ ta(['aria-label' => ['en' => 'Show '.$item['title']['en'], 'id' => 'Tampilkan '.$item['title']['id']]]) }}><i></i></button>
                @endforeach
            </div>
        @endif
    </div>
</section>
