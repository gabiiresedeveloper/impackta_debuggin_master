<?php
include('connect.php');


if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
}


$nombreUsuario = $_SESSION["nombreUsuario"];

$idGrupo = $_POST["idGrupo"];

$permisoNuevoAlbaran = $_POST["permisoNuevoAlbaran"];
$permisoEnvios = $_POST["permisoEnvios"];
$permisoRecogidas = $_POST["permisoRecogidas"];
$permisoIncidencias = $_POST["permisoIncidencias"];
$permisoPackaging = $_POST["permisoPackaging"];

$permisoGestionStock = $_POST["permisoGestionStock"];

$permisoFollowup = $_POST["permisoFollowup"];

$permisoFacturacion = $_POST["permisoFacturacion"];

$permisoTarifas = $_POST["permisoTarifas"];
$permisoPresupuesto = $_POST["permisoPresupuesto"];

$permisoAdministracion = $_POST["permisoAdministracion"];
$permisoContactos = $_POST["permisoContactos"];
$permisoPedidos = $_POST["permisoPedidos"];

$contactoUsuario = $_POST["contactoUsuario"];

$enviosUsuario = $_POST["enviosUsuario"];
$enviosGrupo = $_POST["enviosGrupo"];

$recogidasUsuario = $_POST["recogidasUsuario"];
$recogidasGrupo = $_POST["recogidasGrupo"];

$pedidosGrupo = $_POST["pedidosGrupo"];

$permisosLlegadas = $_POST["permisosLlegadas"];

$tagsMin = $_POST["tagsMin"];

$pedidosSemana = $_POST["pedidosSemana"];

$servicios = json_decode($_POST["servicios"], true);


if($permisoNuevoAlbaran=="true")
	$permisoNuevoAlbaran="1";
else
	$permisoNuevoAlbaran="0";



if($permisoEnvios=="true")
	$permisoEnvios="1";
else
	$permisoEnvios="0";
	

if($permisoRecogidas=="true")
	$permisoRecogidas="1";
else
	$permisoRecogidas="0";
	
	
if($permisoIncidencias=="true")
	$permisoIncidencias="1";
else
	$permisoIncidencias="0";
	
	
if($permisoPackaging=="true")
	$permisoPackaging="1";
else
	$permisoPackaging="0";
	
	
if($permisoGestionStock=="true")
	$permisoGestionStock="1";
else
	$permisoGestionStock="0";
	

	
if($permisoFollowup=="true")
	$permisoFollowup="1";
else
	$permisoFollowup="0";
	
	
if($permisoFacturacion=="true")
	$permisoFacturacion="1";
else
	$permisoFacturacion="0";
	
	
if($permisoTarifas=="true")
	$permisoTarifas="1";
else
	$permisoTarifas="0";
	
	
if($permisoPresupuesto=="true")
	$permisoPresupuesto="1";
else
	$permisoPresupuesto="0";
	
	
	
if($permisoAdministracion=="true")
	$permisoAdministracion="1";
else
	$permisoAdministracion="0";


if($permisoContactos=="true")
	$permisoContactos="1";
else
	$permisoContactos="0";
	
	
if($permisoPedidos=="true")
	$permisoPedidos="1";
else
	$permisoPedidos="0";
	
	
if($contactoUsuario=="true")
	$contactoUsuario="1";
else
	$contactoUsuario="0";
	
	
	
if($enviosUsuario=="true")
	$enviosUsuario="1";
else
	$enviosUsuario="0";
	
	
if($enviosGrupo=="true")
	$enviosGrupo="1";
else
	$enviosGrupo="0";
	
	
	
if($recogidasUsuario=="true")
	$recogidasUsuario="1";
else
	$recogidasUsuario="0";
	
	
if($recogidasGrupo=="true")
	$recogidasGrupo="1";
else
	$recogidasGrupo="0";
	
	
if($pedidosGrupo=="true")
	$pedidosGrupo="1";
else
	$pedidosGrupo="0";
	
	
	
if($permisosLlegadas=="true")
	$permisosLlegadas="1";
else
	$permisosLlegadas="0";
	
	
	
if(empty($tagsMin))
	$tagsMin = 0;
	
	
if(empty($pedidosSemana))
	$pedidosSemana = 0;
	
	
$nombreUsuario = str_replace("'", "''", $nombreUsuario);



$actualizarWidget="UPDATE clientesgrupos SET permisoEnvios='$permisoEnvios', permisoRecogidas='$permisoRecogidas', permisoIncidencias='$permisoIncidencias', permisoPackaging='$permisoPackaging', permisoGestionStock='$permisoGestionStock',  permisoFollowup='$permisoFollowup', permisoFacturacion='$permisoFacturacion', permisoVerTarifas='$permisoTarifas', permisoPresupuesto='$permisoPresupuesto', permisoAdministracion='$permisoAdministracion', permisoContactos='$permisoContactos', permisoPedidos='$permisoPedidos', contactosUsuario='$contactoUsuario', enviosUsuario='$enviosUsuario', enviosGrupo='$enviosGrupo', recogidasUsuario='$recogidasUsuario', recogidasGrupo='$recogidasGrupo', pedidosGrupo='$pedidosGrupo',  usuarioModificacion='$nombreUsuario', permisoNuevoAlbaran='$permisoNuevoAlbaran', permisoLlegadas='$permisosLlegadas', tagsMin='$tagsMin', maxPedidosSemana='$pedidosSemana', fechaModificacion=CURRENT_TIMESTAMP() WHERE idGrupo='$idGrupo'";


$result = mysqli_query($link,$actualizarWidget);


$actualizarWidget="DELETE FROM clientesgruposservicios WHERE idGrupo='$idGrupo'";
$result = mysqli_query($link,$actualizarWidget);



for($i=0; $i < count($servicios); $i++)
{
	$idServicio = $servicios[$i][1];
	
	$consulta="INSERT INTO clientesgruposservicios(idGrupo, idServicio) VALUES ('$idGrupo', '$idServicio')";
	$result = mysqli_query($link,$consulta);
}
?>