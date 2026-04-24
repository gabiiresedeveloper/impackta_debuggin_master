<?php

include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
    header("Location: index.php");
}


$nombreUsuario = $_SESSION["nombreUsuario"];


$id = $_POST["idFollowUp"];

$nombre = $_POST["nombre"];
$asuntoEmail = $_POST["asuntoEmail"];
$remitente = $_POST["remitente"];
$estado = $_POST["estado"];

$fechaInicio = $_POST["fechaInicio"];
$fechaFinal = $_POST["fechaFinal"];
$provincias = json_decode($_POST["provincias"], true);
$etiquetas = json_decode($_POST["etiquetas"], true);
$paises = json_decode($_POST["paises"], true);
$referencias = json_decode($_POST["referencias"], true);
$departamentos = json_decode($_POST["departamentos"], true);
$etiquetasEnvio = json_decode($_POST["etiquetasEnvio"], true);
$servicios = json_decode($_POST["servicios"], true);

$verFondo = $_POST["verFondo"];
$verLogo = $_POST["verLogo"];
$verTitular = $_POST["verTitular"];
$verApertura = $_POST["verApertura"];
$verBoton = $_POST["verBoton"];
$verBanner = $_POST["verBanner"];
$verRedes = $_POST["verRedes"];

$colorCabecera = $_POST["colorCabecera"];

$logoTipoLink = $_POST["logoTipoLink"];
$logoLink = $_POST["logoLink"];
$logoDestinatario = $_POST["logoDestinatario"];
$logoAsunto = $_POST["logoAsunto"];
$logoMensaje = $_POST["logoMensaje"];

$codigoHtmlTitular = $_POST["codigoHtmlTitular"];

$aperturaTipoLink = $_POST["aperturaTipoLink"];
$aperturaLink = $_POST["aperturaLink"];
$aperturaDestinatario = $_POST["aperturaDestinatario"];
$aperturaAsunto = $_POST["aperturaAsunto"];
$aperturaMensaje = $_POST["aperturaMensaje"];

$codigoHtml = $_POST["codigoHtml"];

$botonTexto = $_POST["botonTexto"];
$botonTipoLink = $_POST["botonTipoLink"];
$botonLink = $_POST["botonLink"];
$botonDestinatario = $_POST["botonDestinatario"];
$botonAsunto = $_POST["botonAsunto"];
$botonMensaje = $_POST["botonMensaje"];
$botonAltura = $_POST["botonAltura"];
$botonAncho = $_POST["botonAncho"];
$botonAlineacion = $_POST["botonAlineacion"];
$colorBoton = $_POST["colorBoton"];
$colorTextoBoton = $_POST["colorTextoBoton"];
$estiloBoton = $_POST["estiloBoton"];

$bannerTipoLink = $_POST["bannerTipoLink"];
$bannerLink = $_POST["bannerLink"];
$bannerDestinatario = $_POST["bannerDestinatario"];
$bannerAsunto = $_POST["bannerAsunto"];
$bannerMensaje = $_POST["bannerMensaje"];

$colorImgRedSocial = $_POST["colorImgRedSocial"];
$colorFondoRedSocial = $_POST["colorFondoRedSocial"];
$redesSociales = json_decode($_POST["redesSociales"], true);

$footerTexto = $_POST["footerTexto"];
$footerTelefono = $_POST["footerTelefono"];
$footerMovil = $_POST["footerMovil"];
$footerWeb = $_POST["footerWeb"];
$colorTextoFooter = $_POST["colorTextoFooter"];
$colorFondoFooter = $_POST["colorFondoFooter"];

//EM0002
//nuevo parametros
$razonSocial = $_POST["razonSocial"];
$cif = $_POST["cif"];
$direccion = $_POST["direccion"];
$codigoPostal = $_POST["codigoPostal"];
$poblacion = $_POST["poblacion"];

