
<?php

class Mobil
{
    public $warna;
    public $merek;
    public $harga;

    public function __construct($warna = "Putih", $merek = "Honda", $harga = 150000000)
    {
        $this->warna = $warna;
        $this->merek = $merek;
        $this->harga = $harga;
    }

    public function tampilkanInfo()
    {
        echo "Warna: " . $this->warna . "<br>";
        echo "Merek: " . $this->merek . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }
}
