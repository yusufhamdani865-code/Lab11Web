
<nav>
    <h3>Menu Utama</h3>

    <?php if (Auth::check()): ?>
        <a href="index.php?page=dashboard/index">Dashboard</a>
        <a href="index.php?page=barang/index">Data Barang</a>
        <a href="index.php?page=barang/tambah">Tambah Barang</a>
        <a href="index.php?page=auth/logout">Logout</a>
    <?php else: ?>
        <a href="index.php?page=auth/login">Login</a>
        <a href="index.php?page=auth/register">Registrasi</a>
        <a href="index.php?page=barang/index">Data Barang</a>
    <?php endif; ?>

    <h3>Latihan OOP</h3>
    <a href="index.php?page=latihan/mobil">Class Mobil</a>
    <a href="index.php?page=latihan/mahasiswa">Class Mahasiswa</a>
    <a href="index.php?page=latihan/form">Form Dinamis</a>
    <a href="index.php?page=latihan/database">Uji Database</a>
</nav>
