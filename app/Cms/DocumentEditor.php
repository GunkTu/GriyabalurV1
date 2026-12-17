<?php

namespace App\Cms;

/**
 * Applies one editor action to the content document. Pure: it takes the
 * document and returns the changed document, so every rule is unit-testable.
 *
 * The browser never sends structure, only intent. New list items come from
 * server-side templates, and image data comes from the media library, so a
 * crafted request cannot write arbitrary shapes into the page.
 */
class DocumentEditor
{
    public const TOPICS = ['session', 'consult', 'preparation', 'product', 'general'];

    public const ICONS = ['icons/bowl', 'icons/talk', 'icons/chat', 'icons/book', 'icons/calendar'];

    /** Lists the editor may add to, remove from and re-order. */
    private const COLLECTIONS = ['pricing.services', 'faq.items', 'research.items', 'photos'];

    /** Sections that can be hidden. The hero and the contact block are always shown. */
    private const SECTIONS = ['about', 'pricing', 'faq', 'facilities', 'gallery', 'kopi', 'research'];

    /** Roots whose text can be edited in place. Settings (site, topics) have their own form. */
    private const SET_ROOTS = ['hero', 'about', 'pricing', 'faq', 'facilities', 'gallery', 'photos', 'kopi', 'research', 'visit'];

    private const IMAGE_PATHS = ['hero.image', 'about.image', 'about.dialog.image', 'kopi.image', 'visit.image', 'gallery.video.poster'];

    private const LOCKED_KEYS = ['id', 'src', 'width', 'height', 'hidden', 'facility', 'pdf'];

    /** Changes to these alter derived markup, so the page reloads instead of patching text. */
    private const RELOAD_KEYS = ['price', 'icon', 'topic', 'initial', 'enabled', 'action', 'sample'];

    /**
     * @param  array<string,mixed>  $op  op, path, value, id, after, dir, hidden, media
     * @return array{doc: array, reload: bool, action: string, target: string, summary: string}
     */
    public static function apply(array $doc, array $op): array
    {
        $result = match ($op['op'] ?? null) {
            'set' => self::set($doc, $op),
            'insert' => self::insert($doc, $op),
            'remove' => self::remove($doc, $op),
            'move' => self::move($doc, $op),
            'hide' => self::hide($doc, $op),
            'image' => self::image($doc, $op),
            'video' => self::video($doc, $op),
            'pdf' => self::pdf($doc, $op),
            default => throw new CmsException('Aksi tidak dikenal.'),
        };

        // Drop the PHP reference slots left behind by path walking, so callers get a plain array.
        $result['doc'] = json_decode(json_encode($result['doc']), true);

        return $result;
    }

    // ---- text and values -----------------------------------------------------

    private static function set(array $doc, array $op): array
    {
        $path = (string) ($op['path'] ?? '');
        $segments = explode('.', $path);
        $key = end($segments);

        if (! in_array($segments[0], self::SET_ROOTS, true)) {
            throw new CmsException('Bagian ini diubah lewat menu Pengaturan di panel admin.', 403);
        }

        // "id" is both a locked item key and the Indonesian language key of a text pair.
        $isLanguage = in_array($key, ['en', 'id'], true) && count($segments) > 1
            && Doc::isPair(Doc::get($doc, implode('.', array_slice($segments, 0, -1))));
        if ($isLanguage) {
            $key = '#'.$key; // never matches the special keys below
        }

        if (in_array($key, self::LOCKED_KEYS, true)) {
            throw new CmsException('Nilai ini tidak dapat diubah langsung.', 403);
        }

        $ref = &Doc::resolve($doc, $path);
        $value = $op['value'] ?? null;

        if ($key === 'action') {
            $ref = self::faqAction($value);
        } elseif ($key === 'price') {
            $ref = self::price($value);
        } elseif ($key === 'icon') {
            $ref = self::oneOf($value, self::ICONS, 'Ikon');
        } elseif ($key === 'topic') {
            $ref = self::oneOf($value, self::TOPICS, 'Tujuan pesan');
        } elseif ($key === 'initial') {
            $ids = array_column($doc['faq']['items'], 'id');
            $ref = self::oneOf($value, $ids, 'Pertanyaan pengantar');
        } elseif (is_bool($ref)) {
            $ref = filter_var($value, FILTER_VALIDATE_BOOLEAN);
        } elseif (is_string($ref)) {
            $ref = self::text($value);
        } else {
            throw new CmsException('Nilai ini tidak dapat diubah dengan cara ini.', 422);
        }

        return [
            'doc' => $doc,
            'reload' => in_array($key, self::RELOAD_KEYS, true),
            'action' => 'edit',
            'target' => $path,
            'summary' => 'Mengubah '.$path,
        ];
    }

