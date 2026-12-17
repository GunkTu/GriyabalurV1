@props(['c', 'faq' => true])
@php $count = count($c['services']); @endphp
<section id="pricing" class="rates cms-section {{ $c['hidden'] ? 'is-hidden' : '' }}">
    <x-cms.section-bar section="pricing" label="Harga" :hidden="$c['hidden']" />
    <img class="rates-flower" src="/assets/flower.webp" alt="" width="416" height="341" loading="lazy" aria-hidden="true">
    <div class="inner reveal">
        <div class="rates-intro">
            <p class="label">{{ t($c['label'], 'pricing.label') }}</p>
            <h2>{{ t($c['title'], 'pricing.title') }}</h2>
            <p class="rates-note">{{ t($c['note'], 'pricing.note') }}</p>
            @if ($faq)
                <a class="link-under" href="#therapy" @click="faq = 'balur-intro'">{{ t($c['link'], 'pricing.link') }}</a>
            @endif
        </div>

        <div class="rate-grid">
            <div class="rate-pair" style="--count: {{ max(1, $count) }}">
                @foreach ($c['services'] as $s)
                    @php $p = 'pricing.services.@'.$s['id']; @endphp
                    <article class="rate-card cms-item {{ $loop->odd ? 'is-light' : 'is-dark' }} {{ $s['hidden'] ? 'is-hidden' : '' }}"
                             id="service-{{ $s['id'] }}" data-cms-id="{{ $s['id'] }}"
                             @if (cms_editing()) data-cms-item="{{ json_encode(['price' => $s['price'], 'sample' => $s['sample'], 'icon' => $s['icon'], 'topic' => $s['topic']]) }}" @endif>
                        <x-cms.item-tools collection="pricing.services" :id="$s['id']" :hidden="$s['hidden']" :gear="true" :first="$loop->first" :last="$loop->last" />
                        <div class="rate-top">
                            <x-asset-icon :name="$s['icon']" />
                            @if ($s['sample'] ?? false)
                                <span class="rate-label">{{ t($c['sample'], 'pricing.sample') }}</span>
                            @endif
                        </div>
                        <h3>{{ t($s['name'], $p.'.name') }}</h3>
                        <p class="rate-price" @if (cms_editing()) data-cms-open="pricing.services|{{ $s['id'] }}" title="Klik untuk mengatur harga" @endif>
                            @if ($s['price'] === null)
                                <span class="rate-ask">{{ t($c['ask_price'], 'pricing.ask_price') }}</span>
                            @else
                                <span class="rate-amount">{{ t(rupiah($s['price'])) }}</span>
                                <span class="rate-unit">{{ t($s['unit'], $p.'.unit') }}</span>
                            @endif
                        </p>
                        <hr class="hair">
                        <p class="rate-desc">{{ t($s['description'], $p.'.description') }}</p>
                        <button type="button" class="btn {{ $loop->odd ? 'btn-green' : 'btn-line' }}"
                                @click="openWa('{{ $s['topic'] }}', $event)">{{ t($s['button'], $p.'.button') }}</button>
                    </article>
                @endforeach
            </div>
            @if (cms_editing() && $count === 0)
                <p class="cms-empty">Belum ada kartu harga. Bagian ini tidak tampil bagi pengunjung sampai ada satu kartu yang terlihat.</p>
            @endif
            <x-cms.add collection="pricing.services" label="Tambah kartu harga" />
        </div>
    </div>
</section>
