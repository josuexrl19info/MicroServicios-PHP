// 🔐 Ejemplo de uso con contraseñas encriptadas
// Para cuando tu aplicación envía contraseñas encriptadas

const API_URL = 'http://localhost:8000/php-signing-service-secure.php';
const API_KEY = 'tu-api-key-super-secreta-123';

// 📝 Función para firmar XML con contraseña encriptada
async function firmarXMLConContraseñaEncriptada(xmlContent, certificateBase64, encryptedPassword) {
    try {
        console.log('🔐 Iniciando proceso de firma XML con contraseña encriptada...');
        
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-API-Key': API_KEY
            },
            body: JSON.stringify({
                xml: xmlContent,
                certificate_base64: certificateBase64,
                password: encryptedPassword // ← Contraseña ya encriptada
            })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(`Error ${response.status}: ${data.error}`);
        }

        if (data.success) {
            console.log('✅ XML firmado exitosamente!');
            console.log('📄 XML firmado:', data.signed_xml);
            console.log('⏰ Timestamp:', data.timestamp);
            console.log('🔄 Requests restantes:', data.rate_limit_remaining);
            return data.signed_xml;
        } else {
            throw new Error(data.error || 'Error desconocido');
        }

    } catch (error) {
        console.error('❌ Error firmando XML:', error.message);
        throw error;
    }
}

// 📄 Ejemplo de XML de prueba
const xmlEjemplo = `<?xml version="1.0" encoding="UTF-8"?>
<FacturaElectronica xmlns="https://cdn.comprobanteselectronicos.go.cr/xml-schemas/v4.3/facturaElectronica"
                   xmlns:ds="http://www.w3.org/2000/09/xmldsig#"
                   xmlns:xs="http://www.w3.org/2001/XMLSchema"
                   xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
                   xsi:schemaLocation="https://cdn.comprobanteselectronicos.go.cr/xml-schemas/v4.3/facturaElectronica https://cdn.comprobanteselectronicos.go.cr/xml-schemas/v4.3/facturaElectronica.xsd">
  <Clave>50624091800030195001000100001000000001123456789</Clave>
  <CodigoActividad>620100</CodigoActividad>
  <NumeroConsecutivo>000010000000001</NumeroConsecutivo>
  <FechaEmision>2024-01-15T10:30:00-06:00</FechaEmision>
  <Emisor>
    <Nombre>INNOVA SMART CR S.A.</Nombre>
    <Identificacion>
      <Tipo>02</Tipo>
      <Numero>310123456789</Numero>
    </Identificacion>
    <NombreComercial>INNOVA SMART</NombreComercial>
    <Ubicacion>
      <Provincia>1</Provincia>
      <Canton>01</Canton>
      <Distrito>01</Distrito>
      <Barrio>01</Barrio>
      <OtrasSenas>Frente al parque central</OtrasSenas>
    </Ubicacion>
    <Telefono>
      <CodigoPais>506</CodigoPais>
      <NumTelefono>22222222</NumTelefono>
    </Telefono>
    <Fax>
      <CodigoPais>506</CodigoPais>
      <NumTelefono>22222223</NumTelefono>
    </Fax>
    <Email>info@innovasmartcr.com</Email>
  </Emisor>
  <Receptor>
    <Nombre>Cliente de Prueba</Nombre>
    <Identificacion>
      <Tipo>02</Tipo>
      <Numero>310987654321</Numero>
    </Identificacion>
    <NombreComercial>Cliente Test</NombreComercial>
    <Ubicacion>
      <Provincia>1</Provincia>
      <Canton>01</Canton>
      <Distrito>01</Distrito>
      <Barrio>01</Barrio>
      <OtrasSenas>Oficina principal</OtrasSenas>
    </Ubicacion>
    <Telefono>
      <CodigoPais>506</CodigoPais>
      <NumTelefono>88888888</NumTelefono>
    </Telefono>
    <Email>cliente@test.com</Email>
  </Receptor>
  <CondicionVenta>01</CondicionVenta>
  <PlazoCredito>30</PlazoCredito>
  <MedioPago>01</MedioPago>
  <DetalleServicio>
    <LineaDetalle>
      <NumeroLinea>1</NumeroLinea>
      <Codigo>001</Codigo>
      <Cantidad>1</Cantidad>
      <UnidadMedida>Unid</UnidadMedida>
      <UnidadMedidaComercial>Unidad</UnidadMedidaComercial>
      <Detalle>Servicio de consultoría</Detalle>
      <PrecioUnitario>100000.00</PrecioUnitario>
      <MontoTotal>100000.00</MontoTotal>
      <SubTotal>100000.00</SubTotal>
      <BaseImponible>100000.00</BaseImponible>
      <Impuesto>
        <Codigo>01</Codigo>
        <CodigoTarifa>08</CodigoTarifa>
        <Tarifa>13.00</Tarifa>
        <Monto>13000.00</Monto>
      </Impuesto>
      <MontoTotalLinea>113000.00</MontoTotalLinea>
    </LineaDetalle>
  </DetalleServicio>
  <ResumenFactura>
    <CodigoMoneda>CRC</CodigoMoneda>
    <TipoCambio>1</TipoCambio>
    <TotalServiciosGravados>100000.00</TotalServiciosGravados>
    <TotalServiciosExentos>0.00</TotalServiciosExentos>
    <TotalServiciosExonerado>0.00</TotalServiciosExonerado>
    <TotalMercanciasGravadas>0.00</TotalMercanciasGravadas>
    <TotalMercanciasExentas>0.00</TotalMercanciasExentas>
    <TotalMercanciasExonerada>0.00</TotalMercanciasExonerada>
    <TotalGravado>100000.00</TotalGravado>
    <TotalExento>0.00</TotalExento>
    <TotalExonerado>0.00</TotalExonerado>
    <TotalVenta>100000.00</TotalVenta>
    <TotalDescuentos>0.00</TotalDescuentos>
    <TotalVentaNeta>100000.00</TotalVentaNeta>
    <TotalImpuesto>13000.00</TotalImpuesto>
    <TotalComprobante>113000.00</TotalComprobante>
  </ResumenFactura>
  <InformacionReferencia>
    <TipoDoc>01</TipoDoc>
    <Numero>000010000000000</Numero>
    <FechaEmision>2024-01-01T10:00:00-06:00</FechaEmision>
    <Codigo>01</Codigo>
    <Razon>Referencia de prueba</Razon>
  </InformacionReferencia>
  <Otros>
    <OtroTexto>Información adicional de prueba</OtroTexto>
  </Otros>
</FacturaElectronica>`;

