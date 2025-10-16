<?php
// Incluir el archivo de configuración de la base de datos
require_once('../config/db_config.php');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Optometría</title>
</head>
<body>
    <h1>Bienvenido al Sistema de Optometría</h1>
    <?php
    if ($conn->ping()) {
        echo "<p style='color: green;'>✅ Conexión a la base de datos exitosa wilder.</p>";
    } else {
        echo "<p style='color: red;'>❌ Error en la conexión a la base de datos.</p>";
    }
    ?>
</body>
</html>

<?php
// Cerrar la conexión
$conn->close();
?>