<?php
session_start();

// ======== DATA ADMIN ===========
$admins = [
  "homeroom" => "9chomeroom",
  "classleader" => "9cclassleader",
  "viceclassleader" => "9cviceclassleader"
];

// ======== DATABASE SEDERHANA (SIMULASI) ===========
if (!isset($_SESSION["books"])) {
  $_SESSION["books"] = [
    ["title" => "Harry Potter", "status" => "Available"],
    ["title" => "Laskar Pelangi", "status" => "Unavailable"],
    ["title" => "Sherlock Holmes", "status" => "In repair"],
  ];
}

if (!isset($_SESSION["members"])) {
  $_SESSION["members"] = [
    ["username" => "andi", "password" => "andi123", "books_read" => 4],
    ["username" => "budi", "password" => "budi123", "books_read" => 8],
    ["username" => "citra", "password" => "citra123", "books_read" => 2],
  ];
}

if (!isset($_SESSION["chat"])) {
  $_SESSION["chat"] = [];
}

// ======== LOGIN ===========
if (isset($_POST["login"])) {
  $role = $_POST["role"];
  $username = $_POST["username"];
  $password = $_POST["password"];

  if ($role === "admin") {
    if (isset($admins[$username]) && $admins[$username] === $password) {
      $_SESSION["role"] = "admin";
      $_SESSION["username"] = $username;
    } else {
      $error = "Admin login gagal!";
    }
  } else {
    foreach ($_SESSION["members"] as $m) {
      if ($m["username"] === $username && $m["password"] === $password) {
        $_SESSION["role"] = "member";
        $_SESSION["username"] = $username;
      }
    }
    if (!isset($_SESSION["role"])) $error = "Login member gagal!";
  }
}

// ======== LOGOUT ===========
if (isset($_GET["logout"])) {
  session_destroy();
  header("Location: index.php");
  exit;
}

// ======== ADMIN UBAH STATUS ===========
if (isset($_POST["update_status"]) && $_SESSION["role"] === "admin") {
  $index = $_POST["book_index"];
  $new_status = $_POST["new_status"];
  $_SESSION["books"][$index]["status"] = $new_status;
}

// ======== CHAT ===========
if (isset($_POST["chat"]) && isset($_SESSION["username"])) {
  $msg = htmlspecialchars($_POST["message"]);
  $_SESSION["chat"][] = ["user" => $_SESSION["username"], "text" => $msg];
}

// ======== AJAX CHAT REFRESH ===========
if (isset($_GET["chat_update"])) {
  foreach ($_SESSION["chat"] as $c) {
    echo "<p><b>{$c['user']}:</b> {$c['text']}</p>";
  }
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lap Time Menuju Mimpi</title>
<style>
/* ======== ANIMASI PEMBUKA ======== */
body {
  margin: 0; font-family: 'Poppins', sans-serif;
  background: black; color: white;
  overflow-x: hidden;
}
#intro {
  position: fixed; width: 100%; height: 100%;
  background: black; color: red; font-size: 2em;
  display: flex; align-items: center; justify-content: center;
  flex-direction: column; z-index: 9999;
  animation: fadeout 3s ease 3s forwards;
}
@keyframes fadeout {
  to { opacity: 0; visibility: hidden; }
}
.f1-line {
  width: 0%; height: 4px; background: red;
  animation: lineMove 3s ease-in-out;
}
@keyframes lineMove {
  50% { width: 80%; }
  100% { width: 100%; }
}

/* ======== HALAMAN UTAMA ======== */
.container {
  padding: 20px; max-width: 900px; margin: auto;
}
h1 { text-align: center; color: #ff4040; }
.card {
  background: #1a1a1a; padding: 15px; margin: 10px 0; border-radius: 8px;
}
button {
  background: #ff4040; border: none; padding: 8px 14px; color: white;
  border-radius: 5px; cursor: pointer;
}
button:hover { background: #ff6060; }
input, select {
  padding: 5px; margin: 5px; border-radius: 5px; border: none;
}
.chat-box {
  background: #0d0d0d; height: 200px; overflow-y: auto;
  padding: 10px; border-radius: 5px;
}
</style>
<script>
function refreshChat(){
  fetch('?chat_update=1').then(r=>r.text()).then(t=>{
    document.getElementById('chatBox').innerHTML = t;
  });
}
setInterval(refreshChat, 2000);
</script>
</head>
<body>

<div id="intro">
  <div class="f1-line"></div>
  <h1>🏎️ Lap Time Menuju Mimpi 🏁</h1>
  <p>Get ready to race into knowledge!</p>
</div>

<div class="container">
<?php if (!isset($_SESSION["role"])): ?>
  <h1>Login</h1>
  <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
  <form method="post">
    <label>Pilih Role:</label><br>
    <select name="role">
      <option value="admin">Admin</option>
      <option value="member">Member</option>
    </select><br>
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button name="login">Login</button>
  </form>

<?php else: ?>
  <h1>Selamat datang, <?= $_SESSION["username"]; ?>!</h1>
  <a href="?logout=1"><button>Logout</button></a>

  <?php if ($_SESSION["role"] === "admin"): ?>
    <div class="card">
      <h2>📚 Daftar Buku</h2>
      <?php foreach ($_SESSION["books"] as $i => $b): ?>
        <form method="post" style="margin-bottom:5px;">
          <?= $b["title"]; ?> — 
          <select name="new_status">
            <option><?= $b["status"]; ?></option>
            <option>Available</option>
            <option>Unavailable</option>
            <option>In repair</option>
          </select>
          <input type="hidden" name="book_index" value="<?= $i; ?>">
          <button name="update_status">Ubah</button>
        </form>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="card">
    <h2>👥 Daftar Anggota</h2>
    <ul>
    <?php foreach ($_SESSION["members"] as $m): ?>
      <li><?= $m["username"]; ?> — Buku dibaca: <?= $m["books_read"]; ?></li>
    <?php endforeach; ?>
    </ul>
  </div>

  <div class="card">
    <h2>🏆 Ranking Pembaca Buku Terbanyak</h2>
    <?php
      $sorted = $_SESSION["members"];
      usort($sorted, fn($a,$b)=>$b["books_read"]-$a["books_read"]);
      foreach ($sorted as $r) echo "<p>{$r['username']} - {$r['books_read']} buku</p>";
    ?>
  </div>

  <div class="card">
    <h2>💬 Chat Pojok Baca</h2>
    <div class="chat-box" id="chatBox">
      <?php foreach ($_SESSION["chat"] as $c): ?>
        <p><b><?= $c["user"]; ?>:</b> <?= $c["text"]; ?></p>
      <?php endforeach; ?>
    </div>
    <form method="post" style="margin-top:10px;">
      <input type="text" name="message" placeholder="Ketik pesan..." required>
      <button name="chat">Kirim</button>
    </form>
  </div>
<?php endif; ?>
</div>
</body>
</html>