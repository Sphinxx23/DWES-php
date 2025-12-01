<!DOCTYPE html>
<html>
<head>
<title>Hola PHP</title>
</head>
<body>
<?php 


$contador=0;
while($contador!=6){
	echo " Numero random " . $contador . Rand(1, 10);
	$contador = $contador +1;
}

echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";

$contador2=0;
while($contador2!=10){

	$r =Rand(30, 50);


echo '<svg version="1.1" xmlns="http://www.w3.org/2000/svg"
     width="120" height="120" viewBox="0 0 120 120">

<circle cx=60 cy=60 r='.$r.'
          fill="RoyalBlue" />
      </svg>';

      $contador2++;
}

echo "<br>";
echo "<br>";
echo "<br>";

$contador3=0;
while($contador3!=10){
	
	$random=Rand(1, 100);
	echo $random;

	if($random%2==0){
		echo "  Es par";
	}else{
		echo "  Es impar";
	}

	echo "<br>";
	echo "<br>";


	$contador3++;
}

echo "<br>";
echo "<br>";
echo "<br>";


$acumular=0;
$cantidad=99;

for ($i=0; $i < $cantidad; $i++) { 
	$acumular += Rand(1, 50);
}

$media = $acumular/ $cantidad;
echo "La media es  " . $media;




echo "<br>";
echo "<br>";
echo "<br>";
echo "Calculadora: ";
echo "<br>";

$i = Rand(1,4);
$num1=Rand(1,10);
$num2=Rand(1,10);


switch ($i) {
    case 1:
    	$resultado = $num1 + $num2;
        echo $num1 . " + " . $num2 . " = " . $resultado;
        break;
    case 2:
   		 $resultado = $num1 - $num2;
        echo $num1 . " - " . $num2 . " = " . $resultado;
        break;
    case 3:
    	$resultado = $num1 * $num2;
        echo $num1 . " * " . $num2 . " = " . $resultado;
        break;
    case 4:
   	    $resultado = $num1 / $num2;
        echo $num1 . " / " . $num2 . " = " . $resultado;
        break;

}


echo "<br>";
echo "<br>";
echo "<br>";




?>


</body>
</html>
