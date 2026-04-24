<?php
session_start();
$idCliente = $_SESSION["idCliente"];
$directorio = 'etiquetasMasivas';
$ficheros1 = scandir($directorio);
foreach ($ficheros1 as $value) {
    $extension = explode(".", $value)[1];
    $nombre = explode(".", $value)[0];
    $pos = strpos($value, $idCliente);
    if (strtoupper($extension) == "PDF") {
        if ($pos !== false) {
            unlink("etiquetasMasivas/". $value);
        }
    }
} 