<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
    exit();
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />


        <!--********************************************************
        *           FRANC APLI 07/04/22
        ***********************************************************-->

        <style>
             .mensajeUser{
                cursor: pointer;
            }

            .etiqueta_apli{
                border: 1px solid #666;
                width: calc(50% - 2px);
                height: 120px;
                text-align: center;
                float: left;
                font-size: 50px;
                cursor:pointer;
                padding-top: 56px;
            }
        </style>


        <script type="text/javascript" charset="utf-8">

            var xx = $("#tabla_recogidas > thead > tr > th").length;
            console.log("XX:" + xx);
            var n = 3;

            if (xx == 18){
                n=2;
            }

            $(document).ready(function () {

                $.fn.dataTable.moment( 'DD-MM-YYYY HH:mm' );
                $('#tabla_recogidas').DataTable({
                    paging: false,
                    scrollX: true,
                    scrollCollapse: true,
                    fixedColumns: {
                        leftColumns: 0,
                        rightColumns: 1
                    },
                    "order": [[n, "desc"]], //ordena la busqueda por la fecha
                    columnDefs: [
                        //{type: 'dd-mm-yyyy', targets: 3}, //una cluman mas
                        {type: 'dd-mm-yyyy', targets: 9}, //una cluman mas
                        {targets: 17, "orderable": false},
                        {targets: 0, "orderable": false}
                    ]
                });

                
                $(document).click(function (e) {
                    if (document.getElementById('menu_individual_recogida').style.display == "none") {
                    } else {
                        //AC-111/AC-116 Nueva condicion.
                        if (e.target.id != 'boton_mostrar_menu_individual_recogida' && e.target.id != 'menu_individual_recogida' && e.target.id != 'menu_individual_recogida_opciones' && e.target.id != 'menu_individual_recogida_editar' && e.target.id != 'menu_individual_recogida_eliminar' && e.target.id != 'menu_individual_recogida_etiqueta' && e.target.id != 'menu_individual_recogida_enviar_seguimiento' && e.target.id != 'menu_individual_recogida_pod_recogida' && e.target.id != 'menu_individual_recogida_pod_entrega' && e.target.id !='boton_mostrar_menu_acciones_masivas') {
                            $('#menu_individual_recogida').fadeOut();
                            recogidaOld = 0;
                        }
                    }

                    //AC-111/AC-116 Para menu acciones masivas
                    if (document.getElementById('menu_acciones_masivas').style.display == "none") {
                    } else {
                        if (e.target.id != 'menu_masivo_etiqueta_zebra' && e.target.id != 'menu_masivo_etiqueta_pdf' && e.target.id != 'menu_masivo_eliminar' && e.target.id != 'menu_masivo_etiqueta_apli' && e.target.id != 'menu_masivo_pod' && e.target.id != 'boton_mostrar_menu_acciones_masivas'){                            $('#menu_acciones_masivas').fadeOut();
                        }
                    }
                });
            });


            /**************************************************************
             *							MENU RECOGIDA
             ***************************************************************/

            var recogidaOld = 0

            function mostrar_menu_recogida(recogida, impresion_etiqueta, albaranRecogida, top, left, internacional) {
                if (recogida != recogidaOld) {
                    var html = '';
                    html = html + '<div style="float:left; margin-left: 160px;"><img src="img/triangulo2.png" width="14" height="7" /></div>';
                    html = html + '<div id="menu_individual_recogida_opciones" style="float:left; width:100%; background:#FFF">';
                    html = html + '<div onclick="abrir_ver_recogida(\'' + recogida + '\')" id="menu_individual_recogida_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/ver.png" width="21" height="21" /></div><div style="float:left; margin-top: 11px;">Ver recogida</div></div>';


                    html = html + '<div onclick="solicitar_recogida(\'' + recogida + '\')" id="menu_individual_recogida_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/nuevo_3.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px;">Solicitar de nuevo</div></div>';

                    //html = html +'<div onclick="abrir_editar_recogida(\''+ recogida +'\')" id="menu_individual_recogida_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/editar.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px;">Editar</div></div>';
                    //html = html + '<div onclick="borrar_recogida(\'' + recogida + '\')" id="menu_individual_recogida_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px;">Eliminar</div></div>';
                    

                    if(impresion_etiqueta == true)
                    {
                        //AC-111/AC-112 Nueva condicion y else si "internacional"
                        if(internacional == 0){
                            //nacional (no se a tocado, solo se a movido.)
                            html = html + `<div onclick="etiqueta_termica('${albaranRecogida}', '${recogida}');" id="menu_individual_recogida_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra</div></div>`;
                            html = html + `<div onclick="etiqueta_pdf('${albaranRecogida}', '${recogida}');" id="menu_individual_recogida_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en PDF</div></div>`;
                            html = html + `<div onclick="etiqueta_apli('${albaranRecogida}', '${recogida}');" id="menu_individual_recogida_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta A4 (4etiq)</div></div>`;
                        }else{
                            //internacional
                            html = html + '<div onclick="etiqueta_termica_internacional('+ recogida +');" id="menu_individual_recogida_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra</div></div>';
                            html = html + '<div onclick="etiqueta_pdf_internacional('+ recogida +');" id="menu_individual_recogida_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en PDF</div></div>';
                            html = html + '<div onclick="etiqueta_apli_internacional('+ recogida +');" id="menu_individual_recogida_etiqueta"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta A4 (4etiq)</div></div>';
                        }
                        
                    }

                                        
                    html = html + '<div onclick="abrir_ventana_seguimiento(\'' + recogida + '\')" id="menu_individual_albaran_seguimiento"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 11px; width:30px; text-align:center"><img src="img/ubicacion.png" width="12" height="17" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Seguimiento</div></div>';
//                    html = html + '<div onclick="abrir_ventana_enviar_seguimento(\'' + recogida + '\')" id="menu_individual_recogida_enviar_seguimiento"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/enviar_seguimiento.png" width="20" height="19" /></div><div style="float:left; margin-top: 11px;">Enviar seguimiento</div></div>';
                    //html = html + '<div onclick="ver_pod_recogida(\'' + recogida + '\')" id="menu_individual_recogida_pod_recogida"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/pod.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px;">Ver POD recogida</div></div>';
                    html = html + '<div onclick="ver_pod_entrega(\'' + recogida + '\')" id="menu_individual_recogida_pod_entrega"style="float:left; width:100%; height:40px; background:#1ac1f0; cursor:pointer; margin-bottom:2px;"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/albaran_cliente.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px;">Ver POD entrega</div></div>';
                    html = html + '<div onclick="gestionar(\'' + recogida + '\')" id="menu_individual_albaran_gestionar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/alerta2.png" width="21" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Gestionar</div>';
                    html = html + '</div>';


                    top = top + 15;
                    left = left - 165;


                    document.getElementById('menu_individual_recogida').innerHTML = html;
                    document.getElementById('menu_individual_recogida').style.top = top + "px";
                    document.getElementById('menu_individual_recogida').style.left = left + "px";

                    $('#menu_individual_recogida').fadeOut(0);
                    $('#menu_individual_recogida').fadeIn();

                    recogidaOld = recogida;
                } else {
                    $('#menu_individual_recogida').fadeOut();
                    recogidaOld = 0;
                }
            }




            /******************************************************** *
             *                    ETIQUETA TERMICA
             * *******************************************************/
             
             function etiqueta_termica(albaranRecogida, idrecogida){
                if(albaranRecogida == '')
                {
                    Swal.fire({text: "La etiqueta aún no está disponible.<br/>Prueba a intentarlo en unos minutos."});
                }
                else
                {
                    window.open('etiqueta_recogida_termica.php?recogida=' + albaranRecogida + '&idrecogida=' + idrecogida);
                }
             }

            //  AC-111/AC-114
             /******************************************************** *
             *             ETIQUETA TERMICA INTERNACIONAL
             * *******************************************************/
             
            function etiqueta_termica_internacional(idRecogida){
                if(idRecogida == '' || idRecogida == undefined)
                {
                    Swal.fire({text: "La etiqueta aún no está disponible.<br/>Prueba a intentarlo en unos minutos."});
                }
                else
                {
                    window.open('etiqueta_recogida_internacional.php?recogida=' + idRecogida);
                }
             }
             

             /******************************************************** *
             *                    ETIQUETA PDF
             * *******************************************************/
            function etiqueta_pdf(albaranRecogida, idrecogida){
                if(albaranRecogida == '')
                {
                    Swal.fire({text: "La etiqueta aún no está disponible.<br/>Prueba a intentarlo en unos minutos."});
                }
                else
                {
                    window.open('etiqueta_recogida_pdf.php?recogida=' + albaranRecogida + "&idrecogida=" + idrecogida);
                }
             }

            //  AC-111/AC-114
            /******************************************************** *
            *              ETIQUETA PDF INTERNACIONAL
            * *******************************************************/
            function etiqueta_pdf_internacional(idRecogida){
                if(idRecogida == '' || idRecogida == undefined)
                {
                    Swal.fire({text: "La etiqueta aún no está disponible.<br/>Prueba a intentarlo en unos minutos."});
                }
                else
                {
                    window.open('etiqueta_recogida_internacional.php?tipo=PDF&recogida=' + idRecogida);
                }
             }

             /******************************************************** *
             *                    ETIQUETA APLI
             * *******************************************************/

             var albaranApli = '';

            function etiqueta_apli(albaranRecogida){

                albaranApli = albaranRecogida;

                if(albaranRecogida == '')
                {
                    Swal.fire({text: "La etiqueta aún no está disponible.<br/>Prueba a intentarlo en unos minutos."});
                }
                else
                {
                    $('#sombra').fadeIn(100);
                    $('#ventana_apli').delay(100);
                    $('#ventana_apli').fadeIn(300);
                }
             }

            //  AC-111/AC-115
             /******************************************************** *
             *                ETIQUETA APLI INTERNACIONAL
             * *******************************************************/

            var albaranApli = '';

            function etiqueta_apli_internacional(idRecogida){

                albaranApli = idRecogida;

                if(idRecogida == '' || idRecogida == undefined)
                {
                    Swal.fire({text: "La etiqueta aún no está disponible.<br/>Prueba a intentarlo en unos minutos."});
                }
                else
                {
                    $('#sombra').fadeIn(100);
                    $('#ventana_apli_internacional').delay(100);
                    $('#ventana_apli_internacional').fadeIn(300);
                }
            }


             function generar_etiqueta_apli(inicio){
                window.open('etiqueta_recogida_apli.php?albaranes=' + albaranApli + "&inicio=" + inicio);

                $('#ventana_apli').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);            
             }

            //  AC-111/AC-114
            function generar_etiqueta_apli_internacional(inicio){
                window.open('etiqueta_recogida_apli.php?internacional=1&albaranes=' + albaranApli + "&inicio=" + inicio);
                $('#ventana_apli_internacional').fadeOut(300);
                $('#sombra').delay(300);
                $('#sombra').fadeOut(100);            
            } 


            /**************************************************************
             *							BORRAR RECOGIDA
             ***************************************************************/

            function borrar_recogida(recogida) {
                $('#menu_individual_recogida').fadeOut(0);

                if (confirm("¿Seguro que desea eliminar la recogida " + recogida + "?")) {
                    var parametros = {"recogida": recogida};

                    $.ajax({
                        data: parametros,
                        url: 'borrar_recogida.php',
                        type: 'post',
                        success: function (response) {
                            if (response[0] == false) {
                                Swal.fire({
  text: "No puede eliminar una recogida que no este pendiente"});
                            } else
                                cargar_recogidas();

                        }, dataType: "json"
                    });
                }
            }


            /**************************************************************
             *							ENVIAR SEGUIMIENTO
             ***************************************************************/

            function abrir_ventana_enviar_seguimento(recogida) {
                $('#sombra').fadeIn(100);

                var parametros = {"recogida": recogida};

                $.ajax({
                    data: parametros,
                    url: 'comprobar_recogida.php',
                    type: 'post',
                    success: function (response) {
                        document.getElementById('enviar_seguimiento_remitente').value = response[0];
                        document.getElementById('enviar_seguimiento_destinatario').value = response[2];
                        document.getElementById('enviar_seguimiento_email_destinatario').value = response[3];

                        document.getElementById('enviar_seguimiento_recogida').value = recogida;

                        $('#ventana_enviar_seguimiento').delay(100);
                        $('#ventana_enviar_seguimiento').fadeIn(300);

                    }, dataType: "json"
                });
            }





            function enviar_seguimiento(recogida, remitente, destinatario, emailDestintario) {

                expr = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                var error = "";

                if ((!expr.test(emailDestintario) && emailDestintario.trim().length > 0) || emailDestintario.trim().length == 0) {
                    error = error + "El email del destinatario indicado es incorrecto";
                }

                if (error == "") {
                    var parametros = {"recogida": recogida, "remitente": remitente, "destinatario": destinatario, "emailDestintario": emailDestintario};

                    $.ajax({
                        data: parametros,
                        url: 'enviar_email_seguimiento_recogida.php',
                        type: 'post',
                        success: function (response) {

                            document.getElementById('enviar_seguimiento_boton_enviar').style.display = 'none';
                            document.getElementById('enviar_seguimiento_mensaje_grabado').style.display = 'block';

                            setTimeout(function () {
                                $('#ventana_enviar_seguimiento').fadeOut(300);
                                $('#sombra').delay(300);
                                $('#sombra').fadeOut(100);

                                document.getElementById('enviar_seguimiento_mensaje_grabado').style.display = 'none';
                                document.getElementById('enviar_seguimiento_boton_enviar').style.display = 'block';
                                Swal.fire({
  text: "Seguimiento enviado con éxito!"});
                            }, 3000);

                        }
                    });
                } else {
                    Swal.fire({
  text: error});
                }
            }


            /**************************************************************
             *							POD RECOGIDA
             ***************************************************************/

            function ver_pod_recogida(recogida) {
                var parametros = {"recogida": recogida};

                $.ajax({
                    data: parametros,
                    url: 'ver_pod_recogida.php',
                    type: 'post',
                    success: function (response) {
                        $("#result").html(response);
                    }
                });
            }


            /**************************************************************
             *							POD ENTREGA
             ***************************************************************/

            function ver_pod_entrega(recogida) {
                $('#cargando').fadeIn(100);

                var parametros = {"recogida": recogida};

                $.ajax({
                    data: parametros,
                    url: 'ver_pod_entrega.php',
                    type: 'post',
                    success: function (response) {
                        $('#cargando').fadeOut(100);
                        
                        if(response.length == 0)
                        {
                            Swal.fire({
                                //text: "El envío no ha sido entregado todavía o no tiene POD"
                                text: "POD no disponible"
                            });
                        }
                        else
                        {
                            for(i=0;i<response.length;i++)
                            {
                                window.open(response[i]); 
                            }
                        }

                    }, dataType: "json"
                });
            }



            /**************************************************************
             *							VER RECOGIDA
             ***************************************************************/

            function abrir_ver_recogida(recogida) {
                var direccionOrigen;
                var direccionDestino;
                var cporigen;
                var cpdestino;
                var poblacionDestino;
                var poblacionOrigen;
                $('#sombra').fadeIn(100);
                var parametros = {"recogida": recogida};
                $.ajax({
                    data: parametros,
                    url: 'comprobar_recogida.php',
                    type: 'post',
                    success: function (response) {
                        direccionOrigen = response[8];
                        direccionDestino = response[11];
                        cporigen = response[6];
                        cpDestino = response[9];
                        poblacionOrigen = response[7];
                        poblacionDestino = response[10];

                        var parametros = {"remitente": response[5], "cpOrigen": response[6], "poblacionOrigen": response[7], "direccionOrigen": response[8], "destinatario": response[2], "cpDestino": response[9], "poblacionDestino": response[10], "direccionDestino": response[11]};
                        $.ajax({
                            data: parametros,
                            url: 'cargar_coordenadas.php',
                            type: 'post',
                            success: function (response) {
                                var coordenadas = response;
                                var parametros = {"recogida": recogida};
                                $.ajax({
                                    data: parametros,
                                    url: 'cargar_recogida_ver.php',
                                    type: 'post',
                                    success: function (response) {
                                        $("#datos_ver_recogida").html(response);
                                        $('body').animate({scrollTop: 0}, 300);
                                        $('#ventana_ver_recogida').delay(100);
                                        $('#ventana_ver_recogida').fadeIn(300);
                                        setTimeout(function () {
                                            if (coordenadas[0][0] == true) {
                                                var latitud = parseFloat(coordenadas[0][1]);
                                                var longitud = parseFloat(coordenadas[0][2]);
                                                var dir = {lat: latitud, lng: longitud};
//                                                var map = new google.maps.Map(document.getElementById('mapa_origen_ver'), {
//                                                    zoom: 17,
//                                                    center: dir
//                                                });
                                                mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

                                                var map = new mapboxgl.Map({
                                                    container: 'mapa_origen_ver_r',
                                                    style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                                                    center: [longitud, latitud],
                                                    zoom: 17,
                                                    interactive: true
                                                });

                                                var geojson = {
                                                    type: 'FeatureCollection',
                                                    features: [{
                                                            type: 'Feature',
                                                            geometry: {
                                                                type: 'Point',
                                                                coordinates: [longitud, latitud]
                                                            },
                                                            properties: {
                                                                title: 'Origen',
                                                                description: 'Origen del envio'
                                                            }
                                                        }]
                                                };

                                                if (coordenadas[0][3] == "ROOFTOP" || coordenadas[0][3] == "RANGE_INTERPOLATED") {
                                                    document.getElementById('mapa_origen_ver_r').style.height = "190px";
                                                    document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
                                                    geojson.features.forEach(function (marker) {
                                                        // create a HTML element for each feature
                                                        var el = document.createElement('div');
                                                        el.className = 'marker';
                                                        // make a marker for each feature and add to the map
                                                        new mapboxgl.Marker(el)
                                                                .setLngLat(marker.geometry.coordinates)
                                                                .addTo(map);
                                                    });
                                                } else {
                                                    document.getElementById('mapa_origen_ver_r').style.height = "145px";
                                                    document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "block";
                                                }
                                            } else {
//                                                document.getElementById('mapa_origen_ver').style.height = "190px";
//                                                document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
//                                                var html = "";
//                                                html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                document.getElementById('mapa_origen_ver').innerHTML = html;

                                                //nuevo mapa FCO
                                                //segundo intento de coordenadas origen
                                                var actualizarCoordenada = coordenadas[0][1];
                                                direccionOrigen = direccionOrigen.replace(/[\/]+/g, "-");
                                                $.ajax({
                                                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionOrigen + ',' + cporigen + ',' + poblacionOrigen + ',España.json?access_token=MAPBOX_ACCESS_TOKEN',
                                                    success: function (response) {
                                                        var coordenadas2 = response;
                                                        //recorro el array
                                                        var exit = false;
                                                        var fallo = false;
                                                        if (coordenadas2.features.length == 0) {
                                                            fallo = true;
                                                            exit = true;
                                                        }
                                                        var j = 0;
                                                        while (!exit) {
                                                            //si la precision es mayor al 70% ya me vale
                                                            //parseFloat(coordenadas2.features[j].relevance) > 0.7                                                
                                                            if (1) {
                                                                //cojo los valores de longitud y latitud
                                                                latitud = coordenadas2.features[j].geometry.coordinates[1];
                                                                longitud = coordenadas2.features[j].geometry.coordinates[0];
                                                                mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

                                                                var map = new mapboxgl.Map({
                                                                    container: 'mapa_origen_ver_r',
                                                                    style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                                                                    center: [longitud, latitud],
                                                                    zoom: 17,
                                                                    interactive: true
                                                                });

                                                                var geojson = {
                                                                    type: 'FeatureCollection',
                                                                    features: [{
                                                                            type: 'Feature',
                                                                            geometry: {
                                                                                type: 'Point',
                                                                                coordinates: [longitud, latitud]
                                                                            },
                                                                            properties: {
                                                                                title: 'Origen',
                                                                                description: 'Origen del envio'
                                                                            }
                                                                        }]
                                                                };

                                                                // add markers to map
                                                                geojson.features.forEach(function (marker) {

                                                                    // create a HTML element for each feature
                                                                    var el = document.createElement('div');
                                                                    el.className = 'marker';

                                                                    // make a marker for each feature and add to the map
                                                                    new mapboxgl.Marker(el)
                                                                            .setLngLat(marker.geometry.coordinates)
                                                                            .addTo(map);
                                                                });
                                                                exit = true;
                                                                if(parseInt(coordenadas2.features[j].relevance) == 1 && actualizarCoordenada == true){
                                                                    guardarCoordenadas(direccionOrigen, cporigen, poblacionOrigen, longitud, latitud);
                                                                }
                                                            } else {
                                                                if (j >= coordenadas2.features.length - 1) {
                                                                    fallo = true;
                                                                    exit = true;
                                                                } else {
                                                                    j++;
                                                                }
                                                            }

                                                            //si no se encontro ninguna loaclizacion valida.
//                                                            if (fallo) {
//                                                                document.getElementById('mapa_origen_ver').style.height = "190px";
//                                                                document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
//                                                                var html = "";
//                                                                html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                                html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                                document.getElementById('mapa_origen_ver').innerHTML = html;
//                                                            }
                                                        }
//                                                        if (fallo) {
//                                                            document.getElementById('mapa_origen_ver').style.height = "190px";
//                                                            document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
//                                                            var html = "";
//                                                            html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                            html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                            document.getElementById('mapa_origen_ver').innerHTML = html;
//                                                        }
                                                    }, dataType: "json"
                                                });
                                            }
                                            if (coordenadas[1][0] == true) {
//                                                var latitud = parseFloat(coordenadas[1][1]);
//                                                var longitud = parseFloat(coordenadas[1][2]);
//                                                var dir = {lat: latitud, lng: longitud};
//                                                var map = new google.maps.Map(document.getElementById('mapa_destino_ver'), {
//                                                    zoom: 17,
//                                                    center: dir
//                                                });
//                                                if (coordenadas[1][3] == "ROOFTOP" || coordenadas[1][3] == "RANGE_INTERPOLATED") {
//                                                    document.getElementById('mapa_destino_ver').style.height = "190px";
//                                                    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                                    var marker = new google.maps.Marker({
//                                                        map: map,
//                                                        icon: 'https://impackta.com/areaCliente/img/mapa_marcador.png',
//                                                        position: dir
//                                                    });
//                                                } else {
//                                                    document.getElementById('mapa_destino_ver').style.height = "145px";
//                                                    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "block";
//                                                }
                                                var latitud = parseFloat(coordenadas[1][1]);
                                                var longitud = parseFloat(coordenadas[1][2]);
                                                var dir = {lat: latitud, lng: longitud};

                                                //nuevo mapas FCO
                                                mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

                                                var map = new mapboxgl.Map({
                                                    container: 'mapa_destino_ver_r',
                                                    style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                                                    center: [longitud, latitud],
                                                    zoom: 17,
                                                    interactive: true
                                                });

                                                // create the popup
//                                                    var popup = new mapboxgl.Popup({offset: 25})
//                                                            .setText('<div style="font-family:\'negrita\', \'negritaIE\'">' + response[i][0] + '</div><div>' + response[i][1] + ' | ' + response[i][2] + 'h</div>');

                                                var geojson = {
                                                    type: 'FeatureCollection',
                                                    features: [{
                                                            type: 'Feature',
                                                            geometry: {
                                                                type: 'Point',
                                                                coordinates: [longitud, latitud]
                                                            },
                                                            properties: {
                                                                title: 'Origen',
                                                                description: 'Origen del envio'
                                                            }
                                                        }]
                                                };

//                                                    var map = new google.maps.Map(document.getElementById('mapa_destino_ver'), {
//                                                        zoom: 17,
//                                                        center: dir
//                                                    });

                                                if (coordenadas[1][3] == "ROOFTOP" || coordenadas[1][3] == "RANGE_INTERPOLATED") {
                                                    document.getElementById('mapa_destino_ver_r').style.height = "190px";
                                                    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                                          //nuevo mapas FCO
                                                    // add markers to map
                                                    geojson.features.forEach(function (marker) {

                                                        // create a HTML element for each feature
                                                        var el = document.createElement('div');
                                                        el.className = 'marker';

                                                        // make a marker for each feature and add to the map
                                                        new mapboxgl.Marker(el)
                                                                .setLngLat(marker.geometry.coordinates)
                                                                .addTo(map);
                                                    });
                                                    //fin nuevo mapas FCO
//                                                        var marker = new google.maps.Marker({
//                                                            map: map,
//                                                            icon: 'http://impackta.com/areaCliente/img/mapa_marcador.png',
//                                                            position: dir
//                                                        });
                                                } else {
                                                    document.getElementById('mapa_destino_ver_r').style.height = "145px";
                                                    document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "block";
                                                }
                                            } else {
//                                                document.getElementById('mapa_destino_ver').style.height = "190px";
//                                                document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                                var html = "";
//                                                html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                document.getElementById('mapa_destino_ver').innerHTML = html;
//nuevo mapa FCO
                                                //segundo intento de coordenadas destino
                                                var actualizarCoordenada = coordenadas[1][1];
                                                direccionDestino = direccionDestino.replace(/[\/]+/g, "-");

                                                $.ajax({
                                                    url: 'https://api.mapbox.com/geocoding/v5/mapbox.places/' + direccionDestino + ',' + cpdestino + ',' + poblacionDestino + ',España.json?access_token=MAPBOX_ACCESS_TOKEN',
                                                    success: function (response) {
                                                        var coordenadas2 = response;
                                                        //recorro el array
                                                        var exit = false;
                                                        var fallo = false;
                                                        if (coordenadas2.features.length == 0) {
                                                            fallo = true;
                                                            exit = true;
                                                        }
                                                        var j = 0;
                                                        while (!exit) {
                                                            //si la precision es mayor al 70% ya me vale
                                                            //parseFloat(coordenadas2.features[j].relevance) > 0.7                                                
                                                            if (1) {
                                                                //cojo los valores de longitud y latitud
                                                                latitud = coordenadas2.features[j].geometry.coordinates[1];
                                                                longitud = coordenadas2.features[j].geometry.coordinates[0];
                                                                mapboxgl.accessToken = 'MAPBOX_ACCESS_TOKEN';

                                                                var map = new mapboxgl.Map({
                                                                    container: 'mapa_destino_ver_r',
                                                                    style: 'mapbox://styles/srsole/cj3d39wdb00002srquktioh1b',
                                                                    center: [longitud, latitud],
                                                                    zoom: 17,
                                                                    interactive: true
                                                                });

                                                                var geojson = {
                                                                    type: 'FeatureCollection',
                                                                    features: [{
                                                                            type: 'Feature',
                                                                            geometry: {
                                                                                type: 'Point',
                                                                                coordinates: [longitud, latitud]
                                                                            },
                                                                            properties: {
                                                                                title: 'Origen',
                                                                                description: 'Origen del envio'
                                                                            }
                                                                        }]
                                                                };

                                                                // add markers to map
                                                                geojson.features.forEach(function (marker) {

                                                                    // create a HTML element for each feature
                                                                    var el = document.createElement('div');
                                                                    el.className = 'marker';

                                                                    // make a marker for each feature and add to the map
                                                                    new mapboxgl.Marker(el)
                                                                            .setLngLat(marker.geometry.coordinates)
                                                                            .addTo(map);
                                                                });
                                                                exit = true;
                                                                if(parseInt(coordenadas2.features[j].relevance) == 1 && actualizarCoordenada == true){
                                                                    guardarCoordenadas(direccionDestino, cpdestino, poblacionDestino, longitud, latitud);
                                                                }
                                                            } else {
                                                                if (j >= coordenadas2.features.length - 1) {
                                                                    fallo = true;
                                                                    exit = true;
                                                                } else {
                                                                    j++;
                                                                }
                                                            }

                                                            //si no se encontro ninguna loaclizacion valida.
//                                                            if (fallo) {
//                                                                document.getElementById('mapa_destino_ver').style.height = "190px";
//                                                                document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                                                var html = "";
//                                                                html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                                html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                                document.getElementById('mapa_destino_ver').innerHTML = html;
//                                                            }
                                                        }
//                                                        if (fallo) {
//                                                            document.getElementById('mapa_destino_ver').style.height = "190px";
//                                                            document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
//                                                            var html = "";
//                                                            html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
//                                                            html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
//                                                            document.getElementById('mapa_destino_ver').innerHTML = html;
//                                                        }
                                                    }, dataType: "json"
                                                });
                                            }
                                        }, 300);
                                    }
                                });
                            }, dataType: "json"
                        });
                    }, dataType: "json"
                });
            }


            /**************************************************************
             *							EDITAR RECOGIDA
             ***************************************************************/
            /*
             function abrir_editar_recogida(recogida){
             var parametros = {"recogida": recogida};
             
             $.ajax({
             data:  parametros,
             url:   'comprobar_recogida.php',
             type:  'post',
             success:  function (response) {	
             var editar = true;
             
             $('#sombra').fadeIn(100);
             
             if(response[4]=="S")
             editar= false;			
             
             
             if(editar==false)
             {
             var parametros = {"remitente": response[5], "cpOrigen": response[6], "poblacionOrigen": response[7], "direccionOrigen": response[8], "destinatario": response[2], "cpDestino": response[9], "poblacionDestino": response[10], "direccionDestino": response[11]};
             
             $.ajax({
             data: parametros,
             url: 'cargar_coordenadas.php',
             type: 'post',
             success: function (response) {	
             
             var coordenadas = response;
             
             
             var parametros = {"recogida": recogida};
             
             $.ajax({
             data:  parametros,
             url:   'cargar_recogida_ver.php',
             type:  'post',
             success:  function (response) {	
             $("#datos_ver_recogida").html(response);	
             
             $('body').animate({scrollTop : 0}, 300 );
             
             $('#ventana_ver_recogida').delay(100);
             $('#ventana_ver_recogida').fadeIn(300);
             
             
             setTimeout(function(){
             if(coordenadas[0][0]==true)
             {
             var latitud = parseFloat(coordenadas[0][1]);
             var longitud = parseFloat(coordenadas[0][2]);
             
             var dir = {lat: latitud, lng: longitud};
             
             var map = new google.maps.Map(document.getElementById('mapa_origen_ver'), {
             zoom: 17,
             center: dir
             });
             
             
             if(coordenadas[0][3]=="ROOFTOP" || coordenadas[0][3]=="RANGE_INTERPOLATED")
             {
             document.getElementById('mapa_origen_ver').style.height = "190px";
             document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
             
             var marker = new google.maps.Marker({
             map: map,
             icon:'https://impackta.com/areaCliente/img/mapa_marcador.png',
             position: dir		
             });
             }
             else
             {
             document.getElementById('mapa_origen_ver').style.height = "145px";
             document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "block";
             }
             }
             else
             {
             document.getElementById('mapa_origen_ver').style.height = "190px";
             document.getElementById('mapa_origen_ver_posicion_orientativa').style.display = "none";
             
             var html = "";
             
             html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
             html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
             
             document.getElementById('mapa_origen_ver').innerHTML=html;
             }
             
             
             
             
             
             if(coordenadas[1][0]==true)
             {
             var latitud = parseFloat(coordenadas[1][1]);
             var longitud = parseFloat(coordenadas[1][2]);
             
             var dir = {lat: latitud, lng: longitud};
             
             var map = new google.maps.Map(document.getElementById('mapa_destino_ver'), {
             zoom: 17,
             center: dir
             });
             
             
             if(coordenadas[1][3]=="ROOFTOP" || coordenadas[1][3]=="RANGE_INTERPOLATED")
             {
             document.getElementById('mapa_destino_ver').style.height = "190px";
             document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
             
             var marker = new google.maps.Marker({
             map: map,
             icon:'https://impackta.com/areaCliente/img/mapa_marcador.png',
             position: dir		
             });
             }
             else
             {
             document.getElementById('mapa_destino_ver').style.height = "145px";
             document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "block";
             }
             }
             else
             {
             document.getElementById('mapa_destino_ver').style.height = "190px";
             document.getElementById('mapa_destino_ver_posicion_orientativa').style.display = "none";
             
             var html = "";
             
             html = html + '<div style="float:left; width:100%; margin-top:30px; text-align:center;"><img src="img/alerta3.png" width="79" height="79"></div>';
             html = html + '<div style="float:left; width:100%; margin-top:25px; margin-bottom:50px; text-align:center;">No se ha podido encontrar la ubicacion</div>';
             
             document.getElementById('mapa_destino_ver').innerHTML=html;
             }
             }, 100); 
             }
             });
             
             
             
             }, dataType: "json"
             });
             }
             else
             {
             var parametros = {"recogida": recogida};
             
             $.ajax({
             data:  parametros,
             url:   'cargar_recogida_editar.php',
             type:  'post',
             success:  function (response) {	
             $("#datos_editar_recogida").html(response);	
             
             $('body').animate({scrollTop : 0}, 300 );
             
             $('#ventana_editar_recogida').delay(100);
             $('#ventana_editar_recogida').fadeIn(300);
             }
             });
             }
             
             
             }, dataType: "json"
             });
             }*/
        </script>


        <?php
        $idCliente = $_SESSION["idCliente"];

        $departamentoLigado = "";

        if (!empty($_SESSION["idDepartamento"])) {
            $departamentos = $_SESSION["departamentos"];

            $encontrada = false;
            $i = 0;

            while ($i < count($departamentos) && $encontrada == false) {
                if ($departamentos[$i][0] == $_SESSION["idDepartamento"]) {
                    $encontrada = true;

                    $departamentoLigado = " AND r.codigoDepartamento='" . $departamentos[$i][1] . "' ";
                }

                $i = $i + 1;
            }
        }

        $desde = $_POST["desde"];
        $hasta = $_POST["hasta"];

        //IACI-16 limite fecha consulta
        if(!testDate($desde, $hasta, false, "/")){
            $desde = date("d/m/Y");
            $hasta = date("d/m/Y");
        }
        $etiquetas = json_decode($_POST["etiquetas"], true);
        $tipo = $_POST["tipo"];

        $conFiltro = false;
        $i = 0;

        while ($i < count($etiquetas) && $conFiltro == false) {
            //echo "->".$etiquetas[$i][1]. " - " .$etiquetas[$i][3]."<br/>";

            if ($etiquetas[$i][3] != "1") {
                $conFiltro = true;
            }


            $i = $i + 1;
        }



        if ($conFiltro == true) {
            $num = 0;

            for ($i = 0; $i < count($etiquetas); $i++) {
                if ($etiquetas[$i][3] != "1")
                    $num = $num + 1;
            }

            if ($num == count($etiquetas))
                $conFiltro = false;
        }



        $dia = substr($desde, 0, 2);
        $mes = substr($desde, 3, 2);
        $ano = substr($desde, 6, 4);

        $desde = $ano . "/" . $mes . "/" . $dia;

        $ano = $ano - 1;
        $desdeEstado = $ano . "/" . $mes . "/" . $dia;

        $dia = substr($hasta, 0, 2);
        $mes = substr($hasta, 3, 2);
        $ano = substr($hasta, 6, 4);

        $hasta = $ano . "/" . $mes . "/" . $dia;
        ?>



        <!-- ENVIAR SEGUIMIENTO -->
        <div class="ventana" id="ventana_enviar_seguimiento" style="width:565px; height:254px; margin-left:-280px; margin-top:-127px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Enviar seguimiento</div><div class="ventana_close" onclick="$('#ventana_enviar_seguimiento').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

            <div style="float:left; margin-bottom:20px;">Envia el tracking del envio al destinatario que indique</div>

            <div style="float:left; width:293px; font-family:'negrita', 'negritaIE'">Remitente</div>
            <div style="float:left; width:160px; font-family:'negrita', 'negritaIE'">Destinatario</div>

            <input type="hidden" name="enviar_seguimiento_recogida" id="enviar_seguimiento_recogida"/>

            <input class="input" type="text" name="enviar_seguimiento_remitente" id="enviar_seguimiento_remitente" placeholder="Remitente" style="width:250px; float:left; margin-top:10px;"/>
            <input class="input" type="text" name="enviar_seguimiento_destinatario" id="enviar_seguimiento_destinatario" placeholder="Destinatario" style="width:250px; float:left; margin-top:10px; margin-left:20px;"/>

            <input class="input" type="text" name="enviar_seguimiento_email_destinatario" id="enviar_seguimiento_email_destinatario" placeholder="Email destinatario" style="width:250px; float:left; margin-top:20px; margin-left:292px;"/>

            <div id="enviar_seguimiento_mensaje_grabado" style="float:left; width:564px; background:#b4d143; margin-top:20px; color:#FFF; display:none">
                <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Email enviado correctamente</div>
            </div>

            <button id="enviar_seguimiento_boton_enviar" class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onclick="enviar_seguimiento(document.getElementById('enviar_seguimiento_recogida').value, document.getElementById('enviar_seguimiento_remitente').value, document.getElementById('enviar_seguimiento_destinatario').value, document.getElementById('enviar_seguimiento_email_destinatario').value);">Enviar</button>
        </div>

        <!--seguimiento-->
        <div class="ventana" id="ventana_seguimiento" style="width:750px; height:795px; margin-left:-375px; margin-top:-400px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Seguimiento</div><div class="ventana_close" onclick="$('#ventana_seguimiento').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
            <div id="mostrar_seguimiento" style="float:left; width:100%;"></div>

            <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div>
            <div style="float:left; margin-bottom:20px;">Envía el tracking del envío al destinatario que indique o copia la url al portapapeles</div>
            <div style="float:left; width:385px; font-family:'negrita', 'negritaIE'">Remitente</div>
            <div style="float:left; width:160px; font-family:'negrita', 'negritaIE'">Destinatario</div>
            <input type="hidden" name="enviar_seguimiento_albaran" id="enviar_seguimiento_albaran"/>
            <input class="input" type="text" name="enviar_seguimiento_remitente_r" id="enviar_seguimiento_remitente_r" placeholder="Remitente" style="width:340px; float:left; margin-top:10px;"/>
            <input class="input" type="text" name="enviar_seguimiento_destinatario_r" id="enviar_seguimiento_destinatario_r" placeholder="Destinatario" style="width:340px; float:left; margin-top:10px; margin-left:20px;"/>
            <input class="input" type="text" name="enviar_seguimiento_email_destinatario_r" id="enviar_seguimiento_email_destinatario_r" placeholder="Email destinatario" style="width:340px; float:left; margin-top:20px; margin-left:382px;"/>
            <div id="enviar_seguimiento_mensaje_grabado" style="float:left; width:594px; background:#b4d143; margin-top:20px; color:#FFF; display:none">
                <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Email enviado correctamente</div>
            </div>
            <button id="enviar_seguimiento_boton_enviar" class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onclick="enviar_seguimiento(document.getElementById('enviar_seguimiento_albaran').value, document.getElementById('enviar_seguimiento_remitente_r').value, document.getElementById('enviar_seguimiento_destinatario_r').value, document.getElementById('enviar_seguimiento_email_destinatario_r').value);">Enviar</button>
            <button id="btn_cerrar_seg" class="boton" style="float:right; margin-top: 30px; margin-right:20px; width: 200px;" onclick="$('#ventana_seguimiento').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);">Cerrar</button>
        </div>

        <input type="hidden" name="portapapeles" id="portapapeles" style="border-width:0px; color:#FFF;"/>



        <!-- EDITAR RECOGIDA -->
        <div class="ventana" id="ventana_editar_recogida" style="width:535px; margin-left:-270px; margin-top:-390px; padding:15px; position: absolute;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Editar recogida</div><div class="ventana_close" onclick="$('#ventana_editar_recogida').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

            <div id="datos_editar_recogida" style="float:left; width:100%"></div>
        </div>


        <!-- VER RECOGIDA -->
        <div class="ventana" id="ventana_ver_recogida" style="width:750px; margin-left:-375px; margin-top:-390px; padding:15px; position: absolute;">
            <div style="float:left; width:100%"><div class="ventana_titulo">&nbsp;</div><div class="ventana_close" onclick="$('#ventana_ver_recogida').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

            <div id="datos_ver_recogida" style="float:left; width:100%"></div>
        </div>



        <!-- APLI -->
        <div class="ventana" id="ventana_apli" style="width:300px; height:450px; margin-left:-150px; margin-top:-225px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Etiqueta A4 (4etiq)</div><div class="ventana_close" onclick="$('#ventana_apli').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>


            <div style="float: left; width: 100%">Selecciona donde empezará a imprimir las etiquetas</div>

            <div style="float: left; width: 100%; height: 355px; background: #FFF; margin-top: 20px;">
                <div class="etiqueta_apli" onclick="generar_etiqueta_apli(1);">1</div>
                <div class="etiqueta_apli" onclick="generar_etiqueta_apli(2);">2</div>
                <div class="etiqueta_apli" onclick="generar_etiqueta_apli(3);">3</div>
                <div class="etiqueta_apli" onclick="generar_etiqueta_apli(4);">4</div>
            </div>
        </div>

        <!-- AC-111/AC-115 -->
        <!-- APLI INTERNACONAL-->
        <div class="ventana" id="ventana_apli_internacional" style="width:300px; height:450px; margin-left:-150px; margin-top:-225px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Etiqueta A4 (4etiq)</div><div class="ventana_close" onclick="$('#ventana_apli_internacional').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>


            <div style="float: left; width: 100%">Selecciona donde empezará a imprimir las etiquetas</div>

            <div style="float: left; width: 100%; height: 355px; background: #FFF; margin-top: 20px;">
                <div class="etiqueta_apli" onclick="generar_etiqueta_apli_internacional(1);">1</div>
                <div class="etiqueta_apli" onclick="generar_etiqueta_apli_internacional(2);">2</div>
                <div class="etiqueta_apli" onclick="generar_etiqueta_apli_internacional(3);">3</div>
                <div class="etiqueta_apli" onclick="generar_etiqueta_apli_internacional(4);">4</div>
            </div>
        </div>

        <!-- AC-111/AC-116 -->
        <!--********************************************************* -->
        <!-- APLI MASIVO-->
        <div class="ventana" id="ventana_apli_masivo" style="width:300px; height:450px; margin-left:-150px; margin-top:-225px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Etiqueta A4 (4etiq)</div><div class="ventana_close" onclick="$('#ventana_apli_masivo').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>


            <div style="float: left; width: 100%">Selecciona donde empezará a imprimir las etiquetas</div>

            <div style="float: left; width: 100%; height: 355px; background: #FFF; margin-top: 20px;">
                <div class="etiqueta_apli" onclick="inicioApliMasivo(1);">1</div>
                <div class="etiqueta_apli" onclick="inicioApliMasivo(2);">2</div>
                <div class="etiqueta_apli" onclick="inicioApliMasivo(3);">3</div>
                <div class="etiqueta_apli" onclick="inicioApliMasivo(4);">4</div>
            </div>
        </div>
        <!--********************************************************* -->



        <table id="tabla_recogidas" cellspacing="0" cellpadding="0" width="100%">
            <thead>
                <tr class="header" style="text-align:left">
                    <!-- AC-111/AC-117 -->    
                    <th style="white-space:nowrap;"><div style='margin-left: -8px;'><input type="checkbox" name="selectAllShipments" id="selectAllShipments" style="display: block;" class="checkRecogidas_all" onchange="toggleSeleccionRecogidas();"></div></th>
                    
                    <?php 
                    if ($_SESSION['avisoGestionIncidencia'] == 1){
                        ?><th id="tabla_recogidas_gestion_pendiente">&nbsp;</th><?php
                    }?>
                    <th id="tabla_recogidas_estado">Estado</th>
                    <th id="tabla_recogidas_fecha-estado">Fecha estado</th>
                    <th id="tabla_recogidas_recogida">Recogida</th>
                    <th id="tabla_recogidas_referencia">Referencia</th>
                    <th id="tabla_recogidas_albaran">Albarán</th>
                    <th id="tabla_recogidas_gls">GLS</th>
                    <th id="tabla_recogidas_parcel_number">Parcel Number</th>
                    <th id="tabla_recogidas_fecha_solicitud">Fecha solicitud</th>                    
                    <th id="tabla_recogidas_departamento">Departamento</th>
                    <th id="tabla_recogidas_servicio">Servicio</th>
                    <th id="tabla_recogidas_bulto">Bulto</th>
                    <th id="tabla_recogidas_peso">Peso</th>
                    <th id="tabla_recogidas_remitente">Remitente</th>
                    <th id="tabla_recogidas_poblacion_origen">Población</th>
                    <th id="tabla_recogidas_destinatario">Destinatario</th>
                    <th id="tabla_recogidas_tags">Tags</th>
                    <th id="tabla_recogidas_menu"></th>
                </tr>
            </thead>
            <tbody>

                <?php
                $consulta = "SELECT 				
				(SELECT CONCAT(e.nombreParaCliente,';',DATE_FORMAT(se.fecha, '%d-%m-%Y %H:%i'),';',e.color) FROM recogidasseguimiento se JOIN estados e ON se.estado=e.idEstado WHERE se.idRecogida=r.idRecogida AND se.estado IN ('R0','R3','R4','R5','1','11','2','3','5','7','71','9','90','12','13') ORDER by se.fecha DESC, se.idRecogidaSeguimiento DESC LIMIT 1),												
                r.idRecogida,
                r.referencia,
                r.albaran,
                r.subAlbaran,
                DATE_FORMAT(r.fechaSolicitud, '%d-%m-%Y'),
                r.codigoDepartamento,
                (
                    SELECT s.`nombre` 
                    FROM servicios s
                    WHERE s.`idServicio` = r.servicio
                ),
                r.bultos,
                r.peso,
                r.remitente,
                r.poblacionOrigen,
                r.destinatario,
                r.inactivo,
                group_concat(ce.nombre),
                group_concat(ce.color),
                r.paisOrigen,
                r.paisDestino,
                CONCAT(r.albaranRecogida, r.subAlbaranRecogida),
                SUBSTRING(mar.albruta, 1, 14),
                mar.parcelNumber, 
                IFNULL((count(gi.idMensaje)),0) as cantidadMensajes,
                (SELECT concat(gi2.tipo, '|', IFNULL(gi2.fecha_lectura, 'SIN FECHA')) from gestion_incidencias gi2 where gi2.idrecogida = r.idRecogida order by gi2.idMensaje DESC limit 1) as ultimoTipo,
                (SELECT count(gi3.idMensaje) FROM gestion_incidencias as gi3 WHERE gi3.idUsuario = '" . $_SESSION["idUsuario"] . "' AND gi3.idrecogida = r.idRecogida) as participado
                FROM recogidas r 
                LEFT JOIN `recogidastags`  rt on r.idrecogida = rt.idrecogida
                LEFT JOIN `clientesetiquetas` ce on rt.idetiqueta = ce.idetiqueta 
                LEFT JOIN matchingalbruta mar ON mar.albmyimpackta = CONCAT(r.albaran, r.subAlbaran)
                LEFT JOIN gestion_incidencias gi on gi.idrecogida = r.idRecogida";


                $consulta = $consulta . " WHERE " . $tipo . " between '$desde' AND '$hasta' AND r.idCliente='$idCliente' AND r.anulado='0' " . $departamentoLigado;


                $consulta = $consulta . " AND r.idRecogida NOT IN (SELECT idRecogida FROM solicituddevolucion WHERE idRecogida is not NULL) ";
                
                //tiquet 8902: Recos con destinatario = ENVÍOS PARA DIFERENTES DESTINOS no se ven.
                $consulta = $consulta . " AND r.destinatario <> 'ENVÍOS PARA DIFERENTES DESTINOS' ";


                if ($_SESSION["recogidasGrupo"] == "1")
                    $consulta = $consulta . " AND r.idUsuario IN(SELECT idUsuario FROM clientesusuariosgrupos WHERE idGrupo='" . $_SESSION["idGrupo"] . "') ";
                else if ($_SESSION["recogidasUsuario"] == 1)
                    $consulta = $consulta . " AND r.idUsuario='" . $_SESSION["idUsuario"] . "'";


                if ($conFiltro == true) {
                    $filtroEtiquetas = " AND rt.idEtiqueta IN (";
                    for ($i = 0; $i < count($etiquetas); $i++) {
                        if ($etiquetas[$i][3] == "1") {
                            if ($filtroEtiquetas == " AND rt.idEtiqueta IN (")
                                $filtroEtiquetas = $filtroEtiquetas . "'" . $etiquetas[$i][0] . "'";
                            else
                                $filtroEtiquetas = $filtroEtiquetas . ", '" . $etiquetas[$i][0] . "'";
                        }
                    }

                    $filtroEtiquetas = $filtroEtiquetas . ") GROUP BY r.idRecogida, r.referencia, r.albaran, r.subAlbaran, r.fechaSolicitud, r.codigoDepartamento, r.servicio, r.bultos, r.peso, r.remitente, r.poblacionOrigen, r.destinatario, r.inactivo, r.paisOrigen, r.paisDestino, r.albaranRecogida, r.subAlbaranRecogida, mar.albruta, mar.parcelNumber";


                    $consulta = $consulta . $filtroEtiquetas;
                }else {
                    $consulta = $consulta . " GROUP BY r.idRecogida, r.referencia, r.albaran, r.subAlbaran, r.fechaSolicitud, r.codigoDepartamento, r.servicio, r.bultos, r.peso, r.remitente, r.poblacionOrigen, r.destinatario, r.inactivo, r.paisOrigen, r.paisDestino, r.albaranRecogida, r.subAlbaranRecogida, mar.albruta, mar.parcelNumber";
                }

                
                $result = mysqli_query($link, $consulta);

                /*echo "<pre>";
                print_r($consulta); die;*/

                while ($pos = mysqli_fetch_array($result)) {
                    
                    if (!empty($pos[0])) {
                        $datos = explode(";", $pos[0]);

                        $estado = $datos[0];
                        $fechaEstado = $datos[1];
                        $color = $datos[2];

                        if ($estado == "Anulado") {
                            $estado = "No realizada";
                            $color = "#ea7777";
                        }
                    } else {
                        $estado = "";
                        $fechaEstado = "";
                        $color = "";
                    }
                    if ($pos[13] == "1" || $pos[13] == 1) {
                        $estado = "Pendiente aprobación";
                        $color = "#FF5733";
                    }
                    $arrayEtiquetas = $pos[14];
                    $pattern = "/,/";
                    $arrayEtiquetas = preg_split($pattern, $arrayEtiquetas);

                    $arrayEtiquetasColor = $pos[15];
                    $arrayEtiquetasColor = preg_split($pattern, $arrayEtiquetasColor);


                    $impresion_etiqueta = "false";
                    //AC-111/AC-112 Creamos variable de control
                    $internacional = 0;

                    if(strtoupper($pos[17]) == 'ESPAÑA' && strtoupper($pos[16]) == 'ESPAÑA')
                    {
                        $impresion_etiqueta = "true";
                    }else{
                        //AC-111/AC-112 asignamos valor si es internacional.
                        $internacional = 1;
                    }

                    // IGDR-8

                    if($pos[22] != null){
                        $tipo = explode("|", $pos[22])[0];
                        $fechaLectura = explode("|", $pos[22])[1];
                    }else{
                        $tipo = 0;
                        $fechaLectura = null;
                    }
                    $participado = "0";
                    $participado = $pos[23];
                    
                    $htmlGestiones = "";

                    
                    /*if ($pos[1] == "221719"){
                        
                        echo "TIPO: " . $tipo ." ";
                        echo "FL: " . $fechaLectura ." ";
                        echo "PART: " . $participado ." ";
                    }*/
            
                    if($tipo === "ATC" && (($fechaLectura == "SIN FECHA" && $participado > 0) || (intval($participado) == 0 && $fechaLectura == "SIN FECHA"))){
                        $htmlGestiones = "<img albaran='". $pos[1]. "' class='mensajeUser' src='./img/new_message.png' alt='new_message' height='20px'/>";
                    }

                    ?>
                    <tr bgcolor="#FFFFFF" style="border-bottom: 1px solid #949599;" id="<?php echo 'tabla_recogidas_fila_' . $pos[0]; ?>">
                        <!-- AC-111/AC-117 -->    
                        <td style="white-space:nowrap;"><div><input type="checkbox" name="checkBox<?=$pos[1]?>" id="checkBox<?=$pos[1]?>" style="display: block;" class="checkRecogidas"></div></td>
                        
                        <?php 
                        if ($_SESSION['avisoGestionIncidencia']){
                            ?><td style="white-space:nowrap;"><?php echo $htmlGestiones; ?></td><?php
                        }?>
                        <td style="white-space:nowrap;">		
                            <?php if (!empty($pos[0])) { ?><div style="border: 1px solid <?php echo $color; ?>; color:<?php echo $color; ?>; padding:7px; float:left;"><div style="float:left; white-space:nowrap;"><?php
                                echo ucwords(strtolower($estado));
                                ;
                                ?></div></div><?php } ?>
                        </td>
                        <td style="white-space:nowrap;"><?php echo $fechaEstado; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[1]; ?></td>  
                        <td style="white-space:nowrap;"><?php echo $pos[2]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[3] . $pos[4]; ?></td>        
                        
                        <td style="white-space:nowrap;"><?php echo $pos[19]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[20]; ?></td>
                        
                        <td style="white-space:nowrap;"><?php echo $pos[5]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[6]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[7]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[8]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[9]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[10]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[11]; ?></td>
                        <td style="white-space:nowrap;"><?php echo $pos[12]; ?></td>
                        <td style="white-space:nowrap;">
                            <?php
                            $html = "";
                            for ($i = 0; $i < count($arrayEtiquetas); $i++) {
                                $html .= '<div class="etiqueta" style="cursor:default; background:#' . $arrayEtiquetasColor[$i] . '">';
                                $html .='<div style="float:left; margin-top:3px; white-space: nowrap;">' . $arrayEtiquetas[$i] . '</div>';
                                $html .='</div>';
                            }
                            echo $html;
                            ?>
                        </td>
                        <!-- AC-111/AC-113 Cambiamos la propiedad en el onclik a true, asi siempre se vera el menu de la etiquetas. -->
                        <!-- AC-111/AC-112 Agregamos parametro extra a la funcion, para poder determinar si es inter o no.. -->
                        <!-- AC-111/AC-116 Agregamos un guid para identificar el boton. -->
                        <td align="right"><img guid="menuButton_<?=$pos[1]?>" id="boton_mostrar_menu_individual_recogida" style="cursor:pointer;" onclick="mostrar_menu_recogida('<?php echo $pos[1]; ?>', true, '<?php echo $pos[18]; ?>', event.pageY, event.pageX, <?=$internacional?>);" src="img/menu2.png" width="5" height="20" /></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>


        <div id="menu_individual_recogida" style="float:left; position:absolute; z-index:1; width:180px; color:#FFF; display:none;"></div>
        <!--AC-111/AC-116 Ponemos el menu de acciones masivas-->
        <div id="menu_acciones_masivas" style="float:left; position:absolute; z-index:1; width:210px; color:#FFF; display:none;"></div>





        <script>
            /****************************************
             *			FRANC 14/05/19
             ****************************************/

            function solicitar_recogida(recogida) {
                $('#cargando').fadeIn(100);

                var parametros = {"recogida": recogida};

                $.ajax({
                    data: parametros,
                    url: 'comprobar_recogida.php',
                    type: 'post',
                    success: function (response) {
                        $("html, body").animate({scrollTop: 0}, 600);



                        limpiar_formulario_nueva_recogida();

                        console.log(response);


                        if (document.getElementById('nueva_recogida_formulario_formulario').style.display == "none") {
                            nuevaRecogidaRemitente = response[5];
                            nuevaRecogidaCpOrigen = response[6];
                            nuevaRecogidaPoblacionOrigen = response[7];
                            nuevaRecogidaDireccionOrigen = response[8];
                            nuevaRecogidaTelefonoOrigen = response[14];
                            nuevaRecogidaEmailOrigen = response[16];
                            nuevaRecogidaContacto = response[17];
                            nuevaRecogidaPaisOrigen = response[12];
                            var html = "";

                            html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaPaisOrigen + '</div>';
                            html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaRemitente + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código remitente:</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaDireccionOrigen + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaCpOrigen + '&nbsp;' + nuevaRecogidaPoblacionOrigen + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + nuevaRecogidaTelefonoOrigen + '</div>';
                            html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + nuevaRecogidaEmailOrigen + '</div>';
                            document.getElementById('datos_remitente').innerHTML = html;
                            document.getElementById('nueva_recogida_observaciones_recogida').style.display = "block";
                            html = "";
                            html = html + '<div style="float:left; width: 150px; height: 16px; overflow: hidden;">' + nuevaRecogidaPaisOrigen + '</div>';

                            if (permisoForzarRecogidaContacto == "0") {
                                html = html + '<div style="float:left; margin-left: 15px; cursor:pointer;" onclick="abrir_editar_origen();" onmousemove="mostrar_title(\'Editar origen\', event.pageY, event.pageX)" onmouseout="ocultar_title();"><img src="img/editar2.png" width="14" height="14"></div>'
                            }

                            html = html + '<div style="float:left; width: 180px; height: 16px; overflow: hidden;">' + nuevaRecogidaRemitente + '</div>';
                            html = html + '<div style="float:left; width: 180px; height: 50px; overflow: hidden;">' + nuevaRecogidaDireccionOrigen + ', ' + nuevaRecogidaCpOrigen + ' ' + nuevaRecogidaPoblacionOrigen + '</div>';
                            document.getElementById('nueva_recogidas_resumen_origen').innerHTML = html
                            html = '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaPaisOrigen + '</div>';
                            html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaRemitente + '</div>';
                            html = html + '<div style="float:left; width: 100%; height: 16px; overflow: hidden;">' + nuevaRecogidaDireccionOrigen + ', ' + nuevaRecogidaCpOrigen + ' ' + nuevaRecogidaPoblacionOrigen + '</div>';
                            document.getElementById('nueva_recogidas_resumen_origen_resumen').innerHTML = html
                            document.getElementById('nueva_recogida_buscar_remitente').value = "";
                            document.getElementById('boton_nueva_recogida_siguiente_origen').style.marginTop = "58px";





                            nuevaRecogidaDestinatario = response[2];
                            nuevaRecogidaCp = response[9];
                            nuevaRecogidaPoblacion = response[10];
                            nuevaRecogidaDireccion = response[11];
                            nuevaRecogidaTelefono = response[18];
                            nuevaRecogidaMovil = response[19];
                            nuevaRecogidaEmail = response[21];
                            nuevaRecogidaPais = response[13];


                            var propia = false;



                            for (i = 0; i < direccionesDestino.length; i++) {
                                if (nuevaRecogidaDestinatario.toUpperCase() == direccionesDestino[i][1].toUpperCase() && nuevaRecogidaCp.toUpperCase() == direccionesDestino[i][2].toUpperCase() && nuevaRecogidaPoblacion.toUpperCase() == direccionesDestino[i][3].toUpperCase() && nuevaRecogidaDireccion.toUpperCase() == direccionesDestino[i][4].toUpperCase() && nuevaRecogidaPais.toUpperCase() == direccionesDestino[i][8].toUpperCase()) {
                                    propia = true;


                                    if (nuevaRecogidaIdDireccionDestino != 0)
                                        document.getElementById('nueva_recogida_direccion_origen_' + nuevaRecogidaIdDireccionDestino).style.borderColor = "#f0f0f1"


                                    nuevaRecogidaIdDireccionDestino = direccionesDestino[i][0];
                                    document.getElementById('nueva_recogida_direccion_origen_' + nuevaRecogidaIdDireccionDestino).style.borderColor = "#1ac1f0";
                                }
                            }



                            if (propia == false) {
                                cambiar_introduccion_destino('destinatarios');

                                var html = "";
                                html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaPais + '</div>';
                                html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 10px;  margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaDestinatario + '</div>';
                                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario:</div>';
                                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaDireccion + '</div>';
                                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + nuevaRecogidaCp + '&nbsp;' + nuevaRecogidaPoblacion + '</div>';
                                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + nuevaRecogidaTelefono + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Móvil: ' + nuevaRecogidaMovil + '</div>';
                                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:12px;">' + nuevaRecogidaEmail + '</div>';
                                document.getElementById('datos_destinatario').innerHTML = html;


                                document.getElementById('boton_anadir_mis_direcciones').style.marginTop = "19px";
                                document.getElementById('boton_nueva_recogida_siguiente_destino').style.marginTop = "25px";
                            }




                            document.getElementById('nueva_recogida_referencia').value = response[22];




                            if (response[23].trim().length > 0) {
                                for (i = 0; i < departamentos.length; i++) {
                                    if (departamentos[i][1] == response[23]) {
                                        nuevaRecogidaDepartamento = departamentos[i][1];
                                        document.getElementById('nueva_recogida_departamento_nombre').value = departamentos[i][2];
                                    }
                                }
                            }



                            if (response[34] != null) {
                                for (i = 0; i < arrayCentrosDeCoste.length; i++) {
                                    if (arrayCentrosDeCoste[i][0] == response[34]) {
                                        global_centroDeCoste = arrayCentrosDeCoste[i][0];
                                        document.getElementById('nueva_recogida_centro_coste_nombre').value = arrayCentrosDeCoste[i][2];
                                    }
                                }
                            }







                            document.getElementById('nueva_recogida_bultos').value = response[26];
                            document.getElementById('nueva_recogida_peso').value = response[25];
                            document.getElementById('nueva_recogida_reembolso').value = response[27];



                            if (response[28] == "S")
                                document.getElementById('nueva_recogida_retorno').checked = true;


                            if (response[29] == "S")
                                document.getElementById('nueva_recogida_sabado').checked = true;


                            if (response[30] == "S")
                                document.getElementById('nueva_recogida_albaran_cliente').checked = true;


                            if (response[31] == "S")
                                document.getElementById('nueva_recogida_aviso_sms').checked = true;


                            if (response[32] == "S")
                                document.getElementById('nueva_recogida_aviso_email_destino').checked = true;


                            if (response[33] == "S")
                                document.getElementById('nueva_recogida_aviso_email_origen').checked = true;



                            var tags = response[35];

                            for (i = 0; i < tags.length; i++) {
                                var tag = tags[i];

                                nuevaRecogidaEtiquetas.push(tag);
                            }


                            dibujar_etiqueta('listado_nueva_recogida_etiquetas');




                            document.getElementById('nueva_recogida_observaciones_recogida').value = response[15];
                            document.getElementById('nueva_recogida_observaciones_envio').value = response[20];




                            canalizacion(nuevaRecogidaCpOrigen, nuevaRecogidaPoblacionOrigen, 'listado_buscar_remitente');
                            canalizacion(nuevaRecogidaCp, nuevaRecogidaPoblacion, 'listado_buscar_destinatario');


                            document.getElementById('nueva_recogida_servicio').value = response[24];
                        } else {

                            document.getElementById('nueva_recogida_formulario_referencia').value = response[22];




                            if (response[23].trim().length > 0) {
                                for (i = 0; i < departamentos.length; i++) {
                                    if (departamentos[i][1] == response[23]) {
                                        nuevaRecogidaDepartamento = departamentos[i][1];
                                        document.getElementById('nueva_recogida_formulario_departamento_nombre').value = departamentos[i][2];
                                    }
                                }
                            }



                            if (response[34] != null) {
                                for (i = 0; i < arrayCentrosDeCoste.length; i++) {
                                    if (arrayCentrosDeCoste[i][0] == response[34]) {
                                        global_centroDeCoste = arrayCentrosDeCoste[i][0];
                                        document.getElementById('nueva_recogida_formulario_centro_coste_nombre').value = arrayCentrosDeCoste[i][2];
                                    }
                                }
                            }





                            document.getElementById('nueva_recogida_formulario_pais_origen').value = response[12];
                            document.getElementById('nueva_recogida_formulario_remitente').value = response[5];
                            document.getElementById('nueva_recogida_formulario_contacto').value = response[17];
                            document.getElementById('nueva_recogida_formulario_cp_origen').value = response[6];
                            document.getElementById('nueva_recogida_formulario_poblacion_origen').value = response[7];
                            document.getElementById('nueva_recogida_formulario_direccion_origen').value = response[8];
                            document.getElementById('nueva_recogida_formulario_telefono_origen').value = response[14];
                            document.getElementById('nueva_recogida_formulario_email_origen').value = response[16];
                            document.getElementById('nueva_recogida_formulario_observaciones_recogida').value = response[15];




                            document.getElementById('nueva_recogida_formulario_pais_destino').value = response[13];
                            document.getElementById('nueva_recogida_formulario_buscar_destinatario').value = response[2];
                            document.getElementById('nueva_recogida_formulario_cp_destino').value = response[9];
                            document.getElementById('nueva_recogida_formulario_poblacion_destino').value = response[10];
                            document.getElementById('nueva_recogida_formulario_direccion_destino').value = response[11];
                            document.getElementById('nueva_recogida_formulario_telefono_destino').value = response[18];
                            document.getElementById('nueva_recogida_formulario_movil_destino').value = response[19];
                            document.getElementById('nueva_recogida_formulario_email_destino').value = response[21];
                            document.getElementById('nueva_recogida_formulario_observaciones_envio').value = response[20];


                            document.getElementById('nueva_recogida_formulario_bultos').value = response[26];
                            document.getElementById('nueva_recogida_formulario_peso').value = response[25];
                            document.getElementById('nueva_recogida_formulario_reembolso').value = response[27];



                            if (response[28] == "S")
                                document.getElementById('nueva_recogida_formulario_retorno').checked = true;


                            if (response[29] == "S")
                                document.getElementById('nueva_recogida_formulario_sabado').checked = true;


                            if (response[30] == "S")
                                document.getElementById('nueva_recogida_formulario_albaran_cliente').checked = true;


                            if (response[31] == "S")
                                document.getElementById('nueva_recogida_formulario_aviso_sms').checked = true;


                            if (response[32] == "S")
                                document.getElementById('nueva_recogida_formulario_aviso_email_destino').checked = true;


                            if (response[33] == "S")
                                document.getElementById('nueva_recogida_formulario_aviso_email_origen').checked = true;



                            var tags = response[35];

                            for (i = 0; i < tags.length; i++) {
                                var tag = tags[i];

                                nuevaRecogidaEtiquetas.push(tag);
                            }


                            dibujar_etiqueta('listado_nueva_recogida_formulario_etiquetas');


                            canalizacion(document.getElementById('nueva_recogida_formulario_cp_origen').value, document.getElementById('nueva_recogida_formulario_poblacion_origen').value, 'listado_formulario_buscar_codigo_postal_origen');
                            canalizacion(document.getElementById('nueva_recogida_formulario_cp_destino').value, document.getElementById('nueva_recogida_formulario_poblacion_destino').value, 'listado_formulario_buscar_codigo_postal_destino');

                            document.getElementById('nueva_recogida_formulario_servicio').value = response[24];

                        }



                        $('#cargando').fadeOut(100);

                    }, dataType: "json"
                });
            }


            /*
             * Francisco 16/05/2019
             */
            function abrir_ventana_seguimiento(albaran) {
                $('#sombra').fadeIn(100);
                var parametros = {"recogida": albaran};
                $.ajax({
                    data: parametros,
                    url: 'cargar_seguimiento-recogidas.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_seguimiento").html(response);
                        
                        $.ajax({
                            data: parametros,
                            url: 'comprobar_recogida.php',
                            type: 'post',
                            success: function (response) {
                                document.getElementById('enviar_seguimiento_remitente_r').value = response[5];
                                document.getElementById('enviar_seguimiento_destinatario_r').value = response[2];
                                document.getElementById('enviar_seguimiento_email_destinatario_r').value = response[3];
                                document.getElementById('enviar_seguimiento_albaran').value = albaran;

                                $('#ventana_seguimiento').delay(100);
                                $('#ventana_seguimiento').fadeIn(300);
                                
                                document.getElementById('portapapeles').value = "https://seguimiento.impackta.com/index.php?albaran=" + albaran;
                            }, dataType: "json"
                        });
                    }
                });
            }


            //AC-111/AC-117
            //maximo 25 recogidas seleccionadas.
            var maximoNumeroAlbaranesSeleccionados = 25;
            $(".checkRecogidas").change(function (){
                
                elementos = $("input[id^=checkBox]:checked");
                var albaranesSeleccionados = elementos.length;
                if(albaranesSeleccionados > maximoNumeroAlbaranesSeleccionados){
                    $(this).removeAttr("checked");
                }
            });

             //AC-111/AC-117
            //funcion que marca o desmarca todos las reocigdas
            function toggleSeleccionRecogidas(){
                if($("input[id=selectAllShipments]").is(":checked")){
                    $("input[id^=checkBox]").each(function (index, element){
                        $(this).prop( "checked", true );
                    });
                }else{
                    $("input[id^=checkBox]").each(function (index, element){
                        $(this).prop( "checked", false );
                    });
                }
            }

            //AC-111/AC-116
             /**
                @date: 2022-06-21
                @description: Function que musetra el menu de acciones masivas
                @param: Null
                @return: Null
                @tag: recogidas
                @tag: acciones masivas
                @task: AC-116
                @sprint: AC-111
            */
            function mostrar_menu_masivo(top, left){
                var html = "";
                html += '<div onclick="accion_masiva(\'zebra\');" id="menu_masivo_etiqueta_zebra"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta en Zebra</div></div>';
                html += '<div onclick="accion_masiva(\'pdf\');" id="menu_masivo_etiqueta_pdf"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta PDF</div></div>';
                html += '<div onclick="accion_masiva(\'apli\');" id="menu_masivo_etiqueta_apli"style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:10px; margin-top: 9px; width:30px;"><img src="img/etiqueta_apli.png" width="17" height="18" /></div><div style="float:left; margin-top: 11px;">Etiqueta A4 (4etiq)</div></div>';
                html += '<div onclick="accion_masiva(\'pod\')" id="menu_masivo_pod" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/pod.png" width="16" height="21" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Ver POD</div></div>';
                
                top = top + 15;
                left = left - 165;

                document.getElementById('menu_acciones_masivas').innerHTML = html;
                document.getElementById('menu_acciones_masivas').style.top = top + "px";
                document.getElementById('menu_acciones_masivas').style.left = left + "px";

                $('#menu_acciones_masivas').toggle();
            }

            var bypass = 0;

            //AC-111/AC-116
            /**
                @date: 2022-06-21
                @description: Function controlador, que ejecutara las acciones masivas.
                @param: Null
                @return: Null
                @tag: recogidas
                @tag: acciones masivas
                @task: AC-116
                @sprint: AC-111
            */
            function accion_masiva(accion) {
                console.log(accion);
                //cogemos todos los elementos seleccionados
                elementos = $("input[id^=checkBox]:checked");
                //si no hay albaranes seleccionados, no seguimos.
                if(elementos.length == 0){
                    Swal.fire({
                        text: "No hay recogidas seleccionadas."
                    }); 
                    return;
                }
                
                //con esto eliminamos duplicados.
                albaranes = [...new Set(albaranes)];

                //evaluamos la accion
                switch (accion) {
                    case "pod":
                        elementos.each(function (){
                            var guid = "menuButton_" + $(this).attr("id").split("checkBox")[1];
                            $("img[guid=" + guid + "]").click();
                            $("#menu_individual_recogida").hide();
                            $("#menu_individual_recogida_pod_entrega").click();       
                        })
                    break;
                    case "zebra":
                        $('#cargando').fadeIn(100);
                        //cogemos todos los albaranes y hacemos llamada ajax
                        var albaranes = [];
                        elementos.each(function (){
                            albaranes.push($(this).attr("id").split("checkBox")[1]);
                        });
                        $.ajax({
                            data: {"albaranes": albaranes, "tipo": "recogidaR"},
                            url: 'etiquetas_ZPL.php',
                            type: 'POST',
                            success: function (response) {
                                download(response, 'text/plain', generateGuid() +'.tle')
                            }
                        }).always(function (dataOrjqXHR, textStatus, jqXHRorErrorThrown) { $('#cargando').fadeOut(100); });
                    break;
                    
                    case "pdf":
                        $('#cargando').fadeIn(100);
                        
                        var albaranes = [];
                        //cogemos todos los elementos seleccionados
                        elementos = $("input[id^=checkBox]:checked");
                        elementos.each(function (){
                            albaranes.push($(this).attr("id").split("checkBox")[1]);
                        });
                        //cuando se selecciona todo, pilla los dos checkbox, el de la columna fija y la que se mueve.
                        //con esto eliminamos duplicados.
                        albaranes = [...new Set(albaranes)];
                        window.open("etiquetas_PDF.php?tipo=recogida&albaranes=" + JSON.stringify(albaranes));
                        setTimeout(() => {
                            $('#cargando').fadeOut(100);
                        }, albaranes.length*1250);
                    break
                    case "apli":
                        $('#sombra').fadeIn(100);
                        $('#ventana_apli_masivo').delay(100);
                        $('#ventana_apli_masivo').fadeIn(300);
                    break
                    default:
                    break;
                }
            }

            //AC-111/AC-116
            /**
                @date: 2022-06-21
                @description: Function que descarga en local un archivo
                @param: content: el contenido del archivo.
                @param: mimeType: el tipo de archivo, en formato type/mime.
                @param: filename: el nombre el archivo a bajar, incluye extension.
                @return: Null
                @tag: recogidas
                @tag: acciones masivas
                @task: AC-116
                @sprint: AC-111
            */
            function download(content, mimeType, filename){
                var a = document.createElement('a')
                var blob = new Blob([content], {type: mimeType})
                var url = URL.createObjectURL(blob)
                a.setAttribute('href', url)
                a.setAttribute('download', filename)
                a.click()
            }

            //AC-111/AC-116
            /**
                @date: 2022-06-21
                @description: Function que genera un guid unico.
                @param: Null
                @return: string
                @tag: recogidas
                @tag: acciones masivas
                @task: AC-116
                @sprint: AC-111
            */
            function generateGuid() {
                return ([1e7]+-1e3+-4e3+-8e3+-1e11).replace(/[018]/g, c =>
                    (c ^ crypto.getRandomValues(new Uint8Array(1))[0] & 15 >> c / 4).toString(16)
                );
            }

            //AC-111/AC-116
            /**
                @date: 2022-06-21
                @description: Function que desencadena la impresion de APLI.
                @param: n: posicion inicial de la impresion.
                @return: Null
                @tag: recogidas
                @tag: acciones masivas
                @task: AC-116
                @sprint: AC-111
            */
            function inicioApliMasivo(n){
                $('#cargando').fadeIn(100);
                //cogemos todos los albaranes y hacemos llamada ajax
                var albaranes = [];
                //cogemos todos los elementos seleccionados
                elementos = $("input[id^=checkBox]:checked");
                elementos.each(function (){
                    albaranes.push($(this).attr("id").split("checkBox")[1]);
                });
                //cuando se selecciona todo, pilla los dos checkbox, el de la columna fija y la que se mueve.
                //con esto eliminamos duplicados.
                albaranes = [...new Set(albaranes)];
                // $.ajax({
                //     data: {"albaranes": albaranes, "num": n},
                //     url: 'etiquetas_APLI.php',
                //     type: 'POST',
                //     success: function (response) {
                //         for (let index = 0; index < response.length; index++) {
                //             const element = response[index];
                //             window.open(element);
                //         }
                //         $('#cargando').fadeOut(100);
                //     }, dataType: 'json'
                // }).always(function (dataOrjqXHR, textStatus, jqXHRorErrorThrown) { 
                //     $('#cargando').fadeOut(100); 
                //     $('#sombra').fadeOut(100); 
                //     $('#ventana_apli_masivo').delay(100);
                //     $('#ventana_apli_masivo').fadeOut(300);
                // });


                window.open("etiqueta_recogida_apli.php?masivo=recogida&inicio=" + n + "&albaranes=" + JSON.stringify(albaranes));
                setTimeout(() => {
                    $('#cargando').fadeOut(100); 
                    $('#sombra').fadeOut(100); 
                    $('#ventana_apli_masivo').delay(100);
                    $('#ventana_apli_masivo').fadeOut(300);
                }, albaranes.length*1250);

            }

            $(".mensajeUser").hover(function(){
                    $(this).prop("src", "./img/new_message_over.png");
                }, 
                function(){
                    $(this).prop("src", "./img/new_message.png");
                }
            );

            $(".mensajeUser").click(function (){
                var albaranTemporal = $(this).attr("albaran");
                gestionar(albaranTemporal);
            });
        </script>
