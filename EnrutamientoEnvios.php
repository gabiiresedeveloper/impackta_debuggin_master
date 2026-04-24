<?php

require_once 'connect.php';

class Enrutamiento {

    //propiedades de la clase
    //para almacenar los resultados
    private $array_globales_envio = array();
    private $array_globales_recogida = array();
    private $array_cliente_envio = array();
    private $array_cliente_recogida = array();
    private $array_envio = array();
    private $array_recogida = array();
    private $ruta_preferida;
    //Para el codigo de cliente.
    private $cliente = "";
    //para el retonrno de info.
    private $globales = "1";
    private $propias = "0";
    private $standar = "1";
    private $ruta = "0";
    //aqui se almacenara el resultado cuando se crea.
    private $resultado = array();

    /**
     * captura los enrrutamientos que tenga el cliente o globales.
     * $cliente --> para indicar el codigo de cliente, default en blanco.
     * $tipo --> para indicar que tipo de enrutamiento se van a querer capturar. E --> envio, R-->recogida ó D-->ambos.
     * El resto de variables indican si se capturanran los resultados o no. 
     */
    public function __construct($cliente = "0000", $tipo = "D", $globales = "1", $propias = "0", $standar = "1", $ruta = "0") {
        global $link;

        $this->globales = $globales;
        $this->cliente = $cliente;
        $this->propias = $propias;
        $this->standar = $standar;
        $this->ruta = $ruta;

        $envio = array();
        $recogida = array();

        //Envio GLOBAL
        if ($this->globales === 1 && ($tipo == "D" || $tipo == "E")) {
            $this->array_globales_envio = array();
            $consulta = "SELECT 
            `prioridad`,
            `idProvincia`,
            `idPoblacion`,
            `idServicio`,
            `idRuta`,
            `pesoDesde`,
            `pesoHasta`,
            `portesDebidos`,
            `retorno`,
            `sabado`,
            `albaranCliente`,
            `reembolso`,
            `gestionOrigen`,
            `gestionDestino`
           FROM 
            `enrutamientosglobales` 
            ORDER BY prioridad DESC; ";

            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $prioridad = $pos['prioridad'];
                $envio['GLOBALES'][$prioridad] = $pos;
                //array_push($this->array_globales_envio, $prioridad);
                $this->array_globales_envio[$prioridad] = $pos;
            }
        }

