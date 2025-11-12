import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { toast } from 'react-toastify';
import { API_ENDPOINTS } from '../config/api';

const SopirLogin = ({ onLogin }) => {
  const navigate = useNavigate();
  const [isLogin, setIsLogin] = useState(true); // Toggle untuk login/register
  const [formData, setFormData] = useState({
    username: '',
    password: '',
    // Register fields
    name: '',
    no_wa: '',
    nama_sopir: '',
    id_driver: '',
    plat_nomor_bus: '',
    confirmPassword: ''
  });
  const [loading, setLoading] = useState(false);
  const [showSuccessModal, setShowSuccessModal] = useState(false);
  const [userData, setUserData] = useState(null);

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    // Immediate feedback - set loading state immediately
    setLoading(true);

    try {
      if (isLogin) {
        // Handle Login - optimized for faster response
        let response;
        try {
          response = await fetch(API_ENDPOINTS.LOGIN, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
            },
            body: JSON.stringify({
              username: formData.username,
              password: formData.password
            }),
            mode: 'cors',
            credentials: 'omit',
          });
        } catch (fetchError) {
          console.error('Fetch error:', fetchError);
          toast.error(`Tidak dapat terhubung ke server. Pastikan backend running di ${window.location.hostname}:8000`);
          setLoading(false);
          return;
        }

        // Check if response is OK
        if (!response.ok) {
          let errorData = {};
          try {
            errorData = await response.json();
          } catch (e) {
            // If JSON parse fails, try text
            const text = await response.text();
            errorData = text ? JSON.parse(text || '{}') : {};
          }
          
          const errorMessage = errorData.message || errorData.error || `HTTP Error: ${response.status}`;
          toast.error(errorMessage || 'Login gagal. Periksa username dan password Anda.');
          setLoading(false);
          return;
        }

        // Parse successful response - use json() directly for better performance
        let data = {};
        try {
          data = await response.json();
        } catch (e) {
          console.error('Failed to parse response:', e);
          toast.error('Gagal memproses response dari server');
          setLoading(false);
          return;
        }

        if (data.success && data.data && data.data.user) {
          // Check if user is sopir
          const userRole = data.data.user.role;
          if (userRole === 'sopir' || userRole === 'supir') {
            localStorage.setItem('token', data.data.token);
            localStorage.setItem('user', JSON.stringify(data.data.user));
            setUserData(data.data.user);
            setShowSuccessModal(true);
            
            // Faster redirect - reduced from 2000ms to 1000ms
            setTimeout(() => {
              setShowSuccessModal(false);
              onLogin(data.data.user, data.data.token);
              navigate('/dashboard');
            }, 1000);
          } else {
            toast.error(`Akun ini bukan akun sopir. Role: ${userRole}`);
            setLoading(false);
          }
        } else {
          const errorMessage = data.message || 'Login gagal. Periksa username dan password Anda.';
          toast.error(errorMessage);
          if (data.errors) {
            Object.values(data.errors).forEach(error => {
              toast.error(Array.isArray(error) ? error[0] : error);
            });
          }
          setLoading(false);
        }
      } else {
        // Handle Register
        if (formData.password !== formData.confirmPassword) {
          toast.error('Password dan konfirmasi password tidak cocok');
          setLoading(false);
          return;
        }

        if (formData.password.length < 6) {
          toast.error('Password minimal 6 karakter');
          setLoading(false);
          return;
        }

        let response;
        try {
          response = await fetch(API_ENDPOINTS.REGISTER_SUPIR, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
            },
            body: JSON.stringify({
              name: formData.name,
              username: formData.username,
              password: formData.password,
              no_wa: formData.no_wa,
              nama_sopir: formData.nama_sopir,
              id_driver: formData.id_driver,
              plat_nomor_bus: formData.plat_nomor_bus,
            }),
            mode: 'cors',
            credentials: 'omit',
          });
        } catch (fetchError) {
          console.error('Fetch error:', fetchError);
          toast.error(`Tidak dapat terhubung ke server. Pastikan backend running di ${window.location.hostname}:8000`);
          setLoading(false);
          return;
        }

        if (!response.ok) {
          let errorData = {};
          try {
            errorData = await response.json();
          } catch (e) {
            const text = await response.text();
            errorData = text ? JSON.parse(text || '{}') : {};
          }
          const errorMessage = errorData.message || errorData.error || `HTTP Error: ${response.status}`;
          toast.error(errorMessage || 'Registrasi gagal');
          setLoading(false);
          return;
        }

        const data = await response.json();

        if (data.success) {
          // Auto login after successful registration
          if (data.data && data.data.user && data.data.token) {
            localStorage.setItem('token', data.data.token);
            localStorage.setItem('user', JSON.stringify(data.data.user));
            setUserData(data.data.user);
            setShowSuccessModal(true);
            toast.success('Registrasi berhasil! Mengarahkan ke dashboard...');
            
            // Faster redirect - reduced from 2000ms to 1000ms
            setTimeout(() => {
              setShowSuccessModal(false);
              onLogin(data.data.user, data.data.token);
              navigate('/dashboard');
            }, 1000);
          } else {
            toast.success('Registrasi berhasil! Silakan login');
            // Switch to login form and pre-fill username
            setIsLogin(true);
            setFormData(prev => ({
              ...prev,
              password: '',
              confirmPassword: ''
            }));
          }
        } else {
          toast.error(data.message || 'Registrasi gagal');
          if (data.errors) {
            Object.values(data.errors).forEach(error => {
              toast.error(Array.isArray(error) ? error[0] : error);
            });
          }
        }
      }
    } catch (error) {
      console.error('Network/Connection Error:', error);
      console.error('Error details:', {
        message: error.message,
        name: error.name,
        stack: error.stack,
        API_URL: API_ENDPOINTS.LOGIN || API_ENDPOINTS.REGISTER_SUPIR
      });
      
      let errorMessage = 'Terjadi kesalahan koneksi. ';
      
      if (error.message.includes('Failed to fetch') || error.message.includes('NetworkError')) {
        errorMessage += 'Tidak dapat terhubung ke server backend. ';
        errorMessage += 'Pastikan backend Laravel running dengan: php artisan serve --host=0.0.0.0 --port=8000';
      } else if (error.message.includes('CORS')) {
        errorMessage += 'Masalah CORS. Periksa konfigurasi backend.';
      } else {
        errorMessage += error.message || (isLogin ? 'Pastikan server backend berjalan dan dapat diakses.' : 'Terjadi kesalahan saat registrasi');
      }
      
      toast.error(errorMessage);
      setLoading(false);
    }
  };

  return (
    <>
      {/* Success Modal */}
      {showSuccessModal && (
        <div className="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50">
          <div className="bg-white rounded-3xl p-8 max-w-md w-full mx-4 transform transition-all duration-300 scale-100 shadow-2xl">
            <div className="text-center">
              {/* Success Icon with Animation */}
              <div className="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-gradient-to-r from-green-400 to-green-600 mb-6 animate-pulse">
                <svg className="h-10 w-10 text-white animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" />
                </svg>
              </div>
              
              {/* Success Message */}
              <h3 className="text-3xl font-bold text-gray-900 mb-2">
                🎉 {isLogin ? 'Login Berhasil!' : 'Registrasi Berhasil!'}
              </h3>
              
              {/* User Info Card */}
              {userData && (
                <div className="mb-8 bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl p-6 border border-green-200">
                  <div className="flex items-center justify-center mb-4">
                    <div className="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full flex items-center justify-center shadow-lg">
                      <span className="text-white text-lg font-bold">
                        {userData.name.charAt(0).toUpperCase()}
                      </span>
                    </div>
                  </div>
                  
                  <p className="text-xl text-gray-800 mb-3 font-semibold">
                    Selamat datang, <span className="text-green-600">{userData.name}</span>!
                  </p>
                  
                  <div className="space-y-2">
                    <div className="flex justify-between items-center bg-white rounded-lg px-4 py-2 shadow-sm">
                      <span className="text-sm text-gray-600">Role:</span>
                      <span className="text-sm font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">
                        {userData.role_label || 'Sopir'}
                      </span>
                    </div>
                    
                    <div className="flex justify-between items-center bg-white rounded-lg px-4 py-2 shadow-sm">
                      <span className="text-sm text-gray-600">Status:</span>
                      <span className="text-sm font-semibold text-green-600 bg-green-100 px-3 py-1 rounded-full">
                        {userData.status_label || 'Aktif'}
                      </span>
                    </div>
                    
                    <div className="flex justify-between items-center bg-white rounded-lg px-4 py-2 shadow-sm">
                      <span className="text-sm text-gray-600">Email:</span>
                      <span className="text-sm font-medium text-gray-700">{userData.email}</span>
                    </div>
                  </div>
                </div>
              )}
              
              {/* Loading Animation */}
              <div className="flex items-center justify-center space-x-2 mb-4">
                <div className="w-3 h-3 bg-green-500 rounded-full animate-bounce"></div>
                <div className="w-3 h-3 bg-green-500 rounded-full animate-bounce" style={{animationDelay: '0.1s'}}></div>
                <div className="w-3 h-3 bg-green-500 rounded-full animate-bounce" style={{animationDelay: '0.2s'}}></div>
              </div>
              
              <p className="text-sm text-gray-500 font-medium">
                {isLogin ? 'Mengarahkan ke dashboard sopir...' : 'Akun Anda telah dibuat! Mengarahkan ke dashboard...'}
              </p>
            </div>
          </div>
        </div>
      )}

      <div className="min-h-screen bg-gradient-to-br from-green-900 via-emerald-800 to-teal-900 flex items-center justify-center px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        {/* Decorative background elements */}
        <div className="absolute inset-0 overflow-hidden">
          <div className="absolute -top-40 -right-40 w-80 h-80 bg-green-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
          <div className="absolute -bottom-40 -left-40 w-80 h-80 bg-emerald-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
          <div className="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-teal-400 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
        </div>
        
        <div className="max-w-md w-full space-y-8 relative z-10">
          <div className="transform transition-all duration-300">
            {/* Logo dengan efek glow */}
            <div className="mx-auto h-24 w-24 bg-gradient-to-br from-green-100 to-emerald-100 rounded-full flex items-center justify-center mb-6 shadow-2xl shadow-green-500/50 border-4 border-white/20">
              <span className="text-5xl transform hover:scale-110 transition-transform duration-300">🚌</span>
            </div>
            
            {/* Toggle Button dengan desain modern */}
            <div className="flex bg-white/10 backdrop-blur-md rounded-xl p-1.5 mb-8 shadow-lg border border-white/20">
              <button
                type="button"
                onClick={() => setIsLogin(true)}
                className={`flex-1 py-3 px-6 rounded-lg text-sm font-semibold transition-all duration-300 transform ${
                  isLogin
                    ? 'bg-gradient-to-r from-green-500 to-emerald-600 text-white shadow-lg shadow-green-500/50 scale-105'
                    : 'text-green-100 hover:text-white hover:bg-white/10'
                }`}
              >
                Login
              </button>
              <button
                type="button"
                onClick={() => setIsLogin(false)}
                className={`flex-1 py-3 px-6 rounded-lg text-sm font-semibold transition-all duration-300 transform ${
                  !isLogin
                    ? 'bg-gradient-to-r from-green-500 to-emerald-600 text-white shadow-lg shadow-green-500/50 scale-105'
                    : 'text-green-100 hover:text-white hover:bg-white/10'
                }`}
              >
                Registrasi
              </button>
            </div>

            <div className="text-center mb-8">
              <h2 className="text-4xl font-extrabold text-white mb-3 drop-shadow-lg">
                {isLogin ? 'Login Sopir' : 'Registrasi Sopir'}
              </h2>
              <p className="text-base text-green-100 font-medium">
                {isLogin ? 'Masuk untuk mulai GPS tracking' : 'Daftar akun baru sebagai sopir'}
              </p>
            </div>
          </div>
        
        <form className="mt-8 space-y-5" onSubmit={handleSubmit}>
          <div className="bg-white/10 backdrop-blur-md rounded-2xl p-6 shadow-2xl border border-white/20 space-y-5">
            {!isLogin && (
              <>
                <div className="space-y-2">
                  <label htmlFor="name" className="block text-sm font-semibold text-green-100 mb-2">
                    Nama Lengkap *
                  </label>
                  <input
                    id="name"
                    name="name"
                    type="text"
                    autoComplete="name"
                    required
                    className="appearance-none relative block w-full px-4 py-3 bg-white/95 border-2 border-green-200 placeholder-gray-400 text-gray-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 shadow-sm hover:shadow-md text-sm font-medium"
                    placeholder="Nama lengkap"
                    value={formData.name}
                    onChange={handleChange}
                  />
                </div>
                <div className="space-y-2">
                  <label htmlFor="nama_sopir" className="block text-sm font-semibold text-green-100 mb-2">
                    Nama Sopir *
                  </label>
                  <input
                    id="nama_sopir"
                    name="nama_sopir"
                    type="text"
                    required
                    className="appearance-none relative block w-full px-4 py-3 bg-white/95 border-2 border-green-200 placeholder-gray-400 text-gray-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 shadow-sm hover:shadow-md text-sm font-medium"
                    placeholder="Nama sopir"
                    value={formData.nama_sopir}
                    onChange={handleChange}
                  />
                </div>
                <div className="space-y-2">
                  <label htmlFor="id_driver" className="block text-sm font-semibold text-green-100 mb-2">
                    ID Driver *
                  </label>
                  <input
                    id="id_driver"
                    name="id_driver"
                    type="text"
                    required
                    className="appearance-none relative block w-full px-4 py-3 bg-white/95 border-2 border-green-200 placeholder-gray-400 text-gray-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 shadow-sm hover:shadow-md text-sm font-medium"
                    placeholder="Contoh: DRV001"
                    value={formData.id_driver}
                    onChange={handleChange}
                  />
                </div>
                <div className="space-y-2">
                  <label htmlFor="plat_nomor_bus" className="block text-sm font-semibold text-green-100 mb-2">
                    Plat Nomor Bus *
                  </label>
                  <input
                    id="plat_nomor_bus"
                    name="plat_nomor_bus"
                    type="text"
                    required
                    className="appearance-none relative block w-full px-4 py-3 bg-white/95 border-2 border-green-200 placeholder-gray-400 text-gray-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 shadow-sm hover:shadow-md text-sm font-medium"
                    placeholder="Contoh: B 1234 ABC"
                    value={formData.plat_nomor_bus}
                    onChange={handleChange}
                  />
                </div>
                <div className="space-y-2">
                  <label htmlFor="no_wa" className="block text-sm font-semibold text-green-100 mb-2">
                    Nomor WhatsApp *
                  </label>
                  <input
                    id="no_wa"
                    name="no_wa"
                    type="text"
                    required
                    className="appearance-none relative block w-full px-4 py-3 bg-white/95 border-2 border-green-200 placeholder-gray-400 text-gray-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 shadow-sm hover:shadow-md text-sm font-medium"
                    placeholder="081234567890"
                    value={formData.no_wa}
                    onChange={handleChange}
                  />
                </div>
              </>
            )}
            <div className="space-y-2">
              <label htmlFor="username" className={isLogin ? "sr-only" : "block text-sm font-semibold text-green-100 mb-2"}>
                Username *
              </label>
              <input
                id="username"
                name="username"
                type="text"
                autoComplete="username"
                required
                className="appearance-none relative block w-full px-4 py-3 bg-white/95 border-2 border-green-200 placeholder-gray-400 text-gray-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 shadow-sm hover:shadow-md text-sm font-medium"
                placeholder="Username"
                value={formData.username}
                onChange={handleChange}
              />
            </div>
            <div className="space-y-2">
              <label htmlFor="password" className={isLogin ? "sr-only" : "block text-sm font-semibold text-green-100 mb-2"}>
                Password *
              </label>
              <input
                id="password"
                name="password"
                type="password"
                autoComplete={isLogin ? "current-password" : "new-password"}
                required
                className="appearance-none relative block w-full px-4 py-3 bg-white/95 border-2 border-green-200 placeholder-gray-400 text-gray-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 shadow-sm hover:shadow-md text-sm font-medium"
                placeholder="Password"
                value={formData.password}
                onChange={handleChange}
              />
            </div>
            {!isLogin && (
              <div className="space-y-2">
                <label htmlFor="confirmPassword" className="block text-sm font-semibold text-green-100 mb-2">
                  Konfirmasi Password *
                </label>
                <input
                  id="confirmPassword"
                  name="confirmPassword"
                  type="password"
                  autoComplete="new-password"
                  required
                  className="appearance-none relative block w-full px-4 py-3 bg-white/95 border-2 border-green-200 placeholder-gray-400 text-gray-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 shadow-sm hover:shadow-md text-sm font-medium"
                  placeholder="Ulangi password"
                  value={formData.confirmPassword}
                  onChange={handleChange}
                />
              </div>
            )}
          </div>

          <div className="pt-4">
            <button
              type="submit"
              disabled={loading}
              onTouchStart={(e) => {
                if (!loading) {
                  e.currentTarget.style.transform = 'scale(0.95)';
                }
              }}
              onTouchEnd={(e) => {
                e.currentTarget.style.transform = 'scale(1)';
              }}
              className="group relative w-full flex justify-center items-center py-4 px-6 border border-transparent text-base font-bold rounded-xl text-white bg-gradient-to-r from-green-500 via-emerald-500 to-teal-500 hover:from-green-600 hover:via-emerald-600 hover:to-teal-600 focus:outline-none focus:ring-4 focus:ring-green-400/50 disabled:opacity-50 disabled:cursor-not-allowed transform transition-all duration-200 hover:scale-105 active:scale-95 shadow-xl shadow-green-500/30 hover:shadow-2xl hover:shadow-green-500/40 touch-manipulation"
              style={{
                touchAction: 'manipulation',
                WebkitTapHighlightColor: 'transparent',
                userSelect: 'none',
                WebkitUserSelect: 'none',
                minHeight: '48px'
              }}
            >
              {loading ? (
                <>
                  <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <span>Memproses...</span>
                </>
              ) : (
                <>
                  <span className="mr-2">{isLogin ? '🔓' : '✨'}</span>
                  <span>{isLogin ? 'Masuk sebagai Sopir' : 'Daftar sebagai Sopir'}</span>
                </>
              )}
            </button>
          </div>

          {isLogin && (
            <div className="text-center mt-6">
              <div className="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20 shadow-lg">
                <p className="text-sm font-semibold text-green-100 mb-3">💡 Contoh Akun Sopir:</p>
                <div className="space-y-2 text-left">
                  <div className="bg-white/20 rounded-lg px-3 py-2">
                    <p className="font-mono text-xs text-white font-semibold">
                      Username: <span className="text-green-200">budi_santoso</span>
                    </p>
                  </div>
                  <div className="bg-white/20 rounded-lg px-3 py-2">
                    <p className="font-mono text-xs text-white font-semibold">
                      Password: <span className="text-green-200">sopir123</span>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          )}

          <div className="text-center mt-6">
            <button
              type="button"
              onClick={() => window.location.href = '/'}
              className="text-sm text-green-100 hover:text-white font-medium transition-all duration-300 hover:underline flex items-center justify-center gap-2"
            >
              <span>←</span>
              <span>Kembali ke pilihan role</span>
            </button>
          </div>
        </form>
      </div>
    </div>
    </>
  );
};

export default SopirLogin;
