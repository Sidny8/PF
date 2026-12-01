<?php
require_once "conexion.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <label>Aregar, Actualizar, Eliminar</label>
    <form method = "POST" action ="">
        <br><br><br>
        <label for = "num1">&emsp;&emsp; Agregar pregunta: &emsp;</label>
        <input type = "string" pattern="[a-zA-Z]+"  name = "num1" id= "num1" class="input-alto" required>
        <br>
        <h2>Opciones de la pregunta:</h2>
        <label for="opcion-1">
            <input type="checkbox" value="Buceo" id="opcion-1" name="act[]">Buceo
        </label>
        <label for="opcion-2"><br><br>
            <input type="checkbox" value="Paseo en lancha" id="opcion-2" name="act[]">Paseo en lancha
        </label>
        <label for="opcion-3"><br><br>
            <input type="checkbox" value="Visita a zonas arqueológicas" id="opcion-3" name="act[]">Visita a zonas arqueológicas
        </label>
        <button type = "submit" name = "mas"> MAS </button>
        <?php
            if($_SERVER["REQUEST_METHOD"]==="POST" && isset($_POST["mas"])){
                 echo '<input type="checkbox" value="Paseo en lancha" id="opcion-2" name="act[]">PLEASE';
            }
        ?>
        <br><br><br>
        <button type = "submit" name = "calcular">Crear</button>
        <br><br>
    </form> 
    <script>
        function agregarInput() {
            const contenedor = document.getElementBy('contenedor-inputs');
            const nuevoDiv = document.createElement('div');
            nuevoDiv.style.marginTop = '8px';
            
            // Insertar el input con name="datos[]" y un botón para quitarlo
            nuevoDiv.innerHTML = `
                <input type="text" name="datos[]" placeholder="Escribe otro dato" required>
                <button type="button" onclick="this.parentElement.remove()">Eliminar</button>
            `;
            
            contenedor.appendChild(nuevoDiv);
        }
    </script>
</body>
</html>