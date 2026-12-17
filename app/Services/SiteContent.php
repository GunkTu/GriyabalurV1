<?php

namespace App\Services;

/**
 * Turns the content document (see App\Cms\DefaultContent) into the data the
 * Blade views and the browser script need.
 *
 * Public mode drops hidden sections and items. Edit mode keeps them, flagged,
 * so editors can see and bring them back.
 */
class SiteContent
{
    public function heritage(array $doc, bool $editing = false, bool $indexable = false): array
    {
        $site = $doc['site'];
        $visible = fn (array $list) => array_values(array_filter($list, fn ($i) => ! ($i['hidden'] ?? false)));
        $shown = fn (array $list) => $editing ? array_values($list) : $visible($list);

        $photos = $visible($doc['photos']);
        $facilities = array_values(array_filter($photos, fn ($p) => $p['facility'] ?? false));
        $rest = array_values(array_filter($photos, fn ($p) => ! ($p['facility'] ?? false)));

        $video = $this->video($doc['gallery']['video'] ?? null);
        // Gallery thumbnails prefer photos not already shown under Facilities (design 9).
        $thumbs = array_slice(array_merge($rest, $facilities), 0, $video ? 4 : 6);

        $services = $shown($doc['pricing']['services']);
        $faqItems = $shown($doc['faq']['items']);
        $journal = $shown($doc['research']['items']);

        $on = fn (string $key) => ! ($doc[$key]['hidden'] ?? false);

        $has = [
            'about' => $on('about'),
            'pricing' => $on('pricing') && count($visible($doc['pricing']['services'])) > 0,
            'faq' => $on('faq') && count($visible($doc['faq']['items'])) > 0,
            'facilities' => $on('facilities') && count($facilities) > 0,
            'gallery' => $on('gallery') && (count($photos) > 0 || $video !== null),
            'video' => $on('gallery') && $video !== null,
            'kopi' => $on('kopi'),
            'research' => $on('research') && count($visible($doc['research']['items'])) > 0,
        ];

        // In edit mode every section is drawn so it can be shown again or filled in.
        $render = $editing ? array_map(fn () => true, $has) : $has;

        $data = [
            'theme' => 'heritage',
            'base' => '',
            'editing' => $editing,
            'indexable' => $indexable,
            'site' => $site,
            'title' => $site['seo']['title'],
            'description' => $site['seo']['description'],
            'has' => $has,
            'render' => $render,
            'hero' => $doc['hero'],
            'about' => $doc['about'],
            'pricing' => ['services' => $services] + $doc['pricing'],
            'faq' => ['items' => $faqItems] + $doc['faq'],
            'facilities' => ['items' => $facilities] + $doc['facilities'],
            'gallery' => ['thumbs' => $thumbs, 'video' => $video] + $doc['gallery'],
            'kopi' => $doc['kopi'],
            'research' => ['items' => $journal] + $doc['research'],
            'visit' => $doc['visit'],
            'photoCount' => count($photos),
        ];

        $data['js'] = $this->scriptPayload($doc, $photos, $video, $visible($doc['research']['items']));

        return $data;
    }

    /** The video block only exists when it is switched on and has a file. */
    private function video(?array $video): ?array
    {
        if (! $video || ! ($video['enabled'] ?? false) || empty($video['src'])) {
            return null;
        }

        return $video + [
            'label' => [
                'en' => 'Play video: '.$video['title']['en'],
                'id' => 'Putar video: '.$video['title']['id'],
            ],
        ];
    }

