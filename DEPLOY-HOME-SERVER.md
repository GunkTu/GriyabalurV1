# Deploy ke home server

Urutan ini mengasumsikan **Ubuntu 24.04 / Debian 12** dengan **Nginx + PHP-FPM + MySQL** (MariaDB juga bisa, cukup ganti satu baris di `.env`), dan situs dibuka ke internet lewat **Cloudflare Tunnel** (tanpa membuka port di router, HTTPS otomatis). Jika server Anda berbeda (Windows, Docker, Apache), bagian yang berubah hanya langkah 2 dan 5.

Ganti `contoh.com` dengan domain Anda dan `/var/www/mertasari` dengan folder pilihan Anda.

> Prasyarat: kode sudah ada di GitHub (lihat `GIT-UPDATE.md`).

---

## Ringkasan urutan

1. Siapkan server (paket, firewall)
2. Pasang PHP, Nginx, MySQL
3. Buat database
4. Ambil kode dari GitHub
5. Konfigurasi Nginx dan batas unggahan
6. Isi `.env`, instal, migrasi
7. Izin folder
8. Buka ke internet (Cloudflare Tunnel)
9. Pindahkan konten dari komputer pengembangan (opsional)
10. Uji, lalu jadwalkan cadangan
11. Cara update berikutnya

---

## 1. Siapkan server

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y git unzip curl ufw
sudo ufw allow OpenSSH
sudo ufw enable            # Cloudflare Tunnel tidak butuh port 80/443 terbuka
```
Gunakan login SSH dengan kunci, bukan kata sandi, jika server bisa dijangkau dari luar rumah.

## 2. Pasang PHP, Nginx, MySQL

Laravel 13 butuh **PHP 8.3 atau lebih baru**. Ubuntu 24.04 membawa PHP 8.3.

```bash
sudo apt install -y nginx mysql-server \
  php-fpm php-cli php-mysql php-mbstring php-xml php-curl php-zip php-intl php-gd php-bcmath
```
Situs memakai ekstensi `gd` (dengan WebP), `exif`, `fileinfo`, `intl`, dan `mbstring`. Periksa:
```bash
php -m | grep -E "gd|exif|fileinfo|intl|mbstring|pdo_mysql"
php -r 'var_dump(gd_info()["WebP Support"]);'     # harus true
```
Composer:
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```
**Node.js tidak perlu dipasang di server.** CSS dan JS (`public/build`) dibangun di komputer pengembangan dengan `npm run build` dan ikut di Git. Node bawaan Ubuntu terlalu lama untuk Vite 8 (butuh Node 20.19+), jadi membangun di server hanya menimbulkan error `Vite manifest not found`.

## 3. Buat database

```bash
sudo mysql_secure_installation
sudo mysql
```
```sql
CREATE DATABASE mertasari CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'mertasari'@'localhost' IDENTIFIED BY 'KATA-SANDI-KUAT';
GRANT ALL PRIVILEGES ON mertasari.* TO 'mertasari'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```
Jangan pakai `root` tanpa kata sandi seperti di komputer pengembangan. Perintah SQL di atas sama untuk MySQL maupun MariaDB. Jika `mysql_secure_installation` pada MySQL 8 menanyakan kebijakan kata sandi, pilih level yang Anda mau, lalu pakai kata sandi yang memenuhinya.

## 4. Ambil kode dari GitHub

Repositori private butuh izin baca. Cara termudah adalah **deploy key**:
```bash
ssh-keygen -t ed25519 -f ~/.ssh/mertasari_deploy -N ""
cat ~/.ssh/mertasari_deploy.pub
```
Di GitHub: repo, **Settings**, **Deploy keys**, **Add deploy key**, tempel kunci publik (read-only). Lalu:
```bash
printf 'Host github.com\n  IdentityFile ~/.ssh/mertasari_deploy\n' >> ~/.ssh/config
sudo mkdir -p /var/www/mertasari && sudo chown $USER:$USER /var/www/mertasari
git clone git@github.com:USERNAME/NAMA-REPO.git /var/www/mertasari
cd /var/www/mertasari
```

## 5. Konfigurasi Nginx dan batas unggahan

