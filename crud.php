<?php
require_once "conexion.php";
require_once "funciones.php";
//Inicia sesion para que el contador funcione
session_start();
//Si no exite el contador lo crea en 0
if (!isset($_SESSION['contador'])) {
    $_SESSION['contador'] = 0;
}
//Si en dado caso algo llego al metodo POST
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    //Checa que el boton sea 'mas' y aumenta el contador
    if(isset($_POST["mas"])) {
        //Verifica que no sean mas de dos extras, para no haber sobre carga
        if($_SESSION['contador']<=1){
            $_SESSION['contador']++;
        }
    }else if(isset($_POST["calcular"])){
        //Si no es el caso, ve si el boton escogido fue  calcular
        $preg = trim($_POST["qz"] ?? "");
        $resp = array_map("trim", $_POST["res"] ?? []);
        $cate = $_POST["categories"] ?? "";
        if ($preg === "" || !is_array($resp) || empty($resp) || $cate === "") {
            exit("Verifica los datos ingresados.");
        }
        //Un arreglo de amortiguacion en que se ira comparaando una a una las respuestas, si no es vacia se guarda en el arreglo final
        $amor =[];
        foreach ($resp as $r) {
            if($r !== ""){
                if(($cate==='Productiva' || $cate === 'No Productiva') && is_numeric($r)){
                    $amor[] = $r;
                }else if($cate === 'No Categorizada'){
                    $amor[] = $r;
                }else{
                    echo"FORMATO INCORRECTO";
                }
            }
        }
        //Volverlo nuevamente el principal arreglo
        $resp = $amor;
        if (count($resp) < 2) {
            exit("Ingresa al menos dos opciones.");
        }
        $resp = json_encode($resp, JSON_UNESCAPED_UNICODE);
        $algo= agregar($conexion, $preg, $resp,$cate);
    }else  if (isset($_POST["eliminar"])){
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        if (!$id || $id < 5) {
            echo "NO VALIDO LA ID";
        }else{
            eliminar($conexion, $id);
            }
    }else if (isset($_POST["sele"])){#Seleccionar los datos requeridos para actualizar
        //Obtener el id requerido
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            exit("ID no válido.");//En dado caso que no sea valida la id
        }
        sele($conexion, $id);
    } else if (isset($_POST["up"])){
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $preg = trim($_POST["qz"] ?? "");
        $resp = array_map("trim", $_POST["res"] ?? []);
        $cate = $_POST["categories"] ?? "";
        up($conexion,$id, $preg, $resp,$cate);
        }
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
        <select name="categories" id="opciones">
            <option value="Productiva">Productiva</option>
            <option value="No Productiva">No Productiva</option>
            <option value="No Categorizada">No Categorizada</option>
        </select>
        <button type = "submit" name = "calcular">Crear</button>
        <br><br>
    </form> 
    <h2>ELIMINAR PREGUNTA</h2>
    <form method = "POST" action ="" onsubmit="return confirm('¿Eliminar este estudiante?');">
        <label for = "num1">Ingrese el ID de la pregunta a eliminar:</label>
        <input type = "text"  name = "id" id= "id" required>
        <br><br>
        <button type = "submit" name = "eliminar">Eliminar</button>
    </form>

    <h2>Actualizar Pregunta</h2>
    <form method = "POST" action ="">
        <label for = "num1">Ingrese el ID de la pregunta a actualizar:</label>
        <input type = "text"  name = "id" id= "id" required>
        <br><br>
        <button type = "submit" name = "sele"  formnovalidate >Buscar</button>
    </form>
</body>
</html>