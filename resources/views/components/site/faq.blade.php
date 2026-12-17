@props(['c'])
<section id="therapy" class="faq cms-section {{ $c['hidden'] ? 'is-hidden' : '' }}">
    <x-cms.section-bar section="faq" label="FAQ" :hidden="$c['hidden']" />
    <div class="inner reveal">
        <div class="faq-box">
            <img class="faq-flower" src="/assets/flower.webp" alt="" width="416" height="341" loading="lazy" aria-hidden="true">
            <div class="faq-head">
                <p class="label">{{ t($c['label'], 'faq.label') }}</p>
                <h2>{{ t($c['title'], 'faq.title') }}</h2>
            </div>

            <div class="faq-list">
                @foreach ($c['items'] as $item)
                    @php $open = $item['id'] === $c['initial']; $p = 'faq.items.@'.$item['id']; @endphp
                    <div class="faq-item cms-item {{ $open ? 'open' : '' }} {{ $item['hidden'] ? 'is-hidden' : '' }}"
                         :class="{ open: faq === '{{ $item['id'] }}' }" data-cms-id="{{ $item['id'] }}"
                         @if (cms_editing()) data-cms-item="{{ json_encode(['action' => $item['action']['topic'] ?? '', 'initial' => $open]) }}" @endif>
                        <x-cms.item-tools collection="faq.items" :id="$item['id']" :hidden="$item['hidden']" :gear="true" :first="$loop->first" :last="$loop->last" />
                        <h3>
                            <button type="button" id="faq-b-{{ $item['id'] }}" aria-controls="faq-p-{{ $item['id'] }}"
                                    aria-expanded="{{ $open ? 'true' : 'false' }}"
                                    :aria-expanded="faq === '{{ $item['id'] }}'"
                                    @click="toggleFaq('{{ $item['id'] }}')">
                                <span>{{ t($item['question'], $p.'.question') }}</span>
                                <i class="pm" aria-hidden="true"></i>
                            </button>
                        </h3>
                        <div class="faq-answer" id="faq-p-{{ $item['id'] }}" role="region"
                             aria-labelledby="faq-b-{{ $item['id'] }}"
                             @unless (cms_editing())
                                 @if (! $open) inert @endif
                                 :inert="faq !== '{{ $item['id'] }}'"
                             @endunless>
                            <div>
                                <p>{{ t($item['answer'], $p.'.answer') }}</p>
                                @if ($item['action'])
                                    <button type="button" class="link-under" @click="openWa('{{ $item['action']['topic'] }}', $event)">{{ t($item['action']['label'], $p.'.action.label') }}</button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
                <x-cms.add collection="faq.items" label="Tambah pertanyaan" />
            </div>
        </div>
    </div>
</section>