`/etc/nginx/sites-available/mertasari`:
```nginx
server {
    listen 80;
    server_name contoh.com www.contoh.com;
    root /var/www/mertasari/public;
    index index.php;

    client_max_body_size 70M;                 # video MP4 sampai 60 MB

    location / { try_files $uri $uri/ /index.php?$query_string; }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;   # sesuaikan versi PHP
        fastcgi_param HTTPS on;                       # karena HTTPS diurus Cloudflare
    }

    location ~ /\.(?!well-known) { deny all; }
}
```
```bash
sudo ln -s /etc/nginx/sites-available/mertasari /etc/nginx/sites-enabled/
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
```
Batas unggahan PHP, edit `/etc/php/8.3/fpm/php.ini`:
```ini
upload_max_filesize = 64M
post_max_size = 70M
memory_limit = 512M
```
```bash
sudo systemctl restart php8.3-fpm
```

## 6. Isi `.env`, instal, migrasi

```bash
cd /var/www/mertasari
cp .env.example .env
nano .env
```
Nilai yang **wajib** diubah:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://contoh.com
DB_CONNECTION=mysql                 # pakai `mariadb` jika servernya MariaDB
DB_DATABASE=mertasari
DB_USERNAME=mertasari
DB_PASSWORD=KATA-SANDI-KUAT
ADMIN_EMAIL=email-anda@contoh.com
ADMIN_PASSWORD=KATA-SANDI-ADMIN-KUAT
```
Lalu:
```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force --seed        # membuat tabel, konten awal, dan akun admin
php artisan optimize
```
Setelah berhasil, hapus `ADMIN_PASSWORD` dari `.env` (admin sudah dibuat).

## 7. Izin folder

```bash
sudo chown -R $USER:www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache
mkdir -p public/uploads
sudo chown -R $USER:www-data public/uploads && sudo chmod -R ug+rwX public/uploads
```
Folder `public/uploads` menyimpan foto, video, dan PDF dari CMS. Php-fpm harus bisa menulis ke sana.

## 8. Buka ke internet dengan Cloudflare Tunnel

Syarat: domain Anda memakai DNS Cloudflare (gratis).
```bash
curl -L https://github.com/cloudflare/cloudflared/releases/latest/download/cloudflared-linux-amd64.deb -o cloudflared.deb
sudo dpkg -i cloudflared.deb
cloudflared tunnel login
cloudflared tunnel create mertasari
cloudflared tunnel route dns mertasari contoh.com
```
`/etc/cloudflared/config.yml`:
```yaml
tunnel: mertasari
credentials-file: /home/USER/.cloudflared/ID-TUNNEL.json
ingress:
  - hostname: contoh.com
    service: http://localhost:80
  - service: http_status:404
