Procurement System - PT Besi Leleh Buatan Jakarta
Sistem manajemen procurement untuk PT Besi Leleh Buatan Jakarta. Aplikasi web berbasis Laravel untuk mengelola supplier, material, purchase order, dan warehouse.

# 1. Clone repository

git clone https://github.com/ArsenalDecoder-075/pt-besilelehbuatanjakarta.git

# 2. Masuk ke direktori project

cd procurement-system

# 3. Copy .env.example ke .env

cp .env.example .env

# 4. Generate APP_KEY

php artisan key:generate

# 5. Install dependencies

composer install
npm install

# 6. Edit .env file dengan konfigurasi database lokal mereka

# Buka .env dan ubah:

DB_DATABASE=database_ptblbj
DB_USERNAME=root
DB_PASSWORD=

# 7. Buat database di MySQL

# 8. Jalankan migrations

php artisan migrate

# 9. Build assets

npm run build

# 11. Jalankan server

php artisan serve

Project Structure
text
app/
├── Models/ # Database models (Supplier, Material, etc.)
├── Http/Controllers/ # Business logic controllers
└── Http/Middleware/ # Request filters
database/
├── migrations/ # Database table schemas
└── seeders/ # Sample data
resources/
├── views/ # Blade templates
└── js/ # JavaScript files
routes/
└── web.php # Application routes

🔧 Fitur Utama
✅ Supplier Management - Kelola data supplier

✅ Material Management - Daftar material dengan harga

✅ Warehouse Management - Manajemen gudang

✅ Purchase Orders - Buat dan kelola PO

✅ Receiving System - Penerimaan barang ke gudang

✅ Price Management - Atur harga per supplier
