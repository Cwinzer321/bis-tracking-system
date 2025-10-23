import React from 'react';

const PWAGuide = () => {
  return (
    <div className="min-h-screen bg-gradient-to-br from-green-50 via-white to-emerald-50 p-4">
      <div className="max-w-4xl mx-auto">
        {/* Header */}
        <div className="text-center mb-8">
          <div className="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
            <span className="text-3xl">📱</span>
          </div>
          <h1 className="text-3xl font-bold text-gray-900 mb-2">
            PWA GPS Tracking
          </h1>
          <p className="text-lg text-gray-600">
            Install aplikasi GPS tracking di HP tanpa app store
          </p>
        </div>

        {/* Main Content */}
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          {/* Left Column - Instructions */}
          <div className="space-y-6">
            {/* What is PWA */}
            <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
              <h3 className="text-lg font-semibold text-gray-900 mb-3">
                🤔 Apa itu PWA?
              </h3>
              <p className="text-gray-600 text-sm">
                PWA (Progressive Web App) adalah aplikasi web yang bisa diinstall seperti aplikasi native. 
                Tidak perlu download dari app store, langsung install dari browser!
              </p>
            </div>

            {/* Step 1 - Chrome */}
            <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
              <div className="flex items-start space-x-4">
                <div className="w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center font-bold text-sm">
                  1
                </div>
                <div>
                  <h3 className="text-lg font-semibold text-gray-900 mb-2">
                    Buka di Chrome
                  </h3>
                  <p className="text-gray-600 text-sm mb-3">
                    Buka website GPS tracking di browser Chrome di HP Anda
                  </p>
                  <div className="bg-gray-100 rounded-lg p-3 text-sm">
                    <p className="font-mono">https://your-domain.com/sopir</p>
                  </div>
                </div>
              </div>
            </div>

            {/* Step 2 - Install */}
            <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
              <div className="flex items-start space-x-4">
                <div className="w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center font-bold text-sm">
                  2
                </div>
                <div>
                  <h3 className="text-lg font-semibold text-gray-900 mb-2">
                    Install Aplikasi
                  </h3>
                  <div className="space-y-2 text-sm text-gray-600">
                    <p>• Tap tombol <span className="bg-gray-100 px-2 py-1 rounded">⋮</span> (tiga titik) di kanan atas</p>
                    <p>• Pilih <span className="bg-green-100 text-green-800 px-2 py-1 rounded">"Add to Home screen"</span></p>
                    <p>• Atau lihat banner install di bawah halaman</p>
                    <p>• Tap <span className="bg-green-100 text-green-800 px-2 py-1 rounded">"Install"</span></p>
                  </div>
                </div>
              </div>
            </div>

            {/* Step 3 - Use */}
            <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
              <div className="flex items-start space-x-4">
                <div className="w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center font-bold text-sm">
                  3
                </div>
                <div>
                  <h3 className="text-lg font-semibold text-gray-900 mb-2">
                    Mulai GPS Tracking
                  </h3>
                  <p className="text-gray-600 text-sm">
                    Aplikasi akan muncul di home screen HP. Buka dan mulai GPS tracking!
                  </p>
                </div>
              </div>
            </div>

            {/* Benefits */}
            <div className="bg-green-50 rounded-xl p-6 border border-green-200">
              <h3 className="text-lg font-semibold text-green-900 mb-4">
                ✅ Keuntungan PWA
              </h3>
              <ul className="space-y-2 text-green-800 text-sm">
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>Tidak perlu app store</span>
                </li>
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>Update otomatis</span>
                </li>
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>Bisa offline</span>
                </li>
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>Notifikasi push</span>
                </li>
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>GPS tracking stabil</span>
                </li>
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>Ukuran kecil</span>
                </li>
              </ul>
            </div>
          </div>

          {/* Right Column - Visual Guide */}
          <div className="space-y-6">
            {/* Screenshot Mockup */}
            <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
              <h3 className="text-lg font-semibold text-gray-900 mb-4">
                📱 Tampilan Aplikasi
              </h3>
              <div className="bg-gray-100 rounded-lg p-4">
                <div className="bg-white rounded-lg p-4 space-y-3">
                  {/* Header */}
                  <div className="flex items-center justify-between">
                    <div>
                      <h4 className="font-semibold text-gray-900">🚌 GPS Tracking</h4>
                      <p className="text-sm text-gray-600">Sopir: John Doe</p>
                      <div className="flex items-center space-x-2 mt-1">
                        <div className="w-2 h-2 bg-green-500 rounded-full"></div>
                        <span className="text-xs text-gray-500">Online</span>
                      </div>
                    </div>
                    <button className="text-red-600 text-sm">Keluar</button>
                  </div>

                  {/* Status Card */}
                  <div className="bg-green-100 rounded-lg p-4 text-center">
                    <div className="w-12 h-12 bg-green-500 rounded-full mx-auto mb-2 flex items-center justify-center">
                      <span className="text-white text-xl">🟢</span>
                    </div>
                    <h5 className="font-semibold text-gray-900">Sedang Tracking</h5>
                    <p className="text-sm text-gray-600">Lokasi dikirim setiap 10 detik</p>
                  </div>

                  {/* GPS Data */}
                  <div className="space-y-2 text-sm">
                    <div className="flex justify-between">
                      <span className="text-gray-600">Latitude:</span>
                      <span className="font-mono">-6.200000</span>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-gray-600">Longitude:</span>
                      <span className="font-mono">106.816666</span>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-gray-600">Kecepatan:</span>
                      <span className="font-semibold text-blue-600">45.5 km/h</span>
                    </div>
                  </div>

                  {/* Buttons */}
                  <div className="flex space-x-2">
                    <button className="flex-1 bg-green-600 text-white py-2 rounded-lg text-sm">
                      🚀 Mulai Tracking
                    </button>
                    <button className="flex-1 bg-red-600 text-white py-2 rounded-lg text-sm">
                      ⏹️ Berhenti
                    </button>
                  </div>
                </div>
              </div>
            </div>

            {/* Browser Support */}
            <div className="bg-blue-50 rounded-xl p-6 border border-blue-200">
              <h3 className="text-lg font-semibold text-blue-900 mb-4">
                🌐 Browser Support
              </h3>
              <div className="space-y-3">
                <div className="flex items-center justify-between">
                  <span className="text-blue-800">Chrome (Android)</span>
                  <span className="text-green-600 font-semibold">✓ Full Support</span>
                </div>
                <div className="flex items-center justify-between">
                  <span className="text-blue-800">Safari (iOS)</span>
                  <span className="text-green-600 font-semibold">✓ Full Support</span>
                </div>
                <div className="flex items-center justify-between">
                  <span className="text-blue-800">Firefox</span>
                  <span className="text-green-600 font-semibold">✓ Full Support</span>
                </div>
                <div className="flex items-center justify-between">
                  <span className="text-blue-800">Edge</span>
                  <span className="text-green-600 font-semibold">✓ Full Support</span>
                </div>
              </div>
            </div>

            {/* Troubleshooting */}
            <div className="bg-yellow-50 rounded-xl p-6 border border-yellow-200">
              <h3 className="text-lg font-semibold text-yellow-900 mb-4">
                🔧 Troubleshooting
              </h3>
              <div className="space-y-2 text-yellow-800 text-sm">
                <p><strong>Banner install tidak muncul?</strong></p>
                <p>• Pastikan menggunakan Chrome</p>
                <p>• Refresh halaman</p>
                <p>• Cek koneksi internet</p>
                <br />
                <p><strong>GPS tidak bekerja?</strong></p>
                <p>• Izinkan akses lokasi di browser</p>
                <p>• Pastikan GPS HP aktif</p>
                <p>• Coba di luar ruangan</p>
              </div>
            </div>
          </div>
        </div>

        {/* Footer */}
        <div className="mt-12 text-center">
          <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
            <h3 className="text-lg font-semibold text-gray-900 mb-2">
              🚀 Siap Install PWA?
            </h3>
            <p className="text-gray-600 mb-4">
              Buka halaman sopir dan install aplikasi GPS tracking di HP Anda!
            </p>
            <div className="flex justify-center space-x-4">
              <button 
                onClick={() => window.location.href = '/sopir'}
                className="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"
              >
                Buka Halaman Sopir
              </button>
              <button 
                onClick={() => window.location.href = '/'}
                className="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700"
              >
                Kembali ke Menu
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default PWAGuide;
