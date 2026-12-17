@props(['collection', 'id', 'hidden' => false, 'gear' => false, 'first' => false, 'last' => false])
@if (cms_editing())
    @php $ref = $collection.'.@'.$id; @endphp
    <div class="cms-ui cms-tools" role="toolbar" aria-label="Alat item">
        @if ($gear)
            <button type="button" @click="$store.cms.openItem(@js($collection), @js($id))">Atur</button>
        @endif
        <button type="button" @click="$store.cms.move(@js($ref), -1)" @disabled($first) aria-label="Pindah ke atas atau kiri">↑</button>
        <button type="button" @click="$store.cms.move(@js($ref), 1)" @disabled($last) aria-label="Pindah ke bawah atau kanan">↓</button>
        <button type="button" @click="$store.cms.hide(@js($ref), {{ $hidden ? 'false' : 'true' }})">{{ $hidden ? 'Tampilkan' : 'Sembunyikan' }}</button>
        <button type="button" class="is-danger" @click="$store.cms.remove(@js($ref))">Hapus</button>
    </div>
@endif
