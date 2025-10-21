## Auth Laravel 12 (Breeze)
 
### 🚀 Installation & Configuration

 setelah `git clone`.

**Jalankan Commmand**
`composer install`

`cp .env.example .env`

`php artisan key:generate`

**Konfigurasi Database pada `.env`**

`DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=(nama database)
DB_USERNAME=root
DB_PASSWORD=`

**Jalankan Migrasi**
`php artisan migrate`

**Install Dependency dan Compile Script NPM**
`npm install`
`npm run dev`
