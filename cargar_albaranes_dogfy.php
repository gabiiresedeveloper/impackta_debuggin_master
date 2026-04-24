<?php
include('connect.php');

$idCliente = $_SESSION["idCliente"];
$departamentoLigado = "";

if (!empty($_SESSION["idDepartamento"])) {
    $departamentos = $_SESSION["departamentos"];
    $encontrada = false;
    $i = 0;
    while ($i < count($departamentos) && $encontrada == false) {
        if ($departamentos[$i][0] == $_SESSION["idDepartamento"]) {
            $encontrada = true;
            $departamentoLigado = " AND a.codigoDepartamento='" . $departamentos[$i][1] . "' ";
        }
        $i = $i + 1;
    }
}

$desde = $_POST["desde"];
$hasta = $_POST["hasta"];

//IACI-16 limite feccha coinsulta
if (!testDate($desde, $hasta, false, "/")) {
    $desde = date("d/m/Y");
    $hasta = date("d/m/Y");
}
$albaranDesde = $_POST["albaranDesde"];
$albaranHasta = $_POST["albaranHasta"];
$portesPagados = $_POST["portesPagados"];
$portesDebidos = $_POST["portesDebidos"];
$retorno = $_POST["retorno"];
$sabado = $_POST["sabado"];
$albaranCliente = $_POST["albaranCliente"];
$smsDestino = $_POST["smsDestino"];
$emailDestino = $_POST["emailDestino"];
$emailOrigen = $_POST["emailOrigen"];
$reembolso = $_POST["reembolso"];
$servicio = $_POST["servicio"];
$pesoDesde = $_POST["pesoDesde"];
$pesoHasta = $_POST["pesoHasta"];
$bultosHasta = $_POST["bultosHasta"];
$bultosDesde = $_POST["bultosDesde"];
$departamento = $_POST["departamento"];
$dia = substr($desde, 0, 2);
$mes = substr($desde, 3, 2);
$ano = substr($desde, 6, 4);
$desde = $ano . "/" . $mes . "/" . $dia;
$dia = substr($hasta, 0, 2);
$mes = substr($hasta, 3, 2);
$ano = substr($hasta, 6, 4);
$hasta = $ano . "/" . $mes . "/" . $dia;
$etiquetasArray = [];
$etiquetasArray = json_decode(filter_input(INPUT_POST, "etiquetas"), true);


$desdeEstado = date("Y/m/d", strtotime($desde . "- 30 days"));
$desdeEstado2 = date("Y/m/d", strtotime($desde . "- 90 days"));
$tieneTienda = '1';
$consulta = "SELECT count(*) FROM clientesecommerce WHERE idcliente = " . $_SESSION['idCliente'];
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $nn = $pos[0];
    if ($nn == 0) {
        $tieneTienda = '0';
    }
}
$consulta = "SELECT 
				envio_ultimo_estado_web(a.serviciocompleto), 
				a.referencia, 
                a.serviciocompleto, 
                DATE_FORMAT(a.fecha, '%d-%m-%Y'), 
                a.codigoDepartamento, 
                s.nombre, 
                a.bultos, 
                a.peso, 
                a.destinatario, 
                a.codigoPostalDestino, 
                a.poblacionDestino, 
                a.direccionDestino, 
                a.telefonoDestino, 
                a.movilDestino, 
                a.transmitido, 
                a.idZona, 
                a.observaciones, 
                a.ruta, 
                a.inactivo,
                group_concat(ce.nombre),
                group_concat(ce.color), 
                IFNULL((SELECT mp.idMaterialPedido FROM materialpedidos mp WHERE mp.albaran=a.albaran AND mp.subAlbaran=a.subAlbaran), IFNULL((SELECT ls.idLogisticaSalida FROM logisticasalidas ls WHERE ls.albaran=a.albaran AND ls.subAlbaran=a.subAlbaran), '')) ,
                a.grabacion,
                a.paisDestino,
                IFNULL(cecom.nombre, ''),
                IFNULL(cecom.tipo, ''),
                IFNULL((count(gi.idMensaje)),0) as cantidadMensajes,
                (SELECT concat(gi2.tipo, '|', IFNULL(gi2.fecha_lectura, 'SIN FECHA')) from gestion_incidencias gi2 where gi2.serviciocompleto = a.serviciocompleto order by gi2.idMensaje DESC limit 1) as ultimoTipo,
                (SELECT count(gi3.idMensaje) FROM gestion_incidencias as gi3 WHERE gi3.idUsuario = '" . $_SESSION["idUsuario"] . "' AND gi3.serviciocompleto = a.serviciocompleto) as participado,
                SUBSTRING(mar.albruta, 1, 14),
                mar.parcelNumber
                FROM albaranes a
                LEFT JOIN servicios s on s.idServicio = a.servicio
                LEFT JOIN serviciosinternacional si on si.idServicio = a.servicio
                left join `albaranesetiquetas` ae on a.`serviciocompleto` = ae.`serviciocompleto`
                left join `clientesetiquetas` ce on ae.idetiqueta = ce.idetiqueta
                left join `albaranes_ecommerce` aecom on aecom.serviciocompleto = a.serviciocompleto
                left join `clientesecommerce` cecom on cecom.idEcommerce = aecom.idTienda
                left join gestion_incidencias gi on gi.serviciocompleto = a.serviciocompleto 
                LEFT JOIN matchingalbruta mar ON mar.albmyimpackta = a.serviciocompleto
                WHERE a.idCliente='$idCliente' AND anulado='0' ";

