<?php
require_once "conexion.php";
session_start();
//Si no exite el contador lo crea en 0
if (!isset($_SESSION['contador'])) {
    $_SESSION['contador'] = 0;
}
//Si en dado caso algo llego al metodo POST
if ($_SERVER["REQUEST_METHOD"] === "POST")
    //Checa que el boton sea 'mas' y aumenta el contador
    if(isset($_POST["mas"])) {
        //Verifica que no sean mas de dos extras, para no haber sobre carga
        if($_SESSION['contador']<=1){
            $_SESSION['contador']++;
        }
    }else{
        //Si no es el caso, ve si el boton escogido fue  calcular
        if(isset($_POST["calcular"])){
            $preg = trim($_POST["qz"] ?? "");
            $resp = $_POST["res"] ?? [];

            if ($preg === "" || !is_array($resp)) {
                exit("Verifica los datos ingresados.");
            }
            $resp = array_map("trim", $resp);
            $resp = array_values(array_filter($resp, fn($r) => $r !== ""));

            if (count($resp) < 2) {
                exit("Ingresa al menos dos opciones.");
            }
            $resp = json_encode($resp, JSON_UNESCAPED_UNICODE);
            $sql = "INSERT INTO quests (preg, res) VALUES ( ?, ?)";
            try {
                $consulta = $conexion->prepare($sql);
                $consulta->execute([ $preg, $resp]);
                $_SESSION['contador'] = 0;
                header("Location: encuesta.php");
                exit;
            }catch (PDOException $e) {
             /*exit("Error al guardar: " .
                    htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8"));
                    }*/
                if ($e->getCode() === "23000") {
                    exit("La pregunta ya existe o hay un dato duplicado.");
                }
                exit("No fue posible guardar la pregunta.");
            }
        } 
    }

    if (isset($_POST["eliminar"])){
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            exit("ID no válido.");
        }
        $sql = "DELETE FROM quests WHERE id = ?";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id]);
        echo "Pregunta eliminada correctamente.";
        /*header("Location: .php");
        exit;*/
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>EDITOR DE PREGUNTAS</h1>
    <label>Aregar, Actualizar, Eliminar</label>
    <form method = "POST" action ="">
        <br>
        <label for = "num1">Agregar pregunta:</label>
        <input type = "text"  name = "qz" id= "qz" required>
        <br>
        <h2>Opciones de la pregunta:</h2>
            <input id="op1" name="res[]" required>
            <br><br>
            <input id="op2" name="res[]" required>
            <br><br>
            <input id="op3" name="res[]">
            <br><br>
        <button type = "submit" name = "mas" formnovalidate> MAS </button>
        <br><br>
        <?php
        for ($k = 1; $k <= $_SESSION['contador']; $k++) {
            echo '<input id="op' . $k + 3 . '" name="res[]"><br><br>';
        }
        ?>
        <br>
        <button type = "submit" name = "calcular">Crear</button>
        <br><br>
    </form> 
    <h2>ELIMINAR PREGUNTA</h2>
    <form method = "POST" action ="">
        <label for = "num1">Ingrese el ID de la pregunta a eliminar:</label>
        <input type = "text"  name = "id" id= "id" required>
        <br><br>
        <button type = "submit" name = "eliminar">Eliminar</button>
    </form>
    <h2>Actualizar Pregunta</h2>
</body>
</html>