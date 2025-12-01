<!DOCTYPE html>
<html>
<head>
<title>Hola PHP</title>
</head>
<body>
<?php echo"¡Hola, compañeros DWEN Raúl Oteiza ";
echo "<br>";
$nombre="Raúl";
$numero=234;
$char='a';
$double=0.225;

echo $nombre;
echo "<br>";
echo "Tipo:";
echo gettype($nombre);

echo "<br>";
echo $numero;
echo "<br>";
echo "Tipo:";
echo gettype($numero);

echo "<br>";
echo $char;
echo "<br>";
echo "Tipo:";
echo gettype($char);

echo "<br>";
echo $double;
echo "<br>";
echo "Tipo:";
echo gettype($double);

echo "<br>";
$double="hola";
echo "<br>";
echo $double ." "."parseo de double ".gettype($double);

?>

</body>
</html>