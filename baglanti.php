<?php
$host = "localhost";
$kullanici = "root";
$parola = "";
$vt = "uyelik2";

$baglanti = mysqli_connect($host, $kullanici, $parola, $vt);
mysqli_set_charset($baglanti, "UTF8");

if (!$baglanti) {
    die("Database connection failed");
}
