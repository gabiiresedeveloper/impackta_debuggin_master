<?php

header("Content-type: application/octet");
header("Content-Disposition: attachment; filename=\"my-data.tle\"");

$texto  = '~JC'."\r\n";
echo $texto;

?>