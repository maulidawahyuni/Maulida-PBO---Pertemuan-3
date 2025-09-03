<?php
$nilai = 88;

if($nilai >= 85){
    $grade = "A";
} elseif($nilai >= 75){
    $grade = "B";
} elseif($nilai >= 65){
    $grade = "C";
} elseif($nilai >= 55){
    $grade = "D";
} elseif($nilai >= 45){
    $grade = "E";
} else {
    $grade = "F";
}

echo "Nilai anda: $nilai<br>";
echo "Grade: $grade";
?>
