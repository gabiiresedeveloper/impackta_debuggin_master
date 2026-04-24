<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false) {
	header("Location: index.php");
}

$cantidad = $_POST["cantidad"];
$id = $_POST["id"];
$tipo = $_POST["tipo"];
$pedido = json_decode($_POST["pedido"], true);
$cantidadCarrito = 0;

if (isset($_POST["cantidadCarrito"])) {
	$cantidadCarrito = $_POST["cantidadCarrito"];
}

$respuesta = array();

if ($tipo == "producto") {
	$consulta = "SELECT (COUNT(*) -
       (
			SELECT IFNULL((
				SELECT SUM(lsl.cantidad)
				FROM logisticasalidaslineas lsl
					JOIN logisticasalidas ls ON
					ls.idLogisticaSalida =
					lsl.idLogisticaSalida
				WHERE ls.estado <> 'Denegado' AND
					lsl.identificadorBulto =
					lel.identificadorBulto
			), 0)
		)), lm.codigo, lm.nombre, lm.imagen, lm.bloqueado, lm.motivoBloqueo, lm.unidadesBloqueo 
	FROM logisticaentradaslineas lel JOIN 
		 logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto 
	WHERE lel.fechaEntrada IS NOT NULL AND 
	lel.idLogisticaSalida IS NULL AND 
	lel.identificadorBulto='$id'";

	$result = mysqli_query($link, $consulta);
	if ($pos = mysqli_fetch_array($result)) {
		$stock = $pos[0];
		$unidadesBloqueadas = intval($pos[6]);

		for ($i = 0; $i < count($pedido); $i++) {
			if ($pedido[$i][0] == 'producto') {
				if ($pedido[$i][1] == $id) {
					$cantidad = $cantidad + $pedido[$i][4];
				}
			} else {
				$productosPack = $pedido[$i][6];

				for ($x = 0; $x < count($productosPack); $x++) {
					if ($productosPack[$x][0] == $id) {
						$cantidad = $cantidad + ($pedido[$i][4] * $productosPack[$x][3]);
					}
				}
			}
		}

		if ($cantidad > $stock) {
			array_push($respuesta, false);
		} else {
			$param_bloqueado = $pos[4];

			if (intval($cantidad) + $unidadesBloqueadas <= intval($stock)) {
				$param_bloqueado = "0";
			}
			array_push($respuesta, true);
			array_push($respuesta, $pos[1]);
			array_push($respuesta, $pos[2]);
			array_push($respuesta, $pos[3]);
			array_push($respuesta, $param_bloqueado);
			array_push($respuesta, $pos[5]);
			array_push($respuesta, $unidadesBloqueadas);
		}
	}
} else {
	$error = false;
	$pack = array();

	$cantidadOriginal = $cantidad;
	$bloqueado = 0;
	$motivoBloqueo = "";
	$mensajeError = "";

	$consulta2 = "SELECT lpl.identificadorBulto, lpl.cantidad, lp.codigo, lp.nombre, lp.imagen FROM logisticapackslineas lpl JOIN logisticapacks lp ON lp.idPack=lpl.idPack WHERE lpl.idPack='$id'";
	$result2 = mysqli_query($link, $consulta2);

	while ($pos2 = mysqli_fetch_array($result2)) {
		$cantidad = $cantidadOriginal;
		$identificadorBulto = $pos2[0];
		$cantidadProductoPack = $pos2[1];

		$codigoPack = $pos2[2];
		$nombrePack = $pos2[3];
		$imagenPack = $pos2[4];

		$consulta = "SELECT (COUNT(*) -
						(
                         SELECT IFNULL((
							SELECT SUM(lsl.cantidad)
							FROM logisticasalidaslineas lsl
								JOIN logisticasalidas ls ON
								ls.idLogisticaSalida =
								lsl.idLogisticaSalida
							WHERE ls.estado <> 'Denegado' AND
								lsl.identificadorBulto =
								lel.identificadorBulto
						), 0)
                       )), lm.codigo, lm.nombre, lm.imagen, lm.bloqueado, lm.motivoBloqueo, lm.unidadesBloqueo 
					   FROM logisticaentradaslineas lel JOIN 
					   logisticamateriales lm ON lm.identificadorBulto=lel.identificadorBulto 
					   WHERE lel.fechaEntrada IS NOT NULL AND 
					   lel.idLogisticaSalida IS NULL AND 
					   lel.identificadorBulto='$identificadorBulto'";

		$result = mysqli_query($link, $consulta);
		if ($pos = mysqli_fetch_array($result)) {
			$stock = $pos[0];
			$unidadesBloqueadas = intval($pos[6]);
			$param_bloqueado = $pos[4];

			if (((intval($cantidad)+ intval($cantidadCarrito)) * intval($cantidadProductoPack)) + $unidadesBloqueadas <= intval($stock)) {
				$param_bloqueado = "0";
			}

			if (intval($param_bloqueado) == 1) {
				$bloqueado = 1;
				$motivoBloqueo = $motivoBloqueo . $pos[1] . " - " . $pos[2] . ". <br/>Motivo: " . $pos[5] . "\n";
			}


			$cantidad = $cantidad * $cantidadProductoPack;


			for ($i = 0; $i < count($pedido); $i++) {
				if ($pedido[$i][0] == 'producto') {
					if ($pedido[$i][1] == $identificadorBulto) {
						$cantidad = $cantidad + $pedido[$i][4];
					}
				} else {
					$productosPack = $pedido[$i][6];

					for ($x = 0; $x < count($productosPack); $x++) {
						if ($productosPack[$x][0] == $identificadorBulto) {
							$cantidad = $cantidad + ($pedido[$i][4] * $productosPack[$x][3]);
						}
					}
				}
			}


			if ($cantidad > $stock) {
				$error = true;

				$mensajeError .= $pos[1] . " - " . $pos[2] . ". <br/>[Necesitas " . $cantidad . " unidades y hay " . $stock . "]\n";
			} else {
				$p = array();


				array_push($p, $identificadorBulto);
				array_push($p, $pos[1]);
				array_push($p, $pos[2]);
				array_push($p, $cantidadProductoPack);
				array_push($p, $pos[3]);

				array_push($pack, $p);
			}
		}
	}


	if ($error == true) {
		array_push($respuesta, false);
		array_push($respuesta, $mensajeError);
	} else {
		array_push($respuesta, true);
		array_push($respuesta, $codigoPack);
		array_push($respuesta, $nombrePack);
		array_push($respuesta, $imagenPack);
		array_push($respuesta, $pack);
		array_push($respuesta, $bloqueado);
		array_push($respuesta, $motivoBloqueo);
	}
}

echo json_encode($respuesta);
