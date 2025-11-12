// API Configuration
// Auto-detect API URL based on current host

// Get current hostname (e.g., localhost, 192.168.1.10, etc.)
const getApiUrl = () => {
  // Get current hostname FIRST to check if we're on network
  const hostname = window.location.hostname;
  const protocol = window.location.protocol;
  const port = window.location.port;
  
  // Check if accessing from network IP (not localhost)
  const isLocalhost = hostname === 'localhost' || 
                      hostname === '127.0.0.1' || 
                      hostname === '::1' ||
                      hostname.startsWith('127.');
  
  console.log('🔍 API URL Detection:', {
    hostname: hostname,
    protocol: protocol,
    port: port,
    fullUrl: window.location.href,
    isLocalhost: isLocalhost,
    envApiUrl: process.env.REACT_APP_API_URL
  });
  
  // If accessing from network IP, ALWAYS use network IP for API (ignore .env)
  if (!isLocalhost) {
    // Always use http:// for API (backend runs on HTTP, not HTTPS)
    const apiHost = `http://${hostname}:8000/api`;
    console.log('✅ NETWORK MODE - Using network API URL:', apiHost);
    console.log('   Frontend URL:', window.location.origin);
    console.log('   Backend API:', apiHost);
    console.log('   ⚠️ Ignoring REACT_APP_API_URL from .env (using network IP instead)');
    return apiHost;
  }
  
  // Only use .env if we're on localhost
  if (isLocalhost && process.env.REACT_APP_API_URL) {
    console.log('✅ LOCALHOST MODE - Using API URL from .env:', process.env.REACT_APP_API_URL);
    return process.env.REACT_APP_API_URL;
  }

  // Default to localhost for development
  const localApiUrl = 'http://localhost:8000/api';
  console.log('✅ LOCALHOST MODE - Using default localhost API URL:', localApiUrl);
  return localApiUrl;
};

// API Base URL
export const API_BASE_URL = getApiUrl();

// Backend Base URL (without /api)
export const BACKEND_BASE_URL = API_BASE_URL.replace('/api', '');

// Full API endpoints
export const API_ENDPOINTS = {
  LOGIN: `${API_BASE_URL}/login`,
  LOGOUT: `${API_BASE_URL}/logout`,
  REGISTER_SUPIR: `${API_BASE_URL}/register-supir`,
  ME: `${API_BASE_URL}/me`,
  SUPIR_STATUS: `${API_BASE_URL}/supir/status`,
  SUPIR_ACTIVATE_GPS: `${API_BASE_URL}/supir/activate-gps`,
  SUPIR_DEACTIVATE_GPS: `${API_BASE_URL}/supir/deactivate-gps`,
  SUPIR_UPDATE_LOCATION: `${API_BASE_URL}/supir/update-location`,
  SUPIR_PROFILE: `${API_BASE_URL}/supir/profile`,
};

console.log('='.repeat(50));
console.log('🌐 API CONFIGURATION');
console.log('='.repeat(50));
console.log('Current Location:', window.location.href);
console.log('Detected Hostname:', window.location.hostname);
console.log('API Base URL:', API_BASE_URL);
console.log('All Endpoints:');
Object.entries(API_ENDPOINTS).forEach(([key, value]) => {
  console.log(`  ${key}: ${value}`);
});
console.log('='.repeat(50));

