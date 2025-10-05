#!/bin/bash

# Script de monitoreo avanzado para DigitalOcean App Platform
# Muestra métricas detalladas y logs en tiempo real

echo "🌊 Monitoreo DigitalOcean App Platform"
echo "======================================"

# Verificar que doctl está instalado
if ! command -v doctl &> /dev/null; then
    echo "❌ DigitalOcean CLI (doctl) no está instalado"
    echo "Instálalo con: brew install doctl"
    exit 1
fi

# Verificar autenticación
if ! doctl account get &> /dev/null; then
    echo "❌ No estás autenticado con DigitalOcean"
    echo "Ejecuta: doctl auth init"
    exit 1
fi

# Obtener lista de aplicaciones
echo "📱 Aplicaciones disponibles:"
echo "----------------------------"
doctl apps list --format "ID,Name,DefaultIngress,ActiveDeployment.Status"

echo ""
read -p "Ingresa el ID de tu aplicación: " app_id

if [ -z "$app_id" ]; then
    echo "❌ ID de aplicación requerido"
    exit 1
fi

# Función para mostrar métricas
show_metrics() {
    echo "📊 Métricas de la Aplicación:"
    echo "----------------------------"
    
    # Obtener métricas de CPU y memoria
    echo "🖥️  Recursos:"
    doctl apps get $app_id --format "Spec.Services[0].InstanceCount,Spec.Services[0].InstanceSizeSlug"
    
    # Obtener logs recientes
    echo ""
    echo "📝 Logs Recientes (últimas 10 líneas):"
    echo "-------------------------------------"
    doctl apps logs $app_id --type run --follow=false | tail -10
    
    # Obtener estado de la aplicación
    echo ""
    echo "🔍 Estado de la Aplicación:"
    echo "--------------------------"
    doctl apps get $app_id --format "ActiveDeployment.Status,ActiveDeployment.CreatedAt"
}

# Función para mostrar logs en tiempo real
show_realtime_logs() {
    echo "📺 Logs en Tiempo Real (Ctrl+C para salir):"
    echo "==========================================="
    doctl apps logs $app_id --type run --follow=true
}

# Función para mostrar métricas de rendimiento
show_performance() {
    echo "⚡ Métricas de Rendimiento:"
    echo "--------------------------"
    
    # Obtener información de la aplicación
    app_info=$(doctl apps get $app_id --format "Spec.Services[0].InstanceCount,Spec.Services[0].InstanceSizeSlug,ActiveDeployment.Status")
    
    echo "Instancias: $(echo $app_info | cut -d' ' -f1)"
    echo "Tamaño: $(echo $app_info | cut -d' ' -f2)"
    echo "Estado: $(echo $app_info | cut -d' ' -f3)"
    
    # Obtener logs de errores
    echo ""
    echo "🚨 Errores Recientes:"
    echo "-------------------"
    doctl apps logs $app_id --type run --follow=false | grep -i "error\|exception\|fatal" | tail -5
}

# Función para mostrar información de costos
show_costs() {
    echo "💰 Información de Costos:"
    echo "------------------------"
    
    # Obtener información de la aplicación
    app_info=$(doctl apps get $app_id --format "Spec.Services[0].InstanceCount,Spec.Services[0].InstanceSizeSlug")
    instances=$(echo $app_info | cut -d' ' -f1)
    size=$(echo $app_info | cut -d' ' -f2)
    
    echo "Instancias: $instances"
    echo "Tamaño: $size"
    
    # Calcular costo aproximado
    case $size in
        "basic-xxs")
            cost_per_instance=5
            ;;
        "basic-xs")
            cost_per_instance=12
            ;;
        "basic-s")
            cost_per_instance=24
            ;;
        *)
            cost_per_instance=5
            ;;
    esac
    
    total_cost=$((instances * cost_per_instance))
    
    echo "Costo por instancia: \$$cost_per_instance/mes"
    echo "Total estimado: \$$total_cost/mes"
    echo ""
    echo "💡 Para ver costos exactos, ve a: https://cloud.digitalocean.com/apps/$app_id"
}

# Función para mostrar información de dominio
show_domain_info() {
    echo "🌐 Información de Dominio:"
    echo "-------------------------"
    
    # Obtener información del dominio
    domain_info=$(doctl apps get $app_id --format "DefaultIngress")
    echo "URL: $domain_info"
    
    # Verificar si el dominio está funcionando
    if [ ! -z "$domain_info" ]; then
        echo "🔍 Verificando conectividad..."
        response=$(curl -s -o /dev/null -w "%{http_code}" "$domain_info/php-signing-service-secure.php" -X POST \
            -H "Content-Type: application/json" \
            -H "X-API-Key: test" \
            -d '{"test": "health"}' 2>/dev/null)
        
        if [ "$response" = "401" ] || [ "$response" = "400" ]; then
            echo "✅ Servicio respondiendo (HTTP $response)"
        else
            echo "❌ Servicio no responde (HTTP $response)"
        fi
    fi
}

# Menú principal
main_menu() {
    while true; do
        echo ""
        echo "🔧 Menú de Monitoreo:"
        echo "1) Ver métricas básicas"
        echo "2) Ver logs en tiempo real"
        echo "3) Ver métricas de rendimiento"
        echo "4) Ver información de costos"
        echo "5) Ver información de dominio"
        echo "6) Ver todo"
        echo "7) Salir"
        echo ""
        read -p "Selecciona una opción (1-7): " choice
        
        case $choice in
            1)
                show_metrics
                ;;
            2)
                show_realtime_logs
                ;;
            3)
                show_performance
                ;;
            4)
                show_costs
                ;;
            5)
                show_domain_info
                ;;
            6)
                show_metrics
                echo ""
                show_performance
                echo ""
                show_costs
                echo ""
                show_domain_info
                ;;
            7)
                echo "👋 ¡Hasta luego!"
                exit 0
                ;;
            *)
                echo "❌ Opción inválida"
                ;;
        esac
    done
}

# Ejecutar menú principal
main_menu
