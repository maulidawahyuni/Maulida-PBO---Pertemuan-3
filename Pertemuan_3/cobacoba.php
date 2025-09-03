<?php
class Pembeli {
    private $kartuMember;

    public function setKartuMember($status) {
        $kartuMember = $status; // ❌ hanya variabel lokal
    }

    public function getKartuMember() {
        return $this->kartuMember; // tetap ambil dari properti objek
    }
}

$pembeli = new Pembeli();
$pembeli->setKartuMember("ya");
echo $pembeli->getKartuMember(); // Output: (kosong)
?>