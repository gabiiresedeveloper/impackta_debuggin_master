<?php

include('connect.php');


if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}


$idCliente = $_SESSION["idCliente"];

$idruta = $_POST["ruta"];

$remitente = $_POST["remitente"];
$cpOrigen = $_POST["cpOrigen"];
$poblacionOrigen = $_POST["poblacionOrigen"];
$direccionOrigen = $_POST["direccionOrigen"];
$telefonoOrigen = $_POST["telefonoOrigen"];
$emailOrigen = $_POST["emailOrigen"];
$personaContacto = $_POST["personaContacto"];
$observacionesRecogida = $_POST["observacionesRecogida"];

$destinatario = $_POST["destinatario"];
$cpDestino = $_POST["cpDestino"];
$poblacionDestino = $_POST["poblacionDestino"];
$direccionDestino = $_POST["direccionDestino"];
$telefonoDestino = $_POST["telefonoDestino"];
$movilDestino = $_POST["movilDestino"];
$emailDestino = $_POST["emailDestino"];
$observacionesEnvio = $_POST["observacionesEnvio"];

$servicio = $_POST["servicio"];
$departamento = $_POST["departamento"];
$referencia = $_POST["referencia"];

$reembolso = $_POST["reembolso"];
$retorno = $_POST["retorno"];
$sabado = $_POST["sabado"];
$portes = $_POST["portes"];
$albaran_cliente = $_POST["albaran_cliente"];

$aviso_sms = $_POST["aviso_sms"];
$email_destino = $_POST["email_destino"];
$email_origen = $_POST["email_origen"];

$vehiculo = $_POST["vehiculo"];
$bultos = $_POST["bultos"];
$peso = $_POST["peso"];

$desde11 = $_POST["desde11"];
$desde12 = $_POST["desde12"];
$hasta11 = $_POST["hasta11"];
$hasta12 = $_POST["hasta12"];
$desde21 = $_POST["desde21"];
$desde22 = $_POST["desde22"];
$hasta21 = $_POST["hasta21"];
$hasta22 = $_POST["hasta22"];

$dia = $_POST["dia"];
$mes = $_POST["mes"];
$ano = $_POST["ano"];

$aOrigen = $_POST["aOrigen"];
$kmsOrigen = $_POST["kmsOrigen"];

$aDestino = $_POST["aDestino"];
$kmsDestino = $_POST["kmsDestino"];

$idRecogida = $_POST["idRecogida"];


if ($retorno == "true")
    $retorno = "S";
else
    $retorno = "N";


if ($sabado == "true")
    $sabado = "S";
else
    $sabado = "N";


if ($portes == "true")
    $portes = "D";
else
    $portes = "P";


if ($albaran_cliente == "true")
    $albaran_cliente = "S";
else
    $albaran_cliente = "N";


if ($aviso_sms == "true")
    $aviso_sms = "S";
else
    $aviso_sms = "N";


if ($email_destino == "true")
    $email_destino = "S";
else
    $email_destino = "N";


if ($email_origen == "true")
    $email_origen = "S";
else
    $email_origen = "N";



if (strlen($desde11) == 1)
    $desde11 = "0" . $desde11;

if (strlen($desde12) == 1)
    $desde12 = "0" . $desde12;

if (strlen($hasta11) == 1)
    $hasta11 = "0" . $hasta11;

if (strlen($hasta12) == 1)
    $hasta12 = "0" . $hasta12;


if (strlen($desde21) == 1)
    $desde21 = "0" . $desde21;

if (strlen($desde22) == 1)
    $desde22 = "0" . $desde22;

if (strlen($hasta21) == 1)
    $hasta21 = "0" . $hasta21;

if (strlen($hasta22) == 1)
    $hasta22 = "0" . $hasta22;


$horaMinima = $desde11 . ":" . $desde12;
$horaMaxima = $hasta11 . ":" . $hasta12;
$horaMinima2 = $desde21 . ":" . $desde22;
$horaMaxima2 = $hasta21 . ":" . $hasta22;

if ($horaMinima2 = ":")
    $horaMinima2 = "";

if ($horaMaxima2 = ":")
    $horaMaxima2 = "";


