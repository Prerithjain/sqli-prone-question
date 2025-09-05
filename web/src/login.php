
<?php
require_once 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = $_POST['username'] ?? '';
  $p = $_POST['password'] ?? '';
  // VULNERABLE: direct string interpolation
  $sql = "SELECT id, username FROM users WHERE username = '$u' AND password = '$p' LIMIT 1";
  $res = $mysqli->query($sql);
  if ($res && $res->num_rows === 1) {
    $row = $res->fetch_assoc();
    // Fetch flag to display on "success"
    $flagRes = $mysqli->query("SELECT flag FROM flags WHERE challenge='login'");
    $flag = $flagRes ? $flagRes->fetch_row()[0] : 'flag{missing_flag}';
    $message = "Welcome, " . htmlspecialchars($row['username']) . "! FLAG: " . htmlspecialchars($flag);
  } else {
    $message = "Invalid credentials.";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login — SQLi CTF</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial; margin: 2rem; }
    form { display: grid; gap: 0.5rem; max-width: 320px; }
    input { padding: 0.5rem; border: 1px solid #ddd; border-radius: 8px; }
    button { padding: 0.5rem 0.8rem; border: 0; border-radius: 8px; cursor: pointer; }
  </style>
</head>
<body>
  <h1>Login</h1>
  <p>Try bypassing authentication using SQL injection.</p>
  <form method="POST">
    <input name="username" placeholder="username" autocomplete="off">
    <input name="password" placeholder="password" type="password">
    <button>Sign in</button>
  </form>
  <p><?php echo $message; ?></p>
  <p><a href="index.php">← back</a></p>
</body>
</html>
