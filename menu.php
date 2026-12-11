<?php
    session_start();
    require_once("despegable.html");
    // Cerrar sesión al presionar el botón
    if (isset($_POST["cerrar"])) {

        // Eliminar las variables de sesión
        session_unset();

        // Destruir la sesión
        session_destroy();

        // Regresar al login
        header("Location: login.php");
        exit();
    }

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
    <title>Menu</title>
    <link rel="stylesheet" href="css/style3.css">
    <link rel="stylesheet" href="css/style4.css">
    <script src="script.js" defer></script>
</head>
<body>
    <div class="menu">
    <header>
    <h1>Bienvenida</h1>
    <h3>
        <?php echo htmlspecialchars($_SESSION['usuario']); ?>
    </h3>
    </header>

    <br><br>
    <form method="POST" action="">
        <button type="submit" name="cerrar">Cerrar sesión</button>
    </form>
    </div>

<div id="fadingImage" class="image-styled">
  <img class="imagen3" src="imagenes/Gear.gif" width="300px" alt="">
</div>
    <footer>Bienvenida.php</footer>

     <script src="script.js"></script>

</body>
</html>