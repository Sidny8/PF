<?php
    require_once "conexion.php";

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
            echo("No se encontró la pregunta con ID: $id");//Resulado de que no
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
            echo("No se encontró la pregunta con ID: $id");
        }else{

            // Los datos de la sesion o en dado caso los de la tabla son agregados a otra 
            $preg= $_SESSION['SEpreg'] ?? $cambiar['preg'];
            $cate = $_SESSION['SEcate'] ?? ($cambiar['cate'] ?? '');
            $estado= $_SESSION['SEactiva'] ?? ($cambiar['activa'] ?? '');

            //Ahora es amortt (con dos t), la que llevara la informacion de la columna de respuestas
            $amortt = json_decode($cambiar['res'], true);
            if (!is_array($amortt)) { //Verificar que sea un arreglo
                echo"Las opciones guardadas tienen un formato inválido.";
            }else {
                //Usamos la informacion de sesion, pero si en dado caso no hay nada, entonces usamos la de la base de datos
            $amort = $_SESSION['SEres'] ?? $amortt;
            //La de la base de datos(amortt) suma la cantidad de elementos que posee y le suma los de la sesion
            $aprox = count($amortt) + $_SESSION['SEconta']; 
            while (count($amort) < $aprox) {
                $amort[] = ''; // Añade un espacio vacio para no a ver problemas con key no definida
            }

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
            }
        }
    }

    //Funcion para actualizar las preguntas y respuestas
    function up($conexion, $id, $preg, $resp, $cate, $activa){
        if (!$id || $id < 1) {
            echo"ID no válido.";
        }else if ($preg === "" || !is_array($resp) || count($resp) < 2) {
            echo "Verifica los datos del formulario.";
        }else {
            $categorias = ['Productiva', 'No Productiva', 'No Categorizada'];
            if (!in_array($cate, $categorias, true)) {
                exit("La categoría seleccionada no es válida.");
            }
        }
        foreach ($resp as $lista => $valor) {
            if (!is_string($valor)) {
                exit("Verifica los datos del formulario.");
            }

            $valor = trim($valor);
            if ($valor === "") {
                exit("Las respuestas no pueden estar vacías.");
            }

            if (
                in_array($cate, ['Productiva', 'No Productiva'], true)
                && preg_match('/^-?\d+$/D', $valor) !== 1
            ) {
                exit("Las respuestas de las categorías Productiva y No Productiva deben ser números enteros.");
            }
            $resp[$lista] = $valor;
        }

        $resJs = json_encode($resp, JSON_UNESCAPED_UNICODE);
        if ($resJs === false) {
            exit("No fue posible procesar las respuestas.");
        }
                $sql = "UPDATE quests SET preg = ?, res = ?, cate = ?, activa = ? WHERE id = ?";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute([$preg, $resJs, $cate, $activa, $id]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                exit("Algo paso, el registro ya existe.");
            }
                error_log($e->getMessage());
                exit("No fue posible actualizar el registro.");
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
    //Cantiad de horas en general
    function HG($conexion){
        $sql = "select round(avg(res),2) as 'Promedio_de_Horas' from resp where idQ = 3";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_de_Horas']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                exit("No se encontró ningún usuario.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
    //Cantiad de horas en apps Productivas
    function HP($conexion){
        $sql = "select round(avg(r.res),2) as \"Promedio_Productiva\" from resp r join quests q on r.idQ = q.id where q.cate = 'Productiva'";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_Productiva']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                exit("No se encontró ningún usuario.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
    //Cantiad de horas en apps No Productivas
    function HNP($conexion){
        $sql = "select round(avg(r.res),2) as \"Promedio_No_Productiva\" from resp r join quests q on r.idQ = q.id where q.cate = 'No Productiva' and r.idQ != 3";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_No_Productiva']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                exit("No se encontró ningún usuario.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
    //Cantiad de horas en edades
    function EHm($conexion){
        $sql = "select round(avg(cast(r1.res as unsigned)),2) as 'Promedio_de_edad'
                from resp r1
                inner join resp r2 on r1.idU = r2.idU
                where r1.idQ = 3 and r2.res = '10 - 15 años';";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_de_edad']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                exit("No se encontró ningún usuario.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }

    function EH($conexion){
        $sql = "select round(avg(cast(r1.res as unsigned)),2) as 'Promedio_de_edad'  
                from resp r1
                inner join resp r2 on r1.idU = r2.idU
                where r1.idQ = 3 and r2.res = '16- 24 años';";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_de_edad']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                exit("No se encontró ningún usuario.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
    function EHMy($conexion){
        $sql = "select round(avg(cast(r1.res as unsigned)),2) as 'Promedio_de_edad'
                from resp r1
                inner join resp r2 on r1.idU = r2.idU
                where r1.idQ = 3 and r2.res = '25-40 años';";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute();
            $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
            if ($resultado) {
                return $_SESSION['myh'] = $resultado['Promedio_de_edad']; //Se guarda en la sesion el id del usuario mas reciente
            } else {
                exit("No se encontró ningún usuario.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
?>