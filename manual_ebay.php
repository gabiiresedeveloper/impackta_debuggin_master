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
            <div class="titulo_menu">Manual Ebay</div>

            <div class="xl" id="div_pedidos" style="min-height: calc(100vh - 286px);">


                <div class="titulo">
                    <div style="float:left; margin-bottom: 20px;">Descubre lo fácil que es conectar tu tienda de Ebay a impackta siguiendo estos sencillos pasos.</div>                     
                </div>




                <div style="width:100%; float:left; margin-top: 10px;">        
                    <div class="bola_numero" style="margin-top: -5px;">1</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Entra en el área cliente en Mi cuenta/Configuración y accede al menú de Ecommerce.</div>
                    <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp• Si es tu primera ecommerce automáticamente serás redireccionado para crear una nueva tienda.</div>
                    <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp• Si ya tienes una tienda verás todas las tiendas vinculadas y deberás clicar en “Nueva”.</div>
                </div>

                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/amazon_01.png" width="100%" border="0">
                </div>



                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">2</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Haz clic en el logo de Ebay para indicar los datos de la tienda.</div>
                </div>
               
                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/ebay_01.JPG" width="100%" border="0">
                </div>


                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">3</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Aparecerá una ventana donde indicar:</div>
                    
                    <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp• El nombre de la tienda.</div>
                    <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp• Nombre de los tipos de envío utilizados en ebay.</div>
                    <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp• Datos predeterminados para la generación de los envíos.</div>
                    
                    <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbsp• Peso y número de bultos predeterminados.</div>
                    <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbsp• Si deseas activar para todos los envíos el followup de email y/o SMS.</div>
                    <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">&nbsp&nbsp&nbsp&nbsp• Si deseas que se imprima automáticamente la etiqueta al generar el envío.</div>
                    
                    <div style="width:100%; margin-left: 35px; float:left; margin-top: 5px;">Al clicar en Guardar se creará la nueva tienda</div>
                </div>


                <div style="width:70%; margin-left: 15%; float:left; margin-top: 20px;">       
                    <img src="img/manuales_ecommerce/ebay_02.JPG" width="100%" border="0">
                </div>




                 <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">4</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Una vez que se realice la validación por parte de informática, que estará en un plazo máximo de 24 horas,  deberás entrar al área cliente de impackta en Mi cuenta/Configuración y acceder al menú de Ecommerce.<br/>
                        Verás que debajo de la tienda de Ebay aparece el botón “Autorizar integración”</div>
                </div>


                <div style="width:100%; float:left; margin-top: 20px; text-align: center;">       
                    <img src="img/manuales_ecommerce/ebay_03.JPG" border="0">
                </div>



                <div style="width:100%; float:left; margin-top: 30px;">        
                    <div class="bola_numero" style="margin-top: -5px;">5</div>                 
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Serás redireccionado a tu tienda de Ebay, donde deberás loguearte para automaticamente permitir a impackta acceder a tus pedidos de ebay.</div>
                    <div style="float: left; margin-left: 10px; width: calc(100% - 35px);">Una vez confirmado, recibirás una alerta para saber si la operación se ha realizado con éxito, y serás redirigido a impackta para que vuelvas a loguearte y poder empezar a trabajar con el módulo de Ebay en el área cliente de impackta</div>
                </div>

               
                <div style="width:100%; float:left; margin-top: 20px; text-align: center;">       
                    <img src="img/manuales_ecommerce/aliexpress_04.JPG" border="0">
                </div>

               

                <div style="width:100%; float:left; margin-top: 30px; text-align: center;">  
                    <button class="boton" style="" onclick="window.location.href = 'administracion.php?tipo=nuevo_ebay';">Vincular tienda</button>
                </div>
            </div>

        </div>

        <?php include 'footer.php'; ?>
    </body>
</html>