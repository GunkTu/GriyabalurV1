@props(['c', 'site'])
<section id="visit" class="visit">
    <img class="visit-art" src="{{ $c['image']['src'] }}" width="{{ $c['image']['width'] }}" height="{{ $c['image']['height'] }}" loading="lazy" decoding="async"
         {{ ta(['alt' => $c['image']['alt']]) }}>
    <x-cms.image path="visit.image" :image="$c['image']" label="Ganti ilustrasi" pos="tr" />
    <div class="inner reveal">
        <div class="visit-copy">
            <p class="label">{{ t($c['label'], 'visit.label') }}</p>
            <h2>{{ t($c['title'], 'visit.title') }}</h2>

            <address>
                @if ($site['contact_verified'])
                    <a class="visit-line" href="{{ $site['maps_url'] }}" target="_blank" rel="noopener">
                        <x-asset-icon name="icons/pin" />
                        <span>{{ $site['address'] }}</span>
                    </a>
                @else
                    <p class="visit-line">
                        <x-asset-icon name="icons/pin" />
                        <span>{{ $site['address'] }}</span>
                    </p>
                @endif
                <a class="visit-line" href="tel:{{ $site['phone_tel'] }}">
                    <x-asset-icon name="icons/phone" />
                    <span>{{ $site['phone_display'] }}</span>
                </a>
            </address>

            @unless ($site['contact_verified'])
                <p class="sample-contact">{{ t($c['sample_contact'], 'visit.sample_contact') }}</p>
            @endunless

            <div class="actions">
                <button type="button" class="btn btn-green" @click="openWa('general', $event)">
                    <x-asset-icon name="icons/wa" />
                    <span>{{ t($c['whatsapp'], 'visit.whatsapp') }}</span>
                </button>
                @if ($site['contact_verified'])
                    <a class="link-under" href="{{ $site['maps_url'] }}" target="_blank" rel="noopener">{{ t($c['directions'], 'visit.directions') }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
