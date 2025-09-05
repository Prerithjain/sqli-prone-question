
<?php
require_once 'db.php';
$id = $_GET['id'] ?? '1';
// VULNERABLE: no casting, direct concatenation
$sql = "SELECT id, name, price FROM products WHERE id = $id";
$res = $mysqli->query($sql);
$row = $res ? $res->fetch_assoc() : null;
$err = $res ? '' : $mysqli->error;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Product — SQLi CTF</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial; margin: 2rem; }
    code { background: #f6f8fa; padding: 0.15rem 0.35rem; border-radius: 6px; }
  </style>
</head>
<body>
  <h1>Product Details</h1>
  <p>GET parameter: <code>id</code></p>
  <p>Query: <code><?php echo htmlspecialchars($sql); ?></code></p>
  <?php if ($row): ?>
    <p><strong><?php echo htmlspecialchars($row['name']); ?></strong> — $<?php echo htmlspecialchars($row['price']); ?></p>
  <?php else: ?>
    <p>No product. <?php echo htmlspecialchars($err); ?></p>
  <?php endif; ?>
  <p><a href="index.php">← back</a></p>
</body>
</html>
