
<?php
require_once 'db.php';
// Reads user ID from cookie and queries it; supports time-based blind via injected SLEEP()
$uid = $_COOKIE['uid'] ?? '1';
$debug = isset($_GET['debug']) ? true : false;
// VULNERABLE
$sql = "SELECT username FROM users WHERE id = " . $uid;
$start = microtime(true);
$res = $mysqli->query($sql);
$duration = microtime(true) - $start;
$user = $res && $res->num_rows ? $res->fetch_row()[0] : null;

// A small helper to fetch the blind flag (goal: extract it with blind injection)
$flag = null;
$fr = $mysqli->query("SELECT flag FROM flags WHERE challenge='blind'");
if ($fr) { $flag = $fr->fetch_row()[0]; }

header('X-Query-Time: ' . number_format($duration, 3) . 's');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Blind SQLi — Cookie</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial; margin: 2rem; }
    code { background: #f6f8fa; padding: 0.15rem 0.35rem; border-radius: 6px; }
  </style>
</head>
<body>
  <h1>Blind SQLi (Time-Based)</h1>
  <p>This endpoint reads the <code>uid</code> cookie inside a SQL query. Cause conditional delays with <code>SLEEP()</code>.</p>
  <p>Current cookie: <code><?php echo htmlspecialchars($uid); ?></code></p>
  <?php if ($debug): ?>
  <p>Query executed: <code><?php echo htmlspecialchars($sql); ?></code></p>
  <?php endif; ?>
  <p>Last query took: <strong><?php echo number_format($duration, 3); ?>s</strong> (also in <code>X-Query-Time</code> header)</p>
  <p>Tip: Try payloads like <code>1 AND IF((SELECT SUBSTRING(flag,1,1) FROM flags WHERE challenge='blind')='f', SLEEP(3), 0)</code></p>
  <p><a href="index.php">← back</a></p>
</body>
</html>
