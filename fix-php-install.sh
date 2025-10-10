#!/bin/bash

# 🚀 Script para corregir la instalación de PHP
# IP: 174.138.93.53

echo "🚀 Corrigiendo instalación de PHP..."
echo "IP: 174.138.93.53"
echo "=================================="

# Función para ejecutar comandos en el servidor remoto
run_remote() {
    ssh root@174.138.93.53 "$1"
}

echo "📋 Paso 1: Instalando PHP 8.3 con nombres correctos..."
run_remote "apt install php8.3 php8.3-cli php8.3-common php8.3-mysql php8.3-zip php8.3-gd php8.3-mbstring php8.3-curl php8.3-xml php8.3-bcmath libapache2-mod-php8.3 -y"

echo "📋 Paso 2: Instalando Composer..."
run_remote "curl -sS https://getcomposer.org/installer | php && mv composer.phar /usr/local/bin/composer && chmod +x /usr/local/bin/composer"

echo "📋 Paso 3: Habilitando módulo PHP en Apache..."
run_remote "a2enmod php8.3 && systemctl restart apache2"

echo "📋 Paso 4: Verificando instalación..."
run_remote "php -v && composer --version"

echo "📋 Paso 5: Creando archivo de prueba PHP..."
run_remote "echo '<?php phpinfo(); ?>' > /var/www/html/info.php"

echo "✅ ¡PHP instalado correctamente!"
echo "🌐 Puedes verificar en: http://174.138.93.53/info.php"
echo "📋 Próximo paso: Desplegar tu código"

