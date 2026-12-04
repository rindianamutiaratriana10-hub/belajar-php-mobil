
<?php

class Kendaraan {
    public $warna;
    public $bensin;
    public $kecepatan;

    public function __construct ($warna, $bensin, $kecepatan) {
        $this->warna= $warna;
        $this->bensin = $bensin;
        $this->kecepatan = $kecepatan;
    }
    public function bersuara () {
        echo $this->warna . " berbunyi " . $this->kecepatan . "<br>";
    }
}

// object 1
$mobilmerah= new Kendaraan ("merah", 50 , 0);

// Memanggil method
$mobilmerah->bersuara();

?>