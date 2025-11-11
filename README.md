# Irna Site - Multi-User System with Live Chat

A PHP-based web application featuring user management, real-time chat, and role-based access control.

## Requirements

- PHP 8.2.12 or higher
- MySQL 5.7 or higher
- XAMPP v8.2.12
- Composer
- Modern web browser with JavaScript enabled

## Features

- Multi-user authentication system with email verification
- Role-based access control (Superadmin, Admin, Member)
- Real-time chat with Pusher integration
- Profile management with photo upload
- Responsive dark neon theme
- Admin notification system
- Mobile-friendly interface

## Installation

1. Clone the repository to your XAMPP htdocs folder:
   ```bash
   cd d:\xamppv8212\htdocs
   git clone [repository-url] irna_site
   cd irna_site
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Copy the environment file and configure it:
   ```bash
   cp .env.example .env
   ```
   Update the following in `.env`:
   - Database credentials
   - Pusher API credentials
   - SMTP settings for email

4. Set up the database:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named 'irna_site'
   - Import the database schema from `database/schema.sql`

5. Configure your web server:
   - Ensure mod_rewrite is enabled in Apache
   - Point your web root to the `public` directory
   - Set proper permissions:
     ```bash
     chmod 755 -R storage/
     chmod 755 -R public/uploads/
     ```

## Initial Setup

1. Start XAMPP services:
   - Start Apache
   - Start MySQL

2. Access the application:
   - Open your browser and navigate to `http://localhost/irna_site`
   - Default superadmin credentials:
     - Email: 8risingr@gmail.com
     - Password: [set during first login]

## Directory Structure

```
irna_site/
├── composer.json
├── database/
│   └── schema.sql
├── public/
│   ├── assets/
│   │   └── css/
│   │       └── dark-neon.css
│   └── index.php
├── src/
│   ├── Auth.php
│   ├── Chat.php
│   ├── Config.php
│   ├── Database.php
│   ├── Middleware.php
│   ├── Profile.php
│   ├── Router.php
│   └── Controllers/
│       ├── AuthController.php
│       ├── ChatController.php
│       ├── ProfileController.php
│       └── DashboardController.php
└── templates/
    ├── auth/
    ├── chat/
    ├── dashboard/
    ├── errors/
    ├── profile/
    └── layouts/
```

## Security

- All passwords are hashed using PHP's password_hash()
- Email verification required for new accounts
- CSRF protection implemented
- Input validation and sanitization
- Secure file upload handling
- Role-based access control

## Testing

1. Email Verification:
   - Register a new account
   - Check your email for verification link
   - Click the link to verify your account

2. Chat System:
   - Log in as a member
   - Use the chat widget in the bottom-left corner
   - Log in as admin to see notifications and respond

3. Role Management (Superadmin):
   - Log in as superadmin
   - Navigate to User Management
   - Try changing user roles

## Troubleshooting

1. Email not sending:
   - Verify SMTP settings in `.env`
   - Check if PHP mail function is enabled
   - Try using Gmail SMTP with App Password

2. Chat not working:
   - Verify Pusher credentials in `.env`
   - Check browser console for errors
   - Ensure SSL/TLS is properly configured

3. File upload issues:
   - Check folder permissions
   - Verify php.ini upload limits
   - Ensure proper MIME types are allowed

## Support

For issues and support, please contact:
- Email: 8risingr@gmail.com

## License

This project is proprietary and confidential. All rights reserved.