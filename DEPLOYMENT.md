# 🚀 Panduan Setup CI/CD Deployment ke VPS Production

Dokumen ini berisi panduan lengkap langkah demi langkah untuk mengonfigurasi VPS dan GitHub Repository agar deployment otomatis berjalan lancar saat Anda melakukan `git push` ke branch `main`.

---

## 1. Konfigurasi GitHub Repository Secrets

Masuk ke repository GitHub Anda, lalu buka menu:
`Settings` -> `Secrets and variables` -> `Actions` -> Klik tombol **New repository secret**.

Tambahkan rahasia-rahasia berikut:

| Nama Secret | Deskripsi / Contoh Nilai |
| :--- | :--- |
| `VPS_HOST` | IP Public atau domain VPS Anda (contoh: `103.186.12.34` atau `vps.domainanda.com`) |
| `VPS_USERNAME` | Username user SSH di VPS (contoh: `root` atau `ubuntu` / `deployer`) |
| `VPS_SSH_KEY` | Private Key SSH dari komputer/server Anda (Isi lengkap file `id_rsa` / `id_ed25519` termasuk baris `BEGIN ...` dan `END ...`) |
| `VPS_PORT` | Port SSH VPS Anda (default: `22`) |
| `DEPLOY_PATH` | Path absolut folder project di VPS (contoh: `/var/www/web-keuangan`) |

---

## 2. Setup Awal di Server VPS

### A. Pastikan Software Pendukung Terinstall
Pastikan VPS Anda sudah terpasang:
- **Git** (`git --version`)
- **PHP 8.3+** beserta ekstensi (`php -v`, `php -m`)
- **Composer** (`composer --version`)
- **Node.js & NPM** (`node -v`, `npm -v`)
- **Web Server** (Nginx / Apache)
- **Database** (MySQL / MariaDB)

### B. Setup SSH Key untuk GitHub Actions
Jika Anda ingin membuat SSH key khusus untuk deployment:
```bash
# Di VPS Anda (atau di lokal):
ssh-keygen -t ed25519 -C "github-actions-deploy" -f ~/.ssh/github_actions_deploy

# Tambahkan Public Key ke file authorized_keys di VPS:
cat ~/.ssh/github_actions_deploy.pub >> ~/.ssh/authorized_keys
chmod 600 ~/.ssh/authorized_keys

# Salin isi Private Key untuk dimasukkan ke GitHub Secret (VPS_SSH_KEY):
cat ~/.ssh/github_actions_deploy
```

### C. Clone Project Pertama Kali di VPS
Lakukan clone awal repository ke direktori target di VPS:
```bash
# Buat direktori jika belum ada
sudo mkdir -p /var/www/web-keuangan
sudo chown -R $USER:$USER /var/www/web-keuangan

# Clone repository
git clone https://github.com/furqonaugust17/web-keuangan-filament.git /var/www/web-keuangan
cd /var/www/web-keuangan

# Siapkan file .env production
cp .env.example .env
nano .env
```

> [!IMPORTANT]
> Pastikan di file `.env` di VPS telah diatur:
> - `APP_ENV=production`
> - `APP_DEBUG=false`
> - `APP_URL=https://domainanda.com`
> - Konfigurasi database `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` sesuai di VPS.

Jalankan inisialisasi awal di VPS:
```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
npm install && npm run build
php artisan storage:link

# Atur permission folder storage dan cache
sudo chown -R www-data:www-data /var/www/web-keuangan/storage /var/www/web-keuangan/bootstrap/cache
sudo chmod -R 775 /var/www/web-keuangan/storage /var/www/web-keuangan/bootstrap/cache
```

---

## 3. Contoh Konfigurasi Nginx (Opsional)

Jika Anda menggunakan Nginx, buat file konfigurasi di `/etc/nginx/sites-available/web-keuangan`:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name domainanda.com;
    root /var/www/web-keuangan/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan konfigurasi Nginx:
```bash
sudo ln -s /etc/nginx/sites-available/web-keuangan /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 4. Cara Menjalankan Deployment

Setelah langkah 1 dan 2 selesai:
1. Setiap kali Anda melakukan `git push` ke branch `main`, GitHub Actions akan otomatis:
   - Menjalankan test unit/feature.
   - Menghubungkan ke VPS via SSH.
   - Mengaktifkan maintenance mode sementara.
   - Mengambil commit terbaru, mengupdate dependencies composer & npm build.
   - Menjalankan migrasi database dan caching konfigurasi/route/view Laravel & Filament.
   - Menonaktifkan maintenance mode kembali.
2. Anda juga bisa memicu deployment secara manual melalui tab **Actions** di GitHub repository -> pilih **Deploy to Production VPS** -> klik **Run workflow**.
