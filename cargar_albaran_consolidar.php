<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
?>

<style>
    .consolidar {
        float: left;
        font-size: 12px;
        color: #636365;
    }

    .consolidar:hover {
        color: #1ac1f0;
        cursor: pointer;
    }

    .consolidar_error {
        color: #ea7777;

    }
</style>

<script>
    $(function() {
        $("#consolidar_albaran_fecha").datepicker({
            closeText: 'Cerrar',
            prevText: '&#x3c;Ant',
            nextText: 'Sig&#x3e;',
            currentText: 'Hoy',
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
            ],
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

    function div_over(id) {
        document.getElementById(id + '_editar').style.display = 'block';
    }

    function div_out(id) {
        document.getElementById(id + '_editar').style.display = 'none';
    }

    function div_click(id) {
        document.getElementById(id + '_editar').style.display = 'none';
        document.getElementById(id + '_texto').style.display = 'none';
        document.getElementById(id).style.display = 'block';
        document.getElementById(id).focus();
    }

    function input_out(id) {
        var value = document.getElementById(id).value.trim();

        if (id == "consolidar_albaran_remitente") {
            value = "Remitente: " + value;
        } else if (id == "consolidar_albaran_direccion_origen") {
            if (value == "") {
                value = "Dirección: ";
            }
        } else if (id == "consolidar_albaran_origen") {
            value = document.getElementById('consolidar_albaran_cp_origen').value + ", " + document.getElementById('consolidar_albaran_poblacion_origen').value;
            if (value == ", ") {
                value = "Origen: ";
            }
        } else if (id == "consolidar_albaran_destino") {
            value = document.getElementById('consolidar_albaran_cp_destino').value + ", " + document.getElementById('consolidar_albaran_poblacion_destino').value;
            if (document.getElementById('consolidar_albaran_provincia').value.trim().length == 0 || document.getElementById('consolidar_albaran_agencia').value.trim().length == 0 || document.getElementById('consolidar_albaran_zona').value.trim().length == 0) {
                document.getElementById('consolidar_albaran_destino_texto').classList.add('consolidar_error');
            } else {
                document.getElementById('consolidar_albaran_destino_texto').classList.remove('consolidar_error');
            }

            if (value == ", ") {
                value = "Destino: ";
                document.getElementById('consolidar_albaran_destino_texto').classList.add('consolidar_error');
            }
        } else if (id == "consolidar_albaran_telefono_origen") {
            value = "Teléfono: " + value;
        } else if (id == "consolidar_albaran_email_origen") {
            value = "Email: " + value;
        } else if (id == "consolidar_albaran_destinatario") {
            value = "Destinatario: " + value;
            if (value == "Destinatario: ") {
                document.getElementById('consolidar_albaran_destinatario_texto').classList.add('consolidar_error');
            } else {
                document.getElementById('consolidar_albaran_destinatario_texto').classList.remove('consolidar_error');
            }
        } else if (id == "consolidar_albaran_direccion_destino") {
            if (value == "") {
                value = "Dirección: ";
            }

            if (value == "Dirección: ") {
                document.getElementById('consolidar_albaran_direccion_destino_texto').classList.add('consolidar_error');
            } else {
                document.getElementById('consolidar_albaran_direccion_destino_texto').classList.remove('consolidar_error');
            }
        } else if (id == "consolidar_albaran_telefono_destino") {
            value = "Teléfono: " + value;
        } else if (id == "consolidar_albaran_movil_destino") {
            value = "Móvil: " + value;
        } else if (id == "consolidar_albaran_email_destino") {
            value = "Email: " + value;
        } else if (id == "consolidar_albaran_observaciones") {
            value = "Observaciones: " + value;
        } else if (id == "consolidar_albaran_bultos") {
            value = value + " Bultos";
            document.getElementById('consolidar_albaran_bultos_texto').classList.remove('consolidar_error');
        } else if (id == "consolidar_albaran_peso") {
            value = value + " kg";
            document.getElementById('consolidar_albaran_peso_texto').classList.remove('consolidar_error');
        } else if (id == "consolidar_albaran_fecha") {
            value = "Fecha: " + value;
            document.getElementById('consolidar_albaran_fecha_texto').classList.remove('consolidar_error');
        } else if (id == "consolidar_albaran_dpt") {
            value = "Departamento: " + document.getElementById('consolidar_albaran_departamento').value + " - " + value;
            document.getElementById('consolidar_albaran_dpt_texto').classList.remove('consolidar_error');
        } else if (id == "consolidar_albaran_referencia") {
            value = "Referencia: " + value;
            document.getElementById('consolidar_albaran_referencia_texto').classList.remove('consolidar_error');
        } else if (id == "consolidar_albaran_reembolso") {
            value = "Reembolso: " + value + "€";
            document.getElementById('consolidar_albaran_reembolso_texto').classList.remove('consolidar_error');
        } else if (id == "consolidar_albaran_anticipo") {
            value = "Anticipo: " + value + "€";
        } else if (id == "consolidar_albaran_valor") {
            value = "Valor: " + value + "€";
        } else if (id == "consolidar_albaran_servicio") {
            var combo = document.getElementById(id);
            value = combo.options[combo.selectedIndex].text;
            document.getElementById('consolidar_albaran_servicio_texto').classList.remove('consolidar_error');
        } else if (id == "consolidar_albaran_descripcion_envio") {
            value = "Descripción: " + value;
        } else if (id == "consolidar_albaran_pais_destino") {
            value = "Pais: " + value;
        }

        document.getElementById(id + '_texto').innerHTML = value;
        document.getElementById(id + '_texto').style.display = 'block';
        document.getElementById(id).style.display = 'none';
    }

    function comprobar_datos_consolidar_albaran(remitente, destinatario, cpDestino, poblacion, direccion) {
        var error = "";

        if ($("#consolidar_albaran_valor").val() > 0 && $("#consolidar_albaran_descripcion_envio").val().trim().length == 0) {
            error = error + "Con un valor designado, debe escribir una descripción.\n";
        }

        if (remitente.trim().length == 0 || destinatario.trim().length == 0 || cpDestino.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0) {
            error = error + "Debe rellenar un remitente, destinatario, código postal, población y dirección de destino.\n";
        } else {
            if (document.getElementById('consolidar_albaran_provincia').value.trim().length == 0 || document.getElementById('consolidar_albaran_agencia').value.trim().length == 0 || document.getElementById('consolidar_albaran_zona').value.trim().length == 0) {
                if (!permiteCanlizar) {
                    //nada
                } else {
                    error = error + "El envío no ha podido ser enrutado correctamente, por favor, vuelva a introducir el código postal e indique la población correctamente.\n";
                }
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
                        if (canalizaciones[i][0].toUpperCase() == idPoblacion.toUpperCase() && canalizaciones[i][2].toUpperCase() == document.getElementById('consolidar_albaran_agencia').value.toUpperCase()) {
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
            var referencia = document.getElementById('consolidar_albaran_referencia').value;

            //SI TIENE REFERENCIA UNICA COMPRUEBO QUE NO EXISTA 
            if (referenciaUnica == "S") {
                var parametros = {
                    "referencia": referencia
                };

                $.ajax({
                    data: parametros,
                    url: 'comprobar_referencia_unica.php',
                    type: 'post',
                    success: function(response) {
                        errorReferencia = response[0];
                        var albResponse = response[1];
                        var subalbResponse = response[2];

                        var alb = document.getElementById('consolidar_albaran_albaran').value;
                        var subalb = document.getElementById('consolidar_albaran_subAlbaran').value;

                        if (errorReferencia == false || (errorReferencia == true && alb == albResponse && subalb == subalbResponse)) {
                            grabar_consolidar_albaran(document.getElementById('consolidar_albaran_remitente').value, document.getElementById('consolidar_albaran_cp_origen').value, document.getElementById('consolidar_albaran_poblacion_origen').value, document.getElementById('consolidar_albaran_direccion_origen').value, document.getElementById('consolidar_albaran_telefono_origen').value, document.getElementById('consolidar_albaran_email_origen').value, document.getElementById('consolidar_albaran_destinatario').value, document.getElementById('consolidar_albaran_cp_destino').value, document.getElementById('consolidar_albaran_poblacion_destino').value, document.getElementById('consolidar_albaran_direccion_destino').value, document.getElementById('consolidar_albaran_telefono_destino').value, document.getElementById('consolidar_albaran_movil_destino').value, document.getElementById('consolidar_albaran_email_destino').value, document.getElementById('consolidar_albaran_observaciones').value, document.getElementById('consolidar_albaran_servicio').value, document.getElementById('consolidar_albaran_fecha').value, document.getElementById('consolidar_albaran_departamento').value, document.getElementById('consolidar_albaran_referencia').value, document.getElementById('consolidar_albaran_reembolso').value, document.getElementById('consolidar_albaran_anticipo').value, document.getElementById('consolidar_albaran_valor').value, document.getElementById('consolidar_albaran_retorno').checked, document.getElementById('consolidar_albaran_sabado').checked, document.getElementById('consolidar_albaran_portes_debidos').checked, document.getElementById('consolidar_albaran_aviso_sms').checked, document.getElementById('consolidar_albaran_aviso_email_destino').checked, document.getElementById('consolidar_albaran_aviso_email_origen').checked, document.getElementById('consolidar_albaran_albaran_cliente').checked, document.getElementById('consolidar_albaran_gestion_origen').checked, document.getElementById('consolidar_albaran_gestion_destino').checked, document.getElementById('consolidar_albaran_ruta').value, document.getElementById('consolidar_albaran_provincia').value, document.getElementById('consolidar_albaran_agencia').value, document.getElementById('consolidar_albaran_zona').value, document.getElementById('consolidar_albaran_kms').value, document.getElementById('consolidar_albaran_bultos').value, document.getElementById('consolidar_albaran_peso').value, document.getElementById('consolidar_albaran_albaran').value, document.getElementById('consolidar_albaran_subAlbaran').value, document.getElementById('consolidar_albaran_origen_trafico').value, $("#consolidar_albaran_descripcion_envio").val(), $("#consolidar_albaran_pais_destino").val());
                        } else {
                            Swal.fire({
                                text: "La referencia indicada ya se utilizó en un envío anterior"
                            });
                        }
                    },
                    dataType: "json"
                });
            } else {
                grabar_consolidar_albaran(document.getElementById('consolidar_albaran_remitente').value, document.getElementById('consolidar_albaran_cp_origen').value, document.getElementById('consolidar_albaran_poblacion_origen').value, document.getElementById('consolidar_albaran_direccion_origen').value, document.getElementById('consolidar_albaran_telefono_origen').value, document.getElementById('consolidar_albaran_email_origen').value, document.getElementById('consolidar_albaran_destinatario').value, document.getElementById('consolidar_albaran_cp_destino').value, document.getElementById('consolidar_albaran_poblacion_destino').value, document.getElementById('consolidar_albaran_direccion_destino').value, document.getElementById('consolidar_albaran_telefono_destino').value, document.getElementById('consolidar_albaran_movil_destino').value, document.getElementById('consolidar_albaran_email_destino').value, document.getElementById('consolidar_albaran_observaciones').value, document.getElementById('consolidar_albaran_servicio').value, document.getElementById('consolidar_albaran_fecha').value, document.getElementById('consolidar_albaran_departamento').value, document.getElementById('consolidar_albaran_referencia').value, document.getElementById('consolidar_albaran_reembolso').value, document.getElementById('consolidar_albaran_anticipo').value, document.getElementById('consolidar_albaran_valor').value, document.getElementById('consolidar_albaran_retorno').checked, document.getElementById('consolidar_albaran_sabado').checked, document.getElementById('consolidar_albaran_portes_debidos').checked, document.getElementById('consolidar_albaran_aviso_sms').checked, document.getElementById('consolidar_albaran_aviso_email_destino').checked, document.getElementById('consolidar_albaran_aviso_email_origen').checked, document.getElementById('consolidar_albaran_albaran_cliente').checked, document.getElementById('consolidar_albaran_gestion_origen').checked, document.getElementById('consolidar_albaran_gestion_destino').checked, document.getElementById('consolidar_albaran_ruta').value, document.getElementById('consolidar_albaran_provincia').value, document.getElementById('consolidar_albaran_agencia').value, document.getElementById('consolidar_albaran_zona').value, document.getElementById('consolidar_albaran_kms').value, document.getElementById('consolidar_albaran_bultos').value, document.getElementById('consolidar_albaran_peso').value, document.getElementById('consolidar_albaran_albaran').value, document.getElementById('consolidar_albaran_subAlbaran').value, document.getElementById('consolidar_albaran_origen_trafico').value, $("#consolidar_albaran_descripcion_envio").val(), $("#consolidar_albaran_pais_destino").val());
            }
        } else {
            Swal.fire({
                text: error
            });
        }
    }

    function grabar_consolidar_albaran(remitente, cpOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, destinatario, cpDestino, poblacionDestino, direccionDestino, telefonoDestino, movilDestino, emailDestino, observaciones, servicio, fecha, departamento, referencia, reembolso, anticipo, valor, retorno, sabado, portesDebidos, avisoSms, avisoEmailDestino, avisoEmailOrigen, albaranCliente, gestionOrigen, gestionDestino, ruta, provincia, agencia, zona, kms, bultos, peso, albaran, subAlbaran, idOrigen, descEnvio, pais) {
        $('#cargando').fadeIn(100);
        var albaranAgrupar = "";

        //COMPRUEBO SI EL CLIENTE TIENE AGRUPACION
        if (agrupacion == "S") {
            var parametros = {
                "destinatario": destinatario,
                "cpDestino": cpDestino,
                "poblacionDestino": poblacionDestino,
                "direccionDestino": direccionDestino,
                "fecha": fecha,
                "servicio": servicio
            };

            $.ajax({
                data: parametros,
                url: 'comprobar_agrupar_envio.php',
                type: 'post',
                success: function(response) {
                    if (response[0] == true) {
                        if (confirm('¿Existe un envío con el mismo destino, desea agruparlo?')) {
                            albaranAgrupar = response[1];
                        }
                    }
                },
                dataType: "json"
            });
        }

        if (albaranAgrupar == "") {
            //COMPRUEBO SI TIENE UNA LLAMADA DE TRAFICO
            var parametros = {
                "servicio": servicio,
                "fecha": fecha,
                "idOrigen": idOrigen
            };

            $.ajax({
                data: parametros,
                url: 'comprobar_llamada.php',
                type: 'post',
                success: function(response) {
                    if (response[0] == false) {
                        var html = "";
                        var horarios = response[1];
                        html = '<select class="select" name="nueva_llamada_horario"  id="nueva_llamada_horario" style="float:left; width:399px;">';
                        for (i = 0; i < horarios.length; i++) {
                            html = html + '<option style="background:#1ac1f0; color:#FFF;" value="' + horarios[i][0] + ' ' + horarios[i][1] + '">' + horarios[i][0] + ' - ' + horarios[i][1] + '</option>';
                        }
                        html = html + '</select>';
                        document.getElementById('nueva_llamada_horarios').innerHTML = html;
                        document.getElementById('nueva_llamada_origen').value = 'consolidar_envio';
                        $('#cargando').fadeOut(100);
                        $('#ventana_consolidar_albaran').fadeOut(300);
                        $('#ventana_nueva_llamada').delay(300);
                        $('#ventana_nueva_llamada').fadeIn(300);
                    } else {
                        var idt = response[1];
                        var parametros = {
                            "cp": cpDestino,
                            "pais": pais
                        };
                        $.ajax({
                            data: parametros,
                            url: 'consulta_restricciones_coronavirus.php',
                            type: 'post',
                            async: false,
                            success: function(response) {
                                if (response == "exisite") {
                                    //error = "Ante la actual situación provocada por el brote de COVID-19 y siguiendo los consejos de las autoridades sanitarias, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                                    error = "Ante la actual situación meteorologica, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                                    virus = true;
                                    //alert(error);
                                    $('#cargando').fadeOut(100);
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Advertencia',
                                        text: error
                                    });
                                } else {
                                    var parametros = {
                                        "remitente": remitente,
                                        "cpOrigen": cpOrigen,
                                        "poblacionOrigen": poblacionOrigen,
                                        "direccionOrigen": direccionOrigen,
                                        "telefonoOrigen": telefonoOrigen,
                                        "emailOrigen": emailOrigen,
                                        "destinatario": destinatario,
                                        "cpDestino": cpDestino,
                                        "poblacionDestino": poblacionDestino,
                                        "direccionDestino": direccionDestino,
                                        "telefonoDestino": telefonoDestino,
                                        "movilDestino": movilDestino,
                                        "emailDestino": emailDestino,
                                        "observaciones": observaciones,
                                        "servicio": servicio,
                                        "fecha": fecha,
                                        "departamento": departamento,
                                        "referencia": referencia,
                                        "reembolso": reembolso,
                                        "anticipo": anticipo,
                                        "valor": valor,
                                        "retorno": retorno,
                                        "sabado": sabado,
                                        "portesDebidos": portesDebidos,
                                        "avisoSms": avisoSms,
                                        "avisoEmailOrigen": avisoEmailOrigen,
                                        "avisoEmailDestino": avisoEmailDestino,
                                        "albaranCliente": albaranCliente,
                                        "gestionOrigen": gestionOrigen,
                                        "gestionDestino": gestionDestino,
                                        "idRuta": ruta,
                                        "idProvincia": provincia,
                                        "idAgencia": agencia,
                                        "idZona": zona,
                                        "kms": kms,
                                        "bultos": bultos,
                                        "peso": peso,
                                        "albaran": albaran,
                                        "subAlbaran": subAlbaran,
                                        "idTrafico": idt,
                                        "descEnvio": descEnvio,
                                        "pais": pais
                                    };
                                    $.ajax({
                                        data: parametros,
                                        url: 'consolidar_albaran.php',
                                        type: 'post',
                                        success: function(response) {
                                            imprimir_etiqueta(response);
                                            $('#cargando').fadeOut(100);
                                            cargar_albaranes_consolidar();
                                            cargar_trafico();
                                            cargar_albaranes();
                                            $('#ventana_consolidar_albaran').fadeOut(300);
                                            $('#sombra').delay(300);
                                            $('#sombra').fadeOut(100);
                                        }
                                    });
                                }
                            }
                        });
                    }
                },
                dataType: "json"
            });
        } else {
            var parametros = {
                "reembolso": reembolso,
                "albaranAgrupar": albaranAgrupar,
                "bultos": bultos,
                "peso": peso,
                "albaran": albaran,
                "subAlbaran": subAlbaran
            };

            $.ajax({
                data: parametros,
                url: 'agrupar_consolidar_albaran.php',
                type: 'post',
                success: function(response) {
                    $('#cargando').fadeOut(100);
                    cargar_albaranes_consolidar();
                    cargar_trafico();
                    cargar_albaranes();
                    $('#ventana_consolidar_albaran').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);
                }
            });
        }
    }
</script>

<?php
$idCliente = $_SESSION["idCliente"];
$servicios = $_SESSION["servicios"];
$albaran = $_POST["albaran"];
$alb = substr($albaran, 0, 7);
$subalb = substr($albaran, 7, 3);

$consulta = "SELECT ae.error, ae.remitente, ae.direccionOrigen, ae.codigoPostalOrigen, ae.poblacionOrigen, ae.telefonoOrigen, ae.emailOrigen, ae.destinatario, ae.direccionDestino, ae.codigoPostalDestino, ae.poblacionDestino, ae.telefonoDestino, ae.movilDestino, ae.emailDestino, ae.bultos, ae.peso, ae.servicio, ae.fecha, ae.codigoDepartamento, d.nombre, ae.referencia, ae.rembolso, 0, 0, ae.retorno, ae.sabado, ae.portes, ae.avisoSMS, ae.avisoEmailDestino, ae.avisoEmailOrigen, ae.albaranCliente, ae.ruta, ae.idProvincia, ae.aDestino, ae.idZona, ae.kilometros, ae.albaran, ae.subAlbaran, ae.observaciones, ae.idOrigen, ae.pais, ae.descripcionmercancia FROM albaraneserror ae LEFT JOIN departamentos d ON d.codigo=ae.codigoDepartamento AND d.idCliente=ae.idCliente WHERE ae.albaran='$alb' AND ae.subAlbaran='$subalb'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $dia = substr($pos[17], 8, 2);
    $mes = substr($pos[17], 5, 2);
    $ano = substr($pos[17], 0, 4);
    $fecha = $dia . "/" . $mes . "/" . $ano;

    if ($pos[24] == "S") {
?>
        <script>
            document.getElementById('consolidar_albaran_retorno').checked = true;
        </script>
    <?php
    }

    if ($pos[25] == "S") {
    ?>
        <script>
            document.getElementById('consolidar_albaran_sabado').checked = true;
        </script>
    <?php
    }

    if ($pos[26] == "D") {
    ?>
        <script>
            document.getElementById('consolidar_albaran_portes_debidos').checked = true;
        </script>
    <?php
    }

    if ($pos[27] == "S") {
    ?>
        <script>
            document.getElementById('consolidar_albaran_aviso_sms').checked = true;
        </script>
    <?php
    }

    if ($pos[28] == "S") {
    ?>
        <script>
            document.getElementById('consolidar_albaran_aviso_email_destino').checked = true;
        </script>
    <?php
    }

    if ($pos[29] == "S") {
    ?>
        <script>
            document.getElementById('consolidar_albaran_aviso_email_origen').checked = true;
        </script>
    <?php
    }

    if ($pos[30] == "S") {
    ?>
        <script>
            document.getElementById('consolidar_albaran_albaran_cliente').checked = true;
        </script>
    <?php
    }

    if (strpos($pos['error'], "El departamento") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_dpt_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "La fecha del envío es anterior a la actual") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_fecha_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "No puede grabar envíos con fecha Sabado o Domingo") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_fecha_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "No puede grabar envíos a partir de las") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_fecha_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "Tipo de Servicio inexistente") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_servicio_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "El campo bultos debe de ser numerico") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_bultos_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "El albaran debe de tener minimo 1 bulto") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_bultos_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "El campo peso debe de ser numerico") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_peso_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "El campo reembolso debe de ser numerico") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_reembolso_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "Debe de indicar un destinatario") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_destinatario_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "Debe de indicar una direccion de destino") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_direccion_destino_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "Codigo Postal Incorrecto") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_destino_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "No se encuentra la agencia de destino para la ruta") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_destino_texto').classList.add('consolidar_error');
        </script>
    <?php
    }

    if (strpos($pos['error'], "La referencia") !== false) {
    ?>
        <script>
            document.getElementById('consolidar_albaran_destino_texto').classList.add('consolidar_error');
        </script>
    <?php
    }
    ?>
    <script>
        var descripcionmercancia = "<?php echo $pos[41]; ?>";
        var paisConsolidarEnvio = "<?php echo $pos[40]; ?>";
    </script>

    <input class="input" type="hidden" name="consolidar_albaran_albaran" id="consolidar_albaran_albaran" value="<?php echo $pos[36]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_subAlbaran" id="consolidar_albaran_subAlbaran" value="<?php echo $pos[37]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_cp_origen" id="consolidar_albaran_cp_origen" value="<?php echo $pos[3]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_poblacion_origen" id="consolidar_albaran_poblacion_origen" value="<?php echo $pos[4]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_cp_destino" id="consolidar_albaran_cp_destino" value="<?php echo $pos[9]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_poblacion_destino" id="consolidar_albaran_poblacion_destino" value="<?php echo $pos[10]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_departamento" id="consolidar_albaran_departamento" value="<?php echo $pos[18]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_ruta" id="consolidar_albaran_ruta" value="<?php echo $pos[31]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_provincia" id="consolidar_albaran_provincia" value="<?php echo $pos[32]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_agencia" id="consolidar_albaran_agencia" value="<?php echo $pos[33]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_zona" id="consolidar_albaran_zona" value="<?php echo $pos[34]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_kms" id="consolidar_albaran_kms" value="<?php echo $pos[35]; ?>" />
    <input class="input" type="hidden" name="consolidar_albaran_830" id="consolidar_albaran_830" value="0" />
    <input class="input" type="hidden" name="consolidar_albaran_origen_trafico" id="consolidar_albaran_origen_trafico" value="<?php echo $pos[39]; ?>" />
    <input class="input" type="hidden" name="hidden_consolidar_albaran_pais_destino" id="hidden_consolidar_albaran_pais_destino" value="<?php echo $pos[40]; ?>" />

    <div style="float:left; width:100%;">
        <div style="float:left; width:252px; margin-bottom:11px;">
            <div style="float:left"><img src="img/remitente.png" width="18" height="18" /></div>
            <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'; margin-top:2px;">Remitente</div>
        </div>

        <div style="float:left; width:252px; margin-left:20px; margin-bottom:13px;">
            <div style="float:left"><img src="img/resumen_destino.png" width="19" height="15" /></div>
            <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'">Destino</div>
        </div>

        <div style="float:left; width:252px;">
            <div style="float:left; width:100%;">
                <div class="consolidar" id="consolidar_albaran_remitente_texto" onclick="div_click('consolidar_albaran_remitente')" onmouseover="div_over('consolidar_albaran_remitente')" onmouseout="div_out('consolidar_albaran_remitente')">Remitente: <?php echo $pos[1]; ?></div>
                <div id="consolidar_albaran_remitente_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="consolidar_albaran_remitente" id="consolidar_albaran_remitente" placeholder="Remitente" style="width:220px; float:left; display:none" value="<?php echo $pos[1]; ?>" onblur="input_out('consolidar_albaran_remitente')" />
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_direccion_origen_texto" onclick="div_click('consolidar_albaran_direccion_origen')" onmouseover="div_over('consolidar_albaran_direccion_origen')" onmouseout="div_out('consolidar_albaran_direccion_origen')"><?php echo $pos[2]; ?></div>
                <div id="consolidar_albaran_direccion_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="consolidar_albaran_direccion_origen" id="consolidar_albaran_direccion_origen" placeholder="Dirección" style="width:220px; float:left; display:none" value="<?php echo $pos[2]; ?>" onblur="input_out('consolidar_albaran_direccion_origen')" />
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_origen_texto" onclick="div_click('consolidar_albaran_origen')" onmouseover="div_over('consolidar_albaran_origen')" onmouseout="div_out('consolidar_albaran_origen')"><?php echo $pos[3] . ", " . $pos[4]; ?></div>
                <div id="consolidar_albaran_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input_buscar" type="text" name="consolidar_albaran_origen" id="consolidar_albaran_origen" placeholder="Origen" style="width:220px; float:left; display:none" value="<?php echo $pos[3] . ", " . $pos[4]; ?>" onkeyup="if (event.keyCode == 8) {
                            document.getElementById('consolidar_albaran_poblacion_origen').value = '';
                            buscar_poblacion_nuevo_envio(this.value, 'listado_consolidar_buscar_origen');
                        } else if (event.keyCode == 13) {
                            seleccionar_poblacion_intro(this.value, 'listado_consolidar_buscar_origen')
                        } else {
                            buscar_poblacion_nuevo_envio(this.value, 'listado_consolidar_buscar_origen')
                        }" onblur="if (document.getElementById('consolidar_albaran_cp_origen').value == '' || document.getElementById('consolidar_albaran_poblacion_origen').value == '') {
                                    document.getElementById('consolidar_albaran_cp_origen').value = '';
                                    document.getElementById('consolidar_albaran_poblacion_origen').value = '';
                                }
                                input_out('consolidar_albaran_origen');" />
                <div id="listado_consolidar_buscar_origen" class="listado_busquedas" style="float:left; width: 240px; margin-top: 30px;"></div>
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_telefono_origen_texto" onclick="div_click('consolidar_albaran_telefono_origen')" onmouseover="div_over('consolidar_albaran_telefono_origen')" onmouseout="div_out('consolidar_albaran_telefono_origen')">Teléfono: <?php echo $pos[5]; ?></div>
                <div id="consolidar_albaran_telefono_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="consolidar_albaran_telefono_origen" id="consolidar_albaran_telefono_origen" placeholder="Teléfono" style="width:220px; float:left; display:none" value="<?php echo $pos[5]; ?>" onblur="input_out('consolidar_albaran_telefono_origen')" />
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_email_origen_texto" onclick="div_click('consolidar_albaran_email_origen')" onmouseover="div_over('consolidar_albaran_email_origen')" onmouseout="div_out('consolidar_albaran_email_origen')">Email: <?php echo $pos[6]; ?></div>
                <div id="consolidar_albaran_email_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="consolidar_albaran_email_origen" id="consolidar_albaran_email_origen" placeholder="Email" style="width:220px; float:left; display:none" value="<?php echo $pos[6]; ?>" onblur="input_out('consolidar_albaran_email_origen')" />
            </div>
        </div>

        <div style="float:left; width:252px; margin-left:20px;">
            <div style="float:left; width:100%;">
                <div class="consolidar" id="consolidar_albaran_destinatario_texto" onclick="div_click('consolidar_albaran_destinatario')" onmouseover="div_over('consolidar_albaran_destinatario')" onmouseout="div_out('consolidar_albaran_destinatario')">Destinatario: <?php echo $pos[7]; ?></div>
                <div id="consolidar_albaran_destinatario_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="consolidar_albaran_destinatario" id="consolidar_albaran_destinatario" placeholder="Destinatario" style="width:220px; float:left; display:none" value="<?php echo $pos[7]; ?>" onblur="input_out('consolidar_albaran_destinatario')" />
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_direccion_destino_texto" onclick="div_click('consolidar_albaran_direccion_destino')" onmouseover="div_over('consolidar_albaran_direccion_destino')" onmouseout="div_out('consolidar_albaran_direccion_destino')"><?php echo $pos[8]; ?></div>
                <div id="consolidar_albaran_direccion_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="consolidar_albaran_direccion_destino" id="consolidar_albaran_direccion_destino" placeholder="Dirección" style="width:220px; float:left; display:none" value="<?php echo $pos[8]; ?>" onblur="input_out('consolidar_albaran_direccion_destino')" />
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_destino_texto" onclick="div_click('consolidar_albaran_destino')" onmouseover="div_over('consolidar_albaran_destino')" onmouseout="div_out('consolidar_albaran_destino')"><?php echo $pos[9] . ", " . $pos[10]; ?></div>
                <div id="consolidar_albaran_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input_buscar" type="text" name="consolidar_albaran_destino" id="consolidar_albaran_destino" placeholder="Destino" style="width:220px; float:left; display:none" value="<?php echo $pos[9] . ", " . $pos[10]; ?>" onkeyup="if (event.keyCode == 8) {
                                   document.getElementById('consolidar_albaran_poblacion_destino').value = '';
                                   buscar_poblacion_nuevo_envio(this.value, 'listado_consolidar_buscar_destino');
                               } else if (event.keyCode == 13) {
                                   if (!permiteCanlizar) {
                                       var valores = $('#consolidar_albaran_destino').val().split(',');
                                       $('#consolidar_albaran_cp_destino').val(valores[0]);
                                       $('#consolidar_albaran_poblacion_destino').val(valores[1]);
                                       input_out('consolidar_albaran_destino');
                                   } else {
                                       seleccionar_poblacion_intro(this.value, 'listado_consolidar_buscar_destino');
                                   }
                               } else {
                                   buscar_poblacion_nuevo_envio(this.value, 'listado_consolidar_buscar_destino')
                               }" onblur="
                               if (!permiteCanlizar) {
                                   var valores = $('#consolidar_albaran_destino').val().split(',');
                                   $('#consolidar_albaran_cp_destino').val(valores[0]);
                                   $('#consolidar_albaran_poblacion_destino').val(valores[1]);
                               } else {
                                   if (document.getElementById('consolidar_albaran_cp_destino').value == '' || document.getElementById('consolidar_albaran_poblacion_destino').value == '') {
                                       document.getElementById('consolidar_albaran_cp_destino').value = '';
                                       document.getElementById('consolidar_albaran_poblacion_destino').value = '';
                                   }
                               }
                               input_out('consolidar_albaran_destino');" />

                <div id="listado_consolidar_buscar_destino" class="listado_busquedas" style="float:left; width: 240px; margin-top: 30px;"></div>
            </div>

            <div style="float:left; width:100%; margin-top:10px;text-transform: uppercase;">
                <div class="consolidar" style="text-transform: capitalize;" id="consolidar_albaran_pais_destino_texto" onclick="div_click('consolidar_albaran_pais_destino')" onmouseover="div_over('consolidar_albaran_pais_destino')" onmouseout="div_out('consolidar_albaran_pais_destino')">Pais: <?php echo $pos[40]; ?></div>
                <div id="consolidar_albaran_pais_destino_editar" style="float:left; margin-left:10px; display:none;text-transform: capitalize;">
                    <img src="img/editar2.png" width="14" height="14" />
                </div>

                <input class="input" type="text" name="consolidar_albaran_pais_destino" id="consolidar_albaran_pais_destino" placeholder="Pais" style="width:220px; float:left; display:none;text-transform: capitalize;" value="<?php echo $pos[40]; ?>" onblur="input_out('consolidar_albaran_pais_destino')" onkeydown="
                        if (event.which == 13) {
                            var e = jQuery.Event('keyup');
                            e.keyCode = 13;
                            $('#consolidar_albaran_pais_destino').trigger(e);

                        }" />

                <div id="selectorPaisesconsolidar_albaran_pais_destino"></div>
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_telefono_destino_texto" onclick="div_click('consolidar_albaran_telefono_destino')" onmouseover="div_over('consolidar_albaran_telefono_destino')" onmouseout="div_out('consolidar_albaran_telefono_destino')">Teléfono: <?php echo $pos[11]; ?></div>
                <div id="consolidar_albaran_telefono_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="consolidar_albaran_telefono_destino" id="consolidar_albaran_telefono_destino" placeholder="Teléfono" style="width:220px; float:left; display:none" value="<?php echo $pos[11]; ?>" onblur="input_out('consolidar_albaran_telefono_destino')" />
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_movil_destino_texto" onclick="div_click('consolidar_albaran_movil_destino')" onmouseover="div_over('consolidar_albaran_movil_destino')" onmouseout="div_out('consolidar_albaran_movil_destino')">Móvil: <?php echo $pos[12]; ?></div>
                <div id="consolidar_albaran_movil_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="consolidar_albaran_movil_destino" id="consolidar_albaran_movil_destino" placeholder="Móvil" style="width:220px; float:left; display:none" value="<?php echo $pos[12]; ?>" onblur="input_out('consolidar_albaran_movil_destino')" />
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_email_destino_texto" onclick="div_click('consolidar_albaran_email_destino')" onmouseover="div_over('consolidar_albaran_email_destino')" onmouseout="div_out('consolidar_albaran_email_destino')">Email: <?php echo $pos[13]; ?></div>
                <div id="consolidar_albaran_email_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="consolidar_albaran_email_destino" id="consolidar_albaran_email_destino" placeholder="Email" style="width:220px; float:left; display:none" value="<?php echo $pos[13]; ?>" onblur="input_out('consolidar_albaran_email_destino')" />
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_observaciones_texto" onclick="div_click('consolidar_albaran_observaciones')" onmouseover="div_over('consolidar_albaran_observaciones')" onmouseout="div_out('consolidar_albaran_observaciones')">Observaciones: <?php echo $pos[38]; ?></div>
                <div id="consolidar_albaran_observaciones_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="consolidar_albaran_observaciones" id="consolidar_albaran_observaciones" placeholder="Observaciones" style="width:220px; float:left; display:none" value="<?php echo $pos[38]; ?>" onblur="input_out('consolidar_albaran_observaciones')" />
            </div>
        </div>

        <div style="float:left; border: 1px solid #A9A9AB; width:100%; margin-top:25px; margin-bottom:35px;"></div>
        <div style="float:left; width:100%; margin-bottom:13px;">
            <div style="float:left"><img src="img/bulto.png" width="16" height="19" /></div>
            <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'">Contenido</div>
        </div>

        <div style="float:left; width:250px">
            <div style="float:left; width:90px;">
                <div class="consolidar" id="consolidar_albaran_bultos_texto" onclick="div_click('consolidar_albaran_bultos')" onmouseover="div_over('consolidar_albaran_bultos')" onmouseout="div_out('consolidar_albaran_bultos')"><?php echo $pos[14]; ?> Bultos</div>
                <div id="consolidar_albaran_bultos_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input solo_numeros" type="number" min="1" name="consolidar_albaran_bultos" id="consolidar_albaran_bultos" placeholder="Bultos" style="width:60px; float:left; display:none" value="<?php echo $pos[14]; ?>" onblur="if (this.value <= 0) {
                            this.value = 1
                        } input_out('consolidar_albaran_bultos')" />
            </div>

            <div style="float:left; width:120px;;">
                <div class="consolidar" id="consolidar_albaran_peso_texto" onclick="div_click('consolidar_albaran_peso')" onmouseover="div_over('consolidar_albaran_peso')" onmouseout="div_out('consolidar_albaran_peso')"><?php echo $pos[15]; ?> kg</div>
                <div id="consolidar_albaran_peso_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input solo_numeros_decimales" type="number" min="1" name="consolidar_albaran_peso" id="consolidar_albaran_peso" placeholder="Peso" style="width:60px; float:left; display:none" value="<?php echo $pos[15]; ?>" onblur="if (this.value <= 0) {
                            this.value = 1
                        }
                        input_out('consolidar_albaran_peso')" />
            </div>
        </div>

        <div style="float:left; border: 1px solid #A9A9AB; width:100%; margin-top:25px; margin-bottom:35px;"></div>
        <div style="float:left; width:100%; margin-bottom:13px;">
            <div style="float:left"><img src="img/resumen_servicio.png" width="19" height="15" /></div>
            <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'">Servicio</div>
        </div>

        <div style="float:left; width:100%">
            <div style="float:left; width:100%;">
                <div class="consolidar" id="consolidar_albaran_servicio_texto" onclick="div_click('consolidar_albaran_servicio')" onmouseover="div_over('consolidar_albaran_servicio')" onmouseout="div_out('consolidar_albaran_servicio')"><?php echo $pos[16]; ?></div>
                <div id="consolidar_albaran_servicio_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <select class="select" name="consolidar_albaran_servicio" id="consolidar_albaran_servicio" style="float:left; width:238px; display:none" onblur="input_out('consolidar_albaran_servicio')" onchange="canalizacion(document.getElementById('consolidar_albaran_cp_destino').value, document.getElementById('consolidar_albaran_poblacion_destino').value, 'listado_consolidar_buscar_destino');
                        input_out('consolidar_albaran_servicio')">
                    <?php
                    for ($i = 0; $i < count($servicios); $i++) {
                    ?>
                        <option <?php if ($pos[16] == $servicios[$i][0]) { ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="<?php echo $servicios[$i][0]; ?>">
                            <?php echo $servicios[$i][1]; ?>
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_fecha_texto" onclick="div_click('consolidar_albaran_fecha')" onmouseover="div_over('consolidar_albaran_fecha')" onmouseout="div_out('consolidar_albaran_fecha')">Fecha: <?php echo $fecha; ?></div>
                <div id="consolidar_albaran_fecha_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input_fecha" type="text" name="consolidar_albaran_fecha" id="consolidar_albaran_fecha" style="width:215px; float:left; display:none" value="<?php echo $fecha; ?>" onchange="input_out('consolidar_albaran_fecha')" />
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_dpt_texto" onclick="div_click('consolidar_albaran_dpt')" onmouseover="div_over('consolidar_albaran_dpt')" onmouseout="div_out('consolidar_albaran_dpt')">Departamento: <?php echo $pos[18] . " - " . $pos[19]; ?></div>
                <div id="consolidar_albaran_dpt_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input_buscar" type="text" name="consolidar_albaran_dpt" id="consolidar_albaran_dpt" placeholder="Departamento" style="width:515px; float:left; display:none" value="<?php echo $pos[19]; ?>" onblur="if (document.getElementById('consolidar_albaran_dpt').value == '' || document.getElementById('consolidar_albaran_departamento').value == '') {
                            document.getElementById('consolidar_albaran_dpt').value = '';
                            document.getElementById('consolidar_albaran_departamento').value = '';
                        }
                        input_out('consolidar_albaran_dpt')" onkeyup="if (event.keyCode == 8) {
                                    document.getElementById('consolidar_albaran_departamento').value = '';
                                    buscar_departamento(this.value, 'listado_consolidar_albaran_buscar_departamento');
                                } else {
                                    buscar_departamento(this.value, 'listado_consolidar_albaran_buscar_departamento')
                                }" />

                <div id="listado_consolidar_albaran_buscar_departamento" class="listado_busquedas" style="float:left; width: 535px; margin-top: 30px;"></div>
            </div>

            <div style="float:left; width:100%; margin-top:10px;">
                <div class="consolidar" id="consolidar_albaran_referencia_texto" onclick="div_click('consolidar_albaran_referencia')" onmouseover="div_over('consolidar_albaran_referencia')" onmouseout="div_out('consolidar_albaran_referencia')">Referencia: <?php echo $pos[20]; ?></div>
                <div id="consolidar_albaran_referencia_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                <input class="input" type="text" name="consolidar_albaran_referencia" id="consolidar_albaran_referencia" placeholder="Referencia" style="width:220px; float:left; display:none" value="<?php echo $pos[20]; ?>" onblur="input_out('consolidar_albaran_referencia')" />
            </div>
        </div>

        <div style="float:left; border: 1px solid #A9A9AB; width:100%; margin-top:25px; margin-bottom:35px;"></div>

        <div style="float:left; width:100%; margin-bottom:13px;">
            <div style="float:left; font-family:'negrita', 'negritaIE'">Servicios complementarios</div>
        </div>

        <div style="float:left; width:100%">
            <div style="float:left; width:100%">
                <div style="float:left; width:33%; margin-top:10px;">
                    <div class="consolidar" id="consolidar_albaran_reembolso_texto" onclick="div_click('consolidar_albaran_reembolso')" onmouseover="div_over('consolidar_albaran_reembolso')" onmouseout="div_out('consolidar_albaran_reembolso')">Reembolso: <?php echo $pos[21]; ?>€</div>
                    <div id="consolidar_albaran_reembolso_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                    <input class="input solo_numeros_decimales" type="number" name="consolidar_albaran_reembolso" id="consolidar_albaran_reembolso" min="0" placeholder="Reembolso" style="width:80px; float:left; display:none" value="<?php echo $pos[21]; ?>" onblur="if (this.value < 0) {
                                this.value = 0
                            } input_out('consolidar_albaran_reembolso')" />
                </div>

                <div style="float:left; width:33%; margin-top:10px;">
                    <div class="consolidar" id="consolidar_albaran_anticipo_texto" onclick="div_click('consolidar_albaran_anticipo')" onmouseover="div_over('consolidar_albaran_anticipo')" onmouseout="div_out('consolidar_albaran_anticipo')">Anticipo: <?php echo $pos[22]; ?>€</div>
                    <div id="consolidar_albaran_anticipo_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                    <input class="input solo_numeros_decimales" type="number" name="consolidar_albaran_anticipo" id="consolidar_albaran_anticipo" min="0" placeholder="Reembolso" style="width:80px; float:left; display:none" value="<?php echo $pos[22]; ?>" onblur="if (this.value < 0) {
                                this.value = 0
                            } input_out('consolidar_albaran_anticipo')" />
                </div>

                <div style="float:left; width:33%; margin-top:10px;">
                    <div class="consolidar" id="consolidar_albaran_valor_texto" onclick="div_click('consolidar_albaran_valor')" onmouseover="div_over('consolidar_albaran_valor')" onmouseout="div_out('consolidar_albaran_valor')">Valor: <?php echo $pos[23]; ?>€</div>
                    <div id="consolidar_albaran_valor_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                    <input class="input solo_numeros_decimales" type="number" name="consolidar_albaran_valor" id="consolidar_albaran_valor" min="0" placeholder="Reembolso" style="width:80px; float:left; display:none" value="<?php echo $pos[23]; ?>" onblur="if (this.value < 0) {
                                this.value = 0
                            }
                            input_out('consolidar_albaran_valor')" />
                </div>
            </div>

            <div style="float:left; width:100%">
                <div style="float:left; width:80%; margin-top:10px;">
                    <div class="consolidar" id="consolidar_albaran_descripcion_envio_texto" onclick="div_click('consolidar_albaran_descripcion_envio')" onmouseover="div_over('consolidar_albaran_descripcion_envio')" onmouseout="div_out('consolidar_albaran_descripcion_envio')">Descripción: <?php echo $pos[41]; ?></div>
                    <div id="consolidar_albaran_descripcion_envio_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                    <input class="input" type="text" name="consolidar_albaran_descripcion_envio" id="consolidar_albaran_descripcion_envio" placeholder="Descripción envio" maxlength="80" style="width:100%; float:left; display:none" value="<?php echo $pos[41]; ?>" onblur="if (this.value.length < 0) {
                                this.value = ''
                            }
                            input_out('consolidar_albaran_descripcion_envio')" />
                </div>
            </div>

            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="consolidar_albaran_retorno" id="consolidar_albaran_retorno" /><label class="label" style="width:75px; font-size:12px;" for="consolidar_albaran_retorno">Retorno</label>
            </div>

            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="consolidar_albaran_sabado" id="consolidar_albaran_sabado" /><label class="label" style="width:55px; font-size:12px;" for="consolidar_albaran_sabado">Sábado</label>
            </div>

            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="consolidar_albaran_portes_debidos" id="consolidar_albaran_portes_debidos" /><label class="label" style="width:95px; font-size:12px;" for="consolidar_albaran_portes_debidos">Portes debidos</label>
            </div>

            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="consolidar_albaran_aviso_sms" id="consolidar_albaran_aviso_sms" /><label class="label" style="width:100px; font-size:12px;" for="consolidar_albaran_aviso_sms">SMS en destino</label>
            </div>

            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="consolidar_albaran_aviso_email_destino" id="consolidar_albaran_aviso_email_destino" /><label class="label" style="width:105px; font-size:12px;" for="consolidar_albaran_aviso_email_destino">Email en destino</label>
            </div>

            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="consolidar_albaran_aviso_email_origen" id="consolidar_albaran_aviso_email_origen" /><label class="label" style="width:105px; font-size:12px;" for="consolidar_albaran_aviso_email_origen">Email en origen</label>
            </div>

            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="consolidar_albaran_albaran_cliente" id="consolidar_albaran_albaran_cliente" /><label class="label" style="width:95px; font-size:12px;" for="consolidar_albaran_albaran_cliente">Albarán cliente</label>
            </div>

            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="consolidar_albaran_gestion_origen" id="consolidar_albaran_gestion_origen" /><label class="label" style="width:115px; font-size:12px;" for="consolidar_albaran_gestion_origen">Gestión en origen</label>
            </div>

            <div style="float:left; width:33%; margin-top:12px;">
                <input type="checkbox" name="consolidar_albaran_gestion_destino" id="consolidar_albaran_gestion_destino" /><label class="label" style="width:120px; font-size:12px;" for="consolidar_albaran_gestion_destino">Gestión en destino</label>
            </div>
        </div>
    </div>

    <div id="consolidar_albaran_avisos" style="color:#FFF; float:left; width: 360px; margin-top:30px;"></div>
    <button id="boton_consolidar_albaran_guardar" class="boton" style="float:right; margin-top: 50px; margin-right:1px;" disabled="disabled" onclick="comprobar_datos_consolidar_albaran(document.getElementById('consolidar_albaran_remitente').value, document.getElementById('consolidar_albaran_destinatario').value, document.getElementById('consolidar_albaran_cp_destino').value, document.getElementById('consolidar_albaran_poblacion_destino').value, document.getElementById('consolidar_albaran_direccion_destino').value)">Aceptar</button>
<?php
}
?>

