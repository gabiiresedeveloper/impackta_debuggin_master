<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>

<body>
<div data-debug-source="footer.php" style="background: #222222; float:left; width:100%; height:65px; margin-top:50px; color:#FFF">
	<div style="width:100%; text-align:center; margin-top:25px;">&#169; impackta <?= date('Y'); ?> | <img src="img/telefono.png" width="15" height="15" /> 936 898 470</div>
    
    <div style="float:right; margin-top:-18px; margin-right:40px; width:210px; font-size:12px;">
    	
    
    	<div style="float:right; cursor:pointer; margin-left:20px;" onclick="$('#menu_soporte').fadeToggle();">
	        <div id="menu_soporte" style="float: left; position: absolute; margin-top: -140px; margin-left: -130px; display:none">
            	<div style="float:left; padding: 5px 10px; color:#FFF; background:#1ac1f0; font-size:12px; width:150px;" onclick="window.open('https://impackta.com/descargas/tv.exe');">Descargar Teamviewer</div>
                <div style="float:left; padding: 5px 10px; color:#FFF; background:#1ac1f0; font-size:12px; width:150px;" onclick="window.open('https://impackta.com/descargas/impresora.exe');">Descargar etiweb</div>
                <div style="float:left; padding: 5px 10px; color:#FFF; background:#1ac1f0; font-size:12px; width:150px;" onclick="window.open('calibrar_etiqueta.php');">Calibrar impresora</div>
	        <div style="float:left; padding: 5px 10px; color:#FFF; background:#1ac1f0; font-size:12px; width:150px;" onclick="window.open('calibrar_largo_etiqueta.php');">Me imprime 2 etiquetas</div>
                <div style="float:left; padding: 5px 10px; color:#FFF; background:#1ac1f0; font-size:12px; width:150px;" onclick="window.open('https://impackta.com/descargas/tv.dmg');">Descargar Teamviewer MAC</div>
				<div style="float:left; position: absolute; margin-top: 125px; margin-left: 133px;"><img src="img/triangulo6.png" width="30" height="15"></div>
            </div>
        	Soporte
        </div>
        
        <div style="float:right; cursor:pointer" onclick="window.location.href = 'https://impackta.com/aviso-legal-y-de-privacidad/'">Aviso legal y de privacidad</div>
    </div>
</div>
<script src="js/debug_ui_map_config.js?ver=<?php echo filemtime(__DIR__ . '/js/debug_ui_map_config.js'); ?>"></script>
<script src="js/debug_ui_map.js?ver=<?php echo filemtime(__DIR__ . '/js/debug_ui_map.js'); ?>"></script>
</body>
</html>
