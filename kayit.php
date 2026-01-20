<?php
session_start();
include("baglanti.php");

$username_err = "";
$email_err = "";
$parola_err = "";
$parolatkr_err = "";

if(isset($_POST["kaydet"])) {

    if(empty($_POST["kullaniciadi"])) {
        $username_err = "Username cannot be empty";
    } elseif(strlen($_POST["kullaniciadi"]) < 6) {
        $username_err = "Username must be at least 6 characters";
    } else {
        $username = $_POST["kullaniciadi"];
    }

    if(empty($_POST["email"])) {
        $email_err = "Email cannot be empty";
    } elseif(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $email_err = "Invalid email";
    } else {
        $email = $_POST["email"];
    }

    if(empty($_POST["parola"])) {
        $parola_err = "Password cannot be empty";
    }

    if(empty($_POST["parolatkr"])) {
        $parolatkr_err = "Confirm password cannot be empty";
    } elseif($_POST["parola"] != $_POST["parolatkr"]) {
        $parolatkr_err = "Passwords do not match";
    }

    if(empty($username_err) && empty($email_err) && empty($parola_err) && empty($parolatkr_err)) {

        $hashliParola = password_hash($_POST["parola"], PASSWORD_DEFAULT);

        $ekle = "INSERT INTO kullanicilar (kullanici_adi, email, parola)
                 VALUES ('$username', '$email', '$hashliParola')";

        if(mysqli_query($baglanti, $ekle)){
            $_SESSION["kullanici_adi"] = $username;
            $_SESSION["email"] = $email;
            header("Location: profile.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <div class="card-modern p-5 mx-auto" style="max-width:460px;">

        <div class="d-flex justify-content-end mb-3">
            <button id="themeToggle" class="btn btn-soft btn-sm">🌙 Dark</button>
        </div>

        <h3 class="mb-4">Register</h3>

        <form method="POST">
            <input type="text" name="kullaniciadi" class="form-control mb-3" placeholder="Username">
            <small class="text-danger"><?php echo $username_err; ?></small>

            <input type="email" name="email" class="form-control mb-3" placeholder="Email">
            <small class="text-danger"><?php echo $email_err; ?></small>

            <input type="password" name="parola" class="form-control mb-3" placeholder="Password">
            <small class="text-danger"><?php echo $parola_err; ?></small>

            <input type="password" name="parolatkr" class="form-control mb-3" placeholder="Confirm Password">
            <small class="text-danger"><?php echo $parolatkr_err; ?></small>

            <button name="kaydet" class="btn btn-accent w-100 mt-3">Register</button>
        </form>

    </div>
</div>

<script src="theme.js"></script>
</body>
</html>