<script>
    input_out('consolidar_albaran_servicio');

    jQuery(function($) {
        $('#ventana_consolidar_albaran').show(50, function() {
            //consultarServiciosDisponibles($("#consolidar_albaran_pais_destino").val(), '0', $("#consolidar_albaran_destino").val().split(",")[0], "consolidar_albaran_servicio");
            paisConsolidarEnvio = $("#consolidar_albaran_pais_destino").val();
            $("#consolidar_albaran_pais_destino").blur();

            if (paisConsolidarEnvio.toUpperCase() == "ESPAÑA" || paisConsolidarEnvio.toUpperCase() == "ESPAñA" || paisConsolidarEnvio.toUpperCase() == "PORTUGAL" || paisConsolidarEnvio.toUpperCase() == "ANDORRA") {
                tachaServicios(nuevoEnvioIdRuta);
            } else {
                tachaServicios('internacional');
            }
        }).show();
    });

    $(document).ready(function(ee) {
        canalizacion($("#consolidar_albaran_cp_destino").val(), $("#consolidar_albaran_poblacion_destino").val(), "canalizacion_final");

        $("#consolidar_albaran_pais_destino").bind({
            keyup: function(e) {
                if (e.keyCode != 13) {
                    $("#selectorPaisesconsolidar_albaran_pais_destino").html("").css({
                        "position": "absolute",
                        "float": "left",
                        "border": "1px solid #1ac1f0",
                        "width": "calc(100% - 25px)",
                        "background": "white",
                        "margin-top": "29px"
                    }).show();

                    var i = 0;
                    var aciertos = 0;
                    var texto = $(this).val().toUpperCase();
                    while (aciertos < 10 && i < (arrayPaises.length) - 1) {
                        var pais = arrayPaises[i][0];
                        if (pais.indexOf(texto) >= 0) {
                            $("#selectorPaisesconsolidar_albaran_pais_destino").append("<div style='cursor:pointer; padding: 5px;' id='pais" + i + "' onclick='paisConsolidarEnvio=\"" + pais + "\";var e = jQuery.Event(\"keyup\");e.keyCode = 13;$(\"#consolidar_albaran_pais_destino\").val(\"" + pais + "\").trigger(e); seleccionarPais(\"" + pais + "\", \"consolidar_albaran_pais_destino\")'>" + pais + "</div>");
                            $("#pais" + i).hover(
                                function(e) {
                                    $(this).css({
                                        "background": "#1ac1f0",
                                        "color": "#FFF"
                                    });
                                },
                                function(e) {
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

                    if (aciertos <= 0) {
                        $("#selectorPaisesconsolidar_albaran_pais_destino").html("").hide();
                    }
                } else {
                    var elementos = $("#selectorPaisesconsolidar_albaran_pais_destino").find("div[id^='pais']");
                    var num = elementos.length;
                    //si solo hay uno y enter  lo pongo
                    if (num == 1) {
                        seleccionarPais(elementos[0].innerText, "consolidar_albaran_pais_destino");
                        $("#nuevo_envio_formulario_servicio").focus();
                        consultarServiciosDisponibles($("#consolidar_albaran_pais_destino").val(), '0', $("#consolidar_albaran_destino").val().split(",")[0], "consolidar_albaran_servicio");
                        paisConsolidarEnvio = $("#consolidar_albaran_pais_destino").val();
                        $("#consolidar_albaran_pais_destino").blur();
                    } else if (num == 0) {
                        seleccionarPais(elementos[0].innerText, "consolidar_albaran_pais_destino");
                        $("#nuevo_envio_formulario_servicio").focus();
                        consultarServiciosDisponibles($("#consolidar_albaran_pais_destino").val(), '0', $("#consolidar_albaran_destino").val().split(",")[0], "consolidar_albaran_servicio");
                        paisConsolidarEnvio = $("#consolidar_albaran_pais_destino").val();
                        $("#consolidar_albaran_pais_destino").blur();
                    }
                }
            },
            blur: function(e) {
                //este captura si es un click en la lista o fuera.
                if (e.relatedTarget) {
                    $("#selectorPaisesconsolidar_albaran_pais_destino").html("").hide();
                    input_out('consolidar_albaran_pais_destino');
                }
            }
        });
    });

    function dimeFoco() {
        $("*").each(function(index, el) {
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
    }

    $("#consolidar_albaran_referencia, #consolidar_albaran_direccion_destino, #consolidar_albaran_departamento_nombre, #consolidar_albaran_cp_destino, #consolidar_albaran_servicio, #consolidar_albaran_peso_total, #consolidar_albaran_anticipo, #consolidar_albaran_retorno, #consolidar_albaran_reembolso, #consolidar_albaran_aviso_sms, #consolidar_albaran_sabado, #consolidar_albaran_portes_debidos, #consolidar_albaran_aviso_email_destino, #consolidar_albaran_aviso_email_origen, #consolidar_albaran_albaran_cliente, #consolidar_albaran_gestion_origen, #consolidar_albaran_gestion_destino").bind({
        change: function(e) {
            canalizacion($("#consolidar_albaran_cp_destino").val(), $("#consolidar_albaran_poblacion_destino").val(), "canalizacion_final");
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
            $("#consolidar_destino_poblacion").attr("readonly", "readonly");
            $("#nuevo_envio_formulario_poblacion_destino").attr("readonly", "readonly");
            permiteCanlizar = true
            tachaServicios(nuevoEnvioIdRuta);
        } else {
            //puede escribir y no canaliza
            $("#nuevo_destino_poblacion").removeAttr("readonly");
            $("#consolidar_destino_poblacion").removeAttr("readonly");
            $("#nuevo_envio_formulario_poblacion_destino").removeAttr("readonly");
            permiteCanlizar = false;
            tachaServicios("internacional");
        }

        $("#consolidar_albaran_pais_destino_texto").html("Pais: " + nombrePais.toUpperCase());
        $("#consolidar_albaran_servicio").focus();
        consultarServiciosDisponibles($("#consolidar_albaran_pais_destino").val(), '0', $("#consolidar_albaran_destino").val().split(",")[0], "consolidar_albaran_servicio");
        paisConsolidarEnvio = $("#consolidar_albaran_pais_destino").val();
        $("#consolidar_albaran_pais_destino").blur();
    }
</script>