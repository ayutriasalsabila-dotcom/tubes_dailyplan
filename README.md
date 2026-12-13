# DailyPlan - Laravel 12

Aplikasi manajemen tugas harian dengan login, CRUD tugas, kategori, prioritas, deadline, pencarian, dan filter.

## Anggota Kelompok
- Dinda Siti Nurkamilah 103032400121 
- Ananda Riflah Afifah 103032400047 
- Ayutria Rachmaditha Azka Salsabila 103032400090 
- Putu Ayu Savita Maharani 103032400053 

## Cara menjalankan
1. composer install
2. copy .env.example .env
3. php artisan key:generate
4. Buat database di phpMyAdmin, lalu atur DB_ di .env:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=root
   DB_PASSWORD=
5. php artisan migrate --seed
6. php artisan serve
7. Buka http://127.0.0.1:8000, daftar akun, lalu mulai menambah tugas.

Kebutuhan: PHP 8.3+, Composer, MySQL (XAMPP).
