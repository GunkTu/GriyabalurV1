<?php

namespace App\Cms;

/**
 * Decides whether the draft may go live (PRD section 5, "Verifikasi").
 * Errors block publishing. Warnings are shown and the admin may still go on.
 */
class PublishChecker
{
    private const SECTION_LABELS = [
        'hero' => 'Pembuka',
        'about' => 'Cerita',
        'pricing' => 'Harga',
        'faq' => 'FAQ',
        'facilities' => 'Fasilitas',
        'gallery' => 'Galeri',
        'photos' => 'Foto',
        'kopi' => 'Kopi Balur',
        'research' => 'Jurnal',
        'visit' => 'Lokasi',
        'topics' => 'Pesan WhatsApp',
        'site' => 'Pengaturan situs',
    ];

    /** @return array{errors: list<string>, warnings: list<string>} */
    public static function check(array $doc): array
    {
        $errors = [];
        $warnings = [];

        foreach (['hero', 'about', 'pricing', 'faq', 'facilities', 'gallery', 'photos', 'kopi', 'research', 'visit', 'topics', 'site'] as $root) {
            if (isset($doc[$root]) && is_array($doc[$root]) && ! ($doc[$root]['hidden'] ?? false)) {
                self::walk($doc[$root], $root, self::SECTION_LABELS[$root], $errors);
            }
        }

        $service = array_filter($doc['pricing']['services'] ?? [], fn ($s) => ! ($s['hidden'] ?? false));
        if (! ($doc['pricing']['hidden'] ?? false) && array_filter($service, fn ($s) => $s['sample'] ?? false)) {
            $warnings[] = 'Masih ada kartu harga yang bertanda "contoh harga".';
        }
        if (! ($doc['site']['contact_verified'] ?? false)) {
            $warnings[] = 'Kontak (telepon, WhatsApp, alamat) belum ditandai terverifikasi, jadi tombol WhatsApp dan Maps tetap nonaktif.';
        }
        if (! ($doc['pricing']['hidden'] ?? false) && ! $service) {
            $warnings[] = 'Bagian Harga tampil tetapi tidak punya kartu.';
        }
        if (! ($doc['research']['hidden'] ?? false)) {
            $noPdf = array_filter($doc['research']['items'] ?? [], fn ($j) => ! ($j['hidden'] ?? false) && empty($j['pdf']));
            if ($noPdf) {
                $warnings[] = count($noPdf).' entri jurnal belum punya PDF, jadi tampil sebagai contoh tanpa berkas.';
            }
        }
        if (empty(array_filter($doc['photos'] ?? [], fn ($p) => ! ($p['hidden'] ?? false)))) {
            $warnings[] = 'Tidak ada foto yang tampil, jadi galeri dan fasilitas akan kosong.';
        }

        return ['errors' => array_values(array_unique($errors)), 'warnings' => $warnings];
    }

    private static function walk(array $node, string $path, string $trail, array &$errors): void
    {
        if (Doc::isPair($node)) {
            $en = trim($node['en']) === '';
            $id = trim($node['id']) === '';
            if ($en || $id) {
                $errors[] = $trail.': teks '.($en && $id ? 'Inggris dan Indonesia' : ($en ? 'bahasa Inggris' : 'bahasa Indonesia')).' masih kosong.';
            }

            return;
        }

        foreach ($node as $key => $value) {
            if (! is_array($value)) {
                continue;
            }
            if ($value['hidden'] ?? false) {
                continue; // hidden items are not published, so they may stay incomplete
            }
            $label = $trail;
            if (is_int($key)) {
                $label .= ' › '.self::itemName($value, $key + 1);
            } elseif ($key !== 'items' && $key !== 'services' && $key !== 'paragraphs') {
                $label .= ' › '.self::keyLabel($key);
            }
            self::walk($value, $path.'.'.$key, $label, $errors);
        }
    }

    private static function itemName(array $item, int $position): string
    {
        foreach (['name', 'question', 'title'] as $field) {
            if (isset($item[$field]) && Doc::isPair($item[$field]) && trim($item[$field]['en']) !== '') {
                return '"'.$item[$field]['en'].'"';
            }
        }

        return 'item '.$position;
    }

    private static function keyLabel(string $key): string
    {
        return match ($key) {
            'title' => 'judul', 'label' => 'label', 'text' => 'teks', 'note' => 'catatan',
            'link' => 'tautan', 'description' => 'deskripsi', 'button' => 'tombol', 'name' => 'nama',
            'unit' => 'satuan', 'question' => 'pertanyaan', 'answer' => 'jawaban', 'alt' => 'teks alternatif',
            'line1' => 'judul baris 1', 'line2' => 'judul baris 2', 'cta' => 'tombol utama',
            'place' => 'lokasi', 'sample' => 'label contoh', 'meta' => 'keterangan', 'preview' => 'tombol lihat',
            'directions' => 'petunjuk arah', 'whatsapp' => 'tombol WhatsApp', 'caption' => 'keterangan video',
            'draft' => 'isi draf', 'seo' => 'SEO', 'ask_price' => 'teks tanyakan tarif',
            default => $key,
        };
    }
}
