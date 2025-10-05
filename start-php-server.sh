#!/bin/bash

# Script para iniciar el servidor PHP para el microservicio de firma

echo "🚀 Iniciando microservicio PHP para firma de XML..."

# Verificar que PHP esté instalado
if ! command -v php &> /dev/null; then
    echo "❌ Error: PHP no está instalado"
    echo "Instala PHP con: brew install php"
    exit 1
fi

# Verificar que el archivo del microservicio existe
if [ ! -f "php-signing-service.php" ]; then
    echo "❌ Error: php-signing-service.php no encontrado"
    exit 1
fi

# Verificar que el firmador PHP existe
if [ ! -f "signer.php" ]; then
    echo "❌ Error: signer.php no encontrado"
    echo "Asegúrate de que el archivo signer.php esté en el directorio raíz"
    exit 1
fi

echo "✅ Archivos verificados"
echo "🌐 Iniciando servidor en http://localhost:8080"
echo "📝 Para detener el servidor, presiona Ctrl+C"
echo ""

# Iniciar el servidor PHP
php -S localhost:8080
