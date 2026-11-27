<?php

require_once "Kucing.php";
require_once "Anjing.php";

$kucing = new Kucing();
$kucing->setNama("Mbun");
$kucing->setUmur(2);

$anjing = new Anjing();
$anjing->setNama("Rocky");
$anjing->setUmur(3);

echo "<h2>Data Hewan</h2>";

echo "Nama : " . $kucing->getNama() . "<br>";
echo "Umur : " . $kucing->getUmur() . "tahun<br>";
echo "Jenis: Kucing<br>";
echo "Suara: " . $kucing->getSuara() . "<br><br>";

echo "Nama : " . $anjing->getNama() . "<br>";
echo "Umur : " . $anjing->getUmur() . "tahun<br>";
echo "Jenis: Anjing<br>";
echo "Suara: " . $anjing->getSuara() . "<br><br>";

?>
