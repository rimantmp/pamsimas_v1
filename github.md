# Tutorial: Cara Push Proyek Lokal ke GitHub

Panduan langkah demi langkah untuk melakukan *push* (mengirim) proyek kode Anda dari komputer lokal ke repository GitHub.

## Persiapan Awal

Sebelum mulai, pastikan Anda sudah:
1. Menginstal **Git** di komputer Anda.
2. Memiliki akun **GitHub**.
3. *(Opsional tapi disarankan)* Mengatur username dan email di Git jika belum pernah melakukannya. Jalankan perintah ini di Terminal/Command Prompt:
   ```bash
   git config --global user.name "Nama Anda"
   git config --global user.email "email@anda.com"
   ```

---

## Langkah-langkah Push ke GitHub

### 1. Buat Repository Kosong di GitHub
1. Buka browser dan login ke akun [GitHub](https://github.com/).
2. Klik tombol **New** (atau ikon **+** di pojok kanan atas lalu pilih **New repository**).
3. Isi kolom **Repository name** (misal: `proyek-saya`).
4. Biarkan pengaturan lainnya secara default (jangan centang *Add a README file* untuk saat ini).
5. Klik **Create repository**.
6. Anda akan melihat halaman yang berisi link repository Anda (contoh: `https://github.com/username/proyek-saya.git`). Simpan link ini.

### 2. Buka Terminal di Komputer Anda
Buka Terminal atau Command Prompt, lalu arahkan ke folder proyek yang ingin Anda *push*.
Di Windows, Anda bisa buka folder proyek tersebut, klik kanan, lalu pilih **Open in Terminal** atau **Git Bash Here**.

Atau gunakan perintah `cd`:
```bash
cd path/ke/folder/proyek-anda
```

### 3. Inisialisasi Git di Folder Proyek
Jalankan perintah ini untuk membuat folder proyek Anda menjadi repository Git lokal:
```bash
git init
```

### 4. Tambahkan File ke Git (Staging)
Untuk menambahkan semua file yang ada di dalam folder tersebut agar dilacak oleh Git:
```bash
git add .
```
*(Tanda titik `.` artinya "semua file dan folder di direktori saat ini")*

### 5. Buat Commit Pertama
Simpan versi kode saat ini dengan memberikan pesan commit:
```bash
git commit -m "Commit pertama, inisialisasi proyek"
```

### 6. Ubah Nama Branch Utama Menjadi `main`
Standar baru GitHub menggunakan `main` sebagai nama branch utama (bukan `master`).
```bash
git branch -M main
```

### 7. Hubungkan Git Lokal dengan GitHub (Remote)
Tambahkan link repository GitHub yang sudah Anda buat pada Langkah 1:
```bash
git remote add origin https://github.com/username/proyek-saya.git
```
*(Ganti URL di atas dengan URL repository Anda sendiri)*

### 8. Push Kode ke GitHub
Langkah terakhir, kirim kode dari komputer Anda ke GitHub:
```bash
git push -u origin main
```
> **Catatan**: Saat menjalankan perintah ini, GitHub mungkin akan meminta Anda untuk login atau memasukkan Personal Access Token (jika Anda menggunakan HTTPS).

---

## 🚀 Ringkasan Perintah (Cheat Sheet)

Jika Anda nanti mengubah file lagi dan ingin melakukan *push* perubahan tersebut, Anda hanya perlu menjalankan 3 perintah ini secara berurutan:

```bash
# 1. Tambahkan file yang diubah
git add .

# 2. Simpan perubahan dengan pesan penjelasan
git commit -m "pesan perubahan yang dilakukan"

# 3. Kirim ke GitHub
git push
```
