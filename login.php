<?php
    session_start();
    require_once("conexion.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div class="a">
    <Form method="Post" action="">
        <div class="">
        <header>
        <h1>Login...</h1>
        </header>

        <div class="b">
        <label for="usuario">Usuario:</label>
        <input type="text" step="any" name="usuario" id="usuario" autocomplete="off" required>
        </div>
        <br><br>

        <div class="c">
        <label for="passwor">Passwor:</label>
        <input type="password" step="any" name="passwor" id="passwor" autocomplete="off" required>
          </div>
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

                } else {
                    echo "No tienes permiso para entrar";
                }

                // la contraseña que usare yo
                if ($usuario == "Faril" && $passwor == sha1("xd4321")) {
                    $_SESSION["usuario"]=$usuario;
                    $_SESSION['autenticado'] = true;
                    header("Location: menu.php");
                    exit();

                } else {
                    echo "No tienes permiso para entrar";
                }
            }
        ?>
    </div>
</form>
    <form action="quehacer.php" method="POST">
        <button type="submit">Regreso</button>
    </form>
  </div>
</body>
</html>

