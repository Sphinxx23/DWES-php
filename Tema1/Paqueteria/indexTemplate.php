<?php
require_once 'envioEstandar.php';
require_once 'envioExpress.php';
require_once 'envioFragil.php';
require_once 'Textos.php';
require_once 'EmailNotifier.php';

$config = require_once 'config.php';
$errorMsg = null;
$resultado = null;
$emailEnviado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';
    $destino = $_POST['destino'] ?? '';
    $zona = $_POST['zona'] ?? null;
    $peso = $_POST['peso'] ?? '';
    $seguro = isset($_POST['seguro']);
    $rem = trim($_POST['remitente'] ?? '');
    $des = trim($_POST['destinatario'] ?? '');
    $emailDes = trim($_POST['email_destinatario'] ?? '');

    try {
        // Validación mínima
        if ($rem === '' || $des === '') throw new InvalidArgumentException(TXT_REMITENTE_Y_DESTINATARIO_SON_OBLIGATORIOS);
        
        $pesoF = (float)$peso;
        $envio = match ($tipo) {
            'estandar' => new EnvioEstandar($rem, $des, $pesoF, $destino, $seguro, $zona),
            'expres'   => new EnvioExpress($rem, $des, $pesoF, $destino, $seguro, $zona),
            'fragil'   => new EnvioFragil($rem, $des, $pesoF, $destino, $seguro, $zona),
            default    => throw new InvalidArgumentException(TXT_ERROR_EN_LOS_DATOS_INTRODUCIDOS_INTENTALO_DE_NUEVO),
        };

        $coste = $envio->calcularCosto();
        $resultado = [
            'descripcion' => 'Envío calculado correctamente',
            'tipo' => $tipo,
            'destino' => $destino,
            'zona' => $zona,
            'peso' => $pesoF,
            'seguro' => $seguro ? 'Sí' : 'No',
            'coste' => $coste
        ];

        // Enviar email automáticamente si está configurado
        if ($config['enviar_email_automatico'] && !empty($emailDes) && filter_var($emailDes, FILTER_VALIDATE_EMAIL)) {
            try {
                $emailNotifier = new EmailNotifier(
                    $config['email_gmail'],
                    $config['password_gmail'],
                    $config['nombre_empresa']
                );
                
                $emailEnviado = $emailNotifier->enviarNotificacionEnvio($envio, $emailDes);
            } catch (Exception $e) {
                // Si falla el email, no interrumpimos el flujo, solo lo registramos
                error_log("Error al enviar email: " . $e->getMessage());
            }
        }
    } catch (Throwable $e) {
        $errorMsg = TXT_ERROR_EN_LOS_DATOS_INTRODUCIDOS_INTENTALO_DE_NUEVO;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Calculadora de Envíos</title>
<style>
  body { font-family: system-ui, sans-serif; max-width: 900px; margin: 2rem auto; }
  .card  { background: #f9f9f9; padding: 1rem; border-radius: .5rem; border: 1px solid #ddd; }
  .error { background: #fff7f7; color: #900; padding: .75rem; border: 1px solid #f4bcbc; margin-bottom: 1rem; }
  form > div { margin-bottom: .75rem; }
  .muted { color: #666; font-size: .95rem; }
</style>
</head>
<body>
<h1>Calculadora de Envíos</h1>
<
<?php if ($errorMsg): ?>
  <div class="error"><?= $errorMsg ?></div>
<?php endif; ?>

<?php if ($resultado): ?>
  <div class="card" style="margin-top:1rem;">
    <h2>✅ Resultado</h2>
    <p><strong>Descripción:</strong> <?= $resultado['descripcion'] ?></p>
    <ul>
      <li><strong>Tipo:</strong> <?= htmlspecialchars($resultado['tipo']) ?></li>
      <li><strong>Destino:</strong> <?= htmlspecialchars($resultado['destino']) ?></li>
      <li><strong>Zona:</strong> <?= htmlspecialchars($resultado['zona'] ?? '-') ?></li>
      <li><strong>Peso:</strong> <?= number_format($resultado['peso'], 2) ?> kg</li>
      <li><strong>Seguro:</strong> <?= htmlspecialchars($resultado['seguro']) ?></li>
      <li><strong>Coste:</strong> <?= number_format($resultado['coste'], 2) ?> €</li>
    </ul>
    
    <?php if ($emailEnviado): ?>
      <div style="background: #d4edda; color: #155724; padding: 0.75rem; border-radius: 0.25rem; margin-top: 1rem; border: 1px solid #c3e6cb;">
        📧 <strong>Email enviado correctamente</strong> a <?= htmlspecialchars($emailDes) ?>
      </div>
    <?php elseif (!empty($emailDes)): ?>
      <div style="background: #fff3cd; color: #856404; padding: 0.75rem; border-radius: 0.25rem; margin-top: 1rem; border: 1px solid #ffeaa7;">
        ⚠️ No se pudo enviar el email. Verifica la configuración en <code>config.php</code>
      </div>
    <?php endif; ?>
  </div>
<?php endif; ?>

</body>
</html>
