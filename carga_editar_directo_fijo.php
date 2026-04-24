<?php

include('connect.php');
$response = [];
$id = $_GET["id"];
$temp = [];
$consulta = "select dl.`destinatario`, dl.`codigopostal`, dl.`direccion`, dl.`telefono`, dl.`movil`, dl.`observaciones`, dl.`persona_contacto`, dl.`bultos`, dl.id, dl.latitud, dl.longitud, dl.prioridad, dl.poblacion, dl.id,        (select e.nombre from estados e join directolineasestado dle on e.idestado = dle.estado where dle.iddirectolinea = dl.id order by dle.fecha DESC limit 1 ),
                    dl.geo
             from directo d
                  join `directolineas` dl on d.`id` = dl.`iddirecto`
                  join directolineasestado dle on dle.iddirectolinea = dl.id
             where d.`id` = '$id'
             group by dl.prioridad
             order by dl.prioridad ASC";

$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $t = [
        "destinatario" => $pos[0],
        "codigopostal" => $pos[1],
        "direccion" => $pos[2],
        "telefono" => $pos[3],
        "movil" => $pos[4],
        "observaciones" => $pos[5],
        "persona_contacto" => $pos[6],
        "bultos" => $pos[7],
        "idlinea" => $pos[8],
        "latitud" => $pos[9],
        "longitud" => $pos[10],
        "proridad" => $pos[11],
        "poblacion" => $pos[12],
        "id_linea"=> $pos[13],
        "estado"=>$pos[14],
        "geo"=>$pos[15],
    ];
    array_push($response, $t);
}

echo json_encode($response);
