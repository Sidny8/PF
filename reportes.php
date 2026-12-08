<?php
    require_once "conexion.php";
    require_once "funciones.php";
        session_start();
        // Verificar si existe una sesión válida
    if (!isset($_SESSION['autenticado']) ||
        $_SESSION['autenticado'] !== true) {

        header("Location: login.php");
        exit();

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes</title>
</head>
<link rel="stylesheet" href="abstyle.css" type="text/css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Pacifico&display=swap" rel="stylesheet">
<body>
    <h1>REPORTES</h1>
    <label>complet in PHP</label>
    <br>
    <?php
        echo "Promedio de horas generales: ".(HG($conexion) ? HG($conexion) : '0');
        echo "Promedio de horas productivas: ". (HP($conexion) ? HP($conexion) : '0');
        echo "Promedio de horas no productivas: ".(HNP($conexion) ? HNP($conexion) : '0');
        echo"<h2>Promedio por grupo de personas</h2>";
        echo "Promedio de edad (10-15 años): ".(EHm($conexion)  ? EHm($conexion) : '0');
        echo "Promedio de edad (16-24 años): ".(EH($conexion) ? EH($conexion) : '0');
        echo "Promedio de edad (25-40 años): ".(EHMy($conexion) ? EHMy($conexion) : '0');
    ?>
    <form action="menu.php" method="POST">
        <button type="submit">Regreso</button>
    </form>
</body>
</html>