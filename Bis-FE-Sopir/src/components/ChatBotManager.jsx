import React, { useState, useEffect } from 'react';
import apiService from '../services/api.service';

const ChatBotManager = () => {
  const [chatbots, setChatbots] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [editingChatBot, setEditingChatBot] = useState(null);
  const [formData, setFormData] = useState({
    name: '',
    type: 'violation_alert',
    template: '',
    variables: {},
    isActive: true,
    priority: 'medium',
    triggerEvent: '',
    conditions: {},
    description: '',
  });
  const [testData, setTestData] = useState({});
  const [testResult, setTestResult] = useState(null);

  useEffect(() => {
    fetchChatBots();
  }, []);

  const fetchChatBots = async () => {
    try {
      const response = await apiService.getChatBots();
      if (response.success) {
        setChatbots(response.data);
      }
    } catch (error) {
      console.error('Failed to fetch chatbots:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      if (editingChatBot) {
        await apiService.updateChatBot(editingChatBot.id, formData);
      } else {
        await apiService.createChatBot(formData);
      }
      setShowModal(false);
      setEditingChatBot(null);
      setFormData({
        name: '',
        type: 'violation_alert',
        template: '',
        variables: {},
        isActive: true,
        priority: 'medium',
        triggerEvent: '',
        conditions: {},
        description: '',
      });
      fetchChatBots();
    } catch (error) {
      console.error('Failed to save chatbot:', error);
    }
  };

  const handleEdit = (chatbot) => {
    setEditingChatBot(chatbot);
    setFormData({
      name: chatbot.name,
      type: chatbot.type,
      template: chatbot.template,
      variables: chatbot.variables || {},
      isActive: chatbot.isActive,
      priority: chatbot.priority,
      triggerEvent: chatbot.triggerEvent || '',
      conditions: chatbot.conditions || {},
      description: chatbot.description || '',
    });
    setShowModal(true);
  };

  const handleDelete = async (id) => {
    if (window.confirm('Apakah Anda yakin ingin menghapus chatbot ini?')) {
      try {
        await apiService.deleteChatBot(id);
        fetchChatBots();
      } catch (error) {
        console.error('Failed to delete chatbot:', error);
      }
    }
  };

  const handleTestTemplate = async () => {
    if (!editingChatBot) return;
    
    try {
      const response = await apiService.testChatBotTemplate(editingChatBot.id, testData);
      if (response.success) {
        setTestResult(response.data.processedTemplate);
      }
    } catch (error) {
      console.error('Failed to test template:', error);
    }
  };

  const getTypeLabel = (type) => {
    const labels = {
      violation_alert: 'Alert Pelanggaran',
      location_update: 'Update Lokasi',
      status_notification: 'Notifikasi Status',
      emergency_alert: 'Alert Darurat',
      custom: 'Kustom',
    };
    return labels[type] || type;
  };

  const getPriorityColor = (priority) => {
    const colors = {
      low: 'bg-gray-100 text-gray-800',
      medium: 'bg-yellow-100 text-yellow-800',
      high: 'bg-orange-100 text-orange-800',
      urgent: 'bg-red-100 text-red-800',
    };
    return colors[priority] || 'bg-gray-100 text-gray-800';
  };

  const getStatusColor = (isActive) => {
    return isActive ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
  };

  if (loading) {
    return (
      <div className="flex justify-center items-center h-64">
        <div className="text-lg">Loading...</div>
      </div>
    );
  }

  return (
    <div className="space-y-6">
      {/* Header */}
      <div className="flex justify-between items-center">
        <h2 className="text-2xl font-bold text-gray-800">Manajemen ChatBot</h2>
        <button
          onClick={() => setShowModal(true)}
          className="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600"
        >
          + Tambah ChatBot
        </button>
      </div>

      {/* ChatBots List */}
      <div className="grid gap-4">
        {chatbots.map((chatbot) => (
          <div key={chatbot.id} className="bg-white rounded-lg shadow-md p-6">
            <div className="flex justify-between items-start mb-4">
              <div>
                <h3 className="text-lg font-semibold text-gray-800">{chatbot.name}</h3>
                <p className="text-sm text-gray-600">{chatbot.description}</p>
              </div>
              <div className="flex space-x-2">
                <span className={`px-2 py-1 rounded-full text-xs font-medium ${getTypeLabel(chatbot.type)}`}>
                  {getTypeLabel(chatbot.type)}
                </span>
                <span className={`px-2 py-1 rounded-full text-xs font-medium ${getPriorityColor(chatbot.priority)}`}>
                  {chatbot.priority}
                </span>
                <span className={`px-2 py-1 rounded-full text-xs font-medium ${getStatusColor(chatbot.isActive)}`}>
                  {chatbot.isActive ? 'Aktif' : 'Nonaktif'}
                </span>
              </div>
            </div>

            <div className="mb-4">
              <h4 className="text-sm font-medium text-gray-700 mb-2">Template:</h4>
              <div className="bg-gray-50 p-3 rounded-lg">
                <pre className="text-sm text-gray-800 whitespace-pre-wrap">{chatbot.template}</pre>
              </div>
            </div>

            <div className="flex justify-end space-x-2">
              <button
                onClick={() => handleEdit(chatbot)}
                className="px-3 py-1 text-sm bg-blue-500 text-white rounded hover:bg-blue-600"
              >
                Edit
              </button>
              <button
                onClick={() => handleDelete(chatbot.id)}
                className="px-3 py-1 text-sm bg-red-500 text-white rounded hover:bg-red-600"
              >
                Hapus
              </button>
            </div>
          </div>
        ))}
      </div>

      {/* Modal */}
      {showModal && (
        <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
          <div className="bg-white rounded-lg p-6 w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <h3 className="text-lg font-semibold mb-4">
              {editingChatBot ? 'Edit ChatBot' : 'Tambah ChatBot'}
            </h3>

            <form onSubmit={handleSubmit} className="space-y-4">
              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                  <input
                    type="text"
                    value={formData.name}
                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                    required
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                  <select
                    value={formData.type}
                    onChange={(e) => setFormData({ ...formData, type: e.target.value })}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                  >
                    <option value="violation_alert">Alert Pelanggaran</option>
                    <option value="location_update">Update Lokasi</option>
                    <option value="status_notification">Notifikasi Status</option>
                    <option value="emergency_alert">Alert Darurat</option>
                    <option value="custom">Kustom</option>
                  </select>
                </div>
              </div>

              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Template</label>
                <textarea
                  value={formData.template}
                  onChange={(e) => setFormData({ ...formData, template: e.target.value })}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                  rows={8}
                  placeholder="Gunakan {{variableName}} untuk placeholder..."
                  required
                />
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
                  <select
                    value={formData.priority}
                    onChange={(e) => setFormData({ ...formData, priority: e.target.value })}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                  >
                    <option value="low">Rendah</option>
                    <option value="medium">Sedang</option>
                    <option value="high">Tinggi</option>
                    <option value="urgent">Mendesak</option>
                  </select>
                </div>
                <div className="flex items-center">
                  <label className="flex items-center">
                    <input
                      type="checkbox"
                      checked={formData.isActive}
                      onChange={(e) => setFormData({ ...formData, isActive: e.target.checked })}
                      className="mr-2"
                    />
                    <span className="text-sm font-medium text-gray-700">Aktif</span>
                  </label>
                </div>
              </div>

              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <input
                  type="text"
                  value={formData.description}
                  onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                />
              </div>

              {/* Test Template Section */}
              {editingChatBot && (
                <div className="border-t pt-4">
                  <h4 className="text-sm font-medium text-gray-700 mb-2">Test Template</h4>
                  <div className="space-y-2">
                    <div>
                      <label className="block text-xs text-gray-600 mb-1">Test Data (JSON)</label>
                      <textarea
                        value={JSON.stringify(testData, null, 2)}
                        onChange={(e) => {
                          try {
                            setTestData(JSON.parse(e.target.value));
                          } catch (error) {
                            // Invalid JSON, ignore
                          }
                        }}
                        className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                        rows={4}
                        placeholder='{"driverId": "DRV001", "address": "Jakarta", "speed": 45}'
                      />
                    </div>
                    <button
                      type="button"
                      onClick={handleTestTemplate}
                      className="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600"
                    >
                      Test Template
                    </button>
                    {testResult && (
                      <div className="bg-gray-50 p-3 rounded-lg">
                        <h5 className="text-sm font-medium text-gray-700 mb-2">Hasil Test:</h5>
                        <pre className="text-sm text-gray-800 whitespace-pre-wrap">{testResult}</pre>
                      </div>
                    )}
                  </div>
                </div>
              )}

              <div className="flex justify-end space-x-2 pt-4">
                <button
                  type="button"
                  onClick={() => {
                    setShowModal(false);
                    setEditingChatBot(null);
                    setFormData({
                      name: '',
                      type: 'violation_alert',
                      template: '',
                      variables: {},
                      isActive: true,
                      priority: 'medium',
                      triggerEvent: '',
                      conditions: {},
                      description: '',
                    });
                  }}
                  className="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  className="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600"
                >
                  {editingChatBot ? 'Update' : 'Simpan'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default ChatBotManager;
