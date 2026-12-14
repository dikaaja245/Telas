# 📋 Rencana Pengerjaan Proyek: TELAS
**(Telkom Equipment Leading & Asset System)**

| Informasi Proyek | Detail |
| :--- | :--- |
| **Nama Proyek** | TELAS (Telkom Equipment Leading & Asset System) |
| **Teknologi Utama** | PHP, Framework Laravel, Database Relational (MySQL/PostgreSQL), Blade/Tailwind CSS |
| **Target Pengguna** | Siswa, Guru, Petugas Sarpras/Admin, Kepala Jurusan |
| **Status Saat Ini** | `[x]` Perencanaan &nbsp; `[ ]` Pengembangan &nbsp; `[ ]` Pengujian &nbsp; `[ ]` Selesai |

---

## 🎯 1. Ringkasan & Ruang Lingkup Proyek

### Tujuan Utama
Membangun aplikasi web terpusat berbasis **Laravel** untuk mendigitalisasi peminjaman inventaris sekolah (seperti Laptop Lenovo/Zyrex/Acer/HP/Tesla, Router MikroTik, Access Point TP-Link/Tenda/Mercusys, Network Cable Tester, Keyboard, dll.) guna menggantikan pencatatan buku log manual.

### Batasan Sistem (Scope)
* **Termasuk (In-Scope):** Autentikasi berbasis peran (RBAC), manajemen master barang & stok real-time, katalog & reservasi jadwal peminjaman, alur persetujuan (approval), unggah foto bukti serah terima/pengembalian, notifikasi keterlambatan, log perbaikan aset, dan dasbor rekap laporan.
* **Tidak Termasuk (Out-of-Scope):** Sistem akuntansi/pembelian barang baru, aplikasi mobile native (`.apk`/`.ipa`), dan pelacakan lokasi perangkat berbasis GPS fisik.

---

## 🧩 2. Rincian Modul & Fitur (Feature Breakdown)

Berikut adalah pemecahan fitur yang akan dibangun secara bertahap:

| No | Nama Modul / Fitur | Prioritas | Deskripsi Fungsional | Input & Output |
| :--- | :--- | :--- | :--- | :--- |
| **1** | **Autentikasi & RBAC** | Wajib (P1) | Login multi-peran (*Admin/Sarpras, Guru, Siswa, Kepala Jurusan*) dengan pembatasan hak akses rute (*Middleware*). | **In:** Email/NIS/NIP & Password.<br>**Out:** Redirect ke dasbor sesuai hak akses. |
| **2** | **Manajemen Master Aset** | Wajib (P1) | CRUD data inventaris, kategori, ruangan/lokasi, kode unik barang, stok total, stok tersedia, dan status kondisi. | **In:** Form data aset.<br>**Out:** Data aset tersimpan & tampil di katalog. |
| **3** | **Katalog & Cek Stok** | Wajib (P1) | Halaman pencarian barang, filter kategori, dan kalkulasi ketersediaan unit secara *real-time* berdasarkan tanggal. | **In:** Kata kunci, filter, tanggal pinjam.<br>**Out:** Daftar aset & sisa unit tersedia. |
| **4** | **Transaksi Peminjaman & Reservasi** | Wajib (P1) | Pengajuan peminjaman langsung atau *booking* jadwal mendatang oleh Siswa/Guru, serta verifikasi (Setujui/Tolak) oleh Admin. | **In:** Form pengajuan, keputusan Admin.<br>**Out:** Tiket transaksi dengan status dinamis. |
| **5** | **Serah Terima & Pengembalian** | Wajib (P1) | Konfirmasi pengambilan & pengembalian barang disertai **unggah foto bukti kondisi fisik** awal dan akhir. | **In:** Foto kondisi fisik, catatan cek.<br>**Out:** Update stok otomatis & log kondisi. |
| **6** | **Notifikasi & Status Terlambat** | Tambahan (P2) | Pengecekan otomatis tanggal jatuh tempo pengembalian dan penandaan status *Terlambat* di dasbor. | **In:** Tanggal kembali vs tanggal saat ini.<br>**Out:** Badge peringatan & pengingat. |
| **7** | **Log Pemeliharaan Aset** | Tambahan (P2) | Pencatatan histori perbaikan jika barang dikembalikan dalam kondisi rusak hingga siap digunakan kembali. | **In:** Deskripsi kerusakan & tindakan.<br>**Out:** Status aset berubah (*Perbaikan* $\rightarrow$ *Tersedia*). |
| **8** | **Dasbor & Rekap Laporan** | Wajib (P1) | Ringkasan statistik aset, tren peminjaman, daftar keterlambatan, dan ekspor laporan (PDF/Excel) untuk Kepala Jurusan. | **In:** Filter periode tanggal/kategori.<br>**Out:** Grafik statistik & file laporan. |

