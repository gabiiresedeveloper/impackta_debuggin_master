<?php

include('connect.php');
$response = [];
$temp = [];
$consulta = "select idtrafico, m.codigo, horadesde, horalimite, fecha from `trafico` t left join mensajeros m on t.idmensajero = m.idmensajero where t.`fecha` >= CURDATE() and t.`idCliente` = '".$_SESSION["idCliente"]."' and t.`idTraficoTipo` = 'DIRF'";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $t = [
        "idTrafico" => $pos[0],
        "idMensajero" => $pos[1],
        "desde" => $pos[2],
        "hasta" => $pos[3],
        "fecha" => $pos[4]
    ];
    array_push($response, $t);
}

echo json_encode($response);
