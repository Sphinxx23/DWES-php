<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; text-align: center; }
        a { color: red; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['user']); ?>!</h1>
        <p>Has iniciado sesión correctamente con el correo: <?php echo htmlspecialchars($_SESSION['email']); ?></p>
        <p>Tu rol es: <strong><?php echo htmlspecialchars($_SESSION['role']); ?></strong></p>
        <div class="info-box">
            <h3>Información de Sesión</h3>
            <p><strong>IP:</strong> <?php echo htmlspecialchars($_SESSION['ip'] ?? 'Desconocida'); ?></p>
            <p><strong>User Agent:</strong> <?php echo htmlspecialchars($_SESSION['user_agent'] ?? 'Desconocido'); ?></p>
            <p><strong>Fecha de Inicio:</strong> <?php echo htmlspecialchars($_SESSION['login_time'] ?? 'Desconocida'); ?></p>
        </div>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <h2>Lista de Usuarios Registrados</h2>
            <?php
            $usersFile = 'users.json';
            if (file_exists($usersFile)) {
                $json = file_get_contents($usersFile);
                $users = json_decode($json, true);
                if (is_array($users) && count($users) > 0) {
                    echo '<table border="1" cellpadding="10" style="width:100%; border-collapse: collapse; margin-top: 20px;">';
                    echo '<thead><tr><th>Nombre</th><th>Email</th><th>Rol</th></tr></thead>';
                    echo '<tbody>';
                    foreach ($users as $user) {
                        $role = $user['role'] ?? 'user';
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($user['nombre']) . '</td>';
                        echo '<td>' . htmlspecialchars($user['email']) . '</td>';
                        echo '<td>' . htmlspecialchars($role) . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody>';
                    echo '</table>';
                } else {
                    echo '<p>No hay usuarios registrados.</p>';
                }
            } else {
                echo '<p>No se encontró el archivo de usuarios.</p>';
            }
            ?>
        <?php endif; ?>

        <br>
        <a href="logout.php">Cerrar Sesión</a>
    </div>
</body>
</html>
