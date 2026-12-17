# Cara update proyek lewat Git & GitHub

Panduan ini untuk proyek **Rumah Sehat Mertasari** (Laravel 13 + Filament 5). Semua perintah dijalankan di terminal, di dalam folder proyek (`D:\WEB\GriyabalurV1`).

---

## 1. Persiapan satu kali

### 1.1 Buat repositori kosong di GitHub
1. Masuk ke GitHub, klik **New repository**.
2. Isi nama (mis. `rumah-sehat-mertasari`). Pilih **Private** karena berisi dokumen perencanaan dan aset.
3. **Jangan** centang "Add a README", ".gitignore", atau "license". Repositori harus kosong.
4. Salin alamatnya, bentuknya `https://github.com/USERNAME/NAMA-REPO.git`.

### 1.2 Hubungkan folder proyek (cukup sekali)
```bash
git init -b main
git add .
git status            # periksa daftar berkas (lihat bagian 4)
git commit -m "Versi awal: situs Heritage + CMS"
git remote add origin https://github.com/USERNAME/NAMA-REPO.git
git push -u origin main
```
Saat `git push` pertama, Git for Windows membuka jendela **login GitHub di browser**. Masuk dan setujui. Setelahnya Git mengingat login tersebut.

Kalau jendela login tidak muncul, buat **Personal Access Token** di GitHub (Settings, Developer settings, Personal access tokens). Beri izin `repo`. Pakai token itu sebagai kata sandi saat diminta.

---

## 2. Update rutin (setiap selesai mengubah kode)

Kalau ada perubahan **CSS, JS, atau tampilan (file `.blade.php`)**, bangun ulang aset dulu di komputer ini. Hasilnya (`public/build`) ikut di Git, jadi server tidak perlu Node.js:
```bash
npm run build
```

```bash
git status                       # lihat apa yang berubah
git add .                        # siapkan semua perubahan
git commit -m "Pesan singkat tentang perubahan"
git push                         # kirim ke GitHub
```

Tips pesan commit: tulis apa yang berubah, bukan "update". Contoh: `Tambah PDF pada entri jurnal`, `Perbaiki tata letak kartu harga di mobile`.

Untuk fitur yang besar, pakai cabang supaya `main` tetap stabil:
```bash
git switch -c fitur-modern-theme      # buat dan pindah ke cabang baru
# ... kerjakan, add, commit ...
git push -u origin fitur-modern-theme # kirim cabangnya
```
Lalu di GitHub buka **Pull request**, periksa, dan **Merge** ke `main`. Setelah itu:
```bash
git switch main
git pull
```

---

## 3. Mengambil update (di komputer lain atau di server)

Pertama kali:
```bash
git clone https://github.com/USERNAME/NAMA-REPO.git
cd NAMA-REPO
composer install
npm install
copy .env.example .env           # lalu isi .env (database, APP_URL, dll)
php artisan key:generate
php artisan migrate --seed       # seed mencetak admin pertama sekali saja
npm run build
```

Update berikutnya:
```bash
git pull
composer install --no-dev --optimize-autoloader   # di server produksi
php artisan migrate --force                        # jika ada migrasi baru
php artisan optimize:clear
```

Catatan untuk produksi:
- Isi `.env` dengan `APP_ENV=production` dan `APP_DEBUG=false`.
- Isi `APP_URL` dengan alamat situs yang sebenarnya.
- Gunakan `ADMIN_PASSWORD` yang kuat.
- Folder `public/build` (hasil `npm run build`) **ikut di Git**. Server tidak perlu Node.js. Jangan lupa menjalankan `npm run build` di komputer pengembangan sebelum commit kalau CSS/JS berubah.

---

## 4. Yang TIDAK boleh masuk Git

Sudah diatur di `.gitignore`. Pastikan `git status` tidak menampilkan:

| Berkas/folder | Alasan |
| --- | --- |
| `.env` | berisi kata sandi database dan kunci aplikasi |
| `vendor/`, `node_modules/` | dibuat ulang dengan `composer install` dan `npm install` |
| `public/uploads/` | foto, video, dan PDF yang diunggah lewat CMS (isi situs, bukan kode) |
| `storage/` (log, sesi, cache) | data sementara |

Isi konten situs (teks, harga, jurnal) tersimpan di **database**, bukan di Git. Untuk memindahkannya ke server, pakai cadangan database. Salin juga folder `public/uploads/` ke server.

Kalau tidak sengaja menambahkan berkas rahasia sebelum commit:
```bash
git restore --staged NAMA-BERKAS
```
Kalau sudah ter-push, **ganti kata sandi/kunci tersebut**. Menghapus berkas dari commit berikutnya tidak menghapus jejaknya di riwayat.

---

## 5. Perintah berguna

| Tujuan | Perintah |
| --- | --- |
| Lihat riwayat ringkas | `git log --oneline -20` |
| Lihat perubahan yang belum di-commit | `git diff` |
| Batalkan perubahan satu berkas (belum commit) | `git restore NAMA-BERKAS` |
| Batalkan commit terakhir, perubahan tetap ada | `git reset --soft HEAD~1` |
| Kembalikan satu commit yang sudah di-push | `git revert KODE-COMMIT` lalu `git push` |
| Lihat cabang | `git branch -a` |
| Beri tanda rilis | `git tag v1.0.0` lalu `git push --tags` |

Hindari `git push --force` dan `git reset --hard` kecuali benar-benar paham dampaknya, karena keduanya bisa menghapus pekerjaan.

---

## 6. Masalah umum

- **`rejected ... fetch first`**: ada perubahan di GitHub yang belum Anda miliki. Jalankan `git pull`, lalu `git push` lagi.
- **Konflik saat `git pull`**: buka berkas yang ditandai `<<<<<<<`, pilih isi yang benar, hapus tanda konflik. Lalu `git add .` dan `git commit`.
- **`Authentication failed`**: login ulang lewat browser, atau pakai Personal Access Token baru.
- **Berkas besar ditolak (di atas 100 MB)**: GitHub membatasi ukuran berkas. Jangan commit video besar atau cadangan database. Simpan di luar Git.
- **Perubahan CSS/JS tidak tampil di server**: lupa `npm run build` di komputer pengembangan sebelum commit, atau cache lama. Jalankan `php artisan optimize:clear`.
