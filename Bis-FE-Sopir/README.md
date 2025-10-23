# 🚌 Sistem Tracking Bus - Frontend Admin Dashboard

Dashboard admin modern untuk sistem tracking bus yang dibangun dengan React dan desain modern.

## ✨ Fitur Utama

### 🗺️ **Real-time GPS Tracking**
- Peta interaktif dengan OpenStreetMap
- Tracking kendaraan real-time
- Zona terlarang dan landmark
- Status kendaraan (bergerak/berhenti/zona terlarang)

### 📱 **WhatsApp Integration**
- Status koneksi WhatsApp
- Test koneksi otomatis
- Notifikasi pelanggaran real-time
- QR code scanner untuk koneksi

### 🤖 **ChatBot Management**
- Template pesan otomatis
- Konfigurasi notifikasi
- Manajemen alasan berhenti lama
- Response otomatis

### 👨‍💼 **Driver Management**
- Data sopir lengkap
- Import/export Excel
- Statistik performa
- Status operasional

### ⚠️ **Violation Monitoring**
- Daftar pelanggaran real-time
- Verifikasi dan penolakan
- Statistik pelanggaran
- Alert otomatis

### 📊 **Statistics & Reports**
- Dashboard statistik lengkap
- Grafik performa kendaraan
- Laporan pelanggaran
- Heatmap data

## 🛠️ Teknologi yang Digunakan

- **React 19** - Frontend framework
- **TypeScript** - Type safety
- **Tailwind CSS** - Styling
- **React Leaflet** - Maps integration
- **Chart.js** - Data visualization
- **Axios** - API communication
- **React Router** - Navigation
- **AdminLTE** - UI theme

## 🚀 Quick Start

### Prerequisites
- Node.js 16+ 
- npm atau yarn
- Backend Laravel sudah running

### Installation

1. **Clone dan setup:**
   ```bash
   cd Bis-FE-Admin
   ./setup-frontend.sh
   ```

2. **Manual setup:**
   ```bash
   # Install dependencies
   npm install
   
   # Create .env file
   cp .env.example .env
   
   # Start development server
   npm start
   ```

3. **Production build:**
   ```bash
   npm run build
   serve -s build
   ```

## ⚙️ Konfigurasi

### Environment Variables (.env)
```env
REACT_APP_API_URL=http://localhost:8000/api
REACT_APP_APP_NAME=BIS Admin Dashboard
REACT_APP_VERSION=1.0.0
REACT_APP_MAPS_PROVIDER=openstreetmap
REACT_APP_MAPS_CENTER_LAT=-6.2088
REACT_APP_MAPS_CENTER_LNG=106.8456
REACT_APP_MAPS_DEFAULT_ZOOM=13
```

### API Configuration
Frontend terintegrasi dengan backend Laravel di `http://localhost:8000/api`. Pastikan backend sudah running sebelum menggunakan frontend.

## 📱 Komponen Utama

### 1. **AdminDashboard** (`src/screens/AdminDashboard.jsx`)
Dashboard utama dengan sidebar navigation dan konten dinamis.

**Fitur:**
- Sidebar responsive
- Tab navigation
- Real-time data updates
- Mobile-friendly

### 2. **RealtimeMap** (`src/components/RealtimeMap.jsx`)
Peta interaktif untuk tracking kendaraan.

**Fitur:**
- OpenStreetMap integration
- Vehicle markers dengan status
- Restricted zones
- Landmarks
- Popup informasi detail

### 3. **WhatsAppStatus** (`src/components/WhatsAppStatus.jsx`)
Monitoring status koneksi WhatsApp.

**Fitur:**
- Status connection real-time
- Test koneksi
- QR code display
- Admin numbers info

### 4. **ChatBotManager** (`src/components/ChatBotManager.jsx`)
Manajemen template pesan dan konfigurasi chatbot.

### 5. **SopirManager** (`src/components/SopirManager.jsx`)
Manajemen data sopir dan performa.

### 6. **StatisticsPanel** (`src/components/StatisticsPanel.jsx`)
Panel statistik dan grafik.

## 🗺️ Maps Integration

### OpenStreetMap (Default)
```javascript
// Menggunakan OpenStreetMap tiles
<TileLayer
  attribution='&copy; OpenStreetMap contributors'
  url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
/>
```

