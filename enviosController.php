<?php

error_reporting(0);
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

//hacemos un switch de cmd que viene por post

$cmd = $_POST['cmd'];

switch ($cmd) {
    case 'check_cp':
        //cp viene dentro de data
        $cp = $_POST['data']['cp'];
        $sql = "SELECT * FROM cp14portu WHERE cp4 = '$cp'";
        // $sql = "SELECT * FROM poblaciones WHERE codigopostal = '$cp'";
        $result = $link->query($sql);
        $row = $result->fetch_assoc();
        //si tiene registros, quiere decir que podemos enviar alli, enviamos true.
        $response = array("status" => "OK", "data" => $row);
        if (!$row) {
            $response = array("status" => "KO", "message" => "No se puede enviar a ese código postal");
        }
        echo json_encode($response);
        break;
    default:
        break;
}
