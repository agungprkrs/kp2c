# Instruksi proyek

- Setiap perubahan tampilan atau struktur UI wajib tetap responsif untuk pengguna mobile.
- Sebelum menyelesaikan perubahan UI, periksa viewport mobile minimal 390x844 dan 360x800.
- Pastikan tidak ada horizontal overflow, konten terpotong, atau elemen saling bertumpuk.
- Gunakan breakpoint mobile yang sudah ada dan tambah breakpoint hanya bila diperlukan.
- Kartu CCTV, header, grafik, tabel, tombol, dan teks harus tetap dapat digunakan pada layar kecil.
- Tabel yang terlalu lebar harus tetap berada dalam area scroll horizontal lokal.
- Jalankan `php artisan test` dan `git diff --check` setelah perubahan UI.
