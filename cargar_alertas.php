<?php

include('connect.php');

if (!isset($_SESSION["idUsuario"]))
{
    exit();
}

$idEmpresa = $_SESSION["idEmpresa"];
$idCliente = $_SESSION["idCliente"];
$idUsuario = $_SESSION["idUsuario"];
$idDepartamento = $_SESSION["idDepartamento"];


$alertas = array();


//ALERTAS
$consulta = "SELECT descripcion FROM alertas WHERE idEmpresa='" . $idEmpresa . "' AND estado='A'";
$resultDir = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_row($resultDir)) {
    array_push($alertas, $pos[0]);
}

$fecha = date('Y/m/d');
$nuevafecha = strtotime('-7 days', strtotime($fecha));
$nuevafecha = date('Y/m/d', $nuevafecha);
$etiquetas_filtros = array();

//ALERTA NUEVOS PRODUCTOS LOGISTICA
//COMPRUEBO SI EL USUARIO PERTENECE A UN GRUPO
$consulta = "SELECT idGrupo FROM clientesusuariosgrupos WHERE idUsuario='$idUsuario'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $idGrupo = $pos[0];
    //SI PERTENECE A UN GRUPO BUSCO LOS TAGS FILTRADOS PARA ESE GRUPO
    $consulta = "SELECT idEtiqueta FROM logisticagrupoetiquetas WHERE idGrupo='$idGrupo'";
    $result = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_array($result)) {
        $filtroEtiquetasFiltros = true;

        array_push($etiquetas_filtros, $pos[0]);
    }
} else {
    //COMPRUEBO SI EL USUARIO TIENE FILTROS POR TAGS
    $consulta = "SELECT idEtiqueta FROM logisticausuarioetiquetas WHERE idUsuario='$idUsuario'";
    $result = mysqli_query($link, $consulta);
    while ($pos = mysqli_fetch_array($result)) {
        $filtroEtiquetasFiltros = true;

        array_push($etiquetas_filtros, $pos[0]);
    }
}







$consulta = "SELECT lm.identificadorBulto, lm.codigo, lm.nombre FROM logisticamateriales lm ";

if (count($etiquetas_filtros) > 0) {
    $consulta = $consulta . " JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto=lm.identificadorBulto ";
}


$consulta = $consulta . " WHERE lm.idCliente = '$idCliente' AND lm.fechaRegistro >= '$nuevafecha'";



if (count($etiquetas_filtros) > 0) {
    for ($i = 0; $i < count($etiquetas_filtros); $i++) {
        if ($i == 0)
            $entran = " AND(lme.idEtiqueta='" . $etiquetas_filtros[$i] . "'";
        else
            $entran = $entran . " OR lme.idEtiqueta='" . $etiquetas_filtros[$i] . "'";
    }

    $entran = $entran . ")";

    $consulta = $consulta . " " . $entran;
}

$consulta = $consulta . " GROUP BY lm.identificadorBulto ";


$mensaje = "";

$resultDir = mysqli_query($link, $consulta);


if ($pos = mysqli_fetch_row($resultDir)) {
    $mensaje = '<div style="margin-bottom:5px;">¡Nuevos productos!</div>';
}


while ($pos = mysqli_fetch_row($resultDir)) {
    $mensaje = $mensaje . '<div style="cursor:pointer; font-size:12px; height: 16px; overflow: hidden;" onclick="abrir_alerta_nuevo_producto(' . $pos[0] . ');"><li>' . $pos[1] . ' - ' . $pos[2] . '</li></div>';
}


if (!empty($mensaje)) {
    array_push($alertas, $mensaje);
}



 //MIRAMOS ENVIOS CON DOCUMENTACIÓN ADUANERA PENDIENTE PARA EL DÍA DE HOY
 $today = date('Y/m/d'); 
    

 $sql = "SELECT a.serviciocompleto, aa.serviciocompleto 
 FROM albaranes a 
 LEFT JOIN albaranes_aduanas aa on aa.serviciocompleto = a.serviciocompleto 
 WHERE a.idCliente = ? AND a.fecha = ? AND ( a.paisDestino IN ('ANDORRA', 'REINO UNIDO', 'SUIZA', 'NORUEGA', 'TURQUIA', 'ISLANDIA', 'ALBANIA', 'BOSNIA', 'KOSOVO', 'MONTENEGRO', 'SAN MARINO', 'MACEDONIA', 'SERBIA', 'VATICANO', 'LIECHTENSTEIN') 
 OR (a.paisDestino = 'ESPAÑA' AND (a.codigoPostalDestino LIKE '35%' OR a.codigoPostalDestino like '38%')))
 AND a.anulado=0 and aa.serviciocompleto is null 
 AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_abonados) 
 AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_refactura) 
 AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_siniestros) ";

 if (!empty($idDepartamento))
 {
     $sql .= " AND a.codigoDepartamento = (SELECT codigo FROM departamentos WHERE idDepartamento = '" . $idDepartamento . "') ";
 }


 $sentencia = $link->prepare($sql);
 $sentencia->bind_param('ss', $idCliente, $today);
 $sentencia->execute();

 if ($sentencia->fetch()){
    $sentencia->close();
    $descripcion = 'Tiene documentación para aduanas, clica <a href="https://aduanas.impackta.com">aquí</a> para acceder al portal de aduanas.';
    array_push($alertas, $descripcion);
 }



/*


  $mensaje = "";



  $consulta="SELECT lm.codigo, lm.nombre
  FROM logisticaentradas le
  JOIN logisticaentradaslineas lel ON le.idLogisticaEntrada=lel.idLogisticaEntrada
  JOIN logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto ";

  if(count($etiquetas_filtros) > 0)
  {
  $consulta = $consulta." JOIN logisticamaterialesetiquetas lme ON lme.identificadorBulto=lm.identificadorBulto ";
  }


  $consulta = $consulta." WHERE le.idCliente='$idCliente' AND fecha>='$nuevafecha'";


  if(count($etiquetas_filtros) > 0)
  {
  for($i=0;$i<count($etiquetas_filtros);$i++)
  {
  if($i==0)
  $entran = " AND(lme.idEtiqueta='".$etiquetas_filtros[$i]."'";
  else
  $entran = $entran." OR lme.idEtiqueta='".$etiquetas_filtros[$i]."'";
  }

  $entran = $entran.")";

  $consulta = $consulta." ".$entran;
  }

  $consulta = $consulta." GROUP BY lm.identificadorBulto ";


  $resultDir = mysqli_query($link,$consulta);

  if ($pos = mysqli_fetch_row($resultDir))
  {
  $mensaje = '<div style="margin-bottom:5px;">¡Nueva entrada de material!</div>';
  }



  while ($pos = mysqli_fetch_row($resultDir))
  {
  $mensaje = $mensaje.'<div style="cursor:pointer; font-size:12px; height: 16px; overflow: hidden;"><li>'.$pos[0].' - '.$pos[1].'</li></div>';
  }




  if(!empty($mensaje))
  {
  array_push($alertas, $mensaje);
  }
 */

//array_push($alertas, '<div style="float:left; width:100%">Por error algunas etiquetas han salido sin código de barras, por favor revisar y reetiquetar</div><div style="float:left; width:100%; margin-top:10px; text-align:center;"><img src="img/etiqueta_defectuosa.JPG" width="150" /></div>');


echo json_encode($alertas);
?>
