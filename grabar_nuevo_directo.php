<?php

include('connect.php');

$fechaActual = date("d/m/Y");

$idCliente = $_SESSION["idCliente"];
$origen = $_POST["origen"];
$destino = $_POST["destino"];
$recogida = $_POST["recogida"];
$servicio = $_POST["servicio"];
$resumen = $_POST["resumen"];
$vuelta = $_POST["vuelta"];
$id_proveedor = $_POST["id_proveedor"];
//IGDI-113 directos
$servciosAdicionales = $_POST["serviciosAdicionales"];
$mercanciaOrigen = $_POST["mercanciaOrigen"];

if ($vuelta == "false") {
    $vuelta = 0;
} else {
    $vuelta = 1;
}
$fechaActual = addslashes($fechaActual);
$consulta = "SELECT now()";
$resultDir = mysqli_query($link, $consulta);
while ($pos = mysqli_fetch_row($resultDir)) {
    $dia = substr($pos[0], 8, 2);
    $mes = substr($pos[0], 5, 2);
    $ano = substr($pos[0], 0, 4);
    $hora = substr($pos[0], 11, 2);
    $minuto = substr($pos[0], 14, 2);
    $horaActual = $hora . ":" . $minuto;
}
$idCliente = addslashes($idCliente);
$servicio = addslashes($servicio);
$vuelta = addslashes($vuelta);

$idDirectoCreado = "";
$id_foren = $_POST["id_foren"];

//si el id del origen empieza por X no lo inserto, es un origen nuevo. La base de datos tiene una foren.
if (substr($origen["codigo"], 0, 1) == "X") {
    $origen["codigo"] = "";
}

//Miro si la hora es un intervalo o no. Se graban min y max.
//Si no es internvalo, significa que la pedido 'Ahora'
$hora_min = "";
$hora_max = "";
$horas = explode("-", $recogida["hora"]);
if (count($horas) == 1) {
    $hora_min = $horaActual;
    $time = strtotime($hora_min);
    $hora_max = date("H:i:s", strtotime('+45 minutes', $time));
} else {
    $hora_min = $horas[0];
    $hora_max = $horas[1];
}

//cambiamos la fecha a formato americano
$origDate = $recogida["fecha"];
$date = str_replace('/', '-', $origDate);
$newDate = date("Y-m-d", strtotime($date));
$recogida["fecha"] = $newDate;

