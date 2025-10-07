<?php
// 🚀 Router principal para los microservicios
// Maneja las rutas para diferentes servicios

// Obtener la ruta solicitada
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);

// Remover la barra inicial
$path = ltrim($path, '/');

// Router de servicios
switch ($path) {
    case 'sign':
    case 'sign-xml':
    case 'php-signing-service-secure.php':
        // Servicio de firma XML
        require_once __DIR__ . '/php-signing-service-secure.php';
        break;
        
    case 'email':
    case 'send-email':
    case 'email-service.php':
        // Servicio de email
        require_once __DIR__ . '/email-service.php';
        break;
        
    case 'upload':
    case 'upload-files':
    case 'file-upload-service.php':
        // Servicio de subida de archivos
        require_once __DIR__ . '/file-upload-service.php';
        break;
        
    case 'test-sign':
        // Página de prueba para firma XML
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Prueba - Servicio de Firma XML</title>
            <meta charset="UTF-8">
        </head>
        <body>
            <h1>🔐 Servicio de Firma XML</h1>
            <p>Endpoint: <code>POST /sign</code></p>
            <p>API Key requerida en header: <code>X-API-Key</code></p>
            <h3>Parámetros:</h3>
            <ul>
                <li><code>xml</code> - XML a firmar</li>
                <li><code>certificate_base64</code> - Certificado P12 en Base64</li>
                <li><code>password</code> - Contraseña del certificado (puede estar encriptada)</li>
            </ul>
        </body>
        </html>
        <?php
        break;
        
    case 'test-email':
        // Página de prueba para email
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Prueba - Servicio de Email</title>
            <meta charset="UTF-8">
        </head>
        <body>
            <h1>📧 Servicio de Email</h1>
            <p>Endpoint: <code>POST /email</code></p>
            <p>API Key requerida en header: <code>X-API-Key</code></p>
            <h3>Parámetros:</h3>
            <ul>
                <li><code>to</code> - Email de destino</li>
                <li><code>subject</code> - Asunto del email</li>
                <li><code>message</code> - Mensaje del email (HTML por defecto)</li>
                <li><code>is_html</code> - Si el mensaje es HTML (opcional, default: true)</li>
                <li><code>bcc</code> - Copia oculta: string (un email) o array de emails (opcional)</li>
            </ul>
            <h3>Archivos Adjuntos (opcionales):</h3>
            <ul>
                <li><code>pdf_base64</code> - PDF en Base64</li>
                <li><code>xml1_base64</code> - Primer XML en Base64</li>
                <li><code>xml2_base64</code> - Segundo XML en Base64</li>
                <li><code>pdf_filename</code> - Nombre del archivo PDF (opcional)</li>
                <li><code>xml1_filename</code> - Nombre del primer XML (opcional)</li>
                <li><code>xml2_filename</code> - Nombre del segundo XML (opcional)</li>
            </ul>
        </body>
        </html>
        <?php
        break;
        
    case 'test-upload':
        // Página de prueba para subida de archivos
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Prueba - Servicio de Subida de Archivos</title>
            <meta charset="UTF-8">
        </head>
        <body>
            <h1>📁 Servicio de Subida de Archivos</h1>
            <p>Endpoint: <code>POST /upload</code></p>
            <p>API Key requerida en header: <code>X-API-Key</code></p>
            <h3>Parámetros:</h3>
            <ul>
                <li><code>files</code> - Array de archivos con:
                    <ul>
                        <li><code>filename</code> - Nombre del archivo</li>
                        <li><code>content</code> - Contenido en Base64</li>
                        <li><code>mime_type</code> - Tipo MIME (opcional)</li>
                    </ul>
                </li>
            </ul>
            <h3>Tipos permitidos:</h3>
            <ul>
                <li>PDF</li>
                <li>XML</li>
                <li>HTML</li>
                <li>TXT</li>
            </ul>
            <h3>Límites:</h3>
            <ul>
                <li>Máximo 10MB por archivo</li>
                <li>Máximo 50MB total</li>
                <li>Archivos se eliminan automáticamente después de 1 hora</li>
            </ul>
        </body>
        </html>
        <?php
        break;
        
    case '':
    case 'index.php':
        // Página principal
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>INNOVA SMART CR - Microservicios</title>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; }
                .service { background: #f8f9fa; padding: 20px; margin: 20px 0; border-radius: 8px; }
                .endpoint { background: #e9ecef; padding: 10px; border-radius: 4px; font-family: monospace; }
                .method { color: #28a745; font-weight: bold; }
            </style>
        </head>
        <body>
            <h1>🚀 INNOVA SMART CR - Microservicios</h1>
            <p>Servicios disponibles:</p>
            
            <div class="service">
                <h2>🔐 Servicio de Firma XML</h2>
                <p>Firma documentos XML con certificados P12 para Hacienda Costa Rica</p>
                <div class="endpoint">
                    <span class="method">POST</span> /sign
                </div>
                <p><a href="/test-sign">Ver detalles y pruebas</a></p>
            </div>
            
            <div class="service">
                <h2>📧 Servicio de Email</h2>
                <p>Envío de correos electrónicos usando Gmail SMTP</p>
                <div class="endpoint">
                    <span class="method">POST</span> /email
                </div>
                <p><a href="/test-email">Ver detalles y pruebas</a></p>
            </div>
            
            <div class="service">
                <h2>📁 Servicio de Subida de Archivos</h2>
                <p>Subida temporal de archivos para envío por email</p>
                <div class="endpoint">
                    <span class="method">POST</span> /upload
                </div>
                <p><a href="/test-upload">Ver detalles y pruebas</a></p>
            </div>
            
            <h3>🔑 Autenticación</h3>
            <p>Todos los servicios requieren API Key en el header:</p>
            <div class="endpoint">X-API-Key: tu-api-key-super-secreta-123</div>
            
            <h3>📚 Documentación</h3>
            <ul>
                <li><a href="/test-sign">Pruebas de Firma XML</a></li>
                <li><a href="/test-email">Pruebas de Email</a></li>
                <li><a href="/test-upload">Pruebas de Subida de Archivos</a></li>
            </ul>
        </body>
        </html>
        <?php
        break;
        
    default:
        // Ruta no encontrada
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode([
            'error' => 'Servicio no encontrado',
            'available_services' => [
                'POST /sign - Servicio de Firma XML',
                'POST /email - Servicio de Email',
                'POST /upload - Servicio de Subida de Archivos',
                'GET /test-sign - Pruebas de Firma XML',
                'GET /test-email - Pruebas de Email',
                'GET /test-upload - Pruebas de Subida de Archivos'
            ]
        ]);
        break;
}
?>