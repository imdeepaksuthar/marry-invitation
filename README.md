# Wedding Invitation Web Application

A complete dynamic Laravel 11 wedding invitation web application with admin panel, user panel, and public wedding page.

## Features

- **Three User Roles:**
  - Admin: Full CRUD access to all sections
  - User: Gallery management and RSVP viewing
  - Public: View wedding page and submit RSVP

- **Sections:**
  1. Hero Section (Couple Names, Wedding Date, Banner Image)
  2. Intro Section (Title & Subtitle)
  3. Couple Section (Two profiles with images)
  4. Wedding Events (Ceremony, Reception, After Party)
  5. Gallery (Image gallery)
  6. RSVP Form (Public submission)
  7. Footer Section

## Installation Instructions

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js and NPM
- MySQL/PostgreSQL/SQLite database

### Step 1: Install Dependencies

```bash
composer install
npm install
```

### Step 2: Environment Setup

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Update your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wedding_invitation
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Step 3: Run Migrations

```bash
php artisan migrate
```

### Step 4: Seed Database

```bash
php artisan db:seed
```

This will create:
- Admin user: `admin@wedding.com` / `password`
- Regular user: `user@wedding.com` / `password`
- Sample data for all sections

### Step 5: Create Storage Link

```bash
php artisan storage:link
```

This creates a symbolic link from `storage/app/public` to `public/storage` for image access.

### Step 6: Build Assets

```bash
npm run build
```

Or for development:

```bash
npm run dev
```

### Step 7: Start Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Routes

### Public Routes
- `/` - Wedding page (public)
- `/rsvp` (POST) - Submit RSVP

### Authentication Routes
- `/login` - Login page
- `/register` - Registration page
- `/logout` (POST) - Logout

### Admin Routes (Requires Admin Role)
- `/admin` - Admin dashboard
- `/admin/hero` - Hero section management
- `/admin/intro` - Intro section management
- `/admin/couples` - Couples management
- `/admin/events` - Wedding events management
- `/admin/gallery` - Gallery management
- `/admin/footer` - Footer management
- `/admin/rsvp` - View RSVP responses

### User Routes (Requires User Role)
- `/user` - User dashboard
- `/user/gallery` - Gallery management
- `/user/rsvp` - View RSVP responses

## Default Login Credentials

After seeding:

**Admin:**
- Email: `admin@wedding.com`
- Password: `password`

**User:**
- Email: `user@wedding.com`
- Password: `password`

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Admin controllers
│   │   ├── User/           # User controllers
│   │   ├── Auth/           # Authentication controllers
│   │   └── WeddingPageController.php
│   ├── Middleware/         # isAdmin, isUser middleware
│   └── Requests/           # Form request validations
├── Models/                 # Eloquent models
└── Policies/               # Authorization policies

resources/
└── views/
    ├── admin/              # Admin panel views
    ├── user/               # User panel views
    ├── public/             # Public wedding page
    ├── auth/               # Authentication views
    ├── components/         # Reusable Blade components
    └── layouts/            # Layout templates

database/
├── migrations/             # Database migrations
└── seeders/                # Database seeders
```

## Key Features Implementation

### Image Upload
All images are stored in `storage/app/public` and accessed via the storage link. Images are organized in folders:
- `hero/` - Hero banner images
- `couples/` - Couple profile images
- `gallery/` - Gallery images

### Authorization
- Policies control access to resources
- Middleware protects routes by role
- Form requests validate input

### Dynamic Content
The public wedding page loads all content dynamically from the database, allowing full customization through the admin panel.

## Troubleshooting

### Images Not Displaying
1. Ensure `php artisan storage:link` has been run
2. Check file permissions on `storage/app/public`
3. Verify images are uploaded to correct directories

### Permission Errors
Ensure proper permissions:
```bash
chmod -R 775 storage bootstrap/cache
```

### Database Connection Issues
- Verify database credentials in `.env`
- Ensure database exists
- Check database server is running

## License

This project is open-sourced software licensed under the MIT license.
