<?php
// 🧪 Script de prueba para el servicio de email
// Ejecuta este script para probar el envío de emails

echo "📧 Prueba del Servicio de Email\n";
echo "==============================\n\n";

// Configuración
$apiUrl = 'http://localhost:8000/email-service.php';
$apiKey = 'tu-api-key-super-secreta-123';

// Datos de prueba
$testData = [
    'to' => 'test@ejemplo.com',
    'subject' => 'Prueba de Email - INNOVA SMART CR',
    'message' => '
    <h2>Prueba de Email</h2>
    <p>Este es un email de prueba del servicio de INNOVA SMART CR.</p>
    <p>Si recibes este email, el servicio está funcionando correctamente.</p>
    <p>Fecha: ' . date('Y-m-d H:i:s') . '</p>
    ',
    'is_html' => true
];

echo "🔗 URL del servicio: $apiUrl\n";
echo "🔑 API Key: " . substr($apiKey, 0, 8) . "...\n";
echo "📧 Email de prueba: " . $testData['to'] . "\n\n";

// Realizar petición
echo "📤 Enviando petición de prueba...\n";

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $apiUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($testData),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'X-API-Key: ' . $apiKey
    ],
    CURLOPT_TIMEOUT => 30,
    CURLOPT_CONNECTTIMEOUT => 10
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "📊 Resultado:\n";
echo "=============\n";
echo "Código HTTP: $httpCode\n";

if ($error) {
    echo "❌ Error cURL: $error\n";
} else {
    $result = json_decode($response, true);
    
    if ($result) {
        if (isset($result['success']) && $result['success']) {
            echo "✅ Email enviado exitosamente!\n";
            echo "📧 Message ID: " . ($result['message_id'] ?? 'N/A') . "\n";
            echo "⏰ Timestamp: " . ($result['timestamp'] ?? 'N/A') . "\n";
            echo "🔄 Emails restantes: " . ($result['rate_limit_remaining'] ?? 'N/A') . "\n";
        } else {
            echo "❌ Error: " . ($result['error'] ?? 'Error desconocido') . "\n";
        }
    } else {
        echo "❌ Respuesta inválida del servidor\n";
        echo "📄 Respuesta cruda: $response\n";
    }
}

echo "\n🔧 Información de configuración:\n";
echo "================================\n";
echo "Para que funcione correctamente, configura en email-service.php:\n";
echo "\n";
echo "1. SMTP Host: smtp-mail.outlook.com\n";
echo "2. SMTP Port: 587\n";
echo "3. Username: tu-email@outlook.com\n";
echo "4. Password: tu_contraseña_de_aplicacion\n";
echo "\n";
echo "💡 Para Microsoft/Outlook:\n";
echo "   - Ve a: https://account.microsoft.com/security\n";
echo "   - Activa la autenticación de dos factores\n";
echo "   - Genera una contraseña de aplicación\n";
echo "   - Usa esa contraseña (no tu contraseña normal)\n";
echo "\n";
echo "🎯 Endpoint: http://localhost:8000/email-service.php\n";
echo "📚 Ejemplos:\n";
echo "   - ejemplo-envio-email.js\n";
echo "   - ejemplo-envio-email-php.php\n";

echo "\n✅ ¡Prueba completada!\n";
?>
