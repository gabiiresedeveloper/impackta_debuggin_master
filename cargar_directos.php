<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
?>




<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

    <head>


        <style>
            .parcelshopInfo p {
                margin-bottom: 5px;
                margin-top: 0px;
            }

            .x-html-name1 {
                font-weight: bold;
            }

            .parcelshopOpeningHours {
                margin-top: 20px;
            }
        </style>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />


        <?php
        $idCliente = $_SESSION["idCliente"];

        $desde = $_POST["desde"];
        $hasta = $_POST["hasta"];

        //IACI-16 limite fecha consultas.
        if(!testDate($desde, $hasta, false, "/")){
            $desde = date("d/m/Y");
            $hasta = date("d/m/Y");
        }

        $dia = substr($desde, 0, 2);
        $mes = substr($desde, 3, 2);
        $ano = substr($desde, 6, 4);
        $desde = $ano . "-" . $mes . "-" . $dia;
        $tipo = $_POST["tipo"];
        $dia = substr($hasta, 0, 2);
        $mes = substr($hasta, 3, 2);
        $ano = substr($hasta, 6, 4);
        $hasta = $ano . "-" . $mes . "-" . $dia;
        ?>

        <table id="tabla_directos" cellspacing="0" cellpadding="0" width="100%" style="float:left;user-select: none;">
            <thead>
                <tr class="header" style="text-align:left;float: left; ">
                    <th id="tabla_directo_mas" style="max-width: 0px; width: 0px;"></th>
                    <th id="tabla_directo_estado" style="max-width: 80px; width: 80px;">Estado</th>
                    <th id="tabla_directo_fecha_estado" style="max-width: 135px; width: 135px;">Fecha Estado</th>
                    <th id="tabla_directo_id_directo" style="max-width: 59px; width: 59px;">Id directo</th>
                    <th id="tabla_directo_servicio" style="max-width: 200px; width: 200px;">Servicio</th>
                    <th id="tabla_directo_remitente" style="max-width: 275px; width: 275px;">Remitente</th>
                    <th id="tabla_directo_duracion" style="max-width: 165px; width: 165px;">Tiempo</th>
                    <th id="tabla_directo_destinos" style="max-width: 100px; width: 100px;">Nº Paradas</th>
                    <th id="tabla_directo_completado" style="max-width: 100px; width: 100px;">Completado</th>
                    <th id="tabla_directo_inicio" style="max-width: 90px; width: 90px;">Fecha Inicio</th>

                    <th id="tabla_directo_menu" style="max-width: 30px; width: 30px;">&nbsp;</th>
                </tr>
            </thead>
            <tbody>

                <?php
                $consulta = "SELECT (
                            SELECT CONCAT(e.nombreParaCliente, ';', DATE_FORMAT(de.fecha,
                            '%d-%m-%Y %H:%i'), ';', e.color)
                            FROM `directoestado` de
                                JOIN estados e ON de.estado = e.idEstado
                            WHERE d.id = de.iddirecto
                            ORDER by de.fecha DESC
                            LIMIT 1
                            ),
                            1,
                            d.`id`,
                            s.`nombre`,
                            d.`remitente`,
                            d.`totalTiempo`,
                            DATE_FORMAT(d.`fecha_inicio`,'%d-%m-%Y')
                        FROM directo d
                            JOIN `directo_servicio` s ON d.`idservicio` = s.`servicio`
                            LEFT JOIN `directo_importes_detalle` did ON did.id_directo = d.id
                        WHERE DATE_FORMAT(d.`fecha_inicio`, '%Y-%m-%d') BETWEEN '$desde' AND '$hasta' AND (anulado = '0' OR (did.precio_anulacion_servicio_iniciado > 0 OR precio_anulacion_reserva >0 OR precio_anulacion_mismo_dia >0)) AND d.idcliente = '$idCliente' AND tipo = '$tipo' GROUP BY d.id";

                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result)) {

                    $dato = split(";", $pos[0]);
                    $estadoMomento = $dato[0];
                    $fechaEstado = $dato[1];
                    $colorMomento = $dato[2];
                    ?>

                    <tr class="trDato" bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599;float: left;" id="<?php echo 'tabla_directos_fila_' . $pos[2]; ?>" idd="<?php echo $pos[2]; ?>" estado="cerrado">
                        <td class="botonDesplegarLineas" id="botonDesplegarMenu<?php echo $pos[2]; ?>" style="white-space:nowrap;cursor: pointer; font-weight: 900; width: 20px; max-width: 20px;" onclick="toggleLineas('<?php echo $pos[2]; ?>')">+</td>
                        <td style="white-space:nowrap;width: 94px; max-width: 94px;"><?php if (!empty($pos[0])) { ?><div style="border: 1px solid <?php echo $colorMomento; ?>; color:<?php echo $colorMomento; ?>; padding:7px; float:left;">
                                    <div style="float:left; white-space:nowrap;"><?php echo $estadoMomento; ?></div>
                                </div><?php } ?></td>
                        <td style="white-space:nowrap;width: 140px; max-width: 140px;"><?php echo $fechaEstado; ?></td>
                        <td style="white-space:nowrap;width: 70px; max-width: 70px;"><?php echo $pos[2]; ?></td>
                        <td style="white-space:nowrap;width: 200px; max-width: 200px;"><?php echo $pos[3]; ?></td>
                        <td style="white-space:nowrap;width: 275px; max-width: 275px;"><?php echo $pos[4]; ?></td>
                        <td id="tdDuracion<?php echo $pos[2]; ?>" style="white-space:nowrap;width: 178px; max-width: 178px;"><?php echo $pos[5]; ?></td>
                        <td style="white-space:nowrap;width: 107px; max-width: 107px;" id="destinos<?php echo $pos[2]; ?>"><img src="img/loading.gif" height="25px" /></td>
                        <td style="white-space:nowrap;width: 108px; max-width: 108px;" id="porcentaje<?php echo $pos[2]; ?>"><img src="img/loading.gif" height="25px" /></td>
                        <td style="white-space:nowrap;width: 128px; max-width: 128px;"><?php echo $pos[6]; ?></td>

                        <td id="boton_mostrar_menu_individual_directo_td" onclick="mostrar_menu_directo(<?php echo $pos[2]; ?>, event.pageY, event.pageX);" style="cursor: pointer" align="right"><img id="boton_mostrar_menu_individual_directo" style="cursor:pointer;" src="img/menu2.png" width="5" height="20" /></td>
                    </tr>
                    <?php
                }
                ?>

            </tbody>
        </table>
        <div id="menu_individual_albaran" style="float:left; position:absolute; z-index:1; width:210px; color:#FFF; display:none;"></div>
        <input type="text" name="portapapeles" id="portapapeles" style="border-width:0px; color:#FFF;" />

        <script>
            function secondsToHms(d) {
                d = Number(d);
                var h = Math.floor(d / 3600);
                var m = Math.floor(d % 3600 / 60);
                var s = Math.floor(d % 3600 % 60);

                var hDisplay = h > 0 ? h + (h == 1 ? " H, " : " Hs, ") : "";
                var mDisplay = m > 0 ? m + (m == 1 ? " Min " : " Mins ") : "";
                var sDisplay = s > 0 ? s + (s == 1 ? " Seg" : " Segs") : "";
                return hDisplay + mDisplay;// + sDisplay;
            }

        </script>