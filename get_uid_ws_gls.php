<?php

include('connect.php');
$idCliente = $_POST["idcliente"];

$consulta = "SELECT c.`uidasmgls` FROM clientes c WHERE c.`idCliente` = '$idCliente'";

if ($sentencia = mysqli_prepare($link, $consulta)) {
    /* ejecutar la sentencia */
    mysqli_stmt_execute($sentencia);
    /* vincular las variables de resultados */
    mysqli_stmt_bind_result($sentencia, $rrr);
    /* obtener los valores */
    while (mysqli_stmt_fetch($sentencia)) {
        echo $rrr;
    }
    /* cerrar la sentencia */
    mysqli_stmt_close($sentencia);
}

