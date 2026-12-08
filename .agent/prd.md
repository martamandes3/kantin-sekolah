# Product Requirements Document (PRD)
## Sistem Pemesanan dan Antrean Digital Kantin SMA Maniamas

| Informasi | Keterangan |
|---|---|
| Dokumen sumber | `TUGAS_SRS MARTA_WINDA5.docx` |
| Kode dokumen sumber | SRS-KNT-001 |
| Versi sumber | 0.1 (termasuk revisi CR-001) |
| Tanggal SRS | 14 Oktober 2026 |
| Penyusun | Marta Mandes Pratama dan Winda Yunita |
| Status | Draf PRD berdasarkan SRS |

## 1. Ringkasan Produk
Sistem Pemesanan dan Antrean Digital Kantin SMA Maniamas adalah aplikasi web responsif (*mobile-first*) yang diakses melalui browser pada ponsel. Sistem membantu siswa melihat menu dan ketersediaan, memesan tanpa mengantre, serta memantau status pesanan. Pemilik kantin (Bu Tika) menggunakan sistem untuk menerima pesanan masuk, memperbarui status pesanan, mengelola menu/stok, dan melihat rekap penjualan harian.

## 2. Latar Belakang dan Masalah
Proses pemesanan di Kantin SMA Maniamas saat ini masih manual: siswa datang saat jam istirahat, melihat menu, menyebutkan pesanan langsung, menunggu, lalu membayar. Penjual mencatat pesanan di kertas atau mengingatnya.

Masalah utama yang diselesaikan:
- Antrean panjang dan waktu tunggu lama saat jam istirahat (KB-01).
- Kesalahan pencatatan jumlah, pesanan tertukar, atau terlupakan saat ramai (KB-02).
- Siswa baru mengetahui menu habis setelah mengantre (KB-03).
- Rekap pesanan dan penjualan harian belum tercatat otomatis (KB-04).
- Kekhawatiran pemilik kantin terhadap gangguan internet/sistem serta antarmuka yang rumit.

## 3. Tujuan dan Indikator Keberhasilan
| ID | Kebutuhan Bisnis | Indikator Keberhasilan |
|---|---|---|
| KB-01 | Mengurangi antrean dan waktu tunggu pemesanan pada jam istirahat | Keluhan menunggu lama berkurang minimal 50% dibanding kondisi manual. |
| KB-02 | Mengurangi kesalahan pencatatan, pesanan tertukar, atau terlupakan | Kesalahan pencatatan < 2% dari total pesanan per bulan. |
| KB-03 | Memberi informasi ketersediaan menu yang akurat | Minimal 95% status ketersediaan menu di sistem sesuai kondisi stok sebenarnya. |
| KB-04 | Merapikan pencatatan dan menyediakan rekap penjualan harian | Rekap otomatis tersedia setiap hari operasional; 100% pesanan tercatat dalam rekap. |

## 4. Pengguna dan Hak Akses
### 4.1 Pelanggan / Siswa
- Login atau mendaftar menggunakan Nomor HP / Email dan Password (sesuai revisi CR-001 & Wireframe KA-01).
- Melihat daftar menu, foto, harga, dan label ketersediaan (`Tersedia` / `Habis`).
- Memilih menu, mengatur jumlah, menambahkan catatan pesanan (misal: pedas/tidak pedas), dan melihat total harga otomatis.
- Mengirim pesanan dan menerima konfirmasi beserta nomor antrean dan estimasi waktu selesai.
- Memantau status pesanan (`Diterima` → `Diproses` → `Siap` → `Selesai`) dan pemberitahuan "Pesanan Siap Diambil" secara otomatis.

### 4.2 Pemilik Kantin / Penjual
- Login menggunakan Username / Email dan Password ke dashboard penjual.
- Melihat daftar pesanan baru masuk berisi nomor antrean, nama pelanggan, rincian menu, jumlah, catatan, dan total harga.
- Mengubah status pesanan (`Diproses`, `Siap`, `Selesai`, atau `Dibatalkan`).
- Mengelola menu (tambah/ubah nama, kategori, harga, foto, stok) serta sakelar cepat (*toggle*) status `Tersedia` / `Habis`.
- Melihat rekap penjualan harian (total pendapatan, pesanan selesai, sisa antrean, menu terlaris, dan riwayat transaksi).

