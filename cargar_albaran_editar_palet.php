<?php
include('connect.php');
if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
?>
<style>
    .consolidar{
        float:left;
        font-size:12px;
        color:#636365;
    }
    .consolidar:hover{
        color:#1ac1f0;
        cursor:pointer;
    }
</style>
<script>
    
    var permiso_apli = "<?php echo $_SESSION["etiqueta_apli"];?>";
    
    var referenciaUnica = "<?php echo $_SESSION["referenciaUnica"]; ?>";
    $(function () {
        $("#editar_albaran_fecha").datepicker({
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
    function div_over_editar(id) {
        document.getElementById(id + '_editar').style.display = 'block';
    }

    function div_out_editar(id) {
        document.getElementById(id + '_editar').style.display = 'none';
    }

    function div_click_editar(id) {
        document.getElementById(id + '_editar').style.display = 'none';
        document.getElementById(id + '_texto').style.display = 'none';
        document.getElementById(id).style.display = 'block';
        document.getElementById(id).focus();
    }
    function input_out_editar(id) {
        var value = document.getElementById(id).value.trim();
        if (id == "editar_albaran_remitente")
            value = "Remitente: " + value;
        else if (id == "editar_albaran_direccion_origen") {
            if (value == "")
                value = "Dirección: ";
        } else if (id == "editar_albaran_origen") {
            value = document.getElementById('editar_albaran_cp_origen').value + ", " + document.getElementById('editar_albaran_poblacion_origen').value;
            if (value == ", ")
                value = "Origen: ";
        } else if (id == "editar_albaran_destino") {
            value = document.getElementById('editar_albaran_cp_destino').value + ", " + document.getElementById('editar_albaran_poblacion_destino').value;
            if (value == ", ")
                value = "Destino: ";
        } else if (id == "editar_albaran_telefono_origen")
            value = "Teléfono: " + value;
        else if (id == "editar_albaran_email_origen")
            value = "Email: " + value;
        else if (id == "editar_albaran_destinatario") {
            value = "Destinatario: " + value;
        } else if (id == "editar_albaran_direccion_destino") {
            if (value == "")
                value = "Dirección: ";
        } else if (id == "editar_albaran_telefono_destino")
            value = "Teléfono: " + value;
        else if (id == "editar_albaran_movil_destino")
            value = "Móvil: " + value;
        else if (id == "editar_albaran_email_destino")
            value = "Email: " + value;
        else if (id == "editar_albaran_observaciones")
            value = "Observaciones: " + value;
        else if (id == "editar_albaran_bultos")
            value = value + " Bultos";
        else if (id == "editar_albaran_peso")
            value = value + " kg";
        else if (id == "editar_albaran_fecha")
            value = "Fecha: " + value;
        else if (id == "editar_albaran_dpt")
            value = "Departamento: " + document.getElementById('editar_albaran_departamento').value + " - " + value;
        else if (id == "editar_albaran_referencia")
            value = "Referencia: " + value;
        else if (id == "editar_albaran_reembolso")
            value = "Reembolso: " + value + "€";
        else if (id == "editar_albaran_anticipo")
            value = "Anticipo: " + value + "€";
        else if (id == "editar_albaran_valor")
            value = "Valor: " + value + "€";
        else if (id == "editar_albaran_servicio") {
            var combo = document.getElementById(id);
            value = combo.options[combo.selectedIndex].text;
        }

        //codigo francisco
        else if (id == "editar_albaran_descripcion_envio")
            value = "Descripción: " + value;
        else if (id == "editar_albaran_pais_destino")
            value = "Pais: " + value;
        //codigo francisco

        document.getElementById(id + '_texto').innerHTML = value;
        document.getElementById(id + '_texto').style.display = 'block';
        document.getElementById(id).style.display = 'none';
    }


    function comprobar_datos_editar_albaran(remitente, destinatario, cpDestino, poblacion, direccion) {
        var error = "";
        if ($("#editar_albaran_valor").val() > 0 && $("#editar_albaran_descripcion_envio").val().trim().length == 0) {
            error = error + "Con un valor designado, debe escribir una descripción.\n";
        }
        if (remitente.trim().length == 0 || destinatario.trim().length == 0 || cpDestino.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0) {
            error = error + "Debe rellenar un remitente, destinatario, código postal, población y dirección de destino.\n";
        } else {
            console.log("aqui");
            if (document.getElementById('editar_albaran_provincia').value.trim().length == 0 || document.getElementById('editar_albaran_agencia').value.trim().length == 0 || document.getElementById('editar_albaran_zona').value.trim().length == 0) {
                error = error + "El envío no ha podido ser enrutado correctamente, por favor, vuelva a introducir el código postal e indique la población correctamente.\n";
            } else {
                var i = 0;
                var idPoblacion = 0;
                while (i < poblaciones.length && idPoblacion == 0) {
                    if (poblaciones[i][1].toUpperCase() == poblacion.toUpperCase() && poblaciones[i][2].toUpperCase() == cpDestino.toUpperCase()) {
                        idPoblacion = poblaciones[i][0];
                    }
                    i = i + 1;
                }
                if (idPoblacion != 0) {
                    i = 0;
                    var idCanalizacion = 0;
                    while (i < canalizaciones.length && idCanalizacion == 0) {
                        if (canalizaciones[i][0].toUpperCase() == idPoblacion.toUpperCase() && canalizaciones[i][2].toUpperCase() == document.getElementById('editar_albaran_agencia').value.toUpperCase()) {
                            idCanalizacion = canalizaciones[i][0];
                        }
                        i = i + 1;
                    }
                    if (idCanalizacion == 0) {
                        error = error + "El envío no ha podido ser enrutado correctamente, por favor, vuelva a introducir el código postal e indique la población correctamente.\n";
                    }
                }
            }
        }


        if (error == "") {
            var errorReferencia = false
            var referencia = document.getElementById('editar_albaran_referencia').value;
            //reenrutamos:
            canalizacion(document.getElementById('editar_albaran_cp_destino').value, document.getElementById('editar_albaran_poblacion_destino').value, "canalizacion_final");
            $('#editar_albaran_ruta').val(nuevoEnvioIdRuta);
            //SI TIENE REFERENCIA UNICA COMPRUEBO QUE NO EXISTA 
            if (referenciaUnica == "S") {
                var parametros = {"referencia": referencia};
                $.ajax({
                    data: parametros,
                    url: 'comprobar_referencia_unica.php',
                    type: 'post',
                    success: function (response) {
                        errorReferencia = response[0];
                        var albResponse = response[1];
                        var subalbResponse = response[2];
                        var alb = document.getElementById('editar_albaran_albaran').value;
                        var subalb = document.getElementById('editar_albaran_subAlbaran').value;
                        if (errorReferencia == false || (errorReferencia == true && alb == albResponse && subalb == subalbResponse)) {
                            grabar_editar_albaran(document.getElementById('editar_albaran_remitente').value, document.getElementById('editar_albaran_cp_origen').value, document.getElementById('editar_albaran_poblacion_origen').value, document.getElementById('editar_albaran_direccion_origen').value, document.getElementById('editar_albaran_telefono_origen').value, document.getElementById('editar_albaran_email_origen').value, document.getElementById('editar_albaran_destinatario').value, document.getElementById('editar_albaran_cp_destino').value, document.getElementById('editar_albaran_poblacion_destino').value, document.getElementById('editar_albaran_direccion_destino').value, document.getElementById('editar_albaran_telefono_destino').value, document.getElementById('editar_albaran_movil_destino').value, document.getElementById('editar_albaran_email_destino').value, document.getElementById('editar_albaran_observaciones').value, document.getElementById('editar_albaran_servicio').value, document.getElementById('editar_albaran_fecha').value, document.getElementById('editar_albaran_departamento').value, document.getElementById('editar_albaran_referencia').value, document.getElementById('editar_albaran_valor').value, document.getElementById('editar_albaran_trampilla').checked, document.getElementById('editar_albaran_cita_previa').checked, document.getElementById('editar_albaran_despaletizar').checked, document.getElementById('editar_albaran_ruta').value, document.getElementById('editar_albaran_provincia').value, document.getElementById('editar_albaran_agencia').value, document.getElementById('editar_albaran_zona').value, document.getElementById('editar_albaran_kms').value, document.getElementById('editar_albaran_bultos').value, document.getElementById('editar_albaran_peso').value, document.getElementById('editar_albaran_albaran').value, document.getElementById('editar_albaran_subAlbaran').value, document.getElementById('editar_albaran_origen_trafico').value, $('#editar_albaran_descripcion_envio').val(), paisEditarEnvio);
                        } else {
                            Swal.fire({
  text: "La referencia indicada ya se utilizó en un envío anterior"});
                        }
                    }, dataType: "json"
                });
            } else {
                grabar_editar_albaran(document.getElementById('editar_albaran_remitente').value, document.getElementById('editar_albaran_cp_origen').value, document.getElementById('editar_albaran_poblacion_origen').value, document.getElementById('editar_albaran_direccion_origen').value, document.getElementById('editar_albaran_telefono_origen').value, document.getElementById('editar_albaran_email_origen').value, document.getElementById('editar_albaran_destinatario').value, document.getElementById('editar_albaran_cp_destino').value, document.getElementById('editar_albaran_poblacion_destino').value, document.getElementById('editar_albaran_direccion_destino').value, document.getElementById('editar_albaran_telefono_destino').value, document.getElementById('editar_albaran_movil_destino').value, document.getElementById('editar_albaran_email_destino').value, document.getElementById('editar_albaran_observaciones').value, document.getElementById('editar_albaran_servicio').value, document.getElementById('editar_albaran_fecha').value, document.getElementById('editar_albaran_departamento').value, document.getElementById('editar_albaran_referencia').value, document.getElementById('editar_albaran_valor').value, document.getElementById('editar_albaran_trampilla').checked, document.getElementById('editar_albaran_cita_previa').checked, document.getElementById('editar_albaran_despaletizar').checked, document.getElementById('editar_albaran_ruta').value, document.getElementById('editar_albaran_provincia').value, document.getElementById('editar_albaran_agencia').value, document.getElementById('editar_albaran_zona').value, document.getElementById('editar_albaran_kms').value, document.getElementById('editar_albaran_bultos').value, document.getElementById('editar_albaran_peso').value, document.getElementById('editar_albaran_albaran').value, document.getElementById('editar_albaran_subAlbaran').value, document.getElementById('editar_albaran_origen_trafico').value, $('#editar_albaran_descripcion_envio').val(), paisEditarEnvio);
            }
        } else {
            Swal.fire({
  text: error});
        }
    }

    function grabar_editar_albaran(remitente, cpOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, destinatario, cpDestino, poblacionDestino, direccionDestino, telefonoDestino, movilDestino, emailDestino, observaciones, servicio, fecha, departamento, referencia, valor, albaranCliente, gestionOrigen, gestionDestino, ruta, provincia, agencia, zona, kms, bultos, peso, albaran, subAlbaran, idOrigen, descEnvio, pais) {
        $('#cargando').fadeIn(100);
        //COMPRUEBO SI TIENE UNA LLAMADA DE TRAFICO
        var parametros = {"servicio": servicio, "fecha": fecha, "idOrigen": $("#editar_albaran_origen_trafico").val(), "pais": $("#hidden_editar_albaran_pais_destino").val()};
        $.ajax({
            data: parametros,
            url: 'comprobar_llamada.php',
            type: 'post',
            success: function (response) {
                if (response[0] == false) {
                    var html = "";
                    var horarios = response[1];
                    html = '<select class="select" name="nueva_llamada_horario"  id="nueva_llamada_horario" style="float:left; width:399px;">';
                    for (i = 0; i < horarios.length; i++) {
                        html = html + '<option style="background:#1ac1f0; color:#FFF;" value="' + horarios[i][0] + ' ' + horarios[i][1] + '">' + horarios[i][0] + ' - ' + horarios[i][1] + '</option>';
                    }
                    html = html + '</select>';
                    document.getElementById('nueva_llamada_horarios').innerHTML = html;
                    document.getElementById('nueva_llamada_origen').value = 'editar_envio';
                    $('#cargando').fadeOut(100);
                    $('#ventana_editar_albaran').fadeOut(300);
                    $('#ventana_nueva_llamada').delay(300);
                    $('#ventana_nueva_llamada').fadeIn(300);
                } else {
                    var parametros = {"remitente": remitente, "cpOrigen": cpOrigen, "poblacionOrigen": poblacionOrigen, "direccionOrigen": direccionOrigen, "telefonoOrigen": telefonoOrigen, "emailOrigen": emailOrigen, "destinatario": destinatario, "cpDestino": cpDestino, "poblacionDestino": poblacionDestino, "direccionDestino": direccionDestino, "telefonoDestino": telefonoDestino, "movilDestino": movilDestino, "emailDestino": emailDestino, "observaciones": observaciones, "servicio": servicio, "fecha": fecha, "departamento": departamento, "referencia": referencia, "valor": valor, "idRuta": ruta, "idProvincia": provincia, "idAgencia": agencia, "idZona": zona, "kms": kms, "bultos": bultos, "peso": peso, "albaran": albaran, "subAlbaran": subAlbaran, "idTrafico": response[1], "descEnvio": descEnvio, "pais": pais};
                    $.ajax({
                        data: parametros,
                        url: 'editar_albaran.php',
                        type: 'post',
                        success: function (response) {
                            $.ajax({
                                url: "lineaspalet.php?edicion=1&albaran=" + albaran + subAlbaran + "&paisOrigen=ESPAÑA&paisDestino="+pais+"&datos=" + JSON.stringify(arrayDatosPaletEdicion),
                                type: 'get',
                                success: function (response2) {
                                    if (response2 == true) {
                                        console.log("Lineas modificadas OK");
                                    }
                                }
                            });
                            $('#cargando').fadeOut(100);
                            cargar_trafico();
                            cargar_albaranes();
                            $('#ventana_editar_albaran').fadeOut(300);
                            $('#sombra').delay(300);
                            $('#sombra').fadeOut(100);
                            arr = JSON.parse(response);
                            if (arr[0] == 1) {
                                window.open("etiquetaGLS.php?albaran=" + arr[1]);
                            } else if (arr[0] == 2) {
                                window.open("etiquetaGLS.php?albaran=" + arr[1] + "&albruta=" + arr[2]);
                            } else if (arr[0] == 3) {
                                window.open("etiqueta_envio_int.php?key=impackta&pass=1524&uid=" + arr[2] + "&tipo=EPL&alb=" + arr[1]);
                            } else if (arr[0] == 4) {
                                window.open("etiquetaGLS.php?global&albaran=" + arr[1]);
                            } else if (arr[0] == 5) {
                                
                                if(permiso_apli == 0)
                                {
                                    window.open("etiquetaGLS.php?EPALET&albaran=" + arr[1]);                                                    
                                }
                                else
                                {
                                    setTimeout(function () {
                                        imprimir_etiqueta(arr[1]);
                                    }, 1000);
                                    
                                }
                                
                                
                            }
                        }
                    });
                }
            }, dataType: "json"
        });
    }
</script>
<?php
//$vieneDePaqueteria = $_GET["paqueteria"];
$vieneDePaqueteria = "0";
if (isset($_GET["paqueteria"])) {
    $vieneDePaqueteria = $_GET["paqueteria"];
}
$idCliente = $_SESSION["idCliente"];
$servicios = $_SESSION["servicios"];
$albaran = $_POST["albaran"];
$alb = substr($albaran, 0, 7);
$subalb = substr($albaran, 7, 3);
$idOrigen = 0;
if ($vieneDePaqueteria == "1") {
    $albaran = $_POST["albaran"] . $_POST["subAlbaran"];
    $alb = substr($albaran, 0, 7);
    $subalb = substr($albaran, 7, 3);
}

$consulta = "SELECT a.remitente, a.direccionOrigen, a.codigoPostalOrigen, a.poblacionOrigen, a.telefonoOrigen, a.emailOrigen, a.destinatario, a.direccionDestino, a.codigoPostalDestino, a.poblacionDestino, a.telefonoDestino, a.movilDestino, a.emailDestino, a.bultos, a.peso, a.servicio, a.fecha, a.codigoDepartamento, d.nombre, a.referencia, a.rembolso, a.anticipo, a.valor, a.retorno, a.sabado, a.portes, a.avisoSMS, a.avisoEmailDestino, a.avisoEmailOrigen, a.albaranCliente, a.ruta, a.idProvincia, a.aDestino, a.idZona, a.kilometros, a.albaran, a.subAlbaran, a.observaciones, a.descripcionmercancia, a.paisDestino, trampilla, despaletizar, citaprevia FROM albaranes a LEFT JOIN departamentos d ON d.codigo=a.codigoDepartamento AND d.idCliente=a.idCliente WHERE a.albaran='$alb' AND a.subAlbaran='$subalb'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    if ($vieneDePaqueteria == "1") {
        $pos = [];
        $albaran = $_POST["albaran"] . $_POST["subAlbaran"];
        $alb = substr($albaran, 0, 7);
        $subalb = substr($albaran, 7, 3);
        array_push($pos, $_POST["remitente"]);
        array_push($pos, $_POST["direccionOrigen"]);
        array_push($pos, $_POST["codigoPostalOrigen"]);
        array_push($pos, $_POST["poblacionOrigen"]);
        array_push($pos, $_POST["telefonoOrigen"]);
        array_push($pos, $_POST["emailOrigen"]);
        array_push($pos, $_POST["destinatario"]);
        array_push($pos, $_POST["direccionDestino"]);
        array_push($pos, $_POST["codigoPostalDestino"]);
        array_push($pos, $_POST["poblacionDestino"]);
        array_push($pos, $_POST["telefonoDestino"]);
        array_push($pos, $_POST["movilDestino"]);
        array_push($pos, $_POST["emailDestino"]);
        array_push($pos, $_POST["bultos"]);
        array_push($pos, $_POST["peso"]);
        array_push($pos, $_POST["servicio"]);
        array_push($pos, $_POST["fecha"]);
        array_push($pos, $_POST["codigoDepartamento"]);
        array_push($pos, $_POST["nombreDepartamento"]);
        array_push($pos, $_POST["referencia"]);
        array_push($pos, $_POST["rembolso"]);
        array_push($pos, $_POST["anticipo"]);
        array_push($pos, $_POST["valor"]);
        array_push($pos, $_POST["retorno"]);
        array_push($pos, $_POST["sabado"]);
        array_push($pos, $_POST["portes"]);
        array_push($pos, $_POST["avisoSMS"]);
        array_push($pos, $_POST["avisoEmailDestino"]);
        array_push($pos, $_POST["avisoEmailOrigen"]);
        array_push($pos, $_POST["albaranCliente"]);
        array_push($pos, $_POST["ruta"]);
        array_push($pos, $_POST["idProvincia"]);
        array_push($pos, $_POST["aDestino"]);
        array_push($pos, $_POST["idZona"]);
        array_push($pos, $_POST["kilometros"]);
        array_push($pos, $_POST["albaran"]);
        array_push($pos, $_POST["subAlbaran"]);
        array_push($pos, $_POST["observaciones"]);
        array_push($pos, $_POST["descripcionmercancia"]);
        array_push($pos, $_POST["paisDestino"]);
    }
    if ($vieneDePaqueteria == "1") {
        $fecha = $pos[16];
    } else {
        $dia = substr($pos[16], 8, 2);
        $mes = substr($pos[16], 5, 2);
        $ano = substr($pos[16], 0, 4);
        $fecha = $dia . "/" . $mes . "/" . $ano;
    }


    if ($pos[26] == "S") {
        ?><script>
                    //                    document.getElementById('editar_albaran_aviso_sms').checked = true;</script><?php
        }

        if ($pos[27] == "S") {
            ?><script>
                    //document.getElementById('editar_albaran_aviso_email_destino').checked = true;</script><?php
        }

        if ($pos[28] == "S") {
            ?><script>
                    //document.getElementById('editar_albaran_aviso_email_origen').checked = true;</script><?php
        }

        if ($pos[40] == '1') {
            ?><script>
                    document.getElementById('editar_albaran_trampilla').checked = true;</script><?php
        }
        if ($pos[41] == '1') {
            ?><script>
                    document.getElementById('editar_albaran_despaletizar').checked = true;</script><?php
        }
        if ($pos[42] == '1') {
            ?><script>
                    document.getElementById('editar_albaran_cita_previa').checked = true;</script><?php
        }
        ?>
    <!--codigo francisco-->
    <script>
        var descripcionmercancia = "<?php echo $pos[38]; ?>";
        var paisEditarEnvio = "<?php echo $pos[39]; ?>";</script>
    <!--codigo francisco-->
    <input class="input" type="hidden" name="editar_albaran_albaran" id="editar_albaran_albaran" value="<?php echo $pos[35]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_subAlbaran" id="editar_albaran_subAlbaran" value="<?php echo $pos[36]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_cp_origen" id="editar_albaran_cp_origen" value="<?php echo $pos[2]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_poblacion_origen" id="editar_albaran_poblacion_origen" value="<?php echo $pos[3]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_cp_destino" id="editar_albaran_cp_destino" value="<?php echo $pos[8]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_poblacion_destino" id="editar_albaran_poblacion_destino" value="<?php echo $pos[9]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_departamento" id="editar_albaran_departamento" value="<?php echo $pos[17]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_ruta" id="editar_albaran_ruta" value="<?php echo $pos[30]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_provincia" id="editar_albaran_provincia" value="<?php echo $pos[31]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_agencia" id="editar_albaran_agencia" value="<?php echo $pos[32]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_zona" id="editar_albaran_zona" value="<?php echo $pos[33]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_kms" id="editar_albaran_kms" value="<?php echo $pos[34]; ?>"/>
    <input class="input" type="hidden" name="editar_albaran_830" id="editar_albaran_830" value="0"/>
    <input class="input" type="hidden" name="hidden_editar_albaran_pais_destino" id="hidden_editar_albaran_pais_destino" value="<?php echo $pos[39]; ?>"/>
    <?php
    $idOrigen = 0;
    //CAPTURO EL ORIGEN DE TRAFICO QUE TIENE EL ENVIO
    $consulta2 = "SELECT t.idOrigen FROM trafico t JOIN traficolineas tl ON t.idTrafico=tl.idTrafico AND tl.albaran='" . $pos[35] . "' AND tl.subAlbaran='" . $pos[36] . "'";
    $result2 = mysqli_query($link, $consulta2);
    if ($pos2 = mysqli_fetch_array($result2)) {
        $idOrigen = $pos2[0];
    }
    ?>

    <input class="input" type="hidden" name="editar_albaran_origen_trafico" id="editar_albaran_origen_trafico" value="<?php echo $idOrigen; ?>"/>

    <div style="float:left; width:100%;">
        <div style="float:left; width:252px; margin-bottom:10px;">
            <div style="float:left"><img src="img/remitente.png" width="18" height="18" /></div>
            <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'; margin-top:2px;">Remitente</div>
        </div>
        <div style="float:left; width:252px; margin-left:20px; margin-bottom:13px;">
            <div style="float:left"><img src="img/resumen_destino.png" width="19" height="15" /></div>
            <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'">Destino</div>
        </div>
        <div style="float:left; width:252px;">
            <div style="float:left; width:100%;">
                <div class="consolidar" id="editar_albaran_remitente_texto" onclick="div_click_editar('editar_albaran_remitente')" onmouseover="div_over_editar('editar_albaran_remitente')" onmouseout="div_out_editar('editar_albaran_remitente')">Remitente: <?php echo $pos[0]; ?></div><div id="editar_albaran_remitente_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="editar_albaran_remitente" id="editar_albaran_remitente" placeholder="Remitente" style="width:220px; float:left; display:none" value="<?php echo $pos[0]; ?>" onblur="input_out_editar('editar_albaran_remitente')"/>
            </div>
            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_direccion_origen_texto" onclick="div_click_editar('editar_albaran_direccion_origen')" onmouseover="div_over_editar('editar_albaran_direccion_origen')" onmouseout="div_out_editar('editar_albaran_direccion_origen')"><?php echo $pos[1]; ?></div><div id="editar_albaran_direccion_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="editar_albaran_direccion_origen" id="editar_albaran_direccion_origen" placeholder="Dirección" style="width:220px; float:left; display:none" value="<?php echo $pos[1]; ?>"  onblur="input_out_editar('editar_albaran_direccion_origen')"/>
            </div>
            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_origen_texto" onclick="div_click_editar('editar_albaran_origen')" onmouseover="div_over_editar('editar_albaran_origen')" onmouseout="div_out_editar('editar_albaran_origen')"><?php echo $pos[2] . ", " . $pos[3]; ?></div><div id="editar_albaran_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input_buscar" type="text" name="editar_albaran_origen" id="editar_albaran_origen" placeholder="Origen" style="width:220px; float:left; display:none" value="<?php echo $pos[2] . ", " . $pos[3]; ?>" onkeyup="if (event.keyCode == 8) {
                            document.getElementById('editar_albaran_poblacion_origen').value = '';
                            buscar_poblacion_nuevo_envio(this.value, 'listado_editar_albaran_buscar_origen');
                        } else if (event.keyCode == 13) {
                            seleccionar_poblacion_nuevo_envio_intro(this.value, 'listado_editar_albaran_buscar_origen')
                        } else {
                            buscar_poblacion_nuevo_envio(this.value, 'listado_editar_albaran_buscar_origen')
                        }" onblur="if (document.getElementById('editar_albaran_cp_origen').value == '' || document.getElementById('editar_albaran_poblacion_origen').value == '') {
                                    document.getElementById('editar_albaran_cp_origen').value = '';
                                    document.getElementById('editar_albaran_poblacion_origen').value = '';
                                }
                                input_out_editar('editar_albaran_origen');" />
                <div id="listado_editar_albaran_buscar_origen" class="listado_busquedas" style="float:left; width: 240px; margin-top: 30px;"></div>
            </div>
            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_telefono_origen_texto" onclick="div_click_editar('editar_albaran_telefono_origen')" onmouseover="div_over_editar('editar_albaran_telefono_origen')" onmouseout="div_out_editar('editar_albaran_telefono_origen')">Teléfono: <?php echo $pos[4]; ?></div><div id="editar_albaran_telefono_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="editar_albaran_telefono_origen" id="editar_albaran_telefono_origen" placeholder="Teléfono" style="width:220px; float:left; display:none" value="<?php echo $pos[4]; ?>" onblur="input_out_editar('editar_albaran_telefono_origen')"/>
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_email_origen_texto" onclick="div_click_editar('editar_albaran_email_origen')" onmouseover="div_over_editar('editar_albaran_email_origen')" onmouseout="div_out_editar('editar_albaran_email_origen')">Email: <?php echo $pos[5]; ?></div><div id="editar_albaran_email_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="editar_albaran_email_origen" id="editar_albaran_email_origen" placeholder="Email" style="width:220px; float:left; display:none" value="<?php echo $pos[5]; ?>" onblur="input_out_editar('editar_albaran_email_origen')"/>
            </div>
        </div>


        <div style="float:left; width:252px; margin-left:20px;">
            <div style="float:left; width:100%;">
                <div class="consolidar" id="editar_albaran_destinatario_texto" onclick="div_click_editar('editar_albaran_destinatario')" onmouseover="div_over_editar('editar_albaran_destinatario')" onmouseout="div_out_editar('editar_albaran_destinatario')">Destinatario: <?php echo $pos[6]; ?></div><div id="editar_albaran_destinatario_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="editar_albaran_destinatario" id="editar_albaran_destinatario" placeholder="Destinatario" style="width:220px; float:left; display:none" value="<?php echo $pos[6]; ?>" onblur="input_out_editar('editar_albaran_destinatario')"/>
            </div>
            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_direccion_destino_texto" onclick="div_click_editar('editar_albaran_direccion_destino')" onmouseover="div_over_editar('editar_albaran_direccion_destino')" onmouseout="div_out_editar('editar_albaran_direccion_destino')"><?php echo $pos[7]; ?></div><div id="editar_albaran_direccion_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="editar_albaran_direccion_destino" id="editar_albaran_direccion_destino" placeholder="Dirección" style="width:220px; float:left; display:none" value="<?php echo $pos[7]; ?>"  onblur="input_out_editar('editar_albaran_direccion_destino')"/>
            </div>


            <!--codigo francisco-->
            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_destino_texto" onclick="div_click_editar('editar_albaran_destino')" onmouseover="div_over_editar('editar_albaran_destino')" onmouseout="div_out_editar('editar_albaran_destino')"><?php echo $pos[8] . ", " . $pos[9]; ?></div><div id="editar_albaran_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input_buscar" type="text" name="editar_albaran_destino" id="editar_albaran_destino" placeholder="Destino" style="width:220px; float:left; display:none" value="<?php echo $pos[8] . ", " . $pos[9]; ?>"  
                       onkeyup="if (event.keyCode == 8) {
                                   document.getElementById('editar_albaran_poblacion_destino').value = '';
                                   buscar_poblacion_nuevo_envio(this.value, 'listado_editar_albaran_buscar_destino');
                               } else if (event.keyCode == 13) {
                                   if (!permiteCanlizar) {
                                       var valores = $('#editar_albaran_destino').val().split(',');
                                       $('#editar_albaran_cp_destino').val(valores[0]);
                                       $('#editar_albaran_poblacion_destino').val(valores[1]);
                                       input_out_editar('editar_albaran_destino');
                                   } else {
                                       seleccionar_poblacion_intro(this.value, 'listado_editar_albaran_buscar_destino');
                                   }
                               } else {
                                   buscar_poblacion_nuevo_envio(this.value, 'listado_editar_albaran_buscar_destino')
                               }" onblur="
                                       if (!permiteCanlizar) {
                                           var valores = $('#editar_albaran_destino').val().split(',');
                                           $('#editar_albaran_cp_destino').val(valores[0]);
                                           $('#editar_albaran_poblacion_destino').val(valores[1]);
                                       } else {
                                           if (document.getElementById('editar_albaran_cp_destino').value == '' || document.getElementById('editar_albaran_poblacion_destino').value == '') {
                                               document.getElementById('editar_albaran_cp_destino').value = '';
                                               document.getElementById('editar_albaran_poblacion_destino').value = '';
                                           }
                                       }
                                       input_out_editar('editar_albaran_destino');
                       "/>
                <div id="listado_editar_albaran_buscar_destino" class="listado_busquedas" style="float:left; width: 240px; margin-top: 30px;"></div>
            </div>
            <!--codigo francisco-->

            <!--CODIGO FRANCISCO-->
            <div style="float:left; width:100%; margin-top:10px;text-transform: uppercase;">
                <div class="consolidar" style="text-transform: capitalize;" id="editar_albaran_pais_destino_texto" onclick="div_click_editar('editar_albaran_pais_destino')" onmouseover="div_over_editar('editar_albaran_pais_destino')" onmouseout="div_out_editar('editar_albaran_pais_destino')">Pais: <?php echo $pos[39]; ?></div>
                <div id="editar_albaran_pais_destino_editar" style="float:left; margin-left:10px; display:none;text-transform: capitalize;">
                    <img src="img/editar2.png" width="14" height="14" />
                </div>
                <input class="input" type="text" name="editar_albaran_pais_destino" id="editar_albaran_pais_destino" placeholder="Pais" style="width:220px; float:left; display:none;text-transform: capitalize;" value="<?php echo $pos[39]; ?>"  onblur="input_out_editar('editar_albaran_pais_destino')" onkeydown="
                        if (event.which == 13) {
                            var e = jQuery.Event('keyup');
                            e.keyCode = 13;
                            $('#editar_albaran_pais_destino').trigger(e);
                        }
                       "/>
                <div id="selectorPaiseseditar_albaran_pais_destino"></div>
            </div>
            <!--CODIGO FRANCISCO-->


            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_telefono_destino_texto" onclick="div_click_editar('editar_albaran_telefono_destino')" onmouseover="div_over_editar('editar_albaran_telefono_destino')" onmouseout="div_out_editar('editar_albaran_telefono_destino')">Teléfono: <?php echo $pos[10]; ?></div><div id="editar_albaran_telefono_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="editar_albaran_telefono_destino" id="editar_albaran_telefono_destino" placeholder="Teléfono" style="width:220px; float:left; display:none" value="<?php echo $pos[10]; ?>" onblur="input_out_editar('editar_albaran_telefono_destino')"/>
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_movil_destino_texto" onclick="div_click_editar('editar_albaran_movil_destino')" onmouseover="div_over_editar('editar_albaran_movil_destino')" onmouseout="div_out_editar('editar_albaran_movil_destino')">Móvil: <?php echo $pos[11]; ?></div><div id="editar_albaran_movil_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="editar_albaran_movil_destino" id="editar_albaran_movil_destino" placeholder="Móvil" style="width:220px; float:left; display:none" value="<?php echo $pos[11]; ?>" onblur="input_out_editar('editar_albaran_movil_destino')"/>
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_email_destino_texto" onclick="div_click_editar('editar_albaran_email_destino')" onmouseover="div_over_editar('editar_albaran_email_destino')" onmouseout="div_out_editar('editar_albaran_email_destino')">Email: <?php echo $pos[12]; ?></div><div id="editar_albaran_email_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="editar_albaran_email_destino" id="editar_albaran_email_destino" placeholder="Email" style="width:220px; float:left; display:none" value="<?php echo $pos[12]; ?>" onblur="input_out_editar('editar_albaran_email_destino')"/>
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_observaciones_texto" onclick="div_click_editar('editar_albaran_observaciones')" onmouseover="div_over_editar('editar_albaran_observaciones')" onmouseout="div_out_editar('editar_albaran_observaciones')">Observaciones: <?php echo $pos[37]; ?></div><div id="editar_albaran_observaciones_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="editar_albaran_observaciones" id="editar_albaran_observaciones" placeholder="Observaciones" style="width:220px; float:left; display:none" value="<?php echo $pos[37]; ?>" onblur="input_out_editar('editar_albaran_observaciones')"/>
            </div>
        </div>
        <div style="float:left; border: 1px solid #A9A9AB; width:100%; margin-top:15px; margin-bottom:15px;"></div>
        <div style="float:left; width:100%; margin-bottom:13px;">
            <div style="float:left"><img src="img/bulto.png" width="16" height="19" /></div>
            <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'">Contenido</div>
        </div>
        <div style="float:left; width:250px">
            <div style="float:left; width:90px;">
                <div class="consolidar" id="editar_albaran_bultos_texto" onclick="div_click_editar('editar_albaran_bultos')" onmouseover="div_over_editar('editar_albaran_bultos')" onmouseout="div_out_editar('editar_albaran_bultos')"><?php echo $pos[13]; ?> Bultos</div><div id="editar_albaran_bultos_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input solo_numeros" type="number" min="1" name="editar_albaran_bultos" id="editar_albaran_bultos" placeholder="Bultos" style="width:60px; float:left; display:none" value="<?php echo $pos[13]; ?>" onblur="if (this.value <= 0) {
                            this.value = 1
                        }
                        input_out_editar('editar_albaran_bultos')"/>           
            </div>
            <div style="float:left; width:120px;;">        
                <div class="consolidar" id="editar_albaran_peso_texto" onclick="div_click_editar('editar_albaran_peso')" onmouseover="div_over_editar('editar_albaran_peso')" onmouseout="div_out_editar('editar_albaran_peso')"><?php echo $pos[14]; ?> kg</div><div id="editar_albaran_peso_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input solo_numeros_decimales" type="number" min="1" name="editar_albaran_peso" id="editar_albaran_peso" placeholder="Peso" style="width:60px; float:left; display:none" value="<?php echo $pos[14]; ?>" onblur="if (this.value <= 0) {
                            this.value = 1
                        }
                        input_out_editar('editar_albaran_peso')"/>
            </div>
        </div>
        <div style="float:left; border: 1px solid #A9A9AB; width:100%; margin-top:15px; margin-bottom:15px;"></div>
        <div style="float:left; width:100%; margin-bottom:13px;">
            <div style="float:left"><img src="img/resumen_servicio.png" width="19" height="15" /></div>
            <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'">Servicio</div>
        </div>
        <div style="float:left; width:100%">
            <div style="float:left; width:100%;">
                <div class="consolidar" id="editar_albaran_servicio_texto" onclick="div_click_editar('editar_albaran_servicio')" onmouseover="div_over_editar('editar_albaran_servicio')" onmouseout="div_out_editar('editar_albaran_servicio')"><?php echo $pos[15]; ?></div><div id="editar_albaran_servicio_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <select class="select" name="editar_albaran_servicio"  id="editar_albaran_servicio" style="float:left; width:238px; display:none" onblur="input_out_editar('editar_albaran_servicio')" onchange="canalizacion(document.getElementById('editar_albaran_cp_destino').value, document.getElementById('editar_albaran_poblacion_destino').value, 'listado_editar_albaran_buscar_destino');
                        input_out_editar('editar_albaran_servicio')">
                        <?php
                            for ($i = 0; $i < count($servicios); $i++) {
                                ?><option <?php if ($pos[15] == $servicios[$i][0]) { ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="<?php echo $servicios[$i][0]; ?>"><?php echo $servicios[$i][1]; ?></option><?php
                    }
                    ?>
                </select>
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_fecha_texto" onclick="div_click_editar('editar_albaran_fecha')" onmouseover="div_over_editar('editar_albaran_fecha')" onmouseout="div_out_editar('editar_albaran_fecha')">Fecha: <?php echo $fecha; ?></div><div id="editar_albaran_fecha_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input_fecha" type="text" name="editar_albaran_fecha" id="editar_albaran_fecha" style="width:215px; float:left; display:none" value="<?php echo $fecha; ?>" onchange="input_out_editar('editar_albaran_fecha')"/>
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_dpt_texto" onclick="div_click_editar('editar_albaran_dpt')" onmouseover="div_over_editar('editar_albaran_dpt')" onmouseout="div_out_editar('editar_albaran_dpt')">Departamento: <?php echo $pos[17] . " - " . $pos[18]; ?></div><div id="editar_albaran_dpt_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input_buscar" type="text" name="editar_albaran_dpt" id="editar_albaran_dpt" placeholder="Departamento" style="width:515px; float:left; display:none" value="<?php echo $pos[18]; ?>"  onblur="if (document.getElementById('editar_albaran_dpt').value == '' || document.getElementById('editar_albaran_departamento').value == '') {
                            document.getElementById('editar_albaran_dpt').value = '';
                            document.getElementById('editar_albaran_departamento').value = '';
                        }
                        input_out_editar('editar_albaran_dpt')" onkeyup="if (event.keyCode == 8) {
                                    document.getElementById('editar_albaran_departamento').value = '';
                                    buscar_departamento(this.value, 'listado_editar_albaran_buscar_departamento');
                                } else {
                                    buscar_departamento(this.value, 'listado_editar_albaran_buscar_departamento')
                                }"/>
                <div id="listado_editar_albaran_buscar_departamento" class="listado_busquedas" style="float:left; width: 535px; margin-top: 30px;"></div>
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="editar_albaran_referencia_texto" onclick="div_click_editar('editar_albaran_referencia')" onmouseover="div_over_editar('editar_albaran_referencia')" onmouseout="div_out_editar('editar_albaran_referencia')">Referencia: <?php echo $pos[19]; ?></div><div id="editar_albaran_referencia_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="editar_albaran_referencia" id="editar_albaran_referencia" placeholder="Referencia" style="width:220px; float:left; display:none" value="<?php echo $pos[19]; ?>" onblur="input_out_editar('editar_albaran_referencia')"/>
            </div>
        </div>
        <div style="float:left; border: 1px solid #A9A9AB; width:100%; margin-top:15px; margin-bottom:15px;"></div>
        <div style="float:left; width:100%; margin-bottom:13px;">
            <div style="float:left; font-family:'negrita', 'negritaIE'">Servicios complementarios</div>
        </div>
        <div style="float:left; width:100%">
            <div style="float:left; width:100%">
                <!--                <div style="float:left; width:33%; margin-top:10px;">
                                    <div class="consolidar" id="editar_albaran_reembolso_texto" onclick="div_click_editar('editar_albaran_reembolso')" onmouseover="div_over_editar('editar_albaran_reembolso')" onmouseout="div_out_editar('editar_albaran_reembolso')">Reembolso: <?php echo $pos[20]; ?>€</div><div id="editar_albaran_reembolso_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                    <input class="input solo_numeros_decimales" type="number" name="editar_albaran_reembolso" id="editar_albaran_reembolso" min="0" placeholder="Reembolso" style="width:80px; float:left; display:none" value="<?php echo $pos[20]; ?>" onblur="if (this.value < 0) {
                                                    this.value = 0
                                                }
                                                input_out_editar('editar_albaran_reembolso')"/>
                                </div>
                                <div style="float:left; width:33%; margin-top:10px;">
                                    <div class="consolidar" id="editar_albaran_anticipo_texto" onclick="div_click_editar('editar_albaran_anticipo')" onmouseover="div_over_editar('editar_albaran_anticipo')" onmouseout="div_out_editar('editar_albaran_anticipo')">Anticipo: <?php echo $pos[21]; ?>€</div><div id="editar_albaran_anticipo_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                    <input class="input solo_numeros_decimales" type="number" name="editar_albaran_anticipo" id="editar_albaran_anticipo" min="0" placeholder="Reembolso" style="width:80px; float:left; display:none" value="<?php echo $pos[21]; ?>" onblur="if (this.value < 0) {
                                                    this.value = 0
                                                }
                                                input_out_editar('editar_albaran_anticipo')"/>
                                </div>-->
                <div style="float:left; width:33%; margin-top:10px;">
                    <div class="consolidar" id="editar_albaran_valor_texto" onclick="div_click_editar('editar_albaran_valor')" onmouseover="div_over_editar('editar_albaran_valor')" onmouseout="div_out_editar('editar_albaran_valor')">Valor: <?php echo $pos[22]; ?>€</div><div id="editar_albaran_valor_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                    <input class="input solo_numeros_decimales" type="number" name="editar_albaran_valor" id="editar_albaran_valor" min="0" placeholder="Reembolso" style="width:80px; float:left; display:none" value="<?php echo $pos[22]; ?>" onblur="if (this.value < 0) {
                                this.value = 0
                            }
                            input_out_editar('editar_albaran_valor')"/>
                </div>

                <!--codigo francisco-->
                <div style="float:left; width:66%">
                    <div style="float:left; width:80%; margin-top:10px;">
                        <div class="consolidar" id="editar_albaran_descripcion_envio_texto" onclick="div_click_editar('editar_albaran_descripcion_envio')" onmouseover="div_over_editar('editar_albaran_descripcion_envio')" onmouseout="div_out_editar('editar_albaran_descripcion_envio')">Descripción: <?php echo $pos[38]; ?></div>
                        <div id="editar_albaran_descripcion_envio_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                        <input class="input" type="text" name="editar_albaran_descripcion_envio" id="editar_albaran_descripcion_envio" placeholder="Descripción envio" maxlength="80" style="width:100%; float:left; display:none" value="<?php echo $pos[38]; ?>" onblur="if (this.value.length < 0) {
                                    this.value = ''
                                }
                                input_out_editar('editar_albaran_descripcion_envio')"/>
                    </div>
                </div>
            </div>
            <input type="checkbox" name="editar_albaran_sabado" id="editar_albaran_sabado" type="hidden"/>
            <input type="checkbox" name="editar_albaran_portes_debidos" id="editar_albaran_portes_debidos" type="hidden"/>
            <input type="checkbox" name="editar_albaran_aviso_sms" id="editar_albaran_aviso_sms" type="hidden"/>
            <input type="checkbox" name="editar_albaran_aviso_email_destino" id="editar_albaran_aviso_email_destino" type="hidden"/>
            <input type="checkbox" name="editar_albaran_aviso_email_origen" id="editar_albaran_aviso_email_origen" type="hidden"/>
            <!--codigo Francisco-->
            <!--            <div style="float:left; width:33%; margin-top:12px;">
                            <input type="checkbox" name="editar_albaran_retorno" id="editar_albaran_retorno" /><label class="label" style="width:75px; font-size:12px;" for="editar_albaran_retorno">Retorno</label>
                        </div>
                        <div style="float:left; width:33%; margin-top:12px;">
                            <input type="checkbox" name="editar_albaran_sabado" id="editar_albaran_sabado" /><label class="label" style="width:55px; font-size:12px;" for="editar_albaran_sabado">Sábado</label>
                        </div>
                        <div style="float:left; width:33%; margin-top:12px;">
                            <input type="checkbox" name="editar_albaran_portes_debidos" id="editar_albaran_portes_debidos" /><label class="label" style="width:95px; font-size:12px;" for="editar_albaran_portes_debidos">Portes debidos</label>
                        </div>
            
                        <div style="float:left; width:33%; margin-top:12px;">
                            <input type="checkbox" name="editar_albaran_aviso_sms" id="editar_albaran_aviso_sms" /><label class="label" style="width:100px; font-size:12px;" for="editar_albaran_aviso_sms">SMS en destino</label>
                        </div>
                        <div style="float:left; width:33%; margin-top:12px;">
                            <input type="checkbox" name="editar_albaran_aviso_email_destino" id="editar_albaran_aviso_email_destino" /><label class="label" style="width:105px; font-size:12px;" for="editar_albaran_aviso_email_destino">Email en destino</label>
                        </div>
                        <div style="float:left; width:33%; margin-top:12px;">
                            <input type="checkbox" name="editar_albaran_aviso_email_origen" id="editar_albaran_aviso_email_origen" /><label class="label" style="width:105px; font-size:12px;" for="editar_albaran_aviso_email_origen">Email en origen</label>
                        </div>-->

            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="editar_albaran_trampilla" id="editar_albaran_trampilla" /><label class="label" style="width:95px; font-size:12px;" for="editar_albaran_trampilla">Trampilla</label>
            </div>
            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="editar_albaran_cita_previa" id="editar_albaran_cita_previa" /><label class="label" style="width:115px; font-size:12px;" for="editar_albaran_cita_previa">Cita previa</label>
            </div>
            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="editar_albaran_despaletizar" id="editar_albaran_despaletizar" /><label class="label" style="width:120px; font-size:12px;" for="editar_albaran_despaletizar">Despaletizar</label>
            </div>
        </div>
        <div id="divPaletEdicionDetalle" style="float:left; width:100%;margin-top: 20px;height: 120px; overflow: auto;">

        </div>
    </div>
    <div id="editar_albaran_avisos" style="color:#FFF; float:left; width: 360px; margin-top:30px;"></div>
    <button id="boton_editar_albaran_guardar" class="boton" style="float:right; margin-top: 50px; margin-right:1px;" onclick="comprobar_datos_editar_albaran(document.getElementById('editar_albaran_remitente').value, document.getElementById('editar_albaran_destinatario').value, document.getElementById('editar_albaran_cp_destino').value, document.getElementById('editar_albaran_poblacion_destino').value, document.getElementById('editar_albaran_direccion_destino').value)">Aceptar</button>
    <?php
}
?>
<script>
    input_out_editar('editar_albaran_servicio');
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    var numAlbaran = '<?php echo $albaran; ?>';
    var arrayDatosPaletEdicion = new Array();
    var parametros = {"albaran": numAlbaran};
    $.ajax({
        data: parametros,
        url: 'cargar_lineas_palet_por_envio.php',
        type: 'post',
        success: function (response) {
            arrayDatosPaletEdicion = response;
            console.log(response);
            var html = "";
            for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
                html += '<div style="float: left;margin-bottom: 10px;"><div style="float:left; margin-top: 7px;">Peso (Kg)</div>';
                html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][4]) + '" step="1" onKeyUp="if (event.keyCode == 13) {focoSiguienteAltoClasico(' + i + ');}" onchange="cambiaCuadroInfoPesoedicion(' + i + ')" />';
                html += '<div style="float:left; margin-top: 7px; margin-left: 10px;">Alto (Cm)</div>';
                html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][1]) + '" onKeyUp="if (event.keyCode == 13) {focoSiguientePaletClasico(' + parseInt(i + 1) + ');}" onchange="cambiaCuadroInfoAltoedicion(' + i + ')"/>';
                html += '<div id="divInfopaletClasico_edicion_' + i + '" style="width: 199px; background-color: #f0f0f1; float: left; margin-left: 10px; padding-left: 10px;padding-right: 10px;">';
                html += '<div id="divInfoPaletTituloClasico_edicion_' + i + '" style="font-weight: 900">Mini quarter palet</div>';
                html += '<div id="divInfoPaletMedidasClasico_edicion_' + i + '" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>';
                html += '</div><div style="float:left"><img src="img/closeR.png" width="15" height="15" style="margin-left: -45px;margin-top: 8px; cursor:pointer;"  onclick="borrarLineaPalet(' + i + ')"/></div></div>';
            }
            html += '</div>';
            $("#divPaletEdicionDetalle").html(html);
            for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
                cambiaCuadroInfoPesoedicion(i);
            }
        }, dataType: "json"
    });
