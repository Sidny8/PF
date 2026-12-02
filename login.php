<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <Form method="Post" action="">
        <label for="usuario">Usuario:</label>
        <input type="text" step="any" name="usuario" id="usuario" autocomplete="off" required>
        <br><br>

        <label for="passwor">Passwor:</label>
        <input type="password" step="any" name="passwor" id="passwor" autocomplete="off" required>
        <br></br>

        <button type="submit" name="entrar">Entrar</button>

        <?php 
            require_once("conexion.php");
            session_start();

            if (isset($_POST["entrar"])){
                $usuario = $_POST["usuario"];
                $passwor = sha1($_POST["passwor"]);

                if ($usuario == "Cintha" && $passwor == sha1("1234xd")) {
                    $__SESSION["usuario"]=$usuario;
                    header("Location: menu.php");
                } else {
                    echo "No tienes permiso para entrar";
                }
            }
        ?>
</form>
</body>
</html>

