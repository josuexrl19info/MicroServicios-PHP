#!/usr/bin/env -S php
<?php
// SPDX-License-Identifier: 0BSD
// SPDX-FileCopyrightText: © Francisco de la Peña. https://fran.cr/

// Check command line arguments
if ($argc != 5) {
    fwrite(STDERR, "Usage: php script.php <p12_file> <p12_passcode> <input_xml> <output_file>\n");
    exit(1);
}

$p12File = $argv[1];
$p12Passcode = $argv[2];
$inputFile = $argv[3];
$outputFile = $argv[4];

// Read XML from input file
$xml = file_get_contents($inputFile);
if ($xml === false) {
    fwrite(STDERR, "Error: Could not read input file '$inputFile'\n");
    exit(1);
}

// Format XML
$dom = new DOMDocument();
$dom->preserveWhiteSpace = false;
$dom->formatOutput = true;
$dom->loadXML($xml);
$formatted_xml = $dom->saveXML();

// Canonicalize XML
$dom = new DOMDocument();
$dom->loadXML($formatted_xml);
$canonical_xml = $dom->C14N(true);
$document_digest = base64_encode(hash('sha256', $canonical_xml, true));

date_default_timezone_set('America/Costa_Rica');
$signing_time = date(DATE_ATOM);

// Read P12 file
if (!file_exists($p12File)) {
    fwrite(STDERR, "Error: P12 file '$p12File' not found\n");
    exit(1);
}

$p12Content = file_get_contents($p12File);
if ($p12Content === false) {
    fwrite(STDERR, "Error: Could not read P12 file '$p12File'\n");
    exit(1);
}

// Configurar OpenSSL para soportar algoritmos legacy
$legacy_config = __DIR__ . '/openssl-legacy.cnf';
putenv("OPENSSL_CONF=$legacy_config");

// Configuración aplicada
error_log("Iniciando proceso de firma con configuración legacy");

// Intentar leer el P12 con la función PHP primero
if (!openssl_pkcs12_read($p12Content, $p12, $p12Passcode)) {
    error_log("PHP openssl_pkcs12_read failed, trying OpenSSL CLI...");
    
    // Si falla, usar OpenSSL CLI para extraer certificado y clave
    $temp_cert = tempnam(sys_get_temp_dir(), 'cert_');
    $temp_key = tempnam(sys_get_temp_dir(), 'key_');
    
    // Extraer certificado
    $cert_cmd = "OPENSSL_CONF=\"$legacy_config\" openssl pkcs12 -in \"$p12File\" -passin pass:\"$p12Passcode\" -nokeys -clcerts -out \"$temp_cert\" 2>&1";
    $cert_result = shell_exec($cert_cmd);
    
    // Extraer clave privada
    $key_cmd = "OPENSSL_CONF=\"$legacy_config\" openssl pkcs12 -in \"$p12File\" -passin pass:\"$p12Passcode\" -nocerts -nodes -out \"$temp_key\" 2>&1";
    $key_result = shell_exec($key_cmd);
    
    // Procesando certificado y clave
    
    if (!file_exists($temp_cert) || !file_exists($temp_key)) {
        unlink($temp_cert);
        unlink($temp_key);
        fwrite(STDERR, "Error: Could not extract certificate and key from P12 file\n");
        exit(1);
    }
    
    // Leer certificado y clave desde archivos temporales
    $cert_content = file_get_contents($temp_cert);
    $key_content = file_get_contents($temp_key);
    
    // Crear array similar al de openssl_pkcs12_read
    $p12 = [
        'cert' => $cert_content,
        'pkey' => $key_content
    ];
    
    // Limpiar archivos temporales
    unlink($temp_cert);
    unlink($temp_key);
    
    error_log("Successfully extracted certificate and key using OpenSSL CLI");
}

$cert_digest = base64_encode(openssl_x509_fingerprint($p12['cert'], 'sha256', true));

$cert = openssl_x509_parse($p12['cert']);

foreach ($cert['issuer'] as $key => $value) $subject[] = "$key=$value";
$subject = implode(',', array_reverse($subject));

