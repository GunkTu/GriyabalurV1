@props(['section', 'label', 'hidden' => false])
@if (cms_editing())
    <div class="cms-ui cms-section-bar">
        <span>{{ $label }}</span>
        @if ($hidden)
            <em>Tersembunyi · tidak tampil bagi pengunjung</em>
        @endif
        <button type="button" @click="$store.cms.hide(@js($section), {{ $hidden ? 'false' : 'true' }})">
            {{ $hidden ? 'Tampilkan bagian' : 'Sembunyikan bagian' }}
        </button>
    </div>
@endif
