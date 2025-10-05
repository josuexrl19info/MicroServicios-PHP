<?php
// 📧 Ejemplo de uso del servicio de envío de emails con PHP
// Para integrar en tu aplicación PHP

class EmailClient {
    private $apiUrl;
    private $apiKey;
    
    public function __construct($apiUrl, $apiKey) {
        $this->apiUrl = $apiUrl;
        $this->apiKey = $apiKey;
    }
    
    /**
     * Enviar email usando el microservicio
     * 
     * @param string $to Email de destino
     * @param string $subject Asunto del email
     * @param string $message Mensaje del email
     * @param array $options Opciones adicionales
     * @return array Resultado del envío
     * @throws Exception Si hay error en el envío
     */
    public function enviarEmail($to, $subject, $message, $options = []) {
        try {
            echo "📧 Enviando email a: $to\n";
            
            $data = [
                'to' => $to,
                'subject' => $subject,
                'message' => $message,
                'is_html' => $options['is_html'] ?? false,
                'attachments' => $options['attachments'] ?? []
            ];
            
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $this->apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'X-API-Key: ' . $this->apiKey
                ],
                CURLOPT_TIMEOUT => 60,
                CURLOPT_CONNECTTIMEOUT => 30
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                throw new Exception("Error cURL: $error");
            }
            
            $result = json_decode($response, true);
            
            if ($httpCode !== 200) {
                $errorMsg = $result['error'] ?? "Error HTTP $httpCode";
                throw new Exception($errorMsg);
            }
            
            if (!$result['success']) {
                throw new Exception($result['error'] ?? 'Error desconocido');
            }
            
            echo "✅ Email enviado exitosamente!\n";
            echo "📧 Message ID: " . $result['message_id'] . "\n";
            echo "⏰ Timestamp: " . $result['timestamp'] . "\n";
            echo "🔄 Emails restantes: " . $result['rate_limit_remaining'] . "\n";
            
            return $result;
            
        } catch (Exception $e) {
            echo "❌ Error enviando email: " . $e->getMessage() . "\n";
            throw $e;
        }
    }
    
    /**
     * Enviar notificación de factura
     * 
     * @param string $clienteEmail Email del cliente
     * @param array $facturaData Datos de la factura
     * @return array Resultado del envío
     */
    public function enviarNotificacionFactura($clienteEmail, $facturaData) {
        $subject = "Factura Electrónica {$facturaData['numero']} - INNOVA SMART CR";
        
        $message = "
        <h2>Estimado Cliente,</h2>
        <p>Su factura electrónica ha sido procesada exitosamente:</p>
        <ul>
            <li><strong>Número:</strong> {$facturaData['numero']}</li>
            <li><strong>Fecha:</strong> {$facturaData['fecha']}</li>
            <li><strong>Monto:</strong> ₡" . number_format($facturaData['monto'], 2) . "</li>
            <li><strong>Estado:</strong> {$facturaData['estado']}</li>
        </ul>
        <p>Gracias por confiar en INNOVA SMART CR.</p>
        ";
        
        return $this->enviarEmail($clienteEmail, $subject, $message, ['is_html' => true]);
    }
}

// 📄 Ejemplo de email HTML
$emailHTML = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Factura Electrónica - INNOVA SMART CR</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .header { background-color: #2c3e50; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; }
        .button { background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; }
        .invoice-details { background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>INNOVA SMART CR S.A.</h1>
        <p>Facturación Electrónica</p>
    </div>
    
    <div class="content">
        <h2>Estimado Cliente,</h2>
        
        <p>Le informamos que su factura electrónica ha sido generada y firmada exitosamente.</p>
        
        <div class="invoice-details">
            <h3>Detalles de la Factura:</h3>
            <p><strong>Número:</strong> 000010000000001</p>
            <p><strong>Fecha:</strong> 15 de Enero, 2024</p>
            <p><strong>Monto Total:</strong> ₡113,000.00</p>
            <p><strong>Estado:</strong> Firmada y lista para envío a Hacienda</p>
        </div>
        
        <p>Su factura ha sido procesada correctamente y está lista para ser enviada a la Dirección General de Tributación.</p>
        
        <p>Si tiene alguna consulta, no dude en contactarnos.</p>
        
        <p>Saludos cordiales,<br>
        <strong>Equipo de INNOVA SMART CR</strong></p>
    </div>
    
    <div class="footer">
        <p>INNOVA SMART CR S.A. | info@innovasmartcr.com | Tel: (506) 2222-2222</p>
        <p>Este es un email automático, por favor no responder a esta dirección.</p>
    </div>
</body>
</html>';

// 📄 Ejemplo de email de texto plano
$emailTexto = '
INNOVA SMART CR S.A.
Facturación Electrónica

Estimado Cliente,

Le informamos que su factura electrónica ha sido generada y firmada exitosamente.

Detalles de la Factura:
- Número: 000010000000001
- Fecha: 15 de Enero, 2024
- Monto Total: ₡113,000.00
- Estado: Firmada y lista para envío a Hacienda

Su factura ha sido procesada correctamente y está lista para ser enviada a la Dirección General de Tributación.

Si tiene alguna consulta, no dude en contactarnos.

Saludos cordiales,
Equipo de INNOVA SMART CR

---
INNOVA SMART CR S.A.
info@innovasmartcr.com
Tel: (506) 2222-2222
';

// 🎯 Ejemplo de uso completo
function ejemploEnvioEmail() {
    try {
        // Configuración
        $apiUrl = 'http://localhost:8000/email';
        $apiKey = 'tu-api-key-super-secreta-123';
        
        // Crear cliente
        $emailClient = new EmailClient($apiUrl, $apiKey);
        
        echo "🚀 Iniciando ejemplo de envío de email...\n";
        echo "========================================\n";
        
        // Ejemplo 1: Email HTML
        echo "\n📧 Enviando email HTML...\n";
        $resultadoHTML = $emailClient->enviarEmail(
            'cliente@ejemplo.com',
            'Factura Electrónica Generada - INNOVA SMART CR',
            $emailHTML,
            ['is_html' => true]
        );
        
        // Ejemplo 2: Email de texto plano
        echo "\n📧 Enviando email de texto...\n";
        $resultadoTexto = $emailClient->enviarEmail(
            'cliente2@ejemplo.com',
            'Confirmación de Factura Electrónica',
            $emailTexto,
            ['is_html' => false]
        );
        
        // Ejemplo 3: Notificación de factura
        echo "\n📧 Enviando notificación de factura...\n";
        $facturaData = [
            'numero' => '000010000000001',
            'fecha' => '15 de Enero, 2024',
            'monto' => 113000.00,
            'estado' => 'Firmada y lista para envío a Hacienda'
        ];
        
        $resultadoFactura = $emailClient->enviarNotificacionFactura(
            'cliente3@ejemplo.com',
            $facturaData
        );
        
        echo "\n🎉 ¡Todos los emails enviados exitosamente!\n";
        return [
            'html' => $resultadoHTML,
            'texto' => $resultadoTexto,
            'factura' => $resultadoFactura
        ];
        
    } catch (Exception $e) {
        echo "💥 Error en el ejemplo: " . $e->getMessage() . "\n";
        return false;
    }
}

// 🎯 Ejecutar ejemplo si se ejecuta directamente
if (basename(__FILE__) == basename($_SERVER['SCRIPT_NAME'])) {
    ejemploEnvioEmail();
}
?>
