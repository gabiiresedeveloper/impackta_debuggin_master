<?php
include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
    header("Location: index.php");
	exit();
}


$idCliente = $_SESSION["idCliente"];

$recogida = $_POST["recogida"];


$consulta="SELECT r.remitente, r.direccionOrigen, r.codigoPostalOrigen, r.poblacionOrigen, r.telefonoOrigen, r.emailOrigen, r.observacionesRecogida, r.destinatario, r.direccionDestino, r.codigoPostalDestino, 
r.poblacionDestino, r.telefonoDestino, r.movilDestino, r.emailDestino, r.observacionesEnvio, r.bultos, r.peso, s.nombre, r.fecha, r.codigoDepartamento, d.nombre, r.referencia, r.rembolso, r.retorno, r.sabado, r.portes, 
r.avisoSMS, r.avisoEmailDestino, r.avisoEmailOrigen, r.albaranCliente, r.aOrigen, r.aDestino, r.kmOrigen, r.kmDestino
FROM recogidas r 
JOIN servicios s 
ON s.idServicio=r.servicio 
LEFT JOIN departamentos d 
ON d.codigo=r.codigoDepartamento AND d.idCliente=r.idCliente 
WHERE r.idRecogida='$recogida'";


$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{		
	$dia = substr($pos[18],8,2);
	$mes = substr($pos[18],5,2);
	$ano = substr($pos[18],0,4);
	
	$fecha= $dia."/".$mes."/".$ano;
	
	$aOrigen = $pos[30];
	$aDestino = $pos[31];
	
	$consulta2="SELECT nombre, codigoPostal, poblacion, direccion, telefono, email FROM agencias WHERE idAgencia='$aOrigen'";
	$result2 = mysqli_query($link,$consulta2);
	if ($pos2 = mysqli_fetch_array($result2))
	{
		$origenNombre = $pos2[0];
		$origenCp = $pos2[1];
		$origenPoblacion = $pos2[2];
		$origenDireccion = $pos2[3];
		$origenTelefono = $pos2[4];
		$origenEmail = $pos2[5];
	}
	
	
	$consulta2="SELECT nombre, codigoPostal, poblacion, direccion, telefono, email FROM agencias WHERE idAgencia='$aDestino'";
	$result2 = mysqli_query($link,$consulta2);
	if ($pos2 = mysqli_fetch_array($result2))
	{
		$destinoNombre = $pos2[0];
		$destinoCp = $pos2[1];
		$destinoPoblacion = $pos2[2];
		$destinoDireccion = $pos2[3];
		$destinoTelefono = $pos2[4];
		$destinoEmail = $pos2[5];
	}
	?>  
    
    <div style="float:left; width:100%; margin-top: -26px;">
    	<!--<?php if(!empty($pos[0])){?><div style="border: 1px solid <?php echo $pos[1];?>; color:<?php echo $pos[1];?>; padding:7px; float:left;"><div style="float:left; display:inline"><?php echo $pos[0];?></div></div><?php }?>-->
        <div style="float:left; width:300px; margin-left:38px; margin-top: -5px;">
        	<div style="float:left; font-family:'negrita', 'negritaIE'; font-size:18px;">Recogida <?php echo $recogida;?></div>
        	<div style="float:left; font-size-adjust:12px; margin-top:3px;"></div>
        </div>
    </div>
    
    <div style="float:left; width:100%; margin-top:16px;">
    	<div style="float:left; width:356px;">
            <div id="mapa_origen_ver_r" style="float:left; width: 356px; height:190px; background:#f0f0f1;">&nbsp;</div>
            
            <div id="mapa_origen_ver_posicion_orientativa" style="float:left; width:367px; background:#ffc900; color:#FFF; display:none;">
                <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">La posicion mostrada es orientativa</div>
            </div>
        </div>
        
        <div style="float:left; text-align:center; width:37px; margin-top: 84px;"><img src="img/flecha.png" width="20" height="16" /></div>
        
        <div style="float:left; width:356px;">
            <div id="mapa_destino_ver_r" style="float:left; width: 356px; height:190px; background:#f0f0f1;">&nbsp;</div>

            <div id="mapa_destino_ver_posicion_orientativa" style="float:left; width:356px; background:#ffc900; color:#FFF; display:none;">
                <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">La posicion mostrada es orientativa</div>
            </div>
        </div>
    </div>
    
    
    <div style="float:left; width:100%; color:#FFF">
    	<table width="750" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td id="tabla_origen_r" bgcolor="#1ac1f0" width="356px" valign="top">
            	<div id="ver_albaran_datos_origen_r" style="float:left; width:100%">
   	                <div style="float:left; width:100%"><button class="boton_blanco" style="float: right; margin-top: 10px; margin-right: 10px; height: 30px; width: 115px;" onclick="document.getElementById('ver_albaran_datos_origen_r').style.display='none'; document.getElementById('ver_albaran_datos_agencia_origen_r').style.display='block';  document.getElementById('tabla_origen_r').style.backgroundColor ='#0D7491';">Agencia</button></div>

                    <div style="float:left; margin-left:17px ;margin-top:12px;"><img src="img/resumen_origen2.png" width="20" height="16" /></div>
                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; width:280px; overflow:hidden; height:17px; margin-top:12px;">Origen: <?php echo $pos[0];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;"><?php echo $pos[1].". ".$pos[2].", ".$pos[3];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;"><?php echo $pos[4];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px; margin-bottom:27px;"><?php echo $pos[5];?></div>
                    
                    <div style="float:left; margin-left:75px; width:256px; overflow:hidden; height:34px; margin-top:12px; margin-bottom:27px;">Observaciones: <?php echo $pos[6];?></div>
                </div>
                
                <div id="ver_albaran_datos_agencia_origen_r" style="float:left; width:100%; display:none">
	                <div style="float:left; width:100%"><button class="boton_blanco" style="float: right; margin-top: 10px; margin-right: 10px; height: 30px; width: 115px;" onclick="document.getElementById('ver_albaran_datos_agencia_origen_r').style.display='none'; document.getElementById('ver_albaran_datos_origen_r').style.display='block'; document.getElementById('tabla_origen_r').style.backgroundColor ='#1ac1f0';">Origen</button></div>

                    <div style="float:left; margin-left:17px; margin-top:12px;"><img style="cursor:pointer" src="img/furgo.png" width="20" height="14" /></div>
                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; width:280px; overflow:hidden; height:17px; margin-top:12px;">Agencia: <?php echo $origenNombre.", ".$aOrigen;?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;"><?php echo $origenDireccion.". ".$origenCp.", ".$origenPoblacion;?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;"><?php echo $origenTelefono;?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px;"><?php echo $origenEmail;?></div>
                    
                    <div style="float:left; margin-left:75px; width:256px; overflow:hidden; height:34px; margin-top:12px; margin-bottom:27px; font-size:22px;"><?php echo $pos[32];?> Kms</div>
                </div>
            </td>
            <td>&nbsp;</td>
            <td id="tabla_destino_r" bgcolor="#1ac1f0" width="356px" valign="top">
            	<div id="ver_albaran_datos_destino_r" style="float:left; width:100%;">
                	<div style="float:left; width:100%"><button class="boton_blanco" style="float: right; margin-top: 10px; margin-right: 10px; height: 30px; width: 115px;" onclick="document.getElementById('ver_albaran_datos_destino_r').style.display='none'; document.getElementById('ver_albaran_datos_agencia_destino_r').style.display='block';  document.getElementById('tabla_destino_r').style.backgroundColor ='#0D7491';">Agencia</button></div>

                    <div style="float:left; margin-left:17px; margin-top:12px;"><img src="img/resumen_destino2.png" width="19" height="15" /></div>
                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; width:280px; overflow:hidden; height:17px; margin-top:12px;">Destino: <?php echo $pos[7];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;"><?php echo $pos[8].". ".$pos[9].", ".$pos[10];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;"><?php echo $pos[11]." | ".$pos[12];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px;"><?php echo $pos[13];?></div>
                    
                    <div style="float:left; margin-left:75px; width:256px; overflow:hidden; height:34px; margin-top:12px; margin-bottom:27px;">Observaciones: <?php echo $pos[14];?></div>
                </div>
                
                
                <div id="ver_albaran_datos_agencia_destino_r" style="float:left; width:100%; display:none">
					<div style="float:left; width:100%"><button class="boton_blanco" style="float: right; margin-top: 10px; margin-right: 10px; height: 30px; width: 115px;" onclick="document.getElementById('ver_albaran_datos_agencia_destino_r').style.display='none'; document.getElementById('ver_albaran_datos_destino_r').style.display='block'; document.getElementById('tabla_destino_r').style.backgroundColor ='#1ac1f0';">Destino</button></div>
                    
                    <div style="float:left; margin-left:17px; margin-top:12px;"><img style="cursor:pointer" src="img/furgo.png" width="20" height="14" /></div>
                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; width:280px; overflow:hidden; height:17px; margin-top:12px;">Agencia: <?php echo $destinoNombre.", ".$aDestino;?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;"><?php echo $destinoDireccion.". ".$destinoCp.", ".$destinoPoblacion;?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;"><?php echo $destinoTelefono;?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px;"><?php echo $destinoEmail;?></div>
                    
                    <div style="float:left; margin-left:75px; width:256px; overflow:hidden; height:34px; margin-top:12px; margin-bottom:27px; font-size:22px;"><?php echo $pos[33];?> Kms</div>
                </div>
            </td>
          </tr>
        </table>
    </div>
    
    
    <div style="float:left; width:100%">
    </div>
    
    
    <div style="float:left; width:100%; margin-top:50px;">
    	<div style="float:left; margin-left:10px"><img src="img/resumen_servicio.png" width="19" height="15" /></div>
        <div style="float:left; margin-left:9px; width:317px;"><?php echo $pos[17];?></div>   
        <div style="float:left; margin-left:37px; width:356px; height:17px; overflow:hidden;">Departamento: <?php echo $pos[19].", ".$pos[20];?></div>
        
        <div style="float:left; margin-left:37px; width:317px; margin-top:12px;"><?php echo $fecha;?></div>
        <div style="float:left; margin-left:37px; width:356px; height:17px; overflow:hidden; margin-top:12px;">Referencia: <?php echo $pos[21];?></div>
        
        <div style="float:left; border-bottom: 1px solid #636365; width:708px; margin-top:7px; margin-bottom:13px; margin-left:37px;"></div>
        
        
        <div style="float:left; margin-left:37px;">
        <?php
		if($pos[22]>0)
		{
			?><li style="margin-bottom: 10px;">Reembolso: <?php echo $pos[22]."€";?></li><?php
		}
		
		if($pos[23]=="S")
		{
			?><li style="margin-bottom: 10px;">Retorno</li><?php
		}
		
		if($pos[24]=="S")
		{
			?><li style="margin-bottom: 10px;">Sábado</li><?php
		}
		
		if($pos[25]=="D")
		{
			?><li style="margin-bottom: 10px;">Portes debidos</li><?php
		}
		
		if($pos[26]=="S")
		{
			?><li style="margin-bottom: 10px;">SMS destino</li><?php
		}
		
		if($pos[27]=="S")
		{
			?><li style="margin-bottom: 10px;">Email destino</li><?php
		}
		
		if($pos[28]=="S")
		{
			?><li style="margin-bottom: 10px;">Email origen</li><?php
		}
		
		if($pos[29]=="S")
		{
			?><li style="margin-bottom: 10px;">Albarán cliente</li><?php
		}
		?>
        </div>
    </div>
    
    <button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onclick="$('#ventana_ver_recogida').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);">Aceptar</button>
    <?php
}
?>