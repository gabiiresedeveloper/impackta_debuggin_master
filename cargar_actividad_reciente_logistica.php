<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <script type="text/javascript" src="js/excel/datatables.js"></script>


        <style>

            #fotoPerfilMini {
                width: 30px;
                height: 30px;
                float:left;
                background-repeat: no-repeat;
                background-position: 50%;
                border-radius: 50%;
            }



            #tabla_actividad_reciente_filter{
                margin-top:20px;
                margin-bottom:10px;
                width:500px;
            }

            #tabla_actividad_reciente_length{
                display:none;
            }

            #tabla_actividad_reciente_info{
                display:none;
            }
        </style>

        <script type="text/javascript" charset="utf-8">

            $(document).ready(function () {
                $('#tabla_actividad_reciente').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            title: 'actividad reciente',
                            text: '<div onmousemove="mostrar_title(\'Exportar Excel\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/exportar.png" style="height:15px;"></div>'
                        }
                    ],
                    paging: true,
                    scrollX: true,
                    "order": [[3, "desc"]], //ordena la busqueda por la fecha
                    columnDefs: [
                        {type: 'dd-mm-yyyy', targets: 3}
                    ],
                    language: {
                        "zeroRecords": "<div style='float:left; width:100%; margin-top:50px;'><img src='img/alerta3.png' width='79' height='79'></div><div style='float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center; font-family:negrita; font-size: 18px'>No hay datos que mostrar</div>"
                    }
                });

                

            });
            $("button.buttons-html5").css({
                'background': 'transparent',
                'border': 'none',
                'float': 'right',
                'cursor': 'pointer'
            });
            $("#tabla_actividad_reciente_filter")
                    .find("input")
                    .addClass("input")
                    .css({"width": "250px"})
        </script>


        <?php
        $idCliente = $_SESSION["idCliente"];
        $periodo = $_POST["periodo"];
        

        switch ($periodo) {
            case "encurso":
                $consulta = "SELECT ra.id , ra.usuario, ra.tipo, ra.servicio, ra.fecha, ra.serviciocompleto, ra.referencia, ra.base_imponible, ra.grupo 
                FROM resumen_albaranes ra
                JOIN logisticasalidas ls ON ra.serviciocompleto = CONCAT(ls.albaran, ls.subAlbaran)
                WHERE ra.fecha between DATE_FORMAT(NOW(), '%Y-%m-01') AND NOW() AND ra.idcliente = '$idCliente'";

                break;
            case "mesanterior":
                $fecha = date('Y-m-j');
                $nuevafecha = strtotime('-1 month', strtotime($fecha));
                $fechaDesde = date('Y-m-01', $nuevafecha);
                $fechaHasta = date('Y-m-31', $nuevafecha);

                $consulta = "SELECT ra.id , ra.usuario, ra.tipo, ra.servicio, ra.fecha, ra.serviciocompleto, ra.referencia, ra.base_imponible, ra.grupo 
                FROM resumen_albaranes ra
                JOIN logisticasalidas ls ON ra.serviciocompleto = CONCAT(ls.albaran, ls.subAlbaran)
                WHERE ra.fecha between '$fechaDesde' AND '$fechaHasta' and ra.idcliente = '$idCliente'";

                break;
            case "mesanterior3":
                $d = strtotime("-1 Months");
                $currentMes = date("Y-m", $d);

                $d = strtotime("-4 Months");
                $currentMes3 = date("Y-m", $d);

                $consulta = "SELECT ra.id , ra.usuario, ra.tipo, ra.servicio, ra.fecha, ra.serviciocompleto, ra.referencia, ra.base_imponible, ra.grupo 
                FROM resumen_albaranes ra
                JOIN logisticasalidas ls ON ra.serviciocompleto = CONCAT(ls.albaran, ls.subAlbaran)
                WHERE ra.fecha between '$currentMes3-01' AND '$currentMes-31' AND ra.idcliente = '$idCliente'";
               

                break;
            case "anoactual":
                $currentMes = date("Y");
                $consulta = "SELECT ra.id , ra.usuario, ra.tipo, ra.servicio, ra.fecha, ra.serviciocompleto, ra.referencia, ra.base_imponible, ra.grupo 
                FROM resumen_albaranes ra
                JOIN logisticasalidas ls ON ra.serviciocompleto = CONCAT(ls.albaran, ls.subAlbaran)
                WHERE ra.fecha between '$currentMes-01-01' AND NOW() AND ra.idcliente = '$idCliente'";
                                
                break;
            case "anoanterior":
                $currentMes = date("Y");

                $d = strtotime("-1 Years");
                $currentMes3 = date("Y", $d);
                $consulta = "SELECT ra.id , ra.usuario, ra.tipo, ra.servicio, ra.fecha, ra.serviciocompleto, ra.referencia, ra.base_imponible, ra.grupo 
                FROM resumen_albaranes ra
                JOIN logisticasalidas ls ON ra.serviciocompleto = CONCAT(ls.albaran, ls.subAlbaran)
                WHERE ra.fecha between '$currentMes3-01-01' AND '$currentMes-12-31' AND ra.idcliente = '$idCliente'";

                break;
        }
        ?>



        <table id="tabla_actividad_reciente" cellspacing="0" cellpadding="0" width="100%">
            <thead>
                <tr class="header" style="text-align:left">
                    <th id="tabla_actividad_reciente_usuario">Usuario</th>
                    <th id="tabla_actividad_reciente_tipo">Tipo</th>
                    <th id="tabla_actividad_reciente_servicio">Servicio</th>
                    <th id="tabla_actividad_reciente_fecha">Fecha</th>
                    <th id="tabla_actividad_reciente_albaran">Albarán</th>
                    <th id="tabla_actividad_reciente_referencia">Referencia</th>
                    <th id="tabla_actividad_reciente_coste">Coste</th>
                    <th id="tabla_actividad_reciente_grupo">Grupo</th>
                </tr>
            </thead>
            <tbody>

                <?php


                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result)) {
                    $dia = substr($pos[4], 8, 2);
                    $mes = substr($pos[4], 5, 2);
                    $ano = substr($pos[4], 0, 4);

                    $fecha = $dia . "-" . $mes . "-" . $ano;
                    ?>
                    <tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599; height: 38px;" id="<?php echo 'tabla_actividad_reciente_fila_' . $pos[0]; ?>">
                        <td><?php echo $pos[1]; ?></td>
                        <td>Pedido</td>
                        <td><?php echo $pos[3]; ?></td>        
                        <td><?php echo $fecha; ?></td>
                        <td><?php echo $pos[5]; ?></td>
                        <td><?php echo $pos[6]; ?></td>
                        <td><?php echo $pos[7]; ?></td>
                        <td><?php echo $pos[8]; ?></td>
                    </tr>
                    <?php
                }
                ?>



            </tbody>
        </table>
