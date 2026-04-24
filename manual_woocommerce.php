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
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Impackta - Ecommerce</title>
        <style>
            
            
            .bola_numero{
                float: left; 
                background: #1AC1F0; 
                font-size: 18px; 
                font-weight: bold; 
                border-radius: 50%; 
                color: #FFF; 
                width: 21px; 
                text-align: center;
                padding: 2px;
            }


            @media screen and (max-width: 1615px){	
                #div_pedidos{
                    width:1151px;
                }
            }


            @media screen and (max-width: 1210px){	
                #div_pedidos{
                    width:754px;
                }
            }

        </style>
    </head>

    <body>


        <div class="contenido">
            <div class="titulo_menu">Manual Woocommerce versión 5.6</div>

            <div class="xl" id="div_pedidos" style="min-height: calc(100vh - 286px);">
                
                
                <div class="titulo">
                    <div style="float:left; margin-bottom: 20px;">Descubre lo fácil que es conectar tu tienda de Woocommerce a impackta siguiendo estos sencillos pasos.</div>                   
                </div>
                
                
                <div style="width:100%; float:left; margin-top: 10px;">        
                    <div class="bola_numero" style="margin-top: -5px;">1</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Clica <strong style="cursor: pointer;" onclick="window.open('https://impackta.com/descargas/woocommerce/impackta.zip');">aquí</strong> para descargar el modulo.</div>
                </div>
                
                


               <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">2</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Accede a la administración de tu página de Wordpress y entra en Plugins/Añadir nuevo.<br/>
                        Clica en el botón "Subir plugin" que encuentras en la parte superior y selecciona el fichero descargado en el Paso 1.<br/>
                        Una vez seleccionado empezará la instalación del módulo haciendo clic en "Instalar ahora".<br/>
                        Cuando acabe la instalación aparecerá un mensaje, haz clic en "Activar plugin".
                    </div>
                </div>
                
                
                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/woocommerce_01.gif" width="100%" border="0">
                </div>
                
                
                
                
                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">3</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Si utilizas un método de creación de envíos a través de un plugin independiente de woocommerce crearás los tipos de servicios utilizando ese plugin, más adelante vincularás los tipos de servicios a través de su nombre.</div>
                </div>
                
                
                <div style="width:calc(100% - 35px); margin-left: 35px; float:left; margin-top: 10px;">Si por el contrario, no tienes ningún plugin instalado de métodos de envíos generarás las zonas de envío de la siguiente manera:</div>
                <div style="width:calc(100% - 35px); margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp1. Accede a WooCommerce/Ajustes/Envío y haz clic en “Añadir zona de envío”.</div>
                <div style="width:calc(100% - 35px); margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp2. Crea la zona España, y añade toda la región "España", haz clic en "Añadir método de envío"</div>
                <div style="width:calc(100% - 35px); margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp3. Se abrirá una ventana donde indicarás la opcion "precio fijo" y haras clic en "Añadir método de envío"</div>
                <div style="width:calc(100% - 35px); margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp4. Edita y pon el nombre al servicio y si lo deseas el precio. Este paso lo repetirás con los diferentes servicios nacionales contratados con Impackta.</div>
                
                <div style="width:calc(100% - 35px); margin-left: 35px; float:left; margin-top: 10px;">Si emites envíos internacionales deberás crear la zona internacional y crear el servicio internacional de Impackta para poder vincularlo más adelante.</div>
                
                
                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/woocommerce_02.gif" width="100%" border="0">
                </div>
                
                
                
                
                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">4</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Accede al nuevo apartado Impackta para indicar tu código de cliente de Impackta y haz clic en “Generar” para que aparezca el código GUID. Guarda la configuración.</div>
                </div>

                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/woocommerce_03.gif" width="100%" border="0">
                </div>
                                                               
               
                
                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">5</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Ahora, dentro del área cliente de impackta, accede a Mi cuenta/Configuración/Ecommerce y haz clic en el icono de Woocommerce para crear una nueva tienda.</div>                    
                </div>

                
                <div style="width:40%; margin-left: 30%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/woocommerce_06.png" width="100%" border="0">
                </div>


                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">6</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Rellena los datos del “Paso 2. Configura la tienda” para poder acceder a la API: anota un nombre identificativo de tu tienda, la clave API generada en el punto 4 y escribe la url de la tienda seguida del siguiente texto /wp-content/plugins/impackta/portal. Por ejemplo: https://mitienda.com/wp-content/plugins/impackta/portal</div>                    
                </div>

                <div style="width:40%; margin-left: 30%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/woocommerce_07.png" width="100%" border="0">
                </div>



                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">7</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">En el apartado “Selección de servicio” anota el nombre que escogiste en tu tienda para cada servicio de envíos.<br/>Por ejemplo, si en tu tienda el servicio 24 horas figura como “Envío al día siguiente”, en este caso en el campo “Impackta 24 horas” debes anotar “Envío al día siguiente”.</div>                    
                </div>

                <div style="width:30%; margin-left: 35%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/woocommerce_08.png" width="100%" border="0">
                </div>


                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">8</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">En el último apartado “Datos de envíos predeterminados” tienes la opción de escoger la información por defecto que aparecerá en tus envíos: peso de cada envío, número de bultos, activación del Followup email y/o sms y por último, si quieres imprimir automáticamente la etiqueta al generar los envíos. Recuerda hacer clic en “Guardar” para crear tu nueva integración.</div>                    
                </div>

                <div style="width:35%; margin-left: 30%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/woocommerce_09.png" width="100%" border="0">
                </div>


                <div style="width:100%; float:left; margin-top: 30px; text-align: center;">  
                    <button class="boton" onclick="window.location.href = 'administracion.php?tipo=nuevo_woocommerce';">Vincular tienda</button>
                </div>
            </div>
       
        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>