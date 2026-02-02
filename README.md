# Smart POS System

A complete Point of Sale (POS) system built with Laravel 12, featuring customer management, inventory tracking, loyalty points, and a comprehensive admin panel.

## 🚀 Quick Start

1. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Setup Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Setup Database**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

4. **Start Application**
   ```bash
   php artisan serve
   npm run dev
   ```

5. **Access the System**
   - POS Interface: `http://localhost:8000`
   - Admin Panel: `http://localhost:8000/admin/login`
   - Admin Credentials: `admin` / `admin123`

## ✨ Features

### POS System
- 🛒 Interactive shopping cart
- 👥 Customer management with loyalty points
- 💰 Flexible discount system (percentage & fixed amount)
- 🧾 Digital receipt generation
- 📦 Real-time stock management
- 🔍 Product search functionality

### Admin Panel
- 📊 Sales dashboard with analytics
- 📦 Product management (CRUD operations)
- 🏷️ Category management
- 👤 Customer management with points tracking
- 🔐 Secure authentication system
- 📱 Responsive design

### Technical Features
- 🔄 Real-time cart updates
- 💾 Transaction integrity with database transactions
- 🖼️ Image upload and management
- 📱 Mobile-friendly interface
- 🎨 Modern Bootstrap 5 UI

## 📋 Requirements

- PHP 8.2+
- Composer
- Node.js & NPM
- SQLite/MySQL/PostgreSQL

## 📖 Documentation

See [setup.md](setup.md) for detailed setup instructions and troubleshooting.

## 🛡️ Security

This system includes basic authentication suitable for demo purposes. For production use, implement proper user authentication, role-based permissions, and security best practices.

## 📄 License

Open source - feel free to modify and use for your projects."# POS_MIniMart168" 
