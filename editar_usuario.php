<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}

$idCliente = $_SESSION["idCliente"];
$idUsuario = $_POST["idUsuario"];
$permisoNuevoAlbaran = $_POST["permisoNuevoAlbaran"];
$permisoEnvios = $_POST["permisoEnvios"];
$permisoRecogidas = $_POST["permisoRecogidas"];
$permisoIncidencias = $_POST["permisoIncidencias"];
$permisoPedidos = $_POST["permisoPedidos"];
$permisoGestionStock = $_POST["permisoGestionStock"];
$permisoNuevasEntradas = $_POST["permisoNuevasEntradas"];
$permisoNuevasSalidas = $_POST["permisoNuevasSalidas"];
$permisoFollowup = $_POST["permisoFollowup"];
$permisoFacturas = $_POST["permisoFacturas"];
$permisoTarifas = $_POST["permisoTarifas"];
$permisoPresupuesto = $_POST["permisoPresupuesto"];
$permisoAdministracion = $_POST["permisoAdministracion"];
$permisoContactos = $_POST["permisoContactos"];
$permisoPedidosLogistica = $_POST["permisoPedidosLogistica"];
$contactosUsuario = $_POST["contactosUsuario"];
$tipoUsuario = $_POST["tipoUsuario"];
$enviosUsuario = $_POST["enviosUsuario"];
$recogidasUsuario = $_POST["recogidasUsuario"];
$idDireccionHabitual = $_POST["idDireccionHabitual"];
$servicios = json_decode($_POST["servicios"], true);
$permisoLlegadas = $_POST["permisoLlegadas"];
$tagsMin = $_POST["tagsMin"];
$pedidosSemana = $_POST["pedidosSemana"];
$permisoLogisticaMasivo = $_POST["permisoLogisticaMasivo"];
$permisoForzarRecogidaContacto = $_POST["permisoForzarRecogidaContacto"];
$permisoConfiguracion = $_POST["permisoConfiguracion"];
$permisoServicios = $_POST["permisoServicios"];
$permisoDevoluciones = $_POST["permisoDevoluciones"];
$permisoFacturacionYTarifas = $_POST["facturacionYTarifas"];
//directos
$permisoDirecto = $_POST["permisoDirectos"];
$permisoDirectoMan = $_POST["permisoDirectosMan"];
$permisoDirectoPrecio = $_POST["permisoDirectosPrecio"];
//directos
$permisos_menu_ecommerce = $_POST["permisoMenuEcommerce"];

$permisosNotificacionesGestiones = $_POST["permisosNotificacionesGestiones"];
$permisosNotificacionesSiniestros = $_POST["permisosNotificacionesSiniestros"];

if ($permisoFacturacionYTarifas == "true")
    $permisoFacturacionYTarifas = "1";
else
    $permisoFacturacionYTarifas = "0";

if ($permisoForzarRecogidaContacto == "true")
    $permisoForzarRecogidaContacto = "1";
else
    $permisoForzarRecogidaContacto = "0";

if ($permisoNuevoAlbaran == "true")
    $permisoNuevoAlbaran = "S";
else
    $permisoNuevoAlbaran = "N";

if ($permisoEnvios == "true")
    $permisoEnvios = "S";
else
    $permisoEnvios = "N";

if ($permisoRecogidas == "true")
    $permisoRecogidas = "S";
else
    $permisoRecogidas = "N";

if ($permisoIncidencias == "true")
    $permisoIncidencias = "S";
else
    $permisoIncidencias = "N";

if ($permisoPedidos == "true")
    $permisoPedidos = "S";
else
    $permisoPedidos = "N";

if ($permisoGestionStock == "true")
    $permisoGestionStock = "S";
else
    $permisoGestionStock = "N";

if ($permisoNuevasEntradas == "true")
    $permisoNuevasEntradas = "S";
else
    $permisoNuevasEntradas = "N";

if ($permisoNuevasSalidas == "true")
    $permisoNuevasSalidas = "S";
else
    $permisoNuevasSalidas = "N";

if ($permisoFollowup == "true")
    $permisoFollowup = "1";
else
    $permisoFollowup = "0";

if ($permisoFacturas == "true")
    $permisoFacturas = "S";
else
    $permisoFacturas = "N";

if ($permisoTarifas == "true")
    $permisoTarifas = "S";
else
    $permisoTarifas = "N";

if ($permisoPresupuesto == "true")
    $permisoPresupuesto = "S";
else
    $permisoPresupuesto = "N";

if ($permisoAdministracion == "true")
    $permisoAdministracion = "1";
else
    $permisoAdministracion = "0";

if ($permisoContactos == "true")
    $permisoContactos = "1";
else
    $permisoContactos = "0";

if ($permisoPedidosLogistica == "true")
    $permisoPedidosLogistica = "1";
else
    $permisoPedidosLogistica = "0";

if ($contactosUsuario == "true")
    $contactosUsuario = "1";
