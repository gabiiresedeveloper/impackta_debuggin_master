<?php
//PRFP-25
//php que grabara la relacion de la recogida con el pedido ecommerce.
//tambien los tags asociados a la recogida
include('../connect.php');

$idTienda = $_POST["idTienda"];
$idEcommerce = $_POST["idEcommerce"];
$idRecogida = $_POST["idRecogida"];
//PRFP-13
//etiquetas en recogidas
$etiquetas = json_decode($_POST["etiquetas"], true);

$sentencia = $link->prepare("INSERT INTO recogidas_ecommerce(idrecogida, idEcommerce, idCliente, idTienda) VALUES(?, ?, ?, ?)");
$sentencia->bind_param("ssss", $idRecogida, $idEcommerce, $_SESSION["idCliente"], $idTienda);
$sentencia->execute();
$sentencia->close();

//aqui iran los tags
$consulta = "DELETE FROM 
                `recogidas_ecommerce_tags` 
            WHERE  idRecogida = '$idRecogida'";

$result = mysqli_query($link, $consulta);

for ($i = 0; $i < count($etiquetas); $i++) {
    $idEtiqueta = $etiquetas[$i][0];
    $consulta = "INSERT INTO recogidas_ecommerce_tags 
                (
                    `idRecogida`,
                    `idTag`
                ) 
                VALUES 
                (
                    '$idRecogida',
                    '$idEtiqueta'
                );";
    $result = mysqli_query($link, $consulta);
}