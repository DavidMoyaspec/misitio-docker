<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre']);
    $correo   = trim($_POST['correo']);
    $telefono = trim($_POST['telefono']);
    $mensaje  = isset($_POST['mensaje']) && !empty($_POST['mensaje']) ? trim($_POST['mensaje']) : '';

    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, telefono, mensaje) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $correo, $telefono, $mensaje);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error al guardar: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>
