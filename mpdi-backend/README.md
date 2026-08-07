# MPDI Backend Proxy & Device Tester

Repository ini berisi backend berbasis **Laravel** yang berfungsi sebagai proxy data untuk sistem **MPDI (Monitoring Peralatan Dan Instrumen)** dan utilitas untuk menguji pembacaan perangkat secara langsung (CGI).

## Fitur Utama

1. **Proxy Web & API MPDI**
   - Menghubungkan client (misalnya frontend Vue) dengan server MPDI utama (`http://192.168.4.216/mpdi/apps/data_channel/{channel}`).
   - Melewati batasan CORS dengan bertindak sebagai relay.
   - Menggunakan session cookie (`mpdisession`) untuk melakukan autentikasi otomatis terhadap server MPDI.
   - Melakukan parsing otomatis terhadap format data MPDI mentah (berupa bracketed arrays) dan mengonversinya menjadi format JSON float terstruktur.

2. **Direct Device Tester**
   - Mengambil data sensor/instrumen secara langsung dari alamat IP perangkat via protokol HTTP CGI (`/cgi-bin/data.cgi?cmd=current`).
   - Melakukan parsing otomatis terhadap respons mentah berbasis baris teks menjadi array sensor `channel` (misal: S0, S1, S2) dan `value` numerik.

---

## Endpoint API & Web

### 1. Proxy Saluran MPDI (API)
* **URL:** `/api/mpdi-channel/{channel}`
* **Method:** `GET`
* **Deskripsi:** Mengambil data saluran dari server MPDI.
* **Proses Internal:**
  - Mengirimkan request ke `http://192.168.4.216/mpdi/apps/data_channel/{channel}` menggunakan cURL dengan header `X-Requested-With` dan session cookie `mpdisession`.
  - Melakukan pencarian array JSON menggunakan regex pada respons mentah.
  - Memetakan nilai numerik ke tipe data float.

### 2. Proxy Saluran MPDI (Web - Vue Helper)
* **URL:** `/mpdi/data/{channel}`
* **Method:** `GET`
* **Deskripsi:** Digunakan oleh antarmuka Vue untuk mendapatkan respons HTML/data mentah dari server MPDI.
* **Konfigurasi Penting:** Pastikan mengisi variabel `$cookie` dengan nilai cookie `mpdisession` terbaru dari DevTools browser.

### 3. Pengujian Perangkat Langsung (Direct Device Testing)
* **URL:** `/test-device`
* **Method:** `GET`
* **Deskripsi:** Menguji pembacaan data langsung dari IP perangkat keras tanpa melalui antarmuka web MPDI.
* **Proses Internal:**
  - Mengakses `http://{IP_DEVICE}:80/cgi-bin/data.cgi?cmd=current`.
  - Memecah respons baris demi baris dan mengurai spasi untuk memetakan nama sensor (`S{id}`) beserta nilainya (mengabaikan pembacaan bernilai `NaN`).

---

## Persyaratan Sistem

- PHP >= 8.1
- Composer
- Ekstensi PHP: `curl`, `json`, `openssl`, `mbstring`

---

## Cara Instalasi & Penggunaan

1. **Masuk ke folder proyek:**
   ```bash
   cd mpdi-backend
   ```

2. **Instal Dependensi:**
   ```bash
   composer install
   ```

3. **Duplikat & Konfigurasi Environment:**
   Copy file `.env.example` menjadi `.env` dan atur konfigurasi yang diperlukan:
   ```bash
   cp .env.example .env
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Development Server:**
   ```bash
   php artisan serve
   ```
   Aplikasi backend akan berjalan secara default di `http://127.0.0.1:8000`.

---

## Catatan Tambahan

* **Session Cookie:** Dikarenakan server MPDI memerlukan session cookie untuk keamanan akses data channel, pastikan cookie `mpdisession` di dalam berkas controller/routes diperbarui jika sesi autentikasi kedaluwarsa.
* **Konfigurasi IP Perangkat:** Untuk rute `/test-device`, silakan ubah alamat `$ip` dalam `routes/web.php` sesuai dengan alamat IP dari perangkat yang ingin diuji secara real-time.
