
<?php
// Simple landing page listing challenges
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>SQLi CTF — Vulnerable Lab</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial; margin: 2rem; }
    .card { border: 1px solid #ddd; border-radius: 12px; padding: 1rem 1.5rem; margin-bottom: 1rem; }
    a { text-decoration: none; }
    code { background: #f6f8fa; padding: 0.15rem 0.35rem; border-radius: 6px; }
  </style>
</head>
<body>
  <h1>SQLi CTF — Vulnerable Lab</h1>
  <p><strong>For local training only.</strong> Do not expose this to the internet.</p>

  <div class="card">
    <h2>1) Login Bypass</h2>
    <p>Try classic authentication bypass on <a href="login.php">/login.php</a></p>
    <p>Goal: retrieve <code>flags.flag</code> where <code>challenge='login'</code> after logging in.</p>
  </div>

  <div class="card">
    <h2>2) Search (UNION)</h2>
    <p>Product search at <a href="search.php">/search.php</a> is vulnerable to <code>UNION SELECT</code>.</p>
    <p>Columns: <code>id, name, price</code>. Try to UNION rows from <code>flags</code> to leak the flag.</p>
  </div>

  <div class="card">
    <h2>3) Product by ID (Numeric)</h2>
    <p>Fetch a product via <a href="product.php?id=1">/product.php?id=1</a>. Numeric injection possible.</p>
  </div>

  <div class="card">
    <h2>4) Blind (Time-Based via Cookie)</h2>
    <p>Endpoint <a href="blind.php">/blind.php</a> reads a cookie inside SQL. Use <code>SLEEP()</code> to infer data.</p>
  </div>

  <div class="card">
    <h2>Hints</h2>
    <ul>
      <li>MySQL backend. Comments: <code>-- +</code> or <code>#</code>.</li>
      <li>Functions: <code>version()</code>, <code>database()</code>, <code>user()</code>.</li>
      <li>Blind: cause delay with <code>SLEEP(3)</code> when condition true.</li>
    </ul>
  </div>
</body>
</html>
