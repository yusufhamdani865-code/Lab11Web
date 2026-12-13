# Praktikum 11 — Autentikasi dan Manajemen Sesi PHP

**Laporan Tugas Praktikum Pemrograman Web**  
**Autentikasi dan Manajemen Sesi PHP**

## Informasi Praktikum

| Keterangan | Detail |
|---|---|
| Nama | Yusuf Hamdani |
| NIM | 312510049 |
| Kelas | I.25.3D |
| Program Studi | Teknik Informatika |
| Fakultas | Fakultas Teknik |
| Universitas | Universitas Pelita Bangsa |
| Repository | `lab10_php_oop` |

## Deskripsi

Praktikum 11 membahas penerapan autentikasi dan manajemen sesi menggunakan PHP. Praktikum ini merupakan pengembangan dari project Praktikum 10 dengan menambahkan fitur registrasi, login, logout, dashboard pengguna, serta pembatasan hak akses berdasarkan role.

Pengembangan dilakukan menggunakan PHP dan MySQL dengan memanfaatkan struktur project modular yang telah dibuat sebelumnya.

## Tujuan Praktikum

- Memahami konsep autentikasi pada PHP.
- Memahami penggunaan session untuk mengelola status login pengguna.
- Membuat fitur registrasi dan login.
- Menerapkan proses logout.
- Mengelola data pengguna menggunakan database MySQL.
- Menerapkan pembatasan akses halaman berdasarkan status login.
- Memahami pembagian hak akses berdasarkan role admin dan user.

## Teknologi dan Peralatan

- **PHP** — bahasa pemrograman untuk membangun fitur autentikasi.
- **MySQL** — mengelola dan menyimpan data pengguna.
- **XAMPP** — menyediakan server lokal.
- **Apache** — menjalankan aplikasi PHP.
- **Visual Studio Code** — menulis dan mengedit kode program.
- **phpMyAdmin** — mengelola database.
- **Web Browser** — menjalankan dan menguji aplikasi.

## Struktur Repository

```text
lab10_php_oop/
├── index.php
├── class/
│   ├── Auth.php
│   └── Database.php
├── modules/
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/
│   │   └── index.php
│   └── barang/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── Screenshot/
├── Screenshot_P11/
└── README.md
```

## Persiapan dan Cara Menjalankan