//cambiamos la comilla
$razonSocial = str_replace("'", "''", $razonSocial);
$cif = str_replace("'", "''", $cif);
$direccion = str_replace("'", "''", $direccion);
$codigoPostal = str_replace("'", "''", $codigoPostal);
$poblacion = str_replace("'", "''", $poblacion);



$nombre = str_replace("'", "''", $nombre);
$asuntoEmail = str_replace("'", "''", $asuntoEmail);
$remitente = str_replace("'", "''", $remitente);

$logoDestinatario = str_replace("'", "''", $logoDestinatario);
$logoAsunto = str_replace("'", "''", $logoAsunto);
$logoMensaje = str_replace("'", "''", $logoMensaje);

$codigoHtmlTitular = str_replace("'", "''", $codigoHtmlTitular);

$aperturaDestinatario = str_replace("'", "''", $aperturaDestinatario);
$aperturaAsunto = str_replace("'", "''", $aperturaAsunto);
$aperturaMensaje = str_replace("'", "''", $aperturaMensaje);

$codigoHtml = str_replace("'", "''", $codigoHtml);

$botonDestinatario = str_replace("'", "''", $botonDestinatario);
$botonAsunto = str_replace("'", "''", $botonAsunto);
$botonMensaje = str_replace("'", "''", $botonMensaje);

$bannerDestinatario = str_replace("'", "''", $bannerDestinatario);
$bannerAsunto = str_replace("'", "''", $bannerAsunto);
$bannerMensaje = str_replace("'", "''", $bannerMensaje);



if ($verFondo == "true")
    $verFondo = "1";
else
    $verFondo = "0";


if ($verLogo == "true")
    $verLogo = "1";
else
    $verLogo = "0";


if ($verTitular == "true")
    $verTitular = "1";
else
    $verTitular = "0";


if ($verApertura == "true")
    $verApertura = "1";
else
    $verApertura = "0";


if ($verBoton == "true")
    $verBoton = "1";
else
    $verBoton = "0";


if ($verBanner == "true")
    $verBanner = "1";
else
    $verBanner = "0";


if ($verRedes == "true")
    $verRedes = "1";
else
    $verRedes = "0";



$consulta = "UPDATE followup SET idEstado='$estado', nombre='$nombre', remitente='$remitente', asunto='$asuntoEmail' ";

if (empty($fechaInicio))
    $consulta = $consulta . ", fechaDesde=NULL";
else
    $consulta = $consulta . ", fechaDesde='$fechaInicio'";

if (empty($fechaFinal))
    $consulta = $consulta . ", fechaHasta=NULL";
else
    $consulta = $consulta . ", fechaHasta='$fechaFinal'";


$consulta = $consulta . ", verFondo='$verFondo', verLogo='$verLogo', verTitular='$verTitular', verApertura='$verApertura', verBoton='$verBoton', verBanner='$verBanner', verRedes='$verRedes', colorCabecera='$colorCabecera', linkTipoLogo='$logoTipoLink', linkLogo='$logoLink', destinatarioLogo='$logoDestinatario', asuntoLogo='$logoAsunto', mensajeLogo='$logoMensaje', titular='$codigoHtmlTitular', linkTipoApertura='$aperturaTipoLink', linkApertura='$aperturaLink', destinatarioApertura='$aperturaDestinatario', asuntoApertura='$aperturaAsunto', mensajeApertura='$aperturaMensaje', texto='$codigoHtml', textoBoton='$botonTexto', linkTipoBoton='$botonTipoLink', linkBoton='$botonLink', destinatarioBoton='$botonDestinatario', asuntoBoton='$botonAsunto', mensajeBoton='$botonMensaje', estiloBoton='$estiloBoton', colorBoton='$colorBoton', colorTextoBoton='$colorTextoBoton', altoBoton='$botonAltura', anchoBoton='$botonAncho', alineacionBoton='$botonAlineacion', linkTipoBanner='$bannerTipoLink', linkBanner='$bannerLink', destinatarioBanner='$bannerDestinatario', asuntoBanner='$bannerAsunto', mensajeBanner='$bannerMensaje', colorRedes='$colorFondoRedSocial', colorIconoRedes='$colorImgRedSocial', textoFooter='$footerTexto', telefonoFooter='$footerTelefono', telefono2Footer='$footerMovil', webFooter='$footerWeb', colorFooter='$colorFondoFooter', colorTextoFooter='$colorTextoFooter', activo='0', usuarioModificacion='$nombreUsuario', fechaModificacion=CURRENT_TIMESTAMP(), razonsocial='$razonSocial', cif='$cif', direccion='$direccion', codigopostal='$codigoPostal', poblacion='$poblacion' WHERE idFollowUp='$id'";
echo $consulta;
$result = mysqli_query($link, $consulta);


