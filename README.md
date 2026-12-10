# Sistem Informasi Pengiriman & Logistik — PT Pelita Abadi Trans
**Tugas Besar Pengembangan Aplikasi Web (PAW) · Semester 3 · 2026**  
**Kelompok 07** — Program Studi Sistem Informasi, Universitas Telkom Jakarta

---

## Anggota Kelompok 7
1. Bagas Riyadi (102042500156)
2. Yusuf Abdurrahman (102042500164)
3. Rasya Fachrezzy Ramadhan (102042500046)
4. Akbar Rizqullah (102042500057)
5. Farras Rafif Anggara (102042500004)

---

## Ringkasan Proyek
Aplikasi web berbasis **Laravel & MySQL** untuk mendigitalisasi operasional inti **PT Pelita Abadi Trans** (jasa pengiriman barang & logistik), menggantikan pencatatan buku manual, Excel, dan koordinasi WhatsApp.

### Pemetaan 10 Fitur Wajib Tugas Besar
1. **Login & Manajemen Sesi**: Autentikasi Laravel Session + proteksi route `auth`.
2. **Dua Peran Berbeda (`RoleMiddleware`)**:
   - **Pemilik (`pemilik`)**: Akses penuh seluruh data, kelola pengguna (CRUD Staf/Pemilik), lihat seluruh laporan & ekspor.
   - **Staf (`staf`)**: Input transaksi pengiriman harian, kelola status pengiriman, pantau armada, serta lihat dan tambah pelanggan dan tarif rute.
   - **Pelanggan (Publik / Tanpa Login)**: Cek status resi pengiriman secara real-time di halaman depan (`/tracking`).
3. **CRUD Minimal 3 Data Master**:
   - Data Master **Tarif Rute Pengiriman** (`tarif_rutes`)
   - Data Master **Armada / Kendaraan** (`armadas`)
   - Data Master **Pelanggan / Pengirim** (`pelanggans`)
   - *(Bonus Master untuk Pemilik)*: Data Master **Pengguna Sistem** (`users`)
4. **Alur Transaksi Inti + Status**:
   - Pembuatan resi pengiriman (`pengirimen`), checklist SOP keamanan muatan (mengacu pada JTBD operasional), hingga perubahan status berjenjang (`Menunggu Muat` -> `Dalam Perjalanan` -> `Terkirim` / `Batal`).
5. **Perhitungan Otomatis**:
   - Kalkulasi otomatis `total_biaya = (berat_kg * tarif_per_kg) + biaya_tambahan` saat form diisi (JS live preview) dan divalidasi ulang di backend Controller, serta pembaruan status ketersediaan/kapasitas terpakai armada secara otomatis.
6. **Laporan + Export CSV / PDF (Print-Ready)**:
   - Filter laporan berdasarkan rentang tanggal & status pengiriman, disertai tombol **Export CSV** (download langsung `.csv`) dan **Cetak / Save PDF**.
7. **Pencarian, Filter, dan Urutan (Sorting)**:
   - Tersedia pada daftar transaksi pengiriman & data master (cari nomor resi/nama, filter status, urutkan tanggal/biaya).
8. **Validasi Input & Pesan Error**:
   - Form Request / `$request->validate()` berbahasa Indonesia lengkap dengan `@error` feedback pada setiap input.
9. **Dashboard Ringkas**:
   - Statistik total pengiriman, pendapatan terkonfirmasi, pengiriman aktif, armada tersedia, serta grafik/tabel ringkasan transaksi terbaru.
10. **Tampilan Responsif**:
    - Menggunakan **Blade + Tailwind CSS** yang rapi di layar laptop demo maupun perangkat mobile.

---

## Cara Instalasi Lokal (Laptop Demo)

1. **Pasang dependensi** dari folder proyek dengan PHP 8.2+, ekstensi `pdo_mysql`, dan Composer:
   ```bash
   composer install
   ```
2. **Siapkan `.env`**. Jika file belum ada, salin `.env.example` ke `.env`. Jalankan `php artisan key:generate` jika `APP_KEY` kosong.
3. **Jalankan MySQL**, buat database `db_pelita_abadi_trans` jika belum ada, dan sesuaikan konfigurasi `.env` dengan akun MySQL lokal:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_pelita_abadi_trans
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Isi database demo**. Untuk database baru tanpa tabel, jalankan:
   ```bash
   php artisan migrate --seed
   ```
   Jika semua tabel aplikasi sudah tersedia dan data aplikasi masih kosong, jalankan `php artisan db:seed` untuk membuat akun dan data demo.
5. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Buka browser: `http://127.0.0.1:8000`

---

## Akun Demo (Hasil Seeder)

| Peran | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Pemilik** | `pemilik@pelitaabadi.co.id` | `password123` | Penuh (Dashboard, Transaksi, 3+ Data Master, Kelola Akun, Laporan CSV/PDF) |
| **Staf Operasional** | `staf@pelitaabadi.co.id` | `password123` | Operasional (Dashboard, Transaksi Pengiriman & Update Status, Lihat Master, Tambah Pelanggan dan Tarif Rute) |
| **Pelanggan (Publik)** | *(Tanpa Login)* | - | Cek Resi Publik di `/tracking` (contoh resi: `PAT-20261201-0001`) |
