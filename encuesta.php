<?php
    require_once "conexion.php";
    require_once "funciones.php";
    session_start();

    $sql = "SELECT id, preg, res FROM quests where activa='1'";
    $consulta = $conexion->query($sql);
    $cuest = $consulta->fetchAll(PDO::FETCH_ASSOC);
    function e($valor) {
        return htmlspecialchars((string)$valor, ENT_QUOTES,"UTF-8"
    );}
    $ul = selec($conexion); // Obtener el último usuario registrado

    if(($_SERVER["REQUEST_METHOD"] === "POST") && isset($_POST["enviar"])) {     
        $user = "userX" . $ul+1; // Se genera un nombre de usuario único basado en el último usuario registrado
        $passwor = hash('sha1', "passX" . $ul+2); // Se genera una contraseña única basada en el último usuario registrado
        userX($conexion,$user,$passwor);//Se manda para crear al usuaurio como tal
        selec($conexion);//Se manda a ver el usuario mas reciente

        $idU = $_SESSION['idU']  ?? null; //Te manda el id del usuario mas reciente
        $amort = array_map("trim", $_POST["res"] ?? []);//toma informacion de res[]

        foreach ($amort as $numP => $res) { //Recorre el arreglo con posicion y valor
            if ($res !== "") { //Checa que no este vacio
                enviar($conexion, $numP+1, $idU, $res); //manda los datos.
            }
        }
        header("Location: gracias.php");
        exit; 
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENCUESTA</title>
    <link rel="stylesheet" href="css/abstyle.css" type="text/css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Pacifico&display=swap" rel="stylesheet">
</head>
<body class="encuesta">
    <h1>ENCUESTA</h1>
     <?php //if (isset($_GET['enviar'])): ?><?//php endif; ?>
    <h2>Esta Encuesta tiene como objetivo conocer el uso del celular</h2>
        <form action="" method="POST">
            <?php foreach ($cuest as $numP => $c): ?>
                <h3><?= e($c["preg"]) ?> </h3>
                 <?php if($numP == 0): ?>
                    <input type="text" name="res[<?= $numP ?>]" pattern ="[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+" title="LETRAS, SOLO LETRAS" required style="font-size: 15px;">
                <?php endif; ?>
                <?php
                    $fara = explode(",", $c['res']);?>
                    <?php foreach ($fara as $numR => $c):
                        $mejor=str_replace("[","",trim($fara[$numR]));
                        $mejor=str_replace("]","",trim($mejor));
                        $mejor=str_replace('"','',trim($mejor));
                    ?>                 
                    <?php if($numP !== 0): ?>
                         <input type="radio" name="res[<?= $numP ?>]" value="<?= $mejor ?>" required> <?= $mejor ?>
                    <?php endif; ?>  
                    <?php endforeach; ?>
                <br>
            <?php endforeach; ?>
            <button type="submit" name="enviar">Enviar encuesta</button>
        </form>
        <form action="quehacer.php" method="POST">
            <button type="submit">Regreso</button>
        </form>
</body>
</html>
