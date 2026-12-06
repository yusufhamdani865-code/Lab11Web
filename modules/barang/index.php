
<?php
$dataBarang = [];
$pesan = "";

try {
    $db = new Database();
    $dataBarang = $db->getAllBarang();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan pada database.";
}
?>

<h2>Data Barang</h2>

<?php if ($pesan): ?>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>

<a href="index.php?page=barang/tambah">Tambah Barang</a>
<br><br>

<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Jual</th>
        <th>Harga Beli</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($dataBarang as $row): ?>
    <?php
        $gambar = $row['gambar'] ?? '';

        if (!empty($gambar) && strpos($gambar, '/') === false) {
            $gambar = 'gambar/' . $gambar;
        }
    ?>

    <tr>
        <td>
            <?php if (!empty($gambar)): ?>
                <img src="<?= htmlspecialchars($gambar, ENT_QUOTES, "UTF-8") ?>"
                     alt="<?= htmlspecialchars($row['nama'], ENT_QUOTES, "UTF-8") ?>"
                     class="gambar-barang" width="60">
            <?php else: ?>
                <span>Tidak ada gambar</span>
            <?php endif; ?>
        </td>

        <td><?= htmlspecialchars($row['nama'], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($row['kategori'], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= number_format((float)$row['harga_jual'], 0, ',', '.') ?></td>
        <td><?= number_format((float)$row['harga_beli'], 0, ',', '.') ?></td>
        <td><?= (int)$row['stok'] ?></td>

        <td>
            <!-- Tombol Ubah -->
            <a href="index.php?page=barang/ubah&id=<?= (int)$row['id_barang'] ?>"
               style="display:inline-block; background-color:#198754; color:white; padding:10px 18px; text-decoration:none; border-radius:4px; margin-right:5px;">
                Ubah
            </a>

            <!-- Tombol Hapus -->
            <form method="post" action="index.php?page=barang/hapus"
                  style="display:inline"
                  onsubmit="return confirm('Yakin ingin menghapus data?')">

                <input type="hidden" name="id"
                       value="<?= (int)$row['id_barang'] ?>">

                <button type="submit"
                        style="background-color:#dc3545; color:white; padding:10px 18px; border:none; border-radius:4px; cursor:pointer;">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
