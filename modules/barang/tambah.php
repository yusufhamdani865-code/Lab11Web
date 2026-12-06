<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST['nama'] ?? "");
    $kategori   = $_POST['kategori'] ?? "";
    $harga_jual = (int)($_POST['harga_jual'] ?? 0);
    $harga_beli = (int)($_POST['harga_beli'] ?? 0);
    $stok       = (int)($_POST['stok'] ?? 0);

    $gambar = '';
    if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] === 0) {
        $folder = __DIR__ . '/../../gambar/';
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }
        $filename = str_replace(' ', '_', basename($_FILES['file_gambar']['name']));
        if (move_uploaded_file($_FILES['file_gambar']['tmp_name'], $folder . $filename)) {
            $gambar = 'gambar/' . $filename;
        }
    }

    if ($nama === "") {
        $pesan = "Nama barang wajib diisi.";
    } else {
        try {
            $db = new Database();
            $pesan = $db->insertBarang($nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)
                ? "Data barang berhasil ditambahkan."
                : "Gagal menambah data.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            // DEBUG sementara, nanti ganti lagi ke pesan umum
            $pesan = "DEBUG: " . $e->getMessage();
        }
    }
}
?>
<section class="content">
    <h2>Tambah Barang</h2>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <form method="post" action="index.php?page=barang/tambah" enctype="multipart/form-data">
        <div class="input"><label>Nama Barang</label><input type="text" name="nama" required></div>
        <div class="input">
            <label>Kategori</label>
            <select name="kategori">
                <option value="Komputer">Komputer</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Hand Phone">Hand Phone</option>
            </select>
        </div>
        <div class="input"><label>Harga Jual</label><input type="number" name="harga_jual" required></div>
        <div class="input"><label>Harga Beli</label><input type="number" name="harga_beli" required></div>
        <div class="input"><label>Stok</label><input type="number" name="stok" required></div>
        <div class="input"><label>File Gambar</label><input type="file" name="file_gambar"></div>
        <div class="submit">
            <button type="submit" class="btn">Simpan</button>
            <a href="index.php?page=barang/index">Batal</a>
        </div>
    </form>
</section>