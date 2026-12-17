---

## Catatan teknis: JavaScript dan AJAX polling
Pada tampilan analytics di [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php), bagian auto-refresh menggunakan JavaScript dan AJAX polling.

Kode yang menunjukkan hal ini:
- [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php#L165-L170) — fungsi `fetchAnalytics()` memakai `fetch('/analytics/data?...')` untuk mengambil data dari server dengan metode AJAX.
- [resources/views/layouts/app.blade.php](resources/views/layouts/app.blade.php#L232-L282) — fungsi `loadAndRender()` dipanggil berulang melalui `setInterval(..., 15000)` untuk auto-refresh grafik setiap 15 detik.

Penjelasan singkat:
- JavaScript berperan sebagai pengatur jadwal auto-refresh.
- `setInterval()` menentukan kapan proses refresh dijalankan.
- AJAX polling menggunakan `fetch()` untuk mengirim request ke server dan mengambil data terbaru.
- Dengan demikian, JavaScript menentukan waktu eksekusi, sementara AJAX polling yang melaksanakan pengambilan data dari server.

Secara singkat, yang digunakan adalah JavaScript + AJAX polling, bukan tool khusus seperti Livewire atau WebSocket.

---

## Catatan styling: avatar dan warna dashboard
- Avatar dengan border:
  - File: `public/assets/css/main.css`
  - Temukan selector:
    ```css
    .header .profile-img img {
      margin: 15px auto;
      display: block;
      width: 120px;
      border: 8px solid color-mix(in srgb, var(--default-color), transparent 85%);
    }
    ```
  - Untuk membuat border terlihat lebih jelas, ubah `border` menjadi:
    ```css
    .header .profile-img img {
      border: 4px solid #149ddd;
      border-radius: 50%;
    }
    ```
  - Ganti `#149ddd` dengan warna yang diinginkan, misalnya `#ff5733`, `#2d8c6d`, atau `#0d6efd`.

- Mengganti warna dashboard:
  - File: `public/assets/css/main.css`
  - Ubah variable CSS di bagian `:root` pada bagian warna global:
    ```css
    :root {
      --background-color: #ffffff;
      --default-color: #272829;
      --heading-color: #050d18;
      --accent-color: #149ddd;
      --surface-color: #ffffff;
      --contrast-color: #ffffff;
    }
    ```
  - `--background-color` mengontrol latar umum halaman.
  - `--accent-color` mengontrol warna tombol, link, dan elemen penting.
  - `--surface-color` mengontrol latar kartu atau box.
  - Untuk tema dashboard gelap, contoh pengaturan:
    ```css
    :root {
      --background-color: #0a101f;
      --surface-color: #121b2e;
      --accent-color: #5ed4ff;
      --default-color: #e8eef8;
      --heading-color: #ffffff;
      --contrast-color: #ffffff;
    }
    ```

- Jika menggunakan Tailwind atau kelas Blade lain, Anda juga bisa mengganti kelas seperti `bg-white` / `text-black` di file Blade, tetapi perubahan global paling mudah dengan variabel CSS di atas.

---

## Integrasi ESP32 — contoh pengiriman log ke web
Bagian ini menunjukkan cara ESP32 (Arduino/ESP32) mengirim data log ke aplikasi web.

1) Endpoint server (sudah ada):
   - `POST /log_fingerprint` → ditangani `App\\Http\\Controllers\\ControllerHome::logFingerprint`
   - Validasi server mengharapkan `finger_id` (integer) dan `status` (string).

2) Contoh payload JSON yang dikirim ESP32:
```
{ "finger_id": 3, "status": "GRANTED" }
```

3) Contoh kode ESP32 (Arduino) — kirim JSON via HTTP POST:
```cpp
#include <WiFi.h>
#include <HTTPClient.h>

const char* ssid = "YOUR_SSID";
const char* password = "YOUR_WIFI_PASSWORD";
const char* serverUrl = "http://192.168.1.100/log_fingerprint"; // ganti dengan alamat server
// 

Anda

void setup() {
  Serial.begin(115200);
  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("\nConnected");
}

void loop() {
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    http.begin(serverUrl);
    http.addHeader("Content-Type", "application/json");

    String payload = "{\"finger_id\":1,\"status\":\"GRANTED\"}";
    int httpCode = http.POST(payload);
    if (httpCode > 0) {
      Serial.printf("POST code: %d\n", httpCode);
      Serial.println(http.getString());
    } else {
      Serial.printf("POST failed, error: %s\n", http.errorToString(httpCode).c_str());
    }
    http.end();
  }
  delay(5000);
}
```

4) Jika butuh autentikasi sederhana dari ESP32:
   - Kirim header `X-API-KEY: your_secret` dan periksa di `logFingerprint()`:
     ```php
     if ($request->header('X-API-KEY') !== env('ESP_API_KEY')) abort(403);
     ```
   - Tambahkan `ESP_API_KEY=your_secret` di file `.env`.