```
```bash
sudo cloudflared service install
sudo systemctl enable --now cloudflared
```
Alternatif tanpa Cloudflare: buka port 80/443 di router, arahkan ke server, pasang HTTPS dengan `sudo apt install certbot python3-certbot-nginx && sudo certbot --nginx -d contoh.com`. Untuk itu hapus baris `fastcgi_param HTTPS on;` jika Certbot sudah mengatur HTTPS di Nginx, dan perlu IP publik atau DDNS.

## 9. Pindahkan konten dari komputer pengembangan (opsional)

Lewati jika Anda mau mulai dari konten contoh. Jika ingin membawa teks, harga, dan jurnal yang sudah diedit:

Di komputer pengembangan:
```bash
mysqldump -u root mertasari > mertasari.sql
```
Dump dari MariaDB (XAMPP) biasanya bisa diimpor ke MySQL 8 tanpa perubahan. Jika muncul error collation saat impor, kirim pesannya ke saya.
Salin `mertasari.sql` dan folder `public/uploads/` ke server (`scp`, WinSCP, atau flashdisk). Di server:
```bash
mysql -u mertasari -p mertasari < mertasari.sql
cp -r uploads/* /var/www/mertasari/public/uploads/
sudo chown -R $USER:www-data public/uploads
```
Impor ke database yang masih kosong (sebelum langkah `migrate --seed`), atau jalankan `migrate` tanpa `--seed` setelahnya, supaya konten tidak dobel. Akun admin ikut terbawa dari database lama, jadi ganti kata sandinya lewat **Admin, Pengguna**.

## 10. Uji, lalu jadwalkan cadangan

Checklist:
- [ ] `https://contoh.com` tampil, EN/ID berfungsi, hero memenuhi layar
- [ ] `https://contoh.com/admin` bisa masuk sebagai admin
- [ ] **Pengguna**: ganti kata sandi admin dan buat akun editor
- [ ] **Pengaturan situs**: isi telepon, WhatsApp, alamat, Maps, lalu aktifkan **Kontak sudah diverifikasi**
- [ ] **Pengaturan situs**: aktifkan **Izinkan mesin pencari** hanya setelah situs siap
- [ ] Buka `/edit`, ubah satu teks, tekan **Terbitkan**, dan pastikan tampil di situs
- [ ] Unggah satu foto dan satu PDF jurnal, pastikan keduanya tampil
- [ ] Coba **Mode pemeliharaan**: tamu melihat halaman pemeliharaan, admin tetap bisa masuk
- [ ] Pastikan `https://contoh.com/.env` mengembalikan 404 atau 403

Cadangan harian, `crontab -e`:
```cron
30 2 * * * mysqldump -u mertasari -pKATA-SANDI-KUAT mertasari | gzip > /home/USER/backup/db-$(date +\%F).sql.gz
40 2 * * * rsync -a /var/www/mertasari/public/uploads/ /home/USER/backup/uploads/
0  3 * * * find /home/USER/backup -name 'db-*.sql.gz' -mtime +14 -delete
```
Simpan juga salinannya di luar server (disk eksternal atau cloud), karena konten situs hanya ada di database dan `public/uploads/`.

---

## 11. Cara update berikutnya

Dari komputer pengembangan: `git add .`, `git commit`, `git push` (lihat `GIT-UPDATE.md`). Di server:
```bash
cd /var/www/mertasari
chmod +x deploy.sh      # cukup sekali; Git di Windows tidak menyimpan izin eksekusi
./deploy.sh
```
Isi `deploy.sh` (sudah ada di repositori):
```bash
git pull --ff-only
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
sudo systemctl reload php8.3-fpm
```
Skrip ini tidak menyentuh database, `.env`, dan `public/uploads/`, jadi konten situs aman.

Jika update bermasalah, kembali ke versi sebelumnya:
```bash
git log --oneline -5
git checkout KODE-COMMIT-LAMA
./deploy.sh
```
(Kembali ke `main` setelah diperbaiki: `git checkout main`.)

---

## Masalah umum

| Gejala | Penyebab dan solusi |
| --- | --- |
| Halaman putih atau 500 | Lihat `storage/logs/laravel.log`. Biasanya izin `storage/` atau `.env` salah. |
| 502 Bad Gateway | PHP-FPM mati atau nama socket salah: `systemctl status php8.3-fpm`. |
| Error 500 `Vite manifest not found` | Folder `public/build` tidak ada di server. Jalankan `npm run build` di komputer pengembangan, commit `public/build`, lalu `git pull` di server. |
| CSS/JS lama masih tampil | Jalankan `php artisan optimize:clear`, lalu muat ulang dengan Ctrl+F5. |
| Link atau form mengarah ke `http://`, login admin tidak bisa (mixed content) | `APP_URL` belum `https://...`. Kode sudah mempercayai header proxy Cloudflare (`trustProxies` di `bootstrap/app.php`), jadi pastikan berkas itu versi terbaru di server. |
| Lupa kata sandi admin | Isi `ADMIN_PASSWORD` kosong saat seed berarti kata sandi acak dicetak sekali saja. Atur ulang: `php artisan tinker --execute='$u=App\Models\User::first(); $u->password=Hash::make("KATA-SANDI-BARU"); $u->save();'` |
| Unggah video gagal (413) | `client_max_body_size` di Nginx kurang dari 70M. |
| Unggah foto gagal | `upload_max_filesize` atau `post_max_size` di `php.ini` terlalu kecil, atau izin `public/uploads`. |
| Foto tidak jadi WebP | Ekstensi `gd` tanpa dukungan WebP: pasang `php-gd` dari repositori resmi distro. |
| Tidak bisa login admin | `php artisan tinker`, lalu atur ulang kata sandi: `User::where('email','...')->first()->update(['password'=>'baru-123456'])`. |