//    function avisoExcesoEdicion() {
//        $("#sombra").append("<div class='ventana' id='ventana_error_excesos' style='display:block;width:400px; height:133px; margin-left:-200px; margin-top:-66px; padding:15px;z-index:99999'><div style='float:left; width:100%'><div class='ventana_titulo'>Medidas/Peso excesivo</div><div class='ventana_close' onClick='$(\"#ventana_error_nueva_llamada\").fadeOut(300);$(\"#sombra\").delay(300);$(\"#sombra\").fadeOut(100);'><img src='img/close.png' width='20' height='20' /></div></div><div style='float:left'>Se ha superado el limete de peso (1200 kg) o de altura (220 cm).<br>Ponte en contacto con tu gestor.</div><button class='boton' style='float:right; margin-top: -5px; margin-right:1px;' onClick='$(\"#ventana_error_excesos\").remove();$(\"#sombra\").delay(300);$(\"#sombra\").fadeOut(100);'>Aceptar</button></div>").show();
//    }


    //funcion que cambiara la info del cuadro cuando cambien los valores del textbox
    function cambiaCuadroInfoPesoedicion(num) {
        var pesoNuevo = 0;
        var nuevovalor = $("#nuevo_envio_bultos_palets_clasico_peso_edicion_" + num).val();
        var altura = $("#nuevo_envio_bultos_palets_clasico_alto_edicion_" + num).val();
        if (parseFloat(nuevovalor) > 1200) {
//            avisoExcesoEdicion();
            nuevovalor = 1200;
            $("#nuevo_envio_bultos_palets_clasico_peso_edicion_" + num).val('1200');
        }
        arrayDatosPaletEdicion[num][4] = nuevovalor;
        var aptos = new Array();

        //seleccionamos los aptos por peso.
        for (var i = 0; i < tipoPallet.length; i++) {
            if (parseFloat(tipoPallet[i][4]) >= parseFloat(nuevovalor) && parseFloat(tipoPallet[i][1]) >= parseFloat(altura)) {
                aptos.push(tipoPallet[i]);
            }
        }
        console.log(aptos);
        arrayDatosPaletEdicion[num][5] = aptos[0][6];
        $("#divInfoPaletTituloClasico_edicion_" + num).html(aptos[0][5]);
        $("#divInfoPaletMedidas_edicionClasico_" + num).html("120x100x" + parseInt(aptos[0][1]) + " Hasta " + parseInt(aptos[0][4]) + "Kg");

        var html = "";
        for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
//            html += '<div style="float: left;margin-bottom: 10px;"><div style="float:left; margin-top: 7px;">Peso (Kg)</div>';
//            html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][4]) + '" step="1" onKeyUp="if (event.keyCode == 13) {focoSiguienteAltoClasico(' + i + ');}" onchange="cambiaCuadroInfoPesoedicion(' + i + ')" />';
//            html += '<div style="float:left; margin-top: 7px; margin-left: 10px;">Alto (Cm)</div>';
//            html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][1]) + '" onKeyUp="if (event.keyCode == 13) {focoSiguientePaletClasico(' + parseInt(i + 1) + ');}" onchange="cambiaCuadroInfoAltoedicion(' + i + ')"/>';
//            html += '<div id="divInfopaletClasico_edicion_' + i + '" style="width: 199px; background-color: #f0f0f1; float: left; margin-left: 10px; padding-left: 10px;padding-right: 10px;">';
//            html += '<div id="divInfoPaletTituloClasico_edicion_' + i + '" style="font-weight: 900">Mini quarter palet</div>';
//            html += '<div id="divInfoPaletMedidasClasico_edicion_' + i + '" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>';
//            html += '</div><div style="float:left"><img src="img/closeR.png" width="15" height="15"  style="margin-left: -45px;margin-top: 8px; cursor:pointer;"  onclick="borrarLineaPalet(' + i + ')"/></div></div>';
            pesoNuevo += parseInt(arrayDatosPaletEdicion[i][4]);
        }
        //html += '</div>';
        //$("#divPaletEdicionDetalle").html(html);

        $("#editar_albaran_peso_texto").html(pesoNuevo + " kg");
        $("#editar_albaran_peso_editar").val(pesoNuevo);
        $("#editar_albaran_peso").val(pesoNuevo);
    }
    //funcion que cambiara la info del cuadro cuando cambien los valores del textbox
    function cambiaCuadroInfoAltoedicion(num) {
        var pesoNuevo = 0;
        var nuevovalor = $("#nuevo_envio_bultos_palets_clasico_alto_edicion_" + num).val();
        if (parseFloat(nuevovalor) > 220) {
//            avisoExcesoEdicion();
            nuevovalor = 220;
            $("#nuevo_envio_bultos_palets_clasico_alto_edicion_" + num).val('220');
        }
        arrayDatosPaletEdicion[num][1] = nuevovalor;
        var altura = $("#nuevo_envio_bultos_palets_clasico_alto_edicion_" + num).val();
        var peso = $("#nuevo_envio_bultos_palets_clasico_peso_edicion_" + num).val();
        var aptos = new Array();
        //seleccionamos los aptos por peso.
        for (var i = 0; i < tipoPallet.length; i++) {
            if (parseFloat(tipoPallet[i][4]) >= parseFloat(peso) && parseFloat(tipoPallet[i][1]) >= parseFloat(altura)) {
                aptos.push(tipoPallet[i]);
            }
        }
        arrayDatosPaletEdicion[num][5] = aptos[0][6];
        $("#divInfoPaletTituloClasico_edicion_" + num).html(aptos[0][5]);
        $("#divInfoPaletMedidasClasico_edicion_" + num).html("120x100x" + parseInt(aptos[0][1]) + " Hasta " + parseInt(aptos[0][4]) + "Kg");

        //var html = "";
        for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
//            html += '<div style="float: left;margin-bottom: 10px;"><div style="float:left; margin-top: 7px;">Peso (Kg)</div>';
//            html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][4]) + '" step="1" onKeyUp="if (event.keyCode == 13) {focoSiguienteAltoClasico(' + i + ');}" onchange="cambiaCuadroInfoPesoedicion(' + i + ')" />';
//            html += '<div style="float:left; margin-top: 7px; margin-left: 10px;">Alto (Cm)</div>';
//            html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][1]) + '" onKeyUp="if (event.keyCode == 13) {focoSiguientePaletClasico(' + parseInt(i + 1) + ');}" onchange="cambiaCuadroInfoAltoedicion(' + i + ')"/>';
//            html += '<div id="divInfopaletClasico_edicion_' + i + '" style="width: 199px; background-color: #f0f0f1; float: left; margin-left: 10px; padding-left: 10px;padding-right: 10px;">';
//            html += '<div id="divInfoPaletTituloClasico_edicion_' + i + '" style="font-weight: 900">Mini quarter palet</div>';
//            html += '<div id="divInfoPaletMedidasClasico_edicion_' + i + '" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>';
//            html += '</div><div style="float:left"><img src="img/closeR.png" width="15" height="15"  style="margin-left: -45px;margin-top: 8px; cursor:pointer;"  onclick="borrarLineaPalet(' + i + ')"/></div></div>';
            pesoNuevo += parseInt(arrayDatosPaletEdicion[i][4]);
        }
        //html += '</div>';
        //$("#divPaletEdicionDetalle").html(html);

        $("#editar_albaran_peso_texto").html(pesoNuevo + " kg");
        $("#editar_albaran_peso_editar").val(pesoNuevo);
        $("#editar_albaran_peso").val(pesoNuevo);
    }


    $("#editar_albaran_bultos").bind({
        click: function (e) {
            var bultosCambio = $(this).val();
            var pesoNuevo = 0;
            //si es igual
            if (arrayDatosPaletEdicion.length == bultosCambio) {
                //no hacemos nada.
            }
            //es menor (han quitado un bulto)
            else if (arrayDatosPaletEdicion.length > bultosCambio) {
                var diferencia = arrayDatosPaletEdicion.length - bultosCambio;
                for (var i = 0; i < diferencia; i++) {
                    //quitamos el ultimo palet.
                    arrayDatosPaletEdicion.pop();
                }
                var html = "";
                for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
                    html += '<div style="float: left;margin-bottom: 10px;"><div style="float:left; margin-top: 7px;">Peso (Kg)</div>';
                    html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][4]) + '" step="1" onKeyUp="if (event.keyCode == 13) {focoSiguienteAltoClasico(' + i + ');}" onchange="cambiaCuadroInfoPesoedicion(' + i + ')" />';
                    html += '<div style="float:left; margin-top: 7px; margin-left: 10px;">Alto (Cm)</div>';
                    html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][1]) + '" onKeyUp="if (event.keyCode == 13) {focoSiguientePaletClasico(' + parseInt(i + 1) + ');}" onchange="cambiaCuadroInfoAltoedicion(' + i + ')"/>';
                    html += '<div id="divInfopaletClasico_edicion_' + i + '" style="width: 199px; background-color: #f0f0f1; float: left; margin-left: 10px; padding-left: 10px;padding-right: 10px;">';
                    html += '<div id="divInfoPaletTituloClasico_edicion_' + i + '" style="font-weight: 900">Mini quarter palet</div>';
                    html += '<div id="divInfoPaletMedidasClasico_edicion_' + i + '" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>';
                    html += '</div><div style="float:left"><img src="img/closeR.png" width="15" height="15"  style="margin-left: -45px;margin-top: 8px; cursor:pointer;"  onclick="borrarLineaPalet(' + i + ')"/></div></div>';
                    pesoNuevo += parseInt(arrayDatosPaletEdicion[i][4]);
                }
                html += '</div>';
                $("#divPaletEdicionDetalle").html(html);
                for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
                    cambiaCuadroInfoPesoedicion(i);
                }
                $("#editar_albaran_peso_texto").html(pesoNuevo + " kg");
                $("#editar_albaran_peso_editar").val(pesoNuevo);
                $("#editar_albaran_peso").val(pesoNuevo);

            }
            //es mayor (han añadido un bulto)
            else if (arrayDatosPaletEdicion.length < bultosCambio) {
                var diferencia = bultosCambio - arrayDatosPaletEdicion.length;
                for (var i = 0; i < diferencia; i++) {
                    //añadimos un palet standar.
                    var temp = ["0", "80", "120", "100", "100", "MQ"];
                    arrayDatosPaletEdicion.push(temp);
                }

                var html = "";
                for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
                    html += '<div style="float: left;margin-bottom: 10px;"><div style="float:left; margin-top: 7px;">Peso (Kg)</div>';
                    html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][4]) + '" step="1" onKeyUp="if (event.keyCode == 13) {focoSiguienteAltoClasico(' + i + ');}" onchange="cambiaCuadroInfoPesoedicion(' + i + ')" />';
                    html += '<div style="float:left; margin-top: 7px; margin-left: 10px;">Alto (Cm)</div>';
                    html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][1]) + '" onKeyUp="if (event.keyCode == 13) {focoSiguientePaletClasico(' + parseInt(i + 1) + ');}" onchange="cambiaCuadroInfoAltoedicion(' + i + ')"/>';
                    html += '<div id="divInfopaletClasico_edicion_' + i + '" style="width: 199px; background-color: #f0f0f1; float: left; margin-left: 10px; padding-left: 10px;padding-right: 10px;">';
                    html += '<div id="divInfoPaletTituloClasico_edicion_' + i + '" style="font-weight: 900">Mini quarter palet</div>';
                    html += '<div id="divInfoPaletMedidasClasico_edicion_' + i + '" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>';
                    html += '</div><div style="float:left"><img src="img/closeR.png" width="15" height="15"  style="margin-left: -45px;margin-top: 8px; cursor:pointer;"  onclick="borrarLineaPalet(' + i + ')"/></div></div>';
                    pesoNuevo += parseInt(arrayDatosPaletEdicion[i][4]);
                }
                html += '</div>';
                $("#divPaletEdicionDetalle").html(html);
                for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
                    cambiaCuadroInfoPesoedicion(i);
                }
                $("#editar_albaran_peso_texto").html(pesoNuevo + " kg");
                $("#editar_albaran_peso_editar").val(pesoNuevo);
                $("#editar_albaran_peso").val(pesoNuevo);

            }
        },
        change: function (e) {
            var bultosCambio = $(this).val();
            var pesoNuevo = 0;
            //si es igual
            if (arrayDatosPaletEdicion.length == bultosCambio) {
                //no hacemos nada.
            }
            //es menor (han quitado un bulto)
            else if (arrayDatosPaletEdicion.length > bultosCambio) {
                var diferencia = arrayDatosPaletEdicion.length - bultosCambio;
                for (var i = 0; i < diferencia; i++) {
                    //quitamos el ultimo palet.
                    arrayDatosPaletEdicion.pop();
                }
                var html = "";
                for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
                    html += '<div style="float: left;margin-bottom: 10px;"><div style="float:left; margin-top: 7px;">Peso (Kg)</div>';
                    html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][4]) + '" step="1" onKeyUp="if (event.keyCode == 13) {focoSiguienteAltoClasico(' + i + ');}" onchange="cambiaCuadroInfoPesoedicion(' + i + ')" />';
                    html += '<div style="float:left; margin-top: 7px; margin-left: 10px;">Alto (Cm)</div>';
                    html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][1]) + '" onKeyUp="if (event.keyCode == 13) {focoSiguientePaletClasico(' + parseInt(i + 1) + ');}" onchange="cambiaCuadroInfoAltoedicion(' + i + ')"/>';
                    html += '<div id="divInfopaletClasico_edicion_' + i + '" style="width: 199px; background-color: #f0f0f1; float: left; margin-left: 10px; padding-left: 10px;padding-right: 10px;">';
                    html += '<div id="divInfoPaletTituloClasico_edicion_' + i + '" style="font-weight: 900">Mini quarter palet</div>';
                    html += '<div id="divInfoPaletMedidasClasico_edicion_' + i + '" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>';
                    html += '</div><div style="float:left"><img src="img/closeR.png" width="15" height="15"  style="margin-left: -45px;margin-top: 8px; cursor:pointer;"  onclick="borrarLineaPalet(' + i + ')"/></div></div>';
                    pesoNuevo += parseInt(arrayDatosPaletEdicion[i][4]);
                }
                html += '</div>';
                $("#divPaletEdicionDetalle").html(html);
                for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
                    cambiaCuadroInfoPesoedicion(i);
                }
                $("#editar_albaran_peso_texto").html(pesoNuevo + " kg");
                $("#editar_albaran_peso_editar").val(pesoNuevo);
                $("#editar_albaran_peso").val(pesoNuevo);
            }
            //es mayor (han añadido un bulto)
            else if (arrayDatosPaletEdicion.length < bultosCambio) {
                var diferencia = bultosCambio - arrayDatosPaletEdicion.length;
                for (var i = 0; i < diferencia; i++) {
                    //añadimos un palet standar.
                    var temp = ["0", "80", "120", "100", "100", "MQ"];
                    arrayDatosPaletEdicion.push(temp);
                }

                var html = "";
                for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
                    html += '<div style="float: left;margin-bottom: 10px;"><div style="float:left; margin-top: 7px;">Peso (Kg)</div>';
                    html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][4]) + '" step="1" onKeyUp="if (event.keyCode == 13) {focoSiguienteAltoClasico(' + i + ');}" onchange="cambiaCuadroInfoPesoedicion(' + i + ')" />';
                    html += '<div style="float:left; margin-top: 7px; margin-left: 10px;">Alto (Cm)</div>';
                    html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][1]) + '" onKeyUp="if (event.keyCode == 13) {focoSiguientePaletClasico(' + parseInt(i + 1) + ');}" onchange="cambiaCuadroInfoAltoedicion(' + i + ')"/>';
                    html += '<div id="divInfopaletClasico_edicion_' + i + '" style="width: 199px; background-color: #f0f0f1; float: left; margin-left: 10px; padding-left: 10px;padding-right: 10px;">';
                    html += '<div id="divInfoPaletTituloClasico_edicion_' + i + '" style="font-weight: 900">Mini quarter palet</div>';
                    html += '<div id="divInfoPaletMedidasClasico_edicion_' + i + '" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>';
                    html += '</div><div style="float:left"><img src="img/closeR.png" width="15" height="15"  style="margin-left: -45px;margin-top: 8px; cursor:pointer;" onclick="borrarLineaPalet(' + i + ')"/></div></div>';
                    pesoNuevo += parseInt(arrayDatosPaletEdicion[i][4]);
                }
                html += '</div>';
                $("#divPaletEdicionDetalle").html(html);
                for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
                    cambiaCuadroInfoPesoedicion(i);
                }
                $("#editar_albaran_peso_texto").html(pesoNuevo + " kg");
                $("#editar_albaran_peso_editar").val(pesoNuevo);
                $("#editar_albaran_peso").val(pesoNuevo);
            }
        }
    });

    function borrarLineaPalet(indice) {
        //borramos la linea del array.
        arrayDatosPaletEdicion.splice(indice, 1);
        var num = indice;
        //redibujamos
        var pesoNuevo = 0;


        var html = "";
        for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
            html += '<div style="float: left;margin-bottom: 10px;"><div style="float:left; margin-top: 7px;">Peso (Kg)</div>';
            html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_peso_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][4]) + '" step="1" onKeyUp="if (event.keyCode == 13) {focoSiguienteAltoClasico(' + i + ');}" onchange="cambiaCuadroInfoPesoedicion(' + i + ')" />';
            html += '<div style="float:left; margin-top: 7px; margin-left: 10px;">Alto (Cm)</div>';
            html += '<input class="input solo_numeros" type="number" name="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" id="nuevo_envio_bultos_palets_clasico_alto_edicion_' + i + '" numero="' + i + '" min="1" style="width:50px; float:left; margin-left:10px;" value="' + parseInt(arrayDatosPaletEdicion[i][1]) + '" onKeyUp="if (event.keyCode == 13) {focoSiguientePaletClasico(' + parseInt(i + 1) + ');}" onchange="cambiaCuadroInfoAltoedicion(' + i + ')"/>';
            html += '<div id="divInfopaletClasico_edicion_' + i + '" style="width: 199px; background-color: #f0f0f1; float: left; margin-left: 10px; padding-left: 10px;padding-right: 10px;">';
            html += '<div id="divInfoPaletTituloClasico_edicion_' + i + '" style="font-weight: 900">Mini quarter palet</div>';
            html += '<div id="divInfoPaletMedidasClasico_edicion_' + i + '" style="font-size: 10px;">120x100x80 Hasta 150Kg</div>';
            html += '</div><div style="float:left"><img src="img/closeR.png" width="15" height="15"  style="margin-left: -45px;margin-top: 8px; cursor:pointer;"  onclick="borrarLineaPalet(' + i + ')"/></div></div>';
            pesoNuevo += parseInt(arrayDatosPaletEdicion[i][4]);


        }
        html += '</div>';
        $("#divPaletEdicionDetalle").html(html);
        for (var i = 0; i < arrayDatosPaletEdicion.length; i++) {
            for (var x = 0; x < tipoPallet.length; x++) {
                if (tipoPallet[x][6] == arrayDatosPaletEdicion[i][5]) {
                    $("#divInfoPaletTituloClasico_edicion_" + i).html(tipoPallet[x][5]);
                    $("#divInfoPaletMedidas_edicionClasico_" + i).html("120x100x" + parseInt(tipoPallet[x][1]) + " Hasta " + parseInt(tipoPallet[x][4]) + "Kg");
                }
            }
        }
        $("#editar_albaran_peso_texto").html(pesoNuevo + " kg");
        $("#editar_albaran_peso_editar").val(pesoNuevo);
        $("#editar_albaran_peso").val(pesoNuevo);
        $("#editar_albaran_bultos_texto").html(arrayDatosPaletEdicion.length + " Bultos");
        $("#editar_albaran_bultos").val(arrayDatosPaletEdicion.length);
        $("#editar_albaran_bultos").prop("value", arrayDatosPaletEdicion.length);
    }

    $("#editar_albaran_servicio").bind({
        change: function (e) {
            //cogemos el idservicio actual    
            var servicioActual = $(this).val();
            var espalet = false;
            //lo comparamos con el array de servicios.
            for (var i = 0; i < servicios.length; i++) {
                if (servicios[i][0] == servicioActual) {
                    if (servicios[i][4].toUpperCase() == "PALETERIA") {
                        espalet = true;
                    }
                }
            }
            if (!espalet) {
                //pasar todas la variables necesarias.
                var parametros = {
                    'remitente': $("#editar_albaran_remitente").val(),
                    'direccionOrigen': $("#editar_albaran_direccion_origen").val(),
                    'codigoPostalOrigen': $("#editar_albaran_origen").val().split(",")[0],
                    'poblacionOrigen': $("#editar_albaran_origen").val().split(",")[1],
                    'telefonoOrigen': $("#editar_albaran_telefono_origen").val(),
                    'emailOrigen': $("#editar_albaran_email_origen").val(),
                    'destinatario': $("#editar_albaran_destinatario").val(),
                    'direccionDestino': $("#editar_albaran_direccion_destino").val(),
                    'codigoPostalDestino': $("#editar_albaran_destino").val().split(",")[0],
                    'poblacionDestino': $("#editar_albaran_destino").val().split(",")[1],
                    'telefonoDestino': $("#editar_albaran_telefono_destino").val(),
                    'movilDestino': $("#editar_albaran_movil_destino").val(),
                    'emailDestino': $("#editar_albaran_email_destino").val(),
                    'bultos': $("#editar_albaran_bultos").val(),
                    'peso': $("#editar_albaran_peso").val(),
                    'servicio': $(this).val(),
                    'fecha': $("#editar_albaran_fecha").val(),
                    'codigoDepartamento': $("#editar_albaran_departamento").val(),
                    'nombreDepartamento': $("#editar_albaran_dpt").val(),
                    'referencia': $("#editar_albaran_referencia").val(),
                    'rembolso': 0,
                    'anticipo': 0,
                    'valor': $("#editar_albaran_valor").val(),
                    'retorno': 0,
                    'sabado': 0,
                    'portes': 0,
                    'avisoSMS': 0,
                    'avisoEmailDestino': 0,
                    'avisoEmailOrigen': 0,
                    'albaranCliente': 0,
                    'ruta': 1,
                    'idProvincia': $("#editar_albaran_provincia").val(),
                    'aDestino': $("#editar_albaran_agencia").val(),
                    'idZona': $("#editar_albaran_zona").val(),
                    'kilometros': $("#editar_albaran_kms").val(),
                    'albaran': "<?php echo $alb; ?>",
                    'subAlbaran': "<?php echo $subalb; ?>",
                    'observaciones': $("#editar_albaran_observaciones").val(),
                    'descripcionmercancia': $("#editar_albaran_descripcion_envio").val(),
                    'paisDestino': $("#editar_albaran_pais_destino").val()
                };

                //var parametros = {"albaran": numAlbaran};
                $.ajax({
                    data: parametros,
                    url: 'cargar_albaran_editar.php?palet=1',
                    type: 'post',
                    success: function (response) {
                        $("#datos_editar_albaran").html(response);
                        $('body').animate({scrollTop: 0}, 300);
                        $('#ventana_editar_albaran').delay(100);
                        $('#ventana_editar_albaran').fadeIn(300);
                    }
                });
            }
        }
    })
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


    //codigo FRANCISCO
    $(document).ready(function (ee) {
        canalizacion($("#editar_albaran_cp_destino").val(), $("#editar_albaran_poblacion_destino").val(), "canalizacion_final");
        $("#editar_albaran_pais_destino").bind({
            keyup: function (e) {
                console.log("evento key");
                if (e.keyCode != 13) {
                    console.log("no es enter");
                    $("#selectorPaiseseditar_albaran_pais_destino").html("")
                            .css({
                                "position": "absolute",
                                "float": "left",
                                "border": "1px solid #1ac1f0",
                                "width": "calc(100% - 25px)",
                                "background": "white",
                                "margin-top": "29px"
                            })
                            .show();
                    var i = 0;
                    var aciertos = 0;
                    var texto = $(this).val().toUpperCase();
                    while (aciertos < 10 && i < (arrayPaises.length) - 1) {
                        var pais = arrayPaises[i][0];
                        if (pais.indexOf(texto) >= 0) {
                            $("#selectorPaiseseditar_albaran_pais_destino").append("<div style='cursor:pointer; padding: 5px;' id='pais" + i + "' onclick='var e = jQuery.Event(\"keyup\");e.keyCode = 13;$(\"#editar_albaran_pais_destino\").val(\"" + pais + "\").trigger(e); seleccionarPaisEditar(\"" + pais + "\", \"editar_albaran_pais_destino\")'>" + pais + "</div>");
                            $("#pais" + i).hover(
                                    function (e) {
                                        $(this).css({
                                            "background": "#1ac1f0",
                                            "color": "#FFF"
                                        });
                                    },
                                    function (e) {
                                        $(this).css({
                                            "background": "#FFF",
                                            "color": "#636365"
                                        });
                                    });
                            i++;
                            aciertos++;
                        } else {
                            i++;
                        }
                    }
                    if (debug) {
                        console.log(aciertos);
                    }
                    //si no hay aciertos no muestro el div
                    if (aciertos <= 0) {
                        $("#selectorPaiseseditar_albaran_pais_destino").html("")
                                .hide();
                    }
                } else {
                    //capturo todos los elementos que cuelgan de la lista.
                    var elementos = $("#selectorPaiseseditar_albaran_pais_destino").find("div[id^='pais']");
                    //obtengo el numero.
                    var num = elementos.length;
                    if (debug) {
                        console.log(num);
                    }
                    //si solo hay uno y enter  lo pongo
                    if (num == 1) {
                        seleccionarPais(elementos[0].innerText, "editar_albaran_pais_destino");
                        //$("#nuevo_envio_formulario_servicio").focus();
                        consultarServiciosDisponibles($("#editar_albaran_pais_destino").val(), '0', $("#editar_albaran_destino").val().split(",")[0], "editar_albaran_servicio");
                        paisEditarEnvio = $("#editar_albaran_pais_destino").val();
                        console.log(paisEditarEnvio);
                        $("#editar_albaran_pais_destino").blur();
                        //$("#editar_destino_cp").focus();
                    }
                    //si no hay niguno salto al cp.
                    else if (num == 0) {
                        seleccionarPais(elementos[0].innerText, "editar_albaran_pais_destino");
                        //$("#nuevo_envio_formulario_servicio").focus();
                        consultarServiciosDisponibles($("#editar_albaran_pais_destino").val(), '0', $("#editar_albaran_destino").val().split(",")[0], "editar_albaran_servicio");
                        paisEditarEnvio = $("#editar_albaran_pais_destino").val();
                        console.log(paisEditarEnvio);
                        $("#editar_albaran_pais_destino").blur();
                    }
                }
            },
            blur: function (e) {
                if (debug) {
                    console.log(e);
                }
                //este captura si es un click en la lista o fuera.
                if (e.relatedTarget) {
                    $("#selectorPaiseseditar_albaran_pais_destino").html("")
                            .hide();
                    input_out_editar('editar_albaran_pais_destino');
                    console.log("aqui");
                }
            }
        });
    });
    //setInterval(dimeFoco, 2000);
    function dimeFoco() {
        $("*").each(function (index, el) {
            if ($(el).is(":focus")) {
                $(el).css({
                    "background-color": "yellow",
                    "font-size": "22pt"
                });
            } else {
                $(el).css({
                    "background-color": "gray",
                    "font-size": "8pt"
                });
            }
        });
        console.log("FOCO SEÑALADO");
    }
    //formulario wizard
    //falta cambiar nombres
    $("#editar_albaran_referencia, #editar_albaran_direccion_destino, #editar_albaran_departamento_nombre, #editar_albaran_cp_destino, #editar_albaran_servicio, #editar_albaran_peso_total, #editar_albaran_anticipo, #editar_albaran_retorno, #editar_albaran_reembolso, #editar_albaran_aviso_sms, #editar_albaran_sabado, #editar_albaran_portes_debidos, #editar_albaran_aviso_email_destino, #editar_albaran_aviso_email_origen, #editar_albaran_trampilla, #editar_albaran_cita_previa, #editar_albaran_despaletizar").bind({
        change: function (e) {
            canalizacion($("#editar_albaran_cp_destino").val(), $("#editar_albaran_poblacion_destino").val(), "canalizacion_final");
        }
    });
    function seleccionarPaisEditar(nombrePais, idTextbox) {
        var id = "selectorPaises" + idTextbox;
        $("#" + idTextbox).val(nombrePais.toUpperCase());
        $("#" + id).hide();
        //SI EL PAIS NO ES ESPAÑA O PORTUGAL O ANDORRA NO CANALIZAR Y PERMITIR LA EDICION DEL CAMPO POBLACION
        if (nombrePais.toUpperCase() == "ESPAÑA" || nombrePais.toUpperCase() == "PORTUGAL" || nombrePais.toUpperCase() == "ANDORRA") {
            //lo bloque y permito canalizar
            $("#nuevo_destino_poblacion").attr("readonly", "readonly");
            $("#editar_destino_poblacion").attr("readonly", "readonly");
            $("#nuevo_envio_formulario_poblacion_destino").attr("readonly", "readonly");
            permiteCanlizar = true
            tachaServicios(nuevoEnvioIdRuta);
        } else {
            //puede escribir y no canaliza
            $("#nuevo_destino_poblacion").removeAttr("readonly");
            $("#editar_destino_poblacion").removeAttr("readonly");
            $("#nuevo_envio_formulario_poblacion_destino").removeAttr("readonly");
            permiteCanlizar = false;
            tachaServicios("internacional");
        }
        $("#editar_albaran_pais_destino_texto").html("Pais: " + nombrePais.toUpperCase());
        $("#editar_albaran_servicio").focus();
        consultarServiciosDisponibles($("#editar_albaran_pais_destino").val(), '0', $("#editar_albaran_destino").val().split(",")[0], "editar_albaran_servicio");
        paisEditarEnvio = $("#editar_albaran_pais_destino").val();
        console.log(paisEditarEnvio);
        $("#editar_albaran_pais_destino").blur();
    }
</script>