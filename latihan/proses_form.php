
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $tanggal = $_POST["tanggal"] ?? "";
    $jenisKelamin = $_POST["jenis_kelamin"] ?? "";
    $agama = $_POST["agama"] ?? "";
    $hobi = $_POST["hobi"] ?? [];
    $alamat = trim($_POST["alamat"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<h2>Data tidak valid</h2>";
        echo "<p>Nama wajib diisi dan email harus valid.</p>";
        exit;
    }
    ?>

    <h2>Hasil Pengisian Form</h2>

    <div class="card">
        <p>Nama: <?= htmlspecialchars($nama) ?></p>
        <p>Email: <?= htmlspecialchars($email) ?></p>
        <p>Tanggal Lahir: <?= htmlspecialchars($tanggal) ?></p>
        <p>Jenis Kelamin: <?= htmlspecialchars($jenisKelamin) ?></p>
        <p>Agama: <?= htmlspecialchars($agama) ?></p>
        <p>Hobi: <?= htmlspecialchars(implode(", ", $hobi)) ?></p>
        <p>Alamat: <?= nl2br(htmlspecialchars($alamat)) ?></p>
    </div>

    <a href="index.php?page=latihan/form">Kembali ke Form</a>

    <?php
} else {
    echo "<p>Silakan isi form terlebih dahulu.</p>";
}
?>
