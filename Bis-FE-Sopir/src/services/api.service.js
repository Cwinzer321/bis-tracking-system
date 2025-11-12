import { API_BASE_URL as CONFIG_API_BASE_URL } from '../config/api';

const API_BASE_URL = CONFIG_API_BASE_URL;

class ApiService {
  constructor() {
    this.baseURL = API_BASE_URL;
  }

  async request(endpoint, options = {}) {
    const url = `${this.baseURL}${endpoint}`;
    const config = {
      headers: {
        "Content-Type": "application/json",
        ...options.headers,
      },
      ...options,
    };

    try {
      const response = await fetch(url, config);

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      return await response.json();
    } catch (error) {
      console.error("API request failed:", error);
      throw error;
    }
  }

  // Location API methods
  async getLocations() {
    return this.request("/locations");
  }

  async getLocation(id) {
    return this.request(`/locations/${id}`);
  }

  async createLocation(locationData) {
    return this.request("/locations", {
      method: "POST",
      body: JSON.stringify(locationData),
    });
  }

  async updateLocation(id, locationData) {
    return this.request(`/locations/${id}`, {
      method: "PATCH",
      body: JSON.stringify(locationData),
    });
  }

  async deleteLocation(id) {
    return this.request(`/locations/${id}`, {
      method: "DELETE",
    });
  }

  async getNearbyLocations(lat, lng, radius = 10) {
    return this.request(
      `/locations/nearby?lat=${lat}&lng=${lng}&radius=${radius}`
    );
  }

  // Health check
  async healthCheck() {
    return this.request("/health");
  }

  // WhatsApp API methods
  async getWhatsAppStatus() {
    return this.request("/whatsapp/qr-code");
  }

  async testWhatsAppConnection() {
    return this.request("/whatsapp/send-message", {
      method: "POST",
      body: JSON.stringify({
        sopir_id: 1,
        message: "Test connection from frontend"
      }),
    });
  }

  async sendWhatsAppMessage(phoneNumber, message) {
    return this.request("/whatsapp/send-message", {
      method: "POST",
      body: JSON.stringify({ phoneNumber, message }),
    });
  }

  async sendWhatsAppLocationUpdate(phoneNumber, location) {
    return this.request("/whatsapp/send-location-update", {
      method: "POST",
      body: JSON.stringify({ phoneNumber, location }),
    });
  }

  async sendWhatsAppViolationAlert(phoneNumber, violation) {
    return this.request("/whatsapp/send-violation-alert", {
      method: "POST",
      body: JSON.stringify({ phoneNumber, violation }),
    });
  }

  // ChatBot API methods
  async getChatBots() {
    return this.request("/chatbot");
  }

  async getChatBotById(id) {
    return this.request(`/chatbot/${id}`);
  }

  async getChatBotsByType(type) {
    return this.request(`/chatbot/type/${type}`);
  }

  async createChatBot(chatbotData) {
    return this.request("/chatbot", {
      method: "POST",
      body: JSON.stringify(chatbotData),
    });
  }

  async updateChatBot(id, chatbotData) {
    return this.request(`/chatbot/${id}`, {
      method: "PUT",
      body: JSON.stringify(chatbotData),
    });
  }

  async deleteChatBot(id) {
    return this.request(`/chatbot/${id}`, {
      method: "DELETE",
    });
  }

  async sendChatBotMessage(phoneNumber, chatbotId, data) {
    return this.request("/chatbot/send-message", {
      method: "POST",
      body: JSON.stringify({ phoneNumber, chatbotId, data }),
    });
  }

  async sendChatBotMessageByType(phoneNumber, type, data) {
    return this.request("/chatbot/send-by-type", {
      method: "POST",
      body: JSON.stringify({ phoneNumber, type, data }),
    });
  }

  async testChatBotTemplate(chatbotId, testData) {
    return this.request("/chatbot/test-template", {
      method: "POST",
      body: JSON.stringify({ chatbotId, testData }),
    });
  }

  async sendChatBotViolationAlert(phoneNumber, violation) {
    return this.request("/chatbot/send-violation-alert", {
      method: "POST",
      body: JSON.stringify({ phoneNumber, violation }),
    });
  }

  async sendChatBotLocationUpdate(phoneNumber, location) {
    return this.request("/chatbot/send-location-update", {
      method: "POST",
      body: JSON.stringify({ phoneNumber, location }),
    });
  }

  async sendChatBotStatusNotification(phoneNumber, status) {
    return this.request("/chatbot/send-status-notification", {
      method: "POST",
      body: JSON.stringify({ phoneNumber, status }),
    });
  }

