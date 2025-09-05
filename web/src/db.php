
<?php
$host = getenv('DB_HOST') ?: '127.0.0.1';
$db   = getenv('DB_NAME') ?: 'ctf';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

$mysqli = @new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
  http_response_code(500);
  die("DB connection failed: " . $mysqli->connect_error);
}
?>
