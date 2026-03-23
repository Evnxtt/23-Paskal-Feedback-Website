<?php
	date_default_timezone_set("ASIA/JAKARTA");
	$time = date("H:i:s");
	$date = date("Y/m/d");
	$tgl = $time.' '.$date;
    echo "$tgl";
?>