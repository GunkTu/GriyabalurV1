# Rumah Sehat Mertasari — Framework dan implementasi

**Paket pengembangan v5 · 17 Desember 2026 · Laravel 13 dan Filament 5**

[PRD dan kriteria penerimaan](prd.md) · [Desain website dan panel](design.md) · [Setup lokal](#2-setup-lokal) · [Model data](#4-model-data) · [Deployment](#8-deployment-dan-pemulihan)

Bangun satu aplikasi Laravel. Blade merender halaman pengunjung, Alpine menangani interaksi di browser, dan Filament menyediakan panel di `/admin`. Kedua tema membaca versi terbit yang sama melalui satu layanan PHP. Panel menulis revisi tanpa mengubah data yang sedang dilihat pengunjung.

**Target pertama** — ubah satu tarif melalui panel, pratinjau di Heritage dan Modern, lalu terbitkan di lingkungan pengujian. Ikuti [U-01 hingga U-03](prd.md#6-skenario-uji-lintas-modul). Setelah alur ini lolos, pakai pola yang sama untuk konten lain.

## 1. Teknologi pilihan

| Bagian | Pilihan | Penggunaan di Mertasari |
| --- | --- | --- |
| Aplikasi | PHP 8.5, Laravel 13, Eloquent | Rute, validasi, aturan akses, dan data bersama |
| Tampilan publik | Blade, Tailwind CSS 4.1 atau lebih baru dalam seri 4, CSS khusus | Komponen bersama, dua tema, tipografi, dan tata letak responsif |
| Interaksi publik | Alpine.js 3 | Menu, bahasa, FAQ, galeri, dialog, dan draf WhatsApp |
| CMS | Filament 5, Livewire 4 | Formulir, tabel, unggahan, dan aksi penerbitan di `/admin` |
| Database | MySQL 8.4 LTS dengan `utf8mb4` | Konten dua bahasa, tarif, metadata media, akun, dan revisi |
| Peralatan pengembangan | Composer 2, Node.js 24 LTS, npm, Vite | Kelola dependensi dan buat aset produksi melalui skrip bawaan proyek |
| Server acuan | Nginx dan PHP-FPM 8.5 | Layani aplikasi dari direktori `public/` melalui HTTPS |

Gunakan transisi CSS untuk animasi dasar. Tambahkan GSAP hanya jika ada animasi berurutan yang sulit dikerjakan dengan CSS. Hormati `prefers-reduced-motion`. Untuk kebutuhan saat ini, halaman publik dapat membaca data langsung melalui Laravel tanpa layanan API terpisah.

Versi di atas merupakan target untuk proyek baru. Gunakan pembaruan patch yang kompatibel, simpan `composer.lock` dan `package-lock.json` di Git, lalu uji pembaruan di staging. Node.js dibutuhkan untuk membangun aset. Produksi dapat menyajikan hasil build tanpa menjalankan server pengembangan.

## 2. Setup lokal

Ekstrak ZIP di luar direktori aplikasi. Di dalamnya ada ketiga dokumen, katalog, `assets/` siap pakai dan `originals/` untuk penyuntingan. Buat aplikasi Laravel di direktori baru agar isi paket tidak tertimpa. Jika sudah memiliki repositori Laravel, langsung ke bagian 2.3.

**Penggunaan aset.** ZIP ini adalah salinan pribadi untuk proyek Mertasari. Simpan kedua lisensi di `assets/fonts/`. Jangan bagikan paket berisi Ranade ke repositori publik. Jika bekerja dengan pihak eksternal, keluarkan berkas Ranade dari salinan mereka dan arahkan mereka untuk mengambilnya sendiri dari [Fontshare](https://www.fontshare.com/fonts/ranade).

### 2.1 Proyek baru

Siapkan PHP 8.5 beserta ekstensi Laravel, `pdo_mysql`, `intl` dan dukungan pemrosesan WebP melalui GD atau Imagick. Gunakan Composer 2, Node.js 24 LTS, npm, serta MySQL 8.4 LTS. Di Windows, jika PHP terminal berbeda dari server lokal, periksa seluruh lokasi dengan `where.exe php` dan konfigurasi aktif dengan `php --ini`.

```sh
php -v
composer --version
node --version
npm --version
composer create-project laravel/laravel mertasari "13.*"
cd mertasari
```

Buat database lokal kosong `mertasari` dengan `utf8mb4` serta akun khusus proyek. Sesuaikan entri berikut dalam `.env` dan isi kata sandi pada mesin lokal. Simpan rahasia di luar Git. Pastikan `APP_KEY` terisi. Jalankan `php artisan key:generate` hanya jika kunci proyek baru masih kosong.

```dotenv
APP_NAME="Rumah Sehat Mertasari"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mertasari
DB_USERNAME=mertasari_app
DB_PASSWORD=
```

Periksa koneksi tujuan sebelum menjalankan migrasi. Lanjutkan dari root proyek. Gunakan ID panel `admin` jika diminta.

```sh
composer require "filament/filament:~5.0"
php artisan filament:install --panels
php artisan migrate
php artisan make:filament-user
php artisan storage:link
npm install alpinejs@3
composer check-platform-reqs
php artisan route:list --path=admin
```

Panel perlu terdaftar di `bootstrap/providers.php` melalui `AdminPanelProvider`. Akun awal dibuat interaktif. Setelah migrasi peran tersedia, tetapkan peran Admin pada akun awal lewat perintah internal yang tepercaya. Untuk pengujian, siapkan satu akun tambahan yang memiliki peran Peninjau. Jangan menetapkan Admin sebagai peran otomatis pengguna baru.

### 2.2 Aset dan cara menjalankan

1. Salin `assets/` dari paket ke `public/assets/` pada proyek lokal. Periksa `/assets/therapy.webp` dan `/assets/fonts/Ranade-Variable.woff2`. Jangan menyalin seluruh ZIP, direktori `originals/` atau dokumen ke web root.
2. Gunakan `resources/css/app.css` untuk Tailwind 4 dan aturan publik di [panduan desain](design.md#3-warna-dan-permukaan). Pertahankan integrasi Vite bawaan proyek. Periksa dengan `npm ls tailwindcss @tailwindcss/vite`, targetkan versi 4.1 atau lebih baru dalam seri 4.
3. Di layout publik muat `@vite(['resources/css/app.css', 'resources/js/app.js'])`. Pertahankan impor yang diperlukan dan inisialisasi Alpine **satu kali** di `resources/js/app.js`. Daftarkan komponen sebelum `Alpine.start()`.

```js
import Alpine from 'alpinejs'

window.Alpine = Alpine
Alpine.start()
```

4. Gunakan layout bawaan Filament di panel. Livewire menyertakan Alpine, jadi jangan muat `app.js` publik di panel.
5. Jalankan `php artisan serve` di terminal pertama dan `npm run dev` di terminal kedua. Buka `http://127.0.0.1:8000/admin` untuk memeriksa login. Setup ini menghasilkan kerangka proyek dan panel kosong. Rute Modern, halaman Mertasari, data, dan alur persetujuan perlu diimplementasikan.
6. Simpan waktu kejadian dalam UTC dan tampilkan riwayat pada zona `Asia/Makassar`. Panel menggunakan bahasa Indonesia. Hindari mengubah locale global pengunjung saat panel dibuka.

### 2.3 Proyek yang sudah ada

Periksa `composer.json`, `package.json`, lockfile dan migrasi yang tersedia. Bila proyek sudah memakai versi lain, lakukan evaluasi kompatibilitas di cabang terpisah sebelum memperbarui dependensi. Untuk repositori yang telah mengikuti panduan ini, siapkan `.env` lokal dan kedua lockfile, lalu jalankan perintah berikut.

```sh
composer install
npm ci
php artisan migrate:status
php artisan route:list
```

Pastikan database yang dipilih memang database pengembangan. Jalankan migrasi yang telah ditinjau. Gunakan `storage:link` jika tautan publik belum ada. Pertahankan kunci aplikasi dan panel yang sudah digunakan.

## 3. Rute dan pembagian kode

| Rute | Hasil dan kontrol |
| --- | --- |
| `GET /` | `HomeController` dengan tema tetap `heritage`. Tampilkan data terbit di kedua bahasa. |
| `GET /modern/` | Pengendali yang sama dengan tema `modern`. Tangani variasi slash di akhir tanpa kehilangan penanda bagian. |
| `/admin` | Panel Filament dengan login dan hak akses. Letakkan resource dan halaman panel di bawah panel ini. |
| `GET /preview/{revision}/{theme}` | Rute usulan khusus pengguna panel yang berwenang. Batasi tema ke `heritage` atau `modern`, validasi akses ke revisi, gunakan `private, no-store` dan `noindex`. |
| `GET /up` | Periksa apakah Laravel dapat dimuat. Uji database dan media secara terpisah. |

**Batas akses.** Parameter seperti `?draft=1` tidak boleh membuka draf di rute pengunjung. Untuk pratinjau, gabungkan revisi yang dipilih dengan konten terbit lainnya di sisi server. Jangan gunakan cache halaman publik untuk respons pratinjau. Lindungi juga URL media draf.

| Lokasi yang disarankan | Tanggung jawab |
| --- | --- |
| `routes/web.php` dan `app/Http/Controllers/` | Rute pengunjung dan pratinjau, pemilihan tema, validasi permintaan |
| `app/Services/SiteContent.php` | Baca revisi aktif, saring visibilitas dan tema, urutkan, kemudian bentuk data yang aman untuk Blade |
| `app/Actions/Content/` | Simpan draf, ajukan, setujui, terbitkan, arsipkan dan pulihkan dengan satu aturan per tindakan |
| `app/Models/` dan `app/Policies/` | Relasi Eloquent, akses peran, batas aksi tiap status |
| `app/Filament/Resources/` | Formulir dan daftar layanan, FAQ, produk, jurnal, media dan pengguna |
| `app/Filament/Pages/` | Pengaturan tunggal, antrean tinjauan dan riwayat |
| `resources/views/components/site/` | Komponen bersama. Pisahkan pembuka Heritage dan Modern ketika struktur berbeda. |
| `resources/js/site/` | Bahasa, FAQ, menu, dialog, galeri, media, draf dan clipboard |
| `database/migrations/` serta `database/seeders/` | Skema, konfigurasi dasar dan data demonstrasi terisolasi |
| `tests/Feature/` dan `tests/Unit/` | Peran, transisi status, keterlihatan, pemilihan bahasa, urutan media dan integrasi kontak |

Bangun dua susunan bagian dari [urutan halaman](design.md#2-susunan-halaman). Simpan ID bagian tetap agar tautan seperti `/modern/#gallery` dapat dipakai setelah bahasa diganti.

## 4. Model data

Model di bawah adalah rancangan awal. Pisahkan identitas konten yang stabil dari isi yang bisa direvisi. Dengan demikian satu layanan hanya memiliki satu versi terbit, sekalipun editor sedang mengubahnya.

| Tabel | Kolom inti | Aturan |
| --- | --- | --- |
| `users` | `id`, `name`, `email`, `password`, `is_active` | Email unik. Simpan hash kata sandi dengan mekanisme autentikasi Laravel. |
| `roles` dan `role_user` | `roles.key`, `role_user.user_id`, `role_user.role_id` | Nilai `editor`, `reviewer`, `admin`. Unik per pasangan pengguna dan peran. |
| `content_items` | `id`, `key`, `kind`, `published_revision_id` | Kunci unik, misalnya `service.balur`. Referensi versi terbit boleh kosong. |
| `content_revisions` | `id`, `item_id`, `version`, `base_revision_id`, `status`, `theme`, `sort_order`, `visible`, `data`, `author_id`, `lock_version`, `published_at` | Unik per `item_id` dan `version`. Gunakan JSON terstruktur untuk `data`. Validasi sesuai jenis konten. |
| `media_assets` | `id`, `private_path`, `public_path`, `mime`, `size_bytes`, `width`, `height`, `duration_seconds`, `rights_status`, `is_sample` | Simpan sumber privat. Berkas pengganti mendapat ID baru agar versi lama dapat dipulihkan. |
| `revision_media` | `revision_id`, `media_id`, `slot`, `sort_order`, `alt`, `caption` | Metadata EN/ID per pemakaian. Bedakan peran `hero`, `cover`, `image`, `poster`, `video` dan `pdf`. |
| `revision_events` | `id`, `revision_id`, `actor_id`, `event`, `note`, `created_at` | Tambahkan satu catatan untuk setiap perpindahan status. Jangan mengubah catatan lama. |
| `site_settings` | `maintenance_enabled`, `primary_theme`, `updated_by`, `updated_at` | Pengaturan operasional terbatas untuk Admin. Simpan identitas, kontak dan SEO sebagai konten yang melalui tinjauan. |

Buat `content_items` dahulu, kemudian `content_revisions`, lalu tambahkan foreign key `published_revision_id`. Pastikan revisi yang ditunjuk memang milik item tersebut. Saat menyimpan, periksa `lock_version` agar perubahan yang dibuat orang lain tidak hilang. Gunakan `theme` bernilai `all`, `heritage` atau `modern`. Tempatkan properti khusus tema seperti gambar pembuka pada item terpisah. Gunakan `all` untuk layanan bersama agar editor tidak perlu mengubah tarif dua kali.

### Contoh data layanan untuk pengujian lokal

```json
{
  "key": "service.balur",
  "kind": "service",
  "theme": "all",
  "sort_order": 10,
  "visible": true,
  "data": {
    "title": {"en": "Balur therapy", "id": "Terapi Balur"},
    "description": {
      "en": "Ask about availability and what a session includes.",
      "id": "Tanyakan jadwal dan apa saja yang termasuk dalam satu sesi."
    },
    "price_mode": "fixed",
    "price_idr": 350000,
    "unit": {"en": "session", "id": "sesi"},
    "topic": "session",
    "is_sample": true
  }
}
```

Simpan `key` dan `kind` di item. Simpan `theme`, urutan, visibilitas serta `data` di revisi. Untuk `price_mode=ask`, gunakan `price_idr=null` dan tampilkan “Tanyakan tarif”. Jika `fixed`, wajibkan bilangan bulat positif. Format nominal dengan satu awalan Rp dan pemisah ribuan sesuai locale.

| Jenis | Contoh kunci dan data |
| --- | --- |
| Identitas, kontak, SEO | `site.identity`, `site.contact`, `site.seo`. Nama publik, nomor telepon, WhatsApp digit saja, alamat dan tujuan Maps terverifikasi, metadata EN/ID |
| Pembuka dan cerita | `hero.heritage`, `hero.modern`, `story.main`. Baris judul terpisah, deskripsi, label aksi dan referensi gambar |
| Layanan dan produk | `service.balur` bertopik `session`, `service.consultation` bertopik `consult`, `product.kopi` bertopik `product` |
| FAQ | `faq.balur-intro` untuk pengantar. Simpan pertanyaan, jawaban EN/ID dan aksi terpilih. Cari ID pendek `balur-intro` di kelompok FAQ. |
| Galeri | Satu item foto per entri dengan referensi `image` dan penanda `is_facility`. Video memakai `poster` serta `video`. Urutkan foto menurut `sort_order` lalu ID stabil. |
| Jurnal | Judul asli, penulis, tahun, sumber, tautan HTTPS atau PDF, ringkasan dan batasan EN/ID, status verifikasi |
| Pesan | Satu template EN/ID per topik. Lihat [contoh pesan](design.md#73-draf-whatsapp). Simpan hanya template pengelola. Pesan pribadi yang diketik pengunjung tetap di browser. |

Seeder demo khusus lokal memuat dua layanan contoh, tiga FAQ per tema, delapan foto dengan tiga penanda fasilitas, satu video dan dua jurnal contoh. Gunakan urutan [peta aset](design.md#8-peta-aset-dan-pemotongan-gambar). Pisahkan dari seeder peran produksi. Untuk uji publikasi gunakan data simulasi yang lolos validasi di database pengujian terisolasi. Uji penolakan data `is_sample=true` secara terpisah.

## 5. Penerbitan dan izin

Implementasikan `FilamentUser` dan `canAccessPanel()` pada model pengguna. Periksa akun aktif, ID panel, dan peran. Gunakan policy di setiap resource dan aksi khusus sesuai [matriks peran](prd.md#4-kriteria-penerimaan-cms). Uji di staging dengan `APP_ENV` selain `local`. Menyembunyikan tombol saja tidak cukup untuk mencegah permintaan langsung.

| Aksi | Perubahan status | Pemeriksaan |
| --- | --- | --- |
| Buat atau pulihkan | Salin ke `draft` baru | Nomor versi baru, riwayat tetap, versi publik tidak berubah |
| Ajukan | `draft` → `in_review` | Field wajib, EN/ID, tipe data, referensi media |
| Kembalikan | `in_review` → `draft` | Peninjau harus memberi catatan |
| Setujui | `in_review` → `approved` | Pastikan revisi yang disetujui sama dengan versi yang ditinjau |
| Ubah setelah disetujui | `approved` → `draft` | Batalkan persetujuan dan catat perubahan |
| Terbitkan | `approved` → `published` | Admin, validasi akhir, revisi dasar masih sama dengan versi publik saat ini |
| Tarik atau ganti | `published` → `archived` | Periksa pemakaian dan jalur kontak, perbarui referensi versi terbit |

### Menjaga versi aktif ketika publikasi gagal

1. Siapkan hasil pemrosesan media secara privat. Periksa izin, kedua bahasa, data contoh, tujuan kontak, serta kecocokan peran dan status.
2. Untuk publikasi, gunakan transaksi database dan kunci baris item terkait. Baca ulang revisi dan cocokkan `base_revision_id` dengan versi terbit saat ini. Jika sudah berubah, batalkan dan minta admin membandingkan revisi.
3. Pastikan hasil media siap dibaca sebelum mengalihkan referensi. Arsipkan versi terdahulu, terbitkan versi baru, perbarui `published_revision_id`, lalu catat peristiwa. Saat menarik konten tanpa pengganti, kosongkan referensi aktif.
4. Setelah commit, segarkan cache terkait untuk kedua tema dan bahasa bila cache dipakai. Bila transaksi gagal, bersihkan hanya salinan baru yang tidak lagi dirujuk. Operasi filesystem tidak ikut dibatalkan oleh rollback database.
5. Untuk versi pertama, baca data terbit langsung dari MySQL. Tambahkan cache setelah pengukuran menunjukkan kebutuhan. Sertakan tema, pilihan bahasa bila HTML berbeda, dan versi konten dalam kunci cache.

### Pengelolaan berkas

- Terima jenis yang dibutuhkan per kolom, seperti JPEG, PNG, WebP, MP4 atau PDF. Periksa isi, tipe dan ukuran di server. Gunakan nama berkas yang dibuat aplikasi. Pastikan batas Nginx, PHP, Livewire dan formulir mendukung ukuran yang disetujui pengelola.
- Simpan sumber dan draf pada disk privat. Buat WebP dari foto yang lolos validasi, simpan dimensinya, dan pertahankan berkas sumber. Batasi referensi unggahan ke berkas yang boleh diakses pengguna, misalnya dengan `preventFilePathTampering()` dan pemeriksaan kepemilikan di server. Batasi ikon SVG ke aset tepercaya proyek.
- Hasil yang disetujui dapat disajikan dari `storage/app/public` melalui `public/storage`. Untuk media yang harus langsung hilang saat ditarik, gunakan rute pembaca yang memeriksa status terbit atau hapus salinan publik setelah memastikan tidak ada pemakaian aktif. Pertahankan sumber privat selama dibutuhkan untuk pemulihan.
- Simpan hanya hasil yang siap tampil di server publik. Saat deploy, pisahkan aset tema yang disetujui dari media demonstrasi. Jangan ikut menerbitkan foto contoh, video contoh atau PNG sumber.

## 6. Integrasi halaman publik

**Bahasa.** Render EN di Blade agar konten dasar tersedia walau JavaScript tidak aktif. Berikan data publik EN/ID ke Alpine menggunakan serialisasi aman, misalnya `Js::from($publicContent)` di dalam skrip Blade. Gunakan `{{ }}` dan `x-text` untuk teks dari CMS. Terima hanya `en` atau `id` dari `sessionStorage` dengan kunci `mertasariLang`. Bila akses penyimpanan diblokir, pertahankan pilihan di memori. Perbarui judul, `lang`, nama aksesibel, teks, dan format tarif sambil mempertahankan bagian aktif dan FAQ terbuka.

**Media.** Cari posisi foto yang dipilih berdasarkan ID, kemudian hitung navigasi dari panjang koleksi aktif. Jangan gunakan operasi modulo pada koleksi kosong. Hentikan video saat dialog ditutup. Jika persetujuan video dicabut, singkirkan juga tautan `#video`.

**Kontak.** Simpan nomor telepon dalam format internasional dengan tanda plus untuk `tel:`. Gunakan digit saja untuk WhatsApp. Batasi draf hingga 900 karakter, buang spasi di kedua ujung, dan enkode teks satu kali. Contoh berikut membentuk URL tanpa mengirim pesan.

```js
export function whatsappUrl({ number, verified, message }) {
  const text = typeof message === 'string' ? message.trim() : ''
  if (verified !== true || typeof number !== 'string') return null
  if (!/^[1-9][0-9]{6,14}$/.test(number)) return null
  if (!text || text.length > 900) return null
  return 'https://wa.me/' + number + '?text=' + encodeURIComponent(text)
}
```

Bila fungsi mengembalikan `null`, lepas `href` dan nonaktifkan pembukaan WhatsApp. Salin hanya bergantung pada isi draf yang valid. Alamat Maps memakai tujuan yang sudah diverifikasi dan dienkode. Jangan menyimpan teks pengguna di server. Pemetaan topik ada di [PRD](prd.md#pesan-dan-kontak).

**Pemeliharaan.** Gunakan middleware pada grup rute pengunjung yang memeriksa `maintenance_enabled` dan mengembalikan halaman berstatus 503. Lewatkan akses login, panel, pratinjau yang terotorisasi, endpoint Livewire serta aset yang dibutuhkan panel. Pisahkan mode ini dari penghentian seluruh aplikasi untuk pekerjaan infrastruktur.

## 7. Pengujian

Gunakan database uji terpisah. Siapkan akun Editor, Peninjau, Admin, akun nonaktif, serta satu sesi tanpa login. Buat fixture untuk setiap status. Nama pengujian berikut adalah usulan untuk menyusun pekerjaan.

| Pengujian | Yang diperiksa | Acuan |
| --- | --- | --- |
| `PublicPageTest` | Kedua rute, status 200, HTML awal EN, tidak ada draf di HTML dan data tersemat | FR-01, FR-03, CMS-09 |
| `PublishServiceTest` | Nominal tunggal, status ditolak jika belum disetujui, versi lama bertahan saat transaksi gagal | U-01, U-02, U-06 |
| `PanelAccessTest` | Hak per aksi, akses pratinjau dan media privat, blokir akun nonaktif dan admin terakhir | U-03, CMS-01, CMS-12 |
| `MediaTest` | Uji unggahan salah tipe, media masih dirujuk, perubahan urutan, koleksi berukuran 0, 1, 2, 8 dan 9 | U-04, CMS-06, CMS-07 |
| `ContactTest` dan uji JS | Lima topik, nomor tidak terverifikasi, panjang draf, enkode dan kegagalan clipboard | U-05, FR-13, FR-14 |
| `MaintenanceTest` | Dua rute publik berstatus 503, admin tetap dapat memulihkan akses | U-07 |
| Uji browser | Menu 920/921 px, kedua tema dan bahasa, fokus, gestur, galeri, video, penutupan dialog dan formulir admin | FR-01–FR-15, [desain](design.md#11-pemeriksaan-akhir) |

Jalankan `php artisan test` dan `npm run build`. Periksa hasil build tanpa server Vite. Uji browser dan JavaScript perlu dijalankan tersendiri. Catat hasil sesuai [skenario PRD](prd.md#6-skenario-uji-lintas-modul).

## 8. Deployment dan pemulihan

**Asumsi server.** Panduan ini memakai Nginx, PHP-FPM 8.5 dan MySQL 8.4 LTS. Jika memakai hosting bersama, periksa versi PHP web dan CLI, ekstensi, izin memilih web root `public/`, dukungan symlink atau disk alternatif, akses menjalankan migrasi, serta jadwal backup. Aset dapat dibangun di mesin lokal atau CI.

### Sebelum membuka akses

- [ ] Uji versi yang sama di staging privat. Jalankan pengujian dengan dependensi pengembangan. Gunakan `npm ci` lalu `npm run build` untuk menghasilkan `public/build/`. Pastikan manifest dan aset tersedia di rilis.
- [ ] Arahkan web root ke `public/`, aktifkan HTTPS dan arahkan permintaan aplikasi ke `public/index.php`. Atur `APP_ENV=production`, `APP_DEBUG=false`, URL HTTPS dan kunci aplikasi yang persisten. Rahasiakan kredensial.
- [ ] Sediakan akses tulis yang dibutuhkan PHP untuk `storage/` dan `bootstrap/cache/`. Pertahankan unggahan ketika mengganti direktori rilis. Pastikan tautan `public/storage` menunjuk ke disk publik yang benar.
- [ ] Cadangkan MySQL serta media privat dan publik setiap hari dan sebelum migrasi. Simpan salinan di lokasi terpisah. Uji pemulihan sebelum rilis. Amankan kunci aplikasi secara terpisah.
- [ ] Tinjau migrasi di staging. Pilih perubahan yang tetap kompatibel dengan kode sebelumnya selama periode rollback. Jangan memasang data contoh pada produksi.

### Langkah rilis setelah pemeriksaan

Jalankan dari direktori versi baru dengan konfigurasi produksi yang sudah tersedia. Perintah migrasi ditujukan untuk migrasi yang telah ditinjau dan dicadangkan.

```sh
composer install --no-dev --prefer-dist --optimize-autoloader
composer check-platform-reqs
php artisan migrate --force
php artisan optimize
php artisan filament:optimize
```

Aktifkan versi baru lalu periksa `/up`, `/`, `/modern/#gallery`, login `/admin`, foto dan akses media privat. Uji tautan kontak tanpa mengirim pesan. Tinjau hasil [verifikasi konten](prd.md#7-syarat-rilis-publik) sebelum mengaktifkan indeks untuk tema utama.

**Jika terjadi gangguan.** Apabila isi salah, pulihkan revisi dari panel dan tinjau sebelum menerbitkan. Apabila kode bermasalah, alihkan ke versi aplikasi sebelumnya yang kompatibel dengan skema terkini. Jika data rusak, hentikan penulisan, pulihkan cadangan ke lingkungan terpisah dan periksa perubahan setelah waktu cadangan sebelum memulihkan produksi.



## Referensi teknis

- [Versi Laravel dan dukungan PHP](https://laravel.com/docs/13.x/releases) · [Dukungan PHP](https://www.php.net/supported-versions.php) · [MySQL LTS](https://dev.mysql.com/doc/refman/8.4/en/mysql-releases.html) · [Node.js LTS](https://nodejs.org/en/about/previous-releases)
- [Instalasi Laravel](https://laravel.com/docs/13.x/installation) · [Instalasi Filament 5](https://filamentphp.com/docs/5.x/introduction/installation) · [Livewire dan Alpine](https://livewire.laravel.com/docs/4.x/alpine) · [Inisialisasi Alpine](https://alpinejs.dev/essentials/installation)
- [Kontrol akses Filament](https://filamentphp.com/docs/5.x/users/overview) · [Unggahan Filament](https://filamentphp.com/docs/5.x/forms/file-upload) · [Penyimpanan Laravel](https://laravel.com/php/docs/13.x/filesystem)
- [Deployment Laravel](https://laravel.com/docs/13.x/deployment) · [Deployment Filament](https://filamentphp.com/docs/5.x/deployment)
