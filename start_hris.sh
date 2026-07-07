#!/bin/bash

echo "=================================================="
echo "    MEMULAI SIMULASI MANAJEMEN HRIS (WEB & MOBILE)   "
echo "=================================================="
echo ""

# Get absolute path to the project directory
PROJECT_DIR=$(cd "$(dirname "${BASH_SOURCE[0]}")" &> /dev/null && pwd)
MOBILE_DIR="$PROJECT_DIR/mobile/hris_mobile"

# 1. Start Laravel Backend (API)
echo "[1/4] Menjalankan Laravel Backend API di Port 8000..."
osascript -e 'tell app "Terminal" to do script "cd '$PROJECT_DIR' && php artisan serve"'

# 2. Start Laravel Reverb (WebSockets for Realtime)
echo "[2/4] Menjalankan Laravel Reverb (WebSockets) di Port 8080..."
osascript -e 'tell app "Terminal" to do script "cd '$PROJECT_DIR' && php artisan reverb:start"'

# 3. Start Laravel Web Frontend (Vite)
echo "[3/4] Menjalankan Web Frontend (Vite)..."
osascript -e 'tell app "Terminal" to do script "cd '$PROJECT_DIR' && npm run dev"'

# 4. Start Flutter Mobile App in iOS Simulator
echo "[4/4] Menjalankan Flutter Mobile App di iOS Simulator..."
# Akan secara default mencoba mencari iPhone simulator
osascript -e 'tell app "Terminal" to do script "cd '$MOBILE_DIR' && flutter run -d all"'

echo ""
echo "✅ Semua service berhasil diluncurkan!"
echo "👉 Terminal baru telah terbuka untuk masing-masing service."
echo "👉 Silakan pantau log Reverb dan API di window terminal tersebut."
echo "=================================================="