// 🎯 Ejemplo de uso completo con contraseña encriptada
async function ejemploConContraseñaEncriptada() {
    try {
        // En un entorno real, obtendrías estos valores de:
        // - XML: Tu generador de facturas
        // - Certificado: Input file del usuario
        // - Contraseña encriptada: De tu sistema de encriptación
        
        const certificateBase64 = "MIIKpAIBAzCCCl4GCSqGSIb3DQEHAaCCCk8EggpL..."; // Tu certificado en Base64
        
        // 🔐 Contraseña ENCRIPTADA (viene de tu sistema)
        // Esta contraseña ya está encriptada con AES-GCM + PBKDF2
        const encryptedPassword = "tu_contraseña_encriptada_en_base64_aqui";
        
        console.log('🚀 Iniciando ejemplo con contraseña encriptada...');
        console.log('🔐 Contraseña encriptada detectada automáticamente');
        
        const xmlFirmado = await firmarXMLConContraseñaEncriptada(
            xmlEjemplo, 
            certificateBase64, 
            encryptedPassword
        );
        
        console.log('🎉 ¡Proceso completado exitosamente!');
        console.log('📄 XML firmado guardado en variable xmlFirmado');
        
        return xmlFirmado;
        
    } catch (error) {
        console.error('💥 Error en el ejemplo:', error.message);
    }
}

// 🔧 Función para detectar si una contraseña está encriptada
function esContraseñaEncriptada(password) {
    try {
        // Verificar si es Base64 válido
        const decoded = atob(password);
        
        // Verificar longitud mínima (salt + IV + al menos 1 byte de datos)
        return decoded.length >= 29; // 16 + 12 + 1
    } catch (e) {
        return false;
    }
}

// 🌐 Para usar en el navegador (HTML)
function setupFormularioConEncriptacion() {
    const form = document.getElementById('formulario-firma-encriptada');
    const xmlInput = document.getElementById('xml-content');
    const certInput = document.getElementById('certificate-file');
    const passInput = document.getElementById('encrypted-password');
    const resultado = document.getElementById('resultado');
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        try {
            const xmlContent = xmlInput.value;
            const certificateBase64 = await fileToBase64(certInput.files[0]);
            const encryptedPassword = passInput.value;
            
            // Verificar si la contraseña parece estar encriptada
            if (esContraseñaEncriptada(encryptedPassword)) {
                console.log('🔐 Contraseña encriptada detectada');
            } else {
                console.log('⚠️ La contraseña no parece estar encriptada');
            }
            
            const xmlFirmado = await firmarXMLConContraseñaEncriptada(
                xmlContent, 
                certificateBase64, 
                encryptedPassword
            );
            
            resultado.innerHTML = `
                <div class="success">
                    <h3>✅ XML Firmado Exitosamente</h3>
                    <textarea readonly>${xmlFirmado}</textarea>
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
        firmarXMLConContraseñaEncriptada,
        esContraseñaEncriptada,
        ejemploConContraseñaEncriptada
    };
}

// 🎯 Ejecutar ejemplo si se ejecuta directamente
if (typeof window === 'undefined') {
    ejemploConContraseñaEncriptada();
}
