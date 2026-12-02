<?php 
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $telefono = trim($_POST['telefono']);
    $mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';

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
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>MiSitio - Servidor Web</title>
  <style>
    body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; }
    .header { background-color: #00897b; color: white; padding: 15px; text-align: center; border-radius: 5px; margin-bottom: 20px; }
    .main-container { display: flex; gap: 20px; flex-wrap: wrap; }
    .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); flex: 1; min-width: 300px; }
    .card-title { color: #00897b; margin-top: 0; font-size: 1.2rem; border-bottom: 2px solid #00897b; padding-bottom: 8px; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-group input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
    .btn-submit { background-color: #00897b; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; width: 100%; font-size: 1rem; }
    .btn-submit:hover { background-color: #00695c; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    th { background-color: #e0f2f1; color: #004d40; }
    .btn-mail { background-color: #0288d1; color: white; border: none; padding: 6px 12px; border-radius: 4px; text-decoration: none; display: inline-block; font-size: 14px; }
    .btn-mail:hover { background-color: #01579b; }
  </style>
</head>
<body>

  <div class="header">
    <h2>Servidor Web Apache + MySQL</h2>
  </div>

  <div class="main-container">
    <!-- Paso 1: Formulario para guardar en BD -->
    <div class="card">
      <h3 class="card-title">1. Nuevo Registro (BD)</h3>
      <form action="guardar.php" method="POST">
        <div class="form-group">
          <label>Nombre Completo:</label>
          <input type="text" name="nombre" required>
        </div>
        <div class="form-group">
          <label>Correo Electrónico:</label>
          <input type="email" name="correo" required>
        </div>
        <div class="form-group">
          <label>Teléfono:</label>
          <input type="tel" name="telefono" required>
        </div>
	<div class="form-group">
    <label>Mensaje Personalizado:</label>
    <textarea name="mensaje" rows="3" style="width: 100%; padding: 8px; box-sizing: border-box;" placeholder="Escribe tu mensaje..."></textarea>
	</div>
        <button type="submit" class="btn-submit">Guardar en Servidor</button>
      </form>
    </div>

    <!-- Paso 2 del pizarrón: Vista de datos almacenados + Opción del sobre -->
    <div class="card" style="flex: 2;">
      <h3 class="card-title">2. Datos Almacenados en BD</h3>
      <table>
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th style="text-align: center;">Opción Enviar</th>
	<th style="text-align: center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $resultado = $conn->query("SELECT * FROM usuarios ORDER BY id DESC");
          if ($resultado && $resultado->num_rows > 0) {
              while ($row = $resultado->fetch_assoc()) {
                  echo "<tr>";
                  echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['correo']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['telefono']) . "</td>";
                  echo "<td style='text-align: center;'>
                          <a href='enviar_correo.php?id=" . $row['id'] . "' class='btn-mail' title='Enviar Correo'>
                            ✉️ Enviar
                          </a>
                        </td>";
	echo "<td style='text-align: center;'>
        <a href='editar.php?id=" . $row['id'] . "'>Editar</a> | 
        <a href='eliminar.php?id=" . $row['id'] . "' onclick='return confirm(\"¿Eliminar este registro?\")'>Eliminar</a>
      </td>";
                  echo "</tr>";
              }
          } else {
              echo "<tr><td colspan='5' style='text-align: center; color: #777;'>No hay registros almacenados en la BD.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