//Inserto en la base de datos el DIRECTO
$consulta = "INSERT INTO `directo`
                (`idcliente`,`idservicio`,`remitente`,`codigopostal`,`poblacion`,`direccion`,`telefono`,`email`,`latitud`,`longitud`,`iddireccioneshabitualorigen`,`totalKMS`,`totalTiempo`,`fecha_inicio`,`vuelta_origen`,`precio_presupuesto`,`hora_min`,`hora_max`, idproveedor) 
            VALUE 
                ('$idCliente','$servicio','" . addslashes($origen["remitente"]) . "','" . addslashes($origen["codigoPostal"]) . "','" . addslashes($origen["poblacion"]) . "','" . addslashes($origen["direccion"]) . "','" . addslashes($origen["telefono"]) . "','" . addslashes($origen["email"]) . "','" . $origen["lat"] . "','" . $origen["lon"] . "', ";
if ($origen["codigo"] == "") {
    $consulta .= "NULL, ";
} else {
    $consulta .= "'" . $origen["codigo"] . "', ";
}
$consulta .= "'" . $resumen["distancia"] . "','" . $resumen["tiempo"] . "','" . $recogida["fecha"] . "' , $vuelta ,  '" . $resumen["precio"] . "', '$hora_min', '$hora_max', '$id_proveedor');";

$result = mysqli_query($link, $consulta);

//Obtengo el id insertado
$idDirectoCreado = $link->insert_id;

//Inserto en la base de datos las lineas del DIRECTO
for ($i = 0; $i < $resumen["paradas"]; $i++) {
    $coord = $destino[$i][14];
    $coord = json_decode($coord, true);

    if ($destino[$i][10] == "S") {
        $destino[$i][10] = 1;
    } else {
        $destino[$i][10] = 0;
    }

    if ($destino[$i][11] == "S") {
        $destino[$i][11] = 1;
    } else {
        $destino[$i][11] = 0;
    }

    $consulta = "INSERT INTO 
    `directolineas`
    (`iddirecto`,`prioridad`,`km`,`tiempo`,`idpaisdestino`,`destinatario`,`persona_contacto`,`codigopostal`,`poblacion`,`direccion`,`telefono`,`movil`,`email`,`observaciones`,`peso`,`bultos`,`reembolso`,`cantidadreembolso`,`anticipo`,`cantidadanticipo`,`valorasegurado`,`cantidadvalorasegurado`,`descripcion_mercancia`,`retorno`,`sabado`,`portesdebidos`,`sms`,`followup`,`emailorigen`,`albarancliente`,`gestionorigen`,`gestiondestino`,`latitud`,`longitud`, `desembalar`,`despaletizar`) 
    VALUE 
    ('" . $idDirectoCreado . "','" . ($i + 1) . "','" . addslashes($destino[$i][18]) . "','" . addslashes($destino[$i][19]) . "', (SELECT idpais FROM paises WHERE nombre = '" . addslashes($destino[$i][9]) . "' ),'" . addslashes($destino[$i][1]) . "','" . addslashes($destino[$i][13]) . "','" . addslashes($destino[$i][2]) . "','" . addslashes($destino[$i][3]) . "','" . addslashes($destino[$i][4]) . "','" . addslashes($destino[$i][5]) . "','" . addslashes($destino[$i][6]) . "','" . addslashes($destino[$i][7]) . "','" . addslashes($destino[$i][8]) . "',1,'" . addslashes($destino[$i][16]) . "',0,0,0,0,0,0,'" . addslashes($destino[$i][17]) . "',0,0,0,'" . addslashes($destino[$i][10]) . "','" . addslashes($destino[$i][11]) . "',0,0,0,0,'" . $coord["lat"] . "','" . $coord["lon"] . "', " . $destino[$i][22] . " , " . $destino[$i][21] . ");";
    $result = mysqli_query($link, $consulta);

    //IGIDI-113 (directos)
    //descarga de la mercancia
    //Obtengo el id insertado
    $idDirectoLineaCreado = $link->insert_id;
    if ($destino[$i][20]["tipo"] == "todo") {
        $consulta = "INSERT INTO directomateriales (idDirectoLinea, tipoAccion, tipoMercancia, peso, alto, tipoDescarga, observaciones)
                    VALUES(" . $idDirectoLineaCreado . ", 'DESCARGA', 'BULTO', '0', '0', 'todo', " . $destino[$i][20]["observacionesDescarga"] . ");";
        $result = mysqli_query($link, $consulta);
    } else {
        for ($xi = 0; $xi < intval($destino[$i][20]["datos"]["bulto"]["cantidad"]); $xi++) {
            $consulta = "INSERT INTO directomateriales (idDirectoLinea, tipoAccion, tipoMercancia, peso, alto, tipoDescarga, observaciones)
                        VALUES(" . $idDirectoLineaCreado . ", 'DESCARGA', 'BULTO', " . $destino[$i][20]["datos"]["bulto"]["peso"] . ", '', '" . $destino[$i][20]["tipo"] . "', '" . $destino[$i][20]["observacionesDescarga"] . "');";
            $result = mysqli_query($link, $consulta);
        }

        for ($xi = 0; $xi < intval($destino[$i][20]["datos"]["palet"]["cantidad"]); $xi++) {
            $consulta = "INSERT INTO directomateriales (idDirectoLinea, tipoAccion, tipoMercancia, peso, alto, tipoDescarga, observaciones)
                        VALUES(" . $idDirectoLineaCreado . ", 'DESCARGA', 'PALET', " . $destino[$i][20]["datos"]["palet"]["peso"] . ", '', '" . $destino[$i][20]["tipo"] . "', '" . $destino[$i][20]["observacionesDescarga"] . "');";
            $result = mysqli_query($link, $consulta);
        }
    }

    //Carga de la mercancia (de las paradas)
    if (isset($destino[$i][23])) {
        for ($xi = 0; $xi < intval($destino[$i][23]["bultos"]["cantidad"]); $xi++) {
            $consulta = "INSERT INTO directomateriales (idDirectoLinea, tipoAccion, tipoMercancia, peso, alto, tipoDescarga, observaciones)
                        VALUES(" . $idDirectoLineaCreado . ", 'CARGA', 'BULTO', " . floatval($destino[$i][23]["bultos"]["peso"] / $destino[$i][23]["bultos"]["cantidad"]) . ", '', '', '');";                      
            $result = mysqli_query($link, $consulta);
        }

        for ($xi = 0; $xi < intval($destino[$i][23]["palets"]["cantidad"]); $xi++) {
            $consulta = "INSERT INTO directomateriales (idDirectoLinea, tipoAccion, tipoMercancia, peso, alto, tipoDescarga, observaciones)
                        VALUES(" . $idDirectoLineaCreado . ", 'CARGA', 'PALET', '" . $destino[$i][23]["palets"]["medidas"][$xi]["peso"] . "', '" . $destino[$i][23]["palets"]["medidas"][$xi]["alto"] . "', '', '');";
            $result = mysqli_query($link, $consulta);
        }
    }
}


//Inserto el origen como una linea mas del directo, con prioridad 0
$consulta = "INSERT INTO `directolineas`
                (`iddirecto`,`prioridad`,`km`,`tiempo`,`idpaisdestino`,`destinatario`,`persona_contacto`,`codigopostal`,`poblacion`,`direccion`,`telefono`,`movil`,`email`,`observaciones`,`peso`,`bultos`,`reembolso`,`cantidadreembolso`,`anticipo`,`cantidadanticipo`,`valorasegurado`,`cantidadvalorasegurado`,`descripcion_mercancia`,`retorno`,`sabado`,`portesdebidos`,`sms`,`followup`,`emailorigen`,`albarancliente`,`gestionorigen`,`gestiondestino`,`latitud`,`longitud`, `ayudante`, `embalar`,`paletizar`) 
            VALUE 
                ('" . $idDirectoCreado . "','0','0','0', (SELECT idpais FROM paises WHERE nombre = '" . addslashes($origen["pais"]) . "' ),'" . addslashes($origen["remitente"]) . "','" . addslashes($origen["remitente"]) . "','" . addslashes($origen["codigoPostal"]) . "','" . addslashes($origen["poblacion"]) . "','" . addslashes($origen["direccion"]) . "','" . addslashes($origen["telefono"]) . "','" . addslashes($origen["telefono"]) . "','" . addslashes($origen["email"]) . "','ES ORIGEN',1,1,0,0,0,0,0,0,'',0,0,0,0,0,0,0,0,0,'" . $origen["lat"] . "','" . $origen["lon"] . "', " . $servciosAdicionales["ayudante"] . ", " . $servciosAdicionales["embalar"] . ", " . $servciosAdicionales["paletizar"] . ");";
$result = mysqli_query($link, $consulta);

//obtenemos el id del origen (linea prioridad = 0)
$idDirectoLineaOrgienCreado = $link->insert_id;

//metemos la carga inicial del directo
for ($xi = 0; $xi < intval($mercanciaOrigen["bultos"]["cantidad"]); $xi++) {
    $consulta = "INSERT INTO directomateriales (idDirectoLinea, tipoAccion, tipoMercancia, peso, alto, tipoDescarga, observaciones)
                VALUES(" . $idDirectoLineaOrgienCreado . ", 'CARGA', 'BULTO', " . floatval($mercanciaOrigen["bultos"]["peso"] / $mercanciaOrigen["bultos"]["cantidad"]) . ", '', '', '');";
    $result = mysqli_query($link, $consulta);
}

for ($xi = 0; $xi < intval($mercanciaOrigen["palets"]["cantidad"]); $xi++) {
    $consulta = "INSERT INTO directomateriales (idDirectoLinea, tipoAccion, tipoMercancia, peso, alto, tipoDescarga, observaciones)
                VALUES(" . $idDirectoLineaOrgienCreado . ", 'CARGA', 'PALET', " . $mercanciaOrigen["palets"]["medidas"][$xi]["peso"] . ", " . $mercanciaOrigen["palets"]["medidas"][$xi]["alto"] . ", '', '');";
    $result = mysqli_query($link, $consulta);
}

//Si hay vuelta tengo que meter otra linea con el retorno
if ($vuelta == 1) {
    $consulta = "INSERT INTO 
    `directolineas`
    (`iddirecto`,`prioridad`,`km`,`tiempo`,`idpaisdestino`,`destinatario`,`persona_contacto`,`codigopostal`,`poblacion`,`direccion`,`telefono`,`movil`,`email`,`observaciones`,`peso`,`bultos`,`reembolso`,`cantidadreembolso`,`anticipo`,`cantidadanticipo`,`valorasegurado`,`cantidadvalorasegurado`,`descripcion_mercancia`,`retorno`,`sabado`,`portesdebidos`,`sms`,`followup`,`emailorigen`,`albarancliente`,`gestionorigen`,`gestiondestino`,`latitud`,`longitud`) 
    VALUE 
    ('" . $idDirectoCreado . "','" . ($resumen["paradas"] + 1) . "','" . $origen["kmsRetorno"] . "','" . $origen["tiempoRetorno"] . "', (SELECT idpais FROM paises WHERE nombre = '" . addslashes($origen["pais"]) . "' ),'" . addslashes($origen["remitente"]) . "','" . addslashes($origen["remitente"]) . "','" . addslashes($origen["codigoPostal"]) . "','" . addslashes($origen["poblacion"]) . "','" . addslashes($origen["direccion"]) . "','" . addslashes($origen["telefono"]) . "','" . addslashes($origen["telefono"]) . "','" . addslashes($origen["email"]) . "','RETORNO A ORIGEN',1,1,0,0,0,0,0,0,'',0,0,0,0,0,0,0,0,0,'" . $origen["lat"] . "','" . $origen["lon"] . "');";
    $result = mysqli_query($link, $consulta);
}

$consulta = "UPDATE  
`directo_importes_detalle`
SET id_directo = '$idDirectoCreado' WHERE id='$id_foren'";
$result = mysqli_query($link, $consulta);

$resultat = [
    "status" => "OK"
];
echo json_encode($resultat);
