import React, { useEffect, useState } from 'react';
import { MapContainer, TileLayer, Marker, Popup, Circle, useMap } from 'react-leaflet';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// Fix untuk default markers di Leaflet
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
  iconRetinaUrl: require('leaflet/dist/images/marker-icon-2x.png'),
  iconUrl: require('leaflet/dist/images/marker-icon.png'),
  shadowUrl: require('leaflet/dist/images/marker-shadow.png'),
});

// Custom icon untuk kendaraan
const createVehicleIcon = (isMoving, isInRestrictedZone) => {
  const color = isInRestrictedZone ? 'red' : (isMoving ? 'green' : 'orange');
  return L.divIcon({
    className: 'custom-vehicle-icon',
    html: `<div style="
      background-color: ${color};
      width: 20px;
      height: 20px;
      border-radius: 50%;
      border: 2px solid white;
      box-shadow: 0 2px 4px rgba(0,0,0,0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
    ">🚌</div>`,
    iconSize: [20, 20],
    iconAnchor: [10, 10]
  });
};

// Custom icon untuk zona terlarang
const createRestrictedZoneIcon = () => {
  return L.divIcon({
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

const RealtimeMap = ({ vehicles = [], violations = [] }) => {
  const [mapCenter, setMapCenter] = useState([-6.200000, 106.816666]); // Jakarta Pusat
  const [mapZoom, setMapZoom] = useState(13);

  // Data zona terlarang dan landmark (hardcoded untuk demo)
  const restrictedZones = [
    {
      id: 1,
      name: 'Zona Terlarang Jakarta Pusat',
      center: [-6.201000, 106.817000],
      radius: 200, // dalam meter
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
      center: [-6.3031, 107.3056], // Koordinat untuk Karawang
      radius: 100,
      type: 'landmark',
      address: 'Jl. Jenderal Ahmad Yani No.32A, Tanjungpura, Kec. Karawang Bar., Karawang, Jawa Barat 41316'
    }
  ];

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

  return (
    <div className="w-full h-full">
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
                }) : createRestrictedZoneIcon()
              }
            >
              <Popup>
                <div className="p-2">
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
            icon={createVehicleIcon(vehicle.isMoving, vehicle.currentZone?.type === 'restricted')}
          >
            <Popup>
              <div className="p-3 min-w-[250px]">
                <div className="flex items-center space-x-3 mb-3">
                  <span className="text-2xl">🚌</span>
                  <div>
                    <h3 className="font-semibold text-gray-900">{vehicle.busId}</h3>
                    <p className="text-sm text-gray-600">Driver: {vehicle.driverId}</p>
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
                    <span className="font-medium">{vehicle.speed} km/h</span>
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
                    <span className="text-gray-600">Update Terakhir:</span>
                    <span className="font-medium">
                      {new Date(vehicle.lastUpdate).toLocaleTimeString('id-ID')}
                    </span>
                  </div>
                </div>
                
                {vehicle.currentZone?.type === 'restricted' && (
                  <div className="mt-3 p-2 bg-red-50 border border-red-200 rounded">
                    <p className="text-xs text-red-600 font-medium">
                      ⚠️ Kendaraan berada di zona terlarang!
                    </p>
                  </div>
                )}
              </div>
            </Popup>
          </Marker>
        ))}
      </MapContainer>
    </div>
  );
};

export default RealtimeMap;