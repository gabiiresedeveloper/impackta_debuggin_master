<?php
include('connect.php');
include 'menu_izquierda.php';
include 'menu_superior.php';

$fechaActual = date("d/m/Y");


$idFollowUp = $_GET["idFollowUp"];
$idCliente = $_SESSION["idCliente"];


//EM0002
//agregamos los datos del footer
$consulta = "SELECT idEstado, nombre, remitente, asunto, fechaDesde, fechaHasta, verFondo, verLogo, verTitular, verApertura, verBoton, verBanner, verRedes, colorCabecera, cabecera, 
logo, linkTipoLogo, linkLogo, destinatarioLogo, asuntoLogo, mensajeLogo, titular, apertura, linkTipoApertura, linkApertura, destinatarioApertura, asuntoApertura, mensajeApertura, texto, 
textoBoton, linkTipoBoton, linkBoton, destinatarioBoton, asuntoBoton, mensajeBoton, estiloBoton, colorBoton, colorTextoBoton, altoBoton, anchoBoton, alineacionBoton, 
banner, linkTipoBanner, linkBanner, destinatarioBanner, asuntoBanner, mensajeBanner, colorRedes, colorIconoRedes, textoFooter, telefonoFooter, telefono2Footer, webFooter, 
colorFooter, colorTextoFooter, razonsocial, cif, direccion, codigopostal, poblacion FROM followup WHERE idCliente='" . $_SESSION["idCliente"] . "' AND idFollowUp='$idFollowUp'";
$resultDir = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_row($resultDir))
{
    $idEstado = $pos[0];
    $nombre = $pos[1];
    $remitente = $pos[2];
    $asunto = $pos[3];
    $fechaDesde = $pos[4];
    $fechaHasta = $pos[5];
    $verFondo = $pos[6];
    $verLogo = $pos[7];
    $verTitular = $pos[8];
    $verApertura = $pos[9];
    $verBoton = $pos[10];
    $verBanner = $pos[11];
    $verRedes = $pos[12];
    $colorCabecera = $pos[13];
    $cabecera = $pos[14];
    $logo = $pos[15];
    $linkTipoLogo = $pos[16];
    $linkLogo = $pos[17];
    $destinatarioLogo = $pos[18];
    $asuntoLogo = $pos[19];
    $mensajeLogo = $pos[20];
    $titular = $pos[21];
    $apertura = $pos[22];
    $linkTipoApertura = $pos[23];
    $linkApertura = $pos[24];
    $destinatarioApertura = $pos[25];
    $asuntoApertura = $pos[26];
    $mensajeApertura = $pos[27];
    $texto = $pos[28];
    $textoBoton = $pos[29];
    $linkTipoBoton = $pos[30];
    $linkBoton = $pos[31];
    $destinatarioBoton = $pos[32];
    $asuntoBoton = $pos[33];
    $mensajeBoton = $pos[34];
    $estiloBoton = $pos[35];
    $colorBoton = $pos[36];
    $colorTextoBoton = $pos[37];
    $altoBoton = $pos[38];
    $anchoBoton = $pos[39];
    $alineacionBoton = $pos[40];
    $banner = $pos[41];
    $linkTipoBanner = $pos[42];
    $linkBanner = $pos[43];
    $destinatarioBanner = $pos[44];
    $asuntoBanner = $pos[45];
    $mensajeBanner = $pos[46];
    $colorRedes = $pos[47];
    $colorIconoRedes = $pos[48];
    $textoFooter = $pos[49];
    $telefonoFooter = $pos[50];
    $telefono2Footer = $pos[51];
    $webFooter = $pos[52];
    $colorFooter = $pos[53];
    $colorTextoFooter = $pos[54];

    //EM0002
    //los datos nuevos
    $razonSocial = $pos[55];
    $cif = $pos[56];
    $direccion = $pos[57];
    $codigoPostal = $pos[58];
    $poblacion = $pos[59];

    if (empty($fechaDesde))
    {
        $nuevoFollowUpDesdeDia = 0;
        $nuevoFollowUpDesdeMes = 0;
        $nuevoFollowUpDesdeAno = 0;
    } else
    {
        $nuevoFollowUpDesdeDia = substr($fechaDesde, 8, 2);
        $nuevoFollowUpDesdeMes = substr($fechaDesde, 5, 2);
        $nuevoFollowUpDesdeAno = substr($fechaDesde, 0, 4);
    }


    if (empty($fechaHasta))
    {
        $nuevoFollowUpHastaDia = 0;
        $nuevoFollowUpHastaMes = 0;
        $nuevoFollowUpHastaAno = 0;
    } else
    {
        $nuevoFollowUpHastaDia = substr($fechaHasta, 8, 2);
        $nuevoFollowUpHastaMes = substr($fechaHasta, 5, 2);
        $nuevoFollowUpHastaAno = substr($fechaHasta, 0, 4);
    }


    $texto = str_replace("\"", "'", $texto);
    $titular = str_replace("\"", "'", $titular);
} else
{
    ?>
    <script>
        window.location.href = 'followup.php';
    </script>
    <?php
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Editar follow-up</title>

        <script type="text/javascript" src="js/colorpicker.js"></script>
        <script type="text/javascript" src="js/eye.js"></script>
        <!-- <script type="text/javascript" src="js/layout.js"></script> -->
        <script type="text/javascript" src="js/daterangepicker_followup.js"></script>


        <script src="tinymce/tinymce.min.js"></script>
        <!-- AC-22/AC-30 -->
        <script src="js/customSelect.js"></script>
        <link rel="stylesheet" href="css/colorpicker.css" type="text/css" />
        <style>


            .mce-primary.mce-btn-has-text{
                background:#1AC1F0;
            }

            .mce-primary.mce-btn-has-text:hover{
                background:#0D7491;
            }


            .mce-btn{
                background-color:#FFF;
            }


            .mce-btn:hover{
                background-color:#FFF;
                border-color:#FFF;
            }


            #mce_5_ifr{
                border:solid;
                border-width:1px;
                border-color:#f0f0f1;
            }


            #nuevo_follow_up_texto_ifr {
                border:solid;
                border-width:1px;
                border-color:#1ac1f0;
                margin-top: 10px;
            }


            #nuevo_follow_up_texto_titular_ifr {
                border:solid;
                border-width:1px;
                border-color:#1ac1f0;
                margin-top: 10px;
            }


            #mceu_108{
                margin-top: 20px;
            }


            .redonda {
                border:1px solid #00C0F3;
                -moz-border-radius:25px;
                -webkit-border-radius:25px;
                border-radius:25px;
                width:20px;
                height:20px;
                float:left;
            }


            #nuevo_follow_up_paso_1{
                width:1151px;
            }


            #nuevo_follow_up_paso_3{
                width:1151px;
            }

            #nuevo_follow_up_paso_3_menu{
                float:left;
                width:357px;
                margin-left: 1191px;
                position:fixed;
            }

            #nuevo_follow_up_paso_3_menu_flecha{
                display:none;
                width: 17px;
                background: #FFF;
                padding-top: 5px;
                padding-bottom: 5px;
                padding-left: 8px;
                float:left;
                cursor:pointer;
                position: absolute;
                margin-left: -25px;
                border-top: 2px solid #A9A9AB;
                border-bottom: 2px solid #A9A9AB;
                border-left: 2px solid #A9A9AB;
            }


            #mapa_peninsula{
                width: 100%;                
            }


            #div_destino_nacional{
                float:left;
                width:500px;
                margin-left: 20px;
                margin-bottom: 30px;
            }


            #div_destino_internacional{
                float:left;
                width:390px;
                margin-left: 20px;
                margin-bottom: 30px;
            }



            #listado_nuevo_followup_departamento{
                width: 754px;
            }

            #listado_nuevo_followup_etiqueta{
                width: 754px;
            }

            #listado_nuevo_followup_etiqueta_envio{
                width: 754px;
            }



            @media screen and (max-width: 1615px){	
                #div_nuevo_followup{
                    width:1151px;
                }

                #nuevo_follow_up_paso_1{
                    width:100%;
                }

                #nuevo_follow_up_paso_1_img{
                    display:none;
                }

                #nuevo_follow_up_paso_3{
                    width:754px;
                }

                #nuevo_follow_up_paso_3_menu{
                    margin-left: 795px;
                }


                #div_destino_internacional{
                    margin-left: 0px;

                }

                #listado_nuevo_followup_departamento{
                    width: 557px;
                }


                #listado_nuevo_followup_etiqueta{
                    width: 557px;
                }

                #listado_nuevo_followup_etiqueta_envio{
                    width: 557px;
                }
            }


            @media screen and (max-width: 1210px){	
                #div_nuevo_followup{
                    width:754px;
                }

                #nuevo_follow_up_paso_3_menu{
                    right: 0px;
                    margin-right: -384px;
                }

                #nuevo_follow_up_paso_3_menu_flecha{
                    display:block;
                }


                .subrayado_menu_followup{
                    display:none;
                }


                #nuevo_follow_up_menu_configuracion{
                    border-top: 2px solid #A9A9AB;
                    border-bottom: 2px solid #A9A9AB;
                    border-left: 2px solid #A9A9AB;
                }


                #nuevo_follow_up_menu_cabecera{
                    border-top: 2px solid #A9A9AB;
                    border-bottom: 2px solid #A9A9AB;
                    border-left: 2px solid #A9A9AB;
                }


                #nuevo_follow_up_menu_logo{
                    border-top: 2px solid #A9A9AB;
                    border-bottom: 2px solid #A9A9AB;
                    border-left: 2px solid #A9A9AB;
                }


                #nuevo_follow_up_menu_titular{
                    border-top: 2px solid #A9A9AB;
                    border-bottom: 2px solid #A9A9AB;
                    border-left: 2px solid #A9A9AB;
                }


                #nuevo_follow_up_menu_imagen_apertura{
                    border-top: 2px solid #A9A9AB;
                    border-bottom: 2px solid #A9A9AB;
                    border-left: 2px solid #A9A9AB;
                }


                #nuevo_follow_up_menu_boton{
                    border-top: 2px solid #A9A9AB;
                    border-bottom: 2px solid #A9A9AB;
                    border-left: 2px solid #A9A9AB;
                }


                #nuevo_follow_up_menu_banner{
                    border-top: 2px solid #A9A9AB;
                    border-bottom: 2px solid #A9A9AB;
                    border-left: 2px solid #A9A9AB;
                }


                #nuevo_follow_up_menu_redes_sociales{
                    border-top: 2px solid #A9A9AB;
                    border-bottom: 2px solid #A9A9AB;
                    border-left: 2px solid #A9A9AB;
                }


                #nuevo_follow_up_menu_footer_info{
                    border-top: 2px solid #A9A9AB;
                    border-bottom: 2px solid #A9A9AB;
                    border-left: 2px solid #A9A9AB;
                }


                #div_destino_nacional{
                    margin-left: 0px;
                }


                #listado_nuevo_followup_departamento{
                    width: 361px;
                }


                #listado_nuevo_followup_etiqueta{
                    width: 361px;
                }

                #listado_nuevo_followup_etiqueta_envio{
                    width: 361px;
                }

            }

            /* AC-24/AC-30 */
            .nuevo_followup_tienda_ecommerce-b{
                width: 300px;
            }
            .nuevo_followup_tienda_ecommerce-a{
                color: white;
                background: #1ac1f0;
            }

            .nuevo_followup_tienda_ecommerce-select-box{
                margin-top : 20px;
                border: 1px solid #c8c9cb;
                color: #636365;
                font-size: 14px;
            }
            .nuevo_followup_tienda_ecommerce-select-box li{
                font-size: 14px;
                margin-top: 5px;
            }

            .daterangepicker{
                /*left:350px !important;*/
                position: relative !important;
                left: 0 !important;
                top: 10px !important;
                width: 565px; 
                max-width: 100%;
            } 
        </style>
        <script>

        var idFollowUp = "<?php echo $idFollowUp; ?>";

        var paises = new Array();
        var nuevoFollowUpPaises = new Array();

        var redesSociales = new Array();

        var nuevoFollowUpDesdeDia = <?php echo $nuevoFollowUpDesdeDia ?>;
        var nuevoFollowUpDesdeMes = <?php echo $nuevoFollowUpDesdeMes ?>;
        var nuevoFollowUpDesdeAno = <?php echo $nuevoFollowUpDesdeAno ?>;

        var nuevoFollowUpHastaDia = <?php echo $nuevoFollowUpHastaDia ?>;
        var nuevoFollowUpHastaMes = <?php echo $nuevoFollowUpHastaMes ?>;
        var nuevoFollowUpHastaAno = <?php echo $nuevoFollowUpHastaAno ?>;



        var estado = <?php echo $idEstado; ?>;

        var nuevoFollowUpEtiquetasEnvio = new Array();
        var nuevoFollowUpEtiquetas = new Array();
        var provincias = new Array();
        var nuevoFollowUpRedesSociales = new Array();

        var colorCabecera = '<?php echo $colorCabecera; ?>';

        var colorTextoFooter = "<?php echo $colorTextoFooter; ?>";
        var colorFondoFooter = "<?php echo $colorFooter; ?>";

        var colorImgRedSocial = '<?php echo $colorIconoRedes; ?>';
        var colorFondoRedSocial = "<?php echo $colorRedes; ?>";

        var colorBoton = '<?php echo $colorBoton; ?>';
        var colorTextoBoton = "<?php echo $colorTextoBoton; ?>";
        var estiloBoton = "<?php echo $estiloBoton; ?>";

        var codigoHtml = "";
        var codigoHtmlTitular = "";

        var imagenCabeceraOld = "<?php echo $cabecera; ?>";
        var imagenLogoOld = "<?php echo $logo; ?>";
        var imagenAperturaOld = "<?php echo $apertura; ?>";
        var imagenBannerOld = "<?php echo $banner; ?>";



        var nuevoFollowUpReferencias = new Array();
        var nuevoFollowUpDepartamentos = new Array();
        var nuevoFollowUpServicios = new Array();
        //AC-24/AC-30
        var nuevoFollowUpTiendas = [];

        var departamentos = <?php echo json_encode($_SESSION['departamentos']); ?>;
        
        
        var servicios = <?php echo json_encode($_SESSION['servicios']); ?>;
        //AC-24/AC-30
        var tiendas;
        var ser = new Array();
        ser.push("3300");
        ser.push("EUROSMALL PARCEL");
        servicios.push(ser);

        ser = new Array();
        ser.push("3400");
        ser.push("EUROPARCEL");
        servicios.push(ser);


        var colores = ["9fddf8", "1ac1f0", "87bcd3", "148aad", "ffe699", "ffd32e", "947b13", "d7e49f", "b4d143", "657b22", "ea7777", "d41c28", "810307", "ae97c6", "784a9a"];
        var etiquetas = new Array();

        var diaActual = <?php echo date("d") ?>;
        var mesActual = <?php echo date("m") ?>;
        var anoActual = <?php echo date("Y") ?>;


        $(document).ready(function () {
            $(document).click(function (e) {
                if (e.target.id == "nuevo_follow_up_logo_cabecera")
                {
                    cambio_menu('nuevo_follow_up_menu_logo');
                }
            });


            $(window).scroll(function () {
                var fromTop = $(window).scrollTop();

                if (fromTop < 183)
                {
                    var x = fromTop - (fromTop * 2);

                    $("#nuevo_follow_up_paso_3_menu").animate({
                        marginTop: x + "px"
                    }, 0);
                }
                else
                {
                    $("#nuevo_follow_up_paso_3_menu").animate({
                        marginTop: "-180px"
                    }, 0);
                }
            });

             //AC-24/AC-30
             $("#nuevo_followup_tienda_ecommerce").IconSelectBox(true);
            $(".nuevo_followup_tienda_ecommerce-a li").click(function (){
                buscarTienda($(this).attr("id_"));
            })
        });






        tinymce.init({
            selector: '#nuevo_follow_up_texto',
            height: 300,
            menubar: false,
            toolbar_items_size: 'small',
            plugins: [
                "link textcolor colorpicker textpattern"
            ],
            toolbar: "fontselect fontsizeselect mybutton | bold italic underline | bullist numlist | link unlink | alignleft aligncenter alignright alignjustify forecolor backcolor",
            setup: function (editor) {
                editor.on('init', function (e) {
                    editor.execCommand("fontName", false, "Arial");
                    editor.execCommand("fontSize", false, "12pt");
                });
                editor.addButton('mybutton', {
                    type: 'splitbutton',
                    text: 'Etiquetas',
                    icon: false,
                    menu: [{
                            text: 'Remitente',
                            onclick: function () {
                                editor.insertContent('%remitente%');
                            }
                        }, {
                            text: 'Destinatario',
                            onclick: function () {
                                editor.insertContent('%destinatario%');
                            }
                        }, {
                            text: 'Dirección destino',
                            onclick: function () {
                                editor.insertContent('%direccionDestino%');
                            }
                        }, {
                            text: 'Poblacion destino',
                            onclick: function () {
                                editor.insertContent('%poblacionDestino%');
                            }
                        }, {
                            text: 'Referencia',
                            onclick: function () {
                                editor.insertContent('%referencia%');
                            }
                        }, {
                            text: 'Albarán',
                            onclick: function () {
                                editor.insertContent('%albaran%');
                            }
                        }, {
                            text: 'Link seguimiento',
                            onclick: function () {
                                editor.insertContent('%linkSeguimiento%');
                            }
                        }, {
                            //AC-24/AC-73
                            text: 'Albarán GLS',
                            onclick: function () {
                                editor.insertContent('%albaranGLS%');
                            }
                        }, {
                            text: 'Parcel Number',
                            onclick: function () {
                                editor.insertContent('%parcelNumber%');
                            }
                        }, {
                            text: 'Link devolución',
                            onclick: function () {
                                editor.insertContent('%linkDevolucion%');
                            }
                        }, {
                            text: 'Link seguimiento GLS',
                            onclick: function () {
                                editor.insertContent('%seguimientoGLS%');
                            }
                        }, {
                            text: 'Reembolso',
                            onclick: function () {
                                editor.insertContent('%reembolso%');
                            }
                        }, {
                            text: 'Telf. agencia destino',
                            onclick: function () {
                                editor.insertContent('%telfADestino%');
                            }
                        }, {
                            text: 'Dirección agencia destino',
                            onclick: function () {
                                editor.insertContent('%dirADestino%');
                            }
                        }, {
                            text: 'Observaciones',
                            onclick: function () {
                                editor.insertContent('%observaciones%');
                            }
                        }]

                });
            },
            init_instance_callback: function (editor) {
                editor.on('KeyUp', function (e) {
                    codigoHtml = e.target.innerHTML;
                    document.getElementById('nuevo_follow_up_mensaje').innerHTML = codigoHtml;
                });
                editor.on('change', function (e) {
                    codigoHtml = e.level.content;
                    document.getElementById('nuevo_follow_up_mensaje').innerHTML = codigoHtml;
                });
            }
        });








        tinymce.init({
            selector: '#nuevo_follow_up_texto_titular',
            height: 300,
            menubar: false,
            toolbar_items_size: 'small',
            plugins: [
                "link textcolor colorpicker textpattern"
            ],
            toolbar: "fontselect fontsizeselect | bold italic underline | alignleft aligncenter alignright alignjustify | forecolor backcolor",
            setup: function (ed) {
                ed.on('init', function (e) {
                    ed.execCommand("fontName", false, "Arial");
                    ed.execCommand("fontSize", false, "12pt");
                    ed.execCommand("textAlign", false, "center");
                });
            },
            init_instance_callback: function (editor) {
                editor.on('KeyUp', function (e) {
                    codigoHtmlTitular = e.target.innerHTML;
                    document.getElementById('nuevo_follow_up_titular').innerHTML = codigoHtmlTitular;
                });
                editor.on('change', function (e) {
                    codigoHtmlTitular = e.level.content;
                    document.getElementById('nuevo_follow_up_titular').innerHTML = codigoHtmlTitular;
                });
            }
        });

        //EM0002
        //Esta funcion ocultara o no el div de edicion de los campos.
        function activar_desactivar_edicion_datos_contacto(estado){
            if(estado){
                $("#div_follow_edicion_fotter_datos_contacto").show();
            }else{
                $("#div_follow_edicion_fotter_datos_contacto").hide();
                $("#nuevo_follow_up_footer_razon_social").val("");
                $("#nuevo_follow_up_footer_cif").val("");
                $("#nuevo_follow_up_footer_direccion").val("");
                $("#nuevo_follow_up_footer_codigo_postal").val("");
                $("#nuevo_follow_up_footer_poblacion").val("");
                <?php
                    $rsnombre = $_SESSION["nombreCliente"];
                    $rscp = $_SESSION["codigoPostal"];
                    $rspoblacion = $_SESSION["poblacion"];
                    $rsdireccion = $_SESSION["direccion"];
                    $rscif = $_SESSION["nifCif"];
                    $rspais = "ESPAÑA";
                ?> 
                let html = '<?php echo "Este mensaje ha sido enviado por " . $rsnombre . " | " . $rscif . " | " . $rsdireccion . " | " . $rscp . ", " . $rspoblacion . ". " . $rspais; ?>';
                $("#footer_datos_contacto").html(html);
            }
        }

            //esta funcion cambiara los datos del footer.
        function actulizaDatosFotter(){
            let razonSocial = $("#nuevo_follow_up_footer_razon_social").val();
            let cif = $("#nuevo_follow_up_footer_cif").val();
            let direccion = $("#nuevo_follow_up_footer_direccion").val();
            let codigoPostal = $("#nuevo_follow_up_footer_codigo_postal").val();
            let poblacion = $("#nuevo_follow_up_footer_poblacion").val();

            let html = `Este mensaje ha sido enviado por ${razonSocial} | ${cif} | ${direccion} | ${codigoPostal}, ${poblacion}, España.`;
            $("#footer_datos_contacto").html(html);
        }





        /**********************************************************
         *						SCROLL
         **********************************************************/

        function nuevo_followup_scroll(margen) {
            var error = "";
            if (margen == -101){
                $("#rangePicker").click();
            }

            if (margen == -201)
            {
                if ((nuevoFollowUpDesdeDia == 0 && nuevoFollowUpHastaDia != 0) || (nuevoFollowUpDesdeDia != 0 && nuevoFollowUpHastaDia == 0))
                {
                    error = "Si desea activar el follow-up en un periodo debe indicar una fecha de desde y hasta";
                }
                else
                {

                    document.getElementById("flecha_siguiente").style.display = 'none';

                    document.getElementById("boton_nuevo_follow_up_finalizar").style.display = 'block';
                    document.getElementById("boton_nuevo_follow_up_borrador").style.display = 'block';


                    if (document.getElementById('nuevo_follow_up_paso_3_menu').style.marginRight == "")
                    {
                        dibujar_redes_sociales();

                        $("#nuevo_follow_up_paso_3_menu").animate({
                            marginRight: "20px"
                        }, 500);
                    }
                }
            }

            if (error == "")
            {

                if (margen != -201)
                {
                    document.getElementById('flecha_siguiente').style.display = 'block';
                }

                $("#nuevo_follow_up_pasos").animate({
                    marginLeft: margen + "%"
                }, 500);
                
                
                $("html, body").animate({scrollTop: 0}, 500);
            }
            else
            {
                Swal.fire({
  text: error});
            }
        }


        /**********************************************************
         *						PASO 1
         **********************************************************/

        function comprobar_campos_1() {
            var nombre = document.getElementById('nuevo_followup_nombre').value;
            var asunto = document.getElementById('nuevo_followup_asunto').value;
            var remitente = document.getElementById('nuevo_followup_remitente').value;

            if (nombre.trim().length > 0 && asunto.trim().length > 0 && remitente.trim().length > 0 && estado != 0)
            {
                document.getElementById('boton_nuevo_follow_up_paso_1').disabled = false;
                document.getElementById('flecha_siguiente').style.display = 'block';
            }
            else
            {
                document.getElementById('boton_nuevo_follow_up_paso_1').disabled = true;
                document.getElementById('flecha_siguiente').style.display = 'none';
            }
        }


        function seleccionar_estado(e) {
            if (estado != 0)
            {
                document.getElementById('nuevo_followup_estado_' + estado).style.background = "";
                document.getElementById('nuevo_followup_estado_' + estado).style.color = "";
                document.getElementById('nuevo_followup_estado_' + estado).style.borderColor = "";
            }

            estado = e;

            document.getElementById('nuevo_followup_estado_' + estado).style.background = "#0d7491"
            document.getElementById('nuevo_followup_estado_' + estado).style.color = "#FFF";
            document.getElementById('nuevo_followup_estado_' + estado).style.borderColor = "#0d7491";

            comprobar_campos_1();
        }

        /**********************************************************
         *						MAPA
         **********************************************************/

        function activar(nom) {
            document.getElementById('div' + nom).style.display = 'block';
            document.getElementById('nombreProvinciaMapa').style.display = 'block';

            nom = nom.replace("_", " ");
            nom = nom.replace("Coruna", "Coruña");
            nom = nom.replace("Santa Cruz_de_Tenerife", "Santa Cruz de Tenerife");

            document.getElementById('nombreProvinciaMapa').innerHTML = nom;
        }



        function desactivar(nom) {
            var salir = false;
            var i = 0;

            while (salir == false && i < provincias.length)
            {
                if (provincias[i] == nom)
                {
                    salir = true;
                }
                i = i + 1;
            }

            if (salir == false)
            {
                document.getElementById('div' + nom).style.display = 'none';
            }

            document.getElementById('nombreProvinciaMapa').style.display = 'none';
        }




        function anadirProvincia(nom) {
            var salir = false;
            var i = 0;

            //COMPRUEBO SI LA POBLACION YA ESTA MARCADA	
            while (salir == false && i < provincias.length)
            {
                if (provincias[i] == nom)
                {
                    //SI ESTA MARCADA LA BORRO
                    salir = true;
                    provincias.splice(i, 1);

                    document.getElementById('divresumen' + nom).style.display = 'none';
                    desactivar(nom);
                }
                i = i + 1;
            }

            //SI NO ESTA MARCADA LA INSERTO AL ARRAY
            if (salir == false)
            {
                provincias.push(nom);

                var res = document.getElementById('muestraProvinciasSeleccionadas').innerHTML;

                var maximo = 15;
                var minimo = 0;
                var color = colores[Math.floor(Math.random() * (maximo - minimo) + minimo)];

                var nom = provincias[provincias.length - 1];

                var nombre = nom;
                nombre = nombre.replace("_", " ");
                nombre = nombre.replace("Coruna", "Coruña");
                nombre = nombre.replace("Santa Cruz_de_Tenerife", "Santa Cruz de Tenerife");

                res = res + '<div id="divresumen' + nom + '" class="etiqueta" style="background:#' + color + '; cursor: default;">';
                res = res + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nombre + '</div>';
                res = res + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="anadirProvincia(\'' + nom + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                res = res + '</div>';

                document.getElementById('muestraProvinciasSeleccionadas').innerHTML = res
            }
        }




        /**************************************************************
         *					CARGAR ETIQUETAS
         ***************************************************************/

        function cargar_etiquetas() {
            $.ajax({
                url: 'cargar_etiquetas.php',
                success: function (response) {
                    etiquetas = response;
                }, dataType: "json"
            });
        }




        /**************************************************************
         *					BUSCAR ETIQUETAS
         ***************************************************************/

        function buscar_etiqueta(buscar, origen) {
            var n = buscar.trim().length;

            var html = "";

            if (etiquetas.length > 0)
            {
                if (n > 0)
                {
                    for (i = 0; i < etiquetas.length; i++)
                    {
                        if (etiquetas[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                        {
                            var nombre = etiquetas[i][1];

                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_etiqueta('" + i + "', '" + origen + "')\"><div style='float: left'>" + nombre + "</div></div>"
                        }
                    }
                }
                else
                {
                    document.getElementById(origen).style.display = "none";
                }


                if (html == "")
                {
                    document.getElementById(origen).style.display = "none";
                }
                else
                {
                    document.getElementById(origen).style.display = "block";
                    document.getElementById(origen).innerHTML = html;
                }
            }
        }



        /**************************************************************
         *					CARGAR ETIQUETA EDICION ETIQUETA
         ***************************************************************/
        function cargar_etiqueta(idEtiqueta, nombre, color) {
            var etiqueta = new Array();

            etiqueta.push(idEtiqueta);
            etiqueta.push(nombre);
            etiqueta.push(color);

            nuevoFollowUpEtiquetas.push(etiqueta);

            dibujar_etiqueta("listado_nuevo_followup_etiqueta");
        }




        function cargar_etiqueta_envio(idEtiqueta, nombre, color) {
            var etiqueta = new Array();

            etiqueta.push(idEtiqueta);
            etiqueta.push(nombre);
            etiqueta.push(color);

            nuevoFollowUpEtiquetasEnvio.push(etiqueta);

            dibujar_etiqueta("listado_nuevo_followup_etiqueta_envio");
        }

        /**************************************************************
         *					SELECCIONAR ETIQUETA
         ***************************************************************/

        function seleccionar_etiqueta(buscar, origen) {
            var idEtiqueta = etiquetas[buscar][0];
            var nombre = etiquetas[buscar][1];
            var color = etiquetas[buscar][2];

            var existe = false;


            if (origen == "listado_nuevo_followup_etiqueta")
            {
                for (i = 0; i < nuevoFollowUpEtiquetas.length; i++)
                {
                    if (nuevoFollowUpEtiquetas[i][0] == idEtiqueta)
                        existe = true;
                }


                if (existe == false)
                {
                    var etiqueta = new Array();

                    etiqueta.push(idEtiqueta);
                    etiqueta.push(nombre);
                    etiqueta.push(color);

                    nuevoFollowUpEtiquetas.push(etiqueta);
                    document.getElementById('nuevo_followup_etiquetas').value = '';
                }
            }
            else if (origen == "listado_nuevo_followup_etiqueta_envio")
            {
                for (i = 0; i < nuevoFollowUpEtiquetasEnvio.length; i++)
                {
                    if (nuevoFollowUpEtiquetasEnvio[i][0] == idEtiqueta)
                        existe = true;
                }


                if (existe == false)
                {
                    var etiqueta = new Array();

                    etiqueta.push(idEtiqueta);
                    etiqueta.push(nombre);
                    etiqueta.push(color);

                    nuevoFollowUpEtiquetasEnvio.push(etiqueta);
                    document.getElementById('nuevo_followup_etiquetas_envio').value = '';
                }
            }




            buscar_etiqueta("", origen);

            dibujar_etiqueta(origen);
        }





        /**************************************************************
         *					DIBUJAR ETIQUETA
         ***************************************************************/

        function dibujar_etiqueta(origen) {
            var html = '';


            if (origen == "listado_nuevo_followup_etiqueta")
            {
                for (i = nuevoFollowUpEtiquetas.length - 1; i >= 0; i--)
                {
                    html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpEtiquetas[i][2] + '; cursor: default;">';
                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpEtiquetas[i][1] + '</div>';
                    html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_etiqueta(' + i + ', \'' + origen + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    html = html + '</div>';
                }

                document.getElementById('mostrarEtiquetas').innerHTML = html;
            }
            else if (origen == "listado_nuevo_followup_etiqueta_envio")
            {
                for (i = nuevoFollowUpEtiquetasEnvio.length - 1; i >= 0; i--)
                {
                    html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpEtiquetasEnvio[i][2] + '; cursor: default;">';
                    html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpEtiquetasEnvio[i][1] + '</div>';
                    html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_etiqueta(' + i + ', \'' + origen + '\');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                    html = html + '</div>';
                }

                document.getElementById('mostrarEtiquetasEnvio').innerHTML = html;
            }
        }



        /**************************************************************
         *					BORRAR ETIQUETA
         ***************************************************************/

        function borrar_etiqueta(num, origen) {
            if (origen == "listado_nuevo_followup_etiqueta")
            {
                nuevoFollowUpEtiquetas.splice(num, 1);
            }
            else if (origen == "listado_nuevo_followup_etiqueta_envio")
            {
                nuevoFollowUpEtiquetasEnvio.splice(num, 1);
            }

            dibujar_etiqueta(origen);
        }


        /**********************************************************
         *						PASO 3
         **********************************************************/


        /**********************************************************
         *						SCROLL MENU
         **********************************************************/

        function nuevo_followup_scroll_menu() {

            if (document.getElementById('nuevo_follow_up_paso_3_menu').style.marginRight == "" || document.getElementById('nuevo_follow_up_paso_3_menu').style.marginRight == "20px")
            {
                $("#nuevo_follow_up_paso_3_menu").animate({
                    marginRight: "-359px"
                }, 500);

                document.getElementById('flecha_menu').style.transform = "rotate(180deg)";
            }
            else
            {
                $("#nuevo_follow_up_paso_3_menu").animate({
                    marginRight: "20px"
                }, 500);

                document.getElementById('flecha_menu').style.transform = "rotate(0deg)";
            }
        }



        function activar_desactivar(tipo, estado) {
            var display = "block";

            if (estado == false)
                display = "none";

            if (tipo == "nuevo_follow_up_cabecera_todo")
            {
                if (estado == false)
                {
                    document.getElementById('nuevo_follow_up_check_logo').disabled = true;
                    document.getElementById('nuevo_follow_up_check_fondo').disabled = true;

                    document.getElementById('nuevo_follow_up_cabecera').style.display = 'none';
                    document.getElementById('nuevo_follow_up_logo_cabecera').style.display = 'none';

                    document.getElementById('nuevo_follow_up_check_logo').checked = false;
                    document.getElementById('nuevo_follow_up_check_fondo').checked = false;
                }
                else
                {
                    document.getElementById('nuevo_follow_up_check_logo').disabled = false;
                    document.getElementById('nuevo_follow_up_check_fondo').disabled = false;

                    document.getElementById('nuevo_follow_up_check_logo').checked = true;
                    document.getElementById('nuevo_follow_up_check_fondo').checked = true;

                    document.getElementById('nuevo_follow_up_cabecera').style.display = 'block';
                    document.getElementById('nuevo_follow_up_logo_cabecera').style.display = 'block';
                }


            }
            else if (tipo == "nuevo_follow_up_cabecera")
            {
                if (estado == false)
                    document.getElementById('nuevo_follow_up_logo_cabecera').style.marginTop = "0px";
                else
                    document.getElementById('nuevo_follow_up_logo_cabecera').style.marginTop = "-143px";

                document.getElementById(tipo).style.display = display;
            }
            else
            {
                document.getElementById(tipo).style.display = display;
            }
        }


        function cambio_menu(ver) {
            document.getElementById('nuevo_follow_up_menu_configuracion').style.display = "none";
            document.getElementById('nuevo_follow_up_menu_cabecera').style.display = "none";
            document.getElementById('nuevo_follow_up_menu_logo').style.display = "none";
            document.getElementById('nuevo_follow_up_menu_titular').style.display = "none";
            document.getElementById('nuevo_follow_up_menu_imagen_apertura').style.display = "none";
            document.getElementById('nuevo_follow_up_menu_mensaje').style.display = "none";
            document.getElementById('nuevo_follow_up_menu_boton').style.display = "none";
            document.getElementById('nuevo_follow_up_menu_banner').style.display = "none";
            document.getElementById('nuevo_follow_up_menu_redes_sociales').style.display = "none";
            document.getElementById('nuevo_follow_up_menu_footer_info').style.display = "none";



            if (document.getElementById('file_logo').value == '' && imagenLogoOld == '')
                document.getElementById("nuevo_follow_up_logo_cabecera").style.borderColor = '#c8c9cb';
            else
                document.getElementById("nuevo_follow_up_logo_cabecera").style.borderColor = 'transparent';



            document.getElementById('nuevo_follow_up_cabecera').style.borderColor = "#f0f0f1";
            document.getElementById('nuevo_follow_up_logo_cabecera').style.borderStyle = "dashed";
            document.getElementById('nuevo_follow_up_titular').style.borderColor = "#FFF";
            document.getElementById('nuevo_follow_up_imagen_apertura').style.borderStyle = "dashed";
            document.getElementById('nuevo_follow_up_imagen_apertura').style.borderColor = "#c8c9cb";
            document.getElementById('nuevo_follow_up_mensaje').style.borderColor = "#FFF";
            document.getElementById('nuevo_follow_up_boton').style.borderColor = "#FFF";
            document.getElementById('nuevo_follow_up_banner').style.borderStyle = "dashed";
            document.getElementById('nuevo_follow_up_banner').style.borderColor = "#c8c9cb";
            document.getElementById('nuevo_follow_up_redes_sociales').style.borderColor = document.getElementById('nuevo_follow_up_redes_sociales').style.backgroundColor;
            document.getElementById('nuevo_follow_up_footer_info').style.borderColor = document.getElementById('nuevo_follow_up_footer_info').style.backgroundColor;










            document.getElementById("nuevo_follow_up_cabecera").setAttribute("selec", "false");
            document.getElementById("nuevo_follow_up_logo_cabecera").setAttribute("selec", "false");
            document.getElementById("nuevo_follow_up_titular").setAttribute("selec", "false");
            document.getElementById("nuevo_follow_up_imagen_apertura").setAttribute("selec", "false");
            document.getElementById("nuevo_follow_up_mensaje").setAttribute("selec", "false");
            document.getElementById("nuevo_follow_up_boton").setAttribute("selec", "false");
            document.getElementById("nuevo_follow_up_banner").setAttribute("selec", "false");
            document.getElementById("nuevo_follow_up_redes_sociales").setAttribute("selec", "false");
            document.getElementById("nuevo_follow_up_footer_info").setAttribute("selec", "false");






            if (document.getElementById('file_logo').value == "" && imagenLogoOld == '')
            {
                document.getElementById('nuevo_follow_up_logo_cabecera').style.borderStyle = "dashed";
                document.getElementById('nuevo_follow_up_logo_cabecera').style.borderColor = "#c8c9cb";
            }




            if (document.getElementById('file_apertura').value == "" && imagenAperturaOld == '')
            {
                document.getElementById('nuevo_follow_up_imagen_apertura').style.borderStyle = "dashed";
                document.getElementById('nuevo_follow_up_imagen_apertura').style.borderColor = "#c8c9cb";
            }
            else
            {
                document.getElementById('nuevo_follow_up_imagen_apertura').style.borderColor = "#FFF";
            }





            if (document.getElementById('file_banner').value == "" && imagenBannerOld == '')
            {
                document.getElementById('nuevo_follow_up_banner').style.borderStyle = "dashed";
                document.getElementById('nuevo_follow_up_banner').style.borderColor = "#c8c9cb";
            }
            else
            {
                document.getElementById('nuevo_follow_up_banner').style.borderColor = "#FFF";
            }






            document.getElementById(ver).style.display = "block";







            if (ver == "nuevo_follow_up_menu_cabecera")
            {
                document.getElementById('nuevo_follow_up_cabecera').style.borderColor = "#1ac1f0";

                document.getElementById("nuevo_follow_up_cabecera").setAttribute("selec", "true");
            }
            else if (ver == "nuevo_follow_up_menu_logo")
            {
                document.getElementById('nuevo_follow_up_logo_cabecera').style.borderStyle = "solid";
                document.getElementById('nuevo_follow_up_logo_cabecera').style.borderColor = "#1ac1f0";

                document.getElementById("nuevo_follow_up_logo_cabecera").setAttribute("selec", "true");
            }
            else if (ver == "nuevo_follow_up_menu_titular")
            {
                document.getElementById('nuevo_follow_up_titular').style.borderColor = "#1ac1f0";

                document.getElementById("nuevo_follow_up_titular").setAttribute("selec", "true");
            }
            else if (ver == "nuevo_follow_up_menu_imagen_apertura")
            {
                document.getElementById('nuevo_follow_up_imagen_apertura').style.borderStyle = "solid";
                document.getElementById('nuevo_follow_up_imagen_apertura').style.borderColor = "#1ac1f0";

                document.getElementById("nuevo_follow_up_imagen_apertura").setAttribute("selec", "true");
            }
            else if (ver == "nuevo_follow_up_menu_mensaje")
            {
                document.getElementById('nuevo_follow_up_mensaje').style.borderColor = "#1ac1f0";

                document.getElementById("nuevo_follow_up_mensaje").setAttribute("selec", "true");
            }
            else if (ver == "nuevo_follow_up_menu_boton")
            {
                document.getElementById('nuevo_follow_up_boton').style.borderColor = "#1ac1f0";

                document.getElementById("nuevo_follow_up_boton").setAttribute("selec", "true");
            }
            else if (ver == "nuevo_follow_up_menu_banner")
            {
                document.getElementById('nuevo_follow_up_banner').style.borderStyle = "solid";
                document.getElementById('nuevo_follow_up_banner').style.borderColor = "#1ac1f0";

                document.getElementById("nuevo_follow_up_banner").setAttribute("selec", "true");
            }
            else if (ver == "nuevo_follow_up_menu_redes_sociales")
            {
                document.getElementById('nuevo_follow_up_redes_sociales').style.borderColor = "#1ac1f0";

                document.getElementById("nuevo_follow_up_redes_sociales").setAttribute("selec", "true");
            }
            else if (ver == "nuevo_follow_up_menu_footer_info")
            {
                document.getElementById('nuevo_follow_up_footer_info').style.borderColor = "#1ac1f0";

                document.getElementById("nuevo_follow_up_footer_info").setAttribute("selec", "true");
            }


        }




        /**********************************************************
         *						CABECERA
         **********************************************************/

        function archivo_cabecera(evt) {
            var files = evt.target.files;

            if (files.length == 1)
            {
                //Solo admitimos imágenes.
                if (files[0].type == ('image/png') || files[0].type == ('image/jpg') || files[0].type == ('image/jpeg'))
                {
                    if (files[0].size > 2000000)
                    {
                        Swal.fire({
  text: "La imagen debe de ocupar menos de 2Mb"});
                        borrar_cabecera();
                    }
                    else
                    {
                        var reader = new FileReader();

                        reader.onload = (function (theFile) {
                            return function (e) {
                                // Insertamos la imagen
                                document.getElementById("previsualizacion_cabecera").innerHTML = ['<img id="img_cabecera" src="', e.target.result, '" title="', escape(theFile.name), '"/>'].join('');

                                setTimeout(function () {

                                    var anchura = document.getElementById('img_cabecera').width;
                                    var altura = document.getElementById('img_cabecera').height;

                                    if (anchura > 1150 || altura > 180)
                                    {
                                        Swal.fire({
  text: "El tamaño de la imagen es superior al límite, 1150px x 180px"});
                                        borrar_cabecera();
                                    }
                                    else
                                    {
                                        document.getElementById("nuevo_follow_up_cabecera").style.backgroundImage = "url('" + e.target.result + "')";
                                        document.getElementById("nuevo_follow_up_cabecera").style.backgroundColor = "";

                                        var med = "width: 100%";

                                        if (anchura <= altura)
                                            med = "height: 100%";


                                        var html = ['<div style="float:left; width:93px; height:62px;"><img src="', e.target.result, '" title="', escape(theFile.name), '" style="' + med + '"/></div>'].join('');

                                        html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width: 190px; overflow: hidden;">' + files[0].name + '</div>'

                                        html = html + '<div style="float:left;">';
                                        html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="$(\'#file_cabecera\').click();"><img src="img/editar2.png" width="19" height="19" /></div>';
                                        html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="borrar_cabecera();"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                                        html = html + '</div>';

                                        html = html + '<div style="float:left; font-size:12px; margin-left:10px;">' + anchura + ' x ' + altura + ' px</div>'


                                        document.getElementById("nuevo_follow_up_div_imagen_cabecera").style.display = "none";

                                        document.getElementById("nuevo_follow_up_div_imagen_cabecera_info").innerHTML = html;
                                        document.getElementById("nuevo_follow_up_div_imagen_cabecera_info").style.display = "block";
                                    }

                                }, 500);
                            };
                        })(files[0]);

                        reader.readAsDataURL(files[0]);

                    }
                }
                else
                {
                    Swal.fire({
  text: "Solo puede seleccionar imágenes .png y .jpg"});
                    borrar_cabecera();
                }
            }
            else
            {
                borrar_cabecera();
            }
        }


        function borrar_cabecera() {
            document.getElementById('file_cabecera').value = "";
            imagenCabeceraOld = "";

            document.getElementById("nuevo_follow_up_cabecera").setAttribute("selec", "false");

            document.getElementById("nuevo_follow_up_div_imagen_cabecera").style.display = "block";
            document.getElementById("nuevo_follow_up_div_imagen_cabecera_info").style.display = "none";

            document.getElementById('nuevo_follow_up_cabecera').style.backgroundImage = "";
            document.getElementById('nuevo_follow_up_cabecera').style.backgroundColor = "#" + colorCabecera;
            document.getElementById('nuevo_follow_up_cabecera').style.borderColor = "#" + colorCabecera;
        }




        /**********************************************************
         *						LOGO
         **********************************************************/

        function archivo_logo(evt) {
            var files = evt.target.files;

            if (files.length == 1)
            {
                //Solo admitimos imágenes.
                if (files[0].type == ('image/png') || files[0].type == ('image/jpg') || files[0].type == ('image/jpeg'))
                {
                    if (files[0].size > 2000000)
                    {
                        Swal.fire({
  text: "La imagen debe de ocupar menos de 2Mb"});
                        borrar_logo();
                    }
                    else
                    {
                        var reader = new FileReader();

                        reader.onload = (function (theFile) {
                            return function (e) {
                                // Insertamos la imagen
                                document.getElementById("previsualizacion_logo").innerHTML = ['<img id="img_logo" src="', e.target.result, '" title="', escape(theFile.name), '"/>'].join('');

                                setTimeout(function () {

                                    var anchura = document.getElementById('img_logo').width;
                                    var altura = document.getElementById('img_logo').height;


                                    var proporcion = anchura - altura;
                                    var proporcionMaxima = 280 - 100;

                                    //SI PROPORCION ES MENOR A 180 EL LIMITE LO MIDE LA ALTURA, SINO LA ANCHURA

                                    if (altura > 100 || anchura > 280)
                                    {
                                        if (proporcion < proporcionMaxima)
                                        {
                                            anchura = anchura * 100 / altura;
                                            altura = 100;
                                        }
                                        else
                                        {
                                            altura = altura * 280 / anchura;
                                            anchura = 280;
                                        }
                                    }


                                    document.getElementById("nuevo_follow_up_logo_cabecera").innerHTML = ['<img src="', e.target.result, '" title="', escape(theFile.name), '" width="' + anchura + '" height="' + altura + '" />'].join('');
                                    document.getElementById("nuevo_follow_up_logo_cabecera").style.height = "";

                                    var med = "width: 100%";

                                    if (anchura <= altura)
                                        med = "height: 100%";


                                    var html = ['<div style="float:left; width:93px; height:62px;"><img src="', e.target.result, '" title="', escape(theFile.name), '" style="' + med + '"/></div>'].join('');

                                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width: 160px; overflow: hidden;">' + files[0].name + '</div>'

                                    html = html + '<div style="float:left;">';
                                    html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="abrir_link_logo();"><img src="img/link.png" width="21" height="21" /></div>';
                                    html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="$(\'#file_logo\').click();"><img src="img/editar2.png" width="19" height="19" /></div>';
                                    html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="borrar_logo();"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                                    html = html + '</div>';

                                    html = html + '<div style="float:left; font-size:12px; margin-left:10px;">' + parseInt(anchura) + ' x ' + parseInt(altura) + ' px</div>'


                                    document.getElementById("nuevo_follow_up_div_logo").style.display = "none";

                                    document.getElementById("nuevo_follow_up_div_logo_info").innerHTML = html;
                                    document.getElementById("nuevo_follow_up_div_logo_info").style.display = "block";

                                }, 500);
                            };
                        })(files[0]);

                        reader.readAsDataURL(files[0]);

                    }
                }
                else
                {
                    Swal.fire({
  text: "Solo puede seleccionar imágenes .png y .jpg"});
                    borrar_logo();
                }
            }
            else
            {
                borrar_logo();
            }
        }


        function borrar_logo() {
            document.getElementById('file_logo').value = "";
            imagenLogoOld = "";

            document.getElementById("nuevo_follow_up_logo_cabecera").setAttribute("selec", "false");

            document.getElementById("nuevo_follow_up_div_logo").style.display = "block";
            document.getElementById("nuevo_follow_up_div_logo_info").style.display = "none";

            document.getElementById("nuevo_follow_up_logo_cabecera").innerHTML = '<div style="float:left; width:100%; text-align:center; margin-top:15px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div><div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade un logo</div>'

            document.getElementById('nuevo_follow_up_logo_cabecera').style.height = "100px";
            document.getElementById('nuevo_follow_up_logo_cabecera').style.borderStyle = "dashed";
            document.getElementById("nuevo_follow_up_logo_cabecera").style.borderColor = '#c8c9cb';
        }



        function abrir_link_logo() {
            $('#sombra').fadeIn(100);
            $('#ventana_link_logo').fadeIn(300);
        }



        /**********************************************************
         *						IMAGEN APERTURA
         **********************************************************/

        function archivo_apertura(evt) {
            var files = evt.target.files;

            if (files.length == 1)
            {
                //Solo admitimos imágenes.
                if (files[0].type == ('image/png') || files[0].type == ('image/jpg') || files[0].type == ('image/jpeg'))
                {
                    if (files[0].size > 2000000)
                    {
                        Swal.fire({
  text: "La imagen debe de ocupar menos de 2Mb"});
                        borrar_imagen_apertura();
                    }
                    else
                    {
                        var reader = new FileReader();

                        reader.onload = (function (theFile) {
                            return function (e) {
                                // Insertamos la imagen
                                document.getElementById("previsualizacion_apertura").innerHTML = ['<img class="thumb" id="img_apertura" src="', e.target.result, '" title="', escape(theFile.name), '"/>'].join('');

                                setTimeout(function () {

                                    var anchura = document.getElementById('img_apertura').width;
                                    var altura = document.getElementById('img_apertura').height;


                                    var proporcion = anchura - altura;
                                    var proporcionMaxima = 680 - 280;

                                    //SI PROPORCION ES MENOR A 180 EL LIMITE LO MIDE LA ALTURA, SINO LA ANCHURA

                                    if (altura > 280 || anchura > 680)
                                    {
                                        if (proporcion < proporcionMaxima)
                                        {
                                            anchura = anchura * 280 / altura;
                                            altura = 280;
                                        }
                                        else
                                        {
                                            altura = altura * 680 / anchura;
                                            anchura = 680;
                                        }
                                    }


                                    document.getElementById("nuevo_follow_up_imagen_apertura").innerHTML = ['<img src="', e.target.result, '" title="', escape(theFile.name), '" width="' + anchura + '" height="' + altura + '" />'].join('');
                                    document.getElementById("nuevo_follow_up_imagen_apertura").style.height = "";

                                    var med = "width: 100%";

                                    if (anchura <= altura)
                                        med = "height: 100%";


                                    var html = ['<div style="float:left; width:93px; height:62px;"><img src="', e.target.result, '" title="', escape(theFile.name), '" style="' + med + '"/></div>'].join('');

                                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width: 160px; overflow: hidden;">' + files[0].name + '</div>'

                                    html = html + '<div style="float:left;">';
                                    html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="abrir_link_apertura();"><img src="img/link.png" width="21" height="21" /></div>';
                                    html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="$(\'#file_apertura\').click();"><img src="img/editar2.png" width="19" height="19" /></div>';
                                    html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="borrar_imagen_apertura();"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                                    html = html + '</div>';

                                    html = html + '<div style="float:left; font-size:12px; margin-left:10px;">' + parseInt(anchura) + ' x ' + parseInt(altura) + ' px</div>'


                                    document.getElementById("nuevo_follow_up_div_imagen_apertura").style.display = "none";

                                    document.getElementById("nuevo_follow_up_div_imagen_apertura_info").innerHTML = html;
                                    document.getElementById("nuevo_follow_up_div_imagen_apertura_info").style.display = "block";

                                }, 500);
                            };
                        })(files[0]);

                        reader.readAsDataURL(files[0]);

                    }
                }
                else
                {
                    Swal.fire({
  text: "Solo puede seleccionar imágenes .png y .jpg"});
                    borrar_imagen_apertura();
                }
            }
            else
            {
                borrar_imagen_apertura();
            }
        }


        function borrar_imagen_apertura() {
            document.getElementById('file_apertura').value = "";
            imagenAperturaOld = "";

            document.getElementById("nuevo_follow_up_imagen_apertura").setAttribute("selec", "false");

            document.getElementById("nuevo_follow_up_div_imagen_apertura").style.display = "block";
            document.getElementById("nuevo_follow_up_div_imagen_apertura_info").style.display = "none";

            document.getElementById("nuevo_follow_up_imagen_apertura").innerHTML = '<div style="float:left; width:100%; text-align:center; margin-top:95px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div><div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade una imagen</div>';

            document.getElementById('nuevo_follow_up_imagen_apertura').style.height = "280px";
            document.getElementById('nuevo_follow_up_imagen_apertura').style.borderStyle = "dashed";
            document.getElementById('nuevo_follow_up_imagen_apertura').style.borderColor = "#c8c9cb";
        }



        function abrir_link_apertura() {
            $('#sombra').fadeIn(100);
            $('#ventana_link_apertura').fadeIn(300);
        }


        /**********************************************************
         *						BANNER
         **********************************************************/

        function archivo_banner(evt) {
            var files = evt.target.files;

            if (files.length == 1)
            {
                //Solo admitimos imágenes.
                if (files[0].type == ('image/png') || files[0].type == ('image/jpg') || files[0].type == ('image/jpeg'))
                {
                    if (files[0].size > 2000000)
                    {
                        Swal.fire({
  text: "La imagen debe de ocupar menos de 2Mb"});
                        borrar_banner();
                    }
                    else
                    {
                        var reader = new FileReader();

                        reader.onload = (function (theFile) {
                            return function (e) {
                                // Insertamos la imagen
                                document.getElementById("previsualizacion_banner").innerHTML = ['<img id="img_banner" src="', e.target.result, '" title="', escape(theFile.name), '"/>'].join('');

                                setTimeout(function () {

                                    var anchura = document.getElementById('img_banner').width;
                                    var altura = document.getElementById('img_banner').height;

                                    var proporcion = anchura - altura;
                                    var proporcionMaxima = 680 - 180;

                                    //SI PROPORCION ES MENOR A 180 EL LIMITE LO MIDE LA ALTURA, SINO LA ANCHURA

                                    if (altura > 180 || anchura > 680)
                                    {
                                        if (proporcion < proporcionMaxima)
                                        {
                                            anchura = anchura * 180 / altura;
                                            altura = 180;
                                        }
                                        else
                                        {
                                            altura = altura * 680 / anchura;
                                            anchura = 680;
                                        }
                                    }


                                    document.getElementById("nuevo_follow_up_banner").innerHTML = ['<img src="', e.target.result, '" title="', escape(theFile.name), '" width="' + anchura + '" height="' + altura + '" />'].join('');
                                    document.getElementById("nuevo_follow_up_banner").style.height = "";

                                    var med = "width: 100%";

                                    if (anchura <= altura)
                                        med = "height: 100%";


                                    var html = ['<div style="float:left; width:93px; height:62px;"><img src="', e.target.result, '" title="', escape(theFile.name), '" style="' + med + '"/></div>'].join('');

                                    html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width: 160px; overflow: hidden;">' + files[0].name + '</div>'

                                    html = html + '<div style="float:left;">';
                                    html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="abrir_link_banner();"><img src="img/link.png" width="21" height="21" /></div>';
                                    html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="$(\'#file_banner\').click();"><img src="img/editar2.png" width="19" height="19" /></div>';
                                    html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="borrar_banner();"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                                    html = html + '</div>';

                                    html = html + '<div style="float:left; font-size:12px; margin-left:10px;">' + parseInt(anchura) + ' x ' + parseInt(altura) + ' px</div>'


                                    document.getElementById("nuevo_follow_up_div_banner").style.display = "none";

                                    document.getElementById("nuevo_follow_up_div_banner_info").innerHTML = html;
                                    document.getElementById("nuevo_follow_up_div_banner_info").style.display = "block";

                                }, 500);
                            };
                        })(files[0]);

                        reader.readAsDataURL(files[0]);

                    }
                }
                else
                {
                    Swal.fire({
  text: "Solo puede seleccionar imágenes .png y .jpg"});
                    borrar_banner();
                }
            }
            else
            {
                borrar_banner();
            }
        }


        function borrar_banner() {
            document.getElementById('file_banner').value = "";
            imagenBannerOld = "";

            document.getElementById("nuevo_follow_up_banner").setAttribute("selec", "false");

            document.getElementById("nuevo_follow_up_div_banner").style.display = "block";
            document.getElementById("nuevo_follow_up_div_banner_info").style.display = "none";

            document.getElementById('nuevo_follow_up_banner').innerHTML = '<div style="float:left; width:100%; text-align:center; margin-top:55px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div><div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade un banner</div>';

            document.getElementById('nuevo_follow_up_banner').style.height = "180px";
            document.getElementById('nuevo_follow_up_banner').style.borderStyle = "dashed";
            document.getElementById('nuevo_follow_up_banner').style.borderColor = "#c8c9cb";
        }



        function abrir_link_banner() {
            $('#sombra').fadeIn(100);
            $('#ventana_link_banner').fadeIn(300);
        }

        /**********************************************************
         *						FOOTER
         **********************************************************/

        function rellenar_footer() {
            var texto = document.getElementById('nuevo_follow_up_footer_texto_libre').value;
            var telf1 = document.getElementById('nuevo_follow_up_footer_telefono_1').value;
            var telf2 = document.getElementById('nuevo_follow_up_footer_telefono_2').value;
            var web = document.getElementById('nuevo_follow_up_footer_web').value;

            var html = "";

            if (texto.trim().length > 0)
                html = html + '<div style="float:left; width:100%; margin-bottom:5px;">' + texto + '</div>';

            if (telf1.trim().length > 0 && telf2.trim().length > 0)
                html = html + '<div style="float:left; width:100%; margin-bottom:5px;">' + telf1 + ' | ' + telf2 + '</div>';
            else if (telf1.trim().length > 0)
                html = html + '<div style="float:left; width:100%; margin-bottom:5px;">' + telf1 + '</div>';
            else if (telf2.trim().length > 0)
                html = html + '<div style="float:left; width:100%; margin-bottom:5px;">' + telf2 + '</div>';

            if (web.trim().length > 0)
                html = html + '<div style="float:left; width:100%; margin-bottom:5px;">' + web + '</div>';


            if (html.trim() == "")
            {
                document.getElementById('nuevo_follow_up_footer_info_preview').style.display = 'none';
            }
            else
            {
                document.getElementById('nuevo_follow_up_footer_info_preview').style.display = 'block';
                document.getElementById('nuevo_follow_up_footer_info_preview').innerHTML = html;
            }
        }







        /**********************************************************
         *						REDES SOCIALES
         **********************************************************/


        function cargar_redes_sociales() {
            $.ajax({
                url: 'cargar_redes_sociales.php',
                success: function (response) {
                    redesSociales = response;
                    mostrar_redes_sociales_anadir();

                }, dataType: "json"
            });
        }



        function mostrar_redes_sociales_anadir() {
            var html = '<div style="float:left; width:100%; font-family:\'negrita\', \'negritaIE\'; font-size:12px; margin-bottom:7px; text-align: left;">Selecciona una red social</div>';

            for (i = 0; i < redesSociales.length; i++)
            {
                var x = 0;
                var existe = false;

                while (x < nuevoFollowUpRedesSociales.length && existe == false)
                {
                    if (nuevoFollowUpRedesSociales[x][0] == redesSociales[i][0])
                    {
                        existe = true;
                    }

                    x = x + 1;
                }

                if (existe == false)
                {
                    html = html + '<img style="cursor:pointer;" onclick="anadir_red_social(\'' + redesSociales[i][0] + '\', \'\');" src="img/' + redesSociales[i][2] + '" />&nbsp;&nbsp;';
                }
            }

            document.getElementById('boton_anadir_red_social').style.display = "none";
            document.getElementById('mostrar_redes_sociales_anadir').style.display = "block";
            document.getElementById('mostrar_redes_sociales_anadir').innerHTML = html;
        }


        function anadir_red_social(id, url) {
            var red = new Array();

            red.push(id);
            red.push(url);

            nuevoFollowUpRedesSociales.push(red);

            document.getElementById('mostrar_redes_sociales_anadir').style.display = "none";

            if (nuevoFollowUpRedesSociales.length < redesSociales.length)
                document.getElementById('boton_anadir_red_social').style.display = "block";

            dibujar_redes_sociales();
        }


        function editar_red_social(num, url) {
            nuevoFollowUpRedesSociales[num][1] = url;
        }


        function borrar_red_social(num) {
            nuevoFollowUpRedesSociales.splice(num, 1);

            if (nuevoFollowUpRedesSociales.length == 0)
                mostrar_redes_sociales_anadir();

            dibujar_redes_sociales();
        }


        function subir_red_social(num) {
            var id = nuevoFollowUpRedesSociales[num][0];
            var url = nuevoFollowUpRedesSociales[num][1];

            nuevoFollowUpRedesSociales[num][0] = nuevoFollowUpRedesSociales[num - 1][0];
            nuevoFollowUpRedesSociales[num][1] = nuevoFollowUpRedesSociales[num - 1][1];

            nuevoFollowUpRedesSociales[num - 1][0] = id;
            nuevoFollowUpRedesSociales[num - 1][1] = url;

            dibujar_redes_sociales();
        }

        function bajar_red_social(num) {
            var id = nuevoFollowUpRedesSociales[num][0];
            var url = nuevoFollowUpRedesSociales[num][1];

            nuevoFollowUpRedesSociales[num][0] = nuevoFollowUpRedesSociales[num + 1][0];
            nuevoFollowUpRedesSociales[num][1] = nuevoFollowUpRedesSociales[num + 1][1];

            nuevoFollowUpRedesSociales[num + 1][0] = id;
            nuevoFollowUpRedesSociales[num + 1][1] = url;

            dibujar_redes_sociales();
        }


        function dibujar_redes_sociales() {
            var html = "";

            for (i = 0; i < nuevoFollowUpRedesSociales.length; i++)
            {
                var x = 0;
                var existe = false;

                while (x < redesSociales.length && existe == false)
                {
                    if (nuevoFollowUpRedesSociales[i][0] == redesSociales[x][0])
                    {
                        html = html + '<div style="float:left; width:100%; margin-bottom:20px;">';

                        if ((i == 0 && nuevoFollowUpRedesSociales.length == 1) || i == nuevoFollowUpRedesSociales.length - 1)
                            html = html + '<div style="float:left; margin-top: 4px;"><img src="img/flecha_abajo.png" /></div>';
                        else
                            html = html + '<div style="float:left; margin-top: 4px; cursor:pointer" onclick="bajar_red_social(' + i + ');"><img src="img/flecha_abajo2.png" /></div>';


                        if (i == 0)
                            html = html + '<div style="float:left; margin-top: 4px; margin-left:5px;"><img src="img/flecha_arriba.png" /></div>';
                        else
                            html = html + '<div style="float:left; margin-top: 4px; margin-left:5px; cursor:pointer" onclick="subir_red_social(' + i + ');"><img src="img/flecha_arriba2.png" /></div>';


                        html = html + '<div style="float:left; margin-left:15px;"><img src="img/' + redesSociales[x][2] + '" /></div>';
                        html = html + '<input class="input" type="text" name="nueva_red_social_url_' + i + '" id="nueva_red_social_url_' + i + '" placeholder="Url" style="width:202px; float:left; margin-left:15px;" value="' + nuevoFollowUpRedesSociales[i][1] + '" onblur="editar_red_social(' + i + ', this.value);"/>';
                        html = html + '<div style="float:left; margin-top: 5px; cursor:pointer; margin-left:15px;" onclick="borrar_red_social(' + i + ');"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                        html = html + '</div>';
                        existe = true;
                    }

                    x = x + 1;
                }
            }

            document.getElementById('mostrar_redes_sociales').innerHTML = html;
            preview_redes_sociales();
        }



        function preview_redes_sociales() {
            var html = "";


            for (i = 0; i < nuevoFollowUpRedesSociales.length; i++)
            {
                var x = 0;
                var existe = false;

                while (x < redesSociales.length && existe == false)
                {
                    if (nuevoFollowUpRedesSociales[i][0] == redesSociales[x][0])
                    {
                        if (colorImgRedSocial == "FFF")
                            html = html + '<img src="img/' + redesSociales[x][3] + '" />&nbsp;&nbsp;';
                        else
                            html = html + '<img src="img/' + redesSociales[x][4] + '" />&nbsp;&nbsp;';

                        existe = true;
                    }

                    x = x + 1;
                }
            }

            if (nuevoFollowUpRedesSociales.length == 0)
                html = "Añade tus redes sociales";

            document.getElementById('nuevo_follow_up_redes_sociales_preview').innerHTML = html;
        }







        /**********************************************************
         *						CALL TO ACTION
         **********************************************************/

        function editar_boton_altura(num) {
            if (num < 18)
                document.getElementById('nuevo_followup_boton_alto').value = 18;
            else if (num > 50)
                document.getElementById('nuevo_followup_boton_alto').value = 50;
            else
            {
                document.getElementById('nuevo_follow_up_boton').style.height = num + "px";

                var pad = parseInt(num * 12 / 18);

                document.getElementById('nuevo_follow_up_boton').style.paddingTop = pad + "px";

            }
        }



        function editar_texto_boton() {
            if (document.getElementById('nuevo_followup_boton_ancho_texto').checked && document.getElementById('nuevo_followup_boton_alineacion_centrado').checked)
            {
                var num = parseInt(document.getElementById('nuevo_follow_up_boton').offsetWidth) / 2;
                document.getElementById('nuevo_follow_up_boton').style.marginLeft = 'calc(50% - ' + num + 'px)'
            }
        }




        function grabar_followup(nombre, asuntoEmail, remitente, verFondo, verLogo, verTitular, verApertura, verBoton, verBanner, verRedes, logoTipoLink, logoLink, logoDestinatario, logoAsunto, logoMensaje, aperturaTipoLink, aperturaLink, aperturaDestinatario, aperturaAsunto, aperturaMensaje, botonTexto, botonTipoLink, botonLink, botonDestinatario, botonAsunto, botonMensaje, botonAltura, bannerTipoLink, bannerLink, bannerDestinatario, bannerAsunto, bannerMensaje, footerTexto, footerTelefono, footerMovil, footerWeb, borrador) {
            codigoHtml = document.getElementById('nuevo_follow_up_mensaje').innerHTML;
            codigoHtmlTitular = document.getElementById('nuevo_follow_up_titular').innerHTML;


            $('#sombra').fadeIn(100);

            var fechaInicio = "";
            var fechaFinal = "";


            if (nuevoFollowUpDesdeDia != 0)
                fechaInicio = nuevoFollowUpDesdeAno + "/" + nuevoFollowUpDesdeMes + "/" + nuevoFollowUpDesdeDia;

            if (nuevoFollowUpHastaDia != 0)
                fechaFinal = nuevoFollowUpHastaAno + "/" + nuevoFollowUpHastaMes + "/" + nuevoFollowUpHastaDia;

            var botonAncho = "pantalla";
            var botonAlineacion = "centrado";


            if (document.getElementById('nuevo_followup_boton_ancho_texto').checked)
                botonAncho = "ajustado";

            if (document.getElementById('nuevo_followup_boton_alineacion_izquierda').checked)
                botonAlineacion = "izquierda";
            else if (document.getElementById('nuevo_followup_boton_alineacion_derecha').checked)
                botonAlineacion = "derecha";


            console.log("mando datos editar followup..." + idFollowUp);
            var formulario = new FormData(document.getElementById("formulario_nuevo_follow_up"));


              //EM0002
              let razonSocial = $("#nuevo_follow_up_footer_razon_social").val();
                let cif = $("#nuevo_follow_up_footer_cif").val();
                let direccion = $("#nuevo_follow_up_footer_direccion").val();
                let codigoPostal = $("#nuevo_follow_up_footer_codigo_postal").val();
                let poblacion = $("#nuevo_follow_up_footer_poblacion").val();

            //Comprobamos que si el check esta ON este documentados los campos.
            let estadoCheck = $("#follow_modificar_datos_contacto").is(":checked");
debugger;
            if(estadoCheck && (razonSocial == "" || cif == "" || direccion == "" || codigoPostal == "" || poblacion == "")){
                Swal.fire(
                    {
                        text: "Rellena todos los campos si quieres modificar los datos de contacto en el footer del followup"
                    }
                );
                $("#sombra").hide();
                return false;
            }

            var parametros = {"razonSocial": razonSocial , "cif": cif, "codigoPostal": codigoPostal, "poblacion": poblacion, "direccion": direccion,"nombre": nombre, "asuntoEmail": asuntoEmail, "remitente": remitente, "estado": estado, "fechaInicio": fechaInicio, "fechaFinal": fechaFinal, "provincias": JSON.stringify(provincias), "etiquetas": JSON.stringify(nuevoFollowUpEtiquetas), "verFondo": verFondo, "verLogo": verLogo, "verTitular": verTitular, "verApertura": verApertura, "verBoton": verBoton, "verBanner": verBanner, "verRedes": verRedes, "colorCabecera": colorCabecera, "logoTipoLink": logoTipoLink, "logoLink": logoLink, "logoDestinatario": logoDestinatario, "logoAsunto": logoAsunto, "logoMensaje": logoMensaje, "codigoHtmlTitular": codigoHtmlTitular, "aperturaTipoLink": aperturaTipoLink, "aperturaLink": aperturaLink, "aperturaDestinatario": aperturaDestinatario, "aperturaAsunto": aperturaAsunto, "aperturaMensaje": aperturaMensaje, "codigoHtml": codigoHtml, "botonTexto": botonTexto, "botonTipoLink": botonTipoLink, "botonLink": botonLink, "botonDestinatario": botonDestinatario, "botonAsunto": botonAsunto, "botonMensaje": botonMensaje, "botonAltura": botonAltura, "botonAncho": botonAncho, "botonAlineacion": botonAlineacion, "colorBoton": colorBoton, "colorTextoBoton": colorTextoBoton, "estiloBoton": estiloBoton, "bannerTipoLink": bannerTipoLink, "bannerLink": bannerLink, "bannerDestinatario": bannerDestinatario, "bannerAsunto": bannerAsunto, "bannerMensaje": bannerMensaje, "colorImgRedSocial": colorImgRedSocial, "colorFondoRedSocial": colorFondoRedSocial, "redesSociales": JSON.stringify(nuevoFollowUpRedesSociales), "footerTexto": footerTexto, "footerTelefono": footerTelefono, "footerMovil": footerMovil, "footerWeb": footerWeb, "colorTextoFooter": colorTextoFooter, "colorFondoFooter": colorFondoFooter, "idFollowUp": idFollowUp, "paises": JSON.stringify(nuevoFollowUpPaises), "referencias": JSON.stringify(nuevoFollowUpReferencias), "departamentos": JSON.stringify(nuevoFollowUpDepartamentos), "etiquetasEnvio": JSON.stringify(nuevoFollowUpEtiquetasEnvio), "servicios": JSON.stringify(nuevoFollowUpServicios), "idTiendas": nuevoFollowUpTiendas};


            $.ajax({
                data: parametros,
                url: 'grabar_editar_followup.php',
                type: 'post',
                success: function (response) {
                    console.log("grabado con exito: " + idFollowUp);


                    $.ajax({
                        url: "grabar_editar_followup_imagenes.php?id=" + idFollowUp + "&imagenCabeceraOld=" + imagenCabeceraOld + "&imagenLogoOld=" + imagenLogoOld + "&imagenAperturaOld=" + imagenAperturaOld + "&imagenBannerOld=" + imagenBannerOld,
                        type: "post",
                        dataType: "html",
                        data: formulario,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            console.log("imagenes subidas");

                            if (borrador == true)
                            {
                                document.getElementById("ventana_evaluacion_spam").style.marginTop = "-115px";
                                document.getElementById("ventana_evaluacion_spam").style.height = "230px";

                                var mensajeError = '<div style="float:left; width:100%; text-align:center; margin-bottom:20px;"><img src="img/spam_no.png" width="71" height="66" /></div>';
                                mensajeError = mensajeError + '<div style="float:left; width:100%;">Hemos guardado tu nuevo follow up, lo encontraras en el apartado de inactivos</div>';
                                mensajeError = mensajeError + '<button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onclick="window.location.href = \'followup.php\';">Aceptar</button>';

                                document.getElementById("mensaje_spam").innerHTML = mensajeError;

                                document.getElementById("mensaje_spam_comprobando").style.display = 'none';
                                document.getElementById("mensaje_spam").style.display = 'block';

                                $('#ventana_evaluacion_spam').fadeIn(300);

                                setTimeout(function () {
                                    window.location.href = 'followup.php';
                                }, 3000);
                            }
                            else
                            {
                                puntuar_followup(idFollowUp);
                            }
                        }
                    });
                }

            });
        }



        function puntuar_followup(idFollow) {
            console.log("inicio puntuacion followup...");

            document.getElementById("ventana_evaluacion_spam").style.marginTop = "-100px";
            document.getElementById("ventana_evaluacion_spam").style.height = "200px";

            document.getElementById("mensaje_spam").style.display = 'none';
            document.getElementById("mensaje_spam_comprobando").style.display = 'block';



            $('#ventana_evaluacion_spam').fadeIn(300);

            var parametros = {"idFollow": idFollow};

            $.ajax({
                data: parametros,
                url: 'followup_puntuar.php',
                type: 'post',
                success: function (response) {
                    $("#result").html(response);
                }
            });
        }



        function atras() {
            var margen = document.getElementById("nuevo_follow_up_pasos").style.marginLeft;

            document.getElementById("boton_nuevo_follow_up_finalizar").style.display = 'none';
            document.getElementById("boton_nuevo_follow_up_borrador").style.display = 'none';

            if (margen == "" || margen == "0%")
            {
                window.location.href = 'followup.php'
                document.getElementById("flecha_siguiente").style.display = 'block';
            }
            else if (margen == "-101%")
            {
                nuevo_followup_scroll(0);
            }
            else if (margen == "-201%")
            {
                nuevo_followup_scroll(-101);
            }
        }


        function siguiente() {
            var margen = document.getElementById("nuevo_follow_up_pasos").style.marginLeft;

            if (margen == "" || margen == "0%")
            {
                nuevo_followup_scroll(-101);
            }
            else if (margen == "-101%")
            {
                nuevo_followup_scroll(-201);

                document.getElementById("flecha_siguiente").style.display = 'none';

                document.getElementById("boton_nuevo_follow_up_finalizar").style.display = 'block';
                document.getElementById("boton_nuevo_follow_up_borrador").style.display = 'block';
            }
        }







        /**************************************************************
         *				PAISES
         ***************************************************************/


        function cargarTodosPaises() {
            $.ajax({
                url: 'cargar_todos_paises.php',
                success: function (response) {
                    paises = response;
                }, dataType: "json"
            });
        }


        function buscar_pais(buscar) {
            var n = buscar.trim().length;

            var html = "";

            if (paises.length > 0)
            {
                if (n > 0)
                {
                    for (i = 0; i < paises.length; i++)
                    {
                        if (paises[i][0].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                        {
                            html = html + "<div class='seleccion_lista' onclick=\"seleccionar_pais(" + i + ")\">" + paises[i][0] + "</div>"
                        }
                    }
                } else
                {
                    document.getElementById('listado_nuevo_followup_paises').style.display = "none";
                }



                if (html == "")
                {
                    document.getElementById('listado_nuevo_followup_paises').style.display = "none";
                } else
                {
                    document.getElementById('listado_nuevo_followup_paises').style.display = "block";
                    document.getElementById('listado_nuevo_followup_paises').innerHTML = html;
                }
            }
        }





        function seleccionar_pais(num) {
            var pais = paises[num][0].toUpperCase();

            var existe = false;
            var i = 0;

            while (i < nuevoFollowUpPaises.length && existe == false)
            {
                if (pais.toUpperCase() == nuevoFollowUpPaises[i][0].toUpperCase())
                {
                    existe = true;
                }

                i = i + 1;
            }

            if (existe == false)
            {
                var p = new Array();
                var c = Math.floor(Math.random() * 15);

                p.push(pais.toUpperCase());
                p.push(colores[c]);

                nuevoFollowUpPaises.push(p);

                dibujar_paises();
            }


            document.getElementById('nuevo_followup_paises').value = "";
            document.getElementById('nuevo_followup_paises').focus();
            buscar_pais("");
        }



        function dibujar_paises() {
            var html = '';

            for (i = nuevoFollowUpPaises.length - 1; i >= 0; i--)
            {
                html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpPaises[i][1] + '; cursor: default;">';
                html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpPaises[i][0] + '</div>';
                html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_pais(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                html = html + '</div>';
            }

            document.getElementById('mostrarPaises').innerHTML = html;
        }


        function borrar_pais(num) {
            nuevoFollowUpPaises.splice(num, 1);

            dibujar_paises();
        }

        $(function() {
                
                if (nuevoFollowUpDesdeDia != 0){
                    desde = nuevoFollowUpDesdeDia + "/" + nuevoFollowUpDesdeMes + "/" + nuevoFollowUpDesdeAno;
                    hasta = nuevoFollowUpHastaDia + "/" + nuevoFollowUpHastaMes + "/" + nuevoFollowUpHastaAno;
                }else{
                    desde = moment();
                    hasta = moment();
                }

                $('input[name="fecha"]').daterangepicker({
                    opens: 'center',
                    "autoApply": true,
                    "startDate": desde,
                    "endDate": hasta,
                    locale:{
                        "format" : "DD/MM/YYYY",
                        "applyLabel" : "Seleccionar",
                        "cancelLabel" : "Cancelar",
                        "daysOfWeek": [
                            "D",
                            "L",
                            "M",
                            "M",
                            "J",
                            "V",
                            "S",
                            
                        ],
                        "monthNames": [
                            "Enero",
                            "Febrero",
                            "Marzo",
                            "Abril",
                            "Mayo",
                            "Junio",
                            "Julio",
                            "Agosto",
                            "Septiembre",
                            "Octubre",
                            "Noviembre",
                            "Diciembre"
                        ],
                        "firstDay": 1
                    }
                }, function(start, end, label) {
                    
                    desde = start.format('DD/MM/YYYY');
                    hasta = end.format('DD/MM/YYYY');
                    
                    desde = desde.split('/');
                    hasta = hasta.split('/');

                    nuevoFollowUpDesdeDia = desde[0];
                    nuevoFollowUpDesdeMes = desde[1];
                    nuevoFollowUpDesdeAno = desde[2];

                    nuevoFollowUpHastaDia = hasta[0];
                    nuevoFollowUpHastaMes = hasta[1];
                    nuevoFollowUpHastaAno = hasta[2];


                    console.log(nuevoFollowUpDesdeDia + "-" + nuevoFollowUpDesdeMes + "-" + nuevoFollowUpDesdeAno);
                    console.log(nuevoFollowUpHastaDia + "-" + nuevoFollowUpHastaMes + "-" + nuevoFollowUpHastaAno);
                });

            
            });
        </script>
    </head>

    <body>



        <!-- ANALIZANDO SPAM-->
        <div class="ventana" id="ventana_evaluacion_spam" style="width:310px; height:200px; margin-left:-155px; margin-top:-100px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Evaluación antispam</div></div>

            <div id="mensaje_spam_comprobando" style="float:left;">
                <div style="float:left; text-align:center; width:100%; margin-bottom:20px;"><img src="img/loading.gif" width="54" height="55" /></div>
                <div style="float:left;">¡Gracias!<br/>Estamos revisando que tu Follow Up cumpla con la normativa sobre política anti-spam establecida.<br/>Este proceso puede durar entre 15-20 segundos.<br/>Por favor, espera.</div>
            </div>

            <div id="mensaje_spam" style="float:left; display:none"></div>
        </div>





        <!-- LINK LOGO -->
        <div class="ventana" id="ventana_link_logo" style="width:356px; height:240px; margin-left:-178px; margin-top:-180px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Configurar o editar link</div><div class="ventana_close" onClick="$('#ventana_link_logo').fadeOut(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

            <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:7px; margin-top:25px;">Linkar a:</div>
            <select class="select" name="nuevo_follow_up_logo_link"  id="nuevo_follow_up_logo_link" style="float:left; width:356px;" onChange="if (this.value == 'web') {
                        document.getElementById('ventana_link_logo').style.height = '240px';
                        document.getElementById('nuevo_follow_up_logo_destinatario').style.display = 'none';
                        document.getElementById('nuevo_follow_up_logo_asunto').style.display = 'none';
                        document.getElementById('nuevo_follow_up_logo_mensaje').style.display = 'none';
                        document.getElementById('nuevo_follow_up_logo_url').style.display = 'block';
                    } else {
                        document.getElementById('ventana_link_logo').style.height = '410px';
                        document.getElementById('nuevo_follow_up_logo_url').style.display = 'none';
                        document.getElementById('nuevo_follow_up_logo_destinatario').style.display = 'block';
                        document.getElementById('nuevo_follow_up_logo_asunto').style.display = 'block';
                        document.getElementById('nuevo_follow_up_logo_mensaje').style.display = 'block';
                    }">
                <option <?php
                if ($linkTipoLogo == 'web')
                {
                    ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="web">Dirección web</option>
                <option <?php
                if ($linkTipoLogo == 'email')
                {
                    ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="email">Email</option>
            </select>

            <input class="input" type="text" name="nuevo_follow_up_logo_url" id="nuevo_follow_up_logo_url" placeholder="Url" value="<?php echo $linkLogo; ?>" style="width:334px; float:left; margin-top:20px;"/>

            <input class="input" type="text" name="nuevo_follow_up_logo_destinatario" id="nuevo_follow_up_logo_destinatario" placeholder="Destinatario" value="<?php echo $destinatarioLogo; ?>" style="width:334px; float:left; margin-top:20px; display:none;"/>
            <input class="input" type="text" name="nuevo_follow_up_logo_asunto" id="nuevo_follow_up_logo_asunto" placeholder="Asunto" value="<?php echo $asuntoLogo; ?>" style="width:334px; float:left; margin-top:20px; display:none;"/>
            <textarea name="nuevo_follow_up_logo_mensaje" id="nuevo_follow_up_logo_mensaje" cols="45" rows="5" placeholder="Cuerpo de texto por defecto" value="<?php echo $mensajeLogo; ?>" style="float:left; width:334px; margin-top:20px; display:none;"></textarea>

            <button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onClick="$('#ventana_link_logo').fadeOut(300);
                    $('#sombra').fadeOut(100);">Confirmar</button>
        </div>






        <!-- LINK APERTURA -->
        <div class="ventana" id="ventana_link_apertura" style="width:356px; height:240px; margin-left:-178px; margin-top:-180px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Configurar o editar link</div><div class="ventana_close" onClick="$('#ventana_link_apertura').fadeOut(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

            <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:7px; margin-top:25px;">Linkar a:</div>
            <select class="select" name="nuevo_follow_up_apertura_link"  id="nuevo_follow_up_apertura_link" style="float:left; width:356px;" onChange="if (this.value == 'web') {
                        document.getElementById('ventana_link_apertura').style.height = '240px';
                        document.getElementById('nuevo_follow_up_apertura_destinatario').style.display = 'none';
                        document.getElementById('nuevo_follow_up_apertura_asunto').style.display = 'none';
                        document.getElementById('nuevo_follow_up_apertura_mensaje').style.display = 'none';
                        document.getElementById('nuevo_follow_up_apertura_url').style.display = 'block';
                    } else {
                        document.getElementById('ventana_link_apertura').style.height = '410px';
                        document.getElementById('nuevo_follow_up_apertura_url').style.display = 'none';
                        document.getElementById('nuevo_follow_up_apertura_destinatario').style.display = 'block';
                        document.getElementById('nuevo_follow_up_apertura_asunto').style.display = 'block';
                        document.getElementById('nuevo_follow_up_apertura_mensaje').style.display = 'block';
                    }">
                <option <?php
                if ($linkTipoApertura == 'web')
                {
                    ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="web">Dirección web</option>
                <option <?php
                if ($linkTipoApertura == 'email')
                {
                    ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="email">Email</option>
            </select>

            <input class="input" type="text" name="nuevo_follow_up_apertura_url" id="nuevo_follow_up_apertura_url" placeholder="Url" value="<?php echo $linkApertura; ?>" style="width:334px; float:left; margin-top:20px;"/>

            <input class="input" type="text" name="nuevo_follow_up_apertura_destinatario" id="nuevo_follow_up_apertura_destinatario" value="<?php echo $destinatarioApertura; ?>" placeholder="Destinatario" style="width:334px; float:left; margin-top:20px; display:none;"/>
            <input class="input" type="text" name="nuevo_follow_up_apertura_asunto" id="nuevo_follow_up_apertura_asunto" placeholder="Asunto" value="<?php echo $asuntoApertura; ?>" style="width:334px; float:left; margin-top:20px; display:none;"/>
            <textarea name="nuevo_follow_up_apertura_mensaje" id="nuevo_follow_up_apertura_mensaje" cols="45" rows="5" placeholder="Cuerpo de texto por defecto" value="<?php echo $mensajeApertura; ?>" style="float:left; width:334px; margin-top:20px; display:none;"></textarea>

            <button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onClick="$('#ventana_link_apertura').fadeOut(300);
                    $('#sombra').fadeOut(100);">Confirmar</button>
        </div>





        <!-- LINK BANNER -->
        <div class="ventana" id="ventana_link_banner" style="width:356px; height:240px; margin-left:-178px; margin-top:-180px; padding:15px;">
            <div style="float:left; width:100%"><div class="ventana_titulo">Configurar o editar link</div><div class="ventana_close" onClick="$('#ventana_link_banner').fadeOut(300);
                    $('#sombra').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>

            <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; margin-bottom:7px; margin-top:25px;">Linkar a:</div>
            <select class="select" name="nuevo_follow_up_banner_link"  id="nuevo_follow_up_banner_link" style="float:left; width:356px;" onChange="if (this.value == 'web') {
                        document.getElementById('ventana_link_banner').style.height = '240px';
                        document.getElementById('nuevo_follow_up_banner_destinatario').style.display = 'none';
                        document.getElementById('nuevo_follow_up_banner_asunto').style.display = 'none';
                        document.getElementById('nuevo_follow_up_banner_mensaje').style.display = 'none';
                        document.getElementById('nuevo_follow_up_banner_url').style.display = 'block';
                    } else {
                        document.getElementById('ventana_link_banner').style.height = '410px';
                        document.getElementById('nuevo_follow_up_banner_url').style.display = 'none';
                        document.getElementById('nuevo_follow_up_banner_destinatario').style.display = 'block';
                        document.getElementById('nuevo_follow_up_banner_asunto').style.display = 'block';
                        document.getElementById('nuevo_follow_up_banner_mensaje').style.display = 'block';
                    }">
                <option <?php
                if ($linkTipoBanner == 'web')
                {
                    ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="web">Dirección web</option>
                <option <?php
                if ($linkTipoBanner == 'email')
                {
                    ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="email">Email</option>
            </select>

            <input class="input" type="text" name="nuevo_follow_up_banner_url" id="nuevo_follow_up_banner_url" placeholder="Url" value="<?php echo $linkBanner; ?>" style="width:334px; float:left; margin-top:20px;"/>

            <input class="input" type="text" name="nuevo_follow_up_banner_destinatario" id="nuevo_follow_up_banner_destinatario" placeholder="Destinatario" value="<?php echo $destinatarioBanner; ?>" style="width:334px; float:left; margin-top:20px; display:none;"/>
            <input class="input" type="text" name="nuevo_follow_up_banner_asunto" id="nuevo_follow_up_banner_asunto" placeholder="Asunto" value="<?php echo $asuntoBanner; ?>" style="width:334px; float:left; margin-top:20px; display:none;"/>
            <textarea name="nuevo_follow_up_banner_mensaje" id="nuevo_follow_up_banner_mensaje" cols="45" rows="5" placeholder="Cuerpo de texto por defecto" value="<?php echo $mensajeBanner; ?>" style="float:left; width:334px; margin-top:20px; display:none;"></textarea>

            <button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onClick="$('#ventana_link_banner').fadeOut(300);
                    $('#sombra').fadeOut(100);">Confirmar</button>
        </div>






        <div id="contenido" class="contenido">
            <div class="titulo_menu">Follow up</div>



            <div class="xl" id="div_nuevo_followup">
                <div class="titulo">
                    <div style="float:left">Editar Follow-up</div>        	
                    <div style="float:right;">
                        <div style="float:left;cursor:pointer" onClick="atras();" onMouseMove="mostrar_title('Atrás', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/flecha7.png" width="20" height="16" /></div>   
                        <div id="flecha_siguiente" style="float:left; margin-left:10px;cursor:pointer; display:none;" onClick="siguiente();" onMouseMove="mostrar_title('Siguiente', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/flecha.png" width="20" height="16" /></div>   

                        <button class="boton" id="boton_nuevo_follow_up_finalizar" style="float:left; margin-top: -20px; margin-left: 20px; display: none" onClick="grabar_followup(document.getElementById('nuevo_followup_nombre').value, document.getElementById('nuevo_followup_asunto').value, document.getElementById('nuevo_followup_remitente').value, document.getElementById('nuevo_follow_up_check_fondo').checked, document.getElementById('nuevo_follow_up_check_logo').checked, document.getElementById('nuevo_follow_up_check_titular').checked, document.getElementById('nuevo_follow_up_check_imagen_apertura').checked, document.getElementById('nuevo_follow_up_check_boton').checked, document.getElementById('nuevo_follow_up_check_banner').checked, document.getElementById('nuevo_follow_up_check_redes_sociales').checked, document.getElementById('nuevo_follow_up_logo_link').value, document.getElementById('nuevo_follow_up_logo_url').value, document.getElementById('nuevo_follow_up_logo_destinatario').value, document.getElementById('nuevo_follow_up_logo_asunto').value, document.getElementById('nuevo_follow_up_logo_mensaje').value, document.getElementById('nuevo_follow_up_apertura_link').value, document.getElementById('nuevo_follow_up_apertura_url').value, document.getElementById('nuevo_follow_up_apertura_destinatario').value, document.getElementById('nuevo_follow_up_apertura_asunto').value, document.getElementById('nuevo_follow_up_apertura_mensaje').value, document.getElementById('nuevo_follow_up_calltoaction_texto').value, document.getElementById('nuevo_follow_up_calltoaction_link').value, document.getElementById('nuevo_follow_up_calltoaction_url').value, document.getElementById('nuevo_follow_up_calltoaction_destinatario').value, document.getElementById('nuevo_follow_up_calltoaction_asunto').value, document.getElementById('nuevo_follow_up_calltoaction_mensaje').value, document.getElementById('nuevo_followup_boton_alto').value, document.getElementById('nuevo_follow_up_banner_link').value, document.getElementById('nuevo_follow_up_banner_url').value, document.getElementById('nuevo_follow_up_banner_destinatario').value, document.getElementById('nuevo_follow_up_banner_asunto').value, document.getElementById('nuevo_follow_up_banner_mensaje').value, document.getElementById('nuevo_follow_up_footer_texto_libre').value, document.getElementById('nuevo_follow_up_footer_telefono_1').value, document.getElementById('nuevo_follow_up_footer_telefono_2').value, document.getElementById('nuevo_follow_up_footer_web').value, false);">Activar</button>

                        <button class="boton" id="boton_nuevo_follow_up_borrador" style="float:left; margin-top: -20px; margin-left: 20px; display: none" onClick="grabar_followup(document.getElementById('nuevo_followup_nombre').value, document.getElementById('nuevo_followup_asunto').value, document.getElementById('nuevo_followup_remitente').value, document.getElementById('nuevo_follow_up_check_fondo').checked, document.getElementById('nuevo_follow_up_check_logo').checked, document.getElementById('nuevo_follow_up_check_titular').checked, document.getElementById('nuevo_follow_up_check_imagen_apertura').checked, document.getElementById('nuevo_follow_up_check_boton').checked, document.getElementById('nuevo_follow_up_check_banner').checked, document.getElementById('nuevo_follow_up_check_redes_sociales').checked, document.getElementById('nuevo_follow_up_logo_link').value, document.getElementById('nuevo_follow_up_logo_url').value, document.getElementById('nuevo_follow_up_logo_destinatario').value, document.getElementById('nuevo_follow_up_logo_asunto').value, document.getElementById('nuevo_follow_up_logo_mensaje').value, document.getElementById('nuevo_follow_up_apertura_link').value, document.getElementById('nuevo_follow_up_apertura_url').value, document.getElementById('nuevo_follow_up_apertura_destinatario').value, document.getElementById('nuevo_follow_up_apertura_asunto').value, document.getElementById('nuevo_follow_up_apertura_mensaje').value, document.getElementById('nuevo_follow_up_calltoaction_texto').value, document.getElementById('nuevo_follow_up_calltoaction_link').value, document.getElementById('nuevo_follow_up_calltoaction_url').value, document.getElementById('nuevo_follow_up_calltoaction_destinatario').value, document.getElementById('nuevo_follow_up_calltoaction_asunto').value, document.getElementById('nuevo_follow_up_calltoaction_mensaje').value, document.getElementById('nuevo_followup_boton_alto').value, document.getElementById('nuevo_follow_up_banner_link').value, document.getElementById('nuevo_follow_up_banner_url').value, document.getElementById('nuevo_follow_up_banner_destinatario').value, document.getElementById('nuevo_follow_up_banner_asunto').value, document.getElementById('nuevo_follow_up_banner_mensaje').value, document.getElementById('nuevo_follow_up_footer_texto_libre').value, document.getElementById('nuevo_follow_up_footer_telefono_1').value, document.getElementById('nuevo_follow_up_footer_telefono_2').value, document.getElementById('nuevo_follow_up_footer_web').value, true);">Guardar borrador</button>

                        <div style="float:left; cursor:pointer; margin-left:20px;" onClick="window.open('https://impackta.com/ayuda-followup/')" onMouseMove="mostrar_title('¿Necesitas ayuda?', event.pageY, event.pageX)" onMouseOut="ocultar_title();"><img src="img/info.png" width="20" height="20" /></div>
                    </div>


                </div>
                <div class="subrayado_titulo"></div>

                <div style="float:left; width:100%; overflow:hidden">
                    <div id="nuevo_follow_up_pasos" style="float:left; width:300%;">
                        <div style="float:left; width:33%">
                            <div id="nuevo_follow_up_paso_1" style="float:left;">
                                <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%">1. Configura tu notificación</div>
                                <input class="input" type="text" name="nuevo_followup_nombre" id="nuevo_followup_nombre" placeholder="Nombre de la campaña" style="width:calc(100% - 22px); float:left; margin-top:20px;" value="<?php echo $nombre; ?>" onKeyUp="comprobar_campos_1();"/>
                                <div style="float:left; width:100%; margin-top:5px;">Este nombre es de uso interno, no lo verá el destinatario. Ej: "Campaña Navidad".</div>

                                <input class="input" type="text" name="nuevo_followup_asunto" id="nuevo_followup_asunto" placeholder="Asunto del email" style="width:calc(100% - 22px); float:left; margin-top:20px;" value="<?php echo $asunto; ?>" onKeyUp="comprobar_campos_1();"/>
                                <div style="float:left; width:100%; margin-top:5px;">Es uno de los aspectos más importantes para que el destinatario abra tu email.</div>

                                <input class="input" type="text" name="nuevo_followup_remitente" id="nuevo_followup_remitente" placeholder="Remitente" style="width:calc(100% - 22px); float:left; margin-top:20px;" value="<?php echo $remitente; ?>" onKeyUp="comprobar_campos_1();"/>
                                <div style="float:left; width:100%; margin-top:5px;">Elije un nombre que el destinatario identifique facilmente, eso evitara que el email vaya directo a la papelera.</div>

                                <div style="float:left; width:100%; margin-top:20px;">Asigna la notificación a un estado de envío.</div>

                                <div style="width:100%; float:left;">
                                    <div style="float:left; width:462px; margin-top:10px;">
                                        <div id="nuevo_followup_estado_1" class="boton_redondeado" style="float:left; margin-right:20px;" onClick="seleccionar_estado(1);">En tránsito</div>
                                        <div id="nuevo_followup_estado_10" class="boton_redondeado" style="float:left; margin-right:20px;" onClick="seleccionar_estado(10);">En aduana</div>
                                        <div id="nuevo_followup_estado_11" class="boton_redondeado" style="float:left; margin-right:20px;" onClick="seleccionar_estado(11);">En agencia</div>
                                    </div>
                                    <div style="float:left; width:462px; margin-top:10px;">
                                        <div id="nuevo_followup_estado_2" class="boton_redondeado" style="float:left; margin-right:20px;" onClick="seleccionar_estado(2);">En reparto</div>
                                        <div id="nuevo_followup_estado_3" class="boton_redondeado" style="float:left; margin-right:20px;" onClick="seleccionar_estado(3);">Entregado</div>
                                        <div id="nuevo_followup_estado_4" class="boton_redondeado" style="float:left; margin-right:20px;" onClick="seleccionar_estado(4);">Incidencia</div>
                                    </div>
                                    <!-- AC-24/AC-29 -->
                                    <div style="float:left; width:180px; margin-top:10px;">
                                        <div id="nuevo_followup_estado_13" class="boton_redondeado" style="float:left; margin-right:20px;" onClick="seleccionar_estado(13);">Parcel Shop</div>
                                    </div>
                                </div>


                                <button class="boton" id="boton_nuevo_follow_up_paso_1" style="float:right; margin-top: 50px; margin-right:1px; margin-left:20px;" disabled="disabled" onClick="nuevo_followup_scroll(-101)">Siguiente</button>
                                <button class="boton" style="float:right; margin-top: 50px; margin-right:1px;" onClick="window.location.href = 'followup.php'">Atrás</button>
                            </div>

                            <div id="nuevo_follow_up_paso_1_img" style="float:left; width:357px; margin-left: 20px; margin-top: 65px; text-align:center"><img src="img/nuevo_followup.png" width="309" height="162" /></div>
                        </div>


                        <div style="float:left; width:33%; margin-left:1%">

                            <div style="float:left; width:600px; margin-bottom: 30px;">
                                <div style="float:left; font-size: 18px; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom: 20px;">Fechas</div>
                                <div style="float:left; width:100%">Selecciona una fecha o periodo durante el que estará activo este follow-up, sino indica un periodo estará activo indefinidamente</div>
                                <div class="rangeContainer" id="rangeContainer">
                                    <input type="text" class="input_fecha rangePicker" name="fecha" id="rangePicker" style="width:543px; float:left; margin-top: 20px; max-width: 100%;"/>
                                </div>
                                <!--<div id="nueva_followup_desde" style="float:left; width:280px; margin-top:30px;"></div>
                                <div id="nueva_followup_hasta" style="float:left; width:280px; margin-top:30px; margin-left:20px;"></div>-->
                            </div>


                            <div id="div_destino_nacional">

                                <div style="float:left; font-size: 18px; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom: 20px;">Destino nacional</div>
                                <div style="float:left; width:100%;">Selecciona las provincias donde quieres que se envíe este Follow-up, sino selecciona ninguna se enviará a todas ellas</div>

                                <div id="mapa_peninsula" style="float:left; margin-top:40px;">
                                    <div style="position:absolute; margin-top:55px; margin-left:402px; display:none;" id="divGirona"><img src="img/map/Girona.png" width="42" height="35" /></div>
                                    <div style="position:absolute; margin-top:62px; margin-left:389px; display:none;" id="divBarcelona"><img src="img/map/Barcelona.png" width="42" height="42" /></div>
                                    <div style="position:absolute; margin-top:45px; margin-left:364px; display:none;" id="divLleida"><img src="img/map/Lleida.png" width="42" height="55" /></div>
                                    <div style="position:absolute; margin-top:87px; margin-left:361px; display:none;" id="divTarragona"><img src="img/map/Tarragona.png" width="44" height="41" /></div>

                                    <div style="position:absolute; margin-top:40px; margin-left:334px; display:none;" id="divHuesca"><img src="img/map/Huesca.png" width="42" height="57" /></div>
                                    <div style="position:absolute; margin-top:45px; margin-left:296px; display:none;" id="divZaragoza"><img src="img/map/Zaragoza.png" width="71" height="68" /></div>
                                    <div style="position:absolute; margin-top:95px; margin-left:307px; display:none;" id="divTeruel"><img src="img/map/teruel.png" width="60" height="55" /></div>

                                    <div style="position:absolute; margin-top:37px; margin-left:334px; display:none;" id="divHuesca"><img src="img/map/Huesca.png" width="42" height="57" /></div>
                                    <div style="position:absolute; margin-top:45px; margin-left:296px; display:none;" id="divZaragoza"><img src="img/map/Zaragoza.png" width="71" height="68" /></div>
                                    <div style="position:absolute; margin-top:46px; margin-left:307px; display:none;" id="divTeruel"><img src="img/map/teruel.png" width="60" height="55" /></div>

                                    <div style="position:absolute; margin-top:27px; margin-left:292px; display:none;" id="divNavarra"><img src="img/map/Navarra.png" width="46" height="51" /></div>

                                    <div style="position:absolute; margin-top:24px; margin-left:286px; display:none;" id="divGuipúzcua"><img src="img/map/Guipuzcoa.png" width="29" height="22" /></div>
                                    <div style="position:absolute; margin-top:21px; margin-left:266px; display:none;" id="divVizcaya"><img src="img/map/Vizcaya.png" width="29" height="19" /></div>
                                    <div style="position:absolute; margin-top:33px; margin-left:273px; display:none;" id="divÁlava"><img src="img/map/Alava.png" width="29" height="24" /></div>

                                    <div style="position:absolute; margin-top:49px; margin-left:276px; display:none;" id="divLa_Rioja"><img src="img/map/La Rioja.png" width="38" height="29" /></div>

                                    <div style="position:absolute; margin-top:18px; margin-left:230px; display:none;" id="divCantabria"><img src="img/map/Cantabria.png" width="47" height="34" /></div>
                                    <div style="position:absolute; margin-top:14px; margin-left:170px; display:none;" id="divAsturias"><img src="img/map/Asturias.png" width="72" height="29" /></div>
                                    <div style="position:absolute; margin-top:10px; margin-left:149px; display:none;" id="divLugo"><img src="img/map/Lugo.png" width="34" height="54" /></div>
                                    <div style="position:absolute; margin-top:10px; margin-left:116px; display:none;" id="divLa_Coruna"><img src="img/map/La corunna.png" width="44" height="43" /></div>
                                    <div style="position:absolute; margin-top:43px; margin-left:125px; display:none;" id="divPontevedra"><img src="img/map/Pontevedra.png" width="29" height="37" /></div>
                                    <div style="position:absolute; margin-top:52px; margin-left:139px; display:none;" id="divOurense"><img src="img/map/Orense.png" width="46" height="27" /></div>
                                    <div style="position:absolute; margin-top:33px; margin-left:173px; display:none;" id="divLeón"><img src="img/map/Leon.png" width="66" height="41" /></div>
                                    <div style="position:absolute; margin-top:37px; margin-left:225px; display:none;" id="divPalencia"><img src="img/map/Palencia.png" width="32" height="47" /></div>
                                    <div style="position:absolute; margin-top:33px; margin-left:242px; display:none;" id="divBurgos"><img src="img/map/Burgos.png" width="41" height="61" /></div>
                                    <div style="position:absolute; margin-top:63px; margin-left:214px; display:none;" id="divValladolid"><img src="img/map/Valladolid.png" width="42" height="45" /></div>
                                    <div style="position:absolute; margin-top:65px; margin-left:174px; display:none;" id="divZamora"><img src="img/map/Zamora.png" width="48" height="40" /></div>    
                                    <div style="position:absolute; margin-top:69px; margin-left:266px; display:none;" id="divSoria"><img src="img/map/Soria.png" width="51" height="40" /></div>
                                    <div style="position:absolute; margin-top:86px; margin-left:234px; display:none;" id="divSegovia"><img src="img/map/Segovia.png" width="41" height="36" /></div>
                                    <div style="position:absolute; margin-top:102px; margin-left:240px; display:none;" id="divMadrid"><img src="img/map/Madrid.png" width="42" height="45" /></div>
                                    <div style="position:absolute; margin-top:102px; margin-left:207px; display:none;" id="divÁvila"><img src="img/map/Avila.png" width="43" height="39" /></div>
                                    <div style="position:absolute; margin-top:94px; margin-left:178px; display:none;" id="divSalamanca"><img src="img/map/Salamanca.png" width="49" height="42" /></div>

                                    <div style="position:absolute; margin-top:95px; margin-left:263px; display:none;" id="divGuadalajara"><img src="img/map/Guadalajara.png" width="54" height="44" /></div>
                                    <div style="position:absolute; margin-top:118px; margin-left:275px; display:none;" id="divCuenca"><img src="img/map/Cuenca.png" width="55" height="49" /></div>
                                    <div style="position:absolute; margin-top:124px; margin-left:159px; display:none;" id="divCáceres"><img src="img/map/Caceres.png" width="72" height="51" /></div>
                                    <div style="position:absolute; margin-top:129px; margin-left:218px; display:none;" id="divToledo"><img src="img/map/Toledo.png" width="66" height="39" /></div>
                                    <div style="position:absolute; margin-top:115px; margin-left:335px; display:none;" id="divCastellón"><img src="img/map/Castellon.png" width="36" height="43" /></div>
                                    <div style="position:absolute; margin-top:142px; margin-left:315px; display:none;" id="divValencia"><img src="img/map/Valencia.png" width="43" height="46" /></div>   


                                    <div style="position:absolute; margin-top:176px; margin-left:325px; display:none;" id="divAlicante"><img src="img/map/Alicante.png" width="40" height="43" /></div>
                                    <div style="position:absolute; margin-top:160px; margin-left:281px; display:none;" id="divAlbacete"><img src="img/map/Albaccete.png" width="54" height="51" /></div>
                                    <div style="position:absolute; margin-top:184px; margin-left:294px; display:none;" id="divMurcia"><img src="img/map/Murcia.png" width="46" height="50" /></div>
                                    <div style="position:absolute; margin-top:156px; margin-left:224px; display:none;" id="divCiudad_Real"><img src="img/map/Ciudad real.png" width="66" height="44" /></div>
                                    <div style="position:absolute; margin-top:159px; margin-left:169px; display:none;" id="divBadajoz"><img src="img/map/Badajoz.png" width="68" height="55" /></div>
                                    <div style="position:absolute; margin-top:184px; margin-left:211px; display:none;" id="divCórdoba"><img src="img/map/Cordoba.png" width="42" height="53" /></div>  

                                    <div style="position:absolute; margin-top:202px; margin-left:185px; display:none;" id="divSevilla"><img src="img/map/Sevilla.png" width="53" height="47" /></div>
                                    <div style="position:absolute; margin-top:190px; margin-left:242px; display:none;" id="divJaén"><img src="img/map/Jaen.png" width="55" height="41" /></div>
                                    <div style="position:absolute; margin-top:203px; margin-left:242px; display:none;" id="divGranada"><img src="img/map/Granada.png" width="56" height="49" /></div>
                                    <div style="position:absolute; margin-top:207px; margin-left:274px; display:none;" id="divAlmería"><img src="img/map/Almeria.png" width="43" height="48" /></div>
                                    <div style="position:absolute; margin-top:241px; margin-left:190px; display:none;" id="divCádiz"><img src="img/map/Cadiz.png" width="37" height="36" /></div>
                                    <div style="position:absolute; margin-top:231px; margin-left:212px; display:none;" id="divMálaga"><img src="img/map/malaga.png" width="49" height="35" /></div>   


                                    <div style="position:absolute; margin-top:279px; margin-left:212px; display:none;" id="divCeuta"><img src="img/map/Ceuta.png" width="12" height="13" /></div>
                                    <div style="position:absolute; margin-top:297px; margin-left:280px; display:none;" id="divMelilla"><img src="img/map/Melilla.png" width="9" height="12" /></div>
                                    <div style="position:absolute; margin-top:200px; margin-left:163px; display:none;" id="divHuelva"><img src="img/map/Huelva.png" width="37" height="49" /></div>
                                    <div style="position:absolute; margin-top:134px; margin-left:386px; display:none;" id="divBaleares"><img src="img/map/Baleares.png" width="85" height="57" /></div>               	


                                    <div style="position:absolute; margin-top:272px; margin-left:32px; display:none;" id="divSanta_Cruz_de_Tenerife"><img src="img/map/tenerife.png" width="55" height="39" /></div>
                                    <div style="position:absolute; margin-top:262px; margin-left:93px; display:none;" id="divLas_Palmas"><img src="img/map/las_palmas.png" width="66" height="47" /></div>   

                                    <div style="position:relative;">
                                        <img src="img/map/Mapa.png" width="481" height="320" border="0" usemap="#Map" />
                                        <map name="Map" id="Map">
                                            <area shape="poly" id="Girona" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="407,61,424,61,429,57,433,57,438,57,440,61,442,64,440,68,439,70,439,72,441,75,441,79,436,82,433,84,429,87,426,83,424,82,420,82,418,81,417,78,418,74,420,72,419,68,417,67,412,66,410,65" />
                                            <area shape="poly" id="Barcelona" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="427,87,421,88,410,100,404,101,399,100,391,89,391,85,393,81,397,79,399,77,399,67,401,64,408,63,412,66,418,68,418,71,418,74,417,79,420,83,424,83,427,83"/>
                                            <area shape="poly" id="Lleida" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="402,63,394,56,385,47,373,47,372,72,366,79,365,98,377,98,389,88,391,84,394,81,397,80,399,76,398,67,400,64"/>
                                            <area shape="poly" id="Tarragona" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="389,88,402,102,396,105,384,105,378,112,379,117,381,120,377,124,367,124,364,120,364,114,361,109,364,104,365,98,377,98,385,92"/>

                                            <area shape="poly" id="Huesca" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="372,47,343,47,336,41,335,75,355,94,364,94,365,79,372,72"/>
                                            <area shape="poly" id="Zaragoza" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="335,46,322,58,322,74,318,77,310,76,309,86,305,91,299,93,298,98,302,103,308,105,315,112,323,105,338,105,341,98,346,97,349,99,356,107,364,106,365,94,354,94,334,75"/>
                                            <area shape="poly" id="Teruel" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);" coords="314,113,314,122,307,128,322,141,329,144,334,147,337,147,336,142,340,137,347,131,348,122,348,117,353,116,356,118,359,120,364,119,362,112,362,107,354,106,345,97,341,98,337,105,324,105,319,107,315,111"/>

                                            <area shape="poly" id="Navarra" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="334,39,324,39,313,28,299,41,299,47,294,52,296,58,302,59,307,60,308,64,308,69,308,74,315,76,321,75,322,67,323,56,333,47,335,43"/>

                                            <area shape="poly" id="Guipúzcua" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="312,28,308,25,304,27,301,29,293,28,292,37,291,41,298,43,309,32"/>
                                            <area shape="poly" id="Vizcaya" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="267,34,280,35,285,39,291,38,292,28,288,23,283,22,274,28,270,30"/>
                                            <area shape="poly" id="Álava" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="274,36,276,40,275,44,274,47,276,51,282,51,285,53,289,55,294,55,295,51,299,47,298,42,291,38,284,38,278,35"/>

                                            <area shape="poly" id="La_Rioja" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="279,51,277,55,276,62,277,69,280,74,286,75,291,74,294,71,298,71,301,74,304,76,306,76,307,71,307,67,307,64,305,60,301,59,296,58,293,55,286,55,283,52,281,51"/>
                                            <area shape="poly" id="Cantabria" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="274,27,269,24,263,20,255,20,250,21,247,24,240,24,240,28,234,31,232,34,233,38,239,38,242,39,248,46,253,50,257,49,258,45,256,41,256,37,260,35,264,35,267,33,271,30"/>
                                            <area shape="poly" id="Asturias" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="241,23,217,24,212,21,208,16,204,16,200,20,171,19,173,36,178,40,185,41,210,40,215,36,229,35,233,32,238,30,241,28,242,25"/>
                                            <area shape="poly" id="Lugo" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="157,11,157,22,151,29,150,54,156,60,163,61,173,59,174,52,176,49,180,42,171,36,171,19,162,12"/>
                                            <area shape="poly" id="La_Coruna" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="155,12,137,27,120,28,118,29,117,34,117,39,129,52,134,47,140,47,145,45,150,45,151,29,156,24,157,16"/>
                                            <area shape="poly" id="Pontevedra" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="130,51,130,66,126,72,126,78,134,70,140,68,140,63,141,56,146,55,151,54,150,45,142,44,138,47,133,48"/>
                                            <area shape="poly" id="Ourense" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="142,57,140,68,146,75,153,76,176,76,176,73,179,69,182,66,181,60,176,54,174,57,170,61,164,62,157,60,151,56,147,55,142,56"/>
                                            <area shape="poly" id="León" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="182,67,200,67,206,71,214,71,215,66,220,64,228,63,230,60,231,48,232,41,234,39,231,35,222,35,214,35,210,40,181,40,179,44,174,51,176,55,181,58,182,62"/>
                                            <area shape="poly" id="Palencia" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="235,39,230,43,230,52,230,62,227,64,226,67,227,73,229,76,235,78,239,80,242,82,248,82,254,79,254,72,248,67,243,60,243,55,244,51,247,49,250,48,241,40,238,39"/>
                                            <area shape="poly" id="Burgos" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="273,35,260,35,255,38,257,42,258,46,256,48,253,49,249,49,244,51,243,57,244,62,251,69,253,72,254,76,253,80,251,83,252,88,258,92,262,90,266,87,271,82,279,73,277,67,277,58,277,53,278,51,274,49,274,45,276,42,275,38,273,37"/>
                                            <area shape="poly" id="Valladolid" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="215,70,219,74,219,88,219,102,223,105,234,105,237,102,239,97,242,94,248,93,252,90,251,83,250,82,243,83,241,81,238,79,234,78,230,77,227,73,226,70,226,66,223,64,219,64,215,65"/>
                                            <area shape="poly" id="Zamora" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="177,76,187,77,194,82,196,88,192,94,190,98,196,102,207,103,218,101,219,91,219,73,213,72,204,70,199,68,183,67,178,71"/>
                                            <area shape="poly" id="Soria" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="279,74,268,85,267,90,269,95,273,98,277,98,281,98,284,101,290,106,297,107,303,105,303,104,298,100,298,96,299,93,302,91,306,89,308,87,310,81,310,76,305,77,302,74,296,71,295,71,290,76,284,76,283,74"/>
                                            <area shape="poly" id="Segovia" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="253,90,248,94,241,94,239,99,237,103,236,106,240,113,245,119,248,119,250,114,260,104,265,103,272,96,267,92,267,87,260,92,256,92"/>
                                            <area shape="poly" id="Madrid" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="260,105,248,117,248,123,244,127,242,130,243,134,248,136,254,135,256,137,259,141,260,145,265,145,267,142,270,141,276,141,279,136,274,132,273,126,272,124,266,117,267,110,266,104"/>
                                            <area shape="poly" id="Ávila" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="225,106,224,114,221,119,218,121,216,124,216,127,212,128,209,129,209,133,213,137,219,138,226,139,231,137,235,132,240,131,244,127,247,123,247,120,242,117,239,111,236,107,230,106"/>
                                            <area shape="poly" id="Salamanca" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="189,96,179,105,179,134,186,134,191,129,194,126,200,129,204,132,210,130,214,126,217,122,224,115,224,107,219,103,216,102,209,104,197,103,193,101"/>
                                            <area shape="poly" id="Guadalajara" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="266,103,266,117,271,124,274,129,274,132,278,136,283,134,294,123,298,119,301,121,308,128,311,126,315,121,314,112,312,108,306,104,302,106,297,107,289,106,282,99,274,98,271,97,269,100"/>
                                            <area shape="poly" id="Cuenca" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="275,142,281,148,282,162,287,165,311,164,316,162,317,157,322,152,324,145,322,141,309,128,299,119,292,124,280,138"/>
                                            <area shape="poly" id="Cáceres" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="179,135,179,148,175,152,168,152,161,152,159,156,164,163,170,168,174,164,179,164,185,166,190,172,199,172,218,171,227,161,223,155,218,150,220,138,210,135,208,132,203,131,197,127,192,127,186,133"/>
                                            <area shape="poly" id="Toledo" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="219,140,219,150,228,161,234,157,244,157,249,158,255,166,265,165,272,160,280,160,281,150,277,144,274,141,270,141,267,143,264,146,260,145,258,141,256,136,251,135,244,135,243,133,241,130,236,132,230,137,226,139,223,139"/>
                                            <area shape="poly" id="Castellón" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="369,124,368,131,346,154,337,147,337,140,348,130,348,117,352,117,357,118,362,120,365,121"/>
                                            <area shape="poly" id="Valencia" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="323,143,324,147,322,152,320,154,316,159,316,163,322,164,325,164,326,167,326,170,324,172,324,177,329,179,331,180,334,183,339,185,344,185,349,179,351,176,347,169,347,154,338,148,330,146,327,144"/>
                                            <area shape="poly" id="Alicante" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="332,182,330,187,328,190,327,194,325,197,328,200,329,204,330,210,336,215,338,206,341,201,348,194,354,192,359,188,363,183,358,180,353,178,349,179,344,182,342,186,337,185"/>
                                            <area shape="poly" id="Albacete" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="286,165,285,169,282,175,282,178,284,182,285,183,286,187,285,191,285,192,290,193,292,196,294,198,296,208,302,202,307,198,311,197,315,197,318,191,320,186,323,186,327,188,329,189,332,184,331,180,328,178,323,177,324,173,326,169,325,165,319,164,315,163,311,166,294,166"/>
                                            <area shape="poly" id="Murcia" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="296,209,299,212,303,214,305,219,306,222,313,230,318,228,323,224,332,223,337,222,335,216,329,209,329,204,326,200,327,197,328,191,327,188,322,185,318,189,318,193,316,196,313,198,308,198,303,200,300,204"/>
                                            <area shape="poly" id="Ciudad_Real" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="229,161,232,164,233,167,233,169,230,173,228,176,228,180,227,183,225,186,230,189,237,192,240,195,244,197,248,196,264,196,269,194,271,192,277,192,284,191,285,186,285,183,282,180,281,177,282,175,284,172,285,167,283,164,280,161,279,160,273,160,270,160,268,165,262,166,258,167,252,164,249,161,245,157,234,157,231,159"/>
                                            <area shape="poly" id="Badajoz" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="171,169,172,201,177,202,181,205,184,207,189,207,192,209,196,212,200,211,201,208,203,203,206,204,211,206,213,206,215,203,215,199,214,195,222,186,227,185,229,179,230,174,234,169,232,164,228,162,222,166,214,172,189,172,186,167,182,165,176,164,173,165"/>
                                            <area shape="poly" id="Córdoba" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="213,206,215,212,214,215,213,218,214,222,218,222,224,219,225,221,227,226,229,229,233,230,234,231,239,234,243,235,247,229,250,226,247,221,243,216,244,208,246,204,243,197,231,188,224,186,219,188,214,195,215,201"/>
                                            <area shape="poly" id="Sevilla" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="197,213,194,216,188,217,186,221,189,226,191,228,190,238,191,243,197,244,201,247,205,244,209,243,223,241,228,238,234,235,234,232,229,227,224,222,219,221,215,222,213,219,214,215,215,211,209,203,202,204,201,210"/>
                                            <area shape="poly" id="Jaén" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="250,227,256,228,259,224,264,222,267,219,271,219,274,220,279,220,281,216,281,207,285,204,289,204,293,206,293,200,292,196,288,192,283,192,269,193,265,196,252,196,244,197,245,200,245,204,244,210,243,215,247,222"/>
                                            <area shape="poly" id="Granada" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="249,228,244,233,244,236,246,239,249,243,252,244,256,246,258,247,258,249,272,249,275,249,276,239,277,234,280,230,286,229,293,226,295,217,294,208,289,203,283,204,281,209,280,216,280,220,275,221,269,217,265,221,260,223,256,227,252,229"/>
                                            <area shape="poly" id="Almería" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="277,249,281,251,285,254,290,250,294,248,297,249,300,250,306,247,309,242,310,236,313,231,304,221,303,214,297,211,295,211,295,219,294,224,286,229,281,231,278,232,275,238,275,245"/>
                                            <area shape="poly" id="Cádiz" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="192,244,192,256,199,265,207,273,213,275,216,269,216,265,218,263,214,258,215,253,217,251,221,249,224,246,223,243,214,242,206,243,202,247,197,245"/>
                                            <area shape="poly" id="Málaga" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="220,263,225,259,234,259,238,256,243,250,255,250,256,247,247,241,243,237,240,234,236,233,233,235,228,237,223,240,222,244,222,248,215,251,213,255,215,259"/>
                                            <area shape="poly" id="Ceuta" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="213,283,213,288,218,290,223,290,222,285,219,280,216,281"/>
                                            <area shape="poly" id="Melilla" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="285,299,280,302,281,307,286,309,288,306,287,301"/>
                                            <area shape="poly" id="Huelva" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="164,235,164,215,169,209,171,205,171,202,177,202,182,204,185,206,189,207,192,209,195,212,197,214,193,217,188,217,187,221,187,224,190,228,191,230,191,237,191,245,182,236,175,235"/>



                                            <area shape="poly" id="Baleares" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="393,190,391,186,391,184,387,181,386,178,389,174,393,172,397,172,398,175,397,180,396,182,397,187,396,190"/>
                                            <area shape="poly" id="Baleares" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="412,153,426,138,431,136,434,136,436,139,435,143,433,146,435,150,437,152,442,150,443,148,448,149,450,153,448,157,440,165,435,167,428,164,426,159,424,157,418,157,415,160,412,157"/>
                                            <area shape="poly" id="Baleares" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="455,147,460,150,465,151,469,149,467,143,464,140,459,138,455,139,452,142"/>


                                            <area shape="poly" id="Santa_Cruz_de_Tenerife" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="33,305,37,302,40,302,42,303,43,307,40,309,35,310"/>
                                            <area shape="poly" id="Santa_Cruz_de_Tenerife" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="37,278,37,284,40,287,44,287,47,285,47,279,46,275,43,273,39,274"/>
                                            <area shape="poly" id="Santa_Cruz_de_Tenerife" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="56,296,59,300,61,297,61,294,57,292"/>
                                            <area shape="poly" id="Santa_Cruz_de_Tenerife" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="65,289,71,287,75,284,77,281,82,280,85,283,85,286,82,291,80,293,79,296,74,300,69,299,66,295"/>
                                            <area shape="poly" id="Las_Palmas" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="93,301,94,297,101,295,105,293,109,296,110,300,109,305,105,307,98,307,93,305"/>
                                            <area shape="poly" id="Las_Palmas" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="128,289,132,285,138,283,142,278,146,277,149,278,149,283,144,288,138,294,132,295,127,292"/>
                                            <area shape="poly" id="Las_Palmas" onmouseover="activar(this.id);" onmouseout="desactivar(this.id);" onclick="anadirProvincia(this.id);"  coords="145,275,144,269,148,265,152,263,156,264,157,269,155,273,149,276"/>
                                        </map>
                                    </div>

                                    <div id="nombreProvinciaMapa" style="float:right; width:160px; background:#1ac1f0; color:#FFF; padding:5px; margin-top: -31px; display:none; text-align:center"></div>
                                </div> 


                                <div id="provincias_seleccionadas" style="float:left; width: 100%;">
                                    <div style='float:left; text-decoration:underline; margin-top: 40px; width: 100%;'>Solo a envíos en las provincias:</div>
                                    <div id="muestraProvinciasSeleccionadas" style="float: left; width: 100%; margin-top:20px;"></div>
                                </div>

                            </div>


                            <div id="div_destino_internacional">
                                <div style="float:left; font-size: 18px; font-family:'negrita', 'negritaIE'; width:100%;">Destino internacional</div>
                                <div style="float:left; width:100%; margin-top:20px;">Indica a que paises deseas enciar tu Follow Up.</div>

                                <div style="float:left; width:100%;">
                                    <input class="input_buscar" type="text" name="nuevo_followup_paises" id="nuevo_followup_paises" placeholder="País" style="width:calc(100% - 22px); float:left; margin-top:20px" onkeyup="buscar_pais(this.value)"/>
                                    <div id="listado_nuevo_followup_paises" class="listado_busquedas" style="float:left; width: 388px;; margin-top: 50px;"></div>
                                </div>

                                <div id="mostrarPaises" style="float: left; width: 100%; margin-top:20px;"></div>

                            </div>


                            <div style="float:left; font-size: 18px; font-family:'negrita', 'negritaIE'; width:100%;">Otros filtros</div>


                            <div style="float: left; width: 100%">
                                <div style="float: left; width: calc(50% - 10px);">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a albaranes con referencia</div>
                                    <div style="float:left; width:100%;">
                                        <input class="input_buscar" type="text" name="nuevo_followup_referencia" id="nuevo_followup_referencia" placeholder="Referencia" style="width:calc(100% - 22px); float:left; margin-top:20px" 
                                               onKeyUp="if (event.keyCode == 13) {
                                                           buscar_referencia(this.value)
                                                       }"/>
                                    </div>	

                                    <div id="mostrarReferencias" style="float: left; width: 100%; margin-top:20px;"></div>	
                                </div>


                                <div style="float: left; width: calc(50% - 10px); margin-left: 20px;">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a albaranes con departamento</div>
                                    <div style="float:left; width:100%;">
                                        <input class="input_buscar" type="text" name="nuevo_followup_departamento" id="nuevo_followup_departamento" placeholder="Departamento" style="width:calc(100% - 22px); float:left; margin-top:20px" onkeyup="buscar_departamento(this.value)"/>
                                        <div id="listado_nuevo_followup_departamento" class="listado_busquedas" style="float:left; margin-top: 50px; max-height:180px; overflow:auto;"></div>
                                    </div>

                                    <div id="mostrarDepartamentos" style="float: left; width: 100%; margin-top:20px;"></div>	
                                </div>
                            </div>




                            <div style="float: left; width: 100%">
                                <div style="float: left; width: calc(50% - 10px);">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a contactos que contengan:</div>

                                    <div style="float:left; width:100%;">
                                        <input class="input_buscar" type="text" name="nuevo_followup_etiquetas" id="nuevo_followup_etiquetas" placeholder="Tags" style="width:calc(100% - 22px); float:left; margin-top:20px" onkeyup="buscar_etiqueta(this.value, 'listado_nuevo_followup_etiqueta')"/>
                                        <div id="listado_nuevo_followup_etiqueta" class="listado_busquedas" style="float:left; margin-top: 50px;"></div>
                                    </div>

                                    <div id="mostrarEtiquetas" style="float: left; width: 100%; margin-top:20px;"></div>
                                </div>


                                <div style="float: left; width: calc(50% - 10px); margin-left: 20px;">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a envíos que contengan:</div>

                                    <div style="float:left; width:100%;">
                                        <input class="input_buscar" type="text" name="nuevo_followup_etiquetas_envio" id="nuevo_followup_etiquetas_envio" placeholder="Tags" style="width:calc(100% - 22px); float:left; margin-top:20px" onkeyup="buscar_etiqueta(this.value, 'listado_nuevo_followup_etiqueta_envio')"/>
                                        <div id="listado_nuevo_followup_etiqueta_envio" class="listado_busquedas" style="float:left;  margin-top: 50px;"></div>
                                    </div>

                                    <div id="mostrarEtiquetasEnvio" style="float: left; width: 100%; margin-top:20px;"></div>
                                </div>
                            </div>





                            <div style="float: left; width: 100%">
                                <div style="float: left; width: calc(50% - 10px);">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a envíos que contengan los siguientes tipos de servicio:</div>

                                    <div style="float:left; width:100%;">
                                        <select class="select" name="nuevo_followup_servicios" id="nuevo_followup_servicios" style="float:left; width:100%; margin-top:20px" onchange="buscar_servicio(this.value)">
                                            <option style="background:#1ac1f0; color:#FFF" value="0">Tipo de servicio</option>
                                            <?php
                                            $servicios = $_SESSION["servicios"];

                                            for ($i = 0; $i < count($servicios); $i++)
                                            {
                                                ?><option style="background:#1ac1f0; color:#FFF" value="<?php echo $servicios[$i][0]; ?>"><?php echo $servicios[$i][1]; ?></option><?php
                                            }
                                            ?>
                                                
                                            <option style="background:#1ac1f0; color:#FFF" value="3300">EUROSMALL PARCEL</option>
                                            <option style="background:#1ac1f0; color:#FFF" value="3400">EUROPARCEL</option>   
                                            
                                        </select>
                                    </div>

                                    <div id="mostrarServicios" style="float: left; width: 100%; margin-top:20px;"></div>
                                </div>
                                <!-- AC-24/AC-30 -->
                                <div style="float: left; width: calc(50% - 10px); margin-left: 20px;">
                                    <div style="float:left; width:100%; margin-top:37px;">Enviar sólo a envíos que sean de las siguientes tiendas:</div>
                                    <div style="float:left; width:100%;">
                                        <select class="select" name="nuevo_followup_tienda_ecommerce" id="nuevo_followup_tienda_ecommerce" style="float:left; width:100%; margin-top:20px" onchange="buscarTienda(this.value)">
                                            <option style="background:#1ac1f0; color:#FFF" value="0"><img src="img/nueva_imagen.png">Lista de tiendas</option>
                                            <?php
                                            $tiendas = $_SESSION["ecommerce"];
                                            ?>
                                                <script>
                                                    tiendas = [];
                                                </script>
                                            <?php
                                            foreach ($tiendas as $key => $value) {
                                                foreach ($value as $keyV => $valueV) {
                                                    ?>
                                                        <option style="background:#1ac1f0; color:#FFF" class="selectBlanco" data-icon="img/<?=$key?>_mini.png" idTienda="<?=$keyV?>" value="<?=$keyV?>"><?=$tiendas[$key][$keyV]['nombre']?></option>
                                                        <script>
                                                            var t = {};
                                                            t.nombre = "<?=$tiendas[$key][$keyV]['nombre']?>";
                                                            t.id = "<?=$keyV?>";
                                                            t.tipoTienda =  "<?=$key?>";
                                                            tiendas.push(t);
                                                        </script>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div id="mostrarTiendaEcommerce" style="float: left; width: 100%; margin-top:20px;"></div>
                                </div>

                            </div>




                            <button class="boton" style="float:right; margin-top: 50px; margin-right:1px; margin-left:20px;" onclick="nuevo_followup_scroll(-201)">Siguiente</button>
                            <button class="boton" style="float:right; margin-top: 50px; margin-right:1px;" onclick="nuevo_followup_scroll(0)">Atrás</button>


                        </div>













                        <div style="float:left; width:33%">
                            <div id="nuevo_follow_up_paso_3" style="float:left;">
                                <div selec="false" id="nuevo_follow_up_cabecera" style="width:100%; height:180px; float:left; cursor:pointer; background:#f0f0f1; border: 2px solid #f0f0f1; background-repeat:no-repeat; background-size:100% auto;" 
                                     onmouseover="document.getElementById(this.id).style.borderColor = '#1ac1f0';" onMouseOut="if (document.getElementById(this.id).getAttribute('selec') == 'false') {
                                                 document.getElementById(this.id).style.borderColor = '#f0f0f1';
                                             }" 
                                     onclick="cambio_menu('nuevo_follow_up_menu_cabecera');">                        	
                                </div>


                                <div selec="false" id="nuevo_follow_up_logo_cabecera" style="width:280px; height: 100px; margin-top: -143px; margin-left:calc(50% - 140px); border: 2px dashed #c8c9cb; float:left; text-align: center; cursor:pointer;" 
                                     onmouseover="document.getElementById(this.id).style.borderColor = '#1ac1f0';
                                             document.getElementById(this.id).style.borderStyle = 'solid';" 
                                     onmouseout="if (document.getElementById(this.id).getAttribute('selec') == 'false') {
                                                 if (document.getElementById('file_logo').value == '' && imagenLogoOld == '') {
                                                     document.getElementById(this.id).style.borderColor = '#c8c9cb';
                                                 } else {
                                                     document.getElementById(this.id).style.borderColor = 'transparent';
                                                 }
                                                 document.getElementById(this.id).style.borderStyle = 'dashed';
                                             }"
                                     onclick="cambio_menu('nuevo_follow_up_menu_logo');">
                                    <div style="float:left; width:100%; text-align:center; margin-top:15px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div>
                                    <div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade un logo</div>
                                </div>


                                <div style="float:left; width:100%; margin-top:20px;">
                                    <div selec="false" id="nuevo_follow_up_titular" style="float:left; width:680px; font-size:12pt; margin-left:calc(50% - 340px); cursor:pointer; border:2px solid #FFF; font-family:Arial, Helvetica, sans-serif;" 
                                         onmouseover="document.getElementById(this.id).style.borderColor = '#1ac1f0';" onMouseOut="if (document.getElementById(this.id).getAttribute('selec') == 'false') {
                                                     document.getElementById(this.id).style.borderColor = '#FFF';
                                                 }" 
                                         onclick="cambio_menu('nuevo_follow_up_menu_titular');"><?php echo $titular; ?></div>
                                </div>

                                <div style="float:left; width:100%; margin-top: 20px;">
                                    <div selec="false" id="nuevo_follow_up_imagen_apertura" style="width:680px; height: 280px;  margin-left:calc(50% - 340px); border: 2px dashed #c8c9cb; float:left; text-align: center; cursor:pointer;" 
                                         onmouseover="document.getElementById(this.id).style.borderColor = '#1ac1f0';
                                                 document.getElementById(this.id).style.borderStyle = 'solid';" 
                                         onmouseout="if (document.getElementById(this.id).getAttribute('selec') == 'false') {
                                                     if (document.getElementById('file_apertura').value == '' && imagenAperturaOld == '') {
                                                         document.getElementById(this.id).style.borderColor = '#c8c9cb';
                                                     } else {
                                                         document.getElementById(this.id).style.borderColor = '#FFF';
                                                     }
                                                     document.getElementById(this.id).style.borderStyle = 'dashed';
                                                 }"
                                         onclick="cambio_menu('nuevo_follow_up_menu_imagen_apertura');">
                                        <div style="float:left; width:100%; text-align:center; margin-top:95px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div>
                                        <div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade una imagen</div>
                                    </div>
                                </div>

                                <div style="float:left; width:100%; margin-top:20px;">
                                    <div selec="false" id="nuevo_follow_up_mensaje" style="float:left; width:680px; margin-left:calc(50% - 340px); cursor:pointer; border:2px solid #FFF; font-family:Arial, Helvetica, sans-serif; font-size:12pt" 
                                         onmouseover="document.getElementById(this.id).style.borderColor = '#1ac1f0';" onMouseOut="if (document.getElementById(this.id).getAttribute('selec') == 'false') {
                                                     document.getElementById(this.id).style.borderColor = '#FFF';
                                                 }"  
                                         onclick="cambio_menu('nuevo_follow_up_menu_mensaje');"><?php echo $texto; ?></div>
                                </div>

                                <div style="float:left; width:100%; margin-top:40px;">
                                    <div style="width:680px; margin-left:calc(50% - 340px); float:left;">
                                        <div selec="false" id="nuevo_follow_up_boton" style="float:left; margin-left:calc(50% - 58px); cursor:pointer; padding: 5px; border: 2px solid #FFF; background:#50e3c2; color:#FFF; text-align:center; padding-left:15px; padding-right:15px; padding-top:10px; padding-bottom:10px; height:18px;" 
                                             onmouseover="document.getElementById(this.id).style.borderColor = '#1ac1f0';
                                                     document.getElementById(this.id).style.borderStyle = 'solid';" 
                                             onmouseout="if (document.getElementById(this.id).getAttribute('selec') == 'false') {
                                                         document.getElementById(this.id).style.borderColor = '#FFF';
                                                     }"
                                             onclick="cambio_menu('nuevo_follow_up_menu_boton');"><?php echo $textoBoton; ?></div>
                                    </div>
                                </div>

                                <div style="float:left; width:100%; margin-top: 40px;">
                                    <div selec="false" id="nuevo_follow_up_banner" style="width:680px; height: 180px;  margin-left:calc(50% - 340px); border: 2px dashed #c8c9cb; float:left; text-align: center; cursor:pointer;" 
                                         onmouseover="document.getElementById(this.id).style.borderColor = '#1ac1f0';
                                                 document.getElementById(this.id).style.borderStyle = 'solid';" 
                                         onmouseout="if (document.getElementById(this.id).getAttribute('selec') == 'false') {
                                                     if (document.getElementById('file_banner').value == '' && imagenBannerOld == '') {
                                                         document.getElementById(this.id).style.borderColor = '#c8c9cb';
                                                     } else {
                                                         document.getElementById(this.id).style.borderColor = '#FFF';
                                                     }
                                                     document.getElementById(this.id).style.borderStyle = 'dashed';
                                                 }"
                                         onclick="cambio_menu('nuevo_follow_up_menu_banner');">
                                        <div style="float:left; width:100%; text-align:center; margin-top:55px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div>
                                        <div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade un banner</div>
                                    </div>
                                </div>

                                <div selec="false" id="nuevo_follow_up_redes_sociales" style="float:left; width:100%; cursor:pointer; background:#222; border: 2px solid #222;" 
                                     onmouseover="document.getElementById(this.id).style.borderColor = '#1ac1f0';" onMouseOut="if (document.getElementById(this.id).getAttribute('selec') == 'false') {
                                                 document.getElementById(this.id).style.borderColor = document.getElementById(this.id).style.backgroundColor;
                                             }"  
                                     onclick="cambio_menu('nuevo_follow_up_menu_redes_sociales');">
                                    <div id="nuevo_follow_up_redes_sociales_preview" style="width:400px; margin-left:calc(50% - 200px); float:left; text-align: center; margin-top:20px; margin-bottom:10px; color:#FFF;">Añade tus redes sociales</div>
                                </div>   

                                <div selec="false" id="nuevo_follow_up_footer_info" style="float:left; width:100%; cursor:pointer; background:#222; border: 2px solid #222; color:#FFF;" 
                                     onmouseover="document.getElementById(this.id).style.borderColor = '#1ac1f0';" onMouseOut="if (document.getElementById(this.id).getAttribute('selec') == 'false') {
                                                 document.getElementById(this.id).style.borderColor = document.getElementById(this.id).style.backgroundColor;
                                             }" onClick="cambio_menu('nuevo_follow_up_menu_footer_info');">   
                                    <div id="nuevo_follow_up_footer_info_preview" style="width:400px; margin-left:calc(50% - 200px); float:left;  text-align: center; cursor:pointer; margin-top:20px; margin-bottom:20px; display:none"></div>

                                    <div style="width:100%; float:left; text-align: center; cursor:pointer; margin-top:20px; margin-bottom:20px;">                            
                                        <?php
                                        $fotterPersonalizado = false;
                                        if($razonSocial != ""){
                                            $fotterPersonalizado = true;
                                            ?>
                                            <div id="footer_datos_contacto" style="float:left; width:100%;"><?php echo "Este mensaje ha sido enviado por " . $razonSocial . " | " . $cif . " | " . $direccion . " | " . $codigoPostal . ", " . $poblacion . " ,España"; ?></div>   

                                            <?php
                                        }else{
                                            $rsnombre = $_SESSION["nombreCliente"];
                                            $rscp = $_SESSION["codigoPostal"];
                                            $rspoblacion = $_SESSION["poblacion"];
                                            $rsdireccion = $_SESSION["direccion"];
                                            $rscif = $_SESSION["nifCif"];
                                            $rspais = "ESPAÑA";
                                        
                                            ?>
                                            <div id="footer_datos_contacto" style="float:left; width:100%;"><?php echo "Este mensaje ha sido enviado por " . $rsnombre . " | " . $rscif . " | " . $rsdireccion . " | " . $rscp . ", " . $rspoblacion . ". " . $rspais; ?></div>   
                                            <?php    
                                        }
                                            ?>


                                        <div style="float:left; width:100%; margin-top:20px;">¿No te interesa seguir recibiendo estos mails?</div>
                                        <div style="float:left; width:100%; margin-top:5px;">Puedes darte de baja en este enlace</div>                       
                                    </div>
                                </div>

                            </div>

















                            <div id="nuevo_follow_up_paso_3_menu">
                                <div id="nuevo_follow_up_paso_3_menu_flecha" onClick="nuevo_followup_scroll_menu();"><img id="flecha_menu" src="img/flecha6.png" width="10" height="15" /></div>

                                <div id="nuevo_follow_up_menu_configuracion" style="float:left; background:#FFF; width:100%; padding: 10px;">
                                    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:20px;">3. Diseña la notificación</div>

                                    <div class="onoffswitch">
                                        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="nuevo_follow_up_check_cabecera" <?php
                                        if ($verFondo == 1 || $verLogo == 1)
                                        {
                                            ?> checked <?php } ?> onChange="activar_desactivar('nuevo_follow_up_cabecera_todo', this.checked);">
                                            <label class="onoffswitch-label" for="nuevo_follow_up_check_cabecera">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                    </div>

                                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px; width:300px; margin-bottom: 15px;">Cabecera</div>



                                    <div class="onoffswitch" style="margin-left: 50px;">
                                        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="nuevo_follow_up_check_logo" <?php
                                        if ($verLogo == 1)
                                        {
                                            ?> checked <?php } ?> onChange="activar_desactivar('nuevo_follow_up_logo_cabecera', this.checked);">
                                            <label class="onoffswitch-label" for="nuevo_follow_up_check_logo">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                    </div>

                                    <div style="float:left; margin-top: 3px; margin-left:10px; width:250px; margin-bottom: 15px;">Logo</div>



                                    <div class="onoffswitch" style="margin-left: 50px;">
                                        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="nuevo_follow_up_check_fondo" <?php
                                        if ($verFondo == 1)
                                        {
                                            ?> checked <?php } ?> onChange="activar_desactivar('nuevo_follow_up_cabecera', this.checked);">
                                            <label class="onoffswitch-label" for="nuevo_follow_up_check_fondo">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                    </div>

                                    <div style="float:left; margin-top: 3px; margin-left:10px; width:250px; margin-bottom: 20px;">Fondo</div>



                                    <div class="onoffswitch">
                                        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="nuevo_follow_up_check_titular" <?php
                                        if ($verTitular == 1)
                                        {
                                            ?> checked <?php } ?> onChange="activar_desactivar('nuevo_follow_up_titular', this.checked);">
                                            <label class="onoffswitch-label" for="nuevo_follow_up_check_titular">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                    </div>

                                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px; width:300px; margin-bottom: 20px;">Titular</div>



                                    <div class="onoffswitch">
                                        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="nuevo_follow_up_check_imagen_apertura" <?php
                                        if ($verApertura == 1)
                                        {
                                            ?> checked <?php } ?> onChange="activar_desactivar('nuevo_follow_up_imagen_apertura', this.checked);">
                                            <label class="onoffswitch-label" for="nuevo_follow_up_check_imagen_apertura">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                    </div>

                                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px; width:300px; margin-bottom: 20px;">Imagen de apertura</div>



                                    <div class="onoffswitch">
                                        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="nuevo_follow_up_check_boton" <?php
                                        if ($verBoton == 1)
                                        {
                                            ?> checked <?php } ?> onChange="activar_desactivar('nuevo_follow_up_boton', this.checked);">
                                            <label class="onoffswitch-label" for="nuevo_follow_up_check_boton">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                    </div>

                                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px; width:300px; margin-bottom: 20px;">Call to action</div>



                                    <div class="onoffswitch">
                                        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="nuevo_follow_up_check_banner" <?php
                                        if ($verBanner == 1)
                                        {
                                            ?> checked <?php } ?> onChange="activar_desactivar('nuevo_follow_up_banner', this.checked);">
                                            <label class="onoffswitch-label" for="nuevo_follow_up_check_banner">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                    </div>

                                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px; width:300px; margin-bottom: 20px;">Banner</div>



                                    <div class="onoffswitch">
                                        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="nuevo_follow_up_check_redes_sociales" <?php
                                        if ($verRedes == 1)
                                        {
                                            ?> checked <?php } ?> onChange="activar_desactivar('nuevo_follow_up_redes_sociales', this.checked);">
                                            <label class="onoffswitch-label" for="nuevo_follow_up_check_redes_sociales">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                    </div>

                                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 3px; margin-left:10px; width:300px; margin-bottom: 20px;">Redes sociales</div>
                                </div>









                                <div id="nuevo_follow_up_menu_cabecera" style="float:left; display:none; background:#FFF; width:100%; padding: 10px;">
                                    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:20px">Cabecera</div>

                                    <div style="float:left; width:100%; margin-bottom:20px;">
                                        <div style="float:left; cursor:pointer" onClick="$('#submenu_cabecera').animate({marginLeft: '0%'}, 500);
                                                document.getElementById('boton_color_cabecera_texto').style.color = '#1ac1f0';
                                                document.getElementById('boton_color_cabecera_texto').style.textDecoration = 'underline';
                                                document.getElementById('boton_imagen_cabecera_texto').style.color = '';
                                                document.getElementById('boton_imagen_cabecera_texto').style.textDecoration = '';
                                                document.getElementById('boton_color_cabecera_logo').innerHTML = '<img src=\'img/estilo2.png\' width=\'24\' height=\'24\' />';
                                                document.getElementById('boton_imagen_cabecera_logo').innerHTML = '<img src=\'img/imagen.png\' width=\'20\' height=\'25\' />';">
                                            <div id="boton_color_cabecera_logo" style="float:left;"><img src="img/estilo2.png" width="24" height="24" /></div>
                                            <div id="boton_color_cabecera_texto" style="float:left; margin-top: 5px; margin-left: 15px; text-decoration:underline; color:#1ac1f0">Color</div>
                                        </div>
                                        <div style="float:left; margin-left:40px; cursor:pointer"  onclick="$('#submenu_cabecera').animate({marginLeft: '-100%'}, 500);
                                                document.getElementById('boton_color_cabecera_texto').style.color = '';
                                                document.getElementById('boton_color_cabecera_texto').style.textDecoration = '';
                                                document.getElementById('boton_imagen_cabecera_texto').style.color = '#1ac1f0';
                                                document.getElementById('boton_imagen_cabecera_texto').style.textDecoration = 'underline';
                                                document.getElementById('boton_color_cabecera_logo').innerHTML = '<img src=\'img/estilo.png\' width=\'24\' height=\'24\' />';
                                                document.getElementById('boton_imagen_cabecera_logo').innerHTML = '<img src=\'img/imagen2.png\' width=\'20\' height=\'25\' />';">
                                            <div id="boton_imagen_cabecera_logo" style="float:left;"><img src="img/imagen.png" width="20" height="25" /></div>
                                            <div id="boton_imagen_cabecera_texto" style="float:left; margin-top: 5px; margin-left: 15px;">Imagen</div>
                                        </div>
                                    </div>

                                    <div style="float:left; width:100%; overflow:hidden">
                                        <div id="submenu_cabecera" style="float:left; width:200%;">
                                            <div style="float:left; width:50%">
                                                <div id="colorpickerHolder_cabecera"></div>
                                            </div>

                                            <div style="float:left; width:50%;">
                                                <div id="nuevo_follow_up_div_imagen_cabecera" style="width:98%; height: 120px; border: 2px dashed #c8c9cb; float:left; text-align: center; cursor:pointer;" onClick="$('#file_cabecera').click();">
                                                    <div style="float:left; width:100%; text-align:center; margin-top:25px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div>
                                                    <div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade una imagen</div>
                                                </div>

                                                <div id="nuevo_follow_up_div_imagen_cabecera_info" style="float:left; width:100%; display:none"> </div>                            
                                            </div>
                                        </div>
                                    </div>

                                    <button class="boton" style="float:right; margin-top: 30px;" onClick="cambio_menu('nuevo_follow_up_menu_configuracion');">Cerrar</button>
                                    <div class="subrayado_titulo subrayado_menu_followup"></div>
                                </div>







                                <div id="nuevo_follow_up_menu_logo" style="float:left; display:none; background:#FFF; width:100%; padding: 10px;">
                                    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:20px">Logo</div>

                                    <div id="nuevo_follow_up_div_logo" style="width:100%; height: 120px; border: 2px dashed #c8c9cb; float:left; text-align: center; cursor:pointer;" onClick="$('#file_logo').click();">
                                        <div style="float:left; width:100%; text-align:center; margin-top:25px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div>
                                        <div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade un logo</div>
                                    </div>

                                    <div id="nuevo_follow_up_div_logo_info" style="float:left; width:100%; display:none"> </div>

                                    <button class="boton" style="float:right; margin-top: 30px;" onClick="cambio_menu('nuevo_follow_up_menu_configuracion');">Cerrar</button>
                                    <div class="subrayado_titulo subrayado_menu_followup"></div>
                                </div>






                                <div id="nuevo_follow_up_menu_titular" style="float:left; display:none; background:#FFF; width:100%; padding: 10px;">
                                    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:20px">Titular</div>

                                    <textarea id="nuevo_follow_up_texto_titular" style="width:357; float:left"><?php echo $titular; ?></textarea>

                                    <div style="width: 100%; background: #FFF; height: 40px; float: left; margin-top: -35px; position: absolute;"></div>

                                    <button class="boton" style="float:right; margin-top: 30px;" onClick="cambio_menu('nuevo_follow_up_menu_configuracion');">Cerrar</button>
                                    <div class="subrayado_titulo subrayado_menu_followup"></div>
                                </div>







                                <div id="nuevo_follow_up_menu_imagen_apertura" style="float:left; display:none; background:#FFF; width:100%; padding: 10px;">
                                    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:20px">Imagen de apertura</div>

                                    <div id="nuevo_follow_up_div_imagen_apertura" style="width:100%; height: 120px; border: 2px dashed #c8c9cb; float:left; text-align: center; cursor:pointer;" onClick="$('#file_apertura').click();">
                                        <div style="float:left; width:100%; text-align:center; margin-top:25px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div>
                                        <div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade una imagen</div>
                                    </div>

                                    <div id="nuevo_follow_up_div_imagen_apertura_info" style="float:left; width:100%; display:none"> </div>

                                    <button class="boton" style="float:right; margin-top: 30px;" onClick="cambio_menu('nuevo_follow_up_menu_configuracion');">Cerrar</button>
                                    <div class="subrayado_titulo subrayado_menu_followup"></div>
                                </div>









                                <div id="nuevo_follow_up_menu_mensaje" style="float:left; display:none; background:#FFF; width:100%; padding: 10px;">
                                    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:20px">Cuerpo del mensaje</div>

                                    <textarea id="nuevo_follow_up_texto" style="width:357; float:left"><?php echo $texto; ?></textarea>

                                    <div style="width: 100%; background: #FFF; height: 40px; float: left; margin-top: -35px; position: absolute;"></div>

                                    <button class="boton" style="float:right; margin-top: 10px;" onClick="cambio_menu('nuevo_follow_up_menu_configuracion');">Cerrar</button>
                                    <div class="subrayado_titulo subrayado_menu_followup"></div>
                                </div>







                                <div id="nuevo_follow_up_menu_boton" style="float:left; display:none; background:#FFF; width:100%; padding: 10px;">
                                    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:20px">Call to action</div>


                                    <div style="float:left; width:100%; margin-bottom:20px;">
                                        <div style="float:left; cursor:pointer;" onClick="$('#submenu_call_to_action').animate({marginLeft: '0%'}, 500);
                                                document.getElementById('boton_contenido_calltoaction_texto').style.color = '#1ac1f0';
                                                document.getElementById('boton_contenido_calltoaction_texto').style.textDecoration = 'underline';
                                                document.getElementById('boton_estilo_calltoaction_texto').style.color = '';
                                                document.getElementById('boton_estilo_calltoaction_texto').style.textDecoration = '';
                                                document.getElementById('boton_contenido_calltoaction_logo').innerHTML = '<img src=\'img/contenido2.png\' width=\'20\' height=\'20\' />';
                                                document.getElementById('boton_estilo_calltoaction_logo').innerHTML = '<img src=\'img/estilo.png\' width=\'24\' height=\'24\' />';">
                                            <div id="boton_contenido_calltoaction_logo" style="float:left; margin-top: 4px;"><img src="img/contenido2.png" width="20" height="20" /></div>
                                            <div id="boton_contenido_calltoaction_texto" style="float:left; margin-top: 5px; margin-left: 15px; text-decoration:underline; color:#1ac1f0">Contenido</div>
                                        </div>
                                        <div style="float:left; cursor:pointer; margin-left:40px;"  onclick="$('#submenu_call_to_action').animate({marginLeft: '-100%'}, 500);
                                                document.getElementById('boton_estilo_calltoaction_texto').style.color = '#1ac1f0';
                                                document.getElementById('boton_estilo_calltoaction_texto').style.textDecoration = 'underline';
                                                document.getElementById('boton_contenido_calltoaction_texto').style.color = '';
                                                document.getElementById('boton_contenido_calltoaction_texto').style.textDecoration = '';
                                                document.getElementById('boton_contenido_calltoaction_logo').innerHTML = '<img src=\'img/contenido.png\' width=\'20\' height=\'20\' />';
                                                document.getElementById('boton_estilo_calltoaction_logo').innerHTML = '<img src=\'img/estilo2.png\' width=\'24\' height=\'24\' />';">
                                            <div id="boton_estilo_calltoaction_logo" style="float:left;"><img src="img/estilo.png" width="24" height="24" /></div>
                                            <div id="boton_estilo_calltoaction_texto" style="float:left; margin-top: 5px; margin-left: 15px;">Estilo</div>
                                        </div>
                                    </div>



                                    <div style="float:left; width:100%; overflow:hidden">
                                        <div id="submenu_call_to_action" style="float:left; width:200%;">
                                            <div style="float:left; width:50%">
                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px;">Texto del botón</div>
                                                <input class="input" type="text" name="nuevo_follow_up_calltoaction_texto" id="nuevo_follow_up_calltoaction_texto" placeholder="Call to action" value="<?php echo $textoBoton; ?>" style="width:334px; float:left;" onKeyUp="document.getElementById('nuevo_follow_up_boton').innerHTML = this.value;
                                                        editar_texto_boton();"/>

                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px; margin-top:25px;">Linkar a:</div>
                                                <select class="select" name="nuevo_follow_up_calltoaction_link"  id="nuevo_follow_up_calltoaction_link" style="float:left; width:356px;" onChange="if (this.value == 'web') {
                                                            document.getElementById('nuevo_follow_up_calltoaction_destinatario').style.display = 'none';
                                                            document.getElementById('nuevo_follow_up_calltoaction_asunto').style.display = 'none';
                                                            document.getElementById('nuevo_follow_up_calltoaction_mensaje').style.display = 'none';
                                                            document.getElementById('nuevo_follow_up_calltoaction_url').style.display = 'block';
                                                        } else {
                                                            document.getElementById('nuevo_follow_up_calltoaction_url').style.display = 'none';
                                                            document.getElementById('nuevo_follow_up_calltoaction_destinatario').style.display = 'block';
                                                            document.getElementById('nuevo_follow_up_calltoaction_asunto').style.display = 'block';
                                                            document.getElementById('nuevo_follow_up_calltoaction_mensaje').style.display = 'block';
                                                        }">
                                                    <option <?php
                                                    if ($linkTipoBoton == 'web')
                                                    {
                                                        ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="web">Dirección web</option>
                                                    <option <?php
                                                    if ($linkTipoBoton == 'email')
                                                    {
                                                        ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="email">Email</option>
                                                </select>

                                                <input class="input" type="text" name="nuevo_follow_up_calltoaction_url" id="nuevo_follow_up_calltoaction_url" placeholder="Url" value="<?php echo $linkBoton; ?>" style="width:334px; float:left; margin-top:20px;"/>

                                                <input class="input" type="text" name="nuevo_follow_up_calltoaction_destinatario" id="nuevo_follow_up_calltoaction_destinatario" placeholder="Destinatario" value="<?php echo $destinatarioBoton; ?>" style="width:334px; float:left; margin-top:20px; display:none;"/>
                                                <input class="input" type="text" name="nuevo_follow_up_calltoaction_asunto" id="nuevo_follow_up_calltoaction_asunto" placeholder="Asunto" value="<?php echo $asuntoBoton; ?>" style="width:334px; float:left; margin-top:20px; display:none;"/>
                                                <textarea name="nuevo_follow_up_calltoaction_mensaje" id="nuevo_follow_up_calltoaction_mensaje" cols="45" rows="5" placeholder="Cuerpo de texto por defecto" style="float:left; width:334px; margin-top:20px; display:none;"><?php echo $mensajeBoton; ?></textarea>
                                            </div>

                                            <div style="float:left; width:50%;">
                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px;">Estilo del botón</div>

                                                <div id="estilo_boton_rectangular" style="float:left; font-size:12px; border: 1px solid #949599; color:#FFF; background:#949599; padding-left:10px; padding-right:10px; cursor:pointer;" onClick="estiloBoton = 'rectangular';
                                                        document.getElementById('nuevo_follow_up_boton').style.borderRadius = '';
                                                        document.getElementById('estilo_boton_redondeado').style.background = '#FFF';
                                                        document.getElementById('estilo_boton_rectangular').style.background = '#949599';
                                                        document.getElementById('estilo_boton_redondeado').style.color = '#949599';
                                                        document.getElementById('estilo_boton_rectangular').style.color = '#FFF';">Botón</div>

                                                <div id="estilo_boton_redondeado" style="float:left; font-size:12px; border: 1px solid #949599; color:#949599; padding-left:10px; padding-right:10px; margin-left:15px; cursor:pointer; -moz-border-radius: 25px; -webkit-border-radius: 25px; border-radius: 25px;" onClick="estiloBoton = 'redondeado';
                                                        document.getElementById('nuevo_follow_up_boton').style.borderRadius = '25px';
                                                        document.getElementById('estilo_boton_rectangular').style.background = '#FFF';
                                                        document.getElementById('estilo_boton_redondeado').style.background = '#949599';
                                                        document.getElementById('estilo_boton_rectangular').style.color = '#949599';
                                                        document.getElementById('estilo_boton_redondeado').style.color = '#FFF';">Botón</div>

                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px; margin-top:35px">Color del botón</div>
                                                <div id="colorpickerHolder_boton"></div>

                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px; margin-top:25px;">Color del texto</div>
                                                <div id="colorpickerHolder_texto_boton"></div>

                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px; margin-top:25px;">Tamaño</div>
                                                <div style="float:left; width:100%;">
                                                    <div style="float:left; margin-top: 6px;">Alto:</div>
                                                    <div style="float:left;">
                                                        <input class="input solo_numeros" type="number" name="nuevo_followup_boton_alto" id="nuevo_followup_boton_alto" min="18" max="50" style="width:50px; margin-left: 35px; float:left;" value="18" onChange="editar_boton_altura(this.value)" onBlur="editar_boton_altura(this.value)"/>       
                                                    </div>
                                                </div>

                                                <div style="float:left; width:100%; margin-top:13px;">
                                                    <div style="float:left; margin-top:2px;">Ancho:</div>
                                                    <div style="float:left;">
                                                        <input type="radio" id="nuevo_followup_boton_ancho_texto" name="nuevo_followup_boton_ancho" value="ajustado" onClick="document.getElementById('nuevo_follow_up_boton').style.width = '';
                                                                editar_texto_boton();" <?php
                                                               if ($anchoBoton != "pantalla")
                                                               {
                                                                   ?> checked <?php } ?> ><label style="margin-left:20px;"  for="nuevo_followup_boton_ancho_texto">Ajustado al texto</label>
                                                            <input type="radio" id="nuevo_followup_boton_ancho_pantalla" name="nuevo_followup_boton_ancho" value="completa" onClick="document.getElementById('nuevo_followup_boton_alineacion_centrado').click();
                                                                    document.getElementById('nuevo_follow_up_boton').style.width = '653px';
                                                                    document.getElementById('nuevo_follow_up_boton').style.marginLeft = '';" <?php
                                                                   if ($anchoBoton == "pantalla")
                                                                   {
                                                                       ?> checked <?php } ?>><label style="margin-left:20px;" for="nuevo_followup_boton_ancho_pantalla">Pantalla completa</label>
                                                                </div>
                                                                </div>

                                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px; margin-top:25px;">Alineación</div>
                                                                <div style="float:left; margin-top:10px;">
                                                                    <input type="radio" id="nuevo_followup_boton_alineacion_izquierda" name="nuevo_followup_boton_alineacion" value="izquierda" onClick="document.getElementById('nuevo_followup_boton_ancho_texto').click();
                                                                            document.getElementById('nuevo_follow_up_boton').style.marginLeft = '';
                                                                            document.getElementById('nuevo_follow_up_boton').style.cssFloat = 'left';
                                                                            document.getElementById('nuevo_follow_up_boton').style.width = '';" <?php
                                                                           if ($alineacionBoton == "izquierda")
                                                                           {
                                                                               ?> checked <?php } ?>><label for="nuevo_followup_boton_alineacion_izquierda">Izquierda</label>
                                                                        <input type="radio" id="nuevo_followup_boton_alineacion_centrado" name="nuevo_followup_boton_alineacion" value="centrado" onClick="document.getElementById('nuevo_follow_up_boton').style.cssFloat = 'left';
                                                                                editar_texto_boton();" <?php
                                                                               if ($alineacionBoton == "centrado")
                                                                               {
                                                                                   ?> checked <?php } ?>><label style="margin-left:20px;" for="nuevo_followup_boton_alineacion_centrado">Centrado</label>
                                                                            <input type="radio" id="nuevo_followup_boton_alineacion_derecha" name="nuevo_followup_boton_alineacion" value="derecha" onClick="document.getElementById('nuevo_followup_boton_ancho_texto').click();
                                                                                    document.getElementById('nuevo_follow_up_boton').style.marginLeft = '';
                                                                                    document.getElementById('nuevo_follow_up_boton').style.cssFloat = 'right';
                                                                                    document.getElementById('nuevo_follow_up_boton').style.width = '';" <?php
                                                                                   if ($alineacionBoton == "derecha")
                                                                                   {
                                                                                       ?> checked <?php } ?>><label style="margin-left:20px;" for="nuevo_followup_boton_alineacion_derecha">Derecha</label>
                                                                                </div>

                                                                                </div>
                                                                                </div>
                                                                                </div>


                                                                                <button class="boton" style="float:right; margin-top: 30px;" onClick="cambio_menu('nuevo_follow_up_menu_configuracion');">Cerrar</button>
                                                                                <div class="subrayado_titulo subrayado_menu_followup"></div>
                                                                                </div>










                                                                                <div id="nuevo_follow_up_menu_banner" style="float:left; display:none; background:#FFF; width:100%; padding: 10px;">
                                                                                    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:20px">Banner</div>

                                                                                    <div id="nuevo_follow_up_div_banner" style="width:100%; height: 120px; border: 2px dashed #c8c9cb; float:left; text-align: center; cursor:pointer;" onClick="$('#file_banner').click();">
                                                                                        <div style="float:left; width:100%; text-align:center; margin-top:25px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div>
                                                                                        <div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade un banner</div>
                                                                                    </div>

                                                                                    <div id="nuevo_follow_up_div_banner_info" style="float:left; width:100%; display:none"> </div>

                                                                                    <button class="boton" style="float:right; margin-top: 30px;" onClick="cambio_menu('nuevo_follow_up_menu_configuracion');">Cerrar</button>
                                                                                    <div class="subrayado_titulo subrayado_menu_followup"></div>
                                                                                </div>











                                                                                <div id="nuevo_follow_up_menu_redes_sociales" style="float:left; display:none; background:#FFF; width:100%; padding: 10px;">
                                                                                    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:20px">Redes sociales</div>



                                                                                    <div style="float:left; width:100%; margin-bottom:20px;">
                                                                                        <div style="float:left; cursor:pointer;" onClick="$('#submenu_redes_sociales').animate({marginLeft: '0%'}, 500);
                                                                                                document.getElementById('boton_contenido_redessociales_texto').style.color = '#1ac1f0';
                                                                                                document.getElementById('boton_contenido_redessociales_texto').style.textDecoration = 'underline';
                                                                                                document.getElementById('boton_estilo_redessociales_texto').style.color = '';
                                                                                                document.getElementById('boton_estilo_redessociales_texto').style.textDecoration = '';
                                                                                                document.getElementById('boton_contenido_redessociales_logo').innerHTML = '<img src=\'img/contenido2.png\' width=\'20\' height=\'20\' />';
                                                                                                document.getElementById('boton_estilo_redessociales_logo').innerHTML = '<img src=\'img/estilo.png\' width=\'24\' height=\'24\' />';">
                                                                                            <div id="boton_contenido_redessociales_logo" style="float:left; margin-top: 4px;"><img src="img/contenido2.png" width="20" height="20" /></div>
                                                                                            <div id="boton_contenido_redessociales_texto" style="float:left; margin-top: 5px; margin-left: 15px; text-decoration:underline; color:#1ac1f0">Contenido</div>
                                                                                        </div>
                                                                                        <div style="float:left; cursor:pointer; margin-left:40px;"  onclick="$('#submenu_redes_sociales').animate({marginLeft: '-100%'}, 500);
                                                                                                document.getElementById('boton_estilo_redessociales_texto').style.color = '#1ac1f0';
                                                                                                document.getElementById('boton_estilo_redessociales_texto').style.textDecoration = 'underline';
                                                                                                document.getElementById('boton_contenido_redessociales_texto').style.color = '';
                                                                                                document.getElementById('boton_contenido_redessociales_texto').style.textDecoration = '';
                                                                                                document.getElementById('boton_contenido_redessociales_logo').innerHTML = '<img src=\'img/contenido.png\' width=\'20\' height=\'20\' />';
                                                                                                document.getElementById('boton_estilo_redessociales_logo').innerHTML = '<img src=\'img/estilo2.png\' width=\'24\' height=\'24\' />';">
                                                                                            <div id="boton_estilo_redessociales_logo" style="float:left;"><img src="img/estilo.png" width="24" height="24" /></div>
                                                                                            <div id="boton_estilo_redessociales_texto" style="float:left; margin-top: 5px; margin-left: 15px;">Estilo</div>
                                                                                        </div>
                                                                                    </div>



                                                                                    <div style="float:left; width:100%; overflow:hidden">
                                                                                        <div id="submenu_redes_sociales" style="float:left; width:200%;">
                                                                                            <div style="float:left; width:50%">
                                                                                                <div id="mostrar_redes_sociales" style="float:left; width:100%; margin-bottom:10px;"></div>

                                                                                                <div id="mostrar_redes_sociales_anadir" style="float:left; width:100%; text-align:center;"></div>

                                                                                                <button id="boton_anadir_red_social" class="boton" style="float:left; margin-left:110px; margin-top: 20px; display:none" onClick="mostrar_redes_sociales_anadir();">Añadir otra</button>                               
                                                                                            </div>

                                                                                            <div style="float:left; width:50%;">
                                                                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px;">Color</div>
                                                                                                <div style="float:left; width:100%">
                                                                                                    <div id="color_imagen_redes_sociales_blanco" style="float:left; height: 40px; width: 40px; border: 2px solid #1ac1f0; background-color: #FFFFFF; cursor:pointer" onClick="colorImgRedSocial = 'FFF';
                                                                                                            document.getElementById('color_imagen_redes_sociales_blanco').style.borderColor = '#1ac1f0';
                                                                                                            document.getElementById('color_imagen_redes_sociales_negro').style.borderColor = '#000';
                                                                                                            preview_redes_sociales();">&nbsp;</div>
                                                                                                    <div id="color_imagen_redes_sociales_negro" style="float:left; height: 40px; width: 40px; border: 2px solid #000; background-color: #000; cursor:pointer; margin-left:20px;" onClick="colorImgRedSocial = '000';
                                                                                                            document.getElementById('color_imagen_redes_sociales_blanco').style.borderColor = '#A9A9AB';
                                                                                                            document.getElementById('color_imagen_redes_sociales_negro').style.borderColor = '#1ac1f0';
                                                                                                            preview_redes_sociales();">&nbsp;</div>
                                                                                                </div>

                                                                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px; margin-top:25px;">Color de fondo</div>
                                                                                                <div id="colorpickerHolder_redes_sociales"></div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>


                                                                                    <button class="boton" style="float:right; margin-top: 30px;" onClick="cambio_menu('nuevo_follow_up_menu_configuracion');">Cerrar</button>
                                                                                    <div class="subrayado_titulo subrayado_menu_followup"></div>
                                                                                </div>









                                                                                <div id="nuevo_follow_up_menu_footer_info" style="float:left; display:none; background:#FFF; width:100%; padding: 10px;">
                                                                                    <div style="float:left; font-family:'negrita', 'negritaIE'; width:100%; margin-bottom:20px">Footer</div>

                                                                                    <div style="float:left; width:100%; margin-bottom:20px;">
                                                                                        <div style="float:left; cursor:pointer;" onClick="$('#submenu_footer').animate({marginLeft: '0%'}, 500);
                                                                                                document.getElementById('boton_contenido_footer_texto').style.color = '#1ac1f0';
                                                                                                document.getElementById('boton_contenido_footer_texto').style.textDecoration = 'underline';
                                                                                                document.getElementById('boton_estilo_footer_texto').style.color = '';
                                                                                                document.getElementById('boton_estilo_footer_texto').style.textDecoration = '';
                                                                                                document.getElementById('boton_contenido_footer_logo').innerHTML = '<img src=\'img/contenido2.png\' width=\'20\' height=\'20\' />';
                                                                                                document.getElementById('boton_estilo_footer_logo').innerHTML = '<img src=\'img/estilo.png\' width=\'24\' height=\'24\' />';">
                                                                                            <div id="boton_contenido_footer_logo" style="float:left; margin-top: 4px;"><img src="img/contenido2.png" width="20" height="20" /></div>
                                                                                            <div id="boton_contenido_footer_texto" style="float:left; margin-top: 5px; margin-left: 15px; text-decoration:underline; color:#1ac1f0">Contenido</div>
                                                                                        </div>
                                                                                        <div style="float:left; cursor:pointer; margin-left:40px;"  onclick="$('#submenu_footer').animate({marginLeft: '-100%'}, 500);
                                                                                                document.getElementById('boton_estilo_footer_texto').style.color = '#1ac1f0';
                                                                                                document.getElementById('boton_estilo_footer_texto').style.textDecoration = 'underline';
                                                                                                document.getElementById('boton_contenido_footer_texto').style.color = '';
                                                                                                document.getElementById('boton_contenido_footer_texto').style.textDecoration = '';
                                                                                                document.getElementById('boton_contenido_footer_logo').innerHTML = '<img src=\'img/contenido.png\' width=\'20\' height=\'20\' />';
                                                                                                document.getElementById('boton_estilo_footer_logo').innerHTML = '<img src=\'img/estilo2.png\' width=\'24\' height=\'24\' />';">
                                                                                            <div id="boton_estilo_footer_logo" style="float:left;"><img src="img/estilo.png" width="24" height="24" /></div>
                                                                                            <div id="boton_estilo_footer_texto" style="float:left; margin-top: 5px; margin-left: 15px;">Estilo</div>
                                                                                        </div>
                                                                                    </div>



                                                                                    <div style="float:left; width:100%; overflow:hidden">
                                                                                        <div id="submenu_footer" style="float:left; width:200%;">
                                                                                            <div style="float:left; width:50%">                                                                        
                                                                                                <input class="input" type="text" name="nuevo_follow_up_footer_texto_libre" id="nuevo_follow_up_footer_texto_libre" placeholder="Texto libre" onKeyUp="rellenar_footer();" value="<?php echo $textoFooter; ?>" style="width:calc(100% - 22px); float:left;"/>

                                                                                                <input class="input" type="text" name="nuevo_follow_up_footer_telefono_1" id="nuevo_follow_up_footer_telefono_1" placeholder="Teléfono 1" onKeyUp="rellenar_footer();" value="<?php echo $telefonoFooter; ?>" style="width:146px; float:left; margin-top:20px;"/>
                                                                                                <input class="input" type="text" name="nuevo_follow_up_footer_telefono_2" id="nuevo_follow_up_footer_telefono_2" placeholder="Teléfono 2" onKeyUp="rellenar_footer();" value="<?php echo $telefono2Footer; ?>" style="width:146px; float:left; margin-left:20px; margin-top:20px;"/>

                                                                                                <input class="input" type="text" name="nuevo_follow_up_footer_web" id="nuevo_follow_up_footer_web" placeholder="Web" onKeyUp="rellenar_footer();" value="<?php echo $webFooter; ?>" style="width:calc(100% - 22px); float:left; margin-top:20px;"/>

                                                                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px; margin-top:25px;">Aviso legal</div>
                                                                                                <div style="float:left; width:100%;">Impackta añade automáticamente tus datos de contacto en el bloque del footer. La información de contacto es imprescindible para cumplir con las leyes anti-SPAM.</div>
                                                                                                <div style="float:left; width:100%; margin-top: 5px;"><a href="https://impackta.com/ayuda-followup/" target="_blank">Requisitos para todas las Campañas con Follow Up de Impackta.</a></div>
                                                                                            </div>

                                                                                            <div style="float:left; width:50%;">
                                                                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px;">Color del texto</div>
                                                                                                <div style="float:left; width:100%">
                                                                                                    <div id="color_texto_footer_blanco" style="float:left; height: 40px; width: 40px; border: 2px solid #1ac1f0; background-color: #FFFFFF; cursor:pointer" onClick="colorTextoFooter = 'FFF';
                                                                                                            document.getElementById('nuevo_follow_up_footer_info').style.color = '#FFF';
                                                                                                            document.getElementById('color_texto_footer_blanco').style.borderColor = '#1ac1f0';
                                                                                                            document.getElementById('color_texto_footer_negro').style.borderColor = '#000';">&nbsp;</div>
                                                                                                    <div id="color_texto_footer_negro" style="float:left; height: 40px; width: 40px; border: 2px solid #000; background-color: #000; cursor:pointer; margin-left:20px;" onClick="colorTextoFooter = '000';
                                                                                                            document.getElementById('nuevo_follow_up_footer_info').style.color = '#000';
                                                                                                            document.getElementById('color_texto_footer_blanco').style.borderColor = '#A9A9AB';
                                                                                                            document.getElementById('color_texto_footer_negro').style.borderColor = '#1ac1f0';">&nbsp;</div>
                                                                                                </div>

                                                                                                <div style="float:left; width:100%; font-family:'negrita', 'negritaIE'; font-size:12px; margin-bottom:7px; margin-top:25px;">Color de fondo</div>
                                                                                                <div id="colorpickerHolder_footer"></div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="onoffswitch" style="margin-top:15px">
                                                                                        <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" id="follow_modificar_datos_contacto" onchange= "activar_desactivar_edicion_datos_contacto(this.checked);">
                                                                                            <label class="onoffswitch-label" for="follow_modificar_datos_contacto">
                                                                                                <span class="onoffswitch-inner"></span>
                                                                                                <span class="onoffswitch-switch"></span>
                                                                                            </label>
                                                                                    </div>
                                                                                    <div style="float:left; margin-top: 18px; margin-left:10px; width:calc(100% - 50px); margin-bottom: 20px;">Modificar datos de contacto</div>
                                                                                    <div id="div_follow_edicion_fotter_datos_contacto" style="display:none;width: 85%;margin-left: 15%;">
                                                                                        <div style="font-size: 13px;margin-bottom: 10px;">Si lo deseas puedes indicar otros datos de contacto.</div>
                                                                                        <div>
                                                                                            <input class="input" type="text" name="nuevo_follow_up_footer_razon_social" id="nuevo_follow_up_footer_razon_social" placeholder="Razon social" style="width:calc(70% - 27px); float:left;" onkeyup="actulizaDatosFotter()"/>
                                                                                            <input class="input" type="text" name="nuevo_follow_up_footer_cif" id="nuevo_follow_up_footer_cif" placeholder="CIF"  style="width:calc(30% - 27px); float:left;margin-left: 10px;margin-bottom: 15px" onkeyup="actulizaDatosFotter()"/>
                                                                                        </div>
                                                                                        <div>
                                                                                            <input class="input" type="text" name="nuevo_follow_up_footer_direccion" id="nuevo_follow_up_footer_direccion" placeholder="Dirección" style="width:calc(100% - 22px); float:left;margin-bottom: 15px" onkeyup="actulizaDatosFotter()"/>
                                                                                        </div>
                                                                                        <div>
                                                                                            <input class="input" type="text" name="nuevo_follow_up_footer_codigo_postal" id="nuevo_follow_up_footer_codigo_postal" placeholder="C. Postal" style="width:calc(30% - 27px); float:left;" onkeyup="actulizaDatosFotter()"/>
                                                                                            <input class="input" type="text" name="nuevo_follow_up_footer_poblacion" id="nuevo_follow_up_footer_poblacion" placeholder="Población" style="width:calc(70% - 27px); float:left;margin-left: 10px" onkeyup="actulizaDatosFotter()"/>
                                                                                        </div>
                                                                                    </div>

                                                                                    <button class="boton" style="float:right; margin-top: 30px;" onClick="cambio_menu('nuevo_follow_up_menu_configuracion');">Cerrar</button>
                                                                                    <div class="subrayado_titulo subrayado_menu_followup"></div>                         
                                                                                </div>
                                                                                </div>
                                                                                </div>
                                                                                </div>
                                                                                </div>
                                                                                </div>
                                                                                </div>


                                                                                <form enctype="multipart/form-data" id="formulario_nuevo_follow_up" method="post" style="display:none;">
                                                                                    <input type="file" id="file_cabecera" name="file_cabecera" nombre=""/>
                                                                                    <input type="file" id="file_logo" name="file_logo" nombre=""/>
                                                                                    <input type="file" id="file_apertura" name="file_apertura" nombre=""/>
                                                                                    <input type="file" id="file_banner" name="file_banner" nombre=""/>
                                                                                </form>


                                                                                <div id="previsualizacion_cabecera" style="display:none"></div>
                                                                                <div id="previsualizacion_logo" style="display:none"></div>
                                                                                <div id="previsualizacion_apertura" style="float:left; display:none"></div>
                                                                                <div id="previsualizacion_banner" style="display:none"></div>

                                                                                <script>
                                                                                    

                                                                                   

                                                                                    $(document).ready(function () {
                                                                                        let fotterPersonalizado = <?php echo "'" . $fotterPersonalizado . "'"?>;
                                                                                        if(fotterPersonalizado){
                                                                                            $("#follow_modificar_datos_contacto").prop("checked", true);
                                                                                            $("#div_follow_edicion_fotter_datos_contacto").show();
                                                                                            $("#nuevo_follow_up_footer_razon_social").val('<?=$razonSocial?>');
                                                                                            $("#nuevo_follow_up_footer_cif").val('<?=$cif?>');
                                                                                            $("#nuevo_follow_up_footer_direccion").val('<?=$direccion?>');
                                                                                            $("#nuevo_follow_up_footer_codigo_postal").val('<?=$codigoPostal?>');
                                                                                            $("#nuevo_follow_up_footer_poblacion").val('<?=$poblacion?>');
                                                                                        }
                                                                                    })

                                                                                    document.getElementById('file_cabecera').addEventListener('change', archivo_cabecera, false);
                                                                                    document.getElementById('file_logo').addEventListener('change', archivo_logo, false);
                                                                                    document.getElementById('file_apertura').addEventListener('change', archivo_apertura, false);
                                                                                    document.getElementById('file_banner').addEventListener('change', archivo_banner, false);


                                                                                    if (colorImgRedSocial == "000")
                                                                                    {
                                                                                        document.getElementById('color_imagen_redes_sociales_blanco').style.borderColor = '#A9A9AB';
                                                                                        document.getElementById('color_imagen_redes_sociales_negro').style.borderColor = '#1ac1f0';
                                                                                    }


                                                                                    if (colorTextoFooter == "000")
                                                                                    {
                                                                                        document.getElementById('nuevo_follow_up_footer_info').style.color = '#000';
                                                                                        document.getElementById('color_texto_footer_blanco').style.borderColor = '#A9A9AB';
                                                                                        document.getElementById('color_texto_footer_negro').style.borderColor = '#1ac1f0';
                                                                                    }



                                                                                    cargar_etiquetas();
                                                                                    cargar_redes_sociales();
                                                                                    cargarTodosPaises();

                                                                                    seleccionar_estado(estado);

                                                                                    rellenar_footer();


                                                                                    document.getElementById('nuevo_followup_boton_alto').value = "<?php echo $altoBoton; ?>";

                                                                                    editar_boton_altura(<?php echo $altoBoton; ?>);

                                                                                    if (estiloBoton == 'redondeado')
                                                                                    {
                                                                                        document.getElementById('nuevo_follow_up_boton').style.borderRadius = '25px'
                                                                                        document.getElementById('estilo_boton_rectangular').style.background = '#FFF';
                                                                                        document.getElementById('estilo_boton_redondeado').style.background = '#949599';
                                                                                        document.getElementById('estilo_boton_rectangular').style.color = '#949599';
                                                                                        document.getElementById('estilo_boton_redondeado').style.color = '#FFF';
                                                                                    }

                                                                                    editar_texto_boton();

                                                                                    if ("<?php echo $anchoBoton; ?>" == "pantalla")
                                                                                    {
                                                                                        document.getElementById('nuevo_follow_up_boton').style.width = "653px";
                                                                                        document.getElementById('nuevo_follow_up_boton').style.marginLeft = "";
                                                                                    }

                                                                                    if ("<?php echo $alineacionBoton; ?>" == "izquierda")
                                                                                    {
                                                                                        document.getElementById('nuevo_follow_up_boton').style.cssFloat = 'left';
                                                                                        document.getElementById('nuevo_follow_up_boton').style.marginLeft = "";
                                                                                    }

                                                                                    if ("<?php echo $alineacionBoton; ?>" == "derecha")
                                                                                    {
                                                                                        document.getElementById('nuevo_follow_up_boton').style.cssFloat = 'right';
                                                                                        document.getElementById('nuevo_follow_up_boton').style.width = '';
                                                                                        document.getElementById('nuevo_follow_up_boton').style.marginLeft = "";
                                                                                    }




                                                                                    if ("<?php echo $linkTipoLogo; ?>" == "email")
                                                                                    {
                                                                                        document.getElementById('ventana_link_logo').style.height = '410px';
                                                                                        document.getElementById('nuevo_follow_up_logo_url').style.display = 'none';
                                                                                        document.getElementById('nuevo_follow_up_logo_destinatario').style.display = 'block';
                                                                                        document.getElementById('nuevo_follow_up_logo_asunto').style.display = 'block';
                                                                                        document.getElementById('nuevo_follow_up_logo_mensaje').style.display = 'block';
                                                                                    }


                                                                                    if ("<?php echo $linkTipoApertura; ?>" == "email")
                                                                                    {
                                                                                        document.getElementById('ventana_link_apertura').style.height = '410px';
                                                                                        document.getElementById('nuevo_follow_up_apertura_url').style.display = 'none';
                                                                                        document.getElementById('nuevo_follow_up_apertura_destinatario').style.display = 'block';
                                                                                        document.getElementById('nuevo_follow_up_apertura_asunto').style.display = 'block';
                                                                                        document.getElementById('nuevo_follow_up_apertura_mensaje').style.display = 'block';
                                                                                    }


                                                                                    if ("<?php echo $linkTipoBoton; ?>" == "email")
                                                                                    {
                                                                                        document.getElementById('nuevo_follow_up_calltoaction_url').style.display = 'none';
                                                                                        document.getElementById('nuevo_follow_up_calltoaction_destinatario').style.display = 'block';
                                                                                        document.getElementById('nuevo_follow_up_calltoaction_asunto').style.display = 'block';
                                                                                        document.getElementById('nuevo_follow_up_calltoaction_mensaje').style.display = 'block';
                                                                                    }


                                                                                    if ("<?php echo $linkTipoBanner; ?>" == "email")
                                                                                    {
                                                                                        document.getElementById('ventana_link_banner').style.height = '410px';
                                                                                        document.getElementById('nuevo_follow_up_banner_url').style.display = 'none';
                                                                                        document.getElementById('nuevo_follow_up_banner_destinatario').style.display = 'block';
                                                                                        document.getElementById('nuevo_follow_up_banner_asunto').style.display = 'block';
                                                                                        document.getElementById('nuevo_follow_up_banner_mensaje').style.display = 'block';
                                                                                    }




                                                                                    if (<?php echo $verFondo; ?> == 0)
                                                                                        activar_desactivar('nuevo_follow_up_cabecera', false);


                                                                                    if (<?php echo $verFondo; ?> == 0 && <?php echo $verLogo; ?> == 0)
                                                                                        activar_desactivar('nuevo_follow_up_cabecera_todo', false);


                                                                                    if (<?php echo $verLogo; ?> == 0)
                                                                                        activar_desactivar('nuevo_follow_up_logo_cabecera', false);


                                                                                    if (<?php echo $verTitular; ?> == 0)
                                                                                        activar_desactivar('nuevo_follow_up_titular', false);


                                                                                    if (<?php echo $verApertura; ?> == 0)
                                                                                        activar_desactivar('nuevo_follow_up_imagen_apertura', false);


                                                                                    if (<?php echo $verBoton; ?> == 0)
                                                                                        activar_desactivar('nuevo_follow_up_boton', false);


                                                                                    if (<?php echo $verBanner; ?> == 0)
                                                                                        activar_desactivar('nuevo_follow_up_banner', false);


                                                                                    if (<?php echo $verRedes; ?> == 0)
                                                                                        activar_desactivar('nuevo_follow_up_redes_sociales', false);


                                                                                    $('#colorpickerHolder_cabecera').ColorPicker({
                                                                                        flat: true,
                                                                                        color: '#<?php echo $colorCabecera; ?>',
                                                                                        onChange: function (hsb, hex, rgb) {
                                                                                            document.getElementById('nuevo_follow_up_cabecera').style.backgroundColor = "#" + hex;
                                                                                            colorCabecera = hex;
                                                                                        }
                                                                                    });


                                                                                    $('#colorpickerHolder_boton').ColorPicker({
                                                                                        flat: true,
                                                                                        color: '#50e3c2',
                                                                                        onChange: function (hsb, hex, rgb) {
                                                                                            document.getElementById('nuevo_follow_up_boton').style.backgroundColor = "#" + hex;
                                                                                            colorBoton = hex;
                                                                                        }
                                                                                    });


                                                                                    $('#colorpickerHolder_texto_boton').ColorPicker({
                                                                                        flat: true,
                                                                                        color: '#FFF',
                                                                                        onChange: function (hsb, hex, rgb) {
                                                                                            document.getElementById('nuevo_follow_up_boton').style.color = "#" + hex;
                                                                                            colorTextoBoton = hex;
                                                                                        }
                                                                                    });




                                                                                    $('#colorpickerHolder_redes_sociales').ColorPicker({
                                                                                        flat: true,
                                                                                        color: '#222',
                                                                                        onChange: function (hsb, hex, rgb) {
                                                                                            document.getElementById('nuevo_follow_up_redes_sociales').style.backgroundColor = "#" + hex;
                                                                                            colorFondoRedSocial = hex;

                                                                                        }
                                                                                    });


                                                                                    $('#colorpickerHolder_footer').ColorPicker({
                                                                                        flat: true,
                                                                                        color: '#222',
                                                                                        onChange: function (hsb, hex, rgb) {
                                                                                            document.getElementById('nuevo_follow_up_footer_info').style.backgroundColor = "#" + hex;
                                                                                            colorFondoFooter = hex;
                                                                                        }
                                                                                    });


                                                                                    document.getElementById('nuevo_follow_up_cabecera').style.backgroundColor = "#<?php echo $colorCabecera; ?>";
                                                                                    document.getElementById('nuevo_follow_up_boton').style.backgroundColor = "#<?php echo $colorBoton; ?>";
                                                                                    document.getElementById('nuevo_follow_up_boton').style.color = "#<?php echo $colorTextoBoton; ?>";
                                                                                    document.getElementById('nuevo_follow_up_redes_sociales').style.backgroundColor = "#<?php echo $colorRedes; ?>";
                                                                                    document.getElementById('nuevo_follow_up_footer_info').style.backgroundColor = "#<?php echo $colorFooter; ?>";
                                                                                    document.getElementById('nuevo_follow_up_redes_sociales').style.borderColor = "#<?php echo $colorRedes; ?>";
                                                                                    document.getElementById('nuevo_follow_up_footer_info').style.borderColor = "#<?php echo $colorFooter; ?>";


                                                                                    /*******************************************
                                                                                     *			CARGO IMAGEN CABECERA
                                                                                     ********************************************/


                                                                                    if ("<?php echo $cabecera ?>" != "")
                                                                                    {
                                                                                        document.getElementById("previsualizacion_cabecera").innerHTML = ['<img id="img_cabecera" src="<?php echo 'https://www.impackta.com/myImpackta/img/cabeceraEmail/' . $cabecera; ?>" title="<?php echo $cabecera; ?>"/>'].join('');

                                                                                        setTimeout(function () {

                                                                                            var anchura = document.getElementById('img_cabecera').width;
                                                                                            var altura = document.getElementById('img_cabecera').height;

                                                                                            if (anchura > 1150 || altura > 180)
                                                                                            {
                                                                                                Swal.fire({
  text: "El tamaño de la imagen es superior al límite, 1150px x 180px"});
                                                                                                borrar_cabecera();
                                                                                            }
                                                                                            else
                                                                                            {
                                                                                                document.getElementById("nuevo_follow_up_cabecera").style.backgroundImage = "url('<?php echo 'https://www.impackta.com/myImpackta/img/cabeceraEmail/' . $cabecera; ?>')";
                                                                                                document.getElementById("nuevo_follow_up_cabecera").style.backgroundColor = "";

                                                                                                var med = "width: 100%";

                                                                                                if (anchura <= altura)
                                                                                                    med = "height: 100%";


                                                                                                var html = ['<div style="float:left; width:93px; height:62px;"><img src="<?php echo 'https://www.impackta.com/myImpackta/img/cabeceraEmail/' . $cabecera; ?>" title="<?php echo $cabecera; ?>" style="' + med + '"/></div>'].join('');

                                                                                                html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width: 190px; overflow: hidden;"><?php echo $cabecera; ?></div>'

                                                                                                html = html + '<div style="float:left;">';
                                                                                                html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="$(\'#file_cabecera\').click();"><img src="img/editar2.png" width="19" height="19" /></div>';
                                                                                                html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="borrar_cabecera();"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                                                                                                html = html + '</div>';

                                                                                                html = html + '<div style="float:left; font-size:12px; margin-left:10px;">' + anchura + ' x ' + altura + ' px</div>'


                                                                                                document.getElementById("nuevo_follow_up_div_imagen_cabecera").style.display = "none";

                                                                                                document.getElementById("nuevo_follow_up_div_imagen_cabecera_info").innerHTML = html;
                                                                                                document.getElementById("nuevo_follow_up_div_imagen_cabecera_info").style.display = "block";
                                                                                            }

                                                                                        }, 500);
                                                                                    }






                                                                                    /*******************************************
                                                                                     *			CARGO IMAGEN LOGO
                                                                                     ********************************************/


                                                                                    if ("<?php echo $logo ?>" != "")
                                                                                    {
                                                                                        document.getElementById("previsualizacion_logo").innerHTML = ['<img id="img_logo" src="<?php echo 'https://www.impackta.com/myImpackta/img/logoEmail/' . $logo; ?>" title="<?php echo $logo; ?>"/>'].join('');

                                                                                        setTimeout(function () {

                                                                                            var anchura = document.getElementById('img_logo').width;
                                                                                            var altura = document.getElementById('img_logo').height;


                                                                                            var proporcion = anchura - altura;
                                                                                            var proporcionMaxima = 280 - 100;

                                                                                            //SI PROPORCION ES MENOR A 180 EL LIMITE LO MIDE LA ALTURA, SINO LA ANCHURA

                                                                                            if (altura > 100 || anchura > 280)
                                                                                            {
                                                                                                if (proporcion < proporcionMaxima)
                                                                                                {
                                                                                                    anchura = anchura * 100 / altura;
                                                                                                    altura = 100;
                                                                                                }
                                                                                                else
                                                                                                {
                                                                                                    altura = altura * 280 / anchura;
                                                                                                    anchura = 280;
                                                                                                }
                                                                                            }


                                                                                            document.getElementById("nuevo_follow_up_logo_cabecera").innerHTML = ['<img src="<?php echo 'https://www.impackta.com/myImpackta/img/logoEmail/' . $logo; ?>" title="<?php echo $logo; ?>" width="' + anchura + '" height="' + altura + '" />'].join('');
                                                                                            document.getElementById("nuevo_follow_up_logo_cabecera").style.height = "";

                                                                                            var med = "width: 100%";

                                                                                            if (anchura <= altura)
                                                                                                med = "height: 100%";


                                                                                            var html = ['<div style="float:left; width:93px; height:62px;"><img src="<?php echo 'https://www.impackta.com/myImpackta/img/logoEmail/' . $logo; ?>" title="<?php echo $logo; ?>" style="' + med + '"/></div>'].join('');

                                                                                            html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width: 160px; overflow: hidden;"><?php echo $logo; ?></div>'

                                                                                            html = html + '<div style="float:left;">';
                                                                                            html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="abrir_link_logo();"><img src="img/link.png" width="21" height="21" /></div>';
                                                                                            html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="$(\'#file_logo\').click();"><img src="img/editar2.png" width="19" height="19" /></div>';
                                                                                            html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="borrar_logo();"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                                                                                            html = html + '</div>';

                                                                                            html = html + '<div style="float:left; font-size:12px; margin-left:10px;">' + parseInt(anchura) + ' x ' + parseInt(altura) + ' px</div>'


                                                                                            document.getElementById("nuevo_follow_up_div_logo").style.display = "none";

                                                                                            document.getElementById("nuevo_follow_up_div_logo_info").innerHTML = html;
                                                                                            document.getElementById("nuevo_follow_up_div_logo_info").style.display = "block";

                                                                                            document.getElementById("nuevo_follow_up_logo_cabecera").style.borderColor = "transparent";

                                                                                        }, 500);
                                                                                    }






                                                                                    /*******************************************
                                                                                     *			CARGO IMAGEN APERTURA
                                                                                     ********************************************/


                                                                                    if ("<?php echo $apertura ?>" != "")
                                                                                    {
                                                                                        document.getElementById("previsualizacion_apertura").innerHTML = ['<img class="thumb" id="img_apertura" src="<?php echo 'https://www.impackta.com/myImpackta/img/aperturaEmail/' . $apertura; ?>" title="<?php echo $apertura; ?>"/>'].join('');

                                                                                        setTimeout(function () {

                                                                                            var anchura = document.getElementById('img_apertura').width;
                                                                                            var altura = document.getElementById('img_apertura').height;


                                                                                            var proporcion = anchura - altura;
                                                                                            var proporcionMaxima = 680 - 280;

                                                                                            //SI PROPORCION ES MENOR A 180 EL LIMITE LO MIDE LA ALTURA, SINO LA ANCHURA

                                                                                            if (altura > 280 || anchura > 680)
                                                                                            {
                                                                                                if (proporcion < proporcionMaxima)
                                                                                                {
                                                                                                    anchura = anchura * 280 / altura;
                                                                                                    altura = 280;
                                                                                                }
                                                                                                else
                                                                                                {
                                                                                                    altura = altura * 680 / anchura;
                                                                                                    anchura = 680;
                                                                                                }
                                                                                            }


                                                                                            document.getElementById("nuevo_follow_up_imagen_apertura").innerHTML = ['<img src="<?php echo 'https://www.impackta.com/myImpackta/img/aperturaEmail/' . $apertura; ?>" title="<?php echo $apertura; ?>" width="' + anchura + '" height="' + altura + '" />'].join('');
                                                                                            document.getElementById("nuevo_follow_up_imagen_apertura").style.height = "";

                                                                                            var med = "width: 100%";

                                                                                            if (anchura <= altura)
                                                                                                med = "height: 100%";


                                                                                            var html = ['<div style="float:left; width:93px; height:62px;"><img src="<?php echo 'https://www.impackta.com/myImpackta/img/aperturaEmail/' . $apertura; ?>" title="<?php echo $apertura; ?>" style="' + med + '"/></div>'].join('');

                                                                                            html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width: 160px; overflow: hidden;"><?php echo $apertura; ?></div>';

                                                                                            html = html + '<div style="float:left;">';
                                                                                            html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="abrir_link_apertura();"><img src="img/link.png" width="21" height="21" /></div>';
                                                                                            html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="$(\'#file_apertura\').click();"><img src="img/editar2.png" width="19" height="19" /></div>';
                                                                                            html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="borrar_imagen_apertura();"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                                                                                            html = html + '</div>';

                                                                                            html = html + '<div style="float:left; font-size:12px; margin-left:10px;">' + parseInt(anchura) + ' x ' + parseInt(altura) + ' px</div>'


                                                                                            document.getElementById("nuevo_follow_up_div_imagen_apertura").style.display = "none";

                                                                                            document.getElementById("nuevo_follow_up_div_imagen_apertura_info").innerHTML = html;
                                                                                            document.getElementById("nuevo_follow_up_div_imagen_apertura_info").style.display = "block";

                                                                                            document.getElementById("nuevo_follow_up_imagen_apertura").style.borderColor = "transparent";

                                                                                        }, 500);
                                                                                    }





                                                                                    /*******************************************
                                                                                     *			CARGO IMAGEN BANNER
                                                                                     ********************************************/


                                                                                    if ("<?php echo $banner ?>" != "")
                                                                                    {
                                                                                        document.getElementById("previsualizacion_banner").innerHTML = ['<img id="img_banner" src="<?php echo 'https://www.impackta.com/myImpackta/img/bannerEmail/' . $banner; ?>" title="<?php echo $banner; ?>"/>'].join('');

                                                                                        setTimeout(function () {

                                                                                            var anchura = document.getElementById('img_banner').width;
                                                                                            var altura = document.getElementById('img_banner').height;

                                                                                            var proporcion = anchura - altura;
                                                                                            var proporcionMaxima = 680 - 180;

                                                                                            //SI PROPORCION ES MENOR A 180 EL LIMITE LO MIDE LA ALTURA, SINO LA ANCHURA

                                                                                            if (altura > 180 || anchura > 680)
                                                                                            {
                                                                                                if (proporcion < proporcionMaxima)
                                                                                                {
                                                                                                    anchura = anchura * 180 / altura;
                                                                                                    altura = 180;
                                                                                                }
                                                                                                else
                                                                                                {
                                                                                                    altura = altura * 680 / anchura;
                                                                                                    anchura = 680;
                                                                                                }
                                                                                            }


                                                                                            document.getElementById("nuevo_follow_up_banner").innerHTML = ['<img src="<?php echo 'https://www.impackta.com/myImpackta/img/bannerEmail/' . $banner; ?>" title="<?php echo $banner; ?>" width="' + anchura + '" height="' + altura + '" />'].join('');
                                                                                            document.getElementById("nuevo_follow_up_banner").style.height = "";

                                                                                            var med = "width: 100%";

                                                                                            if (anchura <= altura)
                                                                                                med = "height: 100%";


                                                                                            var html = ['<div style="float:left; width:93px; height:62px;"><img src="<?php echo 'https://www.impackta.com/myImpackta/img/bannerEmail/' . $banner; ?>" title="<?php echo $banner; ?>" style="' + med + '"/></div>'].join('');

                                                                                            html = html + '<div style="float:left; font-family:\'negrita\', \'negritaIE\'; margin-left:10px; width: 160px; overflow: hidden;"><?php echo $banner; ?></div>'

                                                                                            html = html + '<div style="float:left;">';
                                                                                            html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="abrir_link_banner();"><img src="img/link.png" width="21" height="21" /></div>';
                                                                                            html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="$(\'#file_banner\').click();"><img src="img/editar2.png" width="19" height="19" /></div>';
                                                                                            html = html + '<div style="float:left; cursor:pointer; margin-left:10px;" onclick="borrar_banner();"><img src="img/eliminar2.png" width="20" height="20" /></div>';
                                                                                            html = html + '</div>';

                                                                                            html = html + '<div style="float:left; font-size:12px; margin-left:10px;">' + parseInt(anchura) + ' x ' + parseInt(altura) + ' px</div>'


                                                                                            document.getElementById("nuevo_follow_up_div_banner").style.display = "none";

                                                                                            document.getElementById("nuevo_follow_up_div_banner_info").innerHTML = html;
                                                                                            document.getElementById("nuevo_follow_up_div_banner_info").style.display = "block";

                                                                                            document.getElementById("nuevo_follow_up_banner").style.borderColor = "transparent";

                                                                                        }, 500);
                                                                                    }
















                                                                                    function buscar_departamento(buscar) {
                                                                                        var n = buscar.trim().length;

                                                                                        var html = "";

                                                                                        if (departamentos.length > 0)
                                                                                        {
                                                                                            if (n > 0)
                                                                                            {
                                                                                                for (i = 0; i < departamentos.length; i++)
                                                                                                {
                                                                                                    if (departamentos[i][2].toUpperCase().indexOf(buscar.toUpperCase()) != -1 || departamentos[i][1].toUpperCase().indexOf(buscar.toUpperCase()) != -1)
                                                                                                    {
                                                                                                        html = html + "<div class='seleccion_lista' onclick=\"seleccionar_departamento(" + i + ")\">" + departamentos[i][1] + " - " + departamentos[i][2] + "</div>"
                                                                                                    }
                                                                                                }
                                                                                            }
                                                                                            else
                                                                                            {
                                                                                                document.getElementById('listado_nuevo_followup_departamento').style.display = "none";
                                                                                            }



                                                                                            if (html == "")
                                                                                            {
                                                                                                document.getElementById('listado_nuevo_followup_departamento').style.display = "none";
                                                                                            }
                                                                                            else
                                                                                            {
                                                                                                document.getElementById('listado_nuevo_followup_departamento').style.display = "block";
                                                                                                document.getElementById('listado_nuevo_followup_departamento').innerHTML = html;
                                                                                            }
                                                                                        }
                                                                                    }





                                                                                    function seleccionar_departamento(num, origen) {
                                                                                        var codigo = departamentos[num][1];
                                                                                        var nombre = departamentos[num][2];


                                                                                        var existe = false;
                                                                                        var i = 0;

                                                                                        while (i < nuevoFollowUpDepartamentos.length && existe == false)
                                                                                        {
                                                                                            if (num == nuevoFollowUpDepartamentos[i][3])
                                                                                            {
                                                                                                existe = true;
                                                                                            }

                                                                                            i = i + 1;
                                                                                        }


                                                                                        if (existe == false)
                                                                                        {
                                                                                            var dept = new Array();
                                                                                            var c = Math.floor(Math.random() * 15);

                                                                                            dept.push(colores[c]);
                                                                                            dept.push(codigo);
                                                                                            dept.push(nombre);
                                                                                            dept.push(num);

                                                                                            nuevoFollowUpDepartamentos.push(dept);
                                                                                        }


                                                                                        dibujar_departamentos();


                                                                                        document.getElementById('nuevo_followup_departamento').value = "";
                                                                                        document.getElementById('nuevo_followup_departamento').focus();
                                                                                        buscar_departamento("");
                                                                                    }




                                                                                    function dibujar_departamentos() {
                                                                                        var html = '';

                                                                                        for (i = nuevoFollowUpDepartamentos.length - 1; i >= 0; i--)
                                                                                        {
                                                                                            html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpDepartamentos[i][0] + '; cursor: default;">';
                                                                                            html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpDepartamentos[i][2] + '</div>';
                                                                                            html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_departamento(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                                                                                            html = html + '</div>';
                                                                                        }

                                                                                        document.getElementById('mostrarDepartamentos').innerHTML = html;
                                                                                    }


                                                                                    function borrar_departamento(num) {
                                                                                        nuevoFollowUpDepartamentos.splice(num, 1);

                                                                                        dibujar_departamentos();
                                                                                    }










                                                                                    function buscar_referencia(ref) {

                                                                                        var existe = false;
                                                                                        var i = 0;

                                                                                        while (i < nuevoFollowUpReferencias.length && existe == false)
                                                                                        {
                                                                                            if (ref == nuevoFollowUpReferencias[i][1])
                                                                                            {
                                                                                                existe = true;
                                                                                            }

                                                                                            i = i + 1;
                                                                                        }


                                                                                        if (existe == false)
                                                                                        {
                                                                                            var referencia = new Array();
                                                                                            var c = Math.floor(Math.random() * 15);

                                                                                            referencia.push(colores[c]);
                                                                                            referencia.push(ref);

                                                                                            nuevoFollowUpReferencias.push(referencia);
                                                                                        }


                                                                                        dibujar_referencias();


                                                                                        document.getElementById('nuevo_followup_referencia').value = "";
                                                                                        document.getElementById('nuevo_followup_referencia').focus();
                                                                                    }




                                                                                    function dibujar_referencias() {
                                                                                        var html = '';

                                                                                        for (i = nuevoFollowUpReferencias.length - 1; i >= 0; i--)
                                                                                        {
                                                                                            html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpReferencias[i][0] + '; cursor: default;">';
                                                                                            html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpReferencias[i][1] + '</div>';
                                                                                            html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_referencia(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                                                                                            html = html + '</div>';
                                                                                        }

                                                                                        document.getElementById('mostrarReferencias').innerHTML = html;
                                                                                    }


                                                                                    function borrar_referencia(num) {
                                                                                        nuevoFollowUpReferencias.splice(num, 1);

                                                                                        dibujar_referencias();
                                                                                    }
                                                                                    
                                                                                    
                                                                                    
                                                                                    
                                                                                    
                                                                                    
                                                                                    
                                                                                    
                                                                                    function buscar_servicio(serv) {

                                                                                        var existe = false;
                                                                                        var i = 0;

                                                                                        while (i < nuevoFollowUpServicios.length && existe == false)
                                                                                        {
                                                                                            if (serv == nuevoFollowUpServicios[i][1])
                                                                                            {
                                                                                                existe = true;
                                                                                            }

                                                                                            i = i + 1;
                                                                                        }


                                                                                        if (existe == false)
                                                                                        {

                                                                                            var nombre = "";

                                                                                            for (x = 0; x < servicios.length; x++)
                                                                                            {
                                                                                                if (servicios[x][0] == serv)
                                                                                                {
                                                                                                    nombre = servicios[x][1];
                                                                                                }
                                                                                            }

                                                                                            var servicio = new Array();
                                                                                            var c = Math.floor(Math.random() * 15);

                                                                                            servicio.push(colores[c]);
                                                                                            servicio.push(serv);
                                                                                            servicio.push(nombre);

                                                                                            nuevoFollowUpServicios.push(servicio);
                                                                                        }


                                                                                        dibujar_servicios();


                                                                                        document.getElementById('nuevo_followup_servicios').value = "0";
                                                                                    }




                                                                                    function dibujar_servicios() {
                                                                                        var html = '';

                                                                                        for (i = nuevoFollowUpServicios.length - 1; i >= 0; i--)
                                                                                        {

                                                                                            html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpServicios[i][0] + '; cursor: default;">';
                                                                                            html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpServicios[i][2] + '</div>';
                                                                                            html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrar_servicio(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                                                                                            html = html + '</div>';
                                                                                        }

                                                                                        document.getElementById('mostrarServicios').innerHTML = html;
                                                                                    }


                                                                                    function borrar_servicio(num) {
                                                                                        nuevoFollowUpServicios.splice(num, 1);

                                                                                        dibujar_servicios();
                                                                                    }
                                                                                </script>

                                                                                <?php
                                                                                $consulta = "SELECT idProvincia FROM followupmapa WHERE idFollowUp='$idFollowUp'";
                                                                                $result = mysqli_query($link, $consulta);
                                                                                while ($pos = mysqli_fetch_array($result))
                                                                                {
                                                                                    if ($pos[0] == "25")
                                                                                    {
                                                                                        $pro = "Lleida";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "17")
                                                                                    {
                                                                                        $pro = "Girona";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "08")
                                                                                    {
                                                                                        $pro = "Barcelona";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "43")
                                                                                    {
                                                                                        $pro = "Tarragona";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "22")
                                                                                    {
                                                                                        $pro = "Huesca";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "50")
                                                                                    {
                                                                                        $pro = "Zaragoza";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "44")
                                                                                    {
                                                                                        $pro = "Teruel";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "12")
                                                                                    {
                                                                                        $pro = "Castellón";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "46")
                                                                                    {
                                                                                        $pro = "Valencia";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "03")
                                                                                    {
                                                                                        $pro = "Alicante";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "30")
                                                                                    {
                                                                                        $pro = "Murcia";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "21")
                                                                                    {
                                                                                        $pro = "Huelva";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "11")
                                                                                    {
                                                                                        $pro = "Cádiz";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "41")
                                                                                    {
                                                                                        $pro = "Sevilla";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "14")
                                                                                    {
                                                                                        $pro = "Córdoba";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "23")
                                                                                    {
                                                                                        $pro = "Jaén";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "29")
                                                                                    {
                                                                                        $pro = "Málaga";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "18")
                                                                                    {
                                                                                        $pro = "Granada";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "04")
                                                                                    {
                                                                                        $pro = "Almería";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "28")
                                                                                    {
                                                                                        $pro = "Madrid";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "10")
                                                                                    {
                                                                                        $pro = "Cáceres";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "06")
                                                                                    {
                                                                                        $pro = "Badajoz";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "45")
                                                                                    {
                                                                                        $pro = "Toledo";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "13")
                                                                                    {
                                                                                        $pro = "Ciudad_Real";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "02")
                                                                                    {
                                                                                        $pro = "Albacete";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "16")
                                                                                    {
                                                                                        $pro = "Cuenca";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "19")
                                                                                    {
                                                                                        $pro = "Guadalajara";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "42")
                                                                                    {
                                                                                        $pro = "Soria";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "09")
                                                                                    {
                                                                                        $pro = "Burgos";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "34")
                                                                                    {
                                                                                        $pro = "Palencia";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "40")
                                                                                    {
                                                                                        $pro = "Segovia";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "05")
                                                                                    {
                                                                                        $pro = "Ávila";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "47")
                                                                                    {
                                                                                        $pro = "Valladolid";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "49")
                                                                                    {
                                                                                        $pro = "Zamora";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "37")
                                                                                    {
                                                                                        $pro = "Salamanca";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "24")
                                                                                    {
                                                                                        $pro = "León";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "90")
                                                                                    {
                                                                                        $pro = "Andorra";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "26")
                                                                                    {
                                                                                        $pro = "La_Rioja";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "31")
                                                                                    {
                                                                                        $pro = "Navarra";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "20")
                                                                                    {
                                                                                        $pro = "Guipúzcua";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "48")
                                                                                    {
                                                                                        $pro = "Vizcaya";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "01")
                                                                                    {
                                                                                        $pro = "Álava";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "39")
                                                                                    {
                                                                                        $pro = "Cantabria";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "33")
                                                                                    {
                                                                                        $pro = "Asturias";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "27")
                                                                                    {
                                                                                        $pro = "Lugo";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "15")
                                                                                    {
                                                                                        $pro = "La_Coruña";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "36")
                                                                                    {
                                                                                        $pro = "Pontevedra";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "32")
                                                                                    {
                                                                                        $pro = "Ourense";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "07")
                                                                                    {
                                                                                        $pro = "Baleares";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "35")
                                                                                    {
                                                                                        $pro = "Las_Palmas";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "38")
                                                                                    {
                                                                                        $pro = "Santa_Cruz_de_Tenerife";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "91")
                                                                                    {
                                                                                        $pro = "Portugal";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "51")
                                                                                    {
                                                                                        $pro = "Ceuta";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    } elseif ($pos[0] == "52")
                                                                                    {
                                                                                        $pro = "Melilla";
                                                                                        ?>
                                                                                        <script>
                                                                                            anadirProvincia('<?php echo $pro; ?>');
                                                                                            activar('<?php echo $pro; ?>');
                                                                                        </script>
                                                                                        <?php
                                                                                    }
                                                                                }


                                                                                $consulta = "SELECT redSocial, link FROM followupsocial WHERE idFollowUp='$idFollowUp' ORDER BY orden";
                                                                                $result = mysqli_query($link, $consulta);
                                                                                while ($pos = mysqli_fetch_array($result))
                                                                                {
                                                                                    ?>
                                                                                    <script>
                                                                                        anadir_red_social('<?php echo $pos[0]; ?>', '<?php echo $pos[1]; ?>');
                                                                                    </script>
                                                                                    <?php
                                                                                }


                                                                                $consulta = "SELECT fe.idEtiqueta, ce.nombre, ce.color FROM followupetiquetas fe JOIN clientesetiquetas ce ON fe.idEtiqueta=ce.idEtiqueta WHERE idFollowUp='$idFollowUp'";
                                                                                $result = mysqli_query($link, $consulta);
                                                                                while ($pos = mysqli_fetch_array($result))
                                                                                {
                                                                                    ?>
                                                                                    <script>
                                                                                        cargar_etiqueta('<?php echo $pos[0]; ?>', '<?php echo $pos[1]; ?>', '<?php echo $pos[2]; ?>');
                                                                                    </script>
                                                                                    <?php
                                                                                }






                                                                                $consulta = "SELECT fe.idEtiqueta, ce.nombre, ce.color FROM followupetiquetasenvio fe JOIN clientesetiquetas ce ON fe.idEtiqueta=ce.idEtiqueta WHERE idFollowUp='$idFollowUp'";
                                                                                $result = mysqli_query($link, $consulta);
                                                                                while ($pos = mysqli_fetch_array($result))
                                                                                {
                                                                                    ?>
                                                                                    <script>
                                                                                        cargar_etiqueta_envio('<?php echo $pos[0]; ?>', '<?php echo $pos[1]; ?>', '<?php echo $pos[2]; ?>');
                                                                                    </script>
                                                                                    <?php
                                                                                }





                                                                                $consulta = "SELECT pais FROM followuppaises WHERE idFollowUp='$idFollowUp'";
                                                                                $result = mysqli_query($link, $consulta);
                                                                                while ($pos = mysqli_fetch_array($result))
                                                                                {
                                                                                    ?>
                                                                                    <script>
                                                                                        var p = new Array();
                                                                                        var c = Math.floor(Math.random() * 15);

                                                                                        p.push('<?php echo $pos[0]; ?>');
                                                                                        p.push(colores[c]);

                                                                                        nuevoFollowUpPaises.push(p);

                                                                                        dibujar_paises();
                                                                                    </script>
                                                                                    <?php
                                                                                }









                                                                                $consulta = "SELECT referencia FROM followupreferencia WHERE idFollowUp='$idFollowUp'";
                                                                                $result = mysqli_query($link, $consulta);
                                                                                while ($pos = mysqli_fetch_array($result))
                                                                                {
                                                                                    ?>
                                                                                    <script>
                                                                                        var r = new Array();
                                                                                        var c = Math.floor(Math.random() * 15);


                                                                                        r.push(colores[c]);
                                                                                        r.push('<?php echo $pos[0]; ?>');

                                                                                        nuevoFollowUpReferencias.push(r);

                                                                                        dibujar_referencias();
                                                                                    </script>
                                                                                    <?php
                                                                                }









                                                                                $consulta = "SELECT d.nombre, d.codigo FROM followupdepartamento fd JOIN departamentos d ON d.codigo=fd.departamento WHERE fd.idFollowUp='$idFollowUp' AND d.idCliente='$idCliente'";

                                                                                $result = mysqli_query($link, $consulta);
                                                                                while ($pos = mysqli_fetch_array($result))
                                                                                {
                                                                                    ?>
                                                                                    <script>
                                                                                        var d = new Array();
                                                                                        var c = Math.floor(Math.random() * 15);

                                                                                        var nombre = '<?php echo $pos[0]; ?>';
                                                                                        var codigo = '<?php echo $pos[1]; ?>';


                                                                                        var existe = false;
                                                                                        var i = 0;

                                                                                        while (i < departamentos.length && existe == false)
                                                                                        {
                                                                                            if (departamentos[i][1] == codigo && departamentos[i][2])
                                                                                            {
                                                                                                existe = true;

                                                                                                d.push(colores[c]);
                                                                                                d.push(codigo);
                                                                                                d.push(nombre);
                                                                                                d.push(i);

                                                                                                nuevoFollowUpDepartamentos.push(d);
                                                                                            }

                                                                                            i = i + 1;
                                                                                        }


                                                                                        dibujar_departamentos();
                                                                                    </script>
                                                                                    <?php
                                                                                }
                                                                                
                                                                                
                                                                                
                                                                                
                                                                                
                                                                                
                                                                                
                                                                                
                                                                                
                                                                                $consulta = "SELECT fs.idServicio, s.nombre FROM followupservicios fs JOIN servicios s ON fs.idServicio=s.idServicio WHERE fs.idFollowUp='$idFollowUp'";

                                                                                $result = mysqli_query($link, $consulta);
                                                                                while ($pos = mysqli_fetch_array($result))
                                                                                {
                                                                                    ?>
                                                                                    <script>
                                                                                        var d = new Array();
                                                                                        var c = Math.floor(Math.random() * 15);

                                                                                        var nombre = '<?php echo $pos[1]; ?>';
                                                                                        var codigo = '<?php echo $pos[0]; ?>';


                                                                                        var existe = false;
                                                                                        var i = 0;

                                                                                        while (i < servicios.length && existe == false)
                                                                                        {
                                                                                            if (servicios[i][0] == codigo)
                                                                                            {
                                                                                                existe = true;

                                                                                                d.push(colores[c]);
                                                                                                d.push(codigo);
                                                                                                d.push(nombre);

                                                                                                nuevoFollowUpServicios.push(d);
                                                                                            }

                                                                                            i = i + 1;
                                                                                        }


                                                                                        dibujar_servicios();
                                                                                    </script>
                                                                                    <?php
                                                                                }
                                                                                ?>
                                                                                    <script>
                                                                                        //AC-24/AC-30
                                                                                        function buscarTienda(tienda) {
                                                                                            if(tienda == 0){
                                                                                                return;
                                                                                            }
                                                                                            var existe = false;
                                                                                            var i = 0;

                                                                                            while (i < nuevoFollowUpTiendas.length && existe == false){
                                                                                                if (tienda == nuevoFollowUpTiendas[i][1]){
                                                                                                    existe = true;
                                                                                                }
                                                                                                i = i + 1;
                                                                                            }

                                                                                            if (existe == false){
                                                                                                var nombre = "";
                                                                                                for (x = 0; x < tiendas.length; x++){
                                                                                                    if (tiendas[x].id == tienda){
                                                                                                        nombre = tiendas[x].nombre;
                                                                                                    }
                                                                                                }

                                                                                                var tiendaSeleccionada = new Array();
                                                                                                var c = Math.floor(Math.random() * 15);
                                                                                                tiendaSeleccionada.push(colores[c]);
                                                                                                tiendaSeleccionada.push(tienda);
                                                                                                tiendaSeleccionada.push(nombre);
                                                                                                nuevoFollowUpTiendas.push(tiendaSeleccionada);
                                                                                            }
                                                                                            dibujarTienda();
                                                                                            //document.getElementById('nuevo_followup_tienda_ecommerce').value = "0";
                                                                                            $(".nuevo_followup_tienda_ecommerce-a li:nth-child(1)").click();
                                                                                            $(".nuevo_followup_tienda_ecommerce-b").hide();
                                                                                        }

                                                                                        function dibujarTienda() {
                                                                                            var html = '';
                                                                                            for (i = nuevoFollowUpTiendas.length - 1; i >= 0; i--){
                                                                                                html = html + '<div class="etiqueta" style="background:#' + nuevoFollowUpTiendas[i][0] + '; cursor: default;">';
                                                                                                html = html + '<div style="float:left; margin-top:3px; white-space: nowrap;">' + nuevoFollowUpTiendas[i][2] + '</div>';
                                                                                                html = html + '<div style="float:left; margin-top:6px; margin-left:13px; cursor: pointer;" onclick="borrarTienda(' + i + ');"><img src="img/borrar_mini.png" width="9" height="8" /></div>';
                                                                                                html = html + '</div>';
                                                                                            }
                                                                                            document.getElementById('mostrarTiendaEcommerce').innerHTML = html;
                                                                                        }

                                                                                        function borrarTienda(num) {
                                                                                            nuevoFollowUpTiendas.splice(num, 1);
                                                                                            dibujarTienda();
                                                                                        }

                                                                                        function cargarTiendasGuardadas(){
                                                                                            var parametros = {"idFollowup": <?=$idFollowUp?>};
                                                                                            $.ajax({
                                                                                                data: parametros,
                                                                                                url: 'cargar_follow_ecommerce.php',
                                                                                                type: 'post',
                                                                                                success: function (response) {
                                                                                                    nuevoFollowUpTiendas = response;
                                                                                                    dibujarTienda();
                                                                                                    console.log("voy")
                                                                                                }, dataType: "json"
                                                                                            });
                                                                                        }
                                                                                        cargarTiendasGuardadas();
                                                                                    </script>
                                                                                <?php include 'footer.php'; ?>
                                                                                </body>
                                                                                </html>