else
    $contactosUsuario = "0";

if ($enviosUsuario == "true")
    $enviosUsuario = "1";
else
    $enviosUsuario = "0";

if ($recogidasUsuario == "true")
    $recogidasUsuario = "1";
else
    $recogidasUsuario = "0";

if ($permisoLlegadas == "true")
    $permisoLlegadas = "1";
else
    $permisoLlegadas = "0";

if ($permisoLogisticaMasivo == "true")
    $permisoLogisticaMasivo = "1";
else
    $permisoLogisticaMasivo = "0";

if ($permisoConfiguracion == "true")
    $permisoConfiguracion = "1";
else
    $permisoConfiguracion = "0";

if ($permisoServicios == "true")
    $permisoServicios = "1";
else
    $permisoServicios = "0";

if ($permisoDevoluciones == "true")
    $permisoDevoluciones = "1";
else
    $permisoDevoluciones = "0";

if (empty($tagsMin))
    $tagsMin = 0;

if (empty($pedidosSemana))
    $pedidosSemana = 0;

if ($permisoDirecto == "true")
    $permisoDirecto = "1";
else
    $permisoDirecto = "0";

if ($permisoDirectoMan == "true")
    $permisoDirectoMan = "1";
else
    $permisoDirectoMan = "0";

if ($permisoDirectoPrecio == "true")
    $permisoDirectoPrecio = "1";
else
    $permisoDirectoPrecio = "0";

if ($permisos_menu_ecommerce == "true")
    $permisos_menu_ecommerce = "1";
else
    $permisos_menu_ecommerce = "0";

if ($permisosNotificacionesGestiones == "true")
    $permisosNotificacionesGestiones = "1";
else
    $permisosNotificacionesGestiones = "0";

if ($permisosNotificacionesSiniestros == "true")
    $permisosNotificacionesSiniestros = "1";
else
    $permisosNotificacionesSiniestros = "0";

$actualizarWidget = "UPDATE clientesusuarios SET permisoDirectos='$permisoDirecto',permisoConsultarDirectos='$permisoDirectoMan', permiso_ver_precio_detalle_directos='$permisoDirectoPrecio' ,permisoConsultarAlbaran='$permisoEnvios', permisoNuevoAlbaran='$permisoNuevoAlbaran', permisoRecogidas='$permisoRecogidas', permisoIncidencias='$permisoIncidencias', permisoPedidos='$permisoPedidos', permisoGestionStock='$permisoGestionStock', permisoNuevasEntradas='$permisoNuevasEntradas', permisoNuevasSalidas='$permisoNuevasSalidas', permisoFollowup='$permisoFollowup', permisoFacturas='$permisoFacturas', permisoTarifas='$permisoTarifas', permisoPresupuesto='$permisoPresupuesto', permisoAdministracion3='$permisoAdministracion', contactosUsuario='$contactosUsuario', permisoContactos='$permisoContactos', permisoPedidosLogistica='$permisoPedidosLogistica', tipo='$tipoUsuario', enviosUsuario='$enviosUsuario', recogidasUsuario='$recogidasUsuario', permisoLlegadas='$permisoLlegadas', tagsMin='$tagsMin', maxPedidosSemana='$pedidosSemana', permisoLogisticaMasivo='$permisoLogisticaMasivo', permisoForzarRecogidaContacto='$permisoForzarRecogidaContacto', permisoConfiguracion='$permisoConfiguracion', permisoServicios='$permisoServicios', permisoDevoluciones='$permisoDevoluciones', permisoFacturacionTarifas = '$permisoFacturacionYTarifas', permisoMenuEcommerce='$permisos_menu_ecommerce', 
permisoNotificacionesGestiones='$permisosNotificacionesGestiones', permisoNotificacionesSiniestros='$permisosNotificacionesSiniestros' ";

if (empty($idDireccionHabitual))
    $actualizarWidget = $actualizarWidget . ", idDireccionHabitual = NULL ";
else
    $actualizarWidget = $actualizarWidget . ", idDireccionHabitual = '$idDireccionHabitual' ";

$actualizarWidget = $actualizarWidget . " WHERE idUsuario='$idUsuario' ";
$result = mysqli_query($link, $actualizarWidget);

$actualizarWidget = "DELETE FROM clientesusuariosservicios WHERE idUsuario='$idUsuario'";
$result = mysqli_query($link, $actualizarWidget);

for ($i = 0; $i < count($servicios); $i++) {
    $idServicio = $servicios[$i][1];
    $consulta = "INSERT INTO clientesusuariosservicios(idUsuario, idServicio) VALUES ('$idUsuario', '$idServicio')";
    $result = mysqli_query($link, $consulta);
}

$_SESSION['permisoNotificacionesGestiones'] = $permisosNotificacionesGestiones;
$_SESSION['permisoNotificacionesSiniestros'] = $permisosNotificacionesSiniestros;

?>