@props(['c'])
<section id="research" class="research cms-section {{ $c['hidden'] ? 'is-hidden' : '' }}">
    <x-cms.section-bar section="research" label="Jurnal" :hidden="$c['hidden']" />
    <div class="inner reveal">
        <div class="research-intro">
            <p class="label">{{ t($c['label'], 'research.label') }}</p>
            <h2>{{ t($c['title'], 'research.title') }}</h2>
            <p>{{ t($c['text'], 'research.text') }}</p>
        </div>

        <div class="journal-wrap">
            <ul class="journal-list">
                @foreach ($c['items'] as $item)
                    @php
                        $p = 'research.items.@'.$item['id'];
                        $pdf = $item['pdf'] ?? null;
                    @endphp
                    <li class="journal-row mertasari-art cms-item {{ $item['hidden'] ? 'is-hidden' : '' }}" data-cms-id="{{ $item['id'] }}"
                        @if (cms_editing()) data-cms-item="{{ json_encode(['pdf' => $pdf ? ['name' => $pdf['name'], 'size' => $pdf['size'], 'src' => $pdf['src']] : null]) }}" @endif>
                        <x-cms.item-tools collection="research.items" :id="$item['id']" :hidden="$item['hidden']" :gear="true" :first="$loop->first" :last="$loop->last" />
                        <div class="journal-cover" aria-hidden="true"><i></i>@if ($pdf)<b>PDF</b>@endif</div>
                        <div class="journal-body">
                            @if (! $pdf)
                                <p class="status">{{ t($c['sample'], 'research.sample') }}</p>
                            @endif
                            <h3>{{ t($item['title'], $p.'.title') }}</h3>
                            <p class="journal-meta">{{ t($item['meta'], $p.'.meta') }}</p>
                            <div class="journal-actions">
                                @if ($pdf)
                                    <button type="button" class="link-under" @click="openJournal('{{ $item['id'] }}', $event)">{{ t(['en' => 'Preview PDF', 'id' => 'Pratinjau PDF']) }}</button>
                                    <a class="link-under" href="{{ $pdf['src'] }}" download="{{ $pdf['name'] }}">{{ t(['en' => 'Download PDF', 'id' => 'Unduh PDF']) }}</a>
                                @else
                                    <button type="button" class="link-under" @click="openJournal('{{ $item['id'] }}', $event)">{{ t($c['preview'], 'research.preview') }}</button>
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
            <x-cms.add collection="research.items" label="Tambah entri jurnal" />
        </div>
    </div>
</section>
