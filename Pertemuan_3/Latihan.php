<?php
class BarangHarian { 
    var $NamaBarang = "Mie Instan"; 
    var $Harga;
    var $Jumlah;
    var $Total; //tambahkan; di sini

    function HitungTotalPembayaran() {
        $Total = $this->Harga * $this->Jumlah;
        return $Total;
    }
    function StatusPembayaran($Total) {
        if ($Total > 5000){
            return "Mahal";
        } else {
            return "Murah";
        }
    }
}
//mie instan, kopi, air mineral
$Barang1 = new BarangHarian();
$Barang1 -> Harga = 15000;
$Barang1 -> Jumlah = 3;

$Barang2 = new BarangHarian();
$Barang2 -> NamaBarang = "Kopi";
$Barang2 -> Harga = 3000;
$Barang2 -> Jumlah = 3;

$Barang3 = new BarangHarian();
$Barang3 -> NamaBarang = "Air Mineral";
$Barang3 -> Harga = 6000;
$Barang3 -> Jumlah = 3;

echo $Barang1 -> NamaBarang; echo "<br>";
echo $Barang1 -> Harga; echo "<br>";
$Total1 = $Barang1 -> HitungTotalPembayaran(); 
echo $Total1; echo "<br>";
echo $Barang1 -> StatusPembayaran($Total1); echo "<br>";echo "<br>";

echo $Barang2 -> NamaBarang; echo "<br>";
echo $Barang2 -> Harga; echo "<br>";
$Total2 = $Barang2 -> HitungTotalPembayaran(); 
echo $Total2; echo "<br>";
echo $Barang1 -> StatusPembayaran($Total2);echo "<br>";echo "<br>";

echo $Barang3 -> NamaBarang; echo "<br>";
echo $Barang3 -> Harga; echo "<br>";
$Total3 = $Barang3 -> HitungTotalPembayaran(); 
echo $Total3; echo "<br>";
echo $Barang1 -> StatusPembayaran($Total3);echo "<br>";echo "<br>";

$TotalBelanja = $Barang1 -> HitungTotalPembayaran() + $Barang2 -> HitungTotalPembayaran() + $Barang3 -> HitungTotalPembayaran()

?>