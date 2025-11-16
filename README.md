# 4Kiddos Event Ticketing Platform

A comprehensive event management and ticketing platform designed for kid-friendly events, built with Laravel 12 and Filament 3.3.

## About

4Kiddos is a full-featured event ticketing platform that connects event hosts with parents looking for activities for their children. The platform includes event management, ticket sales, QR code check-in, payment processing, and a blog for parenting tips and resources.

## Key Features

### Event Management
- Browse and search kid-friendly events
- Detailed event pages with images, descriptions, and pricing
- Category-based event filtering
- Event hosting capabilities for approved hosts

### Ticketing & Payments
- Secure ticket purchasing with Stripe integration
- Digital ticket generation with QR codes
- Downloadable PDF tickets
- QR code scanning for event check-in
- Order management and confirmation emails

### User Roles
- **Attendees**: Browse events, purchase tickets, manage orders
- **Event Hosts**: Create and manage events, track attendees, process check-ins
- **Admins**: Full platform management via Filament admin panel

### Blog & Resources
- Parenting tips and resources blog
- Category and tag-based filtering
- Comment system for community engagement
- Newsletter subscription system

### Admin Dashboard (Filament)
- Event management
- User and role management
- Order and payment tracking
- Blog post management
- Analytics and reporting
- QR code scanner interface

## Tech Stack

- **Framework**: Laravel 12
- **Admin Panel**: Filament 3.3
- **PHP**: 8.2+
- **Frontend**: Blade templates, Livewire components, Vite
- **Database**: MySQL/PostgreSQL
- **Payment Processing**: Stripe
- **PDF Generation**: DomPDF
- **QR Codes**: Bacon QR Code
- **Permissions**: Spatie Laravel Permission

## Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL or PostgreSQL database
- Stripe account (for payment processing)

**Note**: This project uses Tailwind CSS v3.4.x for compatibility with Filament 3.3. Tailwind CSS v4 is not yet supported by Filament.

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/jjones9278/4kiddos-website-.git
   cd 4kiddos-website-
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure your `.env` file**
   - Set database credentials
   - Add Stripe API keys
   - Configure mail settings

6. **Run database migrations**
   ```bash
   php artisan migrate --seed
   ```

7. **Build frontend assets** (optional for production)
   ```bash
   npm run build
   ```
   
   For development, the Vite dev server with hot reload is automatically started.

8. **Start the development server**
   ```bash
   php artisan serve --host=0.0.0.0 --port=5000
   ```
   
   Or use the provided script for concurrent Laravel + Vite:
   ```bash
   ./start-dev.sh
   ```

## Development

To run the full development environment with hot reload:

```bash
composer dev
```

This starts:
- Laravel development server
- Queue worker
- Log viewer (Pail)
- Vite dev server for hot module replacement

## Key Routes

- `/` - Home (redirects to events)
- `/events` - Browse all events
- `/blog` - Parenting tips and resources
- `/contact-sales` - Host registration inquiry
- `/laravel` - Filament admin panel login
- `/tickets` - User ticket management
- `/scanner` - QR code scanner (authenticated hosts)

## User Roles & Permissions

The platform uses Spatie Laravel Permission for role-based access control:

- **Admin**: Full system access
- **Host**: Create/manage events, scan tickets
- **Attendee**: Purchase tickets, view orders

## Payment Processing

Stripe is integrated for secure payment processing. Configure your Stripe keys in the `.env` file:

```
STRIPE_KEY=your_publishable_key
STRIPE_SECRET=your_secret_key
```

## Email Configuration

Configure email settings in `.env` for:
- Order confirmations
- Ticket delivery
- Newsletter subscriptions
- Host notifications

## Testing

```bash
php artisan test
```

## Contributing

This is a private project. For inquiries, please contact the repository owner.

## License

Proprietary - All rights reserved

## Support

For technical support or hosting inquiries, please visit the contact sales page or email support.

---

Built with ❤️ for families and kid-friendly event organizers.
