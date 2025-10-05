// Ejemplo de cómo consumir el servicio SEGURO desde React
// Reemplaza con tu dominio personalizado

const XML_SIGNING_SERVICE_URL = 'https://api.tu-dominio.com/php-signing-service-secure.php';
const API_KEY = 'tu-api-key-super-secreta-123'; // Cambia esto por tu API key real

export const signXMLSecure = async (xmlContent, certificateFile, password) => {
  try {
    // Convertir el archivo P12 a base64
    const certificateBase64 = await fileToBase64(certificateFile);
    
    // Preparar los datos para enviar
    const requestData = {
      xml: xmlContent,
      certificate_base64: certificateBase64,
      password: password
    };
    
    // Hacer la petición al servicio SEGURO
    const response = await fetch(XML_SIGNING_SERVICE_URL, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-API-Key': API_KEY, // ← API Key para autenticación
      },
      body: JSON.stringify(requestData)
    });
    
    const result = await response.json();
    
    if (!response.ok) {
      throw new Error(result.error || 'Error firmando XML');
    }
    
    if (!result.success) {
      throw new Error(result.error || 'Error en el proceso de firma');
    }
    
    return {
      signed_xml: result.signed_xml,
      timestamp: result.timestamp,
      rate_limit_remaining: result.rate_limit_remaining
    };
    
  } catch (error) {
    console.error('Error firmando XML:', error);
    throw error;
  }
};

// Función auxiliar para convertir archivo a base64
const fileToBase64 = (file) => {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.readAsDataURL(file);
    reader.onload = () => {
      // Remover el prefijo "data:application/x-pkcs12;base64,"
      const base64 = reader.result.split(',')[1];
      resolve(base64);
    };
    reader.onerror = error => reject(error);
  });
};

// Hook personalizado para manejar la firma
export const useXMLSigner = () => {
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [rateLimitRemaining, setRateLimitRemaining] = useState(null);

  const signXML = async (xmlContent, certificateFile, password) => {
    setLoading(true);
    setError('');

    try {
      const result = await signXMLSecure(xmlContent, certificateFile, password);
      setRateLimitRemaining(result.rate_limit_remaining);
      return result.signed_xml;
    } catch (err) {
      setError(err.message);
      throw err;
    } finally {
      setLoading(false);
    }
  };

  return {
    signXML,
    loading,
    error,
    rateLimitRemaining
  };
};

// Componente React mejorado con seguridad
export const SecureXMLSignerComponent = () => {
  const [xmlContent, setXmlContent] = useState('');
  const [certificateFile, setCertificateFile] = useState(null);
  const [password, setPassword] = useState('');
  const [signedXML, setSignedXML] = useState('');
  const [apiKey, setApiKey] = useState(API_KEY);
  
  const { signXML, loading, error, rateLimitRemaining } = useXMLSigner();

  const handleSign = async () => {
    if (!xmlContent || !certificateFile || !password) {
      setError('Todos los campos son requeridos');
      return;
    }

    if (!apiKey) {
      setError('API Key es requerida');
      return;
    }

    try {
      const signed = await signXML(xmlContent, certificateFile, password);
      setSignedXML(signed);
    } catch (err) {
      // Error ya manejado por el hook
    }
  };

  return (
    <div style={{ maxWidth: '800px', margin: '0 auto', padding: '20px' }}>
      <h2>🔐 Firmar XML para Hacienda (Versión Segura)</h2>
      
      {/* API Key Input */}
      <div style={{ marginBottom: '20px', padding: '15px', backgroundColor: '#f8f9fa', borderRadius: '5px' }}>
        <label style={{ display: 'block', marginBottom: '5px', fontWeight: 'bold' }}>
          🔑 API Key:
        </label>
        <input 
          type="password"
          value={apiKey}
          onChange={(e) => setApiKey(e.target.value)}
          style={{ width: '100%', padding: '8px', border: '1px solid #ddd', borderRadius: '3px' }}
          placeholder="Ingresa tu API Key"
        />
        <small style={{ color: '#666' }}>
          Esta API Key es necesaria para autenticarte con el servicio
        </small>
      </div>
      
      {/* XML Content */}
      <div style={{ marginBottom: '20px' }}>
        <label style={{ display: 'block', marginBottom: '5px', fontWeight: 'bold' }}>
          📄 Contenido XML:
        </label>
        <textarea 
          value={xmlContent}
          onChange={(e) => setXmlContent(e.target.value)}
          rows={10}
          style={{ width: '100%', padding: '8px', border: '1px solid #ddd', borderRadius: '3px', fontFamily: 'monospace' }}
          placeholder="Pega aquí el contenido XML a firmar..."
        />
      </div>
      
      {/* Certificate File */}
      <div style={{ marginBottom: '20px' }}>
        <label style={{ display: 'block', marginBottom: '5px', fontWeight: 'bold' }}>
          📜 Certificado P12:
        </label>
        <input 
          type="file"
          accept=".p12,.pfx"
          onChange={(e) => setCertificateFile(e.target.files[0])}
          style={{ width: '100%', padding: '8px', border: '1px solid #ddd', borderRadius: '3px' }}
        />
      </div>
      
      {/* Password */}
      <div style={{ marginBottom: '20px' }}>
        <label style={{ display: 'block', marginBottom: '5px', fontWeight: 'bold' }}>
          🔒 Contraseña del certificado:
        </label>
        <input 
          type="password"
          value={password}
          onChange={(e) => setPassword(e.target.value)}
          style={{ width: '100%', padding: '8px', border: '1px solid #ddd', borderRadius: '3px' }}
          placeholder="Contraseña del archivo P12"
        />
      </div>
      
      {/* Sign Button */}
      <button 
        onClick={handleSign} 
        disabled={loading}
        style={{
          width: '100%',
          padding: '12px',
          backgroundColor: loading ? '#6c757d' : '#007bff',
          color: 'white',
          border: 'none',
          borderRadius: '5px',
          fontSize: '16px',
          cursor: loading ? 'not-allowed' : 'pointer'
        }}
      >
        {loading ? '⏳ Firmando...' : '✍️ Firmar XML'}
      </button>
      
      {/* Rate Limit Info */}
      {rateLimitRemaining !== null && (
        <div style={{ marginTop: '10px', padding: '10px', backgroundColor: '#e7f3ff', borderRadius: '5px' }}>
          <small>📊 Requests restantes este minuto: {rateLimitRemaining}</small>
        </div>
      )}
      
      {/* Error Display */}
      {error && (
        <div style={{ marginTop: '15px', padding: '10px', backgroundColor: '#f8d7da', color: '#721c24', borderRadius: '5px' }}>
          ❌ Error: {error}
        </div>
      )}
      
      {/* Success Display */}
      {signedXML && (
        <div style={{ marginTop: '20px' }}>
          <h3>✅ XML Firmado Exitosamente:</h3>
          <textarea 
            value={signedXML}
            readOnly
            rows={15}
            style={{ width: '100%', padding: '8px', border: '1px solid #ddd', borderRadius: '3px', fontFamily: 'monospace', fontSize: '12px' }}
          />
          <button 
            onClick={() => navigator.clipboard.writeText(signedXML)}
            style={{ marginTop: '10px', padding: '8px 16px', backgroundColor: '#28a745', color: 'white', border: 'none', borderRadius: '3px', cursor: 'pointer' }}
          >
            📋 Copiar al Portapapeles
          </button>
        </div>
      )}
    </div>
  );
};
