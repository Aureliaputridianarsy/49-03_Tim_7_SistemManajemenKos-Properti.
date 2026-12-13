# Sistem Manajemen Kos & Properti

Tugas Besar PAW - Kelompok 7 (SI-49-03), dibangun dengan Laravel.

## Modul Terintegrasi
- **Master Kamar**: Katalog publik kamar kos (landing page & detail kamar) serta manajemen tipe, ukuran, harga sewa, dan fasilitas kamar.
- **Data Penghuni**: Pengelolaan data penghuni kos, nomor KTP, pekerjaan, nomor kamar, dan kontak darurat.
- **Housekeeper**: Pengelolaan data staf kebersihan, shift kerja (pagi/siang/malam), area penanganan, dan tugas harian.
- **Inventaris Aset**: Manajemen aset dan fasilitas kos dilengkapi role-based access control (Admin, Staff, Penyewa).

## Cara Menjalankan (Lokal)

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

## Akun Uji Default

- **Admin**: `admin@kos.com` / `password`
- **Staff**: `staff@kos.com` / `password`
- **Penyewa**: `penyewa@kos.com` / `password`
