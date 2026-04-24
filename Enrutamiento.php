<?php

//require_once 'connect.php';

class Enrutamiento {

    //propiedades de la clase
    //para almacenar los resultados   
    private $array_globales_recogida = array();
    private $array_cliente_recogida = array();
    private $array_recogida = array();
    private $ruta_preferida_recogida;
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
     * El resto de variables indican si se capturanran los resultados o no. 
     */
    public function __construct($cliente = "0000", $globales = "1", $propias = "0", $standar = "1", $ruta = "0") {
        global $link;

        $this->globales = $globales;
        $this->cliente = $cliente;
        $this->propias = $propias;
        $this->standar = $standar;
        $this->ruta = $ruta;

        $recogida = array();



        //Recogida GLOBAL
        if ($this->globales === 1) {
            $consulta = "SELECT idProvincia, idPoblacion, idServicio, idRuta, pesoDesde, pesoHasta FROM recogidasenrutamientosglobales ORDER BY prioridad; ";

            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                array_push($this->array_globales_recogida, $pos);
            }
        }

        //Recogida tipo CLIENTE
        if ($this->propias === 1) {
            $consulta = "SELECT idProvincia, idServicio, idPoblacion, idRuta, pesoDesde, pesoHasta, direccionHabitual, referencia, departamento FROM recogidasclientescanalizaciones WHERE idcliente = '$this->cliente' ORDER BY prioridad;";
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                array_push($this->array_cliente_recogida, $pos);
            }
        }

        //Recogida standar
        if ($this->standar === 1) {
            $consulta = "SELECT idProvincia, idPoblacion, idServicio, idRuta, pesoDesde, pesoHasta FROM recogidasenrutamientos ORDER BY prioridad DESC;";
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                array_push($this->array_recogida, $pos);
            }
        }

        //ruta preferida
        if ($this->ruta === 1) {
            $consulta = "SELECT rutapreferidarecogida FROM clientes WHERE idcliente = '$this->cliente';";
            $result = mysqli_query($link, $consulta);
            while ($pos = mysqli_fetch_array($result)) {
                $this->ruta_preferida_recogida = $pos[0];
            }
        }
    }

    function dameGlobalesRecogida() {
        return json_encode($this->array_globales_recogida);
    }

    function damePropiasRecogida() {
        return json_encode($this->array_cliente_recogida);
    }

    function dameStandarRecogida() {
        return json_encode($this->array_recogida);
    }

    function dameRutaPreferidaRecogida() {
        return json_encode($this->ruta_preferida_recogida);
    }

}
