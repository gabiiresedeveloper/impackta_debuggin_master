<?php
include 'menu_izquierda.php';
include 'menu_superior.php';


if ($_SESSION["calificacionCliente"] == "M" || $_SESSION["calificacionCliente"] == "I")
{
    if ($_SESSION["calificacionCliente"] == "M")
    {
        ?>
        <script>
            Swal.fire({
                text: "Servicio inactivo, consulte con el departamento de administración de Impackta"});
        </script>
        <?php
    }
    ?>
    <script>
        window.location = "administracion.php";
    </script>
    <?php
}


$fechaActual = date("d/m/Y");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Follow-up</title>
        <style>

            @media screen and (max-width: 1615px){	
                #div_followups{
                    width:1151px;
                }

                #div_followups_inactivos{
                    width:1151px;
                    margin-left: 0px;
                }
                
                
                #div_followupsms{
                    width:1151px;
                }

                #div_followupsms_inactivos{
                    width:1151px;
                    margin-left: 0px;
                }
            }


            @media screen and (max-width: 1210px){	
                #div_followups{
                    width:754px;
                }

                #div_followups_inactivos{
                    width:754px;
                }
                
                
                #div_followupsms{
                    width:754px;
                }

                #div_followupsms_inactivos{
                    width:754px;
                }
            }
        </style>
        <script>


            var etiquetasFollow = new Array();
            var etiquetasInactivos = new Array();

            var todosFollowup = new Array();
            var todosFollowupInactivos = new Array();
            
            var estado_follow = new Array(true, true, true);
                        
            var estado_envio_follow = 0;
            var estado_envio_inactivo = 0;
            
            
            
            
            
            
            var etiquetasFollowSms = new Array();
            var etiquetasInactivosSms = new Array();
            
            var todosFollowupSms = new Array();
            var todosFollowupSmsInactivos = new Array();
            
            var estado_followsms = new Array(true, true, true);            
            
            var estado_envio_followsms = 0;
            var estado_envio_inactivosms = 0;



            /**************************************************************
             *					ETIQUETAS
             ***************************************************************/

            function cargar_etiquetas(orden) {

                $('#cargando').fadeIn(100);

                var parametros = {"orden": orden};

                $.ajax({
                    data: parametros,
                    url: 'cargar_etiquetas.php',
                    type: 'post',
                    success: function (response) {

                        for (i = 0; i < response.length; i++)
                        {
                            var eti = new Array();

                            eti.push(response[i][0]);
                            eti.push(response[i][1]);
                            eti.push(response[i][2]);
                            eti.push(true);

                            etiquetasFollow.push(eti);
                            etiquetasInactivos.push(eti);
                            
                            etiquetasFollowSms.push(eti);
                            etiquetasInactivosSms.push(eti);
                        }

                        cargar_followups_inactivos();
                        cargar_followupsms_inactivos();
                        
                        
                        cargar_followups();
                        cargar_followupsms();

                    }, dataType: "json"
                });
            }



            function dibujar_etiquetas_followup() {
                var html = "";

                for (i = 0; i < etiquetasFollow.length; i++)
                {
                    if (etiquetasFollow[i][3] == true)
                        html = html + '<div id="follow_eti_' + i + '" class="etiqueta" style="background:#' + etiquetasFollow[i][2] + ';">';
                    else
                        html = html + '<div id="follow_eti_' + i + '" class="etiqueta" style="background:#C8C9CB;">';

                    html = html + '<div style="float:left; padding-top: 3px; padding-bottom: 5px; white-space: nowrap;" onclick="estado_etiqueta(' + i + ');">' + etiquetasFollow[i][1] + '</div>';
                    html = html + '</div>';
                }

                document.getElementById('mostrar_etiquetas_followup').innerHTML = html;
            }


            function dibujar_etiquetas_inactivos() {
                var html = "";

                for (i = 0; i < etiquetasInactivos.length; i++)
                {
                    if (etiquetasInactivos[i][3] == true)
                        html = html + '<div id="follow_eti_' + i + '" class="etiqueta" style="background:#' + etiquetasInactivos[i][2] + ';">';
                    else
                        html = html + '<div id="follow_eti_' + i + '" class="etiqueta" style="background:#C8C9CB;">';

                    html = html + '<div style="float:left; padding-top: 3px; padding-bottom: 5px; white-space: nowrap;" onclick="estado_etiqueta_inactivos(' + i + ');">' + etiquetasInactivos[i][1] + '</div>';
                    html = html + '</div>';
                }

                document.getElementById('mostrar_etiquetas_inactivos').innerHTML = html;
            }


            function estado_etiqueta(num) {
                var eti = new Array();

                eti.push(etiquetasFollow[num][0]);
                eti.push(etiquetasFollow[num][1]);
                eti.push(etiquetasFollow[num][2]);

                if (etiquetasFollow[num][3] == true)
                    eti.push(false);
                else
                    eti.push(true);

                etiquetasFollow[num] = eti;

                cargar_followups();
            }



            function estado_etiqueta_inactivos(num) {
                var eti = new Array();

                eti.push(etiquetasInactivos[num][0]);
                eti.push(etiquetasInactivos[num][1]);
                eti.push(etiquetasInactivos[num][2]);

                if (etiquetasInactivos[num][3] == true)
                    eti.push(false);
                else
                    eti.push(true);

                etiquetasInactivos[num] = eti;

                cargar_followups_inactivos();
            }
            
            
            
            
            
            
            
            
            /**************************************************************
             *					ETIQUETAS SMS
             ***************************************************************/


            function dibujar_etiquetas_followupsms() {
                var html = "";

                for (i = 0; i < etiquetasFollowSms.length; i++)
                {
                    if (etiquetasFollowSms[i][3] == true)
                        html = html + '<div id="follow_eti_' + i + '" class="etiqueta" style="background:#' + etiquetasFollowSms[i][2] + ';">';
                    else
                        html = html + '<div id="follow_eti_' + i + '" class="etiqueta" style="background:#C8C9CB;">';

                    html = html + '<div style="float:left; padding-top: 3px; padding-bottom: 5px; white-space: nowrap;" onclick="estado_etiqueta_sms(' + i + ');">' + etiquetasFollowSms[i][1] + '</div>';
                    html = html + '</div>';
                }

                document.getElementById('mostrar_etiquetas_followupsms').innerHTML = html;
            }


            function dibujar_etiquetas_inactivos_sms() {
                var html = "";

                for (i = 0; i < etiquetasInactivosSms.length; i++)
                {
                    if (etiquetasInactivosSms[i][3] == true)
                        html = html + '<div id="follow_eti_' + i + '" class="etiqueta" style="background:#' + etiquetasInactivosSms[i][2] + ';">';
                    else
                        html = html + '<div id="follow_eti_' + i + '" class="etiqueta" style="background:#C8C9CB;">';

                    html = html + '<div style="float:left; padding-top: 3px; padding-bottom: 5px; white-space: nowrap;" onclick="estado_etiqueta_inactivos_sms(' + i + ');">' + etiquetasInactivosSms[i][1] + '</div>';
                    html = html + '</div>';
                }

                document.getElementById('mostrar_etiquetas_inactivos_sms').innerHTML = html;
            }


            function estado_etiqueta_sms(num) {
                var eti = new Array();

                eti.push(etiquetasFollowSms[num][0]);
                eti.push(etiquetasFollowSms[num][1]);
                eti.push(etiquetasFollowSms[num][2]);

                if (etiquetasFollowSms[num][3] == true)
                    eti.push(false);
                else
                    eti.push(true);

                etiquetasFollowSms[num] = eti;

                cargar_followupsms();
            }



            function estado_etiqueta_inactivos_sms(num) {
                var eti = new Array();

                eti.push(etiquetasInactivosSms[num][0]);
                eti.push(etiquetasInactivosSms[num][1]);
                eti.push(etiquetasInactivosSms[num][2]);

                if (etiquetasInactivosSms[num][3] == true)
                    eti.push(false);
                else
                    eti.push(true);

                etiquetasInactivosSms[num] = eti;

                cargar_followupsms_inactivos();
            }
            
            
            
            


            /**************************************************************
             *					CARGAR FOLLOWUPS
             ***************************************************************/


            function cargar_followups() {
                var buscar = document.getElementById('followups_buscar').value;

                var parametros = {"estado_follow": JSON.stringify(estado_follow), "estado_envio_follow": estado_envio_follow, "etiquetas": JSON.stringify(etiquetasFollow), "buscar": buscar};

                $.ajax({
                    data: parametros,
                    url: 'cargar_followups.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_followups").html(response);
                        followUp = 0;
                        dibujar_etiquetas_followup();
                        $('#cargando').fadeOut(100);
                    }
                });
            }




            function cargar_followups_inactivos() {
                var buscar = document.getElementById('followups_inactivos_buscar').value;

                var parametros = {"estado_envio_inactivo": estado_envio_inactivo, "etiquetas": JSON.stringify(etiquetasInactivos), "buscar": buscar};

                $.ajax({
                    data: parametros,
                    url: 'cargar_followup_inactivos.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_followups_inactivos").html(response);
                        inactivoOld = 0;
                        dibujar_etiquetas_inactivos();
                    }
                });
            }
            
            
            
            
            
            
            
            
            function cargar_followupsms_inactivos() {
                var buscar = document.getElementById('followupsms_inactivos_buscar').value;

                var parametros = {"estado_envio_inactivo": estado_envio_inactivosms, "etiquetas": JSON.stringify(etiquetasInactivosSms), "buscar": buscar};

                $.ajax({
                    data: parametros,
                    url: 'cargar_followupsms_inactivos.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_followupsms_inactivos").html(response);
                        inactivoSmsOld = 0;
                        dibujar_etiquetas_inactivos_sms();
                    }
                });
            }

            
            
            
            
            function cargar_followupsms() {
                var buscar = document.getElementById('followupsms_buscar').value;

                var parametros = {"estado_follow": JSON.stringify(estado_followsms), "estado_envio_follow": estado_envio_followsms, "etiquetas": JSON.stringify(etiquetasFollowSms), "buscar": buscar};

                $.ajax({
                    data: parametros,
                    url: 'cargar_followupsms.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_followupsms").html(response);
                        followUpSms = 0;
                        dibujar_etiquetas_followupsms();
                        $('#cargando').fadeOut(100);
                    }
                });
            }
            
            


            /**************************************************************
             *					BUSCAR FOLLOWUPS
             ***************************************************************/

            function buscar_followup(buscar) {
                var n = buscar.trim().length;

                var html = "";

                if (todosFollowup.length > 0)
                {
                    if (n > 0)
                    {
                        for (i = 0; i < todosFollowup.length; i++)
                        {
                            if (todosFollowup[i].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                            {
                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_followup('" + todosFollowup[i] + "')\">" + todosFollowup[i] + "</div>"
                            }
                        }
                    }
                    else
                    {
                        document.getElementById('listado_buscar_followup').style.display = "none";
                    }



                    if (html == "")
                    {
                        document.getElementById('listado_buscar_followup').style.display = "none";
                    }
                    else
                    {
                        document.getElementById('listado_buscar_followup').style.display = "block";
                        document.getElementById('listado_buscar_followup').innerHTML = html;
                    }
                }
            }



            function seleccionar_followup(nombre) {
                document.getElementById('followups_buscar').value = nombre;

                buscar_followup("");
                cargar_followups();
            }



            function buscar_followup_inactivos(buscar) {
                var n = buscar.trim().length;

                var html = "";

                if (todosFollowupInactivos.length > 0)
                {
                    if (n > 0)
                    {
                        for (i = 0; i < todosFollowupInactivos.length; i++)
                        {
                            if (todosFollowupInactivos[i].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                            {
                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_followup_inactivo('" + todosFollowupInactivos[i] + "')\">" + todosFollowupInactivos[i] + "</div>"
                            }
                        }
                    }
                    else
                    {
                        document.getElementById('listado_buscar_followup_inactivo').style.display = "none";
                    }



                    if (html == "")
                    {
                        document.getElementById('listado_buscar_followup_inactivo').style.display = "none";
                    }
                    else
                    {
                        document.getElementById('listado_buscar_followup_inactivo').style.display = "block";
                        document.getElementById('listado_buscar_followup_inactivo').innerHTML = html;
                    }
                }
            }



            function seleccionar_followup_inactivo(nombre) {
                document.getElementById('followups_inactivos_buscar').value = nombre;

                buscar_followup_inactivos("");
                cargar_followups_inactivos();
            }
            
            
            
            
            /**************************************************************
             *					BUSCAR FOLLOWUPS SMS
             ***************************************************************/
            
            
            
            function buscar_followupsms(buscar) {
                var n = buscar.trim().length;

                var html = "";

                if (todosFollowupSms.length > 0)
                {
                    if (n > 0)
                    {
                        for (i = 0; i < todosFollowupSms.length; i++)
                        {
                            if (todosFollowupSms[i].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                            {
                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_followupsms('" + todosFollowupSms[i] + "')\">" + todosFollowupSms[i] + "</div>"
                            }
                        }
                    }
                    else
                    {
                        document.getElementById('listado_buscar_followupsms').style.display = "none";
                    }



                    if (html == "")
                    {
                        document.getElementById('listado_buscar_followupsms').style.display = "none";
                    }
                    else
                    {
                        document.getElementById('listado_buscar_followupsms').style.display = "block";
                        document.getElementById('listado_buscar_followupsms').innerHTML = html;
                    }
                }
            }



            function seleccionar_followupsms(nombre) {
                document.getElementById('followupsms_buscar').value = nombre;

                buscar_followupsms("");
                cargar_followupsms();
            }



            function buscar_followupsms_inactivos(buscar) {
                var n = buscar.trim().length;

                var html = "";

                if (todosFollowupSmsInactivos.length > 0)
                {
                    if (n > 0)
                    {
                        for (i = 0; i < todosFollowupSmsInactivos.length; i++)
                        {
                            if (todosFollowupSmsInactivos[i].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                            {
                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_followupsms_inactivo('" + todosFollowupSmsInactivos[i] + "')\">" + todosFollowupSmsInactivos[i] + "</div>"
                            }
                        }
                    }
                    else
                    {
                        document.getElementById('listado_buscar_followupsms_inactivo').style.display = "none";
                    }



                    if (html == "")
                    {
                        document.getElementById('listado_buscar_followupsms_inactivo').style.display = "none";
                    }
                    else
                    {
                        document.getElementById('listado_buscar_followupsms_inactivo').style.display = "block";
                        document.getElementById('listado_buscar_followupsms_inactivo').innerHTML = html;
                    }
                }
            }



            function seleccionar_followupsms_inactivo(nombre) {
                document.getElementById('followupsms_inactivos_buscar').value = nombre;

                buscar_followupsms_inactivos("");
                cargar_followupsms_inactivos();
            }
            
            
            
            


            /**************************************************************
             *					CARGAR FOLLOWUPS BUSQUEDAS
             ***************************************************************/

            function cargar_followups_busqueda() {
                $.ajax({
                    url: 'cargar_followups_busqueda.php',
                    success: function (response) {
                        todosFollowup = response;
                    }, dataType: "json"
                });
            }



            function cargar_followups_inactivos_busqueda() {
                $.ajax({
                    url: 'cargar_followups_inactivos_busqueda.php',
                    success: function (response) {
                        todosFollowupInactivos = response;
                    }, dataType: "json"
                });
            }
            
            
            
            
            /**************************************************************
             *					CARGAR FOLLOWUPS SMS BUSQUEDAS
             ***************************************************************/

            function cargar_followupsms_busqueda() {
                $.ajax({
                    url: 'cargar_followupsms_busqueda.php',
                    success: function (response) {
                        todosFollowupSms = response;
                    }, dataType: "json"
                });
            }



            function cargar_followupsms_inactivos_busqueda() {
                $.ajax({
                    url: 'cargar_followupsms_inactivos_busqueda.php',
                    success: function (response) {
                        todosFollowupSmsInactivos = response;
                    }, dataType: "json"
                });
            }





            /**************************************************************
             *						PREVISUALIZAR MAPA
             ***************************************************************/

            function previsualizar_mapa(follow) {
                $('#sombra').fadeIn(100);

                var parametros = {"idFollowUp": follow};

                $.ajax({
                    data: parametros,
                    url: 'cargar_followup_mapa.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_preview_mapa").html(response);

                        $('#ventana_followup_mapa').delay(100);
                        $('#ventana_followup_mapa').fadeIn(300);
                    }
                });
            }



            
            
            function previsualizar_mapa_sms(follow) {
                $('#sombra').fadeIn(100);

                var parametros = {"idFollowUp": follow};

                $.ajax({
                    data: parametros,
                    url: 'cargar_followupsms_mapa.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_preview_mapa").html(response);

                        $('#ventana_followup_mapa').delay(100);
                        $('#ventana_followup_mapa').fadeIn(300);
                    }
                });
            }
            
            








            function cambiar_estado_filtro_follow(num) {
                if (estado_follow[num] == true)
                {
                    estado_follow[num] = false;

                    if (num == 0)
                        document.getElementById('filtro_followup_solo_activas').style.backgroundColor = "#C8C9CB";
                    else if (num == 1)
                        document.getElementById('filtro_followup_solo_programadas').style.backgroundColor = "#C8C9CB";
                    else if (num == 2)
                        document.getElementById('filtro_followup_solo_finalizadas').style.backgroundColor = "#C8C9CB";
                }
                else
                {
                    estado_follow[num] = true;

                    if (num == 0)
                        document.getElementById('filtro_followup_solo_activas').style.backgroundColor = "#b4d143";
                    else if (num == 1)
                        document.getElementById('filtro_followup_solo_programadas').style.backgroundColor = "#ffd32e";
                    else if (num == 2)
                        document.getElementById('filtro_followup_solo_finalizadas').style.backgroundColor = "#784a9a";
                }


                cargar_followups();
            }
            
            
            
            
            
            
            
            function cambiar_estado_filtro_followsms(num) {
                if (estado_followsms[num] == true)
                {
                    estado_followsms[num] = false;

                    if (num == 0)
                        document.getElementById('filtro_followupsms_solo_activas').style.backgroundColor = "#C8C9CB";
                    else if (num == 1)
                        document.getElementById('filtro_followupsms_solo_programadas').style.backgroundColor = "#C8C9CB";
                    else if (num == 2)
                        document.getElementById('filtro_followupsms_solo_finalizadas').style.backgroundColor = "#C8C9CB";
                }
                else
                {
                    estado_followsms[num] = true;

                    if (num == 0)
                        document.getElementById('filtro_followupsms_solo_activas').style.backgroundColor = "#b4d143";
                    else if (num == 1)
                        document.getElementById('filtro_followupsms_solo_programadas').style.backgroundColor = "#ffd32e";
                    else if (num == 2)
                        document.getElementById('filtro_followupsms_solo_finalizadas').style.backgroundColor = "#784a9a";
                }


                cargar_followupsms();
            }



            /**************************************************************
             *				ENVIAR TEST FOLLOWUP
             ***************************************************************/

            function abrir_enviar_followup(idFollowUp) {
                document.getElementById('enviar_id_followup').value = idFollowUp;

                $('#sombra').fadeIn(100);
                $('#ventana_enviar_followup').delay(100);
                $('#ventana_enviar_followup').fadeIn(300);
            }


            function enviar_followup_prueba(idFollowUp, email) {
                expr = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

                if (!expr.test(email) && email.trim().length > 0)
                {
                    Swal.fire({
                        text: "El email indicado es incorrecto"});
                }
                else
                {
                    var parametros = {"idFollowUp": idFollowUp, "email": email};

                    $.ajax({
                        data: parametros,
                        url: 'enviar_followup_test.php',
                        type: 'post',
                        success: function (response) {
                            $('#ventana_enviar_followup').fadeOut(300);
                            $('#sombra').delay(300);
                            $('#sombra').fadeOut(100);
                        }
                    });
                }
            }


            
            
            /**************************************************************
             *				DUPLICAR FOLLOWUP
             ***************************************************************/            


            function duplicar_follow_up(follow) {
                if (confirm("¿Seguro que desea duplicar el followup seleccionado?"))
                {
                    var parametros = {"idFollowUp": follow};

                    $.ajax({
                        data: parametros,
                        url: 'duplicar_followup.php',
                        type: 'post',
                        success: function (response) {
                            cargar_followups_inactivos();
                        }
                    });
                }
            }
            
            
            
            
            function duplicar_followsms_up(follow) {
                if (confirm("¿Seguro que desea duplicar el followup seleccionado?"))
                {
                    var parametros = {"idFollowUp": follow};

                    $.ajax({
                        data: parametros,
                        url: 'duplicar_followupsms.php',
                        type: 'post',
                        success: function (response) {
                            cargar_followupsms_inactivos();
                        }
                    });
                }
            }

            
            
            /**************************************************************
             *          	MENU FOLLOWUP EMAIL O SMS
             ***************************************************************/            


            function menu_configuracion_scroll(margen)
            {

                if (margen == 0) {
                    document.getElementById('menu_email_si').style.display = "block";
                    document.getElementById('menu_email_no').style.display = "none";

                    document.getElementById('menu_sms_no').style.display = "block";
                    document.getElementById('menu_sms_si').style.display = "none";

                } else if (margen == -100) {
                    document.getElementById('menu_email_no').style.display = "block";
                    document.getElementById('menu_email_si').style.display = "none";

                    document.getElementById('menu_sms_si').style.display = "block";
                    document.getElementById('menu_sms_no').style.display = "none";

                }



                $("#diferentes_followup").animate({
                    marginLeft: margen + "%"
                }, 500);
            }
        </script>
    </head>

    <body>


        <!-- ENVIAR FOLLOW UP -->
        <div class="ventana" id="ventana_enviar_followup" style="width:322px; height:130px; margin-left:-161px; margin-top:-65px; padding:15px; ">
            <div style="float:left; width:100%"><div class="ventana_titulo">Enviar follow up</div><div class="ventana_close" onClick="$('#ventana_enviar_followup').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

            <input type="hidden" name="enviar_id_followup" id="enviar_id_followup"/>

            <input class="input" type="text" name="enviar_followup_email" id="enviar_followup_email" placeholder="Email" style="width:300px; float:left;"/>
            <button class="boton" style="float:right; margin-top: 20px; margin-right:1px;" onClick="enviar_followup_prueba(document.getElementById('enviar_id_followup').value, document.getElementById('enviar_followup_email').value);">Enviar</button>
        </div>



        <!-- MAPA FOLLOW UP -->
        <div class="ventana" id="ventana_followup_mapa" style="width:540px; height:490px; margin-left:-270px; margin-top:-245px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Segmentación geográfica</div><div class="ventana_close" onClick="$('#ventana_followup_mapa').fadeOut(300);
            $('#sombra').delay(300);
            $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

            <div id="mostrar_preview_mapa" style="float:left; width:100%;"></div>   
        </div>


        <div class="contenido">
            <div class="titulo_menu">Follow up</div>






            <div style="float:left; width:calc(100% - 40px); margin-left: 40px; margin-bottom: 20px;">                                       

                <div id="menu_email_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Email</div>
                <div id="menu_email_no" onclick="menu_configuracion_scroll(0);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px; display:none">Email</div>

                <div id="menu_sms_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">SMS</div>
                <div id="menu_sms_no" onclick="menu_configuracion_scroll(-100);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">SMS</div>

            </div>




            <div style="float: left; width: calc(100% - 40px); overflow: hidden; margin-left: 40px;">
                <div id="diferentes_followup" style="float: left; width: 200%">
                    <div style="float: left; width: 50%;">
                        
                        
                        <div class="l" id="div_followups" style="margin-left: 0px;">
                            <div class="titulo">
                                <div style="float:left">Mis Follow-ups</div>        	
                                <div style="float:right;">
                                    <div style="float:left; cursor:pointer" onClick="window.open('https://impackta.com/ayuda-followup/')" onMouseMove="mostrar_title('¿Necesitas ayuda?', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/info.png" width="20" height="20" /></div>
                                </div>


                            </div>
                            <div class="subrayado_titulo"></div>        		


                            <div id="div_busqueda_followup" style="float:left; width:100%; margin-bottom:30px; display:none">
                                <input class="input_buscar" type="text" name="followups_buscar" id="followups_buscar" placeholder="Buscar" style="width:377px; float:left;" onKeyUp="if (event.keyCode == 13) {
                        cargar_followups();
                        buscar_followup('');
                    } else {
                        buscar_followup(this.value);
                    }"/>
                                <div id="listado_buscar_followup" class="listado_busquedas" style="float:left; width: 397px; margin-top: 30px; max-height: 298px; overflow: auto;"></div>
                                <div style="float:left; margin-top:9px; margin-left:10px;">
                                    <img style="cursor:pointer;" src="img/filtros.png" width="21" height="12" onClick="$('#filtros_followup').fadeToggle(200);"/>

                                    <div id="filtros_followup" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; width:330px; margin-left: -305px; margin-top: 9px; display:none">
                                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:25px; margin-left:10px; margin-bottom:7px;">Estado del Follow-up</div>
                                        <div id="filtro_followup_solo_activas" style="float:left; background:#b4d143; text-align:center; -moz-border-radius: 25px; -webkit-border-radius: 25px; border-radius: 25px; padding:8px 15px; margin-left:10px; cursor:pointer;" onClick="cambiar_estado_filtro_follow(0);">Activas</div>
                                        <div id="filtro_followup_solo_programadas" style="float:left; background:#ffd32e; text-align:center; -moz-border-radius: 25px; -webkit-border-radius: 25px; border-radius: 25px; padding:8px 15px; margin-left:12px; cursor:pointer;" onClick="cambiar_estado_filtro_follow(1);">Programadas</div>
                                        <div id="filtro_followup_solo_finalizadas" style="float:left; background:#784a9a; text-align:center; -moz-border-radius: 25px; -webkit-border-radius: 25px; border-radius: 25px; padding:8px 15px; margin-left:12px; cursor:pointer;" onClick="cambiar_estado_filtro_follow(2);">Finalizadas</div>

                                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:25px; margin-left:10px; margin-bottom:7px;">Estado del envío:</div>

                                        <select class="select" name="albaranes_servicio"  id="albaranes_servicio" style="float:left; width:308px; color:#f0f1f1; margin-left:10px;" onChange="estado_envio_follow = this.value;
                            cargar_followups();">
                                            <option style="background:#1ac1f0; color:#FFF" value="0">Todos los estados</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="1">En tránsito</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="10">En aduana</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="11">En agencia</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="2">En reparto</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="3">Entregado</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="4">Incidencia</option>
                                        </select>

                                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:25px; margin-left:10px; margin-bottom:7px;">Que contenga:</div>
                                        <div id="mostrar_etiquetas_followup" style="float:left; margin-bottom:10px; margin-left:10px;">

                                        </div>
                                    </div>
                                </div>

                                <button class="boton" style="float:right; margin-right:1px;" onClick="window.location.href = 'nuevo_followup.php'">Nuevo Follow-up</button>
                            </div>



                            <div id="mostrar_followups" style="float:left; width:100%;"></div>
                        </div>










                        <div class="s" id="div_followups_inactivos">
                            <div class="titulo">
                                <div style="float:left">Inactivos</div>
                                <div style="float:right; display:none">           	

                                </div>


                            </div>
                            <div class="subrayado_titulo"></div>

                            <div id="div_busqueda_inactivos" style="float:left; width:100%; margin-bottom:40px; display:none">
                                <input class="input_buscar" type="text" name="followups_inactivos_buscar" id="followups_inactivos_buscar" placeholder="Buscar" style="width:200px; float: left;"onkeyup="if (event.keyCode == 13) {
                        cargar_followups_inactivos();
                        buscar_followup_inactivos('');
                    } else {
                        buscar_followup_inactivos(this.value);
                    }"/>
                                <div id="listado_buscar_followup_inactivo" class="listado_busquedas" style="float:left; width: 220px; margin-top: 30px; max-height: 298px; overflow: auto;"></div>
                                <div style="float: right; margin-top:9px; margin-left:10px;">
                                    <img style="cursor:pointer" src="img/filtros.png" width="21" height="12" onClick="$('#filtros_inactivos').fadeToggle(200);" />

                                    <div id="filtros_inactivos" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; width:330px; margin-left: -305px; margin-top: 9px; display:none">                	
                                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:25px; margin-left:10px; margin-bottom:7px;">Estado del envío:</div>

                                        <select class="select" name="albaranes_servicio"  id="albaranes_servicio" style="float:left; width:308px; color:#f0f1f1; margin-left:10px;" onChange="estado_envio_inactivo = this.value;
                            cargar_followups_inactivos();">
                                            <option style="background:#1ac1f0; color:#FFF" value="0">Todos los estados</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="1">En tránsito</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="10">En aduana</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="11">En agencia</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="2">En reparto</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="3">Entregado</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="4">Incidencia</option>
                                        </select>

                                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:25px; margin-left:10px; margin-bottom:7px;">Que contenga:</div>
                                        <div id="mostrar_etiquetas_inactivos" style="float:left; margin-bottom:10px; margin-left:10px;">

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="mostrar_followups_inactivos" style="float:left; width:100%;"></div>
                        </div>
                        
                        
                    </div>


                    
                    
                    
                        <div style="float: left; width: 50%;">
                
                            
                            <div class="l" id="div_followupsms" style="margin-left: 0px;">
                            <div class="titulo">
                                <div style="float:left">Mis Follow-ups</div>        	
                                <div style="float:right;">
                                    <!--<div style="float:left; cursor:pointer" onClick="window.open('https://impackta.com/ayuda-followup/')" onMouseMove="mostrar_title('¿Necesitas ayuda?', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/info.png" width="20" height="20" /></div>-->
                                </div>


                            </div>
                            <div class="subrayado_titulo"></div>        		


                            <div id="div_busqueda_followupsms" style="float:left; width:100%; margin-bottom:30px; display:none">
                                <input class="input_buscar" type="text" name="followupsms_buscar" id="followupsms_buscar" placeholder="Buscar" style="width:377px; float:left;" onKeyUp="if (event.keyCode == 13) {
                        cargar_followupsms();
                        buscar_followupsms('');
                    } else {
                        buscar_followupsms(this.value);
                    }"/>
                                <div id="listado_buscar_followupsms" class="listado_busquedas" style="float:left; width: 397px; margin-top: 30px; max-height: 298px; overflow: auto;"></div>
                                <div style="float:left; margin-top:9px; margin-left:10px;">
                                    <img style="cursor:pointer;" src="img/filtros.png" width="21" height="12" onClick="$('#filtros_followupsms').fadeToggle(200);"/>

                                    <div id="filtros_followupsms" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; width:330px; margin-left: -305px; margin-top: 9px; display:none">
                                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:25px; margin-left:10px; margin-bottom:7px;">Estado del Follow-up</div>
                                        <div id="filtro_followupsms_solo_activas" style="float:left; background:#b4d143; text-align:center; -moz-border-radius: 25px; -webkit-border-radius: 25px; border-radius: 25px; padding:8px 15px; margin-left:10px; cursor:pointer;" onClick="cambiar_estado_filtro_followsms(0);">Activas</div>
                                        <div id="filtro_followupsms_solo_programadas" style="float:left; background:#ffd32e; text-align:center; -moz-border-radius: 25px; -webkit-border-radius: 25px; border-radius: 25px; padding:8px 15px; margin-left:12px; cursor:pointer;" onClick="cambiar_estado_filtro_followsms(1);">Programadas</div>
                                        <div id="filtro_followupsms_solo_finalizadas" style="float:left; background:#784a9a; text-align:center; -moz-border-radius: 25px; -webkit-border-radius: 25px; border-radius: 25px; padding:8px 15px; margin-left:12px; cursor:pointer;" onClick="cambiar_estado_filtro_followsms(2);">Finalizadas</div>

                                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:25px; margin-left:10px; margin-bottom:7px;">Estado del envío:</div>

                                        <select class="select" name="albaranes_servicio_sms"  id="albaranes_servicio_sms" style="float:left; width:308px; color:#f0f1f1; margin-left:10px;" onChange="estado_envio_followsms = this.value;
                            cargar_followupsms();">
                                            <option style="background:#1ac1f0; color:#FFF" value="0">Todos los estados</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="1">En tránsito</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="10">En aduana</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="11">En agencia</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="2">En reparto</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="3">Entregado</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="4">Incidencia</option>
                                        </select>

                                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:25px; margin-left:10px; margin-bottom:7px;">Que contenga:</div>
                                        <div id="mostrar_etiquetas_followupsms" style="float:left; margin-bottom:10px; margin-left:10px;">

                                        </div>
                                    </div>
                                </div>

                                <button class="boton" style="float:right; margin-right:1px;" onClick="window.location.href = 'nuevo_followupsms.php'">Nuevo Follow-up</button>
                            </div>



                            <div id="mostrar_followupsms" style="float:left; width:100%;"></div>
                        </div>










                        <div class="s" id="div_followupsms_inactivos">
                            <div class="titulo">
                                <div style="float:left">Inactivos</div>
                                <div style="float:right; display:none">           	

                                </div>


                            </div>
                            <div class="subrayado_titulo"></div>

                            <div id="div_busqueda_inactivos_sms" style="float:left; width:100%; margin-bottom:40px; display:none">
                                <input class="input_buscar" type="text" name="followupsms_inactivos_buscar" id="followupsms_inactivos_buscar" placeholder="Buscar" style="width:200px; float: left;"onkeyup="if (event.keyCode == 13) {
                        cargar_followupsms_inactivos();
                        buscar_followupsms_inactivos('');
                    } else {
                        buscar_followupsms_inactivos(this.value);
                    }"/>
                                <div id="listado_buscar_followupsms_inactivo" class="listado_busquedas" style="float:left; width: 220px; margin-top: 30px; max-height: 298px; overflow: auto;"></div>
                                <div style="float: right; margin-top:9px; margin-left:10px;">
                                    <img style="cursor:pointer" src="img/filtros.png" width="21" height="12" onClick="$('#filtros_inactivos_sms').fadeToggle(200);" />

                                    <div id="filtros_inactivos_sms" style="position:absolute; z-index:1; background:#636365; color:#f0f1f1; width:330px; margin-left: -305px; margin-top: 9px; display:none">                	
                                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:25px; margin-left:10px; margin-bottom:7px;">Estado del envío:</div>

                                        <select class="select" name="albaranes_servicio_sms"  id="albaranes_servicio_sms" style="float:left; width:308px; color:#f0f1f1; margin-left:10px;" onChange="estado_envio_inactivosms = this.value;
                            cargar_followupsms_inactivos();">
                                            <option style="background:#1ac1f0; color:#FFF" value="0">Todos los estados</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="1">En tránsito</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="10">En aduana</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="11">En agencia</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="2">En reparto</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="3">Entregado</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="4">Incidencia</option>
                                        </select>

                                        <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:25px; margin-left:10px; margin-bottom:7px;">Que contenga:</div>
                                        <div id="mostrar_etiquetas_inactivos_sms" style="float:left; margin-bottom:10px; margin-left:10px;">

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="mostrar_followupsms_inactivos" style="float:left; width:100%;"></div>
                        </div>
                            
                            
                    </div>
                </div>
            </div>


        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>

<script>
    cargar_etiquetas();
    cargar_followups_busqueda();
    cargar_followups_inactivos_busqueda();
    cargar_followupsms_busqueda();
    cargar_followupsms_inactivos_busqueda();
</script>