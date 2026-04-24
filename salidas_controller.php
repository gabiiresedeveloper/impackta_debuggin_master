<?php
include('connect.php');
$idCliente = $_SESSION["idCliente"];
/** 
 PHP que gestinara el funcionamiento de la logistica.
 @date: 2022-06-02
 @colaborators: @FrancImpackta, @Francisco-Sole  
 */

$funcion = $_GET["funcion"];
$result;
//puerta de entrada principal al controlador
switch ($funcion) {
        /**
        @date: 2022-06-02
        @description: Nos devuleve el ultimo estado de una salida logistica (logisticasalidasseguimiento), mediante su idLogisticaSalida.
        @param: POST [id] -> idLogisticaSalida
        @return: array asociativo: status, data
        @tag: logistica
        @tag: salidas
        @tag: AC-103
     */
    case 'getUltimoEstado':
        $id = $_POST["id"];
        $sentencia = $link->prepare("SELECT estado FROM logisticasalidasseguimiento lss WHERE lss.`idLogisticaSalida` = ? order by fecha DESC limit 1");
        $sentencia->bind_param("s", $id);
        $sentencia->execute();
        $sentencia->bind_result($estado);
        if ($sentencia->fetch()) {
            $result = array("status" => 1, "data" => array("estado" => $estado));
        }
        $sentencia->close();
        break;

        /**
        @date: 2022-06-03
        @description: Funcion que nos devuelve los datos de un pedido, mediante su idLogisticaSalida.
        @param: POST [id] -> idLogisticaSalida
        @return: array asociativo: status, data
        @tag: logistica
        @tag: salidas
        @tag: AC-103
         */
    case 'getDatosByIdSalida':
        $id = $_POST["id"];
        $datos_envio = [];
        $sentencia = $link->prepare("SELECT 
                ls.estado, 
                ls.fechaentrega, 
                ls.destinatario, 
                ls.direccion, 
                ls.codigoPostal, 
                ls.poblacion, 
                ls.telefono, 
                ls.movil, 
                ls.email, 
                ls.observaciones, 
                ls.referencia, 
                (SELECT nombre FROM servicios WHERE idServicio=ls.servicio) as servi, 
                ls.albaran, 
                ls.subAlbaran, 
                ls.adjunto,
                d.nombre,
                d.codigo,
                d.idDepartamento,
                ls.followup,
                ls.observacionesPedido
            FROM logisticasalidas ls 
            LEFT JOIN departamentos d ON ls.codigoDepartamento = d.codigo
            WHERE idLogisticaSalida = ? AND ls.idcliente = ?");

        $sentencia->bind_param("ss", $id, $idCliente);
        $sentencia->execute();
        $sentencia->bind_result(
            $estado,
            $fecha,
            $destinatario,
            $direccion,
            $codigoPostal,
            $poblacion,
            $telefono,
            $movil,
            $email,
            $observaciones,
            $referencia,
            $servi,
            $albaran,
            $subalbaran,
            $adjunto,
            $nombreDepartamento,
            $codigoDepartamento,
            $idDepartamento,
            $followup,
            $observacionesPedido
        );
        if ($sentencia->fetch()) {
            $datos_envio = array(
                "estado" => $estado,
                "fecha" => $fecha,
                "destinatario" => $destinatario,
                "direccion" => $direccion,
                "codigoPostal" => $codigoPostal,
                "poblacion" => $poblacion,
                "telefono" => $telefono,
                "movil" => $movil,
                "email" => $email,
                "observaciones" => $observaciones,
                "referencia" => $referencia,
                "servicio" => $servi,
                "albaran" => $albaran,
                "subalbaran" => $subalbaran,
                "adjunto" => $adjunto,
                "nombreDepartamento" => $nombreDepartamento,
                "codigoDepartamento" => $codigoDepartamento,
                "idDepartamento" => $idDepartamento,
                "followUp" => $followup,
                "observacionesPedido" => $observacionesPedido
            );
        }
        $sentencia->close();

        $sentencia = $link->prepare("SELECT idLogisticaSalida FROM logisticasalidaslineas WHERE idLogisticaSalida=? LIMIT 1");
        $sentencia->bind_param("s", $id);
        $sentencia->execute();
        //esta no se usara, es simplemente para poder hacer la query.
        $sentencia->bind_result($idLogistica);
        if ($sentencia->fetch()) {
            //cerramos la conexion anterior
            $sentencia->close();

            //aqui se almacenaran los producotos y los packs
            $arrayProductos = [];
            $arrayPacks = [];

            //aqui se alamcenaran las lineas del pack
            $arrayPacksLineas = [];

            //productos normales (no pack)
            $sentencia = $link->prepare("SELECT lm.nombre, lsl.cantidad, lm.imagen, lm.codigo, lm.identificadorbulto
                                        FROM logisticasalidaslineas lsl 
                                        JOIN logisticamateriales lm ON lm.identificadorBulto=lsl.identificadorBulto 
                                        WHERE idLogisticaSalida = ? AND idPack is NULL");
            $sentencia->bind_param("s", $id);
            $sentencia->execute();
            $sentencia->bind_result($nombreProducto, $cantidadProducto, $imagenProducto, $codigoProducto, $identificadorbulto);
            while ($sentencia->fetch()) {
                $t = array(
                    "nombreProducto" => $nombreProducto,
                    "cantidadProducto" => $cantidadProducto,
                    "imagenProducto" => $imagenProducto,
                    "codigoProducto" => $codigoProducto,
                    "identificador" => $identificadorbulto

                );
                array_push($arrayProductos, $t);
            }
            $sentencia->close();

            //productos en pack
            $sentencia = $link->prepare("SELECT lp.idPack, 
                                                lp.nombre, 
                                                (SELECT ROUND((lsl.cantidad / cantidad),0) FROM logisticapackslineas lpl WHERE lpl.idPack=lp.idPack AND lpl.identificadorBulto=lsl.identificadorBulto), 
                                                lp.imagen, 
                                                lp.codigo  
                                        FROM logisticasalidaslineas lsl 
                                        JOIN logisticapacks lp ON lp.idPack = lsl.idPack 
                                        WHERE lsl.idLogisticaSalida = ? AND lsl.idPack is NOT NULL 
                                        GROUP BY lsl.idPack");
            $sentencia->bind_param("s", $id);
            $sentencia->execute();
            $sentencia->bind_result($idPack, $nombre, $cantidad, $imagen, $codigo);
            while ($sentencia->fetch()) {
                $ttt = array(
                    "idPack" => $idPack,
                    "nombrePack" => $nombre,
                    "cantidad" => $cantidad,
                    "codigoPack" => $codigo,
                    "imagenPack" => $imagen,
                    "productosPack" => ""
                );
                array_push($arrayPacks, $ttt);
            }
            $sentencia->close();

            for ($i = 0; $i < count($arrayPacks); $i++) {
                $arrayProductosPack = [];
                $consulta = "SELECT lm.nombre, lpl.cantidad, lpl.identificadorBulto, lm.codigo, lm.imagen FROM logisticapackslineas lpl JOIN logisticamateriales lm ON lpl.identificadorBulto = lm.identificadorBulto WHERE lpl.idPack='" . $arrayPacks[$i]["idPack"] . "'";
                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result)) {
                    $tt = array(
                        "nombreProductoPack" => $pos[0],
                        "cantidadProductoPack" => $pos[1],
                        "identificadorBulto" => $pos[2],
                        "codigo" => $pos[3],
                        "imagen" => $pos[4]
                    );
                    array_push($arrayProductosPack, $tt);
                }
                $arrayPacks[$i]["productosPack"] = $arrayProductosPack;
            }

            $datos_pedido = array(
                "productos" => $arrayProductos,
                "packs" => $arrayPacks
            );
        } else {

            //cerramos la conexion anterior
            $sentencia->close();

            //aqui se almacenaran los producotos y los packs
            $arrayProductos = [];
            $arrayPacks = [];

            //aqui se alamcenaran las lineas del pack
            $arrayPacksLineas = [];

            //productos normales (no pack)
            $sentencia = $link->prepare("SELECT lm.nombre, COUNT(*), lm.imagen, lm.codigo, lm.identificadorbulto
                                        FROM logisticaentradaslineas lel 
                                        JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto 
                                        WHERE idLogisticaSalida = ? AND idPack is NULL GROUP BY lel.identificadorBulto");
            $sentencia->bind_param("s", $id);
            $sentencia->execute();
            $sentencia->bind_result($nombreProducto, $cantidadProducto, $imagenProducto, $codigoProducto, $identificador);
            while ($sentencia->fetch()) {
                $t = array(
                    "nombreProducto" => $nombreProducto,
                    "cantidadProducto" => $cantidadProducto,
                    "imagenProducto" => $imagenProducto,
                    "codigoProducto" => $codigoProducto,
                    "identificador" => $identificador,
                );
                array_push($arrayProductos, $t);
            }
            $sentencia->close();

            //productos en pack
            $sentencia = $link->prepare("SELECT 
                                            tot.idPack, 
                                            tot.nombre, 
                                            ROUND((tot.total / tot.unidades)), 
                                            tot.imagen, 
                                            tot.codigo   
                                        FROM (SELECT lp.idPack, lp.nombre, COUNT(*) as total, 
                                        (SELECT cantidad FROM logisticapackslineas lpl WHERE lpl.idPack = lp.idPack AND lpl.identificadorBulto = lel.identificadorBulto) as unidades, lp.imagen, lp.codigo  
                                        FROM logisticaentradaslineas lel 
                                        JOIN logisticapacks lp ON lp.idPack = lel.idPack 
                                        WHERE lel.idLogisticaSalida = ? AND lel.idPack is NOT NULL 
                                        GROUP BY lel.idPack, lel.identificadorBulto) as tot 
                                        GROUP BY tot.idPack");
            $sentencia->bind_param("s", $id);
            $sentencia->execute();
            $sentencia->bind_result($idPack, $nombre, $cantidad, $imagen, $codigo);
            while ($sentencia->fetch()) {
                $ttt = array(
                    "idPack" => $idPack,
                    "nombrePack" => $nombre,
                    "cantidad" => $cantidad,
                    "codigoPack" => $codigo,
                    "imagenPack" => $imagen,
                    "productosPack" => ""
                );
                array_push($arrayPacks, $ttt);
            }
            $sentencia->close();
            for ($i = 0; $i < count($arrayPacks); $i++) {
                $arrayProductosPack = [];
                $consulta = "SELECT lm.nombre, lpl.cantidad, lpl.identificadorBulto, lm.codigo, lm.imagen FROM logisticapackslineas lpl JOIN logisticamateriales lm ON lpl.identificadorBulto = lm.identificadorBulto WHERE lpl.idPack='$idPack'";
                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result)) {
                    $tt = array(
                        "nombreProductoPack" => $pos[0],
                        "cantidadProductoPack" => $pos[1],
                        "identificadorBulto" => $pos[2],
                        "codigo" => $pos[3],
                        "imagen" => $pos[4]
                    );
                    array_push($arrayProductosPack, $tt);
                }
                $arrayPacks[$i]["productosPack"] = $arrayProductosPack;
            }

            $datos_pedido = array(
                "productos" => $arrayProductos,
                "packs" => $arrayPacks
            );
        }

        $result = array("status" => 1, "data" => array(
            "envio" => $datos_envio,
            "pedido" => $datos_pedido
        ));
        break;
    default:
        $result = array("status" => -1);
        break;
}

echo json_encode($result);
