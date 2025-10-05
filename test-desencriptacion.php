<?php
// 🧪 Script de prueba para desencriptación de contraseñas
// Ejecuta este script para probar la desencriptación

require_once __DIR__ . '/decrypt-password.php';

echo "🔐 Prueba de Desencriptación de Contraseñas\n";
echo "==========================================\n\n";

// Configuración
$masterKey = 'tu-master-key-para-desencriptar-contraseñas'; // ← Misma clave que en el servicio

// Ejemplo de contraseña encriptada (reemplaza con la real)
$encryptedPassword = "tu_contraseña_encriptada_en_base64_aqui";

echo "🔑 Master Key: " . substr($masterKey, 0, 10) . "...\n";
echo "🔐 Contraseña encriptada: " . substr($encryptedPassword, 0, 20) . "...\n\n";

// Verificar si parece estar encriptada
if (PasswordDecryptor::isEncrypted($encryptedPassword)) {
    echo "✅ Los datos parecen estar encriptados\n";
    
    // Probar desencriptación
    $results = PasswordDecryptor::testDecryption($encryptedPassword, $masterKey);
    
    echo "\n🔧 Resultados de las pruebas:\n";
    echo "============================\n";
    
    foreach ($results as $method => $result) {
        echo "\n📋 Método: $method\n";
        echo "-------------------\n";
        
        if ($result['success']) {
            echo "✅ Éxito!\n";
            echo "📝 Contraseña desencriptada: " . substr($result['password'], 0, 10) . "...\n";
            echo "📏 Longitud: " . $result['length'] . " caracteres\n";
            echo "🔍 Contraseña completa: " . $result['password'] . "\n";
        } else {
            echo "❌ Error: " . $result['error'] . "\n";
        }
    }
    
    // Intentar desencriptación directa
    echo "\n🎯 Desencriptación directa:\n";
    echo "===========================\n";
    
    try {
        $decryptedPassword = PasswordDecryptor::decrypt($encryptedPassword, $masterKey);
        echo "✅ Contraseña desencriptada: $decryptedPassword\n";
        echo "📏 Longitud: " . strlen($decryptedPassword) . " caracteres\n";
        
        // Verificar si parece una contraseña válida
        if (strlen($decryptedPassword) >= 4 && strlen($decryptedPassword) <= 50) {
            echo "✅ La contraseña parece válida\n";
        } else {
            echo "⚠️ La contraseña podría no ser válida (longitud inusual)\n";
        }
        
    } catch (Exception $e) {
        echo "❌ Error en desencriptación directa: " . $e->getMessage() . "\n";
    }
    
} else {
    echo "❌ Los datos no parecen estar encriptados\n";
    echo "💡 Verifica que:\n";
    echo "   - La contraseña esté en Base64 válido\n";
    echo "   - Tenga al menos 29 caracteres decodificados\n";
    echo "   - Siga el formato: [16 bytes salt][12 bytes IV][datos encriptados]\n";
}

echo "\n🔧 Información de depuración:\n";
echo "=============================\n";

if ($encryptedPassword !== "tu_contraseña_encriptada_en_base64_aqui") {
    $decoded = base64_decode($encryptedPassword, true);
    if ($decoded !== false) {
        echo "📏 Longitud de datos decodificados: " . strlen($decoded) . " bytes\n";
        echo "🔍 Primeros 16 bytes (salt): " . bin2hex(substr($decoded, 0, 16)) . "\n";
        echo "🔍 Siguientes 12 bytes (IV): " . bin2hex(substr($decoded, 16, 12)) . "\n";
        echo "🔍 Resto (datos encriptados): " . strlen(substr($decoded, 28)) . " bytes\n";
    } else {
        echo "❌ No es Base64 válido\n";
    }
} else {
    echo "⚠️ Usando contraseña de ejemplo. Reemplaza con tu contraseña real.\n";
}

echo "\n💡 Para usar con tu contraseña real:\n";
echo "====================================\n";
echo "1. Reemplaza \$encryptedPassword con tu contraseña encriptada real\n";
echo "2. Reemplaza \$masterKey con tu master key real\n";
echo "3. Ejecuta: php test-desencriptacion.php\n";
echo "4. Si funciona, la misma configuración funcionará en el servicio\n";

echo "\n🎯 Próximos pasos:\n";
echo "==================\n";
echo "1. ✅ Configura la master key en php-signing-service-secure.php\n";
echo "2. ✅ Envía la contraseña encriptada desde tu aplicación\n";
echo "3. ✅ El servicio detectará y desencriptará automáticamente\n";
echo "4. ✅ Usará la contraseña desencriptada para firmar el XML\n";
?>
