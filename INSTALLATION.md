# Laravel Docker Installation Guide

This guide provides step-by-step instructions to install, build, and run the Laravel application with Docker, including all services and dependencies.

## 📋 Prerequisites

Before starting, ensure you have the following installed on your system:

- **Docker Desktop** (latest version)
- **Docker Compose** (included with Docker Desktop)
- **Git** (for cloning repositories)
- **Terminal/Command Line** access

### System Requirements
- **RAM**: Minimum 4GB (8GB recommended)
- **Storage**: At least 5GB free space
- **OS**: macOS, Linux, or Windows with WSL2

## 📁 Project Structure

```
my-laravel-app/
├── app/                     # Laravel application files
├── bootstrap/               # Laravel bootstrap files
├── config/                  # Configuration files
├── database/                # Database migrations, seeders, factories
├── public/                  # Web accessible files
├── resources/               # Views, assets, language files
├── routes/                  # Route definitions
├── storage/                 # Logs, cache, sessions
├── vendor/                  # Composer dependencies
├── docker/                  # Docker configuration
│   ├── common/
│   │   └── php-fpm/
│   │       └── Dockerfile   # Common PHP-FPM Dockerfile
│   ├── development/
│   │   ├── php-fpm/
│   │   │   └── entrypoint.sh # Development PHP-FPM entrypoint
│   │   ├── workspace/
│   │   │   └── Dockerfile   # Development workspace
│   │   └── nginx/
│   │       ├── Dockerfile   # Nginx Dockerfile
│   │       └── nginx.conf   # Nginx configuration
│   └── production/          # Production-specific configs
├── compose.dev.yaml         # Development Docker Compose
├── compose.prod.yaml        # Production Docker Compose
├── .dockerignore           # Docker ignore file
├── .env                    # Environment variables
├── package.json            # Node.js dependencies
├── tailwind.config.js      # Tailwind CSS configuration
├── vite.config.js          # Vite build configuration
└── README.md               # This file
```

## 🐳 Services Included

- **Laravel Application** (PHP 8.2-FPM)
- **Nginx** (Web Server)
- **MySQL 8.0** (Database)
- **phpMyAdmin** (Database Management)
- **Memcached** (Caching)
- **Workspace** (Development container with Node.js, Composer, etc.)
- **Tailwind CSS** (Utility-first CSS framework)
- **Vite** (Fast build tool for assets)

## 🚀 Installation Steps

### Step 1: Navigate to Project Directory

```bash
cd "/path/to/your/project/my-laravel-app"
```

### Step 2: Build Docker Containers

```bash
# Build all containers (first time setup)
docker-compose -f compose.dev.yaml build

# Or build specific services
docker-compose -f compose.dev.yaml build nginx
docker-compose -f compose.dev.yaml build workspace
```

### Step 3: Start Docker Services

```bash
# Start all services in detached mode
docker-compose -f compose.dev.yaml up -d

# Or start with logs visible
docker-compose -f compose.dev.yaml up
```

### Step 4: Install PHP Dependencies

```bash
# Install Composer dependencies
docker-compose -f compose.dev.yaml exec workspace composer install
```

### Step 5: Install Node.js Dependencies

```bash
# Install npm packages (Tailwind CSS, Vite, etc.)
docker-compose -f compose.dev.yaml exec workspace npm install
```

### Step 6: Generate Application Key

```bash
# Generate Laravel application key
docker-compose -f compose.dev.yaml exec workspace php artisan key:generate
```

### Step 7: Build Frontend Assets

```bash
# Build CSS and JavaScript assets
docker-compose -f compose.dev.yaml exec workspace npm run build

# For development with hot reload
docker-compose -f compose.dev.yaml exec workspace npm run dev
```

### Step 8: Set Up Database

```bash
# Run database migrations
docker-compose -f compose.dev.yaml exec workspace php artisan migrate

# Optional: Seed database with sample data
docker-compose -f compose.dev.yaml exec workspace php artisan db:seed
```

### Step 9: Clear Caches (if needed)

```bash
# Clear all Laravel caches
docker-compose -f compose.dev.yaml exec workspace php artisan config:clear
docker-compose -f compose.dev.yaml exec workspace php artisan cache:clear
docker-compose -f compose.dev.yaml exec workspace php artisan route:clear
docker-compose -f compose.dev.yaml exec workspace php artisan view:clear
```

## 🌐 Access URLs

After successful installation, access your application at:

- **Laravel Application**: http://localhost:8087
- **phpMyAdmin**: http://localhost:8088
- **API Status**: http://localhost:8087/api/status
- **Health Check**: http://localhost:8087/health

## 🗄️ Database Configuration

### MySQL Connection Details:
- **Host**: `mysql` (from containers) or `localhost` (from host)
- **Port**: 3306
- **Database**: laravel
- **Username**: laravel
- **Password**: secret
- **Root Password**: root

### phpMyAdmin Access:
- **URL**: http://localhost:8088
- **Username**: root
- **Password**: root

## 🔧 Cache Management

### Clear All Caches
```bash
# Clear Laravel caches
docker-compose -f compose.dev.yaml exec workspace php artisan config:clear
docker-compose -f compose.dev.yaml exec workspace php artisan cache:clear
docker-compose -f compose.dev.yaml exec workspace php artisan route:clear
docker-compose -f compose.dev.yaml exec workspace php artisan view:clear

# Clear Composer cache
docker-compose -f compose.dev.yaml exec workspace composer clear-cache

# Clear npm cache
docker-compose -f compose.dev.yaml exec workspace npm cache clean --force
```

