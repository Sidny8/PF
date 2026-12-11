<?php
    require_once "conexion.php";
    require_once "funcionesRe.php";
        session_start();
        // Verificar si existe una sesión válida
    if (!isset($_SESSION['autenticado']) ||
        $_SESSION['autenticado'] !== true) {

        header("Location: login.php");
        exit();
    }
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["promedio"])){
        $op1=$_POST["uno"];
        $op2=$_POST["dos"];
        $op3=$_POST["tres"];
        $op4=$_POST["cuatro"];
        echo "<div class='mensaje'>";
        echo "El PROMEDIO de su eleccion: ".DOLOR($conexion,$op1,$op2,$op3,$op4);
        echo "</div>";
    }
     if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["GENERAL"])){
        $op1=$_POST["uno"];
        $op2=$_POST["dos"];
        $op3=$_POST["tres"];
        echo "<div class='mensaje'>";
        echo "El PROMEDIO de su eleccion: ".AUCH($conexion,$op1,$op2,$op3);
        echo "</div>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes</title>
    <link rel="stylesheet" href="css/style3.css">
    <link rel="stylesheet" href="css/abstyle.css" type="text/css">
    <link rel="stylesheet" href="css/style4.css">
    <script src="script.js" defer></script>
</head>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Pacifico&display=swap" rel="stylesheet">
<body>
    <header class="header">
            <nav>
                <ul>
                    <li class="open_submenu">
                        <a href="#">
                            Páginas
                            <i class="fa"></i>
                        </a>
                        <div class="submenu">
                            <ul>
                                <li><a href="menu.php"> 🏠| Bienvenida</a></li>
                                <li><a href="reportes.php">📄| Reportes</a></li>
                                <li><a href="crud.php">⚙️| Modificador</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </nav>
    </header>
    <div class="contenedor">
    <aside class="First-Head"style="margin-top: 80px;">
    <header class="titular"> 
    <h1>REPORTES</h1>
    </header>

    <div class="Promedio-head">
    <h2>Valores GENERALES</h2>
    <?php
    echo "<div class='promedio-columnaUno'>";
        echo "<h3>Promedio de horas generales: ".(HG($conexion) ? HG($conexion) : '0 </h3>');
        echo "<h3>Promedio de horas productivas: ". (HP($conexion) ? HP($conexion) : '0 </h3>');
        echo "<h3>Promedio de horas no productivas: ".(HNP($conexion) ? HNP($conexion) : '0 </h3>');
    echo "</div>";

        echo"<h2>Promedio Genreales por grupo de personas</h2>";
    echo "<div class='promedio-columnaDos'>";
        echo "<h3>Promedio de edad (10-15 años): ".(EHm($conexion)  ? EHm($conexion) : '0 </h3>');
        echo "<h3>Promedio de edad (16-24 años): ".(EH($conexion) ? EH($conexion) : '0 </h3>');
        echo "<h3>Promedio de edad (25-40 años): ".(EHMy($conexion) ? EHMy($conexion) : '0 </h3>');
        echo "<h3>Promedio de Genero (Femenino): ".(PM($conexion) ? PM($conexion) : '0 </h3>');
        echo "<h3>Promedio de Genero (Masculino): ".(PH($conexion) ? PH($conexion) : '0 </h3>');
    echo "</div>";
    ?> 
    </div>
    </aside>
    
    <div class="tablas-derecha">
    <div class="Tabla-Uno">
    <h2>Promedios GENERALES</h2>
    <form method = "POST" action ="">
        <label>Rango de edad</label>
        <select name="uno" id="opciones">
                <option value=""> </option>
                <option value="10 - 15 años">10 - 15 años</option>
                <option value="16- 24 años">16 - 24 años</option>
                <option value="25-40 años">25 - 40 años</option>
        </select>
        <br>
        <label>Genero</label>
        <select name="dos" id="opciones">
                <option value=""> </option>
                <option value="Hombre">Hombre</option>
                <option value="Mujer">Mujer</option>
        </select>
        <br>
        <label>Escolaridad</label>
        <select name="tres" id="opciones">
                <option value=""> </option>
                <option value="Nula">Nula</option>
                <option value="Primaria">Primaria</option>
                <option value="Secundaria">Secundaria</option>
                <option value="Preparatoria">Preparatoria</option>
                <option value="Universidad">Universidad</option>
                <option value="Licenciatura">Licenciatura</option>
                <option value="Posgrado">Posgrado</option>
        </select>
        <br>
        <button type = "submit" name = "GENERAL">Sacar Promedio Generales a Detalle</button>
    </form>
    </div>

    <div class="Tabla-Dos">
    <h2>Selector de promedios</h2>
    <form method = "POST" action ="">
        <label>Rango de edad</label>
        <select name="uno" id="opciones">
                <option value=""> </option>
                <option value="10 - 15 años">10 - 15 años</option>
                <option value="16- 24 años">16 - 24 años</option>
                <option value="25-40 años">25 - 40 años</option>
        </select>
        <br>
        <label>Genero</label>
        <select name="dos" id="opciones">
                <option value=""> </option>
                <option value="Hombre">Hombre</option>
                <option value="Mujer">Mujer</option>
        </select>
        <br>
        <label>Escolaridad</label>
        <select name="tres" id="opciones">
                <option value=""> </option>
                <option value="Nula">Nula</option>
                <option value="Primaria">Primaria</option>
                <option value="Secundaria">Secundaria</option>
                <option value="Preparatoria">Preparatoria</option>
                <option value="Universidad">Universidad</option>
                <option value="Licenciatura">Licenciatura</option>
                <option value="Posgrado">Posgrado</option>
        </select>
        <br>
        <label>Categoria</label>
        <select name="cuatro" id="opciones">                
            <option value="Productiva">Productiva</option>
            <option value="No Productiva">No Productiva</option>
        </select>
        <button type = "submit" name = "promedio">Sacar Promedio</button>
    </form>
</div>


<div class="pie-chart">
<div class="pie"></div>
<ul class="leyenda">
 <li class="texto1"><span style="color: #f59e0b;">•</span> preparatoria 15% </li>
 <li class="texto2"><span style="color: #4f46e5;">•</span> primera 40% </li>
 <li class="texto3"><span style="color: #10b981;">•</span> Universidad 20% </li>
 <li class="texto4"><span style="color: #0ea5e9;">•</span> secundaria 20%</li>
 <li class="texto5"><span style="color: #ef4444;">•</span> licenciatura 5% </li>
</ul>
</div>

<script>
    window.addEventListener("load", () => {
      const mensaje = document.querySelector(".mensaje");
      const derecha = document.querySelector(".tablas-derecha");

      if (mensaje && derecha) {
        derecha.prepend(mensaje);
      }
    });
  </script>
  
</body>
</html>