    public static function text(mixed $value): string
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            throw new CmsException('Teks tidak boleh kosong. Isi teksnya, atau sembunyikan itemnya.', 422);
        }
        if (! is_string($value) && ! is_numeric($value)) {
            throw new CmsException('Teks tidak valid.');
        }
        $text = strip_tags((string) $value);
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = preg_replace('/[^\P{C}\n]/u', '', $text) ?? '';

        if (mb_strlen($text) > 2000) {
            throw new CmsException('Teks terlalu panjang (maksimal 2000 karakter).');
        }

        return trim($text);
    }

    private static function price(mixed $value): ?int
    {
        if ($value === null || $value === '' || $value === false) {
            return null; // empty means "ask for pricing". It is not zero.
        }
        if (! is_numeric($value) || (string) (int) $value !== (string) (int) round((float) $value) || (int) $value < 1 || (int) $value > 1_000_000_000) {
            throw new CmsException('Harga harus berupa angka rupiah antara 1 dan 1.000.000.000, atau kosongkan untuk "Tanyakan tarif".');
        }

        return (int) $value;
    }

    private static function oneOf(mixed $value, array $allowed, string $label): string
    {
        if (! is_string($value) || ! in_array($value, $allowed, true)) {
            throw new CmsException($label.' tidak valid.');
        }

        return $value;
    }

    private static function faqAction(mixed $value): ?array
    {
        if ($value === null || $value === false || $value === '') {
            return null;
        }
        $topic = is_array($value) ? ($value['topic'] ?? null) : $value;

        return [
            'topic' => self::oneOf($topic, self::TOPICS, 'Tujuan pesan'),
            'label' => ['en' => 'Ask our team', 'id' => 'Tanya tim kami'],
        ];
    }

    // ---- lists ----------------------------------------------------------------------

    private static function insert(array $doc, array $op): array
    {
        $path = (string) ($op['path'] ?? '');
        self::assertCollection($path);

        $item = match ($path) {
            'pricing.services' => self::newService(is_array($op['fields'] ?? null) ? $op['fields'] : null),
            'faq.items' => self::newFaq(),
            'research.items' => self::newJournal(is_array($op['fields'] ?? null) ? $op['fields'] : null, $op['media'] ?? null),
            'photos' => self::newPhoto($op['media'] ?? null),
        };

        $list = &Doc::resolve($doc, $path);
        $at = count($list);
        if (! empty($op['after'])) {
            foreach ($list as $i => $existing) {
                if (($existing['id'] ?? null) === $op['after']) {
                    $at = $i + 1;
                    break;
                }
            }
        }
        array_splice($list, $at, 0, [$item]);

        return [
            'doc' => $doc, 'reload' => true, 'action' => 'add', 'target' => $path.'.@'.$item['id'],
            'summary' => 'Menambah item di '.$path,
        ];
    }

    private static function remove(array $doc, array $op): array
    {
        [$collection, $id] = self::splitItem((string) ($op['path'] ?? ''));

        $list = &Doc::resolve($doc, $collection);
        $before = count($list);
        $list = array_values(array_filter($list, fn ($item) => ($item['id'] ?? null) !== $id));
        if (count($list) === $before) {
            throw new CmsException('Item tidak ditemukan. Muat ulang halaman.', 404);
        }

        self::repairFaqInitial($doc);

        return [
            'doc' => $doc, 'reload' => true, 'action' => 'remove', 'target' => $collection.'.@'.$id,
            'summary' => 'Menghapus item dari '.$collection,
        ];
    }

    private static function move(array $doc, array $op): array
    {
        [$collection, $id] = self::splitItem((string) ($op['path'] ?? ''));
        $dir = (int) ($op['dir'] ?? 0) <=> 0;
        if ($dir === 0) {
            throw new CmsException('Arah pindah tidak valid.');
        }

        $list = &Doc::resolve($doc, $collection);
        $from = null;
        foreach ($list as $i => $item) {
            if (($item['id'] ?? null) === $id) {
                $from = $i;
                break;
            }
        }
        if ($from === null) {
            throw new CmsException('Item tidak ditemukan. Muat ulang halaman.', 404);
        }
        $to = $from + $dir;
        if ($to >= 0 && $to < count($list)) {
            [$list[$from], $list[$to]] = [$list[$to], $list[$from]];
        }

        return [
            'doc' => $doc, 'reload' => true, 'action' => 'move', 'target' => $collection.'.@'.$id,
            'summary' => 'Memindah item di '.$collection,
        ];
    }

    private static function hide(array $doc, array $op): array
    {
        $path = (string) ($op['path'] ?? '');
        $hidden = filter_var($op['hidden'] ?? true, FILTER_VALIDATE_BOOLEAN);

        if (in_array($path, self::SECTIONS, true)) {
            $doc[$path]['hidden'] = $hidden;
        } else {
            [$collection, $id] = self::splitItem($path);
            $item = &Doc::resolve($doc, $collection.'.@'.$id);
            $item['hidden'] = $hidden;
            unset($item);
            self::repairFaqInitial($doc);
        }

        return [
            'doc' => $doc, 'reload' => true, 'action' => 'hide', 'target' => $path,
            'summary' => ($hidden ? 'Menyembunyikan ' : 'Menampilkan ').$path,
        ];
    }

    private static function assertCollection(string $path): void
    {
        if (! in_array($path, self::COLLECTIONS, true)) {
            throw new CmsException('Daftar ini tidak dapat diubah.', 403);
        }
    }

    /** @return array{0:string,1:string} collection path and item id */
    private static function splitItem(string $path): array
    {
        $pos = strrpos($path, '.@');
        if ($pos === false) {
            throw new CmsException('Alamat item tidak valid.');
        }
        $collection = substr($path, 0, $pos);
        self::assertCollection($collection);

        return [$collection, substr($path, $pos + 2)];
    }

    /** The FAQ opens one answer at load. Keep that pointing at a visible question. */
    private static function repairFaqInitial(array &$doc): void
    {
        $visible = array_values(array_filter($doc['faq']['items'] ?? [], fn ($i) => ! ($i['hidden'] ?? false)));
        $ids = array_column($visible, 'id');
        if (! in_array($doc['faq']['initial'] ?? null, $ids, true)) {
            $doc['faq']['initial'] = $ids[0] ?? '';
        }
    }

    // ---- images and video ------------------------------------------------------------------

    private static function image(array $doc, array $op): array
    {
        $path = (string) ($op['path'] ?? '');
        $media = $op['media'] ?? null;
        if (! is_array($media) || ($media['kind'] ?? '') !== 'image') {
            throw new CmsException('Pilih gambar dari pustaka media.');
        }
        $isPhoto = (bool) preg_match('/^photos\.@[A-Za-z0-9_-]+$/', $path);
        if (! $isPhoto && ! in_array($path, self::IMAGE_PATHS, true)) {
            throw new CmsException('Gambar ini tidak dapat diganti.', 403);
        }

        $ref = &Doc::resolve($doc, $path);
        $ref['src'] = $media['src'];
        $ref['width'] = (int) $media['width'];
        $ref['height'] = (int) $media['height'];

        return [
            'doc' => $doc, 'reload' => true, 'action' => 'image', 'target' => $path,
            'summary' => 'Mengganti gambar '.$path,
        ];
    }

    private static function video(array $doc, array $op): array
    {
        $media = $op['media'] ?? null;
        if (! is_array($media) || ($media['kind'] ?? '') !== 'video') {
            throw new CmsException('Pilih video MP4 dari pustaka media.');
        }
        $doc['gallery']['video']['src'] = $media['src'];

        return [
            'doc' => $doc, 'reload' => true, 'action' => 'image', 'target' => 'gallery.video.src',
            'summary' => 'Mengganti video galeri',
        ];
    }

    // ---- templates for new items ------------------------------------------------------------------

    /**
     * A new price card. With $fields (from the "Tambah kartu" form) the name, price,
     * unit and description come from the editor; every value is validated here.
     * A language left empty copies the other one, so the card can always be published.
     */
    private static function newService(?array $fields = null): array
    {
        $card = [
            'id' => Doc::newId('svc'),
            'hidden' => false,
            'icon' => 'icons/bowl',
            'name' => ['en' => 'New service', 'id' => 'Layanan baru'],
            'price' => null, // shows "Ask for pricing" until a price is set
            'sample' => false,
            'unit' => ['en' => '/ session', 'id' => '/ sesi'],
            'description' => ['en' => 'Describe this service.', 'id' => 'Jelaskan layanan ini.'],
            'button' => ['en' => 'Ask about this', 'id' => 'Tanya layanan ini'],
            'topic' => 'general',
        ];
        if ($fields === null) {
            return $card;
        }

        $pair = function (string $key, bool $required, string $label) use ($fields, &$card) {
            $given = is_array($fields[$key] ?? null) ? $fields[$key] : [];
            $en = trim((string) ($given['en'] ?? ''));
            $id = trim((string) ($given['id'] ?? ''));
            if ($en === '' && $id === '') {
                if ($required) {
                    throw new CmsException($label.' wajib diisi.', 422);
                }

                return;
            }
            $card[$key] = [
                'en' => self::text($en !== '' ? $en : $id),
                'id' => self::text($id !== '' ? $id : $en),
            ];
        };
        $pair('name', true, 'Judul kartu');
        $pair('unit', false, 'Satuan');
        $pair('description', false, 'Deskripsi');

        $card['price'] = self::price($fields['price'] ?? null);
        if (isset($fields['icon'])) {
            $card['icon'] = self::oneOf($fields['icon'], self::ICONS, 'Ikon');
        }
        if (isset($fields['topic'])) {
            $card['topic'] = self::oneOf($fields['topic'], self::TOPICS, 'Tujuan pesan');
        }

        return $card;
    }

    private static function newFaq(): array
    {
        return [
            'id' => Doc::newId('faq'),
            'hidden' => false,
            'question' => ['en' => 'New question', 'id' => 'Pertanyaan baru'],
            'answer' => ['en' => 'Write the answer here.', 'id' => 'Tulis jawabannya di sini.'],
            'action' => null,
        ];
    }

    /**
     * A new journal entry. From the "Tambah entri" form it may come with a title,
     * a citation line and a PDF already picked from the media library.
     */
    private static function newJournal(?array $fields = null, mixed $media = null): array
    {
        $entry = [
            'id' => Doc::newId('journal'),
            'hidden' => false,
            'title' => ['en' => 'New entry', 'id' => 'Entri baru'],
            'meta' => ['en' => 'Authors · Journal · Year', 'id' => 'Penulis · Jurnal · Tahun'],
            'pdf' => null,
        ];
        if ($fields !== null) {
            foreach (['title' => true, 'meta' => false] as $key => $required) {
                $given = is_array($fields[$key] ?? null) ? $fields[$key] : [];
                $en = trim((string) ($given['en'] ?? ''));
                $id = trim((string) ($given['id'] ?? ''));
                if ($en === '' && $id === '') {
                    if ($required) {
                        throw new CmsException('Judul entri wajib diisi.', 422);
                    }

                    continue;
                }
                $entry[$key] = [
                    'en' => self::text($en !== '' ? $en : $id),
                    'id' => self::text($id !== '' ? $id : $en),
                ];
            }
        }
        if ($media !== null) {
            $entry['pdf'] = self::pdfDescriptor($media);
        }

        return $entry;
    }

    /** What the page needs to preview and download a PDF. Comes from the library, never from the browser. */
    private static function pdfDescriptor(mixed $media): array
    {
        if (! is_array($media) || ($media['kind'] ?? '') !== 'pdf') {
            throw new CmsException('Pilih berkas PDF dari pustaka media.');
        }

        return [
            'media_id' => (int) $media['id'],
            'src' => $media['src'],
            'name' => (string) ($media['name'] ?? 'jurnal.pdf'),
            'size' => (int) ($media['size'] ?? 0),
        ];
    }

    /** Attach a library PDF to a journal entry, or detach it (no media given). */
    private static function pdf(array $doc, array $op): array
    {
        [$collection, $id] = self::splitItem((string) ($op['path'] ?? ''));
        if ($collection !== 'research.items') {
            throw new CmsException('PDF hanya untuk entri jurnal.', 403);
        }
        $list = &Doc::resolve($doc, $collection);
        $found = false;
        foreach ($list as &$entry) {
            if (($entry['id'] ?? null) === $id) {
                $entry['pdf'] = isset($op['media']) ? self::pdfDescriptor($op['media']) : null;
                $found = true;
            }
        }
        unset($entry);
        if (! $found) {
            throw new CmsException('Entri tidak ditemukan. Muat ulang halaman.', 404);
        }

        return [
            'doc' => $doc, 'reload' => true, 'action' => 'pdf', 'target' => $collection.'.@'.$id,
            'summary' => isset($op['media']) ? 'Memasang PDF pada entri jurnal' : 'Melepas PDF dari entri jurnal',
        ];
    }

    private static function newPhoto(mixed $media): array
    {
        if (! is_array($media) || ($media['kind'] ?? '') !== 'image') {
            throw new CmsException('Pilih foto dari pustaka media.');
        }

        return [
            'id' => Doc::newId('photo'),
            'hidden' => false,
            'facility' => false,
            'src' => $media['src'],
            'width' => (int) $media['width'],
            'height' => (int) $media['height'],
            'title' => ['en' => 'New photo', 'id' => 'Foto baru'],
            'alt' => [
                'en' => $media['alt_en'] ?: 'Photo of the space',
                'id' => $media['alt_id'] ?: 'Foto ruangan',
            ],
        ];
    }
}
