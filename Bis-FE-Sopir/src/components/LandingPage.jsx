import React, { useState, useEffect } from 'react';
import { toast } from 'react-toastify';

const LandingPage = () => {
  const [location, setLocation] = useState(null);
  const [isTracking, setIsTracking] = useState(false);
  const [gpsPermission, setGpsPermission] = useState('prompt'); // 'granted', 'denied', 'prompt'
  const [watchId, setWatchId] = useState(null);
  const [databaseStatus, setDatabaseStatus] = useState('idle'); // 'idle', 'saving', 'saved', 'error'
  const [trackingStartTime, setTrackingStartTime] = useState(null);
  const [trackingDuration, setTrackingDuration] = useState(0);
  const [showDataForm, setShowDataForm] = useState(false);
  const [formData, setFormData] = useState({
    driverName: '',
    driverId: '',
    busNumber: '',
    phoneNumber: '',
    route: '',
    destination: '',
    notes: ''
  });

  // Check GPS permission status
  useEffect(() => {
    if ('geolocation' in navigator) {
      navigator.permissions?.query({ name: 'geolocation' }).then((result) => {
        setGpsPermission(result.state);
      });
    }
  }, []);

  // Update tracking duration every second
  useEffect(() => {
    let interval = null;
    if (isTracking && trackingStartTime) {
      interval = setInterval(() => {
        const now = new Date();
        const duration = Math.floor((now - trackingStartTime) / 1000);
        setTrackingDuration(duration);
      }, 1000);
    } else {
      setTrackingDuration(0);
    }
    return () => {
      if (interval) clearInterval(interval);
    };
  }, [isTracking, trackingStartTime]);

  // Format duration to HH:MM:SS
  const formatDuration = (seconds) => {
    const hours = Math.floor(seconds / 3600);
    const minutes = Math.floor((seconds % 3600) / 60);
    const secs = seconds % 60;
    return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
  };

  // Handle form data change
  const handleFormChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: value
    }));
  };

  // Validate form data
  const validateForm = () => {
    if (!formData.driverName.trim()) {
      toast.error('Nama driver harus diisi');
      return false;
    }
    if (!formData.driverId.trim()) {
      toast.error('ID driver harus diisi');
      return false;
    }
    if (!formData.busNumber.trim()) {
      toast.error('Nomor bus harus diisi');
      return false;
    }
    if (!formData.phoneNumber.trim()) {
      toast.error('Nomor WA harus diisi');
      return false;
    }
    // Validate phone number format (Indonesian mobile number)
    const phoneRegex = /^(\+62|62|0)[0-9]{9,13}$/;
    if (!phoneRegex.test(formData.phoneNumber.replace(/\s/g, ''))) {
      toast.error('Format nomor WA tidak valid. Gunakan format: 081234567890');
      return false;
    }
    return true;
  };

  // Show data form
  const showDataFormHandler = () => {
    setShowDataForm(true);
  };

  // Hide data form
  const hideDataFormHandler = () => {
    setShowDataForm(false);
  };

  // Save GPS data to database
  const saveGpsToDatabase = async (latitude, longitude, accuracy, speed = 0, heading = 0) => {
    setDatabaseStatus('saving');
    
    try {
      // Use the public GPS tracking endpoint (no authentication required)
      const requestBody = {
        driver_id: formData.driverId || '1',
        latitude: parseFloat(latitude),
        longitude: parseFloat(longitude),
        accuracy: parseFloat(accuracy),
        altitude: 0,
        speed: parseFloat(speed),
        heading: parseFloat(heading),
        is_moving: parseFloat(speed) > 5,
        address: 'GPS Tracking from Landing Page',
        id_tracking: null // Set to null since we don't have a tracking session yet
      };

      const response = await fetch('http://localhost:8000/api/gps/track', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify(requestBody)
      });

      if (response.ok) {
        const data = await response.json();
        if (data.success) {
          console.log('GPS data saved to database:', data.data);
          setDatabaseStatus('saved');
          
          if (!isTracking) {
            toast.success('Data GPS tersimpan ke database!');
          }
          return true;
        } else {
          throw new Error(data.message || 'Failed to save GPS data');
        }
      } else {
        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
      }

    } catch (error) {
      console.error('Error saving GPS data:', error);
      setDatabaseStatus('error');
      
      // Fallback: Save to localStorage as backup
      try {
        const gpsData = {
          latitude: parseFloat(latitude),
          longitude: parseFloat(longitude),
          accuracy: parseFloat(accuracy),
          speed: parseFloat(speed),
          heading: parseFloat(heading),
          timestamp: new Date().toISOString(),
          source: 'landing_page',
          driver_id: formData.driverId || '1',
          error: error.message
        };
        
        const existingData = JSON.parse(localStorage.getItem('gps_backup') || '[]');
        existingData.push(gpsData);
        
        // Keep only last 100 records
        if (existingData.length > 100) {
          existingData.splice(0, existingData.length - 100);
        }
        
        localStorage.setItem('gps_backup', JSON.stringify(existingData));
        
        setDatabaseStatus('saved');
        console.log('GPS data saved to localStorage backup:', gpsData);
        
        if (!isTracking) {
          toast.warning('Data GPS tersimpan (backup lokal) - Database tidak tersedia');
        }
        return false;
      } catch (backupError) {
        console.error('Failed to save to localStorage backup:', backupError);
        setDatabaseStatus('error');
        toast.error('GPS aktif tapi gagal menyimpan data');
        return false;
      }
    }
  };

  // Save tracking duration to database
  const saveTrackingDuration = async () => {
    if (!trackingStartTime || !isTracking) return;

    try {
      const endTime = new Date();
      const durationSeconds = Math.floor((endTime - trackingStartTime) / 1000);

      const requestBody = {
        driver_id: formData.driverId || 'demo_user',
        bus_id: parseInt(formData.busNumber) || 1,
        duration_seconds: durationSeconds,
        start_time: trackingStartTime.toISOString(),
        end_time: endTime.toISOString(),
        route: formData.route || 'GPS Tracking Session',
        tujuan: formData.destination || 'Landing Page GPS Test',
        total_distance: 0, // Could be calculated from GPS points
        average_speed: 0, // Could be calculated
        total_violations: 0,
        notes: `${formData.notes || 'GPS tracking session'} - ${formatDuration(durationSeconds)}`
      };

      const response = await fetch('http://localhost:8000/api/tracking-duration', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'Authorization': `Bearer ${localStorage.getItem('token') || ''}`
        },
        body: JSON.stringify(requestBody)
      });

      if (response.ok) {
        const data = await response.json();
        if (data.success) {
          console.log('Tracking duration saved to database:', data.data);
          toast.success(`Durasi tracking ${formatDuration(durationSeconds)} tersimpan ke database!`);
        }
      } else {
        console.warn('Failed to save tracking duration to database');
      }
    } catch (error) {
      console.error('Error saving tracking duration:', error);
    }
  };

  // Save tracking data to database
  const saveTrackingData = async () => {
    try {
      const requestBody = {
        driver_name: formData.driverName,
        driver_id: formData.driverId,
        bus_number: formData.busNumber,
        phone_number: formData.phoneNumber,
        route: formData.route || null,
        destination: formData.destination || null,
        notes: formData.notes || null
      };

      const response = await fetch('http://localhost:8000/api/tracking-data', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify(requestBody)
      });

      if (response.ok) {
        const data = await response.json();
        if (data.success) {
          console.log('Tracking data saved to database:', data.data);
          toast.success('Data tracking tersimpan ke database!');
          return data.data.tracking_id;
        } else {
          throw new Error(data.message || 'Failed to save tracking data');
        }
      } else {
        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
      }
    } catch (error) {
      console.error('Error saving tracking data:', error);
      toast.error('Gagal menyimpan data tracking: ' + error.message);
      return null;
    }
  };

  // Get current location and start tracking
  const getCurrentLocation = async () => {
    if (!navigator.geolocation) {
      toast.error('GPS tidak didukung oleh browser ini');
      return;
    }

    // Validate form data first
    if (!validateForm()) {
      return;
    }

    // Save tracking data to database first
    const trackingId = await saveTrackingData();
    if (!trackingId) {
      toast.error('Gagal menyimpan data tracking. GPS tidak dapat diaktifkan.');
      return;
    }

    setIsTracking(true);
    setTrackingStartTime(new Date());
    setShowDataForm(false);
    toast.info('Mengaktifkan GPS & memulai tracking...');

    // First get current position
    navigator.geolocation.getCurrentPosition(
      (position) => {
        const { latitude, longitude, accuracy, speed, heading } = position.coords;
        const locationData = {
          latitude: latitude.toFixed(6),
          longitude: longitude.toFixed(6),
          accuracy: Math.round(accuracy),
          speed: speed || 0,
          heading: heading || 0
        };
        
        setLocation(locationData);
        setGpsPermission('granted');
        toast.success('GPS berhasil diaktifkan & tracking dimulai!');
        
        // Save to database
        saveGpsToDatabase(latitude, longitude, accuracy, speed, heading);
        
        // Start continuous tracking
        startContinuousTracking();
      },
      (error) => {
        setIsTracking(false);
        setTrackingStartTime(null);
        setGpsPermission('denied');
        
        switch (error.code) {
          case error.PERMISSION_DENIED:
            toast.error('Akses GPS ditolak. Silakan izinkan akses GPS di pengaturan browser.');
            break;
          case error.POSITION_UNAVAILABLE:
            toast.error('Lokasi tidak tersedia. Pastikan GPS aktif.');
            break;
          case error.TIMEOUT:
            toast.error('Timeout saat mengambil lokasi. Coba lagi.');
            break;
          default:
            toast.error('Terjadi kesalahan saat mengakses GPS.');
        }
      },
      {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0
      }
    );
  };

  // Start continuous tracking
  const startContinuousTracking = () => {
    const id = navigator.geolocation.watchPosition(
      (position) => {
        const { latitude, longitude, accuracy, speed, heading } = position.coords;
        const locationData = {
          latitude: latitude.toFixed(6),
          longitude: longitude.toFixed(6),
          accuracy: Math.round(accuracy),
          speed: speed || 0,
          heading: heading || 0
        };
        
        setLocation(locationData);
        
        // Save to database every 5 seconds during tracking
        saveGpsToDatabase(latitude, longitude, accuracy, speed, heading);
      },
      (error) => {
        setIsTracking(false);
        setGpsPermission('denied');
        
        switch (error.code) {
          case error.PERMISSION_DENIED:
            toast.error('Akses GPS ditolak. Silakan izinkan akses GPS.');
            break;
          case error.POSITION_UNAVAILABLE:
            toast.error('Lokasi tidak tersedia. Pastikan GPS aktif.');
            break;
          case error.TIMEOUT:
            toast.error('Timeout saat tracking GPS.');
            break;
          default:
            toast.error('Terjadi kesalahan saat tracking GPS.');
        }
      },
      {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 5000 // Update every 5 seconds
      }
    );

    setWatchId(id);
  };


  // Cleanup on unmount
  useEffect(() => {
    return () => {
      if (watchId) {
        navigator.geolocation.clearWatch(watchId);
      }
    };
  }, [watchId]);

  return (
    <div className="min-h-screen bg-gradient-to-br from-green-400 via-blue-500 to-purple-600 flex items-center justify-center px-4 sm:px-6 lg:px-8">
      <div className="max-w-4xl w-full">
        {/* Header */}
        <div className="text-center mb-12">
          <div className="mx-auto h-24 w-24 bg-white rounded-full flex items-center justify-center mb-6 shadow-2xl">
            <svg className="h-14 w-14 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </div>
          <h1 className="text-5xl font-extrabold text-white mb-4 drop-shadow-lg">
            🚌 Sistem Tracking Bus
          </h1>
          <p className="text-xl text-white/90 mb-2">
            Real-time GPS Tracking System
          </p>
          <p className="text-lg text-white/80">
            Pantau lokasi bus secara real-time dengan teknologi GPS
          </p>
        </div>

        {/* Data Form Modal */}
        {showDataForm && (
          <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div className="bg-white rounded-3xl p-8 max-w-md w-full max-h-[90vh] overflow-y-auto">
              <div className="flex justify-between items-center mb-6">
                <h2 className="text-2xl font-bold text-gray-800">Data Tracking</h2>
                <button
                  onClick={hideDataFormHandler}
                  className="text-gray-500 hover:text-gray-700 text-2xl"
                >
                  ×
                </button>
              </div>
              
              <form onSubmit={(e) => { e.preventDefault(); getCurrentLocation(); }} className="space-y-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Nama Driver *
                  </label>
                  <input
                    type="text"
                    name="driverName"
                    value={formData.driverName}
                    onChange={handleFormChange}
                    className="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Masukkan nama driver"
                    required
                  />
                </div>
                
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    ID Driver *
                  </label>
                  <input
                    type="text"
                    name="driverId"
                    value={formData.driverId}
                    onChange={handleFormChange}
                    className="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Masukkan ID driver"
                    required
                  />
                </div>
                
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Nomor Bus *
                  </label>
                  <input
                    type="number"
                    name="busNumber"
                    value={formData.busNumber}
                    onChange={handleFormChange}
                    className="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Masukkan nomor bus"
                    required
                  />
                </div>
                
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Nomor WA *
                  </label>
                  <input
                    type="tel"
                    name="phoneNumber"
                    value={formData.phoneNumber}
                    onChange={handleFormChange}
                    className="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Masukkan nomor WhatsApp (contoh: 081234567890)"
                    required
                  />
                </div>
                
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Rute
                  </label>
                  <input
                    type="text"
                    name="route"
                    value={formData.route}
                    onChange={handleFormChange}
                    className="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Masukkan rute (opsional)"
                  />
                </div>
                
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Tujuan
                  </label>
                  <input
                    type="text"
                    name="destination"
                    value={formData.destination}
                    onChange={handleFormChange}
                    className="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Masukkan tujuan (opsional)"
                  />
                </div>
                
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Catatan
                  </label>
                  <textarea
                    name="notes"
                    value={formData.notes}
                    onChange={handleFormChange}
                    rows={3}
                    className="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Masukkan catatan (opsional)"
                  />
                </div>
                
                <div className="flex gap-3 pt-4">
                  <button
                    type="button"
                    onClick={hideDataFormHandler}
                    className="flex-1 px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-bold rounded-xl transition-colors duration-200"
                  >
                    Batal
                  </button>
                  <button
                    type="submit"
                    className="flex-1 px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-bold rounded-xl transition-colors duration-200"
                  >
                    Aktifkan GPS
                  </button>
                </div>
              </form>
            </div>
          </div>
        )}

        {/* GPS Status Card */}
        <div className="bg-white/10 backdrop-blur-sm rounded-3xl p-8 mb-8 border border-white/20 shadow-2xl">
          <div className="text-center">
            <h2 className="text-2xl font-bold text-white mb-6">
              📍 Status GPS
            </h2>
            
            {/* Driver Info */}
            {formData.driverName && (
              <div className="mb-6 p-4 bg-white/5 rounded-2xl border border-white/10">
                <h3 className="text-lg font-semibold text-white mb-3">Informasi Driver</h3>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                  <div>
                    <span className="text-white/70">Nama:</span>
                    <span className="text-white font-medium ml-2">{formData.driverName}</span>
                  </div>
                  <div>
                    <span className="text-white/70">ID Driver:</span>
                    <span className="text-white font-medium ml-2">{formData.driverId}</span>
                  </div>
                  <div>
                    <span className="text-white/70">Nomor Bus:</span>
                    <span className="text-white font-medium ml-2">{formData.busNumber}</span>
                  </div>
                  <div>
                    <span className="text-white/70">Nomor WA:</span>
                    <span className="text-white font-medium ml-2">{formData.phoneNumber}</span>
                  </div>
                  {formData.route && (
                    <div>
                      <span className="text-white/70">Rute:</span>
                      <span className="text-white font-medium ml-2">{formData.route}</span>
                    </div>
                  )}
                  {formData.destination && (
                    <div className="sm:col-span-2">
                      <span className="text-white/70">Tujuan:</span>
                      <span className="text-white font-medium ml-2">{formData.destination}</span>
                    </div>
                  )}
                </div>
              </div>
            )}
            
            {/* GPS Permission Status */}
            <div className="mb-6">
              <div className="flex items-center justify-center mb-4">
                <div className={`w-4 h-4 rounded-full mr-3 ${
                  gpsPermission === 'granted' ? 'bg-green-400' : 
                  gpsPermission === 'denied' ? 'bg-red-400' : 'bg-yellow-400'
                }`}></div>
                <span className="text-white font-medium">
                  {gpsPermission === 'granted' ? 'GPS Diizinkan' : 
                   gpsPermission === 'denied' ? 'GPS Ditolak' : 'GPS Belum Diizinkan'}
                </span>
              </div>
              
              {/* Database Status */}
              {location && (
                <div className="flex flex-col items-center mb-2">
                  <div className="flex items-center justify-center mb-2">
                    <div className={`w-3 h-3 rounded-full mr-2 ${
                      databaseStatus === 'saved' ? 'bg-green-400' : 
                      databaseStatus === 'saving' ? 'bg-yellow-400 animate-pulse' : 
                      databaseStatus === 'error' ? 'bg-red-400' : 'bg-gray-400'
                    }`}></div>
                    <span className="text-white/80 text-sm">
                      {databaseStatus === 'saved' ? 'Data tersimpan ke database' : 
                       databaseStatus === 'saving' ? 'Menyimpan ke database...' : 
                       databaseStatus === 'error' ? 'Gagal menyimpan ke database' : 'Database idle'}
                    </span>
                  </div>
                  
                  {/* Backup Data Info */}
                  {databaseStatus === 'saved' && (
                    <div className="text-center">
                      <button
                        onClick={() => {
                          const backupData = JSON.parse(localStorage.getItem('gps_backup') || '[]');
                          console.log('GPS Backup Data:', backupData);
                          toast.info(`Data backup: ${backupData.length} records`);
                        }}
                        className="text-xs text-white/60 hover:text-white/80 underline"
                      >
                        Lihat data backup ({JSON.parse(localStorage.getItem('gps_backup') || '[]').length} records)
                      </button>
                    </div>
                  )}
                </div>
              )}

              {/* Tracking Duration */}
              {isTracking && trackingStartTime && (
                <div className="mt-4 p-4 bg-white/5 rounded-2xl border border-white/10">
                  <div className="flex items-center justify-center mb-2">
                    <svg className="w-5 h-5 text-white/80 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span className="text-white/80 text-sm font-medium">Durasi Tracking</span>
                  </div>
                  <div className="text-3xl font-bold text-white font-mono">
                    {formatDuration(trackingDuration)}
                  </div>
                  <div className="text-white/60 text-xs mt-1">
                    Dimulai: {trackingStartTime.toLocaleTimeString('id-ID')}
                  </div>
                </div>
              )}
            </div>

            {/* Location Display */}
            {location && (
              <div className="bg-white/20 rounded-2xl p-6 mb-6">
                <h3 className="text-lg font-semibold text-white mb-4">📍 Lokasi Saat Ini</h3>
                <div className="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                  <div className="bg-white/10 rounded-lg p-3">
                    <p className="text-white/80">Latitude</p>
                    <p className="text-white font-mono text-lg">{location.latitude}</p>
                  </div>
                  <div className="bg-white/10 rounded-lg p-3">
                    <p className="text-white/80">Longitude</p>
                    <p className="text-white font-mono text-lg">{location.longitude}</p>
                  </div>
                  <div className="bg-white/10 rounded-lg p-3">
                    <p className="text-white/80">Akurasi</p>
                    <p className="text-white font-mono text-lg">{location.accuracy}m</p>
                  </div>
                </div>
              </div>
            )}

            {/* GPS Controls */}
            <div className="flex flex-col sm:flex-row gap-4 justify-center">
              {/* Toggle GPS Button */}
              <button
                onClick={location ? async () => {
                  // Save tracking duration before stopping
                  await saveTrackingDuration();
                  
                  setLocation(null);
                  if (watchId) {
                    navigator.geolocation.clearWatch(watchId);
                    setWatchId(null);
                  }
                  setIsTracking(false);
                  setTrackingStartTime(null);
                  setDatabaseStatus('idle');
                  toast.info('GPS dinonaktifkan');
                } : showDataFormHandler}
                disabled={gpsPermission === 'denied' && !location}
                className={`px-8 py-4 font-bold rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center ${
                  location 
                    ? 'bg-orange-500 hover:bg-orange-600 text-white' 
                    : gpsPermission === 'denied' 
                      ? 'bg-gray-500 cursor-not-allowed text-white' 
                      : 'bg-green-500 hover:bg-green-600 text-white'
                }`}
              >
                {location ? (
                  <>
                    <svg className="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728" />
                    </svg>
                    Nonaktifkan GPS
                  </>
                ) : (
                  <>
                    <svg className="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {gpsPermission === 'denied' ? 'GPS Ditolak' : 'Aktifkan GPS & Tracking'}
                  </>
                )}
              </button>
            </div>
          </div>
        </div>

        {/* Features Grid */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
          <div className="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 text-center">
            <div className="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
              <span className="text-2xl">🚌</span>
            </div>
            <h3 className="text-xl font-bold text-white mb-2">Real-time Tracking</h3>
            <p className="text-white/80 text-sm">Pantau lokasi bus secara real-time dengan akurasi tinggi</p>
          </div>
          
          <div className="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 text-center">
            <div className="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
              <span className="text-2xl">📱</span>
            </div>
            <h3 className="text-xl font-bold text-white mb-2">Multi Platform</h3>
            <p className="text-white/80 text-sm">Akses melalui web, PWA, atau WhatsApp</p>
          </div>
          
          <div className="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 text-center">
            <div className="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
              <span className="text-2xl">🔒</span>
            </div>
            <h3 className="text-xl font-bold text-white mb-2">Secure & Reliable</h3>
            <p className="text-white/80 text-sm">Sistem keamanan tinggi dan data terlindungi</p>
          </div>
        </div>

        {/* Action Buttons */}
        <div className="text-center">
          <button
            onClick={() => window.open('https://wa.me/6285157204233?text=Halo, saya ingin info tentang sistem tracking bus', '_blank')}
            className="px-12 py-4 bg-green-500 hover:bg-green-600 text-white font-bold rounded-2xl shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-200 mb-4"
          >
            <span className="flex items-center justify-center">
              <svg className="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
              </svg>
              Hubungi WhatsApp
            </span>
          </button>
        </div>

      </div>
    </div>
  );
};

export default LandingPage;
