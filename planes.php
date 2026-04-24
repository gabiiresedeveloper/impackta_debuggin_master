<?php
include 'menu_izquierda.php';
include 'menu_superior.php';

if (!isset($_SESSION["idUsuario"])) {
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), "", time() - 3600, "/; samesite=strict");
    }
    $_SESSION = array();
    session_destroy();
    header("Location: index.php");
    exit();
}

//Heredado de otras paginas.
if ($_SESSION["calificacionCliente"] == "M" || $_SESSION["calificacionCliente"] == "I") {
    if ($_SESSION["calificacionCliente"] == "M") {
?>
        <script>
            Swal.fire({
                text: "Servicio inactivo, consulte con el departamento de administración de impackta"
            });
        </script>
    <?php
    }
    ?>
    <script>
        window.location = "administracion.php";
    </script>
<?php
}


$hoy = date("d/m/Y");
$uid = $_SESSION["uid"];
$demo = "false";
if ($_SESSION['demo'] == "true" || $_SESSION['demo'] == true) {
    $demo = "true";
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Impackta - Planes</title>
    <style>
        @media screen and (max-width: 1615px) {
            #div_planes {
                width: 1151px;
            }
        }

        @media screen and (max-width: 1210px) {
            #div_planes {
                width: 754px;
            }
        }

        .mainContainerPlanDemo {
            float: left;
            /* width: calc(calc(100% / 5) - 30px ); */
            width: 280px;
            font-size: 16px;
            background-color: #fff;
            padding-bottom: 5px;
            margin-right: 25px;
            border: 1px solid #72C4DA;
            border-radius: 15px;
            background: linear-gradient(217deg, #FFF, rgba(255, 0, 0, 0) 99.71%),
                linear-gradient(170deg, #72C4DA, rgba(0, 255, 0, 0) 25.71%);
            -webkit-box-shadow: 0px 10px 5px 5px rgba(0, 0, 0, 0.15);
            -moz-box-shadow: 0px 10px 5px 5px rgba(0, 0, 0, 0.15);
            box-shadow: 0px 10px 5px 5px rgba(0, 0, 0, 0.15);
            margin-bottom: 25px;
        }

        .displayImport {
            width: 95%;
            font-size: 32px;
            color: white;
            float: left;
            text-align: left;
            padding-top: 25px;
            font-weight: 650;
            height: 55px;
            margin-left: 5%;
        }

        .fullPriceTachado {
            font-size: 14px;
            font-weight: 500;
            text-decoration: line-through;
            color: #636365;
        }

        .borderBottom {
            border-bottom: 1px solid rgb(210, 210, 210);
        }

        .textDescription {
            float: left;
            background-color: #fff;
            padding: 5px;
            text-align: left;
            font-size: 14px;
            width: calc(100% - 10px);
        }

        .firstBox {
            float: left;
            width: 100%;
            margin-bottom: 15px;
            padding-bottom: 15px;
        }

        .containerImageCheck {
            height: 25px;
            width: 10%;
            float: left;
            margin-top: 3px;
        }

        .buttonChange {
            background-color: #00BFF2;
            color: white;
            font-size: 16px;
            font-weight: 650;
            cursor: pointer;
            padding: 16px;
            border-radius: 12px;
        }

        .buttonSend {
            background-color: #BCF1FF;
            color: #0089AE;
            font-size: 16px;
            font-weight: 650;
            cursor: pointer;
            padding: 16px;
            border-radius: 12px;
        }

        .selectorPlan {
            float: left;
            font-size: 14px;
            color: #FFF;
            margin-top: -42px;
            text-align: center;
            padding: 8px;
            width: 150px;
            margin-left: 60px;
            font-weight: 650;
            margin-bottom: 10px;
            border-radius: 10px 10px 0px 0px;
            background: #0089AE;
            position: relative;
            top: 10px;
            display: none;
        }

        .whiteSVG {
            position: relative;
            margin-left: 5px;
        }
    </style>
    <script>
        $(document).ready(function() {
            getMyplan();
            $(".buttonSend").hide();
        });

        let planes;
        //funcion que llama al controller, para devolver los datos del plan actual
        function getMyplan() {
            var parametros = {
                'action': 'get_current_plan'
            }

            $.ajax({
                data: parametros,
                url: 'planes_controller.php',
                type: 'post',
                success: function(response) {
                    let demo = '<?php echo $demo ?>';
                    //let demo = 'true';
                    if (demo == 'true') {
                        dibujaPlanDemo(response[0]);
                    } else {
                        dibujaPlan(response[0]);
                    }
                },
                dataType: 'json'
            });
        }

        //dibujara el plan donde toque
        function dibujaPlan(plan) {
            $("#planReal").show();
            $("#planDemo").hide();
            $("#nombrePlan").html(plan.nombreplan);
            $("#importePlan").html(plan.importe_plan_mensual.toString().replace('.', ',') + " €/mes");
            //comprobamos si tenemos que poner el tema del descuento o no
            var givenDate = plan.fec_limite_desc_plan.split(" ")[0];
            var currentDate = new Date();
            givenDate = new Date(givenDate);
            if (givenDate > currentDate) {
                $("#descuentoPlan").html("con dto. de " + plan.por_plan + "% hasta " + (parseInt(givenDate.getMonth()) + 1) + "/" + givenDate.getFullYear());
            }
            $("#precioUsuario").html(plan.importesuple_usu_web + " €");
            $("#usuariosGratis").html(plan.num_usuarios_web);
            $("#totalUsuarios").html(plan.num_usuarios);

            //llenamos caracteristicas segun el tipo de plan
            if (plan.nombreplan.toUpperCase() == "PROFESSIONAL") {
                $("#caracteristica1").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Integración con tu ecommerce, marketplace o ERP");
                $("#caracteristica2").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Portal de devoluciones para tus clientes");
                $("#caracteristica3").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Equipo asesor asignado para tus gestiones");
                $("#caracteristica4").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Chat en vivo con tu equipo de gestores");
                $("#caracteristica5").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Reglas de envío");
            } else if (plan.nombreplan.toUpperCase() == "ESSENTIAL") {
                $("#caracteristica1").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Impresión masiva y automática conectada a tu ERP");
                $("#caracteristica2").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Agenda inteligente de direcciones habituales");
                $("#caracteristica3").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Notificación de seguimiento con tu marca");
                $("#caracteristica4").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Chat en vivo con tu equipo de gestores");
                $("#caracteristica5").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Detalle diario del coste provisional de tus envíos");
            } else if (plan.nombreplan.toUpperCase() == "STARTER") {
                $("#caracteristica1").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Descuento en tarifas de envíos");
                $("#caracteristica2").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Panel de envíos");
                $("#caracteristica3").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Desglose de costes de envío en tiempo real");
                $("#caracteristica4").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Libreta de direcciones");
                $("#caracteristica5").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Chat en directo con tu gestor de impackta");
                $("#caracteristica6").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Portal de aduanas");
                $("#caracteristica7").html("");
                $("#caracteristica8").html("");
                $("#caracteristica9").html("");
                $("#caracteristica10").html("");
                $("#caracteristica11").html("");
                $("#caracteristica12").html("");
            } else if (plan.nombreplan.toUpperCase() == "ENTERPRISE") {
                $("#caracteristica1").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Descuento en tarifas de envíos");
                $("#caracteristica2").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Panel de envíos");
                $("#caracteristica3").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Desglose de costes de envío en tiempo real");
                $("#caracteristica4").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Libreta de direcciones");
                $("#caracteristica5").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Chat en directo con tu gestor de impackta");
                $("#caracteristica6").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Portal de aduanas");
                $("#caracteristica7").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Integración con tu ecommerce, marketplace o ERP");
                $("#caracteristica8").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Portal de devoluciones");
                $("#caracteristica9").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Emails y SMS de seguimiento con tu marca");
                $("#caracteristica10").html("");
                $("#caracteristica11").html("");
                $("#caracteristica12").html("");
            } else if (plan.nombreplan.toUpperCase() == "ENTERPRISE PLUS") {
                $("#caracteristica1").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Descuento en tarifas de envíos");
                $("#caracteristica2").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Panel de envíos");
                $("#caracteristica3").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Desglose de costes de envío en tiempo real");
                $("#caracteristica4").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Libreta de direcciones");
                $("#caracteristica5").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Chat en directo con tu gestor de impackta");
                $("#caracteristica6").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Portal de aduanas");
                $("#caracteristica7").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Integración con tu ecommerce, marketplace o ERP");
                $("#caracteristica8").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Portal de devoluciones");
                $("#caracteristica9").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Emails y SMS de seguimiento con tu marca");
                $("#caracteristica10").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Funcionalidades y desarrollos IT a medida");
                $("#caracteristica11").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Asesoramiento premium de transporte");
                $("#caracteristica12").html("<img src='./img/check.svg' alt='option' style='margin-right: 5px'/>Soporte técnico y consultoría estratégica");
            }
        }

        //dibujara el plan donde toque
        let descuentos = [];
        let demoPlanes;

        function dibujaPlanDemo(plan) {
            $("#planReal").hide();
            $("#planDemo").show();
            var parametros = {
                'action': 'get_current_demo_plan'
            }

            $.ajax({
                data: parametros,
                url: 'planes_controller.php',
                type: 'post',
                success: function(response) {
                    console.log(response);
                    planes = response[1];
                    demoPlanes = response[2];
                    //quitamos los marcos de señalado.
                    $("#planDemo1").css("border-color", "#72C4DA");
                    $("#planDemo1").css("border-width", "1px");
                    $("#planDemo2").css("border-color", "#72C4DA");
                    $("#planDemo2").css("border-width", "1px");
                    $("#planDemo3").css("border-color", "#72C4DA");
                    $("#planDemo3").css("border-width", "1px");
                    $("#planDemo4").css("border-color", "#72C4DA");
                    $("#planDemo4").css("border-width", "1px");
                    $("#planDemo5").css("border-color", "#72C4DA");
                    $("#planDemo5").css("border-width", "1px");
                    $(".buttonSend").hide();

                    //variables de control
                    let indiceSeleccionado = -1;
                    let header = "";
                    let keyPlan = "";

                    //recorremos los planes
                    for (let index = 0; index < response[1].length; index++) {
                        const element = response[1][index];

                        //rellenamos los resumenes
                        $("#nombrePlan" + index).html(element.nombreplan);

                        //rellenamos los % de descuento (cuadro de prescios)
                        $(".descuentoGLS" + index).html(element.por_dto_tpte + "% dto");

                        //llenamos el array con los % de descuento
                        descuentos.push(element.por_dto_tpte);

                        //hayamos el elemento seleccionado
                        if (response[0].nombreplan == element.nombreplan) {
                            indiceSeleccionado = index;
                            keyPlan = element.nombreplan;
                        }

                        let importeDescuento = 0;
                        if (element.nombreplan.toUpperCase() == "STARTER") {
                            importeDescuento = 10;
                        } else if (element.nombreplan.toUpperCase() == "PROFESSIONAL") {
                            importeDescuento = 25;
                        } else if (element.nombreplan.toUpperCase() == "ENTERPRISE") {
                            importeDescuento = 50;
                        }

                        $("#importePlan" + index).html(element.importe_mensual + " €/mes").css("color", "#636365");
                        if (element.nombreplan.toUpperCase() == "ENTERPRISE PLUS") {
                            $("#importePlan" + index).html("Personalizado");
                        }
                        if (element.nombreplan.toUpperCase() == "ESSENTIAL") {
                            $("#importePlan" + index).html("Gratis");
                        }

                        header += "<div>" + element.nombreplan.toLowerCase() + "</div>"
                    }

                    //Comprobamos que plan seleccionado por CRM y cambamos el % de descuento.
                    if (response[2].codigoPlanCRM.toUpperCase() == "START") {
                        descuentos[0] = response[2].descuentoNacional;
                        importeDescuento = 10;

                    } else if (response[2].codigoPlanCRM.toUpperCase() == "PROF") {
                        descuentos[1] = response[2].descuentoNacional;
                        importeDescuento = 25;

                    } else if (response[2].codigoPlanCRM.toUpperCase() == "ENTER") {
                        descuentos[2] = response[2].descuentoNacional;
                        importeDescuento = 50;

                    }

                    $("#planDemo" + indiceSeleccionado).css("border-color", "#0089AE");
                    $("#planDemo" + indiceSeleccionado).css("border-width", "2px");
                    $("#importePlan" + indiceSeleccionado).html(response[0].importe_plan_mensual + " €/mes").css("color", "#636365");

                    if (keyPlan.toUpperCase() == "ESSENTIAL") {
                        $("#importePlan" + indiceSeleccionado).html("Gratis");
                    }

                    if (keyPlan.toUpperCase() == "ENTERPRISE PLUS") {
                        $("#importePlan" + indiceSeleccionado).html("Personalizado");
                    }

                    $("#botones" + indiceSeleccionado + " .buttonChange").hide();
                    $("#botones" + indiceSeleccionado + " .buttonSend").show();
                    $("#selectorPlan" + indiceSeleccionado).show();

                    //marcamos la pestañas que tocan
                    $("#selectorPlanInfo0_" + indiceSeleccionado).css({
                        display: "flex",
                        "justify-content": "center"
                    });

                    $("#selectorPlanInfo0_" + indiceSeleccionado + "> div").css({
                        color: "white",
                        //width: "calc(20% - 20px)",
                        background: "#0281A3",
                        "border-radius": "5px",
                        padding: "5px",
                        "margin-top": "-5px",
                        "margin-right": "10px"
                    }).append("<img src='./img/check_w.svg' class='whiteSVG'/>")

                    $("#selectorPlanInfo1_" + indiceSeleccionado).css({
                        display: "flex",
                        "justify-content": "center"
                    });

                    $("#selectorPlanInfo1_" + indiceSeleccionado + "> div").css({
                        color: "white",
                        // width: "calc(20% - 20px)",
                        background: "#0281A3",
                        "border-radius": "5px",
                        padding: "5px",
                        "margin-top": "-5px",
                        "margin-right": "10px"
                    }).append("<img src='./img/check_w.svg' class='whiteSVG'/>")

                    $("#selectorPlanInfo2_" + indiceSeleccionado).css({
                        display: "flex",
                        "justify-content": "center"
                    });

                    $("#selectorPlanInfo2_" + indiceSeleccionado + "> div").css({
                        color: "white",
                        // width: "calc(20% - 20px)",
                        background: "#0281A3",
                        "border-radius": "5px",
                        padding: "5px",
                        "margin-top": "-5px",
                        "margin-right": "10px"
                    }).append("<img src='./img/check_w.svg' class='whiteSVG'/>")

                    $("#selectorPlanInfo3_" + indiceSeleccionado).css({
                        display: "flex",
                        "justify-content": "center"
                    });

                    $("#selectorPlanInfo3_" + indiceSeleccionado + "> div").css({
                        color: "white",
                        // width: "calc(20% - 20px)",
                        background: "#0281A3",
                        "border-radius": "5px",
                        padding: "5px",
                        "margin-top": "-5px",
                        "margin-right": "10px"
                    }).append("<img src='./img/check_w.svg' class='whiteSVG'/>")

                    $("#selectorPlanInfo4_" + indiceSeleccionado).css({
                        display: "flex",
                        "justify-content": "center"
                    });

                    $("#selectorPlanInfo4_" + indiceSeleccionado + "> div").css({
                        color: "white",
                        // width: "calc(20% - 20px)",
                        background: "#0281A3",
                        "border-radius": "5px",
                        padding: "5px",
                        "margin-top": "-5px",
                        "margin-right": "10px"
                    }).append("<img src='./img/check_w.svg' class='whiteSVG'/>")


                    let dto = parseInt(response[2].descuentoNacional);
                    let dtoInt = response[2].descuentoInternacional;

                    $(".descuento_" + response[2].codigoPlanCRM).html(dto + "% dto");
                    $(".descuento_" + response[2].codigoPlanCRM + ".internacional").html(dtoInt + "% dto");

                    descuentos[10] = response[2].descuentoInternacional;
                    var planCRM = response[2].codigoPlanCRM;
                    $("." + planCRM + "_etereo").show();
                    let texto = $("#caracteristica_" + planCRM + "_1").html();
                    // texto = texto.replace(/{{X1}}/, response[2].descuentoNacional);
                    $("#caracteristica_" + planCRM + "_1").html(texto);

                    texto = $("#caracteristica_" + planCRM + "_2").html();
                    // texto = texto.replace(/{{X2}}/, response[2].descuentoInternacional);
                    $("#caracteristica_" + planCRM + "_2").html(texto);

                    if (planCRM == "START") {
                        $(".PROF_fijo").show();
                        $(".ENTER_fijo").show();
                    } else if (planCRM == "PROF") {
                        $(".START_fijo").show();
                        $(".ENTER_fijo").show();
                    } else if (planCRM == "ENTER") {
                        $(".PROF_fijo").show();
                        $(".START_fijo").show();
                    }

                    calculaPrecios(indiceSeleccionado);
                },
                dataType: 'json'
            });
        }

        function updatePlan(n) {
            let name = planes[n].nombreplan;
            var parametros = {
                'action': 'update_current_demo_plan',
                'value': name
            }

            $.ajax({
                data: parametros,
                url: 'planes_controller.php',
                type: 'post',
                success: function(response) {
                    location.reload();
                },
                dataType: 'json'
            });
        }

        function sendEmail(n) {
            let name = planes[n].nombreplan;
            var parametros = {
                'action': 'active_current_demo_plan',
                'value': name
            }

            $.ajax({
                data: parametros,
                url: 'planes_controller.php',
                type: 'post',
                success: function(response) {
                    Swal.fire({
                        text: '¡Genial! Hemos avisado a tu comercial para que te envíe todo lo necesario para el alta, en breve se pondrá en contacto contigo'
                    });
                },
                dataType: 'json'
            });
        }

        let estado = false //cerrado
        function despliegaOpciones(id, acordeon) {
            //si esta cerrado, abro
            if (!estado) {
                $("#" + acordeon).css("overflow", "inherit");
                $("#" + acordeon).css("height", "auto");
                $("#" + id).html("- Ver menos");
            } else {
                //Esta abierto cierro.
                $("#" + acordeon).css("overflow", "hidden");
                $("#" + acordeon).css("height", "175px");
                $("#" + id).html("+ Ver más");
            }
            estado = !estado;
        }

        let estadoShipment = false //cerrado
        function despliegaShipement() {
            //si esta cerrado, abro
            if (!estadoShipment) {
                $("#mainShipment").css("overflow", "inherit");
                $("#mainShipment").css("height", "auto");
                $("#mainShipment .titulo>span>img").css("transform", "rotate(180deg)");
            } else {
                //Esta abierto cierro.
                $("#mainShipment").css("overflow", "hidden");
                $("#mainShipment").css("height", "159px");
                $("#mainShipment .titulo>span>img").css("transform", "rotate(0deg)");
            }
            estadoShipment = !estadoShipment;
        }

        function calculaPrecios(n) {
            let name = planes[n].nombreplan;
            var parametros = {
                'action': 'calculate_current_demo_plan',
                'value': name
            }

            $.ajax({
                data: parametros,
                url: 'planes_controller.php',
                type: 'post',
                success: function(response) {
                    console.log(response);
                    //debugger;
                    $("#precio48_4").html((response.precio48h - (response.precio48h * (descuentos[4] / 100))).toFixed(2) + " €");
                    $("#precio48_0").html((response.precio48h - (response.precio48h * (descuentos[0] / 100))).toFixed(2) + " €");
                    $("#precio48_1").html((response.precio48h - (response.precio48h * (descuentos[1] / 100))).toFixed(2) + " €");
                    $("#precio48_2").html((response.precio48h - (response.precio48h * (descuentos[2] / 100))).toFixed(2) + " €");

                    $("#precio24_4").html((response.precio24h - (response.precio24h * (descuentos[4] / 100))).toFixed(2) + " €");
                    $("#precio24_0").html((response.precio24h - (response.precio24h * (descuentos[0] / 100))).toFixed(2) + " €");
                    $("#precio24_1").html((response.precio24h - (response.precio24h * (descuentos[1] / 100))).toFixed(2) + " €");
                    $("#precio24_2").html((response.precio24h - (response.precio24h * (descuentos[2] / 100))).toFixed(2) + " €");

                    $("#precioInt_4").html((response.precioInternacional - (response.precioInternacional * (descuentos[4] / 100))).toFixed(2) + " €");
                    $("#precioInt_0").html((response.precioInternacional - (response.precioInternacional * (descuentos[0] / 100))).toFixed(2) + " €");
                    $("#precioInt_1").html((response.precioInternacional - (response.precioInternacional * (descuentos[1] / 100))).toFixed(2) + " €");
                    $("#precioInt_2").html((response.precioInternacional - (response.precioInternacional * (descuentos[2] / 100))).toFixed(2) + " €");
                    //descuento internacional personalizado
                    let num = -1;
                    if (demoPlanes.codigoPlanCRM == "START") {
                        num = 0;
                    } else if (demoPlanes.codigoPlanCRM == "PROF") {
                        num = 1;
                    } else if (demoPlanes.codigoPlanCRM == "ENTER") {
                        num = 2;
                    }

                    $("#precioInt_" + num).html((response.precioInternacional - (response.precioInternacional * (descuentos[10] / 100))).toFixed(2) + " €");

                },
                dataType: 'json'
            });
        }
    </script>

</head>

<body>

    <div class="contenido">
        <div class="titulo_menu">Tu plan</div>
        <div class="xl" id="div_planes">

            <div style="float: left; width: 350px; font-size: 16px;padding-bottom: 5px;display: none;" id="planReal">
                <div id="selectorPlan" class="selectorPlan">
                    TU PLAN ACTUAL
                </div>
                <div class='mainContainerPlanDemo' style="padding-bottom: 15px;">
                    <div id="plan" style="float:left;">
                        <div style="float: left; width: 95%; margin-left: 5%; color:#FFF; text-align: left; font-weight: bold; font-size: 22px; padding-top: 10px; padding-bottom: 10px;margin-top: 5px;">
                            <span id="nombrePlan" style="float: left;width: 100%;color: #74D8F3">

                            </span>
                        </div>
                        <div class="borderBottom firstBox">
                            <div class="displayImport" id="importePlan" style='margin-top: 17px;height: calc(55px - 17px);color: #636365'>

                            </div>
                            <!-- <div id="descuentoPlan" style="font-size: 14px;margin-left: 5%;margin-top: 100px;">

                            </div> -->
                        </div>
                        <div style="float: left; height: auto; padding: 5px">
                            <div id="caracteristica1" class="textDescription">

                            </div>
                            <div id="caracteristica2" class="textDescription">

                            </div>
                            <div id="caracteristica3" class="textDescription">

                            </div>
                            <div id="caracteristica4" class="textDescription">

                            </div>
                            <div id="caracteristica5" class="textDescription">

                            </div>
                            <div id="caracteristica6" class="textDescription">

                            </div>
                            <div id="caracteristica7" class="textDescription">

                            </div>
                            <div id="caracteristica8" class="textDescription">

                            </div>
                            <div id="caracteristica9" class="textDescription">

                            </div>
                            <div id="caracteristica10" class="textDescription">

                            </div>
                            <div id="caracteristica11" class="textDescription">

                            </div>
                            <div id="caracteristica12" class="textDescription">

                            </div>
                        </div>

                        <div id="caracteristica331" style="float: left; width: calc(95% - 20px); margin-left: 2.5%;background-color: #fff; padding: 10px;text-align: left;font-weight: 900;padding-top: 15px;">&nbsp;</div>
                        <div id="caracteristica332" style="width: calc(100% - 10px); float: left;background-color: #fff; text-align: center;height: 100px;padding: 5px; padding-bottom: 38px;">
                            <!-- <span onclick="window.open('https://impackta.com/planes/')" style="cursor: pointer">+ Ver más funcionalidades</span> -->

                            <div style="float:left; text-align:left;margin-top: 40px;">
                                <ul>
                                    <li>
                                        <div>Nº total de usuarios:
                                            <span id="totalUsuarios">

                                            </span>
                                        </div>
                                    </li>
                                    <li>
                                        <div>Nº de usuarios gratis:
                                            <span id="usuariosGratis">

                                            </span>
                                        </div>
                                    </li>
                                    <li>
                                        <div>Precio por usuario:
                                            <span id="precioUsuario">

                                            </span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div style="float: left; width: 100%;display: none" id="planDemo">
                <div style="width: 100%;height: auto;position: relative;float: left;display: flex;flex-direction: row;flex-wrap: wrap;justify-content: space-evenly; align-items: flex-start;">
                    <!-- <div style="width: 305px;float: left;">
                        <div id="selectorPlan4" class="selectorPlan">
                            TU PLAN ACTUAL
                        </div>
                        <div class='mainContainerPlanDemo' id="planDemo4">
                            <div id="plan4" style="float:left;">
                                <div style="float: left; width: 95%; margin-left: 5%; color:#FFF; text-align: left; font-weight: bold; font-size: 22px; padding-top: 10px; padding-bottom: 10px;margin-top: 5px;">
                                    <span id="nombrePlan4" style="float: left;width: 100%;color: #74D8F3">

                                    </span>
                                </div>
                                <div class="borderBottom firstBox">
                                    <div class="displayImport" id="importePlan4" style='margin-top: 17px;height: calc(55px - 17px);'>

                                    </div>
                                    <p>
                                        &nbsp;
                                    </p>
                                </div>
                                <div style="float: left; height: 200px;margin-left: 10px;">
                                    <div id="caracteristica_01" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Impresión masiva de etiquetas</div>
                                    </div>
                                    <div id="caracteristica_02" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'> Agenda de direcciones habituales</div>
                                    </div>
                                    <div id="caracteristica_03" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Detalle diario del coste de envíos</div>
                                    </div>
                                </div>

                                <div id="caracteristica331" style="float: left; width: calc(95% - 20px); margin-left: 2.5%;background-color: #fff; padding: 10px;text-align: left;font-weight: 900;padding-top: 15px;">&nbsp;</div>
                                <div id="caracteristica332" style="width: 100%;float: left;background-color: #fff; text-align: center;height: 160px;padding-bottom: 38px;">
                                    &nbsp;
                                </div>
                                <div id="botones4" style="float: left; width: calc(95% - 20px); margin-left: 2.5%;background-color: #fff; padding: 10px;text-align: center; cursor: pointer;">
                                    <div id="boton40" class="buttonChange" onclick="updatePlan(4)">
                                        <img src="./img/go.svg" alt="flecha"> Cambia a este Plan
                                    </div>
                                    <div id="boton41" class="buttonSend" onclick="sendEmail(4)">
                                        Empieza ahora
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <div style="width: 305px;float: left;">
                        <div id="selectorPlan0" class="selectorPlan">
                            TU PLAN ACTUAL
                        </div>
                        <div class='mainContainerPlanDemo' id="planDemo0">
                            <div id="plan0" style="float:left;">
                                <div style="float: left; width: 95%; margin-left: 5%; text-align: left; font-weight: bold; font-size: 22px; padding-top: 10px; padding-bottom: 10px;margin-top: 5px;">
                                    <span id="nombrePlan0" style="float: left;width: 100%;color: #00BFF2">

                                    </span>
                                </div>
                                <div class="borderBottom firstBox" style="padding-bottom: 33px;">
                                    <div class="displayImport" id="importePlan0">

                                    </div>
                                    <p style="margin-left: 6%;">
                                        Paquete básico para envíos
                                    </p>
                                </div>
                                <div style="float: left; height: 350px;margin-left: 10px;">
                                    <div style="font-size: 18px;font-weight: 900;color: #29C1F0;text-align: center;margin-bottom: 10px;">Incluye:</div>
                                    <div id="caracteristica_01" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Descuentos en tarifas de envíos [+]</div>
                                    </div>
                                    <div id="caracteristica_02" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Panel de envíos</div>
                                    </div>
                                    <div id="caracteristica_03" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Desglose de costes de envío en tiempo real</div><br>
                                    </div>
                                    <div id="caracteristica_04" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Libreta de direcciones</div>
                                    </div>
                                    <div id="caracteristica_04" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Chat directo con gestor de impackta</div>
                                    </div>
                                    <div id="caracteristica_04" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Portal de aduanas</div>
                                    </div>
                                    <div id="caracteristica_04" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Hasta 2 usuarios</div>
                                    </div>
                                </div>

                                <!-- <div id="caracteristica07" style="float: left; width: calc(95% - 20px); margin-left: 2.5%;background-color: #fff; padding: 10px;text-align: left;font-weight: 900;padding-top: 15px;color: #0089AE">Plan de ahorro:</div> -->
                                <div id="caracteristica08" style="height: 160px;float: left; background-color: #fff;text-align: center;padding-bottom: 38px;">
                                    <!-- <ul style="text-align: left;">
                                        <li id="caracteristica_START_1" class="START_etereo textDescription" style="display:none;">
                                            <b>{{X1}}%</b> en paquetería nacional
                                        </li>
                                        <li id="caracteristica_START_2" class="START_etereo textDescription" style="display:none;">
                                            <b>{{X2}}%</b> en paquetería internacional
                                        </li>
                                        <li id="caracteristica01" class="START_fijo textDescription" style="display:none;">
                                            <b>8%</b> en la tarifa de envíos
                                        </li>
                                        <li class="textDescription">
                                            <b>60%</b> ahorro en packaging
                                        </li>
                                        <li class="textDescription">
                                            <b>25%</b> ahorro en tasa energética
                                        </li>
                                        <li class="textDescription">
                                            Cesión impresora de etiquetas
                                        </li>
                                        <li class="textDescription">
                                            Ampliación seguro básico gratuita
                                        </li>
                                    </ul> -->
                                </div>


                                <div id="botones0" style="float: left; width: calc(95% - 20px); margin-left: 2.5%;background-color: #fff; padding: 10px;text-align: center; cursor: pointer;">
                                    <div id="boton00" class="buttonChange" onclick="updatePlan(0)">
                                        <img src="./img/go.svg" alt="flecha"> Cambia a este Plan
                                    </div>
                                    <div id="boton01" class="buttonSend" onclick="sendEmail(0)">
                                        Empieza ahora
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="width: 305px;float: left;">
                        <div id="selectorPlan1" class="selectorPlan">
                            TU PLAN ACTUAL
                        </div>
                        <div class='mainContainerPlanDemo' id="planDemo1">
                            <div id="plan1" style="float:left;">
                                <div style="float: left; width: 95%; margin-left: 5%; color:#FFF; text-align: left; font-weight: bold; font-size: 22px; padding-top: 10px; padding-bottom: 10px;margin-top: 5px;">

                                    <span id="nombrePlan1" style="float: left;width: 100%;color: #00B3E3">

                                    </span>
                                </div>
                                <div class="borderBottom firstBox">
                                    <div class="displayImport" id="importePlan1">
                                    </div>
                                    <p style="margin-left: 6%;">
                                        Una gestión de envíos con el 100% de visibilidad y control
                                    </p>
                                </div>
                                <div style="float: left; height: 350px;margin-left: 10px;">
                                    <div style="font-size: 18px;font-weight: 900;color: #29C1F0;text-align: center;margin-bottom: 10px;">Lo incluido en el plan <br>STARTER, además de:</div>
                                    <div id="caracteristica13" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Descuentos en tarifas de envíos [++]</div>
                                    </div>
                                    <div id="caracteristica14" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Integración con ERP, ecommerce o marketplace</div><br>
                                    </div>
                                    <div id="caracteristica15" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Portal de devoluciones</div>
                                    </div>
                                    <div id="caracteristica15" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Emails y SMS de seguimiento con tu marca</div><br>
                                    </div>
                                    <div id="caracteristica15" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Usuarios ilimitados</div>
                                    </div>
                                </div>

                                <!-- <div id="caracteristica17" style="float: left; width: calc(95% - 20px); margin-left: 2.5%;background-color: #fff; padding: 10px;text-align: left;font-weight: 900;padding-top: 15px;color: #0089AE">Plan de ahorro:</div> -->
                                <div id="caracteristica18" style="height: 160px;float: left; background-color: #fff; text-align: center;padding-bottom: 38px;">
                                    <!-- <ul style="text-align: left;">
                                        <li id="caracteristica_PROF_1" class="PROF_etereo textDescription" style="display:none;">
                                            <b>{{X1}}%</b> en paquetería nacional
                                        </li>
                                        <li id="caracteristica_PROF_2" class="PROF_etereo textDescription" style="display:none;">
                                            <b>{{X2}}%</b> en paquetería internacional
                                        </li>
                                        <li id="caracteristica010" class="PROF_fijo textDescription" style="display:none;">
                                            <b>12%</b> en la tarifa de envíos
                                        </li>
                                        <li class="textDescription">
                                            <b>75%</b> ahorro en packaging
                                        </li>
                                        <li class="textDescription">
                                            <b>30%</b> ahorro en tasa energética
                                        </li>
                                        <li class="textDescription">
                                            Cesión impresora de etiquetas
                                        </li>
                                        <li class="textDescription">
                                            Ampliación seguro básico gratuita
                                        </li>
                                    </ul> -->
                                </div>

                                <div id="botones1" style="float: left; width: calc(95% - 20px); margin-left: 2.5%;background-color: #fff; padding: 10px;text-align: center;cursor:pointer;">
                                    <div id="boton10" class="buttonChange" onclick="updatePlan(1)">
                                        <img src="./img/go.svg" alt="flecha"> Cambia a este Plan
                                    </div>
                                    <div id="boton11" class="buttonSend" onclick="sendEmail(1)">
                                        Empieza ahora
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="width: 305px;float: left;">
                        <div id="selectorPlan2" class="selectorPlan">
                            TU PLAN ACTUAL
                        </div>
                        <div class='mainContainerPlanDemo' id="planDemo2">
                            <div id="plan2" style="float:left;">
                                <div style="float: left; width: 95%; margin-left: 5%; color:#FFF; text-align: left; font-weight: bold; font-size: 22px; padding-top: 10px; padding-bottom: 10px;margin-top: 5px;">
                                    <span id="nombrePlan2" style="float: left;width: 100%;color: #0194BB;">

                                    </span>
                                </div>
                                <div class="borderBottom firstBox">
                                    <div class="displayImport" id="importePlan2">
                                    </div>
                                    <p style="margin-left: 6%;">
                                        La experiencia de transporte a medida para tu empresa
                                    </p>
                                </div>
                                <div style="float: left; height: 350px;margin-left: 10px;">
                                    <div style="font-size: 18px;font-weight: 900;color: #29C1F0;text-align: center;margin-bottom: 10px;">Lo incluido en el plan ENTERPRISE, además de:</div>
                                    <div id="caracteristica22" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Estudio personalizado de tarifas y descuentos</div><br>
                                    </div>
                                    <div id="caracteristica23" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Funcionalidades y desarrollos IT a medida</div><br>
                                    </div>
                                    <div id="caracteristica24" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Asesoramiento premium de transporte</div><br>
                                    </div>
                                    <div id="caracteristica25" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Soporte técnico y consultoría estratégica</div><br>
                                    </div>
                                </div>

                                <!-- <div id="caracteristica27" style="float: left; width: calc(95% - 20px); margin-left: 2.5%;background-color: #fff; padding: 10px;text-align: left;font-weight: 900;padding-top: 15px;color: #0089AE">Plan de ahorro:</div> -->
                                <div id="caracteristica28" style="height: 160px;float: left; background-color: #fff;text-align: center;padding-bottom: 38px;">
                                    <!-- <ul style="text-align: left;">
                                        <li id="caracteristica_ENTER_1" class="ENTER_etereo textDescription" style="display:none;">
                                            <p>{{X1}}%</p> en paquetería nacional
                                        </li>
                                        <li id="caracteristica_ENTER_2" class="ENTER_etereo textDescription" style="display:none;">
                                            <p>{{X2}}%</p> en paquetería internacional
                                        </li>
                                        <li id="caracteristica21" class="ENTER_fijo textDescription" style="display:none;">
                                            <b>24%</b> en la tarifa de envíos
                                        </li>
                                        <li class="textDescription">
                                            <b>95%</b> ahorro en packaging
                                        </li>
                                        <li class="textDescription">
                                            <b>50%</b> ahorro en tasa energética
                                        </li>
                                        <li class="textDescription">
                                            Cesión impresora de etiquetas
                                        </li>
                                        <li class="textDescription">
                                            Ampliación seguro básico gratuita
                                        </li>
                                    </ul> -->
                                </div>
                                <div id="botones2" style="float: left; width: calc(95% - 20px); margin-left: 2.5%;background-color: #fff; padding: 10px;text-align: center; cursor:pointer">
                                    <div id="boton20" class="buttonChange" onclick="updatePlan(2)">
                                        <img src="./img/go.svg" alt="flecha"> Cambia a este Plan
                                    </div>
                                    <div id="boton21" class="buttonSend" onclick="sendEmail(2)">
                                        Empieza ahora
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div style="width: 305px;float: left;">
                        <div id="selectorPlan3" class="selectorPlan">
                            TU PLAN ACTUAL
                        </div>
                        <div class='mainContainerPlanDemo' id="planDemo3">
                            <div id="plan3" style="float:left;">
                                <div style="float: left; width: 95%; margin-left: 5%; color:#FFF; text-align: left; font-weight: bold; font-size: 22px; padding-top: 10px; padding-bottom: 10px;margin-top: 5px;">
                                    <span id="nombrePlan3" style="float: left;width: 100%; color: #0194BB">

                                    </span>
                                </div>
                                <div class="borderBottom firstBox">
                                    <div class="displayImport" id="importePlan3" style='margin-top: 17px; height: calc(55px - 17px);'>
                                    </div>
                                    <p style="margin-left: 6%">
                                        Todas las ventajas de impackta
                                    </p>
                                </div>
                                <div style="float: left; height: 200px;margin-left: 10px;">

                                    <div id="caracteristica30" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Lo incluido en el Plan Enterprise</div>
                                    </div>
                                    <div id="caracteristica33" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Estudio de descuentos y bonificaciones</div>
                                    </div>
                                    <div id="caracteristica30" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Funcionalidades y desarrollos IT a medida</div>
                                    </div>
                                    <div id="caracteristica30" class="textDescription" style="padding-bottom: 0;">
                                        <div class='containerImageCheck'><img src='./img/check.svg' alt='option' /></div>
                                        <div style='width: 100%;'>Acompañamiento integral de transporte</div>
                                    </div>
                                </div>

                                <div id="caracteristica31" style="float: left; width: calc(95% - 20px); margin-left: 2.5%;background-color: #fff; padding: 10px;text-align: left;font-weight: 900;padding-top: 15px;color: #0089AE">Plan de ahorro:</div>
                                <div id="caracteristica32" style="float: left;background-color: #fff; text-align: center;height: 160px;padding-bottom: 38px;">
                                    <ul style="text-align: left;">
                                        <li class="textDescription">
                                            Descuentos <b>100%</b> adaptados a tu empresa
                                        </li>
                                        <li class="textDescription">
                                            Cesión impresora de etiquetas
                                        </li>
                                        <li class="textDescription">
                                            Ampliación seguro básico gratuita
                                        </li>
                                    </ul>

                                </div>
                                <div id="botones3" style="float: left; width: calc(95% - 20px); margin-left: 2.5%;background-color: #fff; padding: 10px;text-align: center; cursor:pointer;">
                                    <div id="boton30" class="buttonChange" onclick="updatePlan(3)">
                                        <img src="./img/go.svg" alt="flecha"> Cambia a este Plan
                                    </div>
                                    <div id="boton31" class="buttonSend" onclick="sendEmail(3)">
                                        Empieza ahora
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
                <div style="float: right;margin-top: 15px;margin-right: 20px;">
                    <span>
                        *Todos los descuentos aplican hasta revisión de tarifas a final de año
                    </span>
                </div>
                <div style="width: 100%;margin-top: 50px;overflow: hidden;padding-top: 100px;">
                    <div class="titulo" style="display: flex;justify-content: flex-start;margin-bottom: 35px;">
                        Compara todas las funcionalidades
                    </div>
                </div>
                <div style="float: left; border: 1px solid #929497; border-radius: 12px;padding: 10px;margin-bottom: 50px;">
                    <div id="mainOps" style="width: 100%;height: auto;overflow: hidden;float: left;">
                        <div style="float: left;">
                            <div id="opciones" style="width:calc(100% - 20px);margin-top:10px;margin-left: 10px; float: left;">
                                <div style="width: 35%;font-size: 20px;font-weight: 650;float: left;">&nbsp;</div>
                                <div id="tituloTabla" style="width: 65%;font-weight: 900;text-transform: capitalize;margin-top: 5px;float: left;text-align: center;">
                                    <!-- <div id="selectorPlanInfo0_4" style='font-size: 20px; color:#74D8F3;float: left;width: 20%;'>
                                        <div>Essential</div>
                                    </div> -->
                                    <div id="selectorPlanInfo0_0" style='font-size: 20px; color:#00BFF2;float: left;width: 33%;'>
                                        <div>Starter</div>
                                    </div>
                                    <!-- <div id="selectorPlanInfo0_1" style='font-size: 20px; color:#00B3E3;float: left;width: 20%;'>
                                        <div>Professional</div>
                                    </div> -->
                                    <div id="selectorPlanInfo0_2" style='font-size: 20px; color:#0194BB;float: left;width: 33%;'>
                                        <div>Enterprise</div>
                                    </div>
                                    <div id="selectorPlanInfo0_3" style='font-size: 20px; color:#0194BB;float: left;width: 33%;'>
                                        <div>Enterprise plus</div>
                                    </div>
                                </div>
                            </div>

                            <div style="width: calc(100% - 20px);margin-top: 5px;border-bottom: 1px solid rgba(0,0,0, 0.1);padding: 10px;float: left;text-align: center;">
                                <div style="width: 35%; float: left;text-align: left;">Descuento en las tarifas de envío</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;"><img src='./img/plus_icon.png' alt='option' height="15px" /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/plus_icon.png' alt='option' height="15px" /><img src='./img/plus_icon.png' alt='option' height="15px" /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/plus_icon.png' alt='option' height="15px" /><img src='./img/plus_icon.png' alt='option' height="15px" /><img src='./img/plus_icon.png' alt='option' height="15px" /></div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%;; float: left;text-align: left;">Panel de envíos</div>
                                <div style="float: left;width: 65%;">
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%;; float: left;text-align: left;">Desglose de costes de envío en tiempo real</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%;; float: left;text-align: left;">Libreta de direcciones</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%; float: left;text-align: left;">Chat directo con tu gestor de impackta</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%; float: left;text-align: left;">Portal de aduanas</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%; float: left;text-align: left;">Usuarios</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;">Máx. 2</div>
                                    <div style="float: left;width: 33%;">Ilimitados</div>
                                    <div style="float: left;width: 33%;">Ilimitados</div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%; float: left;text-align: left;">Integración ERP, ecommerce y marketplace</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;">&nbsp;</div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%; float: left;text-align: left;">Portal de devoluciones</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;">&nbsp;</div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%; float: left;text-align: left;">Emails y SMS de seguimiento con tu marca</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;">&nbsp;</div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>

                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%; float: left;text-align: left;">Estudio personalizado de tarifas y descuentos</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;">&nbsp;</div>
                                    <div style="float: left;width: 33%;">&nbsp;</div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%; float: left;text-align: left;">Funcionalidades y desarrollos IT a medida</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;">&nbsp;</div>
                                    <div style="float: left;width: 33%;">&nbsp;</div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%; float: left;text-align: left;">Asesoramiento premium de transporte</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;">&nbsp;</div>
                                    <div style="float: left;width: 33%;">&nbsp;</div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>
                            <div style="width: calc(100% - 20px);;margin-top: 5px;padding: 10px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1);float: left;text-align: center;">
                                <div style="width: 35%; float: left;text-align: left;">Soporte técnico y consultoría estratégica</div>
                                <div style="width: 65%; float: left;">
                                    <div style="float: left;width: 33%;">&nbsp;</div>
                                    <div style="float: left;width: 33%;">&nbsp;</div>
                                    <div style="float: left;width: 33%;"><img src='./img/check.svg' alt='option' /></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div id="vermas1" onclick='despliegaOpciones("vermas1", "mainOps")' style="display: flex; width: 100%; justify-content: center;color: #929497; font-weight: 650; font-size: 20px; cursor: pointer;margin-bottom:10px;margin-top: 10px; float:left">+ Ver más</div> -->

                </div>



                <!-- <div style="float: left; border: 1px solid #929497; border-radius: 12px;padding: 10px;margin-bottom: 50px;">
                    <div id="mainOps1" style="width: 100%;height: 175px;overflow: hidden;float: left;">
                        <div style="float: left;width: 100%;">
                            <div id="opciones" style="width:calc(100% - 20px);margin-top:10px;margin-left: 10px; float: left;">
                                <div style="width: 35%;font-size: 20px;font-weight: 650;float: left;">Envíos</div>
                                <div id="tituloTabla" style="width: 65%;float: left;font-weight: 900;text-transform: capitalize;margin-top: 5px;text-align: center;">
                                    <div id="selectorPlanInfo1_4" style='font-size: 20px; color:#74D8F3;float: left;width: 20%;'>
                                        <div>Essential</div>
                                    </div>
                                    <div id="selectorPlanInfo1_0" style='font-size: 20px; color:#00BFF2;float: left;width: 20%;'>
                                        <div>Starter</div>
                                    </div>
                                    <div id="selectorPlanInfo1_1" style='font-size: 20px; color:#00B3E3;float: left;width: 20%;'>
                                        <div>Professional</div>
                                    </div>
                                    <div id="selectorPlanInfo1_2" style='font-size: 20px; color:#0194BB;float: left;width: 20%;'>
                                        <div>Enterprise</div>
                                    </div>
                                    <div id="selectorPlanInfo1_3" style='font-size: 20px; color:#0194BB;float: left;width: 20%;'>
                                        <div>Enterprise plus</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="width: calc(100% - 20px);;margin-top: 5px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1); padding: 10px;text-align: center;">
                            <div style="width: 35%;float: left;text-align: left;">Impresión masiva y automática conectada a tu ERP</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);;margin-top: 5px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1); padding: 10px;text-align: center;">
                            <div style="width: 35%;float: left;text-align: left;">Agenda inteligente de direcciones habituales</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);;margin-top: 5px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1); padding: 10px;text-align: center;">
                            <div style="width: 35%;float: left;text-align: left;">Comunicación del seguimiento a tus clientes con tu marca</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);;margin-top: 5px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1); padding: 10px;text-align: center;">
                            <div style="width: 35%;float: left;text-align: left;">POD disponible al momento de la entrega</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1); padding: 10px;text-align: center;">
                            <div style="width: 35%;float: left;text-align: left;">Centro de ayuda</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);;margin-top: 5px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1); padding: 10px;text-align: center;">
                            <div style="width: 35%;float: left;text-align: left;">Múltiples centros de salida de mercancía</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);;margin-top: 5px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1); padding: 10px;text-align: center;">
                            <div style="width: 35%;float: left;text-align: left;">Múltiples usuarios con control de permisos y roles</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1); padding: 10px;text-align: center;">
                            <div style="width: 35%;float: left;text-align: left;">Portal de devoluciones para tus clientes</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1); padding: 10px;text-align: center;">
                            <div style="width: 35%;float: left;text-align: left;">Reglas de envío </div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);;margin-top: 5px;float: left;border-bottom: 1px solid rgba(0,0,0, 0.1); padding: 10px;text-align: center;">
                            <div style="width: 35%;float: left;text-align: left;">Panel de llegadas desde otras delegaciones</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                    </div>
                    <div id="vermas2" onclick='despliegaOpciones("vermas2", "mainOps1")' style="display: flex; width: 100%; justify-content: center;color: #929497; font-weight: 650; font-size: 20px; cursor: pointer;margin-bottom:10px;margin-top: 10px; float:left">+ Ver más</div>
                </div> -->



                <!-- <div style="float: left; border: 1px solid #929497; border-radius: 12px;padding: 10px;margin-bottom: 50px;">
                    <div id="mainOps2" style="width: 100%;height: 175px;overflow: hidden;float:left">
                        <div style="float: left;width: 100%;">
                            <div id="opciones" style="width:calc(100% - 20px);margin-top:10px;margin-left: 10px; float: left;">
                                <div style="width: 35%;font-size: 20px;font-weight: 650;float: left;">Personas</div>
                                <div id="tituloTabla" style="width: 65%;float: left;font-weight: 900;text-transform: capitalize;margin-top: 5px; float: left;text-align: center;">
                                    <div id="selectorPlanInfo2_4" style='font-size: 20px; color:#74D8F3;float: left;width: 20%;'>
                                        <div>Essential</div>
                                    </div>
                                    <div id="selectorPlanInfo2_0" style='font-size: 20px; color:#00BFF2;float: left;width: 20%;'>
                                        <div>Starter</div>
                                    </div>
                                    <div id="selectorPlanInfo2_1" style='font-size: 20px; color:#00B3E3;float: left;width: 20%;'>
                                        <div>Professional</div>
                                    </div>
                                    <div id="selectorPlanInfo2_2" style='font-size: 20px; color:#0194BB;float: left;width: 20%;'>
                                        <div>Enterprise</div>
                                    </div>
                                    <div id="selectorPlanInfo2_3" style='font-size: 20px; color:#0194BB;float: left;width: 20%;'>
                                        <div>Enterprise plus</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Contacto directo con el mensajero de recogida</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Chat directo y prioritario con tu gestor</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Gestor de incidencias asignado a tu cuenta</div>
                            <div style="width: 65%;float: left;">
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Gestor de experiencía de éxito</div>
                            <div style="float: left;width: 65%;">
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Técnico IT para soporte y consultoria</div>
                            <div style="float: left;width: 65%;">
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Asesor de operaciones</div>
                            <div style="float: left;width: 65%;">
                                <div style="float: left;width: 20%;">&nbsp;</div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left;width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                    </div>
                    <div id="vermas3" onclick='despliegaOpciones("vermas3", "mainOps2")' style="display: flex; width: 100%; justify-content: center;color: #929497; font-weight: 650; font-size: 20px; cursor: pointer;margin-bottom:10px;margin-top: 10px;  float:left">+ Ver más</div>
                </div> -->

                <!-- <div style="float: left; border: 1px solid #929497; border-radius: 12px;padding: 10px;margin-bottom: 50px;">
                    <div id="mainOps3" style="width: 100%;height: 175px;overflow: hidden;float: left;">
                        <div style="float: left;width: 100%;">
                            <div id="opciones" style="width:calc(100% - 20px);margin-top:10px;margin-left: 10px; float: left;">
                                <div style="width: 35%;font-size: 20px;font-weight: 650;float: left;">Control de gasto</div>
                                <div id="tituloTabla" style="float: left;width: 65%;font-weight: 900;text-transform: capitalize;margin-top: 5px;text-align: center;">
                                    <div id="selectorPlanInfo3_4" style='font-size: 20px; color:#74D8F3;float: left; width: 20%;'>
                                        <div>Essential</div>
                                    </div>
                                    <div id="selectorPlanInfo3_0" style='font-size: 20px; color:#00BFF2;float: left; width: 20%;'>
                                        <div>Starter</div>
                                    </div>
                                    <div id="selectorPlanInfo3_1" style='font-size: 20px; color:#00B3E3;float: left; width: 20%;'>
                                        <div>Professional</div>
                                    </div>
                                    <div id="selectorPlanInfo3_2" style='font-size: 20px; color:#0194BB;float: left; width: 20%;'>
                                        <div>Enterprise</div>
                                    </div>
                                    <div id="selectorPlanInfo3_3" style='font-size: 20px; color:#0194BB;float: left; width: 20%;'>
                                        <div>Enterprise plus</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Detalle del coste de cada envío exportable</div>
                            <div style="float: left;width: 65%;">
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Coste provisional de tus envíos al día</div>
                            <div style="float: left;width: 65%;">
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Herramienta para la tramitación y seguimiento del seguro</div>
                            <div style="float: left;width: 65%;">
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Calculadora de presupuestos</div>
                            <div style="float: left;width: 65%;">
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Facturas por departamentos o centros de coste</div>
                            <div style="float: left;width: 65%;">
                                <div style="float: left; width: 20%;">&nbsp;</div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px);margin-top: 5px;float: left; padding: 10px;border-bottom: 1px solid rgba(0,0,0, 0.1);text-align: center;">
                            <div style="width: 35%;;float: left;text-align: left;">Informes de calidad mensuales e históricos</div>
                            <div style="float: left;width: 65%;">
                                <div style="float: left; width: 20%;">&nbsp;</div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                                <div style="float: left; width: 20%;"><img src='./img/check.svg' alt='option' /></div>
                            </div>
                        </div>
                    </div>
                    <div id="vermas4" onclick='despliegaOpciones("vermas4", "mainOps3")' style="display: flex; width: 100%; justify-content: center;color: #929497; font-weight: 650; font-size: 20px; cursor: pointer;margin-bottom:10px;margin-top: 10px; float:left">+ Ver más</div>
                </div> -->

                <!-- <div id="mainShipmen" style="width: 100%;margin-top: 50px;">
                    <div class="titulo" style="display: flex;justify-content: flex-start;">
                        Empieza a ahorrar en cada envío con tu Plan
                    </div>
                </div> -->
                <!-- <div id="mainShipment" style="width: 100%;margin-top: 35px;overflow: hidden;float: left;">
                    <div style="padding: 25px; border: 1px solid #929497; border-radius: 12px;float: left;">
                        <div id="opciones" style="width: calc(100% - 20px);justify-content: center;padding-bottom: 5px;float: left;">
                            <div style="width: 35%;font-size: 20px; font-weight: 650;float: left;">Descuentos</div>
                            <div id="tituloTabla" style="width: 65%;font-weight: 900;text-transform: capitalize;float: left;text-align: center;">
                                <div id="selectorPlanInfo4_4" style="font-size: 20px; color: #74D8F3; float: left;width: 20%; ">
                                    <div>Essential</div>
                                </div>
                                <div id="selectorPlanInfo4_0" style="font-size: 20px; color: #00BFF2; float: left; width: 20%;">
                                    <div>Starter</div>
                                </div>
                                <div id="selectorPlanInfo4_1" style="font-size: 20px; color: #00B3E3; float: left; width: 20%;">
                                    <div>Professional</div>
                                </div>
                                <div id="selectorPlanInfo4_2" style="font-size: 20px; color: #0194BB; float: left; width: 20%;">
                                    <div>Enterprise</div>
                                </div>
                                <div id="selectorPlanInfo4_3" style="font-size: 20px; color: #0194BB; float: left; width: 20%;">
                                    <div>Enterprise plus</div>
                                </div>
                            </div>
                        </div>

                        <div style="width: calc(100% - 20px); margin-top: 15px;float: left;border-bottom: 1px solid rgba(0,0,0,0.1);padding-bottom: 20px;float: left;">
                            <div style="width: 35%;float:left; margin-top: 5px;"><img src="./img/GLS logo.svg" alt="logo" height="15px" style="margin-right: 20px;"> Economy 1 kg Peninsular</div>
                            <div style="width: 65%;float: left;font-size: 20px;">
                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precio48_4"></div>
                                    <div id="descuentoGLS41" class="descuento_ESSENT descuentoGLS4" style="font-size: 12px;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>

                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precio48_0"></div>
                                    <div id="descuentoGLS42" class="descuento_START descuentoGLS0" style="font-size: 12px;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>
                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precio48_1"></div>
                                    <div id="descuentoGLS43" class="descuento_PROF descuentoGLS1" style="font-size: 12px;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>

                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precio48_2"></div>
                                    <div id="descuentoGLS44" class="descuento_ENTER descuentoGLS2" style="font-size: 12px;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>
                                <div style="float: left;width: 20%;text-align: center;">Personalizado</div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px); margin-top: 15px;float: left;border-bottom: 1px solid rgba(0,0,0,0.1);padding-bottom: 20px;">
                            <div style="width: 35%;float: left; margin-top: 5px;"><img src="./img/GLS logo.svg" alt="logo" height="15px" style="margin-right: 20px;"> 24 horas 1 kg Peninsular</div>
                            <div style="width: 65%;float: left;font-size: 20px;">
                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precio24_4"></div>
                                    <div id="descuentoGLS45" class="descuento_ESSENT descuentoGLS4" style="font-size: 12px;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>
                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precio24_0"></div>
                                    <div id="descuentoGLS46" class="descuento_START descuentoGLS0" style="font-size: 12px;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>
                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precio24_1"></div>
                                    <div id="descuentoGLS47" class="descuento_PROF descuentoGLS1" style="font-size: 12px;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>
                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precio24_2"></div>
                                    <div id="descuentoGLS48" class="descuento_ENTER descuentoGLS2" style="font-size: 12px;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>
                                <div style="float: left;width: 20%;text-align: center;">Personalizado</div>
                            </div>
                        </div>
                        <div style="width: calc(100% - 20px); margin-top: 15px;float: left;padding-bottom: 10px;">
                            <div style="width: 35%;float: left; margin-top: 5px;"><img src="./img/GLS logo.svg" alt="logo" height="15px" style="margin-right: 20px;"> Euro parcel 3 kg Alemania</div>
                            <div style="width: 65%;float: left;font-size: 20px;">
                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precioInt_4"></div>
                                    <div id="descuentoGLS49" class="descuento_ESSENT descuentoGLS4 internacional" style="font-size: 12px;;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>
                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precioInt_0"></div>
                                    <div id="descuentoGLS50" class="descuento_START descuentoGLS0 internacional" style="font-size: 12px;;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>
                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precioInt_1"></div>
                                    <div id="descuentoGLS51" class="descuento_PROF descuentoGLS1 internacional" style="font-size: 12px;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>
                                <div style="float: left;width: 20%;text-align: center;">
                                    <div id="precioInt_2"></div>
                                    <div id="descuentoGLS52" class="descuento_ENTER descuentoGLS2 internacional" style="font-size: 12px;margin-left: 0px;font-weight: 400;color: #29C1F0;"></div>
                                </div>
                                <div style="float: left;width: 20%;text-align: center;">Personalizado</div>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>


    <?php include 'footer.php'; ?>
</body>

</html>