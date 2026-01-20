<?php
session_start();
include("baglanti.php");

if (!isset($_SESSION["kullanici_adi"])) {
    header("Location: giris.php");
    exit();
}

$kullanici = $_SESSION["kullanici_adi"];

// created
$myCreatedStmt = mysqli_prepare($baglanti, "
    SELECT * FROM events WHERE olusturan=? ORDER BY etkinlik_tarihi ASC
");
mysqli_stmt_bind_param($myCreatedStmt, "s", $kullanici);
mysqli_stmt_execute($myCreatedStmt);
$myCreated = mysqli_stmt_get_result($myCreatedStmt);

// joined
$myJoinedStmt = mysqli_prepare($baglanti, "
    SELECT e.* FROM events e
    INNER JOIN event_participants p ON p.event_id=e.id
    WHERE p.kullanici_adi=?
    ORDER BY e.etkinlik_tarihi ASC
");
mysqli_stmt_bind_param($myJoinedStmt, "s", $kullanici);
mysqli_stmt_execute($myJoinedStmt);
$myJoined = mysqli_stmt_get_result($myJoinedStmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Profile</h3>
            <div class="text-muted-custom">
                Logged in as <span class="badge-modern"><?php echo htmlspecialchars($kullanici); ?></span>
            </div>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <button id="themeToggle" class="btn btn-soft btn-sm">🌙 Dark</button>
            <a class="btn btn-soft btn-sm" href="proje2.php">Home</a>
            <a class="btn btn-soft btn-sm" href="events.php">Events</a>
            <a class="btn btn-accent btn-sm" href="create_event.php">+ Create</a>
            <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <div class="card-modern p-3 h-100">
                <h5 class="mb-3">My Created Events</h5>

                <?php if (mysqli_num_rows($myCreated) === 0): ?>
                    <div class="text-muted-custom">You haven't created any events yet.</div>
                <?php endif; ?>

                <?php while($e = mysqli_fetch_assoc($myCreated)): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <strong><?php echo htmlspecialchars(ucfirst($e["aktivite"])); ?></strong>
                            <span class="badge-modern">#<?php echo (int)$e["id"]; ?></span>
                        </div>
                        <div class="text-muted-custom">
                            📅 <?php echo date("d M Y H:i", strtotime($e["etkinlik_tarihi"])); ?><br>
                            📍 <?php echo htmlspecialchars($e["konum"]); ?>
                        </div>

                        <div class="d-flex gap-2 mt-2">
                            <a class="btn btn-accent btn-sm" href="chat.php?event_id=<?php echo (int)$e["id"]; ?>">Open Chat</a>
                            <a class="btn btn-danger btn-sm"
                               href="cancel_event.php?id=<?php echo (int)$e["id"]; ?>"
                               onclick="return confirm('Delete this event?');">Delete</a>
                        </div>
                    </div>
                    <hr>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card-modern p-3 h-100">
                <h5 class="mb-3">Events I Joined</h5>

                <?php if (mysqli_num_rows($myJoined) === 0): ?>
                    <div class="text-muted-custom">You haven't joined any events yet.</div>
                <?php endif; ?>

                <?php while($e = mysqli_fetch_assoc($myJoined)): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <strong><?php echo htmlspecialchars(ucfirst($e["aktivite"])); ?></strong>
                            <span class="badge-modern">#<?php echo (int)$e["id"]; ?></span>
                        </div>
                        <div class="text-muted-custom">
                            📅 <?php echo date("d M Y H:i", strtotime($e["etkinlik_tarihi"])); ?><br>
                            📍 <?php echo htmlspecialchars($e["konum"]); ?><br>
                            👤 <?php echo htmlspecialchars($e["olusturan"]); ?>
                        </div>

                        <div class="d-flex gap-2 mt-2">
                            <a class="btn btn-accent btn-sm" href="chat.php?event_id=<?php echo (int)$e["id"]; ?>">Open Chat</a>
                            <a class="btn btn-soft btn-sm" href="events.php?type=<?php echo urlencode($e["aktivite"]); ?>">Similar</a>
                        </div>
                    </div>
                    <hr>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

</div>

<script src="theme.js"></script>
</body>
</html>
