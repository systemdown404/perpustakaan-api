<?php
$buku = ["judul" => "Laskar Pelangi", "penulis" => "Andrea Hirata", "tahun" => 2005, "tersedia" => true];

$json = json_encode($buku);
echo $json . PHP_EOL;

$data = json_decode($json, true);
echo $data["judul"];