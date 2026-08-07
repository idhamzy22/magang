# 🌡️ TEMPER6 — Server Room Temperature Monitor

**TEMPER6** adalah aplikasi dashboard berbasis web modern untuk memantau suhu ruangan server secara real-time. Aplikasi ini dirancang khusus untuk memonitor **Server Room CGK** guna memastikan suhu perangkat server tetap dalam batas aman dan mencegah terjadinya *overheating*.

---

## 🚀 Fitur Utama

- 📉 **Grafik Tren Real-Time**: Visualisasi data suhu menggunakan **Chart.js** secara langsung untuk memantau fluktuasi suhu dari waktu ke waktu.
- ⭕ **Gauge Ring Animasi**: Indikator visual melingkar yang dinamis dan interaktif untuk menunjukkan suhu sensor saat ini.
- 🕒 **Dukungan Dual-Timezone**: Menampilkan waktu dalam format **WIB (Waktu Indonesia Barat)** dan **WITA (Waktu Indonesia Tengah)** untuk kemudahan monitoring operasional.
- 🔄 **Fitur Auto-Reload Dinamis**: Dilengkapi dengan `version_check.php` yang memantau perubahan file (`index.php`, `script.js`, `style.css`) menggunakan *MD5 hashing* dan otomatis memuat ulang (*hot-reload*) halaman jika ada pembaruan kode.
- 🛡️ **Keamanan Tingkat Tinggi**: Menerapkan kebijakan keamanan *defense-in-depth* melalui *headers* keamanan HTTP seperti `Content-Security-Policy` (CSP), `X-Content-Type-Options`, dan `X-Frame-Options` guna mencegah serangan injeksi.

---

## 🛠️ Arsitektur & Struktur Berkas

Proyek ini dibangun menggunakan arsitektur yang sangat ringan dan efisien menggunakan PHP native dan JavaScript murni (Vanilla JS):

*   📄 **[index.php](file:///root/perkuliahan/magang/temper6/index.php)**: Kerangka utama dashboard, dilengkapi dengan penanganan *security headers* dan *cache-busting* otomatis untuk stylesheet.
*   ⚙️ **[data_fetcher.php](file:///root/perkuliahan/magang/temper6/data_fetcher.php)**: Mengambil data mentah dari sensor **TEMPerGold USB** melalui URL jaringan lokal (`http://192.168.4.208`), melakukan *parsing* baris log terakhir, dan mengembalikan data dalam format JSON yang bersih.
*   🔄 **[version_check.php](file:///root/perkuliahan/magang/temper6/version_check.php)**: Pengawas file (*file watcher*) berbasis MD5 yang mendeteksi perubahan kode untuk memicu auto-refresh pada peramban TV/Monitor di lokasi.
*   🎨 **[style.css](file:///root/perkuliahan/magang/temper6/style.css)**: Desain antarmuka gelap (*dark mode*) yang modern dengan sentuhan efek *glassmorphism*, tata letak responsif menggunakan CSS Grid & Flexbox, serta indikator LED berkedip.
*   💻 **[script.js](file:///root/perkuliahan/magang/temper6/script.js)**: Logika *frontend* yang bertugas memperbarui UI secara berkala, melakukan *rendering* grafik, memicu pembaruan gauge, dan memeriksa pembaruan berkas dari `version_check.php`.

---

## 🔌 Cara Kerja Integrasi Sensor

Dashboard ini terhubung dengan sensor suhu **TEMPerGold** yang menulis log ke format teks biasa di web server lokal:
1. Sensor mencatat suhu ke format: `2026-02-25 06:00:03,23.38°C`
2. `data_fetcher.php` membaca baris terakhir file log tersebut secara asinkron.
3. Nilai suhu di-*parse* ke bentuk angka desimal bersih (`23.38`) dan dikirimkan ke *frontend*.
4. Dashboard memperbarui tampilan grafik dan gauge secara real-time.

---

## ⚙️ Persyaratan Sistem

- **Web Server**: Apache / Nginx / PHP Built-in Server.
- **PHP**: Versi 7.4 ke atas.
- **Koneksi Jaringan**: Akses ke IP lokal sensor (`192.168.4.208`) untuk mengambil data temperatur aktual.

---

## 🧑‍💻 Cara Menjalankan Secara Lokal

1. Clone repositori ini ke direktori web server Anda (misal `htdocs` atau `/var/www/html`):
   ```bash
   git clone git@github.com:idhamzy22/temper6.git
   ```
2. Jalankan PHP Built-in Server untuk uji coba cepat:
   ```bash
   php -S localhost:8000
   ```
3. Buka peramban dan akses:
   ```
   http://localhost:8000
   ```
