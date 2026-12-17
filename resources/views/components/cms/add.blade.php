@props(['collection', 'label', 'after' => null])
@if (cms_editing())
    <button type="button" class="cms-ui cms-add" @click="{{ match ($collection) {
        'pricing.services' => '$store.cms.newCard('.json_encode($after).')',
        'research.items' => '$store.cms.newEntry('.json_encode($after).')',
        default => '$store.cms.add('.json_encode($collection).', '.json_encode($after).')',
    } }}">
        <span aria-hidden="true">+</span> {{ $label }}
    </button>
@endif
