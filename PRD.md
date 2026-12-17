# Rumah Sehat Mertasari — PRD website dan CMS

**Paket pengembangan v5 · 17 Desember 2026 · Web EN/ID · Panel pengelola berbahasa Indonesia**

[Desain publik dan admin](design.md) · [Framework dan instalasi](framework.md) · [Urutan pengerjaan](#8-urutan-pengerjaan)

## 1. Hasil yang ingin dicapai

Pengunjung dapat mengetahui layanan Balur di Sanur, membaca tarif dan panduan kunjungan, melihat fasilitas, lalu menanyakan jadwal melalui WhatsApp. Pengelola dapat mengubah informasi sekali dan menerbitkannya ke tampilan Heritage dan Modern dalam bahasa Inggris dan Indonesia.

**Mulai dari satu layanan.** Tampilkan Terapi Balur di kedua tema, buat revisi tarif di CMS, periksa empat kombinasi tema dan bahasa, lalu terbitkan di lingkungan pengujian. Pekerjaan pertama ini menguji hubungan antarmuka, database, hak akses, dan penerbitan sebelum modul lain dibuat.

| Dokumen | Gunakan untuk |
| --- | --- |
| PRD ini | Lingkup, pengguna, aturan bisnis, skenario dan syarat penerimaan |
| [Design](design.md) | Urutan bagian, komponen, warna, font, aset, ukuran, kondisi kosong dan interaksi |
| [Framework](framework.md) | Setup Laravel, rute, struktur data, Filament, pengujian dan deployment |

Versi 5 adalah revisi dokumen pengembangan. Tampilan dan materi demonstrasi mengikuti pratinjau privat v4. CMS dan alur kerja di bawah adalah spesifikasi untuk dibangun. Tidak ada data pasien atau akun pengunjung yang diperlukan.

### Lingkup rilis pertama

| Termasuk | Di luar lingkup saat ini |
| --- | --- |
| Dua tema, EN/ID, layanan, FAQ, fasilitas, galeri, video, produk, jurnal, lokasi | Pemilihan slot real-time, konfirmasi jadwal otomatis, rekam medis, diagnosis |
| Draf WhatsApp, salin pesan, telepon, petunjuk arah | Pengiriman otomatis, pelacakan isi percakapan, keranjang dan pembayaran |
| Panel internal, pengelolaan konten dan media, peninjauan, penerbitan, pemulihan revisi | Penyunting HTML bebas, pembuat halaman seret-lepas, aplikasi seluler terpisah |

## 2. Halaman dan pengguna

| Akses | Tujuan dan batas |
| --- | --- |
| `/` | Heritage sebagai tampilan utama awal. Pengunjung dapat membaca tanpa masuk. |
| `/modern/` | Modern memakai sumber data yang sama. Pertahankan tautan langsung dan penanda bagian, termasuk `/modern/#gallery`. |
| `/admin` | Login dan panel Filament untuk akun aktif yang diberi hak. Tidak ada pendaftaran admin publik. |
| Pratinjau dari panel | Pengguna berizin dapat memeriksa revisi tertentu di kedua tema tanpa mengganti halaman publik. |

Gunakan **Rumah Sehat Mertasari** sebagai nama kerja. Nama resmi, afiliasi dengan Rumah Sehat Malang, alamat dan nomor tujuan perlu dikonfirmasi. Simpan detail tersebut di satu pengaturan situs. Bahasa awal pengunjung adalah EN. Pilihan ID bertahan saat tab dimuat ulang. Bahasa tidak mengubah tema atau ID bagian halaman.

### Alur kunjungan

1. Pengunjung memilih “Tanya jadwal terapi” dari pembuka, membaca dan menyunting draf. Situs membuka WhatsApp setelah pengguna menekan tombol. Pengguna sendiri yang mengirim pesan.
2. Pendamping dapat beralih ke ID, membandingkan biaya dan membuka panduan kunjungan. Pertanyaan konsultasi dan persiapan masing-masing membuka draf yang sesuai.
3. Pengunjung dapat membuka foto dari Fasilitas, berpindah ke foto lain, menutup penampil, lalu kembali ke posisi semula. Petunjuk arah membuka Maps. Nomor telepon membuka aplikasi telepon.

## 3. Kriteria penerimaan website

Gunakan data contoh hanya di lingkungan lokal atau pratinjau privat. Jumlah item dalam contoh berfungsi sebagai patokan pengujian visual. Halaman produksi mengikuti koleksi yang sudah terbit.

| ID | Fitur | Syarat lulus |
| --- | --- | --- |
| FR-01 | Rute dan navigasi | Kedua URL dapat dibuka langsung. Logo menuju `#home`. Tautan menuju bagian yang benar tanpa tertutup header. Memuat ulang `/modern/#gallery` membuka galeri pada tema Modern. |
| FR-02 | Menu responsif | Pada 920 px menu ringkas aktif. Pada 921 px menu desktop terlihat. Saat menu terbuka, gulir latar terkunci. Pilihan menu, Escape, silang, atau klik di luar menu akan menutupnya. |
| FR-03 | Pilihan bahasa | Sesi baru EN. Pilihan ID memperbarui judul halaman, atribut `lang`, seluruh isi UI, nama aksesibel, dan bahasa draf kontak berikutnya. Pilihan bertahan saat memuat ulang tab. Posisi bagian dan FAQ yang sedang terbuka tetap terjaga. |
| FR-04 | Pembuka dan profil | Tombol jadwal membuka topik `session`. Tautan FAQ membuka jawaban pengantar. Dialog cerita menyediakan jalur ke draf jadwal. Pintasan lokasi, jadwal dan telepon hadir pada Modern. |
| FR-05 | Tarif | Dua layanan contoh terlihat di pratinjau. Format rupiah mengikuti bahasa. Jika harga produksi belum tersedia, tampilkan “Tanyakan tarif”. Tombol layanan mengisi topik `session` atau `consult` dengan tepat. |
| FR-06 | Pertanyaan umum | Tiga pertanyaan per tema pada data contoh. Maksimum satu jawaban terbuka. Heritage membuka item pertama saat awal. Modern mulai tertutup. Navigasi keyboard dan atribut aksesibilitas mencerminkan keadaan aktual. |
| FR-07 | Fasilitas | Tiga foto contoh terhubung ke galeri yang sama melalui ID media. Pada ponsel, geser dan tombol indikator memilih foto yang sama. Menekan ruang konsultasi membuka posisi ketiga. |
| FR-08 | Galeri | Delapan foto contoh dapat dijangkau. Empat gambar kecil dan tombol semua foto membuka indeks yang sesuai. Nomor, keterangan, dan teks alternatif ikut berubah. Navigasi berputar dari foto 8 ke 1 dan sebaliknya. |
| FR-09 | Video | Poster tampil tanpa memutar video saat halaman dibuka. Tekan poster untuk membuka pemutar dengan kontrol. Setelah ditutup, video berhenti. Jika pemutaran otomatis setelah klik dibatasi, kontrol manual tersedia. |
| FR-10 | Kopi Balur | Banner menampilkan produk dan tombol pertanyaan. Dialog `product` menanyakan harga dan ketersediaan tanpa membuat transaksi. |
| FR-11 | Artikel jurnal | Dua contoh dapat dilihat secara privat. Detail menunjukkan format judul, penulis, sumber, ringkasan, dan naskah lengkap. Jangan menampilkan hasil riset rekaan maupun tombol unduh palsu. |
| FR-12 | Lokasi dan footer | “Hubungi kami” membuka `#visit`. Alamat dan petunjuk arah membuka Maps. Nomor memakai `tel:`. Footer memiliki tautan FAQ, video, lokasi, kembali ke atas, dan tahun berjalan. Sembunyikan tautan ke bagian yang dinonaktifkan. |
| FR-13 | Draf kontak | Kelima topik pada `design.md` tersedia. Batas 900 karakter. Draf kosong atau spasi menonaktifkan salin dan buka WhatsApp. Teks dengan tanda `&`, aksen dan baris baru diteruskan utuh. |
| FR-14 | Salin dan tutup | Pesan berhasil hanya muncul sesudah teks tersalin. Jika clipboard gagal, teks dapat dipilih manual. Dialog tutup melalui Escape, silang atau latar luar. Fokus kembali ke pemicu yang masih tersedia. |
| FR-15 | Akses dan gerak | Tautan lewati navigasi, indikator fokus, label tombol ikon, dan opsi mengurangi gerak bekerja. Tidak ada halaman yang bergulir mendatar di luar komponen yang memang dapat digeser. |

### Pesan dan kontak

| Topik | Pemicu | Informasi dalam draf |
| --- | --- | --- |
| `session` | Pembuka, cerita, jadwal atau kartu terapi | Waktu dan biaya sesi |
| `consult` | Kartu konsultasi | Ketersediaan dan tarif konsultasi |
| `preparation` | FAQ persiapan | Apa yang perlu dibawa |
| `product` | Banner Kopi Balur | Harga dan ketersediaan produk |
| `general` | Kontak utama dan menu ringkas | Pertanyaan umum tentang kunjungan |

Draf baru mengikuti bahasa aktif. Perubahan manual tidak boleh tertimpa oleh pembaruan antarmuka. Hapus isi draf saat dialog ditutup. Jangan menambahkan isi pesan ke database, log aplikasi, atau analitik. Situs tidak mengetahui apakah pesan dikirim atau jadwal disetujui. Jika tujuan belum diverifikasi, gunakan simulasi di pratinjau dan nonaktifkan tautan keluar yang terkait.

## 4. Kriteria penerimaan CMS

Akses di bawah berlaku pada server, termasuk permintaan yang dibuat langsung ke aksi panel. Satu akun dapat memiliki beberapa peran. Admin yang perlu meninjau diberi peran Peninjau juga.

| Tindakan | Editor | Peninjau | Admin |
| --- | --- | --- | --- |
| Melihat konten dan pratinjau yang diizinkan | Ya | Ya | Ya |
| Membuat draf, mengubah isi, mengunggah, mengajukan | Ya | Tidak | Ya |
| Mengembalikan dengan catatan atau menyetujui | Tidak | Ya | Hanya dengan peran Peninjau |
| Menerbitkan revisi yang disetujui, mengarsipkan, membuat draf pemulihan | Tidak | Tidak | Ya |
| Mengatur akses dan mode pemeliharaan | Tidak | Tidak | Ya |

| ID | Modul | Syarat lulus |
| --- | --- | --- |
| CMS-01 | Akses dan dasbor | Pengguna nonaktif ditolak. Dasbor menghitung draf, tinjauan dan revisi siap terbit sesuai hak akses. Klik angka membuka daftar terfilter. |
| CMS-02 | Identitas dan kontak | Perubahan nama, logo, favicon, alamat, nomor telepon, WhatsApp, dan tujuan Maps berlaku di semua lokasi yang memakainya. Nomor disimpan terpisah dari teks tampilan. |
| CMS-03 | Beranda dan profil | Editor mengisi EN dan ID, memilih gambar pembuka tiap tema, mengatur judul, deskripsi, teks tombol, serta bagian yang terlihat. Tata letak tiap tema tetap mengikuti desain. |
| CMS-04 | Layanan | Tambah, ubah, urutkan, arsipkan layanan. Simpan satu nominal rupiah per layanan, satuan EN/ID, status harga dan topik pesan. Nilai kosong berbeda dari nol. |
| CMS-05 | FAQ | Pertanyaan dan jawaban dapat diurutkan, diberi target tema dan aksi. Mengganti urutan tidak merusak tautan ke pertanyaan pengantar. |
| CMS-06 | Fasilitas dan galeri | Pilih media yang sama untuk fasilitas dan galeri. Urutan, nama, teks alternatif dan indikator mengikuti data. Penghapusan permanen diblokir jika masih dirujuk revisi yang dipertahankan. |
| CMS-07 | Video dan produk | Pilih MP4 dan poster, kelola deskripsi dan banner produk. Menonaktifkan video juga melepas tautan video. Produk membuka pertanyaan melalui WhatsApp. |
| CMS-08 | Jurnal | Judul asli, penulis, tahun, sumber, ringkasan dan batasan dapat diisi. Publikasikan hanya setelah sumber dan tautan atau PDF diverifikasi. |
| CMS-09 | Pratinjau dan persetujuan | Editor dapat membandingkan revisi dengan versi terbit dalam EN/ID dan kedua tema. Draf tidak muncul melalui halaman publik, metadata, cache, atau URL media tanpa izin. |
| CMS-10 | Penerbitan dan riwayat | Catat pelaku, revisi, waktu dan keputusan. Perubahan terbit muncul di kedua tema pada permintaan berikutnya. Pemulihan membuat draf baru dan menyisakan riwayat. |
| CMS-11 | Tampilan dan SEO | Simpan metadata per bahasa, gambar berbagi, dan pilihan tema utama untuk indeks. Tautan navigasi hanya muncul untuk bagian aktif. |
| CMS-12 | Pengguna dan pemeliharaan | Admin mengatur peran dan status akun. Cegah penonaktifan admin aktif terakhir. Mode pemeliharaan menampilkan halaman publik sementara dan tetap memungkinkan admin masuk serta membukanya kembali. |

## 5. Siklus konten

```mermaid
flowchart TD
    A["Draf"] -->|"Ajukan"| B["Ditinjau"]
    B -->|"Kembalikan disertai catatan"| A
    B -->|"Setujui"| C["Disetujui"]
    C -->|"Terbitkan"| D["Terbit"]
    C -->|"Ubah isi dan batalkan persetujuan"| A
    D -->|"Siapkan perubahan"| E["Draf baru"]
    D -->|"Diganti atau ditarik"| F["Arsip"]
    F -->|"Pulihkan salinan"| E
    E -->|"Ajukan"| B
```

- **Versi aktif.** Saat editor membuat perubahan, versi lama tetap tampil sampai penerbitan berhasil. Draf yang ditolak kembali ke editor dengan alasan.
- **Koreksi.** Setiap perubahan pada isi yang disetujui membatalkan persetujuan. Jika orang lain menyimpan terlebih dahulu, tawarkan muat ulang dan bandingkan. Jangan menimpa diam-diam.
- **Verifikasi.** Tolak penerbitan bila teks wajib salah satu bahasa kosong, sumber belum disetujui, atau data masih ditandai contoh. Harga yang belum ditetapkan boleh memakai opsi “Tanyakan tarif” tanpa angka.
- **Arsip.** Item yang ditarik menghilang dari tampilan dan tautan terkait. Cegah penarikan informasi yang menjadi satu-satunya jalur kontak tanpa pengganti terverifikasi.

## 6. Skenario uji lintas modul

| Uji | Langkah | Hasil yang harus terlihat |
| --- | --- | --- |
| U-01 · Satu tarif | Di database uji terisolasi, gunakan data simulasi yang memenuhi syarat penerbitan. Mulai dengan nilai 350000. Ajukan 375000. Periksa sebagai pengunjung sebelum dan sesudah penerbitan. | Sebelum terbit tetap 350000. Sesudahnya, Heritage dan Modern menampilkan `Rp375,000` untuk EN dan `Rp375.000` untuk ID. Nilai ini hanya untuk pengujian. |
| U-02 · Revisi | Kembalikan draf dengan catatan. Edit, setujui, lalu ubah lagi. | Status kembali Draf. Persetujuan lama tidak dapat dipakai menerbitkan perubahan. |
| U-03 · Hak akses | Editor mencoba menerbitkan lewat permintaan langsung. Pengunjung membuka URL pratinjau dan media draf. | Semua akses tersebut ditolak atau diarahkan ke login tanpa memperlihatkan isi. Tidak ada perubahan publik. |
| U-04 · Media | Uji 0, 1, 2, 8 dan 9 foto, ubah urutannya, lalu buka foto fasilitas. | Item benar, jumlah tepat, kontrol satu foto disederhanakan, keadaan kosong mengikuti desain. |
| U-05 · Kontak | Uji lima topik, spasi saja, 900 karakter, karakter ke-901, tanda `&` dan baris baru. Simulasikan kegagalan salin. | Draf valid dapat disalin, batas terjaga, isi tetap utuh, tidak ada pengiriman otomatis. Uji tanpa mengirim pesan sungguhan. |
| U-06 · Pemulihan | Pulihkan versi lama ke draf, setujui dan terbitkan. Simulasikan kegagalan saat menyimpan revisi berikutnya. | Versi hasil pemulihan tetap utuh. Riwayat, tema, dan bahasa tidak berbeda akibat kegagalan. |
| U-07 · Pemeliharaan | Aktifkan dari satu sesi admin lalu buka kedua tema sebagai tamu. Nonaktifkan dari panel. | Tamu melihat status pemeliharaan, admin tetap dapat masuk. Kedua rute kembali normal setelah dinonaktifkan. |

## 7. Syarat rilis publik

| Keputusan atau data | Kondisi sekarang | Tindakan sebelum rilis |
| --- | --- | --- |
| Identitas | Nama tampilan berbeda dari rancangan lama | Konfirmasi nama publik, logo, afiliasi, alamat, titik Maps, nomor, dan penanggung jawab. Jangan mengarang jam operasional. |
| Harga | Rp350.000 dan Rp100.000 masih contoh | Ganti dengan tarif yang disetujui atau tampilkan ajakan menanyakan biaya. |
| Dokumentasi | Tampilan memakai ilustrasi dan video contoh | Sediakan foto aktual dengan izin penggunaan, teks alternatif dan keterangan. Hilangkan pemutar bila belum ada video yang disetujui. |
| Artikel | Dua entri contoh | Ganti dengan publikasi terverifikasi atau sembunyikan bagian dan menu terkait. |
| Redaksi | Profil dan layanan tersedia dalam dua bahasa | Periksa konsistensi kedua bahasa bersama pengelola. Hindari janji hasil kesehatan dan informasi hasil uji tanpa sumber. |
| Privasi | Draf kontak dibuka di browser | Jelaskan perpindahan ke WhatsApp dan Maps. Sediakan pemberitahuan privasi yang disetujui. Hindari meminta riwayat kesehatan lewat situs. |
| Visibilitas | Situs privat, metadata `noindex,nofollow` | Setelah izin rilis, pilih tema publik utama, rapikan metadata dan penanganan duplikasi tema. Ubah akses dan aturan indeks hanya untuk halaman yang siap. |

Heritage menjadi pilihan awal untuk indeks. Pertahankan rute alternatif dan gunakan `noindex` untuk tema duplikat. Pilihan tema utama di CMS mengatur pengindeksan tanpa menukar URL. URL bahasa tersendiri, misalnya `/en/` dan `/id/`, dapat dievaluasi kemudian jika kedua bahasa perlu terindeks mandiri.

## 8. Urutan pengerjaan

| Tahap | Pekerjaan | Bukti selesai |
| --- | --- | --- |
| 1. Fondasi | Ikuti [setup lokal](framework.md#2-setup-lokal). Siapkan dua tema, database, akun panel dan peran. | Pembuka sesuai desain pada 390 dan 1440 px. Tamu dan admin mendapat akses yang benar. |
| 2. Satu layanan | Sambungkan kartu tarif ke CMS, dua bahasa, pratinjau dan penerbitan. | U-01, U-02 dan U-03 lulus. |
| 3. Website lengkap | Tambahkan semua komponen publik, menu, dialog, kontak dan media. | FR-01 sampai FR-15 serta U-04 dan U-05 lulus. |
| 4. Panel lengkap | Selesaikan modul, riwayat, pemulihan, pengaturan dan mode pemeliharaan. | CMS-01 sampai CMS-12, U-06 dan U-07 lulus. |
| 5. Rilis | Verifikasi isi bersama pemilik, uji staging, cadangkan data dan lakukan simulasi pemulihan. | Semua butir bagian 7 dan [pemeriksaan rilis](framework.md#8-deployment-dan-pemulihan) terpenuhi. |

Simpan hasil uji per ID beserta tema, bahasa, lebar layar atau peran, hasil aktual, dan bukti bila gagal. Tampilan yang lolos pengujian dengan data contoh tetap menunggu verifikasi materi sebelum dibuka untuk umum.
