<?php
session_start();
include("baglanti.php");

if (!isset($_SESSION["kullanici_adi"])) {
    http_response_code(401);
    exit("Unauthorized");
}

$kullanici = $_SESSION["kullanici_adi"];
$event_id  = isset($_GET["event_id"]) ? (int)$_GET["event_id"] : 0;
$after_id  = isset($_GET["after_id"]) ? (int)$_GET["after_id"] : 0;

if ($event_id <= 0) {
    http_response_code(400);
    exit("Bad request");
}

// participant check
$partStmt = mysqli_prepare($baglanti, "SELECT id FROM event_participants WHERE event_id=? AND kullanici_adi=?");
mysqli_stmt_bind_param($partStmt, "is", $event_id, $kullanici);
mysqli_stmt_execute($partStmt);
$partRes = mysqli_stmt_get_result($partStmt);
if (mysqli_num_rows($partRes) === 0) {
    http_response_code(403);
    exit("Access denied");
}

// new messages only
$msgStmt = mysqli_prepare($baglanti, "
    SELECT id, kullanici_adi, mesaj, created_at
    FROM event_messages
    WHERE event_id=? AND id > ?
    ORDER BY id ASC
");
mysqli_stmt_bind_param($msgStmt, "ii", $event_id, $after_id);
mysqli_stmt_execute($msgStmt);
$msgRes = mysqli_stmt_get_result($msgStmt);

while ($m = mysqli_fetch_assoc($msgRes)) {
?>
    <div class="mb-3" data-msg-id="<?php echo (int)$m['id']; ?>">
        <div class="d-flex justify-content-between align-items-center">
            <strong><?php echo htmlspecialchars($m["kullanici_adi"]); ?></strong>
            <span class="text-muted-custom" style="font-size: 12px;">
                <?php echo date("d M Y H:i", strtotime($m["created_at"])); ?>
            </span>
        </div>
        <div><?php echo nl2br(htmlspecialchars($m["mesaj"])); ?></div>
    </div>
    <hr>
<?php
}
