
<?php
$pesan = "";
$id = (int)($_GET["id"] ?? 0);
$data = null;
$kategoriList = ["Komputer", "Elektronik", "Hand Phone"];

try {
    $db = new Database();
    $data = $db->getBarang($id);

    if ($data && $_SERVER["REQUEST_METHOD"] === "POST") {
        $nama       = trim($_POST["nama"] ?? "");
        $kategori   = $_POST["kategori"] ?? "";
        $harga_jual = (int)($_POST["harga_jual"] ?? 0);
        $harga_beli = (int)($_POST["harga_beli"] ?? 0);
        $stok       = (int)($_POST["stok"] ?? 0);
        $gambar     = $data["gambar"] ?? "";

        if (isset($_FILES["file_gambar"]) && $_FILES["file_gambar"]["error"] === 0) {
            $folder = __DIR__ . "/../../gambar/";

            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            $filename = str_replace(' ', '_', basename($_FILES["file_gambar"]["name"]));

            if (move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $folder . $filename)) {
                $gambar = "gambar/" . $filename;
            }
        }

        if ($nama === "") {
            $pesan = "Nama barang wajib diisi.";
        } else {
            $pesan = $db->updateBarang($id, $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)
                ? "Data barang berhasil diubah."
                : "Gagal mengubah data.";

            $data = $db->getBarang($id);
        }
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan pada database.";
}
?>

<h2>Ubah Barang</h2>

<?php if (!$data): ?>
    <p>Data tidak ditemukan. <a href="index.php?page=barang/index">Kembali</a></p>
<?php else: ?>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

    <form method="post" action="index.php?page=barang/ubah&id=<?= (int)$data["id_barang"] ?>" enctype="multipart/form-data">
        <div class="input">
            <label>Nama Barang</label>
            <input type="text" name="nama" required value="<?= htmlspecialchars($data["nama"], ENT_QUOTES, "UTF-8") ?>">
        </div>

        <div class="input">
            <label>Kategori</label>
            <select name="kategori">
                <?php foreach ($kategoriList as $k): ?>
                    <option value="<?= htmlspecialchars($k, ENT_QUOTES, "UTF-8") ?>"
                        <?= $data["kategori"] === $k ? "selected" : "" ?>>
                        <?= htmlspecialchars($k, ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="input">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" required value="<?= (int)$data["harga_jual"] ?>">
        </div>

        <div class="input">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" required value="<?= (int)$data["harga_beli"] ?>">
        </div>

        <div class="input">
            <label>Stok</label>
            <input type="number" name="stok" required value="<?= (int)$data["stok"] ?>">
        </div>

        <div class="input">
            <label>File Gambar</label>
            <?php if (!empty($data["gambar"])): ?>
                <img src="<?= htmlspecialchars($data["gambar"], ENT_QUOTES, "UTF-8") ?>" width="80" alt=""><br>
            <?php endif; ?>
            <input type="file" name="file_gambar"> (kosongkan jika tidak ganti)
        </div>

        <div class="submit">
            <button type="submit" class="btn">Simpan</button>
            <a href="index.php?page=barang/index">Batal</a>
        </div>
    </form>
<?php endif; ?>
