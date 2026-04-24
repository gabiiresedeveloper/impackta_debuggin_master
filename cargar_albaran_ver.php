<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];

$albaran = $_POST["albaran"];

//AC-23/AC-37
//Se hace aqui para no interferir con el resto del codigo
//consultamos si es internacional
$consulta = "SELECT tipo FROM albaranes WHERE serviciocompleto = '$albaran'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_assoc($result))
{	
    $temp = $pos["tipo"];
}

$internacional = false;
$parcelNumber = null;
//si es envio, recogida o intercity
if( strtoupper($temp) == "Y" || strtoupper($temp) == "T" || strtoupper($temp) == "C"){
    $internacional = true;
    $consulta = "SELECT parcelNumber from matchingalbruta WHERE albmyimpackta = '$albaran'";
    $result = mysqli_query($link,$consulta);
    if ($pos = mysqli_fetch_assoc($result))
    {	
        $parcelNumber = $pos["parcelNumber"];
    }
}



$alb = substr($albaran,0,7);
$subalb = substr($albaran,7,3);


$consulta="SELECT e.nombreParaCliente, e.color, a.fechaUltimoEstado, a.remitente, a.direccionOrigen, a.codigoPostalOrigen, a.poblacionOrigen, a.telefonoOrigen, a.emailOrigen, a.destinatario, a.direccionDestino, a.codigoPostalDestino, 
a.poblacionDestino, a.telefonoDestino, a.movilDestino, a.emailDestino, a.observaciones, a.bultos, a.peso, s.nombre, a.fecha, a.codigoDepartamento, d.nombre, a.referencia, a.rembolso, a.anticipo, a.valor, a.retorno, a.sabado, a.portes, 
a.avisoSMS, a.avisoEmailDestino, a.avisoEmailOrigen, a.albaranCliente, a.gestionOrigen, a.gestionDestino, a.base_imp, ag.nombre, ag.codigoPostal, ag.poblacion, ag.direccion, ag.telefono, ag.email, a.kilometros, a.aDestino
FROM albaranes a 
JOIN servicios s
ON s.idServicio=a.servicio
LEFT JOIN estados e 
ON e.idEstado=a.ultimoEstado 
LEFT JOIN departamentos d 
ON d.codigo=a.codigoDepartamento AND d.idCliente=a.idCliente 
LEFT JOIN agencias ag
ON
a.aDestino = ag.idAgencia AND a.ruta=ag.idRuta
WHERE a.albaran='$alb' AND a.subAlbaran='$subalb'";

