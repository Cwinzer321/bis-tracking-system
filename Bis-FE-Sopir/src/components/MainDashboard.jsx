import React, { useState, useEffect } from 'react';
import { API_ENDPOINTS } from '../config/api';

const MainDashboard = ({ onLogout }) => {
  const [user, setUser] = useState(null);
  const [sopir, setSopir] = useState(null);
  const [tracking, setTracking] = useState(null);
  const [location, setLocation] = useState(null);
  const [isOnline, setIsOnline] = useState(false);
  const [isMoving, setIsMoving] = useState(false);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [showProfileForm, setShowProfileForm] = useState(false);
  const [showGpsForm, setShowGpsForm] = useState(false);
  const [showDetailModal, setShowDetailModal] = useState(false);
  const [profileData, setProfileData] = useState({
    nama_sopir: '',
    id_driver: '',
    plat_nomor_bus: '',
    no_wa: ''
  });
  const [gpsFormData, setGpsFormData] = useState({
    nama_sopir: '',
    plat_nomor_bus: '',
    no_wa: ''
  });
  const [locationInterval, setLocationInterval] = useState(null);

  useEffect(() => {
    // Get user from localStorage
    const storedUser = localStorage.getItem('user');
    if (storedUser) {
      try {
        const userData = JSON.parse(storedUser);
        setUser(userData);
      } catch (error) {
        console.error('Error parsing user data:', error);
      }
    }
    loadSupirData();
  }, []);

  const loadSupirData = async () => {
    try {
      // Get user data from localStorage
      const storedUser = localStorage.getItem('user');
      const storedToken = localStorage.getItem('token');
      
      if (!storedUser || !storedToken) {
        // Redirect to login if not authenticated
        window.location.href = '/login';
        return;
      }

      // Get sopir data based on logged in user - use /api/me endpoint to get user with sopir data
      const userData = JSON.parse(storedUser);
      
      // Try to get user profile with sopir data first
      let response = await fetch(API_ENDPOINTS.ME, {
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${storedToken}`,
        },
      });

      let data = null;
      if (response.ok) {
        const meData = await response.json();
        if (meData.success && meData.sopir_data) {
          // Use sopir data from /api/me and get tracking info
          const sopir = meData.sopir_data;
          const trackingResponse = await fetch(API_ENDPOINTS.SUPIR_STATUS, {
            headers: {
              'Content-Type': 'application/json',
              'Authorization': `Bearer ${storedToken}`,
            },
          });
          
          let trackingData = null;
          if (trackingResponse.ok) {
            trackingData = await trackingResponse.json();
          }
          
          data = {
            success: true,
            sopir: sopir,
            tracking: trackingData?.tracking || null,
            latest_location: trackingData?.latest_location || null,
            is_online: sopir?.gps_active || false,
            is_moving: sopir?.status_kerja === 'jalan'
          };
        }
      }

      // If /api/me doesn't work, try the original endpoint with auth
      if (!data || !data.success) {
        response = await fetch(API_ENDPOINTS.SUPIR_STATUS, {
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${storedToken}`,
          },
        });
        data = await response.json();
      }

      if (data.success) {
        setSopir(data.sopir);
        setTracking(data.tracking);
        // Convert string coordinates to numbers
        if (data.latest_location) {
          setLocation({
            ...data.latest_location,
            latitude: parseFloat(data.latest_location.latitude),
            longitude: parseFloat(data.latest_location.longitude)
          });
        } else {
          setLocation(null);
        }
        setIsOnline(data.is_online);
        setIsMoving(data.is_moving);
        
        setProfileData({
          nama_sopir: data.sopir.nama_sopir,
          id_driver: data.sopir.id_driver,
          plat_nomor_bus: data.sopir.plat_nomor_bus,
          no_wa: data.sopir.no_wa
        });
      } else {
        // If no data, create default sopir
        const defaultSopir = {
          nama_sopir: 'Sopir Baru',
          id_driver: 'DRV' + Date.now(),
          plat_nomor_bus: 'B 0000 XXX',
          no_wa: '081234567890',
          status_kerja: 'offline',
          gps_active: false,
          total_violations: 0
        };
        setSopir(defaultSopir);
        setProfileData(defaultSopir);
      }
    } catch (err) {
      console.error('Error loading sopir data:', err);
      // Fallback to default data
      const defaultSopir = {
        nama_sopir: 'Sopir Baru',
        id_driver: 'DRV' + Date.now(),
        plat_nomor_bus: 'B 0000 XXX',
        no_wa: '081234567890',
        status_kerja: 'offline',
        gps_active: false,
        total_violations: 0
      };
      setSopir(defaultSopir);
      setProfileData(defaultSopir);
    }
  };

  const handleGpsFormSubmit = (e) => {
    e.preventDefault();
    
    // Validasi form
    if (!gpsFormData.nama_sopir.trim()) {
      setError('Nama Supir harus diisi');
      return;
    }
    if (!gpsFormData.plat_nomor_bus.trim()) {
      setError('Plat Nomor Bus harus diisi');
      return;
    }
    if (!gpsFormData.no_wa.trim()) {
      setError('Nomor WhatsApp harus diisi');
      return;
    }

    // Validasi format nomor WA
    const waRegex = /^(\+62|62|0)[0-9]{9,13}$/;
    if (!waRegex.test(gpsFormData.no_wa.replace(/\s/g, ''))) {
      setError('Format nomor WhatsApp tidak valid');
      return;
    }

    // Update profile data dan lanjutkan aktivasi GPS
    setProfileData(prev => ({
      ...prev,
      nama_sopir: gpsFormData.nama_sopir,
      plat_nomor_bus: gpsFormData.plat_nomor_bus,
      no_wa: gpsFormData.no_wa
    }));
    
    setShowGpsForm(false);
    setError('');
    
    // Lanjutkan aktivasi GPS
    handleActivateGPS();
  };

  const handleActivateGPS = async () => {
    if (!navigator.geolocation) {
      setError('Geolocation tidak didukung oleh browser');
      return;
    }

    setLoading(true);
    setError('');

    navigator.geolocation.getCurrentPosition(
      async (position) => {
        try {
          // Log GPS coordinates from browser
          const lat = position.coords.latitude;
          const lng = position.coords.longitude;
          const accuracy = position.coords.accuracy;
          
          console.log('GPS Position from browser:', {
            latitude: lat,
            longitude: lng,
            accuracy: accuracy + ' meters',
            timestamp: new Date(position.timestamp).toISOString()
          });
          
          // Validate coordinates - warn if accuracy is poor
          if (accuracy > 100) {
            console.warn('GPS Accuracy is poor:', accuracy, 'meters. Location may be inaccurate.');
          }
          
          // Validate that coordinates are reasonable for Indonesia
          // Indonesia latitude range: -11 to 6, longitude range: 95 to 141
          if (lat < -11 || lat > 6 || lng < 95 || lng > 141) {
            console.error('Coordinates are outside Indonesia range:', { lat, lng });
            setError(`Koordinat GPS tidak valid: ${lat.toFixed(6)}, ${lng.toFixed(6)}. Pastikan GPS aktif dan akurat.`);
            setLoading(false);
            return;
          }
          
          const token = localStorage.getItem('token');
          const response = await fetch(API_ENDPOINTS.SUPIR_ACTIVATE_GPS, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Authorization': `Bearer ${token}`,
            },
            body: JSON.stringify({
              latitude: lat,
              longitude: lng,
              address: 'Lokasi saat ini',
              nama_sopir: gpsFormData.nama_sopir || profileData.nama_sopir,
              plat_nomor_bus: gpsFormData.plat_nomor_bus || profileData.plat_nomor_bus,
              no_wa: gpsFormData.no_wa || profileData.no_wa
            }),
          });

          const data = await response.json();

          if (data.success) {
            console.log('GPS activated successfully. Saved location:', data.location);
            setSuccess(`GPS berhasil diaktifkan. Lokasi: ${lat.toFixed(6)}, ${lng.toFixed(6)}`);
            setIsOnline(true);
            setSopir(prev => ({ 
              ...prev, 
              status_kerja: 'online', 
              gps_active: true,
              nama_sopir: gpsFormData.nama_sopir || profileData.nama_sopir,
              plat_nomor_bus: gpsFormData.plat_nomor_bus || profileData.plat_nomor_bus,
              no_wa: gpsFormData.no_wa || profileData.no_wa
            }));
            setTracking(data.tracking);
            startLocationTracking();
          } else {
            setError(data.message);
          }
        } catch (err) {
          console.error('Error activating GPS:', err);
          setError('Terjadi kesalahan saat mengaktifkan GPS: ' + err.message);
        } finally {
          setLoading(false);
        }
      },
      (error) => {
        console.error('Geolocation error:', error);
        let errorMessage = 'Gagal mendapatkan lokasi GPS. ';
        switch(error.code) {
          case error.PERMISSION_DENIED:
            errorMessage += 'Izinkan akses lokasi di browser.';
            break;
          case error.POSITION_UNAVAILABLE:
            errorMessage += 'Lokasi tidak tersedia. Pastikan GPS aktif.';
            break;
          case error.TIMEOUT:
            errorMessage += 'Timeout mengambil lokasi. Coba lagi.';
            break;
          default:
            errorMessage += 'Error tidak diketahui.';
            break;
        }
        setError(errorMessage);
        setLoading(false);
      },
      {
        enableHighAccuracy: true,  // Use high accuracy GPS
        timeout: 15000,             // 15 seconds timeout
        maximumAge: 0              // Don't use cached location
      }
    );
  };

  const handleGpsButtonClick = () => {
    // Cek apakah data sudah lengkap
    if (profileData.nama_sopir && profileData.plat_nomor_bus && profileData.no_wa) {
      // Data sudah ada, langsung aktivasi GPS
      handleActivateGPS();
    } else {
      // Data belum lengkap, tampilkan form
      setShowGpsForm(true);
      setGpsFormData({
        nama_sopir: profileData.nama_sopir || '',
        plat_nomor_bus: profileData.plat_nomor_bus || '',
        no_wa: profileData.no_wa || ''
      });
    }
  };

  const handleDeactivateGPS = async () => {
    setLoading(true);
    setError('');

    try {
      const token = localStorage.getItem('token');
      const response = await fetch(API_ENDPOINTS.SUPIR_DEACTIVATE_GPS, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token}`,
        },
      });

      const data = await response.json();

      if (data.success) {
        setSuccess('GPS berhasil dinonaktifkan');
        setIsOnline(false);
        setSopir(prev => ({ ...prev, status_kerja: 'offline', gps_active: false }));
        setTracking(null);
        stopLocationTracking();
      } else {
        setError(data.message);
      }
    } catch (err) {
      setError('Terjadi kesalahan saat menonaktifkan GPS');
    } finally {
      setLoading(false);
    }
  };

  const startLocationTracking = () => {
    const interval = setInterval(async () => {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
          async (position) => {
            try {
              // Log GPS coordinates from browser
              const lat = position.coords.latitude;
              const lng = position.coords.longitude;
              const accuracy = position.coords.accuracy;
              
              console.log('GPS Update Position from browser:', {
                latitude: lat,
                longitude: lng,
                accuracy: accuracy + ' meters',
                timestamp: new Date(position.timestamp).toISOString()
              });
              
              // Validate coordinates - skip update if outside Indonesia or accuracy is very poor
              if (lat < -11 || lat > 6 || lng < 95 || lng > 141) {
                console.error('Invalid coordinates detected, skipping update:', { lat, lng });
                return;
              }
              
              if (accuracy > 1000) {
                console.warn('GPS accuracy is very poor:', accuracy, 'meters. Skipping update.');
                return;
              }
              
              const token = localStorage.getItem('token');
              const response = await fetch(API_ENDPOINTS.SUPIR_UPDATE_LOCATION, {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'Authorization': `Bearer ${token}`,
                },
                body: JSON.stringify({
                  latitude: lat,
                  longitude: lng,
                  address: 'Lokasi saat ini'
                }),
              });

              const data = await response.json();

              if (data.success) {
                console.log('Location updated successfully:', data.location);
                setIsMoving(data.is_moving);
                setSopir(prev => ({ 
                  ...prev, 
                  status_kerja: data.status_kerja,
                  last_active_at: new Date().toISOString()
                }));
                setLocation({
                  latitude: Number(lat),
                  longitude: Number(lng),
                  address: data.location?.address || 'Lokasi saat ini',
                  timestamp: new Date().toISOString()
                });
              }
            } catch (err) {
              console.error('Error updating location:', err);
            }
          },
          (error) => {
            console.error('Error getting location:', error);
          },
          {
            enableHighAccuracy: true,  // Use high accuracy GPS
            timeout: 15000,             // 15 seconds timeout
            maximumAge: 60000           // Accept cached location up to 1 minute old
          }
        );
      }
    }, 60000); // Update every minute

    setLocationInterval(interval);
  };

  const stopLocationTracking = () => {
    if (locationInterval) {
      clearInterval(locationInterval);
      setLocationInterval(null);
    }
  };

  const handleProfileUpdate = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError('');
    setSuccess('');

    // Validation
    if (!profileData.nama_sopir?.trim()) {
      setError('Nama sopir harus diisi');
      setLoading(false);
      return;
    }
    if (!profileData.id_driver?.trim()) {
      setError('ID Driver harus diisi');
      setLoading(false);
      return;
    }
    if (!profileData.plat_nomor_bus?.trim()) {
      setError('Plat nomor bus harus diisi');
      setLoading(false);
      return;
    }
    if (!profileData.no_wa?.trim()) {
      setError('Nomor WhatsApp harus diisi');
      setLoading(false);
      return;
    }

    try {
      const token = localStorage.getItem('token');
      if (!token) {
        setError('Token tidak ditemukan. Silakan login ulang.');
        setLoading(false);
        return;
      }

      const response = await fetch(API_ENDPOINTS.SUPIR_PROFILE, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'Authorization': `Bearer ${token}`,
        },
        body: JSON.stringify(profileData),
      });

      if (!response.ok) {
        let errorData = {};
        try {
          errorData = await response.json();
        } catch (e) {
          const text = await response.text();
          errorData = text ? JSON.parse(text || '{}') : {};
        }
        const errorMessage = errorData.message || errorData.error || `HTTP Error: ${response.status}`;
        setError(errorMessage || 'Gagal memperbarui profil');
        setLoading(false);
        return;
      }

      const data = await response.json();

      if (data.success) {
        setSuccess('✅ Profil berhasil diperbarui!');
        // Update sopir state with new data
        if (data.sopir) {
          setSopir(prev => ({ ...prev, ...data.sopir }));
        }
        // Update profileData with saved values
        setProfileData({
          nama_sopir: data.sopir?.nama_sopir || profileData.nama_sopir,
          id_driver: data.sopir?.id_driver || profileData.id_driver,
          plat_nomor_bus: data.sopir?.plat_nomor_bus || profileData.plat_nomor_bus,
          no_wa: data.sopir?.no_wa || profileData.no_wa
        });
        setShowProfileForm(false);
        // Clear success message after 3 seconds
        setTimeout(() => setSuccess(''), 3000);
      } else {
        setError(data.message || 'Gagal memperbarui profil');
      }
    } catch (err) {
      console.error('Error updating profile:', err);
      setError('Terjadi kesalahan saat memperbarui profil: ' + err.message);
    } finally {
      setLoading(false);
    }
  };

  if (!sopir) {
    return <div className="flex justify-center items-center h-screen">Loading...</div>;
  }

  return (
    <div className="min-h-screen bg-gray-100">
      {/* Header */}
      <header className="bg-white shadow-sm border-b">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-center h-16">
            <div className="flex items-center">
              <h1 className="text-xl font-bold text-gray-900">🚌 Sistem Tracking Bus PT</h1>
            </div>
            <div className="flex items-center space-x-4">
              {user && (
                <span className="text-sm text-gray-600 font-semibold">
                  Halo, {user.name || user.username}
                </span>
              )}
              {onLogout && (
                <button
                  onClick={onLogout}
                  className="text-sm text-red-600 hover:text-red-700 font-medium"
                >
                  Keluar
                </button>
              )}
            </div>
          </div>
        </div>
      </header>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {/* Status Cards */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <div className="bg-white rounded-lg shadow p-6">
            <div className="flex items-center">
              <div className={`w-4 h-4 rounded-full mr-3 ${isOnline ? 'bg-green-500' : 'bg-red-500'}`}></div>
              <div>
                <p className="text-sm font-medium text-gray-600">Status GPS</p>
                <p className="text-lg font-semibold text-gray-900">
                  {isOnline ? 'Aktif' : 'Tidak Aktif'}
                </p>
              </div>
            </div>
          </div>

          <div className="bg-white rounded-lg shadow p-6">
            <div className="flex items-center">
              <div className={`w-4 h-4 rounded-full mr-3 ${isMoving ? 'bg-blue-500' : 'bg-yellow-500'}`}></div>
              <div>
                <p className="text-sm font-medium text-gray-600">Status Kerja</p>
                <p className="text-lg font-semibold text-gray-900">
                  {sopir.status_kerja}
                </p>
              </div>
            </div>
          </div>

          <div className="bg-white rounded-lg shadow p-6">
            <div className="flex items-center">
              <div className="w-4 h-4 rounded-full mr-3 bg-purple-500"></div>
              <div>
                <p className="text-sm font-medium text-gray-600">Total Pelanggaran</p>
                <p className="text-lg font-semibold text-gray-900">
                  {sopir.total_violations}
                </p>
              </div>
            </div>
          </div>
        </div>

        {/* Main Content */}
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          {/* Profile Section */}
          <div className="bg-white rounded-lg shadow-lg">
            <div className="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
              <div className="flex justify-between items-center">
                <div className="flex items-center space-x-2">
                  <svg className="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  <h2 className="text-lg font-bold text-gray-900">Profil Sopir</h2>
                </div>
                <button
                  onClick={() => setShowDetailModal(true)}
                  onTouchStart={(e) => {
                    e.currentTarget.style.transform = 'scale(0.95)';
                  }}
                  onTouchEnd={(e) => {
                    e.currentTarget.style.transform = 'scale(1)';
                  }}
                  className="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 active:bg-blue-800 transition-all duration-200 touch-manipulation shadow-md"
                  style={{
                    touchAction: 'manipulation',
                    WebkitTapHighlightColor: 'transparent',
                    userSelect: 'none',
                    WebkitUserSelect: 'none',
                    minHeight: '36px'
                  }}
                >
                  <span className="flex items-center">
                    <svg className="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Lihat Detail
                  </span>
                </button>
              </div>
            </div>
            <div className="p-6">
              <div className="space-y-4">
                <div className="grid grid-cols-1 gap-4">
                  <div className="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div className="flex items-start space-x-3">
                      <div className="flex-shrink-0">
                        <div className="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                          <svg className="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                          </svg>
                        </div>
                      </div>
                      <div className="flex-1 min-w-0">
                        <p className="text-xs font-medium text-gray-500 uppercase">Nama Sopir</p>
                        <p className="text-base text-gray-900 font-semibold mt-1">{sopir?.nama_sopir || profileData.nama_sopir || '-'}</p>
                      </div>
                    </div>
                  </div>
                  <div className="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div className="flex items-start space-x-3">
                      <div className="flex-shrink-0">
                        <div className="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                          <svg className="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                          </svg>
                        </div>
                      </div>
                      <div className="flex-1 min-w-0">
                        <p className="text-xs font-medium text-gray-500 uppercase">ID Driver</p>
                        <p className="text-base text-gray-900 font-semibold mt-1">{sopir?.id_driver || profileData.id_driver || '-'}</p>
                      </div>
                    </div>
                  </div>
                  <div className="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div className="flex items-start space-x-3">
                      <div className="flex-shrink-0">
                        <div className="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                          <svg className="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                          </svg>
                        </div>
                      </div>
                      <div className="flex-1 min-w-0">
                        <p className="text-xs font-medium text-gray-500 uppercase">Plat Nomor Bus</p>
                        <p className="text-base text-gray-900 font-semibold mt-1">{sopir?.plat_nomor_bus || profileData.plat_nomor_bus || '-'}</p>
                      </div>
                    </div>
                  </div>
                  <div className="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div className="flex items-start space-x-3">
                      <div className="flex-shrink-0">
                        <div className="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center">
                          <svg className="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                          </svg>
                        </div>
                      </div>
                      <div className="flex-1 min-w-0">
                        <p className="text-xs font-medium text-gray-500 uppercase">No. WhatsApp</p>
                        <p className="text-base text-gray-900 font-semibold mt-1">{sopir?.no_wa || profileData.no_wa || '-'}</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {/* GPS Control Section */}
          <div className="bg-white rounded-lg shadow">
            <div className="px-6 py-4 border-b border-gray-200">
              <h2 className="text-lg font-semibold text-gray-900">Kontrol GPS</h2>
            </div>
            <div className="p-6">
              <div className="text-center">
                {!isOnline ? (
                  <button
                    onClick={handleGpsButtonClick}
                    onTouchStart={(e) => {
                      e.preventDefault();
                      e.currentTarget.style.transform = 'scale(0.95)';
                    }}
                    onTouchEnd={(e) => {
                      e.preventDefault();
                      e.currentTarget.style.transform = 'scale(1)';
                      handleGpsButtonClick();
                    }}
                    disabled={loading}
                    className="bg-primary-600 text-white px-8 py-4 rounded-lg hover:bg-primary-700 active:bg-primary-800 disabled:opacity-50 text-lg font-semibold transition-all duration-200 touch-manipulation cursor-pointer select-none"
                    style={{
                      touchAction: 'manipulation',
                      WebkitTapHighlightColor: 'transparent',
                      userSelect: 'none',
                      WebkitUserSelect: 'none',
                      minHeight: '48px',
                      minWidth: '200px'
                    }}
                  >
                    {loading ? 'Mengaktifkan...' : '🚀 Aktifkan GPS'}
                  </button>
                ) : (
                  <button
                    onClick={handleDeactivateGPS}
                    onTouchStart={(e) => {
                      e.preventDefault();
                      e.currentTarget.style.transform = 'scale(0.95)';
                    }}
                    onTouchEnd={(e) => {
                      e.preventDefault();
                      e.currentTarget.style.transform = 'scale(1)';
                      handleDeactivateGPS();
                    }}
                    disabled={loading}
                    className="bg-red-600 text-white px-8 py-4 rounded-lg hover:bg-red-700 active:bg-red-800 disabled:opacity-50 text-lg font-semibold transition-all duration-200 touch-manipulation cursor-pointer select-none"
                    style={{
                      touchAction: 'manipulation',
                      WebkitTapHighlightColor: 'transparent',
                      userSelect: 'none',
                      WebkitUserSelect: 'none',
                      minHeight: '48px',
                      minWidth: '200px'
                    }}
                  >
                    {loading ? 'Menonaktifkan...' : '⏹️ Nonaktifkan GPS'}
                  </button>
                )}
              </div>

              {location && (
                <div className="mt-6 p-4 bg-gray-50 rounded-lg">
                  <h3 className="text-sm font-medium text-gray-600 mb-2">Lokasi Terakhir</h3>
                  <p className="text-sm text-gray-900">
                    Lat: {typeof location.latitude === 'number' ? location.latitude.toFixed(6) : location.latitude}, 
                    Lng: {typeof location.longitude === 'number' ? location.longitude.toFixed(6) : location.longitude}
                  </p>
                  <p className="text-sm text-gray-600 mt-1">
                    {location.address || 'Alamat tidak tersedia'}
                  </p>
                  <p className="text-xs text-gray-500 mt-1">
                    Diperbarui: {location.timestamp ? new Date(location.timestamp).toLocaleString() : 'Tidak tersedia'}
                  </p>
                </div>
              )}

              {tracking && (
                <div className="mt-6 p-4 bg-blue-50 rounded-lg">
                  <h3 className="text-sm font-medium text-gray-600 mb-2">Status Tracking</h3>
                  <p className="text-sm text-gray-900">
                    Status: <span className="font-semibold text-green-600">{tracking.status}</span>
                  </p>
                  <p className="text-sm text-gray-600 mt-1">
                    Dimulai: {new Date(tracking.waktu_mulai).toLocaleString()}
                  </p>
                </div>
              )}
            </div>
          </div>
        </div>

        {/* Messages */}
        {error && (
          <div className="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {error}
          </div>
        )}

        {success && (
          <div className="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {success}
          </div>
        )}
      </div>

      {/* GPS Form Modal */}
      {showGpsForm && (
        <div 
          className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
          style={{ touchAction: 'none' }}
          onClick={(e) => {
            if (e.target === e.currentTarget) {
              setShowGpsForm(false);
            }
          }}
        >
          <div 
            className="bg-white rounded-lg shadow-xl max-w-md w-full mx-4"
            style={{ touchAction: 'auto' }}
          >
            <div className="px-6 py-4 border-b border-gray-200">
              <h3 className="text-lg font-semibold text-gray-900">Lengkapi Data Sebelum Mengaktifkan GPS</h3>
              <p className="text-sm text-gray-600 mt-1">Isi data berikut untuk mengaktifkan GPS tracking</p>
            </div>
            <form onSubmit={handleGpsFormSubmit} className="p-6 space-y-4">
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">
                  Nama Supir *
                </label>
                <input
                  type="text"
                  value={gpsFormData.nama_sopir}
                  onChange={(e) => setGpsFormData({...gpsFormData, nama_sopir: e.target.value})}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                  placeholder="Masukkan nama supir"
                  required
                />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">
                  Plat Nomor Bus *
                </label>
                <input
                  type="text"
                  value={gpsFormData.plat_nomor_bus}
                  onChange={(e) => setGpsFormData({...gpsFormData, plat_nomor_bus: e.target.value})}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                  placeholder="Contoh: B 1234 ABC"
                  required
                />
              </div>
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">
                  Nomor WhatsApp *
                </label>
                <input
                  type="text"
                  value={gpsFormData.no_wa}
                  onChange={(e) => setGpsFormData({...gpsFormData, no_wa: e.target.value})}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                  placeholder="Contoh: 081234567890"
                  required
                />
              </div>
              <div className="flex space-x-3 pt-4">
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
                  className="flex-1 bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 active:bg-primary-800 disabled:opacity-50 font-medium transition-all duration-200 touch-manipulation"
                  style={{
                    touchAction: 'manipulation',
                    WebkitTapHighlightColor: 'transparent',
                    userSelect: 'none',
                    WebkitUserSelect: 'none',
                    minHeight: '44px'
                  }}
                >
                  {loading ? 'Mengaktifkan...' : 'Aktifkan GPS'}
                </button>
                <button
                  type="button"
                  onClick={() => setShowGpsForm(false)}
                  onTouchStart={(e) => {
                    e.currentTarget.style.transform = 'scale(0.95)';
                  }}
                  onTouchEnd={(e) => {
                    e.currentTarget.style.transform = 'scale(1)';
                    setShowGpsForm(false);
                  }}
                  className="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 active:bg-gray-500 font-medium transition-all duration-200 touch-manipulation"
                  style={{
                    touchAction: 'manipulation',
                    WebkitTapHighlightColor: 'transparent',
                    userSelect: 'none',
                    WebkitUserSelect: 'none',
                    minHeight: '44px'
                  }}
                >
                  Batal
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Detail Profile Modal */}
      {showDetailModal && (
        <div 
          className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
          style={{ touchAction: 'none' }}
          onClick={(e) => {
            if (e.target === e.currentTarget) {
              setShowDetailModal(false);
            }
          }}
        >
          <div 
            className="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto"
            style={{ touchAction: 'auto' }}
          >
            <div className="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50 sticky top-0 z-10">
              <div className="flex justify-between items-center">
                <div className="flex items-center space-x-2">
                  <svg className="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <h3 className="text-lg font-bold text-gray-900">Detail Profil Sopir</h3>
                </div>
                <button
                  onClick={() => setShowDetailModal(false)}
                  onTouchStart={(e) => {
                    e.currentTarget.style.transform = 'scale(0.95)';
                  }}
                  onTouchEnd={(e) => {
                    e.currentTarget.style.transform = 'scale(1)';
                    setShowDetailModal(false);
                  }}
                  className="text-gray-400 hover:text-gray-600 transition-colors touch-manipulation"
                  style={{
                    touchAction: 'manipulation',
                    minHeight: '36px',
                    minWidth: '36px'
                  }}
                >
                  <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M6 18L18 6M6 6l12 12"></path>
                  </svg>
                </button>
              </div>
            </div>
            <div className="p-6">
              <div className="space-y-4">
                {/* Informasi Dasar */}
                <div>
                  <h4 className="text-sm font-bold text-gray-700 uppercase mb-3 flex items-center">
                    <svg className="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Informasi Dasar
                  </h4>
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div className="bg-gray-50 p-3 rounded-lg">
                      <p className="text-xs font-medium text-gray-500 mb-1">ID Sopir</p>
                      <p className="text-sm font-semibold text-gray-900">{sopir?.id_sopir || '-'}</p>
                    </div>
                    <div className="bg-gray-50 p-3 rounded-lg">
                      <p className="text-xs font-medium text-gray-500 mb-1">Nama Sopir</p>
                      <p className="text-sm font-semibold text-gray-900">{sopir?.nama_sopir || profileData.nama_sopir || '-'}</p>
                    </div>
                    <div className="bg-gray-50 p-3 rounded-lg">
                      <p className="text-xs font-medium text-gray-500 mb-1">ID Driver</p>
                      <p className="text-sm font-semibold text-gray-900">{sopir?.id_driver || profileData.id_driver || '-'}</p>
                    </div>
                    <div className="bg-gray-50 p-3 rounded-lg">
                      <p className="text-xs font-medium text-gray-500 mb-1">User ID</p>
                      <p className="text-sm font-semibold text-gray-900">{sopir?.user_id || user?.id || '-'}</p>
                    </div>
                  </div>
                </div>

                {/* Informasi Kendaraan */}
                <div>
                  <h4 className="text-sm font-bold text-gray-700 uppercase mb-3 flex items-center">
                    <svg className="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                    Informasi Kendaraan
                  </h4>
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div className="bg-gray-50 p-3 rounded-lg">
                      <p className="text-xs font-medium text-gray-500 mb-1">Plat Nomor Bus</p>
                      <p className="text-sm font-semibold text-gray-900">{sopir?.plat_nomor_bus || profileData.plat_nomor_bus || '-'}</p>
                    </div>
                    <div className="bg-gray-50 p-3 rounded-lg">
                      <p className="text-xs font-medium text-gray-500 mb-1">No. WhatsApp</p>
                      <p className="text-sm font-semibold text-gray-900">{sopir?.no_wa || profileData.no_wa || '-'}</p>
                    </div>
                  </div>
                </div>

                {/* Status & Aktivitas */}
                <div>
                  <h4 className="text-sm font-bold text-gray-700 uppercase mb-3 flex items-center">
                    <svg className="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Status & Aktivitas
                  </h4>
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div className="bg-gray-50 p-3 rounded-lg">
                      <p className="text-xs font-medium text-gray-500 mb-1">Status Kerja</p>
                      <p className="text-sm font-semibold text-gray-900">
                        <span className={`inline-flex px-2 py-1 rounded-full text-xs font-medium ${
                          sopir?.status_kerja === 'online' ? 'bg-green-100 text-green-800' :
                          sopir?.status_kerja === 'jalan' ? 'bg-blue-100 text-blue-800' :
                          sopir?.status_kerja === 'berhenti' ? 'bg-yellow-100 text-yellow-800' :
                          'bg-gray-100 text-gray-800'
                        }`}>
                          {sopir?.status_kerja || 'offline'}
                        </span>
                      </p>
                    </div>
                    <div className="bg-gray-50 p-3 rounded-lg">
                      <p className="text-xs font-medium text-gray-500 mb-1">GPS Aktif</p>
                      <p className="text-sm font-semibold text-gray-900">
                        <span className={`inline-flex px-2 py-1 rounded-full text-xs font-medium ${
                          sopir?.gps_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'
                        }`}>
                          {sopir?.gps_active ? 'Aktif' : 'Tidak Aktif'}
                        </span>
                      </p>
                    </div>
                    <div className="bg-gray-50 p-3 rounded-lg">
                      <p className="text-xs font-medium text-gray-500 mb-1">Total Pelanggaran</p>
                      <p className="text-sm font-semibold text-gray-900">{sopir?.total_violations || 0}</p>
                    </div>
                    <div className="bg-gray-50 p-3 rounded-lg">
                      <p className="text-xs font-medium text-gray-500 mb-1">Aktif Terakhir</p>
                      <p className="text-sm font-semibold text-gray-900">
                        {sopir?.last_active_at 
                          ? new Date(sopir.last_active_at).toLocaleString('id-ID', {
                              year: 'numeric',
                              month: 'long',
                              day: 'numeric',
                              hour: '2-digit',
                              minute: '2-digit'
                            })
                          : '-'}
                      </p>
                    </div>
                  </div>
                </div>

                {/* Informasi Tracking */}
                {tracking && (
                  <div>
                    <h4 className="text-sm font-bold text-gray-700 uppercase mb-3 flex items-center">
                      <svg className="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      </svg>
                      Informasi Tracking
                    </h4>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div className="bg-gray-50 p-3 rounded-lg">
                        <p className="text-xs font-medium text-gray-500 mb-1">ID Tracking</p>
                        <p className="text-sm font-semibold text-gray-900">{tracking?.id_tracking || '-'}</p>
                      </div>
                      <div className="bg-gray-50 p-3 rounded-lg">
                        <p className="text-xs font-medium text-gray-500 mb-1">Status Tracking</p>
                        <p className="text-sm font-semibold text-gray-900">
                          <span className={`inline-flex px-2 py-1 rounded-full text-xs font-medium ${
                            tracking?.status === 'aktif' ? 'bg-green-100 text-green-800' :
                            tracking?.status === 'selesai' ? 'bg-blue-100 text-blue-800' :
                            'bg-gray-100 text-gray-800'
                          }`}>
                            {tracking?.status || '-'}
                          </span>
                        </p>
                      </div>
                      {tracking?.waktu_mulai && (
                        <div className="bg-gray-50 p-3 rounded-lg">
                          <p className="text-xs font-medium text-gray-500 mb-1">Waktu Mulai</p>
                          <p className="text-sm font-semibold text-gray-900">
                            {new Date(tracking.waktu_mulai).toLocaleString('id-ID')}
                          </p>
                        </div>
                      )}
                      {tracking?.total_durasi && (
                        <div className="bg-gray-50 p-3 rounded-lg">
                          <p className="text-xs font-medium text-gray-500 mb-1">Total Durasi</p>
                          <p className="text-sm font-semibold text-gray-900">{tracking.total_durasi} menit</p>
                        </div>
                      )}
                    </div>
                  </div>
                )}

                {/* Lokasi Terakhir */}
                {location && (
                  <div>
                    <h4 className="text-sm font-bold text-gray-700 uppercase mb-3 flex items-center">
                      <svg className="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      </svg>
                      Lokasi Terakhir
                    </h4>
                    <div className="grid grid-cols-1 gap-4">
                      <div className="bg-gray-50 p-3 rounded-lg">
                        <p className="text-xs font-medium text-gray-500 mb-1">Alamat</p>
                        <p className="text-sm font-semibold text-gray-900">{location?.address || '-'}</p>
                      </div>
                      <div className="grid grid-cols-2 gap-4">
                        <div className="bg-gray-50 p-3 rounded-lg">
                          <p className="text-xs font-medium text-gray-500 mb-1">Latitude</p>
                          <p className="text-sm font-semibold text-gray-900">{location?.latitude || '-'}</p>
                        </div>
                        <div className="bg-gray-50 p-3 rounded-lg">
                          <p className="text-xs font-medium text-gray-500 mb-1">Longitude</p>
                          <p className="text-sm font-semibold text-gray-900">{location?.longitude || '-'}</p>
                        </div>
                      </div>
                      {location?.timestamp && (
                        <div className="bg-gray-50 p-3 rounded-lg">
                          <p className="text-xs font-medium text-gray-500 mb-1">Timestamp</p>
                          <p className="text-sm font-semibold text-gray-900">
                            {new Date(location.timestamp).toLocaleString('id-ID')}
                          </p>
                        </div>
                      )}
                    </div>
                  </div>
                )}

                {/* Informasi Sistem */}
                <div>
                  <h4 className="text-sm font-bold text-gray-700 uppercase mb-3 flex items-center">
                    <svg className="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Informasi Sistem
                  </h4>
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {sopir?.created_at && (
                      <div className="bg-gray-50 p-3 rounded-lg">
                        <p className="text-xs font-medium text-gray-500 mb-1">Dibuat Pada</p>
                        <p className="text-sm font-semibold text-gray-900">
                          {new Date(sopir.created_at).toLocaleString('id-ID')}
                        </p>
                      </div>
                    )}
                    {sopir?.updated_at && (
                      <div className="bg-gray-50 p-3 rounded-lg">
                        <p className="text-xs font-medium text-gray-500 mb-1">Diperbarui Pada</p>
                        <p className="text-sm font-semibold text-gray-900">
                          {new Date(sopir.updated_at).toLocaleString('id-ID')}
                        </p>
                      </div>
                    )}
                  </div>
                </div>
              </div>
            </div>
            <div className="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end">
              <button
                onClick={() => setShowDetailModal(false)}
                onTouchStart={(e) => {
                  e.currentTarget.style.transform = 'scale(0.95)';
                }}
                onTouchEnd={(e) => {
                  e.currentTarget.style.transform = 'scale(1)';
                  setShowDetailModal(false);
                }}
                className="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 active:bg-gray-500 font-medium transition-all duration-200 touch-manipulation"
                style={{
                  touchAction: 'manipulation',
                  WebkitTapHighlightColor: 'transparent',
                  userSelect: 'none',
                  WebkitUserSelect: 'none',
                  minHeight: '44px'
                }}
              >
                Tutup
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default MainDashboard;
