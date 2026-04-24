<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

        <script type="text/javascript" charset="utf-8">
            $(document).ready(function () {
                $('#tabla_historial_salidas').DataTable({
                    paging: false,
                    scrollX: true,
                    scrollCollapse: true,
                    fixedColumns: {
                        leftColumns: 0,
                        rightColumns: 1
                    },
                    "order": [[3, "desc"]], //ordena la busqueda por la fecha
                    columnDefs: [
                        {type: 'dd-mm-yyyy', targets: 3},
                        {type: 'dd-mm-yyyy', targets: 2},
                        {targets: 12, "orderable": false}
                    ]
                });


                $(document).click(function (e) {
                    if (document.getElementById('menu_individual_pedido').style.display == "none")
                    {
                    }
                    else
                    {
                        if (e.target.id != 'boton_mostrar_menu_individual_pedido' && e.target.id != 'menu_individual_pedido' && e.target.id != 'menu_individual_pedido_opciones' && e.target.id != 'menu_individual_pedido_ver' && e.target.id != 'menu_individual_pedido_eliminar' && e.target.id != 'menu_individual_pedido_repetir')
                        {
                            $('#menu_individual_pedido').fadeOut();
                            pedidoOld = 0;
                        }
                    }
                });
            });



            /**************************************************************
             *							MENU RECOGIDA
             ***************************************************************/

            var pedidoOld = 0

            function mostrar_menu_pedido(pedido, albaran, top, left) {
                if (pedido != pedidoOld)
                {
                    var html = '';
                    html = html + '<div style="float:left; margin-left: 160px;"><img src="img/triangulo2.png" width="14" height="7" /></div>';
                    html = html + '<div id="menu_individual_pedido_opciones" style="float:left; width:100%; background:#FFF">';
                    //AC-25/AC-33
                    html = html + '<div onclick="abrir_detalle_pedido(\'' + pedido + '\')" id="menu_individual_pedido_ver" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-top: 9px; width:30px; margin-left:5px; text-align:center"><img src="img/manifiesto.png" width="15" height="19" /></div><div style="float:left; margin-top: 11px; margin-left:10px;">Ver</div></div>';

                    //AC-25/AC-101
                    html = html + '<div onclick="abrir_editar_pedido(\'' + pedido + '\', \'administrador\')" id="menu_individual_pedido_ver" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-top: 9px; width:30px; margin-left:5px; text-align:center"><img src="img/editar.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px; margin-left:10px;">Editar</div></div>';

                    if (albaran != "")
                    {
                        html = html + '<div onclick="abrir_ventana_seguimiento(\'' + albaran + '\')" id="menu_individual_albaran_seguimiento"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 11px; width:30px; text-align:center"><img src="img/ubicacion.png" width="12" height="17" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Seguimiento</div></div>';

                        html = html + '<div onclick="ver_pod(\'' + albaran + '\')" id="menu_individual_albaran_pod"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/pod.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver POD</div></div>';
                    }

                    html = html + '<div onclick="abrir_repetir_pedido(\'' + pedido + '\')" id="menu_individual_pedido_repetir" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-top: 9px; width:30px; margin-left:5px; text-align:center"><img src="img/nuevo_3.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:10px;">Repetir pedido</div></div>';

                    html = html + '<div onclick="borrar_pedido(\'' + pedido + '\')" id="menu_individual_pedido_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-top: 9px; width:30px; margin-left:5px; text-align:center"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:10px;">Eliminar</div></div>';
                    html = html + '</div>';


                    top = top + 15;
                    left = left - 165;


                    document.getElementById('menu_individual_pedido').innerHTML = html;
                    document.getElementById('menu_individual_pedido').style.top = top + "px";
                    document.getElementById('menu_individual_pedido').style.left = left + "px";

                    $('#menu_individual_pedido').fadeOut(0);
                    $('#menu_individual_pedido').fadeIn();

                    pedidoOld = pedido;
                }
                else
                {
                    $('#menu_individual_pedido').fadeOut();
                    pedidoOld = 0;
                }
            }



            /**************************************************************
             *							BORRAR RECOGIDA
             ***************************************************************/

            function borrar_pedido(pedido) {
                $('#menu_individual_pedido').fadeOut(0);

                if (confirm("¿Seguro que desea eliminar la pedido " + pedido + "?"))
                {
                    var parametros = {"salida": pedido};

                    $.ajax({
                        data: parametros,
                        url: 'borrar_pedido_logistica.php',
                        type: 'post',
                        success: function (response) {
                            if (response[0] == false)
                            {
                                Swal.fire({
  text: "No puede eliminar una pedido que no este pendiente"});
                            }

                            cargar_salidas();

                        }, dataType: "json"
                    });
                }
            }

            /**************************************************************
             *						MOSTRAR DETALLE PEDIDO
             ***************************************************************/

            function abrir_detalle_pedido(salida) {
                $('#sombra').fadeIn(100);

                var parametros = {"salida": salida};

                $.ajax({
                    data: parametros,
                    url: 'cargar_detalle_pedido_usuario.php',
                    type: 'post',
                    success: function (response) {

                        $("#mostar_detalle_pedido").html(response);

                        $('#ventana_detalle_pedido').delay(100);
                        $('#ventana_detalle_pedido').fadeIn(300);
                    }
                });
            }





            /**************************************************************
             *							SEGUIMIENTO
             ***************************************************************/


            function abrir_ventana_seguimiento(albaran) {

                $('#sombra').fadeIn(100);

                var parametros = {"albaran": albaran};

                $.ajax({
                    data: parametros,
                    url: 'cargar_seguimiento.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_seguimiento").html(response);

                        $.ajax({
                            data: parametros,
                            url: 'comprobar_albaran.php',
                            type: 'post',
                            success: function (response) {
                                document.getElementById('enviar_seguimiento_remitente').value = response[6];
                                document.getElementById('enviar_seguimiento_destinatario').value = response[8];
                                document.getElementById('enviar_seguimiento_email_destinatario').value = response[9];

                                document.getElementById('enviar_seguimiento_albaran').value = albaran;

                                $("#mostrar_seguimiento_agencia").html(response);
                                $('#ventana_seguimiento').delay(100);
                                $('#ventana_seguimiento').fadeIn(300);

                                document.getElementById('portapapeles').value = "http://seguimiento.impackta.com/index.php?albaran=" + albaran;


                            }, dataType: "json"
                        });
                    }
                });
            }




            function copiar_url_seguimiento() {
                document.getElementById('portapapeles').select();
                document.execCommand("copy");
            }






            /**************************************************************
             *							POD
             ***************************************************************/

            function ver_pod(albaran) {
                var parametros = {"albaran": albaran};

                $.ajax({
                    data: parametros,
                    url: 'ver_pod.php',
                    type: 'post',
                    success: function (response) {
                        $("#result").html(response);
                    }
                });
            }








            function abrir_repetir_pedido(pedido) {
                $('#sombra').fadeIn(100);


                var parametros = {"idLogisticaSalida": pedido};

                $.ajax({
                    data: parametros,
                    url: 'cargar_repetir_pedido.php',
                    type: 'post',
                    success: function (response) {


                        $("#mostrar_repetir_pedido").html(response);


                        $('#ventana_repetir_pedido').delay(100);
                        $('#ventana_repetir_pedido').fadeIn(300);


                    }
                });
            }
        </script>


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

        $desde = $ano . "/" . $mes . "/" . $dia;

        $dia = substr($hasta, 0, 2);
        $mes = substr($hasta, 3, 2);
        $ano = substr($hasta, 6, 4);

        $hasta = $ano . "/" . $mes . "/" . $dia;

        $tieneMaterial = false;
        ?>


        <style>
            .redonda {
                border:1px solid #00C0F3;
                -moz-border-radius:25px;
                -webkit-border-radius:25px;
                border-radius:25px;
                width:20px;
                height:20px;
                float:left;
            }


            .linea {
                margin-top: 10px;
                border-bottom: 1px solid #00C0F3;
                width: 113px;
                float: left;
                height: 0px;
            }

        </style>

        <!-- DETALLE PEDIDO -->
        <div class="ventana" id="ventana_detalle_pedido" style="width:500px; height:600px; margin-left:-250px; margin-top:-300px; padding:15px;">    
            <div id="mostar_detalle_pedido" style="float:left; width:100%; height:458px;"></div>
        </div>





        <!-- SEGUIMIENTO -->

        <div class="ventana" id="ventana_seguimiento" style="width:770px; height:796px; margin-left:-380px; margin-top:-420px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Seguimiento</div><div class="ventana_close" onclick="$('#ventana_seguimiento').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
            <div id="mostrar_seguimiento" style="float:left; width:100%; height:520px; overflow:auto"></div>

            <div class="subrayado_titulo" style="background:#C8C9CB;"></div>

            <div style="float:left; margin-bottom:20px;">Envía el tracking del envío al destinatario que indique o copia la url al portapapeles</div>

            <div style="float: left; width: 100%;">
                <div style="float:left; width:392px; font-family:'negrita', 'negritaIE'">Remitente</div>
                <div style="float:left; width:160px; font-family:'negrita', 'negritaIE'">Destinatario</div>
            </div>


            <input type="hidden" name="enviar_seguimiento_albaran" id="enviar_seguimiento_albaran"/>


            <div style="float: left; width: 100%;">
                <input class="input" type="text" name="enviar_seguimiento_remitente" id="enviar_seguimiento_remitente" placeholder="Remitente" style="width:350px; float:left; margin-top:10px;"/>
                <input class="input" type="text" name="enviar_seguimiento_destinatario" id="enviar_seguimiento_destinatario" placeholder="Destinatario" style="width:350px; float:left; margin-top:10px; margin-left:20px;"/>
            </div>


            <input class="input" type="text" name="enviar_seguimiento_email_destinatario" id="enviar_seguimiento_email_destinatario" placeholder="Email destinatario" style="width:350px; float:left; margin-top:20px; margin-left:392px;"/>

            <div id="enviar_seguimiento_mensaje_grabado" style="float:left; width:594px; background:#b4d143; margin-top:20px; color:#FFF; display:none">
                <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Email enviado correctamente</div>
            </div>

            <div style="float: left; width: 100%;">
                <button id="enviar_seguimiento_boton_enviar" class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onclick="enviar_seguimiento(document.getElementById('enviar_seguimiento_albaran').value, document.getElementById('enviar_seguimiento_remitente').value, document.getElementById('enviar_seguimiento_destinatario').value, document.getElementById('enviar_seguimiento_email_destinatario').value);">Enviar</button>
                <button id="enviar_seguimiento_boton_copiar_url" class="boton" style="float:right; margin-top: 30px; margin-right:20px; width: 200px;" onclick="copiar_url_seguimiento(document.getElementById('enviar_seguimiento_albaran').value)">Copiar url seguimiento</button>
            </div>
        </div>





        <table id="tabla_historial_salidas" cellspacing="0" cellpadding="0" width="100%">
            <thead>
                <tr class="header" style="text-align:left">
                    <th id="tabla_historial_salidas_estado">Estado</th>            
                    <th id="tabla_historial_salidas_salida">Salida</th>
                    <th id="tabla_historial_salidas_solicitud">Fecha solicitud</th>
                    <th id="tabla_historial_salidas_fecha">Fecha salida</th>
                    <th id="tabla_historial_salidas_albaran_cliente">Albarán Cliente</th>
                    <th id="tabla_historial_salidas_referencia">Referencia</th>
                    <th id="tabla_historial_salidas_usuario">Usuario</th>
                    <th id="tabla_historial_salidas_albaran">Albarán</th>
                    <th id="tabla_historial_salidas_servicio">Servicio</th>
                    <th id="tabla_historial_salidas_destinatario">Destinatario</th>
                    <th id="tabla_historial_salidas_poblacion">Población</th>
                    <th id="tabla_historial_salidas_bultos">Bultos</th>
                    <th id="tabla_historial_salidas_menu"></th>
                </tr>
            </thead>
            <tbody>

                <?php
                $consulta = "SELECT ls.estado, ls.referencia, ls.idLogisticaSalida, DATE_FORMAT(ls.fecha, '%d-%m-%Y'), 
