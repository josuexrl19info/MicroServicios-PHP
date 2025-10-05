// 📧 Ejemplo simplificado para el frontend
// Envío directo de email con PDF y 2 XMLs

const API_BASE_URL = 'http://localhost:8000';
const API_KEY = 'tu-api-key-super-secreta-123';

/**
 * Función principal para enviar email con archivos
 * @param {Object} emailData - Datos del email
 * @param {string} emailData.to - Email de destino
 * @param {string} emailData.subject - Asunto del email
 * @param {string} emailData.message - Mensaje HTML del email
 * @param {string} [emailData.pdf_base64] - PDF en Base64 (opcional)
 * @param {string} [emailData.xml1_base64] - Primer XML en Base64 (opcional)
 * @param {string} [emailData.xml2_base64] - Segundo XML en Base64 (opcional)
 * @param {string} [emailData.pdf_filename] - Nombre del archivo PDF (opcional)
 * @param {string} [emailData.xml1_filename] - Nombre del primer XML (opcional)
 * @param {string} [emailData.xml2_filename] - Nombre del segundo XML (opcional)
 * @returns {Promise<Object>} Resultado del envío
 */
async function enviarEmailConArchivos(emailData) {
    try {
        console.log('📧 Enviando email con archivos...');
        
        // Validar datos requeridos
        if (!emailData.to || !emailData.subject || !emailData.message) {
            throw new Error('Faltan datos requeridos: to, subject, message');
        }
        
        // Preparar payload
        const payload = {
            to: emailData.to,
            subject: emailData.subject,
            message: emailData.message,
            is_html: true // Por defecto HTML
        };
        
        // Agregar archivos si están presentes
        if (emailData.pdf_base64) {
            payload.pdf_base64 = emailData.pdf_base64;
            payload.pdf_filename = emailData.pdf_filename || 'documento.pdf';
        }
        
        if (emailData.xml1_base64) {
            payload.xml1_base64 = emailData.xml1_base64;
            payload.xml1_filename = emailData.xml1_filename || 'documento1.xml';
        }
        
        if (emailData.xml2_base64) {
            payload.xml2_base64 = emailData.xml2_base64;
            payload.xml2_filename = emailData.xml2_filename || 'documento2.xml';
        }
        
        // Enviar request
        const response = await fetch(`${API_BASE_URL}/email`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-API-Key': API_KEY
            },
            body: JSON.stringify(payload)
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

/**
 * Convertir archivo a Base64
 * @param {File} file - Archivo a convertir
 * @returns {Promise<string>} Contenido en Base64
 */
function fileToBase64(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = () => {
            // Remover el prefijo "data:mime/type;base64,"
            const base64 = reader.result.split(',')[1];
            resolve(base64);
        };
        reader.onerror = error => reject(error);
    });
}

/**
 * Crear HTML de factura
 * @param {Object} facturaData - Datos de la factura
 * @returns {string} HTML formateado
 */
function crearHTMLFactura(facturaData) {
    return `
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Factura Electrónica - INNOVA SMART CR</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 20px; }
            .header { background-color: #2c3e50; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
            .content { background-color: #f8f9fa; padding: 20px; border-radius: 0 0 8px 8px; }
            .invoice-details { background-color: white; padding: 20px; border-radius: 8px; margin: 15px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
            .footer { background-color: #e9ecef; padding: 15px; text-align: center; font-size: 12px; margin-top: 20px; border-radius: 8px; }
            .highlight { background-color: #d4edda; padding: 10px; border-radius: 4px; border-left: 4px solid #28a745; }
            .table { width: 100%; border-collapse: collapse; margin: 15px 0; }
            .table th, .table td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
            .table th { background-color: #f8f9fa; }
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
                <h3>📋 Detalles de la Factura</h3>
                <table class="table">
                    <tr><th>Número:</th><td>${facturaData.numero}</td></tr>
                    <tr><th>Fecha:</th><td>${facturaData.fecha}</td></tr>
                    <tr><th>Cliente:</th><td>${facturaData.cliente}</td></tr>
                    <tr><th>Monto Total:</th><td>₡${facturaData.monto.toLocaleString()}</td></tr>
                    <tr><th>Estado:</th><td>${facturaData.estado}</td></tr>
                </table>
            </div>
            
            <div class="highlight">
                <strong>✅ Estado:</strong> Su factura ha sido procesada correctamente y está lista para ser enviada a la Dirección General de Tributación.
            </div>
            
            <h3>📎 Archivos Adjuntos</h3>
            <ul>
                <li>📄 <strong>Factura XML:</strong> Documento XML firmado digitalmente</li>
                <li>📄 <strong>Factura PDF:</strong> Representación visual de la factura</li>
                <li>📄 <strong>Respuesta Hacienda:</strong> Confirmación de recepción</li>
            </ul>
            
            <p>Si tiene alguna consulta, no dude en contactarnos.</p>
            
            <p>Saludos cordiales,<br>
            <strong>Equipo de INNOVA SMART CR</strong></p>
        </div>
        
        <div class="footer">
            <p><strong>INNOVA SMART CR S.A.</strong> | info@innovasmartcr.com | Tel: (506) 2222-2222</p>
            <p>Este es un email automático, por favor no responder a esta dirección.</p>
        </div>
    </body>
    </html>`;
}

