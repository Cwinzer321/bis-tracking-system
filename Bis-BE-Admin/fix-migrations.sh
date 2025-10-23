#!/bin/bash

echo "🔧 Fixing migrations for MySQL..."

# Fix bus table
sed -i 's/uuid(\x27id_bus\x27)->primary()->default(DB::raw(\x27gen_random_uuid()\x27))/id(\x27id_bus\x27)/' database/migrations/2024_01_01_000002_create_bus_table.php

# Fix tracking table
sed -i 's/uuid(\x27id_tracking\x27)->primary()->default(DB::raw(\x27gen_random_uuid()\x27))/id(\x27id_tracking\x27)/' database/migrations/2024_01_01_000003_create_tracking_table.php
sed -i 's/uuid(\x27id_sopir\x27)/unsignedBigInteger(\x27id_sopir\x27)/' database/migrations/2024_01_01_000003_create_tracking_table.php
sed -i 's/uuid(\x27id_bus\x27)/unsignedBigInteger(\x27id_bus\x27)/' database/migrations/2024_01_01_000003_create_tracking_table.php

# Fix driver_locations table
sed -i 's/uuid(\x27id\x27)->primary()->default(DB::raw(\x27gen_random_uuid()\x27))/id(\x27id\x27)/' database/migrations/2024_01_01_000004_create_driver_locations_table.php
sed -i 's/uuid(\x27id_tracking\x27)/unsignedBigInteger(\x27id_tracking\x27)/' database/migrations/2024_01_01_000004_create_driver_locations_table.php

# Fix violations table
sed -i 's/uuid(\x27id\x27)->primary()->default(DB::raw(\x27gen_random_uuid()\x27))/id(\x27id\x27)/' database/migrations/2024_01_01_000005_create_violations_table.php
sed -i 's/uuid(\x27location_id\x27)/unsignedBigInteger(\x27location_id\x27)/' database/migrations/2024_01_01_000005_create_violations_table.php

# Fix chatbots table
sed -i 's/uuid(\x27id\x27)->primary()->default(DB::raw(\x27gen_random_uuid()\x27))/id(\x27id\x27)/' database/migrations/2024_01_01_000006_create_chatbots_table.php

# Fix locations table
sed -i 's/uuid(\x27id\x27)->primary()->default(DB::raw(\x27gen_random_uuid()\x27))/id(\x27id\x27)/' database/migrations/2024_01_01_000007_create_locations_table.php

# Fix bus_stops table
sed -i 's/uuid(\x27id\x27)->primary()->default(DB::raw(\x27gen_random_uuid()\x27))/id(\x27id\x27)/' database/migrations/2024_01_01_000008_create_bus_stops_table.php

# Remove PostGIS statements
find database/migrations -name "*.php" -exec sed -i '/CREATE EXTENSION IF NOT EXISTS postgis/d' {} \;
find database/migrations -name "*.php" -exec sed -i '/DB::statement.*postgis/d' {} \;

echo "✅ Migrations fixed for MySQL!"
