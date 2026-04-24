<?php

include('connect.php');

$idCliente = $_SESSION["idCliente"];
$foren = $_POST["foren"];
$id = $_POST["id"];
$fecha = $_POST["fecha"];
$hora = $_POST["hora"];
$precio = $_POST["precio"];

$fechaAmericana = preg_split("/\//", $fecha)[2] . "-" . preg_split("/\//", $fecha)[1] . "-" . preg_split("/\//", $fecha)[0];
$date = new DateTime();
$date->setTime(preg_split("/:/", $hora)[0], preg_split("/:/", $hora)[1], "00");
$date->modify('+30 minute');
$hora_max = $date->format('H:i:00');
//Update de datos del directo.
$consulta = "UPDATE 
                `directo`
            SET
                `fecha_inicio` = '$fechaAmericana',`hora_min` = '$hora',`hora_max` = '$hora_max', `precio_presupuesto` = $precio
            WHERE `id` =  '$id';";
$result = mysqli_query($link, $consulta);

//todos los directos presuspuestados con ese id a null
$consulta = "UPDATE 
                    `directo_importes_detalle`
                SET
                    `id_directo` = NULL 
                WHERE 
                    id_directo = " . $id . ";";
$result = mysqli_query($link, $consulta);

$consulta = "COMMIT;";
$result = mysqli_query($link, $consulta);

//ahora el del foren lo pongo con el id que toca
$consulta = "UPDATE 
                    `directo_importes_detalle`
                SET
                    `id_directo` = " . $id . "
                WHERE 
                    id = " . $foren . ";";
$result = mysqli_query($link, $consulta);

$response = ["id" => $idDirecto];
echo json_encode($response);
