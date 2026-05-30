PROJECT: Web Berita Laravel 12 - CRUD Pertemuan 15
Fitur sudah dibuat:
1. Login/Register sederhana.
2. CRUD Kategori.
3. CRUD Tag.
4. CRUD Berita dengan upload gambar maksimal 2MB.
5. Relasi Article <-> Tag Many-to-Many melalui tabel article_tag.
6. Relasi User -> Profile One-to-One.
7. Dashboard admin menampilkan thumbnail, kategori, tag, penulis, dan bio.
8. Halaman publik /berita/{slug} untuk tugas mandiri.
9. Gambar fisik dihapus saat berita dihapus.

CARA MENJALANKAN DI LARAGON / VS CODE:
1. Extract ZIP ke C:\laragon\www\web-berita-laravel12-crud2-final
2. Buka folder project di VS Code.
3. Jalankan terminal:
   composer install
4. Copy file env:
   copy .env.example .env
5. Generate key:
   php artisan key:generate
6. Buat database MySQL bernama:
   web_berita_laravel12
7. Sesuaikan .env jika perlu:
   DB_DATABASE=web_berita_laravel12
   DB_USERNAME=root
   DB_PASSWORD=
8. Jalankan migrasi dan seeder:
   php artisan migrate --seed
9. Buat symbolic link storage:
   php artisan storage:link
10. Jalankan server:
   php artisan serve
11. Buka browser:
   http://127.0.0.1:8000

AKUN ADMIN DARI SEEDER:
Email    : admin@webberita.test
Password : password

CATATAN:
- Folder vendor tidak disertakan agar ZIP ringan. Jalankan composer install terlebih dahulu.
- Jika upload gambar tidak tampil, ulangi: php artisan storage:link
