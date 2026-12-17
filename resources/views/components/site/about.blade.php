@props(['c'])
<section id="about" class="about cms-section {{ $c['hidden'] ? 'is-hidden' : '' }}">
    <x-cms.section-bar section="about" label="Cerita" :hidden="$c['hidden']" />
    <div class="about-art">
        <img src="{{ $c['image']['src'] }}" width="{{ $c['image']['width'] }}" height="{{ $c['image']['height'] }}"
             loading="lazy" decoding="async" {{ ta(['alt' => $c['image']['alt']]) }}>
    </div>
    <x-cms.image path="about.image" :image="$c['image']" label="Ganti ilustrasi" pos="bl" />
    <div class="inner reveal">
        <div class="about-text">
            <p class="label">{{ t($c['label'], 'about.label') }}</p>
            <h2>{{ t($c['title'], 'about.title') }}</h2>
            <p>{{ t($c['text'], 'about.text') }}</p>
            <button type="button" class="link-under" @click="openStory($event)">{{ t($c['link'], 'about.link') }}</button>
        </div>
    </div>
</section>
