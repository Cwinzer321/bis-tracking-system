import React, { useEffect, useState } from 'react';
import { MapContainer, TileLayer, Marker, Popup, Circle, useMap } from 'react-leaflet';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import GpsTrackingService from '../services/GpsTrackingService';
import WebSocketService from '../services/WebSocketService';

// Fix untuk default markers di Leaflet
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
  iconRetinaUrl: require('leaflet/dist/images/marker-icon-2x.png'),
  iconUrl: require('leaflet/dist/images/marker-icon.png'),
  shadowUrl: require('leaflet/dist/images/marker-shadow.png'),
});

// Custom icon untuk kendaraan
const createVehicleIcon = (isMoving, isInRestrictedZone, speed) => {
  let color = 'orange'; // Default: berhenti
  
  if (isInRestrictedZone) {
    color = 'red'; // Zona terlarang
  } else if (isMoving) {
    if (speed > 60) {
      color = 'purple'; // Kecepatan tinggi
    } else {
      color = 'green'; // Bergerak normal
    }
  }

  return L.divIcon({
    className: 'custom-vehicle-icon',
    html: `<div style="
      background-color: ${color};
      width: 24px;
      height: 24px;
      border-radius: 50%;
      border: 3px solid white;
      box-shadow: 0 2px 6px rgba(0,0,0,0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      font-weight: bold;
    ">🚌</div>`,
    iconSize: [24, 24],
    iconAnchor: [12, 12]
  });
};

// Komponen untuk mengatur view map
const MapView = ({ center, zoom }) => {
  const map = useMap();
  
  useEffect(() => {
    map.setView(center, zoom);
  }, [map, center, zoom]);
  
  return null;
};

