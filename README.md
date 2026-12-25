# PBO Pertemuan 14 — Design Pattern Dasar (PHP 8)

- **Nama:** Rahmansyah
- **NIM:** 24.24.032255
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa, Ilmu Pengetahuan, dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Analisis Pattern (Lab Sheet)

| No | Masalah | Pattern | Alasan | Dampak |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Pembuatan objek notifikasi tersebar (`email`, `wa`, `sms`) | Factory Method | Memusatkan logika instansiasi berdasarkan jenis | Menambah kanal baru cukup di `NotifikasiFactory` |
| 2 | Rumus nilai akhir berbeda antar kebutuhan | Strategy | Memungkinkan pergantian algoritma saat runtime | Memenuhi prinsip OCP tanpa mengubah kelas `Rapor` |
| 3 | Query/akses data siswa tercampur logika bisnis | Repository | Memisahkan penyimpanan data dari pemanggil | Memudahkan migrasi sumber data dan pengujian |
| 4 | Konfigurasi aplikasi dibaca berulang | Singleton | Menjamin satu instance bersama | Konsistensi konfigurasi tanpa duplikasi objek |
