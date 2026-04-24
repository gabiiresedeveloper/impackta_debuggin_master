<?php

include('connect.php');


if (!isset($_SESSION["idUsuario"]))
{
	exit();
}


//IGDI-76
//Creamos variable idcliente para poder usar en la query.
$idCliente = $_SESSION["idCliente"];

$pais = $_POST["pais"];

if (isset($_POST["cp"])) {
    $cp = $_POST["cp"];
} else {
    $cp = -1;
}

//$tipo = $_POST["tipo"];
$largo_cp = 0;
//priemero saber el largo de CP
$consulta = "SELECT LENGTH(pai.cppaisdesde)
      FROM `paisesinternacional` pai
      WHERE pai.`nombre` = '$pais'
      ORDER BY 1 ASC
      LIMIT 1";
//var_dump($consulta);
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    if ($pos[0] == NULL) {
        $largo_cp = 0;
    } else {
        $largo_cp = $pos[0];
    }
}

//si largo cp es = 0 significa que no hay expeciones.
//cojo los servicios y las zonas asociadas a ellos.
if ($largo_cp == 0) {
    $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       pai.`cppaisdesde` IS NULL AND
                       pai.`cppaishasta` IS NULL AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
    //if ($tipo == 0) {
    $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT') 
    and `pai`.`idservicioimpackta` not in (SELECT idservicio FROM envios_limitacion_por_servicio_internacional WHERE idcliente = '$idCliente' and tipo = 'ENVIOS')
      GROUP BY pai.`idservicioimpackta`
      ORDER BY 6 ASC;";
    //IGDI-76
    //Modificamos la query, agregando las exepciones nuevas.
   
    $arrayTemp = array();
    $result = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_array($result)) {
        array_push($arrayTemp, $pos);
    }
    echo json_encode($arrayTemp);
} else {
    //si tengo un cp valido
    if ($cp != -1) {
        $cp = substr($cp, 0, $largo_cp);
        $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       pai.`cppaisdesde` <= '$cp' AND
                       pai.`cppaishasta` >= '$cp' AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
        //if ($tipo == 0) {
        $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT')
        and `pai`.`idservicioimpackta` not in (SELECT idservicio FROM envios_limitacion_por_servicio_internacional WHERE idcliente = '$idCliente' and tipo = 'ENVIOS')
        GROUP BY pai.`idservicioimpackta` ORDER BY 6 ASC;";
       //IGDI-76
        //Modificamos la query, agregando las exepciones nuevas.

        $arrayTemp = array();
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            array_push($arrayTemp, $pos);
        }
        //si el array esta vacio significa que el cp no coincide con las exepciones, cargo default.
        if (empty($arrayTemp)) {
            $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       pai.`cppaisdesde` IS NULL AND
                       pai.`cppaishasta` IS NULL AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
            //if ($tipo == 0) {
            $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT')
            and `pai`.`idservicioimpackta` not in (SELECT idservicio FROM envios_limitacion_por_servicio_internacional WHERE idcliente = '$idCliente' and tipo = 'ENVIOS')
            GROUP BY pai.`idservicioimpackta` ORDER BY 6 ASC;";
            //IGDI-76
            //Modificamos la query, agregando las exepciones nuevas.

            $arrayTemp = array();
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                array_push($arrayTemp, $pos);
            }
        }
        echo json_encode($arrayTemp);
    } else {
        //si no me han pasado el cp por post.
        $consulta = "SELECT pai.`idpais`,
                        pai.`nombre`,
                        pai.`cppaisdesde`,
                        pai.`cppaishasta`,
                        pai.`idservicioimpackta`,
                        sei.`nombre` as 'nombre servicio',
                        pai.`zonaimpackta`,
                        sei.`tipo`
                 FROM `paisesinternacional` pai
                      JOIN `serviciosinternacional` sei ON pai.`idservicioimpackta` =
                       sei.`idServicio`
                 WHERE pai.`nombre` = '$pais' AND
                       sei.`estado` = 'A' AND
                       sei.`tipopuente` = 'Y' ";
        //if ($tipo == 0) {
        $consulta .= "AND (sei.`tipo` = 'paqueteria' OR sei.`tipo` = 'paleteria') and `pai`.`idservicioimpackta` not in ('851','12IT','24IT', '48IT', '72IT')
        and `pai`.`idservicioimpackta` not in (SELECT idservicio FROM envios_limitacion_por_servicio_internacional WHERE idcliente = '$idCliente' and tipo = 'ENVIOS')
        GROUP BY pai.`idservicioimpackta` ORDER BY 6 ASC;";
        //IGDI-76
        //Modificamos la query, agregando las exepciones nuevas.
        
        $arrayTemp = array();
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            array_push($arrayTemp, $pos);
        }
        echo json_encode($arrayTemp);
    }
}
