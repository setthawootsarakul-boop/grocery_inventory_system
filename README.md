# Grocery Inventory System 📦🇹🇭

A professional, high-performance inventory management system built with Laravel, featuring a custom premium UI and full Thai language support for PDF reporting.

## Key Features
- **Premium Design System**: Custom vanilla CSS layout with sidebar navigation and high-contrast typography.
- **Thai Language PDF**: Robust rendering of Thai characters (Google Sarabun) in inventory and low-stock reports.
- **Excel Data Import**: Bulk import products and categories from hierarchical Excel files with deduplication.
- **Stock Tracking**: Manual adjustment logs with 'In/Out' transaction history.
- **Smart Alerts**: Dashboard notifications for products below minimum stock levels.

## Tech Stack
- **Backend**: Laravel 11.x
- **Frontend**: Blade, Custom CSS (No Tailwind)
- **Database**: MySQL / MariaDB
- **Reporting**: DomPDF (Optimized for Thai)
- **Import**: Maatwebsite Excel

## Installation
1. `composer install`
2. `npm install && npm run build`
3. `cp .env.example .env` (Configure your DB)
4. `php artisan key:generate`
5. `php artisan migrate`

## Development
To run locally:
```bash
php artisan serve
```

## PDF Thai Support
This project uses the Google Sarabun font family. Font files are located in `public/fonts` and configured within the Blade templates for consistent rendering across platforms.
