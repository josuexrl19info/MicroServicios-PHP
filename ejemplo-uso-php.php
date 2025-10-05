<?php
// 🚀 Ejemplo de uso del API de Firma XML con PHP
// Para integrar en tu aplicación PHP existente

class XMLSignerClient {
    private $apiUrl;
    private $apiKey;
    
    public function __construct($apiUrl, $apiKey) {
        $this->apiUrl = $apiUrl;
        $this->apiKey = $apiKey;
    }
    
    /**
     * Firmar XML usando el microservicio
     * 
     * @param string $xmlContent XML a firmar
     * @param string $certificateBase64 Certificado P12 en Base64
     * @param string $password Contraseña del certificado
     * @return array Resultado de la firma
     * @throws Exception Si hay error en la firma
     */
    public function firmarXML($xmlContent, $certificateBase64, $password) {
        try {
            echo "🔐 Iniciando proceso de firma XML...\n";
            
            $data = [
                'xml' => $xmlContent,
                'certificate_base64' => $certificateBase64,
                'password' => $password
            ];
            
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $this->apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'X-API-Key: ' . $this->apiKey
                ],
                CURLOPT_TIMEOUT => 120, // 2 minutos
                CURLOPT_CONNECTTIMEOUT => 30
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                throw new Exception("Error cURL: $error");
            }
            
            $result = json_decode($response, true);
            
            if ($httpCode !== 200) {
                $errorMsg = $result['error'] ?? "Error HTTP $httpCode";
                throw new Exception($errorMsg);
            }
            
            if (!$result['success']) {
                throw new Exception($result['error'] ?? 'Error desconocido');
            }
            
            echo "✅ XML firmado exitosamente!\n";
            echo "⏰ Timestamp: " . $result['timestamp'] . "\n";
            echo "🔄 Requests restantes: " . $result['rate_limit_remaining'] . "\n";
            
            return $result;
            
        } catch (Exception $e) {
            echo "❌ Error firmando XML: " . $e->getMessage() . "\n";
            throw $e;
        }
    }
    
    /**
     * Convertir archivo P12 a Base64
     * 
     * @param string $filePath Ruta al archivo P12
     * @return string Certificado en Base64
     */
    public function fileToBase64($filePath) {
        if (!file_exists($filePath)) {
            throw new Exception("Archivo no encontrado: $filePath");
        }
        
        $content = file_get_contents($filePath);
        return base64_encode($content);
    }
}

// 📄 Ejemplo de XML de prueba
$xmlEjemplo = '<?xml version="1.0" encoding="UTF-8"?>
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
</FacturaElectronica>';

// 🎯 Ejemplo de uso completo
function ejemploCompleto() {
    try {
        // Configuración
        $apiUrl = 'http://localhost:8000/php-signing-service-secure.php';
        $apiKey = 'tu-api-key-super-secreta-123';
        
        // Crear cliente
        $signer = new XMLSignerClient($apiUrl, $apiKey);
        
        echo "🚀 Iniciando ejemplo de firma XML...\n";
        echo "=====================================\n";
        
        // En un entorno real, obtendrías estos valores de:
        // - XML: Tu generador de facturas
        // - Certificado: Archivo subido por el usuario
        // - Contraseña: Input del usuario
        
        $certificateBase64 = "MIIKpAIBAzCCCl4GCSqGSIb3DQEHAaCCCk8EggpL..."; // Tu certificado en Base64
        $password = "tu_contraseña_del_certificado"; // Tu contraseña
        
        // Firmar XML
        $resultado = $signer->firmarXML($xmlEjemplo, $certificateBase64, $password);
        
        echo "\n🎉 ¡Proceso completado exitosamente!\n";
        echo "📄 XML firmado guardado en resultado['signed_xml']\n";
        
        // Aquí puedes hacer lo que necesites con el XML firmado:
        // - Enviarlo a Hacienda
        // - Guardarlo en base de datos
        // - Mostrarlo al usuario
        // - etc.
        
        return $resultado['signed_xml'];
        
    } catch (Exception $e) {
        echo "💥 Error en el ejemplo: " . $e->getMessage() . "\n";
        return false;
    }
}

// 🔧 Función para usar con archivo real
function firmarConArchivo($xmlContent, $certificatePath, $password) {
    try {
        $apiUrl = 'http://localhost:8000/php-signing-service-secure.php';
        $apiKey = 'tu-api-key-super-secreta-123';
        
        $signer = new XMLSignerClient($apiUrl, $apiKey);
        
        // Convertir archivo a Base64
        $certificateBase64 = $signer->fileToBase64($certificatePath);
        
        // Firmar
        $resultado = $signer->firmarXML($xmlContent, $certificateBase64, $password);
        
        return $resultado['signed_xml'];
        
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
        return false;
    }
}

// 🎯 Ejecutar ejemplo si se ejecuta directamente
if (basename(__FILE__) == basename($_SERVER['SCRIPT_NAME'])) {
    ejemploCompleto();
}
?>