  // Sopir API methods
  async getSopir() {
    return this.request("/sopir");
  }

  async getSopirById(id) {
    return this.request(`/sopir/${id}`);
  }

  async getActiveSopir() {
    return this.request("/sopir/active");
  }

  async getOnlineSopir() {
    return this.request("/sopir/online");
  }

  async getSopirStatistics() {
    return this.request("/sopir/statistics");
  }

  async getTopPerformers(limit = 10) {
    return this.request(`/sopir/top-performers?limit=${limit}`);
  }

  async getSopirWithMostViolations(limit = 10) {
    return this.request(`/sopir/most-violations?limit=${limit}`);
  }

  async searchSopir(query) {
    return this.request(`/sopir/search?q=${encodeURIComponent(query)}`);
  }

  async getSopirByShift(shift) {
    return this.request(`/sopir/shift/${shift}`);
  }

  async getSopirByStatus(status) {
    return this.request(`/sopir/status/${status}`);
  }

  async getSopirPerformance(id) {
    return this.request(`/sopir/${id}/performance`);
  }

  async createSopir(sopirData) {
    return this.request("/sopir", {
      method: "POST",
      body: JSON.stringify(sopirData),
    });
  }

  async updateSopir(id, sopirData) {
    return this.request(`/sopir/${id}`, {
      method: "PUT",
      body: JSON.stringify(sopirData),
    });
  }

  async updateSopirPerformance(id, performanceData) {
    return this.request(`/sopir/${id}/performance`, {
      method: "PUT",
      body: JSON.stringify(performanceData),
    });
  }

  async updateSopirStatus(statusData) {
    return this.request("/sopir/status", {
      method: "PUT",
      body: JSON.stringify(statusData),
    });
  }

  async updateSopirLocation(locationData) {
    return this.request("/sopir/location", {
      method: "PUT",
      body: JSON.stringify(locationData),
    });
  }

  async deleteSopir(id) {
    return this.request(`/sopir/${id}`, {
      method: "DELETE",
    });
  }

  // Bus API methods
  async getBuses() {
    return this.request("/bus");
  }

  async getBusById(id) {
    return this.request(`/bus/${id}`);
  }

  async getActiveBuses() {
    return this.request("/bus/active/list");
  }

  async getBusLocation(id) {
    return this.request(`/bus/${id}/location`);
  }

  async getBusTrackingHistory(id, startDate, endDate) {
    const params = new URLSearchParams();
    if (startDate) params.append('start_date', startDate);
    if (endDate) params.append('end_date', endDate);
    return this.request(`/bus/${id}/tracking-history?${params}`);
  }

  // Tracking API methods
  async getTrackingData() {
    return this.request("/tracking");
  }

  async getActiveBusesTracking() {
    return this.request("/tracking/active-buses");
  }

  async getTrackingStatistics() {
    return this.request("/tracking/statistics");
  }

  async getNearbyBuses(latitude, longitude, radius = 5) {
    return this.request(`/tracking/nearby?latitude=${latitude}&longitude=${longitude}&radius=${radius}`);
  }

  // Violations API methods
  async getViolations() {
    return this.request("/violations");
  }

  async getViolationById(id) {
    return this.request(`/violations/${id}`);
  }

  async getViolationStatistics() {
    return this.request("/violations/statistics/overview");
  }

  async verifyViolation(id) {
    return this.request(`/violations/${id}/verify`, {
      method: "POST",
    });
  }

  async rejectViolation(id) {
    return this.request(`/violations/${id}/reject`, {
      method: "POST",
    });
  }

  // Statistics API methods
  async getDashboardStatistics() {
    return this.request("/statistics/dashboard");
  }

  async getBusStatistics() {
    return this.request("/statistics/buses");
  }

  async getDriverStatistics() {
    return this.request("/statistics/drivers");
  }

  // Stop Reasons API methods
  async getStopReasons() {
    return this.request("/stop-reasons");
  }

  async getStopReasonsForWhatsApp() {
    return this.request("/whatsapp/stop-reasons");
  }

  // Routes API methods
  async getRoutes() {
    return this.request("/routes");
  }

  async getRouteById(id) {
    return this.request(`/routes/${id}`);
  }

  // Bus Stops API methods
  async getBusStops() {
    return this.request("/bus-stops");
  }

  async getBusStopById(id) {
    return this.request(`/bus-stops/${id}`);
  }

  // Restricted Zones API methods
  async getRestrictedZones() {
    return this.request("/restricted-zones");
  }

  async getRestrictedZoneById(id) {
    return this.request(`/restricted-zones/${id}`);
  }
}

export default new ApiService();
