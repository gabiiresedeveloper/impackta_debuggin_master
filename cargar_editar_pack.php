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

<script>
var borrarImagenPack = false;



function borrar_pack(id){
	if (confirm("¿Seguro que desea eliminar el pack?"))
	{
		var parametros = {"id": id};

		$.ajax({
			data:  parametros,
			url:   'borrar_pack.php',
			type:  'post',
			success:  function (response) {		
				cargar_stock();
				cargar_stock_tabla();	
				
				$('#ventana_editar_pack').fadeOut(300);
				$('#sombra').delay(300);
				$('#sombra').fadeOut(100);					
			}
		});
	}
}


function editar_pack(id, codigo, nombre, descripcion){
	if(codigo.trim().length == 0 || nombre.trim().length == 0)
	{
		Swal.fire({
  text: "Indique un código y un nombre para el pack que desea editar"});
	}
	else
	{	
		var parametros = {"id": id, "codigo": codigo, "nombre": nombre, "descripcion": descripcion, "borrarImagen": borrarImagenPack, "etiquetas": JSON.stringify(editarPackEtiqueta)};
		
		$.ajax({
			data:  parametros,
			url:   'editar_pack.php',
			type:  'post',
			success:  function (response) {				
				
				var formulario = new FormData(document.getElementById("formulario_editar_imagen_pack"));	
				
				$.ajax({
					url: "editar_pack_imagen.php?id=" + id,
					type: "post",
					dataType: "html",
					data: formulario,
					cache: false,
					contentType: false,
					processData: false,
					success: function (response) {
						cargar_stock();
						cargar_stock_tabla();	
						
						$('#ventana_editar_pack').fadeOut(300);
						$('#sombra').delay(300);
						$('#sombra').fadeOut(100);																									   
					}
				});
			}
		});
	}
}





/**********************************************************
*						IMAGEN
**********************************************************/

function archivo_pack(evt) {
	var files = evt.target.files;
		
	if (files.length == 1)
	{
		//Solo admitimos imágenes.
		if (files[0].type == ('image/png') || files[0].type == ('image/jpg') || files[0].type == ('image/jpeg'))
		{
			if (files[0].size > 2000000)
			{
				Swal.fire({
  text: "La imagen debe ocupar menos de 2Mb"});
				borrar_imagen_pack();
			}
			else
			{
				var reader = new FileReader();
				
				reader.onload = (function (theFile) {
					return function (e) {						
						document.getElementById("previsualizacion_imagen_pack").style.backgroundImage = "url('"+ e.target.result +"')";	
						document.getElementById("previsualizacion_imagen_pack").innerHTML = "";			
						
						document.getElementById("boton_borrar_imagen_pack").style.display = "block";
					};
				})(files[0]);

				reader.readAsDataURL(files[0]);
				
			}
		}
		else
		{
			Swal.fire({
  text: "Solo puede seleccionar imágenes .png y .jpg"});
			borrar_imagen_pack();
		}
	}
	else
	{
		borrar_imagen_pack();
	}
}


function borrar_imagen_pack(){
	document.getElementById('file_imagen_pack').value = "";
	document.getElementById("previsualizacion_imagen_pack").innerHTML = '<div style="float:left; width:100%; text-align:center; margin-top:85px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div><div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade una imagen</div>';		
	document.getElementById("boton_borrar_imagen_pack").style.display = "none";
	document.getElementById("previsualizacion_imagen_pack").style.backgroundImage ="";
	borrarImagenPack = true;
}
</script>





<?php

$id = $_POST["id"];
$etiquetas = json_decode($_POST["etiquetas"], true);


