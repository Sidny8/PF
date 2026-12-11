<?php
require_once "conexion.php";
require_once "funciones.php";
require_once "desaparecer.php";

    session_start();
    // Verificar si existe una sesión válida
    if (!isset($_SESSION['autenticado']) ||
        $_SESSION['autenticado'] !== true) {

        header("Location: login.php");
        exit();

    }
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
        $checa = (string) $preg; // Convierte a texto por si llega un número
        $yes = strlen(count_chars($checa, 3));
        /*
            Validaciones para:
            Ver que $preg(pregunta), si sea un string
            Ver si $preg no es solo un espacio
            Checar que $resp(respuestas) si sea un arreglo
            Comprobar que $preg no sea solo un caracter repetido
            Y que el arreglo de $cate(categoria) posea si o si las opciones de esa columna.
        */
        if (!is_string($preg) || trim($preg) === "" || !is_array($resp) || $yes ===1
            || !in_array($cate, $categorias, true)) {
            mostrarMensajeTemporal("Datos, informacion o caracteres no aceptados", 3000);
            $IDO=false;
        }else{//Si el caso es adecuado, pasa a ejecutar el resto:
            $amor = [];//Crear el amortiguador, siendo un arrey para almacenar los datos futuros
            foreach ($resp as $r) { //Empieza a recorrer todas las respuestas y ponerlas en una variable temporal
                if (!is_string($r)) { //Verifica que no sea strings
                   mostrarMensajeTemporal("Los datos no son correctos", 3000);
                    $IDO=false;
                    break;
                }

                //Mismo chequeo respecto a si la resousta solo tiene un caracter repetido
                /*$checa = (string) $r;
                $yes = strlen(count_chars($checa, 3));
                if($yes === 1){
                    mostrarMensajeTemporal("Los datos no son correctos, no repitas" , 3000);
                    $IDO=false;
                    break;
                }*/
                //En ambos casos anteriores, si entran al if se rompe el forech y por causa no se ejecuta la sentencia, dando un mensaje de error
                $r = trim($r); //Ignorar los que vacios, si es que por alguna razon hay
                if ($r === "") {
                    continue;
                }
                //Valida que esas dos campos sean numericos si o si verificando a $r con un formato adecuado
                if (in_array($cate, ['Productiva', 'No Productiva'], true) && preg_match('/^\d+$/D', $r) !== 1) {
                    mostrarMensajeTemporal("DEBEN DE SER NUMEROS, si PUSO PRODUCTIVA O NO PRODUCTIVA", 3000);
                    $IDO=false;
                    break;
                }
    
                //Si el forach no se rompio con el breack, significa que el dato paso las validaciones, y entra al amortiguador
                $amor[] = $r;
                }
            }
            if($IDO==true){ //Vuelve a checar si nada fracaso con IDO, que dictaba la integridad del codigo
                if (count($amor) < 2) { //SI O SI DEBEN DE SER DOS OPCIONES MINIMO, por si no quedo claro en el html
                mostrarMensajeTemporal("ingrese DOS OPCIONES", 3000);
                }else{
                    $resJ = json_encode($amor, JSON_UNESCAPED_UNICODE); //Tranformacion de formato
                    if ($resJ === false) { //Si fracaso, asqui lo gritara
                        mostrarMensajeTemporal ("No fue posible procesar las opciones.", 3000);
                    }else{
                        agregar($conexion, trim($preg), $resJ, $cate); // Con todo listo, se va a agregar
                        $_SESSION['contador'] = 0; // Vacia las sesiones y te lleva a una pagina de cascara
                        unset($_SESSION['amortP'], $_SESSION['amortR']);
                        $_SESSION['amortC'] = 'Productiva';
                        header("Location: crud.php?creada=1");
                        exit;
                    }
                }
            }
    }elseif (isset($_POST["eliminar"])){ //Si es que toco el de eliminar
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);//Transforma el id en entero(int)
        if ($id === false || $id === null) {
            echo "<div class='error'>";
            mostrarMensajeTemporal("Eso no es un numero entero", 3000);
            echo "</div>";
        }elseif($id<=0){
            echo "<div class='error'>";
            mostrarMensajeTemporal("No negativos ni 0", 3000);
            echo "</div>";
        }elseif($id <= 11) {// No es posible elminar id menores a 6, ya que las 5 primeras son defaults
                mostrarMensajeTemporal("Preguntas DEFAULT, no eliminar", 3000);
        }else{
            eliminar($conexion,$id);//Se valida, pues se va a ejecutar
        }
    }else if (isset($_POST["sele"]) || isset($_POST['UPmas'])){#Seleccionar los datos requeridos para actualizar
        //Obtener el id requerido
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
        if ($id === false || $id === null) {
             mostrarMensajeTemporal("Eso no es un numero entero", 3000);
        }elseif($id<=0){
            mostrarMensajeTemporal("No negativos ni 0", 3000);
        }
        elseif($id <= 11) {// No es posible elminar id menores a 6, ya que las 5 primeras son defaults
                mostrarMensajeTemporal("Preguntas DEFAULT, no actualizar", 3000);
        }else{
            $idEditar = $_POST['id'] ?? $_POST['sele'];//Tengo miedo de eliminar esta linea
            sele($conexion, $id);//Funciona todo y se va al proceso en cuestion
        }
    } else if (isset($_POST["up"])){//Para hacer el update adecuadamente
        $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);//Transofrma el id en entero(int)
        //Toma los datos necesarios y si pasa algo, los vacia.
        $preg = $_POST["qz"] ?? "";
        $resp = $_POST["res"] ?? [];
        $cate = $_POST["categories"] ?? "";
        $activa = $_POST['activa'] ?? null; 
        if (!is_string($preg)) {
            mostrarMensajeTemporal("Verifica los datos del formulario.", 3000);
        }else{
            //te odio resp
            //up($conexion, $id, trim($preg), array_values(array_filter($resp)), $cate, $activa);
            if(up($conexion, $id, trim($preg), array_values(array_filter($resp)), $cate, $activa)!=true){
                //echo "SALIO MAL";
            }else{
                header("Location: crud.php?actualizada=1");
            }
        exit;
        }
    }
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/abstyle.css" type="text/css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Pacifico&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/abstyle.css">
    
    <title>Document</title>
