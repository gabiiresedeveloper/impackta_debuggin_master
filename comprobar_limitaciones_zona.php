<?php
//IT-16
/**
 * @date: 2022-11-25
 * PHP que comprueba la limitacion segun zona o pais.
 * Logica: si un conjunto de: pais (españa, andorra o portugal), zona y tipo existe, se limita su uso.
 *         si el pais es diferente de españa, andorra o portugal se limita entero. (en realidad andorra solo tiene una zona)
 */

include('connect.php');


if (!isset($_SESSION["idUsuario"]))
{
	exit();
}


$idCliente = $_SESSION["idCliente"];
$tipo = $_POST["tipo"];
$idZona = $_POST["idZona"];
$pais = $_POST["pais"];
$pais = strtoupper($pais);
$count = 0;

//Si se tratra de peninsula, consultamos la zona
if($pais == "ESPAÑA" || $pais == "ANDORRA" || $pais == "PORTUGAL" ){
    $consulta = "SELECT count(*) FROM envios_limitar_zonas WHERE idcliente = '$idCliente' AND idzona = '$idZona' AND pais = '$pais' AND tipo = '$tipo';";
    $result = mysqli_query($link, $consulta);
    if ($row = mysqli_fetch_array($result)) {
        $count = $row[0];
    }
}else{
//Si es diferente depeninsula, solo miramos el pais, sin la zona.
    $consulta = "SELECT count(*) FROM envios_limitar_zonas WHERE idcliente = '$idCliente' AND pais = '$pais' AND tipo = '$tipo';";
    $result = mysqli_query($link, $consulta);
    if ($row = mysqli_fetch_array($result)) {
        $count = $row[0];
    }
}

$array = [
    "count" => $count
];

echo json_encode($array);

