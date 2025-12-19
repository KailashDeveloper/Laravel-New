# Laravel Fresh Project

This is a fresh Laravel installation with Docker support, ready for new development.

## 🚀 Quick Start

### Prerequisites
- Docker and Docker Compose installed on your system

### Installation Steps

1. **Clone or use this repository**

2. **Start Docker containers**
   ```bash
   docker-compose -f compose.dev.yaml up -d
   ```

3. **Install PHP dependencies**
   ```bash
   docker-compose -f compose.dev.yaml exec workspace composer install
   ```

4. **Set up environment**
   ```bash
   # Copy environment file if not exists
   cp .env.example .env
   
   # Generate application key
   docker-compose -f compose.dev.yaml exec workspace php artisan key:generate
   ```

5. **Install Node dependencies and build assets**
   ```bash
   docker-compose -f compose.dev.yaml exec workspace npm install
   docker-compose -f compose.dev.yaml exec workspace npm run dev
   ```

6. **Run migrations**
   ```bash
   docker-compose -f compose.dev.yaml exec workspace php artisan migrate
   ```

7. **Access the application**
   - Web Application: http://localhost:8087
   - phpMyAdmin: http://localhost:8088

## 📦 What's Included

- **Laravel 10** - Latest Laravel framework
- **Docker Setup** - Complete containerized environment
  - PHP 8.2
  - Nginx
  - MySQL 8.0
  - Memcached
  - phpMyAdmin
- **Tailwind CSS** - Modern utility-first CSS framework
- **Vite** - Fast frontend build tool

## 🏗️ Project Structure

```
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Controller.php
│   └── Models/
│       └── User.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views/
│       └── welcome.blade.php
├── routes/
│   ├── api.php
│   ├── web.php
│   └── console.php
├── docker/
├── compose.dev.yaml
├── compose.prod.yaml
└── README.md
```

## 🛠️ Development

### Running Artisan Commands
```bash
docker-compose -f compose.dev.yaml exec workspace php artisan [command]
```

### Creating Controllers
```bash
docker-compose -f compose.dev.yaml exec workspace php artisan make:controller YourController
```

### Creating Models
```bash
docker-compose -f compose.dev.yaml exec workspace php artisan make:model YourModel -m
```

### Creating Migrations
```bash
docker-compose -f compose.dev.yaml exec workspace php artisan make:migration create_your_table
```

## 🗄️ Database

- **Host**: mysql (from container) or localhost (from host machine)
- **Port**: 3306
- **Database**: laravel_db (configure in .env)
- **Username**: laravel_user (configure in .env)
- **Password**: laravel_password (configure in .env)

Access phpMyAdmin at http://localhost:8088 for database management.

## 🎨 Frontend Development

### Watch for changes
```bash
docker-compose -f compose.dev.yaml exec workspace npm run dev
```

### Build for production
```bash
docker-compose -f compose.dev.yaml exec workspace npm run build
```

## 📝 Routes

- **Web Routes**: `routes/web.php`
- **API Routes**: `routes/api.php`
- **Console Routes**: `routes/console.php`

## 🔒 Environment Variables

Key environment variables in `.env`:

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8087

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_password
```

## 🧪 Testing

```bash
docker-compose -f compose.dev.yaml exec workspace php artisan test
```

## 🚢 Production Deployment

For production deployment, use:
```bash
docker-compose -f compose.prod.yaml up -d
```

Make sure to:
- Set `APP_DEBUG=false` in production
- Configure proper database credentials
- Set up SSL certificates
- Configure proper caching

## 📚 Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Docker Documentation](https://docs.docker.com)

## 🤝 Contributing

1. Create a new branch for your feature
2. Make your changes
3. Test thoroughly
4. Submit a pull request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

**Happy Coding! 🎉**
