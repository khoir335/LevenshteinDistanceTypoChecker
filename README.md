<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


# Aplikasi Evaluasi Kesalahan Ketik Siswa dengan Levenshtein Distance

Aplikasi web berbasis Laravel untuk mengecek dan mengevaluasi kesalahan ketik (typo) pada tugas siswa secara otomatis menggunakan algoritma Levenshtein Distance. Aplikasi ini menyediakan dashboard untuk melihat hasil evaluasi, submit jawaban tunggal, dan upload massal melalui file CSV.

## Fitur Utama
- **Evaluasi Kesalahan Ketik**: Menghitung jarak Levenshtein antara jawaban siswa dan jawaban benar, serta persentase akurasi.
- **Dashboard Evaluasi**: Tampilan tabel hasil evaluasi dengan kolom siswa, tugas, jawaban siswa, jawaban benar, distance, dan akurasi.
- **Submit Tunggal**: Form untuk mengirim satu submission siswa dengan evaluasi real-time.
- **Upload Massal**: Upload file CSV untuk mengevaluasi banyak submission sekaligus tanpa package eksternal.
- **Manajemen Database**: Menggunakan MySQL dengan tabel untuk siswa, tugas, dan submission.

## Persyaratan Sistem
- **PHP**: 8.1 atau lebih tinggi (direkomendasikan 8.3).
- **Laravel**: 10.x atau lebih tinggi (kompatibel dengan versi custom seperti 12.x).
- **Database**: MySQL (via Laragon atau server lain).
- **Web Server**: Apache/Nginx (via Laragon).
- **Composer**: Untuk manajemen dependensi.
- **Browser**: Modern browser untuk akses web.

## Instalasi
1. **Clone atau Download Proyek**:
   - Ekstrak file ZIP proyek ke folder `C:\laragon\www\LevenshteinDistanceApp1` (atau folder Laragon Anda).

2. **Install Dependensi**:
   - Buka terminal (CMD atau VSCode) di folder proyek.
   - Jalankan:
     ```
     composer install
     ```

3. **Konfigurasi Environment**:
   - Salin file `.env.example` menjadi `.env` (jika belum ada).
   - Edit `.env` untuk database:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=levenshtein_db
     DB_USERNAME=root
     DB_PASSWORD=  # Kosong jika default Laragon
     APP_URL=http://localhost:8001  # Sesuaikan port jika perlu
     ```
   - Buat database `levenshtein_db` di phpMyAdmin.

4. **Jalankan Migrasi Database**:
   - Jalankan:
     ```
     php artisan migrate
     ```
   - Ini akan membuat tabel: `students`, `assignments`, `submissions`, dll.

5. **Jalankan Server**:
   - Jalankan:
     ```
     php artisan serve --port=8001
     ```
   - Akses aplikasi di `http://localhost:8001/dashboard`.

## Konfigurasi
- **Data Awal**: Tambahkan data dummy via Tinker:
  ```
  php artisan tinker
  $student = App\Models\Student::create(['name' => 'John Doe', 'email' => 'john@example.com']);
  $assignment = App\Models\Assignment::create(['title' => 'Math Quiz', 'correct_answer' => '42']);
  exit
  ```
- **File CSV untuk Upload Massal**: Format file CSV:
  ```
  student_id,assignment_id,student_answer
  1,1,42
  1,1,43
  ```
  - Baris pertama adalah header (akan di-skip).
  - Pastikan `student_id` dan `assignment_id` valid (ada di database).

## Penggunaan
1. **Akses Dashboard**:
   - Buka `http://localhost:8001/dashboard`.
   - Lihat tabel evaluasi submission yang sudah ada.

2. **Submit Tunggal**:
   - Isi form "Kirim Submission Baru" dengan Student ID, Assignment ID, dan Jawaban Siswa.
   - Klik "Submit" – hasil evaluasi akan muncul di tabel.

3. **Upload Massal**:
   - Gunakan form "Upload Submission Massal" untuk upload file CSV.
   - Klik "Upload & Evaluate" – semua baris akan dievaluasi dan disimpan.

4. **Verifikasi Hasil**:
   - Cek tabel dashboard untuk Distance (jarak Levenshtein) dan Akurasi (%).
   - Contoh: Jawaban "43" vs "42" → Distance: 1, Akurasi: ~95%.

## Struktur Folder
```
LevenshteinDistanceApp1/
├── app/
│   ├── Http/Controllers/SubmissionController.php  # Controller utama
│   └── Models/  # Model: Student, Assignment, Submission
├── database/migrations/  # File migrasi tabel
├── resources/views/dashboard.blade.php  # View dashboard
├── routes/web.php  # Route aplikasi
├── .env  # Konfigurasi environment
└── README.md  # Dokumentasi ini
```

## Troubleshooting
- **Error 404**: Jalankan `php artisan route:clear` dan restart server.
- **Error Database**: Pastikan database `levenshtein_db` ada dan kredensial di `.env` benar.
- **Upload Gagal**: Cek ukuran file (<2MB) dan format CSV valid.
- **Log Error**: Lihat `storage/logs/laravel.log` untuk detail error.
- Jika ada masalah, pastikan PHP dan Composer terupdate.

## Kontribusi
- Fork repositori ini.
- Buat branch untuk fitur baru.
- Submit pull request dengan deskripsi perubahan.

## Feedback

Please report issues or suggest features via [GitHub Issues](https://github.com/khoir335/LevenshteinDistanceTypoChecker/issues)

## Lisensi
Proyek ini menggunakan lisensi MIT. Silakan gunakan dan modifikasi sesuai kebutuhan.

---

Untuk pertanyaan atau dukungan, hubungi pengembang. Selamat menggunakan aplikasi!
