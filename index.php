 
 <?php

 class kendaraan{
    public $warna;
    public $bensin;
    public $kecepatan;
 
    public function tancapgas() {
        echo $this->warna . " bensin " . $this->kecepatan. "<br>";
    }
 }
  $mobilmerah = new Kendaraan();
  $mobilmerah->warna = "mobilmerah";
  $mobilmerah->bensin = "50";
  $mobilmerah->kecepatan = "0";

  $mobilmerah->tancapgas();

  ?>

 