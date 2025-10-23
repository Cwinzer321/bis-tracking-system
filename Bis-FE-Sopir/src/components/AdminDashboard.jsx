import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';

const AdminDashboard = () => {
  const [user, setUser] = useState(null);
  const [statistics, setStatistics] = useState({});
  const [sopirLocations, setSopirLocations] = useState([]);
  const [violations, setViolations] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [selectedViolation, setSelectedViolation] = useState(null);
  const [showViolationModal, setShowViolationModal] = useState(false);
  const [warningMessage, setWarningMessage] = useState('');

  const navigate = useNavigate();

  useEffect(() => {
    const token = localStorage.getItem('token');
    const userData = localStorage.getItem('user');
    
    if (!token || !userData) {
      navigate('/login');
      return;
    }

    const user = JSON.parse(userData);
    if (user.role !== 'admin') {
      navigate('/supir/dashboard');
      return;
    }

    setUser(user);
    loadDashboardData();
    
    // Refresh data every minute
    const interval = setInterval(loadDashboardData, 60000);
    return () => clearInterval(interval);
  }, [navigate]);

  const loadDashboardData = async () => {
    try {
      const [dashboardRes, locationsRes, violationsRes] = await Promise.all([
        fetch('/api/admin/dashboard', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('token')}`,
            'Content-Type': 'application/json',
          },
        }),
        fetch('/api/admin/sopir-locations', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('token')}`,
            'Content-Type': 'application/json',
          },
        }),
        fetch('/api/admin/violations?limit=10', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('token')}`,
            'Content-Type': 'application/json',
          },
        })
      ]);

      const [dashboardData, locationsData, violationsData] = await Promise.all([
        dashboardRes.json(),
        locationsRes.json(),
        violationsRes.json()
      ]);

      if (dashboardData.success) {
        setStatistics(dashboardData.statistics);
      }

      if (locationsData.success) {
        setSopirLocations(locationsData.sopir_locations);
      }

      if (violationsData.success) {
        setViolations(violationsData.violations);
      }
    } catch (err) {
      console.error('Error loading dashboard data:', err);
    }
  };

  const handleSendWarning = async () => {
    if (!selectedViolation || !warningMessage.trim()) {
      setError('Pesan peringatan harus diisi');
      return;
    }

    setLoading(true);
    setError('');

    try {
      const response = await fetch('/api/admin/send-violation-warning', {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${localStorage.getItem('token')}`,
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          violation_id: selectedViolation.id_violation,
          message: warningMessage
        }),
      });

      const data = await response.json();

      if (data.success) {
        setSuccess('Peringatan berhasil dikirim');
        setShowViolationModal(false);
        setSelectedViolation(null);
        setWarningMessage('');
        loadDashboardData();
      } else {
        setError(data.message);
      }
    } catch (err) {
      setError('Terjadi kesalahan saat mengirim peringatan');
    } finally {
      setLoading(false);
    }
  };

  const handleResolveViolation = async (violationId) => {
    setLoading(true);
    setError('');

    try {
      const response = await fetch('/api/admin/resolve-violation', {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${localStorage.getItem('token')}`,
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          violation_id: violationId
        }),
      });

      const data = await response.json();

      if (data.success) {
        setSuccess('Pelanggaran berhasil diselesaikan');
        loadDashboardData();
      } else {
        setError(data.message);
      }
    } catch (err) {
      setError('Terjadi kesalahan saat menyelesaikan pelanggaran');
    } finally {
      setLoading(false);
    }
  };

  const handleLogout = () => {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    navigate('/login');
  };

  const getStatusColor = (status) => {
    switch (status) {
      case 'online': return 'bg-green-500';
      case 'jalan': return 'bg-blue-500';
      case 'berhenti': return 'bg-yellow-500';
      case 'offline': return 'bg-red-500';
      default: return 'bg-gray-500';
    }
  };

  const getViolationStatusColor = (status) => {
    switch (status) {
      case 'pending': return 'bg-yellow-100 text-yellow-800';
      case 'dikirim': return 'bg-blue-100 text-blue-800';
      case 'diperbaiki': return 'bg-green-100 text-green-800';
      default: return 'bg-gray-100 text-gray-800';
    }
  };

  if (!user) {
    return <div className="flex justify-center items-center h-screen">Loading...</div>;
  }

  return (
    <div className="min-h-screen bg-gray-100">
      {/* Header */}
      <header className="bg-white shadow-sm border-b">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between items-center h-16">
            <div className="flex items-center">
              <h1 className="text-xl font-bold text-gray-900">🚌 Admin Dashboard</h1>
            </div>
            <div className="flex items-center space-x-4">
              <span className="text-sm text-gray-600">
                Halo, {user.name}
              </span>
              <button
                onClick={handleLogout}
                className="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors"
              >
                Logout
              </button>
            </div>
          </div>
        </div>
      </header>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {/* Statistics Cards */}
        <div className="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
          <div className="bg-white rounded-lg shadow p-6">
            <div className="flex items-center">
              <div className="w-4 h-4 rounded-full mr-3 bg-blue-500"></div>
              <div>
                <p className="text-sm font-medium text-gray-600">Total Sopir</p>
                <p className="text-2xl font-semibold text-gray-900">
                  {statistics.total_sopir || 0}
                </p>
              </div>
            </div>
          </div>

          <div className="bg-white rounded-lg shadow p-6">
            <div className="flex items-center">
              <div className="w-4 h-4 rounded-full mr-3 bg-green-500"></div>
              <div>
                <p className="text-sm font-medium text-gray-600">Online</p>
                <p className="text-2xl font-semibold text-gray-900">
                  {statistics.online_sopir || 0}
                </p>
              </div>
            </div>
          </div>

          <div className="bg-white rounded-lg shadow p-6">
            <div className="flex items-center">
              <div className="w-4 h-4 rounded-full mr-3 bg-purple-500"></div>
              <div>
                <p className="text-sm font-medium text-gray-600">Tracking Aktif</p>
                <p className="text-2xl font-semibold text-gray-900">
                  {statistics.active_tracking || 0}
                </p>
              </div>
            </div>
          </div>

          <div className="bg-white rounded-lg shadow p-6">
            <div className="flex items-center">
              <div className="w-4 h-4 rounded-full mr-3 bg-red-500"></div>
              <div>
                <p className="text-sm font-medium text-gray-600">Pelanggaran</p>
                <p className="text-2xl font-semibold text-gray-900">
                  {statistics.pending_violations || 0}
                </p>
              </div>
            </div>
          </div>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          {/* Sopir Locations */}
          <div className="bg-white rounded-lg shadow">
            <div className="px-6 py-4 border-b border-gray-200">
              <h2 className="text-lg font-semibold text-gray-900">Lokasi Sopir Real-time</h2>
            </div>
            <div className="p-6">
              <div className="space-y-4">
                {sopirLocations.length === 0 ? (
                  <p className="text-gray-500 text-center py-4">Tidak ada sopir online</p>
                ) : (
                  sopirLocations.map((sopir) => (
                    <div key={sopir.id_sopir} className="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                      <div className="flex items-center">
                        <div className={`w-3 h-3 rounded-full mr-3 ${getStatusColor(sopir.status_kerja)}`}></div>
                        <div>
                          <p className="font-medium text-gray-900">{sopir.nama_sopir}</p>
                          <p className="text-sm text-gray-600">{sopir.plat_nomor_bus}</p>
                          <p className="text-xs text-gray-500">
                            {sopir.latitude && sopir.longitude 
                              ? `${sopir.latitude.toFixed(6)}, ${sopir.longitude.toFixed(6)}`
                              : 'Lokasi tidak tersedia'
                            }
                          </p>
                        </div>
                      </div>
                      <div className="text-right">
                        <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getStatusColor(sopir.status_kerja)} text-white`}>
                          {sopir.status_kerja}
                        </span>
                        <p className="text-xs text-gray-500 mt-1">
                          {sopir.last_update ? new Date(sopir.last_update).toLocaleTimeString() : 'N/A'}
                        </p>
                      </div>
                    </div>
                  ))
                )}
              </div>
            </div>
          </div>

          {/* Violations */}
          <div className="bg-white rounded-lg shadow">
            <div className="px-6 py-4 border-b border-gray-200">
              <h2 className="text-lg font-semibold text-gray-900">Pelanggaran Terbaru</h2>
            </div>
            <div className="p-6">
              <div className="space-y-4">
                {violations.length === 0 ? (
                  <p className="text-gray-500 text-center py-4">Tidak ada pelanggaran</p>
                ) : (
                  violations.map((violation) => (
                    <div key={violation.id_violation} className="p-4 border border-gray-200 rounded-lg">
                      <div className="flex items-center justify-between mb-2">
                        <h3 className="font-medium text-gray-900">{violation.sopir?.nama_sopir}</h3>
                        <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getViolationStatusColor(violation.status)}`}>
                          {violation.status}
                        </span>
                      </div>
                      <p className="text-sm text-gray-600 mb-2">
                        {violation.violation_type === 'berhenti_terlalu_lama' 
                          ? `Berhenti terlalu lama: ${violation.duration_minutes} menit`
                          : violation.violation_type
                        }
                      </p>
                      <p className="text-xs text-gray-500 mb-3">
                        {new Date(violation.created_at).toLocaleString()}
                      </p>
                      <div className="flex space-x-2">
                        {violation.status === 'pending' && (
                          <button
                            onClick={() => {
                              setSelectedViolation(violation);
                              setShowViolationModal(true);
                            }}
                            className="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700"
                          >
                            Kirim Peringatan
                          </button>
                        )}
                        {violation.status === 'dikirim' && (
                          <button
                            onClick={() => handleResolveViolation(violation.id_violation)}
                            disabled={loading}
                            className="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700 disabled:opacity-50"
                          >
                            Selesaikan
                          </button>
                        )}
                      </div>
                    </div>
                  ))
                )}
              </div>
            </div>
          </div>
        </div>

        {/* Violation Warning Modal */}
        {showViolationModal && (
          <div className="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div className="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
              <div className="mt-3">
                <h3 className="text-lg font-medium text-gray-900 mb-4">
                  Kirim Peringatan ke {selectedViolation?.sopir?.nama_sopir}
                </h3>
                <div className="mb-4">
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Pesan Peringatan
                  </label>
                  <textarea
                    value={warningMessage}
                    onChange={(e) => setWarningMessage(e.target.value)}
                    rows={4}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Masukkan pesan peringatan..."
                  />
                </div>
                <div className="flex space-x-3">
                  <button
                    onClick={handleSendWarning}
                    disabled={loading}
                    className="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50"
                  >
                    {loading ? 'Mengirim...' : 'Kirim'}
                  </button>
                  <button
                    onClick={() => {
                      setShowViolationModal(false);
                      setSelectedViolation(null);
                      setWarningMessage('');
                    }}
                    className="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400"
                  >
                    Batal
                  </button>
                </div>
              </div>
            </div>
          </div>
        )}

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

export default AdminDashboard;
