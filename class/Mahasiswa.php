
<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

$mhs1 = new Mahasiswa("312510049", "Yusuf Hamdani", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510050", "Andi", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510051", "Budi", "Manajemen Informatika");

$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

$mhs1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Setelah Perubahan Program Studi</h3>";
$mhs1->tampilkanData();
?>
