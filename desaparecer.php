<?php 
function mostrarMensajeTemporal($texto, $tiempoMs = 3000) {
    $idUnico = 'mensaje-error-' . uniqid();
    $textoSeguro = htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');

    echo "<p id='{$idUnico}' style='color: red; margin-top: 15px;'>{$textoSeguro}</p>";
    echo "<script>

    setTimeout(function() {
    var el = document.getElementById('{$idUnico}');
    if (el) el.style.display = 'none';
    } , {$tiempoMs});
    </script>";
}
function mostrarMensajeTemporalYes($texto, $tiempoMs = 3000) {
    $idUnico = 'mensaje-error-' . uniqid();
    $textoSeguro = htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');

    echo "<p id='{$idUnico}' style='color: green; margin-top: 15px;'>{$textoSeguro}</p>";
    echo "<script>

    setTimeout(function() {
    var el = document.getElementById('{$idUnico}');
    if (el) el.style.display = 'none';
    } , {$tiempoMs});
    </script>";
}

?>
