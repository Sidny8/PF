<?php
    session_start();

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
    <link rel="stylesheet" href="style3.css">
</head>
<body>
    <div class="menu">
    <header>
    <h1>Menú</h1>

    <h3>
        Bienvenido:
        <?php echo htmlspecialchars($_SESSION['usuario']); ?>
    </h3><header>

    <form action="reportes.php" method="POST">
        <button type="submit">Reportes</button>
    </form>
    <br><br>

    <form action="crud.php" method="POST">
        <button type="submit">Modificador</button>
    </form>
    <br><br>

    <form method="POST" action="">
        <button type="submit" name="cerrar">Cerrar sesión</button>
    </form>
    <br><br>
    <?php /*
    <form action="login.php" method="POST">
        <button type="submit">Regresar</button>
    </form>*/
    ?>
    </div>
</body>
</html>