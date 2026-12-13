<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllBarang()
    {
        $result = $this->conn->query("SELECT * FROM data_barang");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarang($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insertBarang($nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("ssiiis", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar);
        return $stmt->execute();
    }

    public function updateBarang($id, $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang
             SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?, gambar=?
             WHERE id_barang=?"
        );

        $stmt->bind_param("ssiiisi", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar, $id);
        return $stmt->execute();
    }
public function deleteBarang($id)
{
    $stmt = $this->conn->prepare(
        "DELETE FROM data_barang WHERE id_barang=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    // true hanya jika benar-benar ada baris yang terhapus
    return $stmt->affected_rows > 0;
}

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $nama,
            $email,
            $passwordHash,
            $role
        );

        return $stmt->execute();
    }


    public function close()
    {
        $this->conn->close();
    }
}
?>