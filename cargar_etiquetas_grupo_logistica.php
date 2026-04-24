<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");
	exit();
}


if(isset($_POST["idGrupo"]))
{
	$idGrupo = $_POST["idGrupo"];


	$consulta="SELECT ce.idEtiqueta, ce.nombre, ce.color FROM clientesetiquetas ce JOIN logisticagrupoetiquetas lge ON lge.idEtiqueta=ce.idEtiqueta WHERE lge.idGrupo='".$idGrupo."'";
	$resultDir = mysqli_query($link,$consulta);
	while ($pos = mysqli_fetch_row($resultDir))
	{
		?>
		<div class="etiqueta_grande" style="background:#<?php echo $pos[2];?>;">	
		<div style="float:left; padding-top: 3px; padding-bottom: 5px; cursor:default;"><?php echo $pos[1];?></div>
		<div style="float:left; margin-top:3px; margin-left:10px; cursor:pointer; margin-top: 8px;" onclick="borrar_etiqueta('<?php echo $pos[0];?>');"><img src="img/borrar.png" width="10" height="9" /></div>
		</div>
		<?php
	}
}
?>