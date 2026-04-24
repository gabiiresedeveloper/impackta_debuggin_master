<?php

include('connect.php');

$serviciocompleto = filter_input(INPUT_POST, "albaran");
$age = [];
$consulta = "select lp.`id`,
       lp.`alto`,
       lp.`ancho`,
       lp.`largo`,
       lp.`peso`,
       lp.`siglas`
from `lineaspalet` lp
where lp.`serviciocompleto` = '$serviciocompleto'";
$resultDir = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_row($resultDir)) {
    array_push($age, $pos);
}

echo json_encode($age);
