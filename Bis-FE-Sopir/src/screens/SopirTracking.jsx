import React, { useState, useEffect } from 'react';
import { toast } from 'react-toastify';
import Swal from 'sweetalert2';
import PWAInstallPrompt from '../components/PWAInstallPrompt';

const SopirTracking = () => {
  const [location, setLocation] = useState(null);
  const [isTracking, setIsTracking] = useState(false);
  const [error, setError] = useState(null);
  const [user, setUser] = useState(null);
  const [isLoading, setIsLoading] = useState(false);
  const [isOnline, setIsOnline] = useState(navigator.onLine);
  const [offlineData, setOfflineData] = useState([]);

  // Konfigurasi GPS
  const GPS_CONFIG = {
    enableHighAccuracy: true,
    timeout: 10000,
    maximumAge: 0
  };

  // Interval untuk mengirim data GPS (detik)
  const GPS_INTERVAL = 10;

  // API endpoint
  const API_BASE_URL = 'http://localhost:8000/api';

  // Check login status
  useEffect(() => {
    const storedUser = localStorage.getItem('user');
    const storedToken = localStorage.getItem('token');
    
    if (storedUser && storedToken) {
      setUser(JSON.parse(storedUser));
    } else {
      // Redirect ke login jika belum login
      window.location.href = '/';
    }
  }, []);

  // Register service worker
  useEffect(() => {
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('/sw.js')
        .then((registration) => {
          console.log('SW registered: ', registration);
        })
        .catch((registrationError) => {
          console.log('SW registration failed: ', registrationError);
        });
    }
  }, []);

  // Handle online/offline status
  useEffect(() => {
    const handleOnline = () => {
      setIsOnline(true);
      toast.success('Koneksi internet kembali!', { position: 'top-right' });
      // Sync offline data when back online
      syncOfflineData();
    };

    const handleOffline = () => {
      setIsOnline(false);
      toast.warning('Tidak ada koneksi internet. Data akan disimpan offline.', { position: 'top-right' });
    };

    window.addEventListener('online', handleOnline);
    window.addEventListener('offline', handleOffline);

    return () => {
      window.removeEventListener('online', handleOnline);
      window.removeEventListener('offline', handleOffline);
    };
  }, []);

  // Mendapatkan lokasi GPS
  const getCurrentLocation = () => {
    if (!navigator.geolocation) {
      setError('GPS tidak didukung oleh browser ini');
      return;
    }

    navigator.geolocation.getCurrentPosition(
      (position) => {
        const { latitude, longitude, accuracy, speed, heading } = position.coords;
        
        setLocation({
          latitude,
          longitude,
          accuracy,
          speed: speed || 0,
          heading: heading || 0,
          timestamp: new Date().toISOString()
        });
      },
      (error) => {
        console.error('GPS Error:', error);
        setError(`GPS Error: ${error.message}`);
      },
      GPS_CONFIG
    );
  };

  // Mengirim data GPS ke server
  const sendGpsData = async (gpsData) => {
    // Try both endpoints for better compatibility
    const endpoints = [
      {
        url: `${API_BASE_URL}/gps/track`,
        payload: {
          driver_id: user?.id || '1',
          latitude: gpsData.latitude,
          longitude: gpsData.longitude,
          accuracy: gpsData.accuracy || 0,
          altitude: 0,
          speed: gpsData.speed || 0,
          heading: gpsData.heading || 0,
          is_moving: (gpsData.speed || 0) > 5,
          address: 'GPS Tracking from Sopir App',
          id_tracking: `sopir_${Date.now()}`
        },
        requiresAuth: false
      },
      {
        url: `${API_BASE_URL}/tracking/update-location`,
        payload: {
          bus_id: 1,
          sopir_id: user?.id || 1,
          latitude: gpsData.latitude,
          longitude: gpsData.longitude,
          speed: gpsData.speed || 0,
          heading: gpsData.heading || 0
        },
        requiresAuth: true
      }
    ];

    let success = false;
    let lastError = null;

    for (const endpoint of endpoints) {
      try {
        const headers = {
          'Content-Type': 'application/json',
        };

        if (endpoint.requiresAuth) {
          const token = localStorage.getItem('token');
          if (token) {
            headers['Authorization'] = `Bearer ${token}`;
          }
        }

        const response = await fetch(endpoint.url, {
          method: 'POST',
          headers,
          body: JSON.stringify(endpoint.payload)
        });

        if (response.ok) {
          const result = await response.json();
          if (result.success) {
            console.log('GPS data sent successfully via', endpoint.url);
            success = true;
            break;
          } else {
            throw new Error(result.message || 'Failed to save GPS data');
          }
        } else {
          throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
      } catch (endpointError) {
        console.warn(`Failed to send via ${endpoint.url}:`, endpointError);
        lastError = endpointError;
        continue;
      }
    }

    if (success) {
      toast.success('Lokasi terkirim!', { position: 'top-right' });
    } else {
      console.error('Failed to send GPS data via all endpoints:', lastError);
      
      // If offline, store data for later sync
      if (!isOnline) {
        storeOfflineData(gpsData);
        toast.info('Data disimpan offline, akan dikirim saat online', { position: 'top-right' });
      } else {
        toast.error('Gagal mengirim lokasi', { position: 'top-right' });
      }
    }
  };

  // Store data offline
  const storeOfflineData = (data) => {
    const offlineData = JSON.parse(localStorage.getItem('offlineGpsData') || '[]');
    offlineData.push({
      ...data,
      timestamp: new Date().toISOString(),
      id: Date.now()
    });
    localStorage.setItem('offlineGpsData', JSON.stringify(offlineData));
    setOfflineData(offlineData);
  };

  // Sync offline data when back online
  const syncOfflineData = async () => {
    const offlineData = JSON.parse(localStorage.getItem('offlineGpsData') || '[]');
    
    for (const data of offlineData) {
      try {
        await sendGpsData(data);
        // Remove from offline storage after successful send
        const updatedOfflineData = offlineData.filter(item => item.id !== data.id);
        localStorage.setItem('offlineGpsData', JSON.stringify(updatedOfflineData));
      } catch (error) {
        console.error('Failed to sync offline data:', error);
      }
    }
    
    setOfflineData([]);
  };

  // Mulai tracking GPS
  const startTracking = () => {
    setIsLoading(true);
    setIsTracking(true);
    setError(null);
    
    // Ambil lokasi pertama kali
    getCurrentLocation();
    
    // Set interval untuk mengirim data GPS
    const interval = setInterval(() => {
      if (isTracking) {
        getCurrentLocation();
      }
    }, GPS_INTERVAL * 1000);

    // Simpan interval ID untuk cleanup
    window.gpsInterval = interval;
    setIsLoading(false);
    toast.success('GPS Tracking dimulai!', { position: 'top-right' });
  };

  // Berhenti tracking GPS
  const stopTracking = () => {
    setIsTracking(false);
    
    if (window.gpsInterval) {
      clearInterval(window.gpsInterval);
      window.gpsInterval = null;
    }
    
    toast.info('GPS Tracking dihentikan', { position: 'top-right' });
  };

  // Kirim data GPS saat lokasi berubah
  useEffect(() => {
    if (location && isTracking) {
      sendGpsData(location);
    }
  }, [location, isTracking]);

  // Cleanup saat component unmount
  useEffect(() => {
    return () => {
      if (window.gpsInterval) {
        clearInterval(window.gpsInterval);
      }
    };
  }, []);

  // Logout function with SweetAlert confirmation
  const handleLogout = () => {
    Swal.fire({
      title: 'Konfirmasi Logout',
      text: 'Apakah Anda yakin ingin keluar dari sistem?',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#ef4444',
      cancelButtonColor: '#6b7280',
      confirmButtonText: 'Ya, Keluar',
      cancelButtonText: 'Batal',
      reverseButtons: true,
      customClass: {
        popup: 'rounded-3xl',
        title: 'text-xl font-bold text-gray-800',
        text: 'text-gray-600',
        confirmButton: 'px-6 py-2 rounded-xl font-semibold',
        cancelButton: 'px-6 py-2 rounded-xl font-semibold'
      }
    }).then((result) => {
      if (result.isConfirmed) {
        // Show loading
        Swal.fire({
          title: 'Logging out...',
          text: 'Sedang keluar dari sistem',
          icon: 'info',
          allowOutsideClick: false,
          showConfirmButton: false,
          customClass: {
            popup: 'rounded-3xl'
          }
        });

        // Simulate logout process
        setTimeout(() => {
          localStorage.removeItem('token');
          localStorage.removeItem('user');
          
          // Show success message
          Swal.fire({
            title: 'Logout Berhasil!',
            text: 'Anda telah berhasil keluar dari sistem',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false,
            customClass: {
              popup: 'rounded-3xl'
            }
          }).then(() => {
            window.location.href = '/';
          });
        }, 1000);
      }
    });
  };

  if (!user) {
    return (
      <div className="min-h-screen bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 flex items-center justify-center">
        <div className="text-center text-white">
          <div className="w-12 h-12 border-4 border-white border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
          <p>Memuat...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gradient-to-br from-green-50 via-white to-emerald-50">
      {/* PWA Install Prompt */}
      <PWAInstallPrompt />
      {/* Header */}
      <div className="bg-white shadow-sm border-b border-gray-200">
        <div className="max-w-md mx-auto px-4 py-4">
          <div className="flex items-center justify-between">
            <div>
              <h1 className="text-xl font-bold text-gray-900">🚌 GPS Tracking</h1>
              <p className="text-sm text-gray-600">Sopir: {user.name}</p>
              {user.phone && (
                <p className="text-sm text-gray-500 flex items-center">
                  <span className="mr-1">📱</span>
                  {user.phone}
                </p>
              )}
              <div className="flex items-center space-x-2 mt-1">
                <div className={`w-2 h-2 rounded-full ${isOnline ? 'bg-green-500' : 'bg-red-500'}`}></div>
                <span className="text-xs text-gray-500">
                  {isOnline ? 'Online' : 'Offline'}
                </span>
                {offlineData.length > 0 && (
                  <span className="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full">
                    {offlineData.length} data offline
                  </span>
                )}
              </div>
            </div>
            <button
              onClick={handleLogout}
              className="px-3 py-2 text-sm text-red-600 bg-red-50 rounded-lg hover:bg-red-100"
            >
              Keluar
            </button>
          </div>
        </div>
      </div>

      {/* Main Content */}
      <div className="max-w-md mx-auto p-4 space-y-6">
        {/* Status Card */}
        <div className={`p-6 rounded-2xl ${isTracking ? 'bg-green-100 border-2 border-green-300' : 'bg-gray-100 border-2 border-gray-300'}`}>
          <div className="text-center">
            <div className={`w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center ${isTracking ? 'bg-green-500' : 'bg-gray-400'}`}>
              <span className="text-2xl text-white">
                {isTracking ? '🟢' : '🔴'}
              </span>
            </div>
            
            <h2 className="text-2xl font-bold text-gray-900 mb-2">
              {isTracking ? 'Sedang Tracking' : 'Tidak Tracking'}
            </h2>
            
            <p className="text-gray-600 mb-6">
              {isTracking 
                ? 'Lokasi Anda sedang dikirim ke admin setiap 10 detik' 
                : 'Klik tombol di bawah untuk mulai tracking GPS'
              }
            </p>

            <div className="flex space-x-3">
              <button
                onClick={startTracking}
                disabled={isTracking || isLoading}
                className={`flex-1 py-3 px-6 rounded-xl font-semibold transition-all ${
                  isTracking || isLoading
                    ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                    : 'bg-green-600 text-white hover:bg-green-700 shadow-lg'
                }`}
              >
                {isLoading ? 'Memulai...' : '🚀 Mulai Tracking'}
              </button>
              
              <button
                onClick={stopTracking}
                disabled={!isTracking}
                className={`flex-1 py-3 px-6 rounded-xl font-semibold transition-all ${
                  !isTracking
                    ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                    : 'bg-red-600 text-white hover:bg-red-700 shadow-lg'
                }`}
              >
                ⏹️ Berhenti
              </button>
            </div>
          </div>
        </div>

        {/* Contact Info Card */}
        <div className="bg-white rounded-2xl p-6 shadow-lg border border-gray-200">
          <h3 className="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            👤 Informasi Kontak
          </h3>
          
          <div className="space-y-3">
            <div className="flex justify-between items-center py-2 border-b border-gray-100">
              <span className="text-gray-600 flex items-center">
                <span className="mr-2">👤</span>
                Nama Sopir:
              </span>
              <span className="font-semibold text-gray-900">{user.name}</span>
            </div>
            
            {user.phone && (
              <div className="flex justify-between items-center py-2 border-b border-gray-100">
                <span className="text-gray-600 flex items-center">
                  <span className="mr-2">📱</span>
                  Nomor WA:
                </span>
                <div className="flex items-center space-x-2">
                  <span className="font-mono text-sm bg-green-100 px-2 py-1 rounded">
                    {user.phone}
                  </span>
                  <a
                    href={`https://wa.me/${user.phone.replace(/[^0-9]/g, '')}`}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center"
                  >
                    <span className="mr-1">💬</span>
                    Chat WA
                  </a>
                </div>
              </div>
            )}
            
            <div className="flex justify-between items-center py-2 border-b border-gray-100">
              <span className="text-gray-600 flex items-center">
                <span className="mr-2">🆔</span>
                ID Sopir:
              </span>
              <span className="font-mono text-sm bg-gray-100 px-2 py-1 rounded">
                {user.id || 'N/A'}
              </span>
            </div>
            
            <div className="flex justify-between items-center py-2">
              <span className="text-gray-600 flex items-center">
                <span className="mr-2">📊</span>
                Status:
              </span>
              <div className="flex items-center space-x-2">
                <div className={`w-2 h-2 rounded-full ${isOnline ? 'bg-green-500' : 'bg-red-500'}`}></div>
                <span className={`text-sm font-medium ${isOnline ? 'text-green-600' : 'text-red-600'}`}>
                  {isOnline ? 'Online' : 'Offline'}
                </span>
              </div>
            </div>
          </div>
        </div>

        {/* GPS Data Card */}
        {location && (
          <div className="bg-white rounded-2xl p-6 shadow-lg border border-gray-200">
            <h3 className="text-lg font-semibold text-gray-900 mb-4 flex items-center">
              📍 Data GPS Terkini
            </h3>
            
            <div className="space-y-3">
              <div className="flex justify-between items-center py-2 border-b border-gray-100">
                <span className="text-gray-600">Latitude:</span>
                <span className="font-mono text-sm bg-gray-100 px-2 py-1 rounded">
                  {location.latitude.toFixed(6)}
                </span>
              </div>
              
              <div className="flex justify-between items-center py-2 border-b border-gray-100">
                <span className="text-gray-600">Longitude:</span>
                <span className="font-mono text-sm bg-gray-100 px-2 py-1 rounded">
                  {location.longitude.toFixed(6)}
                </span>
              </div>
              
              <div className="flex justify-between items-center py-2 border-b border-gray-100">
                <span className="text-gray-600">Kecepatan:</span>
                <span className="font-semibold text-lg text-blue-600">
                  {location.speed.toFixed(1)} km/h
                </span>
              </div>
              
              <div className="flex justify-between items-center py-2 border-b border-gray-100">
                <span className="text-gray-600">Arah:</span>
                <span className="font-semibold">
                  {location.heading.toFixed(0)}°
                </span>
              </div>
              
              <div className="flex justify-between items-center py-2 border-b border-gray-100">
                <span className="text-gray-600">Akurasi:</span>
                <span className="font-medium">
                  {location.accuracy.toFixed(0)}m
                </span>
              </div>
              
              <div className="flex justify-between items-center py-2">
                <span className="text-gray-600">Update Terakhir:</span>
                <span className="text-sm text-gray-500">
                  {new Date(location.timestamp).toLocaleTimeString()}
                </span>
              </div>
            </div>
          </div>
        )}

        {/* Error Message */}
        {error && (
          <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
            <div className="flex items-center">
              <span className="text-xl mr-2">⚠️</span>
              <div>
                <p className="font-semibold">Error GPS:</p>
                <p className="text-sm">{error}</p>
              </div>
            </div>
          </div>
        )}

        {/* Info Card */}
        <div className="bg-blue-50 border border-blue-200 rounded-xl p-4">
          <h4 className="font-semibold text-blue-900 mb-2">ℹ️ Informasi</h4>
          <ul className="text-sm text-blue-800 space-y-1">
            <li>• Data GPS dikirim setiap 10 detik</li>
            <li>• Pastikan GPS HP dalam kondisi aktif</li>
            <li>• Admin dapat melihat lokasi Anda real-time</li>
            <li>• Data akan tersimpan otomatis di sistem</li>
          </ul>
        </div>

        {/* Instructions */}
        <div className="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
          <h4 className="font-semibold text-yellow-900 mb-2">📱 Cara Install sebagai App</h4>
          <ol className="text-sm text-yellow-800 space-y-1">
            <li>1. Buka halaman ini di browser Chrome</li>
            <li>2. Tap menu ⋮ (tiga titik) di kanan atas</li>
            <li>3. Pilih "Add to Home screen" atau "Install app"</li>
            <li>4. Tap "Add" untuk menginstall</li>
            <li>5. App akan muncul di home screen HP</li>
          </ol>
        </div>
      </div>
    </div>
  );
};

export default SopirTracking;
