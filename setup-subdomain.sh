#!/bin/bash

# 🚀 Script para configurar subdominio API
# Dominio: api.innovasmartcr.com

echo "🚀 Configurando subdominio API..."
echo "Dominio: api.innovasmartcr.com"
echo "=================================="

# Función para ejecutar comandos en el servidor remoto
run_remote() {
    ssh root@174.138.93.53 "$1"
}

echo "📋 Paso 1: Configurando Apache para subdominio API..."
run_remote "cat > /etc/apache2/sites-available/api-innovasmartcr.conf << 'EOF'
<VirtualHost *:80>
    ServerName api.innovasmartcr.com
    DocumentRoot /var/www/html/microservicios
    
    <Directory /var/www/html/microservicios>
        AllowOverride All
        Require all granted
    </Directory>
    
    # Headers para API
    Header always set Access-Control-Allow-Origin \"*\"
    Header always set Access-Control-Allow-Methods \"GET, POST, PUT, DELETE, OPTIONS\"
    Header always set Access-Control-Allow-Headers \"Content-Type, Authorization, X-API-Key\"
    
    ErrorLog \${APACHE_LOG_DIR}/api_innovasmartcr_error.log
    CustomLog \${APACHE_LOG_DIR}/api_innovasmartcr_access.log combined
</VirtualHost>
EOF"

echo "📋 Paso 2: Habilitando módulos necesarios..."
run_remote "a2enmod headers && systemctl reload apache2"

echo "📋 Paso 3: Habilitando sitio API..."
run_remote "a2ensite api-innovasmartcr.conf && systemctl reload apache2"

echo "📋 Paso 4: Configurando SSL para subdominio..."
run_remote "certbot --apache -d api.innovasmartcr.com --non-interactive --agree-tos --email admin@innovasmartcr.com --redirect"

echo "✅ ¡Subdominio API configurado!"
echo "🌐 Tu API estará disponible en:"
echo "   - https://api.innovasmartcr.com/sign"
echo "   - https://api.innovasmartcr.com/email"
echo "   - https://api.innovasmartcr.com/upload"
echo "📋 Agrega el registro DNS: api → 174.138.93.53"

