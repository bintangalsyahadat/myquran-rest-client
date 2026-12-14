# MyQuran REST Client

Aplikasi **REST Client Sederhana** berbasis **PHP Native**, **Tailwind CSS (CDN)**, dan **Vanilla JavaScript** untuk menampilkan data keislaman dari Open Public API (`api.myquran.com` dan `equran.id`), dilengkapi pengujian otomatis **PHPUnit** dan **GitHub Actions**.

---

## Fitur & Pembagian Tugas
1. **Jadwal Sholat & Beranda (`index.php`)** — Jam realtime, jadwal 8 waktu sholat, pencarian kota.
2. **Al-Qur'an Digital (`quran.php`)** — Katalog 114 surah, detail ayat (Arab, Latin, Terjemahan), murottal audio.
3. **Doa Harian (`doa.php`)** — Kumpulan doa sahih, transliterasi Latin, filter kategori, pencarian, pagination.
4. **Asmaul Husna (`asmaul-husna.php`)** — 99 Nama Allah & widget Kalender Hijriah.

> Panduan teknis pengerjaan per-fitur, multi-commit, dan GitHub Flow tersedia di [AGENTS.md](AGENTS.md).

---

## Cara Menjalankan Aplikasi (Lokal / XAMPP)
1. Letakkan folder project di `htdocs/myquran-rest-client` (atau jalankan `php -S localhost:8000`).
2. Buka `http://localhost/myquran-rest-client/` atau `http://localhost:8000` di browser.

---

## Cara Menjalankan Pengujian (PHPUnit)
Install dependency dev (PHPUnit):
```bash
composer install
```

Jalankan 6 test case secara lokal:
```bash
./vendor/bin/phpunit
```

Workflow GitHub Actions (`.github/workflows/ci.yml`) akan berjalan otomatis pada setiap `push` dan `pull_request` ke branch `main`.
