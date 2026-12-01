# MyGudang — Sistem Informasi Inventaris Gudang

Repository proyek kelompok **Tim D** untuk Tugas Besar Praktikum Pengembangan Aplikasi Website.

## 1. Anggota Tim

| No. | Nama | NIM | Modul | GitHub |
|---|---|---|---|---|
| 1 | Hafidz Shabhan Fadhil | 102022500175 | Katalog Barang | [@FIdzz-hub](https://github.com/FIdzz-hub) |
| 2 | Liga Syambudi | 102022500330 |  Vendor / Supplier | [@ligasyambudi-hub](https://github.com/ligasyambudi-hub) |
| 3 | Athariq Raihan Aryoputro | 102022530039 | Zonasi & Rak Gudang | [@athariqraihan](https://github.com/athariqraihan) |
| 4 | Matthew Marchelllino ES | 102022500025 | Armada Operasional | [@mattmes-lab](https://github.com/mattmes-lab) |

**Pembagian peran:**
- **Maintainer:** Hafidz — mengelola repository utama, memeriksa Pull Request, dan menggabungkan kode ke branch `main`.
- **Kontributor:** Matthew, Liga, dan Athariq — mengembangkan modul masing-masing melalui Fork dan Pull Request.

## 2. Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13 |
| Bahasa pemrograman | PHP 8.3+ |
| Database | MySQL |
| Tampilan | Blade Template, Bootstrap 5 |
| Version Control | Git dan GitHub |

---

## 3. Persiapan Awal

Sebelum mulai, pastikan sudah memiliki:

- [ ] Git
- [ ] PHP 8.3 atau lebih baru
- [ ] Composer
- [ ] MySQL (XAMPP atau Laragon)
- [ ] Visual Studio Code
- [ ] Akun GitHub

Cek instalasi melalui terminal:

```bash
php -v
composer -V
git --version
```

## 4. Fork Repository

Ikuti langkah-langkah berikut secara berurutan.

### Langkah 1 — Buka Repository Tim

Buka repository utama MyGudang:

https://github.com/PAW-Ganjil-2627-SI/49-10_Tim_D_MyGudang

### Langkah 2 — Fork Repository

1. Klik tombol **Fork** di bagian kanan atas.
2. Pilih akun GitHub pribadi masing-masing.
3. Klik **Create fork**.
4. Tunggu sampai proses selesai.

Setelah berhasil, repository akan muncul di akun GitHub pribadi dengan alamat:

```text
https://github.com/USERNAME/49-10_Tim_D_MyGudang
```

Ganti `USERNAME` dengan username GitHub masing-masing.

### Langkah 3 — Clone Repository

Buka terminal dan jalankan:

```bash
git clone https://github.com/USERNAME/49-10_Tim_D_MyGudang.git
```

Masuk ke folder project:

```bash
cd 49-10_Tim_D_MyGudang
```

**Catatan:** Clone repository hasil Fork milik sendiri, bukan repository utama tim.

### Langkah 4 — Hubungkan ke Repository Utama

Tambahkan repository tim sebagai `upstream`:

```bash
git remote add upstream https://github.com/PAW-Ganjil-2627-SI/49-10_Tim_D_MyGudang.git
```

Periksa koneksi:

```bash
git remote -v
```

Pastikan hasilnya memiliki dua remote:

- `origin` → Fork milik sendiri.
- `upstream` → Repository utama tim.

### Langkah 5 — Install dan Jalankan Laravel

Install dependency:

```bash
composer install
```

Buat file `.env`:

```bash
copy .env.example .env
```

Untuk Windows PowerShell juga bisa menggunakan:

```powershell
Copy-Item .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Buat database MySQL dengan nama:

```sql
CREATE DATABASE db_mygudang;
```

Sesuaikan konfigurasi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_mygudang
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan port dan password dengan konfigurasi MySQL masing-masing.

Jalankan migration:

```bash
php artisan migrate
```

Jalankan aplikasi:

```bash
php artisan serve
```

Buka browser:

http://127.0.0.1:8000

**Catatan:** File `.env` merupakan konfigurasi lokal dan tidak boleh diunggah ke GitHub.

---

## 5. Alur Pengerjaan Modul

Setelah persiapan selesai, setiap anggota dapat mulai mengembangkan modul masing-masing.

### Langkah 1 — Sinkronkan Repository

Sebelum mulai coding, ambil perubahan terbaru dari repository utama:

```bash
git switch main
git pull --ff-only upstream main
git push origin main
```

### Langkah 2 — Buat Branch Baru

Setiap anggota wajib bekerja menggunakan branch masing-masing.

Contoh nama branch:

| Anggota | Nama Branch |
|---|---|
| Hafidz | `feature/modul-a-katalog-barang` |
| Matthew | `feature/modul-b-vendor-supplier` |
| Liga | `feature/modul-c-zonasi-rak` |
| Athariq | `feature/modul-d-armada-operasional` |

Buat branch menggunakan perintah:

```bash
git switch -c feature/nama-modul
```

### Langkah 3 — Kerjakan Modul

Kerjakan modul sesuai pembagian tugas masing-masing.

Pastikan:
- Fitur berjalan dengan baik.
- Tidak mengubah kode modul anggota lain tanpa koordinasi.
- Tidak menimpa file bersama seperti layout dan CSS utama.
- Aplikasi sudah diuji sebelum dikirim.

### Langkah 4 — Simpan Perubahan (Commit)

Periksa perubahan:

```bash
git status
```

Tambahkan dan simpan perubahan:

```bash
git add .
git commit -m "feat: tambah modul nama-modul"
```

Contoh:

```bash
git commit -m "feat: tambah modul vendor supplier"
```

### Langkah 5 — Push ke GitHub

Kirim branch ke repository Fork milik sendiri:

```bash
git push -u origin feature/nama-modul
```

Untuk push berikutnya pada branch yang sama cukup:

```bash
git push
```

### Langkah 6 — Buat Pull Request

Setelah berhasil push:

1. Buka repository Fork milik sendiri di GitHub.
2. Klik **Compare & pull request**.
3. Pastikan pengaturan berikut sudah benar:

| Pengaturan | Pilihan |
|---|---|
| Base repository | Repository utama Tim D |
| Base branch | `main` |
| Head repository | Fork milik sendiri |
| Compare branch | Branch modul yang dikerjakan |

4. Isi judul dan deskripsi perubahan.
5. Periksa kembali file yang akan dikirim pada bagian **Files changed**.
6. Klik **Create pull request**.

### Langkah 7 — Review dan Merge

Setelah Pull Request dibuat:

1. Maintainer akan memeriksa kode yang dikirim.
2. Jika ada revisi, kontributor memperbaikinya pada branch yang sama.
3. Setelah diperbaiki, lakukan commit dan push kembali.
4. Jika sudah sesuai, Maintainer akan melakukan **Merge pull request** ke branch `main`.

**Penting:** Kontributor tidak diperbolehkan melakukan push langsung ke branch `main` repository utama.

### Langkah 8 — Sinkronkan Setelah Merge

Setelah Pull Request berhasil di-merge, ambil perubahan terbaru:

```bash
git switch main
git pull --ff-only upstream main
git push origin main
```

Jika ingin mengerjakan fitur baru, buat branch baru lagi dari `main`.

---

## 6. Alur Fork Secara Singkat

```text
Repository Utama Tim
        |
        v
      FORK
        |
        v
Fork di Akun GitHub Pribadi
        |
        v
      CLONE
        |
        v
Project di Komputer
        |
        v
Buat Branch Baru
        |
        v
Coding dan Testing
        |
        v
      COMMIT
        |
        v
       PUSH
        |
        v
   PULL REQUEST
        |
        v
Review oleh Maintainer
        |
        v
      MERGE
        |
        v
Repository Utama (main)
```

## 7. Aturan Kerja Tim

1. Setiap anggota mengerjakan modul sesuai pembagian tugas.
2. Gunakan Fork dan Pull Request untuk mengirim perubahan.
3. Jangan melakukan coding langsung pada branch `main`.
4. Selalu sinkronkan repository sebelum mulai bekerja.
5. Jangan mengunggah file `.env`, `vendor/`, atau file pribadi.
6. Koordinasikan perubahan pada file bersama seperti `routes/web.php`, `DatabaseSeeder.php`, layout, dan CSS utama.
7. Lakukan pengujian sebelum membuat Pull Request.
8. Jika terjadi merge conflict, koordinasikan dengan anggota terkait atau Maintainer.

---

**Dibuat oleh Tim D**  
Tugas Besar Praktikum Pengembangan Aplikasi Website