        //Envio tipo CLIENTE
        if ($this->propias === 1 && $this->cliente != "0000" && ($tipo == "D" || $tipo == "E")) {
            $consulta = "SELECT 
            `idCliente`,
            `prioridad`,
            `idProvincia`,
            `idServicio`,
            `idPoblacion`,
            `idRuta`,
            `pesoDesde`,
            `pesoHasta`,
            `direccionHabitual`,
            `referencia`,
            `departamento`
          FROM 
            `clientescanalizaciones`
            WHERE idcliente = '$this->cliente'
            ORDER BY prioridad DESC;";

            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $prioridad = $pos['prioridad'];
                $envio['PROPIAS'][$prioridad] = $pos;
                //array_push($this->array_cliente_envio, $prioridad);
                $this->array_cliente_envio[$prioridad] = $pos;
            }
        }

        //Envio standar
        if ($this->standar === 1 && ($tipo == "D" || $tipo == "E")) {
            $consulta = "SELECT 
            `prioridad`,
            `idProvincia`,
            `idPoblacion`,
            `idServicio`,
            `idRuta`,
            `pesoDesde`,
            `pesoHasta`,
            `portesDebidos`,
            `retorno`,
            `sabado`,
            `albaranCliente`,
            `reembolso`,
            `gestionOrigen`,
            `gestionDestino`
          FROM 
            `enrutamientos`
            ORDER BY prioridad DESC;";
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $prioridad = $pos['prioridad'];
                $envio['STANDAR'][$prioridad] = $pos;
                //array_push($this->array_envio, $prioridad);
                $this->array_envio[$prioridad] = $pos;
            }
        }

        //Recogida GLOBAL
        if ($this->globales === 1 && ($tipo == "D" || $tipo == "R")) {
            $consulta = "SELECT 
            `prioridad`,
            `idProvincia`,
            `idPoblacion`,
            `idServicio`,
            `idRuta`,
            `pesoDesde`,
            `pesoHasta`,
            `portesDebidos`,
            `retorno`,
            `sabado`,
            `albaranCliente`,
            `reembolso`,
            `gestionOrigen`,
            `gestionDestino`
           FROM 
            `recogidasenrutamientosglobales` 
            ORDER BY prioridad DESC; ";

            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $prioridad = $pos['prioridad'];
                $recogida['GLOBALES'][$prioridad] = $pos;
                //array_push($this->array_globales_recogida, $prioridad);
                $this->array_globales_recogida[$prioridad] = $pos;
            }
        }

        //Recogida tipo CLIENTE
        if ($this->propias === 1 && $this->cliente != "0000" && ($tipo == "D" || $tipo == "R")) {
            $consulta = "SELECT 
            `idCliente`,
            `prioridad`,
            `idProvincia`,
            `idServicio`,
            `idPoblacion`,
            `idRuta`,
            `pesoDesde`,
            `pesoHasta`,
            `direccionHabitual`,
            `referencia`,
            `departamento`
          FROM 
            `recogidasclientescanalizaciones`
            WHERE idcliente = '$this->cliente'
            ORDER BY prioridad DESC;";

            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $prioridad = $pos['prioridad'];
                $recogida['PROPIAS'][$prioridad] = $pos;
                //array_push($this->array_cliente_recogida, $prioridad);
                $this->array_cliente_recogida[$prioridad] = $pos;
            }
        }

        //Recogida standar
        if ($this->standar === 1 && ($tipo == "D" || $tipo == "R")) {
            $consulta = "SELECT 
            `prioridad`,
            `idProvincia`,
            `idPoblacion`,
            `idServicio`,
            `idRuta`,
            `pesoDesde`,
            `pesoHasta`,
            `portesDebidos`,
            `retorno`,
            `sabado`,
            `albaranCliente`,
            `reembolso`,
            `gestionOrigen`,
            `gestionDestino`
          FROM 
            `recogidasenrutamientos`
            ORDER BY prioridad DESC;";
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $prioridad = $pos['prioridad'];
                $recogida['STANDAR'][$prioridad] = $pos;
                //array_push($this->array_recogida, $prioridad);
                $this->array_recogida[$prioridad] = $pos;
            }
        }

        //ruta preferida
        if ($this->ruta === 1 && $this->cliente != "0000") {
            $consulta = "SELECT 
            `rutapreferida`
          FROM 
            `clientes`
            WHERE idcliente = '$this->cliente';";
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $envio['RUTA'] = $pos[0];
                $this->ruta_preferida = $pos[0];
            }
        }

        $this->resultado = [$envio, $recogida];
    }

    /**
     * Devuelve el resultado que se genero cuando de crea el objeto.
     */
    public function dameResultado() {
        return json_encode($this->resultado);
    }

    /**
     * Devuelve el resultado.
     */
    public function dameGlobalesEnvio() {
        return json_encode($this->array_globales_envio);
    }

    /**
     * Devuelve el resultado.
     */
    function dameGlobalesRecogida() {
        return json_encode($this->array_globales_recogida);
    }

    /**
     * Devuelve el resultado.
     */
    function damePropiasEnvio() {
        return json_encode($this->array_cliente_envio);
    }

    /**
     * Devuelve el resultado.
     */
    function damePropiasRecogida() {
        return json_encode($this->array_cliente_recogida);
    }

    /**
     * Devuelve el resultado.
     */
    function dameStandarEnvio() {
        return json_encode($this->array_envio);
    }

    /**
     * Devuelve el resultado.
     */
    function dameStandarRecogida() {
        return json_encode($this->array_recogida);
    }

    /**
     * Devuelve el resultado.
     */
    function dameRutaPreferida() {
        return json_encode($this->ruta_preferida);
    }

    function dameTodoEnvio() {
        global $envio;
        return json_encode($envio);
    }

    function dameTodoRecogida() {
        global $recogida;
        return json_encode($recogida);
    }

    //funcion que enrruta. E envio, R recogida
    function enrutar($arg_tipo = "E") {
        $resultado = array();
        global $valores;
        global $resultadoRuta;
        $succes = false;
        //buscamos en envios
        if (strtoupper($arg_tipo) == "E") {
            //buscamos en las globales.
            if ($this->comparar($this->array_globales_envio, $valores, 1)) {
                $resultado = array("tipo" => "global",
                    "ruta" => $resultadoRuta);
                $succes = true;
            }
            //las propias
            if (!$succes) {
                if ($this->comparar($this->array_cliente_envio, $valores, 2)) {
                    $resultado = array("tipo" => "cliente",
                        "ruta" => $resultadoRuta);
                    $succes = true;
                }
            }
            //la rutapreferida
            if (!$succes) {
                if ($this->comparar($this->ruta_preferida, $valores, 10)) {
                    $resultado = array("tipo" => "preferida",
                        "ruta" => $resultadoRuta);
                    $succes = true;
                }
            }
            //las standar
            if (!$succes) {
                if ($this->comparar($this->array_envio, $valores, 1)) {
                    $resultado = array("tipo" => "standar",
                        "ruta" => $resultadoRuta);
                    $succes = true;
                }
            }
            //buscamos en recogidas
        } else if (strtoupper($arg_tipo) == "R") {
            if ($this->comparar($this->array_globales_recogida, $valores, 1)) {
                $resultado = array("tipo" => "global",
                    "ruta" => $resultadoRuta);
                $succes = true;
            }
            //las propias
            if (!$succes) {
                if ($this->comparar($this->array_cliente_recogida, $valores, 2)) {
                    $resultado = array("tipo" => "cliente",
                        "ruta" => $resultadoRuta);
                    $succes = true;
                }
            }
            //la rutapreferida
            if (!$succes) {
                if ($this->comparar($this->ruta_preferida, $valores, 10)) {
                    $resultado = array("tipo" => "preferida",
                        "ruta" => $resultadoRuta);
                    $succes = true;
                }
            }
            //las standar
            if (!$succes) {
                if ($this->comparar($this->array_recogida, $valores, 1)) {
                    $resultado = array("tipo" => "standar",
                        "ruta" => $resultadoRuta);
                    $succes = true;
                }
            }
        }
        if (!$succes) {
            return false;
        } else {
            return $resultado;
        }
    }

    //pasados los valores se crea el array conveniente para poder enrrutar correctamente.
    function crearValoresExtra(
    $arg_dirHab = "", $arg_albranCliente = 0, $arg_gestionOrigen = 0, $arg_gestionDestino = 0, $arg_cp = "", $arg_provincia = "", $arg_servicio = "", $arg_peso = 0, $arg_retorno = 0, $arg_sabado = 0, $arg_reembolso = 0, $arg_portes = 0, $arg_departamento = 0, $arg_referencia = "", $arg_direccionHabitual = "", $arg_cliente = "") {
        global $valores;
        $valores = array(
            "direccionHabitual" => $arg_dirHab,
            "albaranCliente" => $arg_albranCliente,
            "gestionOrigen" => $arg_gestionOrigen,
            "gestionDestino" => $arg_gestionDestino,
            "codigoPostal" => $arg_cp,
            "provincia" => $arg_provincia,
            "servicio" => $arg_servicio,
            "peso" => $arg_peso,
            "retorno" => $arg_retorno,
            "sabado" => $arg_sabado,
            "reembolso" => $arg_reembolso,
            "portes" => $arg_portes,
            "departamento" => $arg_departamento,
            "referencia" => $arg_referencia,
            "direccionHabitual" => $arg_direccionHabitual,
            "cliente" => $arg_cliente
        );
    }

    //compara el array maesto con prueba, y devuelve un resultado de ruta o false.
    function comparar($arg_maestro, $arg_prueba, $tipo) {
        global $resultadoRuta;
        for ($i = 0; $i < count($arg_maestro); $i++) {
            
            if ($tipo == 1) {
                if (empty($arg_maestro[$i]["idProvinvcia"])){
                    $arg_maestro[$i]["idProvinvcia"]=0;
                }
                if (empty($arg_prueba["provincia"])){
                    $arg_prueba["provincia"]=0;
                }
                if (empty($arg_maestro[$i]["idPoblacion"])){
                    $arg_maestro[$i]["idPoblacion"]=0;
                }
                if (empty($arg_prueba["codigoPostal"])){
                    $arg_prueba["codigoPostal"]=0;
                }
                if (empty($arg_maestro[$i]["idServicio"])){
                    $arg_maestro[$i]["idServicio"]=0;
                }
                if (empty($arg_prueba["servicio"])){
                    $arg_prueba["servicio"]=0;
                }
                if (empty($arg_maestro[$i]["pesoDesde"])){
                    $arg_maestro[$i]["pesoDesde"]=0;
                }
                if (empty($arg_maestro[$i]["pesoHasta"])){
                    $arg_maestro[$i]["pesoHasta"]=0;
                }
                if (empty($arg_prueba["peso"])){
                    $arg_prueba["peso"]=0;
                }
                if (empty($arg_maestro[$i]["portesDebidos"])){
                    $arg_maestro[$i]["portesDebidos"]=0;
                }
                if (empty($arg_prueba["portes"])){
                    $arg_prueba["portes"]=0;
                }
                if (empty($arg_maestro[$i]["retorno"])){
                    $arg_maestro[$i]["retorno"]=0;
                }
                if (empty($arg_prueba["retorno"])){
                    $arg_prueba["retorno"]=0;
                }
                if (empty($arg_maestro[$i]["sabado"])){
                    $arg_maestro[$i]["sabado"]=0;
                }
                if (empty($arg_prueba["sabado"])){
                    $arg_prueba["sabado"]=0;
                }
                if (empty($arg_maestro[$i]["albaranCliente"])){
                    $arg_maestro[$i]["albaranCliente"]=0;
                }
                if (empty($arg_prueba["albaranCliente"])){
                    $arg_prueba["albaranCliente"]=0;
                }  
                if (empty($arg_maestro[$i]["reembolso"])){
                    $arg_maestro[$i]["reembolso"]=0;
                }
                if (empty($arg_prueba["reembolso"])){
                    $arg_prueba["reembolso"]=0;
                }
                if (empty($arg_prueba["gestionDestino"])){
                    $arg_prueba["gestionDestino"]=0;
                }
                if (empty($arg_maestro[$i]["gestionOrigen"])){
                    $arg_maestro[$i]["gestionOrigen"]=0;
                }
                if (empty($arg_prueba["gestionOrigen"])){
                    $arg_prueba["gestionOrigen"]=0;
                }
                if (empty($arg_maestro[$i]["gestionDestino"])){
                    $arg_maestro[$i]["gestionDestino"]=0;
                }
                
                if ($arg_maestro[$i]["idProvinvcia"] === $arg_prueba["provincia"] &&
                        $arg_maestro[$i]["idPoblacion"] === $arg_prueba["codigoPostal"] &&
                        $arg_maestro[$i]["idServicio"] === $arg_prueba["servicio"] &&
                        $arg_maestro[$i]["pesoDesde"] <= $arg_prueba["peso"] &&
                        $arg_maestro[$i]["pesoHasta"] >= $arg_prueba["peso"] &&
                        $arg_maestro[$i]["portesDebidos"] == $arg_prueba["portes"] &&
                        $arg_maestro[$i]["retorno"] === $arg_prueba["retorno"] &&
                        $arg_maestro[$i]["sabado"] === $arg_prueba["sabado"] &&
                        $arg_maestro[$i]["albaranCliente"] === $arg_prueba["albaranCliente"] &&
                        $arg_maestro[$i]["reembolso"] === $arg_prueba["reembolso"] &&
                        $arg_maestro[$i]["gestionOrigen"] === $arg_prueba["gestionOrigen"] &&
                        $arg_maestro[$i]["gestionDestino"] === $arg_prueba["gestionDestino"]) {
                    $resultadoRuta = $arg_maestro[$i]["idRuta"];
                    return true;
                }
            } else if ($tipo == 2) {
                if (empty($arg_maestro[$i]["idProvinvcia"])){
                    $arg_maestro[$i]["idProvinvcia"]=0;
                }
                if (empty($arg_prueba["provincia"])){
                    $arg_prueba["provincia"]=0;
                }
                if (empty($arg_maestro[$i]["idPoblacion"])){
                    $arg_maestro[$i]["idPoblacion"]=0;
                }
                if (empty($arg_prueba["codigoPostal"])){
                    $arg_prueba["codigoPostal"]=0;
                }
                if (empty($arg_maestro[$i]["idServicio"])){
                    $arg_maestro[$i]["idServicio"]=0;
                }
                if (empty($arg_prueba["servicio"])){
                    $arg_prueba["servicio"]=0;
                }
                if (empty($arg_maestro[$i]["pesoDesde"])){
                    $arg_maestro[$i]["pesoDesde"]=0;
                }
                if (empty($arg_maestro[$i]["pesoHasta"])){
                    $arg_maestro[$i]["pesoHasta"]=0;
                }
                if (empty($arg_prueba["peso"])){
                    $arg_prueba["peso"]=0;
                }
               
                if ($arg_maestro[$i]["idProvinvcia"] === $arg_prueba["provincia"] &&
                        $arg_maestro[$i]["idPoblacion"] === $arg_prueba["codigoPostal"] &&
                        $arg_maestro[$i]["idServicio"] === $arg_prueba["servicio"] &&
                        $arg_maestro[$i]["pesoDesde"] <= $arg_prueba["peso"] &&
                        $arg_maestro[$i]["pesoHasta"] >= $arg_prueba["peso"] &&
                        $arg_maestro[$i]["idCliente"] == $arg_prueba["cliente"]) {
                    $resultadoRuta = $arg_maestro[$i]["idRuta"];
                    return true;
                }
            } else if ($tipo == 10) {
                $resultadoRuta = $arg_maestro;
                return true;
            }
        }
    }

}
