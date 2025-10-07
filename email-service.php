<?php
// 📧 Servicio de Envío de Correos - Gmail SMTP
// Endpoint para enviar correos usando Gmail SMTP únicamente

// Aumentar límites de tiempo y memoria
set_time_limit(60);
ini_set('memory_limit', '128M');

// Deshabilitar display de errores para evitar HTML en respuestas JSON
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/email-service.log');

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
        'max_requests' => 50,
        'time_window' => 60, // segundos
    ],
    'cors_origins' => [
        'https://innovasmartcr.com',
        'https://www.innovasmartcr.com',
        'http://localhost:3000', // Para desarrollo
    ],
    'email' => [
        'method'        => 'sendgrid', // opciones: sendgrid | smtp
        'from_name'     => 'InvoSell - Facturación',
        'from_email'    => 'facturas@innovasmartcr.com', // Alias configurado en Google Workspace
        'reply_to'      => 'noreply@innovasmartcr.com',
        // Configuración SendGrid
        'sendgrid_api_key' => getenv('SENDGRID_API_KEY') ?: 'REEMPLAZA_CON_TU_SENDGRID_API_KEY',
        // Configuración SMTP Gmail (fallback opcional)
        'smtp_host' => 'smtp.gmail.com',
        'smtp_port' => 587,
        'smtp_username' => 'jorozco@innovasmartcr.com',
        'smtp_password' => 'p no t x d va c c d j t b h s​​'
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

// Leer cuerpo una sola vez y reusar
echo ""; // no output, mantener archivo válido
$__raw_body = file_get_contents('php://input');
$__json_body = json_decode($__raw_body, true);

// Verificar API Key (aceptar X-API-Key, Authorization: Bearer, api_key en body o query)
$rawAuth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
$bearer = '';
if ($rawAuth && stripos($rawAuth, 'Bearer ') === 0) {
    $bearer = trim(substr($rawAuth, 7));
}
$bodyApiKey = is_array($__json_body) ? ($__json_body['api_key'] ?? '') : '';
$queryApiKey = $_GET['api_key'] ?? '';
$api_key = $_SERVER['HTTP_X_API_KEY'] ?? ($bearer ?: ($bodyApiKey ?: $queryApiKey));
// Logs temporales de diagnóstico (eliminar luego)
error_log("Auth header: " . ($rawAuth ? 'present' : 'absent'));
error_log("X-API-Key header: " . (isset($_SERVER['HTTP_X_API_KEY']) ? substr($_SERVER['HTTP_X_API_KEY'], 0, 12) . '...' : '(none)'));
error_log("Bearer: " . ($bearer ? substr($bearer, 0, 12) . '...' : '(none)'));
error_log("Body api_key: " . ($bodyApiKey ? substr($bodyApiKey, 0, 12) . '...' : '(none)'));
error_log("Query api_key: " . ($queryApiKey ? substr($queryApiKey, 0, 12) . '...' : '(none)'));
error_log("API Key usada: " . ($api_key ? substr($api_key, 0, 12) . '...' : '(none)'));

if (!in_array($api_key, $config['api_keys'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'API Key inválida o faltante']);
    exit;
}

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
$rate_limit_file = sys_get_temp_dir() . '/email_rate_limit_' . md5($api_key) . '.json';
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
    echo json_encode(['error' => 'Rate limit excedido. Máximo ' . $config['rate_limit']['max_requests'] . ' emails por minuto']);
    exit;
}

// Agregar request actual
$rate_limit[] = $now;
file_put_contents($rate_limit_file, json_encode($rate_limit));

header('Content-Type: application/json');

// Obtener datos del POST (usar cuerpo ya leído)
$input = $__json_body;

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos JSON inválidos']);
    exit;
}

// Validar datos requeridos
$required_fields = ['to', 'subject', 'message'];
foreach ($required_fields as $field) {
    if (!isset($input[$field]) || empty($input[$field])) {
        http_response_code(400);
        echo json_encode(['error' => "Campo requerido faltante: $field"]);
        exit;
    }
}

