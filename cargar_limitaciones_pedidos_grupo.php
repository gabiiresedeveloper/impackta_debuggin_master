<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<script type="text/javascript" charset="utf-8">
$(document).ready(function() {
	$('#tabla_limitaciones').DataTable({
		paging: false,
		scrollX: false,
		"order": [[ 0, "desc" ]], //ordena la busqueda por la fecha
		 columnDefs: [
			{ targets: 3, "orderable": false } 
		 ] 
	});
	
	
	$(document).click(function (e) {		
		if(document.getElementById('menu_individual_limitacion').style.display == "none")
		{
		}
		else
		{
			if(e.target.id != 'boton_mostrar_menu_individual_limitacion' && e.target.id != 'menu_individual_limitacion' && e.target.id != 'menu_individual_limitacion_opciones' && e.target.id != 'menu_individual_limitacion_editar' && e.target.id != 'menu_individual_limitacion_eliminar')
			{
				$('#menu_individual_limitacion').fadeOut();
				idOld = -1;
			}
		}
	});
});


/**************************************************************
*							MENU DIRECCION
***************************************************************/

var idOld = -1

function mostrar_menu_limitacion(id, limite, tipo, top, left){	
	if(id!=idOld)
	{		
		var html = '';
		html = html +'<div style="float:left; margin-left: 160px;"><img src="img/triangulo2.png" width="14" height="7" /></div>';
		html = html +'<div id="menu_individual_limitacion_opciones" style="float:left; width:100%; background:#FFF">';	
		html = html +'<div onclick="abrir_editar_permiso(\''+ limite +'\', \''+ tipo +'\', \''+ id +'\')" id="menu_individual_limitacion_editar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/editar.png" width="19" height="19" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Editar</div></div>';
		html = html +'<div onclick="borrar_permiso(\''+ limite +'\', \''+ tipo +'\', \''+ id +'\')" id="menu_individual_limitacion_eliminar" style="float:left; width:100%; height:40px; margin-bottom:2px; background:#1ac1f0; cursor:pointer"><div style="float:left; margin-left:5px; margin-top: 9px; width:30px; text-align:center"><img src="img/eliminar.png" width="20" height="20" /></div><div style="float:left; margin-top: 11px; margin-left:5px;">Eliminar</div></div>';
		html = html +'</div>';
	
		
		top = top + 15;
		left = left - 165;
		
		
		document.getElementById('menu_individual_limitacion').innerHTML = html;
		document.getElementById('menu_individual_limitacion').style.top = top+"px";
		document.getElementById('menu_individual_limitacion').style.left = left+"px";
		
		$('#menu_individual_limitacion').fadeOut(0);
		$('#menu_individual_limitacion').fadeIn();
		
		idOld = id;
	}
	else
	{
		$('#menu_individual_limitacion').fadeOut();
		idOld = -1;
	}
}





function abrir_editar_permiso(limite, tipo, id){
	$('#sombra2').fadeIn(100);
	
	document.getElementById('editar_permiso_id').value = id;
	document.getElementById('editar_permiso_limite').value = limite;
	document.getElementById('editar_permiso_tipo').value = tipo;
	
	document.getElementById('editar_permiso_limite_anterior').value = limite;
	document.getElementById('editar_permiso_tipo_anterior').value = tipo;
			
	$('#ventana_editar_permiso').delay(100);
	$('#ventana_editar_permiso').fadeIn(300);

}





function editar_permiso(id, limite, tipo, limite_anterior, tipo_anterior){
	var parametros = {"id": id, "limite": limite, "tipo": tipo, "limite_anterior": limite_anterior, "tipo_anterior": tipo_anterior, "idGrupo": "<?php echo $_POST["idGrupo"];?>"};

	$.ajax({
		data:  parametros,
		url:   'editar_permiso_grupo.php',
		type:  'post',
		success:  function (response) {	
			
			$('#ventana_editar_permiso').fadeOut(300);
			$('#sombra2').delay(300); 
			$('#sombra2').fadeOut(100);
			
			cargar_permisos_limtiaciones('<?php echo $_POST["idGrupo"];?>');
		}
	});
}






function borrar_permiso(limite, tipo, id){
	if (confirm('¿Seguro que desea borrar el permiso indicado?'))
	{
		var parametros = {"limite": limite, "tipo": tipo, "id": id};
		
		$.ajax({
			data:  parametros,
			url:   'borrar_permiso_grupo.php',
			type:  'post',
			success:  function (response) {	
				cargar_permisos_limtiaciones('<?php echo $_POST["idGrupo"];?>');
			}
		});
	}
}	
</script>
<style>
#tabla_limitaciones_filter{
	width:calc(100% - 22px);
	margin-bottom:20px;
}
</style>

<?php
$idGrupo = $_POST["idGrupo"];
?>