if ($idCliente == "4707") {
    $consulta .= " AND (a.tipo in ('E', 'Y', 'P') or a.grabacion = 'WSIN') " . $departamentoLigado;
} else {
    $consulta .= " AND a.tipo IN ('E','Y','P') " . $departamentoLigado;
}

$consulta = $consulta . " AND a.fecha between '$desde' AND '$hasta' 
                AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_abonados where serviciocompletonuevo <> serviciocompletoanterior) 
                AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_refactura where serviciocompletonuevo <> serviciocompletoanterior) 
                AND a.serviciocompleto NOT IN (SELECT serviciocompletonuevo FROM albaranes_siniestros where serviciocompletonuevo <> serviciocompletoanterior) ";

if ($_POST["engine"] == "local") {

    if (!empty($albaranDesde)) {
        if (!empty($albaranHasta))
            $consulta = $consulta . " AND a.serviciocompleto between '$albaranDesde' AND '$albaranHasta'";
        else
            $consulta = $consulta . " AND a.serviciocompleto = '$albaranDesde'";
    }

    if ($portesDebidos == "true")
        $consulta = $consulta . " AND a.portes='D' ";

    if ($portesPagados == "true")
        $consulta = $consulta . " AND a.portes='P' ";

    if ($retorno == "true")
        $consulta = $consulta . " AND a.retorno='S' ";

    if ($sabado == "true")
        $consulta = $consulta . " AND a.sabado='S' ";

    if ($albaranCliente == "true")
        $consulta = $consulta . " AND a.albaranCliente='S' ";

    if ($smsDestino == "true")
        $consulta = $consulta . " AND a.avisoSMS='S' ";

    if ($emailDestino == "true")
        $consulta = $consulta . " AND a.avisoEmailDestino='S' ";

    if ($emailOrigen == "true")
        $consulta = $consulta . " AND a.avisoEmailOrigen='S' ";

    if ($reembolso == "true")
        $consulta = $consulta . " AND a.rembolso > 0 ";

    if ($servicio != "0")
        $consulta = $consulta . " AND a.servicio='$servicio' ";

    if (!empty($pesoDesde)) {
        if (!empty($pesoHasta))
            $consulta = $consulta . " AND a.peso between '$pesoDesde' AND '$pesoHasta'";
        else
            $consulta = $consulta . " AND a.peso = '$pesoDesde'";
    }

    if (!empty($bultosDesde)) {
        if (!empty($bultosHasta))
            $consulta = $consulta . " AND a.bultos between '$bultosDesde' AND '$bultosHasta'";
        else
            $consulta = $consulta . " AND a.bultos = '$bultosDesde'";
    }

    if ($departamento != -1) {
        $consulta = $consulta . " AND a.codigodepartamento = '$departamento'";
    }

    if ($_SESSION["enviosGrupo"] == "1")
        $consulta = $consulta . " AND a.idUsuario IN(SELECT idUsuario FROM clientesusuariosgrupos WHERE idGrupo='" . $_SESSION["idGrupo"] . "') ";

    else if ($_SESSION["enviosUsuario"] == 1)
        $consulta = $consulta . " AND a.idUsuario='" . $_SESSION["idUsuario"] . "'";


    if ($portesDebidos == "true" || $portesPagados == "true" || $retorno == "true" || $sabado == "true" || $albaranCliente == "true" || $smsDestino == "true" || $emailDestino == "true" || $emailOrigen == "true" || $reembolso == "true" || $servicio != "0" || !empty($pesoDesde) || !empty($bultosDesde)) {
        $filtros = "1";
    } else {
        $filtros = "0";
    }

    $filtroEtiquetas = false;
    $contador = 0;
    $limite = count($etiquetasArray);
    $textoConsultaEtiquetas = " and ae.`idetiqueta` in (";
    for ($i = 0; $i < count($etiquetasArray); $i++) {
        $filtroEtiquetas = true;

        if ($etiquetasArray[$i][3]) {
            $textoConsultaEtiquetas .= "'" . $etiquetasArray[$i][0] . "',";
            $contador++;
        }
    }
    $textoConsultaEtiquetas = substr($textoConsultaEtiquetas, 0, -1);
    $textoConsultaEtiquetas .= ")";

    //si todas las etiquetas son visibles se ve todo.
    if ($contador == $limite) {
        $filtroEtiquetas = false;
    }

    if ($filtroEtiquetas && $contador > 0) {
        $consulta .= $textoConsultaEtiquetas;
    }
} else {
    $keyWord = $_POST["keyword"];
    $consulta .= " AND (a.referencia like '%$keyWord%' OR a.serviciocompleto like '%$keyWord%' OR a.destinatario like '%$keyWord%' OR a.codigoPostalDestino like '%$keyWord%' OR a.poblacionDestino like '%$keyWord%' OR a.direccionDestino like '%$keyWord%' OR a.telefonoDestino like '%$keyWord%' OR a.movilDestino like '%$keyWord%' OR a.observaciones like '%$keyWord%' OR mar.albruta like '%$keyWord%') ";
}

