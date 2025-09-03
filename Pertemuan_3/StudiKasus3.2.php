<?php
$mahasiswa = array(
    array("Mahasiswa 1", 55),
    array("Mahasiswa 2", 66),
    array("Mahasiswa 3", 77),
    array("Mahasiswa 4", 88),
    array("Mahasiswa 5", 99),
    array("Mahasiswa 6", 11),
    array("Mahasiswa 7", 22),
    array("Mahasiswa 8", 33),
    array("Mahasiswa 9", 44),
    array("Mahasiswa 10", 55)
);

echo "<table border='1'>";
echo "<tr><th>No</th><th>Nama</th><th>Nilai</th><th>Keterangan</th></tr>";

for ($i = 0; $i < count($mahasiswa); $i++) {
    $nama = $mahasiswa[$i][0];
    $nilai = $mahasiswa[$i][1];

    if ($nilai % 2 == 0) {
        $keterangan = "Nilai Angka Genap";
    } else {
        $keterangan = "Nilai Angka Ganjil";
    }

    echo "<tr>";
    echo "<td>" . ($i + 1) . "</td>";
    echo "<td>$nama</td>";
    echo "<td>$nilai</td>";
    echo "<td>$keterangan</td>";
    echo "</tr>";
}

echo "</table>";
?>
