#!/bin/bash

# 🚀 Script para configurar SSL con Let's Encrypt
# Dominio: innovasmartcr.com

echo "🚀 Configurando SSL/HTTPS..."
echo "Dominio: innovasmartcr.com"
echo "=================================="

# Función para ejecutar comandos en el servidor remoto
run_remote() {
    ssh root@174.138.93.53 "$1"
}

echo "📋 Paso 1: Instalando Certbot..."
run_remote "apt install certbot python3-certbot-apache -y"

echo "📋 Paso 2: Configurando Apache para el dominio..."
run_remote "cat > /etc/apache2/sites-available/innovasmartcr.conf << 'EOF'
<VirtualHost *:80>
    ServerName innovasmartcr.com
    ServerAlias www.innovasmartcr.com
    DocumentRoot /var/www/html/microservicios
    
    <Directory /var/www/html/microservicios>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog \${APACHE_LOG_DIR}/innovasmartcr_error.log
    CustomLog \${APACHE_LOG_DIR}/innovasmartcr_access.log combined
</VirtualHost>
EOF"

echo "📋 Paso 3: Habilitando sitio..."
run_remote "a2ensite innovasmartcr.conf && a2dissite microservicios.conf && systemctl reload apache2"

echo "📋 Paso 4: Verificando que el dominio apunta al servidor..."
run_remote "echo 'Verificando DNS...' && nslookup innovasmartcr.com"

echo "📋 Paso 5: Obteniendo certificado SSL..."
run_remote "certbot --apache -d innovasmartcr.com -d www.innovasmartcr.com --non-interactive --agree-tos --email admin@innovasmartcr.com --redirect"

echo "✅ ¡SSL configurado exitosamente!"
echo "🌐 Tu sitio estará disponible en:"
echo "   - https://innovasmartcr.com/sign"
echo "   - https://innovasmartcr.com/email"
echo "   - https://innovasmartcr.com/upload"
echo "📋 Certificado renovará automáticamente cada 90 días"

