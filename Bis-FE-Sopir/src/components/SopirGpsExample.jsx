import React, { useState, useEffect } from 'react';

const SopirGpsExample = () => {
  const [location, setLocation] = useState(null);
  const [isTracking, setIsTracking] = useState(false);
  const [error, setError] = useState(null);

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
  const token = localStorage.getItem('token');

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
    try {
      const response = await fetch(`${API_BASE_URL}/tracking/update-location`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token}`,
        },
        body: JSON.stringify({
          bus_id: 1, // ID bus yang ditugaskan ke sopir
          sopir_id: 1, // ID sopir
          latitude: gpsData.latitude,
          longitude: gpsData.longitude,
          speed: gpsData.speed,
          heading: gpsData.heading
        })
      });

      const result = await response.json();
      
      if (result.success) {
        console.log('GPS data sent successfully:', result);
      } else {
        console.error('Failed to send GPS data:', result.message);
      }
    } catch (error) {
      console.error('Error sending GPS data:', error);
    }
  };

  // Mulai tracking GPS
  const startTracking = () => {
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
  };

  // Berhenti tracking GPS
  const stopTracking = () => {
    setIsTracking(false);
    
    if (window.gpsInterval) {
      clearInterval(window.gpsInterval);
      window.gpsInterval = null;
    }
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

  return (
    <div className="max-w-md mx-auto p-6 bg-white rounded-lg shadow-lg">
      <h2 className="text-2xl font-bold text-gray-900 mb-6 text-center">
        🚌 GPS Tracking Sopir
      </h2>

      {/* Status Tracking */}
      <div className="mb-6">
        <div className={`p-4 rounded-lg ${isTracking ? 'bg-green-100' : 'bg-gray-100'}`}>
          <div className="flex items-center justify-between">
            <span className="font-medium">
              Status: {isTracking ? '🟢 Sedang Tracking' : '🔴 Berhenti'}
            </span>
            <div className="flex space-x-2">
              <button
                onClick={startTracking}
                disabled={isTracking}
                className={`px-4 py-2 rounded-lg font-medium ${
                  isTracking
                    ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                    : 'bg-green-600 text-white hover:bg-green-700'
                }`}
              >
                Mulai
              </button>
              <button
                onClick={stopTracking}
                disabled={!isTracking}
                className={`px-4 py-2 rounded-lg font-medium ${
                  !isTracking
                    ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                    : 'bg-red-600 text-white hover:bg-red-700'
                }`}
              >
                Berhenti
              </button>
            </div>
          </div>
        </div>
      </div>

      {/* Data GPS Terkini */}
      {location && (
        <div className="mb-6">
          <h3 className="text-lg font-semibold text-gray-900 mb-3">
            📍 Lokasi Terkini
          </h3>
          <div className="bg-gray-50 p-4 rounded-lg space-y-2">
            <div className="flex justify-between">
              <span className="text-gray-600">Latitude:</span>
              <span className="font-mono text-sm">{location.latitude.toFixed(6)}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-600">Longitude:</span>
              <span className="font-mono text-sm">{location.longitude.toFixed(6)}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-600">Kecepatan:</span>
              <span className="font-medium">{location.speed.toFixed(1)} km/h</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-600">Arah:</span>
              <span className="font-medium">{location.heading.toFixed(0)}°</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-600">Akurasi:</span>
              <span className="font-medium">{location.accuracy.toFixed(0)}m</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-600">Waktu:</span>
              <span className="font-medium text-sm">
                {new Date(location.timestamp).toLocaleTimeString()}
              </span>
            </div>
          </div>
        </div>
      )}

      {/* Error Message */}
      {error && (
        <div className="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
          <p className="font-medium">❌ Error:</p>
          <p className="text-sm">{error}</p>
        </div>
      )}

      {/* Konfigurasi */}
      <div className="text-sm text-gray-600">
        <p><strong>Interval Pengiriman:</strong> {GPS_INTERVAL} detik</p>
        <p><strong>Akurasi GPS:</strong> Tinggi</p>
        <p><strong>Status:</strong> {isTracking ? 'Aktif' : 'Tidak Aktif'}</p>
      </div>
    </div>
  );
};

export default SopirGpsExample;
