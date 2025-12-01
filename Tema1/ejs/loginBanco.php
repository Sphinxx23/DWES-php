<?php 
        $usuario = $_POST["username"];
        $pass = $_POST["password"];


        $usuarios = [
                    "admin" => [
                        "password" => "1234",
                        "saldo" => 0,
                        "numero_cuenta" => "ES1234567890123456789012"
                    ],
                    "juan" => [
                        "password" => "abcd",
                        "saldo" => 845.20,
                        "numero_cuenta" => "ES9876543210987654321098"
                    ],
                    "maria" => [
                        "password" => "mypass",
                        "saldo" => 3020.00,
                        "numero_cuenta" => "ES1111222233334444555566"
                    ]
                ];


        if (array_key_exists($usuario, $usuarios) && $usuarios[$usuario]["password"] === $pass) {
            if($usuario == "admin"){               
                header("Location: admin.html");
            }else{
                header("Location: usuario.html");
            }
        } else {
            echo "<h2>Credenciales incorrectas. Inténtalo de nuevo.</h2>";
            header("Location: error.html");
        }

?>