$fechaRecogida = $ano . "/" . $mes . "/" . $dia;


$remitente = str_replace("'", "''", $remitente);
$poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
$direccionOrigen = str_replace("'", "''", $direccionOrigen);
$personaContacto = str_replace("'", "''", $personaContacto);
$observacionesRecogida = str_replace("'", "''", $observacionesRecogida);

$destinatario = str_replace("'", "''", $destinatario);
$poblacionDestino = str_replace("'", "''", $poblacionDestino);
$direccionDestino = str_replace("'", "''", $direccionDestino);
$observacionesEnvio = str_replace("'", "''", $observacionesEnvio);

$referencia = str_replace("'", "''", $referencia);


//COMPRUEBO SI EL CLIENTE TIENE FORZADA UNA CANALIZACION EN LA RECOGIDA
$consulta = "SELECT era.idAgencia, ccr.idPoblacion FROM clientescanalizacionesrecogidas ccr JOIN empresasrutasagencias era ON ccr.idEmpresa=era.idEmpresa WHERE ccr.idCliente='$idCliente' AND ccr.destinatario LIKE '%$destinatario%' AND era.idRuta='$idruta'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $agencia = $pos[0];
    $idPoblacion = $pos[1];

    $consulta = "SELECT idPoblacion FROM poblaciones WHERE codigoPostal='$cpDestino' AND idPoblacion='$idPoblacion'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $aDestino = $agencia;
    }
}



//SI EL SERVICIO ES 830 Y NO TIENE LA POBLACION LO CAMBIO POR UN 10 HORAS
if ($servicio == "830" || $servicio == "83S") {
    $pob = str_replace("'", "''", $poblacionDestino);
    $consulta = "SELECT c.admite830 FROM canalizaciones c JOIN poblaciones p ON p.idPoblacion=c.idPoblacion WHERE p.codigoPostal='$cpDestino' AND p.nombre='$poblacionDestino' AND c.idRuta='$idruta'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $admite830 = $pos[0];

        if ($admite830 == 0) {
            if ($servicio == "830")
                $servicio = "010";
            elseif ($servicio == "83S")
                $servicio = "10S";
        }
    }
}



//COMPRUEBO SI EL TIPO DE SERVICIO TIENE UN MAXIMO DE KILOGRAMOS
$consulta = "SELECT maxKgEnruta FROM servicios WHERE idServicio='$servicio' AND maxKg<'$peso' AND maxKgEnruta is not NULL";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $servicio = $pos['maxKgEnruta'];
}




//INSERTO LA RECOGIDA		
$consulta = "UPDATE recogidas SET referencia='$referencia', fecha='$fechaRecogida', codigoDepartamento='$departamento', remitente='$remitente', codigoPostalOrigen='$cpOrigen', poblacionOrigen='$poblacionOrigen', 
direccionOrigen='$direccionOrigen', telefonoOrigen='$telefonoOrigen', horaMinima='$horaMinima', horaMaxima='$horaMaxima', horaMinima2='$horaMinima2', horaMaxima2='$horaMaxima2', 
observacionesRecogida='$observacionesRecogida', destinatario='$destinatario', codigoPostalDestino='$cpDestino', poblacionDestino='$poblacionDestino', direccionDestino='$direccionDestino', telefonoDestino='$telefonoDestino', 
movilDestino='$movilDestino', observacionesEnvio='$observacionesEnvio', aOrigen='$aOrigen', aDestino='$aDestino', kmOrigen='$kmsOrigen', kmDestino='$kmsDestino', vehiculo='$vehiculo', servicio='$servicio', peso='$peso', bultos='$bultos', 
rembolso='$reembolso', portes='$portes', retorno='$retorno', sabado='$sabado', albaranCliente='$albaran_cliente', emailOrigen='$emailOrigen', emailDestino='$emailDestino', avisoSMS='$aviso_sms', avisoEmailDestino='$email_destino', 
avisoEmailOrigen='$email_origen', personaContacto='$personaContacto', ruta = '$idruta' WHERE idRecogida='$idRecogida'";
$result = mysqli_query($link, $consulta);
?>