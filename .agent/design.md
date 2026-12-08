---
version: 1.0
name: Kantin SMA Maniamas Mobile-First UI
description: Antarmuka web responsif mobile-first yang bersih, cerah, kontras tinggi, dan mudah digunakan oleh siswa maupun pemilik kantin.
colors:
    primary: "#16A34A"
    primary-hover: "#15803D"
    secondary: "#64748B"
    tertiary: "#84CC16"
    neutral: "#F8FAFC"
    surface: "#FFFFFF"
    text-primary: "#0F172A"
    text-secondary: "#475569"
    border: "#E2E8F0"
    status-available-bg: "#DCFCE7"
    status-available-text: "#15803D"
    status-soldout-bg: "#F1F5F9"
    status-soldout-text: "#64748B"
    status-danger: "#DC2626"
typography:
    display:
        fontFamily: Plus Jakarta Sans, Inter, sans-serif
        fontSize: 1.5rem
        fontWeight: 700
        letterSpacing: "-0.01em"
    h1:
        fontFamily: Plus Jakarta Sans, Inter, sans-serif
        fontSize: 1.25rem
        fontWeight: 700
    h2:
        fontFamily: Plus Jakarta Sans, Inter, sans-serif
        fontSize: 1.05rem
        fontWeight: 600
    body:
        fontFamily: Inter, sans-serif
        fontSize: 0.925rem
        lineHeight: 1.5
    label:
        fontFamily: Inter, sans-serif
        fontSize: 0.75rem
        fontWeight: 600
rounded:
    sm: 6px
    md: 10px
    lg: 14px
    full: 9999px
spacing:
    sm: 8px
    md: 16px
    lg: 24px
components:
    header-bar:
        backgroundColor: "{colors.primary}"
        textColor: "#FFFFFF"
        padding: 16px
    button-primary:
        backgroundColor: "{colors.primary}"
        textColor: "#FFFFFF"
        rounded: "{rounded.md}"
        padding: 12px 20px
    button-action-ready:
        backgroundColor: "{colors.tertiary}"
        textColor: "#0F172A"
        rounded: "{rounded.md}"
        padding: 12px 20px
    card:
        backgroundColor: "{colors.surface}"
        borderColor: "{colors.border}"
        textColor: "{colors.text-primary}"
        rounded: "{rounded.lg}"
        padding: 16px
---

## Overview

Sistem desain ini mengacu langsung pada wireframe Lampiran C SRS Kantin SMA Maniamas (`Customer View` dan `Merchant/Seller View`). Desain dirancang *mobile-first* (lebar minimum `360px`), sederhana, dan ramah bagi pengguna dengan literasi digital tingkat sedang.

## Colors & Visual Hierarchy

- **Primary (`#16A34A` - Hijau Kantin):** Digunakan untuk *top app bar*, tombol aksi utama (`Masuk`, `+ Tambah`, `Pesan & Bayar di Kantin`, `+ Tambah Menu Baru`), serta tab aktif.
- **Tertiary (`#84CC16` - Hijau Cerah):** Khusus untuk tombol aksi konfirmasi cepat penjual (`Ubah: SIAP DIAMBIL!`).
- **Neutral (`#F8FAFC`) & Surface (`#FFFFFF`):** Latar belakang bersih dengan kartu produk berbatas tegas (`#E2E8F0`) agar foto makanan dan harga mudah terbaca.
- **Badge Status Ketersediaan:**
  - **Tersedia:** Latar `#DCFCE7` dengan teks `#15803D`.
  - **Habis:** Latar `#F1F5F9` dengan teks `#64748B`, kartu sedikit redup, dan tombol tambah dinonaktifkan.

## Typography & Accessibility (WCAG 2.1 AA)

- Menggunakan keluarga font sans-serif modern (**Plus Jakarta Sans** / **Inter**) dengan kontras teks tinggi (`#0F172A` di atas `#FFFFFF`).
- Ukuran tombol dan target sentuh (*touch target*) minimal `44px × 44px` agar mudah ditekan di layar ponsel.
- Setiap foto menu wajib memiliki atribut `alt` yang deskriptif.

## Layout & Wireframe Guidelines

### 1. Tampilan Pelanggan (Customer View)
- **Halaman Login:** Form ringkas (`Nomor HP / Email`, `Password`), tombol penuh warna hijau (`Masuk`), dan tautan daftar/lupa password.
- **Halaman Menu (Beranda):** Header hijau dengan ikon keranjang ber-badge jumlah item, bilah pencarian (`Cari makanan atau minuman...`), daftar kartu menu horizontal (foto persegi di kiri, nama + harga Rp + badge status di tengah, tombol `+ Tambah` di kanan), serta *floating bottom bar* ringkasan keranjang (`1 Item | Rp 15.000 | Lihat Keranjang >`).
- **Keranjang & Konfirmasi:** Daftar item dengan kontrol jumlah (`-` / `+`), tampilan `Subtotal`, kolom input `Catatan (misal: pedas/tidak pedas)`, dan tombol `Pesan & Bayar di Kantin`.
- **Status Pesanan:** Nomor antrean besar (`Pesanan #042`), ikon status visual (centang hijau besar saat siap), teks tegas `PESANAN SIAP DIAMBIL!`, informasi pembaruan otomatis, dan rincian total pembayaran tunai.

### 2. Tampilan Penjual (Seller View)
- **Navigasi Tab:** Dua tab utama yang jelas di bagian atas: `Pesanan Baru` (dengan badge angka) dan `Kelola Menu`, ditambah akses ke `Status Pesanan` dan `Rekap Penjualan`.
- **Kelola Menu:** Daftar menu dilengkapi sakelar (*toggle switch*) hijau satu ketukan untuk mengubah status `Tersedia` / `Habis` secara instan.
- **Status Pesanan Pelanggan:** Kartu pesanan berisi nomor antrean, daftar item, dan satu tombol besar berlabel jelas untuk memajukan status (`Diproses` → `Ubah: SIAP DIAMBIL!` → `Selesai`).
- **Rekap Penjualan:** Navigasi tanggal (`< Hari ini: 27 Okt 2026 >`), kartu metrik besar `Total Pendapatan`, kartu berdampingan `Pesanan Selesai` dan `Sisa Antrean`, daftar peringkat `Pesanan Terlaris`, serta `Riwayat Transaksi`.

## Do's and Don'ts

- **Do** pertahankan alur pemesanan maksimal 5 langkah dari buka menu hingga kirim pesanan.
- **Do** tampilkan umpan balik visual yang jelas saat koneksi internet terputus (pesan error ramah + tombol muat ulang) tanpa menghapus isi keranjang.
- **Don't** gunakan elemen dekoratif berlebihan, warna neon yang menyilaukan, atau tabel rumit pada layar ponsel.