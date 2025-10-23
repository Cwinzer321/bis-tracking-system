import React from 'react';

const WhatsAppGuide = () => {
  return (
    <div className="min-h-screen bg-gradient-to-br from-green-50 via-white to-emerald-50 p-4">
      <div className="max-w-4xl mx-auto">
        {/* Header */}
        <div className="text-center mb-8">
          <div className="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
            <span className="text-3xl">📱</span>
          </div>
          <h1 className="text-3xl font-bold text-gray-900 mb-2">
            GPS Tracking via WhatsApp
          </h1>
          <p className="text-lg text-gray-600">
            Cara mudah kirim lokasi GPS tanpa install aplikasi
          </p>
        </div>

        {/* Main Content */}
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          {/* Left Column - Instructions */}
          <div className="space-y-6">
            {/* Step 1 */}
            <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
              <div className="flex items-start space-x-4">
                <div className="w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center font-bold text-sm">
                  1
                </div>
                <div>
                  <h3 className="text-lg font-semibold text-gray-900 mb-2">
                    Buka WhatsApp
                  </h3>
                  <p className="text-gray-600">
                    Buka aplikasi WhatsApp di HP Anda
                  </p>
                </div>
              </div>
            </div>

            {/* Step 2 */}
            <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
              <div className="flex items-start space-x-4">
                <div className="w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center font-bold text-sm">
                  2
                </div>
                <div>
                  <h3 className="text-lg font-semibold text-gray-900 mb-2">
                    Kirim Lokasi
                  </h3>
                  <div className="space-y-2 text-gray-600">
                    <p>• Tap tombol <span className="bg-gray-100 px-2 py-1 rounded">📎</span> (attachment)</p>
                    <p>• Pilih <span className="bg-green-100 text-green-800 px-2 py-1 rounded">"Lokasi"</span></p>
                    <p>• Pilih <span className="bg-green-100 text-green-800 px-2 py-1 rounded">"Lokasi saat ini"</span></p>
                    <p>• Tap <span className="bg-green-100 text-green-800 px-2 py-1 rounded">"Kirim"</span></p>
                  </div>
                </div>
              </div>
            </div>

            {/* Step 3 */}
            <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
              <div className="flex items-start space-x-4">
                <div className="w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center font-bold text-sm">
                  3
                </div>
                <div>
                  <h3 className="text-lg font-semibold text-gray-900 mb-2">
                    Konfirmasi Otomatis
                  </h3>
                  <p className="text-gray-600">
                    Bot akan membalas dengan konfirmasi bahwa lokasi berhasil dikirim ke admin
                  </p>
                </div>
              </div>
            </div>

            {/* Commands */}
            <div className="bg-blue-50 rounded-xl p-6 border border-blue-200">
              <h3 className="text-lg font-semibold text-blue-900 mb-4">
                💬 Perintah WhatsApp
              </h3>
              <div className="space-y-3">
                <div className="flex items-center space-x-3">
                  <span className="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                    status
                  </span>
                  <span className="text-blue-700">Lihat status sopir dan lokasi terakhir</span>
                </div>
                <div className="flex items-center space-x-3">
                  <span className="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                    help
                  </span>
                  <span className="text-blue-700">Tampilkan bantuan dan perintah</span>
                </div>
                <div className="flex items-center space-x-3">
                  <span className="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                    start
                  </span>
                  <span className="text-blue-700">Mulai tracking GPS</span>
                </div>
              </div>
            </div>
          </div>

          {/* Right Column - Visual Guide */}
          <div className="space-y-6">
            {/* WhatsApp Screenshot Mockup */}
            <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
              <h3 className="text-lg font-semibold text-gray-900 mb-4">
                📱 Tampilan WhatsApp
              </h3>
              <div className="bg-gray-100 rounded-lg p-4 space-y-3">
                {/* Chat Header */}
                <div className="bg-green-500 text-white p-3 rounded-t-lg">
                  <div className="flex items-center space-x-3">
                    <div className="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                      <span className="text-green-500 text-sm">🤖</span>
                    </div>
                    <div>
                      <p className="font-semibold">GPS Tracking Bot</p>
                      <p className="text-xs text-green-100">online</p>
                    </div>
                  </div>
                </div>

                {/* Chat Messages */}
                <div className="space-y-2">
                  <div className="bg-green-100 p-3 rounded-lg ml-8">
                    <p className="text-sm">Selamat datang! Kirim lokasi untuk mulai tracking GPS.</p>
                  </div>
                  
                  <div className="bg-blue-100 p-3 rounded-lg mr-8">
                    <p className="text-sm">📍 Lokasi berhasil dikirim!</p>
                    <p className="text-xs text-gray-600 mt-1">Koordinat: -6.200000, 106.816666</p>
                  </div>
                  
                  <div className="bg-green-100 p-3 rounded-lg ml-8">
                    <p className="text-sm">✅ Data GPS terkirim ke admin dashboard</p>
                  </div>
                </div>

                {/* Input Area */}
                <div className="flex items-center space-x-2 bg-white p-2 rounded-lg">
                  <button className="text-gray-500">😊</button>
                  <input 
                    type="text" 
                    placeholder="Ketik pesan..." 
                    className="flex-1 text-sm outline-none"
                    disabled
                  />
                  <button className="text-gray-500">📎</button>
                  <button className="bg-green-500 text-white px-3 py-1 rounded text-sm">Kirim</button>
                </div>
              </div>
            </div>

            {/* Benefits */}
            <div className="bg-green-50 rounded-xl p-6 border border-green-200">
              <h3 className="text-lg font-semibold text-green-900 mb-4">
                ✅ Keuntungan WhatsApp
              </h3>
              <ul className="space-y-2 text-green-800">
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>Tidak perlu install aplikasi</span>
                </li>
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>Semua orang sudah punya WhatsApp</span>
                </li>
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>Kirim lokasi hanya 1 tap</span>
                </li>
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>Notifikasi otomatis</span>
                </li>
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>Bisa kirim pesan teks juga</span>
                </li>
                <li className="flex items-center space-x-2">
                  <span className="text-green-500">✓</span>
                  <span>Data langsung ke admin</span>
                </li>
              </ul>
            </div>

            {/* Setup Instructions */}
            <div className="bg-yellow-50 rounded-xl p-6 border border-yellow-200">
              <h3 className="text-lg font-semibold text-yellow-900 mb-4">
                ⚙️ Setup untuk Admin
              </h3>
              <div className="space-y-2 text-yellow-800 text-sm">
                <p>1. Daftarkan nomor HP sopir di database</p>
                <p>2. Setup WhatsApp Business API</p>
                <p>3. Konfigurasi webhook endpoint</p>
                <p>4. Test dengan kirim lokasi</p>
                <p>5. Admin bisa lihat di dashboard real-time</p>
              </div>
            </div>
          </div>
        </div>

        {/* Footer */}
        <div className="mt-12 text-center">
          <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200">
            <h3 className="text-lg font-semibold text-gray-900 mb-2">
              🚀 Siap Mulai?
            </h3>
            <p className="text-gray-600 mb-4">
              Hubungi admin untuk mendapatkan nomor WhatsApp bot dan mulai kirim lokasi GPS!
            </p>
            <div className="flex justify-center space-x-4">
              <button 
                onClick={() => window.location.href = '/admin'}
                className="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"
              >
                Lihat Dashboard Admin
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

export default WhatsAppGuide;
