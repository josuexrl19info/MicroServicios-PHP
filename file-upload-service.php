<?php
// 📁 Servicio de Subida de Archivos
// Endpoint para subir archivos temporalmente antes de enviar por email

// Aumentar límites de tiempo y memoria
set_time_limit(120);
ini_set('memory_limit', '256M');

// Deshabilitar display de errores para evitar HTML en respuestas JSON
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Configuración de seguridad
$config = [
    'api_keys' => [
        'tu-api-key-super-secreta-123',
        'otra-api-key-para-desarrollo-456'
    ],
    'allowed_ips' => [
        // Agrega aquí las IPs permitidas, o deja vacío para permitir todas
    ],
    'rate_limit' => [
        'max_requests' => 20,
        'time_window' => 60, // segundos
    ],
    'cors_origins' => [
        'https://innovasmartcr.com',
        'https://www.innovasmartcr.com',
        'http://localhost:3000', // Para desarrollo
    ],
    'upload' => [
        'max_file_size' => 10 * 1024 * 1024, // 10MB por archivo
        'max_total_size' => 50 * 1024 * 1024, // 50MB total
        'allowed_types' => ['pdf', 'xml', 'html', 'txt'],
        'temp_dir' => sys_get_temp_dir() . '/email_uploads/',
        'cleanup_after' => 3600 // 1 hora
    ]
];

// Crear directorio temporal si no existe
if (!is_dir($config['upload']['temp_dir'])) {
    mkdir($config['upload']['temp_dir'], 0755, true);
}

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

// Verificar API Key
$api_key = $_SERVER['HTTP_X_API_KEY'] ?? '';
if (!in_array($api_key, $config['api_keys'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'API Key inválida o faltante']);
    exit;
}

// Rate Limiting
$rate_limit_file = sys_get_temp_dir() . '/upload_rate_limit_' . md5($api_key) . '.json';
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
    echo json_encode(['error' => 'Rate limit excedido. Máximo ' . $config['rate_limit']['max_requests'] . ' uploads por minuto']);
    exit;
}

// Agregar request actual
$rate_limit[] = $now;
file_put_contents($rate_limit_file, json_encode($rate_limit));

header('Content-Type: application/json');

// Limpiar archivos antiguos
limpiarArchivosAntiguos($config['upload']['temp_dir'], $config['upload']['cleanup_after']);

try {
    // Obtener datos del POST
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Datos JSON inválidos']);
        exit;
    }
    
    // Validar datos requeridos
    if (!isset($input['files']) || !is_array($input['files'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Campo "files" requerido y debe ser un array']);
        exit;
    }
    
    $files = $input['files'];
    $uploaded_files = [];
    $total_size = 0;
    
    // Procesar cada archivo
    foreach ($files as $index => $fileData) {
        if (!isset($fileData['content']) || !isset($fileData['filename'])) {
            throw new Exception("Archivo $index: campos 'content' y 'filename' requeridos");
        }
        
        $filename = $fileData['filename'];
        $content = $fileData['content'];
        $mime_type = $fileData['mime_type'] ?? 'application/octet-stream';
        
        // Validar tipo de archivo
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (!in_array($extension, $config['upload']['allowed_types'])) {
            throw new Exception("Tipo de archivo no permitido: $extension");
        }
        
        // Decodificar base64
        $file_content = base64_decode($content);
        if ($file_content === false) {
            throw new Exception("Contenido base64 inválido para archivo: $filename");
        }
        
        // Verificar tamaño
        $file_size = strlen($file_content);
        if ($file_size > $config['upload']['max_file_size']) {
            throw new Exception("Archivo $filename excede el tamaño máximo: " . formatBytes($file_size));
        }
        
        $total_size += $file_size;
        if ($total_size > $config['upload']['max_total_size']) {
            throw new Exception("Tamaño total excede el límite: " . formatBytes($total_size));
        }
        
        // Generar nombre único
        $unique_id = uniqid('file_', true);
        $temp_filename = $unique_id . '_' . $filename;
        $temp_path = $config['upload']['temp_dir'] . $temp_filename;
        
        // Guardar archivo temporal
        if (file_put_contents($temp_path, $file_content) === false) {
            throw new Exception("Error guardando archivo: $filename");
        }
        
        $uploaded_files[] = [
            'original_name' => $filename,
            'temp_name' => $temp_filename,
            'temp_path' => $temp_path,
            'size' => $file_size,
            'mime_type' => $mime_type,
            'upload_id' => $unique_id
        ];
    }
    
    // Log básico para producción
    error_log("File upload - API Key: " . substr($api_key, 0, 8) . "... - Files: " . count($uploaded_files) . " - Total size: " . formatBytes($total_size));
    
    echo json_encode([
        'success' => true,
        'message' => 'Archivos subidos exitosamente',
        'uploaded_files' => $uploaded_files,
        'total_size' => $total_size,
        'total_size_formatted' => formatBytes($total_size),
        'timestamp' => date('c'),
        'rate_limit_remaining' => $config['rate_limit']['max_requests'] - count($rate_limit)
    ]);
    
} catch (Exception $e) {
    error_log("File upload error: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Error subiendo archivos: ' . $e->getMessage(),
        'timestamp' => date('c')
    ]);
}

/**
 * Limpiar archivos antiguos
 */
function limpiarArchivosAntiguos($temp_dir, $max_age) {
    if (!is_dir($temp_dir)) return;
    
    $files = glob($temp_dir . '*');
    $now = time();
    
    foreach ($files as $file) {
        if (is_file($file) && ($now - filemtime($file)) > $max_age) {
            unlink($file);
        }
    }
}

/**
 * Formatear bytes a formato legible
 */
function formatBytes($bytes, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    
    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, $precision) . ' ' . $units[$i];
}
?>
