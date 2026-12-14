# 📋 Product Requirement Document (PRD) & AI Guidelines
**Project Name:** MyQuran - Modern Islamic REST Client Platform  
**Target Architecture:** Multi-Page Application (MPA) berbasis **PHP Native**  
**Design Standard:** Tailwind CSS (CDN), Google Fonts (Plus Jakarta Sans & Amiri), Font Awesome 6  
**Data Source:** Public REST API (`api.myquran.com` & `equran.id`)  
**Testing & CI:** PHPUnit + GitHub Actions

---

## 🤖 1. Context for AI Agents (Vibe Coding Guide)
Dokumen ini dibuat agar **Developer & AI Coding Assistant** dapat langsung memahami:
1. Arsitektur kode PHP Native & batas isolasi file masing-masing halaman.
2. Aturan pengerjaan **bertahap per sub-fitur** agar setiap halaman menghasilkan **beberapa commit yang rapi dan terstruktur** (bukan 1 commit besar).
3. Aturan Design System dan spesifikasi fitur yang seragam.
4. **Aturan Git Workflow & CI Testing** dari pembuatan branch, penulisan commit, verifikasi PHPUnit, hingga Pull Request.

> ⚠️ **CRITICAL RULES FOR ALL DEVELOPERS & AI AGENTS:**
> 1. **ISOLASI FILE:** Dilarang mengedit file halaman yang bukan tanggung jawab Anda. Jangan ubah `tests/` atau `.github/workflows/` (area khusus Maintainer).
> 2. **NO BUILD TOOLS:** Dilarang menambahkan `package.json`, Node.js compiler, Webpack, atau Vite. Tetap gunakan PHP Native + Tailwind CDN + Vanilla JS agar langsung jalan di XAMPP.
> 3. **NO FULL RELOAD:** Wajib menggunakan JavaScript `fetch()` / AJAX untuk interaksi dinamis (search, audio, filter kategori, pagination).
> 4. **KERJAKAN BERTAHAP (MULTI-COMMIT):** Jangan kerjakan satu halaman penuh dalam satu commit. Pecah pengerjaan menjadi beberapa sub-fitur kecil dan lakukan commit di setiap tahap yang selesai & valid.
> 5. **GIT DISCIPLINE:** Dilarang push langsung ke branch `main`. Selalu gunakan feature branch dan Pull Request.

---

## 🔄 2. Standar Git Workflow & Multi-Commit Per Fitur

```text
[main branch (selalu stabil & lolos CI)]
      │
      ├───► 1. Sync Terbaru: git checkout main && git pull origin main
      │
      ├───► 2. Buat Feature Branch: git checkout -b feature/<nama-fitur>
      │
      ├───► 3. Kerjakan Bertahap (Beberapa Commit):
      │        ├─ Commit 1: [ADD] struktur dasar halaman & fetch API utama
      │        ├─ Commit 2: [ADD] fitur interaktif (search / filter / modal / audio)
      │        ├─ Commit 3: [IMP] penyempurnaan UI responsif & error/loading state
      │        └─ Commit 4: [FIX] perbaikan bug / edge case
      │
      ├───► 4. Jalankan Test Lokal: ./vendor/bin/phpunit
      │
      ├───► 5. Push ke GitHub: git push -u origin feature/<nama-fitur>
      │
      └───► 6. Buka Pull Request (PR) ke main → Pastikan GitHub Actions HIJAU → Review & Merge oleh Maintainer
```

