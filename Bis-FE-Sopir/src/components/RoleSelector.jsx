import React, { useState } from 'react';
import LoginScreen from './LoginScreen';

const RoleSelector = ({ onRoleSelect, onBackToLanding }) => {
  const [showLogin, setShowLogin] = useState(false);
  const [selectedRole, setSelectedRole] = useState(null);

  const handleRoleClick = (role) => {
    setSelectedRole(role);
    setShowLogin(true);
  };

  const handleLogin = (userData, token) => {
    onRoleSelect(userData.role);
  };

  if (showLogin) {
    return <LoginScreen onLogin={handleLogin} onBack={() => setShowLogin(false)} />;
  }

  return (
    <div className="min-h-screen bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 flex items-center justify-center px-4 sm:px-6 lg:px-8">
      <div className="max-w-4xl w-full">
        {/* Back Button */}
        {onBackToLanding && (
          <div className="flex justify-start mb-6">
            <button
              onClick={onBackToLanding}
              className="flex items-center text-blue-200 hover:text-white transition-colors duration-200"
            >
              <svg className="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" />
              </svg>
              Kembali ke Landing Page
            </button>
          </div>
        )}
        
        <div className="text-center mb-12">
          <div className="mx-auto h-24 w-24 bg-white rounded-full flex items-center justify-center mb-6">
            <svg className="h-14 w-14 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
            </svg>
          </div>
          <h1 className="text-4xl font-extrabold text-white mb-4">
            Sistem Tracking Bus
          </h1>
          <p className="text-xl text-blue-200">
            Real-time Bus Tracking System
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {/* Admin Card */}
          <div 
            onClick={() => handleRoleClick('admin')}
            className="bg-white rounded-2xl p-8 shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-transparent hover:border-green-300"
          >
            <div className="text-center">
              <div className="w-20 h-20 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <span className="text-3xl">👨‍💼</span>
              </div>
              
              <h2 className="text-2xl font-bold text-gray-900 mb-4">
                Administrator
              </h2>
              
              <p className="text-gray-600 mb-6">
                Login ke dashboard admin untuk pantau semua kendaraan secara real-time, kelola data sopir, dan lihat laporan pelanggaran.
              </p>
              
              <div className="space-y-3 text-sm text-gray-500">
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-green-500 rounded-full mr-3"></span>
                  <span>Live GPS Tracking</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-green-500 rounded-full mr-3"></span>
                  <span>Manajemen Sopir</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-green-500 rounded-full mr-3"></span>
                  <span>Laporan Pelanggaran</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-green-500 rounded-full mr-3"></span>
                  <span>WhatsApp Integration</span>
                </div>
              </div>
              
              <div className="mt-6">
                <span className="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                  Login sebagai Admin
                </span>
              </div>
            </div>
          </div>

          {/* Sopir Card */}
          <div 
            onClick={() => handleRoleClick('sopir')}
            className="bg-white rounded-2xl p-8 shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-transparent hover:border-blue-300"
          >
            <div className="text-center">
              <div className="w-20 h-20 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <span className="text-3xl">🚌</span>
              </div>
              
              <h2 className="text-2xl font-bold text-gray-900 mb-4">
                Sopir GPS Tracking
              </h2>
              
              <p className="text-gray-600 mb-6">
                Login sebagai sopir untuk kirim lokasi GPS secara otomatis ke admin, pantau status kendaraan, dan terima notifikasi.
              </p>
              
              <div className="space-y-3 text-sm text-gray-500">
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-blue-500 rounded-full mr-3"></span>
                  <span>GPS Auto Tracking</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-blue-500 rounded-full mr-3"></span>
                  <span>Status Kendaraan</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-blue-500 rounded-full mr-3"></span>
                  <span>Notifikasi Real-time</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-blue-500 rounded-full mr-3"></span>
                  <span>Install sebagai App</span>
                </div>
              </div>
              
              <div className="mt-6">
                <span className="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                  Login sebagai Sopir
                </span>
              </div>
            </div>
          </div>

          {/* PWA Card */}
          <div 
            onClick={() => onRoleSelect('pwa')}
            className="bg-white rounded-2xl p-8 shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-transparent hover:border-purple-300"
          >
            <div className="text-center">
              <div className="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <span className="text-3xl">📱</span>
              </div>
              
              <h2 className="text-2xl font-bold text-gray-900 mb-4">
                PWA GPS App
              </h2>
              
              <p className="text-gray-600 mb-6">
                Install aplikasi GPS tracking di HP tanpa app store. Seperti aplikasi native!
              </p>
              
              <div className="space-y-3 text-sm text-gray-500">
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-purple-500 rounded-full mr-3"></span>
                  <span>Install dari browser</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-purple-500 rounded-full mr-3"></span>
                  <span>GPS tracking otomatis</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-purple-500 rounded-full mr-3"></span>
                  <span>Bisa offline</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-purple-500 rounded-full mr-3"></span>
                  <span>Update otomatis</span>
                </div>
              </div>
              
              <div className="mt-6">
                <span className="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-800 text-sm font-medium rounded-full">
                  Klik untuk lihat panduan
                </span>
              </div>
            </div>
          </div>

          {/* WhatsApp Card */}
          <div 
            onClick={() => onRoleSelect('whatsapp')}
            className="bg-white rounded-2xl p-8 shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-300 cursor-pointer border-2 border-transparent hover:border-green-300"
          >
            <div className="text-center">
              <div className="w-20 h-20 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <span className="text-3xl">💬</span>
              </div>
              
              <h2 className="text-2xl font-bold text-gray-900 mb-4">
                WhatsApp GPS
              </h2>
              
              <p className="text-gray-600 mb-6">
                Kirim lokasi GPS via WhatsApp tanpa install aplikasi. Paling mudah dan praktis!
              </p>
              
              <div className="space-y-3 text-sm text-gray-500">
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-green-500 rounded-full mr-3"></span>
                  <span>Tidak perlu install app</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-green-500 rounded-full mr-3"></span>
                  <span>Kirim lokasi 1 tap</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-green-500 rounded-full mr-3"></span>
                  <span>Notifikasi otomatis</span>
                </div>
                <div className="flex items-center">
                  <span className="w-2 h-2 bg-green-500 rounded-full mr-3"></span>
                  <span>Semua HP support</span>
                </div>
              </div>
              
              <div className="mt-6">
                <span className="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                  Klik untuk lihat panduan
                </span>
              </div>
            </div>
          </div>
        </div>

        {/* Demo Account Info */}
        <div className="mt-12 bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
          <h3 className="text-lg font-semibold text-white mb-4 text-center">
            🔐 Demo Account
          </h3>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div className="bg-white/10 rounded-lg p-4">
              <p className="font-medium text-white mb-2">Admin Account:</p>
              <p className="text-blue-200 font-mono">admin@sistem-tracking-bus.com</p>
              <p className="text-blue-200 font-mono">admin123</p>
            </div>
            <div className="bg-white/10 rounded-lg p-4">
              <p className="font-medium text-white mb-2">Sopir Account:</p>
              <p className="text-blue-200 font-mono">sopir@sistem-tracking-bus.com</p>
              <p className="text-blue-200 font-mono">sopir123</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default RoleSelector;
