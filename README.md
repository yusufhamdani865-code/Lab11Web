Saya ingin membuat laporan praktikum berdasarkan pekerjaan yang telah saya lakukan. Susun laporan menggunakan data dan keterangan berikut. Jangan mengarang kegiatan, hasil pengujian, atau fitur yang belum dipastikan berhasil.

# IDENTITAS DAN JUDUL PRAKTIKUM

Judul: Praktikum 10 — PHP OOP dan Framework Modular

Topik: Class, Object, Class Library, Form, Database, dan Routing.

Project: `lab10_php_oop`

Lokasi project:
`C:\xampp\htdocs\lab10_php_oop`

Tools yang digunakan:
- Visual Studio Code untuk menulis dan mengelola kode.
- XAMPP sebagai server lokal.
- Apache untuk menjalankan aplikasi PHP.
- MySQL untuk pengelolaan database.
- Browser untuk menguji aplikasi.

# 1. TUJUAN PRAKTIKUM

Laporan membahas tujuan berikut:
1. Memahami konsep Object-Oriented Programming (OOP) pada PHP.
2. Memahami penggunaan class, object, property, method, dan constructor.
3. Membuat dan menggunakan class library.
4. Menggunakan class Form untuk membangun form input.
5. Menggunakan class Database untuk mengelola koneksi dan operasi database.
6. Memahami struktur aplikasi modular.
7. Menerapkan template dan routing.
8. Mengintegrasikan konsep OOP dan framework modular ke aplikasi CRUD barang.

# 2. STRUKTUR PROJECT

Project menggunakan susunan direktori berikut:

```text
lab10_php_oop/
│
├── index.php
├── config.php
│
├── class/
│   ├── Mobil.php
│   ├── Mahasiswa.php
│   ├── Form.php
│   └── Database.php
│
├── modules/
│   └── barang/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── assets/
│   └── css/
│       └── style.css
│
├── latihan/
│   ├── mobil.php
│   ├── mahasiswa.php
│   ├── form_input.php
│   ├── proses_form.php
│   └── uji_database.php
│
└── gambar/
```

Penjelasan struktur:
- `index.php`: halaman utama dan pengatur routing.
- `config.php`: konfigurasi koneksi database.
- `class/`: menyimpan class yang digunakan kembali.
- `modules/barang/`: menyimpan halaman CRUD barang.
- `template/`: menyimpan header, sidebar, dan footer.
- `assets/css/`: menyimpan stylesheet aplikasi.
- `latihan/`: menyimpan file latihan OOP, Form, dan Database.
- `gambar/`: menyimpan gambar barang.

Catatan: Project menggunakan nama folder `modules`, bukan `module`.

# 3. DATABASE

Database yang digunakan adalah `latihan1`, dengan tabel `data_barang`.

Tabel digunakan untuk menyimpan informasi:
- `id_barang`
- `nama`
- `kategori`
- `harga_jual`
- `harga_beli`
- `stok`
- `gambar`

Class Database digunakan untuk mengelola operasi terhadap data barang.

# 4. URAIAN KEGIATAN PRAKTIKUM

## A. Penerapan PHP OOP

Pada tahap awal dilakukan latihan pembuatan class dan object menggunakan PHP.

- Class Mobil: membuat class Mobil dengan property warna, merek, dan harga serta method untuk menampilkan informasi dan mengganti warna.
- Class Mahasiswa: menerapkan konsep class dan object untuk mengelola data mahasiswa.
- Class Form: membuat class untuk menghasilkan elemen form input.
- Penggunaan Form: menerapkan class Form pada halaman input dan memproses data yang dikirimkan.
- Class Database: membuat dan menguji class untuk mengelola koneksi database.

## B. Framework Modular

Tahap selanjutnya adalah menyusun aplikasi menggunakan struktur modular.

Pekerjaan meliputi:
- Menyusun struktur direktori project.
- Memisahkan bagian header, sidebar, dan footer ke dalam file template.
- Menggunakan `index.php` sebagai front controller.
- Mengatur routing untuk mengakses halaman aplikasi.
- Menyiapkan penanganan halaman yang tidak ditemukan atau 404.
- Menggunakan struktur modular untuk mengelola halaman CRUD.

## C. Integrasi CRUD Barang

Tahap akhir mengintegrasikan konsep OOP dan framework modular ke aplikasi pengelolaan data barang.

Fitur yang dikembangkan:
1. Read: menampilkan daftar barang dari database.
2. Create: menambahkan data barang baru.
3. Update: mengubah data barang.
4. Delete: menghapus data barang.

Halaman CRUD disimpan di dalam `modules/barang/`, sedangkan operasi database dikelola melalui class Database.

Halaman daftar barang menampilkan gambar, nama barang, kategori, harga jual, harga beli, stok, dan kolom aksi.

Tampilan tombol aksi juga disesuaikan:
- Tombol Ubah menggunakan warna hijau.
- Tombol Hapus menggunakan warna merah.
- Penghapusan data menggunakan metode POST dan konfirmasi sebelum proses dilakukan.

# 5. DAFTAR DAN KETERANGAN SCREENSHOT