(SELECT nombre FROM servicios WHERE idServicio=ls.servicio) as servi, 
ls.destinatario, ls.poblacion, cu.nombre, ls.albaranCliente, ls.albaran, ls.subAlbaran, a.ultimoEstado, e.nombreParaCliente, e.color, s.nombre, a.destinatario, a.poblacionDestino, a.bultos,  DATE_FORMAT(ls.fechaRegistro, '%d-%m-%Y %H:%i:%s')
FROM logisticasalidas ls 
LEFT JOIN clientesusuarios cu ON cu.idUsuario=ls.idUsuario 
LEFT JOIN albaranes a ON a.albaran=ls.albaran AND a.subAlbaran=ls.subAlbaran 
LEFT JOIN estados e ON e.idEstado=a.ultimoEstado 
LEFT JOIN servicios s ON s.idServicio=a.servicio 
WHERE ls.idCliente='$idCliente' AND (ls.fecha between '$desde 00:00:00' AND '$hasta 23:59:59' OR ls.fechaRegistro between '$desde 00:00:00' AND '$hasta 23:59:59') AND ls.interna='0'";
                $result = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_array($result))
                {
                    $tieneMaterial = true;

                    $destinatario = $pos[5];
                    $poblacion = $pos[6];
                    $bultos = "";
                    $servicio = $pos[4];

                    $estado = $pos[0];
                    $color = "#ffc900";

                    $albaran = $pos[9] . $pos[10];

                    if ($estado == "PREPARADA")
                        $color = "#9EDEF7";
                    elseif ($estado == "REALIZADA")
                        $color = "#b4d143";
                    elseif ($estado == "Denegado")
                        $color = "#EA7777";


                    $bultos = $pos[17];


                    if ($pos[11] != '100' && !empty($pos[12]))
                    {
                        $estado = $pos[12];
                        $color = $pos[13];

                        $destinatario = $pos[15];
                        $poblacion = $pos[16];

                        $servicio = $pos[14];
                    }


                    $estado = ucwords(strtolower($estado));
                    ?>
                    <tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599;" id="<?php echo 'tabla_historial_salidas_fila_' . $pos[0]; ?>">
                        <td style="white-space:nowrap;"><div style="border: 1px solid <?php echo $color; ?>; color:<?php echo $color; ?>; padding:7px; float:left;"><div style="float:left; white-space:nowrap;"><?php echo $estado; ?></div></div></td>    
                        <td style="white-space:nowrap;"><?php echo $pos[2]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[18]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[3]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[8]; ?></td> 
                        <td style="white-space:nowrap;"><?php echo $pos[1]; ?></td>                       
                        <td style="white-space:nowrap;"><?php echo $pos[7]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $albaran; ?></td>
                        <td style="white-space:nowrap;"><?php echo $servicio; ?></td>
                        <td style="white-space:nowrap;"><?php echo $destinatario; ?></td>
                        <td style="white-space:nowrap;"><?php echo $poblacion; ?></td>
                        <td style="white-space:nowrap;"><?php echo $bultos; ?></td>
                        <td><img id="boton_mostrar_menu_individual_pedido" style="cursor:pointer;" onclick="mostrar_menu_pedido('<?php echo $pos[2];?>', '<?php echo $albaran;?>', event.pageY, event.pageX);" src="img/menu2.png" width="5" height="20"></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>


        <div id="menu_individual_pedido" style="float:left; position:absolute; z-index:1; width:180px; color:#FFF; display:none;"></div>
        <input type="text" name="portapapeles" id="portapapeles" style="border-width:0px; color:#FFF;"/>


        <?php
        if ($tieneMaterial == false)
        {
            $consulta5 = "SELECT identificadorBulto FROM logisticamateriales WHERE idCliente='$idCliente' LIMIT 1";
            $result5 = mysqli_query($link, $consulta5);
            if ($pos5 = mysqli_fetch_array($result5))
            {
                
            } else
            {
                ?>
                <script>
                    document.getElementById('div_pedidos').style.display = "none";
                    document.getElementById('contratar_logistica').style.display = "block";
                </script>

                <?php
            }
        }
        ?>
