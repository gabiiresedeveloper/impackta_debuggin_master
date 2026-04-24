<?php
include 'connect.php';


$tipo = $_GET["tipo"];


if ($tipo == "tabla") {
    ?>
    <table id="tabla_mensajeros" cellspacing="2" cellpadding="2" width="100%" bgcolor="#f1f1f2">
        <thead>
            <tr class="header">
                <th>Código</th> 
                <th>Nombre</th> 
                <th>Teléfono</th> 
                <th>IMEI</th> 
                <th>TPV</th> 
                <th>Tipo</th>
                <th>Empresa</th>
            </tr>
        </thead>
        <tbody bgcolor="#FFFFFF">
            <?php
            $empresas = $_SESSION["empresas"];
            $inactivos = $_POST["inactivos"];


            if ($inactivos == "true") {
                $inactivos = 'I';
            } else {
                $inactivos = 'A';
            }


            for ($i = 0; $i < count($empresas); $i++) {
                $idEmpresa = $empresas[$i];

                $sentencia = $link->prepare("SELECT m.codigo, m.idMensajero, m.nombre, m.telefono, m.imei, m.estado, m.password, m.idTipo, mt.nombre, m.idEmpresa, 
                m.noMostrarReporte, m.imagen, m.iconoMapa, m.vehiculo, m.tpv
		FROM mensajeros m 
		LEFT JOIN mensajerostipo mt ON mt.idTipo=m.idTipo
		WHERE estado = ? AND idEmpresa = ?");

                $sentencia->bind_param("ss", $inactivos, $idEmpresa);
                $sentencia->execute();

                $sentencia->bind_result($codigo, $idMensajero, $nombre, $telefono, $imei, $estado, $password, $idTipo, $nombreTipo, $emp, $reporte, $imagen, $icono, $vehiculo, $tpv);


                while ($sentencia->fetch()) {
                    ?>
                    <tr style="cursor:pointer;" onclick="abrir_editar_mensajero('<?php echo $codigo; ?>', '<?php echo $idMensajero; ?>', '<?php echo $nombre; ?>', '<?php echo $telefono; ?>', '<?php echo $imei; ?>', '<?php echo $password; ?>', '<?php echo $estado; ?>', '<?php echo $idTipo; ?>', '<?php echo $emp; ?>', '<?php echo $reporte; ?>', '<?php echo $imagen; ?>', '<?php echo $icono; ?>', '<?php echo $vehiculo; ?>', '<?php echo $tpv; ?>');">
                        <td><?php echo $idMensajero; ?></td>
                        <td><?php echo $nombre; ?></td>
                        <td><?php echo $telefono; ?></td>
                        <td><?php echo $imei; ?></td>
                        <td><?php echo $tpv; ?></td>
                        <td><?php echo $nombreTipo; ?></td>
                        <td><?php echo $emp; ?></td>
                    </tr>
            <?php
        }

        $sentencia->close();
    }
    ?>
        </tbody>
    </table>


    <script type="text/javascript" charset="utf-8">

        var table = $(document).ready(function () {
            $('#tabla_mensajeros').DataTable({
                colReorder: false,
                scrollX: true,
                paging: false
            });
        });

    </script>
    <?php
} elseif ($tipo == "nuevo") {
    $codigo = $_POST["codigo"];
    $password = $_POST["password"];
    $nombre = $_POST["nombre"];
    $telefono = $_POST["telefono"];
    $imei = $_POST["imei"];
    $tipo = $_POST["tipo"];
    $empresa = $_POST["empresa"];
    $reporte = $_POST["reporte"];
    $color = $_POST["color"];
    $vehiculo = $_POST["vehiculo"];
    $tpv = $_POST["tpv"];


    $password = str_replace("'", "''", $password);
    $nombre = str_replace("'", "''", $nombre);


    if ($reporte == "true")
        $reporte = "1";
    else
        $reporte = "0";


    if ($tipo == "0")
        $tipo = null;

    if ($vehiculo == "0")
        $vehiculo = null;


    $error = '';
    $insertado = true;

    $respuesta = array();


    $sentencia = $link->prepare("SELECT estado FROM mensajeros WHERE idMensajero = ?");
    $sentencia->bind_param("s", $codigo);
    $sentencia->execute();

    $sentencia->bind_result($estado);


    if ($sentencia->fetch()) {
        $insertado = false;

        if ($estado == "A") {
            $error = 'El código indicado ya está en uso.';
        } else {
            $error = 'El código indicado ya está en uso en un mensajero desactivado, active el mensajero.';
        }
    }


    $sentencia->close();



    if (!empty($imei)) {
        $sentencia = $link->prepare("SELECT imei FROM mensajeros WHERE imei = ?");
        $sentencia->bind_param("s", $imei);
        $sentencia->execute();

        $sentencia->bind_result($estado);


        if ($sentencia->fetch()) {
            $insertado = false;

            $error = 'El imei indicado ya está en uso.';
        }

        $sentencia->close();
    }





    if ($tpv != '0') {
        $sentencia = $link->prepare("SELECT tpv FROM mensajeros WHERE tpv = ?");
        $sentencia->bind_param("s", $tpv);
        $sentencia->execute();

        $sentencia->bind_result($estado);


        if ($sentencia->fetch()) {
            $insertado = false;

            $error = 'El tpv indicado ya está en uso.';
        }

        $sentencia->close();
    }




    if ($insertado == true) {
        if ($tpv == "0")
            $tpv = null;


        $sentencia = $link->prepare("INSERT INTO mensajeros(idMensajero, nombre, password, telefono, imei, idTipo, idEmpresa, noMostrarReporte, iconoMapa, vehiculo, tpv) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $sentencia->bind_param("sssssssssss", $codigo, $nombre, $password, $telefono, $imei, $tipo, $empresa, $reporte, $color, $vehiculo, $tpv);
        $sentencia->execute();
        $sentencia->close();



        $sentencia = $link->prepare("SELECT MAX(codigo) FROM mensajeros WHERE idMensajero = ?");
        $sentencia->bind_param("s", $codigo);
        $sentencia->execute();

        $sentencia->bind_result($idMensajero);


        if ($sentencia->fetch()) {
            $error = $idMensajero;
        }

        $sentencia->close();
    }



    array_push($respuesta, $insertado);
    array_push($respuesta, $error);


    echo json_encode($respuesta);
} elseif ($tipo == "nueva_imagen") {
    $codigo = $_GET["codigo"];

    $imagen = $_FILES['file_nuevo_mensajero_imagen']['name'];

    if (!empty($imagen)) {
        $imagentmp = $_FILES['file_nuevo_mensajero_imagen']['tmp_name'];

        $extension2 = explode(".", $imagen);
        $imagenext = $extension2[count($extension2) - 1];


        $nombreImagen = $codigo . '.' . $imagenext;


        $sentencia = $link->prepare("UPDATE mensajeros SET imagen = ? WHERE codigo = ?");
        $sentencia->bind_param("ss", $nombreImagen, $codigo);
        $sentencia->execute();
        $sentencia->close();

        copy($imagentmp, "../myImpackta/img/mensajeros/" . $nombreImagen);
    }
} elseif ($tipo == "editar_imagen") {
    echo "Editar imagen<br/>";

    $codigo = $_GET["codigo"];

    $imagen = $_FILES['file_editar_mensajero_imagen']['name'];


    echo $imagen . "<br/>";


    if (!empty($imagen)) {
        $imagentmp = $_FILES['file_editar_mensajero_imagen']['tmp_name'];

        $extension2 = explode(".", $imagen);
        $imagenext = $extension2[count($extension2) - 1];


        $nombreImagen = $codigo . '.' . $imagenext;

        echo "UPDATE mensajeros SET imagen = '" . $nombreImagen . "' WHERE codigo = '" . $codigo . "'<br/>";

        $sentencia = $link->prepare("UPDATE mensajeros SET imagen = ? WHERE codigo = ?");
        $sentencia->bind_param("ss", $nombreImagen, $codigo);
        $sentencia->execute();
        $sentencia->close();

        if (!copy($imagentmp, "../myImpackta/img/mensajeros/" . $nombreImagen)) {
            echo "error copiando fichero<br/>";
        }
    }
} elseif ($tipo == "editar") {
    $idMensajero = $_POST["codigo"];
    $password = $_POST["password"];
    $nombre = $_POST["nombre"];
    $telefono = $_POST["telefono"];
    $imei = $_POST["imei"];
    $tipo = $_POST["tipo"];
    $empresa = $_POST["empresa"];
    $codigo = $_POST["idMensajero"];
    $reporte = $_POST["reporte"];
    $color = $_POST["color"];
    $vehiculo = $_POST["vehiculo"];
    $tpv = $_POST["tpv"];


    $borrar_imagen = $_POST["borrar_imagen"];


    $password = str_replace("'", "''", $password);
    $nombre = str_replace("'", "''", $nombre);


    if ($tipo == "0")
        $tipo = null;


    if ($vehiculo == "0")
        $vehiculo = null;


    if ($reporte == "true")
        $reporte = "1";
    else
        $reporte = "0";


    $error = '';
    $insertado = true;

    $respuesta = array();


    $sentencia = $link->prepare("SELECT estado FROM mensajeros WHERE idMensajero = ? AND codigo <> ?");
    $sentencia->bind_param("ss", $idMensajero, $codigo);
    $sentencia->execute();

    $sentencia->bind_result($estado);


    if ($sentencia->fetch()) {
        $insertado = false;

        if ($estado == "A") {
            $error = 'El código indicado ya está en uso.';
        } else {
            $error = 'El código indicado ya está en uso en un mensajero desactivado, active el mensajero.';
        }
    }

    $sentencia->close();






    if (!empty($imei)) {
        $sentencia = $link->prepare("SELECT imei FROM mensajeros WHERE imei = ? AND codigo <> ?");
        $sentencia->bind_param("ss", $imei, $codigo);
        $sentencia->execute();

        $sentencia->bind_result($estado);


        if ($sentencia->fetch()) {
            $insertado = false;

            $error = 'El imei indicado ya está en uso.';
        }

        $sentencia->close();
    }





    if ($tpv != '0') {
        $sentencia = $link->prepare("SELECT tpv FROM mensajeros WHERE tpv = ? AND codigo <> ?");
        $sentencia->bind_param("ss", $tpv, $codigo);
        $sentencia->execute();

        $sentencia->bind_result($estado);


        if ($sentencia->fetch()) {
            $insertado = false;

            $error = 'El tpv indicado ya está en uso.';
        }

        $sentencia->close();
    }







    if ($insertado == true) {
        if ($tpv == "0")
            $tpv = null;


        $sentencia = $link->prepare("UPDATE mensajeros SET idMensajero = ?, nombre = ?, password = ?, telefono = ?, imei = ?, idTipo = ?, idEmpresa = ?, noMostrarReporte = ?, iconoMapa = ?, vehiculo = ?, tpv = ? WHERE codigo = ?");
        $sentencia->bind_param("ssssssssssss", $idMensajero, $nombre, $password, $telefono, $imei, $tipo, $empresa, $reporte, $color, $vehiculo, $tpv, $codigo);
        $sentencia->execute();
        $sentencia->close();


        if ($borrar_imagen == "true") {
            $sentencia = $link->prepare("UPDATE mensajeros SET imagen = '' WHERE codigo = ?");
            $sentencia->bind_param("s", $codigo);
            $sentencia->execute();
            $sentencia->close();
        }
    }



    array_push($respuesta, $insertado);
    array_push($respuesta, $error);


    echo json_encode($respuesta);
} elseif ($tipo == "desactivar") {
    $idMensajero = $_POST["idMensajero"];

    $sentencia = $link->prepare("UPDATE mensajeros SET estado = 'I' WHERE codigo = ?");
    $sentencia->bind_param("s", $idMensajero);
    $sentencia->execute();
    $sentencia->close();
} elseif ($tipo == "activar") {
    $idMensajero = $_POST["idMensajero"];

    $sentencia = $link->prepare("UPDATE mensajeros SET estado = 'A' WHERE codigo = ?");
    $sentencia->bind_param("s", $idMensajero);
    $sentencia->execute();
    $sentencia->close();
} elseif ($tipo == "json") {
    $mensajeros = array();

    $empresas = $_SESSION["empresas"];

    for ($i = 0; $i < count($empresas); $i++) {
        $idEmpresa = $empresas[$i];

        $sql = "SELECT codigo, idMensajero, nombre, idEmpresa  
		FROM mensajeros 
		WHERE estado = 'A' AND idEmpresa = ?";


        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $idEmpresa);
        $sentencia->execute();
        $sentencia->store_result();
        $sentencia->bind_result($codigo, $idMensajero, $nombre, $emp);


        while ($sentencia->fetch()) {
            $mensajero = array();

            array_push($mensajero, $codigo);
            array_push($mensajero, $idMensajero);
            array_push($mensajero, $nombre);
            array_push($mensajero, $emp);
            array_push($mensajero, true);

            array_push($mensajeros, $mensajero);
        }

        $sentencia->close();
    }



    echo json_encode($mensajeros);
} elseif ($tipo == "json_proveedor") {
    $mensajeros = array();

    $idDirecto = $_POST["idDirecto"];


    $sql = "SELECT m.codigo, m.nombre  
	FROM mensajeros m 
	JOIN directo d ON d.idProveedor = m.idProveedor 
	WHERE m.estado = 'A' AND d.idProveedor IS NOT NULL AND d.id = ?";


    $sentencia = $link->prepare($sql);
    $sentencia->bind_param('s', $idDirecto);
    $sentencia->execute();
    $sentencia->bind_result($codigo, $nombre);


    while ($sentencia->fetch()) {
        $mensajero = array();

        array_push($mensajero, $codigo);
        array_push($mensajero, $nombre);

        array_push($mensajeros, $mensajero);
    }

    $sentencia->close();



    echo json_encode($mensajeros);
} elseif ($tipo == "coordenadas") {
    $respuesta = array();


    if (isset($_POST["idTrafico"])) {
        $idTrafico = $_POST["idTrafico"];


        $sql = "SELECT m.nombre, m.codigo
        FROM mensajeros m 
        JOIN trafico t ON t.idMensajero=m.idMensajero 
        WHERE t.idTrafico = ?";

        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $idTrafico);
    } elseif (isset($_POST["idDirecto"])) {
        $idDirecto = $_POST["idDirecto"];


        $sql = "SELECT m.nombre, m.codigo
        FROM mensajeros m 
        JOIN directo d ON d.idMensajero=m.codigo  
        WHERE d.id = ?";


        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $idDirecto);
    }



    $sentencia->execute();
    $sentencia->bind_result($nombre, $codigoMensajero);


    if ($sentencia->fetch()) {
        $sentencia->close();


        $sql = "SELECT latitud, longitud, DATE_FORMAT(fechaRegistro, '%d/%m/%Y %H:%i') FROM mensajeros WHERE codigo = ? AND fechaRegistro >= DATE_FORMAT(NOW(), '%Y/%m/%d 00:00:00')";

        $sentencia = $link2->prepare($sql);
        $sentencia->bind_param('s', $codigoMensajero);
        $sentencia->execute();
        $sentencia->bind_result($latitud, $longitud, $fecha);

        if ($sentencia->fetch()) {
            array_push($respuesta, $nombre);
            array_push($respuesta, $latitud);
            array_push($respuesta, $longitud);
            array_push($respuesta, $fecha);
        }

        $sentencia->close();
    } else {
        $sentencia->close();
    }



    echo json_encode($respuesta);
} elseif ($tipo == "coordenadas_todos") {
    $respuesta = array();


    $empresas = $_SESSION["empresas"];



    for ($i = 0; $i < count($empresas); $i++) {
        $idEmpresa = $empresas[$i];

        $sentencia = $link->prepare("SELECT codigo, idMensajero, nombre, telefono, iconoMapa     
	FROM mensajeros  
	WHERE estado = 'A' AND idEmpresa = ?");

        $sentencia->bind_param("s", $idEmpresa);
        $sentencia->execute();
        $sentencia->bind_result($codigo, $idMensajero, $nombre, $telefono, $icono);


        while ($sentencia->fetch()) {
            $hoy = date("Y/m/d 00:00:00");

            $sentencia2 = $link2->prepare("SELECT  latitud, longitud, DATE_FORMAT(fechaRegistro, '%H:%i'), DATE_FORMAT(NOW(), '%H:%i')   
            FROM mensajeros m 
            WHERE fechaRegistro >= ? AND codigo = ?");

            $sentencia2->bind_param("ss", $hoy, $codigo);
            $sentencia2->execute();
            $sentencia2->bind_result($latitud, $longitud, $fecha, $fechaActual);

            if ($sentencia2->fetch()) {
                $resp = array();


                $texto = 'FFF';


                if ($icono == '657b22' || $icono == '0d7491' || $icono == '947b13' || $icono == '810307' || $icono == '48225c' || $icono == 'd41c28' || $icono == '784a9a') {
                    $texto = 'FFF';
                } elseif ($icono == 'b4d143' || $icono == '1ac1f0' || $icono == 'ffd32e' || $icono == 'd7e49f' || $icono == '9fddf8' || $icono == 'ffe699' || $icono == 'ea7777' || $icono == 'ae97c6') {
                    $texto = '555';
                } else {
                    $icono = '';
                }



                array_push($resp, $codigo);
                array_push($resp, $idMensajero);
                array_push($resp, $nombre);
                array_push($resp, $telefono);
                array_push($resp, $latitud);
                array_push($resp, $longitud);
                array_push($resp, $fecha);
                array_push($resp, $icono);
                array_push($resp, $texto);
                array_push($resp, $fechaActual);


                array_push($respuesta, $resp);
            }

            $sentencia2->close();
        }

        $sentencia->close();
    }

    echo json_encode($respuesta);
} else if ($tipo == "asignacion_masiva") {
    $asignacion_mensajero = json_decode($_POST["asignacion"], true);
    $respuesta = array();
    $proveedores = array();
    $ok = true;

    for ($i = 0; $i < count($asignacion_mensajero); $i++) {
        if ($asignacion_mensajero[$i][0] == "dir") {
            $sentencia2 = $link->prepare("SELECT idProveedor FROM directo WHERE id = ?");

            $sentencia2->bind_param("s", $asignacion_mensajero[$i][1]);
            $sentencia2->execute();
            $sentencia2->bind_result($idProveedor);

            if ($sentencia2->fetch()) {
                array_push($proveedores, $idProveedor);
            }

            $sentencia2->close();
        } else {
            array_push($proveedores, "1");
        }
    }


    if (count($proveedores) > 0) {
        $idProveedor = $proveedores[0];

        if ($idProveedor == "") {
            $ok = false;
        } else {
            for ($i = 1; $i < count($proveedores); $i++) {
                if ($idProveedor != $proveedores[$i]) {
                    $ok = false;
                }
            }
        }
    }


    if ($ok == true) {
        if (count($proveedores) > 0) {
            $idProveedor = $proveedores[0];

            $sql = "SELECT m.codigo, m.nombre  
            FROM mensajeros m 
            WHERE m.estado = 'A' AND m.idProveedor = ?";


            $sentencia = $link->prepare($sql);
            $sentencia->bind_param('s', $idProveedor);
            $sentencia->execute();
            $sentencia->bind_result($codigo, $nombre);


            while ($sentencia->fetch()) {
                $mensajero = array();

                array_push($mensajero, $codigo);
                array_push($mensajero, $nombre);

                array_push($respuesta, $mensajero);
            }

            $sentencia->close();
        } else {
            
        }
    }

    echo json_encode($respuesta);
} else if ($tipo == "json_paradas") {
    $respuesta = array();
    $idcliente = $_GET["id"];
    $fecha = $_POST["fecha"];
    $tipo = $_POST["tipo"];
    $dia = substr($fecha, 0, 2);
    $mes = substr($fecha, 3, 2);
    $ano = substr($fecha, 6, 4);

    $fecha = $ano . "/" . $mes . "/" . $dia;


    $sentencia2 = $link->prepare("SELECT  CONCAT('dir', dl.id), 'directo', p.nombre, (SELECT e.nombre FROM directolineasestado dle JOIN estados e ON e.idEstado=dle.estado WHERE dle.iddirectolinea=dl.id ORDER BY dle.fecha DESC LIMIT 1), dl.destinatario, dl.codigopostal, dl.poblacion, dl.direccion, dl.latitud, dl.longitud, IFNULL(m.codigo, ''), IFNULL(m.nombre, ''), 
    dl.telefono,  (SELECT DATE_FORMAT(dle.fecha, '%d/%m/%Y %H:%i') FROM directolineasestado dle WHERE dle.iddirectolinea=dl.id ORDER BY dle.fecha DESC LIMIT 1), dl.bultos, d.id
    FROM directolineas dl 
    JOIN directo d ON d.id=dl.iddirecto 
    LEFT JOIN proveedores p ON p.idProveedor=d.idProveedor 
    LEFT JOIN mensajeros m ON d.idMensajero=m.codigo 
    WHERE d.fecha_inicio = ? AND d.idcliente = ? and d.tipo = ?" );

    $sentencia2->bind_param('sss', $fecha, $idcliente, $tipo);
    $sentencia2->execute();
    $sentencia2->bind_result($id, $tipo, $idEmpresa, $estado, $remitente, $cp, $poblacion, $direccion, $latitud, $longitud, $idMensajero, $mensajero, $telefono, $fechaEstado, $bultos, $id_directo);

    while ($sentencia2->fetch()) {
        $datos = array();

        array_push($datos, $id);
        array_push($datos, $tipo);
        array_push($datos, $idEmpresa);
        array_push($datos, $estado);
        array_push($datos, $remitente);
        array_push($datos, $cp);
        array_push($datos, $poblacion);
        array_push($datos, $direccion);
        array_push($datos, $latitud);
        array_push($datos, $longitud);
        array_push($datos, $idMensajero);
        array_push($datos, $mensajero);
        array_push($datos, $telefono);
        array_push($datos, $fechaEstado);
        array_push($datos, $bultos);
        array_push($datos, $id_directo);

        array_push($respuesta, $datos);
    }

    $sentencia2->close();


    echo json_encode($respuesta);
}
?>