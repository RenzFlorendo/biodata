# Biodata Application

A beautiful Laravel-based biodata/resume application showcasing personal information, education, and skills.

## Features

- 📋 Display professional biodata/resume
- 👤 Personal information section
- 🎓 Education history
- 💡 Skills showcase
- 📱 Responsive design
- 🎨 Modern UI with Tailwind CSS

## Personal Information Included

**Name:** Renz Giancarlo Florendo  
**Program:** BSIT Student  
**Email:** gianflorendooooo@gmail.com  
**Phone:** 09604522415  
**Address:** Labit Proper Urdaneta City  
**Date of Birth:** November 9, 2003  
**Gender:** Male  
**Nationality:** Filipino  

### Education
- 2011-2017: Labit East Elementary School
- 2017-2023: Urdaneta City National High School
- 2023-Present: Pangasinan State University (BSIT)

### Skills
- Flutter
- Java
- HTML

## Installation & Setup

### Step 1: Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js (optional, for Vite)

### Step 2: Install Dependencies
```bash
composer install
npm install
```

### Step 3: Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### Step 5: Run the Application
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### View Your Biodata
- Visit: `http://localhost:8000/profile` or `http://localhost:8000/biodata`

## File Structure

```
bio-data/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── BiodataController.php
│   └── Models/
│       └── Biodata.php
├── database/
│   ├── migrations/
│   │   └── 2026_06_03_000001_create_biodatas_table.php
│   └── seeders/
│       ├── BiodataSeeder.php
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       └── biodata/
│           ├── index.blade.php
│           └── create.blade.php
└── routes/
    └── web.php
```

## Usage

### View Biodata
Navigate to `/profile` to view the biodata in a beautiful resume-like format.

### Create New Biodata
Navigate to `/biodata/create` to create a new biodata entry.

## Technologies Used

- **Framework:** Laravel
- **Frontend:** Tailwind CSS
- **Database:** SQLite
- **Icons:** Font Awesome

## License

This project is licensed under the MIT License.

## Author

Renz Giancarlo Florendo  
BSIT Student - Pangasinan State University


Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
