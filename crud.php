<?php
require_once "conexion.php";
require_once "funciones.php";
//Inicia sesion para que el contador funcione
session_start();
//Si no exite el contador lo crea en 0
if (!isset($_SESSION['contador'])) {
    $_SESSION['contador'] = 0;
}
//Verificar si el respaldo de pregunta, respuesta y categoria existen o no, sino encontes se crean vacios
if (!isset($_SESSION['amortP'])) {
    $_SESSION['amortP'] = '';
}
if (!isset($_SESSION['amortR'])) {
    $_SESSION['amortR'] = [];
}
if (!isset($_SESSION['amortC'])) {
    $_SESSION['amortC'] = 'Productiva';
}
//Si en dado caso algo llego al metodo POST
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    //Checa que el boton sea 'mas' y aumenta el contador
    if(isset($_POST["mas"])) {
        $preg = $_POST['qz'] ?? ''; //Se toma el valor o sino se deja vacio
        $_SESSION['amortP'] = $preg; //La sesion guarda el respaldo de la pregunta
        $res= $_POST['res'] ?? [];//Se toma las respuestas y se guardan o sino se vacia el arrey
        $_SESSION['amortR'] = is_array($res)
            ? array_map(static function ($res) {
                return is_string($res) ? $res : '';
            }, $res)
            : [];
        $categoria = $_POST['categories'] ?? 'Productiva';
        $_SESSION['amortC'] = is_string($categoria)
            ? $categoria
            : 'Productiva';
        //Verifica que no sean mas de dos extras, para no haber sobre carga
        if($_SESSION['contador']<=1){
            $_SESSION['contador']++;
        }
        header("Location: crud.php");
        exit;
    }else if(isset($_POST["calcular"])){
        //Si no es el caso, ve si el boton escogido fue  calcular
        $preg = $_POST["qz"] ?? "";
        $resp = $_POST["res"] ?? [];
        $cate = $_POST["categories"] ?? "";
        $categorias = ['Productiva', 'No Productiva', 'No Categorizada'];
        $IDO=true;
        $contaE=0;//Cantidad de veces que se cometio un error
        if (!is_string($preg) || trim($preg) === "" || !is_array($resp)
            || !in_array($cate, $categorias, true)) {
            $IDO=false;
        }
        $amor = [];
        if($IDO == true){
            foreach ($resp as $r) {
                if (!is_string($r)) {
                    $IDO=false;
                }
                if($IDO==true){
                    $r = trim($r);
                    if ($r === "") {
                        continue;
                    }
                    if (in_array($cate, ['Productiva', 'No Productiva'], true) && preg_match('/^-?\d+$/D', $r) !== 1) {
                        $IDO=false;
                    }
                    if($IDO==true) {
                        $amor[] = $r;
                        if (count($amor) < 2) {
                            $IDO=false;
                        }
                        if($IDO==true){
                            $resJ = json_encode($amor, JSON_UNESCAPED_UNICODE);
                            if ($resJ === false) {
                                exit("No fue posible procesar las opciones.");
                            }
                            agregar($conexion, trim($preg), $resJ, $cate);
                            $_SESSION['contador'] = 0;
                            unset($_SESSION['amortP'], $_SESSION['amortR']);
                            $_SESSION['amortC'] = 'Productiva';
                            header("Location: crud.php?creada=1");
                            exit;
                        }else{
                            if($contaE==0){
                                echo"ingrese DOS OPCIONES";
                            }
                            $IDO=true;
                        }
                    }else{
                        if($contaE==0){
                            echo"DEBEN DE SER NUMEROS, si PUSO PRODUCTIVA O NO PRODUCTIVA";
                            $contaE++;
                        }
                        $IDO=true;
                    }
                }else{
                    echo"Los datos de respuesta, son incorrectos";
                }
            }
        }else{
            echo "El formato no es valido";
        }
    }else  if (isset($_POST["eliminar"])){
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        if (!$id || $id < 6) {// No es posible elminar id menores a 6, ya que las 5 primeras son defaults
            header("Location: crud.php?error=1"); //En dado caso que no sea valida la id
            exit("ID no válido.");
        }
        /*if (!eliminar($conexion, $id)) {
            exit("No se encontró una pregunta activa con ese ID.");
        }
            */
        header("Location: crud.php?eliminada=1");
        exit;
    }else if (isset($_POST["sele"])){#Seleccionar los datos requeridos para actualizar
        //Obtener el id requerido
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        if (!$id || $id < 6) {
            exit("ID no válido.");
        }
        sele($conexion, $id);
    } else if (isset($_POST["up"])){
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        $preg = $_POST["qz"] ?? "";
        $resp = $_POST["res"] ?? [];
        $cate = $_POST["categories"] ?? "";
        if (!is_string($preg)) {
            exit("Verifica los datos del formulario.");
        }
        up($conexion, $id, trim($preg), $resp, $cate);
        header("Location: crud.php?actualizada=1");
        exit;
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
    <?php if (isset($_GET['creada'])): ?><p>Pregunta creada.</p><?php endif; ?>
    <?php if (isset($_GET['actualizada'])): ?><p>Pregunta actualizada.</p><?php endif; ?>
    <?php if (isset($_GET['eliminada'])): ?><p>Pregunta eliminada.</p><?php endif; ?>
    <table border>
        <tr>
            <th>ID</th>
            <th>PREGUNTA</th>
            <th>RESPUESTA</th>
            <th>CATEGORIA</th>
            <th>ESTADO</th>
        </tr>
        <?php
            $sql = "SELECT id, preg, res, cate, activa FROM quests";
            $consulta = $conexion->query($sql);
            $cuest = $consulta->fetchAll(PDO::FETCH_ASSOC);
            function e($valor) {
                return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
            }
        ?>
        <?php foreach ($cuest as $preguntas): ?>
        <tr>
            <td><?= e($preguntas["id"]) ?></td>
            <td><?= e($preguntas["preg"]) ?></td>
            <td><?= e($preguntas["res"]) ?></td>
            <td><?= e($preguntas["cate"]) ?></td>
            <td><?= e($preguntas["activa"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <form method = "POST" action ="">
        <br>
        <label for = "num1">Agregar pregunta:</label>
        <input type="text" name="qz" id="qz" value="<?= htmlspecialchars($_SESSION['amortP'], ENT_QUOTES, 'UTF-8') ?>" required>
        <br>
        <h2>Opciones de la pregunta:</h2>
            <input id="op1" name="res[]" value="<?= htmlspecialchars($_SESSION['amortR'][0] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <br><br>
            <input id="op2" name="res[]" value="<?= htmlspecialchars($_SESSION['amortR'][1] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <br><br>
            <input id="op3" name="res[]" value="<?= htmlspecialchars($_SESSION['amortR'][2] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <br><br>
        <button type = "submit" name = "mas" formnovalidate> MAS </button>
        <br><br>
        <?php
        for ($k = 1; $k <= $_SESSION['contador']; $k++) {
            $gR = $k + 2;
            $respuesta = htmlspecialchars($_SESSION['amortR'][$gR] ?? '', ENT_QUOTES, 'UTF-8');
            echo '<input id="op' . ($k + 3) . '" name="res[]" value="' . $respuesta . '"><br><br>';
        }
        ?>
        <br>
        <select name="categories" id="opciones">
            <option value="Productiva" <?= $_SESSION['amortC'] === 'Productiva' ? 'selected' : '' ?>>Productiva</option>
            <option value="No Productiva" <?= $_SESSION['amortC'] === 'No Productiva' ? 'selected' : '' ?>>No Productiva</option>
            <option value="No Categorizada" <?= $_SESSION['amortC'] === 'No Categorizada' ? 'selected' : '' ?>>No Categorizada</option>
        </select>
        <button type = "submit" name = "calcular">Crear</button>
        <br><br>
    </form> 
    <h2>ELIMINAR PREGUNTA</h2>
    <form method = "POST" action ="" onsubmit="return confirm('¿Eliminar esta pregunta?');">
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