// 🎯 EJEMPLOS DE USO

/**
 * Ejemplo 1: Envío simple solo con HTML
 */
async function ejemploEnvioSimple() {
    try {
        const resultado = await enviarEmailConArchivos({
            to: 'cliente@ejemplo.com',
            subject: 'Factura Electrónica - INNOVA SMART CR',
            message: '<h1>Su factura está lista</h1><p>Gracias por su compra.</p>'
        });
        
        console.log('✅ Email simple enviado:', resultado);
        return resultado;
        
    } catch (error) {
        console.error('❌ Error:', error.message);
    }
}

/**
 * Ejemplo 2: Envío con PDF y XMLs
 */
async function ejemploEnvioCompleto() {
    try {
        // Datos de la factura
        const facturaData = {
            numero: '000010000000001',
            fecha: '5 de Octubre, 2025',
            cliente: 'Cliente Ejemplo S.A.',
            monto: 113000.00,
            estado: 'Firmada y lista para envío a Hacienda'
        };
        
        // Crear HTML
        const htmlFactura = crearHTMLFactura(facturaData);
        
        // Simular archivos (en tu caso real, estos vendrían de inputs de archivo)
        const pdfBase64 = 'UEsDBBQAAAAIAA=='; // Base64 de un PDF de ejemplo
        const xml1Base64 = 'UEsDBBQAAAAIAA=='; // Base64 de XML1
        const xml2Base64 = 'UEsDBBQAAAAIAA=='; // Base64 de XML2
        
        const resultado = await enviarEmailConArchivos({
            to: 'cliente@ejemplo.com',
            subject: `Factura Electrónica ${facturaData.numero} - INNOVA SMART CR`,
            message: htmlFactura,
            pdf_base64: pdfBase64,
            xml1_base64: xml1Base64,
            xml2_base64: xml2Base64,
            pdf_filename: 'factura.pdf',
            xml1_filename: 'factura.xml',
            xml2_filename: 'respuesta_hacienda.xml'
        });
        
        console.log('✅ Email completo enviado:', resultado);
        return resultado;
        
    } catch (error) {
        console.error('❌ Error:', error.message);
    }
}

/**
 * Ejemplo 3: Con archivos reales desde input file
 */
async function ejemploConArchivosReales(pdfFile, xml1File, xml2File) {
    try {
        // Convertir archivos a Base64
        const pdfBase64 = await fileToBase64(pdfFile);
        const xml1Base64 = await fileToBase64(xml1File);
        const xml2Base64 = await fileToBase64(xml2File);
        
        const resultado = await enviarEmailConArchivos({
            to: 'cliente@ejemplo.com',
            subject: 'Factura Electrónica con Archivos Reales - INNOVA SMART CR',
            message: '<h1>Factura con archivos reales</h1><p>Adjuntos incluidos.</p>',
            pdf_base64: pdfBase64,
            xml1_base64: xml1Base64,
            xml2_base64: xml2Base64,
            pdf_filename: pdfFile.name,
            xml1_filename: xml1File.name,
            xml2_filename: xml2File.name
        });
        
        console.log('✅ Email con archivos reales enviado:', resultado);
        return resultado;
        
    } catch (error) {
        console.error('❌ Error:', error.message);
    }
}

// 🌐 Para usar en el navegador
function setupFormulario() {
    const form = document.getElementById('formulario-email');
    const toInput = document.getElementById('email-to');
    const subjectInput = document.getElementById('email-subject');
    const messageInput = document.getElementById('email-message');
    const pdfInput = document.getElementById('pdf-file');
    const xml1Input = document.getElementById('xml1-file');
    const xml2Input = document.getElementById('xml2-file');
    const resultado = document.getElementById('resultado');
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        try {
            const emailData = {
                to: toInput.value,
                subject: subjectInput.value,
                message: messageInput.value
            };
            
            // Agregar archivos si están seleccionados
            if (pdfInput.files[0]) {
                emailData.pdf_base64 = await fileToBase64(pdfInput.files[0]);
                emailData.pdf_filename = pdfInput.files[0].name;
            }
            
            if (xml1Input.files[0]) {
                emailData.xml1_base64 = await fileToBase64(xml1Input.files[0]);
                emailData.xml1_filename = xml1Input.files[0].name;
            }
            
            if (xml2Input.files[0]) {
                emailData.xml2_base64 = await fileToBase64(xml2Input.files[0]);
                emailData.xml2_filename = xml2Input.files[0].name;
            }
            
            const resultado = await enviarEmailConArchivos(emailData);
            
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
        enviarEmailConArchivos,
        fileToBase64,
        crearHTMLFactura,
        ejemploEnvioSimple,
        ejemploEnvioCompleto,
        ejemploConArchivosReales
    };
}

// 🎯 Ejecutar ejemplos si se ejecuta directamente
if (typeof window === 'undefined') {
    console.log('🚀 Ejecutando ejemplos...');
    ejemploEnvioSimple();
}