---

## 🏗️ 3. Rancangan Teknis Sistem (Laravel Architecture)

### Struktur Database Utama (ERD Plan)
1. `users` — Menyimpan data akun (`id`, `name`, `identifier_number` [NIS/NIP], `email`, `password`, `role` [admin, guru, siswa, kajur]).
2. `categories` — Kategori perangkat (`id`, `name`, `description`).
3. `assets` — Data master barang (`id`, `category_id`, `asset_code`, `name`, `location`, `total_stock`, `available_stock`, `condition` [baik, rusak_ringan, rusak_berat]).
4. `borrowings` — Transaksi peminjaman (`id`, `user_id`, `asset_id`, `quantity`, `borrow_date`, `return_plan_date`, `actual_return_date`, `purpose`, `status` [pending, approved, rejected, borrowed, returned, overdue], `admin_note`).
5. `borrowing_evidences` — Bukti foto serah terima (`id`, `borrowing_id`, `type` [handover, return], `photo_path`, `condition_note`).
6. `maintenance_logs` — Riwayat perbaikan (`id`, `asset_id`, `borrowing_id`, `issue_description`, `repair_action`, `status` [in_progress, resolved], `resolved_at`).

### Arsitektur & Navigasi
* **Arsitektur:** MVC (Model-View-Controller) bawaan Laravel dengan *Service/Action Class* untuk logika validasi stok dan transaksi agar controller tetap bersih.
* **Navigasi Antarmuka:**
  * *Sidebar* dinamis berdasarkan `role` pengguna.
  * *Layout* responsif (mendukung akses via komputer lab maupun smartphone siswa/guru).

---

## 🚀 4. Tahapan Pengerjaan (Development Roadmap)

Gunakan daftar periksa (*checklist*) di bawah ini untuk memantau progres dari awal hingga akhir:

### Fase 1: Project Setup & Inisialisasi
- [ ] Inisialisasi proyek Laravel baru & setup Git repository.
- [ ] Konfigurasi file `.env` (koneksi database, timezone `Asia/Jakarta`, storage link `php artisan storage:link`).
- [ ] Instalasi starter kit autentikasi (Laravel Breeze / Jetstream) & setup Tailwind CSS.
- [ ] Konfigurasi *Middleware* untuk pemisahan hak akses (`Admin`, `Guru`, `Siswa`, `Kepala Jurusan`).

### Fase 2: Perancangan Database & Struktur Dasar
- [ ] Membuat file *Migration* untuk seluruh tabel (`users`, `categories`, `assets`, `borrowings`, `borrowing_evidences`, `maintenance_logs`).
- [ ] Membuat *Model* dan mendefinisikan relasi Eloquent (`hasMany`, `belongsTo`).
- [ ] Membuat *Database Seeder* (akun dummy tiap peran & data awal inventaris seperti Laptop, Router MikroTik, TP-Link, dll.).
- [ ] Menyusun *Master Layout* UI (Navbar, Sidebar dinamis, komponen Alert/Toast).

