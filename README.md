# PRAKTIKUM 10 – PHP OOP DAN FRAMEWORK MODULAR

## A. Identitas

- **Nama:** Ramadan
- **NIM:** [Isi NIM]
- **Kelas:** I125C
- **Mata Kuliah:** Pemrograman Web
- **Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.

## B. Deskripsi Project

Project ini merupakan hasil Praktikum 10 mata kuliah Pemrograman Web dengan materi PHP Object Oriented Programming (OOP) dan Framework Modular.

Aplikasi ini dibuat menggunakan PHP dan MySQL dengan konsep pemrograman berorientasi objek serta pembagian file berdasarkan fungsinya agar kode lebih terstruktur dan mudah dikelola.

Website ini merupakan aplikasi pengelolaan data pengguna yang memiliki fitur menampilkan, menambahkan, mengubah, dan menghapus data pengguna.

## C. Tujuan Praktikum

1. Memahami konsep dasar Object Oriented Programming (OOP) pada PHP.
2. Memahami penggunaan class, object, property, method, dan constructor.
3. Memahami penggunaan visibility dan keyword `$this`.
4. Membuat class Form untuk mengelola input pengguna.
5. Membuat class Database untuk menghubungkan PHP dengan MySQL.
6. Memahami konsep modularisasi pada PHP.
7. Membuat aplikasi dengan sistem routing dan template.
8. Mengimplementasikan operasi CRUD pada database.

## D. Teknologi yang Digunakan

- PHP 8
- MySQL
- Apache
- XAMPP
- Visual Studio Code
- phpMyAdmin
- HTML
- CSS

## E. Struktur Folder Project

```text
lab10_php_oop/
│
├── assets/
│   └── css/
│       └── style.css
│
├── class/
│   ├── Database.php
│   └── Form.php
│
├── config.php
├── index.php
├── mobil.php
├── mahasiswa.php
├── .htaccess
│
├── module/
│   └── user/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
│
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## F. Fitur Aplikasi

1. **Dashboard:** Halaman utama aplikasi.
2. **Data Pengguna:** Menampilkan data pengguna dari database.
3. **Tambah Pengguna:** Menambahkan data pengguna baru.
4. **Ubah Pengguna:** Mengubah data pengguna yang sudah tersimpan.
5. **Hapus Pengguna:** Menghapus data pengguna.
6. **Class Mobil:** Contoh penerapan class dan object.
7. **Data Mahasiswa:** Contoh penerapan constructor, property, dan method.
8. **Routing:** Mengatur perpindahan halaman melalui satu file utama.
9. **Halaman 404:** Menampilkan pesan apabila halaman tidak ditemukan.

## G. Cara Menjalankan Project

1. Install dan buka aplikasi XAMPP.
2. Aktifkan Apache dan MySQL.
3. Simpan folder project ke dalam `C:\xampp\htdocs\`.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat database dengan nama `latihan_oop`.
6. Buat tabel `users` dengan kolom:
   - `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
   - `nama` (VARCHAR 100)
   - `email` (VARCHAR 100)
7. Sesuaikan konfigurasi database pada file `config.php`.
8. Buka browser dan akses alamat berikut:

```text
http://localhost/lab10_php_oop/
```

## H. Dokumentasi Hasil Praktikum

Berikut merupakan dokumentasi proses pembuatan dan hasil aplikasi Praktikum 10.

### 1. Tampilan Dashboard

![tampilan](<Screenshot 2026-11-30 191457.png>)

### 2. Tampilan Data Pengguna

![data](<Screenshot 2026-11-30 191516.png>)

### 3. Tampilan Form Tambah Pengguna

![tambah](<Screenshot 2026-11-30 191534.png>)
![data](<Screenshot 2026-11-30 191516.png>)

### 4. Hasil Pengubahan Data

![hasil](<Screenshot 2026-11-30 192220.png>)

### 5. Contoh Class Mobil dan Mahasiswa

![mobil](<Screenshot 2026-11-30 191551.png>)
![mahasiswa](<Screenshot 2026-11-30 191551.png>)


## J. Pengembangan Praktikum 11 – Autentikasi dan Manajemen Sesi PHP

Pada tahap ini, aplikasi dari Praktikum 10 dilanjutkan dengan menambahkan sistem autentikasi pengguna, manajemen *session*, perlindungan rute, serta pembatasan hak akses berdasarkan *role* di sisi server.

### 1. Perubahan Struktur Folder & File Baru

```text
lab10_php_oop/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── img/
│
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
│
├── module/
│   ├── admin/
│   │   └── kelola.php
│   ├── auth/
│   │   ├── login.php
│   │   ├── logout.php
│   │   ├── profile.php
│   │   └── register.php
│   ├── dashboard/
│   │   └── index.php
│   └── user/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
│
├── template/
│   ├── footer.php
│   ├── header.php
│   └── sidebar.php
│
├── config.php
├── index.php
├── mobil.php
├── mahasiswa.php
├── .htaccess
└── README.md

## I. Kesimpulan

Berdasarkan Praktikum 10 yang telah dilakukan, dapat dipahami bahwa PHP OOP membantu mengelola program menggunakan class dan object. Selain itu, konsep modularisasi membuat susunan file lebih teratur dan mempermudah pengembangan aplikasi.

Melalui praktikum ini, berhasil dibuat aplikasi pengelolaan data pengguna yang terhubung dengan database MySQL dan memiliki fitur CRUD, routing, serta template halaman.

---