$consulta .= "group by a.`serviciocompleto`";
$consulta .= "LIMIT " . $_POST["limit"] . " OFFSET " . $_POST["offset"];

//echo $consulta;

$arrayAlbaranesPostConsulta = [];
$result = mysqli_query($link, $consulta);
$response = [];
while ($pos = mysqli_fetch_array($result)) {
    $temp = [];
    array_push($arrayAlbaranesPostConsulta, $pos[2]);
    $datos = explode(";", $pos[0]);
    $estadoMomento = $datos[0];
    $fechaEstado = $datos[1];
    $colorMomento = $datos[2];
    $inactivo = $pos[18];
    $dia = substr($pos[18], 8, 2);
    $mes = substr($pos[18], 5, 2);
    $ano = substr($pos[18], 0, 4);
    $hora = substr($pos[18], 11, 5);

    $tipoGrabacion = $pos[22];
    $packagingLogistica = $pos[21];
    $paisDestino = $pos[23];

    if ($inactivo == 1) {
        $estadoMomento = "Pendiente aprobación";
        $colorMomento = "#FF5733";
    }
    $arrayEtiquetas = $pos[19];
    $pattern = "/,/";
    $arrayEtiquetas = preg_split($pattern, $arrayEtiquetas);


    $arrayEtiquetasColor = $pos[20];
    $arrayEtiquetasColor = preg_split($pattern, $arrayEtiquetasColor);
    $nombreTienda = '';
    if ($tieneTienda == '1') {
        $nombreTienda = $pos[24];
        $nombreTienda != "" ?: $nombreTienda = "&nbsp;";
        $logoTienda = $pos[25];
        $logoTienda != "" ?: $logoTienda = "&nbsp;";
        if ($logoTienda != "&nbsp;") {
            switch ($logoTienda) {
                case 'amazon':
                    $logoTienda = "<img src='./img/amazon_mini.png' alt='amazon_mini' height='15px'/>";
                    break;
                case 'ebay':
                    $logoTienda = "<img src='./img/ebay_mini.png' alt='ebay_mini' height='15px'/>";
                    break;
                case 'aliexpress':
                    $logoTienda = "<img src='./img/aliexpress_mini.png' alt='aliexpress_mini' height='15px'/>";
                    break;
                case 'prestashop':
                    $logoTienda = "<img src='./img/prestashop_mini.png' alt='prestashop_mini' height='15px'/>";
                    break;
                case 'shopify':
                    $logoTienda = "<img src='./img/shopify_mini.png' alt='shopify_mini' height='15px'/>";
                    break;
                case 'woocommerce':
                    $logoTienda = "<img src='./img/woocommerce_mini.png' alt='woocommerce_mini' height='15px'/>";
                    break;
            }
        }
    } else {
        $logoTienda = "";
    }

    if ($pos[27] != null) {
        $tipo = explode("|", $pos[27])[0];
        $fechaLectura = explode("|", $pos[27])[1];
    } else {
        $tipo = 0;
        $fechaLectura = null;
    }
    $participado = "0";
    $participado = $pos[28];

    $htmlGestiones = "";
    if ((intval($pos[26]) == 1 && $tipo == "ATC") || $tipo == "ATC" && $fechaLectura == "SIN FECHA" && $participado > 0) {
        $htmlGestiones = "<img albaran='" . $pos[2] . "' class='mensajeUser' src='./img/new_message.png' alt='new_message' height='20px'/>";
    }

    $temp = [
        $estadoMomento,
        $fechaEstado,
        $pos[0],
        $pos[1],
        $pos[2],
        $pos[3],
        $pos[4],
        $pos[5],
        $pos[6],
        $pos[7],
        $pos[8],
        $pos[9],
        $pos[10],
        $pos[11],
        $pos[12],
        $pos[13],
        $pos[14],
        $pos[15],
        $pos[16],
        $pos[17],
        $pos[18],
        $pos[19],
        $pos[20],
        $pos[21],
        $pos[22],
        $pos[23],
        $pos[24],
        $pos[25],
        $pos[26],
        $pos[27],
        $pos[28],
        $pos[29],
        $pos[30],
        $arrayEtiquetas,
        $arrayEtiquetasColor,
        $logoTienda,
        $nombreTienda,
        $colorMomento,
        $tipo,
        $fechaLectura,
        $participado,
        $packagingLogistica,
        $tipoGrabacion,
        $paisDestino,
        $tieneTienda,
        $htmlGestiones
    ];

    array_push($response, $temp);
}

echo json_encode($response);
