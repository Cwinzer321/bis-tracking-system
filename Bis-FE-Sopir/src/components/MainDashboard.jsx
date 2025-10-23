import React, { useState, useEffect } from 'react';

const MainDashboard = () => {
  const [sopir, setSopir] = useState(null);
  const [tracking, setTracking] = useState(null);
  const [location, setLocation] = useState(null);
  const [isOnline, setIsOnline] = useState(false);
  const [isMoving, setIsMoving] = useState(false);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [showProfileForm, setShowProfileForm] = useState(false);
  const [profileData, setProfileData] = useState({
    nama_sopir: '',
    id_driver: '',
    plat_nomor_bus: '',
    no_wa: ''
  });
  const [locationInterval, setLocationInterval] = useState(null);

  useEffect(() => {
    loadSupirData();
  }, []);

  const loadSupirData = async () => {
    try {
      // Get first sopir from database
      const response = await fetch('http://localhost:8000/api/supir/status', {
        headers: {
          'Content-Type': 'application/json',
        },
      });

      const data = await response.json();

      if (data.success) {
        setSopir(data.sopir);
        setTracking(data.tracking);
        setLocation(data.latest_location);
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
          const response = await fetch('http://localhost:8000/api/supir/activate-gps', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
            },
            body: JSON.stringify({
              latitude: position.coords.latitude,
              longitude: position.coords.longitude,
              address: 'Lokasi saat ini'
            }),
          });

          const data = await response.json();

          if (data.success) {
            setSuccess('GPS berhasil diaktifkan');
            setIsOnline(true);
            setSopir(prev => ({ ...prev, status_kerja: 'online', gps_active: true }));
            setTracking(data.tracking);
            startLocationTracking();
          } else {
            setError(data.message);
          }
        } catch (err) {
          setError('Terjadi kesalahan saat mengaktifkan GPS');
        } finally {
          setLoading(false);
        }
      },
      (error) => {
        setError('Gagal mendapatkan lokasi: ' + error.message);
        setLoading(false);
      }
    );
  };

  const handleDeactivateGPS = async () => {
    setLoading(true);
    setError('');

    try {
      const response = await fetch('http://localhost:8000/api/supir/deactivate-gps', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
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
              const response = await fetch('http://localhost:8000/api/supir/update-location', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                  latitude: position.coords.latitude,
                  longitude: position.coords.longitude,
                  speed: position.coords.speed,
                  address: 'Lokasi saat ini'
                }),
              });

              const data = await response.json();

              if (data.success) {
                setIsMoving(data.is_moving);
                setSopir(prev => ({ 
                  ...prev, 
                  status_kerja: data.status_kerja,
                  last_active_at: new Date().toISOString()
                }));
                setLocation({
                  latitude: position.coords.latitude,
                  longitude: position.coords.longitude,
                  address: 'Lokasi saat ini',
                  timestamp: new Date().toISOString()
                });
              }
            } catch (err) {
              console.error('Error updating location:', err);
            }
          },
          (error) => {
            console.error('Error getting location:', error);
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

    try {
      const response = await fetch('http://localhost:8000/api/supir/profile', {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(profileData),
      });

      const data = await response.json();

      if (data.success) {
        setSuccess('Profil berhasil diperbarui');
        setSopir(data.sopir);
        setShowProfileForm(false);
      } else {
        setError(data.message);
      }
    } catch (err) {
      setError('Terjadi kesalahan saat memperbarui profil');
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
              <span className="text-sm text-gray-600">
                Halo, {sopir.nama_sopir}
              </span>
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
          <div className="bg-white rounded-lg shadow">
            <div className="px-6 py-4 border-b border-gray-200">
              <div className="flex justify-between items-center">
                <h2 className="text-lg font-semibold text-gray-900">Profil Sopir</h2>
                <button
                  onClick={() => setShowProfileForm(!showProfileForm)}
                  className="text-primary-600 hover:text-primary-800 text-sm font-medium"
                >
                  {showProfileForm ? 'Batal' : 'Edit'}
                </button>
              </div>
            </div>
            <div className="p-6">
              {showProfileForm ? (
                <form onSubmit={handleProfileUpdate} className="space-y-4">
                  <div>
                    <label className="block text-sm font-medium text-gray-700 mb-1">
                      Nama Sopir
                    </label>
                    <input
                      type="text"
                      value={profileData.nama_sopir}
                      onChange={(e) => setProfileData({...profileData, nama_sopir: e.target.value})}
                      className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    />
                  </div>
                  <div>
                    <label className="block text-sm font-medium text-gray-700 mb-1">
                      ID Driver
                    </label>
                    <input
                      type="text"
                      value={profileData.id_driver}
                      onChange={(e) => setProfileData({...profileData, id_driver: e.target.value})}
                      className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    />
                  </div>
                  <div>
                    <label className="block text-sm font-medium text-gray-700 mb-1">
                      Plat Nomor Bus
                    </label>
                    <input
                      type="text"
                      value={profileData.plat_nomor_bus}
                      onChange={(e) => setProfileData({...profileData, plat_nomor_bus: e.target.value})}
                      className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    />
                  </div>
                  <div>
                    <label className="block text-sm font-medium text-gray-700 mb-1">
                      No. WhatsApp
                    </label>
                    <input
                      type="text"
                      value={profileData.no_wa}
                      onChange={(e) => setProfileData({...profileData, no_wa: e.target.value})}
                      className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    />
                  </div>
                  <div className="flex space-x-3">
                    <button
                      type="submit"
                      disabled={loading}
                      className="bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 disabled:opacity-50"
                    >
                      {loading ? 'Menyimpan...' : 'Simpan'}
                    </button>
                    <button
                      type="button"
                      onClick={() => setShowProfileForm(false)}
                      className="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400"
                    >
                      Batal
                    </button>
                  </div>
                </form>
              ) : (
                <div className="space-y-3">
                  <div>
                    <span className="text-sm font-medium text-gray-600">Nama:</span>
                    <span className="ml-2 text-gray-900">{sopir.nama_sopir}</span>
                  </div>
                  <div>
                    <span className="text-sm font-medium text-gray-600">ID Driver:</span>
                    <span className="ml-2 text-gray-900">{sopir.id_driver}</span>
                  </div>
                  <div>
                    <span className="text-sm font-medium text-gray-600">Plat Nomor:</span>
                    <span className="ml-2 text-gray-900">{sopir.plat_nomor_bus}</span>
                  </div>
                  <div>
                    <span className="text-sm font-medium text-gray-600">No. WhatsApp:</span>
                    <span className="ml-2 text-gray-900">{sopir.no_wa}</span>
                  </div>
                </div>
              )}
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
                    onClick={handleActivateGPS}
                    disabled={loading}
                    className="bg-primary-600 text-white px-8 py-4 rounded-lg hover:bg-primary-700 disabled:opacity-50 text-lg font-semibold"
                  >
                    {loading ? 'Mengaktifkan...' : '🚀 Aktifkan GPS'}
                  </button>
                ) : (
                  <button
                    onClick={handleDeactivateGPS}
                    disabled={loading}
                    className="bg-red-600 text-white px-8 py-4 rounded-lg hover:bg-red-700 disabled:opacity-50 text-lg font-semibold"
                  >
                    {loading ? 'Menonaktifkan...' : '⏹️ Nonaktifkan GPS'}
                  </button>
                )}
              </div>

              {location && (
                <div className="mt-6 p-4 bg-gray-50 rounded-lg">
                  <h3 className="text-sm font-medium text-gray-600 mb-2">Lokasi Terakhir</h3>
                  <p className="text-sm text-gray-900">
                    Lat: {location.latitude?.toFixed(6)}, Lng: {location.longitude?.toFixed(6)}
                  </p>
                  <p className="text-sm text-gray-600 mt-1">
                    {location.address}
                  </p>
                  <p className="text-xs text-gray-500 mt-1">
                    Diperbarui: {new Date(location.timestamp).toLocaleString()}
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
    </div>
  );
};

export default MainDashboard;
