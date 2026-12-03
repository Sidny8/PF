<?php
    require_once "conexion.php";
    function agregar($conexion, $preg, $resp){
        $sql = "INSERT INTO quests (preg, res) VALUES ( ?, ?)";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute([ $preg, $resp]);
            $_SESSION['contador'] = 0;
            header("Location: encuesta.php");
            exit;
        }catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                exit("La pregunta ya existe o hay un dato duplicado.");
            }
            exit("No fue posible guardar la pregunta.");
        }
    }
    function eliminar($conexion,$id){
        //Comando para eliminar la pregunta
        $sql = "DELETE FROM quests WHERE id = ?";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([$id]);
        echo "Pregunta eliminada correctamente.";
    }

    function sele($conexion,$id){
        //Comando para seleccionar los datos
        $sql = "SELECT preg, res FROM quests WHERE id = ?";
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
        $amor = json_decode($cambiar['res'], true);
        foreach ($amor as $lista => $r) {
            echo '<br><label for="res' . $lista . '">Opción ' . ($lista + 1) . ':</label>';
            echo '<input type="text" name="res[]" id="res' . $lista . '" value="' . htmlspecialchars($r) . '" required>';
        }
        echo '<br><button type="submit" name="up">Actualizar</button>';
        echo '</form>';
    }

    function up($conexion, $id, $preg, $resp){
        if (!$id || $id < 1) {
            exit("ID no válido.");
        }
        if ($preg === "" || $resp === "" || !is_array($resp)) {
            exit("Verifica los datos del formulario.");
        }
        $resp = json_encode($resp, JSON_UNESCAPED_UNICODE);
        $sql = "UPDATE quests SET preg = ?, res = ? WHERE id = ?";
        try {
            $consulta = $conexion->prepare($sql);
            $consulta->execute([
                $preg,
                $resp,
                $id
            ]);

        }catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                exit("Algo paso, el registro ya existe.");
            }

            exit("No fue posible actualizar el registro.");
        }
    }
    /*
    function vista($conexion){
        $sql = "SELECT id, preg, res FROM quests";
        $consulta = $conexion->query($sql);
        $tabla = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $amor = json_decode($tabla[0]['res'], true);
        foreach ($amor as $lista => $r) {
            echo"<table>
                <tr>
                    <td><?php echo htmlspecialchars($r); ?></td>
                </tr>
            </table>";
        }
        $tabla=$amor;
        return $tabla;
    }
        */
?>