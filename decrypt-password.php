<?php
/**
 * 🔐 Desencriptador de Contraseñas AES-GCM
 * 
 * Desencripta contraseñas que fueron encriptadas con:
 * - AES-GCM con PBKDF2
 * - 100,000 iteraciones SHA-256
 * - Estructura: [16 bytes salt][12 bytes IV][datos encriptados]
 */

class PasswordDecryptor {
    
    /**
     * Desencriptar contraseña usando AES-GCM con PBKDF2
     * 
     * @param string $encryptedData Datos encriptados en Base64
     * @param string $masterKey Clave maestra para desencriptar
     * @return string Contraseña desencriptada
     * @throws Exception Si hay error en la desencriptación
     */
    public static function decrypt($encryptedData, $masterKey) {
        try {
            // Decodificar Base64
            $binaryData = base64_decode($encryptedData);
            
            if ($binaryData === false) {
                throw new Exception('Error decodificando Base64');
            }
            
            // Verificar longitud mínima (salt + IV + al menos 1 byte de datos)
            if (strlen($binaryData) < 29) { // 16 + 12 + 1
                throw new Exception('Datos encriptados muy cortos');
            }
            
            // Extraer componentes
            $salt = substr($binaryData, 0, 16);           // Primeros 16 bytes
            $iv = substr($binaryData, 16, 12);            // Siguientes 12 bytes
            $encryptedPassword = substr($binaryData, 28); // Resto son los datos encriptados
            
            // Generar clave usando PBKDF2
            $key = hash_pbkdf2('sha256', $masterKey, $salt, 100000, 32, true);
            
            // Desencriptar usando AES-GCM
            // En AES-GCM, el tag está al final de los datos encriptados
            $tagLength = 16; // El tag de AES-GCM siempre es 16 bytes
            $tag = substr($encryptedPassword, -$tagLength);
            $encryptedData = substr($encryptedPassword, 0, -$tagLength);
            
            $decryptedPassword = openssl_decrypt(
                $encryptedData,
                'aes-256-gcm',
                $key,
                OPENSSL_RAW_DATA,
                $iv,
                $tag
            );
            
            if ($decryptedPassword === false) {
                throw new Exception('Error desencriptando con AES-GCM: ' . openssl_error_string());
            }
            
            return $decryptedPassword;
            
        } catch (Exception $e) {
            throw new Exception('Error desencriptando contraseña: ' . $e->getMessage());
        }
    }
    
    /**
     * Verificar si los datos parecen estar encriptados
     * 
     * @param string $data Datos a verificar
     * @return bool True si parece encriptado
     */
    public static function isEncrypted($data) {
        // Verificar si es Base64 válido y tiene la longitud mínima
        $decoded = base64_decode($data, true);
        return $decoded !== false && strlen($decoded) >= 29;
    }
    
    /**
     * Probar desencriptación con diferentes métodos
     * 
     * @param string $encryptedData Datos encriptados
     * @param string $masterKey Clave maestra
     * @return array Resultados de las pruebas
     */
    public static function testDecryption($encryptedData, $masterKey) {
        $results = [];
        
        try {
            // Método 1: AES-GCM estándar
            $result = self::decrypt($encryptedData, $masterKey);
            $results['aes_gcm'] = [
                'success' => true,
                'password' => $result,
                'length' => strlen($result)
            ];
        } catch (Exception $e) {
            $results['aes_gcm'] = [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
        
        // Método 2: Intentar con diferentes configuraciones
        try {
            $binaryData = base64_decode($encryptedData);
            $salt = substr($binaryData, 0, 16);
            $iv = substr($binaryData, 16, 12);
            $encryptedPassword = substr($binaryData, 28);
            
            // Intentar con menos iteraciones
            $key = hash_pbkdf2('sha256', $masterKey, $salt, 10000, 32, true);
            $tagLength = 16;
            $tag = substr($encryptedPassword, -$tagLength);
            $encryptedData = substr($encryptedPassword, 0, -$tagLength);
            
            $decryptedPassword = openssl_decrypt(
                $encryptedData,
                'aes-256-gcm',
                $key,
                OPENSSL_RAW_DATA,
                $iv,
                $tag
            );
            
            if ($decryptedPassword !== false) {
                $results['aes_gcm_10k'] = [
                    'success' => true,
                    'password' => $decryptedPassword,
                    'length' => strlen($decryptedPassword)
                ];
            }
        } catch (Exception $e) {
            $results['aes_gcm_10k'] = [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
        
        return $results;
    }
}

// 🧪 Función de prueba
function testarDesencriptacion() {
    echo "🔐 Probando desencriptación de contraseñas...\n";
    echo "============================================\n";
    
    // Ejemplo de datos encriptados (reemplaza con los reales)
    $encryptedPassword = "tu_dato_encriptado_en_base64_aqui";
    $masterKey = "tu_master_key_aqui";
    
    if (PasswordDecryptor::isEncrypted($encryptedPassword)) {
        echo "✅ Los datos parecen estar encriptados\n";
        
        $results = PasswordDecryptor::testDecryption($encryptedPassword, $masterKey);
        
        foreach ($results as $method => $result) {
            echo "\n🔧 Método: $method\n";
            if ($result['success']) {
                echo "✅ Éxito!\n";
                echo "📝 Contraseña: " . substr($result['password'], 0, 10) . "...\n";
                echo "📏 Longitud: " . $result['length'] . " caracteres\n";
            } else {
                echo "❌ Error: " . $result['error'] . "\n";
            }
        }
    } else {
        echo "❌ Los datos no parecen estar encriptados\n";
    }
}

// 🎯 Ejecutar prueba si se ejecuta directamente
if (basename(__FILE__) == basename($_SERVER['SCRIPT_NAME'])) {
    testarDesencriptacion();
}
?>