## 5. Ruang Lingkup
### 5.1 Termasuk (Versi 1.0)
1. Autentikasi pengguna berbasis peran (`pelanggan` dan `penjual`).
2. Katalog menu dengan pencarian, foto, harga, dan status ketersediaan real-time.
3. Keranjang belanja dengan penghitungan subtotal/total otomatis dan kolom catatan.
4. Konfirmasi pesanan, nomor antrean, dan estimasi waktu selesai.
5. Pemantauan status pesanan dan pembaruan otomatis di halaman status pelanggan.
6. Dashboard penjual untuk mengelola pesanan masuk dan mengubah status pesanan.
7. Pengelolaan menu dan stok satu ketukan (*toggle* tersedia/habis).
8. Rekap penjualan dan riwayat transaksi harian.

### 5.2 Di Luar Ruang Lingkup (Versi 1.0)
- Layanan pengantaran ke kelas/lokasi siswa (pesanan diambil sendiri di konter kantin).
- Pengelolaan stok bahan baku, pembelian bahan, dan pembukuan keuangan lengkap.
- Aplikasi mobile native (sistem berbasis web responsif).
- Integrasi *payment gateway* / pembayaran digital (pembayaran dilakukan tunai langsung di kantin saat pengambilan).
- Notifikasi eksternal via WhatsApp atau Email.
- Integrasi printer struk fisik.

## 6. Kebutuhan Fungsional
| ID | Fitur | Pernyataan Kebutuhan | Prioritas |
|---|---|---|---|
| KF-01 | Autentikasi | Menyediakan login/registrasi pelanggan (No. HP/Email & Password) serta login penjual untuk memisahkan hak akses. | Must |
| KF-02 | Daftar Menu | Menampilkan daftar menu makanan dan minuman lengkap dengan nama, harga, dan foto. | Must |
| KF-03 | Ketersediaan Menu | Menampilkan status ketersediaan setiap menu secara akurat; menu bertanda "Habis" tidak dapat dipesan. | Must |
| KF-04 | Pemesanan | Memungkinkan pelanggan memilih menu, jumlah, dan catatan melalui browser HP tanpa mengantre. | Must |
| KF-05 | Total Harga | Menghitung otomatis dan menampilkan rincian serta total harga sebelum pesanan dikirim. | Must |
| KF-06 | Konfirmasi & Antrean | Menampilkan konfirmasi pesanan berisi rincian, total harga, status, dan nomor antrean. | Must |
| KF-07 | Estimasi Waktu | Menampilkan perkiraan waktu pesanan selesai. | Should |
| KF-08 | Pesanan Masuk | Menampilkan daftar pesanan masuk kepada penjual (nama pelanggan, menu, jumlah, total harga) berurutan. | Must |
| KF-09 | Ubah Status | Memungkinkan penjual memperbarui status pesanan (`Diterima`, `Diproses`, `Siap`, `Selesai`, `Dibatalkan`). | Must |
| KF-10 | Status Pesanan | Menampilkan status terkini pesanan secara otomatis di layar pelanggan. | Must |
| KF-11 | Notifikasi | Memberi tahu pelanggan di halaman status ketika pesanan berubah menjadi "Siap Diambil". | Should |
| KF-12 | Rekap Harian | Menyediakan rekap penjualan harian: total pendapatan, jumlah pesanan selesai, sisa antrean, dan menu terlaris. | Should |
| KF-13 | Kelola Menu | Memungkinkan penjual menambah, mengubah menu (nama, harga, foto, stok), dan mengubah status tersedia/habis. | Must |

## 7. User Stories dan Kriteria Penerimaan
- **US-01 (Login & Lihat Menu):** Pelanggan dapat masuk ke aplikasi dan melihat daftar menu, foto, harga, serta label `Tersedia`/`Habis`. Menu berlabel `Habis` dinonaktifkan tombol tambahnya.
- **US-02 (Membuat Pesanan):** Pelanggan dapat memilih menu, menentukan jumlah, mengisi catatan, melihat total harga otomatis, dan mengirim pesanan.
- **US-03 (Konfirmasi Pesanan):** Setelah pesanan dikirim, pelanggan melihat nomor antrean, rincian item, total harga, status awal `Diterima`, dan estimasi waktu selesai.
- **US-04 (Pantau Status & Notifikasi):** Halaman status pelanggan memperbarui status secara otomatis dan menampilkan pesan "PESANAN SIAP DIAMBIL!" saat penjual mengubah status menjadi `Siap`.
- **US-05 (Rekap Penjualan Harian):** Penjual dapat memilih tanggal untuk melihat total pendapatan, jumlah pesanan selesai, dan peringkat menu terlaris dari pesanan berstatus `Selesai`. Jika kosong, tampilkan "Belum ada penjualan".
- **US-06 (Kelola Menu & Stok):** Penjual dapat menambah/mengubah data menu atau mengubah sakelar ketersediaan. Jika stok = 0, status otomatis berubah menjadi `Habis`.

