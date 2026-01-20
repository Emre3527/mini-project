<?php
session_start();
include("baglanti.php");

$username_err = "";
$parola_err = "";

if(isset($_POST["giris"])) {

    if(empty($_POST["kullaniciadi"])) {
        $username_err = "Username cannot be empty";
    } else {
        $username = $_POST["kullaniciadi"];
    }

    if(empty($_POST["parola"])) {
        $parola_err = "Password cannot be empty";
    } else {
        $parola = $_POST["parola"];
    }

    if(empty($username_err) && empty($parola_err)) {

        $sec = "SELECT * FROM kullanicilar WHERE kullanici_adi='$username'";
        $calistir = mysqli_query($baglanti, $sec);

        if(mysqli_num_rows($calistir) == 1) {

            $kayit = mysqli_fetch_assoc($calistir);
            $hash = $kayit["parola"];

            if(password_verify($parola, $hash)) {

                $_SESSION["kullanici_adi"] = $kayit["kullanici_adi"];
                $_SESSION["email"] = $kayit["email"];

                header("Location: profile.php");
                exit();
            } else {
                $parola_err = "Incorrect password";
            }
        } else {
            $username_err = "User not found";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <div class="card-modern p-5 mx-auto" style="max-width:420px;">

        <div class="d-flex justify-content-end mb-3">
            <button id="themeToggle" class="btn btn-soft btn-sm">🌙 Dark</button>
        </div>

        <h3 class="mb-4">Login</h3>

        <form method="POST">
            <input type="text" name="kullaniciadi" class="form-control mb-3" placeholder="Username">
            <small class="text-danger"><?php echo $username_err; ?></small>

            <input type="password" name="parola" class="form-control mb-3" placeholder="Password">
            <small class="text-danger"><?php echo $parola_err; ?></small>

            <button name="giris" class="btn btn-accent w-100 mt-3">Login</button>

            <a href="kayit.php" class="btn btn-outline-primary w-100 mt-2">
    Kayıt Ol
</a>

        </form>

    </div>
</div>

<script src="theme.js"></script>
</body>
</html>
