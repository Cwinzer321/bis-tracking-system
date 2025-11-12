import { API_BASE_URL } from '../config/api';

class GpsTrackingService {
  constructor() {
    this.baseURL = API_BASE_URL;
    this.token = localStorage.getItem('token');
  }

  // Headers untuk request
  getHeaders() {
    return {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${this.token}`,
    };
  }

  // Mengambil semua data tracking
  async getAllTracking() {
    try {
      const response = await fetch(`${this.baseURL}/tracking/`, {
        method: 'GET',
        headers: this.getHeaders(),
      });

      const data = await response.json();
      
      if (data.success) {
        return data.data;
      } else {
        throw new Error(data.message || 'Gagal mengambil data tracking');
      }
    } catch (error) {
      console.error('Error fetching tracking data:', error);
      throw error;
    }
  }

  // Mengambil data kendaraan aktif
  async getActiveBuses() {
    try {
      const response = await fetch(`${this.baseURL}/tracking/active-buses`, {
        method: 'GET',
        headers: this.getHeaders(),
      });

      const data = await response.json();
      
      if (data.success) {
        return data.data;
      } else {
        throw new Error(data.message || 'Gagal mengambil data kendaraan aktif');
      }
    } catch (error) {
      console.error('Error fetching active buses:', error);
      throw error;
    }
  }

  // Mengambil statistik tracking
  async getTrackingStatistics() {
    try {
      const response = await fetch(`${this.baseURL}/tracking/statistics`, {
        method: 'GET',
        headers: this.getHeaders(),
      });

      const data = await response.json();
      
      if (data.success) {
        return data.data;
      } else {
        throw new Error(data.message || 'Gagal mengambil statistik tracking');
      }
    } catch (error) {
      console.error('Error fetching tracking statistics:', error);
      throw error;
    }
  }

  // Mengambil data kendaraan di sekitar lokasi tertentu
  async getNearbyVehicles(latitude, longitude, radius = 1000) {
    try {
      const response = await fetch(
        `${this.baseURL}/tracking/nearby?lat=${latitude}&lng=${longitude}&radius=${radius}`,
        {
          method: 'GET',
          headers: this.getHeaders(),
        }
      );

      const data = await response.json();
      
      if (data.success) {
        return data.data;
      } else {
        throw new Error(data.message || 'Gagal mengambil data kendaraan terdekat');
      }
    } catch (error) {
      console.error('Error fetching nearby vehicles:', error);
      throw error;
    }
  }

  // Format data untuk map
  formatDataForMap(trackingData) {
    return trackingData.map(item => ({
      id: item.id,
      busId: item.bus?.no_polisi || 'N/A',
      driverId: item.sopir?.id_pegawai || 'N/A',
      driverName: item.sopir?.nama || 'N/A',
      latitude: parseFloat(item.latitude),
      longitude: parseFloat(item.longitude),
      speed: parseFloat(item.speed || 0),
      heading: parseFloat(item.heading || 0),
      isMoving: parseFloat(item.speed || 0) > 5, // Dianggap bergerak jika kecepatan > 5 km/h
      lastUpdate: new Date(item.timestamp),
      status: item.status,
      currentZone: this.determineZone(item.latitude, item.longitude)
    }));
  }

  // Menentukan zona berdasarkan koordinat (sederhana)
  determineZone(latitude, longitude) {
    // Contoh zona terlarang (bisa disesuaikan dengan data real)
    const restrictedZones = [
      {
        name: 'Zona Terlarang Jakarta Pusat',
        center: [-6.201000, 106.817000],
        radius: 0.002 // ~200m dalam derajat
      },
      {
        name: 'Zona Terlarang Jakarta Selatan',
        center: [-6.202500, 106.819000],
        radius: 0.0015 // ~150m dalam derajat
      }
    ];

    for (const zone of restrictedZones) {
      const distance = this.calculateDistance(
        latitude, longitude,
        zone.center[0], zone.center[1]
      );
      
      if (distance <= zone.radius) {
        return {
          name: zone.name,
          type: 'restricted'
        };
      }
    }

    return {
      name: 'Zona Normal',
      type: 'normal'
    };
  }

  // Menghitung jarak antara dua koordinat (Haversine formula)
  calculateDistance(lat1, lon1, lat2, lon2) {
    const R = 6371; // Radius bumi dalam km
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = 
      Math.sin(dLat/2) * Math.sin(dLat/2) +
      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
      Math.sin(dLon/2) * Math.sin(dLon/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    const distance = R * c;
    return distance;
  }

  // Real-time updates menggunakan polling
  startRealTimeUpdates(callback, interval = 5000) {
    const updateInterval = setInterval(async () => {
      try {
        const data = await this.getAllTracking();
        const formattedData = this.formatDataForMap(data);
        callback(formattedData);
      } catch (error) {
        console.error('Error in real-time update:', error);
      }
    }, interval);

    return updateInterval;
  }

  // Berhenti real-time updates
  stopRealTimeUpdates(intervalId) {
    if (intervalId) {
      clearInterval(intervalId);
    }
  }
}

export default new GpsTrackingService();
