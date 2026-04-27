# Panduan Centang Hak Akses (Role) PAMSIMAS

Berikut adalah panduan pasti mana saja kotak (*checkbox*) yang harus Anda centang saat membuat Peran (*Role*) baru di panel admin.

> **PENTING: Tentang Role Pelanggan**
> Di sistem PAMSIMAS kita, **Pelanggan (warga) tidak memerlukan akun login maupun Role di Panel Admin**. Pelanggan cukup menggunakan nomor meter mereka di halaman depan website (Portal Publik) untuk mengecek tagihan dan membuat pengaduan. Panel admin murni hanya untuk pegawai (Admin, Kasir, Petugas).

Oleh karena itu, di bawah ini adalah panduan centang untuk **Role Petugas Lapangan** dan **Role Kasir**.

---

## 1. Role "Petugas Lapangan"
*Tugas: Berkeliling membaca meteran rumah warga dan mengecek data alamat pelanggan.*

Beri nama Peran: `Petugas Lapangan`

Pada daftar izin di bawahnya, buka menu-menu berikut dan **centang HANYA kotak yang disebutkan**:

### 📦 Pelanggan (App\Models\Customer)
- [x] **Lihat** *(Agar bisa melihat detail alamat warga)*
- [x] **Lihat Apa Saja** *(Agar tabel daftar pelanggan muncul)*

### 📦 Catat Meter (App\Models\MeterReading)
- [x] **Lihat**
- [x] **Lihat Apa Saja**
- [x] **Buat** *(Wajib: Agar petugas bisa menginput meteran baru)*

### 📦 Widget (Tab di atas kotak)
- [x] **DashboardStats** *(Agar mereka bisa melihat statistik dasar jika Anda mau, opsional)*

> **Catatan:** Jangan centang apapun pada bagian *Pengaduan*, *Golongan Tarif*, *Tagihan*, *Peran*, dan *Pengguna*.

---

## 2. Role "Kasir"
*Tugas: Menerima uang dari pelanggan, memproses pembayaran tagihan, dan merespon pengaduan.*

Beri nama Peran: `Kasir`

Pada daftar izin di bawahnya, buka menu-menu berikut dan **centang HANYA kotak yang disebutkan**:

### 📦 Pengaduan (App\Models\Complaint)
- [x] **Lihat**
- [x] **Lihat Apa Saja**
- [x] **Perbarui** *(Agar kasir bisa memberi balasan/tanggapan dan mengubah status)*

### 📦 Pelanggan (App\Models\Customer)
- [x] **Lihat**
- [x] **Lihat Apa Saja**

### 📦 Tagihan (App\Models\Invoice)
- [x] **Lihat**
- [x] **Lihat Apa Saja**
- [x] **Perbarui** *(Wajib: Agar sistem bisa memproses pembayaran dan merubah status menjadi Lunas)*

### 📦 Widget (Tab di atas kotak)
- [x] **DashboardStats**

> **Catatan:** Kasir tidak perlu akses *Buat/Hapus* pada tabel Tagihan karena tagihan dibuat otomatis oleh sistem dan tidak boleh dihapus sembarangan untuk keperluan audit. Kasir juga sama sekali tidak butuh akses ke *Golongan Tarif*, *Peran*, maupun *Pengguna*.

---

## 3. Siapa yang Memiliki Akses ke "Golongan Tarif", "Peran", dan "Pengguna"?

Menu-menu yang sifatnya sangat sensitif (berkaitan dengan uang/harga, keamanan, dan pengaturan sistem) seperti:
- **Golongan Tarif** *(mengubah harga per kubik air)*
- **Peran / Role** *(mengubah dan memberikan hak akses)*
- **Pengguna / User** *(membuat akun login baru dan mengganti password)*
- Serta akses **Hapus / Paksa Hapus** di semua tabel

Hanya boleh diakses oleh **SUPER ADMIN** (Pemilik / Ketua PAMSIMAS).

Kabar baiknya, Anda tidak perlu membuat Peran baru atau mencentang apapun untuk Super Admin! Akun utama Anda (`admin@pamsimas.com`) otomatis adalah Super Admin, sehingga sistem akan mengabaikan batasan centang ini dan selalu memunculkan semua menu secara penuh ke akun Anda.
