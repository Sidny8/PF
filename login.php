<?php
    session_start();
    require_once("conexion.php");
    require_once("desaparecer.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style2.css">
</head>
<body>
    <main class="a">
    <section>
    <form method="Post" action="">
            <header>
            <h1>Login...</h1>
            </header>

            <article class="b">
            <label for="usuario">Usuario:</label>
            <input type="text" step="any" name="usuario" id="usuario" autocomplete="off" required>
            </article>
            <br><br>

            <article class="c">
            <label for="passwor">Passwor:</label>
            <input type="password" step="any" name="passwor" id="passwor" autocomplete="off" required>
            </article>
            <br></br>

            <button type="submit" name="entrar">Entrar</button>
        
            <?php 
                if (isset($_POST["entrar"])){
                    $usuario = $_POST["usuario"];
                    $passwor = sha1($_POST["passwor"]);

                    if ($usuario == "Cintha" && $passwor == sha1("1234xd")) {
                        $_SESSION["usuario"]=$usuario;
                        $_SESSION['autenticado'] = true;
                        header("Location: menu.php");
                        exit();

                    } else if ($usuario == "Faril" && $passwor == sha1("xd4321")) {
                        $_SESSION["usuario"]=$usuario;
                        $_SESSION['autenticado'] = true;
                        header("Location: menu.php");
                        exit();
                        
                    }else {
                        mostrarMensajeTemporal("No tienes permiso para entrar", 3000);
                    }
                }
            ?>
    </form>
        <nav>
        <form action="quehacer.php" method="POST">
            <button type="submit">Regreso</button>
        </form>
        </nav>
    </section>
    </main>
    <footer>Login.php</footer>
</body>
</html>
