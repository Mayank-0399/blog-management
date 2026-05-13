# JobYaari Blog Management System

A full-stack Blog Management System built with Laravel, MySQL, HTML/CSS, and jQuery AJAX.

## Features
- Public blog listing with AJAX filtering (category, date, search — no page reload)
- Blog detail page with related posts
- Admin panel (login, create/edit/delete blogs)
- Responsive design (mobile + desktop)
- Image upload support

## Tech Stack
- **Backend:** PHP 8.x / Laravel 10 or 11
- **Database:** MySQL
- **Frontend:** HTML, CSS, jQuery/AJAX
- **Storage:** Laravel public disk (local)

## Setup Steps

### 1. Clone & Install
```bash
git clone https://github.com/YOUR_USERNAME/jobyaari-blog.git
cd jobyaari-blog
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Configure Database
Edit `.env` with your MySQL credentials, then:
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 3. Run
```bash
php artisan serve
```
Visit: http://localhost:8000

## Admin Credentials
- **URL:** /admin/login
- **Email:** admin@jobyaari.com
- **Password:** Admin@123

## Deployment (Free)
- **Render:** Push to GitHub → New Web Service → PHP build
- **InfinityFree:** Upload via FTP, set document root to /public