$to = $input['to'];
$subject = $input['subject'];
$message = $input['message'];
$is_html = $input['is_html'] ?? true; // Por defecto HTML

// BCC (copia oculta) - opcional
$bcc = $input['bcc'] ?? null;
$bcc_array = [];
if ($bcc) {
    // Si es string, convertir a array
    if (is_string($bcc)) {
        $bcc_array = array_map('trim', explode(',', $bcc));
    } elseif (is_array($bcc)) {
        $bcc_array = array_map('trim', $bcc);
    }
    
    // Validar emails
    $bcc_array = array_filter($bcc_array, function($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    });
    
    if (!empty($bcc_array)) {
        error_log("📧 BCC: " . count($bcc_array) . " destinatarios en copia oculta: " . implode(", ", $bcc_array));
    }
}

// Archivos directos (nuevo formato)
$pdf_base64 = $input['pdf_base64'] ?? null;
$xml1_base64 = $input['xml1_base64'] ?? null;
$xml2_base64 = $input['xml2_base64'] ?? null;
$pdf_filename = $input['pdf_filename'] ?? 'documento.pdf';
$xml1_filename = $input['xml1_filename'] ?? 'documento1.xml';
$xml2_filename = $input['xml2_filename'] ?? 'documento2.xml';

// Adjuntos adicionales (compatibilidad)
$attachments = $input['attachments'] ?? [];
$uploaded_files = $input['uploaded_files'] ?? [];

// Validar email
if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Email de destino inválido']);
    exit;
}

try {
    // Log básico para producción
    error_log("Email request - API Key: " . substr($api_key, 0, 8) . "... - To: $to - Subject: " . substr($subject, 0, 50) . "...");
    
    // Log de archivos recibidos
    $archivos_recibidos = [];
    if ($pdf_base64) {
        $archivos_recibidos[] = "PDF: " . $pdf_filename . " (" . strlen($pdf_base64) . " chars base64)";
    }
    if ($xml1_base64) {
        $archivos_recibidos[] = "XML1: " . $xml1_filename . " (" . strlen($xml1_base64) . " chars base64)";
    }
    if ($xml2_base64) {
        $archivos_recibidos[] = "XML2: " . $xml2_filename . " (" . strlen($xml2_base64) . " chars base64)";
    }
    
    if (!empty($archivos_recibidos)) {
        error_log("Archivos recibidos: " . implode(", ", $archivos_recibidos));
    } else {
        error_log("No se recibieron archivos adjuntos - Solo se enviará el mensaje HTML");
    }
    
    // Preparar archivos directos
    $direct_attachments = [];
    
    // Agregar PDF si está presente
    if ($pdf_base64) {
        $direct_attachments[] = [
            'content' => $pdf_base64,
            'filename' => $pdf_filename
        ];
        error_log("✅ PDF agregado como adjunto: " . $pdf_filename);
    }
    
    // Agregar XML1 si está presente
    if ($xml1_base64) {
        $direct_attachments[] = [
            'content' => $xml1_base64,
            'filename' => $xml1_filename
        ];
        error_log("✅ XML1 agregado como adjunto: " . $xml1_filename);
    }
    
    // Agregar XML2 si está presente
    if ($xml2_base64) {
        $direct_attachments[] = [
            'content' => $xml2_base64,
            'filename' => $xml2_filename
        ];
        error_log("✅ XML2 agregado como adjunto: " . $xml2_filename);
    }
    
    // Combinar con adjuntos adicionales
    $all_attachments = array_merge($direct_attachments, $attachments);
    
    // Log del total de adjuntos
    error_log("📎 Total de adjuntos a enviar: " . count($all_attachments) . " archivos");
    if (!empty($all_attachments)) {
        $nombres_adjuntos = array_map(function($att) { return $att['filename']; }, $all_attachments);
        error_log("📎 Archivos adjuntos: " . implode(", ", $nombres_adjuntos));
    }
    
    // Enviar email según método
    $email_method = $config['email']['method'] ?? 'smtp';
    if ($email_method === 'sendgrid') {
        $result = enviarEmailSendGrid($to, $subject, $message, $is_html, $all_attachments, $uploaded_files, $config, $bcc_array);
    } else {
        $result = enviarEmailGmail($to, $subject, $message, $is_html, $all_attachments, $uploaded_files, $config, $bcc_array);
    }
    
    if ($result['success']) {
        error_log("Email sent successfully - To: $to");
        
        echo json_encode([
            'success' => true,
            'message' => 'Email enviado exitosamente',
            'message_id' => $result['message_id'],
            'timestamp' => date('c'),
            'rate_limit_remaining' => $config['rate_limit']['max_requests'] - count($rate_limit)
        ]);
    } else {
        throw new Exception($result['error']);
    }
    
} catch (Exception $e) {
    error_log("Email sending error: " . $e->getMessage());
    
    http_response_code(500);
    echo json_encode([
        'error' => 'Error enviando email: ' . $e->getMessage(),
        'timestamp' => date('c')
    ]);
}

