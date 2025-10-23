import React, { useState, useEffect } from 'react';
import apiService from '../services/api.service';

const WhatsAppStatus = () => {
  const [status, setStatus] = useState({
    isReady: false,
    isConnecting: false,
    status: 'disconnected'
  });
  const [loading, setLoading] = useState(true);
  const [testResult, setTestResult] = useState(null);

  useEffect(() => {
    fetchStatus();
    // Poll status every 30 seconds
    const interval = setInterval(fetchStatus, 30000);
    return () => clearInterval(interval);
  }, []);

  const fetchStatus = async () => {
    try {
      const response = await apiService.getWhatsAppStatus();
      if (response.success) {
        setStatus(response.data);
      }
    } catch (error) {
      console.error('Failed to fetch WhatsApp status:', error);
    } finally {
      setLoading(false);
    }
  };

  const testConnection = async () => {
    setLoading(true);
    try {
      const response = await apiService.testWhatsAppConnection();
      setTestResult(response);
    } catch (error) {
      setTestResult({
        success: false,
        message: 'Failed to test connection',
        error: error.message
      });
    } finally {
      setLoading(false);
    }
  };

  const getStatusColor = () => {
    switch (status.status) {
      case 'connected':
        return 'text-green-600 bg-green-100';
      case 'connecting':
        return 'text-yellow-600 bg-yellow-100';
      case 'disconnected':
        return 'text-red-600 bg-red-100';
      default:
        return 'text-gray-600 bg-gray-100';
    }
  };

  const getStatusIcon = () => {
    switch (status.status) {
      case 'connected':
        return '✅';
      case 'connecting':
        return '⏳';
      case 'disconnected':
        return '❌';
      default:
        return '❓';
    }
  };

  const getStatusText = () => {
    switch (status.status) {
      case 'connected':
        return 'Terhubung';
      case 'connecting':
        return 'Menghubungkan...';
      case 'disconnected':
        return 'Terputus';
      default:
        return 'Tidak Diketahui';
    }
  };

  return (
    <div className="bg-white rounded-lg shadow-md p-6">
      <div className="flex items-center justify-between mb-4">
        <h3 className="text-lg font-semibold text-gray-800 flex items-center">
          <span className="mr-2">📱</span>
          Status WhatsApp
        </h3>
        <button
          onClick={fetchStatus}
          disabled={loading}
          className="px-3 py-1 text-sm bg-blue-500 text-white rounded hover:bg-blue-600 disabled:opacity-50"
        >
          {loading ? 'Loading...' : 'Refresh'}
        </button>
      </div>

      <div className="space-y-4">
        {/* Status Display */}
        <div className="flex items-center space-x-3">
          <span className="text-2xl">{getStatusIcon()}</span>
          <div>
            <div className={`inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${getStatusColor()}`}>
              {getStatusText()}
            </div>
            <p className="text-sm text-gray-600 mt-1">
              {status.status === 'connected' 
                ? 'WhatsApp siap mengirim notifikasi'
                : status.status === 'connecting'
                ? 'Menunggu scan QR code...'
                : 'WhatsApp tidak terhubung'
              }
            </p>
          </div>
        </div>

        {/* Connection Instructions */}
        {status.status === 'disconnected' && (
          <div className="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <h4 className="font-medium text-yellow-800 mb-2">Cara Menghubungkan WhatsApp:</h4>
            <ol className="text-sm text-yellow-700 space-y-1 list-decimal list-inside">
              <li>Restart server backend</li>
              <li>Lihat terminal untuk QR code</li>
              <li>Scan QR code dengan WhatsApp mobile</li>
              <li>Tunggu status berubah menjadi "Terhubung"</li>
            </ol>
          </div>
        )}

        {/* Test Connection */}
        <div className="border-t pt-4">
          <button
            onClick={testConnection}
            disabled={loading || status.status !== 'connected'}
            className="w-full px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {loading ? 'Testing...' : 'Test Koneksi'}
          </button>
          
          {testResult && (
            <div className={`mt-3 p-3 rounded-lg ${
              testResult.success 
                ? 'bg-green-50 text-green-800 border border-green-200' 
                : 'bg-red-50 text-red-800 border border-red-200'
            }`}>
              <p className="text-sm font-medium">
                {testResult.success ? '✅' : '❌'} {testResult.message}
              </p>
              {testResult.error && (
                <p className="text-xs mt-1 opacity-75">{testResult.error}</p>
              )}
            </div>
          )}
        </div>

        {/* Admin Numbers Info */}
        <div className="bg-blue-50 border border-blue-200 rounded-lg p-4">
          <h4 className="font-medium text-blue-800 mb-2">Nomor Admin untuk Notifikasi:</h4>
          <p className="text-sm text-blue-700">
            Edit file <code className="bg-blue-100 px-1 rounded">notifications.gateway.ts</code> 
            untuk mengubah nomor admin yang akan menerima notifikasi pelanggaran.
          </p>
        </div>
      </div>
    </div>
  );
};

export default WhatsAppStatus;
