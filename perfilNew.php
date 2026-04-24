<?php
include('connect.php');
include 'menu_izquierda.php';
include 'menu_superior.php';

if ($_SESSION["calificacionCliente"] == "M" || $_SESSION["calificacionCliente"] == "I") {
    if ($_SESSION["calificacionCliente"] == "M") {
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
//$_SESSION["tipoUsuario"];

$fechaActual = date("d/m/Y");
$servicios = $_SESSION["servicios"];
$idUsuario = $_SESSION["idUsuario"];
$idGrupo = 0;
$tipoUsuario = $_SESSION["tipoUsuario"];
if (isset($_GET["tipoUsuario"])) {
    $tipoUsuario = $_GET["tipoUsuario"];
}
$consulta = "SELECT permisoConsultarAlbaran, permisoRecogidas, permisoIncidencias, permisoPedidos, permisoGestionStock, permisoNuevasEntradas, permisoNuevasSalidas, permisoFollowup, permisoFacturas, permisoTarifas, permisoPresupuesto, permisoAdministracion3, permisoContactos, permisoPedidosLogistica, contactosUsuario, tipo, enviosUsuario, recogidasUsuario, permisoNuevoAlbaran, idDireccionHabitual, permisoLlegadas, tagsMin, maxPedidosSemana, permisoLogisticaMasivo, permisoForzarRecogidaContacto, permisoConfiguracion, permisoServicios, permisoDevoluciones FROM clientesusuarios WHERE idUsuario='" . $idUsuario . "'";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir)) {
    $permisoAdministacion = $pos[11];
    $permisoFacturas = $pos[8];
    $permisoTarifas = $pos[9];
    $permisoPresupuesto = $pos[10];
    $permisoContactos = $pos[12];
    $permisoNuevoAlbaran = $pos[18];
    $permisoConsultarAlbaran = $pos[0];
    $permisoRecogidas = $pos[1];
    $permisoIncidencias = $pos[2];
    $permisoPedidos = $pos[3];
    $permisoFollowup = $pos[7];
    $permisoGestionStock = $pos[4];
    $permisoNuevasEntradas = $pos[5];
    $permisoNuevasSalidas = $pos[6];
    $permisoPedidosLogistica = $pos[13];
    $contactosUsuario = $pos[14];

    if ($tipoUsuario == "") {
        $tipoUsuario = $pos[15];
    }

    $enviosUsuario = $pos[16];
    $recogidasUsuario = $pos[17];
    $permisoLlegadas = $pos[20];
    $tagsMin = $pos[21];
    $maxPedidosSemana = $pos[22];
    $permisoLogisticaMasivo = $pos[23];
    $permisoForzarRecogidaContacto = $pos[24];
    $permisoConfiguracion = $pos[25];
    $permisoServicios = $pos[26];
    $permisoDevoluciones = $pos[27];
    ?>
    <script>
        idDireccionHabitual = '<?php echo $pos[19]; ?>';
    </script>
    <?php
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Impackta - Perfil</title>
        <link rel="stylesheet" href="">
        <style>
            input:focus,
            select:focus,
            textarea:focus,
            button:focus {
                outline: none;
            }

            #botonesFlotantes{
                display: none;
            }

            .seleccionado{
                color: white;
                background-color: #29C1F0;
            }
            .tab{
                color: white;
                font-weight: 700;
                border-radius: 8px 8px 0 0;
                border: none;
                padding: 5px 20px;
                margin-right: 10px;
            }

            .tab2{
                color: white;
                font-weight: 700;
                border-radius: 8px 8px 0 0;
                border: none;
                padding: 5px 20px;
                margin-right: 10px;
            }

            .tab-activo{
                background-color: #1bc1f0;
            }	

            .tab-inactivo{
                background-color: #b4bfbe;
            }


            #menu_datos_usuario_usuario{
                float:left;	
                margin-right:40px; 
                width:calc(49% - 20px);
            }


            #menu_datos_usuario_password{
                float:left; 
                width:calc(49% - 20px);
            }

            #menu_datos_usuario_empresa_1{
                float:left;
                margin-right:40px; 
                width:calc(49% - 20px);
            }

            #menu_datos_usuario_empresa_2{
                float:left; 
                width:calc(49% - 20px);
            }

            #menu_datos_usuario_notificaciones{
                float:left; 
                width:calc(100% - 20px);	
            }

            #menu_admin_busqueda{
                float:left;	
                margin-right:40px; 
                width:calc(49% - 20px);
            }

            #menu_admin_filtros{
                float:right; 
                width:32%;
                margin-top: 26px;
            }

            .checks_filtro{
                float: left;
                width: 25%;
            }

            #buscar_usuario{
                width:474px;
            }

            #btnNuevoUsario{
                margin-left: 90px;
                float:left
            }

            #listado_usuarios{
                /*	width:100%; 
                        float:left; 
                        overflow: hidden; 
                        height:170px; 
                        margin-bottom:20px; 
                        margin-top:20px; 
                        font-size:12px;
                        background-color: yellow;*/
            }

            .celda_usuario{
                float:left;	
                margin-right:3px; 
                width:calc(100% / 6 - 6px);
                border: 1px solid silver;
                height: 75px;
                margin-top: 6px;
            }

            .capital{
                text-transform: lowercase;
            }

            .capital::first-letter{
                text-transform: uppercase;
            }

            #separadorUno{
                width: calc(100% - 40px);
            }

            #divParteUno_datosUsuarioSeleccionadoEdicion{
                width: calc(50% - 75px);
                float: left;
            }

            #divParteDos_datosUsuarioSeleccionadoEdicion{
                width: calc(50% - 75px);
                float: left;
            }

            #radiosTipoUserSeleccionado{

            }

            .flotador{
                position: fixed;
                top: 75%;
                width: 160px;
                left: 89%;
                background: white;
                display: block !important;
            }

            #fotoPerfilNuevoUsuario img {
                max-width: 100%;
                max-height: 90px;
                -moz-border-radius: 45px;
                -webkit-border-radius: 45px;
                border-radius: 45px;
            }

            .menu_perfil{
                float:left; 
                width:calc(14% - 30px); 
                cursor:pointer; 
                background:#29C1F0; 
                color:#FFF; 
                font-size: 22px; 
                height: 70px;
                border:solid 2px #29C1F0;
            }

            .tabImage{display:none; width:30px;}


            @media screen and (max-width: 1210px){
                .tabImage{display:block;}
                .tabText{display: none;}
            }


            @media screen and (max-width: 1919px){
                /*nada*/
                #div_listado_usuarios{
                    width: calc(100% - 40px);
                }
                .flotador{
                    position: fixed;
                    top: 70%;
                    width: 160px;
                    left: 89%;
                    background: white;
                    display: block !important;
                }
            }

            @media screen and (max-width: 1615px){

                .tabText{font-size:16px; margin-top:17px !important;}
                .tabTextSpecial{margin-top:-5px !important;}

                #botonGuardarCambiosEdicionUsario{
                    margin-right: 4px !important;
                }
                .flotador{
                    position: fixed;
                    top: 50%;
                    width: 160px;
                    left: 76%;
                    background: white;
                }

                #menu_datos_usuario_usuario{
                    float:left;	
                    margin-right:40px; 
                    width:calc(49% - 30px);
                }


                #menu_datos_usuario_password{
                    float:left; 
                    width:calc(49% - 30px);
                }

                #menu_datos_usuario_empresa_1{
                    float:left;
                    margin-right:40px; 
                    width:calc(49% - 30px);
                }

                #menu_datos_usuario_empresa_2{
                    float:left; 
                    width:calc(49% - 30px);
                }

                #menu_datos_usuario_notificaciones{
                    float:left; 
                    width:calc(100% - 40px);	
                }

                #datos_uno{
                    width: 100%;
                }

                #datos_dos{
                    width: 100%;
                }

                #datos_tres{
                    width: 100%;
                }

                #botonesSiguienteAnterior{
                    width: calc(100% - 50px);
                }

                .checks_filtro{
                    float: left;
                    width: 20%;
                }
                #buscar_usuario{
                    width:300px;
                }

                #menu_admin_busqueda{
                    float:left;	
                    margin-right:40px; 
                    width:49%;
                }
                #btnNuevoUsario{
                    margin-left: 75px;
                    float:left
                }

                .celda_usuario{
                    float:left;	
                    margin-right:3px; 
                    width:calc(100% / 4 - 6px);
                    border: 1px solid silver;
                    height: 75px;
                    margin-top: 6px;
                }

                #contenedor_tab_permisos{
                    width: 1158px;
                }

                #datosUsuarioSeleccionadoEdicion{
                    width: calc(100% - 40px);
                }

                #divParteUno_datosUsuarioSeleccionadoEdicion{
                    width: calc(100% - 181px);
                    margin-bottom:10px;
                }

                #divParteDos_datosUsuarioSeleccionadoEdicion{
                    width: calc(100% - 181px)
                }

                #botonGuardarCambiosEdicionUsario{
                    margin-right: 40px;
                }

                #gestion_permisos{
                    width: calc(100% - 40px);
                }

                #menu_admin_filtros{
                    float:right; 
                    width:42%;
                    margin-top: 26px;
                }
            }

            @media screen and (max-width: 1210px){


                #botonGuardarCambiosEdicionUsario{
                    margin-right: 16px !important;
                }

                #gestion_permisos{
                    width: calc(100% - 40px);
                }

                #menu_datos_usuario_usuario{
                    float:left;	
                    margin-right:40px; 
                    width:calc(49% - 40px);
                }


                #menu_datos_usuario_password{
                    float:left; 
                    width:calc(49% - 40px);
                }

                #menu_datos_usuario_empresa_1{
                    float:left;
                    margin-right:40px; 
                    width:calc(49% - 40px);
                }

                #menu_datos_usuario_empresa_2{
                    float:left; 
                    width:calc(49% - 40px);
                }

                #menu_datos_usuario_notificaciones{
                    float:left; 
                    width:calc(100% - 40px);	
                }

                #menu_admin_busqueda {
                    float: left;
                    margin-right: 40px;
                    width: calc(100% - 16px);
                }

                #buscar_usuario {
                    width: 473px;
                }

                #btnNuevoUsario{
                    float:right;
                }

                #menu_admin_filtros {
                    float: left;
                    width: 94%;
                    margin-top: 26px;
                }
                .checks_filtro{
                    float: left;
                    width: 25%;
                }

                #div_listado_usuarios{
                    width: calc(100% - 40px);

                }

                .celda_usuario{
                    float:left;	
                    margin-right:3px; 
                    width:calc(100% / 2 - 6px);
                    border: 1px solid silver;
                    height: 75px;
                    margin-top: 6px;
                }

                #contenedor_tab_permisos{
                    width: 762px;
                }
            }
        </style>

        <script>
            var usuarios = new Array();
            var filtros = ["Administrador", "Cliente", "Usuario"];
            var idUserSupervision = undefined;
            var margen_notificaciones = undefined;
            var id_notificaciones = undefined;
            var limitacionesServicios = new Array();

            var etiquetas = new Array();
            var direccionesHabituales = new Array();
            var idDireccionHabitual = "";
            var servicios = <?php echo json_encode($_SESSION['servicios']); ?>;
            var colores = ["9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a"];





            /**************************************************************
             *					LOGISTICA FILTRO ETIQUETAS
             ***************************************************************/


            function cargar_etiquetas() {
                $.ajax({
                    url: 'cargar_etiquetas.php',
                    success: function (response) {
                        etiquetas = response;
                    }, dataType: "json"
                });
            }

            function buscar_etiqueta(buscar) {
                var n = buscar.trim().length;
                var html = "";
                if (etiquetas.length > 0) {
                    if (n > 0) {
                        for (i = 0; i < etiquetas.length; i++) {
                            if (etiquetas[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                                var id = etiquetas[i][0];
                                var nombre = etiquetas[i][1];
                                html = html + "<div class='seleccion_lista' onclick=\"anadir_etiqueta('" + id + "')\"><div style='float: left'>" + nombre + "</div></div>"
                            }
                        }
                    } else {
                        document.getElementById('listado_permiso_logistica_etiquetas').style.display = "none";
                    }


                    if (html == "") {
                        document.getElementById('listado_permiso_logistica_etiquetas').style.display = "none";
                    } else {
                        document.getElementById('listado_permiso_logistica_etiquetas').style.display = "block";
                        document.getElementById('listado_permiso_logistica_etiquetas').innerHTML = html;
                    }
                }
            }

            function filtro_logistica_etiquetas(usuario) {
                var parametros = {"usuario": idds};
                $.ajax({
                    data: parametros,
                    url: 'cargar_etiquetas_usuario_logistica.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_etiquetas").html(response);
                    }
                });
            }

            function anadir_etiqueta(id) {
                var parametros = {"idEtiqueta": id, "idUsuario": "<?php echo $idUsuario; ?>"};
                $.ajax({
                    data: parametros,
                    url: 'anadir_etiqueta_usuario_logistica.php',
                    type: 'post',
                    success: function (response) {
                        filtro_logistica_etiquetas('<?php echo $idUsuario; ?>');
                        document.getElementById('permiso_logistica_etiquetas').value = "";
                        buscar_etiqueta('')
                    }
                });
            }

            function borrar_etiqueta(id) {
                if (confirm("¿Seguro que desea eliminar el tag?")) {
                    var parametros = {"idEtiqueta": id, "idUsuario": "<?php echo $idUsuario; ?>"};
                    $.ajax({
                        data: parametros,
                        url: 'borrar_etiqueta_usuario_logistica.php',
                        type: 'post',
                        success: function (response) {
                            filtro_logistica_etiquetas('<?php echo $idUsuario; ?>');
                        }
                    });
                }

            }

            function cargar_direcciones_habituales() {
                $.ajax({
                    url: 'cargar_direcciones_habituales.php',
                    success: function (response) {
                        direccionesHabituales = response;
                        cargar_vinculacion_direccion();
                    }, dataType: "json"
                });
            }

            /**************************************************************
             *					LIMITACIONES DE PEDIDOS
             ***************************************************************/
            function cargar_permisos_limtiaciones(usuario) {
                var parametros = {"usuario": usuario};
                $.ajax({
                    data: parametros,
                    url: 'cargar_limitaciones_pedidos.php',
                    type: 'post',
                    success: function (response) {
                        $("#mostrar_limitaciones").html(response);
                    }
                });
            }

            /**************************************************************
             *						CAMBIO DE IMAGEN
             ***************************************************************/
            function nuevo_usuario_imagen_avatar(evt) {
                var files = evt.target.files;
                if (files.length == 1) {
                    //Solo admitimos imágenes.
                    if (files[0].type == ('image/png') || files[0].type == ('image/jpg') || files[0].type == ('image/jpeg')) {
                        if (files[0].size > 2000000) {
                            Swal.fire({
                                text: "La imagen debe de ocupar menos de 2Mb"});
                            nuevo_usuario_borrar_avatar();
                        } else {
                            var reader = new FileReader();
                            reader.onload = (function (theFile) {
                                return function (e) {
                                    document.getElementById("previsualizacion_nuevo_avatar").innerHTML = ['<img id="img_nuevo_avatar" src="', e.target.result, '" title="', escape(theFile.name), '"/>'].join('');
                                    setTimeout(function () {
                                        var anchura = document.getElementById('img_nuevo_avatar').width;
                                        var altura = document.getElementById('img_nuevo_avatar').height;
                                        var med = "width: 100%";
                                        if (anchura <= altura)
                                            med = "height: 90px";
                                        document.getElementById("fotoPerfilNuevoUsuario").innerHTML = ['<img src="', e.target.result, '" title="', escape(theFile.name), '" style="' + med + '"/>'].join('');
                                    }, 500);
                                };
                            })(files[0]);
                            reader.readAsDataURL(files[0]);
                        }
                    } else {
                        Swal.fire({
                            text: "Solo puede seleccionar imágenes .png y .jpg"});
                        nuevo_usuario_borrar_avatar();
                    }
                } else {
                    nuevo_usuario_borrar_avatar();
                }
            }

            function nuevo_usuario_borrar_avatar() {
                document.getElementById('nuevo_usuario_avatar').value = "";
                document.getElementById('fotoPerfilNuevoUsuario').innerHTML = '<img src="img/foto_perfil_pred_0.png"/>';
            }

            cargar_etiquetas();
            cargar_direcciones_habituales();
            //cargar_usuarios();
            filtro_logistica_etiquetas('<?php echo $idUsuario; ?>');
            cargar_permisos_limtiaciones('<?php echo $idUsuario; ?>');

            function buscar_destinatario(buscar) {
                var n = buscar.trim().length;
                var html = "";
                if (direccionesHabituales.length > 0) {
                    if (n > 1) {
                        var i = 0;
                        var contador = 0;
                        while (i < direccionesHabituales.length && contador < 50) {
                            if (direccionesHabituales[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || direccionesHabituales[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                                var codigo = direccionesHabituales[i][1];
                                var nombre = direccionesHabituales[i][2];
                                var direccion = direccionesHabituales[i][3];
                                var poblacion = direccionesHabituales[i][4];
                                html = html + "<div class='seleccion_lista' onclick=\"seleccionar_destinatario('" + i + "')\"><div style='float: left'>" + codigo + " - " + nombre + "</div><div style='float: left; font-size: 12px; margin-left: 15px; margin-top: 1px;'>(" + direccion + ", " + poblacion + ")</div></div>"

                                contador++;
                            }

                            i++;
                        }
                    } else {
                        document.getElementById('listado_buscar_destinatario').style.display = "none";
                    }

                    if (html == "") {
                        document.getElementById('listado_buscar_destinatario').style.display = "none";
                    } else {
                        document.getElementById('listado_buscar_destinatario').style.display = "block";
                        document.getElementById('listado_buscar_destinatario').innerHTML = html;
                    }
                }
            }


            function seleccionar_destinatario_intro(buscar) {
                var n = buscar.trim().length;
                if (n > 1) {
                    var resultados = 0;
                    var i = 0;
                    var num = "";
                    while (i < direccionesHabituales.length && resultados <= 1) {
                        if (direccionesHabituales[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || direccionesHabituales[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1) {
                            num = i;
                            resultados = resultados + 1
                        }
                        i = i + 1;
                    }

                    if (resultados == 1) {
                        seleccionar_destinatario(num);
                    }
                }
            }

            function seleccionar_destinatario(num) {
                idDireccionHabitual = direccionesHabituales[num][0];
                var codigo = direccionesHabituales[num][1];
                var destinatario = direccionesHabituales[num][2];
                var direccion = direccionesHabituales[num][3];
                var poblacion = direccionesHabituales[num][4];
                var codigoPostal = direccionesHabituales[num][5];
                var telefono = direccionesHabituales[num][6];
                var email = direccionesHabituales[num][7];
                var movil = direccionesHabituales[num][8];
                var pais = direccionesHabituales[num][13];
                var html = "";
                html = html + '<div style="float: left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px;  margin-left: 13px; width: 425px; overflow: hidden; height: 16px;">' + destinatario + '</div>';
                html = html + '<div style="float: right; margin-top: 10px; margin-right: 10px; cursor:pointer;" onclick="idDireccionHabitual=\'\'; document.getElementById(\'datos_destinatario\').innerHTML=\'\'"><img src="img/close.png" width="20" height="20"></div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Código destinatario: ' + codigo + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + direccion + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + codigoPostal + '&nbsp;' + poblacion + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">' + pais.toUpperCase() + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px;">Teléfono: ' + telefono + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Móvil: ' + movil + '</div>';
                html = html + '<div style="float: left; margin-top: 10px; margin-left: 13px; width: 470px; overflow: hidden; height: 16px; margin-bottom:20px;">Email: ' + email + '</div>';
                document.getElementById('datos_destinatario').innerHTML = html;
                document.getElementById('permiso_direccion_habitual').value = "";
                buscar_destinatario("");
            }

            function cargar_vinculacion_direccion() {
                var i = 0;
                var encontrado = false;
                while (i < direccionesHabituales.length && encontrado == false) {
                    if (direccionesHabituales[i][0] == idDireccionHabitual) {
                        seleccionar_destinatario(i);
                        encontrado = true;
                    }
                    i++;
                }
            }

            function anadir_limitacion_servicio(id) {
                var existe = false;
                var i = 0;
                var codigo = id;
                var nombreServicio = '';

                while (i < servicios.length && existe == false) {
                    if (id == servicios[i][0]) {
                        nombreServicio = servicios[i][1];
                        existe = true;
                        var existe2 = false;
                        var x = 0;
                        while (x < limitacionesServicios.length && existe2 == false) {
                            if (id == limitacionesServicios[x][1]) {
                                existe2 = true;
                            }
                            x = x + 1;
                        }

                        if (existe2 == false) {
                            var serv = new Array();
                            var c = Math.floor(Math.random() * 15);
                            serv.push(colores[c]);
                            serv.push(id);
                            serv.push(nombreServicio);
                            limitacionesServicios.push(serv);
                        }
                    }
                    i = i + 1;
                }
                dibujar_limitaciones_servcios();
            }

            function borrar_limitacion_etiqueta(num) {
                limitacionesServicios.splice(num, 1);
                dibujar_limitaciones_servcios();
            }

            function dibujar_limitaciones_servcios() {
                var html = '';
                for (i = limitacionesServicios.length - 1; i >= 0; i--) {
                    html = html + '<div class="etiqueta" style="background:#' + limitacionesServicios[i][0] + '; cursor: default;">';
                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + limitacionesServicios[i][2] + '</div>';
                    html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_limitacion_etiqueta(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    html = html + '</div>';
                }
                try {
                    document.getElementById('mostrar_limitaciones_servicios').innerHTML = html;
                } catch (error) {
                    console.info(error);
                }
            }

            function comprobacion_administracion(origen) {
                var permisoConfiguracion = document.getElementById('permisos_configuracion').checked;
                var permisoServicios = document.getElementById('permisos_servicios').checked;
                var permisosFacturacion = document.getElementById('permisos_facturacion').checked;
                var permisosTarifas = document.getElementById('permisos_tarifas').checked;
                var permisosPresupuesto = document.getElementById('permisos_presupuesto').checked;
                var permisosAdministracion = document.getElementById('permisos_administracion').checked;

                if (origen == "administracion") {
                    if (permisosAdministracion == true) {
                        document.getElementById('permisos_configuracion').checked = true;
                        document.getElementById('permisos_servicios').checked = true;
                        document.getElementById('permisos_facturacion').checked = true;
                        document.getElementById('permisos_tarifas').checked = true;
                        document.getElementById('permisos_presupuesto').checked = true;
                    } else {
                        document.getElementById('permisos_configuracion').checked = false;
                        document.getElementById('permisos_servicios').checked = false;
                        document.getElementById('permisos_facturacion').checked = false;
                        document.getElementById('permisos_tarifas').checked = false;
                        document.getElementById('permisos_presupuesto').checked = false;
                    }
                } else {
                    if (permisoConfiguracion == false && permisoServicios == false && permisosFacturacion == false && permisosTarifas == false && permisosPresupuesto == false) {
                        document.getElementById('permisos_administracion').checked = false;
                    } else if (permisoConfiguracion == true || permisoServicios == true || permisosFacturacion == true || permisosTarifas == true || permisosPresupuesto == true) {
                        document.getElementById('permisos_administracion').checked = true;
                    }
                }
            }

            function menu_configuracion_scroll(margen) {
                document.getElementById('menu_configuracion_envios_si').style.display = "none"
                document.getElementById('menu_configuracion_recogidas_si').style.display = "none"
                document.getElementById('menu_configuracion_llegadas_si').style.display = "none"
                document.getElementById('menu_configuracion_logistica_si').style.display = "none"
                document.getElementById('menu_configuracion_facturacion_si').style.display = "none"

                document.getElementById('menu_configuracion_envios_no').style.display = "block"
                document.getElementById('menu_configuracion_recogidas_no').style.display = "block"
                document.getElementById('menu_configuracion_llegadas_no').style.display = "block"
                document.getElementById('menu_configuracion_logistica_no').style.display = "block"
                document.getElementById('menu_configuracion_facturacion_no').style.display = "block"

                if (margen == 0) {
                    document.getElementById('menu_configuracion_envios_si').style.display = "block";
                    document.getElementById('menu_configuracion_envios_no').style.display = "none";
                    verNotificaciones("envios", "menu_configuracion_configuracion_envios");
                    margen_notificaciones = 0;
                    id_notificaciones = "menu_configuracion_configuracion_envios";

                    //document.getElementById('menu_configuracion_configuracion_2').style.overflow = "";
                    //document.getElementById('menu_configuracion_configuracion_2').style.height = "";
                } else if (margen == -100) {
                    document.getElementById('menu_configuracion_recogidas_si').style.display = "block";
                    document.getElementById('menu_configuracion_recogidas_no').style.display = "none"
                    verNotificaciones("recogidas", "menu_configuracion_configuracion_recogidas");
                    margen_notificaciones = -100;
                    id_notificaciones = "menu_configuracion_configuracion_recogidas";

                    //document.getElementById('menu_configuracion_configuracion_3').style.overflow = "";
                    //document.getElementById('menu_configuracion_configuracion_3').style.height = "";
                } else if (margen == -200) {
                    document.getElementById('menu_configuracion_llegadas_si').style.display = "block";
                    document.getElementById('menu_configuracion_llegadas_no').style.display = "none";
                    verNotificaciones("llegadas", "menu_configuracion_configuracion_llegadas");
                    margen_notificaciones = -200;
                    id_notificaciones = "menu_configuracion_configuracion_llegadas";

                    //document.getElementById('menu_configuracion_configuracion_4').style.overflow = "";
                    //document.getElementById('menu_configuracion_configuracion_4').style.height = "";
                } else if (margen == -300) {
                    document.getElementById('menu_configuracion_logistica_si').style.display = "block";
                    document.getElementById('menu_configuracion_logistica_no').style.display = "none";
                    verNotificaciones("logistica", "menu_configuracion_configuracion_logistica");
                    margen_notificaciones = -300;
                    id_notificaciones = "menu_configuracion_configuracion_logistica";

                    //document.getElementById('menu_configuracion_configuracion_5').style.overflow = "";
                    //document.getElementById('menu_configuracion_configuracion_5').style.height = "";
                } else if (margen == -400) {
                    document.getElementById('menu_configuracion_facturacion_si').style.display = "block";
                    document.getElementById('menu_configuracion_facturacion_no').style.display = "none";
                    verNotificaciones("facturacion", "menu_configuracion_configuracion_facturacion");
                    margen_notificaciones = -400;
                    id_notificaciones = "menu_configuracion_configuracion_facturacion";

                    //document.getElementById('menu_configuracion_configuracion_6').style.overflow = "";
                    //document.getElementById('menu_configuracion_configuracion_6').style.height = "";
                }

                $("#menu_configuracion_configuracion").animate({
                    marginLeft: margen + "%",
                    //marginLeft: "+=15px"
                }, 500);

                // $("#menu_configuracion_configuracion").animate({
                // 	marginLeft: "calc(" + margen + "% + 15px)"
                // }, 500);


                // setTimeout(function () {
                // 	if (margen == 0) {
                // 		document.getElementById('menu_configuracion_configuracion_3').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_4').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_5').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_6').style.overflow = "hidden";
                // 		$("#menu_configuracion_configuracion_3").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_4").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_5").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_6").animate({
                // 			height: "1px"
                // 		}, 500);
                // 	} else if (margen == - 100) {
                // 		document.getElementById('menu_configuracion_configuracion_2').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_4').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_5').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_6').style.overflow = "hidden";
                // 		$("#menu_configuracion_configuracion_2").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_4").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_5").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_6").animate({
                // 			height: "1px"
                // 		}, 500);
                // 	} else if (margen == - 200) {
                // 		document.getElementById('menu_configuracion_configuracion_2').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_3').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_5').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_6').style.overflow = "hidden";
                // 		$("#menu_configuracion_configuracion_2").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_3").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_5").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_6").animate({
                // 			height: "1px"
                // 		}, 500);
                // 	} else if (margen == - 300) {

                // 		document.getElementById('menu_configuracion_configuracion_2').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_3').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_4').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_6').style.overflow = "hidden";
                // 		$("#menu_configuracion_configuracion_2").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_3").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_4").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_6").animate({
                // 			height: "1px"
                // 		}, 500);
                // 	} else if (margen == - 400) {
                // 		document.getElementById('menu_configuracion_configuracion_2').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_3').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_4').style.overflow = "hidden";
                // 		document.getElementById('menu_configuracion_configuracion_5').style.overflow = "hidden";
                // 		$("#menu_configuracion_configuracion_2").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_3").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_4").animate({
                // 			height: "1px"
                // 		}, 500);
                // 		$("#menu_configuracion_configuracion_5").animate({
                // 			height: "1px"
                // 		}, 500);
                // 	}
                // }, 500);
            }

            function verNotificaciones(id, html) {
                $.ajax({
                    data: {"seccion": id},
                    url: 'cargar_notificaciones.php',
                    type: 'post',
                    success: function (response) {
                        $("#" + html).html(response);
                    }
                });
            }

            function cargar_notificaciones() {
                var x = undefined;
                if (margen_notificaciones == 0) {
                    x = "envios";
                } else if (margen_notificaciones == -100) {
                    x = "recogidas";
                } else if (margen_notificaciones == -200) {
                    x = "llegadas";
                } else if (margen_notificaciones == -300) {
                    x = "logistica";
                } else if (margen_notificaciones == -400) {
                    x = "facturacion";
                }

                verNotificaciones(x, id_notificaciones);
            }

            function editar_usuario(nombre, apellidos, telefono, departamento, cargo, email) {
                if (email.trim().length == 0) {
                    Swal.fire({
                        text: "Es obligatorio indicar un email"});
                } else {
                    expr = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                    if (!expr.test(email)) {
                        Swal.fire({
                            text: "El email indicado es incorrecto, recuerda sustituir el código de usuario: " + email + " por un correo electrónico."});
                    } else {
                        var parametros = {"nombre": nombre, "apellidos": apellidos, "telefono": telefono, "departamento": departamento, "cargo": cargo, "email": email};
                        $.ajax({
                            data: parametros,
                            url: 'editar_usuario_datos.php',
                            type: 'post',
                            success: function (response) {
                                if (response[0] == true) {
                                    document.getElementById('menu_datos_usuario_usuario_boton').style.display = 'none';
                                    document.getElementById('menu_datos_usuario_usuario_confirmacion').style.display = 'block';
                                    setTimeout(function () {
                                        document.getElementById('menu_datos_usuario_usuario_confirmacion').style.display = 'none';
                                        document.getElementById('menu_datos_usuario_usuario_boton').style.display = 'block';
                                    }, 2000);
                                } else
                                    Swal.fire({
                                        text: "El email indicado ya está en uso"});
                            }, dataType: "json"
                        });
                    }
                }
            }

            function editar_usuario2(idUsuario, permisoEnvios, permisoRecogidas, permisoIncidencias, permisoPedidos, permisoGestionStock, permisoNuevasEntradas, permisoNuevasSalidas, permisoFollowup, permisoFacturas, permisoTarifas, permisoPresupuesto, permisoAdministracion, permisoContactos, permisoPedidosLogistica, contactosUsuario, tipoUsuario, enviosUsuario, recogidasUsuario, permisoNuevoAlbaran, permisoLlegadas, tagsMin, pedidosSemana, permisoLogisticaMasivo, permisoForzarRecogidaContacto, permisoConfiguracion, permisoServicios, permisoDevoluciones, permisoDirectos, permisoDirectosMan, permisoDirectosPrecio, permisosNotificacionesGestiones, permisosNotificacionesSiniestros) {

                var parametros = {"idUsuario": idUsuario, "permisoEnvios": permisoEnvios, "permisoRecogidas": permisoRecogidas, "permisoIncidencias": permisoIncidencias, "permisoPedidos": permisoPedidos, "permisoGestionStock": permisoGestionStock, "permisoNuevasEntradas": permisoNuevasEntradas, "permisoNuevasSalidas": permisoNuevasSalidas, "permisoFollowup": permisoFollowup, "permisoFacturas": permisoFacturas, "permisoTarifas": permisoTarifas, "permisoPresupuesto": permisoPresupuesto, "permisoAdministracion": permisoAdministracion, "permisoContactos": permisoContactos, "permisoPedidosLogistica": permisoPedidosLogistica, "contactosUsuario": contactosUsuario, "tipoUsuario": tipoUsuario, "enviosUsuario": enviosUsuario, "recogidasUsuario": recogidasUsuario, "permisoNuevoAlbaran": permisoNuevoAlbaran, "idDireccionHabitual": idDireccionHabitual, "servicios": JSON.stringify(limitacionesServicios), "permisoLlegadas": permisoLlegadas, "tagsMin": tagsMin, "pedidosSemana": pedidosSemana, "permisoLogisticaMasivo": permisoLogisticaMasivo, "permisoForzarRecogidaContacto": permisoForzarRecogidaContacto, "permisoConfiguracion": permisoConfiguracion, "permisoServicios": permisoServicios, "permisoDevoluciones": permisoDevoluciones, "facturacionYTarifas": $("#permisos_fyt").is(":checked"), "permisoDirectos": permisoDirectos, "permisoDirectosMan": permisoDirectosMan, "permisoDirectosPrecio": permisoDirectosPrecio, "permisoMenuEcommerce": $("#permisos_menu_ecommerce").is(":checked"), "permisosNotificacionesGestiones": permisosNotificacionesGestiones, "permisosNotificacionesSiniestros":permisosNotificacionesSiniestros};
                console.log(parametros);
                $.ajax({
                    data: parametros,
                    url: 'editar_usuario.php',
                    type: 'post',
                    success: function (response) {
                        document.getElementById('boton_eliminar_usuario').style.display = 'none';
                        document.getElementById('boton_cancelar').style.display = 'none';
                        document.getElementById('boton_guardar_cambios').style.display = 'none';
                        document.getElementById('editar_permisos_mensaje_grabado').style.display = 'block';

                        if (tipoUsuario == "Cliente") {
                            window.location.href = 'perfilNew.php?idUsuario=' + idUsuario;
                        }
                        setTimeout(function () {
                            document.getElementById('editar_permisos_mensaje_grabado').style.display = 'none';
                            document.getElementById('boton_eliminar_usuario').style.display = 'block';
                            document.getElementById('boton_cancelar').style.display = 'block';
                            document.getElementById('boton_guardar_cambios').style.display = 'block';
                        }, 3000);
                    }
                });
            }

            function editar_password(password, nuevo_password, re_nuevo_password) {
                if (nuevo_password.trim().length == 0) {
                    Swal.fire({
                        text: "Es obligatorio indicar un password"});
                } else {
                    var password_antiguo = "<?php echo $_SESSION["password"]; ?>";
                    if (password != password_antiguo) {
                        Swal.fire({
                            text: "La contraseña actual indicada es incorrecta"});
                    } else if (nuevo_password != re_nuevo_password) {
                        Swal.fire({
                            text: "La contraseñas no coinciden."});
                    } else {
                        var parametros = {"password": nuevo_password};
                        $.ajax({
                            data: parametros,
                            url: 'editar_password.php',
                            type: 'post',
                            success: function (response) {
                                document.getElementById('menu_datos_usuario_password_boton').style.display = 'none';
                                document.getElementById('menu_datos_usuario_password_confirmacion').style.display = 'block';
                                setTimeout(function () {
                                    document.getElementById('menu_datos_usuario_password_confirmacion').style.display = 'none';
                                    document.getElementById('menu_datos_usuario_password_boton').style.display = 'block';
                                }, 2000);
                            }
                        });
                    }
                }
            }

            function toggleTab(element) {
                var bool = undefined;
                $(".tab").attr("estado", "false");
                $("#" + element).attr("estado", "true");
                $(".tab").each(function (index, el) {
                    var estado = $(this).attr("estado");
                    if (estado == "true") {
                        $(this).removeClass('tab-inactivo').addClass('tab-activo');
                    } else {
                        $(this).removeClass('tab-activo').addClass('tab-inactivo');
                    }
                });
            }

            function verMenuDatosPersonales() {
                $("#scrollmaster").css({
                    "margin-left": "0%",
                    "transition": "margin-left .4s",
                    "height": "428px"
                })
            }

            function verMenuDatosEmpresa() {
                $("#scrollmaster").css({
                    "margin-left": "-100%",
                    "transition": "margin-left .4s",
                    "height": "428px"
                })
            }

            function verMenuNotificaciones() {
                $("#scrollmaster").css({
                    "margin-left": "-200%",
                    "transition": "margin-left .4s",
                    "height": "auto"
                })
                menu_configuracion_scroll(0);
            }

            function cargar_usuarios() {
                $.ajax({
                    url: 'cargar_usuarios.php',
                    success: function (response) {
                        usuarios = response;
                        dibujar_usuarios("");
                    }, dataType: "json"
                });
            }

            function dibujar_usuarios() {
                var idUsuario = undefined;
                var codigo = undefined;
                var nombre = undefined;
                var tipo = undefined;
                var fotoPerfil = undefined;
                var departamento = undefined;
                var apellidos = undefined;
                var cargo = undefined;
                var telefono = undefined;
                var html = "";
                for (i = 0; i < usuarios.length; i++) {
                    idUsuario = usuarios[i][0];
                    codigo = usuarios[i][1];
                    nombre = usuarios[i][2];
                    tipo = usuarios[i][3];
                    fotoPerfil = usuarios[i][4];
                    departamento = usuarios[i][5];
                    apellidos = usuarios[i][6];
                    cargo = usuarios[i][7];
                    telefono = usuarios[i][8];

                    var archivo = "";

                    if (departamento == null) {
                        departamento = "Sin departamento";
                    }

                    if (tipo == "Administrador") {
                        archivo = "administrador.png";
                    } else {
                        archivo = "user.png";
                    }

                    html += "<div onclick='seleccionarCeldaCliente(" + idUsuario + ")' id='celda_" + idUsuario + "' class='celda_usuario' tipo='" + tipo + "' meta='" + idUsuario + " " + codigo + " " + nombre + " " + departamento + " " + apellidos + "' foto='" + fotoPerfil + "' nombre='" + nombre + "'  apellido='" + apellidos + "' email='" + codigo + "' departamento='" + departamento + "' cargo='" + cargo + "' telefono='" + telefono + "'>";
                    html += "	<div style='height:70px;float:left;'><img src='img/" + archivo + "' height='20px' style='margin-top: 24px;margin-left: 5px;float: left;margin-right: 7px;'/></div>";
                    html += "	<div class='capital' style='width:calc(100% - 36px);margin-top: 15px;float: left;text-overflow: ellipsis;overflow: hidden;font-weight: 900;'>" + nombre + " " + apellidos + "</div>";
                    //html += "	<div style='width:calc(100% - 36px);float: left;text-overflow: ellipsis;overflow: hidden;'>" + tipo.toUpperCase() + "</div>";
                    html += "	<div style='width:calc(100% - 36px);float: left;text-overflow: ellipsis;overflow: hidden;'>" + codigo + "&nbsp;</div>";
                    html += "	<div class='capital' style='width:calc(100% - 36px);float: left;text-overflow: ellipsis;overflow: hidden;'>" + departamento + "</div>";
                    html += "</div>";
                }
                $("#listado_usuarios").html(html);
                $(".celda_usuario div").each(function (index, el) {
                    var medidas = $(this).offset();
                    var me = this;
                    var timer = undefined;
                    $(this).hover(function (event) {
                        var x = event.clientX;
                        var y = event.clientY;
                        var contador = 1;
                        timer = setInterval(function () {
                            contador++;
                            if (contador > 2) {
                                clearInterval(timer);
                                var html = "<div id='temporal' style=''>";
                                html += $(me).html();
                                html += "</div>";
                                $("body").append(html);
                                $("#temporal").css({
                                    "position": "fixed",
                                    "top": y + "px",
                                    "background": "palegreen",
                                    "border-radius": "12px",
                                    "height": "15px",
                                    "left": x + "px",
                                    "padding": "7px",
                                })
                                contador = 1;
                            }
                        }, 1000)
                    }, function () {
                        contador = 1;
                        clearInterval(timer);
                        $("#temporal").remove();
                    });
                });
                seleccionarCeldaCliente(<?php echo $idUsuario; ?>);
            }

            function buscar_usuarios(text) {
                var filtro = filtros.join(" ");
                if (text == "") {
                    $(".celda_usuario").each(function (index, el) {
                        var tipo = $(this).attr("tipo");
                        if (filtro.includes(tipo)) {
                            $(this).show();
                        }
                    });
                } else {
                    $(".celda_usuario").each(function (index, el) {
                        var datos = $(this).attr("meta");
                        var tipo = $(this).attr("tipo");
                        if (datos.toLowerCase().includes(text) && filtro.includes(tipo)) {
                            $(this).show();
                        } else {
                            $(this).hide();
                        }
                    });
                }
            }

            var idds = "";
            function seleccionarCeldaCliente(id) {
                idds = id;
                var val = "";
                $(".celda_usuario").each(function (index, el) {
                    $(this).removeClass('seleccionado');
                    var imagen = $(this).find("div").find("img").attr("src");
                    if (imagen == "img/administrador2.png") {
                        $(this).find("div").find("img").attr("src", "img/administrador.png");
                    } else if (imagen == "img/user2.png") {
                        $(this).find("div").find("img").attr("src", "img/user.png");
                    }
                });
                $("#celda_" + id).addClass('seleccionado');
                var imagen2 = $("#celda_" + id).find("div").find("img").attr("src");
                if (imagen2 == "img/administrador.png") {
                    $("#celda_" + id).find("div").find("img").attr("src", "img/administrador2.png");
                } else if (imagen2 == "img/user.png") {
                    $("#celda_" + id).find("div").find("img").attr("src", "img/user2.png");
                }

                val = $("#celda_" + id).attr("tipo").toLowerCase();


                $.ajax({
                    data: {"idUsuario": id, "cliente": val},
                    type: "post",
                    url: 'cargar_permisos_por_usuarios.php',
                    success: function (response) {
                        $("#contenido_ajax_permisos").html(response);
                        cargar_permisos_limtiaciones('<?php echo $idUsuario; ?>');
                        $('#menu_permisos_transporte').css('height', 'auto');

                    }
                });

            }

            function verPermisosCliente() {
                $.ajax({
                    data: {"idUsuario": idds, "cliente": "cliente"},
                    type: "post",
                    url: 'cargar_permisos_por_usuarios.php',
                    success: function (response) {
                        $("#contenido_ajax_permisos").html(response);
                        cargar_permisos_limtiaciones('<?php echo $idUsuario; ?>');
                        $('#menu_permisos_transporte').css('height', 'auto');

                    }
                });
            }

            function verPermisosNoCliente() {
                var idCheck = $("input[name=permisos_tipo]:checked").attr("id");
                $.ajax({
                    data: {"idUsuario": idds, "check": idCheck},
                    type: "post",
                    url: 'cargar_permisos_por_usuarios.php',
                    success: function (response) {
                        $("#contenido_ajax_permisos").html(response);
                        cargar_permisos_limtiaciones('<?php echo $idUsuario; ?>');
                        $('#menu_permisos_transporte').css('height', '1px');
                        $('#menu_permisos_logistica').css('height', '1px');
                        $('#menu_permisos_configuracion').css('height', 'auto');

                    }
                });
            }

            function scroll_menu(margen) {
                document.getElementById('boton_permisos_configuracion').style.background = "white";
                document.getElementById('boton_permisos_transporte').style.background = "white";
                document.getElementById('boton_permisos_logistica').style.background = "white";
                document.getElementById('boton_permisos_packaging').style.background = "white";
                document.getElementById('boton_permisos_follow').style.background = "white";
                document.getElementById('boton_permisos_directo').style.background = "white";
                document.getElementById('boton_permisos_menu_ecommerce').style.background = "white";
                document.getElementById('boton_permisos_notificaciones').style.background = "white";

                $('#boton_permisos_transporte').css("color", "#1AC1F0");
                $('#boton_permisos_logistica').css("color", "#1AC1F0");
                $('#boton_permisos_packaging').css("color", "#1AC1F0");
                $('#boton_permisos_follow').css("color", "#1AC1F0");
                $('#boton_permisos_configuracion').css("color", "#1AC1F0");
                $('#boton_permisos_directo').css("color", "#1AC1F0");
                $('#boton_permisos_menu_ecommerce').css("color", "#1AC1F0");
                $('#boton_permisos_notificaciones').css("color", "#1AC1F0");



                if (margen == 0) {
                    document.getElementById('boton_permisos_transporte').style.background = "#1AC1F0";
                    $('#boton_permisos_transporte').css("color", "white");
                    $('#menu_permisos_transporte').css('height', 'auto');

                    $('#menu_permisos_logistica').css('height', '1px');
                    $('#menu_permisos_packaging').css('height', '1px');
                    $('#menu_permisos_follow').css('height', '1px');
                    $('#menu_permisos_configuracion').css('height', '1px');
                    $('#menu_permisos_directo').css('height', '1px');
                    $('#menu_permisos_menu_ecommerce').css('height', '1px');
                    $('#menu_permisos_notificaciones').css('height', '1px');

               
                    $('.imageTransporte').attr('src', './img/envios_0.png');
                    $('.imageEcommerce').attr('src', './img/ecommerce.png');
                    $('.imageDirectos').attr('src', './img/directo_1.png');
                    $('.imageFollowUp').attr('src', './img/follow.png');
                    $('.imagePackaging').attr('src', './img/packaging_1.png');
                    $('.imageLogistica').attr('src', './img/logistica_1.png');
                    $('.imageConfiguracion').attr('src', './img/perfil_configuracion_1.png');
                    $('.imageNotificaciones').attr('src', './img/notificaciones.png');



                } else if (margen == -100) {
                    document.getElementById('boton_permisos_menu_ecommerce').style.background = "#1AC1F0";
                    $('#boton_permisos_menu_ecommerce').css("color", "white");
                    $('#menu_permisos_menu_ecommerce').css('height', 'auto');

                    $('#menu_permisos_logistica').css('height', '1px');
                    $('#menu_permisos_packaging').css('height', '1px');
                    $('#menu_permisos_transporte').css('height', '1px');
                    $('#menu_permisos_follow').css('height', '1px');
                    $('#menu_permisos_configuracion').css('height', '1px');
                    $('#menu_permisos_directo').css('height', '1px');
                    $('#menu_permisos_notificaciones').css('height', '1px');

                    $('.imageTransporte').attr('src', './img/envios_1.png');
                    $('.imageEcommerce').attr('src', './img/ecommerce_0.png');
                    $('.imageDirectos').attr('src', './img/directo_1.png');
                    $('.imageFollowUp').attr('src', './img/follow.png');
                    $('.imagePackaging').attr('src', './img/packaging_1.png');
                    $('.imageLogistica').attr('src', './img/logistica_1.png');
                    $('.imageConfiguracion').attr('src', './img/perfil_configuracion_1.png');
                    $('.imageNotificaciones').attr('src', './img/notificaciones.png');


                } else if (margen == -200) {
                    document.getElementById('boton_permisos_directo').style.background = "#1AC1F0";
                    $('#boton_permisos_directo').css("color", "white");
                    $('#menu_permisos_directo').css('height', 'auto');

                    $('#menu_permisos_logistica').css('height', '1px');
                    $('#menu_permisos_packaging').css('height', '1px');
                    $('#menu_permisos_transporte').css('height', '1px');
                    $('#menu_permisos_follow').css('height', '1px');
                    $('#menu_permisos_configuracion').css('height', '1px');
                    $('#menu_permisos_menu_ecommerce').css('height', '1px');
                    $('#menu_permisos_notificaciones').css('height', '1px');

                    $('.imageTransporte').attr('src', './img/envios_1.png');
                    $('.imageEcommerce').attr('src', './img/ecommerce.png');
                    $('.imageDirectos').attr('src', './img/directo_0.png');
                    $('.imageFollowUp').attr('src', './img/follow.png');
                    $('.imagePackaging').attr('src', './img/packaging_1.png');
                    $('.imageLogistica').attr('src', './img/logistica_1.png');
                    $('.imageConfiguracion').attr('src', './img/perfil_configuracion_1.png');
                    $('.imageNotificaciones').attr('src', './img/notificaciones.png');


                } else if (margen == -300) {
                    document.getElementById('boton_permisos_follow').style.background = "#1AC1F0";
                    $('#boton_permisos_follow').css("color", "white");
                    $('#menu_permisos_follow').css('height', 'auto');

                    $('#menu_permisos_configuracion').css('height', '1px');
                    $('#menu_permisos_transporte').css('height', '1px');
                    $('#menu_permisos_logistica').css('height', '1px');
                    $('#menu_permisos_packaging').css('height', '1px');
                    $('#menu_permisos_directo').css('height', '1px');
                    $('#menu_permisos_menu_ecommerce').css('height', '1px');
                    $('#menu_permisos_notificaciones').css('height', '1px');

                    $('.imageTransporte').attr('src', './img/envios_1.png');
                    $('.imageEcommerce').attr('src', './img/ecommerce.png');
                    $('.imageDirectos').attr('src', './img/directo_1.png');
                    $('.imageFollowUp').attr('src', './img/follow_1.png');
                    $('.imagePackaging').attr('src', './img/packaging_1.png');
                    $('.imageLogistica').attr('src', './img/logistica_1.png');
                    $('.imageConfiguracion').attr('src', './img/perfil_configuracion_1.png');
                    $('.imageNotificaciones').attr('src', './img/notificaciones.png');


                } else if (margen == -400) {
                    document.getElementById('boton_permisos_packaging').style.background = "#1AC1F0";
                    $('#boton_permisos_packaging').css("color", "white");
                    $('#menu_permisos_packaging').css('height', 'auto');

                    $('#menu_permisos_configuracion').css('height', '1px');
                    $('#menu_permisos_transporte').css('height', '1px');
                    $('#menu_permisos_logistica').css('height', '1px');
                    $('#menu_permisos_follow').css('height', '1px');
                    $('#menu_permisos_directo').css('height', '1px');
                    $('#menu_permisos_menu_ecommerce').css('height', '1px');
                    $('#menu_permisos_notificaciones').css('height', '1px');

                    $('.imageTransporte').attr('src', './img/envios_1.png');
                    $('.imageEcommerce').attr('src', './img/ecommerce.png');
                    $('.imageDirectos').attr('src', './img/directo_1.png');
                    $('.imageFollowUp').attr('src', './img/follow.png');
                    $('.imagePackaging').attr('src', './img/packaging_0.png');
                    $('.imageLogistica').attr('src', './img/logistica_1.png');
                    $('.imageConfiguracion').attr('src', './img/perfil_configuracion_1.png');
                    $('.imageNotificaciones').attr('src', './img/notificaciones.png');


                } else if (margen == -500) {
                    document.getElementById('boton_permisos_logistica').style.background = "#1AC1F0";
                    $('#boton_permisos_logistica').css("color", "white");
                    $('#menu_permisos_logistica').css('height', 'auto');

                    $('#menu_permisos_packaging').css('height', '1px');
                    $('#menu_permisos_configuracion').css('height', '1px');
                    $('#menu_permisos_transporte').css('height', '1px');
                    $('#menu_permisos_follow').css('height', '1px');
                    $('#menu_permisos_directo').css('height', '1px');
					filtro_logistica_etiquetas('<?php echo $idUsuario; ?>');
                    $('#menu_permisos_menu_ecommerce').css('height', '1px');
                    $('#menu_permisos_notificaciones').css('height', '1px');

                    $('.imageTransporte').attr('src', './img/envios_1.png');
                    $('.imageEcommerce').attr('src', './img/ecommerce.png');
                    $('.imageDirectos').attr('src', './img/directo_1.png');
                    $('.imageFollowUp').attr('src', './img/follow.png');
                    $('.imagePackaging').attr('src', './img/packaging_1.png');
                    $('.imageLogistica').attr('src', './img/logistica_0.png');
                    $('.imageConfiguracion').attr('src', './img/perfil_configuracion_1.png');
                    $('.imageNotificaciones').attr('src', './img/notificaciones.png');

					
                } else if (margen == -600) {
                    document.getElementById('boton_permisos_configuracion').style.background = "#1AC1F0";
                    $('#boton_permisos_configuracion').css("color", "white");
                    $('#menu_permisos_configuracion').css('height', 'auto');

                    $('#menu_permisos_logistica').css('height', '1px');
                    $('#menu_permisos_packaging').css('height', '1px');
                    $('#menu_permisos_transporte').css('height', '1px');
                    $('#menu_permisos_follow').css('height', '1px');
                    $('#menu_permisos_directo').css('height', '1px');
                    $('#menu_permisos_menu_ecommerce').css('height', '1px');
                    $('#menu_permisos_notificaciones').css('height', '1px');

                    $('.imageTransporte').attr('src', './img/envios_1.png');
                    $('.imageEcommerce').attr('src', './img/ecommerce.png');
                    $('.imageDirectos').attr('src', './img/directo_1.png');
                    $('.imageFollowUp').attr('src', './img/follow.png');
                    $('.imagePackaging').attr('src', './img/packaging_1.png');
                    $('.imageLogistica').attr('src', './img/logistica_1.png');
                    $('.imageConfiguracion').attr('src', './img/perfil_configuracion_0.png');
                    $('.imageNotificaciones').attr('src', './img/notificaciones.png');

                }else if (margen == -700) {
                    document.getElementById('boton_permisos_notificaciones').style.background = "#1AC1F0";
                    $('#boton_permisos_notificaciones').css("color", "white");
                    $('#menu_permisos_notificaciones').css('height', 'auto');

                    $('#menu_permisos_logistica').css('height', '1px');
                    $('#menu_permisos_packaging').css('height', '1px');
                    $('#menu_permisos_transporte').css('height', '1px');
                    $('#menu_permisos_follow').css('height', '1px');
                    $('#menu_permisos_directo').css('height', '1px');
                    $('#menu_permisos_menu_ecommerce').css('height', '1px');
                    $('#menu_permisos_configuracion').css('height', '1px');

                    $('.imageTransporte').attr('src', './img/envios_1.png');
                    $('.imageEcommerce').attr('src', './img/ecommerce.png');
                    $('.imageDirectos').attr('src', './img/directo_1.png');
                    $('.imageFollowUp').attr('src', './img/follow.png');
                    $('.imagePackaging').attr('src', './img/packaging_1.png');
                    $('.imageLogistica').attr('src', './img/logistica_1.png');
                    $('.imageConfiguracion').attr('src', './img/perfil_configuracion_1.png');
                    $('.imageNotificaciones').attr('src', './img/buzon.png');

                }
                $("#menu_permisos").animate({
                    marginLeft: margen + "%"
                }, 500);
            }

            $(document).ready(function () {
                $("#filtros_usuario_todos").change(function (event) {
                    var estado = $(this).is(":checked");
                    if (estado) {
                        $(".filtros_permisos").prop('checked', 'checked');
                        filtros = ["Administrador", "Cliente", "Usuario"];
                    }
                    buscar_usuarios($("#buscar_usuario").val());
                });

                $("#filtros_usuario_administrador").change(function (event) {
                    var estado = $(this).is(":checked");
                    if (!estado) {
                        $("#filtros_usuario_todos").removeAttr('checked');
                        $(".celda_usuario").each(function (index, el) {
                            var datos = $(this).attr("tipo");
                            if (datos.includes("Administrador")) {
                                $(this).hide();
                            }
                        });
                        for (var i = 0; i < filtros.length; i++) {
                            if (filtros[i] == "Administrador") {
                                filtros.splice(i, 1);
                            }
                        }
                    } else {
                        if ($("#filtros_usuario_cliente").is(":checked") && $("#filtros_usuario_estandar").is(":checked")) {
                            $("#filtros_usuario_todos").prop('checked', 'checked');
                        }
                        $(".celda_usuario").each(function (index, el) {
                            var datos = $(this).attr("tipo");
                            if (datos.includes("Administrador")) {
                                $(this).show();
                            }
                        });
                        filtros.push("Administrador");
                    }
                    buscar_usuarios($("#buscar_usuario").val());
                });

                $("#filtros_usuario_estandar").change(function (event) {
                    var estado = $(this).is(":checked");
                    if (!estado) {
                        $("#filtros_usuario_todos").removeAttr('checked');
                        $(".celda_usuario").each(function (index, el) {
                            var datos = $(this).attr("tipo");
                            if (datos.includes("Cliente")) {
                                $(this).hide();
                            }
                        });
                        for (var i = 0; i < filtros.length; i++) {
                            if (filtros[i] == "Cliente") {
                                filtros.splice(i, 1);
                            }
                        }
                    } else {
                        if ($("#filtros_usuario_cliente").is(":checked") && $("#filtros_usuario_administrador").is(":checked")) {
                            $("#filtros_usuario_todos").prop('checked', 'checked');
                        }
                        $(".celda_usuario").each(function (index, el) {
                            var datos = $(this).attr("tipo");
                            if (datos.includes("Cliente")) {
                                $(this).show();
                            }
                        });
                        filtros.push("Cliente");
                    }
                    buscar_usuarios($("#buscar_usuario").val());
                });

                $("#filtros_usuario_cliente").change(function (event) {
                    var estado = $(this).is(":checked");
                    if (!estado) {
                        $("#filtros_usuario_todos").removeAttr('checked');
                        $(".celda_usuario").each(function (index, el) {
                            var datos = $(this).attr("tipo");
                            if (datos.includes("Usuario")) {
                                $(this).hide();
                            }
                        });
                        for (var i = 0; i < filtros.length; i++) {
                            if (filtros[i] == "Usuario") {
                                filtros.splice(i, 1);
                            }
                        }
                    } else {
                        if ($("#filtros_usuario_estandar").is(":checked") && $("#filtros_usuario_administrador").is(":checked")) {
                            $("#filtros_usuario_todos").prop('checked', 'checked');
                        }
                        $(".celda_usuario").each(function (index, el) {
                            var datos = $(this).attr("tipo");
                            if (datos.includes("Usuario")) {
                                $(this).show();
                            }
                        });
                        filtros.push("Usuario");
                    }
                    buscar_usuarios($("#buscar_usuario").val());
                });
            });

            $(window).scroll(function () {
                var height = $(window).scrollTop();
                if (height > 995 || parseInt(window.innerHeight - height) <= 170) {
                    $('#botonesFlotantes').addClass('flotador');
                } else {
                    $('#botonesFlotantes').removeClass('flotador');
                }
            });

            function abrir_nuevo_usuario() {
                $('#sombra').fadeIn(100);
                $('#ventana_nuevo_usuario').delay(100);
                $('#ventana_nuevo_usuario').fadeIn(300);
            }

            function scroll_nuevo_usuario(margen) {

                if (margen == -540) {
                    var email = document.getElementById('nuevo_usuario_email').value;
                    var password = document.getElementById('nuevo_usuario_password').value;

                    if (email.trim().length == 0 || password.trim().length == 0) {
                        Swal.fire({
                            text: "Debe indicar un email y una contraseña para el nuevo usuario"});
                    } else {
                        expr = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

                        if (!expr.test(email)) {
                            Swal.fire({
                                text: "El email indicado es incorrecto"});
                        } else {
                            $("#ventana_nuevo_usuario").animate({
                                height: "440px",
                                marginTop: "-220px"
                            }, 500);

                            $("#nuevo_usuario_pasos").animate({
                                marginLeft: margen + "px",
                            }, 500);
                        }
                    }
                } else {
                    $("#ventana_nuevo_usuario").animate({
                        height: "270px",
                        marginTop: "-130px"
                    }, 500);

                    $("#nuevo_usuario_pasos").animate({
                        marginLeft: margen + "px",
                    }, 500);
                }
            }

            function nuevo_usuario() {
                var formData = new FormData(document.getElementById("formularioNuevoUsuario"));
                $.ajax({
                    url: "nuevo_usuario.php",
                    type: "post",
                    dataType: "html",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if (response[0] == true) {
                            document.getElementById('nuevo_usuario_email').value = "";
                            document.getElementById('nuevo_usuario_password').value = "";

                            document.getElementById('nuevo_usuario_nombre').value = "";
                            document.getElementById('nuevo_usuario_apellidos').value = "";

                            document.getElementById('nuevo_usuario_telefono').value = "";
                            document.getElementById('nuevo_usuario_departamento').value = "";
                            document.getElementById('nuevo_usuario_cargo').value = "";

                            nuevo_usuario_borrar_avatar();

                            if (document.getElementById('nuevo_usuario_estandar').checked == true)
                                window.location.href = 'perfilNew.php?idUsuario=' + response[1];
                            else if (document.getElementById('nuevo_usuario_cliente').checked == true)
                                window.location.href = 'perfilNew.php?idUsuario=' + response[1];
                            else {
                                scroll_nuevo_usuario(0);

                                $('#ventana_nuevo_usuario').fadeOut(300);
                                $('#sombra').delay(300);
                                $('#sombra').fadeOut(100);
                            }
                        } else
                            Swal.fire({
                                text: response[1]});
                    }, dataType: "json"
                });
            }

            function borrar_usuario(usuario) {
                if (confirm("¿Seguro que desea eliminar el usuario?")) {
                    var parametros = {"idUsuario": idds};
                    $.ajax({
                        data: parametros,
                        url: 'borrar_usuario.php',
                        type: 'post',
                        success: function (response) {
                            window.location.href = 'perfilNew.php';
                        }
                    });
                }
            }

            function editar_empresa(sector, web) {
                var parametros = {"sector": sector, "web": web};
                $.ajax({
                    data: parametros,
                    url: 'editar_empresa.php',
                    type: 'post',
                    success: function (response) {
                        setTimeout(function () {
                            Swal.fire({
                                text: "Datos de empresa actualizados."});
                        }, 1000);
                    }

                });
            }

            function siguienteScrollUsers() {
                var maxAltura = $("#listado_usuarios").height();
                var altura = "";
                altura = parseInt($("#listado_usuarios").css("margin-top").split("px")[0]);


                if (altura * (-1) >= (maxAltura - 166)) {

                } else {
                    altura = parseInt($("#listado_usuarios").css("margin-top").split("px")[0]);
                    altura -= parseInt(166);
                    if (altura > 0) {
                        altura = altura * (-1);
                    }
                    $("#listado_usuarios").animate({
                        "margin-top": altura + "px",
                    }, 200);
                }
            }

            function anteriorScrollUsers() {
                var maxAltura = $("#listado_usuarios").height();
                var altura = "";
                if (parseInt($("#listado_usuarios").css("margin-top").split("px")[0]) >= 0) {

                } else {
                    altura = parseInt($("#listado_usuarios").css("margin-top").split("px")[0]);
                    altura += parseInt(166);
                    $("#listado_usuarios").animate({
                        "margin-top": altura + "px",
                    }, 200);
                }

            }

        </script>
    </head>
    <body>
        <?php
        if ($_SESSION["tipoUsuario"] == "Administrador") {
            ?>
            <script>
                cargar_usuarios();
            </script>
            <?php
        }
        ?>	

        <!-- NUEVO USUARIO -->
        <!-- NUEVO USUARIO -->
        <div class="ventana" id="ventana_nuevo_usuario" style="width:542px; height:270px; margin-left:-270px; margin-top:-130px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Nuevo usuario</div><div class="ventana_close" onClick="$('#ventana_nuevo_usuario').fadeOut(300);
                    $('#sombra').delay(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
            <form enctype="multipart/form-data" id="formularioNuevoUsuario" method="post">    
                <div style="float:left; width:540px; overflow:hidden;">
                    <div id="nuevo_usuario_pasos" style="float:left; width:1080px;">
                        <div style="float:left; width:540px;">
                            <div style="float:left; width:470px">Estás a punto de crear un nuevo usuario. Éste tendrá un rol de usuario estándar, pero podrás concederle algunos permisos desde el menú de administración. ¡Empecemos!</div>
                            <input class="input" type="text" name="nuevo_usuario_email" id="nuevo_usuario_email" placeholder="E-mail" style="width:517px; float:left; margin-top:30px" onKeyUp="if (event.keyCode == 13) {
                                        document.getElementById('nuevo_usuario_password').focus();
                                    }" data-db-table="clientesusuarios" data-db-field="codigo" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Email del nuevo usuario (sera su login)"/>
                            <input class="input" type="password" name="nuevo_usuario_password" id="nuevo_usuario_password" placeholder="Contraseña" style="width:517px; float:left; margin-top:20px" data-db-table="clientesusuarios" data-db-field="password" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Contrasena del nuevo usuario"/>
                            <div class="boton" style="float:right; margin-top: 30px; margin-left:20px; height:36px" onClick="scroll_nuevo_usuario(-540);" data-db-table="-" data-db-field="-" data-db-action="UI_NAV" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Avanza al paso 2 del formulario nuevo usuario"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Siguiente</div></div>
                            <div class="boton" style="float:right; margin-top: 30px; height:36px" onClick="$('#ventana_nuevo_usuario').fadeOut(300);
                                    $('#sombra').delay(300);
                                    $('#sombra').fadeOut(100);" data-db-table="-" data-db-field="-" data-db-action="UI_NAV" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Cierra ventana nuevo usuario sin guardar"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Cancelar</div></div>
                        </div>
                        <div style="float:left; width:540px;">
                            <div style="float:left; width:520px">Algunos datos más…</div>
                            <div style="float:left; width:90px; height:90px; margin-top:30px; margin-left:5px;" onMouseOver="document.getElementById('nuevo_usuario_editar_avatar').style.display = 'block'" onMouseOut="document.getElementById('nuevo_usuario_editar_avatar').style.display = 'none'">
                                <div id="nuevo_usuario_editar_avatar" style="background-color: rgba(0,0,0,0.4); position:absolute; width: 90px; height:90px; -moz-border-radius:45px; -webkit-border-radius:45px; border-radius:45px; float:left; display:none; cursor:pointer" onClick="$('#nuevo_usuario_avatar').click();" data-db-table="-" data-db-field="-" data-db-action="UI_NAV" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Abre selector de archivo para subir avatar del nuevo usuario"><img style="margin-left:35px; margin-top:33px;" src="img/editar.png" width="19" height="19" /></div>
                                <div id="fotoPerfilNuevoUsuario"><img src="img/foto_perfil_pred_0.png"/></div>
                            </div>
                            <input type="file" name="nuevo_usuario_avatar" id="nuevo_usuario_avatar" style="display:none;" data-db-table="clientesusuarios" data-db-field="avatar" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Avatar del nuevo usuario"/>
                            <input class="input" type="text" name="nuevo_usuario_nombre" id="nuevo_usuario_nombre" placeholder="Nombre" style="width:390px; float:left; margin-top:30px; margin-left:30px;" onKeyUp="if (event.keyCode == 13) {
                                        document.getElementById('nuevo_usuario_apellidos').focus();
                                    }" data-db-table="clientesusuarios" data-db-field="nombre" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Nombre del nuevo usuario"/>
                            <input class="input" type="text" name="nuevo_usuario_apellidos" id="nuevo_usuario_apellidos" placeholder="Apellidos" style="width:390px; float:left; margin-top:20px; margin-left:30px;" onKeyUp="if (event.keyCode == 13) {
                                        document.getElementById('nuevo_usuario_telefono').focus();
                                    }" data-db-table="clientesusuarios" data-db-field="apellidos" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Apellidos del nuevo usuario"/>
                            <div style="float:left; margin-left:120px; margin-top:20px;">
                                <input type="radio" id="nuevo_usuario_administrador" name="nuevo_usuario_tipo" value="Administrador" data-db-table="clientesusuarios" data-db-field="tipo" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Tipo usuario: Administrador"><label for="nuevo_usuario_administrador">Administrador</label>
                                <input type="radio" id="nuevo_usuario_estandar" name="nuevo_usuario_tipo" value="Usuario" checked data-db-table="clientesusuarios" data-db-field="tipo" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Tipo usuario: Usuario estandar"><label style="margin-left:20px;" for="nuevo_usuario_estandar">Usuario estándar</label>
                                <input type="radio" id="nuevo_usuario_cliente" name="nuevo_usuario_tipo" value="Cliente" checked data-db-table="clientesusuarios" data-db-field="tipo" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Tipo usuario: Cliente"><label style="margin-left:20px;" for="nuevo_usuario_cliente">Usuario cliente</label>
                            </div>
                            <input class="input" type="text" name="nuevo_usuario_telefono" id="nuevo_usuario_telefono" placeholder="Teléfono" style="width:517px; float:left; margin-top:20px" data-db-table="clientesusuarios" data-db-field="telefono" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Telefono del nuevo usuario" onKeyUp="if (event.keyCode == 13) {
                                        document.getElementById('nuevo_usuario_departamento').focus();
                                    }"/>
                            <input class="input" type="text" name="nuevo_usuario_departamento" id="nuevo_usuario_departamento" placeholder="Departamento" style="width:517px; float:left; margin-top:20px" data-db-table="clientesusuarios" data-db-field="departamento" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Departamento del nuevo usuario" onKeyUp="if (event.keyCode == 13) {
                                        document.getElementById('nuevo_usuario_cargo').focus();
                                    }"/>
                            <input class="input" type="text" name="nuevo_usuario_cargo" id="nuevo_usuario_cargo" placeholder="Cargo" style="width:517px; float:left; margin-top:20px" data-db-table="clientesusuarios" data-db-field="cargo" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Cargo del nuevo usuario"/>
                            <div class="boton" style="float:right; margin-top: 30px; margin-left:20px; height:36px" onClick="nuevo_usuario();" data-db-table="clientesusuarios" data-db-field="*" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Crea el nuevo usuario con todos los datos del formulario"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Finalizar</div></div>
                            <div class="boton" style="float:right; margin-top: 30px; height:36px" onClick="scroll_nuevo_usuario(0);" data-db-table="-" data-db-field="-" data-db-action="UI_NAV" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Vuelve al paso 1 del formulario nuevo usuario"><div style="float:left; width:100%; text-align:center; margin-top: 9px;">Atras</div></div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div id="datos_personales_usuario" class="contenido" style="float:left;">
            <div class="titulo_menu">Perfil</div>
            <div class="titulo_menu" style="float:left;border-bottom: 2px solid #1bc1f0;margin-top: -40px;margin-bottom: 10px;">
                <button id="buttonDatosUsuario"   estado="true"   class="tab-activo tab"   onclick="toggleTab(this.id);
                        verMenuDatosPersonales();" data-db-table="-" data-db-field="-" data-db-action="UI_NAV" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Tab: muestra seccion datos personales del usuario">DATOS USUARIO</button>
                <button id="buttonDatosEmpresa"   estado="false" class="tab-inactivo tab"  onclick="toggleTab(this.id);
                        verMenuDatosEmpresa();" data-db-table="clientes" data-db-field="-" data-db-action="UI_NAV" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Tab: muestra seccion datos de la empresa">DATOS EMPRESA</button>
                <button id="buttonNotificaciones" estado="false" class="tab-inactivo tab"  onclick="toggleTab(this.id);
                        verMenuNotificaciones();" data-db-table="clientesusuarios" data-db-field="-" data-db-action="UI_NAV" data-db-endpoint="cargar_notificaciones.php" data-db-source="perfilNew.php" data-db-notes="Tab: muestra seccion notificaciones (AJAX)">NOTIFICACIONES</button>			
            </div>

            <div style="float: left;width: 100%; overflow: hidden;">
                <div id="scrollmaster" style="float: left;width: 300%;">
                    <div style="float: left;width: 33.33%;">
                        <div id="datos_uno" class="xl">
                            <div id="menu_datos_usuario_usuario">
                                <div style="font-size:12px; float:left; font-family:'negrita', 'negritaIE'; margin-top:25px; width:100%">Tus datos</div>
                                <input class="input" type="text" name="editar_usuario_nombre" id="editar_usuario_nombre" placeholder="Nombre" style="width:calc(50% - 34px); float:left; margin-top:20px; margin-left:1px;" value="<?php echo $_SESSION["nombreUsuario"]; ?>" data-db-table="clientesusuarios" data-db-field="nombre" data-db-action="UPDATE" data-db-endpoint="editar_usuario_datos.php" data-db-source="perfilNew.php" data-db-notes="Nombre del usuario"/>
                                <input class="input" type="text" name="editar_usuario_apellidos" id="editar_usuario_apellidos" placeholder="Apellidos" style="width:calc(50% - 34px); float:left; margin-top:20px; margin-left:21px;" value="<?php echo $_SESSION["apellidos"]; ?>" data-db-table="clientesusuarios" data-db-field="apellidos" data-db-action="UPDATE" data-db-endpoint="editar_usuario_datos.php" data-db-source="perfilNew.php" data-db-notes="Apellidos del usuario"/>
                                <input class="input" type="text" name="editar_usuario_telefono" id="editar_usuario_telefono" placeholder="Teléfono" style="width:calc(100% - 24px); float:left; margin-top:20px; margin-left:1px;" value="<?php echo $_SESSION["usuarioTelefono"]; ?>" data-db-table="clientesusuarios" data-db-field="telefono" data-db-action="UPDATE" data-db-endpoint="editar_usuario_datos.php" data-db-source="perfilNew.php" data-db-notes="Telefono del usuario"/>
                                <input class="input" type="text" name="editar_usuario_departamento" id="editar_usuario_departamento" placeholder="Departamento/Delegación/Etc.." style="width:calc(100% - 24px); float:left; margin-top:20px; margin-left:1px;" value="<?php echo $_SESSION["departamento"]; ?>" data-db-table="clientesusuarios" data-db-field="departamento" data-db-action="UPDATE" data-db-endpoint="editar_usuario_datos.php" data-db-source="perfilNew.php" data-db-notes="Departamento/delegacion del usuario"/>
                                <input class="input" type="text" name="editar_usuario_cargo" id="editar_usuario_cargo" placeholder="Cargo" style="width:calc(100% - 24px); float:left; margin-top:20px; margin-left:1px;" value="<?php echo $_SESSION["cargo"]; ?>" data-db-table="clientesusuarios" data-db-field="cargo" data-db-action="UPDATE" data-db-endpoint="editar_usuario_datos.php" data-db-source="perfilNew.php" data-db-notes="Cargo del usuario"/>
                                <input class="input" type="text" name="editar_usuario_email" id="editar_usuario_email" placeholder="E-mail" style="width:calc(100% - 24px); float:left; margin-top:20px; margin-left:1px;" value="<?php echo $_SESSION["codigo"]; ?>" data-db-table="clientesusuarios" data-db-field="codigo" data-db-action="UPDATE" data-db-endpoint="editar_usuario_datos.php" data-db-source="perfilNew.php" data-db-notes="Email del usuario (tambien es nombre de usuario)"/>
                                <div style="float:left; width:100%; font-size:12px; margin-top:3px;">Recuerda que el e-mail es también tu nombre de usuario</div>
                                <div id="menu_datos_usuario_usuario_confirmacion" style="float:left; width:100%; background:#b4d143; height:50px; margin-top:30px; color:#FFF; display:none"><div style="float:left; margin-left:15px; margin-top: 14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; margin-left:15px; margin-top: 15px;">Datos editados correctamente.</div></div>
                                <button id="menu_datos_usuario_usuario_boton" class="boton" style="float:right; margin-top: 40px;" onclick="editar_usuario(document.getElementById('editar_usuario_nombre').value, document.getElementById('editar_usuario_apellidos').value, document.getElementById('editar_usuario_telefono').value, document.getElementById('editar_usuario_departamento').value, document.getElementById('editar_usuario_cargo').value, document.getElementById('editar_usuario_email').value);" data-db-table="clientesusuarios" data-db-field="nombre,apellidos,telefono,departamento,cargo,codigo" data-db-action="UPDATE" data-db-endpoint="editar_usuario_datos.php" data-db-source="perfilNew.php" data-db-notes="Guarda todos los datos personales del usuario">Guardar cambios</button>
                            </div>

                            <div id="menu_datos_usuario_password">
                                <div style="font-size:12px; float:left; font-family:'negrita', 'negritaIE'; margin-top:25px; width:100%">Cambiar contraseña</div>
                                <input class="input" type="password" name="editar_usuario_password" id="editar_usuario_password" placeholder="Contraseña actual" style="width:calc(100% - 24px); float:left; margin-top:20px;" data-db-table="clientesusuarios" data-db-field="password" data-db-action="VALIDATE" data-db-endpoint="editar_password.php" data-db-source="perfilNew.php" data-db-notes="Validacion de contrasena actual"/>
                                <input class="input" type="password" name="editar_usuario_nuevo_password" id="editar_usuario_nuevo_password" placeholder="Nueva contraseña" style="width:calc(100% - 24px); float:left; margin-top:70px;" data-db-table="clientesusuarios" data-db-field="password" data-db-action="UPDATE" data-db-endpoint="editar_password.php" data-db-source="perfilNew.php" data-db-notes="Nueva contrasena del usuario"/>
                                <div style="float:left; width:100%; font-size:12px; margin-top:3px;">Puede incluir mayúsculas, números y carácteres especiales</div>
                                <input class="input" type="password" name="editar_usuario_re_nuevo_password" id="editar_usuario_re_nuevo_password" placeholder="Repite la nueva contraseña" style="width:calc(100% - 24px); float:left; margin-top:52px;" data-db-table="clientesusuarios" data-db-field="password" data-db-action="UPDATE" data-db-endpoint="editar_password.php" data-db-source="perfilNew.php" data-db-notes="Confirmacion nueva contrasena"/>
                                <div id="menu_datos_usuario_password_confirmacion" style="float:left; width:100%; background:#b4d143; height:50px; margin-top:48px; color:#FFF; display:none"><div style="float:left; margin-left:15px; margin-top: 14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; margin-left:15px; margin-top: 15px;">Contraseña cambiada con éxito.</div></div>
                                <button id="menu_datos_usuario_password_boton" class="boton" style="float:right; margin-top: 58px;" onclick="editar_password(document.getElementById('editar_usuario_password').value, document.getElementById('editar_usuario_nuevo_password').value, document.getElementById('editar_usuario_re_nuevo_password').value);" data-db-table="clientesusuarios" data-db-field="password" data-db-action="UPDATE" data-db-endpoint="editar_password.php" data-db-source="perfilNew.php" data-db-notes="Boton confirmar cambio de contrasena">Confirmar</button>
                            </div>
                        </div>

                    </div>


                    <div style="float: left;width: 33.33%;">
                        <div id="datos_dos" class="xl">
                            <div style="font-size:12px; float:left; font-family:'negrita', 'negritaIE'; margin-top:20px; width:100%">Datos de la empresa</div>

                            <div id="menu_datos_usuario_empresa_1">                                
                                <input class="input" type="text" name="editar_usuario_empresa_nombre" id="editar_usuario_empresa_nombre" placeholder="Nombre de la empresa" style="width:calc(100% - 24px); float:left; margin-top:20px; margin-left:1px; color: #c8c9cb; border: 1px solid #E1E1E1;" value="<?php echo $_SESSION["nombreCliente"]; ?>" disabled="disabled" data-db-table="clientes" data-db-field="nombre" data-db-action="READ_ONLY" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Nombre empresa (no editable desde aqui)"/>
                                <select class="select" name="editar_usuario_empresa_sector"  id="editar_usuario_empresa_sector" style="width:calc(100% - 3px); float:left; margin-top:20px; margin-left:1px; background: url(img/combobox.png) no-repeat 98% center;" data-db-table="clientes" data-db-field="idSector" data-db-action="UPDATE" data-db-endpoint="editar_empresa.php" data-db-source="perfilNew.php" data-db-notes="Sector de la empresa (FK a clientessectores)">
                                    <option style="background:#1ac1f0; color:#FFF" value="0">Sector</option>
                                    <?php
                                    $consulta2 = "SELECT idSector, nombre FROM clientessectores";
                                    $result2 = mysqli_query($link, $consulta2);
                                    while ($pos2 = mysqli_fetch_array($result2)) {
                                        ?><option <?php if ($pos2[0] == $_SESSION["sector"]) { ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="<?php echo $pos2[0]; ?>"><?php echo $pos2[1]; ?></option><?php
                                    }
                                    ?>
                                </select>
                                <input class="input" type="text" name="editar_usuario_empresa_web" id="editar_usuario_empresa_web" placeholder="Web" style="width:calc(100% - 24px); float:left; margin-top:20px; margin-left:1px;" value="<?php echo $_SESSION["web"]; ?>" data-db-table="clientes" data-db-field="web" data-db-action="UPDATE" data-db-endpoint="editar_empresa.php" data-db-source="perfilNew.php" data-db-notes="Web de la empresa"/>
                                <input class="input" type="text" name="editar_usuario_empresa_telefono" id="editar_usuario_empresa_telefono" placeholder="Teléfono" style="width:calc(100% - 24px); float:left; margin-top:20px; margin-left:1px; color: #c8c9cb;border: 1px solid #E1E1E1;" value="<?php echo $_SESSION["telefono"]; ?>" disabled="disabled" data-db-table="clientes" data-db-field="telefono" data-db-action="READ_ONLY" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Telefono empresa (no editable desde aqui)"/>
                            </div>

                            <div id="menu_datos_usuario_empresa_2">                                
                                <input class="input" type="text" name="editar_usuario_empresa_email" id="editar_usuario_empresa_email" placeholder="E-Mail" style="width:calc(100% - 24px); float:left; margin-top:20px; margin-left:1px; color: #c8c9cb;border: 1px solid #E1E1E1;" value="<?php echo $_SESSION["email"]; ?>" disabled="disabled" data-db-table="clientes" data-db-field="email" data-db-action="READ_ONLY" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Email empresa (no editable desde aqui)"/>
                                <input class="input" type="text" name="editar_usuario_empresa_direccion" id="editar_usuario_empresa_direccion" placeholder="Dirección" style="width:calc(100% - 24px); float:left; margin-top:20px; margin-left:1px; color: #c8c9cb;border: 1px solid #E1E1E1;" value="<?php echo $_SESSION["direccion"]; ?>" disabled="disabled" data-db-table="clientes" data-db-field="direccion" data-db-action="READ_ONLY" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Direccion empresa (no editable desde aqui)"/>
                                <input class="input" type="text" name="editar_usuario_empresa_poblacion" id="editar_usuario_empresa_poblacion" placeholder="Población" style="width:calc(100% - 24px); float:left; margin-top:20px; margin-left:1px; color: #c8c9cb;border: 1px solid #E1E1E1;" value="<?php echo $_SESSION["poblacion"]; ?>" disabled="disabled" data-db-table="clientes" data-db-field="poblacion" data-db-action="READ_ONLY" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Poblacion empresa (no editable desde aqui)"/>
                                <input class="input" type="text" name="editar_usuario_empresa_cp" id="editar_usuario_empresa_cp" placeholder="Código Postal" style="width:calc(100% - 24px); float:left; margin-top:20px; margin-left:1px; color: #c8c9cb;border: 1px solid #E1E1E1;" value="<?php echo $_SESSION["codigoPostal"]; ?>" disabled="disabled" data-db-table="clientes" data-db-field="codigoPostal" data-db-action="READ_ONLY" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="CP empresa (no editable desde aqui)"/>
                                <button id="menu_datos_usuario_empresa_boton" class="boton" style="float:right; margin-top: 40px; margin-right: 1px;" onclick="editar_empresa(document.getElementById('editar_usuario_empresa_sector').value, document.getElementById('editar_usuario_empresa_web').value);" data-db-table="clientes" data-db-field="web,idSector" data-db-action="UPDATE" data-db-endpoint="editar_empresa.php" data-db-source="perfilNew.php" data-db-notes="Guarda sector y web de la empresa">Guardar cambios</button>
                            </div>
                            <div id="menu_datos_usuario_empresa_confirmacion" style="float:left; width:100%; background:#b4d143; height:50px; margin-top:30px; color:#FFF; display:none"><div style="float:left; margin-left:15px; margin-top: 14px;"><img src="img/alerta.png" width="20" height="20" /></div><div style="float:left; margin-left:15px; margin-top: 15px;">Datos editados correctamente.</div></div>
                        </div>
                    </div>

                    <div style="float: left;width: 33.33%;">
                        <div id="datos_tres" class="xl">
                            <div style="float:left; width:100%; display:none">                                       

                                <div id="menu_configuracion_envios_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Envios</div>

                                <div id="menu_configuracion_envios_no" onclick="menu_configuracion_scroll(0);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px; display:none">Envios</div>



                                <div id="menu_configuracion_recogidas_si"style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Recogidas</div>

                                <div id="menu_configuracion_recogidas_no" onclick="menu_configuracion_scroll(-100);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Recogidas</div>



                                <div id="menu_configuracion_llegadas_si"style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Llegadas</div>

                                <div id="menu_configuracion_llegadas_no" onclick="menu_configuracion_scroll(-200);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Llegadas</div>



                                <div id="menu_configuracion_logistica_si"style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Logistica</div>

                                <div id="menu_configuracion_logistica_no" onclick="menu_configuracion_scroll(-300);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Logistica</div>



                                <div id="menu_configuracion_facturacion_si"style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Facturación</div>

                                <div id="menu_configuracion_facturacion_no" onclick="menu_configuracion_scroll(-400);" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Facturación</div>

                            </div>
                            <div style="width: 100%; float: left; overflow: hidden;">
                                <div id="menu_configuracion_configuracion" style="width: 500%;float: left;">
                                    <div id="menu_configuracion_configuracion_envios"      style="width: 20%;float: left;margin-left: 0px; margin-top: 20px;"></div>
                                    <div id="menu_configuracion_configuracion_recogidas"   style="width: 20%;float: left;margin-left: 0px; margin-top: 20px;display:none"></div>
                                    <div id="menu_configuracion_configuracion_llegadas"    style="width: 20%;float: left;margin-left: 0px; margin-top: 20px;display:none"></div>
                                    <div id="menu_configuracion_configuracion_logistica"   style="width: 20%;float: left;margin-left: 0px; margin-top: 20px;display:none"></div>
                                    <div id="menu_configuracion_configuracion_facturacion" style="width: 20%;float: left;margin-left: 0px; margin-top: 20px;display:none"></div>
                                </div>
                            </div>
                        </div>
                    </div>	

                </div>
            </div>






            <?php
            if ($_SESSION["tipoUsuario"] == "Administrador") {
                ?>
                <div class="titulo_menu" style="margin-top: 10px;">Permisos y Usuarios</div>

                <div class="titulo_menu" style="float:left;border-bottom: 2px solid #1bc1f0;margin-top: -40px;margin-bottom: 10px;">
                    <button id="buttonPermisosUsuarios" class="tab2 tab-activo" estado="true" data-db-table="clientesusuarios" data-db-field="-" data-db-action="UI_NAV" data-db-endpoint="cargar_permisos_por_usuarios.php" data-db-source="perfilNew.php" data-db-notes="Tab: gestion permisos por usuario individual">USUARIOS</button>
                    <button id="buttonPermisosGrupos"  style="cursor: pointer;"  class="tab2 tab-inactivo" estado="false" onclick="window.location.href = 'grupos_permisosNew.php'" data-db-table="clientesusuarios" data-db-field="-" data-db-action="UI_NAV" data-db-endpoint="grupos_permisosNew.php" data-db-source="perfilNew.php" data-db-notes="Tab: redirige a gestion de permisos por grupos">GRUPOS</button>
                </div>
                <div id="gestion_permisos" class="xl">
                    <div id="menu_admin_busqueda">
                        <input class="input_buscar" type="text" name="buscar_usuario" id="buscar_usuario" placeholder="Buscar: Usuario, Departamento, Delegación, Etc..." style=" float:left; margin-top: 20px;" onkeyup="buscar_usuarios(this.value)" data-db-table="clientesusuarios" data-db-field="-" data-db-action="FILTER_JS" data-db-endpoint="cargar_usuarios.php" data-db-source="perfilNew.php" data-db-notes="Filtro local JS sobre listado de usuarios cargados"/>
                        <button id="btnNuevoUsario" class="boton" style=";margin-top: 10px;" onclick="abrir_nuevo_usuario();" data-db-table="clientesusuarios" data-db-field="*" data-db-action="INSERT" data-db-endpoint="nuevo_usuario.php" data-db-source="perfilNew.php" data-db-notes="Abre ventana para crear nuevo usuario">Nuevo usuario</button>
                    </div>
                    <div id="menu_admin_filtros">
                        <div class="checks_filtro" style="width: 66px">
                            <input type="checkbox" checked="checked" class="filtros_permisos" name="filtros_usuario_todos" id="filtros_usuario_todos" data-db-table="-" data-db-field="-" data-db-action="FILTER_JS" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Filtro JS: mostrar/ocultar todos los tipos de usuario"/>
                            <label class="label" for="filtros_usuario_todos">Todos</label>
                        </div>
                        <div class="checks_filtro" style="width: 120px">
                            <input type="checkbox" checked="checked" class="filtros_permisos" name="filtros_usuario_administrador" id="filtros_usuario_administrador" data-db-table="-" data-db-field="-" data-db-action="FILTER_JS" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Filtro JS: mostrar/ocultar usuarios Administrador"/>
                            <label class="label" for="filtros_usuario_administrador">Administrador</label>	
                        </div>
                        <div class="checks_filtro" style="width: 140px">
                            <input type="checkbox" checked="checked" class="filtros_permisos"name="filtros_usuario_estandar" id="filtros_usuario_estandar" data-db-table="-" data-db-field="-" data-db-action="FILTER_JS" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Filtro JS: mostrar/ocultar usuarios Estandar"/>
                            <label class="label" style="width: 110px;" for="filtros_usuario_estandar">Usuario Estándar</label>
                        </div>
                        <div class="checks_filtro" style="width: 140px">
                            <input type="checkbox" checked="checked" class="filtros_permisos"name="filtros_usuario_cliente" id="filtros_usuario_cliente" data-db-table="-" data-db-field="-" data-db-action="FILTER_JS" data-db-endpoint="-" data-db-source="perfilNew.php" data-db-notes="Filtro JS: mostrar/ocultar usuarios Cliente"/>
                            <label class="label" style="width: 110px;" for="filtros_usuario_cliente">Usuario Cliente</label>	
                        </div>
                    </div>
                </div>
                <div id="div_listado_usuarios" style="height: 172px; overflow-y: hidden;" class="xl">
                    <div id="listado_usuarios" style="float: left; width: 100%;">
                    </div>
                </div>

                <div id="botonesSiguienteAnterior" class="xl" style="float: left;"><div style="float: right;cursor: pointer;" onclick="siguienteScrollUsers();">Siguiente</div><div style="float: right;"><pre>   </pre></div><div style="float: right;cursor: pointer;" onclick="anteriorScrollUsers();">Anterior</div></div>

                <div id="separadorUno" class="xl" style="height: 2px; background-color: gray;"></div>
                <div id="contenido_ajax_permisos"></div>

                <?php
            }
            ?>





            <!-- <div class="subrayado_titulo" style="background:#C8C9CB; margin-top:25px;"></div> -->

            <div id="editar_permisos_mensaje_grabado" style="float:left; width: 100%; background:#b4d143; margin-top:45px; color:#FFF; display:none">
                <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">Usuario editado con éxito</div>
            </div>

            <div id="botonesFlotantes">
                <button id="boton_guardar_cambios" class="boton" style="float:right; margin-left:20px;" onclick="editar_usuario2(idds, document.getElementById('permisos_consultar_envios').checked, document.getElementById('permisos_recogidas').checked, document.getElementById('permisos_incidencias').checked, document.getElementById('permisos_pedidos').checked, document.getElementById('permisos_stock').checked, document.getElementById('permisos_entradas').checked, document.getElementById('permisos_salidas').checked, document.getElementById('permisos_followup').checked, document.getElementById('permisos_facturacion').checked, document.getElementById('permisos_tarifas').checked, document.getElementById('permisos_presupuesto').checked, document.getElementById('permisos_administracion').checked, document.getElementById('permisos_contactos').checked, document.getElementById('permisos_pedidos_logistica').checked, document.getElementById('contactos_usuario').checked, $('input[name=\'permisos_tipo\']:checked').val(), document.getElementById('envios_usuario').checked, document.getElementById('recogidas_usuario').checked, document.getElementById('permisos_nuevo_envio').checked, document.getElementById('permisos_llegadas').checked, document.getElementById('permiso_tags_minimo').value, document.getElementById('permiso_pedidos_semana').value, document.getElementById('permisos_masivos_logistica').checked, document.getElementById('recogidas_forzar_origen').checked, document.getElementById('permisos_configuracion').checked, document.getElementById('permisos_servicios').checked, document.getElementById('permisos_devoluciones').checked, document.getElementById('permisos_nuevo_directo').checked, document.getElementById('permisos_consultar_directos').checked, document.getElementById('permisos_precio_directos').checked);" data-db-table="clientesusuarios" data-db-field="permisoConsultarAlbaran,permisoRecogidas,permisoIncidencias,permisoPedidos,permisoStock,permisoEntradas,permisoSalidas,permisoFollowup,permisoFacturacion,permisoTarifas,permisoPresupuesto,permisoAdministracion,permisoContactos,permisoPedidosLogistica,permisoContactosUsuario,permisoTipo,permisoEnvios,permisoRecogidas,permisoNuevoEnvio,permisoLlegadas,permisoTagsMinimo,permisoPedidosSemana,permisoMasivosLogistica,permisoRecogidasForzarOrigen,permisoConfiguracion,permisoServicios,permisoDevoluciones,permisoNuevoDirecto,permisoConsultarDirectos,permisoPrecioDirectos" data-db-action="UPDATE" data-db-endpoint="editar_usuario.php" data-db-source="perfilNew.php" data-db-notes="Guarda TODOS los permisos del usuario seleccionado">Guardar cambios</button>
                <button id="boton_cancelar" class="boton" style="float:right; margin-top: 50px;" onclick="window.location.href = 'perfil.php'" data-db-table="-" data-db-field="-" data-db-action="UI_NAV" data-db-endpoint="perfil.php" data-db-source="perfilNew.php" data-db-notes="Cancela cambios y redirige a perfil.php">Cancelar</button>
                <button id="boton_eliminar_usuario" class="boton_rojo" style="float:right; margin-top: 50px;" onclick="borrar_usuario(<?php echo $idUsuario; ?>);" data-db-table="clientesusuarios" data-db-field="*" data-db-action="DELETE" data-db-endpoint="borrar_usuario.php" data-db-source="perfilNew.php" data-db-notes="Elimina el usuario seleccionado de la BD">Eliminar usuario</button>
            </div>
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>