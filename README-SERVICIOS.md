# 🚀 INNOVA SMART CR - Microservicios

## 📋 Servicios Disponibles

### 🔐 **Servicio de Firma XML**
- **Endpoint:** `POST /sign`
- **Descripción:** Firma documentos XML con certificados P12 para Hacienda Costa Rica
- **Soporte:** Contraseñas encriptadas con AES-GCM + PBKDF2

### 📧 **Servicio de Email**
- **Endpoint:** `POST /email`
- **Descripción:** Envío de correos electrónicos usando Gmail SMTP
- **Soporte:** HTML, texto plano, adjuntos

## 🌐 **URLs del Servidor**

- **Servidor:** `http://localhost:8000`
- **Página Principal:** `http://localhost:8000/`
- **Firma XML:** `http://localhost:8000/sign`
- **Email:** `http://localhost:8000/email`
- **Pruebas Firma:** `http://localhost:8000/test-sign`
- **Pruebas Email:** `http://localhost:8000/test-email`

## 🔑 **Autenticación**

Todos los servicios requieren API Key en el header:
```http
X-API-Key: tu-api-key-super-secreta-123
```

## 📝 **Uso del Servicio de Firma XML**

### **Parámetros Requeridos:**
```json
{
  "xml": "<?xml version=\"1.0\"?>...",
  "certificate_base64": "MIIKpAIBAzCCCl4GCSqGSIb3DQEHAaCCCk8EggpL...",
  "password": "contraseña_o_contraseña_encriptada"
}
```

### **Ejemplo con cURL:**
```bash
curl -X POST http://localhost:8000/sign \
  -H "Content-Type: application/json" \
  -H "X-API-Key: tu-api-key-super-secreta-123" \
  -d '{
    "xml": "<?xml version=\"1.0\"?>...",
    "certificate_base64": "tu_certificado_en_base64",
    "password": "tu_contraseña"
  }'
```

### **Respuesta Exitosa:**
```json
{
  "success": true,
  "signed_xml": "<?xml version=\"1.0\"?>...",
  "message": "XML firmado exitosamente",
  "timestamp": "2025-10-05T13:54:07+00:00",
  "rate_limit_remaining": 99
}
```

## 📧 **Uso del Servicio de Email**

### **Parámetros Requeridos:**
```json
{
  "to": "cliente@ejemplo.com",
  "subject": "Asunto del email",
  "message": "Mensaje del email",
  "is_html": false,
  "attachments": []
}
```

### **Ejemplo con cURL:**
```bash
curl -X POST http://localhost:8000/email \
  -H "Content-Type: application/json" \
  -H "X-API-Key: tu-api-key-super-secreta-123" \
  -d '{
    "to": "cliente@ejemplo.com",
    "subject": "Factura Electrónica",
    "message": "<h1>Su factura está lista</h1>",
    "is_html": true
  }'
```

### **Respuesta Exitosa:**
```json
{
  "success": true,
  "message": "Email enviado exitosamente",
  "message_id": "native_68e2787f2dceb8.43972560",
  "timestamp": "2025-10-05T13:54:07+00:00",
  "rate_limit_remaining": 49
}
```

## ⚙️ **Configuración**

### **1. API Keys**
Edita en `php-signing-service-secure.php` y `email-service.php`:
```php
'api_keys' => [
    'tu-api-key-super-secreta-123',
    'otra-api-key-para-desarrollo-456'
],
```

### **2. Master Key para Desencriptación**
Edita en `php-signing-service-secure.php`:
```php
'encryption' => [
    'master_key' => 'InvoSell2024-SecureKey-ChangeInProduction',
    'auto_decrypt' => true
]
```

### **3. Configuración de Email**
Edita en `email-service.php`:
```php
'email' => [
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_username' => 'tu-email@gmail.com',
    'smtp_password' => 'tu_contraseña_de_aplicacion_gmail',
    'from_name' => 'INNOVA SMART CR',
    'from_email' => 'tu-email@gmail.com',
    'reply_to' => 'noreply@innovasmartcr.com'
]
```

## 🔐 **Configuración de Gmail**

### **Para usar el servicio de email:**

1. **Activa la autenticación de dos factores:**
   - Ve a: https://myaccount.google.com/security
   - Activa "Verificación en dos pasos"

2. **Genera una contraseña de aplicación:**
   - Ve a: https://myaccount.google.com/apppasswords
   - Selecciona "Contraseñas de aplicación"
   - Genera una nueva contraseña para "Correo"
   - Usa esa contraseña (NO tu contraseña normal)

3. **Configura en el servicio:**
   - `smtp_username`: tu email completo de Gmail
   - `smtp_password`: la contraseña de aplicación generada

## 📚 **Archivos de Ejemplo**

- `ejemplo-uso-curl.sh` - Ejemplos con cURL
- `ejemplo-uso-javascript.js` - Ejemplos con JavaScript
- `ejemplo-uso-php.php` - Ejemplos con PHP
- `ejemplo-contraseña-encriptada.js` - Ejemplos con contraseñas encriptadas
- `ejemplo-envio-email.js` - Ejemplos de envío de email
- `ejemplo-envio-email-php.php` - Ejemplos de email con PHP

## 🧪 **Scripts de Prueba**

- `test-desencriptacion.php` - Probar desencriptación de contraseñas
- `test-email-service.php` - Probar servicio de email

## 🚀 **Arrancar el Servidor**

```bash
# Arrancar servidor con router
php -S localhost:8000 index.php

# O arrancar servicio específico
php -S localhost:8000 php-signing-service-secure.php
```

## 📊 **Rate Limiting**

- **Firma XML:** 100 requests por minuto
- **Email:** 50 emails por minuto

## 🛡️ **Seguridad**

- ✅ API Keys requeridas
- ✅ Rate limiting
- ✅ CORS configurado
- ✅ Validación de datos
- ✅ Logs de auditoría
- ✅ Contraseñas encriptadas soportadas

## 🎯 **Próximos Pasos**

1. **Configurar credenciales reales** (API keys, email, master key)
2. **Probar con datos reales** (certificados, emails)
3. **Deploy a DigitalOcean** cuando esté listo
4. **Integrar en tu aplicación** principal

## 📞 **Soporte**

- **Logs:** Revisa los logs del servidor para debugging
- **Pruebas:** Usa los scripts de prueba para verificar funcionamiento
- **Documentación:** Revisa los ejemplos para integración

---

**¡Tu microservicio está listo para usar!** 🎉
