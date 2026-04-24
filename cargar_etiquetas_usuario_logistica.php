<?php
include('connect.php');

if ($_SESSION["idUsuario"] == false)
{
	header("Location: index.php");	
}
else
{
	if(isset($_POST["usuario"]))
	{
		$idUsuario = $_POST["usuario"];


		$consulta="SELECT ce.idEtiqueta, ce.nombre, ce.color FROM clientesetiquetas ce JOIN logisticausuarioetiquetas lue ON lue.idEtiqueta=ce.idEtiqueta WHERE lue.idUsuario='".$idUsuario."'";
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
}
?>