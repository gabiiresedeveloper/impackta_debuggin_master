<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

function random_color_part() {
    return str_pad( dechex( mt_rand( 0, 255 ) ), 2, '0', STR_PAD_LEFT);
}

function random_color() {
    return random_color_part() . random_color_part() . random_color_part();
}

$result = [];
$idFollow = $_POST["idFollowup"];
$sql = "SELECT f.idEcommerce, ce.nombre
        FROM followupsmsecommerce f
        JOIN clientesecommerce ce
        ON f.`idEcommerce` = ce.`idEcommerce`
        WHERE idFollowUp = ?";
$sentencia = $link->prepare($sql);
$sentencia->bind_param('s', $idFollow);
$sentencia->execute();
$sentencia->bind_result($idEcommerce, $nombre);
while ($sentencia->fetch()) {
    $t = [ random_color(), $idEcommerce, $nombre];
    array_push($result, $t);
}
$sentencia->close();

echo json_encode($result);