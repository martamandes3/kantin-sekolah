# Task Instruction untuk OpenCode

**Proyek:** Sistem Pemesanan dan Antrean Digital Kantin SMA Maniamas (`SRS-KNT-001`)

Saya telah menyimpan:
- Spesifikasi lengkap produk → `.agents/prd.md`
- Panduan Design & UI/UX → `.agents/design.md`

## Instruksi Utama

1. **Selalu baca dan ikuti** kedua file `.agents/prd.md` dan `.agents/design.md` sebelum mengerjakan kode atau antarmuka.
2. Ikuti panduan desain di `.agents/design.md` secara ketat (palet hijau `#16A34A`, pendekatan *mobile-first* min-width `360px`, kontras WCAG 2.1 AA, dan tata letak sesuai wireframe).
3. Pastikan seluruh aturan bisnis di `.agents/prd.md` terpenuhi (urutan status `Diterima → Diproses → Siap → Selesai`, pemblokiran item `Habis`, penghitungan total otomatis, dan rekap penjualan hanya dari pesanan `Selesai`).
4. Kerjakan task secara bertahap dan rapi.

---

## Struktur Task Checklist

Gunakan struktur kategori berikut di dalam `.agents/tasklist.md`:

### 1. Project Setup & Configuration
- Inisialisasi proyek Laravel, konfigurasi environment, penyimpanan foto menu (`storage:link`), dan aset frontend (Tailwind CSS / Vite).

### 2. Database & Migration
- Membuat tabel sesuai ERD: `pengguna` (peran `pelanggan` & `penjual`), `menu`, `pesanan`, `detail_pesanan`, dan `notifikasi`.
- Membuat seeder data awal menu kantin (Nasi Goreng, Mie Goreng, Nasi Kuning, Ayam Geprek, Es Teh, Es Jeruk, Es Cokelat, Air Mineral) dan akun penjual (Bu Tika).

### 3. Models & Relationships
- Model `Pengguna`, `Menu`, `Pesanan`, `DetailPesanan`, dan `Notifikasi` lengkap dengan relasi Eloquent, casting tipe data, dan helper perhitungan subtotal/status.

### 4. Backend Logic & REST API (JSON)
- Endpoint Autentikasi (`login`, `register` pelanggan, `logout`) berbasis sesi/token.
- Endpoint Pelanggan: daftar & pencarian menu, validasi stok & buat pesanan, lihat detail & status pesanan.
- Endpoint Penjual: daftar pesanan masuk berurutan, ubah status pesanan (`Diterima`, `Diproses`, `Siap`, `Selesai`, `Dibatalkan`), CRUD menu & *toggle* ketersediaan satu ketukan, serta rekap penjualan harian (pendapatan, pesanan selesai, sisa antrean, menu terlaris).

### 5. Security & Data Protection
- Hashing password, proteksi CSRF, sanitasi input, validasi server-side (harga $> 0$, stok $\ge 0$), serta middleware pembatasan akses berbasis peran (`pelanggan` vs `penjual`).

### 6. Frontend & Blade Views (Ikuti `design.md`)
- Layout utama *mobile-first* (`360px+`) dengan warna `#16A34A` dan `#F8FAFC`.
- Halaman Pelanggan: Login/Daftar, Katalog Menu + Search + Floating Cart Bar, Keranjang & Catatan Pesanan, dan Halaman Status Pesanan (`Pesanan #XXX`).
- Halaman Penjual: Login Penjual, Dashboard Pesanan Masuk & Ubah Status, Kelola Menu (dengan *toggle* Tersedia/Habis), dan Rekap Penjualan Harian.

### 7. JavaScript & Pembaruan Status Otomatis
- Interaksi keranjang belanja dinamis (tambah/kurang item, kalkulasi total real-time, penyimpanan sementara di `localStorage` agar aman jika koneksi terputus).
- Pembaruan status otomatis (*auto-polling* JSON) pada halaman status pelanggan untuk menampilkan banner "PESANAN SIAP DIAMBIL!" tanpa perlu refresh manual.
- Penanganan error jaringan dengan pesan ramah dan tombol "Muat Ulang".

### 8. Final Polish & Pengujian Penerimaan (UAT)
- Verifikasi alur pemesanan pelanggan ($\le 5$ langkah), uji kelola menu & rekap penjual, pengecekan responsivitas layar `360px`, dan perbaikan bug.

---

## Aturan Wajib Update Tasklist (PENTING!)

Setiap kali selesai mengerjakan **satu task** atau **satu grup task**, kamu **WAJIB** melakukan langkah berikut **sebelum** melapor ke saya:

1. Update file `.agents/tasklist.md`
2. Tandai task yang selesai dengan `[x]`
3. Tambahkan emoji ✅ di depan task
4. Update progress keseluruhan proyek (contoh: `Progress: 35%`)
5. Tambahkan catatan singkat di bawah task yang selesai (file apa yang dibuat/diubah)

**Contoh format:**

```markdown
- [x] ✅ Task 2.3 - Membuat Migration Tabel Pesanan dan Detail Pesanan `[Sedang]` (Selesai)
  - Membuat file `database/migrations/2026_10_15_000003_create_pesanan_table.php`