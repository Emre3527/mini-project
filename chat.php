<?php
session_start();
include("baglanti.php");

if (!isset($_SESSION["kullanici_adi"])) {
    header("Location: giris.php");
    exit();
}

$kullanici = $_SESSION["kullanici_adi"];
$event_id = isset($_GET["event_id"]) ? (int)$_GET["event_id"] : 0;

if ($event_id <= 0) die("Event not found");

// event
$evStmt = mysqli_prepare($baglanti, "SELECT * FROM events WHERE id=?");
mysqli_stmt_bind_param($evStmt, "i", $event_id);
mysqli_stmt_execute($evStmt);
$evRes = mysqli_stmt_get_result($evStmt);
$event = mysqli_fetch_assoc($evRes);
if (!$event) die("Event not found");

// participant check
$partStmt = mysqli_prepare($baglanti, "SELECT id FROM event_participants WHERE event_id=? AND kullanici_adi=?");
mysqli_stmt_bind_param($partStmt, "is", $event_id, $kullanici);
mysqli_stmt_execute($partStmt);
$partRes = mysqli_stmt_get_result($partStmt);
if (mysqli_num_rows($partRes) === 0) die("Access denied");

// send message
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mesaj = trim($_POST["mesaj"] ?? "");
    if ($mesaj !== "") {
        $ins = mysqli_prepare($baglanti, "
            INSERT INTO event_messages (event_id, kullanici_adi, mesaj)
            VALUES (?, ?, ?)
        ");
        mysqli_stmt_bind_param($ins, "iss", $event_id, $kullanici, $mesaj);
        mysqli_stmt_execute($ins);
    }
    // redirect is OK (polling will make it feel realtime anyway)
    header("Location: chat.php?event_id=$event_id");
    exit();
}

// messages
$msgStmt = mysqli_prepare($baglanti, "SELECT * FROM event_messages WHERE event_id=? ORDER BY id ASC");
mysqli_stmt_bind_param($msgStmt, "i", $event_id);
mysqli_stmt_execute($msgStmt);
$msgRes = mysqli_stmt_get_result($msgStmt);

// participants
$usersStmt = mysqli_prepare($baglanti, "SELECT kullanici_adi FROM event_participants WHERE event_id=? ORDER BY joined_at ASC");
mysqli_stmt_bind_param($usersStmt, "i", $event_id);
mysqli_stmt_execute($usersStmt);
$usersRes = mysqli_stmt_get_result($usersStmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="theme.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1"><?php echo htmlspecialchars(ucfirst($event["aktivite"])); ?> • Chat</h3>
            <div class="text-muted-custom">
                📅 <?php echo date("d M Y H:i", strtotime($event["etkinlik_tarihi"])); ?>
                &nbsp;•&nbsp; 📍 <?php echo htmlspecialchars($event["konum"]); ?>
                &nbsp;•&nbsp; 👤 <?php echo htmlspecialchars($event["olusturan"]); ?>
            </div>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <button id="themeToggle" class="btn btn-soft btn-sm">🌙 Dark</button>
            <a class="btn btn-soft btn-sm" href="events.php">← Events</a>
            <a class="btn btn-soft btn-sm" href="profile.php">Profile</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card-modern p-3">

                <?php
                // last message id for polling
                $lastId = 0;
                ?>

                <div id="chatScroll" style="max-height: 420px; overflow:auto;">
                    <div id="chatBox">
                        <?php while($m = mysqli_fetch_assoc($msgRes)): ?>
                            <?php $lastId = (int)$m["id"]; ?>
                            <div class="mb-3" data-msg-id="<?php echo (int)$m["id"]; ?>">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong><?php echo htmlspecialchars($m["kullanici_adi"]); ?></strong>
                                    <span class="text-muted-custom" style="font-size: 12px;">
                                        <?php echo date("d M Y H:i", strtotime($m["created_at"])); ?>
                                    </span>
                                </div>
                                <div><?php echo nl2br(htmlspecialchars($m["mesaj"])); ?></div>
                            </div>
                            <hr>
                        <?php endwhile; ?>
                    </div>
                </div>

                <input type="hidden" id="lastMsgId" value="<?php echo (int)$lastId; ?>">

                <form method="POST" class="mt-2">
                    <div class="input-group">
                        <input type="text" name="mesaj" class="form-control" placeholder="Type a message..." required autocomplete="off">
                        <button class="btn btn-accent">Send</button>
                    </div>
                </form>

            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card-modern p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="m-0">Participants</h5>
                    <span class="badge-modern">Event #<?php echo (int)$event_id; ?></span>
                </div>
                <ul class="m-0">
                    <?php while($u = mysqli_fetch_assoc($usersRes)): ?>
                        <li><?php echo htmlspecialchars($u["kullanici_adi"]); ?></li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>
    </div>

</div>

<script src="theme.js"></script>

<script>
// ===== LIVE CHAT (Polling) =====
const eventId = <?php echo (int)$event_id; ?>;
let lastMsgId = parseInt(document.getElementById("lastMsgId").value || "0", 10);

const chatBox = document.getElementById("chatBox");
const chatScroll = document.getElementById("chatScroll");

function isNearBottom() {
  // user yukarı scroll yaptıysa zorla aşağı çekmeyelim (WhatsApp hissi)
  const threshold = 80;
  return (chatScroll.scrollHeight - chatScroll.scrollTop - chatScroll.clientHeight) < threshold;
}

function scrollToBottom() {
  chatScroll.scrollTop = chatScroll.scrollHeight;
}

// sayfa açılınca en alta
scrollToBottom();

async function fetchNewMessages() {
  try {
    const wasNearBottom = isNearBottom();

    const res = await fetch(`chat_fetch.php?event_id=${eventId}&after_id=${lastMsgId}`, {
      cache: "no-store"
    });

    if (!res.ok) return;

    const html = await res.text();
    if (!html.trim()) return;

    chatBox.insertAdjacentHTML("beforeend", html);

    // update lastMsgId
    const msgs = chatBox.querySelectorAll("[data-msg-id]");
    const last = msgs[msgs.length - 1];
    if (last) lastMsgId = parseInt(last.getAttribute("data-msg-id"), 10);

    // kullanıcı en alttaysa auto scroll yap
    if (wasNearBottom) scrollToBottom();
  } catch (e) {
    // sessiz geç
  }
}

// 1 saniyede bir yeni mesaj kontrol et
setInterval(fetchNewMessages, 1000);
</script>

</body>
</html>
