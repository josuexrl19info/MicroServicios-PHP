// 🚀 Ejemplo de uso del API de Firma XML con JavaScript
// Para usar en tu aplicación web o Node.js

const API_URL = 'http://localhost:8000/php-signing-service-secure.php';
const API_KEY = 'tu-api-key-super-secreta-123';

// 📝 Función para firmar XML
async function firmarXML(xmlContent, certificateBase64, password) {
    try {
        console.log('🔐 Iniciando proceso de firma XML...');
        
        const response = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-API-Key': API_KEY
            },
            body: JSON.stringify({
                xml: xmlContent,
                certificate_base64: certificateBase64,
                password: password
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

// 🔧 Función para convertir archivo a Base64
function fileToBase64(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = () => {
            // Remover el prefijo "data:application/octet-stream;base64,"
            const base64 = reader.result.split(',')[1];
            resolve(base64);
        };
        reader.onerror = error => reject(error);
    });
}

// 🎯 Ejemplo de uso completo
async function ejemploCompleto() {
    try {
        // En un entorno real, obtendrías estos valores de:
        // - XML: Tu generador de facturas
        // - Certificado: Input file del usuario
        // - Contraseña: Input del usuario
        
        const certificateBase64 = "MIIKpAIBAzCCCl4GCSqGSIb3DQEHAaCCCk8EggpL..."; // Tu certificado en Base64
        const password = "tu_contraseña_del_certificado"; // Tu contraseña
        
        console.log('🚀 Iniciando ejemplo de firma XML...');
        
        const xmlFirmado = await firmarXML(xmlEjemplo, certificateBase64, password);
        
        console.log('🎉 ¡Proceso completado exitosamente!');
        console.log('📄 XML firmado guardado en variable xmlFirmado');
        
        // Aquí puedes hacer lo que necesites con el XML firmado:
        // - Enviarlo a Hacienda
        // - Guardarlo en base de datos
        // - Mostrarlo al usuario
        // - etc.
        
        return xmlFirmado;
        
    } catch (error) {
        console.error('💥 Error en el ejemplo:', error.message);
    }
}

// 🌐 Para usar en el navegador (HTML)
function setupFormularioFirma() {
    const form = document.getElementById('formulario-firma');
    const xmlInput = document.getElementById('xml-content');
    const certInput = document.getElementById('certificate-file');
    const passInput = document.getElementById('certificate-password');
    const resultado = document.getElementById('resultado');
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        try {
            const xmlContent = xmlInput.value;
            const certificateBase64 = await fileToBase64(certInput.files[0]);
            const password = passInput.value;
            
            const xmlFirmado = await firmarXML(xmlContent, certificateBase64, password);
            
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
        firmarXML,
        fileToBase64,
        ejemploCompleto
    };
}

// 🎯 Ejecutar ejemplo si se ejecuta directamente
if (typeof window === 'undefined') {
    ejemploCompleto();
}
