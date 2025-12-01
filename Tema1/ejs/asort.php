<?php

echo "<h2> asort( &array , flag ) : return Boolean </h2> <br><br>";
echo "<h1> asort() ordena un array según los valores, manteniendo las claves en orden ascendente. </h1>";

echo "<h2> Por defecto, sin segundo parámetro, usa SORT_REGULAR (compara tal cual).</h2>";
echo str_repeat("<br>", 5);

$array = ["a"=>3, "b"=>1, "c"=>2];
echo "<b>Array original:</b><br>";
print_r($array);
echo "<br>";

asort($array); 
echo "<b>Array con asort():------asort(array);</b><br>";
print_r($array);
echo "<br><br>";

echo "<h2>Flags opcionales y efecto:</h2><br>";

$array = ["a"=>3, "b"=>1, "c"=>2];
asort($array, SORT_REGULAR);
echo "SORT_REGULAR-----asort(array, SORT_REGULAR);:<br>";
print_r($array);
echo "<br><br>";

$array = ["a"=>"100", "b"=>"20", "c"=>"3"];
asort($array, SORT_NUMERIC);
echo "SORT_NUMERIC-----asort(array, SORT_NUMERIC);:<br>";
print_r($array);
echo "<br><br>";

$array = ["a"=>3, "b"=>1, "c"=>2];
asort($array, SORT_STRING);
echo "SORT_STRING-----asort(array, SORT_STRING);:<br>";
print_r($array);
echo "<br><br>";

$array = ["a"=>"img10.png", "b"=>"img2.png", "c"=>"img1.png"];
asort($array, SORT_NATURAL);
echo "SORT_NATURAL----asort(array, SORT_NATURAL);:<br>";
print_r($array);
echo "<br><br>";

$array = ["a"=>"Ana", "b"=>"carlos", "c"=>"Bea"];
asort($array, SORT_FLAG_CASE | SORT_STRING);
echo "SORT_FLAG_CASE | SORT_STRING --------asort(array, SORT_FLAG_CASE | SORT_STRING);:<br>";
print_r($array);
echo "<br><br>";

$array = ["a"=>3, "b"=>1, "c"=>2];
arsort($array);
echo "arsort() (descendente)-----arsort(array);:<br>";
print_r($array);
echo "<br><br>";

?>
