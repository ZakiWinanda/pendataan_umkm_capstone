# Aplikasi Login & Pendataan UMKM (Laravel) - Role Petugas Survey / Magang

Aplikasi autentikasi dan portal pendataan UMKM yang dirancang khusus untuk database yang sudah ada (`db_pendataan_umkm`) tanpa dashboard pelaku usaha. Pengguna login ditujukan untuk **Petugas Surveyor Lapangan (Anak Magang)** dan **Admin**.

## Struktur File:
- `.env.example`: Konfigurasi database `db_pendataan_umkm`.
- `app/Models/User.php`: Model otentikasi user dengan pembagian role.
- `app/Http/Controllers/AuthController.php`: Kontrol login & logout dengan pengalihan otomatis berdasarkan role.
- `app/Http/Controllers/SurveyorController.php`: Logika dashboard tugas harian & simpan form survey.
- `routes/web.php`: Rute login, logout, dan prefix `/surveyor/*`.
- `resources/views/auth/login.blade.php`: Halaman login Tailwind CSS.
- `resources/views/surveyor/dashboard.blade.php`: Dashboard petugas survey (target harian, total input, catatan perbaikan).
- `resources/views/surveyor/create.blade.php`: Formulir input kuesioner UMKM lapangan.
- `resources/views/admin/dashboard.blade.php`: Halaman ringkas admin jika login sebagai admin.
