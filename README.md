# Laravel Multi-Tenancy Application

A modern Laravel application with multi-tenancy support, allowing you to serve multiple tenants (customers/organizations) from a single application instance using a 2-database architecture for data isolation.

## ✨ Features

- **Multi-Tenancy Architecture**: 2-database system with central and tenant databases
- **Domain-Based Tenant Identification**: Each tenant can have their own domain/subdomain
- **Authentication System**: Built with Laravel Fortify
- **Modern UI**: Livewire components with Flux UI library
- **Two-Factor Authentication**: Enhanced security for users
- **Real-time Interface**: Reactive components with Livewire
- **Testing Suite**: Comprehensive tests with Pest PHP

## 📋 Requirements

- PHP >= 8.2
- Composer
- Node.js & npm/yarn
- MySQL/PostgreSQL/SQLite
- Web server (Apache/Nginx)

## 🔧 Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel-tenancy
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure your database**

   Edit `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravel_tenancy
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Set up central domain**

   Configure your central domain in `.env`:
   ```env
   CENTRAL_DOMAIN=laravel-tenancy.test
   ```

7. **Run migrations**
   ```bash
   php artisan migrate
   ```

8. **Build frontend assets**
   ```bash
   npm run build
   # or for development with hot reload
   npm run dev
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```

## ⚙️ Configuration

### Tenancy Configuration

The tenancy configuration is located in `config/tenancy.php`. Key settings include:

- **Tenant Model**: `App\Models\Tenant`
- **Domain Model**: `Stancl\Tenancy\Database\Models\Domain`
- **ID Generator**: UUID-based tenant identification
- **Central Domains**: Domains that host the central application

### Creating Tenants

You can create tenants programmatically:

```php
use App\Models\Tenant;

$tenant = Tenant::create([
    'id' => 'customer1',
]);

$tenant->domains()->create([
    'domain' => 'customer1.yourapp.com',
]);
```

Or via Tinker:
```bash
php artisan tinker
>>> $tenant = Tenant::create(['id' => 'acme'])
>>> $tenant->domains()->create(['domain' => 'acme.localhost'])
```

## 📁 Project Structure

```
├── app/
│   ├── Actions/           # Business logic actions
│   ├── Console/           # Artisan commands
│   ├── Http/
│   │   └── Controllers/   # HTTP controllers
│   ├── Livewire/          # Livewire components
│   ├── Models/            # Eloquent models
│   │   ├── Product.php
│   │   ├── Tenant.php     # Tenant model
│   │   └── User.php
│   ├── Providers/         # Service providers
│   └── Tenancy/           # Tenancy-specific code
├── config/                # Configuration files
│   └── tenancy.php        # Tenancy configuration
├── database/
│   ├── migrations/        # Database migrations
│   │   └── tenant/        # Tenant-specific migrations
│   └── seeders/           # Database seeders
├── resources/
│   ├── css/               # Stylesheets
│   ├── js/                # JavaScript files
│   └── views/             # Blade templates
├── routes/
│   ├── web.php            # Central app routes
│   ├── tenant.php         # Tenant-specific routes
│   ├── settings.php       # Settings routes
│   └── console.php        # Console routes
└── tests/                 # Test files
    ├── Feature/           # Feature tests
    └── Unit/              # Unit tests
```

## 🧪 Testing

This project uses Pest PHP for testing. Run tests with:

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test --filter=TestName

# Run with coverage
php artisan test --coverage
```

## 🛠️ Development

### Code Style

Format code using Laravel Pint:
```bash
./vendor/bin/pint
```

### Asset Compilation

Development mode with hot reload:
```bash
npm run dev
```

Build for production:
```bash
npm run build
```

### IDE Helper

Generate IDE helper files:
```bash
php artisan ide-helper:generate
php artisan ide-helper:models
php artisan ide-helper:meta
```

## 🔐 Authentication

The application uses Laravel Fortify for authentication, which provides:
- Login / Logout
- Registration
- Password Reset
- Email Verification
- Two-Factor Authentication

## 🌐 How Multi-Tenancy Works

This application uses a **2-database architecture** for multi-tenancy:

### Database Architecture

**1. Central Database**
- Stores tenant records (tenant IDs, metadata)
- Stores domain mappings (which domain belongs to which tenant)
- Manages tenant configuration
- Contains tenant-specific database connection information
- Always active when accessing the central domain

**2. Tenant Database**
- Separate database context for all tenant data
- Contains tenant-specific tables (users, products, orders, etc.)
- Dynamically switched based on the incoming domain
- Keeps tenant data isolated from central app data

### How It Works

1. **Domain Request**: User visits `tenant1.yourapp.com`
2. **Tenant Identification**: Middleware checks the domain in the central database
3. **Context Switching**: Application switches database connection to tenant database
4. **Data Access**: All queries now run against the tenant database
5. **Isolated Operations**: Tenant only sees their own data

### Tenant Lifecycle

1. **Create Tenant**: Insert tenant record in central database
   ```php
   $tenant = Tenant::create(['id' => 'acme']);
   ```

2. **Assign Domain**: Link domain to tenant in central database
   ```php
   $tenant->domains()->create(['domain' => 'acme.yourapp.com']);
   ```

3. **Database Context**: When user visits the domain, app switches to tenant database

4. **Migration**: Tenant-specific migrations run in tenant database context

5. **Access**: Users access via their domain with isolated data

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

## 📧 Support

For support, email your-email@example.com or create an issue in the repository.

---

**Built with ❤️ using Laravel & Livewire**
