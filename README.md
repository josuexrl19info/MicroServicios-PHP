# 🔐 XML Signing Service para Hacienda Costa Rica

Microservicio PHP **SEGURO** para firmar documentos XML con certificados P12 siguiendo los estándares de Hacienda de Costa Rica.

## ✨ Características de Seguridad

- 🔑 **API Key Authentication** - Solo usuarios autorizados
- 🛡️ **Rate Limiting** - 100 requests por minuto por API key
- 🌐 **CORS Configurado** - Solo dominios permitidos
- 📊 **Monitoreo en Tiempo Real** - Logs detallados sin datos sensibles
- 🔒 **Validación Robusta** - Verificación de entrada y certificados
- 🧹 **Limpieza Automática** - Archivos temporales se eliminan automáticamente

## 🏆 **DigitalOcean App Platform**

### ¿Por qué DigitalOcean?
- ✅ **Muy estable** - 99.99% uptime garantizado
- ✅ **Escalable** - Maneja miles de requests sin problemas
- ✅ **Monitoreo en tiempo real** - Logs en vivo, métricas detalladas
- ✅ **Dominio personalizado** - Fácil configuración
- ✅ **Seguridad robusta** - Firewall, SSL automático
- ✅ **Costo razonable** - Desde $5/mes

## 🚀 Despliegue Rápido

### 1. Instalar DigitalOcean CLI
```bash
# Instalar DigitalOcean CLI
brew install doctl

# Autenticarse
doctl auth init
```

### 2. Desplegar con dominio personalizado
```bash
# Desplegar con tu dominio personalizado
./deploy-digitalocean.sh
```

### 3. Configurar tu Dominio
- El script te pedirá tu dominio personalizado
- DigitalOcean configurará automáticamente el SSL
- Tu API estará disponible en `https://api.tu-dominio.com`

## 📡 Uso del API Seguro

### Endpoint Seguro
```
POST https://api.tu-dominio.com/php-signing-service-secure.php
```

### Headers Requeridos
```
Content-Type: application/json
X-API-Key: tu-api-key-super-secreta-123
```

### Parámetros
```json
{
  "xml": "contenido_del_xml_a_firmar",
  "certificate_base64": "certificado_p12_en_base64",
  "password": "contraseña_del_certificado"
}
```

### Respuesta
```json
{
  "success": true,
  "signed_xml": "xml_firmado_con_xades",
  "message": "XML firmado exitosamente",
  "timestamp": "2025-01-01T12:00:00Z",
  "rate_limit_remaining": 95
}
```

## 🔧 Desarrollo Local

### Servidor Básico
```bash
# Ejecutar servidor local
php -S localhost:8080 php-signing-service.php
```

### Servidor Seguro
```bash
# Ejecutar servidor seguro local
php -S localhost:8080 php-signing-service-secure.php
```

### Con Script
```bash
# Usar script incluido
./start-php-server.sh
```

## 📊 Monitoreo

### Monitoreo DigitalOcean
```bash
# Ver logs y métricas en tiempo real
./monitor-digitalocean.sh
```

### Monitoreo Web
1. Ve a https://cloud.digitalocean.com/apps
2. Selecciona tu aplicación
3. Ve a la pestaña "Logs" para logs en tiempo real
4. Ve a "Metrics" para métricas de rendimiento

## 🔒 Configuración de Seguridad

### 1. Cambiar API Keys
Edita `php-signing-service-secure.php` y modifica:
```php
$config = [
    'api_keys' => [
        'tu-api-key-super-secreta-123',  // ← Cambia esto
        'otra-api-key-para-desarrollo-456'  // ← Y esto
    ],
    // ...
];
```

### 2. Configurar IPs Permitidas (Opcional)
```php
$config = [
    'allowed_ips' => [
        '192.168.1.100',  // Tu IP de desarrollo
        '203.0.113.1',    // IP de tu servidor
    ],
    // ...
];
```

### 3. Configurar CORS
```php
$config = [
    'cors_origins' => [
        'https://tu-dominio.com',
        'https://www.tu-dominio.com',
        'http://localhost:3000', // Para desarrollo
    ]
    // ...
];
```

## 📱 Integración con React

### Ejemplo Básico
```javascript
const response = await fetch('https://api.tu-dominio.com/php-signing-service-secure.php', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-API-Key': 'tu-api-key-super-secreta-123'
  },
  body: JSON.stringify({
    xml: xmlContent,
    certificate_base64: certificateBase64,
    password: password
  })
});
```

### Ejemplo Completo
Ver `ejemplo-react-secure.js` para un componente React completo con:
- Manejo de errores
- Rate limiting display
- Interfaz de usuario mejorada
- Validación de entrada

## 🛠️ Scripts Disponibles

- `./start-php-server.sh` - Iniciar servidor local
- `./deploy-digitalocean.sh` - Desplegar en DigitalOcean
- `./monitor-digitalocean.sh` - Monitorear logs y métricas

## 💰 Costos

### Plan Básico (Recomendado)
- **$5/mes** por aplicación
- **512MB RAM, 1 vCPU**
- **Incluye**: SSL automático, dominio personalizado, monitoreo básico

### Plan Estándar (Si necesitas más potencia)
- **$12/mes** por aplicación
- **1GB RAM, 1 vCPU**
- **Mejor para aplicaciones con más tráfico**

### Monitoreo Incluido (Sin Costo Extra)
- ✅ **Logs en tiempo real** - Ve todo lo que pasa
- ✅ **Métricas básicas** - CPU, memoria, requests
- ✅ **Alertas por email** - Si algo falla
- ✅ **Dashboard web** - Interfaz gráfica
- ✅ **Historial de logs** - Últimos 7 días

## 📋 Requisitos

- PHP 8.0+
- OpenSSL con soporte legacy
- Extensión OpenSSL de PHP habilitada
- Git (para despliegue)
- DigitalOcean CLI (para despliegue automático)

## 🆘 Solución de Problemas

### Error: "API Key inválida"
- Verifica que estés enviando el header `X-API-Key`
- Asegúrate de que la API key coincida con la configurada

### Error: "Rate limit excedido"
- Espera 1 minuto antes de hacer otra petición
- Considera implementar un sistema de cola en tu aplicación

### Error: "Contraseña incorrecta"
- Verifica que la contraseña del certificado P12 sea correcta
- Asegúrate de que el certificado no esté corrupto

### Error: "IP no autorizada"
- Agrega tu IP a la lista de IPs permitidas
- O elimina la restricción de IP si no es necesaria

## 📞 Soporte

Si tienes problemas:
1. Revisa los logs del servidor
2. Verifica la configuración de seguridad
3. Asegúrate de que todos los archivos estén presentes
4. Verifica que OpenSSL esté correctamente instalado

## 📄 Licencia

Este proyecto está bajo la licencia MIT. Ver archivo LICENSE para más detalles.