5) Lokasi kode server terkait ESP32:
   - Route: `routes/web.php` (`Route::post('/log_fingerprint', [ControllerHome::class, 'logFingerprint']);`)
   - Handler: `app/Http/Controllers/ControllerHome.php` → `logFingerprint(Request $request)` (validasi + `Aktivitas::create([...])`).

Catatan keamanan:
- Gunakan HTTPS untuk produksi atau tunnel (ngrok) saat demo ke dosen.
- Validasi input di server (sudah ada) dan tambahkan API key jika diperlukan.

---

Jika Anda ingin, saya tambahkan contoh kode ESP32 yang juga mengirim header `X-API-KEY` dan langkah-langkah konfigurasi `.env`.
# Project TA - Ringkasan Perubahan dan Lokasi Kode

Dokumentasi singkat untuk membantu Anda menjelaskan perubahan ketika ditanya dosen.
Isi berikut merangkum fitur baru, file yang diubah/dibuat, cara menjalankan, dan catatan teknis.

---

## Ringkasan fitur tambahan
- Halaman single-page berisi:
  - **Analytics**: grafik jumlah log aktivitas (Chart.js) dengan filter periode: Hari Ini, Minggu Ini, Bulan Ini, Tahun Ini, dan Pilih Tanggal.
  - **Log Aktivitas**: tabel DataTables yang memuat log secara AJAX, dengan auto-refresh dan opsi cetak (print) untuk periode terpilih.
- **Autorefresh** untuk grafik dan tabel (default: aktif, interval 15 detik).
- **Login / Logout**: semua halaman utama dilindungi auth; ada tampilan login yang diperindah dengan animasi.
- **Printable view**: halaman cetak untuk log sesuai filter.
- Seeder menambahkan akun admin (email/password) untuk tes.

## Akun uji (seed)
- Email: `admin@example.com`
- Password: `admin123`

Catatan: `database/seeders/DatabaseSeeder.php` kini membuat user ini (cek idempotensi sebelum membuat duplikat).

---

## File utama yang diubah / ditambahkan
Berikut file penting yang diubah/ditambahkan beserta perannya.

- `routes/web.php` — tambah route untuk API dan auth:
  - `/analytics/data` (GET) → data grafik (labels + counts)
  - `/logs/json` (GET) → data tabel (AJAX DataTables)
  - `/logs/summary` (GET) → ringkasan (total/granted/denied)
  - `/logs/print` (GET) → printable view
  - `/login`, `/logout` untuk autentikasi

- `app/Http/Controllers/ControllerHome.php` — tambah method:
  - `analyticsData(Request $request)`
  - `logsJson(Request $request)`
  - `logsSummary(Request $request)`
  - `logsPrint(Request $request)`
  - `logFingerprint(Request $request)` (terdapat sebelumnya untuk menerima data ESP32)

- `app/Http/Controllers/AuthController.php` — controller sederhana untuk:
  - `showLogin()` (menampilkan form)
  - `login()` (validasi + attempt)
  - `logout()` (POST dengan CSRF)

- Views (blade):
  - `resources/views/layouts/app.blade.php` — tambah section `Analytics` (chart + controls) dan script Chart.js.
  - `resources/views/log/index.blade.php` — refactor ke DataTables AJAX, filter, auto-refresh, tombol cetak.
  - `resources/views/log/print.blade.php` — printable view yang memanggil `window.print()`.
  - `resources/views/auth/login.blade.php` — tampilan login baru dengan efek animasi (card tilt + floating labels + background bubbles).
  - `resources/views/Struktur/navbar.blade.php` — ganti label menu `Resume` → `Analytics`, tambahkan link Login/Logout, dan perbaiki smooth-scroll handler agar tidak mencegah klik logout.

- `database/seeders/DatabaseSeeder.php` — tambahkan pembuatan akun admin (`admin@example.com`) dan penanganan idempotensi.

---

## Cara menjalankan & menguji fitur baru (ringkas)
1. Pastikan environment dan database sudah terkonfigurasi (`.env`).
2. Migrasi & seeder (untuk membuat user uji):

```bash
php artisan migrate
php artisan db:seed
```

3. Jalankan server lokal Laravel (atau gunakan XAMPP):

```bash
php artisan serve
# Buka http://127.0.0.1:8000
```

4. Login dengan akun `admin@example.com` / `admin123`.
5. Buka menu `Analytics` pada navbar — ubah periode, coba pilih `custom` dan set tanggal, grafik akan langsung update.
6. Buka `Log Aktivitas` — tabel akan reload otomatis setiap 15 detik jika `Auto-refresh` aktif. Gunakan tombol `Cetak` untuk mencetak sesuai periode.

