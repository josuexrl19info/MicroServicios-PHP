#!/bin/bash

# 🚀 Script para configurar el servidor DigitalOcean
# IP: 174.138.93.53

echo "🚀 Configurando servidor DigitalOcean..."
echo "IP: 174.138.93.53"
echo "=================================="

# Función para ejecutar comandos en el servidor remoto
run_remote() {
    ssh root@174.138.93.53 "$1"
}

echo "📋 Paso 1: Actualizando sistema..."
run_remote "apt update && apt upgrade -y"

echo "📋 Paso 2: Instalando Apache..."
run_remote "apt install apache2 -y"

echo "📋 Paso 3: Instalando PHP 8.1 y extensiones..."
run_remote "apt install php8.1 php8.1-cli php8.1-common php8.1-mysql php8.1-zip php8.1-gd php8.1-mbstring php8.1-curl php8.1-xml php8.1-bcmath php8.1-openssl -y"

echo "📋 Paso 4: Instalando Composer..."
run_remote "curl -sS https://getcomposer.org/installer | php && mv composer.phar /usr/local/bin/composer"

echo "📋 Paso 5: Instalando Git..."
run_remote "apt install git -y"

echo "📋 Paso 6: Habilitando mod_rewrite..."
run_remote "a2enmod rewrite && systemctl restart apache2"

echo "📋 Paso 7: Configurando firewall..."
run_remote "ufw allow 22/tcp && ufw allow 80/tcp && ufw allow 443/tcp && ufw --force enable"

echo "✅ ¡Servidor configurado exitosamente!"
echo "🌐 Puedes acceder a: http://174.138.93.53"
echo "📋 Próximo paso: Desplegar tu código"

