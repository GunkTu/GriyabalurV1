@props(['c'])
<section id="kopi" class="kopi cms-section {{ $c['hidden'] ? 'is-hidden' : '' }}">
    <x-cms.section-bar section="kopi" label="Kopi Balur" :hidden="$c['hidden']" />
    <img class="kopi-img" src="{{ $c['image']['src'] }}" width="{{ $c['image']['width'] }}" height="{{ $c['image']['height'] }}"
         loading="lazy" decoding="async" {{ ta(['alt' => $c['image']['alt']]) }}>
    <div class="kopi-shade" aria-hidden="true"></div>
    <x-cms.image path="kopi.image" :image="$c['image']" label="Ganti gambar banner" pos="br" />
    <div class="inner kopi-copy reveal">
        <p class="label">{{ t($c['label'], 'kopi.label') }}</p>
        <h2>{{ t($c['title'], 'kopi.title') }}</h2>
        <p>{{ t($c['text'], 'kopi.text') }}</p>
        <button type="button" class="link-under" @click="openWa('product', $event)">{{ t($c['link'], 'kopi.link') }}</button>
    </div>
</section>
