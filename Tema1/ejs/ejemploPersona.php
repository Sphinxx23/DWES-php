<?php

include_once "persona.php";
include_once "Profesor.php";
include_once "estudiante.php";
include_once "address.php";



$dir = new Address("Duques de najera", "Logrono", "Espana");
$dir2 = new Address("Marques de la ensalada", "Viana", "Espana");

$prof = new Profesor("Kuke", "999999", "kukito@gmail.com", $dir, "Comercio");
$est = new Estudiante("adrian", "44444", "adir@gmail.com", $dir2, "6");


echo $prof -> hacerCompra(100) . "<br>";
echo $est -> hacerCompra(100);

//echo $dir->etiqueta();


?>