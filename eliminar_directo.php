<?php

include('connect.php');


$id = $_POST["id"];
if (isset($_POST["confirm"])) {
    $confirm = $_POST["confirm"];
} else {
    $confirm = false;
}

$estado = "";
//Consultamos en que estado se encuentra el directo
$consulta = "SELECT 
                `estado` 
            FROM directoestado 
            WHERE iddirecto = $id
            ORDER BY fecha DESC 
            LIMIT 1";
$result = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_array($result)) {
    $estado = $pos[0];
}

if ($estado == 100 || $estado == "100" || $estado == 0 || $estado == "0" || $estado == "D1" || $confirm == true) {
    $consulta = "UPDATE 
                `directo` 
                SET anulado = '1'
                WHERE `id` = $id; ";
    if (mysqli_query($link, $consulta)) {
        $consulta = "INSERT INTO 
                `directoestado` 
                (iddirecto, estado) values ($id,'90')";
        mysqli_query($link, $consulta);
        $idLinea = [];
        $consulta = "SELECT id FROM directolineas WHERE iddirecto = $id";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            array_push($idLinea, $pos[0]);
        }

        $consulta = "INSERT INTO 
                `directolineasestado` 
                (iddirectolinea, estado) values ";
        for ($i = 0; $i < count($idLinea); $i++) {
            if ($i > 0) {
                $consulta .= ", ";
            }
            $consulta .= "(" . $idLinea[$i] . ", '90')";
        }
        if (mysqli_query($link, $consulta)) {
            $response = ["status" => "OK"];
        }
    } else {
        $response = ["error" => "Error interno.\nConsulte con su gestora en Impackta."];
    }
} else {
    $response = ["error" => "El directo se encuentra en un estado no anulable."];
}

//si es gratis actualizamos a 0
if($estado == 100 || $estado == "100" || $estado == 0 || $estado == "0" || $estado == "D1"){
    $consulta = "UPDATE 
                `directo_importes_detalle` 
                SET precio_km = 0, precio_parada= 0, precio_tiempo = 0, cobrar_zona_0 = 0, cobrar_zona_1 = 0, cobrar_zona_2 = 0, precio_zona_0 = 0, precio_zona_1 = 0, precio_zona_2 = 0, cobrar_alta_densidad = 0, precio_alta_densidad = 0, aplica_descuento = 0, precio_descuento = 0, total_carburante = 0, total_seguro_valor_portes = 0
                WHERE `id_directo` = $id; ";
    mysqli_query($link, $consulta);
}

echo json_encode($response);
