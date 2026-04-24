<?php

include('connect.php');

$id = $_POST["id"];

//Update de datos del directo.
$consulta = "UPDATE 
                `directoestado`
            SET
                `estado` = 'D3'
            WHERE `iddirecto` =  '$id';";
$result = mysqli_query($link, $consulta);


$consulta = "UPDATE 
                `directolineasestado`
            SET
                `estado` = 'D3'
            WHERE `iddirectolinea` in (select id from directolineas where iddirecto = '$id');";
$result = mysqli_query($link, $consulta);

$response = ["id" => $idDirecto];
echo json_encode($response);
