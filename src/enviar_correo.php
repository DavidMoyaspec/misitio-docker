<?php
include 'db.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('ID no especificado.'); window.location.href='index.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT nombre, correo, telefono, mensaje FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!($row = $result->fetch_assoc())) {
    echo "<script>alert('Registro no encontrado.'); window.location.href='index.php';</script>";
    exit;
}

$nombreDestino   = $row['nombre'];
$correoDestino   = $row['correo'];
$telefonoDestino = $row['telefono'];
$mensajeTexto    = !empty($row['mensaje']) ? $row['mensaje'] : 'Sin mensaje adicional.';
$apiKey          = getenv('BREVO_API_KEY');

$payload = [
    "sender" => [
        "name"  => "Servidor Web Apache",
        "email" => "davidescalantemoya@gmail.com"
    ],
    "to" => [
        [
            "email" => $correoDestino,
            "name"  => $nombreDestino
        ]
    ],
    "subject"     => "Datos Registrados en Servidor Web",
    "htmlContent" => "<p>Hola <b>" . htmlspecialchars($nombreDestino) . "</b>,</p>"
                   . "<p>Confirmamos que tus datos han sido recibidos correctamente en el servidor:</p>"
                   . "<ul>"
                   . "<li><b>Nombre:</b> " . htmlspecialchars($nombreDestino) . "</li>"
                   . "<li><b>Correo:</b> " . htmlspecialchars($correoDestino) . "</li>"
                   . "<li><b>Teléfono:</b> " . htmlspecialchars($telefonoDestino) . "</li>"
                   . "<li><b>Mensaje:</b> " . nl2br(htmlspecialchars($mensajeTexto)) . "</li>"
                   . "</ul>"
                   . "<p>Saludos desde el Servidor Web Apache + MySQL.</p>"
];

$ch = curl_init("https://api.brevo.com/v3/smtp/email");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_HTTPHEADER     => [
        "accept: application/json",
        "api-key: " . $apiKey,
        "content-type: application/json"
    ],
    CURLOPT_POSTFIELDS     => json_encode($payload)
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);
curl_close($ch);

if ($curlErr) {
    echo "Error de red al enviar el correo: " . htmlspecialchars($curlErr);
} elseif ($httpCode >= 200 && $httpCode < 300) {
    echo "<script>alert('Correo enviado exitosamente a " . htmlspecialchars($correoDestino) . "'); window.location.href='index.php';</script>";
} else {
    echo "Error de API (" . $httpCode . "): " . htmlspecialchars($response);
}

$stmt->close();
$conn->close();
?>