1. Pastikan XAMPP sudah terpasang pada komputer.
2. Simpan folder project `lab10_php_oop` di dalam direktori `C:\xampp\htdocs\`.
3. Buka XAMPP Control Panel.
4. Jalankan Apache dan MySQL.
5. Buka database melalui phpMyAdmin.
6. Pastikan database dan tabel `users` sudah tersedia.
7. Buka folder project menggunakan Visual Studio Code.
8. Jalankan aplikasi melalui browser dengan alamat berikut:

```text
http://localhost/lab10_php_oop/
```

Halaman registrasi dapat diakses melalui:

```text
http://localhost/lab10_php_oop/?page=auth/register
```

## Materi dan Implementasi

### 1. Database Pengguna

Membuat tabel `users` untuk menyimpan informasi akun pengguna yang terdiri dari data identitas, email, password, dan role.

### 2. Class Auth

Membuat class `Auth` untuk mengelola proses autentikasi pengguna. Class ini memiliki beberapa method, yaitu:

- `check()` — memeriksa apakah pengguna sudah login.
- `user()` — mengambil informasi pengguna yang sedang login.
- `requireLogin()` — membatasi akses halaman bagi pengguna yang belum login.
- `requireRole()` — memeriksa hak akses berdasarkan role pengguna.

### 3. Registrasi Pengguna

Membuat halaman registrasi untuk menambahkan akun baru. Data yang dimasukkan berupa nama, email, password, dan konfirmasi password. Akun yang didaftarkan melalui formulir registrasi menggunakan role `user`.

### 4. Login

Menerapkan proses login menggunakan email dan password yang telah terdaftar. Sistem memeriksa data akun sebelum memberikan akses kepada pengguna.

### 5. Manajemen Session

Menggunakan session PHP untuk menyimpan informasi pengguna yang sedang login sehingga status autentikasi dapat digunakan ketika berpindah halaman.

### 6. Logout

Menerapkan proses logout untuk mengakhiri session pengguna dan mengarahkan kembali ke halaman login.

### 7. Dashboard

Membuat halaman dashboard yang menampilkan informasi pengguna berupa nama, email, dan role setelah berhasil login.

### 8. Pembatasan Hak Akses

Menerapkan pembatasan akses halaman berdasarkan status login dan role pengguna.

Role admin diberikan akses untuk mengelola data barang, sedangkan role user tidak diperbolehkan mengakses fitur khusus admin seperti tambah, ubah, dan hapus barang.

## Pengujian Aplikasi

Pengujian dilakukan untuk memastikan fitur autentikasi dan pembatasan hak akses dapat berjalan sesuai fungsinya.

Pengujian yang dilakukan meliputi:

- Pengujian registrasi akun pengguna.
- Pemeriksaan data pengguna yang tersimpan di database.
- Pengujian login menggunakan akun terdaftar.
- Pengujian tampilan dashboard setelah login.
- Pengujian logout dan pengalihan ke halaman login.
- Pengujian hak akses admin terhadap fitur pengelolaan barang.
- Pengujian pembatasan akses user terhadap fitur pengelolaan barang.

## Dokumentasi Hasil Praktikum

Screenshot hasil pengerjaan Praktikum 11 disimpan secara terpisah di folder `Screenshot_P11/` agar tidak tercampur dengan dokumentasi Praktikum 10.

### 1. Struktur Database dan Project

**ss1 — Struktur Tabel Users**

Menampilkan struktur tabel `users` yang digunakan untuk menyimpan data pengguna.

![ss1](Screenshot_P11/ss1-struktur-tabel-users.png)

**ss2 — Struktur Folder Project**

Menampilkan susunan folder dan file project setelah pengembangan Praktikum 11.

![ss2](Screenshot_P11/ss2-struktur-folder-project.png)

### 2. Pengujian Registrasi

**ss3 — Registrasi Pengguna**

Menampilkan proses registrasi akun pengguna melalui halaman aplikasi.

![ss3](Screenshot_P11/ss3-registrasi.png)

**ss4 — Data Pengguna di Database**

Menampilkan data pengguna yang berhasil disimpan pada tabel `users`.

![ss4](Screenshot_P11/ss4-data-pengguna-database.png)

### 3. Pengujian Login dan Dashboard

**ss5 — Login Berhasil**

Menampilkan proses login menggunakan akun yang telah didaftarkan.

![ss5](Screenshot_P11/ss5-login-berhasil.png)

**ss6 — Dashboard Pengguna**

Menampilkan halaman dashboard setelah pengguna berhasil melakukan login.

![ss6](Screenshot_P11/ss6-dashboard-login.png)

### 4. Pengujian Logout dan Hak Akses

**ss7 — Logout ke Halaman Login**

Menampilkan kondisi aplikasi setelah pengguna melakukan logout dan diarahkan kembali ke halaman login.

![ss7](Screenshot_P11/ss7-logout-menu-login.png)

**ss8a — Admin Berhasil Mengakses Fitur Barang**

Menampilkan hasil pengujian hak akses admin dalam mengakses fitur pengelolaan data barang.

![ss8a](Screenshot_P11/ss8a-admin-akses-fitur-barang.png)

**ss8b — User Tidak Bisa Mengedit Barang**

Menampilkan hasil pengujian pembatasan hak akses ketika pengguna dengan role user mencoba mengakses fitur edit barang.

![ss8b](Screenshot_P11/ss8b-user-ditolak-edit-barang.png)

## Kesimpulan

Praktikum Autentikasi dan Manajemen Sesi PHP memberikan pemahaman mengenai proses pengelolaan akun pengguna dalam aplikasi web. Melalui praktikum ini, saya mempelajari cara membuat fitur registrasi, login, logout, serta menggunakan session untuk mempertahankan status login pengguna.

Selain itu, penerapan pembatasan hak akses berdasarkan role admin dan user memberikan pemahaman mengenai pentingnya keamanan aplikasi web agar setiap pengguna hanya dapat mengakses fitur sesuai dengan hak akses yang dimilikinya.

## Repository

Repository GitHub praktikum: **`lab10_php_oop`**

Repository ini digunakan untuk menyimpan source code, folder screenshot, dan dokumentasi hasil pengerjaan Praktikum 11 — Autentikasi dan Manajemen Sesi PHP.

---

*Praktikum Pemrograman Web · Teknik Informatika · Universitas Pelita Bangsa*