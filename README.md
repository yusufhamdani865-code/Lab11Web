# Praktikum 10 — PHP OOP dan Framework Modular

**Laporan Tugas Praktikum Pemrograman Web**  
**PHP OOP dan Framework Modular**

## Informasi Praktikum

| Keterangan    | Detail                    |
| ------------- | ------------------------- |
| Nama          | Yusuf Hamdani             |
| NIM           | 312510049                 |
| Kelas         | I.25.3D                   |
| Program Studi | Teknik Informatika        |
| Fakultas      | Fakultas Teknik           |
| Universitas   | Universitas Pelita Bangsa |
| Repository    | `lab10_php_oop`           |

## Deskripsi

Repository ini berisi hasil **Praktikum 10 — PHP OOP dan Framework Modular** pada mata kuliah Pemrograman Web. Praktikum berfokus pada penerapan konsep Object-Oriented Programming (OOP) menggunakan PHP, pembuatan class library, pengolahan form, koneksi database, serta penyusunan aplikasi menggunakan struktur modular.

Pada tahap akhir, konsep tersebut diterapkan dalam aplikasi pengelolaan data barang menggunakan fitur CRUD (Create, Read, Update, Delete).

## Tujuan Praktikum

- Memahami konsep OOP pada PHP.
- Menggunakan class, object, property, method, dan constructor.
- Membuat dan menggunakan class library.
- Menerapkan class Form untuk membuat formulir input.
- Menggunakan class Database untuk mengelola koneksi dan operasi database.
- Memahami struktur aplikasi modular.
- Menerapkan template dan routing.
- Mengintegrasikan OOP dan framework modular pada aplikasi CRUD barang.

## Teknologi dan Peralatan

- **PHP** — bahasa pemrograman untuk membangun aplikasi.
- **MySQL** — mengelola dan menyimpan data barang.
- **XAMPP** — menyediakan server lokal.
- **Apache** — menjalankan aplikasi PHP.
- **Visual Studio Code** — menulis dan mengedit kode program.
- **Web Browser** — menjalankan dan menguji aplikasi.

## Struktur Repository

```text
lab10_php_oop/
├── index.php
├── config.php
├── class/
│   ├── Mobil.php
│   ├── Mahasiswa.php
│   ├── Form.php
│   └── Database.php
├── modules/
│   └── barang/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── assets/
│   └── css/
│       └── style.css
├── latihan/
│   ├── mobil.php
│   ├── mahasiswa.php
│   ├── form_input.php
│   ├── proses_form.php
│   └── uji_database.php
├── gambar/
├── Screenshot/
└── README.md
```

## Persiapan dan Cara Menjalankan

