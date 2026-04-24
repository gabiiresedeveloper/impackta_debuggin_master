<?php
include('connect.php');

$errores = [];
$pais = "";
$html = "";

//Si se solicita ayuda
if (isset($_GET["help"])) {
    echo "<ul>
    <li>pais</li>
    </ul>";
} else {
    //Comprobamos parametros

    if (!isset($_GET["pais"])) {
        //Informamos del error
        array_push($errores, "No se encuentra el parametro 'pais'");
    } else {
        $pais = $_GET["pais"];
        if ($pais == "ESPAÑA" || $pais == "PORTUGAL") {
            echo "false";
            exit();
        } else {
            $pais = $_GET["pais"];
        }
    }

    //Si hay errores
    if (count($errores) > 0) {
        $html = "<h1>Se encontraron los siguientes errores:</h1><ol>";
        //Recorremos los errores y creamos el texto
        for ($i = 0; $i < count($errores); $i++) {
            $html .= "<li>" . $errores[$i] . "</li>";
        }
        $html .= "</ol><p>Atencion el sistema es <i>keySensitive</i>.</p>";
    } else {
        
        //obtenemos los dias de transito del servicio
        $consulta = "SELECT dias FROM transito_internacional WHERE nombre = '$pais'";
        $resultado = mysqli_query($link, $consulta);
        if ($pos = mysqli_fetch_row($resultado)) {
            $diastransito = $pos[0];
            $html = $diastransito;
        } else {
            $html = "false";
        }
    }
}

echo $html;
