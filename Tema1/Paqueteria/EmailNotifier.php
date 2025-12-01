<?php
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailNotifier {
    private $mail;
    private $emailRemitente;
    private $passwordRemitente;
    private $nombreRemitente;
    
    public function __construct($emailRemitente, $passwordRemitente, $nombreRemitente = "Paquetería") {
        $this->emailRemitente = $emailRemitente;
        $this->passwordRemitente = $passwordRemitente;
        $this->nombreRemitente = $nombreRemitente;
        
        $this->mail = new PHPMailer(true);
        $this->configurarSMTP();
    }
    
    /**
     * Configura el servidor SMTP de Gmail
     */
    private function configurarSMTP() {
        try {
            $this->mail->isSMTP();
            $this->mail->Host       = 'smtp.gmail.com';
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = $this->emailRemitente;
            $this->mail->Password   = $this->passwordRemitente;
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mail->Port       = 587;
            
            $this->mail->CharSet = 'UTF-8';
            
            $this->mail->setFrom($this->emailRemitente, $this->nombreRemitente);
        } catch (Exception $e) {
            throw new Exception("Error al configurar SMTP: {$this->mail->ErrorInfo}");
        }
    }
    
    /**
     * Envía un email de notificación de envío
     */
    public function enviarNotificacionEnvio(Envio $envio, $emailDestinatario) {
        try {
            $this->mail->clearAddresses();
            
            $this->mail->addAddress($emailDestinatario, $envio->getDestinatario());
            
            $this->mail->isHTML(true);
            $this->mail->Subject = ' Confirmación de Envío - ' . $envio->getDestinatario();
            
            $costo = method_exists($envio, 'calcularCosto') ? $envio->calcularCosto() : 'N/A';
            
            $tipoEnvio = get_class($envio);
            
            $this->mail->Body = $this->generarHTMLEmail($envio, $costo, $tipoEnvio);
            
            $this->mail->AltBody = $this->generarTextoPlanoEmail($envio, $costo, $tipoEnvio);
            
            $this->mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Error al enviar email: {$this->mail->ErrorInfo}");
            return false;
        }
    }
    
    
    private function generarHTMLEmail(Envio $envio, $costo, $tipoEnvio) {
        $seguro = $envio->tieneSeguro() ? 'Sí' : 'No';
        $zona = $envio->getZona() ?? 'N/A';
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f4f4f4;
                    margin: 0;
                    padding: 0;
                }
                .container {
                    max-width: 600px;
                    margin: 20px auto;
                    background-color: #ffffff;
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                }
                .header {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    padding: 30px;
                    text-align: center;
                }
                .header h1 {
                    margin: 0;
                    font-size: 28px;
                }
                .content {
                    padding: 30px;
                }
                .info-box {
                    background-color: #f8f9fa;
                    border-left: 4px solid #667eea;
                    padding: 15px;
                    margin: 15px 0;
                }
                .info-row {
                    margin: 10px 0;
                    display: flex;
                    justify-content: space-between;
                }
                .label {
                    font-weight: bold;
                    color: #333;
                }
                .value {
                    color: #666;
                }
                .footer {
                    background-color: #f8f9fa;
                    padding: 20px;
                    text-align: center;
                    color: #666;
                    font-size: 12px;
                }
                .highlight {
                    background-color: #fff3cd;
                    padding: 15px;
                    border-radius: 5px;
                    margin: 15px 0;
                    text-align: center;
                    font-size: 18px;
                    font-weight: bold;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📦 Confirmación de Envío</h1>
                    <p>Tu paquete está en camino</p>
                </div>
                
                <div class='content'>
                    <p>Estimado/a <strong>{$envio->getDestinatario()}</strong>,</p>
                    <p>Te confirmamos que hemos recibido tu envío. A continuación los detalles:</p>
                    
                    <div class='info-box'>
                        <h3 style='margin-top: 0; color: #667eea;'>Información del Envío</h3>
                        <div class='info-row'>
                            <span class='label'>Tipo de Envío:</span>
                            <span class='value'>{$tipoEnvio}</span>
                        </div>
                        <div class='info-row'>
                            <span class='label'>Remitente:</span>
                            <span class='value'>{$envio->getRemitente()}</span>
                        </div>
                        <div class='info-row'>
                            <span class='label'>Destinatario:</span>
                            <span class='value'>{$envio->getDestinatario()}</span>
                        </div>
                        <div class='info-row'>
                            <span class='label'>Destino:</span>
                            <span class='value'>{$envio->getDestino()}</span>
                        </div>
                        <div class='info-row'>
                            <span class='label'>Peso:</span>
                            <span class='value'>{$envio->getPeso()} kg</span>
                        </div>
                        <div class='info-row'>
                            <span class='label'>Zona:</span>
                            <span class='value'>{$zona}</span>
                        </div>
                        <div class='info-row'>
                            <span class='label'>Seguro:</span>
                            <span class='value'>{$seguro}</span>
                        </div>
                    </div>
                    
                    <div class='highlight'>
                        💰 Costo Total: €{$costo}
                    </div>
                    
                    <p style='margin-top: 25px;'>Si tienes alguna pregunta, no dudes en contactarnos.</p>
                </div>
                
                <div class='footer'>
                    <p>© " . date('Y') . " Paquetería. Todos los derechos reservados.</p>
                    <p>Este es un email automático, por favor no respondas a este mensaje.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    
    private function generarTextoPlanoEmail(Envio $envio, $costo, $tipoEnvio) {
        $seguro = $envio->tieneSeguro() ? 'Sí' : 'No';
        $zona = $envio->getZona() ?? 'N/A';
        
        return "
        CONFIRMACIÓN DE ENVÍO
        =====================
        
        Estimado/a {$envio->getDestinatario()},
        
        Te confirmamos que hemos recibido tu envío. A continuación los detalles:
        
        INFORMACIÓN DEL ENVÍO
        ---------------------
        Tipo de Envío: {$tipoEnvio}
        Remitente: {$envio->getRemitente()}
        Destinatario: {$envio->getDestinatario()}
        Destino: {$envio->getDestino()}
        Peso: {$envio->getPeso()} kg
        Zona: {$zona}
        Seguro: {$seguro}
        
        Costo Total: €{$costo}
        
        Si tienes alguna pregunta, no dudes en contactarnos.
        
        © " . date('Y') . " Paquetería. Todos los derechos reservados.
        ";
    }
}
?>
