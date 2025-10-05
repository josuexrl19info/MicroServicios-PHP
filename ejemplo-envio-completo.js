// 📧 Ejemplo completo de envío de email con archivos
// Incluye HTML, PDF y XML como adjuntos

const API_BASE_URL = 'http://localhost:8000';
const API_KEY = 'tu-api-key-super-secreta-123';

// 📁 Función para subir archivos
async function subirArchivos(files) {
    try {
        console.log('📁 Subiendo archivos...');
        
        const filesData = [];
        
        for (const file of files) {
            const base64Content = await fileToBase64(file);
            filesData.push({
                filename: file.name,
                content: base64Content,
                mime_type: file.type
            });
        }
        
        const response = await fetch(`${API_BASE_URL}/upload`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-API-Key': API_KEY
            },
            body: JSON.stringify({
                files: filesData
            })
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(`Error ${response.status}: ${data.error}`);
        }
        
        if (data.success) {
            console.log('✅ Archivos subidos exitosamente!');
            console.log('📁 Archivos:', data.uploaded_files.length);
            console.log('📊 Tamaño total:', data.total_size_formatted);
            return data.uploaded_files;
        } else {
            throw new Error(data.error || 'Error desconocido');
        }
        
    } catch (error) {
        console.error('❌ Error subiendo archivos:', error.message);
        throw error;
    }
}

// 📧 Función para enviar email con archivos subidos
async function enviarEmailConArchivos(to, subject, message, uploadedFiles, options = {}) {
    try {
        console.log('📧 Enviando email con archivos...');
        
        const response = await fetch(`${API_BASE_URL}/email`, {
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
                attachments: options.attachments || [],
                uploaded_files: uploadedFiles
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

// 🔄 Función para convertir archivo a Base64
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

// 📄 Función para crear HTML de factura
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

// 🎯 Ejemplo completo de uso
async function ejemploEnvioCompleto() {
    try {
        console.log('🚀 Iniciando ejemplo completo de envío de email...');
        
        // Datos de la factura
        const facturaData = {
            numero: '000010000000001',
            fecha: '5 de Octubre, 2025',
            cliente: 'Cliente Ejemplo S.A.',
            monto: 113000.00,
            estado: 'Firmada y lista para envío a Hacienda'
        };
        
        // Crear HTML de la factura
        const htmlFactura = crearHTMLFactura(facturaData);
        
        // Simular archivos (en un caso real, estos vendrían de un input file)
        const archivosSimulados = [
            {
                name: 'factura.xml',
                type: 'application/xml',
                content: '<?xml version="1.0" encoding="UTF-8"?><factura>...</factura>'
            },
            {
                name: 'factura.pdf',
                type: 'application/pdf',
                content: 'PDF content here...'
            },
            {
                name: 'respuesta_hacienda.xml',
                type: 'application/xml',
                content: '<?xml version="1.0" encoding="UTF-8"?><respuesta>...</respuesta>'
            }
        ];
        
        // Convertir archivos simulados a File objects
        const files = archivosSimulados.map(archivo => {
            const blob = new Blob([archivo.content], { type: archivo.type });
            return new File([blob], archivo.name, { type: archivo.type });
        });
        
        // Paso 1: Subir archivos
        console.log('\n📁 Paso 1: Subiendo archivos...');
        const uploadedFiles = await subirArchivos(files);
        
        // Paso 2: Enviar email con archivos
        console.log('\n📧 Paso 2: Enviando email...');
        const resultado = await enviarEmailConArchivos(
            'cliente@ejemplo.com',
            `Factura Electrónica ${facturaData.numero} - INNOVA SMART CR`,
            htmlFactura,
            uploadedFiles,
            { is_html: true }
        );
        
        console.log('\n🎉 ¡Proceso completado exitosamente!');
        return resultado;
        
    } catch (error) {
        console.error('💥 Error en el ejemplo completo:', error.message);
    }
}

// 🌐 Para usar en el navegador con input files
function setupFormularioCompleto() {
    const form = document.getElementById('formulario-completo');
    const fileInput = document.getElementById('archivos');
    const toInput = document.getElementById('email-to');
    const subjectInput = document.getElementById('email-subject');
    const messageInput = document.getElementById('email-message');
    const resultado = document.getElementById('resultado-completo');
    const progressBar = document.getElementById('progress-bar');
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        try {
            const files = Array.from(fileInput.files);
            const to = toInput.value;
            const subject = subjectInput.value;
            const message = messageInput.value;
            
            if (files.length === 0) {
                throw new Error('Seleccione al menos un archivo');
            }
            
            // Mostrar progreso
            progressBar.style.display = 'block';
            progressBar.value = 0;
            
            // Subir archivos
            progressBar.value = 30;
            const uploadedFiles = await subirArchivos(files);
            
            // Enviar email
            progressBar.value = 70;
            const resultado = await enviarEmailConArchivos(to, subject, message, uploadedFiles, { is_html: true });
            
            progressBar.value = 100;
            
            resultado.innerHTML = `
                <div class="success">
                    <h3>✅ Email Enviado Exitosamente</h3>
                    <p><strong>Message ID:</strong> ${resultado.message_id}</p>
                    <p><strong>Timestamp:</strong> ${resultado.timestamp}</p>
                    <p><strong>Archivos adjuntos:</strong> ${uploadedFiles.length}</p>
                </div>
            `;
            
        } catch (error) {
            resultado.innerHTML = `
                <div class="error">
                    <h3>❌ Error</h3>
                    <p>${error.message}</p>
                </div>
            `;
        } finally {
            progressBar.style.display = 'none';
        }
    });
}

// 📱 Para usar en Node.js
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        subirArchivos,
        enviarEmailConArchivos,
        crearHTMLFactura,
        ejemploEnvioCompleto
    };
}

// 🎯 Ejecutar ejemplo si se ejecuta directamente
if (typeof window === 'undefined') {
    ejemploEnvioCompleto();
}
