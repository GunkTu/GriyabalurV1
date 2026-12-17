@props(['path', 'image', 'label' => 'Ganti gambar', 'pos' => 'br'])
@if (cms_editing())
    <button type="button" class="cms-ui cms-img-btn cms-img-btn--{{ $pos }}"
            data-cms-image="{{ json_encode(['path' => $path, 'src' => $image['src'], 'alt' => $image['alt']]) }}"
            @click="$store.cms.openImage($el)">
        {{ $label }}
    </button>
@endif
