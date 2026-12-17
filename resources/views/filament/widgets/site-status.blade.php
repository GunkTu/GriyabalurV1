@php
    $stat = 'min-width:11rem';
    $label = 'font-size:.8rem;color:#6b7280;margin-bottom:.15rem';
    $value = 'font-size:1.05rem;font-weight:600';
@endphp
<x-filament-widgets::widget>
    <x-filament::section heading="Status situs">
        <div style="display:flex;flex-wrap:wrap;gap:1.25rem 2.5rem">
            <div style="{{ $stat }}">
                <div style="{{ $label }}">Versi tayang</div>
                <div style="{{ $value }}">v{{ $version }}
                    @if ($publishedAt)<span style="font-size:.85rem;font-weight:400;color:#6b7280">· {{ $publishedAt->translatedFormat('d M Y H:i') }}</span>@endif
                </div>
            </div>
            <div style="{{ $stat }}">
                <div style="{{ $label }}">Draf</div>
                <div style="{{ $value }};{{ $dirty ? 'color:#b45309' : '' }}">{{ $dirty ? 'Ada perubahan belum terbit' : 'Sama dengan versi tayang' }}</div>
            </div>
            <div style="{{ $stat }}">
                <div style="{{ $label }}">Pemeliharaan</div>
                <div style="{{ $value }};{{ $maintenance ? 'color:#b42318' : '' }}">{{ $maintenance ? 'Aktif' : 'Mati' }}</div>
            </div>
            <div style="{{ $stat }}">
                <div style="{{ $label }}">Mesin pencari</div>
                <div style="{{ $value }}">{{ $indexable ? 'Boleh mengindeks' : 'Diblokir (noindex)' }}</div>
            </div>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:.75rem;margin-top:1.25rem">
            <x-filament::button tag="a" href="/edit" icon="heroicon-o-pencil-square">Edit situs</x-filament::button>
            <x-filament::button tag="a" href="/" target="_blank" color="gray" icon="heroicon-o-arrow-top-right-on-square">Lihat situs</x-filament::button>
            @if ($dirty)
                <x-filament::button tag="a" href="/edit/preview" target="_blank" color="gray" icon="heroicon-o-eye">Pratinjau draf</x-filament::button>
            @endif
        </div>

        @if ($logs->isNotEmpty())
            <div style="margin-top:1.5rem">
                <div style="{{ $label }};font-weight:600">Aktivitas terbaru</div>
                <ul style="font-size:.875rem;list-style:none;margin:0;padding:0">
                    @foreach ($logs as $log)
                        <li style="display:flex;justify-content:space-between;gap:1rem;padding:.4rem 0;border-top:1px solid rgba(128,128,128,.2)">
                            <span>{{ $log->summary ?? $log->action }} <span style="color:#6b7280">· {{ $log->user?->name ?? 'sistem' }}</span></span>
                            <span style="flex-shrink:0;color:#6b7280">{{ $log->created_at?->diffForHumans() }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
