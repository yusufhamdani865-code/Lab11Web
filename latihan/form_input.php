
<?php
require_once __DIR__ . '/../class/Form.php';

$form = new Form("index.php?page=latihan/proses_form", "Simpan Data");

$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "text", [], true);
$form->addField("password", "Password", "password", [], true);
$form->addField("tanggal", "Tanggal Lahir", "date", [], true);

$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], true);

$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
], true, "Islam");

$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Olahraga" => "Olahraga"
]);

$form->addField("alamat", "Alamat", "textarea", [], true);
?>

<h2>Form Input Mahasiswa</h2>

<div class="card">
    <?php $form->displayForm(); ?>
</div>
