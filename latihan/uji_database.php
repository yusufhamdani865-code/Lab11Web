
<?php
require_once __DIR__ . '/../class/Database.php';

try {
    $db = new Database();
    $dataBarang = $db->getAllBarang();
?>

<h2>Pengujian Class Database</h2>

<div class="card">
    <h3>Status Koneksi</h3>
    <p>Koneksi database berhasil!</p>

    <h3>Data Barang dari Database</h3>

    <table>
        <tr>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Stok</th>
        </tr>

        <?php foreach ($dataBarang as $barang): ?>
        <tr>
            <td><?= htmlspecialchars($barang["nama"]) ?></td>
            <td><?= htmlspecialchars($barang["kategori"]) ?></td>
            <td><?= number_format($barang["harga_jual"], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($barang["stok"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php
    $db->close();

} catch (Throwable $e) {
    echo "<h2>Pengujian Database Gagal</h2>";
    echo "<div class='card'>";
    echo htmlspecialchars($e->getMessage());
    echo "</div>";
}
?>
