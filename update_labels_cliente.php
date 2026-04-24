<?php

include('connect.php');
$labels = json_decode($_POST["labels"], true);
var_dump($labels);
$serviciocompleto = $_POST["serviciocompleto"];

$consulta = "DELETE FROM 
                `albaranesetiquetas` 
            WHERE  serviciocompleto = '$serviciocompleto'";

$result = mysqli_query($link, $consulta);

for ($i = 0; $i < count($labels); $i++) {
    $idEtiqueta = $labels[$i][0];
    $consulta = "INSERT INTO albaranesetiquetas 
                (
                    `serviciocompleto`,
                    `idetiqueta`
                ) 
                VALUES 
                (
                    '$serviciocompleto',
                    '$idEtiqueta'
                );";
    //var_dump($consulta);
    $result = mysqli_query($link, $consulta);
}
