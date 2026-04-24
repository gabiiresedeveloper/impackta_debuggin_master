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


    .consolidar_error{
        color:#ea7777;
    }
</style>
<script>


    $(document).ready(function () {
        $(document).click(function (e) {

            if (document.getElementById("consolidar_recogida_fecha_horas"))
            {
                if (document.getElementById('consolidar_recogida_fecha_horas').style.display == "none")
                {
                }
                else
                {
                    if (e.target.id != 'consolidar_recogida_fecha_horas_texto' && e.target.id != 'consolidar_recogida_fecha_horas' && e.target.id != 'consolidar_recogida_fecha' && e.target.id != 'consolidar_recogida_horario1_desde1' && e.target.id != 'consolidar_recogida_horario1_desde2' && e.target.id != 'consolidar_recogida_horario1_hasta1' && e.target.id != 'consolidar_recogida_horario1_hasta2' && e.target.id != 'consolidar_recogida_horario2_desde1' && e.target.id != 'consolidar_recogida_horario2_desde2' && e.target.id != 'consolidar_recogida_horario2_hasta1' && e.target.id != 'consolidar_recogida_horario2_hasta2')
                    {
                        document.getElementById('consolidar_recogida_fecha_horas_texto').style.display = "block";
                        document.getElementById('consolidar_recogida_fecha_horas').style.display = "none";
                    }
                }
            }

        });
    });

    $(function () {
        $("#consolidar_recogida_fecha").datepicker({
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


        if (id == "consolidar_recogida_remitente")
            value = "Remitente: " + value;
        else if (id == "consolidar_recogida_contacto")
        {
            if (value == "")
                value = "Contacto: ";
        }
        else if (id == "consolidar_recogida_direccion_origen")
        {
            if (value == "")
                value = "Dirección: ";
        }
        else if (id == "consolidar_recogida_cp_origen")
        {
            value = document.getElementById('consolidar_recogida_cp_origen').value.trim();

            if (document.getElementById('consolidar_recogida_agencia_origen').value.trim().length == 0)
            {
                document.getElementById('consolidar_recogida_cp_origen_texto').classList.add('consolidar_error');
            }
            else
            {
                document.getElementById('consolidar_recogida_cp_origen_texto').classList.remove('consolidar_error');
            }


            if (value == "")
            {
                value = "C.P.: ";
                document.getElementById('consolidar_recogida_poblacion_origen_editar').value = "";
                document.getElementById('consolidar_recogida_poblacion_origen_texto').innerHTML = "Población: ";
                document.getElementById('consolidar_recogida_cp_origen_texto').classList.add('consolidar_error');
            }
        }
        else if (id == "consolidar_recogida_poblacion_origen")
        {
         if (value == "")
            value = "Población: ";
    }
    else if (id == "consolidar_recogida_cp_destino")
    {
        value = document.getElementById('consolidar_recogida_cp_destino').value.trim();;

        if (document.getElementById('consolidar_recogida_agencia_destino').value.trim().length == 0)
        {
            document.getElementById('consolidar_recogida_cp_destino_texto').classList.add('consolidar_error');
        }
        else
        {
            document.getElementById('consolidar_recogida_cp_destino_texto').classList.remove('consolidar_error');
        }


        if (value == "")
        {
            value = "C.P.: ";
            document.getElementById('consolidar_recogida_poblacion_destino_editar').value = "";
            document.getElementById('consolidar_recogida_poblacion_destino_texto').innerHTML = "Población: ";
            document.getElementById('consolidar_recogida_cp_destino_texto').classList.add('consolidar_error');
        }
    }
    else if (id == "consolidar_recogida_poblacion_destino")
    {
     if (value == "")
        value = "Población: ";
}
else if (id == "consolidar_recogida_telefono_origen")
    value = "Teléfono: " + value;
else if (id == "consolidar_recogida_email_origen")
    value = "Email: " + value;
else if (id == "consolidar_recogida_destinatario")
{
    value = "Destinatario: " + value;

    if (value == "Destinatario: ")
        document.getElementById('consolidar_recogida_destinatario_texto').classList.add('consolidar_error');
    else
        document.getElementById('consolidar_recogida_destinatario_texto').classList.remove('consolidar_error');
}
else if (id == "consolidar_recogida_direccion_destino")
{
    if (value == "")
        value = "Dirección: ";

    if (value == "Dirección: ")
        document.getElementById('consolidar_recogida_direccion_destino_texto').classList.add('consolidar_error');
    else
        document.getElementById('consolidar_recogida_direccion_destino_texto').classList.remove('consolidar_error');
}
else if (id == "consolidar_recogida_telefono_destino")
    value = "Teléfono: " + value;
else if (id == "consolidar_recogida_movil_destino")
    value = "Móvil: " + value;
else if (id == "consolidar_recogida_email_destino")
    value = "Email: " + value;
else if (id == "consolidar_recogida_observaciones_recogida")
    value = "Observaciones: " + value;
else if (id == "consolidar_recogida_observaciones_destino")
    value = "Observaciones: " + value;
else if (id == "consolidar_recogida_bultos")
{
    value = value + " Bultos";
    document.getElementById('consolidar_recogida_bultos_texto').classList.remove('consolidar_error');
}
else if (id == "consolidar_recogida_peso")
{
    value = value + " kg";
    document.getElementById('consolidar_recogida_peso_texto').classList.remove('consolidar_error');
}
else if (id == "consolidar_recogida_dpt")
{
    value = "Departamento: " + document.getElementById('consolidar_recogida_departamento').value + " - " + value;

    document.getElementById('consolidar_recogida_dpt_texto').classList.remove('consolidar_error');
}
else if (id == "consolidar_recogida_referencia")
{
    value = "Referencia: " + value;

    document.getElementById('consolidar_recogida_referencia_texto').classList.remove('consolidar_error');
}
else if (id == "consolidar_recogida_reembolso")
{
    value = "Reembolso: " + value + "€";

    document.getElementById('consolidar_recogida_reembolso_texto').classList.remove('consolidar_error');
}
else if (id == "consolidar_recogida_anticipo")
    value = "Anticipo: " + value + "€";
else if (id == "consolidar_recogida_valor")
    value = "Valor: " + value + "€";
else if (id == "consolidar_recogida_servicio")
{
    var combo = document.getElementById(id);
    value = combo.options[combo.selectedIndex].text;

    document.getElementById('consolidar_recogida_servicio_texto').classList.remove('consolidar_error');
}

document.getElementById(id + '_texto').innerHTML = value;

document.getElementById(id + '_texto').style.display = 'block';
document.getElementById(id).style.display = 'none';
}


function editar_fecha_hora() {
    document.getElementById('consolidar_recogida_fecha_horas_texto').classList.remove('consolidar_error');

    var value = document.getElementById('consolidar_recogida_fecha').value + ", " + document.getElementById('consolidar_recogida_horario1_desde1').value + ":" + document.getElementById('consolidar_recogida_horario1_desde2').value + " - " + document.getElementById('consolidar_recogida_horario1_hasta1').value + ":" + document.getElementById('consolidar_recogida_horario1_hasta2').value + " | " + document.getElementById('consolidar_recogida_horario2_desde1').value + ":" + document.getElementById('consolidar_recogida_horario2_desde2').value + " - " + document.getElementById('consolidar_recogida_horario2_hasta1').value + ":" + document.getElementById('consolidar_recogida_horario2_hasta2').value;

    document.getElementById('consolidar_recogida_fecha_horas_texto').innerHTML = value;
}



function comprobar_datos_consolidar_recogida(remitente, cpOrigen, poblacionOrigen, direccionOrigen, destinatario, cpDestino, poblacion, direccion, agenciaOrigen, agenciaDestino) {
    
      
    var error = "";

    if (remitente.trim().length == 0 || cpOrigen.trim().length == 0 || poblacionOrigen.trim().length == 0 || direccionOrigen.trim().length == 0 || destinatario.trim().length == 0 || cpDestino.trim().length == 0 || poblacion.trim().length == 0 || direccion.trim().length == 0)
    {
        error = error + "Debe rellenar un remitente, destinatario, código postal, población y dirección de origen y destino.\n";
    }
    else
    {
        if (agenciaOrigen.trim().length == 0)
        {
            error = error + "La recogida no ha podido ser enrutada correctamente, por favor, vuelva a introducir el código postal e indique la población correctamente en el origen.\n";
        }

        if (agenciaDestino.trim().length == 0)
        {
            error = error + "La recogida no ha podido ser enrutada correctamente, por favor, vuelva a introducir el código postal e indique la población correctamente en el destino.\n";
        }


        
        if(document.getElementById('consolidar_recogida_zona_origen').value!="INT" && document.getElementById('consolidar_recogida_zona_destino').value!="INT")
        {
            if (error == "")
            {
               var i = 0;
               var idPoblacion = 0;
               
               while (i < poblaciones.length && idPoblacion == 0)
               {
                  if (poblaciones[i][1].toUpperCase() == poblacionOrigen.toUpperCase() && poblaciones[i][2].toUpperCase() == cpOrigen.toUpperCase())
                  {
                     idPoblacion = poblaciones[i][0];
                 }
                 
                 i = i + 1;
             }
             
             if (idPoblacion != 0)
             {
              i = 0;
              var idCanalizacion = 0;
              
              while (i < canalizaciones.length && idCanalizacion == 0)
              {
                 if (canalizaciones[i][0].toUpperCase() == idPoblacion.toUpperCase() && canalizaciones[i][2].toUpperCase() == agenciaOrigen.toUpperCase())
                 {
                    idCanalizacion = canalizaciones[i][0];
                }
                
                i = i + 1;
            }
            
            if (idCanalizacion == 0)
            {
             error = error + "La recogida no ha podido ser enrutado correctamente, por favor, vuelva a introducir el código postal e indique la población de origen correctamente.\n";
         }
     }
 }
 
 
 
 if (error == "")
 {
   var i = 0;
   var idPoblacion = 0;
   
   while (i < poblaciones.length && idPoblacion == 0)
   {
      if (poblaciones[i][1].toUpperCase() == poblacion.toUpperCase() && poblaciones[i][2].toUpperCase() == cpDestino.toUpperCase())
      {
         idPoblacion = poblaciones[i][0];
     }
     
     i = i + 1;
 }
 
 if (idPoblacion != 0)
 {
  i = 0;
  var idCanalizacion = 0;
  
  while (i < canalizaciones.length && idCanalizacion == 0)
  {
     if (canalizaciones[i][0].toUpperCase() == idPoblacion.toUpperCase() && canalizaciones[i][2].toUpperCase() == agenciaDestino.toUpperCase())
     {
        idCanalizacion = canalizaciones[i][0];
    }
    
    i = i + 1;
}

						/*if (idCanalizacion == 0)
						{
							error = error + "La recogida no ha podido ser enrutado correctamente, por favor, vuelva a introducir el código postal e indique la población de destino correctamente.\n";
						}*/
					}
				}
			}
        }



        if (error == "")
        {
         grabar_consolidar_recogida(document.getElementById('consolidar_recogida_remitente').value, document.getElementById('consolidar_recogida_cp_origen').value, document.getElementById('consolidar_recogida_poblacion_origen').value, document.getElementById('consolidar_recogida_direccion_origen').value, document.getElementById('consolidar_recogida_telefono_origen').value, document.getElementById('consolidar_recogida_email_origen').value, document.getElementById('consolidar_recogida_contacto').value, document.getElementById('consolidar_recogida_observaciones_recogida').value, document.getElementById('consolidar_recogida_destinatario').value, document.getElementById('consolidar_recogida_cp_destino').value, document.getElementById('consolidar_recogida_poblacion_destino').value, document.getElementById('consolidar_recogida_direccion_destino').value, document.getElementById('consolidar_recogida_telefono_destino').value, document.getElementById('consolidar_recogida_movil_destino').value, document.getElementById('consolidar_recogida_email_destino').value, document.getElementById('consolidar_recogida_observaciones_envio').value, document.getElementById('consolidar_recogida_servicio').value, document.getElementById('consolidar_recogida_departamento').value, document.getElementById('consolidar_recogida_referencia').value, document.getElementById('consolidar_recogida_reembolso').value, document.getElementById('consolidar_recogida_retorno').checked, document.getElementById('consolidar_recogida_sabado').checked, document.getElementById('consolidar_recogida_portes_debidos').checked, document.getElementById('consolidar_recogida_aviso_sms').checked, document.getElementById('consolidar_recogida_aviso_email_destino').checked, document.getElementById('consolidar_recogida_aviso_email_origen').checked, document.getElementById('consolidar_recogida_albaran_cliente').checked, document.getElementById('consolidar_recogida_bultos').value, document.getElementById('consolidar_recogida_peso').value, document.getElementById('consolidar_recogida_horario1_desde1').value, document.getElementById('consolidar_recogida_horario1_desde2').value, document.getElementById('consolidar_recogida_horario1_hasta1').value, document.getElementById('consolidar_recogida_horario1_hasta2').value, document.getElementById('consolidar_recogida_horario2_desde1').value, document.getElementById('consolidar_recogida_horario2_desde2').value, document.getElementById('consolidar_recogida_horario2_hasta1').value, document.getElementById('consolidar_recogida_horario2_hasta2').value, document.getElementById('consolidar_recogida_fecha').value, document.getElementById('consolidar_recogida_agencia_origen').value, document.getElementById('consolidar_recogida_kms_origen').value, document.getElementById('consolidar_recogida_agencia_destino').value, document.getElementById('consolidar_recogida_kms_destino').value, document.getElementById('consolidar_recogida_recogida').value, document.getElementById('consolidar_recogida_pais_origen').value, document.getElementById('consolidar_recogida_pais_destino').value);         
     }
     else
     {
        Swal.fire({
          text: error});

          document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
    }
}



function grabar_consolidar_recogida(remitente, cpOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, personaContacto, observacionesRecogida, destinatario, cpDestino, poblacionDestino, direccionDestino, telefonoDestino, movilDestino, emailDestino, observacionesEnvio, servicio, departamento, referencia, reembolso, retorno, sabado, portes, aviso_sms, email_destino, email_origen, albaran_cliente, bultos, peso, desde11, desde12, hasta11, hasta12, desde21, desde22, hasta21, hasta22, fecha, aOrigen, kmsOrigen, aDestino, kmsDestino, idRecogida, paisOrigen, paisDestino) {
  
  
  
    var grabar = true;
    
    var zonaOrigen = document.getElementById('consolidar_recogida_zona_origen').value;
    var zonaDestino = document.getElementById('consolidar_recogida_zona_destino').value;
    var ruta = document.getElementById('consolidar_recogida_ruta').value


    if((paisOrigen=="ESPAÑA" || paisOrigen=="PORTUGAL" || paisOrigen=="ANDORRA") && (paisDestino=="ESPAÑA" || paisDestino=="PORTUGAL" || paisDestino=="ANDORRA"))
    {
    }
    else
    {
     var combo = document.getElementById('consolidar_recogida_servicio');		
     ruta = $('option:selected', combo).attr("ruta");
     
     
     if(document.getElementById('consolidar_recogida_ruta').value=="6")
        aOrigen = "INT6";
    else if(document.getElementById('consolidar_recogida_ruta').value=="5")
        aOrigen = "MBXES";
    else if(document.getElementById('consolidar_recogida_ruta').value=="4")
        aOrigen = "PLWYS";
    
    
    zonaOrigen = "INT";
    kmsOrigen = "0";
    
    
    
    if(document.getElementById('consolidar_recogida_ruta').value=="6")
        aDestino = "INT6";
    else if(document.getElementById('consolidar_recogida_ruta').value=="5")
        aDestino = "MBXES";
    else if(document.getElementById('consolidar_recogida_ruta').value=="4")
        aDestino = "PLWYS";
    
    
    zonaDestino = "INT";
    kmsDestino = "0";
}


        //CODIGO FRANCISCO			
        $.ajax({
            url: 'preguntar_fecha_hora.php',
            success: function (response) {
                var diaActual = parseInt(response[0]);
                var mesActual = parseInt(response[1]);
                var anoActual = parseInt(response[2]);
                var horaActual = parseInt(response[3]);
                var minutoActual = parseInt(response[4]);


                desde11 = parseInt(desde11);
                desde12 = parseInt(desde12);
                hasta11 = parseInt(hasta11);
                hasta12 = parseInt(hasta12);

                desde21 = parseInt(desde21);
                desde22 = parseInt(desde22);
                hasta21 = parseInt(hasta21);
                hasta22 = parseInt(hasta22);


                var f = fecha.split("/");
                var dia = f[0];
                var mes = f[1];
                var ano = f[2];



                kmsOrigen = parseInt(kmsOrigen);
                kmsDestino = parseInt(kmsDestino);


                var servicioKms = "N";
                var servicioMediodia = "N";


                for (i = 0; i < servicios.length; i++)
                {
                    if (servicios[i][0] == servicio)
                    {
                        servicioKms = servicios[i][2];
                        servicioMediodia = parseInt(servicios[i][3]);
                    }
                }





                

                var paisOrigenCorrecto = false;		
                var i = 0;



                while (i < paises.length && paisOrigenCorrecto == false)
                {		
                   if (paises[i][0].toUpperCase() == paisOrigen.toUpperCase())
                   {
                      paisOrigenCorrecto = true;
                  }
                  
                  i = i + 1;
              }
              
              
              
              var paisDestinoCorrecto = false;

              i = 0;
              
              while (i < paises.length && paisDestinoCorrecto == false)
              {		
               if (paises[i][0].toUpperCase() == paisDestino.toUpperCase())
               {
                  paisDestinoCorrecto = true;
              }
              
              i = i + 1;
          }
          
          
          
          
          
          
          


          if (paisDestinoCorrecto==false || paisOrigenCorrecto==false)
          {
           console.log(-1);

           grabar = false;
           
           if (paisDestinoCorrecto==false && paisOrigenCorrecto==false)
           {
              Swal.fire({
                  text: "Los países indicados de origen y destino son incorrectos"});

                 document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
           }
          else if(paisDestinoCorrecto==false)
          {
              Swal.fire({
                  text: "El país de destino indicado es incorrecto"});

                document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
          }
          else
          {
              Swal.fire({
                  text: "El país de origen indicado es incorrecto"});
                
                document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
          }
      } 
      else if((paisOrigen != "ESPAÑA" && paisOrigen != "PORTUGAL" && paisOrigen != "ANDORRA") || (paisOrigen == "PORTUGAL" && paisDestino != "ESPAÑA") || (paisOrigen == "ANDORRA" && paisDestino != "ESPAÑA") || (paisDestino != "ESPAÑA" && paisDestino != "PORTUGAL" && paisDestino != "ANDORRA"))
      {
       if(telefonoOrigen.trim().length == 0 || movilDestino.trim().length == 0 || emailDestino.trim().length == 0)
       {
          console.log(0);
          
          grabar = false;
          Swal.fire({
              text: "Para poder realizar recogidas internacionales debe indicar un teléfono de origen, un móvil de destino y un email de destino"});ç
            
              document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
      }
      
  } 
  else if (isNaN(desde11) || isNaN(desde12) || isNaN(hasta11) || isNaN(hasta12))
  {
    grabar = false;
    Swal.fire({
      text: "Debe indicar un horario de recogida"});

      document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if ((anoActual > ano) || (anoActual == ano && mesActual > mes) || (anoActual == ano && mesActual == mes && diaActual > dia))
{
    grabar = false;
    Swal.fire({
      text: "No puede solicitar recogidas para días anteriores al actual"});

      document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if ((horaActual >= 14 && (horaActual < 16 || (horaActual == 16 && minutoActual == 0))) && (desde11 == 14 || desde11 == 15) && diaActual == dia && mesActual == mes && anoActual == ano)
{
    grabar = false;
    Swal.fire({
      text: "No puede solicitar recogidas de 14:00 a 16:00 en el horario actual"});

      document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if (paisOrigen == "PORTUGAL" && desde11 > 13 && ruta == "1")
{
    grabar = false;
    Swal.fire({
      text: "No puede solicitar recogidas en Portugal a partir de las 13:59h"});

      document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if ((hasta11 - desde11 < 2) || (hasta11 - desde11 == 0 && hasta12 - desde12 < 0))
{
    grabar = false;
    Swal.fire({
      text: "Debe dejar un margen mínimo de 2 horas"});

      document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if (horaActual > 17 && diaActual == dia && mesActual == mes && anoActual == ano)
{
    grabar = false;
    Swal.fire({
      text: "No puede solicitar recogidas para el mismo día a partir de las 17:00h"});

      document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if (hasta11 > 19 || (hasta11 == 19 && hasta12 > 0))
{
    grabar = false;
    Swal.fire({
      text: "No puede solicitar recogidas con un horario máximo superior a las 19:00h"});

      document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if (zonaOrigen != "CAN" && zonaOrigen != "CAM" && zonaDestino != "CAN" && zonaDestino != "CAM" && servicio == "48A")
{
   console.log(9);

   grabar = false;
   Swal.fire({
      text: "No puede grabar recogidas con el servicio 48A que no sea destino u origen las Islas Canarias"});

      document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if (diaActual == dia && mesActual == mes && anoActual == ano && (desde11 < horaActual || (desde11 == horaActual && desde12 < minutoActual)))
{
    grabar = false;
    Swal.fire({
      text: "La hora mínima no puede ser menor a la actual"});

      document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if ((isNaN(desde21) == false && (isNaN(desde22) || isNaN(hasta21) || isNaN(hasta22))) || (isNaN(desde22) == false && (isNaN(desde21) || isNaN(hasta21) || isNaN(hasta22))) || (isNaN(hasta21) == false && (isNaN(desde22) || isNaN(desde21) || isNaN(hasta22))) || (isNaN(hasta22) == false && (isNaN(desde22) || isNaN(hasta21) || isNaN(desde21))))
{
    grabar = false;
    Swal.fire({
      text: "Indique la hora opcional correctamente"});

      document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if (comprobacionEmail(emailDestino.trim()) == false)
{
    Swal.fire({
      text: "La cuenta de correo del destinatario no es válida"});
    grabar = false;

    document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if (comprobacionEmail(emailOrigen.trim()) == false)
{
    Swal.fire({
      text: "La cuenta de correo del remitente no es válida"});
    grabar = false;

    document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}
else if (servicioMediodia == true && zonaDestino != "PRO" && zonaDestino != "REG" && zonaDestino != "CAP" && zonaDestino != "AMC"  && zonaOrigen != "PRO" && zonaOrigen != "REG" && zonaOrigen != "CAP" && zonaOrigen != "AMC" && desde11 != 9 && hasta11 != 12)
{
   Swal.fire({
      text: "No puede usar el tipo de servicio seleccionado para envíos fuera de Cataluña con un horario diferente de 9:00 a 12:00"});
   grabar = false;

   document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
}





if (grabar == true)
{
    if (diaActual == dia && mesActual == mes && anoActual == ano && kmsOrigen > 0 && kmsOrigen < 100)
    {
        var mensaje = "La población de recogida tiene kilometraje. Puede aceptar el cargo para recogerla hoy o solicitarla para mañana de 09:00h a 13:00h sin cargo adicional.";

        if (isNaN(desde21) == false && isNaN(desde22) == false && isNaN(hasta21) == false && isNaN(hasta22) == false && ((desde21 != 16 || (desde21 == 16 && desde22 != 0)) || (hasta21 != 19 || (hasta21 == 19 && hasta22 != 0))))
        {
            mensaje = "La población de recogida tiene kilometraje. Puede aceptar el cargo para recogerla hoy o solicitarla para mañana de 09:00h a 13:00h y de 16:00h a 19:00h sin cargo adicional.";
        }

        if (confirm(mensaje))
        {
            grabar = true;
        }
        else
        {
            grabar = false;
        }
    }
    else if (diaActual == dia && mesActual == mes && anoActual == ano && kmsOrigen >= 100)
    {
        var mensaje = "La población de recogida tiene kilometraje. Puede aceptar el cargo para recogerla hoy o solicitarla para mañana de 09:00h a 14:00h sin cargo adicional.";

        if (isNaN(desde21) == false && isNaN(desde22) == false && isNaN(hasta21) == false && isNaN(hasta22) == false && ((desde21 != 16 || (desde21 == 16 && desde22 != 0)) || (hasta21 != 19 || (hasta21 == 19 && hasta22 != 0))))
        {
            mensaje = "La población de recogida tiene kilometraje. Puede aceptar el cargo para recogerla hoy o solicitarla para mañana de 09:00h a 14:00h y de 16:00h a 19:00h sin cargo adicional.";
        }

        if (confirm(mensaje))
        {
            grabar = true;
        }
        else
        {
            grabar = false;
        }
    }
    else if (diaActual == dia && mesActual == mes && anoActual == ano && servicio == "48C")
    {
        if (confirm("Las recogidas con servicio 48H tienen cargo por recogerlas el mismo día, puede aceptar el cargo o solicitarlas para mañana de 09:00h a 13:00h."))
        {
            grabar = true;
        }
        else
        {
            grabar = false;
            document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
        }
    }

    else if ((diaActual != dia || mesActual != mes || anoActual != ano) && kmsOrigen > 0 && kmsOrigen < 100)
    {
        var mensaje = "";


        if (((desde11 != 9 || (desde11 == 9 && desde12 != 0)) || (hasta11 != 13 || (hasta11 == 13 && hasta12 != 0))))
        {
            mensaje = "La población de recogida tiene kilometraje. Esta recogida tendrá un cargo ya que el horario de recogida no es de 09:00h a 13:00h, ¿acepta el cargo?"
        }

        if (isNaN(desde21) == false && isNaN(desde22) == false && isNaN(hasta21) == false && isNaN(hasta22) == false && ((desde21 != 16 || (desde21 == 16 && desde22 != 0)) || (hasta21 != 19 || (hasta21 == 19 && hasta22 != 0))))
        {
            mensaje = "La población de recogida tiene kilometraje. Esta recogida tendrá un cargo ya que el horario de recogida no es de 09:00h a 13:00h y de 16:00h a 19:00h, ¿acepta el cargo?";
        }


        if (mensaje != "")
        {
            if (confirm(mensaje))
            {
                grabar = true;
            }
            else
            {
                grabar = false;
                document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
            }
        }
    }
    else if ((diaActual != dia || mesActual != mes || anoActual != ano) && kmsOrigen >= 100)
    {
        var mensaje = "";


        if (((desde11 != 9 || (desde11 == 9 && desde12 != 0)) || (hasta11 != 14 || (hasta11 == 14 && hasta12 != 0))))
        {
            mensaje = "La población de recogida tiene kilometraje. Esta recogida tendrá un cargo ya que el horario de recogida no es de 09:00h a 14:00h, ¿acepta el cargo?"
        }

        if (isNaN(desde21) == false && isNaN(desde22) == false && isNaN(hasta21) == false && isNaN(hasta22) == false && ((desde21 != 16 || (desde21 == 16 && desde22 != 0)) || (hasta21 != 19 || (hasta21 == 19 && hasta22 != 0))))
        {
            mensaje = "La población de recogida tiene kilometraje. Esta recogida tendrá un cargo ya que el horario de recogida no es de 09:00h a 14:00h y de 16:00h a 19:00h, ¿acepta el cargo?";
        }


        if (mensaje != "")
        {
            if (confirm(mensaje))
            {
                grabar = true;
            }
            else
            {
                grabar = false;
                document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
            }
        }
    }
    else if ((diaActual != dia || mesActual != mes || anoActual != ano) && servicio == "48C")
    {
        var mensaje = "";


        if (((desde11 != 9 || (desde11 == 9 && desde12 != 0)) || (hasta11 != 13 || (hasta11 == 13 && hasta12 != 0))))
        {
            mensaje = "Las recogidas con servicio 48H para días diferentes al actual tienen cargo si el horario es diferente de 09:00h a 13:00h, ¿acepta el cargo?"
        }

        if (isNaN(desde21) == false && isNaN(desde22) == false && isNaN(hasta21) == false && isNaN(hasta22) == false && ((desde21 != 16 || (desde21 == 16 && desde22 != 0)) || (hasta21 != 19 || (hasta21 == 19 && hasta22 != 0))))
        {
            mensaje = "Las recogidas con servicio 48H para días diferentes al actual tienen cargo si el horario es diferente de 09:00h a 13:00h y de 16:00h a 19:00h, ¿acepta el cargo?";
        }


        if (mensaje != "")
        {
            if (confirm(mensaje))
            {
                grabar = true;
            }
            else
            {
                grabar = false;
                document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
            }
        }
    }


    if (servicioKms == "S" && kmsDestino > 0)
    {
        if (confirm("Este destinatario puede tener costes adicionales por kilometraje (" + kmsDestino + "kms) con el tipo de servicio seleccionado, ¿acepta el cargo?"))
        {
            grabar = true;
        }
        else
        {
            grabar = false;
            document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
        }
    }



    if (isNaN(desde21))
        desde21 = "";

    if (isNaN(desde22))
        desde22 = "";

    if (isNaN(hasta21))
        hasta21 = "";

    if (isNaN(hasta22))
        hasta22 = "";

    var parametros = {"cp": cpOrigen, "pais": "ESPAÑA"};
    $.ajax({
        data: parametros,
        url: 'consulta_restricciones_coronavirus.php?recogida=1',
        type: 'post',
        async: false,
        success: function (response) {
            if (response == "exisite") {
                                //error = "Ante la actual situación provocada por el brote de COVID-19 y siguiendo los consejos de las autoridades sanitarias, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                                error = "Ante la actual situación meteorologica, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                                virus = true;
                                //alert(error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Advertencia',
                                    text: error
                                });
                                grabar = grabar && false;
                                document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
                            } 
                        }
                    });
    
    var parametros = {"cp": cpDestino, "pais": "ESPAÑA"};
    $.ajax({
        data: parametros,
        url: 'consulta_restricciones_coronavirus.php?recogida=1',
        type: 'post',
        async: false,
        success: function (response) {
            if (response == "exisite") {
                                //error = "Ante la actual situación provocada por el brote de COVID-19 y siguiendo los consejos de las autoridades sanitarias, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                                error = "Ante la actual situación meteorologica, no se podrá prestar servicio de entrega y recogida hasta nuevo aviso en este código postal.";
                                virus = true;
                                //alert(error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Advertencia',
                                    text: error
                                });
                                grabar = grabar && false;
                                document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
                            } 
                        }
                    });

    if(paisOrigen.toUpperCase() == "REINO UNIDO"){
        grabar = false;
        Swal.fire({
            icon: 'error',
            title: 'Advertencia',
            text: 'No es posible realizar recogidas con origen a REINO UNIDO'
        });

        document.getElementById('boton_consolidar_recogida_guardar').disabled = false;
    }
    
    if (grabar == true)
    {
        var parametros = {"remitente": remitente, "cpOrigen": cpOrigen, "poblacionOrigen": poblacionOrigen, "direccionOrigen": direccionOrigen, "telefonoOrigen": telefonoOrigen, "emailOrigen": emailOrigen, "personaContacto": personaContacto, "observacionesRecogida": observacionesRecogida, "destinatario": destinatario, "cpDestino": cpDestino, "poblacionDestino": poblacionDestino, "direccionDestino": direccionDestino, "telefonoDestino": telefonoDestino, "movilDestino": movilDestino, "emailDestino": emailDestino, "observacionesEnvio": observacionesEnvio, "servicio": servicio, "departamento": departamento, "referencia": referencia, "reembolso": reembolso, "retorno": retorno, "sabado": sabado, "portes": portes, "aviso_sms": aviso_sms, "email_destino": email_destino, "email_origen": email_origen, "albaran_cliente": albaran_cliente, "vehiculo": "2", "bultos": bultos, "peso": peso, "desde11": desde11, "desde12": desde12, "hasta11": hasta11, "hasta12": hasta12, "desde21": desde21, "desde22": desde22, "hasta21": hasta21, "hasta22": hasta22, "dia": dia, "mes": mes, "ano": ano, "aOrigen": aOrigen, "kmsOrigen": kmsOrigen, "aDestino": aDestino, "kmsDestino": kmsDestino, "idRecogida": idRecogida, "ruta": ruta, "paisOrigen": paisOrigen, "paisDestino": paisDestino}
        
        
        console.log(parametros);
        $('#sombra').fadeOut(100);

        $.ajax({
            data: parametros,
            url: 'consolidar_recogida.php',
            type: 'post',
            success: function (response) {

                cargar_recogidas_consolidar();
                cargar_recogidas();
                $('#sombra').fadeOut(100);
                limpiar_formulario_nueva_recogida();

                document.getElementById('boton_consolidar_recogida_guardar').disabled = false;

            }
        });
        
    }
}

}, dataType: "json"
});
}
</script>

<?php
$idCliente = $_SESSION["idCliente"];
$servicios = $_SESSION["serviciosRecogidas"];

$recogida = $_POST["recogida"];


$consulta = "SELECT re.error, re.idRecogida, re.codigoDepartamento, re.remitente, re.codigoPostalOrigen, re.poblacionOrigen, re.direccionOrigen, re.telefonoOrigen, re.observacionesRecogida, re.emailOrigen, re.personaContacto, re.destinatario, re.codigoPostalDestino, re.poblacionDestino, re.direccionDestino, re.telefonoDestino, re.movilDestino, re.observacionesEnvio, re.emailDestino, re.aOrigen, re.aDestino, re.kmOrigen, re.kmDestino, re.bultos, re.peso, re.servicio, re.fecha, d.codigo, d.nombre, re.referencia, re.rembolso, re.retorno, re.sabado, re.portes, re.avisoSMS, re.avisoEmailDestino, re.avisoEmailOrigen, re.albaranCliente, re.horaMinima, re.horaMaxima, re.horaMinima2, re.horaMaxima2, re.paisOrigen, re.paisDestino, re.ruta, re.idProvincia, re.zonaOrigen, re.zonaDestino FROM recogidaserror re LEFT JOIN departamentos d ON d.codigo=re.codigoDepartamento AND d.idCliente=re.idCliente WHERE re.idRecogida='$recogida'";
//					0			1					2					3					4					5					6					7						8					9				10					11					12						13					14					15					16					17				18				 19				20			21			22			23			24		25			26			27		28			29				30			31			32			33			34					35					36					37				38			39				40				41
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $dia = substr($pos[26], 8, 2);
    $mes = substr($pos[26], 5, 2);
    $ano = substr($pos[26], 0, 4);

    $fecha = $dia . "/" . $mes . "/" . $ano;

    $desde11 = "";
    $desde12 = "";
    $hasta11 = "";
    $hasta12 = "";

    $desde21 = "";
    $desde22 = "";
    $hasta21 = "";
    $hasta22 = "";

    if (strpos($pos[38], ":") !== false) {
        $horas = explode(":", $pos[38]);

        $desde11 = $horas[0];
        $desde12 = $horas[1];
    }

    if (strpos($pos[39], ":") !== false) {
        $horas = explode(":", $pos[39]);

        $hasta11 = $horas[0];
        $hasta12 = $horas[1];
    }

    if (strpos($pos[40], ":") !== false) {
        $horas = explode(":", $pos[40]);

        $desde21 = $horas[0];
        $desde22 = $horas[1];
    }

    if (strpos($pos[41], ":") !== false) {
        $horas = explode(":", $pos[41]);

        $hasta21 = $horas[0];
        $hasta22 = $horas[1];
    }


    if ($pos[31] == "S") {
        ?><script>
            document.getElementById('consolidar_recogida_retorno').checked = true;
            </script><?php
        }


        if ($pos[32] == "S") {
            ?><script>
                document.getElementById('consolidar_recogida_sabado').checked = true;
                </script><?php
            }


            if ($pos[33] == "D") {
                ?><script>
                    document.getElementById('consolidar_recogida_portes_debidos').checked = true;
                    </script><?php
                }


                if ($pos[34] == "S") {
                    ?><script>
                        document.getElementById('consolidar_recogida_aviso_sms').checked = true;
                        </script><?php
                    }


                    if ($pos[35] == "S") {
                        ?><script>
                            document.getElementById('consolidar_recogida_aviso_email_destino').checked = true;
                            </script><?php
                        }


                        if ($pos[36] == "S") {
                            ?><script>
                                document.getElementById('consolidar_recogida_aviso_email_origen').checked = true;
                                </script><?php
                            }


                            if ($pos[37] == "S") {
                                ?><script>
                                    document.getElementById('consolidar_recogida_albaran_cliente').checked = true;
                                    </script><?php
                                }




                                if (strpos($pos['error'], "El departamento") !== false) {
                                    ?><script>
                                        document.getElementById('consolidar_recogida_dpt_texto').classList.add('consolidar_error');
                                        </script><?php
                                    }


                                    if (strpos($pos['error'], "No puede grabar recogidas con fechas anteriores a la actual") !== false) {
                                        ?><script>
                                            document.getElementById('consolidar_recogida_fecha_horas_texto').classList.add('consolidar_error');
                                            </script><?php
                                        }


                                        if (strpos($pos['error'], "No puede grabar recogidas con fecha Sabado o Domingo") !== false) {
                                            ?><script>
                                                document.getElementById('consolidar_recogida_fecha_horas_texto').classList.add('consolidar_error');
                                                </script><?php
                                            }


                                            if (strpos($pos['error'], "Debe dejar un margen de 2 horas") !== false) {
                                                ?><script>
                                                    document.getElementById('consolidar_recogida_fecha_horas_texto').classList.add('consolidar_error');
                                                    </script><?php
                                                }


                                                if (strpos($pos['error'], "No puede solicitar una recogida con una hora inferior a la actual") !== false) {
                                                    ?><script>
                                                        document.getElementById('consolidar_recogida_fecha_horas_texto').classList.add('consolidar_error');
                                                        </script><?php
                                                    }


                                                    if (strpos($pos['error'], "El formato de la hora desde es incorrecto") !== false) {
                                                        ?><script>
                                                            document.getElementById('consolidar_recogida_fecha_horas_texto').classList.add('consolidar_error');
                                                            </script><?php
                                                        }


                                                        if (strpos($pos['error'], "El formato de la hora hasta es incorrecto") !== false) {
                                                            ?><script>
                                                                document.getElementById('consolidar_recogida_fecha_horas_texto').classList.add('consolidar_error');
                                                                </script><?php
                                                            }


                                                            if (strpos($pos['error'], "Tipo de Servicio inexistente") !== false) {
                                                                ?><script>
                                                                    document.getElementById('consolidar_recogida_servicio_texto').classList.add('consolidar_error');
                                                                    </script><?php
                                                                }


                                                                if (strpos($pos['error'], "El campo bultos debe ser numerico") !== false) {
                                                                    ?><script>
                                                                        document.getElementById('consolidar_recogida_bultos_texto').classList.add('consolidar_error');
                                                                        </script><?php
                                                                    }


                                                                    if (strpos($pos['error'], "El recogida debe tener minimo 1 bulto") !== false) {
                                                                        ?><script>
                                                                            document.getElementById('consolidar_recogida_bultos_texto').classList.add('consolidar_error');
                                                                            </script><?php
                                                                        }
                                                                        
                                                                        
                                                                        if (strpos($pos['error'], "Las recogidas internacionales son monoboulto") !== false) {
                                                                            ?><script>
                                                                                document.getElementById('consolidar_recogida_bultos_texto').classList.add('consolidar_error');
                                                                                </script><?php
                                                                            }


                                                                            if (strpos($pos['error'], "El campo peso debe ser numerico") !== false) {
                                                                                ?><script>
                                                                                    document.getElementById('consolidar_recogida_peso_texto').classList.add('consolidar_error');
                                                                                    </script><?php
                                                                                }


                                                                                if (strpos($pos['error'], "El campo reembolso debe ser numerico") !== false) {
                                                                                    ?><script>
                                                                                        document.getElementById('consolidar_recogida_reembolso_texto').classList.add('consolidar_error');
                                                                                        </script><?php
                                                                                    }
                                                                                    
                                                                                    
                                                                                    if (strpos($pos['error'], "No puede realizar envios internacionales con reembolso") !== false) {
                                                                                        ?><script>
                                                                                            document.getElementById('consolidar_recogida_reembolso_texto').classList.add('consolidar_error');
                                                                                            </script><?php
                                                                                        }


                                                                                        if (strpos($pos['error'], "Debe indicar un destinatario") !== false) {
                                                                                            ?><script>
                                                                                                document.getElementById('consolidar_recogida_destinatario_texto').classList.add('consolidar_error');
                                                                                                </script><?php
                                                                                            }


                                                                                            if (strpos($pos['error'], "Debe indicar un remitente") !== false) {
                                                                                                ?><script>
                                                                                                    document.getElementById('consolidar_recogida_remitente_texto').classList.add('consolidar_error');
                                                                                                    </script><?php
                                                                                                }


                                                                                                if (strpos($pos['error'], "Debe indicar una direccion de destino") !== false) {
                                                                                                    ?><script>
                                                                                                        document.getElementById('consolidar_recogida_direccion_destino_texto').classList.add('consolidar_error');
                                                                                                        </script><?php
                                                                                                    }


                                                                                                    if (strpos($pos['error'], "Debe indicar una dirección de origen") !== false) {
                                                                                                        ?><script>
                                                                                                            document.getElementById('consolidar_recogida_direccion_origen_texto').classList.add('consolidar_error');
                                                                                                            </script><?php
                                                                                                        }


                                                                                                        if (strpos($pos['error'], "Código Postal de destino Incorrecto") !== false) {
                                                                                                            ?><script>
                                                                                                                document.getElementById('consolidar_recogida_cp_destino_texto').classList.add('consolidar_error');
                                                                                                                </script><?php
                                                                                                            }

                                                                                                            if (strpos($pos['error'], "Código Postal de origen Incorrecto") !== false) {
                                                                                                                ?><script>
                                                                                                                    document.getElementById('consolidar_recogida_cp_origen_texto').classList.add('consolidar_error');
                                                                                                                    </script><?php
                                                                                                                }

                                                                                                                if (strpos($pos['error'], "No se encuentra la agencia de destino para la ruta") !== false) {
                                                                                                                    ?><script>
                                                                                                                        document.getElementById('consolidar_recogida_cp_destino_texto').classList.add('consolidar_error');
                                                                                                                        </script><?php
                                                                                                                    }

                                                                                                                    if (strpos($pos['error'], "No se encuentra la agencia de origen para la ruta") !== false) {
                                                                                                                        ?><script>
                                                                                                                            document.getElementById('consolidar_recogida_cp_origen_texto').classList.add('consolidar_error');
                                                                                                                            </script><?php
                                                                                                                        }

                                                                                                                        if (strpos($pos['error'], "La referencia") !== false) {
                                                                                                                            ?><script>
                                                                                                                                document.getElementById('consolidar_recogida_cp_destino_texto').classList.add('consolidar_error');
                                                                                                                                </script><?php
                                                                                                                            }
                                                                                                                            ?>

                                                                                                                            <input class="input" type="hidden" name="consolidar_recogida_recogida" id="consolidar_recogida_recogida" value="<?php echo $pos[1]; ?>"/>
                                                                                                                            <input class="input" type="hidden" name="consolidar_recogida_departamento" id="consolidar_recogida_departamento" value="<?php echo $pos[2]; ?>"/>

                                                                                                                            <input class="input" type="hidden" name="consolidar_recogida_ruta" id="consolidar_recogida_ruta" value="<?php echo $pos[44]; ?>"/>
                                                                                                                            <input class="input" type="hidden" name="consolidar_recogida_provincia" id="consolidar_recogida_provincia" value="<?php echo $pos[45]; ?>"/>
                                                                                                                            <input class="input" type="hidden" name="consolidar_recogida_zona_origen" id="consolidar_recogida_zona_origen" value="<?php echo $pos[46]; ?>"/>
                                                                                                                            <input class="input" type="hidden" name="consolidar_recogida_zona_destino" id="consolidar_recogida_zona_destino" value="<?php echo $pos[47]; ?>"/>
                                                                                                                            
                                                                                                                            <input class="input" type="hidden" name="consolidar_recogida_agencia_origen" id="consolidar_recogida_agencia_origen" value="<?php echo $pos[19]; ?>"/>
                                                                                                                            <input class="input" type="hidden" name="consolidar_recogida_agencia_destino" id="consolidar_recogida_agencia_destino" value="<?php echo $pos[20]; ?>"/>
                                                                                                                            <input class="input" type="hidden" name="consolidar_recogida_kms_origen" id="consolidar_recogida_kms_origen" value="<?php echo $pos[21]; ?>"/>
                                                                                                                            <input class="input" type="hidden" name="consolidar_recogida_kms_destino" id="consolidar_recogida_kms_destino" value="<?php echo $pos[22]; ?>"/>


                                                                                                                            <div style="float:left; width:100%;">
                                                                                                                                <div style="float:left; width:252px; margin-bottom:13px;">
                                                                                                                                    <div style="float:left"><img src="img/resumen_origen.png" width="20" height="16" /></div>
                                                                                                                                    <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'">Origen</div>
                                                                                                                                </div>

                                                                                                                                <div style="float:left; width:252px; margin-left:20px; margin-bottom:13px;">
                                                                                                                                    <div style="float:left"><img src="img/resumen_destino.png" width="19" height="15" /></div>
                                                                                                                                    <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'">Destino</div>
                                                                                                                                </div>

                                                                                                                                <div style="float:left; width:252px;">
                                                                                                                                   <div style="float:left; width:100%; ">
                                                                                                                                    <div class="consolidar" id="consolidar_recogida_pais_origen_texto" onclick="div_click('consolidar_recogida_pais_origen')" onmouseover="div_over('consolidar_recogida_pais_origen')" onmouseout="div_out('consolidar_recogida_pais_origen')"><?php echo $pos[42]; ?></div><div id="consolidar_recogida_pais_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                                    <input class="input" type="text" name="consolidar_recogida_pais_origen" id="consolidar_recogida_pais_origen" placeholder="País" style="width:220px; float:left; display:none" value="<?php echo $pos[42]; ?>" onblur="input_out('consolidar_recogida_pais_origen')" onKeyUp="            			                        
                                                                                                                                    if (event.keyCode == 13) {
                                                                                                                                    seleccionar_pais_intro(this.value, 'listado_consolidar_recogida_pais_origen');
                                                                                                                                }
                                                                                                                                else
                                                                                                                                {
                                                                                                                                    buscar_paises(this.value, 'listado_consolidar_recogida_pais_origen');
                                                                                                                                }"/>
                                                                                                                                
                                                                                                                                <div id="listado_consolidar_recogida_pais_origen" class="listado_busquedas" style="float:left; width: 240px; margin-top: 30px; max-height: 256px; overflow: auto;"></div>
                                                                                                                            </div>
                                                                                                                            
                                                                                                                            
                                                                                                                            
                                                                                                                            <div style="float:left; width:100%;margin-top:10px;">
                                                                                                                                <div class="consolidar" id="consolidar_recogida_remitente_texto" onclick="div_click('consolidar_recogida_remitente')" onmouseover="div_over('consolidar_recogida_remitente')" onmouseout="div_out('consolidar_recogida_remitente')">Remitente: <?php echo $pos[3]; ?></div><div id="consolidar_recogida_remitente_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                                <input class="input" type="text" name="consolidar_recogida_remitente" id="consolidar_recogida_remitente" placeholder="Remitente" style="width:220px; float:left; display:none" value="<?php echo $pos[3]; ?>" onblur="input_out('consolidar_recogida_remitente')"/>
                                                                                                                            </div>

                                                                                                                            <div style="float:left; width:100%; margin-top:10px;">
                                                                                                                                <div class="consolidar" id="consolidar_recogida_contacto_texto" onclick="div_click('consolidar_recogida_contacto')" onmouseover="div_over('consolidar_recogida_contacto')" onmouseout="div_out('consolidar_recogida_contacto')">Contacto: <?php echo $pos[10]; ?></div><div id="consolidar_recogida_contacto_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                                <input class="input" type="text" name="consolidar_recogida_contacto" id="consolidar_recogida_contacto" placeholder="Contacto" style="width:220px; float:left; display:none" value="<?php echo $pos[10]; ?>" onblur="input_out('consolidar_recogida_contacto')"/>
                                                                                                                            </div>

                                                                                                                            <div style="float:left; width:100%; margin-top:10px;">
                                                                                                                                <div class="consolidar" id="consolidar_recogida_direccion_origen_texto" onclick="div_click('consolidar_recogida_direccion_origen')" onmouseover="div_over('consolidar_recogida_direccion_origen')" onmouseout="div_out('consolidar_recogida_direccion_origen')"><?php echo $pos[6]; ?></div><div id="consolidar_recogida_direccion_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                                <input class="input" type="text" name="consolidar_recogida_direccion_origen" id="consolidar_recogida_direccion_origen" placeholder="Dirección" style="width:220px; float:left; display:none" value="<?php echo $pos[6]; ?>"  onblur="input_out('consolidar_recogida_direccion_origen')"/>
                                                                                                                            </div>

                                                                                                                            <div style="float:left; width:100%; margin-top:10px;">
                                                                                                                                <div class="consolidar" id="consolidar_recogida_cp_origen_texto" onclick="div_click('consolidar_recogida_cp_origen')" onmouseover="div_over('consolidar_recogida_cp_origen')" onmouseout="div_out('consolidar_recogida_cp_origen')"><?php echo $pos[4]; ?></div><div id="consolidar_recogida_cp_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                                <input class="input_buscar" type="text" name="consolidar_recogida_cp_origen" id="consolidar_recogida_cp_origen" placeholder="C.P." style="width:220px; float:left; display:none" value="<?php echo $pos[4]; ?>" onkeyup="
                                                                                                                                
                                                                                                                                if(document.getElementById('consolidar_recogida_pais_origen').value=='ESPAÑA' || document.getElementById('consolidar_recogida_pais_origen').value=='PORTUGAL' || document.getElementById('consolidar_recogida_pais_origen').value=='ANDORRA')
                                                                                                                                {
                                                                                                                                    
                                                                                                                                    if (event.keyCode == 8)
                                                                                                                                    {
                                                                                                                                        document.getElementById('consolidar_recogida_poblacion_origen').value = '';
                                                                                                                                        buscar_poblacion_nueva_recogida(this.value, 'listado_consolidar_buscar_origen');
                                                                                                                                    }
                                                                                                                                    else if (event.keyCode == 13)
                                                                                                                                    {
                                                                                                                                        seleccionar_poblacion_intro(this.value, 'listado_consolidar_buscar_origen')
                                                                                                                                    }
                                                                                                                                    else
                                                                                                                                    {
                                                                                                                                        buscar_poblacion_nueva_recogida(this.value, 'listado_consolidar_buscar_origen')
                                                                                                                                    }
                                                                                                                                }" onblur="if (document.getElementById('consolidar_recogida_cp_origen').value == '' || document.getElementById('consolidar_recogida_poblacion_origen').value == '')
                                                                                                                                {
                                                                                                                                    document.getElementById('consolidar_recogida_cp_origen').value = '';
                                                                                                                                    document.getElementById('consolidar_recogida_poblacion_origen').value = '';
                                                                                                                                }
                                                                                                                                input_out('consolidar_recogida_cp_origen');
                                                                                                                                " />
                                                                                                                                <div id="listado_consolidar_buscar_origen" class="listado_busquedas" style="float:left; width: 240px; margin-top: 30px;"></div>
                                                                                                                            </div>
                                                                                                                            
                                                                                                                            
                                                                                                                            
                                                                                                                            
                                                                                                                            
                                                                                                                            <div style="float:left; width:100%; margin-top:10px;">
                                                                                                                                <div class="consolidar" id="consolidar_recogida_poblacion_origen_texto" 
                                                                                                                                onclick="
                                                                                                                                if(document.getElementById('consolidar_recogida_pais_origen').value!='ESPAÑA' && document.getElementById('consolidar_recogida_pais_origen').value!='PORTUGAL' && document.getElementById('consolidar_recogida_pais_origen').value!='ANDORRA')
                                                                                                                                {
                                                                                                                                   div_click('consolidar_recogida_poblacion_origen');
                                                                                                                               }"
                                                                                                                               
                                                                                                                               onmouseover="
                                                                                                                               if(document.getElementById('consolidar_recogida_pais_origen').value!='ESPAÑA' && document.getElementById('consolidar_recogida_pais_origen').value!='PORTUGAL' && document.getElementById('consolidar_recogida_pais_origen').value!='ANDORRA')
                                                                                                                               {
                                                                                                                                   div_over('consolidar_recogida_poblacion_origen');
                                                                                                                               }" 
                                                                                                                               onmouseout="div_out('consolidar_recogida_poblacion_origen')"><?php echo $pos[5]; ?></div><div id="consolidar_recogida_poblacion_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                               <input class="input_buscar" type="text" name="consolidar_recogida_poblacion_origen" id="consolidar_recogida_poblacion_origen" placeholder="Población" style="width:220px; float:left; display:none" value="<?php echo $pos[5]; ?>" onkeyup="" />
                                                                                                                           </div>
                                                                                                                           
                                                                                                                           

                                                                                                                           <div style="float:left; width:100%; margin-top:10px;">
                                                                                                                            <div class="consolidar" id="consolidar_recogida_telefono_origen_texto" onclick="div_click('consolidar_recogida_telefono_origen')" onmouseover="div_over('consolidar_recogida_telefono_origen')" onmouseout="div_out('consolidar_recogida_telefono_origen')">Teléfono: <?php echo $pos[7]; ?></div><div id="consolidar_recogida_telefono_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                            <input class="input" type="text" name="consolidar_recogida_telefono_origen" id="consolidar_recogida_telefono_origen" placeholder="Teléfono" style="width:220px; float:left; display:none" value="<?php echo $pos[7]; ?>" onblur="input_out('consolidar_recogida_telefono_origen')"/>
                                                                                                                        </div>


                                                                                                                        <div style="float:left; width:100%; margin-top:10px;">
                                                                                                                            <div class="consolidar" id="consolidar_recogida_email_origen_texto" onclick="div_click('consolidar_recogida_email_origen')" onmouseover="div_over('consolidar_recogida_email_origen')" onmouseout="div_out('consolidar_recogida_email_origen')">Email: <?php echo $pos[9]; ?></div><div id="consolidar_recogida_email_origen_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                            <input class="input" type="text" name="consolidar_recogida_email_origen" id="consolidar_recogida_email_origen" placeholder="Email" style="width:220px; float:left; display:none" value="<?php echo $pos[9]; ?>" onblur="input_out('consolidar_recogida_email_origen')"/>
                                                                                                                        </div>

                                                                                                                        <div style="float:left; width:100%; margin-top:10px;">
                                                                                                                            <div class="consolidar" id="consolidar_recogida_observaciones_recogida_texto" onclick="div_click('consolidar_recogida_observaciones_recogida')" onmouseover="div_over('consolidar_recogida_observaciones_recogida')" onmouseout="div_out('consolidar_recogida_observaciones_recogida')">Observaciones: <?php echo $pos[8]; ?></div><div id="consolidar_recogida_observaciones_recogida_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                            <input class="input" type="text" name="consolidar_recogida_observaciones_recogida" id="consolidar_recogida_observaciones_recogida" placeholder="Observaciones" style="width:220px; float:left; display:none" value="<?php echo $pos[8]; ?>" onblur="input_out('consolidar_recogida_observaciones_recogida')"/>
                                                                                                                        </div>
                                                                                                                    </div>




                                                                                                                    <div style="float:left; width:252px; margin-left:20px;">
                                                                                                                       <div style="float:left; width:100%; ">
                                                                                                                        <div class="consolidar" id="consolidar_recogida_pais_destino_texto" onclick="div_click('consolidar_recogida_pais_destino')" onmouseover="div_over('consolidar_recogida_pais_destino')" onmouseout="div_out('consolidar_recogida_pais_destino')"><?php echo $pos[43]; ?></div><div id="consolidar_recogida_pais_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                        <input class="input" type="text" name="consolidar_recogida_pais_destino" id="consolidar_recogida_pais_destino" placeholder="País" style="width:220px; float:left; display:none" value="<?php echo $pos[43]; ?>" 
                                                                                                                        onblur="
                                                                                                                        if(document.getElementById('consolidar_recogida_pais_destino_texto').innerHtml=='')
                                                                                                                        {
                                                                                                                           document.getElementById('consolidar_recogida_pais_destino'),value='ESPAÑA';
                                                                                                                       }
                                                                                                                       
                                                                                                                       input_out('consolidar_recogida_pais_destino')" 
                                                                                                                       onKeyUp=" 
                                                                                                                       document.getElementById('consolidar_recogida_pais_destino_texto').innerHtml='';
                                                                                                                       
                                                                                                                       if (event.keyCode == 13) {
                                                                                                                       seleccionar_pais_intro(this.value, 'listado_consolidar_recogida_pais_destino');
                                                                                                                   }
                                                                                                                   else
                                                                                                                   {
                                                                                                                    buscar_paises(this.value, 'listado_consolidar_recogida_pais_destino');
                                                                                                                }"/>
                                                                                                                
                                                                                                                <div id="listado_consolidar_recogida_pais_destino" class="listado_busquedas" style="float:left; width: 240px; margin-top: 30px; max-height: 256px; overflow: auto;"></div>
                                                                                                            </div>
                                                                                                            
                                                                                                            
                                                                                                            
                                                                                                            
                                                                                                            
                                                                                                            <div style="float:left; width:100%; margin-top:10px;">
                                                                                                                <div class="consolidar" id="consolidar_recogida_destinatario_texto" onclick="div_click('consolidar_recogida_destinatario')" onmouseover="div_over('consolidar_recogida_destinatario')" onmouseout="div_out('consolidar_recogida_destinatario')">Destinatario: <?php echo $pos[11]; ?></div><div id="consolidar_recogida_destinatario_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                <input class="input" type="text" name="consolidar_recogida_destinatario" id="consolidar_recogida_destinatario" placeholder="Destinatario" style="width:220px; float:left; display:none" value="<?php echo $pos[11]; ?>" onblur="input_out('consolidar_recogida_destinatario')"/>
                                                                                                            </div>

                                                                                                            <div style="float:left; width:100%; margin-top:10px;">
                                                                                                                <div class="consolidar" id="consolidar_recogida_direccion_destino_texto" onclick="div_click('consolidar_recogida_direccion_destino')" onmouseover="div_over('consolidar_recogida_direccion_destino')" onmouseout="div_out('consolidar_recogida_direccion_destino')"><?php echo $pos[14]; ?></div><div id="consolidar_recogida_direccion_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                <input class="input" type="text" name="consolidar_recogida_direccion_destino" id="consolidar_recogida_direccion_destino" placeholder="Dirección" style="width:220px; float:left; display:none" value="<?php echo $pos[14]; ?>"  onblur="input_out('consolidar_recogida_direccion_destino')"/>
                                                                                                            </div>

                                                                                                            <div style="float:left; width:100%; margin-top:10px;">
                                                                                                                <div class="consolidar" id="consolidar_recogida_cp_destino_texto" onclick="div_click('consolidar_recogida_cp_destino')" onmouseover="div_over('consolidar_recogida_cp_destino')" onmouseout="div_out('consolidar_recogida_cp_destino')"><?php echo $pos[12]; ?></div><div id="consolidar_recogida_cp_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                <input class="input_buscar" type="text" name="consolidar_recogida_cp_destino" id="consolidar_recogida_cp_destino" placeholder="Destino" style="width:220px; float:left; display:none" value="<?php echo $pos[12]; ?>"  onkeyup="
                                                                                                                
                                                                                                                if(document.getElementById('consolidar_recogida_pais_destino').value=='ESPAÑA' || document.getElementById('consolidar_recogida_pais_destino').value=='PORTUGAL' || document.getElementById('consolidar_recogida_pais_destino').value=='ANDORRA')
                                                                                                                {
                                                                                                                    
                                                                                                                    
                                                                                                                   if (event.keyCode == 8)
                                                                                                                   {
                                                                                                                    document.getElementById('consolidar_recogida_poblacion_destino').value = '';
                                                                                                                    buscar_poblacion_nueva_recogida(this.value, 'listado_consolidar_buscar_destino'); }
                                                                                                                    else if (event.keyCode == 13)
                                                                                                                    {
                                                                                                                        seleccionar_poblacion_intro(this.value, 'listado_consolidar_buscar_destino')
                                                                                                                    }
                                                                                                                    else
                                                                                                                    {
                                                                                                                        buscar_poblacion_nueva_recogida(this.value, 'listado_consolidar_buscar_destino')
                                                                                                                    }
                                                                                                                }" onblur="if (document.getElementById('consolidar_recogida_cp_destino').value == '' || document.getElementById('consolidar_recogida_poblacion_destino').value == '')
                                                                                                                {
                                                                                                                    document.getElementById('consolidar_recogida_cp_destino').value = '';
                                                                                                                    document.getElementById('consolidar_recogida_poblacion_destino').value = '';
                                                                                                                }
                                                                                                                input_out('consolidar_recogida_cp_destino');"/>
                                                                                                                <div id="listado_consolidar_buscar_destino" class="listado_busquedas" style="float:left; width: 240px; margin-top: 30px;"></div>
                                                                                                            </div>


                                                                                                            
                                                                                                            
                                                                                                            
                                                                                                            <div style="float:left; width:100%; margin-top:10px;">
                                                                                                                <div class="consolidar" id="consolidar_recogida_poblacion_destino_texto" 
                                                                                                                onclick="
                                                                                                                if(document.getElementById('consolidar_recogida_pais_destino').value!='ESPAÑA' && document.getElementById('consolidar_recogida_pais_destino').value!='PORTUGAL' && document.getElementById('consolidar_recogida_pais_destino').value!='ANDORRA')
                                                                                                                {
                                                                                                                   div_click('consolidar_recogida_poblacion_destino');
                                                                                                               }"
                                                                                                               
                                                                                                               onmouseover="
                                                                                                               if(document.getElementById('consolidar_recogida_pais_destino').value!='ESPAÑA' && document.getElementById('consolidar_recogida_pais_destino').value!='PORTUGAL' && document.getElementById('consolidar_recogida_pais_destino').value!='ANDORRA')
                                                                                                               {
                                                                                                                   div_over('consolidar_recogida_poblacion_destino');
                                                                                                               }" 
                                                                                                               onmouseout="div_out('consolidar_recogida_poblacion_destino')"><?php echo $pos[13]; ?></div><div id="consolidar_recogida_poblacion_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                               <input class="input_buscar" type="text" name="consolidar_recogida_poblacion_destino" id="consolidar_recogida_poblacion_destino" placeholder="Población" style="width:220px; float:left; display:none" value="<?php echo $pos[13]; ?>" onblur="input_out('consolidar_recogida_poblacion_destino')" />
                                                                                                           </div>
                                                                                                           



                                                                                                           <div style="float:left; width:100%; margin-top:10px;">
                                                                                                            <div class="consolidar" id="consolidar_recogida_telefono_destino_texto" onclick="div_click('consolidar_recogida_telefono_destino')" onmouseover="div_over('consolidar_recogida_telefono_destino')" onmouseout="div_out('consolidar_recogida_telefono_destino')">Teléfono: <?php echo $pos[15]; ?></div><div id="consolidar_recogida_telefono_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                            <input class="input" type="text" name="consolidar_recogida_telefono_destino" id="consolidar_recogida_telefono_destino" placeholder="Teléfono" style="width:220px; float:left; display:none" value="<?php echo $pos[15]; ?>" onblur="input_out('consolidar_recogida_telefono_destino')"/>
                                                                                                        </div>


                                                                                                        <div style="float:left; width:100%; margin-top:10px;">
                                                                                                            <div class="consolidar" id="consolidar_recogida_movil_destino_texto" onclick="div_click('consolidar_recogida_movil_destino')" onmouseover="div_over('consolidar_recogida_movil_destino')" onmouseout="div_out('consolidar_recogida_movil_destino')">Móvil: <?php echo $pos[16]; ?></div><div id="consolidar_recogida_movil_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                            <input class="input" type="text" name="consolidar_recogida_movil_destino" id="consolidar_recogida_movil_destino" placeholder="Móvil" style="width:220px; float:left; display:none" value="<?php echo $pos[16]; ?>" onblur="input_out('consolidar_recogida_movil_destino')"/>
                                                                                                        </div>


                                                                                                        <div style="float:left; width:100%; margin-top:10px;">
                                                                                                            <div class="consolidar" id="consolidar_recogida_email_destino_texto" onclick="div_click('consolidar_recogida_email_destino')" onmouseover="div_over('consolidar_recogida_email_destino')" onmouseout="div_out('consolidar_recogida_email_destino')">Email: <?php echo $pos[18]; ?></div><div id="consolidar_recogida_email_destino_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                            <input class="input" type="text" name="consolidar_recogida_email_destino" id="consolidar_recogida_email_destino" placeholder="Email" style="width:220px; float:left; display:none" value="<?php echo $pos[18]; ?>" onblur="input_out('consolidar_recogida_email_destino')"/>
                                                                                                        </div>


                                                                                                        <div style="float:left; width:100%; margin-top:10px;">
                                                                                                            <div class="consolidar" id="consolidar_recogida_observaciones_envio_texto" onclick="div_click('consolidar_recogida_observaciones_envio')" onmouseover="div_over('consolidar_recogida_observaciones_envio')" onmouseout="div_out('consolidar_recogida_observaciones_envio')">Observaciones: <?php echo $pos[17]; ?></div><div id="consolidar_recogida_observaciones_envio_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                            <input class="input" type="text" name="consolidar_recogida_observaciones_envio" id="consolidar_recogida_observaciones_envio" placeholder="Observaciones" style="width:220px; float:left; display:none" value="<?php echo $pos[17]; ?>" onblur="input_out('consolidar_recogida_observaciones_envio')"/>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div style="float:left; border: 1px solid #A9A9AB; width:100%; margin-top:25px; margin-bottom:35px;"></div>

                                                                                                    <div style="float:left; width:100%; margin-bottom:13px;">
                                                                                                        <div style="float:left"><img src="img/bulto.png" width="16" height="19" /></div>
                                                                                                        <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'">Contenido</div>
                                                                                                    </div>

                                                                                                    <div style="float:left; width:250px">
                                                                                                        <div style="float:left; width:90px;">
                                                                                                            <div class="consolidar" id="consolidar_recogida_bultos_texto" onclick="div_click('consolidar_recogida_bultos')" onmouseover="div_over('consolidar_recogida_bultos')" onmouseout="div_out('consolidar_recogida_bultos')"><?php echo $pos[23]; ?> Bultos</div><div id="consolidar_recogida_bultos_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                            <input class="input solo_numeros" type="number" min="1" name="consolidar_recogida_bultos" id="consolidar_recogida_bultos" placeholder="Bultos" style="width:60px; float:left; display:none" value="<?php echo $pos[23]; ?>" onblur="if (this.value <= 0)
                                                                                                            {
                                                                                                                this.value = 1 } input_out('consolidar_recogida_bultos')"/>           
                                                                                                            </div>

                                                                                                            <div style="float:left; width:120px;;">        
                                                                                                                <div class="consolidar" id="consolidar_recogida_peso_texto" onclick="div_click('consolidar_recogida_peso')" onmouseover="div_over('consolidar_recogida_peso')" onmouseout="div_out('consolidar_recogida_peso')"><?php echo $pos[24]; ?> kg</div><div id="consolidar_recogida_peso_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                <input class="input solo_numeros_decimales" type="number" min="1" name="consolidar_recogida_peso" id="consolidar_recogida_peso" placeholder="Peso" style="width:60px; float:left; display:none" value="<?php echo $pos[24]; ?>" onblur="if (this.value <= 0)
                                                                                                                {
                                                                                                                    this.value = 1 } input_out('consolidar_recogida_peso')"/>
                                                                                                                </div>
                                                                                                            </div>

                                                                                                            <div style="float:left; border: 1px solid #A9A9AB; width:100%; margin-top:25px; margin-bottom:35px;"></div>

                                                                                                            <div style="float:left; width:100%; margin-bottom:13px;">
                                                                                                                <div style="float:left"><img src="img/resumen_servicio.png" width="19" height="15" /></div>
                                                                                                                <div style="float:left; margin-left:10px; font-family:'negrita', 'negritaIE'">Servicio</div>
                                                                                                            </div>

                                                                                                            <div style="float:left; width:100%">
                                                                                                                <div style="float:left; width:100%;">
                                                                                                                    <div class="consolidar" id="consolidar_recogida_servicio_texto" onclick="div_click('consolidar_recogida_servicio')" onmouseover="div_over('consolidar_recogida_servicio')" onmouseout="div_out('consolidar_recogida_servicio')"><?php echo $pos[16]; ?></div><div id="consolidar_recogida_servicio_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                                                                                    <div id="consolidar_recogida_servicios" style="float:left; width:100%;">
                <!--
                <select class="select" name="consolidar_recogida_servicio"  id="consolidar_recogida_servicio" style="float:left; width:238px; display:none" onblur="input_out('consolidar_recogida_servicio')" onchange="canalizacion(document.getElementById('consolidar_recogida_cp_destino').value, document.getElementById('consolidar_recogida_poblacion_destino').value, 'listado_consolidar_buscar_destino'); input_out('consolidar_recogida_servicio')">
    <?php
    for ($i = 0; $i < count($servicios); $i++) {
        ?><option <?php if ($pos[25] == $servicios[$i][0]) { ?> selected="selected" <?php } ?> style="background:#1ac1f0; color:#FFF" value="<?php echo $servicios[$i][0]; ?>"><?php echo $servicios[$i][1]; ?></option><?php
    }
    ?>
                </select>
            -->
        </div>
    </div>


    <div style="float:left; width:100%; margin-top:10px;">
        <div class="consolidar" id="consolidar_recogida_fecha_horas_texto" onclick="div_click('consolidar_recogida_fecha_horas')" onmouseover="div_over('consolidar_recogida_fecha_horas')" onmouseout="div_out('consolidar_recogida_fecha_horas')">Recogida: <?php echo $fecha . ", " . $pos[38] . " - " . $pos[39] . " | " . $pos[40] . " - " . $pos[41]; ?></div><div id="consolidar_recogida_fecha_horas_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>


        <div style="float:left; display:none" id="consolidar_recogida_fecha_horas">

            <input class="input_fecha" type="text" name="consolidar_recogida_fecha" id="consolidar_recogida_fecha" style="width:100px; float:left;" value="<?php echo $fecha; ?>" onchange="editar_fecha_hora()"/>


            <div style="float:left; margin-left: 23px; margin-top: 7px;">Horario</div>   
            <div style="float:left; border:1px solid #c8c9cb; margin-left:77px;">
                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>
                <input class="solo_numeros" type="text" name="consolidar_recogida_horario1_desde1" id="consolidar_recogida_horario1_desde1" maxlength="2" placeholder="HH" value="<?php echo $desde11; ?>"  onchange="editar_fecha_hora()" onkeyup="if (this.value.length == 2)
                {
                    document.getElementById('consolidar_recogida_horario1_desde2').focus(); }" style="width:19px; float:left; border: 0px"/>
                    <div style="float:left; margin-top: 5px;">:</div>
                    <input class="solo_numeros" type="text" name="consolidar_recogida_horario1_desde2" id="consolidar_recogida_horario1_desde2" maxlength="2" placeholder="mm" value="<?php echo $desde12; ?>"  onchange="editar_fecha_hora()" onkeyup="if (this.value.length == 2)
                    {
                        document.getElementById('consolidar_recogida_horario1_hasta1').focus(); }" style="width:23px; float:left; border: 0px"/>
                    </div>

                    <div style="float:left; width:30px; height:1px; background:#00C0F3; margin-top: 15px;">&nbsp;</div>

                    <div style="float:left; border:1px solid #c8c9cb;">
                        <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>
                        <input class="solo_numeros" type="text" name="consolidar_recogida_horario1_hasta1" id="consolidar_recogida_horario1_hasta1" maxlength="2" placeholder="HH" value="<?php echo $hasta11; ?>"  onchange="editar_fecha_hora()" onkeyup="if (this.value.length == 2)
                        {
                            document.getElementById('consolidar_recogida_horario1_hasta2').focus(); }" style="width:19px; float:left; border: 0px"/>
                            <div style="float:left; margin-top: 5px;">:</div>
                            <input class="solo_numeros" type="text" name="consolidar_recogida_horario1_hasta2" id="consolidar_recogida_horario1_hasta2" maxlength="2" placeholder="mm" value="<?php echo $hasta12; ?>"  onchange="editar_fecha_hora()" onkeyup="if (this.value.length == 2)
                            {
                                document.getElementById('consolidar_recogida_horario2_desde1').focus(); }" style="width:23px; float:left; border: 0px"/>
                            </div>


                            <div style="float:left; margin-left:145px; margin-top: 27px;">Horario opcional</div>  
                            <div style="float:left; border:1px solid #c8c9cb; margin-left:20px; margin-top: 20px;">
                                <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>
                                <input class="solo_numeros" type="text" name="consolidar_recogida_horario2_desde1" id="consolidar_recogida_horario2_desde1" placeholder="HH" maxlength="2" value="<?php echo $desde21; ?>"  onchange="editar_fecha_hora()" onkeyup="if (this.value.length == 2)
                                {
                                    document.getElementById('consolidar_recogida_horario2_desde2').focus(); }" style="width:19px; float:left; border: 0px"/>
                                    <div style="float:left; margin-top: 5px;">:</div>
                                    <input class="solo_numeros" type="text" name="consolidar_recogida_horario2_desde2" id="consolidar_recogida_horario2_desde2" placeholder="mm" maxlength="2" value="<?php echo $desde22; ?>"  onchange="editar_fecha_hora()" onkeyup="if (this.value.length == 2)
                                    {
                                        document.getElementById('consolidar_recogida_horario2_hasta1').focus(); }" style="width:23px; float:left; border: 0px"/>
                                    </div>

                                    <div style="float:left; width:30px; height:1px; background:#00C0F3; margin-top: 35px;">&nbsp;</div>

                                    <div style="float:left; border:1px solid #c8c9cb; margin-top: 20px;">                    	
                                        <div style="float:left; margin-top: 6px; margin-left:6px;"><img src="img/reloj.png" width="15" height="15" /></div>
                                        <input class="solo_numeros" type="text" name="consolidar_recogida_horario2_hasta1" id="consolidar_recogida_horario2_hasta1" placeholder="HH" maxlength="2" value="<?php echo $hasta21; ?>"  onchange="editar_fecha_hora()" onkeyup="if (this.value.length == 2)
                                        {
                                            document.getElementById('consolidar_recogida_horario2_hasta2').focus(); }" style="width:19px; float:left; border: 0px"/>
                                            <div style="float:left; margin-top: 5px;">:</div>
                                            <input class="solo_numeros" type="text" name="consolidar_recogida_horario2_hasta2" id="consolidar_recogida_horario2_hasta2" placeholder="mm" maxlength="2" value="<?php echo $hasta22; ?>"  onchange="editar_fecha_hora()" style="width:23px; float:left; border: 0px"/>
                                        </div>
                                    </div>
                                </div>            

                                <div style="float:left; width:100%; margin-top:10px;">
                                    <div class="consolidar" id="consolidar_recogida_dpt_texto" onclick="div_click('consolidar_recogida_dpt')" onmouseover="div_over('consolidar_recogida_dpt')" onmouseout="div_out('consolidar_recogida_dpt')">Departamento: <?php echo $pos[27] . " - " . $pos[28]; ?></div><div id="consolidar_recogida_dpt_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                    <input class="input_buscar" type="text" name="consolidar_recogida_dpt" id="consolidar_recogida_dpt" placeholder="Departamento" style="width:515px; float:left; display:none" value="<?php echo $pos[28]; ?>"  onblur="if (document.getElementById('consolidar_recogida_dpt').value == '' || document.getElementById('consolidar_recogida_departamento').value == '')
                                    {
                                        document.getElementById('consolidar_recogida_dpt').value = ''; document.getElementById('consolidar_recogida_departamento').value = ''; } input_out('consolidar_recogida_dpt')" onkeyup="if (event.keyCode == 8)
                                        {
                                            document.getElementById('consolidar_recogida_departamento').value = ''; buscar_departamento(this.value, 'listado_consolidar_recogida_buscar_departamento'); }
                                            else
                                            {
                                                buscar_departamento(this.value, 'listado_consolidar_recogida_buscar_departamento') }"/>
                                                <div id="listado_consolidar_recogida_buscar_departamento" class="listado_busquedas" style="float:left; width: 535px; margin-top: 30px;"></div>
                                            </div>


                                            <div style="float:left; width:100%; margin-top:10px;">
                                                <div class="consolidar" id="consolidar_recogida_referencia_texto" onclick="div_click('consolidar_recogida_referencia')" onmouseover="div_over('consolidar_recogida_referencia')" onmouseout="div_out('consolidar_recogida_referencia')">Referencia: <?php echo $pos[29]; ?></div><div id="consolidar_recogida_referencia_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                <input class="input" type="text" name="consolidar_recogida_referencia" id="consolidar_recogida_referencia" placeholder="Referencia" style="width:220px; float:left; display:none" value="<?php echo $pos[29]; ?>" onblur="input_out('consolidar_recogida_referencia')"/>
                                            </div>
                                        </div>

                                        <div style="float:left; border: 1px solid #A9A9AB; width:100%; margin-top:25px; margin-bottom:35px;"></div>


                                        <div id="consolidar_recogida_servicios_complemetarios" style="float:left; width:100%;">

                                            <div style="float:left; width:100%; margin-bottom:13px;">
                                                <div style="float:left; font-family:'negrita', 'negritaIE'">Servicios complementarios</div>
                                            </div>
                                            
                                            <div style="float:left; width:100%">
                                                <div style="float:left; width:100%">
                                                    <div style="float:left; width:33%; margin-top:10px;">
                                                        <div class="consolidar" id="consolidar_recogida_reembolso_texto" onclick="div_click('consolidar_recogida_reembolso')" onmouseover="div_over('consolidar_recogida_reembolso')" onmouseout="div_out('consolidar_recogida_reembolso')">Reembolso: <?php echo $pos[30]; ?>€</div><div id="consolidar_recogida_reembolso_editar" style="float:left; margin-left:10px; display:none"><img src="img/editar2.png" width="14" height="14" /></div>
                                                        <input class="input solo_numeros_decimales" type="number" name="consolidar_recogida_reembolso" id="consolidar_recogida_reembolso" min="0" placeholder="Reembolso" style="width:80px; float:left; display:none" value="<?php echo $pos[30]; ?>" onblur="if (this.value < 0)
                                                        {
                                                            this.value = 0 } input_out('consolidar_recogida_reembolso')"/>
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                    
                                                    <div style="float:left; width:33%; margin-top:12px;">
                                                        <input type="checkbox" name="consolidar_recogida_retorno" id="consolidar_recogida_retorno" /><label class="label" style="width:75px; font-size:12px;" for="consolidar_recogida_retorno">Retorno</label>
                                                    </div>
                                                    <!-- cambios 10/08/2020 SABADO -->
                                                    <div style="float:left; width:33%; margin-top:12px;">
                                                        <input type="checkbox" name="consolidar_recogida_sabado" id="consolidar_recogida_sabado" /><label class="label" style="width:55px; font-size:12px;" for="consolidar_recogida_sabado">Sábado</label>
                                                    </div>
                                                    
                                                    <div style="float:left; width:33%; margin-top:12px;">
                                                        <input type="checkbox" name="consolidar_recogida_portes_debidos" id="consolidar_recogida_portes_debidos" /><label class="label" style="width:95px; font-size:12px;" for="consolidar_recogida_portes_debidos">Portes debidos</label>
                                                    </div>
                                                    
                                                    
                                                    
                                                    <div style="float:left; width:33%; margin-top:12px;">
                                                        <input type="checkbox" name="consolidar_recogida_aviso_sms" id="consolidar_recogida_aviso_sms" /><label class="label" style="width:100px; font-size:12px;" for="consolidar_recogida_aviso_sms">SMS en destino</label>
                                                    </div>
                                                    
                                                    <div style="float:left; width:33%; margin-top:12px;">
                                                        <input type="checkbox" name="consolidar_recogida_aviso_email_destino" id="consolidar_recogida_aviso_email_destino" /><label class="label" style="width:105px; font-size:12px;" for="consolidar_recogida_aviso_email_destino">Email en destino</label>
                                                    </div>
                                                    
                                                    <div style="float:left; width:33%; margin-top:12px;">
                                                        <input type="checkbox" name="consolidar_recogida_aviso_email_origen" id="consolidar_recogida_aviso_email_origen" /><label class="label" style="width:105px; font-size:12px;" for="consolidar_recogida_aviso_email_origen">Email en origen</label>
                                                    </div>
                                                    
                                                    
                                                    
                                                    <div style="float:left; width:33%; margin-top:12px;">
                                                        <input type="checkbox" name="consolidar_recogida_albaran_cliente" id="consolidar_recogida_albaran_cliente" /><label class="label" style="width:95px; font-size:12px;" for="consolidar_recogida_albaran_cliente">Albarán cliente</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="consolidar_recogida_avisos" style="color:#FFF; float:left; width: 360px; margin-top:30px;"></div>
                                        <button id="boton_consolidar_recogida_guardar" class="boton" style="float:right; margin-top: 50px; margin-right:1px;" onclick="document.getElementById('boton_consolidar_recogida_guardar').disabled = true; comprobar_datos_consolidar_recogida(document.getElementById('consolidar_recogida_remitente').value, document.getElementById('consolidar_recogida_cp_origen').value, document.getElementById('consolidar_recogida_poblacion_origen').value, document.getElementById('consolidar_recogida_direccion_origen').value, document.getElementById('consolidar_recogida_destinatario').value, document.getElementById('consolidar_recogida_cp_destino').value, document.getElementById('consolidar_recogida_poblacion_destino').value, document.getElementById('consolidar_recogida_direccion_destino').value, document.getElementById('consolidar_recogida_agencia_origen').value, document.getElementById('consolidar_recogida_agencia_destino').value)">Aceptar</button>
                                        <?php
                                    }
                                    ?>
                                    <script>	
                                       
                                       setTimeout(function(){
                                          paisOrigenAnterior = "";
                                          paisDestinoAnterior = "";
                                          cargar_servicios();
                                          document.getElementById('consolidar_recogida_servicio').value = '<?php echo $pos[25];?>';
                                          input_out('consolidar_recogida_servicio');
                                      }, 1000);
                                       
                                  </script>