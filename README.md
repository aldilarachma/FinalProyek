# Sistem Informasi Perpustakaan Digital UIN Gusdur

Project tugas akhir praktikum pemrograman web Laravel 12 dengan antarmuka modern menggunakan Tailwind CSS.

---

## 🚀 Fitur Utama & Kepatuhan Tugas

### 📦 Tugas 1: Fitur Pengembalian Buku & Denda (40%)
- **Pengembalian Mandiri**: Tombol "Kembalikan Buku" dinamis di halaman detail transaksi.
- **Kalkulasi Denda Otomatis**: Sistem menghitung otomatis denda keterlambatan sebesar **Rp 5.000 / hari**.
- **Stok Terintegrasi**: Stok buku otomatis bertambah (+1) saat buku dikembalikan tepat waktu maupun terlambat.

### 📊 Tugas 2: Laporan Transaksi Komprehensif (30%)
- **Filter Fleksibel**: Penyaringan data berdasarkan rentang tanggal pinjam, status transaksi (Semua, Dipinjam, Dikembalikan), dan anggota perpustakaan.
- **Statistik Laporan**: Menampilkan total transaksi dan akumulasi denda secara dinamis berdasarkan hasil pencarian.
- **Ekspor Dokumen**: Tombol unduh laporan resmi berformat PDF.

### 🔔 Tugas 3: Notifikasi & Deteksi Keterlambatan (30%)
- **Dashboard Widget**:
  - Statistik Card khusus **"Buku Terlambat"** dengan indikator border merah.
  - Widget list **"Anggota Terlambat"** yang mendeteksi anggota yang belum mengembalikan buku beserta jumlah hari keterlambatan.
- **Badge Status di Transaksi**: Badge merah bertuliskan **"Terlambat X Hari"** pada baris transaksi di tabel utama.
- **Peringatan Detail**: Banner merah peringatan keterlambatan di halaman detail transaksi.

---

## 🛠️ Langkah Instalasi Lokal

1. **Clone repositori**:
   ```bash
   git clone <link-repository-github-anda>
   cd perpustakaan
   ```

2. **Install dependensi PHP & JS**:
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**:
   Salin file `.env.example` menjadi `.env`, lalu sesuaikan kredensial database Anda.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Jalankan Migrasi Database**:
   ```bash
   php artisan migrate
   ```

5. **Kompilasi Aset Tailwind CSS**:
   ```bash
   npm run build
   ```

6. **Jalankan Web Server**:
   ```bash
   php artisan serve
   ```
   Buka aplikasi di browser melalui url: `http://localhost:8000`.

---

## 📸 Dokumentasi Screenshot Aplikasi
*(Simpan seluruh file screenshot Anda di dalam folder `screenshots/` pada root project dengan nama file yang sesuai agar tampil di bawah ini)*

### 1. Dashboard Utama & Widget Terlambat
Tampilan Dashboard dengan 5 Card statistik dan list detail anggota yang terlambat mengembalikan buku.
![Dashboard Utama](screenshots/1_dashboard.png)

### 2. Katalog Buku (Desain Checkbox Bulat & Card Highlight)
Tampilan daftar buku dengan background gradasi, custom checkbox bulat, dan highlight biru saat dicentang.
![Katalog Buku](screenshots/2_katalog_buku.png)

### 3. Daftar Transaksi & Badge Keterlambatan
Tabel riwayat peminjaman dengan badge merah bertuliskan "Terlambat X hari".
![Daftar Transaksi](screenshots/3_daftar_transaksi.png)

### 4. Detail Transaksi & Warning Denda
Tampilan detail transaksi peminjaman lengkap dengan banner peringatan denda keterlambatan dan tombol pengembalian buku.
![Detail Transaksi](screenshots/4_detail_transaksi.png)

### 5. Halaman Laporan Transaksi & Filter
Halaman laporan pencarian berdasarkan tanggal, status, dan anggota dengan akumulasi total denda.
![Laporan Transaksi](screenshots/5_laporan_transaksi.png)

### 6. File Hasil Export PDF Laporan
Tampilan cetak dokumen resmi laporan transaksi format PDF.
![Laporan PDF](screenshots/6_laporan_pdf_1.png)

---

## 🎓 Kredensial Pengembang
- **Nama**: Admin Perpustakaan
- **Email**: admin@perpustakaan.com
- **Password**: password123
- **Instansi**: Universitas Islam Negeri KH Abdurrahman Wahid Pekalongan (UIN Gusdur)
