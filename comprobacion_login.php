<?php

$respuesta = array();

//Comprobamos si vienen los parametros necesario para poder hacer todas la comprobaciones mas adelante en el codigo.
if (isset($_POST["usuario"]) && isset($_POST["password"])) {
    include('connect.php');

    $usuario = $_POST["usuario"];
    $password = $_POST["password"];
    $demo = $_POST['demo'];
    $web_activa = 0;

    //Miramos si la web esta temporalmente desactivada (tema de optimizacion o srink de la base de datos)
    $consulta = "SELECT activo FROM desactivacion_web";
    $result = mysqli_query($link, $consulta);
    if ($pos = mysqli_fetch_array($result)) {
        $web_activa = $pos[0];
    }

    //si no puede acceder al area cliente informamos al cliente.
    if (intval($web_activa) == 0) {
        array_push($respuesta, -999);
    } else {
        //si se trata de un acceso a demo cambiamos la conexion a base de datos por la de pruebas.
        if ($demo == "true" || $demo == true) {
            $link = new mysqli($ip_demo, $user_demo, $pass_demo, $bbdd_demo, $port_demo);
            $link->set_charset("utf8");
        }

        //Comprobamos que el pass y user existen en la base de datos
        $sql = "SELECT cu.idCliente 
                FROM clientesusuarios cu 
                WHERE cu.codigo = ? 
                AND cu.password = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ss', $usuario, $password);
        $sentencia->execute();
        $sentencia->bind_result($client);

        //Si entra es que existe
        if ($sentencia->fetch()) {
            $sentencia->close();
            //consultamos todos los datos del cliente, que son necesarios para poder grabar envios, consultar sus datos personales etc...
            $consulta = "SELECT cu.idUsuario, 
                            cu.idCliente, 
                            cu.idDepartamento, 
                            cu.nombre, 
                            c.idServicio, 
                            c.idServicioRecogida, 
                            c.idPlantilla, 
                            c.idPlantillaRecogida, 
                            c.departamentoObligatorio, 
                            c.sabado, 
                            c.domingo, 
                            cu.permisoSabadosKms, 
                            c.agrupacion, 
                            c.idEmpresa, 
                            cu.permisoAlbaranCliente, 
                            cu.permisoEmailDestino, 
                            cu.smsPredeterminado, 
                            cu.fotoPerfil, 
                            p.tipo, 
                            c.nombre, 
                            cu.tipo, 
                            cu.apellidos, 
                            cu.telefono, 
                            cu.departamento, 
                            cu.cargo, 
                            c.direccion, 
                            c.poblacion, 
                            c.codigoPostal, 
                            c.email, 
                            c.telefono, 
                            c.nifcif, 
                            cu.imprimirEtiqueta, 
                            cu.etiquetaOrigenReal, 
                            cu.avisoEmailOrigenPredeterminado, 
                            cu.imagenPerfil, 
                            c.web, 
                            c.idSector, 
                            cu.permisoConsultarAlbaran, 
                            cu.permisoRecogidas, 
                            cu.permisoIncidencias, 
                            cu.permisoPedidos, 
                            cu.permisoGestionStock, 
                            cu.permisoNuevasEntradas, 
                            cu.permisoNuevasSalidas, 
                            cu.permisoFollowup, 
                            cu.permisoFacturas, 
                            cu.permisoTarifas, 
                            cu.permisoPresupuesto, 
                            cu.permisoForzarOrigenRecogida, 
                            cu.recogidaRemitente, 
                            cu.recogidaCodigoPostal, 
                            cu.recogidaPoblacion, 
                            cu.recogidaDireccion, 
                            cu.recogidaTelefono, 
                            cu.recogidaContacto, 
                            cu.recogidaEmail, 
                            cu.recogidaObservaciones, 
                            c.datosOrigen, 
                            cu.permisoAdministracion3, 
                            cu.permisoContactos, 
                            cu.permisoPedidosLogistica, 
                            c.referenciaUnica, 
                            c.idcodigocalif, 
                            cu.contactosUsuario, 
                            cu.enviosUsuario, 
                            cu.recogidasUsuario, 
                            c.idServicioInternacional, 
                            cu.permisoNuevoAlbaran, 
                            cu.permisoLlegadas, 
                            cu.idDireccionHabitual, 
                            cu.tagsMin, 
                            cu.maxPedidosSemana, 
                            cu.permisoLogisticaMasivo, 
                            cu.permisoForzarRecogidaContacto, 
                            cu.permisoConfiguracion, 
                            cu.permisoServicios, 
                            cu.permisoDevoluciones,
                            c.email_obligatorio, 
                            cu.permisoFacturacionTarifas, 
                            c.apli, 
                            cu.permisodirectos, 
                            tarifa_directo, 
                            mac_os, 
                            cu.permisoEcommerce, 
                            c.impresoraTermica, 
                            c.imprimirPdf, 
                            c.apli,  
                            c.uidasmgls, 
                            c.`526uidasmgsl`, 
                            c.tipocliente, 
                            cu.permisoMenuEcommerce,
                            cu.avisoGestionIncidencia,
                            cu.permisoNotificacionesGestiones,
                            cu.permisoNotificacionesSiniestros
                        FROM clientesusuarios cu 
                        JOIN clientes c ON c.idCliente=cu.idCliente 
                        LEFT JOIN plantillas p ON p.idPlantilla=c.idPlantilla 
                        WHERE cu.codigo='$usuario' 
                        AND cu.password='$password'";

            $result = mysqli_query($link, $consulta);

            if ($pos = mysqli_fetch_array($result)) {
                //Guardamos en sesion todos los datos.
                $_SESSION["codigo"] = $usuario;
                $_SESSION["password"] = $password;
                $_SESSION["demo"] = $demo;
                $idCliente = $pos[1];
                $idUsuario = $pos[0];
                $_SESSION["idUsuario"] = $pos[0];
                $_SESSION["idCliente"] = $pos[1];
                $_SESSION["idDepartamento"] = $pos[2];
                $_SESSION["nombreUsuario"] = $pos[3];
                $_SESSION["servicioPredeterminado"] = $pos[4];
                $_SESSION["servicioRecogidaPredeterminado"] = $pos[5];
                $_SESSION["plantilla"] = $pos[6];
                $_SESSION["plantillaRecogida"] = $pos[7];
                $_SESSION["departamentoObligatorio"] = $pos[8];
                $_SESSION["grabarSabado"] = $pos[9];
                $_SESSION["grabarDomingo"] = $pos[10];
                $_SESSION["grabarSabadoKms"] = $pos[11];
                $_SESSION["agrupacion"] = $pos[12];
                $_SESSION["idEmpresa"] = $pos[13];
                $_SESSION["albaranClientePredeterminado"] = $pos[14];
                $_SESSION["avisoEmailDestinoPredeterminado"] = $pos[15];
                $_SESSION["avisoSmsPredeterminado"] = $pos[16];

                if ($pos[17] == "") {
                    $random = rand(0, 1);
                    $imagen = "foto_perfil_pred_" . $random . ".png";
                    $consulta2 = "UPDATE clientesusuarios SET fotoPerfil='" . $imagen . "' WHERE idUsuario='" . $pos[0] . "'";
                    $result2 = mysqli_query($link, $consulta2);

                    $_SESSION["fotoPerfil"] = "https://www.impackta.com/myImpackta/img/fotoPerfil/foto_perfil_pred_" . $random . ".png?ver=" . rand();
                } else {
                    $_SESSION["fotoPerfil"] = "https://www.impackta.com/myImpackta/img/fotoPerfil/" . $pos[17] . "?ver=" . rand();
                }

                $_SESSION["tipoPlantilla"] = $pos[18];
                $_SESSION["nombreCliente"] = $pos[19];
                $_SESSION["tipoUsuario"] = $pos[20];
                $_SESSION["apellidos"] = $pos[21];
                $_SESSION["usuarioTelefono"] = $pos[22];
                $_SESSION["departamento"] = $pos[23];
                $_SESSION["cargo"] = $pos[24];
                $_SESSION["direccion"] = $pos[25];
                $_SESSION["poblacion"] = $pos[26];
                $_SESSION["codigoPostal"] = $pos[27];
                $_SESSION["email"] = $pos[28];
                $_SESSION["telefono"] = $pos[29];
                $_SESSION["nifCif"] = $pos[30];
                $_SESSION["imprimirEtiqueta"] = $pos[31];
                $_SESSION["etiquetaOrigenReal"] = $pos[32];
                $_SESSION["avisoEmailOrigenPredeterminado"] = $pos[33];
                $_SESSION["imagenPerfil"] = $pos[34];
                $_SESSION["web"] = $pos[35];
                $_SESSION["sector"] = $pos[36];
                $_SESSION["permisoEnvios"] = $pos[37];
                $_SESSION["permisoRecogidas"] = $pos[38];
                $_SESSION["permisoIncidencias"] = $pos[39];
                $_SESSION["permisoPackaging"] = $pos[40];
                $_SESSION["permisoControlStock"] = $pos[41];
                $_SESSION["permisoEntradas"] = $pos[42];
                $_SESSION["permisoSalidas"] = $pos[43];
                $_SESSION["permisoFollowup"] = $pos[44];
                $_SESSION["permisoFacturacion"] = $pos[45];
                $_SESSION["permisoTarifas"] = $pos[46];
                $_SESSION["permisoPresupuesto"] = $pos[47];
                $_SESSION["permisoForzarOrigenRecogida"] = $pos[48];
                $_SESSION["forzarRecogidaRemitente"] = $pos[49];
                $_SESSION["forzarRecogidaCodigoPostal"] = $pos[50];
                $_SESSION["forzarRecogidaPoblacion"] = $pos[51];
                $_SESSION["forzarRecogidaDireccion"] = $pos[52];
                $_SESSION["forzarRecogidaTelefono"] = $pos[53];
                $_SESSION["forzarRecogidaContacto"] = $pos[54];
                $_SESSION["forzarRecogidaEmail"] = $pos[55];
                $_SESSION["forzarRecogidaObservaciones"] = $pos[56];
                $_SESSION["datosOrigen"] = $pos[57];
                $_SESSION["permisoAdministracion"] = $pos[58];
                $_SESSION["permisoContactos"] = $pos[59];
                $_SESSION["permisoPedidos"] = $pos[60];
                $_SESSION["referenciaUnica"] = $pos[61];
                $_SESSION["calificacionCliente"] = strtoupper($pos[62]);
                $_SESSION["contactosUsuarios"] = $pos[63];
                $_SESSION["enviosUsuario"] = $pos[64];
                $_SESSION["recogidasUsuario"] = $pos[65];
                $_SESSION["servicioInternacionalPredeterminado"] = $pos[66];
                $_SESSION["permisoNuevoAlbaran"] = $pos[67];
                $_SESSION["permisoLlegadas"] = $pos[68];
                $_SESSION["idDireccionHabitual"] = $pos[69];
                $_SESSION["tagsMin"] = $pos[70];
                $_SESSION["maxPedidosSemana"] = $pos[71];
                $_SESSION["permisoLogisticaMasivo"] = $pos[72];
                $_SESSION["permisoForzarRecogidaContacto"] = $pos[73];
                $_SESSION["permisoConfiguracion"] = $pos[74];
                $_SESSION["permisoServicios"] = $pos[75];
                $_SESSION["permisoDevoluciones"] = $pos[76];
                $_SESSION["email_obligatorio"] = $pos[77];
                $_SESSION["permisoFacturacionTarifas"] = $pos[78];
                $_SESSION["etiqueta_apli"] = $pos[79];
                $_SESSION["permiso_directos"] = $pos[80];
                $_SESSION["tarifa_directo"] = $pos[81];
                $_SESSION["mac_os"] = $pos[82];
                $mac_os = $pos[82];
                $_SESSION["permisoEcommerce"] = $pos[83];
                $impresoraTermica = $pos[84];
                $imprimirPdf = $pos[85];
                $apli = $pos[86];
                $uid_739 = $pos[87];
                $uid_526 = $pos[88];
                $_SESSION["tipoCliente"] = $pos[89];
                $_SESSION["permisoMenuEcommerce"] = $pos[90];
                $_SESSION["avisoGestionIncidencia"] = $pos[91];
                $_SESSION['permisoNotificacionesGestiones'] = $pos[92];
                $_SESSION['permisoNotificacionesSiniestros'] = $pos[93];


                $_SESSION["enviosGrupo"] = 0;
                $_SESSION["recogidasGrupo"] = 0;
                $_SESSION["pedidosGrupo"] = 0;
                $tipo_impresion = "";

                //Aplicamos la logica de las impresoras, para que el cliente pueda imprimir debidamente por la web y segun su configuracion.
                if ($impresoraTermica == "S") {
                    $tipo_impresion = 'termica';
                    if ($mac_os == "1") {
                        $tipo_impresion = 'mac';
                    }
                } else {
                    if ($imprimirPdf == "S") {
                        $tipo_impresion = 'pdf';
                    }

                    if ($apli == "1") {
                        $tipo_impresion = 'apli';
                    }
                }

                $uid = $uid_739;
                if ($_SESSION["idEmpresa"] == "SAB" || $_SESSION["idEmpresa"] == "MAYRIT") {
                    $uid = $uid_526;
                }

                $_SESSION["tipoImpresion"] = $tipo_impresion;
                $_SESSION["uid"] = $uid;

                $ecommerce = array();

                //Obtenenmos los datos ecoomerce del cliente (solo si los tiene)
                $sql = "SELECT cs.idEcommerce, 
                                cs.nombre, 
                                cs.url, 
                                cs.api, 
                                cs.password, 
                                cs.secret, 
                                cs.tipo, 
                                cs.carrier_010, 
                                cs.carrier_014, 
                                cs.carrier_019, 
                                cs.carrier_48C, 
                                cs.carrier_3400, 
                                cs.auto_imprimir, 
                                cs.contrareembolso,
                                cs.carrier_3300,
                                cs.carrier_024
                        FROM clientesusuarios cu 
                        JOIN clientes c ON c.idCliente=cu.idCliente 
                        JOIN clientesecommerce cs ON cs.idCliente=c.idCliente 
                        WHERE cu.codigo = ? 
                        AND cu.password = ? ";

                $sentencia = $link->prepare($sql);
                $sentencia->bind_param('ss', $usuario, $password);
                $sentencia->execute();
                $sentencia->bind_result($idEcommerce, $nombre_tienda, $ecommerce_url, $ecommerce_api, $ecommerce_pass, $ecommerce_secret, $ecommerce_tipo, $carrier_010, $carrier_014, $carrier_019, $carrier_48C, $carrier_3400, $auto_imprimir, $contrareembolso, $carrier_3300, $carrier_024);

                //Almacenamos los datos en un array de arrays, de tipo $ecommerce[prestashop][90]...
                while ($sentencia->fetch()) {
                    $ecommerce[$ecommerce_tipo][$idEcommerce] = [
                        "tipo" => $ecommerce_tipo,
                        "id" => $idEcommerce,
                        "url" => $ecommerce_url,
                        "api" => $ecommerce_api,
                        "pass" => $ecommerce_pass,
                        "secret" => $ecommerce_secret,
                        "010" => $carrier_010,
                        "014" => $carrier_014,
                        "019" => $carrier_019,
                        "48C" => $carrier_48C,
                        "3400" => $carrier_3400,
                        "imprimir" => $auto_imprimir,
                        "nombre" => $nombre_tienda,
                        "contrareembolso" => $contrareembolso,
                        "3300" => $carrier_3300,
                        "024" => $carrier_024
                    ];
                }

                $sentencia->close();
                $_SESSION["ecommerce"] = $ecommerce;

                //COMPRUEBO SI EL USUARIO PERTENECE A UN GRUPO, SI ES ASI TENDRA LOS PERMISOS QUE LE CONCEDE EL GRUPO
                $consulta = "SELECT cg.permisoEnvios, 
                                    cg.permisoRecogidas, 
                                    cg.permisoIncidencias, 
                                    cg.permisoPackaging, 
                                    cg.permisoFollowup, 
                                    cg.permisoGestionStock, 
                                    cg.permisoFacturacion, 
                                    cg.permisoVerTarifas, 
                                    cg.permisoPresupuesto, 
                                    cg.permisoAdministracion, 
                                    cg.permisoContactos, 
                                    cg.permisoPedidos, 
                                    cg.contactosUsuario, 
                                    cg.enviosUsuario, 
                                    cg.enviosGrupo, 
                                    cg.recogidasUsuario, 
                                    cg.recogidasGrupo, 
                                    cg.pedidosGrupo, 
                                    cg.idGrupo, 
                                    cg.permisoNuevoAlbaran, 
                                    cg.permisoLlegadas, 
                                    cg.tagsMin, 
                                    cg.maxPedidosSemana 
                            FROM clientesgrupos cg 
                            JOIN clientesusuariosgrupos cug ON cug.idGrupo=cg.idGrupo 
                            WHERE cug.idUsuario='$idUsuario'";
                $resultDir = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_row($resultDir)) {

                    //Convertimos los "1" y "0" en "S" o "N"
                    if ($pos[0] == "1") {
                        $_SESSION["permisoEnvios"] = "S";
                    } else {
                        $_SESSION["permisoEnvios"] = "N";
                    }

                    if ($pos[1] == "1") {
                        $_SESSION["permisoRecogidas"] = "S";
                    } else {
                        $_SESSION["permisoRecogidas"] = "N";
                    }

                    if ($pos[2] == "1") {
                        $_SESSION["permisoIncidencias"] = "S";
                    } else {
                        $_SESSION["permisoIncidencias"] = "N";
                    }

                    if ($pos[3] == "1") {
                        $_SESSION["permisoPackaging"] = "S";
                    } else {
                        $_SESSION["permisoPackaging"] = "N";
                    }

                    $_SESSION["permisoFollowup"] = $pos[4];

                    if ($pos[5] == "1") {
                        $_SESSION["permisoControlStock"] = "S";
                    } else {
                        $_SESSION["permisoControlStock"] = "N";
                    }

                    if ($pos[6] == "1") {
                        $_SESSION["permisoFacturacion"] = "S";
                    } else {
                        $_SESSION["permisoFacturacion"] = "N";
                    }

                    if ($pos[7] == "1") {
                        $_SESSION["permisoTarifas"] = "S";
                    } else {
                        $_SESSION["permisoTarifas"] = "N";
                    }

                    if ($pos[8] == "1") {
                        $_SESSION["permisoPresupuesto"] = "S";
                    } else {
                        $_SESSION["permisoPresupuesto"] = "N";
                    }

                    $_SESSION["permisoAdministracion"] = $pos[9];
                    $_SESSION["permisoContactos"] = $pos[10];
                    $_SESSION["permisoPedidos"] = $pos[11];
                    $_SESSION["contactosUsuarios"] = $pos[12];
                    $_SESSION["enviosUsuarios"] = $pos[13];
                    $_SESSION["enviosGrupo"] = $pos[14];
                    $_SESSION["recogidasUsuario"] = $pos[15];
                    $_SESSION["recogidasGrupo"] = $pos[16];
                    $_SESSION["pedidosGrupo"] = $pos[17];
                    $_SESSION["idGrupo"] = $pos[18];

                    if ($pos[19] == "1") {
                        $_SESSION["permisoNuevoAlbaran"] = "S";
                    } else {
                        $_SESSION["permisoNuevoAlbaran"] = "N";
                    }

                    $_SESSION["permisoLlegadas"] = $pos[20];
                    $_SESSION["tagsMin"] = $pos[21];
                    $_SESSION["maxPedidosSemana"] = $pos[22];
                }

                //CAPTURO LOS DATOS COMERCIALES
                $consulta = "SELECT razonSocial, 
                                    razonSocialCodigoPostal, 
                                    razonSocialPoblacion, 
                                    razonSocialDireccion, 
                                    razonSocialTelefono 
                            FROM clientesdirecciones 
                            WHERE idCliente='$idCliente'";

                $resultDir = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_row($resultDir)) {
                    if ($pos[0] != "") {
                        $_SESSION["razonSocial"] = $pos[0];
                    } else {
                        $_SESSION["razonSocial"] = $_SESSION["nombreCliente"];
                    }

                    if ($pos[1] != "") {
                        $_SESSION["razonSocialCodigoPostal"] = $pos[1];
                    } else {
                        $_SESSION["razonSocialCodigoPostal"] = $_SESSION["codigoPostal"];
                    }

                    if ($pos[2] != "") {
                        $_SESSION["razonSocialPoblacion"] = $pos[2];
                    } else {
                        $_SESSION["razonSocialPoblacion"] = $_SESSION["poblacion"];
                    }

                    if ($pos[3] != "") {
                        $_SESSION["razonSocialDireccion"] = $pos[3];
                    } else {
                        $_SESSION["razonSocialDireccion"] = $_SESSION["direccion"];
                    }

                    if ($pos[4] != "") {
                        $_SESSION["razonSocialTelefono"] = $pos[4];
                    } else {
                        $_SESSION["razonSocialTelefono"] = $_SESSION["telefono"];
                    }
                } else {
                    $_SESSION["razonSocial"] = $_SESSION["nombreCliente"];
                    $_SESSION["razonSocialCodigoPostal"] = $_SESSION["codigoPostal"];
                    $_SESSION["razonSocialPoblacion"] = $_SESSION["poblacion"];
                    $_SESSION["razonSocialDireccion"] = $_SESSION["direccion"];
                    $_SESSION["razonSocialTelefono"] = $_SESSION["telefono"];
                }

                $_SESSION["tipoPlantillaRecogida"] = "";

                //SI TIENE PLANTILLA DE RECOGIDAS CAPTURO EL TIPO
                if (!empty($_SESSION["plantillaRecogida"])) {
                    $consulta = "SELECT tipo 
                                FROM plantillas 
                                WHERE idPlantilla='" . $_SESSION["plantillaRecogida"] . "'";

                    $resultDir = mysqli_query($link, $consulta);
                    while ($pos = mysqli_fetch_row($resultDir)) {
                        $_SESSION["tipoPlantillaRecogida"] = $pos[0];
                    }
                }

                //RUTA PREDETERMINADA
                $consulta = "SELECT idRuta 
                            FROM rutas 
                            WHERE predefinida='S'";

                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    $rutaPredeterminada = $pos[0];
                }

                $_SESSION["rutaPredeterminada"] = $rutaPredeterminada;

                //CANALIZACIONES RECOGIDAS
                $canalizacionesRecogidas = array();

                $consulta = "SELECT ccr.idPoblacion, ccr.destinatario, era.idAgencia, era.idRuta FROM clientescanalizacionesrecogidas ccr JOIN empresasrutasagencias era ON ccr.idEmpresa=era.idEmpresa WHERE ccr.idCliente='" . $idCliente . "'";
                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    array_push($canalizacionesRecogidas, $pos);
                }

                $_SESSION["canalizacionesRecogidas"] = $canalizacionesRecogidas;
                $direccionesOrigen = array();

                //PRFP-24
                //Cargamos nuevo campo en array, para saber si esta direccion de origen, genera una recogidas fuera plaza o no.
                //ademas, cargamos los KM que pueda tener dicha poblacion unicamente en la ruta 6 (GLS)

                $consulta = "SELECT d.idDireccionHabitual, 
                                    d.remitente, 
                                    d.codigoPostal, 
                                    d.poblacion, 
                                    d.direccion, 
                                    d.telefono, 
                                    d.email, 
                                    d.predeterminado, 
                                    d.pais, 
                                    d.latitud, 
                                    d.longitud, 
                                    d.genera_recogida, 
                                    c.kms 
                                FROM direccioneshabitualesorigen d 
                                JOIN poblaciones p 
                                    ON d.poblacion = p.nombre 
                                    AND d.codigoPostal = p.codigoPostal 
                                JOIN canalizaciones c
                                    ON p.idPoblacion = c.idPoblacion
                                WHERE d.idCliente='" . $idCliente . "' 
                                    AND c.idRuta = '6'";

                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    array_push($direccionesOrigen, $pos);

                    //Hard code cliente 50015
                    if ($_SESSION["idCliente"] == "50015") {
                        $direccionesOrigen[0][6] = $usuario;
                        $direccionesOrigen[0][1] = $direccionesOrigen[0][1] . " - " . $_SESSION["nombreUsuario"] . " " . $_SESSION["apellidos"];
                    }
                }

                $_SESSION["direccionesOrigen"] = $direccionesOrigen;

                //SERVICIOS ENVIOS
                $servicios = array();

                $consulta = "SELECT s.idServicio, 
                                    s.nombre, 
                                    s.kilometros, 
                                    s.mediodia, 
                                    s.tipo 
                            FROM clientesservicios cs 
                            JOIN servicios s ON s.idServicio=cs.idServicio 
                            WHERE cs.idCliente='" . $idCliente . "' 
                                AND s.estado='A'";

                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    array_push($servicios, $pos);
                }

                $_SESSION["servicios"] = $servicios;

                //SERVICIOS INTERNACIONALES
                $serviciosInternacionales = array();
                $consulta = "SELECT idServicio, 
                                    nombre, 
                                    IDRUTA 
                            FROM serviciosinternacional 
                            WHERE estado='A' 
                                AND tipopuente='Y' 
                                AND idServicio not in (SELECT idservicio 
                                                        FROM envios_limitacion_por_servicio_internacional 
                                                        WHERE idcliente = '" . $idCliente . "' and tipo = 'RECOGIDAS'
                                                        ) ";

                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    array_push($serviciosInternacionales, $pos);
                }

                $_SESSION["serviciosInternacionales"] = $serviciosInternacionales;

                //PAISES - SERVICIOS INTERNACIONALES
                $serviciosInternacionalesPaises = array();

                $consulta = "SELECT nombre,
                                    idservicioimpackta, 
                                    idruta, 
                                    zonaimpackta 
                            FROM paisesinternacional 
                            GROUP BY nombre, 
                                    idservicioimpackta, 
                                    idruta,

                                    zonaimpackta";

                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    array_push($serviciosInternacionalesPaises, $pos);
                }

                $_SESSION["serviciosInternacionalesPaises"] = $serviciosInternacionalesPaises;

                //SERVICIOS RECOGIDAS
                $serviciosRecogidas = array();
                $consulta = "SELECT s.idServicio, 
                                    s.nombre, 
                                    s.kilometros, 
                                    s.mediodia, 
                                    s.tipo 
                            FROM clientesserviciosrecogidas cs 
                            JOIN servicios s ON s.idServicio=cs.idServicio 
                            WHERE cs.idCliente='" . $idCliente . "' 
                                AND s.estado='A'";

                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    array_push($serviciosRecogidas, $pos);
                }

                $_SESSION["serviciosRecogidas"] = $serviciosRecogidas;

                //DEPARTAMENTOS
                $departamentos = array();
                $consulta = "SELECT idDepartamento, 
                                    codigo, 
                                    nombre, 
                                    direccion, 
                                    poblacion, 
                                    codigoPostal, 
                                    telefono, 
                                    email, 
                                    pais 
                            FROM departamentos 
                            WHERE idCliente='" . $idCliente . "' 
                                AND estado='A'";

                //Hard code cliente
                /********************************************************
                 *    SUSANA 25/04/2022   GI-59 |   04/05/2022 GI-105
                 *******************************************************/
                /********************************************************
                 *    SUSANA 26/01/2023   REUNION FRANC, LOS USUARIOS SOLO VERAN LOS DPT CENTROS, LOGISTICA Y COMERCIAL
                 *******************************************************/

                // if (($_SESSION["codigo"] != '17170' && $_SESSION["codigo"] != 'almacenimpackta@widex.com') && $_SESSION["idCliente"] == '17170') {
                //     $consulta = "SELECT idDepartamento, 
                //                         codigo, 
                //                         nombre, 
                //                         direccion, 
                //                         poblacion, 
                //                         codigoPostal, 
                //                         telefono, 
                //                         email, 
                //                         pais 
                //                 FROM departamentos 
                //                 WHERE idCliente='" . $idCliente . "' 
                //                     AND estado='A' 
                //                     AND idDepartamento IN ('1931', '1932')";

                // } else if (($_SESSION["codigo"] == '17170' || $_SESSION["codigo"] == 'almacenimpackta@widex.com') && $_SESSION["idCliente"] == '17170') {
                //     $consulta = "SELECT idDepartamento, 
                //                         codigo, 
                //                         nombre, 
                //                         direccion, 
                //                         poblacion, 
                //                         codigoPostal, 
                //                         telefono, 
                //                         email, 
                //                         pais 
                //                 FROM departamentos 
                //                 WHERE idCliente='" . $idCliente . "' 
                //                     AND estado='A' 
                //                     AND idDepartamento NOT IN ('1931', '1932')";

                // }
                //COdigo de arriba queda obsoleto por la nueva peticion del cliente. (correo a informatica.) 22/09/2025.
                //Cargara todos los que tenga activos (normal)


                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    array_push($departamentos, $pos);
                }

                $_SESSION["departamentos"] = $departamentos;

                //ENRUTAMIENTO GLOBAL
                $enrutamientoGlobal = array();
                $consulta = "SELECT idProvincia, 
                                    idPoblacion, 
                                    idServicio, 
                                    idRuta, 
                                    pesoDesde, 
                                    pesoHasta, 
                                    portesDebidos, 
                                    retorno, 
                                    sabado, 
                                    albaranCliente,
                                    reembolso, 
                                    gestionOrigen, 
                                    gestionDestino 
                            FROM enrutamientosglobales 
                            ORDER BY prioridad ASC";

                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    array_push($enrutamientoGlobal, $pos);
                }

                $_SESSION["enrutamientoGlobal"] = $enrutamientoGlobal;

                //ENRUTAMIENTO CLIENTE
                $enrutamientoCliente = array();
                $consulta = "SELECT idProvincia, 
                                    idPoblacion, 
                                    idServicio, 
                                    idRuta, 
                                    pesoDesde, 
                                    pesoHasta, 
                                    direccionhabitual 
                            FROM clientescanalizaciones 
                            WHERE idCliente='" . $idCliente . "' 
                            ORDER BY prioridad ASC";

                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    array_push($enrutamientoCliente, $pos);
                }

                $_SESSION["enrutamientoCliente"] = $enrutamientoCliente;

                //ENRUTAMIENTO
                $enrutamiento = array();
                $consulta = "SELECT idProvincia, 
                                    idPoblacion, 
                                    idServicio, 
                                    idRuta, 
                                    pesoDesde, 
                                    pesoHasta, 
                                    portesDebidos, 
                                    retorno,
                                    sabado, 
                                    albaranCliente, 
                                    reembolso, 
                                    gestionOrigen, 
                                    gestionDestino 
                            FROM enrutamientos 
                            ORDER BY prioridad ASC";

                $resultDir = mysqli_query($link, $consulta);
                while ($pos = mysqli_fetch_row($resultDir)) {
                    array_push($enrutamiento, $pos);
                }

                $_SESSION["enrutamiento"] = $enrutamiento;

                //ENRUTAMIENTO PREFERIDO CLIENTE
                $consulta = "SELECT rutapreferida 
                            FROM clientes 
                            WHERE idCliente='" . $idCliente . "' 
                                AND estado='A'";

                $resultDir = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_row($resultDir)) {
                    $rutapreferida = $pos;
                }

                $_SESSION["rutapreferida"] = $rutapreferida;

                //El centro de coste es obligatorio?
                $consulta = "SELECT centrocosteoblig 
                            FROM clientes  
                            WHERE idCliente='" . $idCliente . "' 
                                AND estado='A'";

                $resultDir = mysqli_query($link, $consulta);
                if ($pos = mysqli_fetch_row($resultDir)) {
                    $_SESSION["centro_coste_obligatorio"] = $pos;
                }

                //grabamos un registro de sesion en la BBDD
                $consulta = "INSERT INTO clientesusuariosconexion(idUsuario, ip) VALUES('" . $_SESSION["idUsuario"] . "', '" . $_SERVER['REMOTE_ADDR'] . "')";
                $result = mysqli_query($link, $consulta);

                array_push($respuesta, true);
                array_push($respuesta, $_SESSION["tipoUsuario"]);
                array_push($respuesta, $_SESSION["idUsuario"]);
                array_push($respuesta, md5($_SESSION["idCliente"]));

                //Obtenemos y almacenamos la hora de inicio de sesion
                $codeHora = date("H:i:s");
                $codeDate = date("d-m-Y");
                $_SESSION["fecha_inicio"] = $codeDate . "-" . $codeHora;

                //Creamos el key unico para identificar al cliente, estoa acutualmet no se usa, era par al websocket.
                $ok = 0;
                $cadena = "";
                while ($ok < 10) {
                    $num = 58;
                    while ($num == 58 || $num == 59 || $num == 60 || $num == 61 || $num == 62 || $num == 63 || $num == 64 || $num == 91 || $num == 92 || $num == 93 || $num == 94 || $num == 95 || $num == 96) {
                        $num = rand(48, 122);
                    }
                    $cadena .= chr($num);
                    $ok++;
                }

                $_SESSION["key_code"] = $cadena;
            }
        } else {
            //Contraseña o password mal introducidos
            $sentencia->close();
            array_push($respuesta, false);
        }
    }
} else {
    //Web desactivada temporalmente
    array_push($respuesta, false);
}

echo json_encode($respuesta);
