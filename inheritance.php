
<?php

class Kendaraan {
    public $warna;
    protected $bensin;
    private $kecepatan;

    public static $jumlah_kendaraan = 0;

    public function __construct ($warna, $bensin, $kecepatan) {

        $this->warna = $warna;
        $this->bensin = $bensin;
        $this->kecepatan = $kecepatan;

        self::$jumlah_kendaraan++;

        echo "Kendaraan {$this->warna} berhasil dibuat.<br>";
    }

    public function __destruct() {

        echo "Objek kendaraan {$this->warna} telah dihapus.<br>";
    }

    public function tancapgas() {
        echo $this->warna . " bensin " . $this->bensin . "<br>";
    }

    public function tampilkanData() {

        echo "Warna: " . $this->warna . "<br>";
        echo "Bensin: " . $this->bensin . "<br>";
        echo "Kecepatan: " . $this->kecepatan . "<br>";
    }

    public static function getJumlahKendaraan() {

        return self::$jumlah_kendaraan;
    }
}

class mobilmerah extends Kendaraan {
    public function tampilkanInfoMobilmerah() {

        echo "<b>Informasi Mobilmerah</b><br>";

        $this->tampilkanData();

        $this->tancapgas();
    }
}

$mobilmerah = new mobilmerah("merah", 50, 0);

$mobilputih = new Kendaraan("putih", 70, 0);
$mobilhitam = new Kendaraan("hitam", 20, 0);
$mobilsilver = new Kendaraan("silver", 50, 3);

echo "<hr>";

$mobilmerah->tampilkanInfoMobilmerah();

echo "<hr>";

$mobilputih->tancapgas();
$mobilhitam->tancapgas();
$mobilsilver->tancapgas();

echo "<hr>";

echo "Total kendaraan yang berhasil dibuat: "
    . Kendaraan::getJumlahKendaraan() . " ekor.<br>";

echo "<hr>";

unset($mobilmerah);

if (isset($mobilmerah)) {

    echo "Objek masih ada di memori. <br>";

} else {

    echo "Objek mobilmerah sudah tidak ada di memori. <br>";
}

?>
