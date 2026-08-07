# MPDI — Monitoring & Protection Device Interface

Repositori ini berisi kode sumber untuk sistem **MPDI (Monitoring & Protection Device Interface)**. Sistem ini dirancang untuk memantau parameter lingkungan secara real-time pada infrastruktur kritis perusahaan (seperti *Cold Storage*, *Cold Room*, dan ruang penyimpanan sensitif lainnya) guna mencegah kegagalan operasional akibat perubahan suhu atau parameter lingkungan yang ekstrem.

Proyek di dalam repositori ini terbagi menjadi dua folder utama:
1. **`mpdi`**: Implementasi sistem monitoring berbasis web menggunakan PHP (CodeIgniter). Folder ini mencakup logika pengolahan data mentah dari perangkat, pengaturan tata letak saluran sensor (*layout channel*), manajemen perangkat terdaftar, pencatatan log harian, serta modul otomatisasi notifikasi peringatan email (*alert dispatch*).
2. **`mpdi_new`**: Pembangunan ulang (rewrite) dashboard pemantauan antarmuka pengguna berbasis teknologi frontend modern. Proyek ini dibangun menggunakan **Vue 3**, **Vite**, **TypeScript**, dan **Ant Design Vue** untuk memberikan visualisasi status sensor yang lebih interaktif, responsif, dan real-time.

---

## 🔒 Pemberitahuan Privasi & Keamanan (Proprietary Notice)

Proyek ini merupakan perangkat lunak berpemilik (*proprietary software*) yang dikembangkan untuk kebutuhan operasional internal perusahaan. Seluruh kode sumber, konfigurasi, log, dan skema di dalamnya bersifat rahasia dan dilindungi oleh kebijakan privasi perusahaan.

Oleh karena itu:
- **Tidak ada instruksi instalasi lokal, perintah kloning publik, atau skrip konfigurasi database** yang disediakan dalam dokumen ini guna menjaga batas keamanan operasional perusahaan.
- Akses ke server produksi dan database monitoring hanya diperbolehkan melalui jaringan internal perusahaan (*Intranet*) dan memerlukan kredensial khusus yang dikelola secara terpusat.
- Dilarang keras menyebarluaskan, memodifikasi untuk kepentingan komersial di luar perusahaan, atau mempublikasikan konfigurasi internal dari sistem ini.

---

## 📊 Ikhtisar Sistem & Fitur Utama

Sistem MPDI bekerja sebagai perantara untuk membaca data dari sensor hardware (seperti sensor temperatur dan kelembapan) yang terhubung ke jaringan lokal perusahaan:

- **Pengumpulan & Pemantauan Data**: Sistem secara aktif membaca status sensor dari perangkat hardware terdaftar menggunakan konfigurasi host IP dan port komunikasi.
- **Visualisasi Dinamis**: Menampilkan status real-time melalui tata letak tabel (*table layout*) dan penataan komponen saluran (*channel index*) yang interaktif.
- **Log & Riwayat**: Mencatat setiap perubahan data sensor dalam format log terstruktur yang disimpan secara berkala untuk keperluan audit dan analisis tren.
- **Modul Peringatan Otomatis (Email Alert)**: Jika data sensor melebihi ambang batas aman yang ditentukan, sistem akan otomatis mengirimkan email pemberitahuan peringatan ke daftar penerima terdaftar dan mencatat aktivitas tersebut ke dalam log email.