Gunakan seluruh screenshot berikut sebagai dokumentasi laporan. Setiap gambar harus ditempatkan tepat setelah penjelasan kegiatan yang sesuai.

## A. Latihan PHP OOP

**SS1 — `ss1_mobil.png`**
Menampilkan hasil latihan Class dan Object Mobil. Dokumentasikan penggunaan property, constructor, object, dan method pada class Mobil.

**SS2 — `ss2_mahasiswa.png`**
Menampilkan hasil latihan Class dan Object Mahasiswa. Jelaskan penerapan class dan object untuk mengelola data mahasiswa.

**SS3 — `ss3_form.png`**
Menampilkan hasil pembuatan class Form. Jelaskan fungsi class Form dalam membangun elemen input secara terstruktur.

**SS4 — `ss4_form_input.png`**
Menampilkan penggunaan class Form pada halaman input serta hasil pemrosesan data yang dikirimkan.

**SS5 — `ss5_database.png`**
Menampilkan hasil pengujian koneksi Database. Jelaskan peran class Database dalam mengelola koneksi dan operasi database.

## B. Framework Modular

**SS6 — `ss6_struktur.png`**
Menampilkan struktur direktori project `lab10_php_oop` melalui Visual Studio Code. Jelaskan pembagian folder berdasarkan tanggung jawab masing-masing.

**SS7 — `ss7_template.png`**
Menampilkan aplikasi dengan komponen header, sidebar, dan footer. Jelaskan penggunaan template bersama agar tampilan halaman lebih konsisten dan tidak perlu menulis ulang bagian yang sama.

**SS8 — `ss8_routing.png`**
Menampilkan pengujian routing melalui `index.php`. Jelaskan bagaimana parameter halaman digunakan untuk mengarahkan pengguna ke modul yang sesuai.

**SS9 — `ss9_404.png`**
Menampilkan halaman 404 ketika pengguna mengakses rute yang tidak tersedia. Jelaskan fungsi penanganan halaman yang tidak ditemukan.

## C. Integrasi CRUD Barang

**SS10 — `ss10_barang.png`**
Menampilkan halaman daftar barang. Jelaskan proses membaca data dari database dan menampilkannya dalam tabel yang memuat gambar, nama, kategori, harga jual, harga beli, stok, serta tombol aksi.

**SS11 — `ss11_tambah.png`**
Menampilkan halaman form tambah barang. Jelaskan fungsi form untuk memasukkan data barang baru.

**SS12 — `ss12_tambah_berhasil.png`**
Menampilkan halaman daftar barang setelah proses penambahan data. Jelaskan bahwa data baru ditampilkan pada daftar barang apabila pengujian berhasil.

**SS13 — `ss13_ubah.png`**
Menampilkan halaman form ubah barang. Jelaskan proses mengambil data berdasarkan ID dan menampilkan data tersebut ke dalam form untuk diedit.

**SS14 — `ss14_ubah_berhasil.png`**
Menampilkan daftar barang setelah perubahan data. Jelaskan hasil proses update apabila data berhasil diperbarui.

**SS15 — `ss15_hapus.png`**
Menampilkan daftar barang setelah proses penghapusan. Jelaskan proses delete dan konfirmasi penghapusan data.

# 6. KETENTUAN PENULISAN LAPORAN

Susun laporan dengan ketentuan berikut:

1. Gunakan bahasa Indonesia yang formal, sederhana, dan alami seperti laporan mahasiswa.
2. Jangan menggunakan bahasa yang terlalu kaku atau terkesan dibuat oleh AI.
3. Penjelasan harus sesuai dengan kegiatan yang benar-benar dilakukan.
4. Jangan membuat penjelasan kode yang terlalu panjang.
5. Jelaskan tujuan setiap tahap dan hasil yang diperoleh.
6. Letakkan screenshot tepat di bawah penjelasan kegiatan terkait.
7. Gunakan penomoran subbab yang konsisten.
8. Jangan mengulang penjelasan yang sama pada beberapa bagian.
9. Buat kesimpulan berdasarkan pemahaman dan hasil praktikum.
10. Jangan menyatakan fitur berhasil apabila hasil pengujiannya belum dikonfirmasi.

# 7. SUSUNAN LAPORAN YANG DIINGINKAN

Susun laporan dengan urutan:

1. Judul Praktikum
2. Tujuan Praktikum
3. Dasar Teori
4. Alat dan Bahan
5. Langkah Kerja dan Hasil Praktikum
   - Penerapan PHP OOP
   - Pembuatan Class Form dan Database
   - Framework Modular
   - Integrasi CRUD Barang
6. Kesimpulan

Untuk bagian Langkah Kerja dan Hasil Praktikum, masukkan screenshot SS1 sampai SS15 sesuai urutan dan keterangannya.

Buat laporan yang ringkas tetapi tetap menjelaskan proses pengerjaan, fungsi setiap bagian, dan hasil praktikum. Jangan hanya menuliskan daftar screenshot tanpa penjelasan.

Jika ada informasi yang belum tersedia, jangan mengarang. Berikan tanda bahwa informasi tersebut perlu dikonfirmasi terlebih dahulu.`