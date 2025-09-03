<?php
class Pembeli {
    private $kartuMember;
    private $totalBelanja;
    private $diskon = 0;

    // Setter
    public function setKartuMember($status) {
        $this->kartuMember = $status;
    }
    public function setTotalBelanja($jumlah) {
        $this->totalBelanja = $jumlah;
    }

    // Getter
    public function getKartuMember() {
        return $this->kartuMember;
    }
    public function getTotalBelanja() {
        return $this->totalBelanja;
    }
    public function getDiskon() {
        return $this->diskon;
    }
    public function getTotalBayar() {
        return $this->totalBelanja - $this->diskon;
    }

    // Logika diskon
    public function hitungDiskon() {
        switch($this->kartuMember){
            case "ya":
                if($this->totalBelanja > 500000){
                    $this->diskon = 50000;
                } elseif($this->totalBelanja > 100000){
                    $this->diskon = 15000;
                }
                break;

            case "tidak":
                if($this->totalBelanja > 100000){
                    $this->diskon = 5000;
                }
                break;
         }
    }
}

// Pemakaian class
$pembeli = new Pembeli();
$pembeli->setKartuMember("ya");
$pembeli->setTotalBelanja(334000);
$pembeli->hitungDiskon();

// Output
echo "Apakah ada kartu member: " . $pembeli->getKartuMember() . "<br>";
echo "Total Belanja: Rp " . $pembeli->getTotalBelanja() . "<br>";
echo "Diskon: Rp " . $pembeli->getDiskon() . "<br>";
echo "Total Bayar: Rp " . $pembeli->getTotalBayar();
?>
