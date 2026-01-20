<?php
session_start();
include("baglanti.php");

if (!isset($_SESSION["kullanici_adi"])) {
    header("Location: giris.php");
    exit();
}

$kullanici = $_SESSION["kullanici_adi"];
$aktivite = $_GET["type"] ?? "";
$aktivite = mysqli_real_escape_string($baglanti, $aktivite);

if ($aktivite === "") {
    die("Activity not found");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $etkinlik_tarihi = $_POST["etkinlik_tarihi"] ?? "";
    $konum = $_POST["konum"] ?? "";

    $etkinlik_tarihi = mysqli_real_escape_string($baglanti, $etkinlik_tarihi);
    $konum = mysqli_real_escape_string($baglanti, $konum);

    if ($etkinlik_tarihi === "" || $konum === "") {
        die("Date/time and location are required.");
    }

    // Aynı kullanıcı aynı aktiviteye zaten katılmış mı?
    $kontrol = mysqli_query($baglanti, "
        SELECT id FROM aktiviteler
        WHERE kullanici_adi='$kullanici' AND aktivite='$aktivite'
        LIMIT 1
    ");

    if (mysqli_num_rows($kontrol) > 0) {
        header("Location: profile.php");
        exit();
    }

    // Kaydet (senin tabloda tarih alanı zaten vardı diye profil sayfasında row['tarih'] gösteriyordun,
    // ama biz asıl etkinlik zamanını etkinlik_tarihi'ne yazıyoruz.)
    mysqli_query($baglanti, "
        INSERT INTO aktiviteler (kullanici_adi, aktivite, etkinlik_tarihi, konum)
        VALUES ('$kullanici', '$aktivite', '$etkinlik_tarihi', '$konum')
    ");

    header("Location: profile.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join <?php echo ucfirst($aktivite); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-end mb-3">
        <button id="themeToggle" class="btn btn-soft btn-sm">🌙 Dark</button>
    </div>

    <div class="card-modern p-4 p-md-5 mx-auto" style="max-width:560px;">
        <h3 class="mb-2">Join <span class="badge-modern"><?php echo ucfirst($aktivite); ?></span></h3>
        <p class="text-muted-custom mb-4">Pick a date/time and location so others know when/where.</p>

        <form method="POST">
            <label class="form-label">Event Date & Time</label>
            <input type="datetime-local" name="etkinlik_tarihi" class="form-control mb-3" required>

            <label class="form-label">Location</label>
            <input type="text" name="konum" class="form-control mb-4" placeholder="Example: City Park" required>

            <button class="btn btn-accent w-100">Join</button>
        </form>

        <a href="proje2.php" class="btn btn-soft mt-3 w-100">← Back</a>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>
