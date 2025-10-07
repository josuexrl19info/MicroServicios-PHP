<?php
// Aumentar límites de tiempo y memoria
set_time_limit(120); // 2 minutos
ini_set('memory_limit', '256M');

// Deshabilitar display de errores para evitar HTML en respuestas JSON
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/xml-signing-service.log');

// Incluir desencriptador de contraseñas
require_once __DIR__ . '/decrypt-password.php';

// Configuración de seguridad
$config = [
    'api_keys' => [
        'ae2cda74a93f34fc9093ea31358ba5b500d43a82ff1fc7a1bae1604e835105d2'
    ],
    'allowed_ips' => [
        // Agrega aquí las IPs permitidas, o deja vacío para permitir todas
        // '192.168.1.100',
        // '203.0.113.1',
    ],
    'rate_limit' => [
        'max_requests' => 100,
        'time_window' => 60, // segundos
    ],
    'cors_origins' => [
        'https://tu-dominio.com',
        'https://www.tu-dominio.com',
        'http://localhost:3000', // Para desarrollo
    ],
    'encryption' => [
        'master_key' => 'InvoSell2024-SecureKey-ChangeInProduction', // ← CAMBIA ESTA CLAVE
        'auto_decrypt' => true // Desencriptar automáticamente si detecta encriptación
    ]
];

// Manejar errores fatales
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Error interno del servidor']);
        exit;
    }
});

// Configurar CORS
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $config['cors_origins']) || empty($config['cors_origins'])) {
    header("Access-Control-Allow-Origin: $origin");
}
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-API-Key');
header('Access-Control-Max-Age: 86400');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Solo permitir POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

// Verificar API Key (soportar múltiples métodos de envío)
$api_key = $_SERVER['HTTP_X_API_KEY'] ?? '';

// Si no hay X-API-Key, buscar en Authorization Bearer
if (empty($api_key) && isset($_SERVER['HTTP_AUTHORIZATION'])) {
    if (preg_match('/Bearer\s(\S+)/', $_SERVER['HTTP_AUTHORIZATION'], $matches)) {
        $api_key = $matches[1];
    }
}

// Logs para debugging
error_log("=== XML Signing Request ===");
error_log("Auth header: " . (isset($_SERVER['HTTP_AUTHORIZATION']) ? $_SERVER['HTTP_AUTHORIZATION'] : "absent"));
error_log("X-API-Key header: " . (isset($_SERVER['HTTP_X_API_KEY']) ? substr($_SERVER['HTTP_X_API_KEY'], 0, 12) . '...' : "(none)"));
error_log("API Key usada: " . (empty($api_key) ? "(none)" : substr($api_key, 0, 12) . "..."));
error_log("API Keys configuradas: " . count($config['api_keys']));

if (!in_array($api_key, $config['api_keys'])) {
    error_log("❌ API Key RECHAZADA - No coincide con ninguna configurada");
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'API Key inválida o faltante']);
    exit;
}

error_log("✅ API Key ACEPTADA");

// Verificar IP (si está configurada)
if (!empty($config['allowed_ips'])) {
    $client_ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];
    if (!in_array($client_ip, $config['allowed_ips'])) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'IP no autorizada']);
        exit;
    }
}

// Rate Limiting
$rate_limit_file = sys_get_temp_dir() . '/rate_limit_' . md5($api_key) . '.json';
$rate_limit = json_decode(file_get_contents($rate_limit_file), true) ?? [];
$now = time();

// Limpiar entradas antiguas
$rate_limit = array_filter($rate_limit, function($time) use ($now, $config) {
    return $now - $time < $config['rate_limit']['time_window'];
});

// Verificar límite
if (count($rate_limit) >= $config['rate_limit']['max_requests']) {
    http_response_code(429);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Rate limit excedido. Máximo ' . $config['rate_limit']['max_requests'] . ' requests por minuto']);
    exit;
}

// Agregar request actual
$rate_limit[] = $now;
file_put_contents($rate_limit_file, json_encode($rate_limit));

header('Content-Type: application/json');

// Obtener datos del POST
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos JSON inválidos']);
    exit;
}

// Validar datos requeridos
$required_fields = ['xml', 'certificate_base64', 'password'];
foreach ($required_fields as $field) {
    if (!isset($input[$field]) || empty($input[$field])) {
        http_response_code(400);
        echo json_encode(['error' => "Campo requerido faltante: $field"]);
        exit;
    }
}

$xml = $input['xml'];
$certificate_base64 = $input['certificate_base64'];
$password = $input['password'];

// 🔐 Verificar si la contraseña está encriptada y desencriptarla
if ($config['encryption']['auto_decrypt'] && PasswordDecryptor::isEncrypted($password)) {
    try {
        error_log("Detectada contraseña encriptada, desencriptando...");
        $password = PasswordDecryptor::decrypt($password, $config['encryption']['master_key']);
        error_log("Contraseña desencriptada exitosamente");
    } catch (Exception $e) {
        error_log("Error desencriptando contraseña: " . $e->getMessage());
        http_response_code(400);
        echo json_encode(['error' => 'Error desencriptando contraseña: ' . $e->getMessage()]);
        exit;
    }
}

