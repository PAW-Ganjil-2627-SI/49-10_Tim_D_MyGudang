# MyGudang — Sistem Informasi Inventaris Gudang

<!--
TAMPILAN (opsional): taruh screenshot di docs/screenshots/modul-a-katalog.png,
lalu hapus tanda komentar pada baris di bawah ini.

![Tampilan Modul Katalog Barang](docs/screenshots/modul-a-katalog.png)
-->
---

## 1. Anggota Tim dan Pembagian Modul

| No | Nama | NIM | Modul | Peran | GitHub |
|---|---|---|---|---|---|
| 1 | Hafidz Shabhan Fadhil | 102022500175 | A — Katalog Barang | **Maintainer** | [@FIdzz-hub](https://github.com/FIdzz-hub) |
| 2 | Matthew Marchelllino ES | 102022500025 | B — Vendor / Supplier | Kontributor | [@mattmes-lab](https://github.com/mattmes-lab) |
| 3 | Liga Syambudi | 102022500330 | C — Zonasi dan Rak Gudang | Kontributor | [@ligasyambudi-hub](https://github.com/ligasyambudi-hub) |
| 4 | Athariq Raihan Aryoputro | 102022530039 | D — Armada Operasional | Kontributor | [@athariqraihan](https://github.com/athariqraihan) |

**Peran Maintainer:** memeriksa Pull Request, menggabungkannya ke branch `main`, dan menjaga file bersama (layout, CSS bersama, `routes/web.php`). Kontributor **tidak** mengirim kode langsung ke `main`.

### Status Modul

| Modul | Penanggung Jawab | Status |
|---|---|---|
| A — Katalog Barang | Hafidz | Siap digabung |
| B — Vendor / Supplier | Matthew | (isi status) |
| C — Zonasi dan Rak Gudang | Liga | (isi status) |
| D — Armada Operasional | Athariq | (isi status) |

---

## 3. Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13 dan PHP 8.3+ |
| Database | MySQL (diakses lewat Eloquent ORM) |
| Arsitektur | MVC (Model, View, Controller) |
| Tampilan | Blade Template dan Bootstrap 5 (lewat CDN) |
| Versi kontrol | Git dan GitHub |

---

## 4. Persiapan Awal Setiap Anggota

Bagian ini dilakukan **sekali di awal** oleh semua anggota, baik yang modulnya sudah jadi maupun yang belum.

### 4.1 Prasyarat

Pastikan sudah terpasang di komputermu:

- **PHP 8.3 atau lebih baru** (syarat dari `composer.json`)
- **Composer**
- **MySQL** (lewat XAMPP, Laragon, atau yang lain)
- **Git**
- Editor kode, misalnya **VS Code**
- Akun **GitHub**

Cek versinya di terminal:

```bash
php -v
composer -V
git --version
```

Atur identitas Git (sekali saja):

```bash
git config --global user.name "Nama Kamu"
git config --global user.email "emailgithub@contoh.com"
```

### 4.2 Fork repo tim

1. Buka **https://github.com/PAW-Ganjil-2627-SI/49-10_Tim_D_MyGudang**
2. Klik tombol **Fork** di kanan atas.
3. Pilih akun GitHub-mu, lalu klik **Create fork**.
4. Tunggu selesai. Kamu sekarang punya salinan di `https://github.com/USERNAME/49-10_Tim_D_MyGudang`.

### 4.3 Clone fork milikmu

Clone **fork milikmu**, bukan repo tim, dan simpan di **folder baru**. Jangan menimpa project Laravel pribadimu yang sudah ada.

```bash
git clone https://github.com/USERNAME/49-10_Tim_D_MyGudang.git
cd 49-10_Tim_D_MyGudang
```

Ganti `USERNAME` dengan username GitHub-mu.

> Link **HTTPS** paling mudah untuk pemula. Saat `git push` pertama, GitHub akan meminta login lewat browser. Kalau kamu sudah terbiasa dengan SSH key, boleh memakai `git@github.com:USERNAME/49-10_Tim_D_MyGudang.git`.

### 4.4 Tambahkan upstream

Upstream menghubungkan komputermu ke **repo tim**, supaya kamu bisa mengambil perubahan terbaru dari anggota lain.

```bash
git remote add upstream https://github.com/PAW-Ganjil-2627-SI/49-10_Tim_D_MyGudang.git
git remote -v
```

Hasil yang benar:

```
origin    https://github.com/USERNAME/49-10_Tim_D_MyGudang.git (fetch)
origin    https://github.com/USERNAME/49-10_Tim_D_MyGudang.git (push)
upstream  https://github.com/PAW-Ganjil-2627-SI/49-10_Tim_D_MyGudang.git (fetch)
upstream  https://github.com/PAW-Ganjil-2627-SI/49-10_Tim_D_MyGudang.git (push)
```

`origin` harus mengarah ke **akunmu**, dan `upstream` ke **repo tim**.

### 4.5 Instal dan jalankan aplikasi

Pastikan terminal berada di folder `49-10_Tim_D_MyGudang`.

**1. Install dependency**

```bash
composer install
```

**2. Salin file environment**

```bash
# Windows
copy .env.example .env

# Mac / Linux
cp .env.example .env
```

**3. Generate application key**

```bash
php artisan key:generate
```

**4. Buat database kosong** bernama `db_mygudang` lewat DBeaver, phpMyAdmin, atau SQL:

```sql
CREATE DATABASE db_mygudang;
```

**5. Atur koneksi database di `.env`**

File `.env.example` bawaan Laravel kemungkinan masih memakai **SQLite**. Ganti bagian database menjadi MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_mygudang
DB_USERNAME=root
DB_PASSWORD=
```

> Sesuaikan `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` dengan MySQL di komputermu (ada yang memakai port `3307`). **Setiap anggota memakai database lokalnya sendiri**, jadi isi `.env` boleh berbeda-beda. File `.env` **tidak boleh** di-commit.

**6. Buat tabel**

```bash
php artisan migrate
```

**7. Jalankan aplikasi**

```bash
php artisan serve
```

Buka **http://127.0.0.1:8000**. Kalau muncul halaman sambutan Laravel (atau halaman modul yang sudah digabung), persiapanmu berhasil.

> Node.js dan `npm` **tidak wajib** karena Bootstrap dimuat dari CDN. Kalau halaman bawaan Laravel error soal Vite, jalankan `npm install` lalu `npm run build`.

**Checklist persiapan:**

- [ ] `php -v` menunjukkan 8.3 atau lebih baru
- [ ] Fork sudah dibuat dan di-clone ke folder baru
- [ ] `git remote -v` menampilkan `origin` dan `upstream` dengan benar
- [ ] `composer install` dan `php artisan migrate` selesai tanpa error
- [ ] `php artisan serve` berjalan

---

## 5. Memasukkan Modul dari Laravel Lokal ke Repo Tim

Bagian ini untuk anggota yang **sudah punya project Laravel sendiri** dengan modul yang sudah jadi, dan sekarang ingin memasukkannya ke repo tim.

### 5.1 Prinsip utama

Repo tim **sudah punya kerangka Laravel**. Jadi kamu **tidak mengunggah seluruh project-mu**. Kamu hanya menyalin **file modulmu** ke repo tim.

```mermaid
flowchart LR
    L["Project Laravel lokalmu<br/>(modul sudah jadi)"] -->|"salin file modul saja"| C["Clone repo tim<br/>di komputermu"]
    U["Repo tim (upstream)"] -->|"Fork lalu Clone"| C
    C -->|"branch, commit, push"| F["Fork milikmu (origin)"]
    F -->|"Pull Request"| U
    U -->|"Review lalu merge oleh Maintainer"| U
```

Alasannya: kerangka Laravel tiap anggota hampir sama, tapi `vendor/`, `.env`, dan file bawaan lain berbeda-beda. Kalau semuanya diunggah, hasilnya penuh konflik dan berisi data pribadi.

### 5.2 File apa yang disalin dan yang tidak

**Disalin** (ganti `Barang` dengan nama modulmu):

| Jenis | Lokasi di project lokalmu | Disalin ke repo tim (lokasi sama) | Catatan |
|---|---|---|---|
| Controller | `app/Http/Controllers/BarangController.php` | `app/Http/Controllers/` | Salin file modulmu saja |
| Model | `app/Models/Barang.php` | `app/Models/` | Jangan menimpa `User.php` |
| Migration | `database/migrations/xxxx_create_barang_table.php` | `database/migrations/` | **Hanya milikmu.** Jangan salin migration bawaan (`users`, `cache`, `jobs`) |
| Seeder | `database/seeders/BarangSeeder.php` | `database/seeders/` | Jangan menimpa `DatabaseSeeder.php` |
| View | `resources/views/barang/` | `resources/views/` | Salin **seluruh folder** modulmu |
| CSS modul | `public/css/xxx.css` | `public/css/` | Lihat [bagian 8](#8-aturan-penggabungan-modul) untuk aturan CSS dan layout |

**Diedit manual** (tidak disalin, supaya tidak menimpa pekerjaan orang lain):

| File | Yang kamu lakukan |
|---|---|
| `routes/web.php` | **Tambahkan** blok route modulmu. Jangan menghapus isi yang sudah ada |
| `database/seeders/DatabaseSeeder.php` | **Tambahkan** satu baris `$this->call(...)` untuk seedermu |

**Jangan disalin sama sekali:**

| Jangan salin | Alasan |
|---|---|
| `vendor/`, `node_modules/` | Sangat besar, dibuat ulang lewat `composer install` dan `npm install` |
| `.env` | Berisi password dan pengaturan pribadimu |
| `storage/`, `bootstrap/cache/` | File sementara |
| `composer.json`, `composer.lock` | Menimpa dependency tim. Kalau modulmu butuh package baru, **beri tahu Maintainer** |
| `config/`, `app/Providers/`, `public/index.php` | File kerangka Laravel yang sudah ada di repo tim |
| `tests/` | Bukan bagian modul |
| Migration bawaan Laravel (`0001_01_01_...`) | Sudah ada di repo tim |

### 5.3 Langkah demi langkah

**Langkah 1 — Selesaikan [bagian 4](#4-persiapan-awal-setiap-anggota)**

Fork, clone ke folder **baru**, tambahkan upstream, lalu pastikan `php artisan serve` berjalan di repo tim. Mulai dari sini ada **dua folder** di komputermu:

| Folder | Isinya |
|---|---|
| Project lokal pribadimu | Modul yang sudah jadi (sumber file) |
| `49-10_Tim_D_MyGudang` | Clone repo tim (tujuan file) |

**Langkah 2 — Sinkronkan dan buat branch**

Di folder **repo tim**:

```bash
git switch main
git pull --ff-only upstream main
git push origin main
git switch -c feature/modul-a-katalog-barang
```

Nama branch sesuai modulmu:

| Modul | Nama branch |
|---|---|
| A | `feature/modul-a-katalog-barang` |
| B | `feature/modul-b-vendor-supplier` |
| C | `feature/modul-c-zonasi-rak` |
| D | `feature/modul-d-armada-operasional` |

**Langkah 3 — Salin file modul**

Cara termudah: buka kedua folder di File Explorer, lalu salin file sesuai [tabel di 5.2](#52-file-apa-yang-disalin-dan-yang-tidak).

Atau lewat PowerShell (contoh untuk Modul A, sesuaikan nama file dan path-nya):

```powershell
$LOKAL = "C:\path\ke\project-lokal-kamu"
$TIM   = "C:\path\ke\49-10_Tim_D_MyGudang"

Copy-Item "$LOKAL\app\Http\Controllers\BarangController.php" "$TIM\app\Http\Controllers\"
Copy-Item "$LOKAL\app\Models\Barang.php"                     "$TIM\app\Models\"
Copy-Item "$LOKAL\database\migrations\*_create_barang_table.php" "$TIM\database\migrations\"
Copy-Item "$LOKAL\database\seeders\BarangSeeder.php"         "$TIM\database\seeders\"
Copy-Item "$LOKAL\resources\views\barang"                    "$TIM\resources\views\" -Recurse

New-Item -ItemType Directory -Force "$TIM\public\css" | Out-Null
Copy-Item "$LOKAL\public\css\style.css"                      "$TIM\public\css\"
```

> Kalau kamu menyalin `style.css` dan `layouts/app.blade.php`, baca dulu [bagian 8](#8-aturan-penggabungan-modul). Hanya **Modul A** yang membawa layout dan CSS bersama. Anggota lain tidak menyalin layout miliknya.

**Langkah 4 — Tambahkan route modulmu**

Buka `routes/web.php` di **repo tim**. **Pertahankan isi yang sudah ada**, lalu tambahkan `use` di bagian atas dan blok route modulmu di bagian bawah.

Contoh untuk Modul A:

```php
<?php

use App\Http\Controllers\BarangController;   // tambahkan baris use modulmu
use Illuminate\Support\Facades\Route;

// ... isi yang sudah ada tetap dipertahankan ...

// ===== Modul A: Katalog Barang =====
Route::resource('barang', BarangController::class);
```

**Langkah 5 — Daftarkan seeder**

Buka `database/seeders/DatabaseSeeder.php` di repo tim. Tambahkan satu baris di dalam method `run()` dan **jangan hapus baris yang sudah ada**:

```php
public function run(): void
{
    // ... baris yang sudah ada tetap dipertahankan ...

    $this->call(BarangSeeder::class);   // tambahkan seeder modulmu
}
```

**Langkah 6 — Uji di repo tim**

```bash
composer dump-autoload
php artisan migrate:fresh --seed
php artisan serve
```

Buka modulmu di browser, lalu coba tambah, edit, dan hapus data. Pastikan semuanya berjalan **di repo tim**, bukan hanya di project lokalmu.

> `migrate:fresh --seed` menghapus semua tabel di database lokalmu lalu membuatnya ulang. Aman untuk pengembangan.

**Langkah 7 — Periksa apa yang akan di-commit**

```bash
git status
```

Yang boleh muncul hanya:

- file modulmu (controller, model, migration, seeder, folder view, CSS modul)
- `routes/web.php` dan `database/seeders/DatabaseSeeder.php` (yang kamu edit)
- layout dan CSS bersama, **khusus Modul A**

Kalau muncul `.env`, `vendor/`, atau file yang tidak kamu kenal, **berhenti** dan lihat [Troubleshooting](#10-troubleshooting).

**Langkah 8 — Commit, push, dan Pull Request**

```bash
git add .
git commit -m "feat: tambah modul katalog barang"
git push -u origin feature/modul-a-katalog-barang
```

Lalu buka Pull Request. Langkah lengkapnya ada di [bagian 6](#6-alur-git-harian-fork-dan-pull-request), Langkah 7.

### 5.4 Kalau modulmu belum jadi

Kamu tidak perlu membuat project Laravel terpisah. Kerjakan **langsung di repo tim hasil clone-mu**, di branch milikmu sendiri:

```bash
php artisan make:model Vendor -m
php artisan make:controller VendorController --resource --model=Vendor
php artisan make:seeder VendorSeeder
```

Lalu ikuti alur di [bagian 6](#6-alur-git-harian-fork-dan-pull-request).

---

## 6. Alur Git Harian (Fork dan Pull Request)

Bagian ini berlaku **setiap kali** kamu mengerjakan sesuatu, termasuk setelah modulmu pertama kali masuk.

### Istilah yang perlu diketahui

| Istilah | Artinya |
|---|---|
| **Repository (repo)** | Folder project yang dilacak oleh Git |
| **Upstream** | Repo **tim** (`PAW-Ganjil-2627-SI/49-10_Tim_D_MyGudang`). Di sinilah kode final digabungkan |
| **Fork** | Salinan repo tim di **akun GitHub-mu sendiri** |
| **Origin** | Nama untuk fork milikmu (dari sisi komputermu) |
| **Clone** | Mengunduh repo dari GitHub ke komputer |
| **Branch** | Jalur kerja terpisah, supaya `main` tidak terganggu |
| **Commit** | Menyimpan satu paket perubahan beserta catatannya |
| **Push** | Mengirim commit dari komputer ke GitHub |
| **Pull Request (PR)** | Permintaan agar perubahanmu digabungkan ke repo tim |
| **Merge** | Menggabungkan dua branch |
| **Conflict** | Dua orang mengubah baris yang sama, sehingga Git butuh keputusan manusia |

### Gambaran alur

```mermaid
flowchart TD
    A["Repo tim (upstream)"] -->|"1. Fork"| B["Fork di akunmu (origin)"]
    B -->|"2. Clone"| C["Folder project di komputer"]
    A -->|"3. Sinkronkan sebelum kerja"| C
    C -->|"4. Buat branch, coding, commit"| C
    C -->|"5. Push"| B
    B -->|"6. Buka Pull Request"| A
    A -->|"7. Review lalu merge oleh Maintainer"| A
```

Kamu **tidak pernah** mengirim kode langsung ke repo tim. Kode lewat fork-mu, diajukan lewat Pull Request, dan Maintainer yang menggabungkannya.

### Langkah 1 — Sinkronkan `main` dengan repo tim

Lakukan ini **setiap kali sebelum mulai bekerja**, supaya kamu tidak bekerja di atas kode yang usang.

```bash
git switch main
git pull --ff-only upstream main
git push origin main
```

**Alternatif tanpa terminal:** buka fork-mu di GitHub, klik **Sync fork** lalu **Update branch**. Setelah itu di terminal jalankan `git switch main` dan `git pull origin main`.

### Langkah 2 — Buat branch baru

Satu fitur atau perbaikan, satu branch. Jangan mengerjakan apa pun langsung di `main`.

```bash
git switch -c feature/nama-fitur
```

| Prefix | Kegunaan | Contoh |
|---|---|---|
| `feature/` | Menambah fitur | `feature/modul-b-vendor-supplier` |
| `fix/` | Memperbaiki bug | `fix/validasi-kode-barang` |
| `update/` | Memperbarui fitur yang sudah ada | `update/tampilan-daftar-barang` |
| `docs/` | Dokumentasi | `docs/readme` |

Gunakan huruf kecil, pisahkan kata dengan tanda hubung, dan tanpa spasi.

### Langkah 3 — Coding dan uji

Kerjakan modulmu, jalankan `php artisan serve`, dan uji di browser sampai berfungsi.

### Langkah 4 — Cek apa yang berubah

```bash
git status
```

Pastikan hanya file modulmu yang muncul. File `.env` tidak boleh ada.

### Langkah 5 — Commit

```bash
git add .
git commit -m "feat: tambah fitur pencarian barang"
```

| Awalan | Dipakai untuk | Contoh |
|---|---|---|
| `feat:` | Fitur baru | `feat: tambah modul vendor` |
| `fix:` | Perbaikan bug | `fix: perbaiki validasi kode barang` |
| `update:` | Perubahan fitur yang sudah ada | `update: perbaiki tampilan daftar` |
| `docs:` | Dokumentasi | `docs: update readme` |

Pesan commit harus menjelaskan **apa yang berubah**. Pesan seperti `update`, `coba`, atau `fix` saja menyulitkan reviewer.

### Langkah 6 — Push ke fork milikmu

Pertama kali untuk branch baru:

```bash
git push -u origin feature/nama-fitur
```

Push berikutnya di branch yang sama cukup:

```bash
git push
```

### Langkah 7 — Buka Pull Request

1. Buka fork-mu di GitHub: `https://github.com/USERNAME/49-10_Tim_D_MyGudang`.
2. Akan muncul banner kuning **Compare & pull request**. Klik tombol itu. Kalau tidak muncul, pilih branch-mu, lalu klik **Contribute** lalu **Open pull request**.
3. Periksa pengaturan di bagian atas halaman:

   | Bagian | Isi yang benar |
   |---|---|
   | Base repository | `PAW-Ganjil-2627-SI/49-10_Tim_D_MyGudang` (repo tim) |
   | Base | `main` |
   | Head repository | `USERNAME/49-10_Tim_D_MyGudang` (fork-mu) |
   | Compare | branch kamu, misalnya `feature/modul-a-katalog-barang` |

4. Isi **judul** dan **deskripsi**. Template ada di bawah.
5. Cek tab **Files changed**: pastikan hanya file yang memang kamu ubah.
6. Klik **Create pull request**.

**Template deskripsi PR (salin dan isi):**

```markdown
## Ringkasan
Jelaskan singkat apa yang kamu kerjakan.

## Modul
A / B / C / D

## Perubahan
- Menambah ...
- Mengubah ...

## Cara menguji
1. Jalankan `php artisan migrate:fresh --seed`
2. Buka `/nama-route`
3. Coba tambah, edit, dan hapus data

## Checklist
- [ ] Sudah sinkron dengan `upstream/main` sebelum membuat PR
- [ ] Aplikasi berjalan tanpa error di komputerku
- [ ] `php artisan migrate:fresh --seed` berhasil
- [ ] Hanya file modulku yang berubah
- [ ] Tidak ada file `.env` atau data rahasia di commit
```

### Langkah 8 — Review dan merge

1. **Maintainer** memeriksa perubahanmu dan bisa memberi komentar.
2. Kalau ada permintaan revisi, **perbaiki di branch yang sama**, lalu `git add .`, `git commit`, dan `git push`. PR otomatis ikut diperbarui, jadi **tidak perlu membuat PR baru**.
3. Kalau sudah sesuai, Maintainer menekan **Merge pull request**.

### Langkah 9 — Setelah PR di-merge

Sinkronkan lagi `main`-mu, lalu hapus branch lama supaya rapi:

```bash
git switch main
git pull --ff-only upstream main
git push origin main
git branch -d feature/nama-fitur
```

### Mengambil perubahan terbaru saat masih mengerjakan fitur

Kalau di tengah pengerjaan ada PR anggota lain yang sudah di-merge:

```bash
git fetch upstream
git switch feature/nama-fitur
git merge upstream/main
```

Kalau muncul pesan `CONFLICT`, lanjut ke bagian berikut.

### Aturan penting untuk semua kontributor

1. **Jangan push langsung ke `main`** repo tim. Semua perubahan lewat Pull Request.
2. **Satu fitur, satu branch.** Jangan kerja di `main`.
3. **Sinkronkan `main` sebelum mulai coding** (Langkah 1).
4. **Cek `git status` sebelum commit.** Pastikan hanya file modulmu yang ikut.
5. Gunakan **pesan commit yang jelas** sesuai format.
6. **Jangan memasukkan `.env`**, password, atau kredensial apa pun ke repository.
7. **Jangan memakai `git push --force`**, terutama pada `main`.
8. **Ubah file bersama dengan hati-hati** (lihat [bagian 8](#8-aturan-penggabungan-modul)).
9. **Uji dulu di komputermu**: `php artisan migrate:fresh --seed` harus berhasil sebelum membuat PR.
10. **Bertanya itu boleh.** Lebih baik tanya daripada menimpa pekerjaan orang lain.

---

## 7. Menyelesaikan Merge Conflict

Conflict **bukan error dan bukan kesalahanmu**. Itu artinya dua orang mengubah bagian yang sama, dan Git meminta kamu memutuskan hasil akhirnya. File yang paling sering konflik: `routes/web.php` dan `DatabaseSeeder.php`, karena semua anggota menambah baris di sana.

**1. Lihat file mana yang konflik**

```bash
git status
```

File yang konflik tercantum di bawah `Unmerged paths`.

**2. Buka file itu di VS Code.** Kamu akan melihat tanda seperti ini:

```
<<<<<<< HEAD
kode versimu
=======
kode versi dari upstream/main
>>>>>>> upstream/main
```

**3. Pilih hasilnya.** VS Code menampilkan tombol di atas tanda tersebut:

| Tombol | Artinya |
|---|---|
| Accept Current Change | Pakai kodemu |
| Accept Incoming Change | Pakai kode dari upstream |
| **Accept Both Changes** | Pakai keduanya |
| Compare Changes | Lihat perbandingannya |

Untuk `routes/web.php` dan `DatabaseSeeder.php`, biasanya yang benar adalah **Accept Both Changes**, karena tiap modul menambah barisnya sendiri. Pastikan tanda `<<<<<<<`, `=======`, dan `>>>>>>>` sudah hilang semua, dan baris `use` tidak dobel.

**4. Simpan, lalu selesaikan merge**

```bash
git add .
git commit -m "fix: resolve merge conflicts"
git push
```

**5. Uji ulang aplikasi** (`php artisan serve`) untuk memastikan semuanya masih jalan.

> Kalau ragu memilih bagian mana yang dipakai, **jangan menebak**. Tanyakan ke pemilik kode yang konflik atau ke Maintainer.

---

## 8. Aturan Penggabungan Modul

Karena empat modul digabung ke satu aplikasi, kesepakatan ini mencegah bentrok.

### Urutan penggabungan

1. **Modul A** digabung lebih dulu. Modul A membawa **layout bersama** (`layouts/app.blade.php`) dan **CSS bersama** (`style.css`).
2. **Modul B, C, dan D** menyusul **setelah Modul A ter-merge**. Sebelum membuat PR, sinkronkan `main` (Langkah 1 di bagian 6) supaya layout Modul A sudah ada di komputermu.

### Penamaan

| Hal | Aturan | Modul A | Modul B | Modul C | Modul D |
|---|---|---|---|---|---|
| Controller | `NamaModulController` | `BarangController` | `VendorController` | `RakController` | `ArmadaController` |
| Model | Nama tunggal | `Barang` | `Vendor` | `Rak` | `Armada` |
| Tabel | Nama modul | `barang` | `vendor` | `rak` | `armada` |
| Folder view | `resources/views/nama-modul/` | `barang/` | `vendor/` | `rak/` | `armada/` |
| URL / route | `Route::resource('nama-modul', ...)` | `/barang` | `/vendor` | `/rak` | `/armada` |
| Seeder | `NamaModulSeeder` | `BarangSeeder` | `VendorSeeder` | `RakSeeder` | `ArmadaSeeder` |

> Nama di tabel ini adalah usulan awal. Kalau tim sepakat memakai nama lain, ubah tabelnya dan ikuti kesepakatan itu.

### File bersama (rawan conflict)

| File | Aturan |
|---|---|
| `resources/views/layouts/app.blade.php` | **Satu layout untuk semua modul**, dibawa oleh Modul A. Anggota lain **tidak** membuat atau menyalin layout sendiri. Perubahan layout (misalnya menu navigasi) dilakukan Maintainer lewat PR terpisah |
| `public/css/style.css` | Jangan mengubah gaya yang sudah ada. Gaya khusus modulmu taruh di file terpisah, misalnya `public/css/vendor.css` |
| `routes/web.php` | Tambahkan route di blok sendiri dengan komentar nama modul, dan jangan mengubah route modul lain |
| `database/seeders/DatabaseSeeder.php` | Tambahkan satu baris `$this->call(...)` untuk seedermu |

### Menyesuaikan view modul B, C, dan D dengan layout bersama

Kalau view modulmu dulu dibuat dengan layout sendiri, ubah supaya memakai layout bersama. Pola kerangkanya:

```blade
@extends('layouts.app')

@section('title', 'Judul Halaman')

@section('content')

    {{-- isi halaman modulmu di sini --}}

@endsection
```

Jangan menyalin `<html>`, `<head>`, atau `<body>` dari layout lama ke view modulmu. Bagian itu sudah disediakan layout bersama. Kalau CSS khusus modulmu perlu dimuat, minta Maintainer menambahkan tempat untuk itu di layout.

### Migration dan relasi antar tabel

- Setiap modul membuat migration sendiri dengan `php artisan make:migration`, supaya timestamp di nama file otomatis berbeda.
- **Jangan menambah foreign key ke tabel modul lain** tanpa disepakati tim lebih dulu. Relasi antar modul dibahas dan ditambahkan setelah semua modul masuk.

---
<!--
## 9. Dokumentasi Modul

Setiap penanggung jawab modul melengkapi bagiannya di sini setelah modulnya ter-merge.

### Modul A — Katalog Barang

**Fitur:**

- **Daftar barang** dengan pencarian berdasarkan kode atau nama, dan pesan khusus kalau data kosong
- **Tambah barang** dengan validasi dan pesan error per kolom
- **Detail barang**
- **Edit barang** dengan form terisi data lama
- **Hapus barang** dengan konfirmasi dan notifikasi
- **Kode barang unik**, kode yang sama ditolak

**Route:**

| Method | URL | Nama Route | Method Controller | Fungsi |
|---|---|---|---|---|
| GET | `/barang` | `barang.index` | `index` | Daftar barang dan pencarian (`?search=`) |
| GET | `/barang/create` | `barang.create` | `create` | Form tambah |
| POST | `/barang` | `barang.store` | `store` | Simpan barang baru |
| GET | `/barang/{barang}` | `barang.show` | `show` | Detail satu barang |
| GET | `/barang/{barang}/edit` | `barang.edit` | `edit` | Form edit |
| PUT/PATCH | `/barang/{barang}` | `barang.update` | `update` | Simpan perubahan |
| DELETE | `/barang/{barang}` | `barang.destroy` | `destroy` | Hapus barang |

**Tabel `barang`:**

| Kolom | Tipe | Wajib | Keterangan |
|---|---|---|---|
| `id` | bigint, primary key | otomatis | Auto-increment |
| `kode_barang` | varchar(50), **unique** | ya | Identitas unik barang |
| `nama_barang` | varchar(100) | ya | Nama barang |
| `kategori` | varchar(50) | ya | Elektronik, Aksesoris, Peralatan, ATK, Logistik |
| `spesifikasi` | text | ya | Spesifikasi teknis |
| `satuan` | varchar(50) | ya | Unit, Pcs, Meter, Box, Rim |
| `stok` | unsigned integer | ya | Jumlah barang, default 0 |
| `created_at`, `updated_at` | timestamp | otomatis | Diisi Laravel |

### Modul B — Vendor / Supplier

(Diisi oleh Matthew: fitur, route, dan struktur tabel.)

### Modul C — Zonasi dan Rak Gudang

(Diisi oleh Liga: fitur, route, dan struktur tabel.)

### Modul D — Armada Operasional

(Diisi oleh Athariq: fitur, route, dan struktur tabel.)

---

## 10. Troubleshooting

### Masalah Git

| Masalah | Penyebab | Solusi |
|---|---|---|
| `fatal: not a git repository` | Terminal tidak berada di folder project | Jalankan `cd 49-10_Tim_D_MyGudang` dulu |
| `Permission denied (publickey)` | Memakai link SSH tanpa SSH key | Ganti remote ke HTTPS: `git remote set-url origin https://github.com/USERNAME/49-10_Tim_D_MyGudang.git` |
| `git pull --ff-only` gagal | `main` lokalmu punya commit sendiri | Ikuti solusi "Terlanjur commit di `main`" di bawah |
| `rejected ... failed to push some refs` | Branch di GitHub punya perubahan yang belum ada di komputermu | Jalankan `git pull`, selesaikan conflict kalau ada, lalu `git push` lagi |
| `CONFLICT (content): Merge conflict` | Dua orang mengubah baris yang sama | Ikuti [bagian 7](#7-menyelesaikan-merge-conflict) |
| File `.env` muncul di `git status` | `.env` terlanjur dilacak Git | Jalankan `git rm --cached .env`, lalu commit. Kalau sudah di-push, **ganti password database** dan beri tahu Maintainer |
| Folder `vendor/` atau `node_modules/` muncul di `git status` | Terlanjur disalin dari project lokal | Hapus folder itu dari repo tim. File `.gitignore` bawaan Laravel seharusnya mengabaikannya, jadi cek apakah `.gitignore` ikut tertimpa |
| PR menampilkan banyak file yang tidak kamu ubah | Branch tidak sinkron, atau file kerangka ikut tersalin | Cek tab **Files changed**, kembalikan file yang tidak seharusnya berubah, dan sinkronkan dengan upstream |
| Tombol **Compare & pull request** tidak muncul | Belum push, atau banner sudah hilang | Pastikan `git push` berhasil, lalu **Contribute** lalu **Open pull request** |

**Terlanjur commit di `main`** (belum membuat branch): commit-nya tidak hilang.

```bash
git switch -c feature/nama-fiturmu     # commit ikut terbawa ke branch baru
git fetch upstream
git switch main
git reset --hard upstream/main         # main lokal dikembalikan seperti repo tim
git switch feature/nama-fiturmu
```

Jalankan `git reset --hard` **hanya setelah** branch baru dibuat, karena perintah itu membuang perubahan di `main` lokal.

### Masalah Laravel dan database

| Pesan error | Penyebab | Solusi |
|---|---|---|
| `Failed opening required ... vendor/autoload.php` | Dependency belum terpasang | `composer install` |
| `Your PHP version does not satisfy the requirement` | PHP di bawah 8.3 | Perbarui PHP ke 8.3 atau lebih baru |
| `No application encryption key has been generated` | Belum generate key | `php artisan key:generate` |
| `Access denied for user` | `DB_USERNAME` atau `DB_PASSWORD` salah | Cocokkan dengan MySQL-mu |
| `Unknown database` | Database belum dibuat | Buat database `db_mygudang` dulu |
| Aplikasi mencari file SQLite | `.env` masih memakai `DB_CONNECTION=sqlite` | Ganti ke `mysql` seperti di bagian 4 |
| `Connection refused` | MySQL belum jalan, atau `DB_PORT` salah | Nyalakan MySQL dan cek port |
| `could not find driver` | Ekstensi `pdo_mysql` belum aktif | Aktifkan di `php.ini` |
| `Table '...' doesn't exist` | Migration belum dijalankan | `php artisan migrate` |
| `Unknown column '...'` | Struktur tabel lokalmu belum sama dengan kode terbaru | `php artisan migrate:fresh --seed` |
| `Class "App\Models\..." not found` atau `Target class [...] does not exist` | Autoload belum diperbarui setelah menyalin file | `composer dump-autoload` |
| `View [layouts.app] not found` | Layout Modul A belum masuk ke `main`-mu | Sinkronkan `main` dengan upstream setelah Modul A ter-merge |
| `Route [...] not defined` | Route modul belum ditambahkan | Cek `routes/web.php`, lalu `php artisan route:list` |
| `419 Page Expired` | Form tanpa `@csrf` | Tambahkan `@csrf` di dalam `<form>` |
| Perubahan `.env` tidak terbaca | Konfigurasi masih di-cache | `php artisan optimize:clear` |
| Tampilan tidak ber-CSS | Cache browser | Tekan **Ctrl + F5** |

---

## 11. Cheat Sheet Perintah

### Git

| Tujuan | Perintah |
|---|---|
| Lihat remote | `git remote -v` |
| Lihat status perubahan | `git status` |
| Lihat semua branch lokal | `git branch` |
| Pindah branch | `git switch nama-branch` |
| Buat branch baru dan pindah | `git switch -c feature/nama-fitur` |
| Sinkron `main` dengan repo tim | `git switch main` lalu `git pull --ff-only upstream main` |
| Simpan perubahan | `git add .` lalu `git commit -m "feat: pesan"` |
| Kirim ke fork | `git push -u origin nama-branch` (pertama), `git push` (berikutnya) |
| Ambil perubahan terbaru ke branch fitur | `git fetch upstream` lalu `git merge upstream/main` |
| Hapus branch lokal yang sudah selesai | `git branch -d nama-branch` |

### Laravel

| Tujuan | Perintah |
|---|---|
| Jalankan aplikasi | `php artisan serve` |
| Buat tabel | `php artisan migrate` |
| Buat ulang semua tabel dan isi data | `php artisan migrate:fresh --seed` |
| Isi data satu seeder | `php artisan db:seed --class=NamaSeeder` |
| Lihat daftar route | `php artisan route:list` |
| Bersihkan cache | `php artisan optimize:clear` |
| Perbarui autoload | `composer dump-autoload` |
| Buat controller resource | `php artisan make:controller NamaController --resource --model=Nama` |
| Buat model dan migration | `php artisan make:model Nama -m` |
| Buat seeder | `php artisan make:seeder NamaSeeder` |

---

Dibuat oleh **Tim D** untuk Tugas Besar Praktikum Pengembangan Aplikasi Website.