## 8. Aturan Bisnis & Alur Status
- **Urutan Status Pesanan:** `Diterima` → `Diproses` → `Siap` → `Selesai` (atau `Dibatalkan` jika stok mendadak habis).
- **Perhitungan Harga:** $\text{Subtotal} = \text{jumlah} \times \text{harga satuan}$; $\text{Total Harga} = \sum \text{Subtotal}$. Format mata uang dalam Rupiah (`Rp`).
- **Validasi Menu:** Harga menu harus $> 0$ dan stok $\ge 0$. Jika jumlah pesanan melebihi sisa stok, sistem menolak dan menampilkan sisa stok tersedia.
- **Rekap Penjualan:** Hanya transaksi dengan status `Selesai` yang dihitung dalam total pendapatan dan statistik menu terlaris.
- **Pembayaran:** Tunai langsung di konter kantin saat pesanan diambil.

## 9. Kebutuhan Non-Fungsional
| ID | Kategori | Target / Spesifikasi |
|---|---|---|
| KNF-01 | Kinerja | Halaman login dan daftar menu termuat $\le 3$ detik pada koneksi 4G; pengiriman pesanan $\le 2$ detik. |
| KNF-02 | Keamanan | Password di-hash (bcrypt/Argon2); komunikasi wajib HTTPS; proteksi rute berbasis peran (`pelanggan` vs `penjual`). |
| KNF-03 | Kegunaan | Alur pemesanan pelanggan selesai dalam $\le 5$ langkah dengan antarmuka sederhana. |
| KNF-04 | Aksesibilitas | Memenuhi WCAG 2.1 Level AA: kontras warna memadai, ukuran font mudah dibaca, atribut `alt` pada setiap foto menu. |
| KNF-05 | Kompatibilitas | Responsif *mobile-first* (lebar layar minimum `360px`), kompatibel di Chrome, Firefox, Edge, dan Safari terbaru. |
| KNF-06 | Ketersediaan | Uptime $\ge 99\%$ saat jam operasional; jika koneksi terputus, tampilkan pesan jelas dan pertahankan data keranjang/pesanan. |
| KNF-07 | Skalabilitas | Mampu menangani $\ge 100$ pengguna bersamaan saat jam istirahat tanpa penurunan kinerja signifikan. |
| KNF-08 | Keterpeliharaan | Kode dikelola menggunakan Git dan seluruh endpoint REST API terdokumentasi dengan baik. |
| KNF-09 | Privasi | Mengumpulkan data seminimal mungkin sesuai UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi. |

## 10. Antarmuka & Arsitektur Teknis
- **Arsitektur:** Web responsif (*mobile-first*) dengan komunikasi frontend–backend menggunakan **REST API (JSON)** dan sesi/token autentikasi.
- **Pembaruan Status:** Pembaruan otomatis pada halaman status pesanan pelanggan (polling berkala atau SSE/WebSocket ringan) melalui HTTPS.

## 11. Model Data Konseptual (ERD)
1. **`pengguna`**: `id_pengguna` (PK), `nama`, `login` (no. HP / email / username), `password`, `peran` (`pelanggan` | `penjual`).
2. **`menu`**: `id_menu` (PK), `nama_menu`, `kategori` (`makanan` | `minuman`), `harga`, `foto`, `stok`, `tersedia` (boolean).
3. **`pesanan`**: `id_pesanan` (PK), `nomor_antrean`, `id_pengguna` (FK), `nama_pemesan`, `catatan`, `waktu_pesan`, `total_harga`, `status` (`Diterima` | `Diproses` | `Siap` | `Selesai` | `Dibatalkan`), `estimasi_selesai`.
4. **`detail_pesanan`**: `id_detail` (PK), `id_pesanan` (FK), `id_menu` (FK), `jumlah`, `harga_satuan`, `subtotal`.
5. **`notifikasi`**: `id_notifikasi` (PK), `id_pesanan` (FK), `pesan`, `waktu_kirim`, `sudah_dibaca` (boolean).