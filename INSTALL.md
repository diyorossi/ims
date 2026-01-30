# Quick Installation Guide

## Quick Start (5 Minutes)

1. **Install Dependencies**
```bash
composer install
```

2. **Configure Database**
Edit `.env` file:
```env
DB_DATABASE=image_management
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

3. **Setup Application**
```bash
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
```

4. **Install Frontend Assets**
```bash
npm install && npm run dev
```

5. **Start Server**
```bash
php artisan serve
```

6. **Login**
- URL: http://localhost:8000
- Email: master@example.com
- Password: password

## Done! 🎉

Your image management system is now ready to use.

For detailed documentation, see README.md
