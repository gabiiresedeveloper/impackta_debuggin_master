<?php


header('Content-Type: text/html; charset=utf-8');

include('./../connect.php');

error_reporting(0);

$albaranes = array();
$desde = date("Y/m/d");
$orders;
//COMPRUEBO SI ME HA ENVIADO TODOS LOS CAMPOS POR POST
if (isset($_POST["uid"]) && isset($_POST["id_order"])) {
    $uid = $_POST["uid"];
    $id_order = $_POST["id_order"];

    if (!empty($uid) && !empty($id_order)) {
        $orders = explode(";", $id_order);
        //AC-22/AC-47
        $desdeEstado2 = date("Y/m/d", strtotime($desde . "- 90 days"));
        $sql = "SELECT ap.idEcommerce, mar.albruta, mar.parcelNumber, 
        (SELECT e.nombreParaCliente FROM seguimientoestados se JOIN estados e ON se.estado = e.idEstado WHERE se.serviciocompleto=ap.serviciocompleto AND se.fecha>='$desdeEstado2 00:00:00' AND se.estado IN ('100','1','11','2','3','5','7','71','9','13','12') ORDER by se.fecha DESC, se.idAlbaranEstado DESC LIMIT 1),
        DATE_FORMAT(a.fecha, '%d/%m/%Y'), ap.serviciocompleto, a.servicio
        FROM clientes c 
        JOIN albaranes_ecommerce ap ON ap.idCliente=c.idCliente 
        LEFT JOIN albaranes a ON a.serviciocompleto=ap.serviciocompleto 
        JOIN matchingalbruta mar ON mar.albmyimpackta=ap.serviciocompleto 
        WHERE (c.uidasmgls = ? OR c.`526uidasmgsl` = ?) AND ap.idEcommerce IN (";

        for ($b = 0; $b <= count($orders) - 1; $b++) {
            if ($b > 0) {
                $sql .= ',';
            }


            $sql .= "'" . $orders[$b] . "'";
        }

        $sql .= ') GROUP BY ap.idEcommerce';

        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ss', $uid, $uid);
        $sentencia->execute();

        $sentencia->bind_result($idEcommerce, $albruta, $parcelNumber, $estado, $fechaAlbaran, $serviciocompleto, $servicio);

        //PRFP-27
        //variable para control de pedidos que si existen en envios.
        $pedidosEnEnvios = [];

        while ($sentencia->fetch()) {
            $albaran = array();


            //$albruta = substr($albruta, 0, 14);

            array_push($albaran, $idEcommerce);
            array_push($albaran, $albruta);
            array_push($albaran, $parcelNumber);
            array_push($albaran, $estado);
            array_push($albaran, $fechaAlbaran);
            array_push($albaran, $serviciocompleto);
            array_push($albaran, ''); //salida de logistica
            array_push($albaran, $servicio); //servicio del albaran

            array_push($albaranes, $albaran);

            //almacenamos el numero de idecommerce.
            array_push($pedidosEnEnvios, $idEcommerce);
        }

        $sentencia->close();




        //BUSCO SI EL PEDIDO ESTA EN UNA SALIDA DE LOGISTICA PERO AUN NO SE HA GENERADO EL ALBARAN DEL ENVIO
        $sql = "SELECT ls.idEcommerce, ls.estado, DATE_FORMAT(ls.fecha, '%d/%m/%Y'), ls.idLogisticaSalida 
        FROM clientes c 
        JOIN logisticasalidas ls ON ls.idCliente=c.idCliente 
        WHERE (c.uidasmgls = ? OR c.`526uidasmgsl` = ?) AND ls.idEcommerce IN (";

        for ($b = 0; $b <= count($orders) - 1; $b++) {
            if ($b > 0) {
                $sql .= ',';
            }


            $sql .= "'" . $orders[$b] . "'";
        }

        $sql .= ') GROUP BY ls.idEcommerce';

        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ss', $uid, $uid);
        $sentencia->execute();

        $sentencia->bind_result($idEcommerce, $estado, $fechaSalida, $idLogisticaSalida);


        while ($sentencia->fetch()) {
    
            $encontrado = false;
            $x = 0;

            while ($x < count($albaranes) && $encontrado == false) {
                if ($albaranes[$x][0] == $idEcommerce) {
                    $encontrado = true;
                    $albaranes[$x][6] = $idLogisticaSalida;
                }

                $x = $x + 1;
            }

            if ($encontrado == false) {

                $albaran = array();

                array_push($albaran, $idEcommerce);
                array_push($albaran, '');
                array_push($albaran, '');
                array_push($albaran, $estado);
                array_push($albaran, $fechaSalida);
                array_push($albaran, '');
                array_push($albaran, $idLogisticaSalida);
                array_push($albaran, ''); //servicio del albaran, no existe, por lo tanto ""

                array_push($albaranes, $albaran);
            }
        }

        $sentencia->close();

        //PRFP-27
        //miramos si nos quedan pedidos por consultar.
        //si quedan, buscamos en recogidasecommerce
        $pedidosAConsultar = [];
        for ($i=0; $i < count($orders); $i++) { 
            $encontrado = false;
            for ($ii=0; $ii < count($pedidosEnEnvios); $ii++) {
                if($pedidosEnEnvios[$ii] == $orders[$i]){
                    $encontrado = true;
                }
            }
            if($encontrado == false){
                array_push($pedidosAConsultar, $orders[$i]);
            }
        }


        if(count($pedidosAConsultar) > 0){
            //consultamos en la bbdd:
            $sql = "SELECT 
                        re.idEcommerce,
                        m.albruta, 
                        m.parcelNumber,
                        IFNULL((SELECT e.nombreParaCliente FROM seguimientoestados se JOIN estados e ON se.estado = e.idEstado WHERE se.serviciocompleto = concat(r.albaran, r.subAlbaran) AND se.fecha>='$desdeEstado2 00:00:00' AND se.estado IN ('100','1','11','2','3','5','7','71','9','13','12') ORDER by se.fecha DESC, se.idAlbaranEstado DESC LIMIT 1), 'Grabado'),
                        DATE_FORMAT(a.fecha, '%d/%m/%Y'),
                        concat(r.albaran, r.subAlbaran),
                        a.servicio,
                        re.idrecogida 
                    FROM recogidas_ecommerce re 
                    LEFT JOIN recogidas r ON re.idRecogida = r.idRecogida 
                    LEFT JOIN matchingalbruta m ON m.albmyimpackta = concat(r.albaran, r.subAlbaran)
                    LEFT JOIN albaranes a ON a.serviciocompleto = concat(r.albaran, r.subAlbaran)
                    WHERE re.idEcommerce IN (";

                    for ($b = 0; $b <= count($pedidosAConsultar) - 1; $b++) {
                        if ($b > 0) {
                            $sql .= ',';
                        }
                        $sql .= "'" . $pedidosAConsultar[$b] . "'";
                    }

            $sql .= ') GROUP BY re.idEcommerce';

            $sentencia = $link->prepare($sql);
            $sentencia->execute();
            $sentencia->bind_result($idEcommerce, $albruta, $parcelNumber, $estado, $fechaAlbaran, $serviciocompleto, $servicio, $idRecogida);
            while ($sentencia->fetch()) {
                $albaran = array();

                array_push($albaran, $idEcommerce);
                array_push($albaran, $albruta);
                array_push($albaran, $parcelNumber);
                array_push($albaran, $estado);
                array_push($albaran, $fechaAlbaran);
                array_push($albaran, $serviciocompleto);
                array_push($albaran, ''); //salida de logistica
                array_push($albaran, $servicio); //servicio del albaran
                //Campo unico que tendran las recogidas.
                array_push($albaran, $idRecogida); //el idrecogida de la recogida


                array_push($albaranes, $albaran);
            }

            $sentencia->close();
        }
    }
}


echo json_encode($albaranes);
