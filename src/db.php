<?php
$host = getenv('DB_HOST') ?: 'db';
$user = getenv('DB_USER') ?: 'misitio_user';
$pass = getenv('DB_PASS') ?: 'MisitioPass123!';
$db   = getenv('DB_NAME') ?: 'misitio_db';
$port = (int)(getenv('DB_PORT') ?: 3306);

$mysqli = mysqli_init();

$esLocal = in_array($host, ['db', 'localhost', '127.0.0.1'], true);
$flags = 0;

if (!$esLocal) {
    $mysqli->ssl_set(null, null, '/etc/ssl/certs/aiven-ca.pem', null, null);
    $mysqli->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
    $flags = MYSQLI_CLIENT_SSL;
}

$ok = $mysqli->real_connect(
    $host,
    $user,
    $pass,
    $db,
    $port,
    null,
    $flags
);

if (!$ok) {
    die("Error de conexión a MySQL: " . mysqli_connect_error());
}

$mysqli->set_charset("utf8mb4");
$conn = $mysqli;
?>
