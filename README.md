# Smart Door Access & Monitoring System

Aplikasi web berbasis **Laravel** untuk memantau akses pintu biometrik (*fingerprint*) secara *real-time*, mengelola log aktivitas akses, serta menampilkan analitik tren penggunaan melalui dashboard interaktif. Sistem ini dirancang untuk menerima data log dari perangkat **ESP32** melalui endpoint HTTP dan menyajikannya dalam antarmuka web yang terstruktur.

---

## Ringkasan Fitur Utama

- **Dashboard Analitik Interaktif**: Visualisasi jumlah aktivitas akses menggunakan **Chart.js** dengan filter periode (*Hari Ini*, *Minggu Ini*, *Bulan Ini*, *Tahun Ini*, dan *Rentang Tanggal Kustom*).
- **Manajemen Log Aktivitas**: Tabel data berbasis **DataTables (AJAX)** dengan ringkasan status akses (*total*, *granted*, *denied*) serta fitur cetak laporan (*print view*) sesuai filter periode.
- **Auto-Refresh Real-Time**: Pembaruan data grafik dan tabel secara otomatis setiap 15 detik menggunakan **JavaScript + AJAX polling** (`fetch()` dan `setInterval()`).
- **Autentikasi Pengguna**: Perlindungan akses halaman utama menggunakan autentikasi Laravel (`login` / `logout` berbasis session dan CSRF protection) serta akun bawaan melalui database seeder.
- **Integrasi Perangkat IoT (ESP32)**: Endpoint REST (`POST /log_fingerprint`) untuk menerima payload JSON log sidik jari dari mikrokontroler ESP32 dan menyimpannya ke database.

---

## Tech Stack

- **Backend & Framework**: PHP, Laravel, Eloquent ORM, Carbon
- **Database**: MySQL (dengan query agregasi `DATE()` dan `GROUP BY`)
- **Frontend**: Blade Templates, JavaScript (ES6 / `fetch` API), Chart.js, DataTables, CSS Variables
- **Hardware Integration**: ESP32 (HTTP POST JSON ke endpoint Laravel)

---

## Arsitektur & Alur Kerja Singkat

1. **Penerimaan Log Perangkat (ESP32 → Laravel)**:
   - ESP32 mengirim data JSON (`finger_id`, `status`) ke endpoint `POST /log_fingerprint` (`ControllerHome@logFingerprint`).
   - Server melakukan validasi input dan menyimpan catatan ke tabel aktivitas.
2. **Visualisasi & Auto-Refresh (Frontend → Backend)**:
   - Halaman analitik dan log menggunakan JavaScript (`setInterval` setiap 15 detik) dan AJAX (`fetch` / DataTables) untuk mengambil data terbaru dari endpoint `/analytics/data`, `/logs/json`, dan `/logs/summary`.
3. **Pelaporan**:
   - Pengguna dapat memfilter data berdasarkan periode tertentu dan membuka tampilan cetak (`/logs/print`) yang siap dicetak melalui browser.

---

## Struktur File Penting

- `routes/web.php` — Definisi route autentikasi (`/login`, `/logout`), analitik (`/analytics/data`), log (`/logs/json`, `/logs/summary`, `/logs/print`), dan endpoint perangkat (`/log_fingerprint`).
- `app/Http/Controllers/ControllerHome.php` — Logika pemrosesan data analitik, filter periode (`today`, `week`, `month`, `year`, `custom`), JSON log, ringkasan status, halaman cetak, serta penerimaan log ESP32.
- `app/Http/Controllers/AuthController.php` — Pengelolaan autentikasi (`showLogin`, `login`, `logout`).
- `resources/views/layouts/app.blade.php` — Layout utama, kontrol filter analitik, dan integrasi Chart.js + auto-refresh.
- `resources/views/log/index.blade.php` — Halaman tabel log aktivitas (DataTables AJAX), filter, kontrol auto-refresh, dan tombol cetak.
- `resources/views/log/print.blade.php` — Tampilan khusus cetak laporan log.
- `resources/views/auth/login.blade.php` — Halaman login aplikasi.
- `resources/views/Struktur/navbar.blade.php` — Navigasi utama dan tombol login/logout.
- `database/seeders/DatabaseSeeder.php` — *Seeder* idempoten untuk menyiapkan akun pengguna awal.

<h2>Menu Log Aktivitas</h2>
<img src="public/assets/img/logaktivitas.png" alt="Tangkapan Layar Menu Log Aktivitas">


<h2>Menu Analytics</h2>
<img src="public/assets/img/analytics.png" alt="Tangkapan Layar Menu Analytics">
---

## Panduan Menjalankan Secara Lokal

1. **Clone repository & masuk ke folder project**
   ```bash
   git clone [https://github.com/sahatarlen/PROJECT_TA_KU.git](https://github.com/sahatarlen/PROJECT_TA_KU.git)
   cd PROJECT_TA_KU