try {
    // Validar que el certificado no esté vacío
    if (empty($certificate_base64)) {
        throw new Exception('Certificado P12 vacío');
    }
    
    // Validar que la contraseña no esté vacía
    if (empty($password)) {
        throw new Exception('Contraseña vacía');
    }
    
    // Log básico para producción (sin datos sensibles)
    error_log("XML signing request - API Key: " . substr($api_key, 0, 8) . "... - Certificate length: " . strlen($certificate_base64) . " chars");
    
    // Crear archivo temporal para el P12 original
    $p12_original = tempnam(sys_get_temp_dir(), 'cert_orig_');
    $p12_data = base64_decode($certificate_base64);
    file_put_contents($p12_original, $p12_data);
    
    // Verificar el archivo P12 original
    $original_test_cmd = "openssl pkcs12 -in \"$p12_original\" -passin pass:\"$password\" -nokeys -nocerts -noout 2>&1";
    $original_test_result = shell_exec($original_test_cmd);
    
    // Crear archivo temporal para el P12 convertido (no legacy)
    $p12_temp = tempnam(sys_get_temp_dir(), 'cert_conv_');
    
    // Convertir P12 legacy a formato no legacy usando configuración legacy
    $openssl_config = __DIR__ . '/openssl-legacy.cnf';
    $convert_cmd = "OPENSSL_CONF=\"$openssl_config\" openssl pkcs12 -in \"$p12_original\" -passin pass:\"$password\" -out \"$p12_temp\" -passout pass:\"$password\" 2>&1";
    $convert_result = shell_exec($convert_cmd);
    
    // Usar el archivo original con configuración legacy
    copy($p12_original, $p12_temp);
    error_log("Using original P12 file with legacy configuration");
    
    // Guardar información del archivo original antes de limpiarlo
    $original_p12_size = filesize($p12_original);
    
    // Limpiar archivo original
    unlink($p12_original);
    
    // Crear archivo temporal para el XML
    $xml_temp = tempnam(sys_get_temp_dir(), 'xml_');
    file_put_contents($xml_temp, $xml);
    
    // Crear archivo temporal para el XML firmado
    $signed_xml_temp = tempnam(sys_get_temp_dir(), 'signed_');
    
    // Verificar que la contraseña es correcta descifrando el P12
    $test_cmd = "OPENSSL_CONF=\"$openssl_config\" openssl pkcs12 -in \"$p12_temp\" -passin pass:\"$password\" -nokeys -nocerts -noout 2>&1";
    $test_result = shell_exec($test_cmd);
    
    // Verificar certificado (sin logs sensibles)
    $info_cmd = "OPENSSL_CONF=\"$openssl_config\" openssl pkcs12 -in \"$p12_temp\" -passin pass:\"$password\" -nokeys -info 2>&1";
    $info_result = shell_exec($info_cmd);
    
    $cert_cmd = "OPENSSL_CONF=\"$openssl_config\" openssl pkcs12 -in \"$p12_temp\" -passin pass:\"$password\" -nokeys -clcerts 2>&1";
    $cert_result = shell_exec($cert_cmd);
    
    if (($test_result && strpos($test_result, 'error') !== false) || 
        ($test_result && strpos($test_result, 'invalid') !== false) || 
        ($test_result && strpos($test_result, 'bad decrypt') !== false)) {
        throw new Exception('Contraseña incorrecta para el certificado P12');
    }
    
    // Ejecutar el firmador PHP
    $signer_script = __DIR__ . '/signer.php';
    $command = "php \"$signer_script\" \"$p12_temp\" \"$password\" \"$xml_temp\" \"$signed_xml_temp\" 2>&1";
    
    error_log("Ejecutando proceso de firma XML");
    
    $output = [];
    $return_code = 0;
    exec($command, $output, $return_code);
    
    if ($return_code !== 0) {
        error_log("Error en proceso de firma - Return code: $return_code");
    }
    
    if ($return_code !== 0) {
        throw new Exception('Error ejecutando firmador: ' . implode("\n", $output));
    }
    
    // Leer el XML firmado
    if (!file_exists($signed_xml_temp)) {
        throw new Exception('No se generó el archivo firmado');
    }
    
    $signed_xml = file_get_contents($signed_xml_temp);
    
    // Limpiar archivos temporales
    if (file_exists($p12_temp)) unlink($p12_temp);
    unlink($xml_temp);
    unlink($signed_xml_temp);
    
    // Log de éxito
    error_log("XML signed successfully - API Key: " . substr($api_key, 0, 8) . "...");
    
    // Devolver resultado exitoso
    echo json_encode([
        'success' => true,
        'signed_xml' => $signed_xml,
        'message' => 'XML firmado exitosamente',
        'timestamp' => date('c'),
        'rate_limit_remaining' => $config['rate_limit']['max_requests'] - count($rate_limit)
    ]);
    
} catch (Exception $e) {
    // Limpiar archivos temporales en caso de error
    if (isset($p12_temp) && file_exists($p12_temp)) unlink($p12_temp);
    if (isset($xml_temp) && file_exists($xml_temp)) unlink($xml_temp);
    if (isset($signed_xml_temp) && file_exists($signed_xml_temp)) unlink($signed_xml_temp);
    
    error_log("XML signing error: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Error firmando XML: ' . $e->getMessage(),
        'timestamp' => date('c')
    ]);
}
?>