$actualizarWidget = "DELETE FROM followupsocial WHERE idFollowUp='$id'";
$result = mysqli_query($link, $actualizarWidget);

$actualizarWidget = "DELETE FROM followupetiquetas WHERE idFollowUp='$id'";
$result = mysqli_query($link, $actualizarWidget);

$actualizarWidget = "DELETE FROM followupetiquetasenvio WHERE idFollowUp='$id'";
$result = mysqli_query($link, $actualizarWidget);

$actualizarWidget = "DELETE FROM followupmapa WHERE idFollowUp='$id'";
$result = mysqli_query($link, $actualizarWidget);

$actualizarWidget = "DELETE FROM followuppaises WHERE idFollowUp='$id'";
$result = mysqli_query($link, $actualizarWidget);

$actualizarWidget = "DELETE FROM followupreferencia WHERE idFollowUp='$id'";
$result = mysqli_query($link, $actualizarWidget);

$actualizarWidget = "DELETE FROM followupdepartamento WHERE idFollowUp='$id'";
$result = mysqli_query($link, $actualizarWidget);

$actualizarWidget = "DELETE FROM followupservicios WHERE idFollowUp='$id'";
$result = mysqli_query($link, $actualizarWidget);



//AÑADO LAS REDES SOCIALES
for ($i = 0; $i < count($redesSociales); $i++)
{
    $sm = $redesSociales[$i];

    $consulta = "INSERT INTO followupsocial(idFollowUp, redSocial, link, orden) VALUES ('$id', '$sm[0]', '$sm[1]', '$i')";
    $result = mysqli_query($link, $consulta);
}



//AÑADO ETIQUETAS
for ($i = 0; $i < count($etiquetas); $i++)
{
    $eti = $etiquetas[$i];

    $consulta = "INSERT INTO followupetiquetas(idFollowUp, idEtiqueta) VALUES ('$id', '$eti[0]')";
    $result = mysqli_query($link, $consulta);
}



///AÑADO ETIQUETAS ENVIO
for($i=0; $i < count($etiquetasEnvio); $i++)
{		
    $eti = $etiquetasEnvio[$i];
    
    $consulta="INSERT INTO followupetiquetasenvio(idFollowUp, idEtiqueta) VALUES ('$id', '$eti[0]')";
    $result = mysqli_query($link,$consulta);
}



//AÑADO PAISES
for ($i = 0; $i < count($paises); $i++)
{
    $p = $paises[$i][0];

    $consulta = "INSERT INTO followuppaises(idFollowUp, pais) VALUES ('$id', '$p')";
    $result = mysqli_query($link, $consulta);
}




//AÑADO REFERENCIAS
for ($i = 0; $i < count($referencias); $i++)
{
    $r = $referencias[$i][1];

    $consulta = "INSERT INTO followupreferencia(idFollowUp, referencia) VALUES ('$id', '$r')";
    $result = mysqli_query($link, $consulta);
}



//AÑADO DEPARTAMENTOS
for ($i = 0; $i < count($departamentos); $i++)
{
    $d = $departamentos[$i][1];

    $consulta = "INSERT INTO followupdepartamento(idFollowUp, departamento) VALUES ('$id', '$d')";
    $result = mysqli_query($link, $consulta);
}



