import React, { useState, useEffect } from 'react';
import RealtimeMap from '../components/RealtimeMap';
import DynamicTitle from '../components/DynamicTitle';
import WhatsAppStatus from '../components/WhatsAppStatus';
import ChatBotManager from '../components/ChatBotManager';
import SopirManager from '../components/SopirManager';
import { toast } from 'react-toastify';
import Swal from 'sweetalert2';

const AdminDashboard = ({ onLogout }) => {
  const [activeTab, setActiveTab] = useState('overview');
  const [vehicles, setVehicles] = useState([]);
  const [violations, setViolations] = useState([]);
  const [dashboardData, setDashboardData] = useState({});
  const [isLoading, setIsLoading] = useState(true);
  const [sidebarOpen, setSidebarOpen] = useState(false);

  // Fetch real data from API
  useEffect(() => {
    fetchDashboardData();
  }, []);

  // Logout function with SweetAlert confirmation
  const handleLogout = () => {
    Swal.fire({
      title: 'Konfirmasi Logout',
      text: 'Apakah Anda yakin ingin keluar dari sistem admin?',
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
          text: 'Sedang keluar dari sistem admin',
          icon: 'info',
          allowOutsideClick: false,
          showConfirmButton: false,
          customClass: {
            popup: 'rounded-3xl'
          }
        });

        // Simulate logout process
        setTimeout(() => {
          // Call the original onLogout function
          onLogout();
          
          // Show success message
          Swal.fire({
            title: 'Logout Berhasil!',
            text: 'Anda telah berhasil keluar dari sistem admin',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false,
            customClass: {
              popup: 'rounded-3xl'
            }
          });
        }, 1000);
      }
    });
  };

  const fetchDashboardData = async () => {
    try {
      setIsLoading(true);
      const token = localStorage.getItem('token');
      
      // Fetch all data in parallel
      const [overviewRes, vehiclesRes, violationsRes] = await Promise.all([
        fetch('http://localhost:8000/api/dashboard/overview', {
          headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
          }
        }),
        fetch('http://localhost:8000/api/dashboard/vehicles', {
          headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
          }
        }),
        fetch('http://localhost:8000/api/dashboard/violations', {
          headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
          }
        })
      ]);

      const [overviewData, vehiclesData, violationsData] = await Promise.all([
        overviewRes.json(),
        vehiclesRes.json(),
        violationsRes.json()
      ]);

      if (overviewData.success) {
        setDashboardData(overviewData.data);
      }

      if (vehiclesData.success) {
        const formattedVehicles = vehiclesData.data.map(vehicle => ({
          id: vehicle.id,
          driverId: vehicle.driver_id,
          driverName: vehicle.driver_name,
          busId: vehicle.bus_id,
          latitude: vehicle.latitude,
          longitude: vehicle.longitude,
          speed: vehicle.speed,
          heading: vehicle.heading,
          accuracy: vehicle.accuracy,
          isMoving: vehicle.is_moving,
          lastUpdate: new Date(vehicle.last_update),
          currentZone: { 
            name: vehicle.zone_name || 'Unknown Zone', 
            type: vehicle.is_restricted_zone ? 'restricted' : 'normal' 
          },
          address: vehicle.address
        }));
        setVehicles(formattedVehicles);
      }

      if (violationsData.success) {
        const formattedViolations = violationsData.data.map(violation => ({
          id: violation.id,
          driverId: violation.driver_id,
          driverName: violation.driver_name,
          violationType: violation.violation_type,
          severity: violation.severity,
          status: violation.status,
          zoneName: violation.zone_name,
          durationMinutes: violation.duration_minutes,
          createdAt: new Date(violation.created_at),
          reason: violation.reason,
          adminNotes: violation.admin_notes
        }));
        setViolations(formattedViolations);
      }

    } catch (error) {
      console.error('Error fetching dashboard data:', error);
      toast.error('Gagal memuat data dashboard');
    } finally {
      setIsLoading(false);
    }
  };

  const getStatusColor = (status) => {
    switch (status) {
      case 'pending': return 'badge-error';
      case 'acknowledged': return 'badge-warning';
      case 'resolved': return 'badge-success';
      default: return 'badge';
    }
  };

  const getSeverityColor = (severity) => {
    switch (severity) {
      case 'high': return 'badge-error';
      case 'medium': return 'badge-warning';
      case 'low': return 'badge-success';
      default: return 'badge';
    }
  };

  const getVehicleStatusColor = (vehicle) => {
    if (vehicle.isMoving) return 'badge-success';
    if (vehicle.currentZone?.type === 'restricted') return 'badge-error';
    return 'badge-warning';
  };

  const getVehicleStatusText = (vehicle) => {
    if (vehicle.isMoving) return 'Bergerak';
    if (vehicle.currentZone?.type === 'restricted') return 'Zona Terlarang';
    return 'Berhenti';
  };

  // Fungsi untuk mendapatkan title berdasarkan tab aktif
  const getPageTitle = () => {
    const title = (() => {
      switch (activeTab) {
        case 'overview':
          return 'Ringkasan Dashboard';
        case 'map':
          return 'Peta Real-time';
        case 'vehicles':
          return 'Status Kendaraan';
        case 'violations':
          return 'Manajemen Pelanggaran';
        case 'whatsapp':
          return 'WhatsApp Integration';
        case 'chatbot':
          return 'Manajemen ChatBot';
        case 'sopir':
          return 'Manajemen Sopir';
        case 'reports':
          return 'Laporan & Analisis';
        default:
          return 'Dashboard';
      }
    })();
    
    return title;
  };

  const getPageDescription = () => {
    switch (activeTab) {
      case 'overview':
        return 'Ringkasan statistik dan informasi umum sistem pemantauan kendaraan';
      case 'map':
        return 'Pemantauan lokasi kendaraan secara real-time dengan peta interaktif';
      case 'vehicles':
        return 'Status dan informasi detail semua kendaraan dalam sistem';
      case 'violations':
        return 'Kelola dan pantau pelanggaran yang terjadi pada kendaraan';
      case 'whatsapp':
        return 'Integrasi WhatsApp untuk notifikasi dan komunikasi real-time';
      case 'chatbot':
        return 'Kelola template pesan dan konfigurasi chatbot untuk notifikasi otomatis';
      case 'sopir':
        return 'Kelola data sopir, performa, dan status operasional driver';
      case 'reports':
        return 'Laporan dan analisis data pelanggaran serta performa kendaraan';
      default:
        return 'Sistem Informasi Bisnis - Pemantauan Real-time';
    }
  };

  const pageTitle = getPageTitle();
  const pageDescription = getPageDescription();
  
  // Manual title update sebagai fallback
  useEffect(() => {
    const fullTitle = `${pageTitle} - Sistem Tracking Bus`;
    document.title = fullTitle;
  }, [pageTitle]);

  if (isLoading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-center">
          <div className="spinner mx-auto mb-4"></div>
          <p className="text-gray-600">Memuat dashboard...</p>
        </div>
      </div>
    );
  }

  return (
    <>
      <DynamicTitle 
        title={pageTitle} 
        description={pageDescription} 
      />
      <div style={{ 
        height: '100vh', 
        overflow: 'hidden', 
        position: 'relative',
        background: 'linear-gradient(to bottom right, #f9fafb, #ecfdf5)',
        display: 'flex'
      }}>
      {/* Mobile Overlay */}
      {sidebarOpen && (
        <div 
          className="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
          onClick={() => setSidebarOpen(false)}
        />
      )}

      {/* Sidebar */}
      <aside className={`flex flex-col transform transition-transform duration-300 ease-in-out ${
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      }`} style={{ 
        position: 'fixed', 
        top: 0, 
        left: 0, 
        height: '100vh',
        width: '16rem',
        overflowY: 'auto',
        overflowX: 'hidden',
        zIndex: 50,
        backgroundColor: 'white',
        boxShadow: '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
        borderRight: '1px solid #e5e7eb'
      }}>
        {/* Sidebar Header */}
        <div className="p-6 border-b border-gray-200">
          <h1 className="text-xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">
              Sistem Tracking Bus
            </h1>
          <p className="text-gray-600 text-xs mt-1">Sistem Informasi Bisnis</p>
        </div>

        {/* Navigation Menu */}
        <nav className="flex-1 p-4 overflow-y-auto">
          <div className="space-y-2">
            {[
              { id: 'overview', label: 'Ringkasan', icon: '📊' },
            { id: 'map', label: 'Peta', icon: '🗺️' },
            { id: 'vehicles', label: 'Kendaraan', icon: '🚌' },
            { id: 'violations', label: 'Pelanggaran', icon: '⚠️' },
            { id: 'whatsapp', label: 'WhatsApp', icon: '📱' },
            { id: 'chatbot', label: 'ChatBot', icon: '🤖' },
            { id: 'sopir', label: 'Sopir', icon: '👨‍💼' },
            { id: 'reports', label: 'Laporan', icon: '📈' }
          ].map(tab => (
            <button
              key={tab.id}
                onClick={() => {
                  setActiveTab(tab.id);
                  // Close sidebar on mobile after selection
                  if (window.innerWidth < 1024) {
                    setSidebarOpen(false);
                  }
                }}
                className={`w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 ${
                activeTab === tab.id
                    ? 'bg-green-500 text-white shadow-md'
                    : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100'
              }`}
            >
                <span className="mr-3 text-lg">{tab.icon}</span>
              {tab.label}
            </button>
          ))}
        </div>
      </nav>

        {/* Sidebar Footer */}
        <div className="p-4 border-t border-gray-200">
          <div className="flex items-center space-x-3 mb-4">
            <div className="w-8 h-8 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center shadow-md">
              <span className="text-white text-xs font-medium">A</span>
            </div>
            <div>
              <p className="text-sm font-medium text-gray-900">Pengguna Admin</p>
              <p className="text-xs text-gray-500">Administrator</p>
            </div>
          </div>
          <button
            onClick={handleLogout}
            className="w-full px-4 py-2 text-sm font-medium text-green-600 bg-white border border-green-600 rounded-lg hover:bg-green-600 hover:text-white transition-colors duration-200"
          >
            Keluar
          </button>
        </div>
      </aside>

      {/* Main Content Area */}
      <div style={{ 
        height: '100vh', 
        overflow: 'hidden', 
        width: 'calc(100% - 16rem)',
        marginLeft: '16rem',
        display: 'flex',
        flexDirection: 'column'
      }}>
        {/* Top Header */}
        <header className="bg-white/80 backdrop-blur-sm shadow-sm border-b border-gray-200 px-6 py-4 flex-shrink-0">
          <div className="flex items-center justify-between">
            <div className="flex items-center space-x-4">
              {/* Mobile Menu Button */}
              <button
                onClick={() => setSidebarOpen(!sidebarOpen)}
                className="lg:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-green-500"
              >
                <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h16" />
                </svg>
              </button>
              
              <div>
                <h2 className="text-lg font-semibold text-gray-900">
                  {activeTab === 'overview' && 'Ringkasan Dashboard'}
                  {activeTab === 'map' && 'Peta Real-time'}
                  {activeTab === 'vehicles' && 'Status Kendaraan'}
                  {activeTab === 'violations' && 'Manajemen Pelanggaran'}
                  {activeTab === 'whatsapp' && 'WhatsApp Integration'}
                  {activeTab === 'chatbot' && 'Manajemen ChatBot'}
                  {activeTab === 'sopir' && 'Manajemen Sopir'}
                  {activeTab === 'reports' && 'Laporan & Analisis'}
                </h2>
                <p className="text-sm text-gray-600 mt-1">Pemantauan Real-time</p>
              </div>
            </div>
            
            <div className="flex items-center space-x-4">
              <button
                onClick={fetchDashboardData}
                disabled={isLoading}
                className="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors duration-200 disabled:opacity-50"
                title="Refresh Data"
              >
                <svg className={`w-5 h-5 ${isLoading ? 'animate-spin' : ''}`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
              </button>
              <div className="hidden sm:block text-sm text-gray-500">
                {new Date().toLocaleDateString('id-ID', { 
                  weekday: 'long', 
                  year: 'numeric', 
                  month: 'long', 
                  day: 'numeric' 
                })}
              </div>
            </div>
          </div>
        </header>

      {/* Main Content */}
        <main style={{ 
          flex: 1, 
          padding: '1.5rem',
          overflowY: 'auto',
          minHeight: 0
        }}>
        {activeTab === 'overview' && (
          <div className="space-y-6">
            {/* Stats Cards */}
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
              <div className="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                <div className="flex items-center">
                  <div className="p-2 bg-blue-100 rounded-lg">
                    <span className="text-lg">🚌</span>
                  </div>
                  <div className="ml-4">
                    <p className="text-sm font-medium text-gray-600">Total Kendaraan</p>
                    <p className="text-2xl font-bold text-gray-900">{dashboardData.total_buses || 0}</p>
                  </div>
                </div>
              </div>

              <div className="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                <div className="flex items-center">
                  <div className="p-2 bg-green-100 rounded-lg">
                    <span className="text-lg">✅</span>
                  </div>
                  <div className="ml-4">
                    <p className="text-sm font-medium text-gray-600">Kendaraan Aktif</p>
                    <p className="text-2xl font-bold text-gray-900">
                      {dashboardData.active_buses || 0}
                    </p>
                  </div>
                </div>
              </div>

              <div className="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                <div className="flex items-center">
                  <div className="p-2 bg-red-100 rounded-lg">
                    <span className="text-lg">⚠️</span>
                  </div>
                  <div className="ml-4">
                    <p className="text-sm font-medium text-gray-600">Pelanggaran Pending</p>
                    <p className="text-2xl font-bold text-gray-900">
                      {dashboardData.pending_violations || 0}
                    </p>
                  </div>
                </div>
              </div>

              <div className="bg-white rounded-xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-200">
                <div className="flex items-center">
                  <div className="p-2 bg-yellow-100 rounded-lg">
                    <span className="text-lg">📊</span>
                  </div>
                  <div className="ml-4">
                    <p className="text-sm font-medium text-gray-600">GPS Aktif</p>
                    <p className="text-2xl font-bold text-gray-900">{dashboardData.vehicles_with_gps || 0}</p>
                  </div>
                </div>
              </div>
            </div>

            {/* WhatsApp Status & Recent Violations */}
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <WhatsAppStatus />
              
              <div className="card">
                <h3 className="text-lg font-semibold text-gray-900 mb-4">Recent Violations</h3>
                <div className="space-y-3">
                  {violations.slice(0, 3).map(violation => (
                    <div key={violation.id} className="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                      <div className="flex items-center space-x-3">
                        <span className="text-2xl">⚠️</span>
                        <div>
                          <p className="font-medium text-gray-900">{violation.driverId}</p>
                          <p className="text-sm text-gray-600">{violation.violationType}</p>
                        </div>
                      </div>
                      <div className="flex items-center space-x-2">
                        <span className={`badge ${getSeverityColor(violation.severity)}`}>
                          {violation.severity}
                        </span>
                        <span className={`badge ${getStatusColor(violation.status)}`}>
                          {violation.status}
                        </span>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            </div>
          </div>
        )}

        {activeTab === 'vehicles' && (
          <div className="card">
            <h3 className="text-lg font-semibold text-gray-900 mb-4">Vehicle Status</h3>
            <div className="space-y-4">
              {vehicles.map(vehicle => (
                <div key={vehicle.id} className="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                  <div className="flex items-center space-x-4">
                    <span className="text-2xl">🚌</span>
                    <div>
                      <p className="font-medium text-gray-900">{vehicle.busId} - {vehicle.driverId}</p>
                      <p className="text-sm text-gray-600">
                        {vehicle.latitude.toFixed(6)}, {vehicle.longitude.toFixed(6)}
                      </p>
                    </div>
                  </div>
                  <div className="flex items-center space-x-4">
                    <div className="text-right">
                      <p className="text-sm text-gray-600">Speed: {vehicle.speed} km/h</p>
                      <p className="text-sm text-gray-600">Zone: {vehicle.currentZone?.name}</p>
                    </div>
                    <span className={`badge ${getVehicleStatusColor(vehicle)}`}>
                      {getVehicleStatusText(vehicle)}
                    </span>
                  </div>
                </div>
              ))}
            </div>
          </div>
        )}

        {activeTab === 'violations' && (
          <div className="card">
            <h3 className="text-lg font-semibold text-gray-900 mb-4">Violation Management</h3>
            <div className="space-y-4">
              {violations.map(violation => (
                <div key={violation.id} className="p-4 border border-gray-200 rounded-lg">
                  <div className="flex items-center justify-between mb-2">
                    <div className="flex items-center space-x-3">
                      <span className="text-2xl">⚠️</span>
                      <div>
                        <p className="font-medium text-gray-900">{violation.driverId}</p>
                        <p className="text-sm text-gray-600">{violation.violationType}</p>
                      </div>
                    </div>
                    <div className="flex items-center space-x-2">
                      <span className={`badge ${getSeverityColor(violation.severity)}`}>
                        {violation.severity}
                      </span>
                      <span className={`badge ${getStatusColor(violation.status)}`}>
                        {violation.status}
                      </span>
                    </div>
                  </div>
                  <div className="text-sm text-gray-600 space-y-1">
                    <p>Zone: {violation.zoneName}</p>
                    <p>Duration: {violation.durationMinutes} minutes</p>
                    {violation.reason && <p>Reason: {violation.reason}</p>}
                    {violation.adminNotes && <p>Admin Notes: {violation.adminNotes}</p>}
                  </div>
                  {violation.status === 'pending' && (
                    <div className="mt-3 flex space-x-2">
                      <button className="btn btn-primary text-sm">Acknowledge</button>
                      <button className="btn btn-secondary text-sm">View Details</button>
                    </div>
                  )}
                </div>
              ))}
            </div>
          </div>
        )}

        {activeTab === 'map' && (
          <div className="space-y-6">
            {/* Map Controls & Statistics */}
            <div className="bg-white rounded-xl shadow-lg p-4 border border-gray-100">
              <div className="flex flex-col space-y-4">
                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
                  <div>
                    <h3 className="text-lg font-semibold text-gray-900">Peta Real-time</h3>
                    <p className="text-sm text-gray-600">Pemantauan lokasi kendaraan secara real-time</p>
                  </div>
                  <div className="flex items-center space-x-4 text-sm">
                    <div className="flex items-center space-x-2">
                      <div className="w-3 h-3 bg-green-500 rounded-full"></div>
                      <span className="text-gray-600">Bergerak ({vehicles.filter(v => v.isMoving).length})</span>
                    </div>
                    <div className="flex items-center space-x-2">
                      <div className="w-3 h-3 bg-orange-500 rounded-full"></div>
                      <span className="text-gray-600">Berhenti ({vehicles.filter(v => !v.isMoving && v.currentZone?.type !== 'restricted').length})</span>
                    </div>
                    <div className="flex items-center space-x-2">
                      <div className="w-3 h-3 bg-red-500 rounded-full"></div>
                      <span className="text-gray-600">Zona Terlarang ({vehicles.filter(v => v.currentZone?.type === 'restricted').length})</span>
                    </div>
                  </div>
                </div>

                {/* Statistics Cards */}
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                  <div className="bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200">
                    <div className="flex items-center space-x-3">
                      <div className="p-2 bg-blue-500 rounded-lg">
                        <span className="text-lg text-white">📍</span>
                      </div>
                      <div>
                        <p className="text-sm font-medium text-blue-700">Total Kendaraan</p>
                        <p className="text-2xl font-bold text-blue-900">{vehicles.length}</p>
                      </div>
                    </div>
                  </div>
                  
                  <div className="bg-gradient-to-r from-green-50 to-green-100 rounded-lg p-4 border border-green-200">
                    <div className="flex items-center space-x-3">
                      <div className="p-2 bg-green-500 rounded-lg">
                        <span className="text-lg text-white">✅</span>
                      </div>
                      <div>
                        <p className="text-sm font-medium text-green-700">Aktif</p>
                        <p className="text-2xl font-bold text-green-900">
                          {vehicles.filter(v => v.isMoving).length}
                        </p>
                      </div>
                    </div>
                  </div>
                  
                  <div className="bg-gradient-to-r from-red-50 to-red-100 rounded-lg p-4 border border-red-200">
                    <div className="flex items-center space-x-3">
                      <div className="p-2 bg-red-500 rounded-lg">
                        <span className="text-lg text-white">⚠️</span>
                      </div>
                      <div>
                        <p className="text-sm font-medium text-red-700">Zona Terlarang</p>
                        <p className="text-2xl font-bold text-red-900">
                          {vehicles.filter(v => v.currentZone?.type === 'restricted').length}
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {/* Interactive Map */}
            <div className="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
              <div className="h-[600px] w-full">
                <RealtimeMap vehicles={vehicles} violations={violations} />
              </div>
            </div>

          </div>
        )}

        {activeTab === 'whatsapp' && (
          <div className="space-y-6">
            <WhatsAppStatus />
            
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <div className="card">
                <h3 className="text-lg font-semibold text-gray-900 mb-4">Fitur WhatsApp</h3>
                <div className="space-y-4">
                  <div className="flex items-start space-x-3">
                    <span className="text-2xl">🚨</span>
                    <div>
                      <h4 className="font-medium text-gray-900">Notifikasi Pelanggaran</h4>
                      <p className="text-sm text-gray-600">Otomatis mengirim notifikasi ke admin saat terjadi pelanggaran</p>
                    </div>
                  </div>
                  
                  <div className="flex items-start space-x-3">
                    <span className="text-2xl">📍</span>
                    <div>
                      <h4 className="font-medium text-gray-900">Update Lokasi</h4>
                      <p className="text-sm text-gray-600">Mengirim update lokasi kendaraan secara berkala</p>
                    </div>
                  </div>
                  
                  <div className="flex items-start space-x-3">
                    <span className="text-2xl">📱</span>
                    <div>
                      <h4 className="font-medium text-gray-900">Pesan Manual</h4>
                      <p className="text-sm text-gray-600">Mengirim pesan WhatsApp secara manual ke driver atau admin</p>
                    </div>
                  </div>
                </div>
              </div>
              
              <div className="card">
                <h3 className="text-lg font-semibold text-gray-900 mb-4">Cara Penggunaan</h3>
                <div className="space-y-3 text-sm text-gray-600">
                  <div className="flex items-start space-x-2">
                    <span className="bg-green-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-medium">1</span>
                    <p>Scan QR code yang muncul di terminal backend</p>
                  </div>
                  <div className="flex items-start space-x-2">
                    <span className="bg-green-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-medium">2</span>
                    <p>Tunggu status berubah menjadi "Terhubung"</p>
                  </div>
                  <div className="flex items-start space-x-2">
                    <span className="bg-green-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-medium">3</span>
                    <p>Notifikasi akan otomatis terkirim saat ada pelanggaran</p>
                  </div>
                  <div className="flex items-start space-x-2">
                    <span className="bg-green-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs font-medium">4</span>
                    <p>Gunakan tombol "Test Koneksi" untuk memverifikasi</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        )}

        {activeTab === 'chatbot' && (
          <div className="space-y-6">
            <ChatBotManager />
          </div>
        )}

        {activeTab === 'sopir' && (
          <div className="space-y-6">
            <SopirManager />
          </div>
        )}

        {activeTab === 'reports' && (
          <div className="space-y-6">
            <div className="card">
              <h3 className="text-lg font-semibold text-gray-900 mb-4">Violation Statistics</h3>
              <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div className="text-center p-4 bg-red-50 rounded-lg">
                  <p className="text-2xl font-bold text-red-600">
                    {violations.filter(v => v.severity === 'high').length}
                  </p>
                  <p className="text-sm text-red-600">High Severity</p>
                </div>
                <div className="text-center p-4 bg-yellow-50 rounded-lg">
                  <p className="text-2xl font-bold text-yellow-600">
                    {violations.filter(v => v.severity === 'medium').length}
                  </p>
                  <p className="text-sm text-yellow-600">Medium Severity</p>
                </div>
                <div className="text-center p-4 bg-green-50 rounded-lg">
                  <p className="text-2xl font-bold text-green-600">
                    {violations.filter(v => v.severity === 'low').length}
                  </p>
                  <p className="text-sm text-green-600">Low Severity</p>
                </div>
              </div>
            </div>

            <div className="card">
              <h3 className="text-lg font-semibold text-gray-900 mb-4">Heatmap Data</h3>
              <div className="h-64 bg-gray-100 rounded-lg flex items-center justify-center">
                <div className="text-center">
                  <span className="text-4xl mb-2 block">🔥</span>
                  <p className="text-gray-500">Violation heatmap visualization</p>
                </div>
              </div>
            </div>
          </div>
        )}
      </main>
      </div>
    </div>
    </>
  );
};

export default AdminDashboard;
