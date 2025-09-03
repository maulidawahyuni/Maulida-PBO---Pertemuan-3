<?php
//class properties
class Kendaraan {
    var $NamaKendaraan;
    var $Harga;
    var $BahanBakar;
    var $Kapasitas;
    var $Warna;

    function getMerek() {
        return $this->NamaKendaraan;
    }

    function setMerek($y){
        $this->NamaKendaraan=$y;
    }

    function getHarga(){
        return $this->Harga;
    }

    function setHarga($x){
        $this->Harga=$x;
    }
}

$kendaraan1 = new Kendaraan();
$kendaraan1->setMerek("Yamaha MIO");
$kendaraan1->setHarga(15000000);
echo $kendaraan1->getMerek()."<br>";
echo $kendaraan1->getHarga()."<br>";
?>
