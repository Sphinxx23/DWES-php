<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'user'; 

    if (empty($nombre) || empty($email) || empty($password)) {
        die("Por favor complete todos los campos.");
    }

    $usersFile = 'users.json';
    $users = [];
    if (file_exists($usersFile)) {
        $json = file_get_contents($usersFile);
        $users = json_decode($json, true);
        if (!is_array($users)) {
            $users = [];
        }
    }

    foreach ($users as $user) {
        if ($user['email'] === $email) {
            die("El usuario ya existe.");
        }
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $newUser = [
        'nombre' => $nombre,
        'email' => $email,
        'password' => $hashed_password,
        'role' => $role
    ];
    $users[] = $newUser;

    if (file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT))) {
        
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->SMTPDebug = 0; 
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'dwesbecariosinsueldo@gmail.com';
            $mail->Password   = 'dtee oxwj kfml nwxk'; 
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('dwesbecariosinsueldo@gmail.com', 'Sistema de Registro');
            $mail->addAddress($email, $nombre);

            $mail->isHTML(true);
            $mail->Subject = 'Bienvenido a nuestro sitio';
            $mail->Body    = '<h1>Hola ' . $nombre . '!</h1><p>Gracias por registrarte en nuestro sistema.</p>';
            $mail->AltBody = 'Hola ' . $nombre . '! Gracias por registrarte en nuestro sistema.';

            $mail->send();
            echo 'Registro exitoso. Se ha enviado un correo de bienvenida. <a href="index.html">Iniciar Sesión</a>';
        } catch (Exception $e) {
            echo "Registro exitoso, pero no se pudo enviar el correo. Mailer Error: {$mail->ErrorInfo}. <a href='index.html'>Iniciar Sesión</a>";
        }

    } else {
        echo "Error al guardar el usuario.";
    }
}
?>