const RealtimeMapWithGps = () => {
  const [vehicles, setVehicles] = useState([]);
  const [mapCenter, setMapCenter] = useState([-6.200000, 106.816666]); // Jakarta Pusat
  const [mapZoom, setMapZoom] = useState(13);
  const [isLoading, setIsLoading] = useState(true);
  const [error, setError] = useState(null);
  const [lastUpdate, setLastUpdate] = useState(null);

  // Data zona terlarang (bisa diambil dari API)
  const restrictedZones = [
    {
      id: 1,
      name: 'Zona Terlarang Jakarta Pusat',
      center: [-6.201000, 106.817000],
      radius: 200,
      type: 'restricted'
    },
    {
      id: 2,
      name: 'Zona Terlarang Jakarta Selatan',
      center: [-6.202500, 106.819000],
      radius: 150,
      type: 'restricted'
    },
    {
      id: 3,
      name: 'Jl. Jenderal Ahmad Yani - Karawang',
      center: [-6.3031, 107.3056],
      radius: 100,
      type: 'landmark',
      address: 'Jl. Jenderal Ahmad Yani No.32A, Tanjungpura, Kec. Karawang Bar., Karawang, Jawa Barat 41316'
    }
  ];

  // Load data GPS tracking
  const loadGpsData = async () => {
    try {
      setIsLoading(true);
      const data = await GpsTrackingService.getAllTracking();
      const formattedData = GpsTrackingService.formatDataForMap(data);
      setVehicles(formattedData);
      setLastUpdate(new Date());
      setError(null);
    } catch (err) {
      console.error('Error loading GPS data:', err);
      setError('Gagal memuat data GPS');
    } finally {
      setIsLoading(false);
    }
  };

  // Setup WebSocket untuk real-time updates
  useEffect(() => {
    // Load data awal
    loadGpsData();

    // Setup WebSocket
    WebSocketService.connect();
    
    // Subscribe ke GPS updates
    WebSocketService.on('connected', () => {
      console.log('WebSocket connected, subscribing to GPS updates');
      WebSocketService.subscribeToGpsUpdates();
    });

    // Handle GPS updates dari WebSocket
    WebSocketService.on('gpsUpdate', (data) => {
      console.log('Received GPS update:', data);
      // Update vehicle data real-time
      setVehicles(prevVehicles => {
        const updatedVehicles = [...prevVehicles];
        const existingIndex = updatedVehicles.findIndex(v => v.driverId === data.driver_id);
        
        if (existingIndex >= 0) {
          // Update existing vehicle
          updatedVehicles[existingIndex] = {
            ...updatedVehicles[existingIndex],
            latitude: data.latitude,
            longitude: data.longitude,
            speed: data.speed,
            heading: data.heading,
            isMoving: data.is_moving,
            lastUpdate: new Date(data.timestamp),
            currentZone: {
              name: data.zone_name || 'Normal',
              type: data.is_restricted_zone ? 'restricted' : 'normal'
            }
          };
        } else {
          // Add new vehicle
          updatedVehicles.push({
            id: data.driver_id,
            busId: `BUS-${data.driver_id}`,
            driverId: data.driver_id,
            driverName: 'Unknown',
            latitude: data.latitude,
            longitude: data.longitude,
            speed: data.speed,
            heading: data.heading,
            isMoving: data.is_moving,
            lastUpdate: new Date(data.timestamp),
            currentZone: {
              name: data.zone_name || 'Normal',
              type: data.is_restricted_zone ? 'restricted' : 'normal'
            }
          });
        }
        
        return updatedVehicles;
      });
      setLastUpdate(new Date());
    });

    // Handle violations
    WebSocketService.on('violationAlert', (data) => {
      console.log('Violation alert:', data);
      // Bisa menampilkan notifikasi atau update UI
    });

    // Cleanup
    return () => {
      WebSocketService.disconnect();
    };
  }, []);

  // Auto-fit map untuk menampilkan semua kendaraan
  useEffect(() => {
    if (vehicles.length > 0) {
      const bounds = L.latLngBounds(
        vehicles.map(vehicle => [vehicle.latitude, vehicle.longitude])
      );
      setMapCenter(bounds.getCenter());
      setMapZoom(12);
    }
  }, [vehicles]);

  const getVehicleStatus = (vehicle) => {
    if (vehicle.isMoving) return 'Bergerak';
    if (vehicle.currentZone?.type === 'restricted') return 'Zona Terlarang';
    return 'Berhenti';
  };

  const getVehicleStatusColor = (vehicle) => {
    if (vehicle.isMoving) return 'text-green-600';
    if (vehicle.currentZone?.type === 'restricted') return 'text-red-600';
    return 'text-orange-600';
  };

  const getSpeedStatus = (speed) => {
    if (speed > 60) return 'text-red-600 font-bold';
    if (speed > 40) return 'text-yellow-600';
    return 'text-green-600';
  };

  if (isLoading) {
    return (
      <div className="h-[600px] w-full flex items-center justify-center bg-gray-100 rounded-lg">
        <div className="text-center">
          <div className="w-12 h-12 border-4 border-green-200 border-t-green-600 rounded-full animate-spin mx-auto mb-4"></div>
          <p className="text-gray-600">Memuat data GPS...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="space-y-4">
      {/* Status Bar */}
      <div className="bg-white p-4 rounded-lg shadow-sm border">
        <div className="flex items-center justify-between">
          <div className="flex items-center space-x-6">
            <div className="flex items-center space-x-2">
              <div className="w-3 h-3 bg-green-500 rounded-full"></div>
              <span className="text-sm text-gray-600">
                Kendaraan Aktif: <span className="font-semibold">{vehicles.length}</span>
              </span>
            </div>
            <div className="flex items-center space-x-2">
              <div className="w-3 h-3 bg-blue-500 rounded-full"></div>
              <span className="text-sm text-gray-600">
                Bergerak: <span className="font-semibold">{vehicles.filter(v => v.isMoving).length}</span>
              </span>
            </div>
            <div className="flex items-center space-x-2">
              <div className="w-3 h-3 bg-red-500 rounded-full"></div>
              <span className="text-sm text-gray-600">
                Zona Terlarang: <span className="font-semibold">{vehicles.filter(v => v.currentZone?.type === 'restricted').length}</span>
              </span>
            </div>
          </div>
          <div className="text-sm text-gray-500">
            {lastUpdate && `Update terakhir: ${lastUpdate.toLocaleTimeString()}`}
          </div>
        </div>
      </div>

      {/* Map */}
      <div className="h-[600px] w-full bg-gray-100 rounded-lg overflow-hidden">
        <MapContainer
          center={mapCenter}
          zoom={mapZoom}
          style={{ height: '100%', width: '100%' }}
          className="rounded-lg"
        >
          <MapView center={mapCenter} zoom={mapZoom} />
          
          {/* Tile Layer */}
          <TileLayer
            attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
          />

          {/* Restricted Zones & Landmarks */}
          {restrictedZones.map(zone => (
            <div key={zone.id}>
              <Circle
                center={zone.center}
                radius={zone.radius}
                pathOptions={{
                  color: zone.type === 'landmark' ? '#3b82f6' : '#ef4444',
                  fillColor: zone.type === 'landmark' ? '#dbeafe' : '#fecaca',
                  fillOpacity: 0.3,
                  weight: 2
                }}
              />
              <Marker
                position={zone.center}
                icon={zone.type === 'landmark' ? 
                  L.divIcon({
                    className: 'custom-landmark-icon',
                    html: `<div style="
                      background-color: #3b82f6;
                      width: 16px;
                      height: 16px;
                      border-radius: 50%;
                      border: 2px solid white;
                      box-shadow: 0 2px 4px rgba(0,0,0,0.3);
                      display: flex;
                      align-items: center;
                      justify-content: center;
                      font-size: 10px;
                    ">📍</div>`,
                    iconSize: [16, 16],
                    iconAnchor: [8, 8]
                  }) : 
                  L.divIcon({
                    className: 'custom-restricted-icon',
                    html: `<div style="
                      background-color: #ef4444;
                      width: 16px;
                      height: 16px;
                      border-radius: 50%;
                      border: 2px solid white;
                      box-shadow: 0 2px 4px rgba(0,0,0,0.3);
                      display: flex;
                      align-items: center;
                      justify-content: center;
                      font-size: 10px;
                    ">⚠️</div>`,
                    iconSize: [16, 16],
                    iconAnchor: [8, 8]
                  })
                }
              >
                <Popup>
                  <div>
                    <h3 className={`font-semibold ${zone.type === 'landmark' ? 'text-blue-600' : 'text-red-600'}`}>
                      {zone.name}
                    </h3>
                    <p className="text-sm text-gray-600">Radius: {zone.radius}m</p>
                    {zone.address && (
                      <div className="mt-2">
                        <p className="text-xs text-gray-500 font-medium">Alamat:</p>
                        <p className="text-xs text-gray-600">{zone.address}</p>
                      </div>
                    )}
                  </div>
                </Popup>
              </Marker>
            </div>
          ))}

          {/* Vehicle Markers */}
          {vehicles.map(vehicle => (
            <Marker
              key={vehicle.id}
              position={[vehicle.latitude, vehicle.longitude]}
              icon={createVehicleIcon(
                vehicle.isMoving, 
                vehicle.currentZone?.type === 'restricted',
                vehicle.speed
              )}
            >
              <Popup>
                <div className="min-w-[250px]">
                  <div className="flex items-center space-x-3 mb-3">
                    <span className="text-2xl">🚌</span>
                    <div>
                      <h3 className="font-semibold text-gray-900">{vehicle.busId}</h3>
                      <p className="text-sm text-gray-600">Driver: {vehicle.driverName}</p>
                    </div>
                  </div>
                  
                  <div className="space-y-2 text-sm">
                    <div className="flex justify-between">
                      <span className="text-gray-600">Status:</span>
                      <span className={`font-medium ${getVehicleStatusColor(vehicle)}`}>
                        {getVehicleStatus(vehicle)}
                      </span>
                    </div>
                    
                    <div className="flex justify-between">
                      <span className="text-gray-600">Kecepatan:</span>
                      <span className={`font-medium ${getSpeedStatus(vehicle.speed)}`}>
                        {vehicle.speed.toFixed(1)} km/h
                      </span>
                    </div>
                    
                    <div className="flex justify-between">
                      <span className="text-gray-600">Arah:</span>
                      <span className="font-medium">{vehicle.heading.toFixed(0)}°</span>
                    </div>
                    
                    <div className="flex justify-between">
                      <span className="text-gray-600">Zona:</span>
                      <span className="font-medium">{vehicle.currentZone?.name || 'Normal'}</span>
                    </div>
                    
                    <div className="flex justify-between">
                      <span className="text-gray-600">Koordinat:</span>
                      <span className="font-mono text-xs">
                        {vehicle.latitude.toFixed(6)}, {vehicle.longitude.toFixed(6)}
                      </span>
                    </div>
                    
                    <div className="flex justify-between">
                      <span className="text-gray-600">Update:</span>
                      <span className="font-medium text-xs">
                        {vehicle.lastUpdate.toLocaleTimeString()}
                      </span>
                    </div>
                  </div>
                </div>
              </Popup>
            </Marker>
          ))}
        </MapContainer>
      </div>

      {/* Error Message */}
      {error && (
        <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
          <p className="font-medium">❌ Error:</p>
          <p className="text-sm">{error}</p>
        </div>
      )}
    </div>
  );
};

export default RealtimeMapWithGps;
