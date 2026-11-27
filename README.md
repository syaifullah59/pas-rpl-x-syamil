# PAS Praktik RPL — Kelas X (Paket 3)

- Nama : [Syamil Azzhawahiri Syaifullah]
- Kelas : X RPL

## Judul Proyek
Database dan Halaman Daftar Nilai Praktik

## Fungsi Proyek
Menampilkan data siswa beserta kelasnya dari database `db_nilai_x`.

## Cara Menjalankan
1. Salin folder proyek ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL di XAMPP Control Panel.
3. Impor database (lihat bagian berikut).
4. Buka `http://localhost/PAS_RPL_X_SYAMIL/` di browser.

## Cara Mengimpor Database
1. Buka `http://localhost/phpmyadmin`.
2. Pilih menu **Import**, lalu pilih file `database.sql`.
3. Klik **Import** (atau **Go**). Database `db_nilai_x` akan terbentuk.

## Penjelasan Singkat
Database `db_nilai_x` memiliki dua tabel yang berelasi one-to-many, yaitu tabel induk `kelas` dan tabel anak `siswa`. Tabel `kelas` harus dibuat dan diisi terlebih dahulu sebelum `siswa` karena kolom `siswa.id_kelas` merupakan Foreign Key yang merujuk ke `kelas.id_kelas`. Pada halaman `index.php`, perintah `INNER JOIN` digunakan untuk menggabungkan kedua tabel berdasarkan `id_kelas` agar nama kelas dapat ditampilkan langsung menggantikan kode angkanya.