$policy_id = 'https://cdn.comprobanteselectronicos.go.cr/xml-schemas/Resoluci%C3%B3n_General_sobre_disposiciones_t%C3%A9cnicas_comprobantes_electr%C3%B3nicos_para_efectos_tributarios.pdf';
$policy_digest = 'DWxin1xWOeI8OuWQXazh4VjLWAaCLAA954em7DMh0h8=';

openssl_x509_export($p12['cert'], $cert_base64);
$cert_base64 = str_replace('-----BEGIN CERTIFICATE-----', '', $cert_base64);
$cert_base64 = str_replace('-----END CERTIFICATE-----', '', $cert_base64);
$cert_base64 = str_replace("\r", '', str_replace("\n", '', $cert_base64));

$serial = hexdec($cert['serialNumberHex']);

$signed_properties =
"<xades:SignedProperties xmlns:xades=\"http://uri.etsi.org/01903/v1.3.2#\" Id=\"p1\">\n" .
"          <xades:SignedSignatureProperties>\n" .
"            <xades:SigningTime>$signing_time</xades:SigningTime>\n" .
"            <xades:SigningCertificate>\n" .
"              <xades:Cert>\n" .
"                <xades:CertDigest>\n" .
"                  <ds:DigestMethod xmlns:ds=\"http://www.w3.org/2000/09/xmldsig#\" Algorithm=\"http://www.w3.org/2001/04/xmlenc#sha256\"></ds:DigestMethod>\n" .
"                  <ds:DigestValue xmlns:ds=\"http://www.w3.org/2000/09/xmldsig#\">$cert_digest</ds:DigestValue>\n" .
"                </xades:CertDigest>\n" .
"                <xades:IssuerSerial>\n" .
"                  <ds:X509IssuerName xmlns:ds=\"http://www.w3.org/2000/09/xmldsig#\">$subject</ds:X509IssuerName>\n" .
"                  <ds:X509SerialNumber xmlns:ds=\"http://www.w3.org/2000/09/xmldsig#\">$serial</ds:X509SerialNumber>\n" .
"                </xades:IssuerSerial>\n" .
"              </xades:Cert>\n" .
"            </xades:SigningCertificate>\n" .
"            <xades:SignaturePolicyIdentifier>\n" .
"              <xades:SignaturePolicyId>\n" .
"                <xades:SigPolicyId>\n" .
"                  <xades:Identifier>$policy_id</xades:Identifier>\n" .
"                </xades:SigPolicyId>\n" .
"                <xades:SigPolicyHash>\n" .
"                  <ds:DigestMethod xmlns:ds=\"http://www.w3.org/2000/09/xmldsig#\" Algorithm=\"http://www.w3.org/2001/04/xmlenc#sha256\"></ds:DigestMethod>\n" .
"                  <ds:DigestValue xmlns:ds=\"http://www.w3.org/2000/09/xmldsig#\">$policy_digest</ds:DigestValue>\n" .
"                </xades:SigPolicyHash>\n" .
"              </xades:SignaturePolicyId>\n" .
"            </xades:SignaturePolicyIdentifier>\n" .
"          </xades:SignedSignatureProperties>\n" .
"          <xades:SignedDataObjectProperties>\n" .
"            <xades:DataObjectFormat ObjectReference=\"#r1\">\n" .
"              <xades:MimeType>text/xml</xades:MimeType>\n" .
"            </xades:DataObjectFormat>\n" .
"          </xades:SignedDataObjectProperties>\n" .
"        </xades:SignedProperties>";

$properties_digest = base64_encode(hash('sha256', $signed_properties, true));

// Clean unneeded xmlns after hashing (optional)
$signed_properties = str_replace(' xmlns:xades="http://uri.etsi.org/01903/v1.3.2#"', '', $signed_properties);
$signed_properties = str_replace(' xmlns:ds="http://www.w3.org/2000/09/xmldsig#"', '', $signed_properties);

