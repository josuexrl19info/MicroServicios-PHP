#!/bin/bash

# 🚀 Ejemplo de uso del API de Firma XML
# Asegúrate de tener tu certificado P12 y XML listos

echo "🔐 Ejemplo de Firma XML - API Local"
echo "=================================="

# Configuración
API_URL="http://localhost:8000/php-signing-service-secure.php"
API_KEY="tu-api-key-super-secreta-123"

# Ejemplo de XML (reemplaza con tu XML real)
XML_CONTENT='<?xml version="1.0" encoding="UTF-8"?>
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
</FacturaElectronica>'

# Convertir certificado P12 a Base64 (reemplaza con tu certificado real)
# CERTIFICATE_BASE64=$(base64 -i tu_certificado.p12)
CERTIFICATE_BASE64="MIIKpAIBAzCCCl4GCSqGSIb3DQEHAaCCCk8EggpLMIIKRzCCBX8GCSqGSIb3DQEHAaCCBXAEggVs..."

# Contraseña del certificado (reemplaza con tu contraseña real)
CERTIFICATE_PASSWORD="tu_contraseña_del_certificado"

echo "📤 Enviando solicitud de firma..."
echo "🔗 URL: $API_URL"
echo "🔑 API Key: ${API_KEY:0:8}..."

# Realizar la petición
curl -X POST "$API_URL" \
  -H "Content-Type: application/json" \
  -H "X-API-Key: $API_KEY" \
  -d "{
    \"xml\": \"$XML_CONTENT\",
    \"certificate_base64\": \"$CERTIFICATE_BASE64\",
    \"password\": \"$CERTIFICATE_PASSWORD\"
  }" \
  -w "\n\n📊 Estadísticas:\nTiempo total: %{time_total}s\nTamaño respuesta: %{size_download} bytes\nCódigo HTTP: %{http_code}\n" \
  -s

echo ""
echo "✅ ¡Ejemplo completado!"
echo ""
echo "💡 Para usar con tu certificado real:"
echo "1. Reemplaza CERTIFICATE_BASE64 con tu certificado en Base64"
echo "2. Reemplaza CERTIFICATE_PASSWORD con tu contraseña real"
echo "3. Reemplaza XML_CONTENT con tu XML real"
echo "4. Ejecuta: bash ejemplo-uso-curl.sh"
