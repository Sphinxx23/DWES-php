<!DOCTYPE html>
<html>
<head>
    <title>Hola PHP</title>
</head>
<body>
    <?php 
        $nombres = array(
            "Unai" => "Pastor",
            "Gabriel" => "Luezas",
            "Andoni" => "Pastrana",
            "Adrian" => "Galilea",
            "Eugenio" => "Lorente",     
            "Ane" => "Gonzalez",
            "Iker" => "Sanchez",
            "Jorge" => "Mendoza",
            "Sergio" => "Ruiz",
            "Pablo" => "Hernandez"      
        );
              
        asort($nombres);

        foreach ($nombres as $key => $value) {
            echo $key . " " . $value;
            echo "<br>";
        }
    ?>
</body>
</html>
