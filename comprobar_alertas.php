<?php

include('connect.php');

if (!isset($_SESSION["idUsuario"])) {
    header("Location: index.php");
}
else
{
    if ($_SESSION["idUsuario"] == false) {
        header("Location: index.php");
    }
    
    
    $idEmpresa = $_SESSION["idEmpresa"];
    $idCliente = $_SESSION["idCliente"];
    $idUsuario = $_SESSION["idUsuario"];
    $idDepartamento = $_SESSION["idDepartamento"];
    
    
    
    $respuesta = array();
    
    $num = 0;

    
    //NUMERO DE ALERTAS
    $consulta = "SELECT COUNT(*) FROM alertas WHERE idEmpresa='" . $idEmpresa . "' AND estado='A'";
    $resultDir = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_row($resultDir)) {
        $num = $pos[0];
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
        $num = $num + 1;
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
    
    
    
    $resultDir = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_row($resultDir)) {
        $num = $num + 1;
    }
    
    
    
    
    
    
    
    
    
    
    
    array_push($respuesta, $num);
    
    echo json_encode($respuesta);
}
?>
