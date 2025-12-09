# MultiPackage - Enterprise Package & Delivery Management System

<div align="center">

> 🔄 **REMASTER VERSION**: This is a remastered version of the original project. Some features have been modified or removed for privacy reasons, and new functionality has been added to enhance the overall experience.

**Modern, scalable logistics platform built with Laravel 12 & Vue 3**

[![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![Vue](https://img.shields.io/badge/Vue-3.5-4FC08D?style=flat&logo=vue.js)](https://vuejs.org)
[![TypeScript](https://img.shields.io/badge/TypeScript-5.2-3178C6?style=flat&logo=typescript)](https://www.typescriptlang.org)
[![Inertia](https://img.shields.io/badge/Inertia.js-2.0-9553E9?style=flat)](https://inertiajs.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

</div>

---

## Table of Contents

- [Overview](#overview)
- [Key Features](#key-features)
- [Technology Stack](#technology-stack)
- [Architecture](#architecture)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Development](#development)
- [Project Structure](#project-structure)
- [Testing](#testing)
- [Deployment](#deployment)
- [API Documentation](#api-documentation)
- [Contributing](#contributing)

---

## Overview

**MultiPackage** is an enterprise-grade logistics management platform designed for companies handling package delivery operations across multiple branches. It provides real-time tracking, role-based access control, automated notifications, and comprehensive analytics.

### Built For

- Logistics companies managing multi-branch operations
- E-commerce platforms requiring delivery tracking
- Courier services needing centralized package management
- Enterprises requiring granular permission systems

### Why This Stack?

This project leverages **Inertia.js** to create a modern SPA experience without building a separate API, combining Laravel's robust backend capabilities with Vue's reactive frontend - delivering sub-50ms page transitions with server-side validation and authentication.

---

## Key Features

### Core Functionality

- **Multi-Tenant Architecture** - Company and branch isolation with role-based access
- **Package Lifecycle Management** - From creation to delivery with status tracking
- **Delivery Operations** - Real-time location updates, batch operations, status management
- **Smart Notifications** - Configurable push notifications for status changes
- **Role-Based Access Control (RBAC)** - Granular permissions via Spatie Permission
- **Real-Time Dashboard** - Charts.js powered analytics with live metrics
- **Dark/Light Theme** - User preference persistence with CSS variables

### Technical Highlights

- **SSR Ready** - Server-Side Rendering support for improved SEO and initial load
- **Type-Safe** - Full TypeScript coverage with strict mode
- **Accessible UI** - Radix Vue primitives for WCAG 2.1 compliance
- **Optimistic Updates** - Inertia.js preserveScroll and preserveState
- **Queue System** - Background job processing with Laravel queues
- **Public Tracking** - Anonymous package tracking via unique codes

---

## Technology Stack

### Backend

| Technology | Version | Purpose |
|-----------|---------|---------|
| **PHP** | 8.2+ | Runtime environment |
| **Laravel** | 12.0 | Application framework |
| **Inertia.js** | 2.0 | Server-driven SPA adapter |
| **Laravel Sanctum** | 4.0 | API authentication (token-based) |
| **Spatie Permission** | 6.4 | Role and permission management |
| **Ziggy** | 2.4 | JavaScript route helper |
| **Pest** | 3.7 | Testing framework |
| **MySQL/SQLite** | - | Primary database (SQLite for dev) |

### Frontend

| Technology | Version | Purpose |
|-----------|---------|---------|
| **Vue** | 3.5.13 | Progressive JavaScript framework |
| **TypeScript** | 5.2.2 | Static typing |
| **Vite** | 6.2.0 | Build tool and dev server |
| **Tailwind CSS** | 3.4.1 | Utility-first CSS framework |
| **Radix Vue** | 1.9.11 | Unstyled accessible components |
| **Headless UI** | 1.7.23 | Accessible component behaviors |
| **Chart.js** | 4.4.8 | Data visualization |
| **Lucide Vue** | 0.468.0 | Icon system |
| **VueUse** | 12.0.0 | Composition utilities |

### Development Tools

```json
{
  "linting": "ESLint 9 + TypeScript ESLint",
  "formatting": "Prettier 3.4 + Tailwind plugin",
  "type-checking": "vue-tsc",
  "css-processing": "PostCSS + Autoprefixer",
  "dev-server": "Vite HMR + Laravel Serve",
  "testing": "Pest + Laravel Testing utilities"
}
```

---

## Architecture

### Application Pattern

```
┌─────────────────────────────────────────────────────────┐
│                      Browser (Vue 3)                     │
│  ┌──────────────────────────────────────────────────┐  │
│  │  Pages (Inertia Components)                       │  │
│  │    ├─ Dashboard.vue                               │  │
│  │    ├─ Packages/Index.vue                          │  │
│  │    └─ Deliveries/Show.vue                         │  │
│  └──────────────────────────────────────────────────┘  │
│                          ▲                               │
│                          │ Props (JSON)                  │
│                          │                               │
└──────────────────────────┼───────────────────────────────┘
                           │
                           │ HTTP (POST/GET/PUT/DELETE)
                           │
┌──────────────────────────▼───────────────────────────────┐
│                  Laravel Application                      │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Routes (web.php) ─► Controllers                  │   │
│  │                        │                           │   │
│  │                        ▼                           │   │
│  │  ┌─────────────────────────────────────┐         │   │
│  │  │  Eloquent Models & Relationships     │         │   │
│  │  │    ├─ Company hasMany Branch         │         │   │
│  │  │    ├─ Branch hasMany Package         │         │   │
│  │  │    └─ Delivery hasMany Package       │         │   │
│  │  └─────────────────────────────────────┘         │   │
│  │                        │                           │   │
│  │                        ▼                           │   │
│  │  Inertia::render('Page', $props)                  │   │
│  └──────────────────────────────────────────────────┘   │
│                                                           │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Middleware Pipeline                              │   │
│  │    ├─ Authentication (Sanctum)                    │   │
│  │    ├─ Authorization (Spatie)                      │   │
│  │    ├─ HandleInertiaRequests                       │   │
│  │    └─ HandleAppearance                            │   │
│  └──────────────────────────────────────────────────┘   │
│                                                           │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Queue System (Jobs)                              │   │
│  │    └─ Notification Broadcasting                   │   │
│  └──────────────────────────────────────────────────┘   │
└───────────────────────────────────────────────────────────┘
                           │
                           ▼
                    ┌──────────────┐
                    │   Database   │
                    │ MySQL/SQLite │
                    └──────────────┘
```

### Key Architectural Decisions

#### 1. Inertia.js Over Traditional SPA

**Choice**: Monolithic approach with Inertia.js
**Rationale**:
- No need for separate REST API layer (faster development)
- Server-side routing and authorization (better security)
- Reduced boilerplate (no API controllers, transformers, etc.)
- Sub-50ms page transitions with persistent layouts
- SSR support for SEO without Node.js server

**Trade-offs**:
- Not suitable for mobile apps (no API endpoints by default)
- Tighter coupling between frontend and backend
- Requires PHP server for all requests

#### 2. Composition API + TypeScript

**Choice**: Vue 3 Composition API with TypeScript strict mode
**Rationale**:
- Better type inference than Options API
- Composables enable code reuse (see `composables/useAppearance.ts`)
- Easier to test and reason about
- Better IDE support (IntelliJ, VSCode)

#### 3. Radix Vue + Tailwind (No Component Library)

**Choice**: Headless components + custom styling
**Rationale**:
- Full design control without fighting library defaults
- Smaller bundle size (only used components)
- WCAG 2.1 accessibility built-in
- Easier to maintain consistent brand

#### 4. Queue-Based Notifications

**Choice**: Database queue driver for notifications
**Rationale**:
- Non-blocking user operations
- Retry mechanism for failed notifications
- No Redis dependency (simpler dev setup)
- Can upgrade to Redis/SQS in production

---

## Prerequisites

### Required Software

```bash
PHP >= 8.2
Composer >= 2.0
Node.js >= 20.x (LTS)
npm >= 10.x
MySQL >= 8.0 or SQLite 3
```

### Recommended Extensions

**PHP Extensions:**
```bash
php-mbstring
php-xml
php-pdo
php-pdo-mysql (or php-pdo-sqlite)
php-curl
php-zip
php-bcmath
php-intl
```

**Development Tools:**
```bash
Git
VSCode or PhpStorm
Postman or Insomnia (API testing)
```

---

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url> multipackage
cd multipackage
```

### 2. Install Dependencies

```bash
# PHP dependencies
composer install

# Node dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Database

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=multipackage
DB_USERNAME=root
DB_PASSWORD=your_password
```

**For development (SQLite):**

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### 5. Run Migrations & Seeders

```bash
# Create SQLite file (if using SQLite)
touch database/database.sqlite

# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed
```

### 6. Build Frontend Assets

```bash
# Development build
npm run dev

# Production build
npm run build
```

### 7. Start Development Server

**Option A: Simple (Single Command)**

```bash
composer dev
```

This starts:
- PHP development server (http://localhost:8000)
- Queue listener (background jobs)
- Vite dev server (HMR)

**Option B: With SSR Support**

```bash
composer dev:ssr
```

Adds:
- Inertia SSR server
- Log streaming (Laravel Pail)

**Option C: Manual**

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Queue worker
php artisan queue:listen

# Terminal 3: Vite dev server
npm run dev
```

### 8. Access the Application

```
http://localhost:8000
```

**Default Credentials** (if seeded):

```
Email: admin@example.com
Password: password
```

---

## Development

### Project Structure

```
multiPackage/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Request handlers
│   │   │   ├── Auth/             # Authentication controllers
│   │   │   ├── BranchController.php
│   │   │   ├── CompanyController.php
│   │   │   ├── DeliveryController.php
│   │   │   ├── NotificationController.php
│   │   │   ├── PackageController.php
│   │   │   ├── RoleController.php
│   │   │   └── UserController.php
│   │   ├── Middleware/           # HTTP middleware
│   │   │   ├── HandleAppearance.php
│   │   │   └── HandleInertiaRequests.php
│   │   └── Requests/             # Form request validation
│   ├── Models/                   # Eloquent models
│   │   ├── Branch.php
│   │   ├── Company.php
│   │   ├── Delivery.php
│   │   ├── DeliveryLocation.php
│   │   ├── Package.php
│   │   ├── User.php
│   │   └── Traits/               # Model traits
│   │       ├── SendsLocationNotifications.php
│   │       └── SendsPackageNotifications.php
│   ├── Notifications/            # Notification classes
│   └── Providers/                # Service providers
│
├── resources/
│   ├── js/
│   │   ├── app.ts                # Client entry point
│   │   ├── ssr.ts                # SSR entry point
│   │   ├── components/           # Vue components
│   │   │   ├── ui/               # Shadcn-vue components
│   │   │   │   ├── button/
│   │   │   │   ├── card/
│   │   │   │   ├── dialog/
│   │   │   │   ├── dropdown-menu/
│   │   │   │   ├── form/
│   │   │   │   └── ...
│   │   │   ├── AppShell.vue      # Application shell
│   │   │   ├── AppSidebar.vue    # Navigation sidebar
│   │   │   └── ThemeToggle.vue   # Dark mode toggle
│   │   ├── composables/          # Composition functions
│   │   │   ├── useAppearance.ts
│   │   │   └── useInitials.ts
│   │   ├── layouts/              # Page layouts
│   │   │   ├── AppLayout.vue
│   │   │   └── AuthLayout.vue
│   │   ├── lib/                  # Utility functions
│   │   │   └── utils.ts
│   │   ├── pages/                # Inertia pages
│   │   │   ├── auth/             # Authentication pages
│   │   │   ├── Branches/         # Branch management
│   │   │   ├── Companies/        # Company management
│   │   │   ├── Deliveries/       # Delivery management
│   │   │   ├── Notifications/    # Notification center
│   │   │   ├── Packages/         # Package management
│   │   │   ├── Roles/            # Role management
│   │   │   ├── settings/         # User settings
│   │   │   ├── Users/            # User management
│   │   │   ├── Dashboard.vue
│   │   │   └── Welcome.vue
│   │   └── types/                # TypeScript definitions
│   │       ├── generated.d.ts    # Laravel Ziggy routes
│   │       └── index.d.ts        # Custom types
│   └── css/
│       └── app.css               # Tailwind + custom styles
│
├── routes/
│   ├── web.php                   # Web routes (Inertia)
│   ├── api.php                   # API routes (REST)
│   ├── auth.php                  # Authentication routes
│   ├── notifications.php         # Notification routes
│   └── settings.php              # Settings routes
│
├── database/
│   ├── migrations/               # Database migrations
│   ├── factories/                # Model factories
│   └── seeders/                  # Database seeders
│
├── tests/                        # Pest test suite
│   ├── Feature/                  # Feature tests
│   └── Unit/                     # Unit tests
│
├── config/                       # Laravel configuration
├── public/                       # Public assets (entry point)
├── storage/                      # File storage
│   ├── app/
│   ├── framework/
│   └── logs/
│
├── .env                          # Environment configuration
├── composer.json                 # PHP dependencies
├── package.json                  # Node dependencies
├── vite.config.ts                # Vite configuration
├── tailwind.config.js            # Tailwind configuration
├── tsconfig.json                 # TypeScript configuration
└── phpunit.xml                   # Test configuration
```

### Common Development Tasks

#### Adding a New Page

1. **Create Vue Component** (`resources/js/pages/Example.vue`):

```vue
<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'

interface Props {
  title: string
}

defineProps<Props>()
</script>

<template>
  <AppLayout>
    <Head :title="title" />
    <div>
      <h1>{{ title }}</h1>
    </div>
  </AppLayout>
</template>
```

2. **Add Route** (`routes/web.php`):

```php
Route::get('/example', function () {
    return Inertia::render('Example', [
        'title' => 'Example Page',
    ]);
})->name('example');
```

3. **Add Navigation** (`resources/js/components/AppSidebar.vue`):

```vue
<SidebarMenuButton as-child>
  <Link :href="route('example')">
    <Icon />
    <span>Example</span>
  </Link>
</SidebarMenuButton>
```

#### Creating a New Model

```bash
# Generate model with migration
php artisan make:model Product -m

# Generate with factory and seeder
php artisan make:model Product -mfs

# Generate with controller (resource)
php artisan make:model Product -mcr
```

#### Adding a New Component

```bash
# Using shadcn-vue CLI
npx shadcn@latest add [component-name]

# Example: Add a badge component
npx shadcn@latest add badge
```

#### Working with Permissions

```php
// In your controller
public function store(Request $request)
{
    // Check permission
    if (!auth()->user()->can('create packages')) {
        abort(403);
    }

    // Or use middleware
}

// In routes
Route::post('/packages', [PackageController::class, 'store'])
    ->middleware('permission:create packages');
```

### Code Style

#### PHP (Laravel Pint)

```bash
# Fix code style
./vendor/bin/pint

# Check without fixing
./vendor/bin/pint --test
```

#### JavaScript/TypeScript (ESLint + Prettier)

```bash
# Lint and fix
npm run lint

# Format code
npm run format

# Check formatting
npm run format:check
```

### Type Checking

```bash
# Type check Vue components
npx vue-tsc --noEmit
```

### Route Generation

After adding new routes, regenerate TypeScript definitions:

```bash
php artisan ziggy:generate resources/js/types/generated.d.ts
```

---

## Testing

### Running Tests

```bash
# Run all tests
php artisan test

# Run with Pest directly
./vendor/bin/pest

# Run specific test file
php artisan test tests/Feature/PackageTest.php

# Run with coverage
php artisan test --coverage
```

### Writing Tests

**Example Feature Test** (`tests/Feature/PackageTest.php`):

```php
use App\Models\Package;
use App\Models\User;

test('authenticated user can create package', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('packages.store'), [
            'tracking_code' => 'PKG123',
            'recipient_name' => 'John Doe',
            // ...
        ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('packages', [
        'tracking_code' => 'PKG123',
    ]);
});

test('unauthenticated user cannot create package', function () {
    $response = $this->post(route('packages.store'), []);

    $response->assertRedirect(route('login'));
});
```

### Test Database

Tests use separate database (configured in `phpunit.xml`):

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

---

## Deployment

### Production Build

```bash
# Install production dependencies only
composer install --optimize-autoloader --no-dev

# Build frontend assets
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force
```

### Environment Configuration

Critical `.env` settings for production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-secure-password

# Queue (use Redis in production)
QUEUE_CONNECTION=redis
REDIS_HOST=your-redis-host

# Session
SESSION_DRIVER=redis
SESSION_LIFETIME=120

# Cache
CACHE_DRIVER=redis

# Mail
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
```

### Server Requirements

**Nginx Configuration Example:**

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/multipackage/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Queue Worker (Supervisor)

**Supervisor Configuration** (`/etc/supervisor/conf.d/multipackage-worker.conf`):

```ini
[program:multipackage-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/multipackage/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=4
redirect_stderr=true
stdout_logfile=/var/www/multipackage/storage/logs/worker.log
stopwaitsecs=3600
```

Start the worker:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start multipackage-worker:*
```

### Task Scheduler

Add to crontab:

```bash
* * * * * cd /var/www/multipackage && php artisan schedule:run >> /dev/null 2>&1
```

### SSL Certificate (Let's Encrypt)

```bash
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

---

## API Documentation

### Authentication

All API routes use **Laravel Sanctum** token authentication.

**Generate Token:**

```bash
POST /api/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password"
}
```

**Response:**

```json
{
  "token": "1|abcdef123456...",
  "user": { ... }
}
```

**Use Token:**

```bash
Authorization: Bearer 1|abcdef123456...
```

### API Endpoints

#### Notifications

```bash
# Get user notifications
GET /api/notifications

# Mark as read
POST /api/notifications/{id}/read

# Mark all as read
POST /api/notifications/read-all

# Delete notification
DELETE /api/notifications/{id}
```

#### Public Tracking

```bash
# Track package by code
GET /api/packages/{tracking_code}/track

Response:
{
  "tracking_code": "PKG123",
  "status": "in_transit",
  "recipient_name": "John Doe",
  "current_location": { ... }
}
```

---

## Contributing

### Development Workflow

1. **Fork the repository**
2. **Create a feature branch**
   ```bash
   git checkout -b feature/amazing-feature
   ```

3. **Make your changes**
   - Follow code style guidelines
   - Write tests for new features
   - Update documentation

4. **Run tests**
   ```bash
   composer test
   npm run lint
   ```

5. **Commit your changes**
   ```bash
   git commit -m "feat: add amazing feature"
   ```

6. **Push to your fork**
   ```bash
   git push origin feature/amazing-feature
   ```

7. **Open a Pull Request**

### Commit Convention

Follow [Conventional Commits](https://www.conventionalcommits.org/):

```
feat: add user export functionality
fix: resolve package status update bug
docs: update API documentation
style: format code with Pint
refactor: simplify delivery controller logic
test: add tests for branch creation
chore: update dependencies
```

### Code Review Checklist

- [ ] Tests pass (`php artisan test`)
- [ ] Code style is consistent (`./vendor/bin/pint`)
- [ ] TypeScript compiles (`npx vue-tsc --noEmit`)
- [ ] No console errors in browser
- [ ] Documentation updated
- [ ] Migrations are reversible
- [ ] No sensitive data in commits

---

## Performance Optimization

### Frontend

- **Code Splitting**: Automatic via Vite dynamic imports
- **Asset Optimization**: Vite minifies JS/CSS automatically
- **Image Optimization**: Use WebP format with fallbacks
- **Lazy Loading**: Use `v-lazy` for images and components

### Backend

- **Query Optimization**:
  ```php
  // Use eager loading to prevent N+1
  $packages = Package::with(['branch', 'delivery'])->get();

  // Use select to fetch only needed columns
  $users = User::select('id', 'name', 'email')->get();
  ```

- **Caching**:
  ```php
  // Cache expensive queries
  $companies = Cache::remember('companies', 3600, function () {
      return Company::with('branches')->get();
  });
  ```

- **Database Indexing**: Add indexes to frequently queried columns
  ```php
  $table->index('tracking_code');
  $table->index(['branch_id', 'status']);
  ```

### Production Recommendations

1. **Enable OPcache** (PHP)
2. **Use Redis** for sessions, cache, and queues
3. **Enable Gzip** compression (Nginx/Apache)
4. **Use CDN** for static assets
5. **Implement HTTP/2** or HTTP/3
6. **Enable Laravel Octane** for extreme performance

---

## Troubleshooting

### Common Issues

#### 1. Inertia Version Mismatch

**Error**: `Inertia version mismatch`

**Solution**:
```bash
php artisan cache:clear
npm run build
```

#### 2. Queue Jobs Not Processing

**Check**:
```bash
# Verify queue worker is running
php artisan queue:work --once

# Check failed jobs
php artisan queue:failed
```

#### 3. TypeScript Errors

```bash
# Regenerate Ziggy types
php artisan ziggy:generate resources/js/types/generated.d.ts

# Clear TypeScript cache
rm -rf node_modules/.vite
npm run dev
```

#### 4. Permission Denied Errors

```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### 5. Styles Not Updating

```bash
# Clear Tailwind cache
rm -rf node_modules/.cache
npm run dev
```

---

## Security

### Reporting Vulnerabilities

Please email security@yourdomain.com with:
- Description of the vulnerability
- Steps to reproduce
- Potential impact

**Do not** open public issues for security vulnerabilities.

### Security Best Practices

This application implements:

- ✅ CSRF protection (Laravel's built-in)
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS protection (Vue's template escaping)
- ✅ Authentication throttling (rate limiting)
- ✅ Password hashing (Bcrypt)
- ✅ Secure session management
- ✅ CORS configuration
- ✅ Content Security Policy headers
- ✅ HTTPOnly cookies

---

## License

This project is licensed under the **MIT License**.

```
Copyright (c) 2025

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework
- [Vue.js](https://vuejs.org) - The Progressive JavaScript Framework
- [Inertia.js](https://inertiajs.com) - Modern Monolith Architecture
- [Tailwind CSS](https://tailwindcss.com) - Utility-First CSS Framework
- [Radix Vue](https://www.radix-vue.com) - Unstyled, Accessible Components
- [Spatie](https://spatie.be/open-source) - Laravel Permission Package

---

## Support

- **Documentation**: [Link to your docs]
- **Issues**: [GitHub Issues](https://github.com/yourrepo/issues)
- **Discussions**: [GitHub Discussions](https://github.com/yourrepo/discussions)
- **Email**: support@yourdomain.com

---

<div align="center">

**Built with ❤️ using Laravel & Vue**

[⬆ Back to Top](#multipackage---enterprise-package--delivery-management-system)

</div>