---

## Penjelasan singkat bagian penting (untuk menjawab pertanyaan dosen)
- Data analytics: `analyticsData()` mengakumulasi jumlah per hari (SQL `DATE(created_at)` + `GROUP BY`) pada rentang tanggal yang diberikan; mengembalikan JSON `{ labels: [], counts: [] }` yang digunakan Chart.js.
- Tabel log: `logsJson()` mengembalikan list log sesuai filter (limit pada 2000 rows untuk mencegah payload besar), dipakai DataTables client-side.
- Auto-refresh: di sisi klien JS terdapat interval 15000ms yang memanggil endpoint yang sesuai (chart atau logs) jika checkbox Auto-refresh aktif.
- Auth: mekanisme standar Laravel `Auth::attempt()` dipakai di `AuthController@login()`. Logout menggunakan POST untuk CSRF-safe flow.

---

## Di mana menambahkan user baru
- Cara cepat (Tinker):

```bash
php artisan tinker
>>> \App\Models\User::create(['name'=>'Admin2','email'=>'admin2@example.com','password'=>\Illuminate\Support\Facades\Hash::make('pass123')]);
```

- Atau tambahkan di `database/seeders/DatabaseSeeder.php` untuk otomatis pada `db:seed`.

---

## Catatan & saran perbaikan (opsional)
- Untuk data besar, implementasikan server-side pagination di DataTables.
- Grafik dapat ditingkatkan: tambahkan dataset terpisah untuk `GRANTED` vs `DENIED`, atau chart stacked.
- Tambahkan manajemen user (CRUD) di panel admin jika perlu demo tambah/hapus user.

---

## Mapping: dimana kode memproses TANGGAL / BULAN / MINGGU / TAHUN / CUSTOM
Berikut adalah lokasi kode yang menangani pemilahan data berdasarkan periode (hari, minggu, bulan, tahun, custom) — buka file-file ini saat menjelaskan ke dosen.

- Controller (logika server):
  - `app/Http/Controllers/ControllerHome.php` — fungsi-fungsi utama:
    - `analyticsData(Request $request)` — menentukan rentang waktu berdasarkan parameter `range` (`today`, `week`, `month`, `year`, `custom`) dan mengisi `$start` / `$end` dengan `Carbon::today()`, `startOfWeek()`, `startOfMonth()`, `startOfYear()`, atau `Carbon::parse()` untuk `custom`. (lihat fungsi ini di `ControllerHome.php`).
    - Bagian yang mengelompokkan per-hari menggunakan SQL: `select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as cnt'))->groupBy('date')` — ini menghasilkan label tanggal dan jumlah untuk Chart.js.
    - `logsJson(Request $request)` — menerapkan filter rentang pada query logs (`whereDate`, `whereBetween`, `whereMonth` / `whereYear`) sebelum mengembalikan data JSON untuk DataTables.
    - `logsSummary(Request $request)` — menghitung `total`, `granted`, dan `denied` untuk rentang yang sama.

- View / Frontend (kontrol filter & event):
  - `resources/views/layouts/app.blade.php` — bagian `Analytics`:
    - Elemen HTML: `<select id="analytics-range">` (pilihan `today|week|month|year|custom`) serta `<input id="analytics-start">` dan `<input id="analytics-end">` untuk tanggal custom.
    - Script JS: fungsi `fetchAnalytics(range, start, end)` memanggil endpoint `/analytics/data` dengan parameter range/start/end; `loadAndRender()` memanggil fungsi ini dan merender Chart.js. Event listeners pada `#analytics-range`, `#analytics-start`, `#analytics-end` memicu reload otomatis saat user mengubah filter.
  - `resources/views/log/index.blade.php` — bagian `Log Aktivitas`:
    - Elemen filter: `<select id="range">`, `<input id="start">`, `<input id="end">` — dipakai untuk memanggil `/logs/json` dan `/logs/summary`.
    - DataTables AJAX mengirim `range`, `start`, `end` ke `/logs/json` sehingga server mengembalikan baris yang sesuai rentang.

- Printable view:
  - `resources/views/log/print.blade.php` — menerima query params (`range`, `start`, `end`) melalui URL (`/logs/print?range=...`) dan menampilkan tabel yang siap dicetak.

Jika Anda ingin, saya bisa menambahkan cuplikan kode (snippet) di README yang menunjukkan potongan `switch` di `analyticsData()` dan contoh query `whereBetween` supaya lebih mudah menjelaskan kepada dosen.

Jika mau, saya bisa: 1) membuat halaman admin sederhana untuk manajemen user, atau 2) menambahkan dokumentasi singkat per fungsi di tiap file controller. Mana yang mau Anda minta selanjutnya?