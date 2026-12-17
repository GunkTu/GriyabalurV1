# Rumah Sehat Mertasari · Aset web v4

Buka **Katalog-Aset-Mertasari.pdf** untuk memilih gambar dan melihat nama berkas. Halaman pertama memuat gambar utama, halaman kedua menampilkan galeri, dan halaman ketiga memuat simbol, ikon, tipografi, serta informasi video.

## Cara memasang

1. Salin folder `assets/` ke direktori publik proyek. Di Laravel, hasilnya menjadi `public/assets/`.
2. Letakkan tautan CSS di `<head>`. Muat CSS ornamen hanya jika kamu memakai contoh dekorasi di bawah.
3. Pilih WebP untuk halaman web. Simpan `originals/` di luar direktori publik sebagai sumber untuk penyuntingan.

```html
<link rel="icon" href="/assets/icon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/fonts/typography.css">
<link rel="stylesheet" href="/assets/brand/ornaments.css">
```

## Gambar dan video

| File dalam `assets/` | Penggunaan |
| --- | --- |
| `therapy.webp` | Pembuka Heritage dan cerita Modern. Sisakan ruang teks di kiri. |
| `team.webp` | Pembuka Modern dan dialog cerita. Jaga wajah tetap terlihat. |
| `story.webp`, `sanur.webp` | Ilustrasi pesisir untuk cerita dan lokasi Heritage. |
| `flower.webp` | Ornamen pada tarif, FAQ, dan sampul jurnal. |
| `kopi.webp` | Banner Kopi Balur. Pertahankan botol di sisi kanan. |
| `space/` | Delapan ilustrasi ruangan dan taman, serta video MP4 tanpa suara berdurasi 15 detik. |

```html
<img src="/assets/therapy.webp" width="1672" height="941"
     style="display:block;width:100%;height:auto"
     alt="Ilustrasi tangan mengoleskan bahan balur pada lengan">

<video controls playsinline preload="metadata" width="960" height="540"
       style="width:100%;height:auto" poster="/assets/space/path.webp"
       aria-label="Pratinjau ilustrasi ruangan dan taman Mertasari">
  <source src="/assets/space/preview.mp4" type="video/mp4">
</video>
```

## Simbol dan ornamen

`brand/heritage.svg` dan `brand/modern.svg` memuat simbol. Tulis nama Rumah Sehat Mertasari sebagai teks di samping simbol. Gunakan `brand/sun.svg` dan `brand/wave.svg` pada pembuka Heritage. Letakkan ombak di dalam pembungkus `.mertasari-art` yang juga memuat gambar utama.

Ikon di `icons/` menggunakan bidang 24 × 24 dan warna hijau `#05392C` agar bisa dipasang lewat `<img>`. Jika warna perlu mengikuti teks tombol, tempel isi SVG langsung ke HTML, lalu ganti warna hijau tersebut dengan `currentColor` pada `stroke` atau `fill`. Pertahankan nilai `none`.

```html
<button type="button">
  <img src="/assets/icons/calendar.svg" alt="" width="24" height="24">
  Lihat jadwal
</button>
```

Busur titik pada gambar Modern dan motif sampul jurnal dibuat dengan CSS. Berikut contoh pemakaiannya. Letakkan pembungkus `.mertasari-art` pada bagian yang membatasi luapan ornamen di tepi layar.

```html
<div class="modern mertasari-art">
  <div class="portrait">
    <img src="/assets/team.webp" width="1254" height="1254"
         alt="Ilustrasi percakapan sebelum kunjungan">
    <i aria-hidden="true"></i>
  </div>
</div>

<div class="mertasari-art">
  <div class="paper">
    <div class="journal-cover" aria-hidden="true"><i></i></div>
  </div>
</div>
```

## Berkas sumber

| PNG dalam `originals/` | Isi |
| --- | --- |
| `therapy.png` | Gambar pembuka Heritage |
| `team.png` | Gambar pembuka Modern |
| `landscape-product.png` | Tiga baris berisi pesisir, kopi, lalu bunga dan pesisir Sanur |
| `rooms.png` | Baris atas berisi ruang tunggu dan terapi. Baris bawah berisi ruang konsultasi dan pintu masuk. |
| `garden.png` | Baris atas berisi jalan setapak dan bunga. Baris bawah berisi teras dan mangkuk balur. |

Gambar dibuat dengan AI untuk pratinjau. Video memakai ilustrasi tersebut. Sebelum rilis, verifikasi visual kemasan Kopi Balur dan gunakan dokumentasi asli bila menampilkan tim atau fasilitas sebagai kondisi nyata.

## Tipografi dan lisensi

Gunakan Libre Baskerville 400 untuk judul utama dan Ranade 400 atau 500 untuk isi, menu, dan tombol. `typography.css` memuat dua WOFF2 lokal dengan gaya tegak. Sesuaikan ukuran dan jarak mengikuti panduan desain v4.

Paket ini merupakan cadangan pribadi proyek Mertasari. Simpan pemberitahuan lisensi di `assets/fonts/`. Jangan unggah ZIP atau berkas font Ranade ke repositori publik. Jika menyerahkan proyek ke pengembang eksternal, keluarkan berkas font Ranade dari salinan mereka dan arahkan mereka untuk mengunduhnya sendiri dari [Fontshare](https://www.fontshare.com/fonts/ranade). Ketentuan masing-masing font ada di `FFL-Ranade.txt` dan `OFL-LibreBaskerville.txt`.
