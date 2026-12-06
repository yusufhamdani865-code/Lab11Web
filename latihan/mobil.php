
<?php
require_once __DIR__ . '/../class/Mobil.php';

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>

<h2>Latihan Class dan Object Mobil</h2>

<div class="card">
    <h3>Mobil Pertama</h3>
    <?php $mobilA->tampilkanInfo(); ?>

    <h3>Setelah Mengubah Warna</h3>
    <?php
    $mobilA->gantiWarna("Merah");
    $mobilA->tampilkanInfo();
    ?>

    <h3>Mobil Kedua</h3>
    <?php $mobilB->tampilkanInfo(); ?>
</div>