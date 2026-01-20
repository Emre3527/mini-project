<?php
session_start();
include("baglanti.php");

if(!isset($_SESSION["kullanici_adi"])) {
    header("Location: giris.php");
    exit();
}

$kullanici = $_SESSION["kullanici_adi"];
$aktivite = $_GET["type"] ?? "";

$aktivite = mysqli_real_escape_string($baglanti, $aktivite);

$sonuc = mysqli_query($baglanti, "
    SELECT DISTINCT kullanici_adi 
    FROM aktiviteler 
    WHERE aktivite='$aktivite'
    AND kullanici_adi != '$kullanici'
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Matches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">

    <div class="d-flex justify-content-end mb-3">
        <button id="themeToggle" class="btn btn-soft btn-sm">🌙 Dark</button>
    </div>

    <div class="card-modern p-4 p-md-5">

        <h3 class="mb-3">
            Other Users Joined in 
            <span class="badge-modern"><?php echo ucfirst($aktivite); ?></span>
        </h3>

        <ul class="list-group mt-4">
            <?php 
            if(mysqli_num_rows($sonuc) == 0){
                echo "<li class='list-group-item text-center text-muted-custom'>
                        No other users have joined this activity yet 😔
                      </li>";
            }

            while($row = mysqli_fetch_assoc($sonuc)): ?>
                <li class="list-group-item d-flex align-items-center justify-content-between"
                    style="background: var(--card); color: var(--text); border-color: var(--border);">
                    <span><?php echo $row["kullanici_adi"]; ?></span>
                    <span class="badge-modern">Active</span>
                </li>
            <?php endwhile; ?>
        </ul>

        <a href="profile.php" class="btn btn-soft mt-4">
            ← Back to Profile
        </a>

    </div>

</div>

<script src="theme.js"></script>
</body>
</html>
