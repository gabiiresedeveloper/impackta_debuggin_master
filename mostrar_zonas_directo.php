<?php

include('connect.php');

$datos = file_get_contents("BARCELONA.geojson");
$cp = [];
$resultado = [];
$consulta = "SELECT DISTINCT(cp) from proveedores_servicio_cp";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    array_push($cp, $pos[0]);
}

$data = json_decode($datos, true);

//var_dump(count($data[features]));

for ($i = 0; $i < count($data[features]); $i++) {
    $cp_temp = $data[features][$i][properties][COD_POSTAL];
    for ($x = 0; $x < count($cp); $x++) {
        if ($cp_temp == $cp[$x]) {
            array_push($resultado , $data[features][$i]);
        }
    }
}
//$pre = '{
//"type": "FeatureCollection",
//"features": ["';
//$post = ']
//}
//';
//$mix = $pre . $resultado . $post;
//$response = ["data" => $datos];

//echo substr($resultado, 0, -1);
//echo $datos;
echo json_encode($resultado);