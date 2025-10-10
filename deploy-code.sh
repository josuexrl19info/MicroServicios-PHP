#!/bin/bash

# 🚀 Script para desplegar el código al servidor DigitalOcean
# IP: 174.138.93.53

echo "🚀 Desplegando código al servidor..."
echo "IP: 174.138.93.53"
echo "=================================="

# Función para ejecutar comandos en el servidor remoto
run_remote() {
    ssh root@174.138.93.53 "$1"
}

echo "📋 Paso 1: Creando directorio del proyecto..."
run_remote "mkdir -p /var/www/html/microservicios && cd /var/www/html/microservicios"

echo "📋 Paso 2: Clonando repositorio desde GitHub..."
run_remote "cd /var/www/html/microservicios && git clone https://github.com/josuexrl19info/MicroServicios-PHP.git ."

echo "📋 Paso 3: Instalando dependencias con Composer..."
run_remote "cd /var/www/html/microservicios && composer install --no-dev --optimize-autoloader"

echo "📋 Paso 4: Configurando permisos..."
run_remote "chown -R www-data:www-data /var/www/html/microservicios && chmod -R 755 /var/www/html/microservicios"

echo "📋 Paso 5: Creando archivo .env..."
run_remote "cd /var/www/html/microservicios && cp .env.example .env 2>/dev/null || echo 'No .env.example found'"

echo "📋 Paso 6: Configurando Apache para el proyecto..."
run_remote "cat > /etc/apache2/sites-available/microservicios.conf << 'EOF'
<VirtualHost *:80>
    ServerName 174.138.93.53
    DocumentRoot /var/www/html/microservicios
    
    <Directory /var/www/html/microservicios>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog \${APACHE_LOG_DIR}/microservicios_error.log
    CustomLog \${APACHE_LOG_DIR}/microservicios_access.log combined
</VirtualHost>
EOF"

echo "📋 Paso 7: Habilitando sitio y reiniciando Apache..."
run_remote "a2ensite microservicios.conf && a2dissite 000-default.conf && systemctl reload apache2"

echo "✅ ¡Código desplegado exitosamente!"
echo "🌐 Tu microservicio está disponible en:"
echo "   - http://174.138.93.53/sign (Firmado XML)"
echo "   - http://174.138.93.53/email (Envío de emails)"
echo "   - http://174.138.93.53/upload (Subida de archivos)"
echo "📋 Próximo paso: Configurar dominio"

