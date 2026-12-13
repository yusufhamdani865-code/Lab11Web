
<?php
session_start();
ob_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$routes = [
    // Route Barang
    "barang/index" => __DIR__ . "/modules/barang/index.php",
    "barang/tambah" => __DIR__ . "/modules/barang/tambah.php",
    "barang/ubah" => __DIR__ . "/modules/barang/ubah.php",
    "barang/hapus" => __DIR__ . "/modules/barang/hapus.php",

    // Route Autentikasi
    "auth/register" => __DIR__ . "/modules/auth/register.php",
    "auth/login" => __DIR__ . "/modules/auth/login.php",
    "auth/logout" => __DIR__ . "/modules/auth/logout.php",

    // Route Dashboard
    "dashboard/index" => __DIR__ . "/modules/dashboard/index.php",

    // Route Latihan OOP
    "latihan/mobil" => __DIR__ . "/latihan/mobil.php",
    "latihan/mahasiswa" => __DIR__ . "/latihan/mahasiswa.php",
    "latihan/form" => __DIR__ . "/latihan/form_input.php",
    "latihan/database" => __DIR__ . "/latihan/uji_database.php",
    "latihan/proses_form" => __DIR__ . "/latihan/proses_form.php"
];

// Menentukan halaman yang dibuka
$page = $_GET["page"] ?? "barang/index";

// Route yang wajib login
$protectedRoutes = [
    "barang/tambah",
    "barang/ubah",
    "barang/hapus",
    "dashboard/index",
    "auth/logout"
];

// Memeriksa status login
// Memeriksa status login
if (in_array($page, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Memeriksa hak akses admin
$adminRoutes = [
    "barang/tambah",
    "barang/ubah",
    "barang/hapus"
];

if (in_array($page, $adminRoutes, true)) {
    Auth::requireRole("admin");
}

// Memanggil header
include __DIR__ . "/template/header.php";

// Memeriksa route
if (isset($routes[$page]) && file_exists($routes[$page])) {
    require $routes[$page];
} else {
    http_response_code(404);
    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
    echo "<p>Halaman yang kamu cari tidak tersedia.</p>";
}

// Memanggil footer
include __DIR__ . "/template/footer.php";
?>
