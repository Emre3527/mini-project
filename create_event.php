<?php
session_start();
include("baglanti.php");

if (!isset($_SESSION["kullanici_adi"])) {
    header("Location: giris.php");
    exit();
}

$kullanici = $_SESSION["kullanici_adi"];
$prefillType = trim($_GET["type"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aktivite = trim($_POST["aktivite"] ?? "");
    $tarih = trim($_POST["etkinlik_tarihi"] ?? "");
    $konum = trim($_POST["konum"] ?? "");

    if ($aktivite === "" || $tarih === "" || $konum === "") {
        die("Missing fields");
    }

    // datetime-local => 2026-01-14T19:30
    $tarih = str_replace("T", " ", $tarih);

    $stmt = mysqli_prepare($baglanti, "
        INSERT INTO events (aktivite, etkinlik_tarihi, konum, olusturan)
        VALUES (?, ?, ?, ?)
    ");
    if (!$stmt) die("Insert error");

    mysqli_stmt_bind_param($stmt, "ssss", $aktivite, $tarih, $konum, $kullanici);
    mysqli_stmt_execute($stmt);

    $event_id = mysqli_insert_id($baglanti);

    $stmt2 = mysqli_prepare($baglanti, "
        INSERT INTO event_participants (event_id, kullanici_adi)
        VALUES (?, ?)
    ");
    if ($stmt2) {
        mysqli_stmt_bind_param($stmt2, "is", $event_id, $kullanici);
        mysqli_stmt_execute($stmt2);
    }

    header("Location: events.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Create Event</h3>
            <div class="text-muted-custom">Tell people what, when, where.</div>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <button id="themeToggle" class="btn btn-soft btn-sm">🌙 Dark</button>
            <a class="btn btn-soft btn-sm" href="events.php">← Events</a>
            <a class="btn btn-soft btn-sm" href="profile.php">Profile</a>
        </div>
    </div>

    <div class="card-modern p-4 mx-auto" style="max-width: 560px;">
        <form method="POST">
            <label class="form-label">Activity</label>
            <input name="aktivite" class="form-control mb-3"
                   placeholder="camping, running..."
                   value="<?php echo htmlspecialchars($prefillType); ?>" required>

            <label class="form-label">Event Date & Time</label>
            <input type="datetime-local" name="etkinlik_tarihi" class="form-control mb-3" required>

            <label class="form-label">Location</label>
            <input name="konum" class="form-control mb-4"
                   placeholder="Example: City Park" required>

            <button class="btn btn-accent w-100">Create</button>
        </form>
    </div>

</div>

<script src="theme.js"></script>
</body>
</html>
