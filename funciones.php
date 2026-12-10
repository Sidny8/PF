<?php
    require_once "conexion.php";
    require_once "desaparecer.php";

    function agregar($conexion, $preg, $resp,$cate){
        $PG="SELECT COUNT(*) FROM quests WHERE LOWER(TRIM(preg)) = LOWER(TRIM(?))";
        $PG= $conexion->prepare($PG);
        $PG->execute([$preg]);  
        if ($PG->fetchColumn() > 0) {
            return false; // La pregunta ya existe, no se inserta
        }else{
                $sql = "INSERT INTO quests (preg, res, cate) VALUES ( ?, ?, ?)";
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([ $preg, $resp, $cate]);
                    return true;
                }catch (PDOException $e) {
                    if ($e->getCode() === "23000") {
                        exit("La pregunta ya existe o hay un dato duplicado.");
                    }
                    exit("No fue posible guardar la pregunta.");
                }
        }
    }

    //Funcion para eliminar la pregunta y sus respuestas
    function eliminar($conexion,$id){
        //Primero un select para ver si la id esta
        $sql = "SELECT preg, res, cate, activa FROM quests WHERE id = ?";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id]);
        $cambiar = $consulta->fetch(PDO::FETCH_ASSOC); 
        if (!$cambiar) {
            mostrarMensajeTemporal ("No se encontró la pregunta con ID: $id" , 3000);//Resulado de que no

            return 0;
        }else{
            //Comando para eliminar la pregunta
            $coca=0;
            $sql = "UPDATE quests SET activa = ? WHERE id = ?";
            $consulta = $conexion->prepare($sql);
            $consulta->execute([$coca,$id]);
            return $consulta->rowCount() > 0;
        }
    }
    function sele($conexion,$id){
        if (!isset($_SESSION['SEid']) || $_SESSION['SEid'] != $id) {
            $_SESSION['SEid'] = $id;
            $_SESSION['SEconta'] = 0;
            unset($_SESSION['SEpreg'], $_SESSION['SEres'], $_SESSION['SEcate'], $_SESSION['SEactiva']);
        }

        if (isset($_POST["UPmas"])) {
            $_SESSION['SEpreg'] = $_POST['qz'] ?? '';
            
            $res = $_POST['res'] ?? [];
            $_SESSION['SEres'] = is_array($res)
                ? array_map(static function ($res) {
                    return is_string($res) ? $res : '';
                }, $res)
                : [];
            
            $_SESSION['SEcate'] = $_POST['categories'] ?? 'Productiva';
            $_SESSION['SEactiva'] = $_POST['activa'] ?? '1';

            //Solo permite añadir dos por ronda, NOMAS
            if ($_SESSION['SEconta'] < 2) {
                $_SESSION['SEconta']++;
            }
        }
        //Comando de la base de datos, para obtener la informacion del id
        $sql = "SELECT preg, res, cate, activa FROM quests WHERE id = ?";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id]);
        $cambiar = $consulta->fetch(PDO::FETCH_ASSOC); //Necesito guardar las cosas seleccionadas

        if (!$cambiar) {

            mostrarMensajeTemporal("No se encontró la pregunta con ID: $id", 3000);

        }else{
            // Los datos de la sesion o en dado caso los de la tabla son agregados a otra 
            $preg= $_SESSION['SEpreg'] ?? $cambiar['preg'];
            $cate = $_SESSION['SEcate'] ?? ($cambiar['cate'] ?? '');
            $estado= $_SESSION['SEactiva'] ?? ($cambiar['activa'] ?? '');

            //Ahora es amortt (con dos t), la que llevara la informacion de la columna de respuestas
            $amortt = json_decode($cambiar['res'], true);
            if (!is_array($amortt)) { //Verificar que sea un arreglo
                mostrarMensajeTemporal("Las opciones guardadas tienen un formato inválido.", 3000);
            }else {
                //Usamos la informacion de sesion, pero si en dado caso no hay nada, entonces usamos la de la base de datos
                $amort = $_SESSION['SEres'] ?? $amortt;
                //La de la base de datos(amortt) suma la cantidad de elementos que posee y le suma los de la sesion
                $aprox = count($amortt) + $_SESSION['SEconta']; 
                while (count($amort) < $aprox) {
                    $amort[] = ''; // Añade un espacio vacio para no a ver problemas con key no definida
                }

                echo "<div class='update-table'>";
                echo "ACTULIZANDO PREGUNTA";
                echo '<form method="POST" action="">';
                echo '<input type="hidden" name="id" value="' . htmlspecialchars($id) . '">';
                
                echo '<label for="qz">Pregunta:</label>';
                echo '<input type="text" name="qz" id="qz" value="' . htmlspecialchars($preg) . '" required>';

                if ($_SESSION['SEconta'] < 2) {
                    echo "<button type='submit' name='UPmas' formnovalidate> MAS </button>";
                }

                // Recorremos $amort directamente (así nunca habrá Undefined array key)
                foreach ($amort as $lista => $r) {
                    if($lista==1){//Asegurar que solo imprima 5, y los primeros 2 sean obligatorios
                        echo '<br><label for="res' . $lista . '">Opción ' . ($lista + 1) . ':</label>';
                        echo '<input type="text" name="res[]" id="res' . $lista . '" value="' . htmlspecialchars((string)$r) . '" required>';
                    }else if($lista <= 4){
                        echo '<br><label for="res' . $lista . '">Opción ' . ($lista + 1) . ':</label>';
                        echo '<input type="text" name="res[]" id="res' . $lista . '" value="' . htmlspecialchars((string)$r) . '">';
                    }
                }
                echo "<br><select name='categories' id='opciones'>";
                echo '<option value="Productiva"' . ($cate === 'Productiva' ? ' selected' : '') . '>Productiva</option>';
                echo '<option value="No Productiva"' . ($cate === 'No Productiva' ? ' selected' : '') . '>No Productiva</option>';
                echo '<option value="No Categorizada"' . ($cate === 'No Categorizada' ? ' selected' : '') . '>No Categorizada</option>';
                echo '</select>';

                echo "<select name='activa' id='estados'>";
                echo "<option value='1'" . ($estado == 1 ? ' selected' : '') . ">Activa</option>";
                echo "<option value='0'" . ($estado == 0 ? ' selected' : '') . ">Desactivada</option>";
                echo "</select>";

                echo '<br><button type="submit" name="up">Actualizar</button>';
                echo '</form>';
                 echo "</div>";
            }
        }
    }

    //Funcion para actualizar las preguntas y respuestas
    function up($conexion, $id, $preg, $resp, $cate, $activa){
        $er='';
        $IDO=true;
        if ($id === false || $id === null) {
            mostrarMensajeTemporal("Eso no es un numero entero", 3000);
        }elseif($id<1){
            mostrarMensajeTemporal("No negativos ni 0", 3000);
        }elseif($id <= 11) {// No es posible elminar id menores a 6, ya que las 5 primeras son defaults
            mostrarMensajeTemporal("Preguntas DEFAULT, no actualizar", 3000);
        }else{
            $categorias = ['Productiva', 'No Productiva', 'No Categorizada'];
            if (!in_array($cate, $categorias, true)) {
                exit("La categoría seleccionada no es válida.");
            }
        }
        foreach ($resp as $lista => $valor) {
            if (!is_string($valor)) {
                $er = 'Verifica los datos del formulario.';
            header("Location: crud.php?error=decimal_o_fallo");
            }

            $valor = trim($valor);
            if ($valor === "") {
                $er = 'Las respuestas no pueden estar vacías.';
               header("Location: crud.php?error=decimal_o_fallo");
            }

            if (
                in_array($cate, ['Productiva', 'No Productiva'], true)
                && preg_match('/^\d+$/D', $valor) !== 1
            ){
                $er = 'Las respuestas de las categorías Productiva y No Productiva deben ser números enteros.';
                $IDO=false;
                header("Location: crud.php?error=decimal_o_fallo");

            }
            $resp[$lista] = $valor;
        }
        if($er!==''){
            echo $er;
            return $IDO;
        }else{
            $resJs = json_encode($resp, JSON_UNESCAPED_UNICODE);
            if ($resJs === false) {
                exit("No fue posible procesar las respuestas.");
            }
                    $sql = "UPDATE quests SET preg = ?, res = ?, cate = ?, activa = ? WHERE id = ?";
            try {
                $consulta = $conexion->prepare($sql);
                $consulta->execute([$preg, $resJs, $cate, $activa, $id]);
                return $IDO;
            } catch (PDOException $e) {
                if ($e->getCode() === "23000") {
                    exit("Algo paso, el registro ya existe.");
                }
                    error_log($e->getMessage());
                    exit("No fue posible actualizar el registro.");
                }
            }
        }
    //Funcion para agregar usuario automaticamente
    function userx($conexion, $user, $pass){
        $sql = "INSERT INTO usuarios(nombre,pass) VALUES ( ?, ?)";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([$user, $pass]);
        return (int)$conexion->lastInsertId();
    } 
    //Funcion para seleccionar el usuario mas reciente
    function selec($conexion){
        $sql = "SELECT id FROM usuarios ORDER BY id DESC LIMIT 1";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['idU'] = $resultado['id']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                return 0;
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
    //Funcion para enviar las repsuestas a la base de datos
    function enviar($conexion, $idQ, $idU, $res){
        $sql = "INSERT INTO resp (idQ,idU,res) VALUES ( ?, ?, ?)";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([$idQ, $idU, $res]);
    }
    