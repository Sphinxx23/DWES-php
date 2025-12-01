<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($password === "admin") {
        $_SESSION['mensaje'] = "Permitido";
        $_SESSION['color'] = "green";
    } else {
        $_SESSION['mensaje'] = "Denegado";
        $_SESSION['color'] = "red";
    }
    
    header("Location: loginCorrect.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Result</title>
</head>
<body>
    <?php
    if (isset($_SESSION['mensaje'])) {
        echo "<h1 style='color: " . $_SESSION['color'] . ";'>" . $_SESSION['mensaje'] . "</h1>";
        
        unset($_SESSION['mensaje']);
        unset($_SESSION['color']);
    }
    ?>
</body>
</html>