### Konvensi Penamaan Branch per Halaman:
* Menu 1 (Jadwal Sholat): `feature/jadwal-sholat`
* Menu 2 (Al-Qur'an): `feature/halaman-quran`
* Menu 3 (Doa Harian): `feature/halaman-doa`
* Menu 4 (Asmaul Husna): `feature/halaman-asmaul-husna`

### Konvensi Commit Message:
Format: `[TAG] <deskripsi perubahan singkat dan jelas>`
* **`[ADD]`** : Menambahkan fitur baru, halaman baru, atau komponen baru.
* **`[IMP]`** : Meningkatkan fitur, UI responsif, atau optimasi kode.
* **`[FIX]`** : Memperbaiki bug, error fetch API, atau masalah tampilan.
* **`[REF]`** : Merapikan struktur kode tanpa mengubah fungsionalitas.
* **`[DOC]`** : Memperbarui dokumentasi (`README.md` / `AGENTS.md`).

### Panduan Pecah Commit per Halaman (Wajib Diikuti):
Agar riwayat commit terlihat progresif dan mudah direview:
* **Al-Qur'an (`quran.php`):**
  1. `[ADD] create quran page layout and fetch 114 surah list`
  2. `[ADD] add instant search and makkiyyah madaniyyah filter`
  3. `[ADD] add ayah reading modal with arab latin and translation`
  4. `[ADD] add murottal audio player per ayah and full surah`
  5. `[IMP] add last-read bookmark and copy ayah button`
* **Doa Harian (`doa.php`):**
  1. `[ADD] create doa page layout and fetch equran doa api`
  2. `[ADD] add category filter and instant search bar`
  3. `[ADD] add pagination 10 items per page`
  4. `[IMP] add 1-click copy doa and responsive polish`
* **Asmaul Husna (`asmaul-husna.php`):**
  1. `[ADD] create asmaul husna page and fetch 99 names`
  2. `[ADD] add hijri calendar widget from myquran api`
  3. `[ADD] add instant search filter and card styling`
* **Jadwal Sholat (`index.php`):**
  1. `[ADD] add realtime clock and prayer schedule cards`
  2. `[ADD] add city search and geolocation support`
  3. `[IMP] add next prayer countdown and quick city select`

---

## 🧪 3. Aturan Testing & GitHub Actions (Maintainer Only untuk Edit Test)
* Seluruh test case berada di `tests/AppTest.php` dan dikelola oleh **Maintainer**.
* **6 Test Case Wajib:**
  1. **File Exist:** Memastikan file inti aplikasi (`index.php`, `includes/header.php`, `includes/footer.php`, `AGENTS.md`, `README.md`, `composer.json`) tersedia.
  2. **Valid PHP Syntax:** Menjalankan `php -l` pada semua file `.php` agar bebas syntax error.
  3. **HTTP Response Code 200:** Memastikan endpoint `api.myquran.com` & `equran.id` merespons status `200`.
  4. **Valid JSON Response:** Memastikan respon API adalah JSON valid dan memiliki data.
  5. **Kelengkapan 114 Surah:** Memastikan endpoint Al-Qur'an mengembalikan tepat `114` surah.
  6. **Kelengkapan 99 Asmaul Husna:** Memastikan endpoint Asmaul Husna mengembalikan tepat `99` nama.
* **Trigger CI:** Workflow `.github/workflows/ci.yml` otomatis berjalan setiap `push` dan `pull_request` ke branch `main`.
* Sebelum push/PR, Developer wajib memastikan semua file `.php` valid dengan menjalankan:
  ```bash
  ./vendor/bin/phpunit
  ```

---

## 🏗️ 4. Struktur Folder Project

```text
myquran-rest-client/
│
├── .github/workflows/
│   └── ci.yml             # Workflow GitHub Actions (push & PR ke main)
├── includes/
│   ├── header.php         # Tag <head>, Tailwind CDN, Google Fonts, & Navbar
│   └── footer.php         # Footer bersama & penutup tag </body>
├── tests/
│   └── AppTest.php        # 5 Test Case PHPUnit (dikelola Maintainer)
│
├── index.php              # [Menu 1] Beranda & Jadwal Sholat
├── quran.php              # [Menu 2] Al-Qur'an 114 Surah, Detail Ayat & Murottal (Dev 1)
├── doa.php                # [Menu 3] Kumpulan Doa Harian, Latin, & Pagination (Dev 2)
├── asmaul-husna.php       # [Menu 4] 99 Asmaul Husna & Kalender Hijriah (Dev 3)
│
├── composer.json          # Dependency PHPUnit (require-dev)
├── phpunit.xml            # Konfigurasi PHPUnit
├── AGENTS.md              # Panduan Developer & AI Agent ini
└── README.md              # Dokumentasi Project & Cara Menjalankan
```

> **Template Wajib Setiap Halaman Baru:**
> ```php
> <?php
> $pageTitle = "Nama Halaman";
> include 'includes/header.php';
> ?>
>
> <!-- Konten Spesifik Halaman di Sini -->
>
> <?php include 'includes/footer.php'; ?>
> ```

---

## 🎨 5. Design System & Standar Visual (Wajib Konsisten)

Agar tampilan seluruh halaman seragam, gunakan konfigurasi Tailwind dan komponen berikut (sudah didefinisikan di `includes/header.php`):

| Komponen UI | Nilai / Utility Tailwind CSS |
| :--- | :--- |
| **Background Dasar** | `bg-[#f8fafc]` (Slate-50 soft, bukan putih murni) |
| **Font Body (Latin)** | `font-sans` (`'Plus Jakarta Sans', sans-serif`) |
| **Font Kaligrafi Arab** | `font-arabic` (`'Amiri', serif`, `text-2xl` s/d `text-4xl`, `leading-loose`, `dir="rtl"`) |
| **Warna Brand Utama** | `brand-50` (`#ecfdf5`), `brand-500` (`#10b981`), `brand-600` (`#059669`), `brand-700` (`#047857`), `brand-900` (`#064e3b`) |
| **Corner Radius** | `rounded-3xl` (card besar & hero), `rounded-2xl` (input, tombol, & card kecil), `rounded-xl` (badge & tab) |
| **Glassmorphism Effect** | Class `.glass-card` (`bg-white/85 backdrop-blur-xl border border-slate-200/80`) |
| **Hero Pattern** | Class `.islamic-pattern` (latar gelap hijau zamrud `#032b21` dengan pola titik halus) atau gradient sesuai warna aksen halaman |
| **Efek Hover Card** | `hover:shadow-xl hover:-translate-y-1 transition-all` |
| **Container Halaman** | `max-w-6xl mx-auto px-4 sm:px-6` |
| **Loading & Error State** | Gunakan skeleton/spinner yang rapi dan pesan error informatif dengan tombol *"Coba Lagi"* |

### Warna Aksen Wajib Per Halaman:
* **Jadwal Sholat (`index.php`):** Emerald Green (`brand-700`, `emerald-600`, `emerald-500`)
* **Al-Qur'an (`quran.php`):** Warm Amber (`amber-700`, `amber-600`, `amber-500`)
* **Doa Harian (`doa.php`):** Sky Blue (`sky-700`, `sky-600`, `sky-500`)
* **Asmaul Husna (`asmaul-husna.php`):** Royal Purple (`purple-700`, `purple-600`, `purple-500`)

---

## 📄 6. Spesifikasi Fungsional Menu Halaman & REST API

### 📍 Menu 1: Jadwal Sholat & Realtime Clock (`index.php`)
* **Warna Aksen:** Emerald Green (`emerald-600`, `emerald-500`)
* **Fitur:** Jam digital realtime, kalkulator waktu sholat berikutnya (*next prayer countdown*), pencarian kota se-Indonesia tanpa reload, pilihan tanggal.
* **Endpoints:**
  * Cari Kota: `GET https://api.myquran.com/v2/sholat/kota/cari/{nama_kota}`
  * Jadwal Sholat: `GET https://api.myquran.com/v2/sholat/jadwal/{id_kota}/{yyyy}/{mm}/{dd}`

### 📖 Menu 2: Al-Qur'an Digital & Audio Murottal (`quran.php`)
* **Warna Aksen:** Warm Amber (`amber-600`, `amber-500`)
* **Fitur:** Katalog 114 surah, instant search & filter Makkiyyah/Madaniyyah, modal detail ayat (Arab, Latin, Terjemahan Indo), pemutar audio murottal per ayat & full surah, bookmark terakhir dibaca (`localStorage`), salin ayat.
* **Endpoints:**
  * Daftar 114 Surah: `GET https://api.myquran.com/v2/quran/surat/semua`
  * Detail Ayat: `GET https://api.myquran.com/v2/quran/ayat/{nomor_surat}/1-{total_ayat}`

### 🤲 Menu 3: Kumpulan Doa & Dzikir Harian (`doa.php`)
* **Warna Aksen:** Sky Blue (`sky-600`, `sky-500`)
* **Fitur:** Koleksi doa harian lengkap (Arab, transliterasi Latin, terjemahan Indonesia), filter kategori dropdown, instant search bar, pagination 10 doa per halaman, tombol salin doa 1-klik.
* **Endpoint:**
  * Koleksi Doa: `GET https://equran.id/api/doa`

### 🌙 Menu 4: Asmaul Husna & Kalender Hijriah (`asmaul-husna.php`)
* **Warna Aksen:** Royal Purple (`purple-700`, `purple-500`)
* **Fitur:** Widget konversi tanggal Masehi ke Hijriah hari ini, grid 99 Asmaul Husna (nomor, Arab, Latin, arti Indonesia), instant search bar.
* **Endpoints:**
  * 99 Asmaul Husna: `GET https://api.myquran.com/v2/husna/semua`
  * Kalender Hijriah: `GET https://api.myquran.com/v2/cal/hijr/{yyyy}/{mm}/{dd}`
