<?php

include('connect.php');

$id = $_POST["id"];
$nombre_chofer = "";
$url_imagen = "";
$id_chofer = "";
$telefono = "";
$consulta = "SELECT m.nombre, m.imagen, m.codigo, m.telefono FROM mensajeros m JOIN directo d ON m.`codigo` = d.idmensajero WHERE d.id = $id";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $nombre_chofer = $pos[0];
    $url_imagen = $pos[1];
    $id_chofer = $pos[2];
    $telefono = $pos[3];
}

if (is_null($nombre_chofer)) {
    $nombre_chofer = "Pendiente asignación";
}

if (is_null($url_imagen) || $url_imagen == "") {
    $url_imagen = "https://impackta.com/myImpackta/img/mensajeros/sin_foto.png";
} else {
    $temp_url_imagen = "https://impackta.com/myImpackta/img/mensajeros/" . $url_imagen;
    $url_imagen = $temp_url_imagen;
}

if (is_null($id_chofer)) {
    $id_chofer = "0";
}

if (is_null($telefono)) {
    $telefono = "-";
}

$response = [
    "id" => $id_chofer,
    "nombre" => $nombre_chofer,
    "url" => $url_imagen,
    "telefono" => $telefono
];

echo json_encode($response);
