<?php
error_reporting(0);
include('connect.php');
require('mailing/MailinV3.php');

if ($_SESSION["idUsuario"] == false) {
    header("Location: index.php");
}
$URL = "https://wsclientes.asmred.com/integra.asmx?wsdl";
//Cogemos los valores pasador por post
$descEnvio = $_POST["descEnvio"];
$idCliente = $_SESSION["idCliente"];
$idEmpresa = $_SESSION["idEmpresa"];
$nombreUsuario = $_SESSION["nombreUsuario"];
$nombreUsuario = $_SESSION["nombreUsuario"] . " " . $_SESSION["apellidos"];
$idUsuario = $_SESSION["idUsuario"];
$remitente = $_POST["remitente"];
$cpOrigen = $_POST["cpOrigen"];
$poblacionOrigen = $_POST["poblacionOrigen"];
$direccionOrigen = $_POST["direccionOrigen"];
$telefonoOrigen = $_POST["telefonoOrigen"];
$emailOrigen = $_POST["emailOrigen"];
$destinatario = $_POST["destinatario"];
$cpDestino = $_POST["cpDestino"];
$poblacionDestino = $_POST["poblacionDestino"];
$direccionDestino = $_POST["direccionDestino"];
$telefonoDestino = $_POST["telefonoDestino"];
$movilDestino = $_POST["movilDestino"];
$emailDestino = $_POST["emailDestino"];
$observaciones = $_POST["observaciones"];
$servicio = $_POST["servicio"];
$fecha = $_POST["fecha"];
$departamento = $_POST["departamento"];
$referencia = $_POST["referencia"];
$reembolso = $_POST["reembolso"];
$anticipo = $_POST["anticipo"];
$valor = $_POST["valor"];
$retorno = $_POST["retorno"];
$sabado = $_POST["sabado"];
$portesDebidos = $_POST["portesDebidos"];
$avisoSms = $_POST["avisoSms"];
$avisoEmailOrigen = $_POST["avisoEmailOrigen"];
$avisoEmailDestino = $_POST["avisoEmailDestino"];
$albaranCliente = $_POST["albaranCliente"];
$gestionOrigen = $_POST["gestionOrigen"];
$gestionDestino = $_POST["gestionDestino"];
$idRuta = $_POST["idRuta"];
$idProvincia = $_POST["idProvincia"];
$idAgencia = $_POST["idAgencia"];
$idZona = $_POST["idZona"];
$kms = $_POST["kms"];
$bultos = $_POST["bultos"];
$peso = $_POST["peso"];
//$VAT = 0;
//if (isset($_POST["VAT"])) {
//    $VAT = $_POST["VAT"];
//}
//$precio_factura = 0;
//if (isset($_POST["precio_factura"])) {
//    $precio_factura = $_POST["precio_factura"];
//}

if ($peso == "0" || $peso == 0 || $peso == "") {
    $peso = 1;
}
$idTrafico = $_POST["idTrafico"];
$pais_destino = $_POST["pais"];
$tipo_seguro = $_POST["tipoSeguro"];
$transmitido = "N";
$albaran = "";
$subAlbaran = "";
$etiquetas = [];
$etiquetas = json_decode(filter_input(INPUT_POST, "etiquetas"), true);
//= $_POST["centroDeCoste"];
//Quitamos caracteres raros o nocivos. (URL)
$remitente = str_replace("&", "-", $remitente);
$direccionOrigen = str_replace("&", "-", $direccionOrigen);
$destinatario = str_replace("&", "-", $destinatario);
$poblacionDestino = str_replace("&", "-", $poblacionDestino);
$direccionDestino = str_replace("&", "-", $direccionDestino);
$observaciones = str_replace("&", "-", $observaciones);
$referencia = str_replace("&", "-", $referencia);

//Reemplazamos el caracter ; para que cuando venga informado de GLS no rompa el fichero.
$remitente = str_replace(";", "-", $remitente);
$direccionOrigen = str_replace(";", "-", $direccionOrigen);
$destinatario = str_replace(";", "-", $destinatario);
$direccionDestino = str_replace(";", "-", $direccionDestino);
$observaciones = str_replace(";", "-", $observaciones);
$referencia = str_replace(";", "-", $referencia);
$emailDestino = str_replace(";", "-", $emailDestino);

$albaran = "";
$subAlbaran = "";

if ($idCliente == "70034") {
    $observaciones .= "horario comercial: de 10h a 13h y de 17:30h a 20h";
}

//HC 50200, ticket #10088
if ($idCliente == "50200") {
    $observaciones .= " NOMBRE, DNI y SELLO DE DESTINO OBLIGATORIO";
}

if (isset($_POST["centroCoste"])) {
    $centroCoste = $_POST["centroCoste"];
}

//Asignamos valores validos para la BBDD
if (empty($reembolso)) {
    $reembolso = 0;
}


if (empty($anticipo)) {
    $anticipo = 0;
}


if (empty($valor)) {
    $valor = 0;
}


if ($portesDebidos == "true") {
    $portesDebidos = "D";
} else {
    $portesDebidos = "P";
}


if ($retorno == "true") {
    $retorno = "S";
} else {
    $retorno = "N";
}


if ($sabado == "true") {
    $sabado = "S";
} else {
    $sabado = "N";
}


if ($albaranCliente == "true") {
    $albaranCliente = "S";
} else {
    $albaranCliente = "N";
}


if ($avisoSms == "true") {
    $avisoSms = "S";
} else {
    $avisoSms = "N";
}


if ($avisoEmailDestino == "true") {
    $avisoEmailDestino = "S";
} else {
    $avisoEmailDestino = "N";
}


if ($avisoEmailOrigen == "true") {
    $avisoEmailOrigen = "S";
} else {
    $avisoEmailOrigen = "N";
}


if ($gestionOrigen == "true") {
    $gestionOrigen = "1";
} else {
    $gestionOrigen = "0";
}


if ($gestionDestino == "true") {
    $gestionDestino = "1";
} else {
    $gestionDestino = "0";
}

//Desmenuzamos la fecha
$dia = substr($fecha, 0, 2);
$mes = substr($fecha, 3, 2);
$ano = substr($fecha, 6, 4);



//COGEMOS FECHA DE LA BASE DE DATOS, PARA COMPROBAR ERRORES DE SESION!
$consulta = "SELECT date_format(now(), '%Y-%m-%d')";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $fechaBD = $pos[0];
}

//CREAMOS OBJETOS FECHA, PARA COMPARLOS ENTRE ELLOS
$dateORIGINAL = new DateTime($ano . "-" . $mes . "-" . $dia);
$dateBD = new DateTime($fechaBD);

if ($dateORIGINAL < $dateBD) {
    $fecha = $fechaBD;

    $ano = substr($fecha, 0, 4);
    $mes = substr($fecha, 5, 2);
    $dia = substr($fecha, 8, 2);
}

$fechaESP = $dia . "/" . $mes . "/" . $ano;

//Asignamos valores por defecto a pais, por si viniera en blanco.
if ($pais_destino == "" || empty($pais_destino)) {
    $pais_destino = "ESPAÑA";
}

//INICIO HARDCODES*********************************************************************************************
//INICIO HARDCODES*********************************************************************************************
//INICIO HARDCODES*********************************************************************************************
//0 P.O. Cliente 15/06/17
if (($idCliente == "4505" || $idCliente == "08033" || $idCliente == "22290" || $idCliente == "60101" || $idCliente == "06422") && ($idZona == "BAL" || $idZona == "BAF" || $idZona == "BAM")) {
    $servicio = "48C";
}

//1
if (($idCliente == "1524") && ($servicio == "019" || $servicio == "014") && ($idZona == "BAL" || $idZona == "BAF" || $idZona == "BAM")) {
    $servicio = "19M";
}

//2
if ($idCliente == "08007" && ($idZona == "BAL" || $idZona == "BAF" || $idZona == "BAM")) {
    $observaciones = "MATERIAL QUIRURGICO " . $observaciones;
}

//3
if ($idCliente == "06417" && ($idZona == "BAL" || $idZona == "BAF" || $idZona == "BAM")) {
    $observaciones = "PRODUCTO DENTAL " . $observaciones;
}

//4
//SUSANA 20/06/17
if ($idCliente == "4606" || $idCliente == "4139" || $idCliente == "1950") {
    $observaciones = "ENTREGA 10-13/17-20 " . $observaciones;
}

//5
//CAROL 20/06/17
if ($idCliente == "06427" && ($idZona == "CAN" || $idZona == "CAM")) {
    $observaciones = "DUA A CARGO DE ORIGEN " . $observaciones;
}

//6
//SUSANA 20/06/17
if ($idCliente == "4612") {
    $observaciones = "FIRMA LEGIBLE Y DNI " . $observaciones;
}

//7
//CAROL 04/01/17
if ($idCliente == "4487") {
    $observaciones = "IMPORTANTE! FIRMA LEGIBLE Y DNI " . $observaciones;
}

//8
//RAQUEL | 01/06/2017 | TODOS LOS ENVIOS A PTI DEBEN SER 019
// if ($idZona == "PTI") {
//     $servicio = "019";
// }

//9
//CAROL 19/07/17
if ($idCliente == "4139" || $idCliente == "1950") {
    $destinatario = "Tienda " . $destinatario;
}

//10
//30/06/2021 ticket #6522
if (strtoupper($poblacionDestino) == "VALDEMORO" && (strrpos(strtoupper($destinatario), "CORTE INGLES") !== false || strrpos(strtoupper($destinatario), "ECI") !== false) && $idRuta == '6') {
    $cpDestino = "28343";
}

//11
//SUSANA 4/12/17 
if ($idCliente == "60091") {
    $observaciones = "IMPORTANTE ENTREGAR EN LUGAR INDICADO " . $observaciones;
}

//12
//SUSANA 26/09/17  AMAZON SANT FERNANDO CAMBIAR AGENCIA DESTINO
if ($poblacionDestino == "SAN FERNANDO DE HENARES" && strrpos(strtoupper($destinatario), "AMAZON") !== false && $idRuta == '1') {
    $idAgencia = "008280";
    $cpDestino = "28008";
}

//13
//ALICIA 30/11/2018 ticket #2306
if ($idCliente == "17167") {
    $destinatario .= " ATENCION OBSERV.";
}

//14
//Claudia 10/09/2024 Ticket #10558
if ($idCliente == "1929") {
    $observaciones .= " IMPRESCINDIBLE SELLO / SELLO OBLIGATORIO";
}


//FIN HARDCODES*********************************************************************************************
//FIN HARDCODES*********************************************************************************************
//FIN HARDCODES*********************************************************************************************
//Por defecto el envio se considerara internacional
$internacional = true;

//Comprobamos si realmente es internacional o no.
//Si el pais es España, Portugal o Andorra (Sin tener encuenta la ruta) se considera nacional.
if (mb_strtolower($pais_destino, 'UTF-8') == "españa" || mb_strtolower($pais_destino, 'UTF-8') == "españa" || mb_strtolower($pais_destino, 'UTF-8') == "portugal" || mb_strtolower($pais_destino, 'UTF-8') == "andorra") {
    //Nacional
    $internacional = false;
} else {
    //Si el pais es diferente de España, Portugal o Andorra (Sin tener encuenta la ruta) se considera internacional.
    //Calculamos la ruta segun el servicio pasado.
    $consulta = "SELECT idruta FROM serviciosinternacional WHERE idServicio='$servicio'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $idRuta = $pos['idruta'];
    }
    //El envio es internacional.
    $internacional = true;
}

//Definimos por defecto portugal a FALSE
$portugal = false;

//Formato fecha americano
$fecha = $ano . "/" . $mes . "/" . $dia;

//Formato para el WS de tourline
$fechaPortugal = $ano . "-" . $mes . "-" . $dia;

//Verificamos nuevamente la ruta (si se trata de internacional), mediante el servicio seleccionado en el formulario.
if ($internacional) {
    $consulta = "select idruta from `serviciosinternacional` s where s.`idServicio` = '$servicio'";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $idRuta = $pos[0];
    }
}


//Indica si hemos forzado el enrutamiento. Si lo estuviera (true) no hacemos los enrutamientos.
$enrutamientoForzado = false;
//comprobamos si el servicio es un servicio de paleteria, si lo fuera forzamos la ruta.
$consulta = "select tipo from `servicios` s where s.`idServicio` = '$servicio'";
$result = mysqli_query($link, $consulta);
if ($pos = mysqli_fetch_array($result)) {
    $tipoServicio = $pos[0];
}

