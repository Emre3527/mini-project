<?php
session_start();
include("baglanti.php");

$kullanici = $_SESSION["kullanici_adi"] ?? null;

$type = trim($_GET["type"] ?? "");

$sql = "SELECT * FROM events WHERE etkinlik_tarihi > NOW()";
$params = [];
$types = "";

if ($type !== "") {
    $sql .= " AND aktivite = ?";
    $params[] = $type;
    $types .= "s";
}

$sql .= " ORDER BY etkinlik_tarihi ASC";

$stmt = mysqli_prepare($baglanti, $sql);
if (!$stmt) die("Query error");

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Upcoming Events</h3>
            <div class="text-muted-custom">
                <?php if ($type !== ""): ?>
                    Filter: <span class="badge-modern"><?php echo htmlspecialchars(ucfirst($type)); ?></span>
                <?php else: ?>
                    Browse events and hop into chats.
                <?php endif; ?>
            </div>
        </div>

        <div class="d-flex gap-2 align-items-center">
            <button id="themeToggle" class="btn btn-soft btn-sm">🌙 Dark</button>
            <a class="btn btn-soft btn-sm" href="proje2.php">Home</a>
            <a class="btn btn-accent btn-sm" href="create_event.php<?php echo $type ? ('?type='.urlencode($type)) : ''; ?>">
                + Create
            </a>
            <?php if ($kullanici): ?>
                <a class="btn btn-soft btn-sm" href="profile.php">Profile</a>
            <?php else: ?>
                <a class="btn btn-soft btn-sm" href="giris.php">Login</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (mysqli_num_rows($result) === 0): ?>
        <div class="card-modern p-4">
            <div class="fw-semibold mb-1">No upcoming events</div>
            <div class="text-muted-custom">Create one and become the main character 😄</div>
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <?php while($e = mysqli_fetch_assoc($result)): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card-modern p-3 h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="fw-semibold">
                            <?php echo htmlspecialchars(ucfirst($e["aktivite"])); ?>
                        </div>
                        <span class="badge-modern">#<?php echo (int)$e["id"]; ?></span>
                    </div>

                    <div class="mt-2 text-muted-custom">
                        📅 <?php echo date("d M Y H:i", strtotime($e["etkinlik_tarihi"])); ?><br>
                        📍 <?php echo htmlspecialchars($e["konum"]); ?><br>
                        👤 <?php echo htmlspecialchars($e["olusturan"]); ?>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <?php if ($kullanici): ?>
                            <a href="join_event.php?id=<?php echo (int)$e["id"]; ?>" class="btn btn-accent btn-sm w-100">
                                Join & Chat
                            </a>
                        <?php else: ?>
                            <a href="giris.php" class="btn btn-accent btn-sm w-100">
                                Login to Join
                            </a>
                        <?php endif; ?>
                        <a href="events.php?type=<?php echo urlencode($e["aktivite"]); ?>" class="btn btn-soft btn-sm">
                            Similar
                        </a>
                    </div>

                </div>
            </div>
        <?php endwhile; ?>
    </div>

</div>

<script src="theme.js"></script>
</body>
</html>
