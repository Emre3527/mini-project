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
    die("Invalid event");
}

// event var mı?
$chk = mysqli_prepare($baglanti, "SELECT id FROM events WHERE id=?");
mysqli_stmt_bind_param($chk, "i", $event_id);
mysqli_stmt_execute($chk);
$r = mysqli_stmt_get_result($chk);
if (mysqli_num_rows($r) === 0) {
    die("Event not found");
}

// zaten katıldı mı?
$kontrol = mysqli_prepare($baglanti, "
    SELECT id FROM event_participants
    WHERE event_id=? AND kullanici_adi=?
");
mysqli_stmt_bind_param($kontrol, "is", $event_id, $kullanici);
mysqli_stmt_execute($kontrol);
$kontrolRes = mysqli_stmt_get_result($kontrol);

if (mysqli_num_rows($kontrolRes) === 0) {
    $ins = mysqli_prepare($baglanti, "
        INSERT INTO event_participants (event_id, kullanici_adi)
        VALUES (?, ?)
    ");
    mysqli_stmt_bind_param($ins, "is", $event_id, $kullanici);
    mysqli_stmt_execute($ins);
}

header("Location: chat.php?event_id=$event_id");
exit();
