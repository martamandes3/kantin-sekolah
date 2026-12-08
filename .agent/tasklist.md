# Tasklist Kantin SMA Maniamas (SRS-KNT-001)

Progress: 80%

### 1. Project Setup & Configuration
- [x] ✅ Task 1.1 - Inisialisasi Proyek dan Konfigurasi `[Mudah]` (Selesai)
  - Inisialisasi Laravel, pengecekan storage link, dan konfigurasi environment.

### 2. Database & Migration
- [x] ✅ Task 2.1 - Membuat Migration Database `[Sedang]` (Selesai)
  - Membuat migrasi tabel `pengguna`, `menu`, `pesanan`, `detail_pesanan`, dan `notifikasi`.
- [x] ✅ Task 2.2 - Membuat Seeder Data Awal `[Mudah]` (Selesai)
  - Membuat `AdminSeeder` dan `MenuSeeder` untuk data inisial.

### 3. Models & Relationships
- [x] ✅ Task 3.1 - Mendefinisikan Model Eloquent dan Relasi `[Sedang]` (Selesai)
  - Membuat model `Pengguna`, `Menu`, `Pesanan`, `DetailPesanan`, dan `Notifikasi` dengan relasi yang tepat.

### 4. Backend Logic & API
- [x] ✅ Task 4.1 - Membuat AuthController `[Sedang]` (Selesai)
  - Membuat controller untuk autentikasi (login, register pelanggan, logout).
- [x] ✅ Task 4.2 - Konfigurasi Auth Routes `[Mudah]` (Selesai)
  - Mendefinisikan route web untuk autentikasi.
- [x] ✅ Task 4.3 - Membuat UI Auth (Login & Register) `[Sedang]` (Selesai)
  - Membuat tampilan login dan register mengikuti panduan design Zed Dev.
- [x] ✅ Task 4.4 - Membuat Katalog Menu Pelanggan `[Sedang]` (Selesai)
  - Membuat `MenuController`, Route, dan Blade view untuk katalog menu pelanggan.
- [x] ✅ Task 4.5 - Membuat Seller Management Logic `[Tinggi]` (Selesai)
  - Membuat `PenjualController`, Route, dan View untuk dashboard penjual.

### 5. Security
- [ ] Input sanitization, password hashing, roles, validation.

### 6. Frontend & Blade Views (Mobile-first, 360px+)
- [ ] Customer: Login, Catalog, Cart, Status.
- [ ] Seller: Login, Dashboard, Menu Management, Report.

### 7. JavaScript & Realtime Features
- [ ] Dynamic cart logic.
- [ ] Auto-polling status updates.
- [ ] Error handling.

### 8. Additional Features
- [ ] Toast notifications, system messages.

### 9. Cleanup Command & Scheduler
- [ ] Periodic cleanup/scheduler.

### 10. Final Polish & Bug Fixes
- [ ] Flow verification, UI responsiveness, bug fixes.
