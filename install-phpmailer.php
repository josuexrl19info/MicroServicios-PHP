<?php
// 📦 Instalador de PHPMailer
// Script para instalar PHPMailer automáticamente

echo "📦 Instalando PHPMailer...\n";
echo "==========================\n\n";

// Verificar si composer está disponible
$composerPath = null;
$possiblePaths = [
    'composer',
    '/usr/local/bin/composer',
    '/usr/bin/composer',
    './composer.phar'
];

foreach ($possiblePaths as $path) {
    if (is_executable($path) || (is_file($path) && is_executable($path))) {
        $composerPath = $path;
        break;
    }
}

if (!$composerPath) {
    echo "❌ Composer no encontrado. Instalando manualmente...\n";
    
    // Crear directorio vendor si no existe
    if (!is_dir('vendor')) {
        mkdir('vendor', 0755, true);
    }
    
    // Descargar PHPMailer manualmente
    $phpmailerUrl = 'https://github.com/PHPMailer/PHPMailer/archive/v6.8.1.zip';
    $zipFile = 'phpmailer.zip';
    
    echo "📥 Descargando PHPMailer...\n";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $phpmailerUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    
    $zipContent = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200 || !$zipContent) {
        echo "❌ Error descargando PHPMailer\n";
        echo "💡 Instalación manual requerida:\n";
        echo "   1. Descarga PHPMailer desde: https://github.com/PHPMailer/PHPMailer\n";
        echo "   2. Extrae en la carpeta vendor/\n";
        echo "   3. O instala Composer y ejecuta: composer require phpmailer/phpmailer\n";
        exit(1);
    }
    
    // Guardar archivo ZIP
    file_put_contents($zipFile, $zipContent);
    
    // Extraer ZIP
    $zip = new ZipArchive();
    if ($zip->open($zipFile) === TRUE) {
        $zip->extractTo('vendor/');
        $zip->close();
        
        // Renombrar directorio
        if (is_dir('vendor/PHPMailer-PHPMailer-6.8.1')) {
            rename('vendor/PHPMailer-PHPMailer-6.8.1', 'vendor/phpmailer');
        }
        
        // Limpiar archivo ZIP
        unlink($zipFile);
        
        echo "✅ PHPMailer instalado manualmente\n";
    } else {
        echo "❌ Error extrayendo PHPMailer\n";
        exit(1);
    }
    
} else {
    echo "✅ Composer encontrado en: $composerPath\n";
    
    // Crear composer.json si no existe
    if (!file_exists('composer.json')) {
        $composerJson = [
            'require' => [
                'phpmailer/phpmailer' => '^6.8'
            ],
            'autoload' => [
                'psr-4' => [
                    'App\\' => 'src/'
                ]
            ]
        ];
        
        file_put_contents('composer.json', json_encode($composerJson, JSON_PRETTY_PRINT));
        echo "📝 composer.json creado\n";
    }
    
    // Instalar PHPMailer
    echo "📦 Instalando PHPMailer con Composer...\n";
    $output = [];
    $returnCode = 0;
    exec("$composerPath install --no-dev --optimize-autoloader 2>&1", $output, $returnCode);
    
    if ($returnCode === 0) {
        echo "✅ PHPMailer instalado exitosamente\n";
    } else {
        echo "❌ Error instalando PHPMailer:\n";
        echo implode("\n", $output) . "\n";
        exit(1);
    }
}

// Verificar instalación
echo "\n🔍 Verificando instalación...\n";
echo "============================\n";

$autoloadPath = 'vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
    
    if (class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
        echo "✅ PHPMailer cargado correctamente\n";
        
        // Probar creación de instancia
        try {
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            echo "✅ PHPMailer funcionando correctamente\n";
        } catch (Exception $e) {
            echo "❌ Error creando instancia de PHPMailer: " . $e->getMessage() . "\n";
        }
    } else {
        echo "❌ PHPMailer no se pudo cargar\n";
    }
} else {
    echo "❌ Autoloader no encontrado\n";
}

echo "\n📧 Configuración de Email:\n";
echo "==========================\n";
echo "Para usar el servicio de email, configura en email-service.php:\n";
echo "\n";
echo "1. SMTP Host: smtp-mail.outlook.com\n";
echo "2. SMTP Port: 587\n";
echo "3. Username: tu-email@outlook.com\n";
echo "4. Password: tu_contraseña_de_aplicacion\n";
echo "\n";
echo "💡 Para Microsoft/Outlook:\n";
echo "   - Usa contraseña de aplicación (no tu contraseña normal)\n";
echo "   - Activa la autenticación de dos factores\n";
echo "   - Genera una contraseña de aplicación en: https://account.microsoft.com/security\n";
echo "\n";
echo "🎯 Endpoint listo: http://localhost:8000/email-service.php\n";
echo "📚 Ejemplos disponibles:\n";
echo "   - ejemplo-envio-email.js\n";
echo "   - ejemplo-envio-email-php.php\n";

echo "\n✅ ¡Instalación completada!\n";
?>
