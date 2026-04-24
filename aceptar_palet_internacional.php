<?php
include('connect.php');

$fechaActual = date("d/m/Y");


$albaran = '';
$recogida = '';

if (isset($_GET["albaran"]))
{
    $albaran = $_GET["albaran"];
} elseif (isset($_GET["recogida"]))
{
    $recogida = $_GET["recogida"];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <link rel="stylesheet" type="text/css" href="css/styles.css?ver=<?php echo rand(); ?>"/>        

        <script type="text/javascript" src="js/jquery-3.1.1.min.js"></script>

        <!-- datepicker -->
        <link rel="stylesheet" href="css/jquery-ui.css"/>
        <script src="js/jquery-1.12.4.js"></script>
        <script src="js/jquery-ui.js"></script>
        <!-- ---- -->
    </head>



    <style>
        body{
            background-image:url(devoluciones/img/fondo.png);
            color:#FFF;
            margin:0px;
        }
        a:link {
            color: #FFF;
            text-decoration: none;
        }
        a:visited {
            text-decoration: none;
            color: #FFF;
        }
        a:hover {
            text-decoration: none;
            color: #FFF;
        }
        a:active {
            text-decoration: none;
            color: #FFF;
        }
    </style>

    <script type="text/javascript">


        $(function () {
            $("#albaran_fecha").datepicker({
                closeText: 'Cerrar',
                prevText: '&#x3c;Ant',
                nextText: 'Sig&#x3e;',
                currentText: 'Hoy',
                monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                    'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
                dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
                dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
                weekHeader: 'Sm',
                dateFormat: 'dd/mm/yy',
                firstDay: 1,
                minDate: 0,
                isRTL: false,
                showMonthAfterYear: false,
                yearSuffix: ''
            });
        });
        
        
        
        
         $(function () {
            $("#recogida_fecha").datepicker({
                closeText: 'Cerrar',
                prevText: '&#x3c;Ant',
                nextText: 'Sig&#x3e;',
                currentText: 'Hoy',
                monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                    'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                dayNames: ['Domingo', 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'S&aacute;bado'],
                dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mi&eacute;', 'Juv', 'Vie', 'S&aacute;b'],
                dayNamesMin: ['&nbsp;D', 'L', 'M', 'X', 'J', 'V', 'S'],
                weekHeader: 'Sm',
                dateFormat: 'dd/mm/yy',
                firstDay: 1,
                minDate: 0,
                isRTL: false,
                showMonthAfterYear: false,
                yearSuffix: ''
            });
        });
        
        
        


        function aceptar_albaran() {
            var fecha = document.getElementById('albaran_fecha').value;
            var hora = document.getElementById('albaran_hora').value;
            var idOrigen = document.getElementById('albaran_origen').value;
            var cotizacion = document.getElementById('albaran_cotizacion').value;
            var ruta = document.getElementById('albaran_ruta').value;


            var errores = '';

          
            if (cotizacion.trim().length == 0)
            {
                errores += "Debe indicar un precio de cotización\n";
            }


            if (errores == '')
            {
                var parametros = {"fecha": fecha, "hora": hora, "idOrigen": idOrigen, "cotizacion": cotizacion, "ruta": ruta, "albaran": '<?php echo $albaran; ?>'}

                $.ajax({
                    data: parametros,
                    url: 'grabar_aceptar_albaran_internacional.php',
                    type: 'post',
                    success: function (response) {

                        if (response[0] == false)
                        {
                            alert("Error aceptando albarán correctamente");
                        }
                        else
                        {
                            alert("Albarán aceptado correctamente");
                             location.reload();
                        }

                    }, dataType: 'json'
                });
            }
            else
            {
                alert(errores);
            }
        }





        function aceptar_recogida() {
            var fecha = document.getElementById('recogida_fecha').value;
            var horaDesde = document.getElementById('recogida_desde_hora').value;
            var minutoDesde = document.getElementById('recogida_desde_minuto').value;
            var horaHasta = document.getElementById('recogida_hasta_hora').value;
            var minutoHasta = document.getElementById('recogida_hasta_minuto').value;
            var cotizacion = document.getElementById('recogida_cotizacion').value;
            var ruta = document.getElementById('recogida_ruta').value;


            var errores = '';


            if (isNaN(horaDesde) || isNaN(minutoDesde) || isNaN(horaHasta) || isNaN(minutoHasta))
            {
                errores += "Debe indicar un horario de recogida correcto\n";
            }

            if (horaDesde.trim().length == 0 || minutoDesde.trim().length == 0 || horaHasta.trim().length == 0 || minutoHasta.trim().length == 0)
            {
                errores += "Debe indicar un horario de recogida\n";
            }

            if (cotizacion.trim().length == 0)
            {
                errores += "Debe indicar un precio de cotización\n";
            }


            if (errores == '')
            {
                var parametros = {"fecha": fecha, "horaDesde": horaDesde, "minutoDesde": minutoDesde, "horaHasta": horaHasta, "minutoHasta": minutoHasta, "cotizacion": cotizacion, "ruta": ruta, "recogida": '<?php echo $recogida; ?>'}

                $.ajax({
                    data: parametros,
                    url: 'grabar_aceptar_recogida_internacional.php',
                    type: 'post',
                    success: function (response) {

                        if (response[0] == false)
                        {
                            alert("Error aceptando recogida correctamente");
                        }
                        else
                        {
                            alert("Recogida aceptada correctamente");
                            location.reload();
                        }

                    }, dataType: 'json'
                });
            }
            else
            {
                alert(errores);
            }
        }

    </script>


    <body>

        <?php
        if (isset($_GET["albaran"]))
        {
            $albaran = $_GET["albaran"];


            $consulta2 = "SELECT anulado, inactivo FROM albaranes WHERE serviciocompleto='$albaran' AND servicio IN ('3500', '3600')";
            $resultDir2 = mysqli_query($link, $consulta2);
            if ($pos2 = mysqli_fetch_row($resultDir2))
            {
                $anulado = $pos2[0];
                $inactivo = $pos2[1];

                if ($anulado == "1")
                {
                    ?>

                    <div class="ventana" id="ventana_etiquetas" style="width:300px; height: 16px; margin-top: -8px; margin-left:-150px; padding:15px; position:absolute; color:#444; display: block">
                        <div style="float:left; width: 100%; text-align: center;">El albarán ya esta anulado</div>
                    </div>

                    <?php
                } else
                {
                    if ($inactivo == "0")
                    {
                        ?>

                        <div class="ventana" id="ventana_etiquetas" style="width:300px; height: 16px; margin-top: -8px; margin-left:-150px; padding:15px; position:absolute; color:#444; display: block">
                            <div style="float:left; width: 100%; text-align: center;">El albarán ya esta activo</div>
                        </div>

                        <?php
                    } else
                    {
                        ?>

                        <div class="ventana" id="ventana_etiquetas" style="width:430px; height: 287px; margin-top: -145px; margin-left:-215px; padding:15px; position:absolute; color:#444; display: block">

                            <div style="float:left;">Indique la fecha de recogida y la cotización del palet internacional</div>

                            <div style="float: left; width: 100%; margin-top: 20px;">
                                <div style="float:left; margin-top: 6px;">Fecha</div>
                                <input class="input_fecha" type="text" name="albaran_fecha" id="albaran_fecha" style="width:100px; float:left; margin-left:37px; margin-bottom: 1px;" value="<?php echo $fechaActual; ?>" readonly/>                                                                 
                            </div>


                            <div style="float: left; width: 100%; margin-top: 10px;">
                                <div style="float:left; margin-top: 6px;">Horario</div>

                                <select class="select" name="albaran_hora" id="albaran_hora" style="float:left; margin-left: 27px; padding-right: 40px;">


                                    <?php
                                    $consulta2 = "SELECT desde, hasta FROM traficotipohorarios WHERE idTraficoTipo = 'PALET' order by desde";
                                    $resultDir2 = mysqli_query($link, $consulta2);
                                    while ($pos2 = mysqli_fetch_row($resultDir2))
                                    {
                                        ?><option style="background:#1ac1f0; color:#FFF;" value="<?php echo $pos2[0]."-".$pos2[1]; ?>"><?php echo $pos2[0]." - ".$pos2[1]; ?></option><?php
                                    }
                                    ?>


                                </select>
                            </div>


                            <div style="float: left; width: 100%; margin-top: 10px;">
                                <div style="float:left; margin-top: 6px;">Origen</div>
                                <select class="select" name="albaran_origen" id="albaran_origen" style="float:left; width:355px; margin-left: 31px; padding-right: 40px;">


                                    <?php
                                    $consulta2 = "SELECT dho.idDireccionHabitual, dho.remitente, dho.codigoPostal, dho.poblacion, dho.direccion 
                                    FROM albaranes a                                     
                                    JOIN direccioneshabitualesorigen dho ON dho.idCliente=a.idCliente 
                                    WHERE a.serviciocompleto = '$albaran'";
                                    $resultDir2 = mysqli_query($link, $consulta2);
                                    while ($pos2 = mysqli_fetch_row($resultDir2))
                                    {
                                        ?><option style="background:#1ac1f0; color:#FFF;" value="<?php echo $pos2[0]; ?>"><?php echo $pos2[1] . ". " . $pos2[2] . ", " . $pos2[3] . ". " . $pos2[4]; ?></option><?php
                                    }
                                    ?>


                                </select>
                            </div>
                            
                            
                            
                            
                            <div style="float: left; width: 100%; margin-top: 10px;">
                                <div style="float:left; margin-top: 6px;">Ruta</div>
                                <select class="select" name="albaran_ruta" id="albaran_ruta" style="float:left; width:355px; margin-left: 47px; padding-right: 40px;">
                                    <option style="background:#1ac1f0; color:#FFF;" value="4">PalletWays</option>
                                    <option style="background:#1ac1f0; color:#FFF;" value="7">Rapid Aticom</option>                                    
                                </select>
                            </div>
                            


                            <div style="float: left; width: 100%; margin-top: 10px;">
                                <div style="float:left; margin-top: 6px;">Cotización</div>
                                <input class="input" type="text" name="albaran_cotizacion" id="albaran_cotizacion" placeholder="€" style="width:100px; float:left; margin-left:10px;"/>
                            </div>


                            <button class="boton" style="float:right; margin-top: 20px;" onclick="aceptar_albaran();">Aceptar</button>
                        </div>

                        <?php
                    }
                }
            } else
            {
                ?>

                <div class="ventana" id="ventana_etiquetas" style="width:400px; height: 16px; margin-top: -8px; margin-left:-200px; padding:15px; position:absolute; color:#444; display: block">
                    <div style="float:left; width: 100%; text-align: center;">El albarán que desea aceptar no existe en impackta</div>
                </div>

                <?php
            }
        } elseif (isset($_GET["recogida"]))
        {
            $recogida = $_GET["recogida"];


            $consulta2 = "SELECT anulado, inactivo FROM recogidas WHERE idRecogida='$recogida' AND servicio IN ('3500', '3600')";
            $resultDir2 = mysqli_query($link, $consulta2);
            if ($pos2 = mysqli_fetch_row($resultDir2))
            {
                $anulado = $pos2[0];
                $inactivo = $pos2[1];

                if ($anulado == "1")
                {
                    ?>

                    <div class="ventana" id="ventana_etiquetas" style="width:300px; height: 16px; margin-top: -8px; margin-left:-150px; padding:15px; position:absolute; color:#444; display: block">
                        <div style="float:left; width: 100%; text-align: center;">La recogida ya esta anulada</div>
                    </div>

                    <?php
                } else
                {
                    if ($inactivo == "0")
                    {
                        ?>

                        <div class="ventana" id="ventana_etiquetas" style="width:300px; height: 16px; margin-top: -8px; margin-left:-150px; padding:15px; position:absolute; color:#444; display: block">
                            <div style="float:left; width: 100%; text-align: center;">La recogida esta activa</div>
                        </div>

                        <?php
                    } else
                    {
                        ?>

                        <div class="ventana" id="ventana_etiquetas" style="width:430px; height: 247px; margin-top: -125px; margin-left:-215px; padding:15px; position:absolute; color:#444; display: block">

                            <div style="float:left;">Indique la fecha de recogida y la cotización del palet internacional</div>

                            <div style="float: left; width: 100%; margin-top: 20px;">
                                <div style="float:left; margin-top: 6px;">Fecha</div>
                                <input class="input_fecha" type="text" name="recogida_fecha" id="recogida_fecha" style="width:100px; float:left; margin-left:37px; margin-bottom: 1px;" value="<?php echo $fechaActual; ?>" readonly/>                                                                 
                            </div>


                            <div style="float: left; width: 100%; margin-top: 10px;">
                                <div style="float:left; margin-top: 6px;">Horario</div>

                                <div style="float:left; border:1px solid #c8c9cb; margin-left:27px;">
                                    <div style="float:left; margin-top: 6px; margin-left:13px;"><img src="img/reloj.png" width="15" height="15"></div>
                                    <input class="solo_numeros" type="text" name="recogida_desde_hora" id="recogida_desde_hora" maxlength="2" placeholder="HH" onkeyup="if (this.value.length == 2) {
                                                document.getElementById('recogida_desde_minuto').focus();
                                            }" style="width:19px; margin-left: 6px; float:left; border: 0px" autocomplete="nope"/>

                                    <div style="float:left; margin-top: 5px;">:</div>
                                    <input class="solo_numeros" type="text" name="recogida_desde_minuto" id="recogida_desde_minuto" maxlength="2" placeholder="mm" onkeyup="if (this.value.length == 2) {
                                                document.getElementById('recogida_hasta_hora').focus();
                                            }" style="width:23px; float:left; border: 0px" autocomplete="nope"/>
                                </div>

                                <div style="float:left; width:37px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>


                                <div style="float:left; border:1px solid #c8c9cb;">
                                    <div style="float:left; margin-top: 6px; margin-left:13px;"><img src="img/reloj.png" width="15" height="15"></div>
                                    <input class="solo_numeros" type="text" name="recogida_hasta_hora" id="recogida_hasta_hora" maxlength="2" placeholder="HH" onkeyup="if (this.value.length == 2) {
                                                document.getElementById('recogida_hasta_minuto').focus();
                                            }" style="width:19px; float:left; border: 0px" autocomplete="nope"/>
                                    <div style="float:left; margin-left: 6px;  margin-top: 5px;">:</div>
                                    <input class="solo_numeros" type="text" name="recogida_hasta_minuto" id="recogida_hasta_minuto" maxlength="2" placeholder="mm" style="width:23px; float:left; border: 0px" autocomplete="nope"/>
                                </div>
                            </div>
                           
                            
                            
                            <div style="float: left; width: 100%; margin-top: 10px;">
                                <div style="float:left; margin-top: 6px;">Ruta</div>
                                <select class="select" name="recogida_ruta" id="recogida_ruta" style="float:left; width:355px; margin-left: 47px; padding-right: 40px;">
                                    <option style="background:#1ac1f0; color:#FFF;" value="4">PalletWays</option>
                                    <option style="background:#1ac1f0; color:#FFF;" value="7">Rapid Aticom</option>                                    
                                </select>
                            </div>
                            
                            

                            <div style="float: left; width: 100%; margin-top: 10px;">
                                <div style="float:left; margin-top: 6px;">Cotización</div>
                                <input class="input" type="text" name="recogida_cotizacion" id="recogida_cotizacion" placeholder="€" style="width:100px; float:left; margin-left:10px;"/>
                            </div>


                            <button class="boton" style="float:right; margin-top: 20px;" onclick="aceptar_recogida();">Aceptar</button>
                        </div>

                        <?php
                    }
                }
            } else
            {
                ?>

                <div class="ventana" id="ventana_etiquetas" style="width:400px; height: 16px; margin-top: -8px; margin-left:-200px; padding:15px; position:absolute; color:#444; display: block">
                    <div style="float:left; width: 100%; text-align: center;">La recogida que desea aceptar no existe en impackta</div>
                </div>

                <?php
            }
        } else
        {
            header("Location: https://impackta.com");
        }
        ?>
    </body>
</html>