<!-- EDITAR PERMISO -->
<div class="ventana" id="ventana_editar_permiso" style="width:500px; height:130px; margin-left:-250px; margin-top:-65px; padding:15px; z-index:5"">
	<div style="float:left; width:100%"><div class="ventana_titulo">Editar permiso</div><div class="ventana_close" onclick="$('#ventana_editar_permiso').fadeOut(300); $('#sombra2').delay(300); $('#sombra2').fadeOut(100);"><img src="img/close.png" width="20" height="20" /></div></div>
    
    <input type="text" name="editar_permiso_id" id="editar_permiso_id" style="display:none;"/>
    <input type="text" name="editar_permiso_limite_anterior" id="editar_permiso_limite_anterior" style="display:none;"/>
    <input type="text" name="editar_permiso_tipo_anterior" id="editar_permiso_tipo_anterior" style="display:none;"/>
    
   <div style="float:left; font-family:'negrita', 'negritaIE'; margin-top: 7px;">Límite</div>
    <input class="input solo_numeros" type="number" name="editar_permiso_limite" id="editar_permiso_limite" min="1" style="width:60px; float:left; margin-left:10px;" value="1"/>
    
    <select class="select" name="editar_permiso_tipo"  id="editar_permiso_tipo" style="float:left; width:344px; margin-left:20px;">
        <option style="background:#1ac1f0; color:#FFF" value="Diario">Diario</option>
        <option style="background:#1ac1f0; color:#FFF" value="Semanal">Semanal</option>
        <option style="background:#1ac1f0; color:#FFF" value="Mensual">Mensual</option>
		<option style="background:#1ac1f0; color:#FFF" value="Anual">Anual</option>
    </select>
        
   <button class="boton" style="float:right; margin-left:20px; margin-top:20px;" onclick="$('#ventana_editar_permiso').fadeOut(300); $('#sombra2').delay(300); $('#sombra2').fadeOut(100);">Cancelar</button>
   <button class="boton" style="float:right; margin-left:20px; margin-top:20px;" onclick="editar_permiso(document.getElementById('editar_permiso_id').value, document.getElementById('editar_permiso_limite').value, document.getElementById('editar_permiso_tipo').value, document.getElementById('editar_permiso_limite_anterior').value, document.getElementById('editar_permiso_tipo_anterior').value)">Aceptar</button>
</div>




<table id="tabla_limitaciones" cellspacing="0" cellpadding="0" width="100%">
	<thead>
        <tr class="header" style="text-align:left">
        	<th id="tabla_limitaciones_codigo">Código</th>
            <th id="tabla_limitaciones_nombre">Nombre</th>
            <th id="tabla_limitaciones_tags">Tags</th>
            <th id="tabla_limitaciones_limite">Limite</th>
            <th id="tabla_limitaciones_tipo">Tipo</th>
            <th id="tabla_limitaciones_menu">&nbsp;</th>
        </tr>
    </thead>
  	<tbody>
  
<?php



$consulta="SELECT lm.identificadorBulto, lm.codigo, lm.nombre, lmpg.limite, lmpg.tipo FROM logisticamateriales lm JOIN logisticamaterialespermisosgrupo lmpg ON lmpg.identificadorBulto=lm.identificadorBulto WHERE lmpg.idGrupo='$idGrupo'";
$result = mysqli_query($link,$consulta);
while ($pos = mysqli_fetch_array($result))
{				
	$identificadorBulto = $pos[0];
	?>
	<tr style="border-bottom: 1px solid #949599;">
        <td><?php echo $pos[1];?></td>  
        <td><?php echo $pos[2];?></td>  
        <td>
        	<?php
			$consulta2="SELECT ce.nombre, ce.color FROM logisticamaterialesetiquetas lme JOIN clientesetiquetas ce ON ce.idEtiqueta=lme.idEtiqueta WHERE lme.identificadorBulto='$identificadorBulto'";
			$result2 = mysqli_query($link,$consulta2);
			while ($pos2 = mysqli_fetch_array($result2))
			{
				?><div class="etiqueta" style="background:#<?php echo $pos2[1];?>; cursor:default"><div style="float:left; margin-top:3px; white-space: nowrap;"><?php echo $pos2[0];?></div></div><?php
			}
			
			?>        
        </td>  
        <td><?php echo $pos[3];?></td>  
        <td><?php echo $pos[4];?></td>  
        <td align="right"><img id="boton_mostrar_menu_individual_limitacion" style="cursor:pointer;" onclick="mostrar_menu_limitacion('<?php echo $pos[0];?>', '<?php echo $pos[3];?>', '<?php echo $pos[4];?>', event.pageY, event.pageX);" src="img/menu2.png" width="5" height="20" /></td>
	</tr>
	<?php
}
?>
</tbody>
</table>

<div id="menu_individual_limitacion" style="float:left; position:absolute; z-index:1; width:180px; color:#FFF; display:none;"></div>