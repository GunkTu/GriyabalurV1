# Rumah Sehat Mertasari — Desain website dan CMS

**Paket pengembangan v5 · 17 Desember 2026 · Referensi visual v4**

[PRD](prd.md) · [Framework](framework.md) · [Katalog aset dalam ZIP](Katalog-Aset-Mertasari.pdf)

Bangun dua tampilan dari satu sumber konten. Mulai dengan Heritage di `/`, kemudian terapkan Modern di `/modern/`. Keduanya memakai galeri, tarif, bahasa dan dialog yang sama. Panel `/admin` memakai komponen Filament dengan tata letak yang diuraikan di bagian 10.

| Acuan | Komposisi yang harus dikenali |
| --- | --- |
| [Heritage · pratinjau privat](https://rumah-sehat-mertasari-bali.bejirserper.chatgpt.site/) | Gambar memenuhi lebar, teks krem di kiri, tangan di kanan, tepi bawah berombak. |
| [Modern · pratinjau privat](https://rumah-sehat-mertasari-bali.bejirserper.chatgpt.site/modern/) | Judul tiga baris dan satu baris aksen merah, potret di kanan, tiga pintasan di bawahnya. |
| Panel pengelola · rancangan v5 | Navigasi kiri, daftar konten, status revisi dan penyunting EN/ID. Dibangun terpisah dari gaya halaman publik. |

Semua angka ukuran mengacu pada `1rem = 16px`. Teks, nomor, harga, afiliasi cabang, gambar dan video di sini mengikuti contoh pratinjau. Di produksi, baca konten terbit dari CMS dan ikuti [syarat rilis](prd.md#7-syarat-rilis-publik).

**Navigasi**

[Urutan](#2-susunan-halaman) · [Warna](#3-warna-dan-permukaan) · [Tipografi](#4-tipografi-siap-implementasi) · [Grid](#5-grid-jarak-dan-ukuran-layar) · [Komponen publik](#6-spesifikasi-seluruh-halaman) · [Dialog](#7-dialog-tombol-dan-umpan-balik) · [Aset](#8-peta-aset-dan-pemotongan-gambar) · [Keadaan khusus](#9-keadaan-khusus-dan-pengujian) · [Panel admin](#10-panel-pengelola) · [Pemeriksaan akhir](#11-pemeriksaan-akhir)

## 1. Keputusan visual

- **Heritage** memakai foto selebar layar, teks krem di atas bayangan hijau, ilustrasi pesisir Sanur, garis ombak emas, dan tombol berbentuk kapsul. Foto, teks, dan bidang warna bergantian sepanjang halaman. Kartu dipakai untuk tarif dan media.
- **Modern** memakai ruang putih, teks biru tua, aksen merah, gambar di samping judul, serta sudut gambar yang asimetris. Di bawah pembuka ada tiga pintasan kontak. Pertahankan karakter ini meski memakai komponen yang sama.
- **Semua teks tegak.** Libre Baskerville 400 untuk judul utama, judul bagian, judul dialog, dan nama merek. Ranade 400 untuk isi dan 500 untuk subjudul, harga, menu, dan tombol. Tegaskan kata dengan warna atau pemisahan baris. Hindari huruf miring, tebal sintetis, dan font ketiga.
- **Bahasa Inggris sebagai bawaan.** Pengunjung bisa memilih bahasa Indonesia dari header. Kedua versi memakai nama, alamat, angka tarif dasar, dan tujuan kontak yang sama. Tata letak harus menampung kalimat lebih panjang tanpa memotong teks.
- **Fokus utama** adalah membantu orang memahami layanan lalu bertanya kepada tim. Tombol jadwal membuka draf pesan yang dapat diubah. Jangan tampilkan status reservasi berhasil.

## 2. Susunan halaman

Setiap rute berupa satu halaman panjang. Gunakan satu `h1`, `h2` untuk judul bagian, serta `h3` untuk judul kartu, artikel, dan pertanyaan. Tempatkan tautan lewati navigasi menuju `#main` sebelum header. Sediakan satu elemen `dialog#popup` di luar konten utama.

| Urutan | Heritage · `/` | Modern · `/modern/` |
| --- | --- | --- |
| 1 | Header transparan di atas foto | Header putih |
| 2 | Pembuka foto penuh · `#home` | Pembuka dua kolom · `#home` |
| 3 | Cerita cabang · `#about` | Pintasan lokasi, sesi, dan telepon |
| 4 | Tarif · `#pricing` | Tarif · `#pricing` |
| 5 | Persiapan kunjungan · `#therapy` | Persiapan kunjungan · `#therapy` |
| 6 | Fasilitas · `#facilities` | Cerita cabang · `#about` |
| 7 | Galeri · `#gallery`, video · `#video` | Fasilitas · `#facilities` |
| 8 | Kopi Balur · `#kopi` | Galeri · `#gallery`, video · `#video` |
| 9 | Artikel jurnal · `#research` | Kopi Balur · `#kopi` |
| 10 | Lokasi dan kontak · `#visit` | Artikel jurnal · `#research` |
| 11 | Footer | Lokasi dan kontak · `#visit` |
| 12 | — | Footer |

`#video` menunjuk ke tombol pemutar di dalam galeri. Tautan ke bagian halaman mempertahankan rute tema. Contohnya, menu fasilitas pada Modern menuju `/modern/#facilities`. Tidak ada pemilih tema di header. Bila satu bagian tidak memiliki konten terbit, lepas tautannya dari menu desktop, menu ringkas dan footer. Pertahankan urutan bagian lain.

## 3. Warna dan permukaan

Gunakan variabel CSS agar perubahan tema dilakukan di elemen `html`. Nama `--green` berasal dari tema utama dan berfungsi sebagai warna primer pada kedua tema.

| Variabel | Heritage | Modern | Pemakaian |
| --- | --- | --- | --- |
| `--paper` | `#FFF5E2` | `#FFFFFF` | Latar halaman, dialog, kartu utama |
| `--ink` | `#0B2B1E` | `#091D31` | Teks utama pada latar terang |
| `--green` | `#05392C` | `#082E47` | Footer, warna primer gelap, tombol kontak |
| `--accent` | `#96511C` | `#D4311E` | Label kecil di atas judul, ikon dan aksen |
| `--gold` | `#FFCD73` | `#FFCD73` | Ikon matahari Heritage dan aksen produk |
| `--deep` | `#073B2F` | `#092F48` | Bidang tarif Heritage atau kartu gelap Modern |
| `--linen` | `#FFFAF1` | `#FFF7F2` | Galeri, penelitian, bidang tarif Modern |
| `--highlight` | `#F3C77A` | `#FFB4A0` | Aksen terang pada permukaan gelap |
| `--note` | `#586051` | `#46596B` | Keterangan foto dan metadata |
| `--lines` | `rgba(18,54,37,.34)` | `#142E492D` | Garis pemisah tipis, batas input |

**Warna khusus.** Pada Heritage gunakan `#FFF9EC` untuk teks pembuka, `#FFFBEF` untuk header dan `#FFF9ED` untuk FAQ. Pada Modern gunakan `#DC321E` untuk baris kedua judul pembuka, `#CF2E1B` untuk tombol utama, `#FFEBE1` untuk pintasan dan `#FFF5F0` untuk cerita. Fokus keyboard memakai garis `3px solid #D58139` dengan jarak `5px`. Cek lagi keterbacaan setiap kali foto diganti.

### Variabel warna untuk halaman publik

Muat warna, tipografi, dan grid berikut pada layout Blade publik. Isolasi stylesheet panel agar aturan global heading, tombol, dan warna situs tidak mengubah komponen Filament.

```css
:root {
  --paper: #fff5e2; --ink: #0b2b1e; --green: #05392c; --accent: #96511c;
  --gold: #ffcd73; --deep: #073b2f; --linen: #fffaf1; --highlight: #f3c77a;
  --note: #586051; --lines: rgba(18,54,37,.34);
  background: var(--paper);
  color: var(--ink);
}
:root.modern {
  --paper: #fff; --ink: #091d31; --green: #082e47; --accent: #d4311e;
  --deep: #092f48; --linen: #fff7f2; --highlight: #ffb4a0;
  --note: #46596b; --lines: #142e492d;
}
:focus-visible { outline: 3px solid #d58139; outline-offset: 5px; }
[hidden] { display: none !important; }
```

Periksa garis fokus pada latar krem dan foto terang. Gunakan garis hijau pekat pada bidang terang atau tambahkan tepi kontras bila garis jingga sulit dilihat.

## 4. Tipografi siap implementasi

Letakkan kedua font lokal di `/assets/fonts/`. Muat keduanya lebih awal dengan `rel="preload"`, `as="font"`, `type="font/woff2"` dan `crossorigin`. Sertakan berkas lisensi font dalam proyek. Paket sudah menyertakan kedua WOFF2. Jika pengembang membutuhkan salinan sendiri, unduh [Libre Baskerville](https://fonts.google.com/specimen/Libre+Baskerville) dan [Ranade](https://www.fontshare.com/fonts/ranade) dari penyedia masing-masing.

```css
@font-face {
  font-family: "Libre Baskerville";
  src: url("/assets/fonts/LibreBaskerville-Regular.woff2") format("woff2");
  font-style: normal;
  font-weight: 400;
  font-display: swap;
}
@font-face {
  font-family: "Ranade";
  src: url("/assets/fonts/Ranade-Variable.woff2") format("woff2");
  font-style: normal;
  font-weight: 100 700;
  font-display: swap;
}
:root {
  --heading: "Libre Baskerville", Georgia, "Times New Roman", serif;
  --sans: "Ranade", system-ui, "Segoe UI", Arial, sans-serif;
  --section-size: clamp(2.25rem, 3.55vw, 3.65rem);
  --body-size: clamp(1rem, 1.28vw, 1.15rem);
  --control-size: clamp(1rem, 1.17vw, 1.125rem);
  --label-size: clamp(.9rem, 1.1vw, 1rem);
  font: 400 100%/1.55 var(--sans);
  font-synthesis: none;
}
body, h1, h2, h3, p, address { margin: 0; }
button, textarea, select, input { font: inherit; color: inherit; }
em, i, address, cite, strong, b { font-style: normal; }
strong, b { font-weight: 500; }
h1, h2 {
  font: 400 var(--section-size)/1.21 var(--heading);
  letter-spacing: -.032em;
  text-wrap: balance;
}
h1 {
  font-size: clamp(3.65rem, 6.15vw, 6.3rem);
  line-height: 1.12;
  letter-spacing: -.04em;
}
.modern h1 { font-size: clamp(3rem, 5.38vw, 5.55rem); }
h1 em { display: block; }
.modern h1 em { color: #dc321e; }
h3 { font-weight: 500; letter-spacing: -.02em; line-height: 1.28; }
p { font-size: var(--body-size); line-height: 1.65; text-wrap: pretty; }
@media (max-width: 920px) {
  :root { --section-size: clamp(2rem, 4.38vw, 2.4rem); }
  h1 { font-size: 6.96vw; }
  .modern h1 { font-size: 6vw; }
}
@media (max-width: 680px) {
  :root { --section-size: clamp(1.82rem, 8.4vw, 2.7rem); }
  h1 { font-size: clamp(2.15rem, 11.45vw, 4.35rem); }
  .modern h1 { font-size: clamp(2.25rem, 11.15vw, 4rem); }
}
```

Gunakan gaya di atas sebagai acuan akhir. Jika sudah memuat `assets/fonts/typography.css`, cukup tambahkan ukuran dan aturan yang belum tersedia. Hindari memuat dua deklarasi `@font-face` untuk berkas yang sama.

### Ukuran komponen

| Teks | Font dan bobot | Ukuran desktop | Ponsel hingga 680 px |
| --- | --- | --- | --- |
| Nama Rumah Sehat | Libre Baskerville 400 | `clamp(1.36rem,1.96vw,2.08rem)` | `clamp(1.07rem,5vw,1.5rem)` |
| MERTASARI di bawah nama | Ranade 500 | `max(.6875rem,.455em)`, spasi `.26em` | `max(.65rem,.51em)`, spasi `.22em` |
| Menu utama | Ranade 500 | `clamp(.9rem,1.14vw,1.06rem)` | Daftar menu `1.125rem` |
| Deskripsi pembuka | Ranade 400 | `clamp(1.08rem,1.43vw,1.35rem)`, tinggi baris 1,5 | `clamp(1rem,4.32vw,1.125rem)`, tinggi baris 1,56 |
| Label bagian | Ranade 500 | `var(--label-size)`, tinggi baris 1,4 | Minimum 14,4 px |
| Nama layanan | Ranade 500 | `clamp(1.38rem,1.88vw,1.875rem)` | `1.4rem` |
| Angka tarif | Ranade 500 | `clamp(1.62rem,2.24vw,2.3rem)` | `1.56rem` |
| Pertanyaan FAQ | Ranade 500 | `clamp(1.17rem,1.67vw,1.55rem)` | `1.125rem` |
| Teks tombol utama | Ranade 500 | `var(--control-size)`, tinggi baris 1,25 | `1rem` |
| Judul dialog standar | Libre Baskerville 400 | `clamp(1.68rem,4vw,2.05rem)` | Minimum `1.68rem` |

### Angka pembanding saat memeriksa hasil

Nilai berikut dalam piksel CSS, dibulatkan satu desimal. Ukur lebar viewport setelah font selesai dimuat. Cocokkan hasil Blade dengan kolom berikut.

| Lebar | Batas samping isi | Header Heritage / Modern | H1 Heritage / Modern | H2 umum | Paragraf |
| --- | ---: | ---: | ---: | ---: | ---: |
| 390 | 24,8 | 71,7 / 71,7 | 44,7 / 43,5 | 32,8 | 16 |
| 768 | 40,7 | 73,6 / 73,6 | 53,5 / 46,1 | 33,6 | 16 |
| 1024 | 55,3 | 83,2 / 86,4 | 63,0 / 55,1 | 36,4 | 16 |
| 1440 | 77,8 | 106,6 / 103,7 | 88,6 / 77,5 | 51,1 | 18,4 |

## 5. Grid, jarak, dan ukuran layar

| Properti | Nilai awal |
| --- | --- |
| Batas samping konten `--gutter` | `max(5.4vw, (100vw - 1470px) / 2)`. Lebar isi maksimum sekitar 1470 px. |
| Pembungkus header | Maksimum 1760 px, rata tengah, padding horizontal `3.85vw` |
| Tinggi header `--nav` | Heritage `clamp(5.2rem,7.4vw,6.9rem)`. Modern `clamp(5.4rem,7.2vw,7.25rem)`. |
| Jarak vertikal bagian `--edge` | `clamp(3rem,5.5vw,6.4rem)` untuk tarif, fasilitas, galeri, dan penelitian |
| Jarak antarkartu | `clamp(1.15rem,2vw,2.3rem)` |
| Radius tombol | Heritage `50rem`. Modern `.86rem`. |
| Radius kartu dan foto | Heritage `1.08rem`. Modern `1.65rem`. Beberapa gambar memiliki sudut khusus. |
| Posisi saat menuju bagian | `scroll-padding-top: calc(var(--nav) - 1px)` agar judul tidak tertutup header |

| Lebar viewport | Perubahan tata letak |
| --- | --- |
| ≥ 1131 px | Menu horizontal lengkap. Gunakan jarak menu `clamp(1.2rem,2.06vw,2.7rem)`. |
| 921–1130 px | Header dipadatkan. Padding `2.25vw`, jarak menu `1.55vw`, nama merek `1.3rem`, ikon `2.3rem`. Dua kartu tarif tetap sejajar. |
| 681–920 px | Header `4.6rem`, gutter `5.3vw`. Menu hamburger dan pemilih bahasa. Pengantar harga dan jurnal naik ke atas konten. Tiga foto fasilitas tetap sejajar. |
| ≤ 680 px | Header `4.48rem`, gutter `6.35vw`, jarak vertikal umum `2.65rem`. Radius kartu `.87rem` atau `1rem`. Satu kolom untuk isi, fasilitas dapat digeser dan galeri kecil tetap dua kolom. |
| ≤ 365 px | Kurangi padding tombol menjadi `1em` per sisi. Lebar isi produk `48vw`. |
| ≤ 360 px | Padding kartu harga `1.07rem`, rasio poster video 1,24, label dan nilai pada detail jurnal ditumpuk. |

Gunakan `box-sizing: border-box`. Biarkan konten teks menentukan tinggi akhir setiap bagian. Batasi pemotongan pada foto dan ornamen. Saat memperbesar teks, beri ruang agar tombol dan paragraf bisa bertambah tinggi.

### Contoh fondasi tata letak

Pasang kelas `heritage` atau `modern` pada `html`. Terapkan variabel warna dari tabel bagian 3. Jangan membungkus seluruh halaman dalam satu kotak dengan lebar maksimum. Bidang warna dan foto tetap memenuhi layar, pembatas lebar hanya berlaku pada isi.

```css
:root {
  --gutter: max(5.4vw, (100vw - 1470px) / 2);
  --nav: clamp(5.2rem, 7.4vw, 6.9rem);
  --edge: clamp(3rem, 5.5vw, 6.4rem);
  --interior-gap: clamp(1.15rem, 2vw, 2.3rem);
  --curve: 1.08rem;
  --radius: 50rem;
  scroll-padding-top: calc(var(--nav) - 1px);
}
:root.modern {
  --nav: clamp(5.4rem, 7.2vw, 7.25rem);
  --curve: 1.65rem;
  --radius: .86rem;
}
*, *::before, *::after { box-sizing: border-box; }
.inner { margin-inline: var(--gutter); position: relative; }
.rates .inner, .research .inner {
  display: grid;
  grid-template-columns: 30% minmax(0, 1fr);
  align-items: center;
  gap: 4%;
  padding-block: var(--edge);
}
.research .inner { grid-template-columns: 33% minmax(0, 1fr); gap: 5.8%; }
.rate-pair, .room-grid, .media-grid { display: grid; gap: var(--interior-gap); }
.rate-pair { grid-template-columns: repeat(2, minmax(0, 1fr)); }
.room-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
.media-grid { grid-template-columns: minmax(0, 1.36fr) minmax(0, 1fr); gap: 1.05vw; }
@media (max-width: 920px) {
  :root, :root.modern { --nav: 4.6rem; --gutter: 5.3vw; }
  .rates .inner, .research .inner { grid-template-columns: 1fr; gap: 2rem; }
}
@media (max-width: 680px) {
  :root, :root.modern { --nav: 4.48rem; --gutter: 6.35vw; --edge: 2.65rem; }
  :root { --curve: .87rem; }
  :root.modern { --curve: 1rem; }
  .rates .inner, .research .inner { gap: 1.47rem; }
  .rate-pair { grid-template-columns: 1fr; gap: 1rem; }
  .media-grid { grid-template-columns: 1fr; gap: .65rem; }
  .room-grid {
    display: flex;
    gap: .83rem;
    margin-inline: calc(-1 * var(--gutter));
    padding-inline: var(--gutter);
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-padding-inline: var(--gutter);
  }
  .room-grid > .photo-tile { flex: 0 0 89.5%; scroll-snap-align: start; }
}
```

## 6. Spesifikasi seluruh halaman

Jumlah kartu dan foto pada bagian ini mengikuti data contoh v4. Terapkan [aturan konten dinamis](#9-keadaan-khusus-dan-pengujian) setelah panel terhubung. Judul, isi dan tombol yang dikelola editor tetap berupa teks. Gunakan elemen `span` atau `em` tegak dari template untuk mengatur baris aksen. Jangan menyimpan HTML bebas di judul.

### 6.1 Header dan menu ponsel

**Desktop.** Header tetap di atas layar dengan `z-index: 20`. Di kiri, letakkan simbol dan teks dua baris “Rumah Sehat” serta “MERTASARI”. Di tengah, tempatkan enam tautan. Di kanan, susun EN dan ID dengan garis pemisah, lalu tombol kontak. Tautan merek kembali ke `#home`.

| Posisi | English | Indonesia | Tujuan |
| --- | --- | --- | --- |
| 1 | About | Tentang | `#about` |
| 2 | Pricing | Harga | `#pricing` |
| 3 | Facilities | Fasilitas | `#facilities` |
| 4 | Gallery | Galeri | `#gallery` |
| 5 | Kopi Balur | Kopi Balur | `#kopi` |
| 6 | Research | Penelitian | `#research` |
| Tombol kanan | Contact us | Hubungi kami | `#visit` |

- **Heritage.** Simbol bunga lima kelopak bergaris tipis. Header transparan saat berada di atas gambar dengan garis batas terang 1 px. Setelah digulir lebih dari 24 px atau saat menu terbuka, gunakan hijau pekat. Tombol kontak berbingkai terang.
- **Modern.** Simbol dua figur di dalam lingkaran merah. Header putih, garis bawah biru transparan, tombol kontak biru tua. Bahasa aktif dan tautan aktif memiliki garis merah di bawahnya.
- **Status.** Garis aktif setebal 2 px dan berkembang dari kiri selama 260 ms. Bahasa aktif memakai bobot 500, bahasa lain 400. Bagian FAQ mengikuti penanda menu Harga.
- **Ponsel dan tablet.** Pada lebar ≤ 920 px, ganti daftar horizontal dan tombol kontak dengan pemilih bahasa ringkas serta ikon dua garis. Ikon berubah menjadi silang saat terbuka. Buka daftar vertikal di bawah header, jangan menutup logo dan pilihan bahasa. Panel dapat digulir sampai `calc(100dvh - var(--nav))`. Redupkan halaman di belakangnya dan kunci gulir halaman.
- **Urutan menu ringkas.** About, Pricing, Before your visit, Facilities, Gallery, Video tour, Kopi Balur, Research, Visit us. Dalam bahasa Indonesia gunakan Tentang, Harga, Panduan kunjungan, Fasilitas, Galeri, Video, Kopi Balur, Penelitian, Lokasi. Akhiri dengan tombol WhatsApp. Tutup lewat pilihan menu, latar luar, tombol silang, atau Escape.

### 6.2 Pembuka Heritage · `#home`

**Komposisi desktop.** Gunakan `therapy.webp` sebagai latar penuh. Pertahankan area tangan dan wadah bahan di kanan. Isi teks rata kiri dimulai dari batas konten. Susun ikon matahari di atas ombak, “Sanur, Bali”, garis tipis, judul dua baris, deskripsi, lalu dua aksi sejajar. Bagian bawah berakhir dengan bidang ombak krem dan tiga garis emas tipis.

| Elemen | English | Indonesia |
| --- | --- | --- |
| Judul baris 1 | Balur therapy | Terapi Balur |
| Judul baris 2 | in Bali | di Bali |
| Deskripsi | Discover Balur at Rumah Sehat Malang’s Mertasari branch in Sanur. | Kenali terapi Balur di Rumah Sehat Malang cabang Mertasari, Sanur. |
| Tombol krem + ikon WhatsApp | Ask about a session | Tanya jadwal terapi |
| Tautan bergaris bawah | What is Balur? | Apa itu Balur? |

- Tinggi minimum `clamp(38rem,54.5vw,58rem)`. Padding atas `calc(var(--nav) + 3.1vw)`, bawah `max(6.4vw,4.4rem)`.
- Gambar memakai `cover` dengan titik fokus `50% 49%`. Gunakan gradasi horizontal hijau gelap dari kiri hingga transparan pada 57%, lalu lapisan vertikal untuk menjaga kontras header.
- Jarak atas dan bawah H1 masing-masing `.24em` dan `.26em`. Deskripsi dibatasi `min(38vw,24em)`. Jarak menuju aksi `clamp(1.8rem,2.5vw,2.7rem)`.
- Tombol pertama membuka draf topik `session`. Tautan kedua membuka FAQ pengantar melalui kunci `balur-intro` dan menuju `#therapy`. Pada data awal, item ini berada paling atas.
- Pada 681–920 px, tinggi minimum `35rem` dan lebar deskripsi `46vw`.
- Pada ≤ 680 px, gambar mengisi 69% bagian atas dan berfokus di `80% 48%`. Gradasi vertikal berakhir di hijau tua. Tempatkan teks di bawah area tangan. Gunakan tinggi minimum `clamp(37rem,151vw,48rem)`, padding atas `max(17.3rem,71vw)` dan bawah `3.8rem`. Tampilkan satu tombol selebar `min(100%,25rem)` dengan tinggi minimum `3.35rem`. Sembunyikan tautan kedua. Pertahankan ombak setinggi `2.34rem`.

### 6.3 Pembuka dan pintasan Modern · `#home`

Letakkan pembuka setelah header putih. Gunakan kolom kiri 44,5% dan kanan 52% dengan sisa ruang di tengah. Posisi label lokasi, judul, deskripsi, serta grup aksi rata kiri. Letakkan `team.webp` di kanan dalam bingkai dengan radius `31% 6% 6% 6%`. Gunakan rasio 1,09 dan posisi `50% 42%`. Tiga busur titik merah memotong sisi kanan foto, tanpa menutupi wajah.

| Elemen | English | Indonesia |
| --- | --- | --- |
| Lokasi + ikon pin | Mertasari, Sanur, Bali | Mertasari, Sanur, Bali |
| Baris 1 · biru tua | Your first | Sesi pertama |
| Baris 2 · merah | Balur session | terapi Balur |
| Baris 3 · biru tua | in Bali. | di Bali. |
| Deskripsi | Meet the Mertasari team and find out what to expect before you visit. | Kenali tim Mertasari dan cari tahu apa yang perlu disiapkan sebelum datang. |
| Tombol merah + ikon percakapan | Ask about availability | Tanya jadwal terapi |
| Tautan ke FAQ | How it works | Cara kerja |

Pada 921–1130 px gunakan kolom 46% dan 51%. Pada 681–920 px gunakan 49% dan 49% dengan rasio foto 0,88. Sembunyikan tautan kedua pada lebar ≤ 920 px. Pada ≤ 680 px, susun tulisan, tombol, kemudian foto. Gunakan jarak atas foto `1.83rem`, rasio 1,22, serta posisi `50% 43%`.

**Pita pintasan.** Tempatkan tepat setelah pembuka dengan latar persik. Susun tiga kolom `1.09fr 1fr .9fr` dengan pemisah vertikal. Tiap kolom memiliki ikon, label Ranade 500, dan detail Ranade 400. Ponsel memakai tiga baris dengan pemisah horizontal.

| Label EN / ID | Isi | Aksi |
| --- | --- | --- |
| Find us / Lokasi | Jl. Mertasari No. 12T, Sanur | Gulir ke `#visit` |
| Sessions / Jadwal terapi | Check with our team / Tanyakan kepada tim kami | Buka dialog `session` |
| Bali contact / Kontak Bali | +62 819 1009 9960 | Buka aplikasi telepon |

### 6.4 Cerita cabang · `#about`

| Elemen | English | Indonesia |
| --- | --- | --- |
| Label | Our story | Cerita kami |
| Judul | From Malang / to Sanur | Dari Malang / ke Sanur |
| Tautan | About our branch | Kenali cabang kami |

Tanda garis miring dalam baris judul di atas menunjukkan pindah baris. Gunakan paragraf singkat tentang hubungan cabang Mertasari dengan Malang. Batasi lebarnya hingga `25em`. Klik tautan membuka dialog cerita, lengkap dengan gambar tim dan tombol bertanya jadwal.

**Heritage.** Tempatkan ilustrasi `story.webp` selebar 60% di kiri bawah. Pudarkan tepi atas dan kanan ke latar krem. Teks di kanan menempati 39% lebar konten. Tinggi minimum `clamp(22rem,29.5vw,34rem)`. Pada tablet, ilustrasi dan teks memakai proporsi 55% dan 45%. Pada ponsel, letakkan teks dahulu lalu ilustrasi selebar layar, dengan tinggi `clamp(11.5rem,49vw,17rem)`.

**Modern.** Gunakan latar persik muda, foto terapi di kiri dan teks selebar 46% di kanan. Radius foto `2rem 2rem 8rem 2rem`. Kata “Sanur” berwarna merah. Pada ponsel, teks berada di atas foto setinggi `61vw` dengan margin mengikuti konten.

### 6.5 Dua kartu tarif · `#pricing`

Gunakan kolom pengantar 30%, jarak 4%, dan sisa lebar untuk dua kartu sama besar. Pengantar terdiri atas label “Plan your visit / Rencana kunjungan”, judul “Sessions & pricing / Sesi & biaya”, catatan harga, serta tautan ke FAQ pengantar. Pecah judul sebelum tanda `&` pada desktop.

| Isi kartu | Kartu pertama | Kartu kedua |
| --- | --- | --- |
| Ikon | Wadah dan daun | Percakapan |
| Label | Sample price / Contoh harga | Sample price / Contoh harga |
| Judul | Balur therapy / Terapi Balur | Consultation / Konsultasi |
| Contoh EN | Rp350,000 / session | Rp100,000 / session |
| Contoh ID | Rp350.000 / sesi | Rp100.000 / sesi |
| Isi deskripsi | Ketersediaan dan cakupan sesi | Diskusi dengan tim sebelum kunjungan pertama |
| Tombol EN | Ask about therapy | Ask about a consultation |
| Tombol ID | Tanya terapi | Tanya konsultasi |
| Topik pesan | `session` | `consult` |

**Khusus pratinjau privat.** Pertahankan label contoh dan tampilkan “Harga di sini hanya contoh. Hubungi tim Sanur untuk mengetahui tarif yang berlaku.” Dalam EN gunakan “These prices are examples. Please check current fees with our Sanur team.”

- Susun ikon dan label berseberangan. Di bawahnya tempatkan nama layanan, angka tarif, satuan lebih kecil, garis, deskripsi, dan tombol lebar penuh. Gunakan `display:flex` vertikal dan `margin-top:auto` pada tombol untuk menyamakan garis dasar kedua tombol.
- Angka tarif memakai `font-variant-numeric: tabular-nums`. Jaga nominal tetap utuh. Satuan boleh turun satu baris. Label tombol panjang boleh membungkus dengan `text-wrap:balance`.
- Heritage menggunakan bidang hijau gelap dengan ornamen bunga samar di kiri bawah. Kartu pertama krem dengan tombol hijau penuh. Kartu kedua transparan, teks krem, dan tombol berbingkai.
- Modern menggunakan bidang persik pucat, kartu pertama putih dengan garis `#F2CABC` dan tombol merah. Kartu kedua biru tua dengan tombol berbingkai putih.
- Pada ≤ 920 px, letakkan pengantar di atas dua kartu. Pada ≤ 680 px, susun kedua kartu vertikal dengan jarak `1rem` dan padding `1.35rem`. Pada ≤ 360 px kurangi padding menjadi `1.07rem`.

### 6.6 Panduan kunjungan dan FAQ · `#therapy`

Gunakan dua kolom. Kolom judul mengambil 43% pada Heritage dan 36% pada Modern. Sisanya untuk tiga pertanyaan. Pada ≤ 680 px, letakkan daftar di bawah judul dengan jarak `1.6rem`. Heritage menampilkan bunga transparan di sudut bidang dan label “Balur therapy / Terapi Balur”.

| Elemen | Heritage | Modern |
| --- | --- | --- |
| Judul EN / ID | Before your first visit / Kunjungan pertama | Before your visit / Sebelum berkunjung |
| Awal halaman | Jawaban pertama terbuka | Semua tertutup |
| Pertanyaan 1 | What is Balur therapy? / Apa itu terapi Balur? | Sama |
| Pertanyaan 2 | How can I request a session? / Bagaimana cara menjadwalkan sesi? | Sama |
| Pertanyaan 3 | What should I bring? / Apa yang perlu saya bawa? | Where is the Bali branch? / Di mana lokasi cabang Bali? |

Setiap pertanyaan berupa tombol selebar baris di dalam `h3`. Pisahkan baris dengan garis 1 px. Tanda plus di kanan berubah menjadi minus ketika terbuka. Gunakan satu jawaban terbuka maksimum. Tekan lagi untuk menutup. Hubungkan `aria-expanded` dan `aria-controls` dengan panel jawaban. Beri `inert` pada panel tertutup. Pertanyaan jadwal menuju dialog sesi, persiapan menuju dialog persiapan, dan lokasi menuju petunjuk arah.

### 6.7 Fasilitas · `#facilities`

Letakkan label “Our space / Ruang kami” dan judul “Our facilities / Fasilitas kami” di kiri. Tempatkan keterangan bahwa foto masih ilustrasi di kanan, sejajar dengan bagian bawah judul. Pada ponsel, pindahkan catatan ke bawah judul dan ratakan ke kiri.

1. Tampilkan **Ruang tunggu**, **Ruang terapi**, dan **Ruang konsultasi** sesuai urutan galeri.
2. Desktop memakai tiga kolom sama lebar dengan rasio foto 1,20. Tambahkan gradasi hitam kehijauan di bawah agar nama ruangan terbaca. Nama ruang berada di kiri bawah, ikon perbesar di kanan atas dalam lingkaran gelap transparan.
3. Modern memiliki radius kiri atas 26% pada foto pertama. Pada tablet, rasio foto menjadi 0,95.
4. Pada ponsel, gunakan gulir horizontal `scroll-snap-type:x mandatory`. Lebar setiap gambar 89,5% area konten, jarak `.83rem`, rasio 1,19. Sisakan sedikit tampilan foto berikutnya.
5. Letakkan tiga indikator di bawah foto. Indikator pasif berbentuk lingkaran 9 px dan indikator aktif melebar menjadi 29 px. Area tombol tinggi 44 px. Sinkronkan `aria-pressed` dengan posisi gulir.
6. Seluruh kartu dapat ditekan. Buka foto yang tepat di penampil bersama, lalu izinkan navigasi ke semua foto aktif.

### 6.8 Galeri dan video · `#gallery` dan `#video`

**Desktop.** Label “Photos & video / Foto & video”, judul “Mertasari gallery / Galeri Mertasari”, serta tombol “View all 8 photos / Lihat 8 foto” di kanan. Gunakan grid `1.36fr 1fr` dengan jarak `1.05vw`. Poster video besar di kiri memakai `space/path.webp`. Di kanan ada empat foto kecil dalam susunan 2 × 2. Di bawah grid, tampilkan catatan status ilustrasi.

**Poster.** Rasio 1,56 dengan tinggi minimum `16rem`. Tombol putar bulat berdiameter `clamp(4rem,6vw,6rem)` berada di 50% lebar dan 46% tinggi. Judul “A visit to Mertasari / Berkunjung ke Mertasari” serta keterangan “Sample video · 0:15 / Video contoh · 0:15” berada di kiri bawah. Video dimuat saat poster ditekan.

**Ponsel.** Susun judul, poster, empat foto kecil, tombol semua foto, kemudian catatan. Jarak antarfoto `.65rem`. Rasio poster 1,38 atau 1,24 pada ≤ 360 px. Rasio foto kecil 1,34. Ikon perbesar selalu terlihat pada layar sentuh. Penampil foto dan pemutar video dirinci di bagian 7.

### 6.9 Kopi Balur · `#kopi`

Gunakan banner lebar penuh dengan `kopi.webp`. Botol tetap tampak di kanan. Gradasi dari kiri berwarna hijau tua pada Heritage dan biru tua pada Modern. Tinggi minimum desktop `clamp(19rem,26vw,32rem)`. Letakkan label emas “Featured product / Produk pilihan”, judul “Kopi Balur”, deskripsi tentang ketersediaan di Sanur, dan tautan “Product enquiries / Tanya produk” di kiri.

Pada ponsel gunakan tinggi minimum `clamp(14.5rem,63vw,19rem)`, lebar paragraf `47vw` dan posisi foto `69.4% center`. Geser ke `69.7% center` pada ≤ 365 px agar teks tidak menimpa botol. Tautan membuka dialog `product`. Pertahankan tujuan sebagai pertanyaan produk.

### 6.10 Artikel jurnal · `#research`

Bagi konten menjadi pengantar 33%, jarak 5,8%, dan daftar artikel. Judulnya “Journal articles / Artikel jurnal”. Pada desktop, kata kedua berada di baris baru. Pada ≤ 920 px, letakkan pengantar di atas daftar dan izinkan judul kembali sebaris.

- Tampilkan dua entri contoh, “Balur therapy / Terapi Balur” dan “Kopi Balur”. Sertakan “Sample entry / Contoh entri” serta keterangan bahwa publikasi belum ditambahkan.
- Setiap baris memiliki sampul rasio 3:4, ikon buku, label status, judul, metadata “Authors · Journal · Year / Penulis · Jurnal · Tahun”, dan tombol “Preview / Lihat contoh”.
- Heritage memakai sampul hijau dan cokelat dengan ornamen bunga. Modern memakai biru dan merah dengan pola titik.
- Pada ponsel gunakan kolom sampul dan kolom isi. Taruh tombol sebagai tautan bergaris bawah di bawah metadata. Sampul menjangkau dua baris.
- Dialog menampilkan format detail jurnal. Jangan membuat DOI, tautan PDF, nama penulis, atau hasil penelitian fiktif.

### 6.11 Lokasi, kontak, dan footer · `#visit`

**Lokasi.** Tampilkan “Visit us in Sanur / Temui kami di Sanur”, alamat dengan ikon pin, nomor dengan ikon telepon, tombol “Chat on WhatsApp / Chat via WhatsApp”, dan tautan “Get directions / Petunjuk arah”. Alamat dan petunjuk arah membuka Google Maps. Nomor menggunakan `tel:`. Tombol WhatsApp membuka topik `general`.

**Heritage.** Gunakan ilustrasi `sanur.webp` di kanan selebar 56% dengan tepi yang menyatu ke krem. Pada ponsel, letakkan ilustrasi di bawah informasi dengan tinggi `43vw`. **Modern** memakai dua kolom sama besar. Judul di kiri, kontak dan aksi di kanan, tanpa ilustrasi. Pada ponsel, kedua tema memakai urutan judul, alamat, nomor, tombol penuh, dan petunjuk arah rata tengah.

**Footer.** Gunakan warna primer gelap dan teks terang. Susun merek, navigasi FAQ / Video / Visit us, hak cipta dengan tahun otomatis, serta “Back to top / Kembali ke atas”. Gunakan jarak vertikal `2.4rem` pada desktop. Pada tablet izinkan baris membungkus. Pada ponsel susun vertikal, rata tengah, dengan jarak `1.2rem`.

## 7. Dialog, tombol, dan umpan balik

### 7.1 Pola dialog bersama

Gunakan `<dialog id="popup" aria-labelledby="popup-title">` dengan `showModal()`. Gunakan satu dialog pada satu waktu. Saat berganti dari cerita ke pertanyaan jadwal, ganti kontennya dan gulir ke atas. Saat menutup, bersihkan media dan pulihkan fokus ke pemicu yang masih tersedia.

| Properti | Standar | Media |
| --- | --- | --- |
| Lebar | `min(32rem,92vw)` | `min(96vw,65rem)`, ponsel `95vw` |
| Tinggi maksimum | `93dvh` | `96dvh` |
| Radius | `1.45rem` | `1rem`, ponsel `.86rem` |
| Latar | `--paper` | `#11261E` pada Heritage, `--green` pada Modern |
| Padding isi | `2.6rem 2.2rem 2.3rem` | Foto dan video sampai tepi, bilah kontrol `1.12rem 1.55rem` |
| Ponsel | `2.3rem 1.35rem 1.75rem` | Bilah kontrol `1.1rem .75rem` |

Latar luar memakai `#03170F80` dan `backdrop-filter:blur(5px)`. Tombol silang berada di kanan atas, berukuran `2.75rem` dengan jarak `1rem` dari tepi. Gunakan label “Close / Tutup”. Kunci gulir halaman di belakang dialog. Izinkan gulir isi dialog jika layar pendek. Tutup dengan tombol silang, klik di luar dialog, atau Escape.

### 7.2 Isi setiap jenis dialog

| Pemicu | Susunan dan perilaku |
| --- | --- |
| Cerita cabang | Foto tim setinggi `12rem`, label lokasi, judul “Our Sanur branch / Cabang Sanur”, dua paragraf, tombol jadwal |
| Pertanyaan WhatsApp | Nama tempat, judul sesuai topik, nomor penerima, label pesan, area teks, petunjuk, tombol buka WhatsApp, tombol salin |
| Detail jurnal | Label contoh, judul, peringatan, daftar judul asli, penulis, sumber, ringkasan, naskah lengkap. Grid label 32% dan isi sisanya. Pada ≤ 360 px jadikan satu kolom. |
| Foto | Foto utuh dengan `object-fit:contain` dan tinggi `min(62vw,72dvh,44rem)`. Di bawahnya ada tombol sebelumnya, judul dan penghitung posisi, tombol berikutnya. |
| Video | Judul dan tombol silang pada bilah atas, video 16:9 maksimum `68dvh` dengan kontrol bawaan, catatan video ilustrasi di bawah |

**Navigasi foto.** Klik foto membuka posisi berdasarkan ID media. Tombol semua foto membuka gambar 1. Navigasi berulang dari foto terakhir ke pertama dan sebaliknya. Pada contoh, urutannya 8 ke 1 dan 1 ke 8. Dukung tombol kiri dan kanan keyboard. Pada layar sentuh, pindahkan foto bila gerakan horizontal melebihi 50 px dan lebih dari 1,3 kali gerakan vertikal. Umumkan perubahan judul dan nomor lewat `aria-live="polite"`.

**Video.** Mulai pemutaran hanya setelah pengguna membuka pemutar. Pakai `controls`, `playsinline` dan poster jalur taman. Jika pemutaran tidak langsung berjalan, pertahankan kontrol putar. Saat dialog ditutup, jeda, lepaskan sumber, lalu kosongkan dialog.

### 7.3 Draf WhatsApp

Gunakan nomor tujuan yang sama di semua dialog sesuai konfigurasi. Bahasa dipilih sebelum membuka dialog. Draf yang sudah diedit dipertahankan sampai pengguna menutupnya. Pemetaan berikut membuat konteks tombol tetap jelas.

| Topik | Judul EN | Judul ID | Isi draf |
| --- | --- | --- | --- |
| `session` | Ask about a session | Tanya jadwal terapi | Jadwal dan biaya sesi pertama |
| `consult` | Ask about a consultation | Tanya konsultasi | Waktu dan tarif konsultasi |
| `preparation` | Plan your visit | Rencanakan kunjungan | Pakaian atau perlengkapan |
| `product` | Kopi Balur | Kopi Balur | Ketersediaan dan harga produk |
| `general` | Contact our team | Hubungi tim kami | Pertanyaan umum tentang kunjungan |

- Area pesan memiliki 5 baris, maksimum 900 karakter, lebar penuh, tinggi minimum `7rem`, padding `.85rem 1rem`, dan radius `.7rem`. Gunakan Ranade 400 ukuran 16 px.
- Label “Your message / Pesan kamu”. Petunjuk ID berbunyi “Draf ini bisa kamu edit. Pesan baru terkirim saat kamu menekan Kirim di WhatsApp.”
- Aksi utama “Open WhatsApp / Buka WhatsApp”. Aksi kedua “Copy text / Salin teks”. Pada desktop susun berdampingan. Pada ponsel tombol utama memenuhi lebar dialog dan aksi kedua ada di bawah.
- Hapus isi atau sisakan spasi saja untuk menonaktifkan kedua aksi. Gunakan opasitas 50% dan hapus tujuan tautan. Setelah mengetik lagi, perbarui tujuan dan aktifkan aksi sesuai validitas nomor. Saat kontak belum terverifikasi, tandai sebagai pratinjau dan nonaktifkan pembukaan aplikasi luar. Salin tetap tersedia untuk draf valid.
- Setelah menyalin, tampilkan “Copied / Tersalin”. Bila izin salin tidak tersedia, pilih isi dan tampilkan “Text selected / Teks dipilih”. Kembalikan label awal saat pengguna mengedit draf.

**Teks awal pesan untuk data demo.** Isi otomatis muncul saat dialog dibuka. Ambil nama tempat dari pengaturan identitas agar perubahan nama berlaku pada lima pesan sekaligus.

| Topik | English | Indonesia |
| --- | --- | --- |
| `session` | Hello Rumah Sehat Mertasari, I’d like to try a Balur session in Sanur. Could you let me know the available times and price? | Halo Rumah Sehat Mertasari, saya tertarik mengikuti terapi Balur di Sanur. Boleh minta informasi jadwal dan biayanya? |
| `consult` | Hello Rumah Sehat Mertasari, could I ask about consultation times and current fees in Sanur? | Halo Rumah Sehat Mertasari, boleh minta informasi jadwal dan tarif konsultasi di Sanur? |
| `preparation` | Hello Rumah Sehat Mertasari, what should I wear or bring to my first Balur session? | Halo Rumah Sehat Mertasari, apa yang perlu saya pakai atau bawa pada sesi Balur pertama? |
| `product` | Hello Rumah Sehat Mertasari, is Kopi Balur available at your Sanur branch? Could you tell me about the product and its price? | Halo Rumah Sehat Mertasari, apakah Kopi Balur tersedia di cabang Sanur? Boleh minta informasi produk dan harganya? |
| `general` | Hello Rumah Sehat Mertasari, I have a question about visiting the Sanur branch. | Halo Rumah Sehat Mertasari, saya ingin bertanya mengenai kunjungan ke cabang Sanur. |

### 7.4 Tombol dan gerak

| Komponen | Keadaan awal | Saat berinteraksi |
| --- | --- | --- |
| Tombol utama | Tinggi minimum `3.2rem`, padding `.83em 1.55em`, ikon dan teks berjarak `.58em` | Naik 2 px selama 240 ms. Hijau menjadi `#17553B`, krem pembuka menjadi `#FFDC96`, merah menjadi `#B92416`. |
| Tautan teks | Garis bawah 1 px pada jarak `.32em` | Jarak menjadi `.48em` dalam 200 ms |
| Foto | Gambar `cover`, batas terpotong mengikuti radius | Perbesar ke 1,05 kali dalam 740 ms. Bingkai tetap. |
| Foto pembuka Heritage | Mulai di skala 1,053 | Kembali ke 1 dalam 12 detik, sekali |
| Bagian saat digulir | Jika masih di bawah layar, geser turun 16 px dan atur opasitas 0 | Tampilkan sekali saat jarak menuju viewport sekitar 100 px. Durasi 580 ms. |
| Accordion | Jawaban tertutup memakai baris grid `0fr` | Buka ke `1fr` selama 320 ms dan ubah plus menjadi minus |
| Dialog | Opasitas 0 dan posisi turun 14 px | Muncul selama 220 ms |

Terapkan efek hover ketika perangkat mendukung hover. Hormati `prefers-reduced-motion: reduce` dengan meniadakan animasi, transisi dan gulir halus. Pastikan seluruh isi terlihat meski animasi dimatikan.

## 8. Peta aset dan pemotongan gambar

Jalur di tabel relatif terhadap `/assets/`. Dimensi menunjukkan berkas yang ada di paket v4. Gunakan rasio dan titik fokus agar komposisi tetap sama saat aset asli tersedia.

| Aset | Dimensi sumber | Penggunaan dan fokus |
| --- | --- | --- |
| `therapy.webp` | 1672 × 941 | Latar pembuka Heritage, foto cerita Modern. Sisakan bidang gelap di kiri. |
| `team.webp` | 1254 × 1254 | Foto pembuka Modern dan dialog cerita. Pertahankan wajah dalam bingkai. |
| `story.webp` | 1170 × 339 | Ilustrasi pohon kelapa dan pesisir pada cerita Heritage |
| `flower.webp` | 416 × 341 | Ornamen bunga pada tarif, FAQ, dan sampul jurnal |
| `kopi.webp` | 1536 × 337 | Banner produk, botol di sisi kanan |
| `sanur.webp` | 1024 × 341 | Ilustrasi lokasi Heritage |
| `icon.svg` | viewBox 64 × 64 | Favicon bunga. Simbol pada header dan footer dibuat dengan SVG terpisah. |
| `space/preview.mp4` | 960 × 540, 15 detik | Video contoh tanpa suara, poster menggunakan foto nomor 8 |

### Simbol dan ikon siap pakai

| Lokasi di `assets/` | Berkas dan pemakaian |
| --- | --- |
| `brand/` | `heritage.svg`, `modern.svg` untuk simbol merek. Nama di sampingnya tetap berupa teks. `sun.svg` dan `wave.svg` untuk pembuka Heritage. |
| `icons/` · navigasi | `menu.svg`, `close.svg`, `down.svg`, `pin.svg`, `phone.svg` |
| `icons/` · tindakan | `wa.svg`, `calendar.svg`, `chat.svg`, `enlarge.svg`, `play.svg`, `tiles.svg` |
| `icons/` · isi | `bowl.svg`, `talk.svg`, `book.svg`, `copyfile.svg` |
| `fonts/` | `LibreBaskerville-Regular.woff2` dan `Ranade-Variable.woff2`. Pertahankan `OFL-LibreBaskerville.txt` dan `FFL-Ranade.txt`. |

Ikon lepas berwarna hijau agar bisa dipakai melalui `img`. Untuk warna putih, krem atau merah, gunakan SVG bawaan paket sebagai komponen Blade tepercaya. Ganti nilai hijau pada `stroke` atau `fill` dengan `currentColor`. Pertahankan nilai `none`. Jangan menyisipkan SVG unggahan pengguna langsung ke HTML.

`brand/ornaments.css` memuat pola busur pada potret Modern dan sampul jurnal. Periksa aturan yang sudah ada sebelum menggabungkannya dengan CSS komponen. Gambar di `originals/` dalam ZIP adalah sumber penyuntingan. Tiga di antaranya berupa lembar gabungan. Pakai WebP yang sudah dipisah untuk situs.

### Urutan foto galeri

Semua foto acuan berukuran 762 × 506 px. Nomor tampilan mulai dari 1. Indeks data mulai dari 0.

| No. | Berkas | English | Indonesia | Pemicu |
| ---: | --- | --- | --- | --- |
| 1 | `space/waiting.webp` | Waiting area | Ruang tunggu | Fasilitas dan tombol semua foto |
| 2 | `space/session.webp` | Therapy room | Ruang terapi | Fasilitas |
| 3 | `space/consultation.webp` | Consultation room | Ruang konsultasi | Fasilitas |
| 4 | `space/entry.webp` | The entrance | Pintu masuk | Galeri kiri atas |
| 5 | `space/blooms.webp` | Frangipani blossoms | Bunga kamboja | Galeri kanan atas |
| 6 | `space/bowl.webp` | Balur preparation | Persiapan Balur | Galeri kiri bawah |
| 7 | `space/terrace.webp` | Garden terrace | Teras taman | Galeri kanan bawah |
| 8 | `space/path.webp` | Garden path | Jalan setapak | Poster video dan navigasi penampil foto |

**Aturan pemuatan.** Muat gambar pembuka sesuai tema dengan prioritas tinggi. Gunakan pemuatan bertahap untuk foto di bawah layar. Beri ukuran atau rasio sejak awal agar area gambar tidak bergeser. Gunakan ikon SVG bergaris dengan `currentColor`, ujung membulat, dan ukuran dasar `1.38em`. Sembunyikan ornamen dekoratif dari pembaca layar. Beri nama tindakan pada tombol ikon.

## 9. Keadaan khusus dan pengujian

### Saat data atau media belum tersedia

Contoh tetap tersedia di lingkungan privat untuk memeriksa komposisi. Terapkan perilaku berikut pada data yang dikelola dari CMS.

| Kondisi | Perlakuan visual untuk produksi |
| --- | --- |
| Harga belum ada | Gunakan “Ask for pricing / Tanyakan tarif” di area nominal dan pertahankan aksi sesuai layanan. Jangan menampilkan Rp0. |
| Belum ada jurnal terverifikasi | Sembunyikan bagian beserta tautan menunya. Hindari kartu yang mengarah ke dokumen kosong. |
| Foto gagal dimuat | Pertahankan rasio dengan latar netral dan nama objek. Tampilkan tombol coba lagi jika memungkinkan. |
| Video belum ada | Hilangkan tombol putar, durasi, dan tautan `#video`. Bila ada foto, gunakan foto besar yang membuka penampil. |
| Konten bahasa kedua belum lengkap | Tampilkan penanda di CMS dan tolak penerbitan perubahan. Pertahankan versi yang sudah lengkap di halaman pengunjung. |
| JavaScript tidak tersedia | Tampilkan paling sedikit nama tempat, alamat, dan nomor yang bisa diketuk. |

### Ketika jumlah konten berubah

| Data yang tersedia | Tata letak |
| --- | --- |
| Tidak ada layanan aktif | Hilangkan `#pricing` dan tautannya. Pertahankan jalur ke kontak dan FAQ yang tersedia. |
| Satu atau lebih dari dua layanan | Satu kartu memakai satu kolom dengan batas lebar agar teks mudah dibaca. Untuk tiga atau lebih, lanjutkan ke baris baru dengan dua kolom pada desktop. |
| FAQ kosong atau item pengantar tidak aktif | Sembunyikan bagian kosong. Bila hanya pengantar yang hilang, arahkan tautan umum ke FAQ pertama aktif. Hapus tautan spesifik yang sudah tidak relevan. |
| Tanpa foto dan video | Sembunyikan galeri dan tautannya. Jangan tampilkan penghitung `1 / 0`. |
| Video saja | Poster memenuhi lebar. Sembunyikan daftar foto, tombol semua foto dan indikator. |
| Satu foto | Tampilkan satu foto yang dapat diperbesar. Hilangkan tombol maju, mundur, indikator, dan tombol semua foto yang berulang. |
| Dua foto atau lebih | Isi kisi dengan foto yang tersedia. Bila ada video, pilih maksimal empat foto pendamping. Gunakan foto yang belum tampil di Fasilitas terlebih dahulu. Teks tombol dan jumlah mengikuti data. Dalam EN gunakan “View 1 photo” atau “View all N photos” sesuai jumlah bila tombol diperlukan. |
| Satu atau dua fasilitas | Gunakan satu atau dua kolom pada desktop. Indikator ponsel mengikuti jumlah aktif dan hilang untuk satu item. |
| Kontak belum diverifikasi | Sembunyikan aksi keluar yang tidak valid. Di pratinjau tampilkan status “Kontak contoh”. Jangan menampilkan pesan sukses. |

Urutkan foto menurut urutan aktif dan gunakan ID sebagai penghubung. Ketika foto dipindahkan, hitung ulang posisinya dalam daftar. Bila foto aktif sudah tidak tersedia, kembalikan fokus ke judul galeri dan beri tahu pengguna bahwa foto telah berubah.

### Kriteria penerimaan visual

- [ ] Uji kedua rute dalam EN dan ID. Pada 390 px dan 1440 px, pertahankan dua baris judul Heritage dan tiga baris judul Modern untuk teks acuan.
- [ ] Periksa `font-family`, `font-weight` dan `font-style` setelah font selesai dimuat. Seluruh judul, label, alamat, dan isi dialog tegak.
- [ ] Periksa lebar 320, 360, 365, 390, 680, 681, 768, 920, 921, 1024, 1130, 1131, 1440 dan 1920 px. Halaman tidak bergeser mendatar. Hanya deretan fasilitas ponsel yang digeser horizontal.
- [ ] Uji menu ringkas, pilihan bahasa saat FAQ terbuka, tautan langsung ke setiap bagian, serta fokus sesudah dialog ditutup.
- [ ] Uji dua kartu harga dengan judul terpanjang, satuan yang turun baris, dan tombol konsultasi. Angka tetap utuh.
- [ ] Periksa foto pertama, terakhir, kontrol keyboard, gestur, pemutaran video, dan penutupan saat video aktif.
- [ ] Uji dialog cerita, lima topik WhatsApp, jurnal, dan kondisi draf kosong. Periksa formulir saat keyboard ponsel tampil.
- [ ] Periksa kontras teks di atas foto, fokus keyboard, pembesaran teks hingga 200%, serta pengaturan gerak terbatas.
- [ ] Jika gambar, tarif atau jurnal masih contoh, keterangannya terlihat sebelum pengguna membuka detail.

## 10. Panel pengelola

Panel `/admin` ditujukan untuk pekerjaan harian pengelola. Gunakan komponen Filament, antarmuka Indonesia, dan navigasi yang sama saat mengelola kedua tema. Spesifikasi visual panel berikut merupakan rancangan pengembangan v5. Acuan website privat hanya memperlihatkan halaman pengunjung.

**Pembagian tugas.** Gunakan [aturan akses dan modul](prd.md#4-kriteria-penerimaan-cms) untuk menentukan tindakan yang terlihat di setiap layar.

### 10.1 Tata letak dan navigasi

| Elemen | Desktop mulai 1024 px | Tablet dan ponsel |
| --- | --- | --- |
| Navigasi | Sidebar sekitar 256 px di kiri. Tampilkan nama tempat, grup menu dan penanda aktif. | Sidebar menjadi panel yang dibuka dari tombol menu. Kembalikan fokus ke pemicu saat ditutup. |
| Bilah atas | Judul halaman dan akun. Aksi “Lihat situs” membuka halaman terbit di tab baru. | Tampilkan nama halaman singkat, menu, dan tombol akun. |
| Area kerja | Lebar maksimum 1440 px, padding 24–32 px, jarak antarkelompok 24 px. | Padding 16 px. Pada layar sempit susun formulir satu kolom. |
| Daftar | Judul dan tombol tambah, pencarian, filter, tabel, navigasi halaman. | Prioritaskan judul, status, waktu dan menu aksi. Buka detail tambahan lewat kartu atau baris yang diperluas. |
| Aksi formulir | “Simpan draf” dan “Pratinjau” di kiri. Aksi berikut sesuai status di kanan. | Tampilkan aksi utama dan menu lainnya. Area aksi tidak menutupi pesan kesalahan atau input saat keyboard muncul. |

Gunakan latar abu terang `#F8FAFC`, kartu putih, teks utama `#182820` dan aksen hijau `#05392C`. Untuk panel, gunakan Ranade tegak atau font sistem dengan ukuran isi 16 px, label tabel 14 px dan judul halaman 24–28 px. Pertahankan indikator fokus bawaan yang jelas. Pisahkan gaya admin dari CSS halaman publik.

Kelompokkan menu sesuai tugas pengelola.

| Grup | Halaman |
| --- | --- |
| Ringkasan | Dasbor, Antrean tinjauan |
| Konten | Beranda, Profil, Layanan, FAQ, Produk, Jurnal |
| Media | Galeri, Fasilitas, Video |
| Situs | Identitas dan kontak, Tampilan dan SEO, Pemeliharaan |
| Akses | Pengguna, Riwayat perubahan |

### 10.2 Layar utama

1. **Login.** Tempatkan simbol, nama situs, judul “Masuk ke panel”, email, kata sandi dan tombol “Masuk” dalam kartu maksimum 420 px. Jika login gagal, pertahankan email dan beri pesan umum.
2. **Dasbor.** Tampilkan tiga angka yang bisa diklik untuk membuka Draf, Ditinjau, dan Disetujui. Di bawahnya tampilkan daftar perubahan terakhir dengan jenis konten, judul, pelaku, waktu WITA, dan status. Jangan tampilkan angka pengunjung tanpa sumber analitik.
3. **Daftar konten.** Sediakan pencarian judul EN/ID, filter status dan tema, serta tombol tambah sesuai hak akses. Pisahkan status versi terbit dari revisi yang sedang dikerjakan. Contoh satu baris dapat berbunyi “Terapi Balur · Terbit v2 · Draf v3”.
4. **Penyunting.** Tampilkan judul, nomor versi, status dan catatan peninjau. Pada desktop gunakan dua kolom EN dan ID. Pada layar sempit, gunakan tab dengan penanda jumlah kesalahan per bahasa. Tempatkan nilai bersama seperti nominal, tujuan pesan, dan visibilitas di luar kedua kolom.
5. **Pratinjau.** Tampilkan penanda tetap “Pratinjau · belum terbit”, nomor revisi dan pilihan Heritage/Modern serta EN/ID. Gunakan komponen Blade publik yang sama dengan data revisi terpilih. Sediakan tombol “Kembali ke editor”. Jangan menampilkan bilah ini di halaman publik.
6. **Riwayat.** Susun perubahan terbaru di atas. Tampilkan nomor versi, waktu, pengguna, catatan dan nilai sebelum/sesudah. Aksi “Pulihkan sebagai draf” menjelaskan bahwa versi terbit akan tetap tampil.

### 10.3 Formulir yang perlu perhatian khusus

| Formulir | Susunan dan respons |
| --- | --- |
| Layanan | Nama dan ringkasan EN/ID, pilihan “Tampilkan harga” atau “Tanyakan tarif”, satu input angka berawalan Rp, satuan, topik, urutan dan visibilitas. Tampilkan contoh format dua bahasa dari nilai yang sama. |
| Beranda | Pilih tema, gambar pembuka dan titik fokus desktop/ponsel. Tampilkan baris judul secara terpisah. Untuk Modern, beri label baris kedua sebagai aksen merah. |
| Media | Tampilkan pratinjau, nama, dimensi atau durasi, sumber, izin, teks alternatif, keterangan dan daftar pemakaian. Sediakan tombol “Naik” dan “Turun” selain seret untuk mengurutkan. |
| Jurnal | Kelompokkan identitas sumber, ringkasan per bahasa, batasan, tautan atau unggahan PDF dan verifikasi. Pratinjau hanya memperlihatkan tautan yang terisi. |
| Pemeliharaan | Tampilkan status aktif, pesan pengunjung dan konfirmasi perubahan. Saat aktif, beri peringatan tetap di panel dan aksi “Buka kembali situs”. |

### 10.4 Status dan tindakan

| Status | Penanda | Aksi yang tersedia sesuai hak |
| --- | --- | --- |
| Draf | Abu, ikon pensil | Simpan, pratinjau, ajukan |
| Ditinjau | Kuning tua, ikon jam | Bandingkan, kembalikan dengan catatan, setujui |
| Disetujui | Biru, ikon centang | Terbitkan atau ubah sebagai draf dan batalkan persetujuan |
| Terbit | Hijau, ikon mata | Lihat situs, buat revisi, arsipkan |
| Arsip | Abu, ikon kotak | Lihat riwayat, pulihkan sebagai draf |

Gunakan teks status pada semua lencana. Dialog penerbitan menyebut judul, revisi, tema terdampak, serta nilai lama dan baru jika berupa harga. Bedakan notifikasi “Draf tersimpan” dan “Perubahan sudah terbit”. Saat menyimpan, nonaktifkan aksi yang sama dan tampilkan indikator proses. Jika proses gagal, pertahankan isi formulir.

| Situasi | Pesan dan aksi |
| --- | --- |
| Koleksi baru kosong | “Belum ada layanan.” Tampilkan “Tambah layanan” bila diizinkan. |
| Pencarian tanpa hasil | “Tidak ada hasil yang cocok.” Sediakan “Hapus filter”. |
| Terjemahan kurang | “Lengkapi judul bahasa Indonesia.” Buka tab terkait dan fokuskan kolom pertama yang salah. |
| Revisi bertabrakan | “Ada versi yang lebih baru.” Sediakan perbandingan dan pilihan memuat ulang tanpa langsung membuang input. |
| Perubahan belum disimpan | Saat meninggalkan halaman, tawarkan “Tetap mengedit” atau “Buang perubahan”. |
| Media masih digunakan | Sebutkan judul dan revisi pemakai. Arahkan pengelola untuk mengganti referensi terkait. |

## 11. Pemeriksaan akhir

- [ ] Cocokkan kedua tema dalam EN dan ID pada 390 dan 1440 px. Simpan tangkapan layar pembuka, bagian tarif, galeri, dan dialog kontak.
- [ ] Bandingkan tampilan revisi di pratinjau panel dengan hasil terbit menggunakan konten yang sama. Hanya penanda pratinjau yang boleh hilang.
- [ ] Uji formulir admin dengan keyboard, layar kecil dan judul panjang. Pastikan semua status terbaca dan aksi sesuai [matriks peran](prd.md#4-kriteria-penerimaan-cms).
- [ ] Jalankan [uji lintas modul](prd.md#6-skenario-uji-lintas-modul) sebelum menyerahkan hasil. Catat temuan berdasarkan ID dan sertakan bukti tampilan ketika ada perbedaan.