if (mb_strtoupper($tipoServicio, 'UTF-8') == 'PALETERIA') {
    $idRuta = "4";

    //esta variable esta declarada, pero no se usa, en el futuro se puede reenrutar en el php. de momento no.
    $enrutamientoForzado = true;
}


//Encaminamos el envio, la ruta ya la tengo (paso anterior.)
//Si el envios es internacional y la ruta es la 6 = GLS
if ($internacional && $idRuta == '6') {


    //Mapeamos el servicio para GLS internacional
    $consulta = "select mapeo,
    horario
    from `rutasserviciosinternacional`
    where idruta = 6 and
    idservicio = '$servicio'";

    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $ser = $pos['mapeo'];
        $hor = $pos['horario'];
    }

    if (!isset($ser)) {
        $t = ["error" => "Envio NO grabado.\nDebe indicar un pais correctamente."];
        echo json_encode($t);
        exit();
    }

    //Mapeamos el pais para informalo a GLS
    $consulta = "select gls
    from `paises`
    where nombre = '$pais_destino'";

    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $ccc = $pos['gls'];
    }



    $tipocliente = '';
    $uuiidd = '';


    //Cogemos el UID del cliente
    $consulta = "select c.`uidasmgls`, c.`526uidasmgsl`, c.`multiBultoInt`, c.tipocliente
    from `clientes` c
    where c.`idcliente` = '$idCliente'";


    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {

        $tipocliente = $pos[3];
        $persmisoMultiBulto = $pos['multiBultoInt'];

        if ($idEmpresa == "SAB" || $idEmpresa == "MAYRIT") {
            $uuiidd = $pos['526uidasmgsl'];
            $cuenta = "5111002C-0317-401B-9C99-B7BA11ACD276";
            $usuario = "Test_526";
            $password = "r2KFjyty";
            $plaza = "526";
        } else {
            $uuiidd = $pos['uidasmgls'];
            $cuenta = "B10D22C0-5EFA-4799-B59F-027F462ACDC1";
            $usuario = "Test_739";
            $password = "test739-x";
            $plaza = "739";
        }
    }

    if ($valor > 1) {
        $tipoSeguro = 1;
    }
    $maxId = 0;
    $selectMaxIdGrupo = "select max(idgrupo) from `albaranes_agrupacion_internacional`";
    $result = mysqli_query($link, $selectMaxIdGrupo);
    while ($pos = mysqli_fetch_array($result)) {
        $maxId = $pos[0] + 1;
    }
    if ($persmisoMultiBulto == 1 || $persmisoMultiBulto == "1") {
        $veces = $bultos;
    } else {
        $veces = 1;
    }
    $peso = $peso / $veces;
    $peso = round($peso, 2);
    for ($i = 0; $i < $veces; $i++) {


        //primero buscamos el albaran que nos toca.
        nuevoNumeroAlbaran();
        $XML = "";
        $XML = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:asm="http://www.asmred.com/">
        <soapenv:Header/> 
        <soapenv:Body>
        <asm:GrabaServicios>
        <asm:docIn>';



        if ($tipocliente == 'Cliente común') {
            $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

            $XML .= '<Servicios uidcliente="' . $uuiidd . '">
            <Envio>';
        } else {
            $XML .= '<Servicios cuenta="' . $cuenta . '" usuario="' . $usuario . '" password="' . $password . '">
            <Envio>
            <Cliente> 
            <Plaza>' . $plaza . '</Plaza>
            <Codigo>' . $idCliente . '</Codigo>
            </Cliente>';
        }


        $XML .= '<Portes>P</Portes>
        <Fecha>' . $fechaESP . '</Fecha>
        <Servicio>' . $ser . '</Servicio>
        <Horario>' . $hor . '</Horario>
        <Bultos>1</Bultos>
        <Peso>1</Peso>
        <Importes>
        <Debidos></Debidos>
        <Reembolso></Reembolso>
        </Importes>';


        if ($ccc == "47" || $ccc == "396" || $ccc == "90" || $ccc == "391" || $ccc == "387" || $ccc == "354" || $ccc == "411" || $ccc == "44" || $ccc == "18179" || $ccc == "18093" || $ccc == "354" || $ccc == "383" || $ccc == "18160" || $ccc == "389" || $ccc == "423" || $ccc == "381") {
            $XML .= '<Aduanas><Incoterm>20</Incoterm></Aduanas>';
        }



        $XML .= '<Remite>';

        if ($tipocliente != 'Cliente común') {
            $XML .= '<Plaza>' . $plaza . '</Plaza>';
        }


        $XML .= '<Nombre>' . $remitente . '</Nombre>
        <Direccion>' . $direccionOrigen . '</Direccion>
        <Poblacion>' . $poblacionOrigen . '</Poblacion>
        <Pais>34</Pais>
        <CP>' . $cpOrigen . '</CP>
        </Remite>
        <Destinatario>
        <Nombre>' . $destinatario . '</Nombre>
        <ATT>' . $destinatario . '</ATT>
        <Direccion>' . $direccionDestino . '</Direccion>
        <Poblacion>' . $poblacionDestino . '</Poblacion>
        <Pais>' . $ccc . '</Pais>
        <CP>' . $cpDestino . '</CP>
        <Telefono>' . $telefonoDestino . '</Telefono>
        <Movil>' . $movilDestino . '</Movil>
        <Email>' . $emailDestino . '</Email>
        <Observaciones>' . $observaciones . '</Observaciones>
        </Destinatario>
        <Referencias>
        <Referencia tipo="H">WEB ' . date("Y-m-d") . '</Referencia>
        <Referencia tipo="B">' . date("H:i:s") . '</Referencia>
        <Referencia tipo="0">' . $albaran . $subAlbaran . '</Referencia>
        <Referencia tipo="C">' . $referencia . '</Referencia>
        </Referencias>
        <Seguro tipo="' . $tipoSeguro . '">
        <Descripcion>' . $descEnvio . '</Descripcion>
        <Importe>' . $valor . '</Importe>
        </Seguro>
        <Retorno>0</Retorno>
        <Pod>N</Pod>
        </Envio>
        </Servicios>
        </asm:docIn>
        </asm:GrabaServicios>
        </soapenv:Body>
        </soapenv:Envelope>';
        //var_dump($XML);
        $ahora = $albaran . $subAlbaran;
        $nombre_archivo = "log/" . $ahora . ".txt";

        if (file_exists($nombre_archivo)) {
            $mensaje = "El Archivo internacional $nombre_archivo se ha modificado";
        } else {
            $mensaje = "El Archivo internacional $nombre_archivo se ha creado";
        }

        if ($archivo = fopen($nombre_archivo, "a")) {
            fwrite($archivo, date("d m Y H:i:s") . " " . $mensaje . "\n" . $XML . "\n");
            fclose($archivo);
        }

        if ($_SESSION['demo'] == "true" || $_SESSION['demo'] == true) {
            grabar(6, 'INTERNACIONAL');
        } else {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
            curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
            curl_setopt($ch, CURLOPT_URL, $URL);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));

            $postResult = curl_exec($ch);
            curl_close($ch);

            $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
            $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');

            $arr = $xml->xpath("//asm:GrabaServiciosResponse/asm:GrabaServiciosResult");
            $ret = $arr[0]->xpath("//Servicios/Envio");
            $return = $ret[0]->xpath("//Servicios/Envio/Resultado/@return");
            $resultadoPeticion = $return[0];
            $return = $ret[0]->xpath("//Servicios/Envio/Referencias/Referencia[@tipo='0']");
            $albaranPeticon = $return[0];
            $cb = $ret[0]->xpath("//Servicios/Envio/@codbarras");
            $codigoBarrasPeticion = $cb[0]["codbarras"];
            $codExp = $ret[0]->xpath("//Servicios/Envio/@codexp");
            $expedicionPeticion = $codExp[0]["codexp"];
            $uidd = $ret[0]->xpath("//Servicios/Envio/@uid");
            $uidExpedicion = $uidd[0]["uid"];

            if ($archivo = fopen($nombre_archivo, "a")) {
                fwrite($archivo, date("d m Y H:i:s") . " " . $resultadoPeticion . "||" . $uidExpedicion . "||" . $codigoBarrasPeticion . "||" . $expedicionPeticion . "\n\n");
                fclose($archivo);
            }

            $agencia_destino = 'H99';
            $respuesta = $resultadoPeticion;
            $referenciaGLS = $albaranPeticon;
            $codigo_de_barras = $codigoBarrasPeticion;
            $uid = $uidExpedicion;
            //$etiqueta = split(":", $response_troceado[6])[1];
            //Si el WS devuelve 0 es correcto
            if ($respuesta == '0') {
                grabar(6, 'INTERNACIONAL');
            } else {
                switch ($respuesta) {
                    case '-1':
                        $respuesta2 = "-No se puede interpretar la informacion\n.Es posible que el CP no corresponda con la poblacion.\nConsulte con su gestor.";
                        break;
                    case '-3':
                        //$respuesta2 = ";Codigo de barras ya existe";
                        $respuesta2 = "-Error interno I-1000\nConsulte con su gestor.";
                        break;
                    case '-33':
                        //$respuesta2 = ";Varias razones: 1)CP destino error 2)Reembolso = 0 3)Formato codigo barras no correcto 4)Revise la fecha 5)Bultos = 0 6)No autorizado 7)Sin tienda y/o horario (PS)";
                        $respuesta2 = "-Error interno I-1100\nConsulte con su gestor.";
                        break;
                    case '-48':
                        //$respuesta2 = ";EuroEstandar/EBP bultos siempre 1";
                        $respuesta2 = "-Minimo 1 bulto en la expedicion\nConsulte con su gestor.";
                        break;
                    case '-49':
                        //$respuesta2 = ";EuroEstandar/EBP peso debe ser inferior a 50kg";
                        $respuesta2 = "-El peso indicado excede al permitido.\nConsulte con su gestor.";
                        break;
                    case '-50':
                        //$respuesta2 = ";EuroEstandar/EBP no puede usar RCS (POD)";
                        $respuesta2 = "-Envios internacionales no puede solicitar POD.\nConsulte con su gestor.";
                        break;
                    case '-51':
                        //$respuesta2 = ";EuroEstandar/EBP no puede usar RETORNO";
                        $respuesta2 = "-Envios internacionales no puede solicitar RETORNO.\nConsulte con su gestor.";
                        break;
                    case '-52':
                        //$respuesta2 = ";EuroEstandar/EBP el pais destino no existe";
                        $respuesta2 = "-Error interno I-1600\nConsulte con su gestor.";
                        break;
                    case '-53':
                        //$respuesta2 = ";EuroEstandar/EBP agencia no autorizada a dar este servicio, CODIGO obligatorio en PS";
                        $respuesta2 = "-Error interno I-1700\nConsulte con su gestor.";
                        break;
                    case '-54':
                        //$respuesta2 = ";EuroEstandar/EBP email destinatario obligatorio.";
                        $respuesta2 = "-Campo email debe informarse obligatoriamente.";
                        break;
                    case '-55':
                        //$respuesta2 = ";EuroEstandar/EBP telefono movil obligatorio";
                        $respuesta2 = "-Campo Telefono/movil debe informarse obligatoriamente.";
                        break;
                    case '-69':
                        //$respuesta2 = ";Imposible canalizar CP erroneo";
                        $respuesta2 = "-No es posible canalizar el envio internacional.\nConsulte con su gestor.";
                        break;
                    case '-70':
                        //$respuesta2 = ";Referencia ya existe (ref. tipo 0)";
                        $respuesta2 = "-Error interno I-2100\nConsulte con su gestor.";
                        break;
                    case '38':
                        //$respuesta2 = ";numero de telefono invalido para el pais.";
                        $respuesta2 = "-Debe informar de un telefono correcto. (Prefijo correcto)";
                        break;
                    case '-97':
                        //$respuesta2 = ";EuroEstandar/EBP portes no puede ser 'D' y/o reembolso no puede ser mayor que 0.";
                        $respuesta2 = "-Error interno I-2300\nConsulte con su gestor.";
                        break;
                    case '-103':
                        //$respuesta2 = ";plaza solicita es NULL";
                        $respuesta2 = "-Error interno I-2400\nConsulte con su gestor.";
                        break;
                    case '-104':
                        //$respuesta2 = ";plaza origen es NULL";
                        $respuesta2 = "-Error interno I-2500\nConsulte con su gestor.";
                        break;
                    case '-106':
                        //$respuesta2 = ";codcli es null";
                        $respuesta2 = "-Error interno I-2600\nConsulte con su gestor.";
                        break;
                    case '-107':
                        //$respuesta2 = ";codclired es null";
                        $respuesta2 = "-Error interno I-2700\nConsulte con su gestor.";
                        break;
                    case '-108':
                        //$respuesta2 = ";rem debe tener al menos 3 caracteres";
                        $respuesta2 = "-El remitente debe tener al menos 3 caracteres.";
                        break;
                    case '-109':
                        //$respuesta2 = ";direccion rem debe tener al menos 3 caracteres";
                        $respuesta2 = "-La direccion de remitente debe tener al menos 3 caracteres.";
                        break;
                    case '-110':
                        //$respuesta2 = "poblacion rem debe tener al menos 3 caracteres";
                        $respuesta2 = "-La poblacion de remitente debe tener al menos 3 caracteres.";
                        break;
                    case '-111':
                        //$respuesta2 = "CP rem debe tener al menos 4 caracteres";
                        $respuesta2 = "-El codigo postal de destino debe tener al menos 4 caracteres.";
                        break;
                    case '-117':
                        //$respuesta2 = "los locales solo en la plaza de origen para la web.";
                        $respuesta2 = "-Error interno I-3200\nConsulte con su gestor.";
                        break;
                    case '-118':
                        //$respuesta2 = "customer reference is duplicated";
                        $respuesta2 = "-Error interno I-3300\nConsulte con su gestor.";
                        break;
                    case '-119':
                        //$respuesta2 = "exception, uncontrolled error";
                        $respuesta2 = "-Error interno I-3400\nConsulte con su gestor.";
                        break;
                    case '-128':
                        //$respuesta2 = ";dest debe tener al menos 3 caracteres";
                        $respuesta2 = "-El destinatario debe tener al menos 3 caracteres.";
                        break;
                    case '-129':
                        //$respuesta2 = ";direccion dest debe tener al menos 3 caracteres";
                        $respuesta2 = "-La direccion de destino debe tener al menos 3 caracteres.";
                        break;
                    case '-130':
                        //$respuesta2 = ";poblacion dest debe tener al menos 3 caracteres";
                        $respuesta2 = "-La poblacion de destino debe tener al menos 3 caracteres.";
                        break;
                    case '-131':
                        //$respuesta2 = ";CP dest debe tener al menos 3 caracteres";
                        $respuesta2 = "-El CP de destino debe tener al menos 3 caracteres.";
                        break;
                    case '36':
                        //$respuesta2 = "CP dest formato incorrecto.";
                        $respuesta2 = "-El CP de destino no tiene el formato esperado.";
                        break;
                    case '-80':
                        //$respuesta2 = "combinacion CP / destino incompatible.";
                        $respuesta2 = "-combinacion CP / destino incompatible\nConsulte con su gestor.";
                        break;
                    case '-88':
                        $respuesta2 = "Revise el código postal, el país y la población de destino.";
                        break;
                    case '-81':
                        $respuesta2 = "Revise el código postal, el país y la población de destino.";
                        break;
                }

                $temp = array(
                    "result" => false,
                    "error" => $respuesta2
                );
                echo json_encode($temp);
            }
        }
    }
    //Si el envios es internacional y la ruta es la 5 = MAILBOXES
} else if ($internacional && $idRuta == '5') {
    //Mailboxes ETC
    //De momento por la web no se graba en el mayorista, pasamos directamente a grabar en la BBDD.
    nuevoNumeroAlbaran();
    grabar(5, 'INTERNACIONAL');

    //Si el envios es internacional y la ruta es la 4 = PALETWAYS INTERNACIONAL
} else if ($internacional && $idRuta == '4') {
    //Paletways
    //De momento por la web no se graba en el mayorista, pasamos directamente a grabar en la BBDD.
    nuevoNumeroAlbaran();
    grabar(4, 'INTERNACIONAL');

    //No se trata de ningun internacional. Es decir hablamos de pais = España, Andorra o Portugal.
} else if (!$internacional) {
    //Tenemos que averiguar la ruta definitiva, de momento solo 1(tour) , 6(GLS) y 4(PW). (22/11/2018)
    //Hay clientes que graban PORTUGAL con el pais ESPAÑA
    //Si el codigo postal mide 4 estamos hablando de un PORTUGAL.
    if (strlen($cpDestino) == 4) {
        //Cambiamos el pais por si acaso.
        $pais_destino = "PORTUGAL";
        $portugal = true;
    }

    if (substr($cpDestino, 0, 2) == "AD" && strlen($cpDestino) == 5) {
        //Cambiamos el pais por ANDORRA.
        $pais_destino = "ANDORRA";
    }

    //Empezamos:
    //Ruta 1 Nacional
    if ($idRuta == '1') {
        //Ruta 1, pero destino a PORTUGAL.
        if ($portugal) {
            //Comprobamos el mapeo
            $consulta = "SELECT mapeo FROM rutasservicios WHERE idServicio='$servicio' AND idRuta='$idRuta'";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $servicioPT = $pos['mapeo'];
            }

            //Se vuelven a poner los valor especificamente para tourline portugal.
            if ($retorno == "S") {
                $retornoPT = true;
            } else {
                $retornoPT = false;
            }


            if ($sabado == "S") {
                $sabadoPT = true;
            } else {
                $sabadoPT = false;
            }


            if ($albaranCliente == "S") {
                $albaranClientePT = true;
            } else {
                $albaranClientePT = false;
            }


            if ($avisoSms == "S") {
                $avisoSmsDestinoPT = true;
            } else {
                $avisoSmsDestinoPT = false;
            }


            if ($avisoEmailDestino == "S") {
                $avisoEmailDestinoPT = true;
            } else {
                $avisoEmailDestinoPT = false;
            }


            if ($avisoEmailOrigen == "S") {
                $avisoEmailOrigenPT = true;
            } else {
                $avisoEmailOrigenPT = false;
            }

            //URL para grabar un Portugal a TOURLINE
            //91.126.38.178
            $url = "http://" . $ip . "/portugalFuera/nuevoEnvioPortugal.php?cliente=" . urlencode($idCliente) . "&emailOrigen=" . urlencode($emailOrigen) . "&departamento=" . urlencode($departamento) . "&referencia=" . urlencode($referencia) . "&bultos=" . $bultos . "&albaranCliente=" . $albaranClientePT . "&direccionDestino=" . urlencode($direccionDestino) . "&emailDestino=" . urlencode($emailDestino) . "&avisoEmailDestino=" . $avisoEmailDestinoPT . "&movilDestino=" . urlencode($movilDestino) . "&destinatario=" . urlencode($destinatario) . "&telefonoDestino=" . urlencode($telefonoDestino) . "&codigoPostalDestino=" . $cpDestino . "&avisoSms=" . $avisoSmsDestinoPT . "&poblacionDestino=" . urlencode($poblacionDestino) . "&reembolso=" . $reembolso . "&retorno=" . $retornoPT . "&sabado=" . $sabadoPT . "&direccionOrigen=" . urlencode($direccionOrigen) . "&avisoEmailOrigen=" . $avisoEmailOrigenPT . "&remitente=" . urlencode($remitente) . "&telefonoOrigen=" . urlencode($telefonoOrigen) . "&codigoPostalOrigen=" . $cpOrigen . "&poblacionOrigen=" . urlencode($poblacionOrigen) . "&observaciones=" . urlencode($observaciones) . "&fecha=" . $fechaPortugal . "&servicio=" . $servicioPT . "&peso=" . $peso . "&empresa=" . $idEmpresa . "&gestionOrigen=" . $gestionOrigen . "&gestionDestino=" . $gestionDestino . "&valor=" . $valor . "&anticipo=" . $anticipo;

            //Recogemos el resultado
            $envioPortugal = file_get_contents($url);
            $envioPortugal = nl2br($envioPortugal);

            //Separamos las lineas del fichero
            $respuesta = split('<br />', $envioPortugal);

            //Si me devuelve 'OK' es grabado con exito.
            if (trim($respuesta[4]) == "OK") {
                $albaran = substr(trim($respuesta[5]), 12, 7);
                $subAlbaran = substr(trim($respuesta[5]), 19, 3);
                $albaranPortugal = trim($respuesta[6]);
                grabar(1, 'PORTUGAL');
            }

            //NO es Protugal (ruta 1)
        } else {
            //No es necesario comunicar nada al mayorista.
            grabar(1, 'NACIONAL');
        }
        //ruta = 6 GLS NACIONAL
    } else if ($idRuta == '6') {
        //Ruta 6, pero destino a PORTUGAL.
        if ($portugal) {
            //primero buscamos el albaran que nos toca.
            nuevoNumeroAlbaran();

            //Mapeamos el servicio para GLS (WS)
            $consulta = "select mapeo,
            horario
            from `rutasservicios`
            where idruta = 6 and
            idservicio = '$servicio'";
            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {
                $ser = $pos['mapeo'];
                $hor = $pos['horario'];
            }

            //Capturamos el UID del cliente
            $consulta = "select c.`uidasmgls`, c.`526uidasmgsl`, c.tipocliente
            from `clientes` c
            where c.`idcliente` = '$idCliente'";


            $tipocliente = '';
            $uuiidd = '';

            $result = mysqli_query($link, $consulta);
            if ($pos = mysqli_fetch_array($result)) {


                $tipocliente = $pos[2];

                if ($idEmpresa == "SAB" || $idEmpresa == "MAYRIT") {
                    $uuiidd = $pos['526uidasmgsl'];
                    $cuenta = "5111002C-0317-401B-9C99-B7BA11ACD276";
                    $usuario = "Test_526";
                    $password = "r2KFjyty";
                    $plaza = "526";
                } else {
                    $uuiidd = $pos['uidasmgls'];
                    $cuenta = "B10D22C0-5EFA-4799-B59F-027F462ACDC1";
                    $usuario = "Test_739";
                    $password = "test739-x";
                    $plaza = "739";
                }



                if ($valor > 1) {
                    $tipoSeguro = 1;
                }



                $XML = "";

                $XML = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:asm="http://www.asmred.com/">
                <soapenv:Header/> 
                <soapenv:Body>
                <asm:GrabaServicios>
                <asm:docIn>';


                if ($tipocliente == 'Cliente común') {
                    $URL = "https://wsclientes.asmred.com/b2b.asmx?wsdl";

                    $XML .= '<Servicios uidcliente="' . $uuiidd . '">
                    <Envio>';
                } else {
                    $XML .= '<Servicios cuenta="' . $cuenta . '" usuario="' . $usuario . '" password="' . $password . '">
                    <Envio>
                    <Cliente> 
                    <Plaza>' . $plaza . '</Plaza>
                    <Codigo>' . $idCliente . '</Codigo>
                    </Cliente>';
                }


                $ppeessoo = number_format(floatval($peso / $bultos), 2);
                if ($ppeessoo < 1) {
                    $ppeessoo = 1;
                }

                $XML .= '<Portes>P</Portes>
                <Fecha>' . $fechaESP . '</Fecha>
                <Servicio>' . $ser . '</Servicio>
                <Horario>' . $hor . '</Horario>
                <Bultos>' . $bultos . '</Bultos>
                <Peso>' . $ppeessoo . '</Peso>
                <Importes>
                <Debidos></Debidos>
                <Reembolso>' . $reembolso . '</Reembolso>
                </Importes>
                <Remite>';

                if ($tipocliente != 'Cliente común') {
                    $XML .= '<Plaza>' . $plaza . '</Plaza>';
                }

                $XML .= '<Nombre>' . $remitente . '</Nombre>
                <Direccion>' . $direccionOrigen . '</Direccion>
                <Poblacion>' . $poblacionOrigen . '</Poblacion>
                <Pais>34</Pais>
                <CP>' . $cpOrigen . '</CP>
                </Remite>
                <Destinatario>
                <Nombre>' . $destinatario . '</Nombre>
                <ATT>' . $destinatario . '</ATT>
                <Direccion>' . $direccionDestino . '</Direccion>
                <Poblacion>' . $poblacionDestino . '</Poblacion>
                <Pais>351</Pais>
                <CP>' . $cpDestino . '</CP>
                <Telefono>' . $telefonoDestino . '</Telefono>
                <Movil>' . $movilDestino . '</Movil>
                <Email>' . $emailDestino . '</Email>
                <Observaciones>' . $observaciones . '</Observaciones>
                </Destinatario>
                <Referencias>
                <Referencia tipo="H">WEB ' . date("Y-m-d") . '</Referencia>
                <Referencia tipo="B">' . date("H:i:s") . '</Referencia>
                <Referencia tipo="0">' . $albaran . $subAlbaran . '</Referencia>
                <Referencia tipo="C">' . $referencia . '</Referencia>
                </Referencias>
                <Seguro tipo="' . $tipoSeguro . '">
                <Descripcion>' . $descEnvio . '</Descripcion>
                <Importe>' . $valor . '</Importe>
                </Seguro>
                <Retorno>' . $retorno . '</Retorno>
                <Pod>' . $albaranCliente . '</Pod>
                </Envio>
                </Servicios>
                </asm:docIn>
                </asm:GrabaServicios>
                </soapenv:Body>
                </soapenv:Envelope>';


                $ahora = $albaran . $subAlbaran;
                $nombre_archivo = "log/" . $ahora . ".txt";

                if (file_exists($nombre_archivo)) {
                    $mensaje = "El Archivo nacional/portugal $nombre_archivo se ha modificado";
                } else {
                    $mensaje = "El Archivo nacional/portugal $nombre_archivo se ha creado";
                }

                if ($archivo = fopen($nombre_archivo, "a")) {
                    fwrite($archivo, date("d m Y H:i:s") . " " . $mensaje . "\n" . $XML . "\n");
                    fclose($archivo);
                }

                $ch = curl_init();

                curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
                curl_setopt($ch, CURLOPT_HEADER, FALSE);
                curl_setopt($ch, CURLOPT_FORBID_REUSE, TRUE);
                curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
                curl_setopt($ch, CURLOPT_URL, $URL);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $XML);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));

                $postResult = curl_exec($ch);
                curl_close($ch);

                $xml = simplexml_load_string($postResult, NULL, NULL, "http://http://www.w3.org/2003/05/soap-envelope");
                $xml->registerXPathNamespace('asm', 'http://www.asmred.com/');


                $arr = $xml->xpath("//asm:GrabaServiciosResponse/asm:GrabaServiciosResult");


                $ret = $arr[0]->xpath("//Servicios/Envio");

                $return = $ret[0]->xpath("//Servicios/Envio/Resultado/@return");
                $resultadoPeticion = $return[0];

                $return = $ret[0]->xpath("//Servicios/Envio/Referencias/Referencia[@tipo='0']");
                $albaranPeticon = $return[0];

                $cb = $ret[0]->xpath("//Servicios/Envio/@codbarras");
                $codigoBarrasPeticion = $cb[0]["codbarras"];

                $codExp = $ret[0]->xpath("//Servicios/Envio/@codexp");
                $expedicionPeticion = $codExp[0]["codexp"];

                $uidd = $ret[0]->xpath("//Servicios/Envio/@uid");
                $uidExpedicion = $uidd[0]["uid"];

                if ($archivo = fopen($nombre_archivo, "a")) {
                    fwrite($archivo, date("d m Y H:i:s") . " " . $resultadoPeticion . "||" . $uidExpedicion . "||" . $codigoBarrasPeticion . "||" . $expedicionPeticion . "\n\n");
                    fclose($archivo);
                }


                $agencia_destino = 'H99';
                $respuesta = $resultadoPeticion;
                $referenciaGLS = $albaranPeticon;
                $codigo_de_barras = $codigoBarrasPeticion;
                $uid = $uidExpedicion;
                //$etiqueta = split(":", $response_troceado[6])[1];
                //Si el WS devuelve 0 es correcto
                if ($respuesta == '0') {
                    grabar(6, 'PORTUGAL');
                } else {
                    switch ($respuesta) {
                        case '-1':
                            $respuesta2 = "-No se puede interpretar la informacion\n.Es posible que el CP no corresponda con la poblacion.\nConsulte con su gestor.";
                            break;
                        case '-3':
                            //$respuesta2 = ";Codigo de barras ya existe";
                            $respuesta2 = "-Error interno I-1000\nConsulte con su gestor.";
                            break;
                        case '-33':
                            //$respuesta2 = ";Varias razones: 1)CP destino error 2)Reembolso = 0 3)Formato codigo barras no correcto 4)Revise la fecha 5)Bultos = 0 6)No autorizado 7)Sin tienda y/o horario (PS)";
                            $respuesta2 = "-Error interno I-1100\nConsulte con su gestor.";
                            break;
                        case '-48':
                            //$respuesta2 = ";EuroEstandar/EBP bultos siempre 1";
                            $respuesta2 = "-Minimo 1 bulto en la expedicion\nConsulte con su gestor.";
                            break;
                        case '-49':
                            //$respuesta2 = ";EuroEstandar/EBP peso debe ser inferior a 50kg";
                            $respuesta2 = "-Peso maximo de expedicion 50 kg.\nConsulte con su gestor.";
                            break;
                        case '-50':
                            //$respuesta2 = ";EuroEstandar/EBP no puede usar RCS (POD)";
                            $respuesta2 = "-Envios internacionales no puede solicitar POD.\nConsulte con su gestor.";
                            break;
                        case '-51':
                            //$respuesta2 = ";EuroEstandar/EBP no puede usar RETORNO";
                            $respuesta2 = "-Envios internacionales no puede solicitar RETORNO.\nConsulte con su gestor.";
                            break;
                        case '-52':
                            //$respuesta2 = ";EuroEstandar/EBP el pais destino no existe";
                            $respuesta2 = "-Error interno I-1600\nConsulte con su gestor.";
                            break;
                        case '-53':
                            //$respuesta2 = ";EuroEstandar/EBP agencia no autorizada a dar este servicio, CODIGO obligatorio en PS";
                            $respuesta2 = "-Error interno I-1700\nConsulte con su gestor.";
                            break;
                        case '-54':
                            //$respuesta2 = ";EuroEstandar/EBP email destinatario obligatorio.";
                            $respuesta2 = "-Campo email debe informarse obligatoriamente.";
                            break;
                        case '-55':
                            //$respuesta2 = ";EuroEstandar/EBP telefono movil obligatorio";
                            $respuesta2 = "-Campo Telefono/movil debe informarse obligatoriamente.";
                            break;
                        case '-69':
                            //$respuesta2 = ";Imposible canalizar CP erroneo";
                            $respuesta2 = "-No es posible canalizar el envio internacional.\nConsulte con su gestor.";
                            break;
                        case '-70':
                            //$respuesta2 = ";Referencia ya existe (ref. tipo 0)";
                            $respuesta2 = "-Error interno I-2100\nConsulte con su gestor.";
                            break;
                        case '38':
                            //$respuesta2 = ";numero de telefono invalido para el pais.";
                            $respuesta2 = "-Debe informar de un telefono correcto. (Prefijo correcto)";
                            break;
                        case '-97':
                            //$respuesta2 = ";EuroEstandar/EBP portes no puede ser 'D' y/o reembolso no puede ser mayor que 0.";
                            $respuesta2 = "-Error interno I-2300\nConsulte con su gestor.";
                            break;
                        case '-103':
                            //$respuesta2 = ";plaza solicita es NULL";
                            $respuesta2 = "-Error interno I-2400\nConsulte con su gestor.";
                            break;
                        case '-104':
                            //$respuesta2 = ";plaza origen es NULL";
                            $respuesta2 = "-Error interno I-2500\nConsulte con su gestor.";
                            break;
                        case '-106':
                            //$respuesta2 = ";codcli es null";
                            $respuesta2 = "-Error interno I-2600\nConsulte con su gestor.";
                            break;
                        case '-107':
                            //$respuesta2 = ";codclired es null";
                            $respuesta2 = "-Error interno I-2700\nConsulte con su gestor.";
                            break;
                        case '-108':
                            //$respuesta2 = ";rem debe tener al menos 3 caracteres";
                            $respuesta2 = "-El remitente debe tener al menos 3 caracteres.";
                            break;
                        case '-109':
                            //$respuesta2 = ";direccion rem debe tener al menos 3 caracteres";
                            $respuesta2 = "-La direccion de remitente debe tener al menos 3 caracteres.";
                            break;
                        case '-110':
                            //$respuesta2 = "poblacion rem debe tener al menos 3 caracteres";
                            $respuesta2 = "-La poblacion de remitente debe tener al menos 3 caracteres.";
                            break;
                        case '-111':
                            //$respuesta2 = "CP rem debe tener al menos 4 caracteres";
                            $respuesta2 = "-El codigo postal de destino debe tener al menos 4 caracteres.";
                            break;
                        case '-117':
                            //$respuesta2 = "los locales solo en la plaza de origen para la web.";
                            $respuesta2 = "-Error interno I-3200\nConsulte con su gestor.";
                            break;
                        case '-118':
                            //$respuesta2 = "customer reference is duplicated";
                            $respuesta2 = "-Error interno I-3300\nConsulte con su gestor.";
                            break;
                        case '-119':
                            //$respuesta2 = "exception, uncontrolled error";
                            $respuesta2 = "-Error interno I-3400\nConsulte con su gestor.";
                            break;
                        case '-128':
                            //$respuesta2 = ";dest debe tener al menos 3 caracteres";
                            $respuesta2 = "-El destinatario debe tener al menos 3 caracteres.";
                            break;
                        case '-129':
                            //$respuesta2 = ";direccion dest debe tener al menos 3 caracteres";
                            $respuesta2 = "-La direccion de destino debe tener al menos 3 caracteres.";
                            break;
                        case '-130':
                            //$respuesta2 = ";poblacion dest debe tener al menos 3 caracteres";
                            $respuesta2 = "-La poblacion de destino debe tener al menos 3 caracteres.";
                            break;
                        case '-131':
                            //$respuesta2 = ";CP dest debe tener al menos 3 caracteres";
                            $respuesta2 = "-El CP de destino debe tener al menos 3 caracteres.";
                            break;
                        case '36':
                            //$respuesta2 = "CP dest formato incorrecto.";
                            $respuesta2 = "-El CP de destino no tiene el formato esperado.";
                            break;
                        case '-80':
                            //$respuesta2 = "combinacion CP / destino incompatible.";
                            $respuesta2 = "-Error interno I-4000\nConsulte con su gestor.";
                            break;
                    }

                    $temp = array(
                        result => false,
                        response => $respuesta2
                    );
                    echo json_encode($temp);
                }
            }



            //NO es Protugal (ruta 1)
        } else {
            //No es necesario comunicar nada al mayorista.
            grabar(6, 'NACIONAL');
        }
        //ruta = 4 PALETWAYS NACIONAL
    } else if ($idRuta == '4') {
        //integrago transmision automatica a las 15.30
        //19/02/2019 Si un palet va para Andorra, tiene que salir por la ruta 1, con 48C tipo E y no P

        grabar(4, 'NACIONAL');
    } else if ($idRuta == '7') {
        //integrago transmision automatica a las 15.30
        //19/02/2019 Si un palet va para Andorra, tiene que salir por la ruta 1, con 48C tipo E y no P

        grabar(7, 'NACIONAL');
    }
}

