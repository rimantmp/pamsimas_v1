# Tutorial Penggunaan Sistem PAMSIMAS Billing

Dokumen ini berisi panduan singkat untuk menjalankan proyek PAMSIMAS Billing System di komputer lokal, serta penjelasan mengenai akun default yang dapat digunakan.

## 🚀 Cara Menjalankan Sistem (Local Development)

Pastikan komputer Anda sudah terinstal:
- **PHP 8.2+**
- **Composer**
- **Node.js & NPM**
- **MySQL / MariaDB**

### Langkah-langkah:

1. **Buka Terminal / Command Prompt**
   Arahkan ke folder proyek:
   ```bash
   cd d:\RMN\pamsimas-billing
   ```

2. **Jalankan Laravel Development Server**
   Ketik perintah berikut untuk menghidupkan backend server:
   ```bash
   php artisan serve
   ```
   > Biarkan terminal ini tetap terbuka. Server biasanya akan berjalan di `http://127.0.0.1:8000`.

3. **(Opsional) Kompilasi Asset Frontend Vite**
   Jika tampilan halaman publik tidak memuat CSS dengan benar, Anda mungkin perlu menjalankan Vite server. Buka tab Terminal baru, arahkan ke folder yang sama, lalu ketik:
   ```bash
   npm run dev
   ```

## 🌐 Akses Aplikasi

Aplikasi memiliki dua antarmuka utama:

### 1. Portal Pelanggan Publik
- **URL:** `http://127.0.0.1:8000/`
- **Fungsi:** Halaman ini digunakan oleh para pelanggan/warga PAMSIMAS untuk mengecek tagihan dan membuat pengaduan.
- **Cara Cek:** Warga harus menginputkan **Nomor Meter** yang valid.

### 2. Admin Panel (Dashboard & Kasir)
- **URL:** `http://127.0.0.1:8000/admin`
- **Fungsi:** Panel manajemen utama menggunakan Filament PHP. Diperuntukkan bagi admin, kasir, dan petugas lapangan.

---

## 🔑 Akun Default (Login Admin)

Sistem sudah dilengkapi dengan data awal (*seed data*). Untuk masuk ke Admin Panel (`/admin`), gunakan kredensial berikut:

- **Email:** `admin@pamsimas.com`
- **Password:** `password`

### Apa yang harus diatur setelah login?
Sebagai Super Admin (Akun di atas), Anda bisa langsung membuat akun tambahan untuk Kasir atau Petugas melalui menu **Users** dan **Roles** yang sudah ter-generate otomatis berkat Filament Shield.

---

## 💡 Alur Kerja Sistem (Workflow)

Untuk mencoba *end-to-end* proses tagihan:

1. **Buat Data Pelanggan Baru:**
   - Login ke Admin, buka menu **Master Data > Pelanggan**.
   - Tambah pelanggan baru dan ingat **Nomor Meter** yang Anda buat.
2. **Catat Meteran Air:**
   - Masuk ke menu **Pencatatan Meter** dan tambahkan pencatatan untuk pelanggan tersebut (Misal: Bulan Januari 2026, Meter Awal 0, Meter Akhir 15).
   - *Sistem otomatis membuat Tagihan (Invoice) di latar belakang!*
3. **Proses Kasir (Pembayaran):**
   - Masuk ke menu **Transaksi > Tagihan**.
   - Anda akan melihat tagihan baru berstatus `Unpaid`.
   - Klik aksi/tombol **Bayar**. Masukkan nominal uang yang diterima. Status tagihan akan berubah menjadi `Paid`.
   - Setelah lunas, tombol **Cetak Struk** akan muncul. Klik untuk mendownload PDF struk pembayaran.
4. **Cek Fitur Warga:**
   - Buka `http://127.0.0.1:8000/`
   - Masukkan Nomor Meter yang tadi dibuat, lalu lihat tagihan atau kirimkan form Pengaduan percobaan.
   - Kembali ke panel Admin, buka menu **Layanan Pelanggan > Pengaduan** untuk melihat laporan masuk dari warga.
