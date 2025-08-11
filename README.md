# Moonchild E-commerce Laravel Application

A modern e-commerce application built with Laravel and Tailwind CSS, featuring a beautiful jewelry and accessories store.

## Features

- **Modern UI/UX**: Built with Tailwind CSS for a responsive and beautiful design
- **Product Management**: Complete CRUD operations for products
- **Shopping Cart**: Add, update, and remove items from cart
- **User Authentication**: Secure login/register system with Laravel Breeze
- **Admin Panel**: Admin dashboard for managing products and orders
- **Order Management**: Complete order processing system
- **Responsive Design**: Mobile-friendly interface

## Technology Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Tailwind CSS, Alpine.js
- **Database**: MySQL/MariaDB
- **Authentication**: Laravel Breeze
- **Build Tool**: Vite

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd moonchild-laravel
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database configuration**
   - Update `.env` file with your database credentials
   - Set `DB_DATABASE=moonchildtest_laravel`

6. **Run migrations and seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start development server**
   ```bash
   php artisan serve
   npm run dev
   ```

## Default Users

The application comes with pre-seeded users for testing:

### Admin User
- **Email**: admin@moonchild.com
- **Password**: password
- **Role**: Admin

### Customer User
- **Email**: customer@moonchild.com
- **Password**: password
- **Role**: Customer

## Database Structure

### Tables
- `users` - User accounts and authentication
- `products` - Product catalog
- `cart_items` - Shopping cart items
- `orders` - Customer orders
- `order_items` - Items within orders
- `messages` - User messaging system

### Key Features
- **User Management**: Registration, login, profile management
- **Product Catalog**: Categories, search, filtering
- **Shopping Cart**: Add/remove items, quantity management
- **Order Processing**: Checkout, order tracking
- **Admin Panel**: Product management, order management

## Routes

### Public Routes
- `/` - Homepage
- `/products` - Product catalog
- `/products/{product}` - Product details
- `/login` - User login
- `/register` - User registration

### Authenticated Routes
- `/cart` - Shopping cart
- `/orders` - User orders
- `/profile` - User profile

### Admin Routes
- `/admin/dashboard` - Admin dashboard
- `/admin/products` - Product management
- `/admin/orders` - Order management

## Development

### Building Assets
```bash
# Development
npm run dev

# Production
npm run build
```

### Running Tests
```bash
php artisan test
```

### Database Migrations
```bash
# Create new migration
php artisan make:migration create_table_name

# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback
```

## Customization

### Styling
- Edit `resources/css/app.css` for custom styles
- Modify `tailwind.config.cjs` for theme customization
- Update component classes in Blade templates

### Adding Features
- Controllers: `app/Http/Controllers/`
- Models: `app/Models/`
- Views: `resources/views/`
- Routes: `routes/web.php`

## Security Features

- CSRF protection enabled
- SQL injection prevention with Eloquent ORM
- XSS protection with Blade templating
- Secure authentication with Laravel Breeze
- Input validation and sanitization

## Performance

- Database query optimization with Eloquent relationships
- Asset compilation and minification with Vite
- Caching support for improved performance
- Responsive images and lazy loading

## Support

For issues and questions:
1. Check the Laravel documentation
2. Review the Tailwind CSS documentation
3. Check the application logs in `storage/logs/`

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
