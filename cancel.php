<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["kullanici_adi"])) {
    header("Location: giris.php");
    exit();
}

$kullanici = $_SESSION["kullanici_adi"];

if(isset($_GET["id"])) {

    $id = intval($_GET["id"]);

    // Kullanıcı sadece kendi kaydını silebilir
    mysqli_query($baglanti,
        "DELETE FROM aktiviteler WHERE id=$id AND kullanici_adi='$kullanici'"
    );

    echo "<script>alert('Aktivite iptal edildi!'); window.location='profile.php';</script>";
    exit();
}

echo "Hatalı istek!";
?>
