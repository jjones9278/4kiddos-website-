# 4Kiddos Event Ticketing Platform

## Project Overview
A comprehensive event management and ticketing platform designed for kid-friendly events. Built with Laravel 12 and Filament 3.3 admin panel. This platform connects event hosts with parents looking for activities for their children.

**Last Updated**: November 16, 2025

## Recent Changes
- **2025-11-16**: Initial project setup on Replit
  - Extracted source code from zip file
  - Configured PostgreSQL database
  - Set up PHP 8.2 and Node.js 20 environment
  - Installed all Composer and NPM dependencies
  - Configured development workflow with Laravel server and Vite
  - Created comprehensive README.md documentation
  - Fixed Tailwind CSS v4 incompatibility with Filament 3.3:
    - Downgraded from Tailwind CSS 4.0 to 3.4.17
    - Removed @tailwindcss/vite plugin (v4-specific)
    - Added autoprefixer and postcss for v3 compatibility
    - Created tailwind.config.js and postcss.config.js
    - Updated app.css and theme.css to use v3 syntax
    - Updated vite.config.js to remove v4-specific imports
    - Excluded cache directories from Vite file watcher to prevent ENOSPC errors
    - Build process now works correctly: `npm run build` succeeds

## Technology Stack

### Backend
- **Framework**: Laravel 12.5.0
- **PHP**: 8.2+
- **Admin Panel**: Filament 3.3
- **Database**: PostgreSQL (Replit managed)
- **Authentication**: Laravel built-in + Spatie Permissions
- **Queue**: Database/Sync driver
- **Cache**: Database

### Frontend
- **Templating**: Blade + Livewire
- **CSS**: Tailwind CSS 3
- **Build Tool**: Vite 6.4.1
- **JavaScript**: Alpine.js (required by Filament/Livewire)

### Third-Party Services
- **Payment Processing**: Stripe
- **PDF Generation**: DomPDF
- **QR Codes**: Bacon QR Code
- **Email**: Configured for log driver (development)

## Project Architecture

### Key Directories
```
├── app/
│   ├── Enums/           # Payment methods, statuses, transaction types
│   ├── Filament/        # Admin panel resources and pages
│   ├── Http/            # Controllers and middleware
│   ├── Livewire/        # Livewire components
│   ├── Mail/            # Email notifications
│   ├── Models/          # Eloquent models
│   ├── Notifications/   # User notifications
│   ├── Observers/       # Model observers
│   ├── Providers/       # Service providers
│   └── Services/        # Business logic services
├── config/              # Laravel configuration files
├── database/
│   ├── migrations/      # Database schema migrations
│   ├── seeders/         # Database seeders
│   └── factories/       # Model factories
├── public/              # Web server document root
│   ├── css/            # Compiled CSS
│   ├── js/             # Compiled JavaScript
│   └── images/         # Public images
├── resources/
│   ├── css/            # Source CSS (Tailwind)
│   ├── js/             # Source JavaScript
│   └── views/          # Blade templates
├── routes/
│   ├── web.php         # Web routes
│   └── console.php     # Artisan commands
├── storage/            # App storage (logs, cache, uploads)
└── tests/              # PHPUnit tests
```

### Core Models
- **User**: System users (admins, hosts, attendees)
- **Event**: Kid-friendly events with categories, pricing, dates
- **EventAttendee**: Registered attendees for events
- **Order**: Ticket purchase orders
- **OrderItem**: Individual tickets in an order
- **Payment**: Payment transactions (Stripe integration)
- **Ticket**: Generated tickets with QR codes
- **BlogPost**: Blog articles for parenting tips
- **BlogCategory**: Blog categorization
- **BlogComment**: User comments on blog posts
- **NewsletterSubscription**: Email newsletter subscribers
- **HostProfile**: Event host profiles and applications
- **SalesInquiry**: Host registration inquiries

### User Roles
1. **Admin**: Full system access via Filament panel
2. **Host**: Can create/manage events, scan tickets, view analytics
3. **Attendee**: Browse events, purchase tickets, manage orders

## Environment Setup

### Database Configuration
- **Type**: PostgreSQL
- **Connection**: Configured via environment variables
  - `DATABASE_URL`
  - `PGHOST`, `PGPORT`, `PGDATABASE`, `PGUSER`, `PGPASSWORD`