1. Pastikan XAMPP sudah terpasang pada komputer.
2. Simpan folder project `lab10_php_oop` di dalam direktori `C:\xampp\htdocs\`.
3. Buka XAMPP Control Panel.
4. Jalankan Apache dan MySQL.
5. Buka database melalui phpMyAdmin.
6. Pastikan database `latihan1` dan tabel `data_barang` sudah tersedia.
7. Buka folder project menggunakan Visual Studio Code.
8. Jalankan aplikasi melalui browser dengan alamat berikut:

```text
http://localhost/lab10_php_oop/
```

## Materi dan Latihan

### 1. Class dan Object Mobil

Membuat class `Mobil` dengan property warna, merek, dan harga. Class dilengkapi constructor serta method untuk menampilkan informasi dan mengubah warna mobil.

### 2. Class dan Object Mahasiswa

Menerapkan konsep class dan object untuk mengelola data mahasiswa menggunakan property dan method.

### 3. Class Form

Membuat class `Form` untuk membangun elemen formulir input agar kode lebih terstruktur dan dapat digunakan kembali.

### 4. Penggunaan Form

Menggunakan class Form pada halaman input dan memproses data yang dikirimkan melalui formulir.

### 5. Class Database

Membuat dan menguji class `Database` untuk mengelola koneksi serta operasi terhadap database MySQL.

## Framework Modular

### 1. Struktur Direktori

Menyusun project ke dalam beberapa folder berdasarkan fungsinya, seperti `class`, `modules`, `template`, `assets`, dan `latihan`.

### 2. Template

Memisahkan komponen tampilan menjadi `header.php`, `sidebar.php`, dan `footer.php` agar dapat digunakan bersama pada halaman aplikasi.

### 3. Routing

Menggunakan `index.php` sebagai pengatur halaman. Parameter halaman digunakan untuk mengarahkan pengguna ke modul yang sesuai.

### 4. Halaman 404

Menyiapkan penanganan halaman 404 ketika pengguna mengakses rute yang tidak tersedia.

## Integrasi CRUD Barang

Aplikasi CRUD barang menggunakan database `latihan1` dengan tabel `data_barang`. Tabel tersebut menyimpan informasi berupa ID barang, nama, kategori, harga jual, harga beli, stok, dan gambar.

Fitur yang diterapkan meliputi:

- **Create** — menambahkan data barang baru melalui formulir.
- **Read** — menampilkan daftar barang dari database.
- **Update** — mengubah informasi barang berdasarkan ID.
- **Delete** — menghapus data barang dengan konfirmasi sebelum proses dilakukan.

Halaman CRUD ditempatkan di dalam folder `modules/barang`, sedangkan operasi database dikelola melalui class `Database`.

## Dokumentasi Hasil Praktikum

Screenshot hasil pengerjaan disimpan di folder `Screenshot/`.

### Hasil Latihan PHP OOP

**ss1 — Class dan Object Mobil**

![ss1](Screenshot/ss1.png)

**ss2 — Class dan Object Mahasiswa**

![ss2](Screenshot/ss2.png)

**ss3 — Class Form**

![ss3](Screenshot/ss3.png)

**ss4 — Penggunaan Form**

![ss4](Screenshot/ss4.png)

**ss5 — Pengujian Database**

![ss5](Screenshot/ss5.png)

### Hasil Framework Modular

**ss6 — Struktur Direktori Project**

![ss6](Screenshot/ss6.png)

**ss7 — Penerapan Template**

![ss7](Screenshot/ss7.png)

**ss8 — Pengujian Routing**

![ss8](Screenshot/ss8.png)

**ss9 — Halaman 404**

![ss9](Screenshot/ss9.png)

### Hasil Integrasi CRUD Barang

**ss10 — Daftar Data Barang**

![ss10](Screenshot/ss10.png)

**ss11 — Form Tambah Barang**

![ss11](Screenshot/ss11.png)

**ss12 — Hasil Penambahan Barang**

![ss12](Screenshot/ss12.png)

**ss13 — Form Ubah Barang**

![ss13](Screenshot/ss13.png)

**ss14 — Hasil Perubahan Barang**

![ss14](Screenshot/ss14.png)

**ss15 — Hasil Penghapusan Barang**

![ss15](Screenshot/ss15.png)

## Kesimpulan

Praktikum PHP OOP dan Framework Modular memberikan pemahaman mengenai penerapan konsep OOP dalam PHP, penggunaan class library, pengolahan form, serta pengelolaan database. Selain itu, melalui penyusunan framework modular, saya memahami cara memisahkan bagian aplikasi berdasarkan fungsinya, menggunakan template bersama, dan mengatur halaman melalui routing.

Penerapan konsep tersebut pada aplikasi CRUD barang juga memberikan pengalaman dalam mengelola data menggunakan PHP dan MySQL dengan struktur project yang lebih terorganisir.

## Repository

Repository GitHub praktikum: **`lab10_php_oop`**

Repository ini digunakan untuk menyimpan source code, folder screenshot, dan dokumentasi hasil pengerjaan Praktikum 10 — PHP OOP dan Framework Modular.

---

*Praktikum Pemrograman Web · Teknik Informatika · Universitas Pelita Bangsa*