$consulta="SELECT idPack, codigo, nombre, descripcion, imagen FROM logisticapacks WHERE idPack='$id'";
$result = mysqli_query($link,$consulta);
if ($pos = mysqli_fetch_array($result))
{
	?>  
    <div style="float:left; width:390px;"> 
        <input class="input" type="text" name="editar_pack_nombre" id="editar_pack_nombre" placeholder="Nombre" value="<?php echo $pos[2];?>" style="width:368px; float:left;" onkeyup="if(event.keyCode == 13){ document.getElementById('editar_pack_codigo').focus(); }"/>
        <input class="input" type="text" name="editar_pack_codigo" id="editar_pack_codigo" placeholder="Código" value="<?php echo $pos[1];?>" style="width:368px; float:left; margin-top:20px;" onkeyup="if(event.keyCode == 13){ document.getElementById('editar_pack_descripcion').focus(); }"/>
        
        <textarea class="input" name="editar_pack_descripcion" id="editar_pack_descripcion" style="width:368px; height:70px; margin-top:20px;" placeholder="Descripción"><?php echo $pos[3];?></textarea> 
         
        <input class="input_nuevo" type="text" name="editar_pack_etiquetas" id="editar_pack_etiquetas" placeholder="Tags" style="width:368px; float:left; margin-top:20px" onkeyup="if(event.keyCode == 13){ nueva_etiqueta(this.value, 'listado_editar_pack_etiqueta') } else{ buscar_etiqueta(this.value, 'listado_editar_pack_etiqueta') }"/>
        <div id="listado_editar_pack_etiqueta" class="listado_busquedas" style="float:left; width: 388px; margin-top: 50px; max-height: 160px; overflow: auto;"></div>                          
        
    </div>
    
    <?php
    if(!empty($pos[4]))
	{
		?><div id="boton_borrar_imagen_pack" style="float: right; cursor: pointer; margin-left: 618px; margin-top: 10px; position: absolute;" onclick="borrar_imagen_pack();"><img src="img/eliminar2.png" width="20" height="20" /></div><?php
	}
	?>
    
    <div id="previsualizacion_imagen_pack" onclick="$('#file_imagen_pack').click();" style="background:#FFF; float:left; width:240px; height:240px; margin-left:20px; background-repeat: no-repeat; background-size: contain; background-position: 50%; cursor:pointer; <?php if(!empty($pos[4])){?> background-image:url(https://www.impackta.com/myImpackta/img/packs/<?php echo $pos[4];?>); <?php }?>">    
    	<?php
        if(empty($pos[4]))
		{
			?>
    		<div style="float:left; width:100%; text-align:center; margin-top:85px;"><img src="img/nueva_imagen.png" width="35" height="43" /></div>
	        <div style="float:left; width:100%; text-align:center; margin-top:10px;">Añade una imagen</div>    
	        <?php
        }
        ?>
    </div>  
    
    <div id="editar_pack_etiquetas_listado" style="float:left; width: 100%; height:60px; overflow:auto; margin-top:10px;"></div>        
        
    
    <button class="boton_rojo" style="float:left;" onclick="borrar_pack('<?php echo $id;?>')">Eliminar</button>
    
    <button class="boton" style="float:right; margin-left:20px;" onclick="$('#ventana_editar_pack').fadeOut(300); $('#sombra').delay(300); $('#sombra').fadeOut(100);">Cancelar</button>
    <button class="boton" style="float:right; margin-left:20px;" onclick="editar_pack('<?php echo $id;?>', document.getElementById('editar_pack_codigo').value, document.getElementById('editar_pack_nombre').value, getElementById('editar_pack_descripcion').value);">Aceptar</button>
    <?php
}

$consulta2="SELECT ce.idEtiqueta FROM logisticamaterialesetiquetas lme JOIN clientesetiquetas ce ON ce.idEtiqueta=lme.idEtiqueta WHERE lme.identificadorBulto='$id'";
$result2 = mysqli_query($link,$consulta2);
while ($pos2 = mysqli_fetch_array($result2))
{
	for($i=0; $i<count($etiquetas); $i++)
	{
		if($etiquetas[$i][0]==$pos2[0])
		{
			?>
            <script>
			seleccionar_etiqueta(<?php echo $i;?>,'listado_editar_pack_etiqueta');
			</script>
            <?php
		}
	}
}
?>



<form enctype="multipart/form-data" id="formulario_editar_imagen_pack" style="display:none;" method="post">
	<input type="file" id="file_imagen_pack" name="file_imagen_pack" nombre=""/>
</form>

<script>
document.getElementById('file_imagen_pack').addEventListener('change', archivo_pack, false);
</script>