<?php

namespace App\Cms;

/**
 * The sample content document (design.md v5). It seeds the first published
 * version and the first draft. After that the database is the source of truth.
 *
 * Conventions every other CMS class relies on:
 *  - a translatable value is exactly ['en' => string, 'id' => string]
 *  - list items have a stable string 'id' and an optional 'hidden' flag
 *  - sections that may be hidden carry 'hidden' => bool
 *  - an image is ['src', 'width', 'height', 'alt' => pair]
 */
class DefaultContent
{
    public static function make(): array
    {
        return [
            'site' => [
                'name' => 'Rumah Sehat Mertasari',
                'brand_top' => 'Rumah Sehat',
                'brand_sub' => 'MERTASARI',
                'address' => 'Jl. Mertasari No. 12T, Sanur',
                'phone_display' => '+62 819 1009 9960',
                'phone_tel' => '+628191009960',
                'whatsapp' => '628191009960',
                'maps_url' => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode('Jl. Mertasari No. 12T, Sanur'),
                'contact_verified' => false,
                'seo' => [
                    'title' => [
                        'en' => 'Rumah Sehat Mertasari — Balur therapy in Sanur, Bali',
                        'id' => 'Rumah Sehat Mertasari — Terapi Balur di Sanur, Bali',
                    ],
                    'description' => [
                        'en' => 'Balur therapy at Rumah Sehat Malang’s Mertasari branch in Sanur, Bali. Check sessions, pricing and how to visit.',
                        'id' => 'Terapi Balur di Rumah Sehat Malang cabang Mertasari, Sanur, Bali. Lihat sesi, harga, dan panduan kunjungan.',
                    ],
                ],
            ],

            'hero' => [
                'place' => self::p('Sanur, Bali', 'Sanur, Bali'),
                'title' => [
                    'line1' => self::p('Balur therapy', 'Terapi Balur'),
                    'line2' => self::p('in Bali', 'di Bali'),
                ],
                'description' => self::p(
                    'Discover Balur at Rumah Sehat Malang’s Mertasari branch in Sanur.',
                    'Kenali terapi Balur di Rumah Sehat Malang cabang Mertasari, Sanur.'
                ),
                'cta' => self::p('Ask about a session', 'Tanya jadwal terapi'),
                'link' => self::p('What is Balur?', 'Apa itu Balur?'),
                'image' => self::image('/assets/therapy.webp', 1672, 941,
                    'Illustration of a hand applying Balur paste to an arm',
                    'Ilustrasi tangan mengoleskan bahan balur pada lengan'),
            ],

            'about' => [
                'hidden' => false,
                'label' => self::p('Our story', 'Cerita kami'),
                'title' => self::p("From Malang\nto Sanur", "Dari Malang\nke Sanur"),
                'text' => self::p(
                    'Mertasari is the Sanur branch of Rumah Sehat Malang. Find out how our Bali team brings Balur therapy to the coast.',
                    'Mertasari adalah cabang Rumah Sehat Malang di Sanur. Kenali bagaimana tim kami di Bali menghadirkan terapi Balur di pesisir.'
                ),
                'link' => self::p('About our branch', 'Kenali cabang kami'),
                'image' => self::image('/assets/story.webp', 1170, 339,
                    'Illustration of a Sanur beach with palm trees and a fishing boat',
                    'Ilustrasi pantai Sanur dengan pohon kelapa dan perahu nelayan'),
                'dialog' => [
                    'label' => self::p('Mertasari, Sanur', 'Mertasari, Sanur'),
                    'title' => self::p('Our Sanur branch', 'Cabang Sanur'),
                    'paragraphs' => [
                        self::p(
                            'Rumah Sehat Mertasari is the Sanur branch of Rumah Sehat Malang. Our team in Bali offers Balur therapy and conversations before your first visit.',
                            'Rumah Sehat Mertasari adalah cabang Rumah Sehat Malang di Sanur. Tim kami di Bali menawarkan terapi Balur dan percakapan sebelum kunjungan pertama kamu.'
                        ),
                        self::p(
                            'Not sure where to begin? Send us a message and we will help you plan your visit.',
                            'Belum tahu harus mulai dari mana? Kirim pesan kepada kami dan kami bantu merencanakan kunjungan kamu.'
                        ),
                    ],
                    'image' => self::image('/assets/team.webp', 1254, 1254,
                        'Illustration of two people talking before a visit',
                        'Ilustrasi percakapan sebelum kunjungan'),
                ],
            ],

            'pricing' => [
                'hidden' => false,
                'label' => self::p('Plan your visit', 'Rencanakan kunjungan'),
                'title' => self::p("Sessions &\npricing", "Sesi &\nbiaya"),
                'note' => self::p(
                    'These prices are examples. Please check current fees with our Sanur team.',
                    'Harga di sini hanya contoh. Hubungi tim Sanur untuk mengetahui tarif yang berlaku.'
                ),
                'link' => self::p('Before your first visit', 'Kunjungan pertama'),
                'sample' => self::p('Sample price', 'Contoh harga'),
                'ask_price' => self::p('Ask for pricing', 'Tanyakan tarif'),
                'services' => [
                    [
                        'id' => 'balur-therapy',
                        'hidden' => false,
                        'icon' => 'icons/bowl',
                        'name' => self::p('Balur therapy', 'Terapi Balur'),
                        'price' => 350000,
                        'sample' => true,
                        'unit' => self::p('/ session', '/ sesi'),
                        'description' => self::p(
                            'Ask about availability and what a session includes.',
                            'Tanyakan ketersediaan dan cakupan sesi.'
                        ),
                        'button' => self::p('Ask about therapy', 'Tanya terapi'),
                        'topic' => 'session',
                    ],
                    [
                        'id' => 'consultation',
                        'hidden' => false,
                        'icon' => 'icons/talk',
                        'name' => self::p('Consultation', 'Konsultasi'),
                        'price' => 100000,
                        'sample' => true,
                        'unit' => self::p('/ session', '/ sesi'),
                        'description' => self::p(
                            'Talk with our team before your first visit.',
                            'Diskusi dengan tim sebelum kunjungan pertama.'
                        ),
                        'button' => self::p('Ask about a consultation', 'Tanya konsultasi'),
                        'topic' => 'consult',
                    ],
                ],
            ],

            'faq' => [
                'hidden' => false,
                'label' => self::p('Balur therapy', 'Terapi Balur'),
                'title' => self::p("Before your\nfirst visit", "Kunjungan\npertama"),
                'initial' => 'balur-intro',
                'items' => [
                    [
                        'id' => 'balur-intro',
                        'hidden' => false,
                        'question' => self::p('What is Balur therapy?', 'Apa itu terapi Balur?'),
                        'answer' => self::p(
                            'Balur is a traditional therapy in which a prepared paste is applied to the skin. Ask our team how a session works at the Sanur branch.',
                            'Balur adalah terapi tradisional dengan mengoleskan ramuan pada kulit. Tanyakan kepada tim kami bagaimana sesi berlangsung di cabang Sanur.'
                        ),
                        'action' => null,
                    ],
                    [
                        'id' => 'request-session',
                        'hidden' => false,
                        'question' => self::p('How can I request a session?', 'Bagaimana cara menjadwalkan sesi?'),
                        'answer' => self::p(
                            'Open a message draft, edit it as you like, then send it yourself on WhatsApp. Our team can share available times.',
                            'Buka draf pesan, ubah sesuai kebutuhan, lalu kirim sendiri lewat WhatsApp. Tim kami dapat menyampaikan jadwal yang tersedia.'
                        ),
                        'action' => ['topic' => 'session', 'label' => self::p('Ask about a session', 'Tanya jadwal terapi')],
                    ],
                    [
                        'id' => 'what-to-bring',
                        'hidden' => false,
                        'question' => self::p('What should I bring?', 'Apa yang perlu saya bawa?'),
                        'answer' => self::p(
                            'Wear something comfortable and bring your questions. Ask our team if there is anything else to prepare.',
                            'Kenakan pakaian yang nyaman dan siapkan pertanyaanmu. Tanyakan kepada tim kami jika ada hal lain yang perlu disiapkan.'
                        ),
                        'action' => ['topic' => 'preparation', 'label' => self::p('Plan your visit', 'Rencanakan kunjungan')],
                    ],
                ],
            ],

            'facilities' => [
                'hidden' => false,
                'label' => self::p('Our space', 'Ruang kami'),
                'title' => self::p('Our facilities', 'Fasilitas kami'),
                'note' => self::p('Photos are illustrations of the space.', 'Foto masih berupa ilustrasi ruangan.'),
            ],

            'gallery' => [
                'hidden' => false,
                'label' => self::p('Photos & video', 'Foto & video'),
                'title' => self::p('Mertasari gallery', 'Galeri Mertasari'),
                'note' => self::p(
                    'The photos and video are illustrations created for this preview.',
                    'Foto dan video adalah ilustrasi yang dibuat untuk pratinjau ini.'
                ),
                'video' => [
                    'enabled' => true,
                    'src' => '/assets/space/preview.mp4',
                    'poster' => self::image('/assets/space/path.webp', 762, 506,
                        'Illustration of a stepping-stone path through a tropical garden',
                        'Ilustrasi jalan setapak batu di taman tropis'),
                    'title' => self::p('A visit to Mertasari', 'Berkunjung ke Mertasari'),
                    'caption' => self::p('Sample video · 0:15', 'Video contoh · 0:15'),
                    'note' => self::p(
                        'This video is an illustration, not footage of the actual space.',
                        'Video ini adalah ilustrasi, bukan rekaman ruangan sebenarnya.'
                    ),
                ],
            ],

            'photos' => [
                self::photo('waiting', true, 'Waiting area', 'Ruang tunggu', 'Illustration of a waiting area with a rattan sofa and garden view', 'Ilustrasi ruang tunggu dengan sofa rotan dan pemandangan taman'),
                self::photo('session', true, 'Therapy room', 'Ruang terapi', 'Illustration of a therapy room with a treatment bed and sheer curtains', 'Ilustrasi ruang terapi dengan tempat tidur terapi dan tirai tipis'),
                self::photo('consultation', true, 'Consultation room', 'Ruang konsultasi', 'Illustration of a consultation room with a small table and two chairs', 'Ilustrasi ruang konsultasi dengan meja kecil dan dua kursi'),
                self::photo('entry', false, 'The entrance', 'Pintu masuk', 'Illustration of a wooden door and garden at the entrance', 'Ilustrasi pintu kayu dan taman di pintu masuk'),
                self::photo('blooms', false, 'Frangipani blossoms', 'Bunga kamboja', 'Illustration of frangipani flowers floating in a stone basin', 'Ilustrasi bunga kamboja mengapung di bejana batu'),
                self::photo('bowl', false, 'Balur preparation', 'Persiapan Balur', 'Illustration of a bowl of Balur paste beside folded towels', 'Ilustrasi semangkuk ramuan Balur di samping handuk terlipat'),
                self::photo('terrace', false, 'Garden terrace', 'Teras taman', 'Illustration of a garden terrace with carved doors and chairs', 'Ilustrasi teras taman dengan pintu berukir dan kursi'),
                self::photo('path', false, 'Garden path', 'Jalan setapak', 'Illustration of a stepping-stone path through a tropical garden', 'Ilustrasi jalan setapak batu di taman tropis'),
            ],

            'kopi' => [
                'hidden' => false,
                'label' => self::p('Featured product', 'Produk pilihan'),
                'title' => self::p('Kopi Balur', 'Kopi Balur'),
                'text' => self::p(
                    'Ask our Sanur team whether Kopi Balur is available during your visit.',
                    'Tanyakan kepada tim Sanur apakah Kopi Balur tersedia saat kamu berkunjung.'
                ),
                'link' => self::p('Product enquiries', 'Tanya produk'),
                'image' => self::image('/assets/kopi.webp', 1536, 337,
                    'Illustration of a Kopi Balur bottle among coffee beans',
                    'Ilustrasi botol Kopi Balur di antara biji kopi'),
            ],

            'research' => [
                'hidden' => false,
                'label' => self::p('Research', 'Penelitian'),
                'title' => self::p('Journal|articles', 'Artikel|jurnal'),
                'text' => self::p(
                    'Verified publications will appear here. Entries below only show how a listing will look.',
                    'Publikasi yang sudah diverifikasi akan tampil di sini. Entri di bawah hanya menunjukkan contoh tampilannya.'
                ),
                'sample' => self::p('Sample entry', 'Contoh entri'),
                'preview' => self::p('Preview', 'Lihat contoh'),
                'items' => [
                    [
                        'id' => 'journal-balur',
                        'hidden' => false,
                        'title' => self::p('Balur therapy', 'Terapi Balur'),
                        'meta' => self::p('Authors · Journal · Year', 'Penulis · Jurnal · Tahun'),
                    ],
                    [
                        'id' => 'journal-kopi',
                        'hidden' => false,
                        'title' => self::p('Kopi Balur', 'Kopi Balur'),
                        'meta' => self::p('Authors · Journal · Year', 'Penulis · Jurnal · Tahun'),
                    ],
                ],
            ],

            'visit' => [
                'label' => self::p('Contact us', 'Hubungi kami'),
                'title' => self::p('Visit us in Sanur', 'Temui kami di Sanur'),
                'whatsapp' => self::p('Chat on WhatsApp', 'Chat via WhatsApp'),
                'directions' => self::p('Get directions', 'Petunjuk arah'),
                'sample_contact' => self::p('Sample contact', 'Kontak contoh'),
                'image' => self::image('/assets/sanur.webp', 1024, 341,
                    'Illustration of the Sanur coast at sunrise',
                    'Ilustrasi pesisir Sanur saat matahari terbit'),
            ],

            // {name} is replaced with site.name, so renaming the place updates all five drafts.
            'topics' => [
                'session' => [
                    'title' => self::p('Ask about a session', 'Tanya jadwal terapi'),
                    'draft' => self::p(
                        'Hello {name}, I’d like to try a Balur session in Sanur. Could you let me know the available times and price?',
                        'Halo {name}, saya tertarik mengikuti terapi Balur di Sanur. Boleh minta informasi jadwal dan biayanya?'
                    ),
                ],
                'consult' => [
                    'title' => self::p('Ask about a consultation', 'Tanya konsultasi'),
                    'draft' => self::p(
                        'Hello {name}, could I ask about consultation times and current fees in Sanur?',
                        'Halo {name}, boleh minta informasi jadwal dan tarif konsultasi di Sanur?'
                    ),
                ],
                'preparation' => [
                    'title' => self::p('Plan your visit', 'Rencanakan kunjungan'),
                    'draft' => self::p(
                        'Hello {name}, what should I wear or bring to my first Balur session?',
                        'Halo {name}, apa yang perlu saya pakai atau bawa pada sesi Balur pertama?'
                    ),
                ],
                'product' => [
                    'title' => self::p('Kopi Balur', 'Kopi Balur'),
                    'draft' => self::p(
                        'Hello {name}, is Kopi Balur available at your Sanur branch? Could you tell me about the product and its price?',
                        'Halo {name}, apakah Kopi Balur tersedia di cabang Sanur? Boleh minta informasi produk dan harganya?'
                    ),
                ],
                'general' => [
                    'title' => self::p('Contact our team', 'Hubungi tim kami'),
                    'draft' => self::p(
                        'Hello {name}, I have a question about visiting the Sanur branch.',
                        'Halo {name}, saya ingin bertanya mengenai kunjungan ke cabang Sanur.'
                    ),
                ],
            ],
        ];
    }

    /** @return array{en:string,id:string} */
    private static function p(string $en, string $id): array
    {
        return ['en' => $en, 'id' => $id];
    }

    private static function image(string $src, int $w, int $h, string $altEn, string $altId): array
    {
        return ['src' => $src, 'width' => $w, 'height' => $h, 'alt' => self::p($altEn, $altId)];
    }

    private static function photo(string $id, bool $facility, string $en, string $idTitle, string $altEn, string $altId): array
    {
        return [
            'id' => $id,
            'hidden' => false,
            'facility' => $facility,
            'src' => "/assets/space/{$id}.webp",
            'width' => 762,
            'height' => 506,
            'title' => self::p($en, $idTitle),
            'alt' => self::p($altEn, $altId),
        ];
    }
}
