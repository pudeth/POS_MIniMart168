# Smart POS System Setup Guide

## Quick Setup Instructions

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### 4. Storage Setup
```bash
php artisan storage:link
```

### 5. Start the Application
```bash
php artisan serve
npm run dev
```

## Default Credentials

### Admin Panel Access
- URL: `http://localhost:8000/admin/login`
- Username: `admin`
- Password: `admin123`

### Demo Data
The seeder will create:
- Sample categories (Drinks, Snacks, Food)
- Sample products with prices and stock
- Demo customers with loyalty points

## Features

### POS System
- ✅ Product catalog with images
- ✅ Shopping cart functionality
- ✅ Customer management
- ✅ Loyalty points system
- ✅ Discount system (percentage & fixed)
- ✅ Receipt generation
- ✅ Stock management

### Admin Panel
- ✅ Dashboard with sales overview
- ✅ Product management (CRUD)
- ✅ Category management (CRUD)
- ✅ Customer management (CRUD)
- ✅ Authentication system

## File Structure

```
app/
├── Http/Controllers/
│   ├── POSController.php          # Main POS functionality
│   ├── AdminController.php        # Admin dashboard
│   ├── ProductController.php      # Product management
│   ├── CategoryController.php     # Category management
│   ├── AuthController.php         # Authentication
│   └── Admin/CustomerController.php # Customer management
├── Models/
│   ├── User.php                   # Customer model
│   ├── Product.php                # Product model
│   ├── Category.php               # Category model
│   ├── Order.php                  # Order model
│   └── OrderItem.php              # Order items model
└── Http/Middleware/
    └── AdminAuth.php              # Admin authentication

resources/views/
├── pos/index.blade.php            # Main POS interface
├── admin/                         # Admin panel views
├── auth/login.blade.php           # Admin login
└── layouts/                       # Layout templates

database/
├── migrations/                    # Database structure
└── seeders/                       # Demo data
```

## Troubleshooting

### Common Issues

1. **Images not displaying**: Run `php artisan storage:link`
2. **Admin access denied**: Check credentials (admin/admin123)
3. **Database errors**: Run `php artisan migrate:fresh --seed`
4. **Permission errors**: Check file permissions on storage/ and bootstrap/cache/

### Production Deployment

1. Change admin credentials in `AuthController.php`
2. Set proper environment variables in `.env`
3. Configure web server (Apache/Nginx)
4. Set up SSL certificate
5. Configure backup system

## Security Notes

⚠️ **Important**: The current admin authentication is basic and suitable for demo purposes only. For production use:

1. Implement proper user authentication with Laravel's built-in auth system
2. Add role-based permissions
3. Use environment variables for sensitive data
4. Enable CSRF protection
5. Add rate limiting
6. Implement proper session management

## Support

For issues or questions, check the code comments and Laravel documentation.