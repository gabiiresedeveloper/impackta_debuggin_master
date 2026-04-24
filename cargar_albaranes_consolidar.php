<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
    exit();
}
?>


<style>
    .importar_envios_direccion_origen{
        width:calc(100% - 4px);
        background:#f0f0f1;
        height: 100px;
        cursor:pointer;
        margin-bottom: 20px;
        float:left;
    }


    @media screen and (max-width: 1615px){
        .importar_envios_direccion_origen{
            width:352px;
            margin-right:20px;
        }


        @media screen and (max-width: 1210px){
            .importar_envios_direccion_origen{
                width:220px;
            }
        }
    </style>

    <script>

        var tipoPlantilla = "<?php echo $_SESSION['tipoPlantilla']; ?>";
        var direccionesOrigenImportar = <?php echo json_encode($_SESSION['direccionesOrigen']); ?>;
        var importarEnvioIdDireccionOrigen = 0;


        function borrar_albaran_consolidar(albaran) {
            $('#cargando').fadeIn(100);

            if (confirm("¿Seguro que desea eliminar el albarán " + albaran + "?"))
            {
                var parametros = {"albaran": albaran};

                $.ajax({
                    data: parametros,
                    url: 'borrar_albaran_consolidar.php',
                    type: 'post',
                    success: function (response) {
                        cargar_albaranes_consolidar();

                        $('#cargando').fadeOut(100);
                    }
                });
            }
        }


        function abrir_consolidar_albaran(albaran) {
            var parametros = {"albaran": albaran};

            $.ajax({
                data: parametros,
                url: 'cargar_albaran_consolidar.php',
                type: 'post',
                success: function (response) {
                    $("#datos_consolidar_albaran").html(response);

                    $("html, body").animate({scrollTop: 0}, 600);

                    $('#sombra').fadeIn(100);
                    $('#ventana_consolidar_albaran').delay(100);
                    $('#ventana_consolidar_albaran').fadeIn(300);
                }
            });
        }


        function archivo_importacion(evt) {
            var files = evt.target.files;

            if (files.length == 1)
            {
                var extension = files[0]['name'].split(".");

                var error = "";

                if (tipoPlantilla == "")
                    error = "No se ha detectado ninguna plantilla de importación de envíos";
                else if (tipoPlantilla == "Excel" && (extension[extension.length - 1].toUpperCase() != 'XLS' && extension[extension.length - 1].toUpperCase() != 'XLSX'))
                    error = "Su tipo de plantilla solo acepta ficheros excel [.xls, .xlsx]";
                else if (tipoPlantilla == "Texto" && extension[extension.length - 1].toUpperCase() != 'TXT')
                    error = "Su tipo de plantilla solo acepta ficheros de texto [.txt]";
                else if (tipoPlantilla == "CSV" && extension[extension.length - 1].toUpperCase() != 'CSV')
                    error = "Su tipo de plantilla solo acepta ficheros csv [.csv]";


                if (files[0].size > 5000000)
                {
                    error = "El fichero que intenta importar no puede ocupar más de 5 Mb.";
                }


                if (error == "")
                {
                    if (tipoPlantilla == "Excel")
                        document.getElementById('tipo_fichero_importar_envio').innerHTML = '<img src="img/excel.png" width="66" height="80" />';
                    else if (tipoPlantilla == "Texto")
                        document.getElementById('tipo_fichero_importar_envio').innerHTML = '<img src="img/texto.png" width="66" height="80" />';

                    importar_envios_dibujar_direcciones_origen();


                    document.getElementById('nombre_fichero_importar_envio').innerHTML = files[0]['name'];
                    ;
                    document.getElementById('seleccionar_fichero_importar_envio').style.display = "none";

                    document.getElementById('seleccionado_fichero_importar_envio').style.display = "block";
                    document.getElementById('importar_envios_titulo_origenes').style.display = "block";
                    document.getElementById('importar_envios_direcciones_origen').style.display = "block";


                    document.getElementById('boton_importar_fichero').style.display = "block";
                } else
                {
                    Swal.fire({
  text: error});
                    document.getElementById('seleccionado_fichero_importar_envio').style.display = "none";
                    document.getElementById('importar_envios_titulo_origenes').style.display = "none";
                    document.getElementById('importar_envios_direcciones_origen').style.display = "none";
                    document.getElementById('boton_importar_fichero').style.display = "none";

                    document.getElementById('seleccionar_fichero_importar_envio').style.display = "block";


                }
            } else
            {
                document.getElementById('seleccionado_fichero_importar_envio').style.display = "none";
                document.getElementById('importar_envios_titulo_origenes').style.display = "none";
                document.getElementById('importar_envios_direcciones_origen').style.display = "none";
                document.getElementById('boton_importar_fichero').style.display = "none";

                document.getElementById('seleccionar_fichero_importar_envio').style.display = "block";

            }
        }



        function subir_fichero_envio() {
            $('#cargando').fadeIn(100);

            var formData = new FormData(document.getElementById("formulario_importar_envios"));

            $.ajax({
                url: "subir_fichero_envios.php",
                type: "post",
                dataType: "html",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function (response) {
                    if (response[0] == true)
                    {
                        importar_envios();
                    } else
                    {
                        Swal.fire({
  text: "No se ha podido subir el fichero correctamente al servidor."});
                    }
                }, dataType: "json"
            })
        }


        function importar_envios() {

            var parametros = {"idDireccionOrigen": importarEnvioIdDireccionOrigen};

            $.ajax({
                data: parametros,
                url: 'importar_envios.php',
                type: 'post',
                success: function (response) {
                    console.log("pppppp");
                    console.log(response);
                    if (response[0] == response[1])
                    {
                        var html = "";

                        html = html + '<div style="float:left; width: 100%; background:#b4d143; color:#FFF;">';
                        html = html + '<div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>';
                        html = html + '<div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">' + response[0] + ' albaranes procesados correctamente</div>';
                        html = html + '</div>';

                        $("#mostrar_albaranes_consolidar").html(html);

                        setTimeout(function () {
                            cargar_albaranes_consolidar();
                        }, 3000);
                    } else
                    {
                        cargar_albaranes_consolidar();
                    }


                    nuevo_envio_dibujar_direcciones_origen();



                    //CODIGO FRANCISCO
                    try {
                        //CODIGO FRANCISCO
                        if (response[2].length > 0) {
                            if ("<?php echo $_SESSION["imprimirEtiqueta"] ?>" == "1") {
                                //CODIGO FRANCISCO
                                var alba = response[2];
                                if (response[3] == '1') {
                                    //window.open('etiquetas_importacion.php?albaranes=' + JSON.stringify(alba));
                                    window.open('etiquetaGLS.php?albaran=' + alba);
                                } else if (response[3] == '6') {
                                    window.open('etiquetaGLS.php?albaran=' + alba);
                                } else {
                                    Swal.fire({
  text: "Imposible imprimir/generar la etiqueta.\nCompruebe el fichero."});
                                }
                                //CODIGO FRANCISCO
                            }
                        }
                    } catch (error) {
                        console.info(error);
                    }


                    cargar_albaranes();
                    cargar_trafico();

                    $('#cargando').fadeOut(100);

                }, dataType: "json"
            });
        }




        /**************************************************************
         *				DIRECCIONES DE ORIGEN
         ***************************************************************/

         function importar_envios_dibujar_direcciones_origen() {
            var html = "";


            for (i = 0; i < direccionesOrigen.length; i++)
            {
                html = html + '<div class="importar_envios_direccion_origen" id="importar_envios_direccion_origen_' + direccionesOrigenImportar[i][0] + '" onclick="seleccionar_direccion_origen_importar(' + direccionesOrigenImportar[i][0] + ');" ';

                if (direccionesOrigenImportar[i][7] == 1)
                {
                    html = html + ' style="border: 2px solid #1ac1f0;"';
                    importarEnvioIdDireccionOrigen = direccionesOrigenImportar[i][0];
                } else
                html = html + ' style="border: 2px solid #f0f0f1;"';


                html = html + '>';

                html = html + '<div style="float:left; margin-left:18px; margin-top:16px;"><img src="img/punto_mapa.png" width="12" height="17" /></div>';
                html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-top: 18px; margin-left: 10px; width:calc(100% - 50px); height: 16px; overflow: hidden;">' + direccionesOrigenImportar[i][1] + '</div>';
                html = html + '<div style="float:left; margin-top: 11px; margin-left: 40px; width:calc(100% - 50px); height: 35px; overflow: hidden;">' + direccionesOrigenImportar[i][4] + ',' + direccionesOrigenImportar[i][3] + '</div>';

                html = html + '</div>';
            }

            document.getElementById('importar_envios_direcciones_origen').innerHTML = html;
        }




        function seleccionar_direccion_origen_importar(dir) {
            if (importarEnvioIdDireccionOrigen != 0)
                document.getElementById('importar_envios_direccion_origen_' + importarEnvioIdDireccionOrigen).style.borderColor = "#f0f0f1"

            importarEnvioIdDireccionOrigen = dir;

            document.getElementById('importar_envios_direccion_origen_' + importarEnvioIdDireccionOrigen).style.borderColor = "#1ac1f0";
        }
    </script>


    <!-- CONSOLIDAR ALBARAN -->
    <div class="ventana" id="ventana_consolidar_albaran" style="width:535px; margin-left:-270px; margin-top:-390px; padding:15px; position: absolute;">
        <div style="float:left; width:100%"><div class="ventana_titulo">Solucionar error en albarán</div><div class="ventana_close" onclick="$('#ventana_consolidar_albaran').fadeOut(300);
        $('#sombra').delay(300);
        $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

        <div style="float:left">El albarán contiene información incorrecta o incompleta, por favor rellena los campos marcados en rojo con la información correcta para poder procesarlos.</div>

        <div style="float:left; border: 1px solid #A9A9AB; width:100%; margin-top:25px; margin-bottom:35px;"></div>

        <div id="datos_consolidar_albaran" style="float:left; width:100%"></div>
    </div>

    <?php
    if (!empty($_SESSION["plantilla"])) {
        $idCliente = $_SESSION["idCliente"];
        $fechaActual = date("Y/m/d");
        $existe = false;


        $consulta2 = "SELECT COUNT(*) FROM albaraneserror WHERE idCliente='" . $idCliente . "' AND fechaRegistro>='$fechaActual 00:00:00'";
        $resultDir2 = mysqli_query($link, $consulta2);
        if ($pos2 = mysqli_fetch_row($resultDir2)) {
            if ($pos2[0] > 0) {
                $existe = true;
                ?>
                <div style="float:left; width:100%; background:#ea7777; color:#FFF;">
                    <div style="float:left; margin-left:16px; margin-top:14px"><img src="img/alerta.png" width="20" height="20" /></div>
                    <div style="float:left; width:85%; margin-top: 15px; margin-left:10px; margin-bottom:14px;">Se encontraron <?php echo $pos2[0]; ?> errores en la importación de albarán</div>
                </div>

                <div style="float:left; width:100%; margin-top:28px; font-family:'negrita', 'negritaIE'"><div style="float:left">Errores</div></div>
                <div style="float:left; width:100%; height:343px; overflow:auto;">
                    <?php
                    $consulta = "SELECT albaran, subalbaran FROM albaraneserror WHERE idCliente='" . $idCliente . "' AND fechaRegistro>='$fechaActual 00:00:00'";
                    $resultDir = mysqli_query($link, $consulta);
                    while ($pos = mysqli_fetch_row($resultDir)) {
                        ?>
                        <div style="float:left; width:100%; margin-top:10px; height:40px; background:#f0f0f1;">
                            <div style="float:left; margin-top:10px; margin-left:18px;">Albarán <?php echo $pos[0] . $pos[1]; ?></div>


                            <div onmousemove="mostrar_title('Eliminar', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:right; cursor:pointer; margin-left: 10px; margin-right:10px; margin-top: 10px;" onclick="borrar_albaran_consolidar('<?php echo $pos[0] . $pos[1]; ?>');"><img src="img/eliminar2.png" width="20" height="20" /></div>
                            <div onmousemove="mostrar_title('Solucionar errores', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:right; cursor:pointer; margin-top: 10px;" onclick="abrir_consolidar_albaran('<?php echo $pos[0] . $pos[1]; ?>');"><img src="img/consolidar.png" width="19" height="19" /></div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                <?php
            }
        }

        if ($existe == false) {
            ?>
            <div id="seleccionar_fichero_importar_envio" style="width:calc(100% - 4px); height: 487px; border: 2px dashed #c8c9cb; float:left; cursor:pointer;" onclick="$('#importar_envio_fichero').click();">
                <div style="float:left; width:100%; text-align:center; margin-top:120px;"><img src="img/nuevo_fichero.png" width="62" height="76" /></div>
                <div style="float:left; width:100%; text-align:center; font-family:'negrita', 'negritaIE'; margin-top:17px;">Añadir lista de albaranes</div>
                <div style="float:left; width:100%; text-align:center; margin-top:10px;">Puedes automatizar tus envíos importando</div>
                <div style="float:left; width:100%; text-align:center; margin-top:5px;">archivos .xls, .xlsx y .txt</div>
            </div>


            <div id="seleccionado_fichero_importar_envio" style="width:100%; height: 150px; padding-top:10px; float:left; text-align: center; background:#f0f0f1; display:none;">
                <div onmousemove="mostrar_title('Eliminar', event.pageY, event.pageX)" onmouseout="ocultar_title();" style="float:right; cursor:pointer; margin-right:10px;" onclick="document.getElementById('importar_envio_fichero').value = ''; document.getElementById('seleccionado_fichero_importar_envio').style.display = 'none'; document.getElementById('importar_envios_titulo_origenes').style.display = 'none'; document.getElementById('importar_envios_direcciones_origen').style.display = 'none';
                document.getElementById('boton_importar_fichero').style.display = 'none'; document.getElementById('seleccionar_fichero_importar_envio').style.display = 'block';"><img src="img/eliminar2.png" width="20" height="20" /></div>
                <div id="tipo_fichero_importar_envio" style="float:left; width: 100%; text-align: center;"></div>
                <div id="nombre_fichero_importar_envio" style="float:left; width: 100%; text-align: center; margin-top:20px"></div>
            </div>



            <div id="importar_envios_titulo_origenes" style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-top:40px; display:none;">¿Donde recogemos los envíos?</div>


            <div id="importar_envios_direcciones_origen" style="float:left; width:100%; height:195px; margin-top:20px; overflow:auto; display:none;"></div>


            <form enctype="multipart/form-data" id="formulario_importar_envios" method="post">
                <input type="file" name="importar_envio_fichero" id="importar_envio_fichero" style="display:none;"/>
            </form>

            <button id="boton_importar_fichero" class="boton" style="float:right; display:none; margin-top:20px;" onclick="subir_fichero_envio();">Procesar</button>   

            <script>
                document.getElementById('importar_envio_fichero').addEventListener('change', archivo_importacion, false);
            </script>
            <?php
        }
    } else {
        ?>
        <div style="float:left; width:100%; text-align:center; margin-top:120px;"><img src="img/info5.png" width="79" height="79" /></div>
        <div style="float:left; width:100%; text-align:center; font-family:'negrita', 'negritaIE'; margin-top:17px;">¿Necesitas una plantilla?</div>
        <div style="float:left; width:100%; text-align:center; margin-top:10px;">Si no tienes plantilla de importación, te facilitamos</div>
        <div style="float:left; width:100%; text-align:center; margin-top:5px;">unos ejemplo que te ayudarán</div>

        <div style="float:left; width:100%; text-align:center; margin-top:173px;"><button id="boton_importar_fichero" class="boton" onclick="window.open('https://impackta.com/ayuda-gestionar-envio/')">Centro de ayuda</button></div>
        <?php
    }
    ?>