//funcion que grabara un envio en la BBDD
function grabar($rut, $tipoDeEnvio)
{
    //Importamos todas la variables necesarias del php.
    global $descEnvio;
    global $idCliente;
    global $idEmpresa;
    global $nombreUsuario;
    global $idUsuario;
    global $remitente;
    global $cpOrigen;
    global $poblacionOrigen;
    global $direccionOrigen;
    global $telefonoOrigen;
    global $emailOrigen;
    global $destinatario;
    global $cpDestino;
    global $poblacionDestino;
    global $direccionDestino;
    global $telefonoDestino;
    global $movilDestino;
    global $emailDestino;
    global $observaciones;
    global $servicio;
    global $fecha;
    global $departamento;
    global $referencia;
    global $reembolso;
    global $anticipo;
    global $valor;
    global $retorno;
    global $sabado;
    global $portesDebidos;
    global $avisoSms;
    global $avisoEmailOrigen;
    global $avisoEmailDestino;
    global $albaranCliente;
    global $gestionOrigen;
    global $gestionDestino;
    global $idRuta;
    global $idProvincia;
    global $idAgencia;
    global $idZona;
    global $kms;
    global $bultos;
    global $peso;
    global $idTrafico;
    global $pais_destino;
    global $tipo_seguro;
    global $transmitido;
    global $albaran;
    global $subAlbaran;
    global $albaranPortugal;
    global $idDireccionHabitual;
    global $link;
    //idagencia que viene del ws de gls
    global $agencia_destino;
    global $respuesta;
    global $referenciaGLS;
    global $codigo_de_barras;
    global $uid;
    global $etiqueta;
    global $internacional;
    global $etiquetas; //tags
    global $centroCoste;
    global $maxId;

    //Calculo la aCargo y aOrigen
    $consulta = "SELECT idAgencia FROM empresasrutasagencias WHERE idEmpresa='$idEmpresa' AND idRuta='$idRuta'";
    $result = mysqli_query($link, $consulta);

    $existeAgencia = false;
    //arreglar esta parte de codigo, sino hay agencia no grabar el envio.
    if ($pos = mysqli_fetch_array($result)) {
        $aCargo = $pos['idAgencia'];
        $aOrigen = $pos['idAgencia'];
        $existeAgencia = true;
    }
    if (!$existeAgencia) {
        echo '<script>Swal.fire({
  text: "No se encuentra agencia de origen/cargo.\n Por favor comuníquese con su gestor Impackta."});</script>';
        exit();
    }

    //Comprobamos si el envio esta hecho con una direccion habitual.
    $poblacionDestino = str_replace("'", "''", $poblacionDestino);
    $consulta = "SELECT idDireccionHabitual FROM direccioneshabituales WHERE idCliente='$idCliente' AND destinatario='$destinatario' AND direccion='$direccionDestino' AND poblacion='$poblacionDestino' AND codigoPostal='$cpDestino' AND telefono='$telefonoDestino' AND email='$emailDestino' AND movil='$movilDestino'";
    $result = mysqli_query($link, $consulta);

    if ($pos = mysqli_fetch_array($result)) {
        $idDireccionHabitual = $pos[0];
    }

    //Cambio las comillas por otro caracter. (SQL)
    $remitente = str_replace("'", "''", $remitente);
    $poblacionOrigen = str_replace("'", "''", $poblacionOrigen);
    $direccionOrigen = str_replace("'", "''", $direccionOrigen);
    $destinatario = str_replace("'", "''", $destinatario);
    //$poblacionDestino = str_replace("'", "''", $poblacionDestino);
    $direccionDestino = str_replace("'", "''", $direccionDestino);
    $observaciones = str_replace("'", "''", $observaciones);
    $referencia = str_replace("'", "''", $referencia);
    $nombreUsuario = str_replace("'", "''", $nombreUsuario);

    //+ valores por defecto
    $tipo = 'E';
    $matchea = false;

    //Filtro de rutas y tipos
    //Aqui se cambiaran los valores que sean necesarios para poder grabarlo correctamente.
    //Tourline nacional//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    if ($rut == 1 && $tipoDeEnvio == 'NACIONAL') {
        //calculara un nuevo numero de albaran.
        nuevoNumeroAlbaran();
        $tipo = "E";
        $transmitido = "N";
        //Tourline portugal//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    } else if ($rut == 1 && $tipoDeEnvio == 'PORTUGAL') {
        $tipo = "E";
        $transmitido = "S";
        //TOURLINE palet///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    } else if ($rut == 1 && $tipoDeEnvio == 'PALET') {
        nuevoNumeroAlbaran();
        $tipo = "E";
        $transmitido = "N";
        $servicio = "48C";
        //GLS nacional///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    } else if ($rut == 6 && $tipoDeEnvio == 'NACIONAL') {
        nuevoNumeroAlbaran();
        $tipo = "E";
        $transmitido = "N";
        $matchea = true;

        if ($idEmpresa == "SAB" || $idEmpresa == "MAYRIT") {
            $aCargo = "X27";
            $aOrigen = "X27";
        } else {
            $aCargo = "N62";
        }
        //GLS portugal///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    } else if ($rut == 6 && $tipoDeEnvio == 'PORTUGAL') {
        $idAgencia = $agencia_destino;
        //$idAgencia = $aCargo;
        $tipo = "E";
        $transmitido = "S";
        $matchea = true;

        if ($idEmpresa == "SAB" || $idEmpresa == "MAYRIT") {
            $aCargo = "X27";
            $aOrigen = "X27";
        } else {
            $aCargo = "N62";
        }

        //calculamos la zona, ya que en internacional no esta bien.
        //primero hacemos la consulta sin tipos de resticcion en el cp
        $consulta = "SELECT p.`zonaimpackta` FROM `paisesinternacional` p WHERE p.`nombre` = '$pais_destino' AND p.`idservicioimpackta` = '$servicio' AND p.`idruta` = '$idRuta'";
        $result = mysqli_query($link, $consulta);
        $acumulador = 0;

        while ($pos = mysqli_fetch_array($result)) {
            $idZona = $pos[0];
            $acumulador++;
        }

        //si entra aqui significa que encontramos mas de una zona para este caso.
        //miramos por CP
        if ($acumulador > 1) {
            $consulta = "SELECT p.`zonaimpackta` FROM `paisesinternacional` p WHERE p.`nombre` = '$pais_destino' AND p.`idservicioimpackta` = '$servicio' AND p.`idruta` = '$idRuta' AND SUBSTRING('$cpDestino', 1, ( SELECT LENGTH(f.cppaisdesde) FROM `paisesinternacional` f WHERE f.`nombre` = '$pais_destino' AND f.`idservicioimpackta` = '$servicio' AND f.`idruta` = '$idRuta' ORDER BY 1 DESC LIMIT 1 )) BETWEEN p.`cppaisdesde` AND p.`cppaishasta`";
            $result = mysqli_query($link, $consulta);
            $acumulador = 0;

            while ($pos = mysqli_fetch_array($result)) {
                $idZona = $pos[0];
                $acumulador++;
            }
        }

        //si el acumilador vale 0 buscaremos que el codigo postal sea null
        //esto quiere decir que tiene exepciones, pero este cp no esta dentro de ellas.
        if ($acumulador == 0) {
            $consulta = "SELECT p.`zonaimpackta` FROM `paisesinternacional` p WHERE p.`nombre` = '$pais_destino' AND p.`idservicioimpackta` = '$servicio' AND p.`idruta` = '$idRuta' AND p.`cppaisdesde` IS NULL";
            $result = mysqli_query($link, $consulta);
            $acumulador = 0;

            while ($pos = mysqli_fetch_array($result)) {
                $idZona = $pos[0];
            }
        }


        //GLS internacional//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    } else if ($rut == 6 && $tipoDeEnvio == 'INTERNACIONAL') {
        $idAgencia = $agencia_destino;
        //$idAgencia = $aCargo;
        $tipo = "Y";
        $transmitido = "S";
        $matchea = true;
        $bultos = 1;
        $agrupacionInternacional = true;
        //calculamos la zona, ya que en internacional no esta bien.
        //primero hacemos la consulta sin tipos de resticcion en el cp
        $consulta = "SELECT p.`zonaimpackta` FROM `paisesinternacional` p WHERE p.`nombre` = '$pais_destino' AND p.`idservicioimpackta` = '$servicio' AND p.`idruta` = '$idRuta'";
        $result = mysqli_query($link, $consulta);
        $acumulador = 0;

        while ($pos = mysqli_fetch_array($result)) {
            $idZona = $pos[0];
            $acumulador++;
        }

        //si entra aqui significa que encontramos mas de una zona para este caso.
        //miramos por CP
        if ($acumulador > 1) {
            $consulta = "SELECT p.`zonaimpackta` FROM `paisesinternacional` p WHERE p.`nombre` = '$pais_destino' AND p.`idservicioimpackta` = '$servicio' AND p.`idruta` = '$idRuta' AND SUBSTRING('$cpDestino', 1, ( SELECT LENGTH(f.cppaisdesde) FROM `paisesinternacional` f WHERE f.`nombre` = '$pais_destino' AND f.`idservicioimpackta` = '$servicio' AND f.`idruta` = '$idRuta' ORDER BY 1 DESC LIMIT 1 )) BETWEEN p.`cppaisdesde` AND p.`cppaishasta`";
            $result = mysqli_query($link, $consulta);
            $acumulador = 0;

            while ($pos = mysqli_fetch_array($result)) {
                $idZona = $pos[0];
                $acumulador++;
            }
        }

        //si el acumilador vale 0 buscaremos que el codigo postal sea null
        //esto quiere decir que tiene exepciones, pero este cp no esta dentro de ellas.
        if ($acumulador == 0) {
            $consulta = "SELECT p.`zonaimpackta` FROM `paisesinternacional` p WHERE p.`nombre` = '$pais_destino' AND p.`idservicioimpackta` = '$servicio' AND p.`idruta` = '$idRuta' AND p.`cppaisdesde` IS NULL";
            $result = mysqli_query($link, $consulta);
            $acumulador = 0;

            while ($pos = mysqli_fetch_array($result)) {
                $idZona = $pos[0];
            }
        }

        //Quitamos la integridad de la tabla, pues no podemos grabar envios internacionales (servicio internacional y la foren con servicios.).
        $NOintegridad = "SET FOREIGN_KEY_CHECKS=0;";
        $result = mysqli_query($link, $NOintegridad);

        if ($idEmpresa == "SAB" || $idEmpresa == "MAYRIT") {
            $aCargo = "X27";
            $aOrigen = "X27";
        } else {
            $aCargo = "N62";
        }

        //Palletways Nacional////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
    } else if ($rut == 4 && $tipoDeEnvio == 'NACIONAL') {
        nuevoNumeroAlbaran();
        //Calculo la zona para grabar el envio.
        if ($idZona == "CAM" || $idZona == "CAN") {
            $servicio = "3700";
        }
        $consulta = "select c.`zonapallet`
        from `poblaciones` p
        JOIN canalizaciones c ON p.`idPoblacion` = c.`idPoblacion`
        where p.`codigoPostal` = '$cpDestino' and
        c.`idRuta` = '4'";

        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            $idZona = $pos[0];
        }

        $tipo = "P";
        $transmitido = "N";
        $idAgencia = "PLWYS";

        //Palletways internacional/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
    } else if ($rut == 4 && $tipoDeEnvio == 'INTERNACIONAL') {
        //De momento no esta hecha la integracion de internacional.
        //MANDO EMAIL
        $correoPaletInter = true;
    } else if ($rut == 5 && $tipoDeEnvio == 'INTERNACIONAL') {
        //agencias a HC
        $tipo = "Y";
        $transmitido = "S";
        $idAgencia = "MBXES";
        $correoMBXInter = true;
    } else if ($rut == 7 && $tipoDeEnvio == 'NACIONAL') {
        nuevoNumeroAlbaran();
        $tipo = "E";
        $transmitido = "N";
        $matchea = false;

        if ($idEmpresa == "SAB" || $idEmpresa == "MAYRIT") {
            $aCargo = "SAB";
            $aOrigen = "SAB";
        } else {
            $aCargo = "SAB";
        }
    }

    //Quitamos la integridad de la tabla, pues no podemos grabar envios internacionales.
    $NOintegridad = "SET FOREIGN_KEY_CHECKS=0;";
    $result = mysqli_query($link, $NOintegridad);
    //var_dump($NOintegridad);
    //grabamos en la BBDD el envio
    if (intval($valor) == 0) {
        $tipoSeguro = 0;
    } else if (intval($valor) > 0 && intval($valor) < 1200) {
        $tipoSeguro = 1;
    } else if (intval($valor) > 1200) {
        $tipoSeguro = 2;
    }
    //$consulta = "INSERT INTO albaranes(albaran, subAlbaran, albaranPortugal, idEmpresa, aCargo, aOrigen, ruta, referencia, usuario, fecha, idCliente, codigoDepartamento, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, destinatario, codigoPostalDestino, poblacionDestino, idZona, idProvincia, direccionDestino, telefonoDestino, movilDestino, emailDestino, aDestino, kilometros, servicio, peso, bultos, observaciones, rembolso, comision, cobrarDestino, portes, importePortes, retorno, sabado, albaranCliente, avisoSMS, avisoEmailDestino, avisoEmailOrigen, grabacion, transmitido, idUsuario, valor, anticipo, idDireccionHabitual, descripcionmercancia, paisDestino, tipoSeguro, tipo, centrocoste) VALUES('$albaran', '$subAlbaran', '$albaranPortugal', '$idEmpresa', '$aCargo', '$aOrigen', '$idRuta', '" . trim(addslashes($referencia)) . "', '$nombreUsuario', '$fecha', '$idCliente', '$departamento', '$remitente', '$cpOrigen', '$poblacionOrigen', '$direccionOrigen', '$telefonoOrigen', '$emailOrigen', '" . addslashes($destinatario) . "', '$cpDestino', '" . addslashes($poblacionDestino) . "', '$idZona', '$idProvincia', '" . addslashes($direccionDestino) . "', '$telefonoDestino', '$movilDestino', '$emailDestino', '$idAgencia','$kms','$servicio', '$peso', '$bultos', '" . addslashes($observaciones) . "', '$reembolso', '0', 'N', '$portesDebidos', '0', '$retorno', '$sabado', '$albaranCliente', '$avisoSms', '$avisoEmailDestino', '$avisoEmailOrigen', 'CW', '$transmitido', '$idUsuario', $valor, $anticipo, ";
    //
    $consulta = "INSERT INTO albaranes(albaran, subAlbaran, albaranPortugal, idEmpresa, aCargo, aOrigen, ruta, referencia, usuario, fecha, idCliente, codigoDepartamento, remitente, codigoPostalOrigen, poblacionOrigen, direccionOrigen, telefonoOrigen, emailOrigen, destinatario, codigoPostalDestino, poblacionDestino, idZona, idProvincia, direccionDestino, telefonoDestino, movilDestino, emailDestino, aDestino, kilometros, servicio, peso, bultos, observaciones, rembolso, comision, cobrarDestino, portes, importePortes, retorno, sabado, albaranCliente, avisoSMS, avisoEmailDestino, avisoEmailOrigen, grabacion, transmitido, idUsuario, valor, anticipo, idDireccionHabitual, descripcionmercancia, paisDestino, tipoSeguro, tipo, centrocoste) VALUES('$albaran', '$subAlbaran', '$albaranPortugal', '$idEmpresa', '$aCargo', '$aOrigen', '$idRuta', '" . trim($referencia) . "', '$nombreUsuario', '$fecha', '$idCliente', '$departamento', '$remitente', '$cpOrigen', '$poblacionOrigen', '$direccionOrigen', '$telefonoOrigen', '$emailOrigen', '" . $destinatario . "', '$cpDestino', '" . $poblacionDestino . "', '$idZona', '$idProvincia', '" . $direccionDestino . "', '$telefonoDestino', '$movilDestino', '$emailDestino', '$idAgencia','$kms','$servicio', '$peso', '$bultos', '" . $observaciones . "', '$reembolso', '0', 'N', '$portesDebidos', '0', '$retorno', '$sabado', '$albaranCliente', '$avisoSms', '$avisoEmailDestino', '$avisoEmailOrigen', 'CW', '$transmitido', '$idUsuario', $valor, $anticipo, ";


    if ($idDireccionHabitual == "") {
        $consulta = $consulta . " NULL, '$descEnvio', '" . trim($pais_destino) . "', '" . trim($tipo_seguro) . "', '$tipo', '$centroCoste')";
    } else {
        $consulta = $consulta . " '$idDireccionHabitual', '$descEnvio', '" . trim($pais_destino) . "', '" . trim($tipo_seguro) . "', '$tipo', '$centroCoste')";
    }
    $result = mysqli_query($link, $consulta);

    //Ponemos la integridad por si era un internacional
    $SIintegridad = "SET FOREIGN_KEY_CHECKS=1;";
    //var_dump($SIintegridad);
    $result = mysqli_query($link, $SIintegridad);

    //verificamos si el user puede grabar el envio o no.
    $arrayServicios = [];
    $consultaInactivo = "select idservicio from `clientesusuariosservicios` where idusuario = '" . $_SESSION["idUsuario"] . "'";
    $result = mysqli_query($link, $consultaInactivo);
    while ($pos = mysqli_fetch_array($result)) {
        array_push($arrayServicios, $pos[0]);
    }

    //    if ($pais_destino == "REINO UNIDO") {
    //        $insertAduanas = "insert into albaranes_aduanas (serviciocompleto, valor, moneda, vat) values ('$albaran" . "$subAlbaran ', '$precio_factura', 'GBP', '$VAT');";
    //        $result = mysqli_query($link, $insertAduanas);
    //    }

    //insertamos en la nueva tabla el grupo de albaranes.
    if ($rut == 6 && $tipoDeEnvio == 'INTERNACIONAL' && $agrupacionInternacional) {

        $selectMaxIdGrupo = "INSERT INTO `albaranes_agrupacion_internacional` (`idgrupo`,`serviciocompleto`) VALUE ('$maxId', '$albaran" . "$subAlbaran ');";
        $result = mysqli_query($link, $selectMaxIdGrupo);
    }

    $envioPendiente = 0;
    $es_fiesta = false;
    $hoy = date("d-m-Y");
    $fechas_fiesta = [];
    $consulta_festivos = "select codigopostal as cp,
    DATE_FORMAT(fecha, '%d-%m-%Y') as fecha
    from `festivos`
    where codpais = 34 and
    (codigopostal like 'xx%' or
    codigopostal like '080%')";
    $result_festivos = mysqli_query($link, $consulta_festivos);
    while ($pos = mysqli_fetch_array($result_festivos)) {
        $temp = [];
        array_push($temp, $pos[0]);
        array_push($temp, $pos[1]);
        array_push($fechas_fiesta, $temp);
    }

    for ($i = 0; $i < count($fechas_fiesta); $i++) {
        if ($fechas_fiesta[$i][1] == $hoy) {
            $es_fiesta = true;
        }
    }
    $es_fiesta = false;
    if ($es_fiesta && ($idCliente == "4668" || $idCliente == "4669")) {
        //es fiesta ticket 3592 no hay restricciones.
    } else {
        for ($i = 0; $i < count($arrayServicios); $i++) {
            if ($arrayServicios[$i] == $servicio && $idCliente != '4668' && $idCliente != '4669') {
                $updateInactivo = "update `albaranes` set inactivo = '1' where serviciocompleto = '" . $albaran . $subAlbaran . "'";
                $result = mysqli_query($link, $updateInactivo);
                $consulta = "commit";
                $result = mysqli_query($link, $consulta);
                $envioPendiente = 1;
            }
        }
    }

    //hardcode ASPY 29/01/2019
    if (($idCliente == "4668" && $idZona == "CAM" || $idCliente == "4668" && $idZona == "CAN") && !$es_fiesta) {
        //$updateInactivo = "update `albaranes` set inactivo = '1' where serviciocompleto = '" . $albaran . $subAlbaran . "'";
        //$result = mysqli_query($link, $updateInactivo);
    }

    //si el cliente tiene activo el check de sello obligatorio
    $consulta_selloObligatorio = "select sello_obligatorio from clientes where idcliente = '$idCliente'";
    $result_selloObligatorio = mysqli_query($link, $consulta_selloObligatorio);
    while ($pos_sello = mysqli_fetch_array($result_selloObligatorio)) {
        $sello = $pos_sello[0];
    }
    if ($sello == 1 || $sello == "1") {
        $updateSello = "update `albaranes` set observaciones = '$observaciones SELLO OBLIGATORIO' where serviciocompleto = '" . $albaran . $subAlbaran . "'";
        $result = mysqli_query($link, $updateSello);
    }

    //insertamos los tags
    for ($i = 0; $i < count($etiquetas); $i++) {
        $consultaEtiquetas = "INSERT INTO 
        `albaranesetiquetas`
        (
        `serviciocompleto`,
        `idetiqueta`) 
        VALUE (
        '" . $albaran . $subAlbaran . "','" .
            $etiquetas[$i][0] . "');";
        $result = mysqli_query($link, $consultaEtiquetas);
        $consulta = "commit";
        $result = mysqli_query($link, $consulta);
    }

    //Grabamos en la BBDD la llamada
    if ($envioPendiente == 0) {
        $consulta = "INSERT INTO traficolineas(idTrafico,albaran,subAlbaran) VALUES('$idTrafico','$albaran','$subAlbaran')";
        $result = mysqli_query($link, $consulta);
    }

    //Si es palet nos aseguramos de grabar los servicios adicionales.
    if ($rut == 4) {
        $trampilla = $_POST['trampilla'];
        $citaprevia = $_POST['citaPrevia'];
        $despaletizar = $_POST['despaletizar'];
        $consulta = "update albaranes set trampilla = $trampilla, citaprevia = $citaprevia, despaletizar = $despaletizar where serviciocompleto = '" . $albaran . $subAlbaran . "';";
        //var_dump($consulta);
        $result = mysqli_query($link, $consulta);
        $consulta = "commit";
        //var_dump($consulta);

        $result = mysqli_query($link, $consulta);
    }

    //Seccion de avisos
    //AVISOS SMD Y SMDPRO///////////////////////////////////////////////////////////////////////////////
    $consulta = "select idTraficoTipo, idEmpresa from trafico where idTrafico = '$idTrafico';";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $tipoLlamada = $pos[0];
        $idEmpresaLlamada = $pos[1];
    }

    if ($tipoLlamada != "SMD" && $tipoLlamada != "SMDPRO" && $tipoLlamada != "NOR") {
        $destinatarios = array();


        if ($idEmpresaLlamada == "BAD" || $idEmpresaLlamada == "MAT") {
            $destinatarios["miriam.quintero@impackta.com"] = "Miriam Quintero";
            $destinatarios["david.santos@impackta.com"] = "David Santos";
        } else if ($idEmpresaLlamada == "SAB") {
            $destinatarioEmail = "sabino@impackta.com";
            $destinatarios["sabino@impackta.com"] = "Sabino";
        }


        $mailin = new Mailin();

        $data = array(
            "to" => $destinatarios,
            "from" => array("informacion@impackta.net", "Impackta"),
            "subject" => "Nuevo servicio ESPECIAL",
            "text" => 'El cliente: ' . $idCliente . " ha grabado un nuevo servicio ESPECIAL dia para el: " . $fecha,
            "html" => 'El cliente: ' . $idCliente . " ha grabado un nuevo servicio ESPECIAL dia para el: " . $fecha,
            "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "servicio_especial"),
        );


        $mailin->send_email($data);
    }

    //AVISOS PMD//////////////////////////////////////////////////////////////////////////////////////////////////////////////
    if (($servicio == "016" || $servicio == "66S") && $idEmpresa == "SAB") {
        $destinatarioEmail = "801sabino@tourlineexpress.com,801attcliente@tourlineexpress.com";
        $asunto = "Nuevo servicio medio dia";
        $cuerpo = 'El cliente: ' . $idCliente . " ha grabado un nuevo servicio medio dia para el: " . $fecha;
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
        $headers .= "From: Impackta <info@impackta.com>\r\n";
        mail($destinatarioEmail, $asunto, $cuerpo, $headers);
    }

    /*
        EMAIL SERVICIOS ESPECIALES
    */

    if ($servicio == "ESP") {
        $destinatario = "cliente@impackta.com";
        $asunto = "Nuevo servicio MEDIDAS ESPECIALES";
        $cuerpo = 'El cliente: ' . $idCliente . ' ha grabado un nuevo servicio con MEDIDAS ESPECIALES, para el: ' . $fecha . ' con el albaran: ' . $albaran . $subAlbaran;
        $mailin = new Mailin();
        $destinatarios["susana.llorente@impackta.com"] = "susana.llorente@impackta.com";
        $data = array(
            "to" => $destinatarios,
            "from" => array("informacion@impackta.net", $asunto),
            "subject" => $asunto,
            "text" => $cuerpo,
            "html" => $cuerpo,
            "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => $asunto),
        );
        $mailin->send_email($data);
    }


    //AVISOS DE ADMINISTRADORES Y ACTIVACIONES DE INACTIVOS////////////////////////////////////////////////////////////////////////////
    $avisado = false;
    if (($idCliente == "4668" && $idZona == "CAM" || $idCliente == "4668" && $idZona == "CAN") && !$es_fiesta) {
        $consulta = "SELECT idUsuario, codigo, nombre, avisoEnviosPendientesEmail FROM clientesusuarios WHERE tipo='Administrador' AND idCliente='$idCliente' AND avisoEnviosPendientes='1'";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {
            $id = $pos[0];
            $email = $pos[1];
            $nombre = $pos[2];
            $avisoEnviosPendientesEmail = $pos[3];
            $nombreServicio = "";

            $consulta10 = "SELECT nombre FROM servicios WHERE idServicio='$servicio'";
            $result10 = mysqli_query($link, $consulta10);
            if ($pos10 = mysqli_fetch_array($result10)) {
                $nombreServicio = $pos10[0];
            }

            $textoPlano = "El usuario" . $nombreUsuario . " (" . $_SESSION['codigo'] . ") ha solicitado un envio utilizando un tipo de servicio con restricción.";
            $mensaje = "El usuario $nombreUsuario" . " (" . $_SESSION['codigo'] . ") ha solicitado un envio utilizando un tipo de servicio con restricción.<br/><br/>";
            $mensaje .= "<strong>Albaran: </strong>" . $albaran . $subAlbaran . "<br/>";
            $mensaje .= "<strong>Referencia: </strong>" . $referencia . "<br/>";
            $mensaje .= "<strong>Tipo de servicio: </strong>" . $nombreServicio . "<br/><br/>";
            $mensaje .= "<strong>Recogida en:</strong><br/>";
            $mensaje .= $remitente . "<br/>";
            $mensaje .= $direccionOrigen . ". " . $cpOrigen . ", " . $poblacionOrigen . "<br/><br/>";
            $mensaje .= "<strong>Entrega en:</strong><br/>";
            $mensaje .= $destinatario . "<br/>";
            $mensaje .= $direccionDestino . ". " . $cpDestino . ", " . $poblacionDestino . "<br/><br/>";
            $idClienteMd5 = md5($idCliente);
            $textoHtml = $mensaje . '<a href="https://www.impackta.com/version3/denegar_envio.php?albaran=' . $albaran . $subAlbaran . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;">Denegar</div></a>';
            $mensajeIntero = $mensaje . '<div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;" onclick="denegar_envio(' . $albaran . $subAlbaran . ');">Denegar</div>';
            $textoHtml = $textoHtml . '<a href="https://www.impackta.com/version3/aprobar_envio.php?albaran=' . $albaran . $subAlbaran . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;">Aprobar</div></a>';
            $mensajeIntero = $mensajeIntero . '<div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;" onclick="aprobar_envio(' . $albaran . $subAlbaran . ');">Aprobar</div>';

            $consulta2 = "INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Envios', 'Envios pendiente', '$mensajeIntero', '$id')";
            $result2 = mysqli_query($link, $consulta2);

            if ($avisoEnviosPendientesEmail == "1") {
                $mailin = new Mailin();

                $data = array(
                    "to" => array($email => $nombre),
                    "from" => array("informacion@impackta.net", "Impackta envio pendiente"),
                    "subject" => "Envio pendiente aprobacion",
                    "text" => "Hola $nombre<br/><br/>" . $textoPlano,
                    "html" => "Hola $nombre<br/><br/>" . $textoHtml,
                    "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "envio pendiente"),
                );
                $mailin->send_email($data);
            }
        }
        $avisado = true;
    }

    if ($es_fiesta && ($idCliente == "4668" || $idCliente == "4669")) {
        $avisado = true;
    }

    if (!$avisado) {
        $consulta = "SELECT idUsuario FROM clientesusuariosservicios WHERE idUsuario='$idUsuario' AND idServicio='$servicio'";
        $result = mysqli_query($link, $consulta);
        while ($pos = mysqli_fetch_array($result)) {

            $consulta = "SELECT idUsuario, codigo, nombre, avisoEnviosPendientesEmail FROM clientesusuarios WHERE tipo='Administrador' AND idCliente='$idCliente' AND avisoEnviosPendientes='1'";
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $id = $pos[0];
                $email = $pos[1];
                $nombre = $pos[2];
                $avisoEnviosPendientesEmail = $pos[3];
                $nombreServicio = "";

                $consulta10 = "SELECT nombre FROM servicios WHERE idServicio='$servicio'";
                $result10 = mysqli_query($link, $consulta10);
                if ($pos10 = mysqli_fetch_array($result10)) {
                    $nombreServicio = $pos10[0];
                }

                $textoPlano = "El usuario" . $nombreUsuario . " (" . $_SESSION['codigo'] . ") ha solicitado un envio utilizando un tipo de servicio con restricción.";
                $mensaje = "El usuario $nombreUsuario" . " (" . $_SESSION['codigo'] . ") ha solicitado un envio utilizando un tipo de servicio con restricción.<br/><br/>";
                $mensaje .= "<strong>Albaran: </strong>" . $albaran . $subAlbaran . "<br/>";
                $mensaje .= "<strong>Referencia: </strong>" . $referencia . "<br/>";
                $mensaje .= "<strong>Tipo de servicio: </strong>" . $nombreServicio . "<br/><br/>";
                $mensaje .= "<strong>Recogida en:</strong><br/>";
                $mensaje .= $remitente . "<br/>";
                $mensaje .= $direccionOrigen . ". " . $cpOrigen . ", " . $poblacionOrigen . "<br/><br/>";
                $mensaje .= "<strong>Entrega en:</strong><br/>";
                $mensaje .= $destinatario . "<br/>";
                $mensaje .= $direccionDestino . ". " . $cpDestino . ", " . $poblacionDestino . "<br/><br/>";
                $idClienteMd5 = md5($idCliente);
                $textoHtml = $mensaje . '<a href="https://www.impackta.com/version3/denegar_envio.php?albaran=' . $albaran . $subAlbaran . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;">Denegar</div></a>';
                $mensajeIntero = $mensaje . '<div style="float:right; border: 2px solid #EA7777; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#EA7777; cursor:pointer; font-size:14px; cursor:pointer; margin-left: 20px; text-align:center;" onclick="denegar_envio(' . $albaran . $subAlbaran . ');">Denegar</div>';
                $textoHtml = $textoHtml . '<a href="https://www.impackta.com/version3/aprobar_envio.php?albaran=' . $albaran . $subAlbaran . '&idUsuario=' . $idUsuario . '&idCliente=' . $idClienteMd5 . '" target="_blank"><div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;">Aprobar</div></a>';
                $mensajeIntero = $mensajeIntero . '<div style="float:right; border: 2px solid #1ac1f0; width: 150px; height: 30px; padding-top: 10px; background-color: transparent; color:#1AC1F0; cursor:pointer; font-size:14px; cursor:pointer; text-align:center;" onclick="aprobar_envio(' . $albaran . $subAlbaran . ');">Aprobar</div>';

                $consulta2 = "INSERT INTO mensajes(remitente, asunto, cuerpo, idUsuario) VALUES('Envios', 'Envios pendiente', '$mensajeIntero', '$id')";
                $result2 = mysqli_query($link, $consulta2);

                if ($avisoEnviosPendientesEmail == "1") {
                    $mailin = new Mailin();

                    $data = array(
                        "to" => array($email => $nombre),
                        "from" => array("informacion@impackta.net", "Impackta envio pendiente"),
                        "subject" => "Envio pendiente aprobacion",
                        "text" => "Hola $nombre<br/><br/>" . $textoPlano,
                        "html" => "Hola $nombre<br/><br/>" . $textoHtml,
                        "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "envio pendiente"),
                    );
                    $mailin->send_email($data);
                }
            }
        }
    }

    if ($correoPaletInter == true) {
        //        $destinatario = "cliente@impackta.com";
        //        $asunto = "Nuevo servicio palet INTERNACIONAL";
        //        $cuerpo = 'El cliente: ' . $idCliente . ' ha grabado un nuevo servicio de PALETERIA INTERNACIONAL: ' . $fecha . ' albaran: ' . $albaran . $subAlbaran;
        //        $headers = "MIME-Version: 1.0\r\n";
        //        $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
        //        $headers .= "From: Impackta <info@impackta.com>\r\n";
        //        mail($destinatario, $asunto, $cuerpo, $headers);
        //        $mailin = new Mailin();
        //        $destinatarios["cliente@impackta.com"] = "cliente@impackta.com";
        //        $data = array("to" => $destinatarios,
        //            "from" => array("informacion@impackta.net", $asunto),
        //            "subject" => utf8_encode($asunto),
        //            "text" => $cuerpo,
        //            "html" => $cuerpo,
        //            "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => $asunto),
        //        );
        //       $mailin->send_email($data);
        $consulta = "update albaranes set inactivo = '1' where serviciocompleto = '" . $albaran . $subAlbaran . "';";
        $result = mysqli_query($link, $consulta);
    }

    if ($correoMBXInter == true) {
        //inactivamos el servicio
        $consulta = "update albaranes set inactivo = '1' where serviciocompleto = '" . $albaran . $subAlbaran . "';";
        $result = mysqli_query($link, $consulta);

        //enviamos el correo a los comerciales.
        $serviciocompleto = $albaran . $subAlbaran;
        $asunto = "Nuevo servicio MBX INTERNACIONAL " . $albaran . $subAlbaran;

        $cuerpo = 'El cliente: ' . $idCliente . ' ha grabado un nuevo servicio de MBX INTERNACIONAL: ' . $fecha . ' albaran: ' . $albaran . $subAlbaran . '<br/>';
        $cuerpo .= '<h2>Datos del envio</h2><br/>DATOS DE ORIGEN<br/> Remitente: ' . $remitente . "<br/>";
        $cuerpo .= $direccionOrigen . '.' . $cpOrigen . ', ' . $poblacionOrigen . '<br/><br/>';
        $cuerpo .= 'DATOS DE DESTINO <br/>';
        $cuerpo .= 'Destinatario: ' . $destinatario . '<br/>';
        $cuerpo .= $direccionDestino . '. ' . $cpDestino . ', ' . $poblacionDestino . '<br/><br/>';
        $cuerpo .= '<p><b>Servicio:</b> <ul><li>' . $servicio . '</li></ul></p>';
        $cuerpo .= '<br/><br/>El cliente acepta el precio de la cotizacion?<br/><br/><br/><br/>';
        $cuerpo .= '<div style="width:100%;float:left;"><div style="width:45%;margin-right: 10%;float:left;"><a style="padding: 15px;border: 2px solid #29C1F0;" href="https://impackta.com/version3/aceptar_MBX_internacional.php?albaran=' . $serviciocompleto . '"> Si, el cliente acepta el precio.</a></div>';
        $cuerpo .= '<div style="width:45%;float:left;"><a style="padding: 15px;border: 2px solid #992525;" href="https://impackta.com/version3/rechazar_MBX_internacional.php?albaran=' . $serviciocompleto . '"> No el cliente no acepta el precio.</a></div></div>';

        $cuerpo = sanear_string($cuerpo);
        $asunto = sanear_string($asunto);

        $mailin = new Mailin();
        $destinatarios = [];
        // $destinatarios["Francisco.sole@impackta.com"] = "francisco.sole@impackta.com";

        $destinatarios["Comercial@impackta.com"] = "comercial@impackta.com";

        $data = array(
            "to" => $destinatarios,
            "from" => array("informacion@impackta.net", $asunto),
            "subject" => $asunto,
            "text" => $cuerpo,
            "html" => $cuerpo,
            "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => $asunto),
        );
        $mailin->send_email($data);
    }


    //Si la ruta es 6 tiene que grabrase el matchinalbruta
    if ($matchea && $rut == 6) {
        $alb = [];
        if (!isset($uid)) {
            $uid = "";
        }

        if ($tipoDeEnvio == 'NACIONAL') {
            $codigo_de_barras = "NACIONAL";
        }

        array_push($alb, "texto");
        if ($aCargo == "X27") {
            $consulta = "call `accionalbaranmayoristaV2_526`('$albaran" . "$subAlbaran', '" . $rut . "', '" . $bultos . "', '" . $idCliente . "', '" . trim($codigo_de_barras) . "', '" . trim($uid) . "');";
            if ($sentencia = mysqli_prepare($link, $consulta)) {
                mysqli_stmt_execute($sentencia);
                mysqli_stmt_bind_result($sentencia, $rrr);
                while (mysqli_stmt_fetch($sentencia)) {
                    array_push($alb, $rrr);
                }
                mysqli_stmt_close($sentencia);
            }
        } else if ($aCargo == "X96" || $aCargo == "N62") {
            $consulta = "call `accionalbaranmayoristaV2`('$albaran" . "$subAlbaran', '" . $rut . "', '" . $bultos . "', '" . $idCliente . "', '" . trim($codigo_de_barras) . "', '" . trim($uid) . "');";
            if ($sentencia = mysqli_prepare($link, $consulta)) {
                mysqli_stmt_execute($sentencia);
                mysqli_stmt_bind_result($sentencia, $rrr);
                while (mysqli_stmt_fetch($sentencia)) {
                    array_push($alb, $rrr);
                }
                mysqli_stmt_close($sentencia);
            }
        } else if ($aCargo == "T40") {
            $consulta = "call `albaranCarrierExterno`('$albaran" . "$subAlbaran', '" . $rut . "', '" . $bultos . "', '" . $idCliente . "', '" . trim($codigo_de_barras) . "', '" . trim($uid) . "');";
            if ($sentencia = mysqli_prepare($link, $consulta)) {
                mysqli_stmt_execute($sentencia);
                mysqli_stmt_bind_result($sentencia, $rrr);
                while (mysqli_stmt_fetch($sentencia)) {
                    array_push($alb, $rrr);
                }
                mysqli_stmt_close($sentencia);
            }
        }
    }

    if ($rut == 4) {
        if ($_SESSION["imprimirEtiqueta"] == "1") {


            /*             * ************************************************************
             *          FRANC 05/06/20 ETIQUETA APLI
             * ************************************************************* */

            if ($_SESSION["etiqueta_apli"] == "1") {
?>
                <script>
                    responseArray = {
                        "ruta": 4,
                        "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                        "envioPendiente": <?php echo $envioPendiente; ?>
                    };
                </script>
            <?php
            } else {
            ?>
                <script>
                    var es_mac = <?php echo $_SESSION["mac_os"]; ?>;
                    if (parseInt(es_mac) == 1) {
                        imprimir_zpl_zebra('<?php echo $albaran . $subAlbaran; ?>', 4);
                    } else {
                        window.open('<?php echo "etiquetaGLS.php?pallet&albaran=" . $albaran . $subAlbaran; ?>');
                    }
                    responseArray = {
                        "ruta": 4,
                        "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                        "envioPendiente": <?php echo $envioPendiente; ?>
                    };
                </script>
            <?php
            }

            //************************************************************
        } else {
            ?>
            <script>
                responseArray = {
                    "ruta": 4,
                    "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                    "envioPendiente": <?php echo $envioPendiente; ?>
                };
            </script>
        <?php
        }
    } else if ($rut == 1) {
        if ($_SESSION["imprimirEtiqueta"] == "1") {
        ?>
            <script>
                var es_mac = <?php echo $_SESSION["mac_os"]; ?>;
                if (parseInt(es_mac) == 1) {
                    imprimir_zpl_zebra('<?php echo $albaran . $subAlbaran; ?>', 1);
                } else {
                    window.open('<?php echo "etiquetaGLS.php?albaran=" . $albaran . $subAlbaran; ?>');
                }
                var responseArray = {
                    "ruta": 1,
                    "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                    "envioPendiente": <?php echo $envioPendiente; ?>
                };
            </script>
        <?php
        } else {
        ?>
            <script>
                var responseArray = {
                    "ruta": 1,
                    "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                    "envioPendiente": <?php echo $envioPendiente; ?>
                };
            </script>
            <?php
        }
    } else if ($idRuta == "6" && $tipoDeEnvio == 'NACIONAL') {
        if ($_SESSION["imprimirEtiqueta"] == "1") {


            /*             * ************************************************************
             *          FRANC 05/06/20 ETIQUETA APLI
             * ************************************************************* */

            if ($_SESSION["etiqueta_apli"] == "1") {
            ?>
                <script>
                    var responseArray = {
                        "ruta": 6,
                        "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                        "envioPendiente": <?php echo $envioPendiente; ?>,
                        "internacional": false
                    };
                </script>
            <?php
            } else {
            ?>
                <script>
                    var es_mac = <?php echo $_SESSION["mac_os"]; ?>;
                    if (parseInt(es_mac) == 1) {
                        imprimir_zpl_zebra('<?php echo $albaran . $subAlbaran; ?>', 6);
                    } else {
                        window.open('<?php echo "etiquetaGLS.php?albaran=" . $albaran . $subAlbaran . "&albruta=" . json_encode($alb); ?>');
                    }
                    var responseArray = {
                        "ruta": 6,
                        "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                        "envioPendiente": <?php echo $envioPendiente; ?>,
                        "internacional": false
                    };
                </script>
            <?php
            }

            //************************************************************
        } else {
            ?>
            <script>
                var responseArray = {
                    "ruta": 6,
                    "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                    "envioPendiente": <?php echo $envioPendiente; ?>,
                    "internacional": false
                };
            </script>
            <?php
        }
    } else if ($idRuta == "6" && ($tipoDeEnvio == 'PORTUGAL' || $tipoDeEnvio == 'INTERNACIONAL')) {
        if ($_SESSION["imprimirEtiqueta"] == "1") {




            /*             * ************************************************************
             *          FRANC 26/06/20 ETIQUETA APLI
             * ************************************************************* */


            if ($_SESSION["etiqueta_apli"] == "1") {
            ?>
                <script>
                    var responseArray = {
                        "ruta": 6,
                        "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                        "envioPendiente": <?php echo $envioPendiente; ?>,
                        "internacional": true
                    };
                </script>
            <?php
            } else {
            ?>
                <script>
                    var es_mac = <?php echo $_SESSION["mac_os"]; ?>;
                    if (parseInt(es_mac) == 1) {
                        imprimir_zpl_zebra_int('<?php echo $albaran . $subAlbaran; ?>', 61);
                    } else {
                        window.open('<?php echo "etiqueta_envio_int.php?key=impackta&pass=1524&uid=" . trim($uid) . "&tipo=EPL&alb=" . $albaran . $subAlbaran; ?>');
                    }
                    var responseArray = {
                        "ruta": 6,
                        "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                        "envioPendiente": <?php echo $envioPendiente; ?>,
                        "internacional": true
                    };
                </script>
            <?php
            }


            //************************************************************
        } else {
            ?>
            <script>
                var responseArray = {
                    "ruta": 6,
                    "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                    "envioPendiente": <?php echo $envioPendiente; ?>,
                    "internacional": true
                };
            </script>
            <?php
        }
    } else if ($idRuta == "5") {
        if ($_SESSION["imprimirEtiqueta"] == "1") {




            /*             * ************************************************************
             *          FRANC 26/06/20 ETIQUETA APLI
             * ************************************************************* */


            if ($_SESSION["etiqueta_apli"] == "1") {
            ?>
                <script>
                    var responseArray = {
                        "ruta": 5,
                        "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                        "envioPendiente": <?php echo $envioPendiente; ?>
                    };
                </script>
            <?php
            } else {
            ?>
                <script>
                    var es_mac = <?php echo $_SESSION["mac_os"]; ?>;
                    if (parseInt(es_mac) == 1) {
                        imprimir_zpl_zebra('<?php echo $albaran . $subAlbaran; ?>', 5);
                    } else {
                        window.open('<?php echo "etiquetaGLS.php?global&albaran=" . $albaran . $subAlbaran; ?>')
                    }
                    //;

                    var responseArray = {
                        "ruta": 5,
                        "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                        "envioPendiente": <?php echo $envioPendiente; ?>
                    };
                </script>
            <?php
            }

            //************************************************************
        } else {
            ?>
            <script>
                var responseArray = {
                    "ruta": 5,
                    "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                    "envioPendiente": <?php echo $envioPendiente; ?>
                };
            </script>
            <?php
        }
    } else if ($idRuta == "7") {
        if ($_SESSION["imprimirEtiqueta"] == "1") {

            /**************************************************************
             *          FRANC 26/06/20 ETIQUETA APLI
             ***************************************************************/

            if ($_SESSION["etiqueta_apli"] == "1") {
            ?>
                <script>
                    var responseArray = {
                        "ruta": 7,
                        "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                        "envioPendiente": <?php echo $envioPendiente; ?>
                    };
                </script>
            <?php
            } else {
            ?>
                <script>
                    var es_mac = <?php echo $_SESSION["mac_os"]; ?>;
                    if (parseInt(es_mac) == 1) {
                        imprimir_zpl_zebra('<?php echo $albaran . $subAlbaran; ?>', 7);
                    } else {
                        window.open('<?php echo "etiquetaGLS.php?esp&albaran=" . $albaran . $subAlbaran; ?>')
                    }
                    //;

                    var responseArray = {
                        "ruta": 7,
                        "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                        "envioPendiente": <?php echo $envioPendiente; ?>
                    };
                </script>
            <?php
            }

            //************************************************************
        } else {
            ?>
            <script>
                var responseArray = {
                    "ruta": 7,
                    "serviciocompleto": <?php echo $albaran . $subAlbaran; ?>,
                    "envioPendiente": <?php echo $envioPendiente; ?>
                };
            </script>
<?php
        }
    }
}

