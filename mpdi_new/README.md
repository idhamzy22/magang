# MPDI Monitoring System Dashboard

Dashboard monitoring dan administrasi sistem **MPDI (Monitoring & Protection Device Interface)**. Aplikasi frontend ini dibangun di atas boilerplate framework **Vue Vben Admin** menggunakan **Vue 3**, **Vite**, **TypeScript**, **Ant Design Vue**, dan **TailwindCSS**.

---

## 🚀 Fitur Utama

- **Status Overview (Monitoring Sensor)**
  - Menampilkan data status sensor secara real-time (Layout Channel ID, host, port, channel index, device status, value, dan indikator warna status).
- **Pengaturan & Konfigurasi**
  - Pengelolaan tata letak (layout), grup, serta perangkat MPDI.
  - Pengaturan daftar penerima notifikasi email.
- **Monitoring Email Alerts**
  - Menampilkan riwayat log pengiriman email peringatan/alert dari sistem.
- **UI Responsif & Modern**
  - Berbasis Ant Design Vue yang bersih dan responsif, lengkap dengan dukungan multi-bahasa, tema kustom, dan autentikasi.

---

## 📁 Struktur Project Utama

- `apps/web-antd` – Aplikasi utama menggunakan UI Ant Design Vue.
  - `src/views/mpdi/` – Berisi view tabel monitoring sensor MPDI (`table-mpdi1.vue`).
  - `src/views/dashboard/` – Halaman dashboard pendukung (Workspace, email logs, settings, analytics).
  - `src/api/` – Endpoint API & mapping data sensor (`mpdi.ts`, `mpdi-email.ts`, `device.ts`, dsb.) untuk integrasi ke backend.
- `packages/` – Package internal pendukung core framework Vben.

---

## 🛠️ Panduan Instalasi & Penggunaan

### Prasyarat
- Node.js (versi terbaru direkomendasikan)
- PNPM (sebagai package manager)

### 1. Instalasi Dependensi
Jalankan perintah berikut di root folder `mpdi_new`:
```bash
pnpm install
```

### 2. Menjalankan Aplikasi di Mode Development
Untuk menjalankan dev server lokal:
```bash
pnpm dev
```
Buka browser pada alamat yang tertera (biasanya `http://localhost:5173`).

### 3. Build untuk Produksi
Untuk melakukan build proyek ke berkas siap deploy:
```bash
pnpm build
```
Berkas hasil build akan berada di dalam folder `dist`.
