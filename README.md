# WAYFINDER — Career Guidance & Job Opportunities Platform

A Laravel 13 starter application for discovering jobs, internships, apprenticeships and career-learning pathways.

## Included
- Public landing page and opportunity browsing
- Registration/login using Laravel's built-in authentication scaffolding (install Breeze as described below)
- Job seeker, employer and admin role foundation
- Opportunity, profile, saved-opportunity and application-tracking database foundations
- Responsive Blade UI starter
- Admin moderation foundation
- Privacy-aware eligibility status labels

## Requirements
- PHP 8.3+
- Composer
- Laravel 13
- MySQL 8+ (or MariaDB)
- Node.js 20+ and npm

## Setup
This repository contains the application source files, not Laravel's generated `vendor/` or `node_modules/` folders.

1. Create a fresh Laravel 13 project:
   ```bash
   composer create-project laravel/laravel wayfinder
   ```
2. Copy the contents of this repository into the new `wayfinder` folder, replacing matching files.
3. Configure `.env` database values.
4. Install Breeze for authentication:
   ```bash
   composer require laravel/breeze --dev
   php artisan breeze:install blade
   npm install
   npm run build
   ```
5. Run:
   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```

## Initial admin
For safety, public registration must never allow users to choose the `admin` role. Create the first admin manually using Tinker:
```bash
php artisan tinker
```
```php
$user = \App\Models\User::where('email', 'your-email@example.com')->first();
$user->role = 'admin';
$user->save();
```

## Important
- Eligibility results are guidance only. The official recruitment notification is authoritative.
- Do not commit `.env`, passwords, API keys, database dumps or personal data.
- This is a structured starter foundation. Before production launch, add automated tests, rate limiting, email verification, audit logs, backups, accessibility review and security review.