$signed_info =
"<ds:SignedInfo xmlns:ds=\"http://www.w3.org/2000/09/xmldsig#\">\n" .
"      <ds:CanonicalizationMethod Algorithm=\"http://www.w3.org/2001/10/xml-exc-c14n#\"></ds:CanonicalizationMethod>\n" .
"      <ds:SignatureMethod Algorithm=\"http://www.w3.org/2001/04/xmldsig-more#rsa-sha256\"></ds:SignatureMethod>\n" .
"      <ds:Reference Id=\"r1\" URI=\"\">\n" .
"        <ds:Transforms>\n" .
"          <ds:Transform Algorithm=\"http://www.w3.org/TR/1999/REC-xpath-19991116\">\n" .
"            <ds:XPath>not(ancestor-or-self::ds:Signature)</ds:XPath>\n" .
"          </ds:Transform>\n" .
"          <ds:Transform Algorithm=\"http://www.w3.org/2001/10/xml-exc-c14n#\"></ds:Transform>\n" .
"        </ds:Transforms>\n" .
"        <ds:DigestMethod Algorithm=\"http://www.w3.org/2001/04/xmlenc#sha256\"></ds:DigestMethod>\n" .
"        <ds:DigestValue>$document_digest</ds:DigestValue>\n" .
"      </ds:Reference>\n" .
"      <ds:Reference Type=\"http://uri.etsi.org/01903#SignedProperties\" URI=\"#p1\">\n" .
"        <ds:Transforms>\n" .
"          <ds:Transform Algorithm=\"http://www.w3.org/2001/10/xml-exc-c14n#\"></ds:Transform>\n" .
"        </ds:Transforms>\n" .
"        <ds:DigestMethod Algorithm=\"http://www.w3.org/2001/04/xmlenc#sha256\"></ds:DigestMethod>\n" .
"        <ds:DigestValue>$properties_digest</ds:DigestValue>\n" .
"      </ds:Reference>\n" .
"    </ds:SignedInfo>";

openssl_sign($signed_info, $signature_value, $p12['pkey'], OPENSSL_ALGO_SHA256);
$signature_value_base64 = base64_encode($signature_value);

// Clean another unneeded xmlns after signing (optional)
$signed_info = str_replace(' xmlns:ds="http://www.w3.org/2000/09/xmldsig#"', '', $signed_info);

$signature =
"<ds:Signature xmlns:ds=\"http://www.w3.org/2000/09/xmldsig#\" Id=\"s1\">\n" .
"    $signed_info\n" .
"    <ds:SignatureValue Id=\"v1\">$signature_value_base64</ds:SignatureValue>\n" .
"    <ds:KeyInfo>\n" .
"      <ds:X509Data>\n" .
"        <ds:X509Certificate>$cert_base64</ds:X509Certificate>\n" .
"      </ds:X509Data>\n" .
"    </ds:KeyInfo>\n" .
"    <ds:Object>\n" .
"      <xades:QualifyingProperties xmlns:xades=\"http://uri.etsi.org/01903/v1.3.2#\" Target=\"#s1\">\n" .
"        $signed_properties\n" .
"      </xades:QualifyingProperties>\n" .
"    </ds:Object>\n" .
"  </ds:Signature>";

$dom_canonical_xml = new DOMDocument();
$dom_canonical_xml->loadXML($canonical_xml);
$dom_canonical_xml->encoding = 'UTF-8';

$dom_signature = new DOMDocument();
$dom_signature->loadXML($signature);

$dom_signature = $dom_canonical_xml->importNode($dom_signature->documentElement, true);
$dom_canonical_xml->documentElement->appendChild($dom_signature);

$signed_xml = $dom_canonical_xml->saveXML();

// Clean yet another unneeded xmlns after saving to file (optional)
$signed_xml = str_replace('xmlns:xades="http://uri.etsi.org/01903/v1.3.2#" Id', 'Id', $signed_xml);

// Save to output file instead of printing
if (file_put_contents($outputFile, $signed_xml) === false) {
    fwrite(STDERR, "Error: Could not write to output file '$outputFile'\n");
    exit(1);
}

echo "Successfully signed XML and saved to $outputFile\n";
