
<?php

class kendaraan {
    public $warna;
    public $bensin;
    public $kecepatan;

    public static $jumlah_kendaraan = 0;

    public function __construct ($warna, $bensin, $kecepatan) {
        $this->warna = $warna;
        $this->bensin = $bensin;
        $this->kecepatan = $kecepatan;
        
        self ::$jumlah_kendaraan++;
    }
    public function __destruct() {
        echo $this->warna . " (" . $this->bensin . ") berbunyi " . $this->kecepatan . "<br>";
    }

    public static function getJumlahKendaraan() {
        return self::$jumlah_kendaraan;
    }
}

$mobilmerah= new Kendaraan ("merah", 50, 0);


echo "<hr>";

echo "Total kendaraan yang berhasil dibuat: " . kendaraan::getJumlahKendaraan() . " ekor. <br>";

unset ($mobilmerah);
if (isset ($mobilmerah)) {
    echo "Status: Objek masih ada di memori. <br>";
    $mobilmerah->kecepatan;
}else{
    echo "sudah tidak ada di memori <br>";
}

?>