    /**
     * Data the browser needs for dialogs, message drafts and the photo viewer.
     * Drafts are built client-side only and are never stored or logged (PRD 3).
     */
    private function scriptPayload(array $doc, array $photos, ?array $video, array $journal): array
    {
        $site = $doc['site'];
        $name = $site['name'];

        $topics = [];
        foreach ($doc['topics'] as $key => $topic) {
            $topics[$key] = [
                'title' => $topic['title'],
                'draft' => [
                    'en' => str_replace('{name}', $name, $topic['draft']['en']),
                    'id' => str_replace('{name}', $name, $topic['draft']['id']),
                ],
            ];
        }

        $dialog = $doc['about']['dialog'];

        return [
            'phone' => $site['phone_tel'],
            'phoneDisplay' => $site['phone_display'],
            'whatsapp' => $site['whatsapp'],
            'verified' => (bool) $site['contact_verified'],
            'place' => $name,
            'maxLength' => 900,
            'title' => $site['seo']['title'],
            'faqInitial' => $doc['faq']['initial'] ?? null,
            'topics' => $topics,
            'story' => [
                'label' => $dialog['label'],
                'title' => $dialog['title'],
                'paragraphs' => $dialog['paragraphs'],
                'image' => $dialog['image']['src'],
                'image_alt' => $dialog['image']['alt'],
            ],
            'photos' => array_map(fn ($p) => [
                'id' => $p['id'],
                'src' => $p['src'],
                'title' => $p['title'],
                'alt' => $p['alt'],
            ], $photos),
            'video' => $video ? [
                'src' => $video['src'],
                'poster' => $video['poster']['src'],
                'title' => $video['title'],
                'note' => $video['note'],
            ] : null,
            'journal' => array_map(fn ($j) => [
                'id' => $j['id'],
                'title' => $j['title'],
                'meta' => $j['meta'],
                'pdf' => ! empty($j['pdf']) ? ['src' => $j['pdf']['src'], 'name' => $j['pdf']['name'], 'size' => (int) $j['pdf']['size']] : null,
            ], $journal),
            'ui' => $this->ui(),
        ];
    }

    /** Interface wording used by dialogs. This is chrome, not editable page content. */
    private function ui(): array
    {
        return [
            'close' => ['en' => 'Close', 'id' => 'Tutup'],
            'to' => ['en' => 'To', 'id' => 'Untuk'],
            'message' => ['en' => 'Your message', 'id' => 'Pesan kamu'],
            'hint' => [
                'en' => 'You can edit this draft. Your message is only sent when you press Send in WhatsApp.',
                'id' => 'Draf ini bisa kamu edit. Pesan baru terkirim saat kamu menekan Kirim di WhatsApp.',
            ],
            'open' => ['en' => 'Open WhatsApp', 'id' => 'Buka WhatsApp'],
            'copy' => ['en' => 'Copy text', 'id' => 'Salin teks'],
            'copied' => ['en' => 'Copied', 'id' => 'Tersalin'],
            'selected' => ['en' => 'Text selected', 'id' => 'Teks dipilih'],
            'previewOnly' => [
                'en' => 'Sample contact: opening WhatsApp is turned off in this preview. You can still copy the draft.',
                'id' => 'Kontak contoh: membuka WhatsApp dinonaktifkan di pratinjau ini. Kamu tetap bisa menyalin draf.',
            ],
            'prev' => ['en' => 'Previous photo', 'id' => 'Foto sebelumnya'],
            'next' => ['en' => 'Next photo', 'id' => 'Foto berikutnya'],
            'photoOf' => ['en' => 'of', 'id' => 'dari'],
            'sampleEntry' => ['en' => 'Sample entry', 'id' => 'Contoh entri'],
            'journalWarning' => [
                'en' => 'No publication has been added yet. This only shows the layout of a journal entry. Do not treat it as a source.',
                'id' => 'Belum ada publikasi yang ditambahkan. Ini hanya menunjukkan tata letak entri jurnal. Jangan dianggap sebagai sumber.',
            ],
            'notAdded' => ['en' => 'Not yet added', 'id' => 'Belum ditambahkan'],
            'previewPdf' => ['en' => 'Preview PDF', 'id' => 'Pratinjau PDF'],
            'download' => ['en' => 'Download PDF', 'id' => 'Unduh PDF'],
            'openTab' => ['en' => 'Open in new tab', 'id' => 'Buka di tab baru'],
            'pdfFallback' => [
                'en' => 'If the document does not show here, use Open in new tab or Download PDF.',
                'id' => 'Jika dokumen tidak tampil di sini, gunakan Buka di tab baru atau Unduh PDF.',
            ],
            'journalFields' => [
                ['en' => 'Original title', 'id' => 'Judul asli'],
                ['en' => 'Authors', 'id' => 'Penulis'],
                ['en' => 'Source', 'id' => 'Sumber'],
                ['en' => 'Summary', 'id' => 'Ringkasan'],
                ['en' => 'Full text', 'id' => 'Naskah lengkap'],
            ],
        ];
    }
}
