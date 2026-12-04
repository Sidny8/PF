<?php
    require_once "conexion.php";
    function agregar($conexion, $preg, $resp,$cate){
        $sql = "INSERT INTO quests (preg, res, cate) VALUES ( ?, ?, ?)";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute([ $preg, $resp, $cate]);
            $cambiar = $consulta->fetch(PDO::FETCH_ASSOC);
            }
            
            $_SESSION['contador'] = 0;
            //header("Location: crud.php");
            //exit;
        }catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                exit("La pregunta ya existe o hay un dato duplicado.");
            }
            exit("No fue posible guardar la pregunta.");
        }

    //Funcion para eliminar la pregunta y sus respuestas
    function eliminar($conexion,$id){
        //Comando para eliminar la pregunta
        $coca=0;
        $sql = "UPDATE quests SET activa = ? WHERE id = ?";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([$coca,$id]);
        echo "Pregunta eliminada correctamente.";
    }

    //Funcion para seleccionar los datos de la pregunta y respuestas a cambiar
    function sele($conexion,$id){
        //Comando para seleccionar los datos
        $sql = "SELECT preg, res, cate FROM quests WHERE id = ?";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id]);//Ejecuta la consulta con ese id
        $cambiar = $consulta->fetch(PDO::FETCH_ASSOC);//Guardar los datos en un array
        if (!$cambiar) {
            exit("No se encontró la pregunta con ID: $id");
        }
        // Mostrar los datos en un formulario para actualizar
        echo '<form method="POST" action="">';//Se abre el form
        echo '<input type="hidden" name="id" value="' . htmlspecialchars($id) . '">';//Se abre un input hidden el id
        echo '<label for="qz">Pregunta:</label>';
        echo '<input type="text" name="qz" id="qz" value="' . htmlspecialchars($cambiar['preg']) . '" required>'; //Toma la columna de pregunta y la pone en un input
        
        //Ahora toma la columna de respuestas y la empieza a recorrer para ponerlas en inputs
        $amort = json_decode($cambiar['res'], true);
        foreach ($amort as $lista => $r) {
            echo '<br><label for="res' . $lista . '">Opción ' . ($lista + 1) . ':</label>';
            echo '<input type="text" name="res[]" id="res' . $lista . '" value="' . htmlspecialchars($r) . '" required>';
        }
        $categoria = $cambiar['cate'] ?? '';
        echo "<br><select name='categories' id='opciones'>";
        echo '<option value="Productiva"' . ($categoria === 'Productiva' ? ' selected' : '') . '>Productiva</option>';
        echo '<option value="No Productiva"' . ($categoria === 'No Productiva' ? ' selected' : '') . '>No Productiva</option>';
        echo '<option value="No Categorizada"' . ($categoria === 'No Categorizada' ? ' selected' : '') . '>No Categorizada</option>';
        echo '</select>';
        
        echo '<br><button type="submit" name="up">Actualizar</button>';
        echo '</form>';
    }

    //Funcion para actualizar las preguntas y respuestas
    function up($conexion, $id, $preg, $resp,$cate){
        if (!$id || $id < 1) {
            exit("ID no válido.");
        }
        if ($preg === "" || !is_array($resp)) {
            exit("Verifica los datos del formulario.");
        }

        $categorias = ['Productiva', 'No Productiva', 'No Categorizada'];
        if (!in_array($cate, $categorias, true)) {
            exit("La categoría seleccionada no es válida.");
        }

        foreach ($resp as $lista=> $valor) {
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
                echo"FORMATO INCORRECTO";
            }else{

                $resp[$lista] = $valor;
                $resp = json_encode($resp, JSON_UNESCAPED_UNICODE);
                if ($resp === false) {
                    exit("No fue posible procesar las respuestas.");
                }
                $sql = "UPDATE quests SET preg = ?, res = ?, cate = ? WHERE id = ?";
                try {
                    $consulta = $conexion->prepare($sql);
                    $consulta->execute([
                        $preg,
                        $resp,
                        $cate,
                        $id
                    ]);

                }catch (PDOException $e) {
                    if ($e->getCode() === "23000") {
                        exit("Algo paso, el registro ya existe.");
                    }

                    exit("No fue posible actualizar el registro.");
                }
            }
        }
    }
    //Funcion para agregar usuario automaticamente
    function userx($conexion,$user,$pass){
        //Se inserta el usuario con los datos ya establecidos
        $sql = "INSERT INTO usuarios(nombre,pass) VALUES ( ?, ?)";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute([ $user, $pass]);
        }catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                exit("El usuario ya existe o hay un dato duplicado.");
            }
            exit("No fue posible guardar la pregunta.");
        }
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
                exit("No se encontró ningún usuario.");
            }
        } catch (PDOException $e) {
            exit("Error al obtener el último usuario.");
        }
    }
    //Funcion para enviar las repsuestas a la base de datos
    function enviar($conexion, $idQ, $idU, $res){
        $sql = "INSERT INTO resp (idQ,idU,res) VALUES ( ?, ?, ?)";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute([ $idQ, $idU, $res]);
        }catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                exit($e->getMessage());
                #exit("Algo paso, el registro ya existe.");
            }
            exit("No fue posible enviar las respuestas");
        }
    }
    //Cantiad de horas en general
    function HG($conexion){
        $sql = "select avg(res) as 'Promedio_de_Horas' from resp where idQ = 3";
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
        $sql = "select avg(r.res) as \"Promedio_Productiva\" from resp r join quests q on r.idQ = q.id where q.cate = 'Productiva'";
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
        $sql = "select avg(r.res) as \"Promedio_No_Productiva\" from resp r join quests q on r.idQ = q.id where q.cate = 'No Productiva'";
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
        $sql = "select avg(cast(r1.res as unsigned)) as 'Promedio_de_edad'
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
        $sql = "select avg(cast(r1.res as unsigned)) as 'Promedio_de_edad'  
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
        $sql = "select avg(cast(r1.res as unsigned)) as 'Promedio_de_edad'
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