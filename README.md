<div align="center">
  <img src="public/assets/images/soundwave-icon.svg" alt="SoundWave Logo" width="120">
  
  # SoundWave
  
  **A Modern E-Commerce Platform for Musical Instruments**
  
  [![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
  [![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
  [![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
  [![Vite](https://img.shields.io/badge/Vite-4.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vitejs.dev/)
</div>

<br/>

SoundWave is a full-featured web-based information and sales system specifically designed for musical instruments. Built with Laravel 10, it offers a seamless shopping experience for customers and a robust management dashboard for administrators, integrated with real-time shipping cost calculation via RajaOngkir API.

## ✨ Features

- 🛒 **Full E-Commerce Flow**: Browse products, add to cart, and checkout seamlessly.
- 📦 **Shipping Integration**: Real-time shipping rates using RajaOngkir (Komerce) API.
- 🔐 **Role-based Authentication**: Secure access levels for Super Admin, Admin, and Customers.
- 🎛 **Admin Dashboard**: Comprehensive management of products, categories, orders, and users.
- 📱 **Responsive Design**: Mobile-first UI built with Bootstrap 5.
- ⚡ **Optimized Assets**: Lightning-fast asset compilation powered by Vite.

## 🛠 Tech Stack

- **Backend**: PHP 8.1+, Laravel 10
- **Frontend**: HTML5, CSS3, JS, Bootstrap 5, Vite
- **Database**: MySQL / MariaDB
- **Integration**: RajaOngkir API (via Komerce)

---

## 🚀 Getting Started

Follow these instructions to get a copy of the project up and running on your local machine for development and testing purposes.

### Prerequisites

Make sure you have the following installed on your system:
- [PHP >= 8.1](https://www.php.net/downloads)
- [Composer](https://getcomposer.org/)
- [Node.js & NPM](https://nodejs.org/)
- [MySQL/MariaDB](https://www.mysql.com/) (usually via XAMPP or Laragon)

### Installation

1. **Clone the repository** (if you haven't already):
   ```bash
   git clone https://github.com/BobbyLeonardd/SoundWave.git
   cd SoundWave
   ```

2. **Install PHP dependencies**:
   ```bash
   composer install
   ```

3. **Install and build frontend assets**:
   ```bash
   npm install
   npm run build
   ```

4. **Environment setup**:
   Copy the `.env.example` file and configure your environment variables.
   ```bash
   cp .env.example .env
   ```
   Open the `.env` file and update your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=soundwave
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *Note: Add your RajaOngkir API credentials in the `.env` file for the shipping features to work.*
   ```env
   RAJAONGKIR_API_KEY=your_api_key_here
   RAJAONGKIR_BASE_URL=https://rajaongkir.komerce.id/api/v1
   RAJAONGKIR_ORIGIN_CITY_ID=72309
   RAJAONGKIR_DEFAULT_WEIGHT=1000
   ```

5. **Generate application key**:
   ```bash
   php artisan key:generate
   ```

6. **Create the database**:
   Create a new database named `soundwave` in your MySQL server.

7. **Run migrations and seeders**:
   This will set up your database tables and populate them with initial data (including default accounts).
   ```bash
   php artisan migrate --seed
   ```
   *(Alternatively, you can import the provided `soundwave.sql` directly into your database).*

8. **Link storage**:
   Make sure uploaded images are accessible to the public.
   ```bash
   php artisan storage:link
   ```

9. **Serve the application**:
   ```bash
   php artisan serve
   ```
   The application will be accessible at `http://localhost:8000`.

### 🔑 Default Accounts

If you ran the seeders or imported the SQL file, you can log in with the following credentials:

| Role | Email | Password |
|------|-------|----------|
| **Super Admin** | `superadmin@soundwave.com` | `password` |
| **Admin** | `admin@soundwave.com` | `password` |
| **Customer** | `customer@gmail.com` | `password` |

---

## 👨‍💻 Contributing

Contributions are what make the open-source community such an amazing place to learn, inspire, and create. Any contributions you make are **greatly appreciated**.

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).
