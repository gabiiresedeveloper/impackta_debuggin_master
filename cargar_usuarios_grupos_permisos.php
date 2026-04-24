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
	$('#tabla_usuarios_nuevo_permiso').DataTable({
		paging: false,
		scrollX: false,
		scrollY: "250px",
		"order": [[ 0, "desc" ]]
	});
});


$(document).ready(function() {
	$('#tabla_grupos_nuevo_permiso').DataTable({
		paging: false,
		scrollX: false,
		scrollY: "250px",
		"order": [[ 0, "desc" ]]
	});
});




function nuevo_permiso_scroll(margen){
	
	
	
	if(margen == 0)
	{
		document.getElementById('nuevo_permiso_usuarios_no').style.display = 'none';
		document.getElementById('nuevo_permiso_usuarios_si').style.display = 'block';
		
		document.getElementById('nuevo_permiso_grupos_si').style.display = 'none';
		document.getElementById('nuevo_permiso_grupos_no').style.display = 'block';
	}
	else if(margen == -100)
	{
		document.getElementById('nuevo_permiso_grupos_no').style.display = 'none';
		document.getElementById('nuevo_permiso_grupos_si').style.display = 'block';
		
		document.getElementById('nuevo_permiso_usuarios_si').style.display = 'none';
		document.getElementById('nuevo_permiso_usuarios_no').style.display = 'block';
	}
	
	
	$("#nuevo_permiso_scroll").animate({
		marginLeft: margen + "%"
	}, 500);
}
</script>
<style>
#tabla_usuarios_nuevo_permiso_filter{
	display:none;
}


#tabla_grupos_nuevo_permiso_filter{
	display:none;
}
</style>
<?php

$id = $_POST["id"];
$idCliente = $_SESSION["idCliente"];

?>


<div id="nuevo_permiso_usuarios_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0;">Usuarios</div>
<div id="nuevo_permiso_usuarios_no" onclick="nuevo_permiso_scroll(0)" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px; display:none">Usuarios</div>

<div id="nuevo_permiso_grupos_si" style="float:left; font-family:'negrita', 'negritaIE'; padding:13px; border-radius: 5px; background-color: #cfeefb; border: solid 1px #1ac1f0; display:none">Grupos</div>
<div id="nuevo_permiso_grupos_no" onclick="nuevo_permiso_scroll(-100)" style="float:left; font-family:'negrita', 'negritaIE'; cursor:pointer; padding:13px;">Grupos</div>

<div style="float:left; width:500px; overflow:hidden;">
	<div id="nuevo_permiso_scroll" style="float:left; width:1000px;">
    	<div style="float:left; width:500px;">
           	<table id="tabla_usuarios_nuevo_permiso" cellspacing="0" cellpadding="0" width="100%">
                <thead>
                    <tr class="header" style="text-align:left">
                    	<th style="min-width:208px;" id="tabla_grupos_nuevo_permiso_codigo">Código</th>
                        <th style="min-width:110px;" id="tabla_grupos_nuevo_permiso_nombre">Nombre</th>
                        <th style="min-width:70px;" id="tabla_grupos_nuevo_permiso_grupo">Grupo</th>
                    </tr>
                </thead>
                <tbody>
              
            <?php
            
            $consulta="SELECT cu.idUsuario, cu.codigo, cu.nombre, cu.apellidos, cg.nombre FROM clientesusuarios cu LEFT JOIN clientesusuariosgrupos cug ON cug.idUsuario=cu.idUsuario LEFT JOIN clientesgrupos cg ON cg.idGrupo = cug.idGrupo WHERE cu.idCliente='$idCliente' AND cu.tipo='Usuario' AND cu.idUsuario NOT IN (SELECT lmp.idUsuario FROM logisticamaterialespermisos lmp WHERE lmp.identificadorBulto='$id')";					
            $result = mysqli_query($link,$consulta);
            while ($pos = mysqli_fetch_array($result))
            {			
                
                ?>
                <tr style="border-bottom: 1px solid #949599; cursor:pointer;" id="<?php echo 'tabla_usuarios_nuevo_permiso_fila_'.$pos[0];?>" onclick="seleccionar_usuario('<?php echo $pos[0];?>');">
                    <td><?php echo $pos[1];?></td>
                    <td><?php echo $pos[2]." ".$pos[3];?></td>    
                    <td><?php echo $pos[4];?></td>    
                </tr>
                <?php
            }
            ?>
            </tbody>
            </table>
    	</div>
        
        <div style="float:left; width:500px;">
        	<table id="tabla_grupos_nuevo_permiso" cellspacing="0" cellpadding="0" width="100%">
                <thead>
                    <tr class="header" style="text-align:left">
                        <th style="min-width:463px;" id="tabla_grupos_nuevo_permiso_nombre">Nombre</th>
                    </tr>
                </thead>
                <tbody>
              
            <?php
            
            $consulta="SELECT cg.idGrupo, cg.nombre FROM clientesgrupos cg WHERE cg.idCliente='$idCliente' AND cg.idGrupo NOT IN (SELECT lmpg.idGrupo FROM logisticamaterialespermisosgrupo lmpg WHERE lmpg.identificadorBulto='$id')";
            $result = mysqli_query($link,$consulta);
            while ($pos = mysqli_fetch_array($result))
            {			
                
                ?>
                <tr style="border-bottom: 1px solid #949599; cursor:pointer;" id="<?php echo 'tabla_grupos_nuevo_permiso_fila_'.$pos[0];?>" onclick="seleccionar_grupo('<?php echo $pos[0];?>');">
                    <td><?php echo $pos[1];?></td>
      
                </tr>
                <?php
            }
            ?>
            </tbody>
            </table>
    	</div>
        
    </div>
</div>




