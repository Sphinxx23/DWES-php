<!DOCTYPE html>
<html>
<head>
<title>Hola PHP</title>
</head>
<body>
<?php 

	//Ejercici MotoGP

	$puntMaximosPorCarrera=37;
	$carrerasRestantes=3;

	$pilotosPuntos = [
    1        => 545,   
    2       => 379,   
    3     => 282,   
    4   => 274,  
    5      => 233,   
    6   => 216,  
    7   => 208,   
    8     => 183,   
    9    => 166, ];


	$puntosMaximosRestantes= $puntMaximosPorCarrera * $carrerasRestantes;


	if($pilotosPuntos[1] - $pilotosPuntos[2] > $puntosMaximosRestantes){
		echo "El piloto que va a ganar es  el que lleva  " . $pilotosPuntos[1] . " puntos";
	}else{
		echo " Puede ganar el piloto que lleva  " . $pilotosPuntos[1] . " puntos o el que lleva " . $pilotosPuntos[2] . " puntos";
	}

	echo "<br>";
	echo "<br>";
	echo "<br>";

	if($pilotosPuntos[2] - $pilotosPuntos[3] > $puntosMaximosRestantes){
		echo "El piloto que va a quedar subcampeon es  el que lleva  " . $pilotosPuntos[2] . " puntos";
	}else{
		echo " Puede quedar subcampeon el piloto que lleva  " . $pilotosPuntos[2] . " puntos o el que lleva " . $pilotosPuntos[3] . " puntos";
	}


	echo "<br>";
	echo "<br>";
	echo "<br>";
	echo "<br>";
	echo "<br>";
	echo "<br>";


	//Ejercicio Lunes, 20 de Octubre de 2025
	$dias = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
	$meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];

	echo $dias[date('w')] . ", " . date('j') . " de " . $meses[date('n') - 1] . " de " . date('Y');








?>

</body>
</html>