//AÑADO servicios
for ($i = 0; $i < count($servicios); $i++)
{
    $p = $servicios[$i][1];

    $consulta = "INSERT INTO followupservicios(idFollowUp, idServicio) VALUES ('$id', '$p')";
    $result = mysqli_query($link, $consulta);
}



//AÑADO EL MAPEO GEOGRAFICO
for ($i = 0; $i < count($provincias); $i++)
{
    if ($provincias[$i] == "Lleida")
    {
        $pro = "25";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Girona")
    {
        $pro = "17";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Barcelona")
    {
        $pro = "08";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Tarragona")
    {
        $pro = "43";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Huesca")
    {
        $pro = "22";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Zaragoza")
    {
        $pro = "50";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Teruel")
    {
        $pro = "44";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Castellón")
    {
        $pro = "12";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Valencia")
    {
        $pro = "46";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Alicante")
    {
        $pro = "03";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Murcia")
    {
        $pro = "30";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Huelva")
    {
        $pro = "21";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Cádiz")
    {
        $pro = "11";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Sevilla")
    {
        $pro = "41";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Córdoba")
    {
        $pro = "14";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Jaén")
    {
        $pro = "23";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Málaga")
    {
        $pro = "29";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Granada")
    {
        $pro = "18";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Almería")
    {
        $pro = "04";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Madrid")
    {
        $pro = "28";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Cáceres")
    {
        $pro = "10";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Badajoz")
    {
        $pro = "06";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Toledo")
    {
        $pro = "45";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Ciudad_Real")
    {
        $pro = "13";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Albacete")
    {
        $pro = "02";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Cuenca")
    {
        $pro = "16";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Guadalajara")
    {
        $pro = "19";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Soria")
    {
        $pro = "42";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Burgos")
    {
        $pro = "09";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Palencia")
    {
        $pro = "34";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Segovia")
    {
        $pro = "40";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Ávila")
    {
        $pro = "05";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Valladolid")
    {
        $pro = "47";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Zamora")
    {
        $pro = "49";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Salamanca")
    {
        $pro = "37";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "León")
    {
        $pro = "24";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Andorra")
    {
        $pro = "90";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "La_Rioja")
    {
        $pro = "26";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Navarra")
    {
        $pro = "31";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Guipúzcua")
    {
        $pro = "20";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Vizcaya")
    {
        $pro = "48";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Álava")
    {
        $pro = "01";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Cantabria")
    {
        $pro = "39";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Asturias")
    {
        $pro = "33";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Lugo")
    {
        $pro = "27";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "La_Coruna")
    {
        $pro = "15";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Pontevedra")
    {
        $pro = "36";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Ourense")
    {
        $pro = "32";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Baleares")
    {
        $pro = "07";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Las_Palmas")
    {
        $pro = "35";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Santa_Cruz_de_Tenerife")
    {
        $pro = "38";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Portugal")
    {
        $pro = "91";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);

        $pro = "94";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Ceuta")
    {
        $pro = "51";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    } elseif ($provincias[$i] == "Melilla")
    {
        $pro = "52";
        $consulta = "INSERT INTO followupmapa(idFollowUp, idProvincia) VALUES ('$id', '$pro')";
        $result = mysqli_query($link, $consulta);
    }
}

$idTiendas = $_POST["idTiendas"];
//borro los registros previos, por si existia alguno (solo funciona en caso de la edicion)
$sentencia = $link->prepare("DELETE FROM 
                                followupecommerce
                            WHERE idFollowUp = ?");
$sentencia->bind_param("s", $id);
$sentencia->execute();
$sentencia->close();

//grabo los registros.
for ($i = 0; $i < count($idTiendas); $i++) {
    $sentencia = $link->prepare("REPLACE INTO 
                                followupecommerce
                            (idFollowUp, idEcommerce) 
                                VALUES(?, ?)");
    $element = $idTiendas[$i];
    $sentencia->bind_param("ss", $id, $element[1]);
    $sentencia->execute();
}

try {
    $sentencia->close();
} catch (error $e) {
    //no se lanzo ninguna query.
}
?>