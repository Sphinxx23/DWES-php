<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $usersFile = 'users.json';
    if (file_exists($usersFile)) {
        $json = file_get_contents($usersFile);
        $users = json_decode($json, true);
        
        if (is_array($users)) {
            foreach ($users as $user) {
                if ($user['email'] === $email) {
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user'] = $user['nombre'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['role'] = $user['role'] ?? 'user'; 

                        $_SESSION['ip'] = $_SERVER['REMOTE_ADDR'];
                        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
                        $_SESSION['login_time'] = date("Y-m-d H:i:s");
                        $_SESSION['server_name'] = $_SERVER['SERVER_NAME'];
                        $_SESSION['server_port'] = $_SERVER['SERVER_PORT'];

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

                            $mail->setFrom('dwesbecariosinsueldo@gmail.com', 'Sistema de Login');
                            $mail->addAddress($user['email'], $user['nombre']);

                            $mail->isHTML(true);
                            $mail->Subject = 'Has iniciado sesion correctamente';
                            $mail->Body    = '<h1>Hola ' . $user['nombre'] . '!</h1>' .
                                             '<p>Has iniciado sesión con los siguientes datos:</p>' .
                                             '<ul>' .
                                             '<li>IP: ' . $_SESSION['ip'] . '</li>' .
                                             '<li>User Agent: ' . $_SESSION['user_agent'] . '</li>' .
                                             '<li>Fecha y hora: ' . $_SESSION['login_time'] . '</li>' .
                                             '</ul>';
                            $mail->AltBody = 'Hola ' . $user['nombre'] . '! Iniciaste sesion con IP: ' . $_SESSION['ip'] . ', Fecha: ' . $_SESSION['login_time'];

                            $mail->send();
                        } catch (Exception $e) {
                            error_log("Mailer Error: {$mail->ErrorInfo}");
                        }

                        header("Location: welcome.php");
                        exit;
                    } else {
                        die("Contraseña incorrecta. <a href='index.html'>Intentar de nuevo</a>");
                    }
                }
            }
        }
    }
    
    die("Usuario no encontrado. <a href='index.html'>Registrarse</a>");
}
?>
