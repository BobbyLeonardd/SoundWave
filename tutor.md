# Cara Jalanin Project SoundWave (Laravel 10)

> Project Web Jualan Alat Musik — Pake Laravel 10, MySQL, Bootstrap 5, Vite, sama API RajaOngkir buat ngecek ongkir.

---

## Yang Mesti Disiapin (Prasyarat)

| Tool | Keterangan |
|------|------------|
| **PHP** (Min. 8.1) | Udah bawaan Laragon/XAMPP |
| **MySQL / MariaDB** | Udah bawaan Laragon/XAMPP |
| **Composer** | Kalo pake Laragon udah ada, XAMPP mesti install sendiri |
| **Node.js & NPM** | Download aja di [nodejs.org](https://nodejs.org) |
| **Laragon** / **XAMPP** | Disaranin pake Laragon sih biar gampang |

---

## 1. Nyalain Server Lokal
- Buka **Laragon**, terus klik **Start All**.
- Kalo lu pake **XAMPP**, buka Control Panel-nya terus start **Apache** sama **MySQL**.

## 2. Bikin Database
1. Buka phpMyAdmin di `http://localhost/phpmyadmin`
2. Bikin database baru, kasih nama aja: **`soundwave`**

## 3. Masukin Data ke Database (Import)
Pilih salah satu cara aja yang menurut lu gampang:

### Cara A — Import langsung file SQL (Paling Gampang)
1. Di phpMyAdmin, buka database `soundwave` yang barusan dibikin.
2. Ke tab **Import**, terus pilih file **`soundwave.sql`** (filenya ada di folder utama project ini).
3. Klik **Go / Import**. Beres deh, datanya udah lengkap.

### Cara B — Lewat Terminal (Migration & Seeder)
Kalo lu pilih cara ini, lakuin nanti aja pas **setelah step 8**. Tinggal ketik ini di terminal:
```bash
php artisan migrate --seed
```

## 4. Setting File `.env`
Project Laravel kan butuh file `.env`. Kalo belum ada, copy aja dari `.env.example`. Buka terminal di folder project, terus ketik:
```bash
copy .env.example .env
```

Terus buka file `.env` nya, ganti bagian ini:
```env
APP_NAME=SoundWave
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=soundwave
DB_USERNAME=root
DB_PASSWORD=
```
*Notes: Kalo MySQL lu pake password (biasanya XAMPP kadang minta password), isi di bagian `DB_PASSWORD`. Kalo nggak ada, biarin kosong aja.*

## 5. Install Paket PHP (Composer)
Jalanin perintah ini buat download semua library PHP yang dibutuhin:
```bash
composer install
```
*(Walaupun folder `vendor` kelihatannya udah ada, mending tetap dijalanin aja biar aman).*

## 6. Generate Key
Biar aplikasinya jalan, kita butuh generate APP_KEY:
```bash
php artisan key:generate
```

## 7. Install Frontend (Node.js) & Build
Biar tampilannya (CSS/JS Bootstrap) nggak berantakan, kita mesti build dulu pake Vite:
```bash
npm install
npm run build
```

## 8. Link Gambar (Storage Link)
Ketik ini biar gambar produk yang diupload nanti bisa nampil di web:
```bash
php artisan storage:link
```

## 9. Setting Ongkos Kirim (RajaOngkir)
Web ini pake API Komerce (RajaOngkir) buat hitung ongkir otomatis.
1. Lu mesti bikin akun dulu di [collaborator.komerce.id](https://collaborator.komerce.id).
2. Kalo udah, masuk menu **Developer → Settings → API Key**.
3. Copy **API Key** yang bagian **Shipping Cost**.
4. Terus tambahin ini di dalem file `.env` lu:
```env
RAJAONGKIR_API_KEY=masukin_api_key_lu_di_sini
RAJAONGKIR_BASE_URL=https://rajaongkir.komerce.id/api/v1
RAJAONGKIR_ORIGIN_CITY_ID=72309
RAJAONGKIR_DEFAULT_WEIGHT=1000
```
*(72309 itu ID untuk Kota Tegal, kalo mau ganti kota asal bisa dicari ID-nya).*

## 10. Jalanin Webnya!
Sekarang tinggal nyalain server Laravel-nya:
```bash
php artisan serve
```
Tinggal buka deh di browser: **[http://localhost:8000](http://localhost:8000)**

---

## Info Login Akun Bawaan
Kalo lu tadi jalanin seeder atau import SQL, udah ada beberapa akun yang siap dipake:

| Role | Email | Password |
|------|-------|----------|
| Super Admin | superadmin@soundwave.com | password |
| Admin | admin@soundwave.com | password |
| Customer | customer@gmail.com | password |

---

## Kalo Ada Error (Troubleshooting)
- **Folder vendor kosong?** Ketik `composer install`.
- **Tampilan web ancur / CSS ga load?** Pastiin lu udah ketik `npm install` lanjut `npm run build`.
- **Ada error APP_KEY?** Ketik `php artisan key:generate`.
- **Gambar rusak?** Lupa ketik `php artisan storage:link` tuh.
- **Error Database?** Cek lagi XAMPP/Laragon udah nyala belum, sama pastiin nama database di `.env` bener.
- **Port 8000 bentrok?** Tambahin port pas running, misalnya: `php artisan serve --port=8080`.
