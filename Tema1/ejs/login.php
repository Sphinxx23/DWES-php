<?php 
        $usuario = $_POST["username"];
        $pass = $_POST["password"];



        if ($usuario === "admin" && $pass === "1234") {          
            header("Location: exito.html");
        } else {
            
            header("Location: error.html");
        }

        


?>

