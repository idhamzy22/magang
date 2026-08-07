# Repositori Magang - MPDI (Monitoring Peralatan Dan Instrumen)

Repositori ini berisi kumpulan project/aplikasi hasil magang untuk sistem **MPDI (Monitoring Peralatan Dan Instrumen)**. Repositori ini terbagi menjadi beberapa bagian/folder utama:

## Struktur Repositori

*   **`mpdi`** (Tampilan Lama / Data Asli)
    Berisi kode aplikasi web MPDI versi lama dan data asli sistem monitoring.
    
*   **`mpdi_new`** (Tampilan Baru)
    Berisi kode aplikasi web MPDI dengan desain antarmuka (UI) baru yang sedang dikembangkan/diperbarui.
    
*   **`mpdi-backend`** (Backend Proxy & Device Tester)
    Berisi backend berbasis Laravel yang bertindak sebagai:
    - **Proxy Data Channel**: Menghubungkan client (seperti Vue frontend) ke API data channel MPDI utama dengan penanganan sesi otomatis.
    - **Device Tester**: Utilitas untuk mengambil dan menguji pembacaan sensor langsung dari IP perangkat keras via CGI (`cgi-bin/data.cgi`).

*   **`temper6`** (Server Room Temperature Monitor)
    Berisi aplikasi dashboard real-time berbasis web untuk memantau suhu ruangan server CGK secara langsung menggunakan sensor **TEMPerGold USB**. Dilengkapi dengan grafik tren menggunakan Chart.js, visualisasi gauge melingkar, dukungan zona waktu WIB/WITA, serta fitur hot-reload otomatis.

---

*Catatan: Masing-masing folder memiliki penjelasan instalasi dan penggunaan lebih lanjut di dalam `README.md` masing-masing folder.*
