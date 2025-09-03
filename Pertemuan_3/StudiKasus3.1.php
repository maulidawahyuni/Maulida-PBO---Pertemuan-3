<?php
class Kendaraan {
    var $hargaMobil;
    var $tahunPembuatan;
    var $platNomor;

    function statusHarga() {
        if ($this->hargaMobil > 50000000) {
            return "Mahal";
        } else {
            return "Murah";
        }
    }

    function hargaBekas() {
        if ($this->tahunPembuatan > 2005) {
            return $this->hargaMobil * 0.8;
        } elseif ($this->tahunPembuatan > 2000) {
            return $this->hargaMobil * 0.7;
        } else {
            return $this->hargaMobil * 0.6;
        }
    }

    function jumlahPajak() {
        if ($this->tahunPembuatan <= 2017) {
            return $this->hargaMobil * 0.025;
        } else {
            return 0;
        }
    }

    function hariOperasi() {
        if ($this->platNomor % 2 == 1) {
            return "Selasa, Kamis, Sabtu";
        } else {
            return "Senin, Rabu, Jumat, Minggu";
        }
    }

    function statusBBM() {
        return "Mendapat Subsidi";
    }
}

// Contoh penggunaan
$kendaraan1 = new Kendaraan();
$kendaraan1->hargaMobil = 60000000;
$kendaraan1->tahunPembuatan = 2004;
$kendaraan1->platNomor = 1234;

echo "Status Harga: " . $kendaraan1->statusHarga() . "<br>";
echo "Status BBM: " . $kendaraan1->statusBBM() . "<br>";
echo "Harga Bekas: " . $kendaraan1->hargaBekas() . "<br>";
echo "Jumlah Pajak: " . $kendaraan1->jumlahPajak() . "<br>";
echo "Hari Operasi: " . $kendaraan1->hariOperasi();
?>