### Custom Maps Provider
Untuk menggunakan provider lain, update konfigurasi di `.env`:

```env
REACT_APP_MAPS_PROVIDER=google
REACT_APP_MAPS_API_KEY=your_api_key
```

## 📊 Data Visualization

### Chart.js Integration
```javascript
import { Line, Bar, Doughnut } from 'react-chartjs-2';

// Example usage
<Line data={chartData} options={chartOptions} />
```

### Available Charts
- Line charts untuk tracking history
- Bar charts untuk statistik
- Doughnut charts untuk distribusi
- Real-time updates

## 🔌 API Integration

### Service Layer (`src/services/api.service.js`)
Centralized API service untuk semua endpoint backend.

**Key Methods:**
```javascript
// WhatsApp
apiService.getWhatsAppStatus()
apiService.testWhatsAppConnection()
apiService.sendWhatsAppMessage()

// Tracking
apiService.getActiveBusesTracking()
apiService.getTrackingStatistics()

// Violations
apiService.getViolations()
apiService.verifyViolation(id)

// Statistics
apiService.getDashboardStatistics()
apiService.getBusStatistics()
```

## 📱 Responsive Design

### Breakpoints
- **Mobile**: < 640px
- **Tablet**: 640px - 1024px  
- **Desktop**: > 1024px

### Mobile Features
- Collapsible sidebar
- Touch-friendly controls
- Optimized map view
- Swipe gestures

## 🎨 UI/UX Features

### AdminLTE Theme
- Modern dashboard layout
- Consistent color scheme
- Professional appearance
- Accessibility support

### Color Scheme
- **Primary**: Green (#16A34A)
- **Secondary**: White (#FFFFFF)
- **Success**: Green variants
- **Warning**: Orange/Yellow
- **Error**: Red variants

### Icons & Emojis
- Emoji icons untuk visual appeal
- Consistent icon usage
- Status indicators
- Navigation icons

## 🔧 Development

### Available Scripts
```bash
npm start          # Development server
npm run build      # Production build
npm test           # Run tests
npm run eject      # Eject from Create React App
```

### Project Structure
```
src/
├── components/          # Reusable components
│   ├── RealtimeMap.jsx
│   ├── WhatsAppStatus.jsx
│   ├── ChatBotManager.jsx
│   └── ...
├── screens/            # Page components
│   ├── AdminDashboard.jsx
│   ├── LoginScreen.jsx
│   └── ...
├── services/           # API services
│   └── api.service.js
├── config/            # Configuration files
└── App.jsx           # Main app component
```

## 🚀 Deployment

### Production Build
```bash
npm run build
```

### Serve Static Files
```bash
# Using serve
npm install -g serve
serve -s build

# Using nginx
# Copy build/ contents to nginx web root
```

### Environment Variables
Pastikan set environment variables untuk production:
```env
REACT_APP_API_URL=https://your-api-domain.com/api
REACT_APP_MAPS_PROVIDER=openstreetmap
```

## 🔒 Security

### API Security
- CORS configuration
- Request headers
- Error handling
- Input validation

### Frontend Security
- Environment variables
- No sensitive data in code
- HTTPS in production
- Content Security Policy

## 📈 Performance

### Optimization
- Code splitting
- Lazy loading
- Image optimization
- Bundle analysis

### Monitoring
- Error boundaries
- Performance metrics
- API response times
- User interactions

## 🐛 Troubleshooting

### Common Issues

#### Maps Not Loading
```bash
# Check API key configuration
# Verify network connectivity
# Check browser console for errors
```

#### API Connection Failed
```bash
# Verify backend is running
# Check API_URL in .env
# Test API endpoints manually
```

#### WhatsApp Status Not Updating
```bash
# Check backend WhatsApp service
# Verify API endpoints
# Check browser network tab
```

## 📚 Documentation

### API Documentation
- Backend API docs: `Bis-BE/README.md`
- Configuration guide: `Bis-BE/CONFIGURATION.md`

### Component Documentation
- Each component has inline documentation
- Props and methods documented
- Usage examples provided

## 🤝 Contributing

1. Fork the repository
2. Create feature branch
3. Make changes
4. Test thoroughly
5. Submit pull request

## 📄 License

This project is licensed under the MIT License.

---

**BIS Frontend Admin Dashboard** | Built with ❤️ using React & AdminLTE# Bus-FE-Sopir