</head>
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



        <header>
    <h1 class="titulo">EDITOR DE PREGUNTAS</h1>
    <?php if (isset($_GET['creada'])){ 
        mostrarMensajeTemporalYes("Pregunta creada", 3000);} ?>
    <?php if (isset($_GET['error'])){
        mostrarMensajeTemporal("No se permiten decimales o hubo un error!", 3000);
    }?>

    <?php if (isset($_GET['actualizada'])){
        mostrarMensajeTemporalYes("Pregunta actualizada!", 3000);
    } ?>
    <?php if (isset($_GET['eliminado'])){
         mostrarMensajeTemporalYes("Pregunta eliminada!", 3000);
    } ?>
    <?php if (isset($_GET['creada']) || isset($_GET['error']) || isset($_GET['actualizada']) || isset($_GET['eliminado'])): ?>
    <script>
        if (window.history.replaceState) {
            const urlLimpia = window.location.pathname;
            window.history.replaceState({}, document.title, urlLimpia);
        }
    </script>
    <?php endif; ?>
    <?//creado por SAMANTHA, toda la logica de la tabla ?>
    <table border>
        <tr>
            <th class='top-tabla'>ID</th>
            <th class='top-tabla'>PREGUNTA</th>
            <th class='top-tabla'>RESPUESTA</th>
            <th class='top-tabla'>CATEGORIA</th>
            <th class='top-tabla'>ESTADO</th>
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
        <?php
        $esActiva = (string) ($preguntas["activa"] ?? "") === "1";
        $claseFila = $esActiva ? "active-cell" : "notactive-cell";
        ?>
        <tr>
            <td class='top-tabla'><?= e($preguntas["id"]) ?></td>
            <td class='desc-tabla'><?= e($preguntas["preg"]) ?></td>
            <td class='desc-tabla'><?= e($preguntas["res"]) ?></td>
            <td class='top-tabla'><?= e($preguntas["cate"]) ?></td>
            <td class="<?= $claseFila ?>"><?= e($preguntas["activa"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    </header>

    <div class='add-on'>
    <form method = "POST" action ="">
        <h2 class="titulo">Agregar Pregunta</h2>
        <label for = "num1">Agregar pregunta:</label>
        <input type="text" title="ALGO NORMAL, pls" name="qz" id="qz" value="<?= htmlspecialchars($_SESSION['amortP'], ENT_QUOTES, 'UTF-8') ?>" required>
        <h2 class="titulo">Opciones de la pregunta:</h2>
            <input id="op1" name="res[]" value="<?= htmlspecialchars($_SESSION['amortR'][0] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <br><br>
            <input id="op2" name="res[]" value="<?= htmlspecialchars($_SESSION['amortR'][1] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            <br><br>
            <input id="op3" name="res[]" value="<?= htmlspecialchars($_SESSION['amortR'][2] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <br><br>
        <button type = "submit" name = "mas" formnovalidate> Mas </button>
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
    </div>

    <div class='delete-on'>
    <h2 class="titulo">ELIMINAR PREGUNTA</h2>
    <form method = "POST" action ="" onsubmit="return confirm('¿Eliminar esta pregunta?');">
        <label for = "num1">Ingrese el ID de la pregunta a eliminar:</label>
        <input type = "number"  name = "id" id= "id" required min='0'>
        <br><br>
        <button type = "submit" name = "eliminar">Eliminar</button>
    </form>
    </div>

    <div class='update-on'>
    <h2 class="titulo">Actualizar Pregunta</h2>
    <form method = "POST" action ="">
        <label for = "num1">Ingrese el ID de la pregunta a actualizar:</label>
        <input type = "number"  name = "id" id= "id" required min='0'>
        <br><br>
        <button type = "submit" name = "sele"  formnovalidate >Buscar</button>
    </form>
    </div>


     <script src="script.js"></script>
     <footer>crud.php</footer>
</body>
</html>