//funcion que asigna el numero de albaran correspondiente.
function nuevoNumeroAlbaran()
{
    //Importamos variables del php
    global $idCliente;
    global $albaran;
    global $subAlbaran;
    global $link;
    global $idEmpresa;

    //Capturamos el numero de albaran del CLIENTE
    $consulta = "SELECT albaran, subAlbaran FROM clientes WHERE idCliente='$idCliente'";
    $result = mysqli_query($link, $consulta);

    if ($pos = mysqli_fetch_array($result)) {
        $albaran = $pos['albaran'];
        $subAlbaran = $pos['subAlbaran'];

        //Comprobamos que el SUBALBARAN no sea '901', si lo fuera tenemos que capturar el siguiente ALBARAN de EMPRESA pertinente
        if ($subAlbaran == 901) {
            $subAlbaran = 100;

            $consulta = "SELECT albaran FROM empresas WHERE idEmpresa='$idEmpresa'";
            $result = mysqli_query($link, $consulta);

            if ($pos = mysqli_fetch_array($result)) {
                $albaranE = $pos['albaran'];
                $newAlbaran = $albaranE + 1;
                $albaran = $newAlbaran;

                //Actulizamos el albaran de EMPRESA
                $consulta = "UPDATE empresas SET albaran='$newAlbaran' WHERE idEmpresa='$idEmpresa'";
                $result = mysqli_query($link, $consulta);
                $consulta = "commit;";
                $result = mysqli_query($link, $consulta);

                $newSubAlbaran = $subAlbaran + 1;

                //Actulizamos el ALBARAN y SUBALBARAN del CLIENTE
                $consulta = "UPDATE clientes SET albaran='$newAlbaran', subAlbaran='$newSubAlbaran' WHERE idCliente='$idCliente'";
                $result = mysqli_query($link, $consulta);
                $consulta = "commit;";
                $result = mysqli_query($link, $consulta);
            }

            //Si se trata de un SUBALBARAN distinto a 901
        } else {
            $newSubAlbaran = $subAlbaran + 1;

            //Actualizamos el ALBARAN y SUBALBARAN del CLIENTE
            $consulta = "UPDATE clientes SET subAlbaran='$newSubAlbaran' WHERE idCliente='$idCliente'";
            $result = mysqli_query($link, $consulta);
            $consulta = "commit;";
            $result = mysqli_query($link, $consulta);
        }

        //Si no tubiera ningun albaran (primer envio del cliente) cogemos el siguiente de la empresa.
        if (empty($albaran)) {
            $subAlbaran = 100;

            $consulta = "SELECT albaran FROM empresas WHERE idEmpresa='$idEmpresa'";
            $result = mysqli_query($link, $consulta);

            if ($pos = mysqli_fetch_array($result)) {
                $albaran = $pos['albaran'];
                $newAlbaran = $albaran + 1;
                $newSubAlbaran = $subAlbaran + 1;

                $consulta = "UPDATE clientes SET albaran='$albaran', subAlbaran='$newSubAlbaran' WHERE idCliente='$idCliente'";
                $result = mysqli_query($link, $consulta);
                $consulta = "commit;";
                $result = mysqli_query($link, $consulta);


                //Actulizamos el ALBARAN de EMPRESA
                $consulta = "UPDATE empresas SET albaran='$newAlbaran' WHERE idEmpresa='$idEmpresa'";
                $result = mysqli_query($link, $consulta);
                $consulta = "commit;";
                $result = mysqli_query($link, $consulta);
            }
        }
    }
}

function sanear_string($string)
{

    $string = trim($string);

    $string = str_replace(
        array('á', 'à', 'ä', 'â', 'ª', 'Á', 'À', 'Â', 'Ä'),
        array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'),
        $string
    );

    $string = str_replace(
        array('é', 'è', 'ë', 'ê', 'É', 'È', 'Ê', 'Ë'),
        array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),
        $string
    );

    $string = str_replace(
        array('í', 'ì', 'ï', 'î', 'Í', 'Ì', 'Ï', 'Î'),
        array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),
        $string
    );

    $string = str_replace(
        array('ó', 'ò', 'ö', 'ô', 'Ó', 'Ò', 'Ö', 'Ô'),
        array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),
        $string
    );

    $string = str_replace(
        array('ú', 'ù', 'ü', 'û', 'Ú', 'Ù', 'Û', 'Ü'),
        array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),
        $string
    );

    $string = str_replace(
        array('ñ', 'Ñ', 'ç', 'Ç'),
        array('n', 'N', 'c', 'C'),
        $string
    );

    return $string;
}
