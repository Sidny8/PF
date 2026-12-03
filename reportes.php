<?php
    require_once "conexion.php";
    require_once "funciones.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>REPORTES</h1>
    <?php
        echo "Promedio de horas generales: ".HG($conexion)."<br>";
        echo "Promedio de horas productivas: ".HP($conexion)."<br>";
        echo "Promedio de horas no productivas: ".HNP($conexion)."<br>";
        echo"<h2>Promedio por grupo de personas</h2>";
        echo "Promedio de edad (10-15 años): ".EHm($conexion)."<br>";
        echo "Promedio de edad (16-24 años): ".EH($conexion)."<br>";
        echo "Promedio de edad (25-40 años): ".EHMy($conexion)."<br>";
    ?>
</body>
</html>