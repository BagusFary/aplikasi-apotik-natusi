# Sistem Informasi & POS Apotek (Technical Test)

Project ini adalah submisi untuk Technical Test Programmer CV. Natusi. Aplikasi ini dibangun menggunakan framework **Laravel 12** dengan pendekatan **Hybrid**:
1.  **FilamentPHP (v4)** digunakan untuk Backend Management, Dashboard, dan POS (Point of Sales) demi efisiensi pengembangan dan UI/UX yang modern.
2.  **Native Laravel** digunakan untuk fitur spesifik seperti REST API dan Custom Print View (Struk).

## 🚀 Fitur Utama

Aplikasi ini mencakup 10 poin kebutuhan tes:

* **Manajemen Obat:** CRUD Obat dengan validasi unik (`kode_obat`) & Soft Deletes (Data aman meski dihapus).
* **Transaksi (POS):** Input penjualan dengan fitur *Repeater* (Banyak barang dalam 1 struk) & kalkulasi otomatis (Subtotal & Grand Total).
* **Laporan:**
    * Monitoring Sisa Stok dengan indikator warna (Merah = Kritis, Hijau = Aman).
    * Total Penjualan per item (Aggregation).
* **Cetak Struk:** Fitur cetak struk belanja otomatis via Print Window.
* **Manajemen Distributor:** CRUD Distributor.
* **Geolokasi (Maps):** Menampilkan lokasi sebaran distributor menggunakan **Leaflet JS** (Tanpa API Key).
* **REST API:** Endpoint untuk cek stok obat dari pihak ketiga.

## 🛠️ Teknologi yang Digunakan

* **Framework:** Laravel 12
* **Admin Panel:** FilamentPHP v4
* **Database:** MySQL
* **Maps:** Leaflet.js (OpenStreetMap)
* **Frontend:** Blade

## ⚙️ Cara Instalasi (Setup Project)

Ikuti langkah-langkah berikut untuk menjalankan project di lokal:

### 1. Clone Repository
```bash
git clone https://github.com/BagusFary/aplikasi-apotik-natusi
cd aplikasi-apotik-natusi
```

### 2. Install Dependencies
Install library PHP dan asset Frontend.
```bash
composer install
npm install && npm run build
```

### 3. Konfigurasi Environment
Duplikat file `.env.example` menjadi `.env`.
```bash
cp .env.example .env
```
Buka file `.env` dan sesuaikan koneksi database Anda:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aplikasi_apotik
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Setup Database & Migration
Buat database baru di phpMyAdmin/SQL Client sesuai nama di `.env`, lalu jalankan:
```bash
php artisan key:generate
php artisan migrate
php artisan db:seed
```

### 5. Buat Akun Admin
Akun login admin setelah db:seed:
```bash
login:
email=admin@gmail.com
password=12345678
```

### 6. Jalankan Server
Jalankan server Laravel:
```bash
php artisan serve
```
Akses aplikasi di browser: `http://127.0.0.1:8000/admin`

---

## 📖 Dokumentasi API

Berikut adalah endpoint REST API yang tersedia untuk integrasi sistem luar (Soal No. 8).

### 1. Cek Stok Obat (GET)
Mengambil daftar obat beserta stok terkini dan harga.
* **Endpoint:** `GET /api/obat/stok`
* **Contoh Response:**
    ```json
    {
        "status": "success",
        "data": [
            {
                "nama_obat": "Paracetamol",
                "stok": 95,
                "harga": 5000
            },
            {
                "nama_obat": "Obat B",
                "stok": 89,
                "harga": 9000
            }
        ]
    }
    ```

### 2. Cek Stok Obat by ID (GET)
Melakukan cek stok obat by id.
* **Endpoint:** `GET /api/obat/{id}/stok`
* **Contoh Response:**
    ```json
    {
        "status": "success",
        "data": [
            {
                "nama_obat": "Paracetamol",
                "stok": 95,
                "harga": 5000
            }
        ]
    }
    ```

---

## 🗺️ Fitur Maps & Distributor
Lokasi distributor dapat dikelola melalui menu **Distributors**. Peta sebaran lokasi distributor dapat dilihat langsung di **Dashboard Admin** melalui Widget yang terintegrasi dengan Leaflet JS.

---

**Dibuat oleh:** Bagus Fary Ananta