/**
 * Enviar email usando Gmail SMTP con PHPMailer
 */
function enviarEmailGmail($to, $subject, $message, $is_html, $attachments, $uploaded_files, $config, $bcc_array = []) {
    try {
        // Cargar PHPMailer
        if (file_exists(__DIR__ . '/vendor/autoload.php')) {
            require_once __DIR__ . '/vendor/autoload.php';
        } else {
            throw new Exception('PHPMailer no está disponible');
        }
        
        // Verificar que PHPMailer esté disponible
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            throw new Exception('Clase PHPMailer no encontrada');
        }
        
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        
        // Configuración del servidor SMTP Gmail
        $mail->isSMTP();
        $mail->Host = $config['email']['smtp_host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['email']['smtp_username'];
        $mail->Password = $config['email']['smtp_password'];
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $config['email']['smtp_port'];
        $mail->CharSet = 'UTF-8';
        
        // Configuración adicional para Gmail
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];
        
        // Remitente
        $mail->setFrom($config['email']['from_email'], $config['email']['from_name']);
        $mail->addReplyTo($config['email']['reply_to'], $config['email']['from_name']);
        
        // Destinatario
        $mail->addAddress($to);
        
        // BCC (copia oculta)
        if (!empty($bcc_array)) {
            foreach ($bcc_array as $bcc_email) {
                $mail->addBCC($bcc_email);
                error_log("📧 BCC agregado a PHPMailer: " . $bcc_email);
            }
        }
        
        // Asunto y mensaje
        $mail->Subject = $subject;
        
        if ($is_html) {
            $mail->isHTML(true);
            $mail->Body = $message;
            $mail->AltBody = strip_tags($message);
        } else {
            $mail->isHTML(false);
            $mail->Body = $message;
        }
        
        // Adjuntos directos (base64)
        foreach ($attachments as $attachment) {
            if (isset($attachment['content']) && isset($attachment['filename'])) {
                $mail->addStringAttachment(
                    base64_decode($attachment['content']),
                    $attachment['filename']
                );
                error_log("📎 Adjunto agregado a PHPMailer: " . $attachment['filename'] . " (" . strlen($attachment['content']) . " chars base64)");
            }
        }
        
        // Archivos subidos previamente
        foreach ($uploaded_files as $uploaded_file) {
            if (isset($uploaded_file['temp_path']) && file_exists($uploaded_file['temp_path'])) {
                $mail->addAttachment(
                    $uploaded_file['temp_path'],
                    $uploaded_file['original_name']
                );
                error_log("📎 Archivo temporal agregado a PHPMailer: " . $uploaded_file['original_name']);
            }
        }
        
        // Enviar
        error_log("🚀 Enviando email con PHPMailer...");
        $mail->send();
        error_log("✅ Email enviado exitosamente con PHPMailer");
        
        // Limpiar archivos temporales después del envío
        foreach ($uploaded_files as $uploaded_file) {
            if (isset($uploaded_file['temp_path']) && file_exists($uploaded_file['temp_path'])) {
                unlink($uploaded_file['temp_path']);
                error_log("🗑️ Archivo temporal eliminado: " . $uploaded_file['original_name']);
            }
        }
        
        return [
            'success' => true,
            'message_id' => $mail->getLastMessageID()
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}

/**
 * Enviar email usando SendGrid API v3
 */
function enviarEmailSendGrid($to, $subject, $message, $is_html, $attachments, $uploaded_files, $config, $bcc_array = []) {
    $apiKey = $config['email']['sendgrid_api_key'] ?? '';
    if (!$apiKey || $apiKey === 'REEMPLAZA_CON_TU_SENDGRID_API_KEY') {
        return [ 'success' => false, 'error' => 'SENDGRID_API_KEY no configurada' ];
    }

    // Construir payload
    $personalizations = [
        'to' => [[ 'email' => $to ]],
        'subject' => $subject
    ];
    
    // Agregar BCC si existen
    if (!empty($bcc_array)) {
        $personalizations['bcc'] = array_map(function($email) {
            return ['email' => $email];
        }, $bcc_array);
        error_log("📧 BCC agregados a SendGrid: " . implode(", ", $bcc_array));
    }
    
    $payload = [
        'from' => [
            'email' => $config['email']['from_email'],
            'name'  => $config['email']['from_name']
        ],
        'reply_to' => [
            'email' => $config['email']['reply_to'],
            'name'  => $config['email']['from_name']
        ],
        'personalizations' => [$personalizations],
        'content' => [[
            'type' => $is_html ? 'text/html' : 'text/plain',
            'value' => $message
        ]]
    ];

    // Adjuntar archivos directos base64
    $sgAttachments = [];
    $detectMime = function($filename) {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if ($ext === 'pdf') return 'application/pdf';
        if ($ext === 'xml') return 'application/xml';
        if ($ext === 'txt') return 'text/plain';
        return 'application/octet-stream';
    };

    foreach ($attachments as $att) {
        if (!isset($att['content']) || !isset($att['filename'])) continue;
        $sgAttachments[] = [
            'content' => $att['content'], // ya viene en base64
            'filename' => $att['filename'],
            'type' => $detectMime($att['filename'])
        ];
        error_log("📎 Adjunto agregado a SendGrid: " . $att['filename']);
    }

    // Adjuntar archivos subidos (leer y convertir a base64)
    foreach ($uploaded_files as $uploaded_file) {
        if (isset($uploaded_file['temp_path']) && file_exists($uploaded_file['temp_path'])) {
            $content = base64_encode(file_get_contents($uploaded_file['temp_path']));
            $filename = $uploaded_file['original_name'] ?? basename($uploaded_file['temp_path']);
            $sgAttachments[] = [
                'content' => $content,
                'filename' => $filename,
                'type' => $detectMime($filename)
            ];
            error_log("📎 Archivo temporal agregado a SendGrid: " . $filename);
        }
    }

    if (!empty($sgAttachments)) {
        $payload['attachments'] = $sgAttachments;
    }

    // Llamada HTTP a SendGrid
    $ch = curl_init('https://api.sendgrid.com/v3/mail/send');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
        return [ 'success' => false, 'error' => 'cURL error: ' . $err ];
    }

    if ($httpCode >= 200 && $httpCode < 300) {
        return [ 'success' => true, 'message_id' => 'sendgrid_' . time() ];
    }

    return [ 'success' => false, 'error' => 'SendGrid HTTP ' . $httpCode . ' - ' . $response ];
}
?>