### Rebuild Assets
```bash
# Rebuild frontend assets
docker-compose -f compose.dev.yaml exec workspace npm run build

# Watch for changes (development)
docker-compose -f compose.dev.yaml exec workspace npm run dev
```

## 🛠️ Development Commands

### Access Containers
```bash
# Access workspace container (recommended for development)
docker-compose -f compose.dev.yaml exec workspace bash

# Access Laravel app container
docker-compose -f compose.dev.yaml exec laravel bash

# Access database container
docker-compose -f compose.dev.yaml exec mysql bash
```

### Laravel Artisan Commands
```bash
# Run artisan commands
docker-compose -f compose.dev.yaml exec workspace php artisan [command]

# Examples:
docker-compose -f compose.dev.yaml exec workspace php artisan migrate
docker-compose -f compose.dev.yaml exec workspace php artisan make:controller UserController
docker-compose -f compose.dev.yaml exec workspace php artisan route:list
docker-compose -f compose.dev.yaml exec workspace php artisan tinker
```

### Composer Commands
```bash
# Install packages
docker-compose -f compose.dev.yaml exec workspace composer install
docker-compose -f compose.dev.yaml exec workspace composer update
docker-compose -f compose.dev.yaml exec workspace composer require package-name
docker-compose -f compose.dev.yaml exec workspace composer remove package-name
```

### Node.js/NPM Commands
```bash
# Install packages
docker-compose -f compose.dev.yaml exec workspace npm install
docker-compose -f compose.dev.yaml exec workspace npm install package-name

# Build assets
docker-compose -f compose.dev.yaml exec workspace npm run build
docker-compose -f compose.dev.yaml exec workspace npm run dev

# Watch for changes
docker-compose -f compose.dev.yaml exec workspace npm run watch
```

## 🔄 Container Management

### Stop Services
```bash
# Stop all services
docker-compose -f compose.dev.yaml down

# Stop and remove volumes (⚠️ This will delete database data)
docker-compose -f compose.dev.yaml down -v
```

### Restart Services
```bash
# Restart all services
docker-compose -f compose.dev.yaml restart

# Restart specific service
docker-compose -f compose.dev.yaml restart nginx
docker-compose -f compose.dev.yaml restart laravel
```

### View Logs
```bash
# View logs for all services
docker-compose -f compose.dev.yaml logs -f

# View logs for specific service
docker-compose -f compose.dev.yaml logs -f nginx
docker-compose -f compose.dev.yaml logs -f laravel
docker-compose -f compose.dev.yaml logs -f mysql
```

### Rebuild Containers
```bash
# Rebuild and restart (when Dockerfile changes)
docker-compose -f compose.dev.yaml down
docker-compose -f compose.dev.yaml build
docker-compose -f compose.dev.yaml up -d
```

## 🐛 Troubleshooting

### Common Issues and Solutions

#### Port Already in Use
```bash
# Check what's using the port
lsof -i :8087
lsof -i :8088

# Kill process using the port
sudo kill -9 <PID>
```

#### Permission Issues
```bash
# Fix storage permissions
docker-compose -f compose.dev.yaml exec workspace chmod -R 775 storage
docker-compose -f compose.dev.yaml exec workspace chmod -R 775 bootstrap/cache
```

#### Database Connection Issues
```bash
# Restart MySQL container
docker-compose -f compose.dev.yaml restart mysql

# Check MySQL logs
docker-compose -f compose.dev.yaml logs mysql
```

#### Clear Everything and Start Fresh
```bash
# Stop all containers
docker-compose -f compose.dev.yaml down -v

# Remove Docker images (optional)
docker system prune -a

# Rebuild everything
docker-compose -f compose.dev.yaml build
docker-compose -f compose.dev.yaml up -d

# Reinstall dependencies
docker-compose -f compose.dev.yaml exec workspace composer install
docker-compose -f compose.dev.yaml exec workspace npm install
docker-compose -f compose.dev.yaml exec workspace npm run build
```

## 🚀 Production Deployment

### For Production Environment
```bash
# Use production compose file
docker-compose -f compose.prod.yaml build
docker-compose -f compose.prod.yaml up -d

# Install dependencies for production
docker-compose -f compose.prod.yaml exec workspace composer install --no-dev --optimize-autoloader
docker-compose -f compose.prod.yaml exec workspace npm run build
```

## 📝 Environment Variables

Key environment variables in `.env` file:

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8087

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret

CACHE_DRIVER=memcached
MEMCACHED_HOST=memcached
MEMCACHED_PORT=11211
```

## ✅ Verification Steps

After installation, verify everything is working:

1. **Check containers are running**:
   ```bash
   docker-compose -f compose.dev.yaml ps
   ```

2. **Test application endpoints**:
   - http://localhost:8087/ (Main app)
   - http://localhost:8087/health (Health check)
   - http://localhost:8087/api/status (API status)

3. **Test database connection**:
   - http://localhost:8088 (phpMyAdmin)

4. **Check Laravel is working**:
   ```bash
   docker-compose -f compose.dev.yaml exec workspace php artisan --version
   ```

## 🎯 Next Steps

After successful installation:

1. **Customize the application** for your needs
2. **Add new routes** in `routes/web.php` or `routes/api.php`
3. **Create controllers** using `php artisan make:controller`
4. **Add database models** using `php artisan make:model`
5. **Customize Tailwind CSS** in `tailwind.config.js`
6. **Add new frontend components** in `resources/views/`

## 📞 Support

If you encounter any issues:

1. Check the troubleshooting section above
2. Review Docker and Laravel logs
3. Ensure all prerequisites are installed
4. Verify port availability
5. Check Docker Desktop is running properly

---

**Note**: This installation guide assumes you're setting up a development environment. For production deployment, additional security and optimization steps should be taken.
