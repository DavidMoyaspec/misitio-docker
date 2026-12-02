<?php
$host = getenv('DB_HOST') ?: 'db';
$user = getenv('DB_USER') ?: 'misitio_user';
$pass = getenv('DB_PASS') ?: 'MisitioPass123!';
$db   = getenv('DB_NAME') ?: 'misitio_db';
$port = (int)(getenv('DB_PORT') ?: 3306);

$mysqli = mysqli_init();
$mysqli->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);
$ok = $mysqli->real_connect($host, $user, $pass, $db, $port, null, MYSQLI_CLIENT_SSL);

if (!$ok) {
    die("Error de conexión a MySQL: " . mysqli_connect_error());
}

$mysqli->set_charset("utf8mb4");
$conn = $mysqli;
?>
