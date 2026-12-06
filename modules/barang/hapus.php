<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    if ($id > 0) {
        try {
            $db = new Database();
            $pesan = $db->deleteBarang($id)
                ? "Data barang berhasil dihapus."
                : "Gagal menghapus data.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada database.";
        }
    } else {
        $pesan = "ID barang tidak valid.";
    }
} else {
    $pesan = "Penghapusan harus lewat tombol Hapus di daftar barang.";
}
?>
<h2>Hapus Barang</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<a href="index.php?page=barang/index">Kembali ke Daftar Barang</a>