### Fase 3: Pengembangan Fitur Inti (Core Features)
- [ ] **Modul Inventaris:** CRUD Kategori dan Data Aset (Admin/Sarpras).
- [ ] **Modul Katalog:** Tampilan daftar aset untuk Siswa/Guru lengkap dengan fitur pencarian, filter kategori, dan indikator stok.
- [ ] **Modul Pengajuan Peminjaman:** Form pengajuan pinjam & reservasi tanggal + validasi agar tidak melebihi stok tersedia (*prevent double-booking*).
- [ ] **Modul Verifikasi:** Halaman persetujuan/penolakan pengajuan oleh Admin beserta alasan penolakan.

### Fase 4: Alur Serah Terima, Pengembalian & Fitur Pendukung
- [ ] **Serah Terima Barang:** Fitur konfirmasi barang diambil + form unggah foto kondisi awal (mengurangi `available_stock`).
- [ ] **Pengembalian Barang:** Fitur konfirmasi barang kembali + unggah foto kondisi akhir (menambah `available_stock` jika kondisi baik).
- [ ] **Sistem Keterlambatan:** Logika pengecekan jatuh tempo otomatis (menandai transaksi `overdue` jika melewati `return_plan_date`).
- [ ] **Log Pemeliharaan:** Form pencatatan perbaikan jika barang dikembalikan dalam keadaan rusak.

### Fase 5: Dasbor Laporan & Integrasi Akhir
- [ ] Membangun Dasbor Admin (statistik stok, pinjaman aktif, barang terlambat).
- [ ] Membangun Dasbor Kepala Jurusan (ringkasan utilisasi aset & riwayat kerusakan).
- [ ] Fitur ekspor rekap laporan peminjaman & kondisi aset ke format PDF / Excel.
- [ ] *Refactoring* kode, optimasi query database (*Eager Loading* untuk mencegah masalah N+1), dan perapian tampilan mobile.

---

## 🧪 5. Rencana Pengujian & Validasi (Testing Plan)

Pastikan seluruh skenario berikut lulus uji sebelum aplikasi dirilis:

| No | Skenario Pengujian | Kondisi / Input | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- | :--- |
| 1 | **Hak Akses Pengguna (RBAC)** | Siswa mencoba mengakses URL `/admin/assets/create`. | Sistem menolak akses (Error `403 Forbidden`) atau mengarahkan kembali ke dasbor siswa. | `[ ]` Lulus |
| 2 | **Validasi Stok & Anti Double-Booking** | Stok Router MikroTik sisa 1, lalu 2 siswa mengajukan pinjam di tanggal yang sama. | Hanya 1 yang dapat disetujui; pengajuan kedua ditolak otomatis karena stok tidak mencukupi. | `[ ]` Lulus |
| 3 | **Alur Serah Terima & Foto** | Admin mengonfirmasi serah terima tanpa mengunggah foto kondisi barang. | Sistem menampilkan pesan validasi bahwa foto kondisi awal wajib diunggah. | `[ ]` Lulus |
| 4 | **Pengembalian Barang Rusak** | Barang dikembalikan dengan status kondisi "Rusak Ringan". | Transaksi selesai, tetapi stok tersedia **tidak** bertambah dan aset masuk ke daftar pemeliharaan. | `[ ]` Lulus |
| 5 | **Deteksi Keterlambatan** | Tanggal pengembalian melewati `return_plan_date` dan status masih dipinjam. | Status transaksi otomatis berubah menjadi `Terlambat` dan muncul di peringatan dasbor. | `[ ]` Lulus |

---

## 🏁 6. Penyelesaian & Deployment (Finalization)

- [ ] **Finalisasi Kode:** Menghapus data dummy pengujian, mematikan `APP_DEBUG=false` di `.env` produksi.
- [ ] **Dokumentasi Singkat:** Membuat panduan penggunaan singkat (User Manual) untuk Siswa/Guru dan Admin Sarpras.
- [ ] **Deployment:** Unggah aplikasi ke server lokal sekolah atau hosting/VPS dan pastikan akses jaringan berjalan lancar.
- [ ] **Serah Terima:** Demo aplikasi kepada petugas Sarpras dan Kepala Jurusan.