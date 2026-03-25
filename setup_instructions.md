# WhatsApp Web Clone - Laravel 11 Setup Instructions

This repository contains the files for a WhatsApp Web inspired chat application in Laravel 11.

## Quick Setup Guide

**Step 1. Create a Fresh Laravel 11 Project**
If you haven't already initialized Laravel, do so in this folder:
```bash
composer create-project laravel/laravel whatsapp-clone
```
(If you already have a `WHATSAPP_WEB` folder, you might want to move these files into your fresh Laravel install.)

**Step 2. Move Provided Files**
Copy all the generated files (like `app/`, `routes/`, `database/`, `resources/`, `public/`, and `.env`) from this deliverable into your Laravel project root, choosing to merge/overwrite.

**Step 3. Configure Database**
Update your `.env` file to match your local MySQL configuration (provided file already has the suggested variables):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=whatsapp_clone
DB_USERNAME=root
DB_PASSWORD=
```
Make sure you create the `whatsapp_clone` database in MySQL.

**Step 4. Run Migrations & Seeding**
Set up your database tables and insert the test users:
```bash
php artisan migrate:fresh --seed
```

**Step 5. Serve the Application**
Start the PHP development server:
```bash
php artisan serve
```

**Step 6. Open the App**
Go to `http://localhost:8000` to see the login screen. You can log in as one of the seeded users:
- **User 1:** test@example.com / password
- **User 2:** test2@example.com / password

Or register a new account. Have fun chatting!
 
