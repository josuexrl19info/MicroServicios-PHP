#!/bin/bash

# Script de despliegue para DigitalOcean App Platform
# Incluye configuración de dominio personalizado y monitoreo

echo "🌊 Desplegando en DigitalOcean App Platform..."
echo "=============================================="

# Verificar que estamos en el directorio correcto
if [ ! -f "php-signing-service-secure.php" ]; then
    echo "❌ Error: No se encontró php-signing-service-secure.php"
    echo "Asegúrate de ejecutar este script desde el directorio del proyecto"
    exit 1
fi

# Verificar que git está configurado
if ! git status &> /dev/null; then
    echo "❌ Error: No se encontró repositorio git"
    echo "Inicializa git con: git init && git add . && git commit -m 'Initial commit'"
    exit 1
fi

echo "✅ Archivos verificados"

# Verificar que doctl está instalado
if ! command -v doctl &> /dev/null; then
    echo "❌ DigitalOcean CLI (doctl) no está instalado"
    echo "Instálalo con: brew install doctl"
    echo "Luego autentícate con: doctl auth init"
    exit 1
fi

# Verificar autenticación
if ! doctl account get &> /dev/null; then
    echo "❌ No estás autenticado con DigitalOcean"
    echo "Ejecuta: doctl auth init"
    exit 1
fi

echo "✅ DigitalOcean CLI verificado"

# Obtener información del usuario
read -p "🌐 Ingresa tu dominio personalizado (ej: api.tu-dominio.com): " domain
read -p "🔑 Ingresa tu API Key personalizada: " api_key

if [ -z "$domain" ] || [ -z "$api_key" ]; then
    echo "❌ Dominio y API Key son requeridos"
    exit 1
fi

# Actualizar configuración con los valores del usuario
echo "🔧 Configurando aplicación..."

# Crear archivo de configuración personalizado
cat > .do/app-custom.yaml << EOF
name: xml-signing-service
services:
- name: api
  source_dir: /
  github:
    repo: $(git remote get-url origin | sed 's/.*github.com[:/]\([^.]*\).*/\1/')
    branch: main
  run_command: php -S 0.0.0.0:\$PORT php-signing-service-secure.php
  environment_slug: php
  instance_count: 1
  instance_size_slug: basic-xxs
  http_port: 8080
  routes:
  - path: /
  health_check:
    http_path: /php-signing-service-secure.php
    initial_delay_seconds: 10
    period_seconds: 10
    timeout_seconds: 5
    success_threshold: 1
    failure_threshold: 3
  envs:
  - key: APP_ENV
    value: production
  - key: LOG_LEVEL
    value: info
  - key: API_KEY
    value: $api_key
  - key: CUSTOM_DOMAIN
    value: $domain
domains:
- domain: $domain
  type: PRIMARY
  zone: $domain
EOF

echo "✅ Configuración creada"

# Subir código a GitHub si no está subido
if ! git remote get-url origin &> /dev/null; then
    echo "📤 Configurando repositorio remoto..."
    read -p "Ingresa la URL de tu repositorio GitHub: " github_url
    git remote add origin $github_url
fi

echo "📤 Subiendo código a GitHub..."
git add .
git commit -m "Deploy: Configuración para DigitalOcean con dominio $domain"
git push origin main

echo "✅ Código subido a GitHub"

# Desplegar en DigitalOcean
echo "🚀 Desplegando en DigitalOcean..."
doctl apps create --spec .do/app-custom.yaml

echo ""
echo "🎉 ¡Despliegue completado!"
echo "========================="
echo "🌐 URL de tu API: https://$domain"
echo "📡 Endpoint: https://$domain/php-signing-service-secure.php"
echo "🔑 API Key: $api_key"
echo ""
echo "📊 Para monitorear:"
echo "   - Ve a https://cloud.digitalocean.com/apps"
echo "   - Selecciona tu aplicación"
echo "   - Ve a la pestaña 'Logs' para ver logs en tiempo real"
echo ""
echo "🔧 Para actualizar el código:"
echo "   1. Haz cambios en tu código"
echo "   2. git add . && git commit -m 'Update' && git push"
echo "   3. DigitalOcean se actualizará automáticamente"
echo ""
echo "🛡️ Seguridad configurada:"
echo "   ✅ API Key authentication"
echo "   ✅ Rate limiting (100 requests/minuto)"
echo "   ✅ CORS configurado"
echo "   ✅ Logs de seguridad"
echo ""
echo "📖 Documentación completa en README.md"
