@props(['c', 'faq' => true])
<section id="home" class="hero mertasari-art">
    <img class="hero-img" src="{{ $c['image']['src'] }}" width="{{ $c['image']['width'] }}" height="{{ $c['image']['height'] }}"
         fetchpriority="high" decoding="async" {{ ta(['alt' => $c['image']['alt']]) }}>
    <div class="hero-shade" aria-hidden="true"></div>

    <div class="inner hero-copy">
        <x-asset-icon name="brand/sun" />
        <p class="eyebrow">{{ t($c['place'], 'hero.place') }}</p>
        <hr class="hair">
        <h1>{{ t($c['title']['line1'], 'hero.title.line1') }} <em>{{ t($c['title']['line2'], 'hero.title.line2') }}</em></h1>
        <p class="hero-desc">{{ t($c['description'], 'hero.description') }}</p>
        <div class="actions">
            <button type="button" class="btn btn-cream" @click="openWa('session', $event)">
                <x-asset-icon name="icons/wa" />
                <span>{{ t($c['cta'], 'hero.cta') }}</span>
            </button>
            @if ($faq)
                <a class="link-under hero-link" href="#therapy" @click="faq = 'balur-intro'">{{ t($c['link'], 'hero.link') }}</a>
            @endif
        </div>
    </div>

    <x-cms.image path="hero.image" :image="$c['image']" label="Ganti foto pembuka" pos="tr" />
</section>
