<?php
session_start();
include("baglanti.php");

if (!isset($_SESSION["kullanici_adi"])) {
    header("Location: giris.php");
    exit();
}

$kullanici = $_SESSION["kullanici_adi"];
$event_id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($event_id <= 0) {
    die("Invalid request");
}

// sadece olusturan silebilir
$stmt = mysqli_prepare($baglanti, "DELETE FROM events WHERE id=? AND olusturan=?");
mysqli_stmt_bind_param($stmt, "is", $event_id, $kullanici);
mysqli_stmt_execute($stmt);

header("Location: profile.php");
exit();
