# Image Management System

A Laravel 8 image hosting platform with CDN-style functionality, similar to Cloudinary. This application allows users to upload, manage, and share images with public URLs.

## Features

### Authentication & Authorization
- Role-based access control (Master and Admin roles)
- **Master Role**: Full access to all features including user management
- **Admin Role**: Can upload and delete their own images (no user management access)

### Image Management
- **Upload**: Support for JPG, PNG, GIF, and WebP formats (up to 10MB)
- **View**: Grid/gallery view with pagination
- **Delete**: Users can delete their own images; Master can delete any image
- **CDN Functionality**: Public URLs for each uploaded image (accessible without authentication)
- Copy-to-clipboard functionality for easy sharing

### User Management (Master Only)
- Create, view, edit, and delete Admin users
- Reset user passwords
- Secure password hashing

### Dashboard
- Statistics overview (total images, user images, storage usage)
- Quick action buttons
- User information display

## Technical Stack

- **Framework**: Laravel 8
- **Database**: MySQL
- **Frontend**: Bootstrap 5
- **Authentication**: Laravel UI (Bootstrap scaffolding)
- **Storage**: Laravel's file storage system
- **Authorization**: Laravel Gates

## Installation Instructions

### Prerequisites
- PHP >= 7.3
- Composer
- MySQL
- Node.js & NPM (for frontend assets)

### Step 1: Clone or Extract the Project
```bash
cd /path/to/project
```

### Step 2: Install PHP Dependencies
```bash
composer install
```

### Step 3: Environment Configuration
Configure your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=image_management
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Step 4: Generate Application Key
```bash
php artisan key:generate
```

### Step 5: Create Database
Create a MySQL database with the name specified in your `.env` file:

```sql
CREATE DATABASE image_management;
```

### Step 6: Run Migrations
```bash
php artisan migrate
```

### Step 7: Seed Database with Master User
```bash
php artisan db:seed
```

**Default Master Credentials:**
- Email: `master@example.com`
- Password: `password`

### Step 8: Create Storage Link
```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` to `storage/app/public`, allowing uploaded images to be publicly accessible.

### Step 9: Install and Compile Frontend Assets
```bash
npm install
npm run dev
```

For production:
```bash
npm run prod
```

### Step 10: Start the Application
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Default Login Credentials

**Master User:**
- Email: `master@example.com`
- Password: `password`

⚠️ **Important**: Change the default password after first login!

## Usage Guide

### For Master Users

1. **Login** with master credentials
2. **Dashboard**: View statistics and system overview
3. **Upload Images**: Click "Upload Image" or navigate to Images → Upload
4. **Manage Images**: View all images, copy public URLs, delete images
5. **Manage Users**: Navigate to Users menu to create/edit/delete admin users

### For Admin Users

1. **Login** with provided credentials
2. **Dashboard**: View your statistics
3. **Upload Images**: Upload images to the platform
4. **Manage Your Images**: View and delete your own images
5. **Copy Links**: Get public CDN-style URLs for your images

### Image Upload Process

1. Navigate to **Images → Upload New Image**
2. Select an image file (JPG, PNG, GIF, or WebP, max 10MB)
3. Preview the image before uploading
4. Click **Upload Image**
5. Once uploaded, you can copy the public URL from the gallery

### Public Image URLs

All uploaded images are accessible via public CDN-style URLs:
```
http://your-domain.com/cdn/{filename}
```

These URLs work without authentication, making them perfect for embedding in websites, applications, or sharing.

## Directory Structure

```
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php       # Dashboard
│   │   ├── ImageController.php      # Image management
│   │   └── UserController.php       # User management
│   ├── Models/
│   │   ├── User.php                 # User model with roles
│   │   └── Image.php                # Image model
│   └── Providers/
│       └── AuthServiceProvider.php  # Authorization gates
├── database/
│   ├── migrations/                  # Database migrations
│   └── seeders/
│       └── MasterUserSeeder.php     # Master user seeder
├── resources/
│   └── views/
│       ├── layouts/                 # Layout templates
│       ├── auth/                    # Authentication views
│       ├── images/                  # Image management views
│       └── users/                   # User management views
├── routes/
│   └── web.php                      # Application routes
└── storage/
    └── app/
        └── public/
            └── images/              # Uploaded images storage
```

## Database Schema

### Users Table
- `id`: Primary key
- `name`: User's full name
- `email`: Email address (unique)
- `password`: Hashed password
- `role`: Enum ('master', 'admin')
- `timestamps`: created_at, updated_at

### Images Table
- `id`: Primary key
- `user_id`: Foreign key to users table
- `filename`: Generated filename
- `original_name`: Original uploaded filename
- `path`: Storage path
- `size`: File size in bytes
- `mime_type`: Image MIME type
- `public_url`: CDN-style public URL
- `timestamps`: created_at, updated_at

## Security Features

- CSRF protection on all forms
- Role-based authorization using Laravel Gates
- Secure password hashing (bcrypt)
- File type validation (only images allowed)
- File size limits (10MB maximum)
- Prevention of directory traversal attacks
- Authorization checks before delete operations

## API Endpoints

### Public Routes
- `GET /` - Redirect to login
- `GET /cdn/{filename}` - Serve image publicly

### Authentication Routes
- `GET|POST /login` - User login
- `POST /logout` - User logout
- `GET|POST /register` - User registration (can be disabled)

### Protected Routes (Authenticated Users)
- `GET /home` - Dashboard
- `GET /images` - View all images
- `GET /images/create` - Upload form
- `POST /images` - Store uploaded image
- `DELETE /images/{id}` - Delete image

### Protected Routes (Master Only)
- `GET /users` - List all users
- `GET /users/create` - Create user form
- `POST /users` - Store new user
- `GET /users/{id}/edit` - Edit user form
- `PUT /users/{id}` - Update user
- `DELETE /users/{id}` - Delete user

## Troubleshooting

### Storage Link Not Working
If images are not displaying, ensure the storage link is created:
```bash
php artisan storage:link
```

### Permission Errors
Ensure proper permissions on storage directories:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Database Connection Error
Verify your `.env` database credentials and ensure MySQL is running.

### Uploaded Images Not Found
Check that:
1. Storage link exists: `ls -la public/storage`
2. Images are being saved: `ls -la storage/app/public/images`
3. APP_URL in `.env` matches your domain

## Performance Optimization

### For Production

1. **Cache Configuration**:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

2. **Optimize Composer Autoloader**:
```bash
composer install --optimize-autoloader --no-dev
```

3. **Set APP_ENV to production** in `.env`:
```env
APP_ENV=production
APP_DEBUG=false
```

4. **Use a Queue System** for large file uploads (optional)

## Future Enhancements

- Image compression on upload
- Bulk upload capability
- Image search and filtering
- Storage usage quotas per user
- Image thumbnails generation
- Rate limiting for uploads
- Download original image option
- Image editing capabilities
- API for programmatic access

## License

This project is open-source and available under the MIT License.

## Support

For issues, questions, or contributions, please contact the development team.

---

**Version**: 1.0.0  
**Last Updated**: January 2026  
**Built with**: Laravel 8
