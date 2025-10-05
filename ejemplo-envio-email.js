// 📧 Ejemplo de uso del servicio de envío de emails
// Para integrar en tu aplicación

const EMAIL_API_URL = 'http://localhost:8000/email';
const API_KEY = 'tu-api-key-super-secreta-123';

// 📝 Función para enviar email
async function enviarEmail(to, subject, message, options = {}) {
    try {
        console.log('📧 Enviando email...');
        
        const response = await fetch(EMAIL_API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-API-Key': API_KEY
            },
            body: JSON.stringify({
                to: to,
                subject: subject,
                message: message,
                is_html: options.is_html || false,
                attachments: options.attachments || []
            })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(`Error ${response.status}: ${data.error}`);
        }

        if (data.success) {
            console.log('✅ Email enviado exitosamente!');
            console.log('📧 Message ID:', data.message_id);
            console.log('⏰ Timestamp:', data.timestamp);
            console.log('🔄 Emails restantes:', data.rate_limit_remaining);
            return data;
        } else {
            throw new Error(data.error || 'Error desconocido');
        }

    } catch (error) {
        console.error('❌ Error enviando email:', error.message);
        throw error;
    }
}

// 📄 Ejemplo de email HTML
const emailHTML = `
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Factura Electrónica - INNOVA SMART CR</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .header { background-color: #2c3e50; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; }
        .button { background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; }
        .invoice-details { background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>INNOVA SMART CR S.A.</h1>
        <p>Facturación Electrónica</p>
    </div>
    
    <div class="content">
        <h2>Estimado Cliente,</h2>
        
        <p>Le informamos que su factura electrónica ha sido generada y firmada exitosamente.</p>
        
        <div class="invoice-details">
            <h3>Detalles de la Factura:</h3>
            <p><strong>Número:</strong> 000010000000001</p>
            <p><strong>Fecha:</strong> 15 de Enero, 2024</p>
            <p><strong>Monto Total:</strong> ₡113,000.00</p>
            <p><strong>Estado:</strong> Firmada y lista para envío a Hacienda</p>
        </div>
        
        <p>Su factura ha sido procesada correctamente y está lista para ser enviada a la Dirección General de Tributación.</p>
        
        <p>Si tiene alguna consulta, no dude en contactarnos.</p>
        
        <p>Saludos cordiales,<br>
        <strong>Equipo de INNOVA SMART CR</strong></p>
    </div>
    
    <div class="footer">
        <p>INNOVA SMART CR S.A. | info@innovasmartcr.com | Tel: (506) 2222-2222</p>
        <p>Este es un email automático, por favor no responder a esta dirección.</p>
    </div>
</body>
</html>`;

// 📄 Ejemplo de email de texto plano
const emailTexto = `
INNOVA SMART CR S.A.
Facturación Electrónica

Estimado Cliente,

Le informamos que su factura electrónica ha sido generada y firmada exitosamente.

Detalles de la Factura:
- Número: 000010000000001
- Fecha: 15 de Enero, 2024
- Monto Total: ₡113,000.00
- Estado: Firmada y lista para envío a Hacienda

Su factura ha sido procesada correctamente y está lista para ser enviada a la Dirección General de Tributación.

Si tiene alguna consulta, no dude en contactarnos.

Saludos cordiales,
Equipo de INNOVA SMART CR

---
INNOVA SMART CR S.A.
info@innovasmartcr.com
Tel: (506) 2222-2222
`;

// 🎯 Ejemplo de uso completo
async function ejemploEnvioEmail() {
    try {
        console.log('🚀 Iniciando ejemplo de envío de email...');
        
        // Ejemplo 1: Email HTML
        console.log('\n📧 Enviando email HTML...');
        const resultadoHTML = await enviarEmail(
            'cliente@ejemplo.com',
            'Factura Electrónica Generada - INNOVA SMART CR',
            emailHTML,
            { is_html: true }
        );
        
        // Ejemplo 2: Email de texto plano
        console.log('\n📧 Enviando email de texto...');
        const resultadoTexto = await enviarEmail(
            'cliente2@ejemplo.com',
            'Confirmación de Factura Electrónica',
            emailTexto,
            { is_html: false }
        );
        
        // Ejemplo 3: Email con adjunto (simulado)
        console.log('\n📧 Enviando email con adjunto...');
        const resultadoAdjunto = await enviarEmail(
            'cliente3@ejemplo.com',
            'Factura Electrónica con Adjunto',
            emailHTML,
            { 
                is_html: true,
                attachments: [
                    {
                        filename: 'factura.xml',
                        content: 'UEsDBBQAAAAIAA==', // Base64 de un archivo de ejemplo
                        mime_type: 'application/xml'
                    }
                ]
            }
        );
        
        console.log('\n🎉 ¡Todos los emails enviados exitosamente!');
        return {
            html: resultadoHTML,
            texto: resultadoTexto,
            adjunto: resultadoAdjunto
        };
        
    } catch (error) {
        console.error('💥 Error en el ejemplo:', error.message);
    }
}

// 🔧 Función para enviar notificación de factura
async function enviarNotificacionFactura(clienteEmail, facturaData) {
    const subject = `Factura Electrónica ${facturaData.numero} - INNOVA SMART CR`;
    
    const message = `
    <h2>Estimado Cliente,</h2>
    <p>Su factura electrónica ha sido procesada exitosamente:</p>
    <ul>
        <li><strong>Número:</strong> ${facturaData.numero}</li>
        <li><strong>Fecha:</strong> ${facturaData.fecha}</li>
        <li><strong>Monto:</strong> ₡${facturaData.monto.toLocaleString()}</li>
        <li><strong>Estado:</strong> ${facturaData.estado}</li>
    </ul>
    <p>Gracias por confiar en INNOVA SMART CR.</p>
    `;
    
    return await enviarEmail(clienteEmail, subject, message, { is_html: true });
}

// 🌐 Para usar en el navegador (HTML)
function setupFormularioEmail() {
    const form = document.getElementById('formulario-email');
    const toInput = document.getElementById('email-to');
    const subjectInput = document.getElementById('email-subject');
    const messageInput = document.getElementById('email-message');
    const isHtmlCheckbox = document.getElementById('email-html');
    const resultado = document.getElementById('resultado-email');
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        try {
            const to = toInput.value;
            const subject = subjectInput.value;
            const message = messageInput.value;
            const isHtml = isHtmlCheckbox.checked;
            
            const resultado = await enviarEmail(to, subject, message, { is_html: isHtml });
            
            resultado.innerHTML = `
                <div class="success">
                    <h3>✅ Email Enviado Exitosamente</h3>
                    <p>Message ID: ${resultado.message_id}</p>
                    <p>Timestamp: ${resultado.timestamp}</p>
                </div>
            `;
            
        } catch (error) {
            resultado.innerHTML = `
                <div class="error">
                    <h3>❌ Error</h3>
                    <p>${error.message}</p>
                </div>
            `;
        }
    });
}

// 📱 Para usar en Node.js
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        enviarEmail,
        enviarNotificacionFactura,
        ejemploEnvioEmail
    };
}

// 🎯 Ejecutar ejemplo si se ejecuta directamente
if (typeof window === 'undefined') {
    ejemploEnvioEmail();
}
