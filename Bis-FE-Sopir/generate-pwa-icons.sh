#!/bin/bash

# Script untuk generate PWA icons
# Pastikan ImageMagick terinstall: sudo apt-get install imagemagick

echo "🚀 Generating PWA Icons..."

# Buat folder icons jika belum ada
mkdir -p public/icons

# Base icon (192x192) - Anda bisa ganti dengan logo perusahaan
echo "📱 Creating base icon..."
convert -size 192x192 xc:transparent \
  -fill "#16a34a" \
  -draw "circle 96,96 96,20" \
  -fill "white" \
  -pointsize 80 \
  -gravity center \
  -annotate +0+0 "🚌" \
  public/icon-192x192.png

# Generate berbagai ukuran
echo "📏 Generating different sizes..."

# 192x192 (sudah dibuat)
cp public/icon-192x192.png public/icons/icon-192x192.png

# 512x512
convert public/icon-192x192.png -resize 512x512 public/icon-512x512.png
cp public/icon-512x512.png public/icons/icon-512x512.png

# 144x144
convert public/icon-192x192.png -resize 144x144 public/icons/icon-144x144.png

# 96x96
convert public/icon-192x192.png -resize 96x96 public/icons/icon-96x96.png

# 72x72
convert public/icon-192x192.png -resize 72x72 public/icons/icon-72x72.png

# 48x48
convert public/icon-192x192.png -resize 48x48 public/icons/icon-48x48.png

# 36x36
convert public/icon-192x192.png -resize 36x36 public/icons/icon-36x36.png

# Apple touch icons
echo "🍎 Creating Apple touch icons..."
convert public/icon-192x192.png -resize 180x180 public/icons/apple-touch-icon.png
convert public/icon-192x192.png -resize 152x152 public/icons/apple-touch-icon-152x152.png
convert public/icon-192x192.png -resize 120x120 public/icons/apple-touch-icon-120x120.png

# Favicon
echo "🌐 Creating favicon..."
convert public/icon-192x192.png -resize 32x32 public/favicon-32x32.png
convert public/icon-192x192.png -resize 16x16 public/favicon-16x16.png

# Android icons
echo "🤖 Creating Android icons..."
convert public/icon-192x192.png -resize 192x192 public/icons/android-chrome-192x192.png
convert public/icon-512x512.png -resize 512x512 public/icons/android-chrome-512x512.png

# Splash screens
echo "📱 Creating splash screens..."

# iPhone 5/5s/5c/SE (640x1136)
convert -size 640x1136 xc:"#16a34a" \
  -fill white \
  -pointsize 120 \
  -gravity center \
  -annotate +0+0 "🚌" \
  -fill white \
  -pointsize 40 \
  -gravity center \
  -annotate +0+100 "GPS Tracking" \
  public/splash-640x1136.png

# iPhone 6/7/8 (750x1334)
convert -size 750x1334 xc:"#16a34a" \
  -fill white \
  -pointsize 140 \
  -gravity center \
  -annotate +0+0 "🚌" \
  -fill white \
  -pointsize 45 \
  -gravity center \
  -annotate +0+120 "GPS Tracking" \
  public/splash-750x1334.png

# iPhone 6/7/8 Plus (1242x2208)
convert -size 1242x2208 xc:"#16a34a" \
  -fill white \
  -pointsize 180 \
  -gravity center \
  -annotate +0+0 "🚌" \
  -fill white \
  -pointsize 55 \
  -gravity center \
  -annotate +0+150 "GPS Tracking" \
  public/splash-1242x2208.png

echo "✅ PWA Icons generated successfully!"
echo "📁 Icons saved in: public/icons/"
echo "📱 Main icons: public/icon-192x192.png, public/icon-512x512.png"
echo "🌐 Favicons: public/favicon-32x32.png, public/favicon-16x16.png"
echo "📱 Splash screens: public/splash-*.png"

# Update manifest.json dengan semua ukuran
echo "📝 Updating manifest.json..."

cat > public/manifest.json << 'EOF'
{
  "name": "GPS Tracking Sopir - Sistem Tracking Bus",
  "short_name": "GPS Sopir",
  "description": "Aplikasi GPS tracking untuk sopir bus real-time",
  "start_url": "/sopir",
  "display": "standalone",
  "background_color": "#ffffff",
  "theme_color": "#16a34a",
  "orientation": "portrait",
  "scope": "/",
  "icons": [
    {
      "src": "/icon-192x192.png",
      "sizes": "192x192",
      "type": "image/png",
      "purpose": "any maskable"
    },
    {
      "src": "/icon-512x512.png",
      "sizes": "512x512",
      "type": "image/png",
      "purpose": "any maskable"
    },
    {
      "src": "/icons/icon-144x144.png",
      "sizes": "144x144",
      "type": "image/png"
    },
    {
      "src": "/icons/icon-96x96.png",
      "sizes": "96x96",
      "type": "image/png"
    },
    {
      "src": "/icons/icon-72x72.png",
      "sizes": "72x72",
      "type": "image/png"
    },
    {
      "src": "/icons/icon-48x48.png",
      "sizes": "48x48",
      "type": "image/png"
    },
    {
      "src": "/icons/icon-36x36.png",
      "sizes": "36x36",
      "type": "image/png"
    }
  ],
  "categories": ["transportation", "navigation", "business"],
  "lang": "id",
  "dir": "ltr",
  "screenshots": [
    {
      "src": "/screenshot-mobile.png",
      "sizes": "390x844",
      "type": "image/png",
      "form_factor": "narrow"
    }
  ],
  "shortcuts": [
    {
      "name": "Mulai GPS Tracking",
      "short_name": "GPS",
      "description": "Mulai tracking GPS otomatis",
      "url": "/sopir?action=start",
      "icons": [
        {
          "src": "/icon-192x192.png",
          "sizes": "192x192"
        }
      ]
    },
    {
      "name": "Status Sopir",
      "short_name": "Status",
      "description": "Lihat status dan lokasi terakhir",
      "url": "/sopir?action=status",
      "icons": [
        {
          "src": "/icon-192x192.png",
          "sizes": "192x192"
        }
      ]
    }
  ],
  "related_applications": [],
  "prefer_related_applications": false
}
EOF

echo "🎉 PWA setup complete!"
echo ""
echo "📋 Next steps:"
echo "1. Run: chmod +x generate-pwa-icons.sh"
echo "2. Run: ./generate-pwa-icons.sh"
echo "3. Test PWA: npm start"
echo "4. Open in Chrome mobile and install!"
