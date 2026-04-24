<?php
include('connect.php');
/** 
 PHP que gestinara el funcionamiento de las gestiones... = (chats)
 @date: 2022-07-18
 @colaborators: @FrancImpackta, @Francisco-Sole  
 */

$comando = '';

if (isset($_POST["action"])) {
    $comando = $_POST["action"];
}


switch ($comando) {
    case 'get_current_plan':
        $respuesta = array();

        $sql = "select
                    c.plan_tec,
                    p.nombreplan,
                    c.importe_plan_mensual,
                    c.fec_limite_desc_plan,
                    (select count(*) from clientesusuarios where idcliente = ? group by idcliente) as num_usuarios,
                    c.num_usuarios_web,
                    c.importesuple_usu_web,
                    c.por_plan
                from
                    clientes c
                    join planes p on p.codigoplan = c.plan_tec
                where
                    c.idCliente = ?
                group by
                    c.idCliente";

        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ss', $_SESSION["idCliente"], $_SESSION["idCliente"]);
        $sentencia->execute();
        $sentencia->bind_result($plan_tec, $nombreplan, $importe_plan_mensual, $fec_limite_desc_plan, $num_usuarios, $num_usuarios_web, $importesuple_usu_web, $por_plan);

        while ($sentencia->fetch()) {
            $tempArray = array('plan_tec' => $plan_tec, 'nombreplan' => $nombreplan, 'importe_plan_mensual' => $importe_plan_mensual, 'fec_limite_desc_plan' => $fec_limite_desc_plan, 'num_usuarios' => $num_usuarios, 'num_usuarios_web' => $num_usuarios_web, 'importesuple_usu_web' => $importesuple_usu_web, 'por_plan' => $por_plan);
            array_push($respuesta, $tempArray);
        }

        echo json_encode($respuesta);
        break;
    case 'get_current_demo_plan':
        $respuesta = array();

        $sql = "select
                    p.nombreplan,
                    p.importe_mensual,
                    p.por_dto_tpte
                from
                    clientes c
                    join planes p on p.codigoplan = c.plan_tec
                where
                    c.idCliente = ?
                group by
                    c.idCliente";

        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('s', $_SESSION["idCliente"]);
        $sentencia->execute();
        $sentencia->bind_result($nombreplan, $importe_plan_mensual, $por_dto_tpte);

        //plan selecionado por defecto.
        while ($sentencia->fetch()) {
            $tempArray = array('nombreplan' => $nombreplan, 'importe_plan_mensual' => $importe_plan_mensual, 'por_dto_tpte' => $por_dto_tpte);
            array_push($respuesta, $tempArray);
        }
        $sentencia->close();

        $sql = "select nombrePlan, importe_mensual, por_dto_tpte from planes";

        $sentencia = $link->prepare($sql);
        $sentencia->execute();
        $sentencia->bind_result($nombrePlan1, $importe_mensual1, $por_dto_tpte1);

        //planes no selecionados
        $arrayTemporal1 = [];
        while ($sentencia->fetch()) {
            $tempArray1 = array('nombreplan' => $nombrePlan1, 'importe_mensual' => $importe_mensual1, 'por_dto_tpte' => $por_dto_tpte1);

            array_push($arrayTemporal1, $tempArray1);
        }
        array_push($respuesta, $arrayTemporal1);
        $sentencia->close();

        //consulta CRM descuentos //OJO ESTA LINEA!
        $link2 = new mysqli($ip, "crm2022", "#H0OxrJ8BLg3", "crm", "3308");
        //$link2 = new mysqli('10.2.232.18', "fsole", "fsole", "crm_fsole");
        $sql = "select descuentoNacional, descuentoInternacional, codigoPlan from clientesusuariosdemo where idClienteDemo = ?";

        $sentencia = $link2->prepare($sql);
        $sentencia->bind_param('s', $_SESSION["idCliente"]);
        $sentencia->execute();
        $sentencia->bind_result($descuentoNacional, $descuentoInternacional, $codigoPlanCRM);

        //plan selecionado por defecto.
        while ($sentencia->fetch()) {
            $tempArray2 = array('descuentoNacional' => $descuentoNacional, 'descuentoInternacional' => $descuentoInternacional, 'codigoPlanCRM' => $codigoPlanCRM);
            array_push($respuesta, $tempArray2);
        }
        $sentencia->close();

        echo json_encode($respuesta);
        break;

    case 'update_current_demo_plan':
        $sql = "update clientes SET plan_tec = (SELECT codigoPlan FROM planes where nombreplan = ?) WHERE idcliente = ?";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('ss', $_POST["value"], $_SESSION["idCliente"]);
        $sentencia->execute();
        $respuesta = array();
        $respuesta = array("status" => "ok");
        echo json_encode($respuesta);
        break;

    case 'active_current_demo_plan':
        require('mailing/MailinV3.php');
        $mailin = new Mailin();
        $link2 = new mysqli($ip, "crm2022", "#H0OxrJ8BLg3", "crm", "3308");
        $sql = "select c.nombre from clientesusuariosdemo cd join clientes c on c.idCliente = cd.idCliente where cd.idClienteDemo = ?";
        $sentencia = $link2->prepare($sql);
        $sentencia->bind_param('s', $_SESSION["idCliente"]);
        $sentencia->execute();
        $sentencia->bind_result($nombre);

        $nombreCliente = "";

        $fechaHora = new DateTime();
        $fechaHoraFormato = $fechaHora->format('d/m/Y H:i');

        while ($sentencia->fetch()) {
            $nombreCliente = $nombre;
        }
        $data = array(
            "to" => array("comercial@impackta.com" => "comercial@impackta.com"),            
            "from" => array("informacion@impackta.net", "Impackta cliente demo"),
            "subject" => "Demo empieza ahora",
            "text" => "El usuario " . $_SESSION["nombreUsuario"] . " - " . $_SESSION["idUsuario"] . " de la cuenta " . $nombreCliente . " ha clicado el " . $fechaHoraFormato . " para empezar a trabajar con impackta seleccionando el plan " . $_POST["value"],
            "html" => "El usuario " . $_SESSION["nombreUsuario"] . " - " . $_SESSION["idUsuario"] . " de la cuenta " . $nombreCliente . " ha clicado el " . $fechaHoraFormato . " para empezar a trabajar con impackta seleccionando el plan " . $_POST["value"],
            "headers" => array("Content-Type" => "text/html; charset=iso-8859-1", "X-Mailin-custom" => "my custom value", "X-Mailin-IP" => "153.92.228.10", "X-Mailin-Tag" => "Demo empieza ahora"),
        );
        $mailin->send_email($data);
        $respuesta = array();
        $respuesta = array("status" => "ok");
        echo json_encode($respuesta);
        break;

    case 'calculate_current_demo_plan':
        $sql = " select 
                    (select PRECIO from tarifas_tde_tramos where codigo = (select tarifapagados from clientes where idcliente = ?) and servicio = '48C' and codigozona= 'PEN' order by hastapeso ASC limit 1) as '48h',
                    (select PRECIO from tarifas_tde_tramos where codigo = (select tarifapagados from clientes where idcliente = ?) and servicio = '019' and codigozona= 'PEN' order by hastapeso ASC limit 1) as '24h',
                    (select PRECIO from tarifas_tde_tramos_int where codigo = (select tarifainternacional from clientes where idcliente = ?) and servicio = '3400' and codigozona= 'IV' order by hastapeso ASC limit 1) as 'europarcel'";
        $sentencia = $link->prepare($sql);
        $sentencia->bind_param('sss', $_SESSION["idCliente"], $_SESSION["idCliente"], $_SESSION["idCliente"]);
        $sentencia->execute();
        $sentencia->bind_result($precio48h, $precio24h, $precioInternacional);

        $precio48h_ = "";
        $precio24h = "";
        $precioInternacional = "";

        $fechaHora = new DateTime();
        $fechaHoraFormato = $fechaHora->format('d/m/Y H:i');

        while ($sentencia->fetch()) {
            $precio48h_ = $precio48h;
            $precio24h_ = $precio24h;
            $precioInternacional_ = $precioInternacional;
        }

        $respuesta = array();
        $respuesta = array("precio48h" => $precio48h_, "precio24h" => $precio24h_, "precioInternacional" => $precioInternacional_);
        echo json_encode($respuesta);

        break;
}