$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{		
	$fechaEstado="";
	
	if(!empty($pos[2]))
	{
		$dia = substr($pos[2],8,2);
		$mes = substr($pos[2],5,2);
		$ano = substr($pos[2],0,4);
		$hora = substr($pos[2],11,5);
		
		$fechaEstado= $dia."/".$mes."/".$ano." - ".$hora."h";
	}
	
	
	$dia = substr($pos[20],8,2);
	$mes = substr($pos[20],5,2);
	$ano = substr($pos[20],0,4);

	$fecha= $dia."/".$mes."/".$ano;
	?>  
    
    <div style="float:left; width:100%; margin-top: -26px;">
    	<?php if(!empty($pos[0])){?><div style="border: 1px solid <?php echo $pos[1];?>; color:<?php echo $pos[1];?>; padding:7px; float:left; margin-right:38px;"><div style="float:left; display:inline;"><?php echo $pos[0];?></div></div><?php }?>
        <div style="float:left; width:300px; margin-top: -5px;">
        	<div style="float:left; font-family:'negrita', 'negritaIE'; font-size:18px;">Albarán <?php echo $albaran;?></div>
        	<div style="float:left; font-size-adjust:12px; margin-top:3px;"><?php echo $fechaEstado;?></div>
        </div>
    </div>
    
    
    <div style="float:left; width:100%; margin-top:16px;">
    	<div style="float:left; width:356px;">
            <div id="mapa_origen_ver" style="float:left; width: 356px; height:190px; background:#f0f0f1;">&nbsp;</div>
            
            <div id="mapa_origen_ver_posicion_orientativa" style="float:left; width:367px; background:#ffc900; color:#FFF; display:none;">
                <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">La posicion mostrada es orientativa</div>
            </div>
        </div>
        
        <div style="float:left; text-align:center; width:37px; margin-top: 84px;"><img src="img/flecha.png" width="20" height="16" /></div>
        
        <div style="float:left; width:356px;">
            <div id="mapa_destino_ver" style="float:left; width: 356px; height:190px; background:#f0f0f1;">&nbsp;</div>

            <div id="mapa_destino_ver_posicion_orientativa" style="float:left; width:356px; background:#ffc900; color:#FFF; display:none;">
                <div style="float:left; margin-left:16px; margin-top:14px;"><img src="img/alerta.png" width="20" height="20" /></div>
                <div style="float:left; margin-left:10px; margin-top:15px; width: 310px; margin-bottom:14px;">La posicion mostrada es orientativa</div>
            </div>
        </div>
    </div>
    
    
    <div style="float:left; width:100%; color:#FFF">
    	<table width="750" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td id="tabla_origen" bgcolor="#1ac1f0" width="356px"  valign="top">
            	<div id="ver_albaran_datos_origen" style="float:left; width:100%;">
                
                	<div style="float:left; width:100%"><button class="boton_blanco" style="float: right; margin-top: 10px; margin-right: 10px; height: 30px; width: 115px;" onclick="document.getElementById('ver_albaran_datos_origen').style.display='none'; document.getElementById('ver_albaran_datos_remitente').style.display='block'; document.getElementById('tabla_origen').style.backgroundColor ='#0D7491';">Remitente</button></div>
                	                   
                    <?php
					$consulta2 = "SELECT dho.remitente, dho.codigoPostal, dho.poblacion, dho.direccion, dho.telefono, dho.email FROM traficolineas tl JOIN trafico t ON tl.idTrafico=t.idTrafico JOIN direccioneshabitualesorigen dho ON t.idOrigen=dho.idDireccionHabitual WHERE tl.albaran='$alb' AND tl.subAlbaran='$subalb'";
					$resulta2 = mysqli_query($link, $consulta2);
					if ($pos2 = mysqli_fetch_array($resulta2))
					{
						?>
                        <div style="float:left; margin-left:17px; margin-top:12px;"><img src="img/resumen_origen2.png" width="20" height="16" /></div>
                        <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; width:280px; overflow:hidden; height:17px;  margin-top:12px;">Origen: <?php echo $pos2[0];?></div>
                        
                        <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>
                        <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;"><?php echo $pos2[3].". ".$pos2[1].", ".$pos2[2];?></div>
                        
                        <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>
                        <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;"><?php echo $pos2[4];?></div>
                        
                        <div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>
                        <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px; margin-bottom:27px;"><?php echo $pos2[5];?></div>
						<?php
					}
					?>
                </div>
                
                <div id="ver_albaran_datos_remitente" style="float:left;  width:100%; display:none">
                	<div style="float:left; width:100%"><button class="boton_blanco" style="float: right; margin-top: 10px; margin-right: 10px; height: 30px; width: 115px;" onclick="document.getElementById('ver_albaran_datos_remitente').style.display='none'; document.getElementById('ver_albaran_datos_origen').style.display='block'; document.getElementById('tabla_origen').style.backgroundColor ='#1ac1f0';">Origen</button></div>
                                	
                    <div style="float:left; margin-left:17px; margin-top:8px;"><img src="img/remitente2.png" width="18" height="18" /></div>
                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:12px; width:280px; overflow:hidden; height:17px;  margin-top:12px;">Origen: <?php echo $pos[3];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;"><?php echo $pos[4].". ".$pos[5].", ".$pos[6];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;"><?php echo $pos[7];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px; margin-bottom:27px;"><?php echo $pos[8];?></div>
                </div>
            </td>
            <td>&nbsp;</td>
            <td id="tabla_destino" bgcolor="#1ac1f0" width="356px"  valign="top">
            	<div id="ver_albaran_datos_destino" style="float:left; width:100%;">
	                <div style="float:left; width:100%"><button class="boton_blanco" style="float: right; margin-top: 10px; margin-right: 10px; height: 30px; width: 115px;" onclick="document.getElementById('ver_albaran_datos_destino').style.display='none'; document.getElementById('ver_albaran_datos_agencia_destino').style.display='block';  document.getElementById('tabla_destino').style.backgroundColor ='#0D7491';">Agencia</button></div>
                    
                    <div style="float:left; margin-left:17px; margin-top:12px;"><img src="img/resumen_destino2.png" width="19" height="15" /></div>
                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; width:280px; overflow:hidden; height:17px; margin-top:12px;">Destino: <?php echo $pos[9];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;"><?php echo $pos[10].". ".$pos[11].", ".$pos[12];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;"><?php echo $pos[13]." | ".$pos[14];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px;"><?php echo $pos[15];?></div>
                    
                    <div style="float:left; margin-left:75px; width:256px; overflow:hidden; height:34px; margin-top:12px; margin-bottom:27px;">Observaciones: <?php echo $pos[16];?></div>
                </div>
                
                
                <div id="ver_albaran_datos_agencia_destino" style="float:left; width:100%; display:none">
   	                <div style="float:left; width:100%"><button class="boton_blanco" style="float: right; margin-top: 10px; margin-right: 10px; height: 30px; width: 115px;" onclick="document.getElementById('ver_albaran_datos_agencia_destino').style.display='none'; document.getElementById('ver_albaran_datos_destino').style.display='block'; document.getElementById('tabla_destino').style.backgroundColor ='#1ac1f0';">Destinatario</button></div>
                    
                    <div style="float:left; margin-left:17px; margin-top:12px;"><img style="cursor:pointer" src="img/furgo.png" width="20" height="14" /></div>
                    <div style="float:left; font-family:'negrita', 'negritaIE'; margin-left:10px; width:280px; overflow:hidden; height:17px; margin-top:12px;">Agencia: <?php echo $pos[37].", ".$pos[44];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/direcicon.png" width="12" height="17" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:34px; margin-top:12px;"><?php echo $pos[40].". ".$pos[38].", ".$pos[39];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:12px;"><img src="img/telefono.png" width="19" height="19" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:14px;"><?php echo $pos[41];?></div>
                    
                    <div style="float:left; margin-left:45px; margin-top:15px;"><img src="img/email.png" width="20" height="12" /></div>
                    <div style="float:left; margin-left:10px; width:256px; overflow:hidden; height:17px; margin-top:12px;"><?php echo $pos[42];?></div>
                    
                    <div style="float:left; margin-left:75px; width:256px; overflow:hidden; height:34px; margin-top:12px; margin-bottom:27px; font-size:22px;"><?php echo $pos[43];?> Kms</div>
                </div>
            </td>
          </tr>
        </table>
    </div>
    
    
    <div style="float:left; width:100%">
    </div>
    
    
    <div style="float:left; width:100%; margin-top:50px;">
    	<div style="float:left; margin-left:10px"><img src="img/resumen_servicio.png" width="19" height="15" /></div>
        <div style="float:left; margin-left:9px; width:317px;"><?php echo $pos[19];?></div>   
        <div style="float:left; margin-left:37px; width:356px; height:17px; overflow:hidden;">Departamento: <?php echo $pos[21].", ".$pos[22];?></div>
        
        <div style="float:left; margin-left:37px; width:317px; margin-top:12px;"><?php echo $fecha;?></div>
        <div style="float:left; margin-left:37px; width:356px; height:17px; overflow:hidden; margin-top:12px;">Referencia: <?php echo $pos[23];?></div>

        <!-- AC-23/AC-37 -->
        <?php
        if($internacional){
            ?>
                <div style="float:left; margin-left:37px; width:317px; margin-top:12px;">&nbsp;</div>
                <div style="float:left; margin-left:37px; width:356px; height:17px; overflow:hidden; margin-top:12px;">Parcel number: <?=$parcelNumber?></div>
            <?php
        }
        ?>
        <!-- AC-23/AC-37 -->
        
        <div style="float:left; border-bottom: 1px solid #636365; width:708px; margin-top:7px; margin-bottom:13px; margin-left:37px;"></div>
        
        
        <div style="float:left; margin-left:37px;">
        <?php
		if($pos[24]>0)
		{
			?><li style="margin-bottom: 10px;">Reembolso: <?php echo $pos[24]."€";?></li><?php
		}
		
		if($pos[25]>0)
		{
			?><li style="margin-bottom: 10px;">Anticipo: <?php echo $pos[25]."€";?></li><?php
		}
        
        if($pos[26]>0)
		{
			?><li style="margin-bottom: 10px;">Valor: <?php echo $pos[26]."€";?></li><?php
		}
		
		if($pos[27]=="S")
		{
			?><li style="margin-bottom: 10px;">Retorno</li><?php
		}
		
		if($pos[28]=="S")
		{
			?><li style="margin-bottom: 10px;">Sábado</li><?php
		}
		
		if($pos[29]=="D")
		{
			?><li style="margin-bottom: 10px;">Portes debidos</li><?php
		}
		
		if($pos[30]=="S")
		{
			?><li style="margin-bottom: 10px;">SMS destino</li><?php
		}
		
		if($pos[31]=="S")
		{
			?><li style="margin-bottom: 10px;">Email destino</li><?php
		}
		
		if($pos[32]=="S")
		{
			?><li style="margin-bottom: 10px;">Email origen</li><?php
		}
		
		if($pos[33]=="S")
		{
			?><li style="margin-bottom: 10px;">Albarán cliente</li><?php
		}
		
		if($pos[34]==1)
		{
			?><li style="margin-bottom: 10px;">Gestión origen</li><?php
		}
		
		if($pos[35]==1)
		{
			?><li style="margin-bottom: 10px;">Gestión destino</li><?php
		}
		?>
        </div>
        
        
        <?php
		if($pos[24]>0 || $pos[25]>0 || $pos[26]>0 || $pos[27]=="S" || $pos[28]=="S" || $pos[29]=="D" || $pos[30]=="S" || $pos[31]=="S" || $pos[32]=="S" || $pos[33]=="S" || $pos[34]==1 || $pos[35]==1)
		{
		?>
        	<div style="float:left; border-bottom: 1px solid #636365; width:708px; margin-top:7px; margin-bottom:40px; margin-left:37px;"></div>
        <?php
		}
		?>
    </div>
        
    <?php
	if($pos[36]!="")
	{
	?>
        <div style="float:left; width:100%;">
            <div style="float:right; font-size:22px; color:#1ac1f0; margin-top: 8px; margin-left: 5px;">+IVA</div>
            <div style="float:right; font-size:30px; font-family:'negrita', 'negritaIE'"><?php echo $pos[36]."€";?></div>
        </div>
    <?php
    }
    ?>
    
    <button class="boton" style="float:right; margin-top: 30px; margin-right:1px;" onclick="$('#ventana_ver_albaran').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);">Aceptar</button>
    <?php
}
?>