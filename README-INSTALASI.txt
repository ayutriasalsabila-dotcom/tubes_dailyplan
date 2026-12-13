DAILYPLAN - SOURCE CODE LARAVEL 12
==================================

PENTING
Folder ini berisi source code tambahan untuk project Laravel 12. Folder vendor tidak disertakan. Jangan menaruh folder ini sebagai project Laravel yang berdiri sendiri.

A. PERSIAPAN
1. Pastikan PHP 8.2 atau lebih baru dan Composer sudah terpasang.
2. Pastikan MySQL XAMPP berjalan.
3. Buat project Laravel 12 baru:
   composer create-project laravel/laravel:^12.0 dailyplan
4. Masuk ke project:
   cd dailyplan
5. Ekstrak ZIP ini. Salin folder app, database, resources, routes, dan public ke folder dailyplan. Pilih Replace/Overwrite jika diminta.

B. DATABASE
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Buat database baru bernama: dailyplan_db
3. Buka file .env pada project Laravel dan atur:
   APP_NAME=DailyPlan
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=dailyplan_db
   DB_USERNAME=root
   DB_PASSWORD=
   (Jika MySQL kamu memakai password, isi DB_PASSWORD sesuai password tersebut.)

C. JALANKAN APLIKASI
Jalankan perintah berikut dari terminal di folder project Laravel:
   php artisan config:clear
   php artisan migrate --seed
   php artisan serve

Buka: http://127.0.0.1:8000
Daftar akun baru, lalu masuk dan mulai tambahkan tugas.

D. FITUR YANG TERSEDIA
- Registrasi, login, logout, dan session authentication Laravel.
- Dashboard ringkasan total tugas, belum selesai, dan selesai.
- Tambah, lihat, edit, dan hapus tugas (CRUD).
- Kategori Studi, Pekerjaan, Pribadi, dan Lainnya.
- Deadline, prioritas rendah/sedang/tinggi, dan status tugas.
- Tandai tugas selesai atau belum selesai.
- Pencarian tugas dan filter status/kategori.
- Data tugas tiap pengguna dibatasi berdasarkan akun yang sedang login.

E. CATATAN
- Source ini ditujukan sebagai implementasi awal tugas kuliah dan perlu diuji di laptop sebelum dikumpulkan.
- Project Laravel inti (vendor) diinstal melalui Composer, bukan disertakan di ZIP.
- Jika port MySQL XAMPP bukan 3306, sesuaikan DB_PORT pada .env.
- Migration users bawaan Laravel 12 tetap digunakan. Migration ZIP ini menambahkan tabel categories dan tasks.