### Required Environment Variables
```env
APP_NAME="4Kiddos"
APP_ENV=local
APP_KEY=<generated>
APP_DEBUG=false
APP_URL=<your-replit-url>

DB_CONNECTION=pgsql
DB_HOST=${PGHOST}
DB_PORT=${PGPORT}
DB_DATABASE=${PGDATABASE}
DB_USERNAME=${PGUSER}
DB_PASSWORD=${PGPASSWORD}

STRIPE_KEY=<your-stripe-publishable-key>
STRIPE_SECRET=<your-stripe-secret-key>
```

### Secrets Required
- `STRIPE_KEY`: Stripe publishable API key
- `STRIPE_SECRET`: Stripe secret API key
- `SESSION_SECRET`: Session encryption key (auto-generated)

## Development Workflow

### Starting the Application
The application runs automatically via the configured Replit workflow:
- **Workflow Name**: Laravel Dev Server
- **Command**: `./start-dev.sh`
- **Port**: 5000 (web-accessible)

The startup script runs two concurrent processes:
1. `php artisan serve --host=0.0.0.0 --port=5000` - Laravel backend
2. `npm run dev` - Vite dev server for hot module replacement

### Database Migrations
```bash
# Run all pending migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Reset database and re-run all migrations
php artisan migrate:fresh

# Run migrations with seeders
php artisan migrate --seed
```

**Important**: Never manually write SQL migrations. Laravel's migration system handles all schema changes.

### Running Commands
```bash
# Clear all caches
php artisan optimize:clear

# Create Filament user
php artisan make:filament-user

# Generate admin user
php artisan shield:generate --all

# Run queue worker
php artisan queue:work

# View logs in real-time
php artisan pail
```

## Key Features

### Event Management
- Create and manage kid-friendly events
- Category-based organization
- Image upload and management
- Ticket pricing and availability
- Date/time scheduling

### Ticketing System
- Secure ticket purchasing via Stripe
- QR code generation for tickets
- PDF ticket downloads
- Check-in via QR code scanning
- Ticket verification system

### Admin Dashboard (Filament)
- Event management interface
- User and role management
- Order tracking and reporting
- Payment reconciliation
- Blog post management
- Newsletter subscriber management
- QR code scanner interface

### Blog System
- Parenting tips and resources
- Category and tag filtering
- Comment system
- View tracking
- Like functionality

### Host Features
- Host registration and approval workflow
- Event creation and management
- Attendee list and check-in
- Revenue tracking
- QR code scanner access

## Routes Overview

### Public Routes
- `/` - Home (redirects to events)
- `/events` - Browse all events
- `/events/{id}` - Event details
- `/blog` - Blog index
- `/blog/{post}` - Single blog post
- `/contact-sales` - Host inquiry form
- `/faq` - Frequently asked questions
- `/resources` - Parenting resources
- `/terms` - Terms of service
- `/privacy-policy` - Privacy policy

### Authenticated Routes
- `/tickets` - User's purchased tickets
- `/orders` - Order history
- `/scanner` - QR code scanner (hosts only)
- `/laravel` - Filament admin panel
- `/admin/profile` - User profile management

## Troubleshooting

### Common Issues

**CSS Build Errors**
- The project uses Tailwind CSS via Vite
- Development uses `npm run dev` (no build required)
- Production builds may fail due to Filament CSS import issues
- For development, always use the dev server

**Database Connection**
- Ensure `.env` has correct PostgreSQL credentials
- Use `${PGHOST}`, `${PGUSER}`, etc. for environment variable substitution
- Test connection: `php artisan migrate:status`

**Vite Not Loading**
- Check that `npm run dev` is running in the startup script
- Verify `APP_URL` in `.env` matches your Replit URL
- Clear browser cache if styles aren't updating

**Permissions Issues**
- Run `php artisan permission:cache-reset`
- Verify roles are assigned: `php artisan shield:generate --all`

## Git Repository
- **GitHub**: https://github.com/jjones9278/4kiddos-website-
- **Branch**: main

## User Preferences
(To be updated as preferences are expressed)

## Notes for Future Sessions
- The project is configured to run on Replit with PostgreSQL
- Database migrations are all applied
- Development workflow is configured and running
- Stripe integration requires API keys (not set in development)
- Email is set to log driver for development (no actual emails sent)
- The build process has CSS import issues but dev server works fine
- Alpine.js was added as a missing dependency for Livewire/Filament
