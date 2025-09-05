
<?php
require_once 'db.php';
$q = $_GET['q'] ?? '';
$rows = [];
$error = '';

if ($q !== '') {
  // VULNERABLE: unsanitized interpolation in LIKE
  $sql = "SELECT id, name, price FROM products WHERE name LIKE '%$q%'";
  $res = $mysqli->query($sql);
  if ($res) {
    while ($r = $res->fetch_assoc()) $rows[] = $r;
  } else {
    $error = $mysqli->error;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Search — SQLi CTF</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial; margin: 2rem; }
    input { padding: 0.5rem; border: 1px solid #ddd; border-radius: 8px; width: 320px; }
    table { border-collapse: collapse; margin-top: 1rem; }
    th, td { border: 1px solid #ddd; padding: 0.5rem 0.75rem; }
  </style>
</head>
<body>
  <h1>Product Search</h1>
  <form method="GET">
    <input name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="search term">
    <button>Search</button>
  </form>
  <?php if ($q !== ''): ?>
    <p><small>Query: <code><?php echo htmlspecialchars($sql); ?></code></small></p>
  <?php endif; ?>
  <?php if ($error): ?><p>Error: <?php echo htmlspecialchars($error); ?></p><?php endif; ?>
  <table>
    <tr><th>ID</th><th>Name</th><th>Price</th></tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo htmlspecialchars($r['id']); ?></td>
        <td><?php echo htmlspecialchars($r['name']); ?></td>
        <td><?php echo htmlspecialchars($r['price']); ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p><a href="index.php">← back</a></p>
</body>
</html>
