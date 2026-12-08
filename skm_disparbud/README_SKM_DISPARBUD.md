SKM - DISPARBUD (Laravel 12)

Instruksi singkat menjalankan aplikasi lokal:

1. Salin file `.env.example` menjadi `.env` dan atur koneksi database MySQL.
2. Jalankan composer install:

    composer install

3. Generate app key:

    php artisan key:generate

4. Jalankan migrasi dan seeder:

    php artisan migrate
    php artisan db:seed

5. Jalankan server:

    php artisan serve

Admin default:

- email: admin@disparbud.test
- password: password

Catatan:

- UI menggunakan Tailwind via CDN untuk kecepatan setup.
- Grafik menggunakan Chart.js (CDN).
- Untuk fitur export PDF/Excel, disarankan menambahkan package seperti `barryvdh/laravel-dompdf` dan `maatwebsite/excel`.
