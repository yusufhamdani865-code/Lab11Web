
<?php
require_once __DIR__ . '/../class/Mahasiswa.php';

$mhs1 = new Mahasiswa("312510049", "Yusuf Hamdani", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510050", "Andi", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510051", "Budi", "Manajemen Informatika");
?>

<h2>Latihan Class Mahasiswa</h2>

<div class="card">
    <h3>Data Mahasiswa</h3>

    <?php
    $mhs1->tampilkanData();
    $mhs2->tampilkanData();
    $mhs3->tampilkanData();
    ?>

    <hr>

    <h3>Setelah Perubahan Program Studi</h3>

    <?php
    $mhs1->ubahProgramStudi("Sistem Informasi");
    $mhs1->tampilkanData();
    ?>
</div>
