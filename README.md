# Zevia Backend

A Laravel-based backend application integrated with Firebase Firestore for managing vendor services, bookings, payments, and administrative operations.

## Project Description

Zevia Backend is a comprehensive vendor management system that provides:

- **Vendor Portal**: Complete dashboard for vendors to manage services, bookings, reviews, and financials
- **Admin Panel**: Administrative interface for managing vendors, users, payments, and withdrawals
- **Firebase Integration**: Real-time data synchronization using Firebase Firestore
- **Booking Management**: System for handling service bookings with approval workflows
- **Payment Processing**: Integration for payment tracking and vendor withdrawals
- **Activity Logging**: Comprehensive activity tracking for all system operations

## Requirements

- PHP >= 8.2
- Composer
- Node.js and NPM
- Firebase project with Firestore enabled
- Firebase service account credentials (JSON file)

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd Zevia_backend
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node Dependencies

```bash
npm install
```

### 4. Environment Configuration

Copy the example environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 5. Database Setup

The application uses SQLite by default. Create the database file:

```bash
touch database/database.sqlite
```

Run migrations:

```bash
php artisan migrate
```

### 6. Firebase Setup

#### Step 1: Get Firebase Credentials

1. Go to [Firebase Console](https://console.firebase.google.com/)
2. Select your project (or create a new one)
3. Go to Project Settings > Service Accounts
4. Click "Generate New Private Key"
5. Download the JSON file

#### Step 2: Configure Firebase Credentials

Place the downloaded Firebase service account JSON file in:

```
storage/firebase/firebase.json
```

**Important**: Ensure this file is in your `.gitignore` to protect credentials.

#### Step 3: Configure Environment Variables

Add the following to your `.env` file:

```env
FIREBASE_CREDENTIALS=storage/firebase/firebase.json
FIREBASE_PROJECT_ID=your-firebase-project-id
```

### 7. Build Assets

```bash
npm run build
```

Or for development with hot reload:

```bash
npm run dev
```

## Running the Application

### Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### Using Composer Scripts

For a complete development environment with queue worker, logs, and Vite:

```bash
composer run dev
```

This runs:
- Laravel development server
- Queue worker
- Laravel Pail (logs)
- Vite dev server

## Firebase Configuration

### Firestore Collections

The application uses the following Firestore collections:

- **`Vendor`**: Vendor profiles and information
- **`bookedServices`**: Service bookings with fields:
  - `providerId`: Vendor Firebase UID
  - `userId`: User Firebase UID
  - `serviceName`: Name of the service
  - `price`: Service price
  - `approvable_status`: Boolean approval status
  - `payment_status`: Boolean payment status
  - `eventDate`: Event/booking date
- **`system_activity`**: System activity logs
- **`booked_plan`**: Legacy booking structure (array-based)

### Firebase Service Account

The `FirebaseService` class handles all Firebase operations:

- Authentication token verification
- Firestore database operations
- Collection and document management

Location: `app/Services/FirebaseService.php`

### Firebase Helper

The `FirebaseHelper` provides utility methods for:

- Configuration retrieval
- JavaScript configuration generation
- Configuration validation

Location: `app/Helper/FirebaseHelper.php`

## Available Routes

### Vendor Routes (Authenticated)

All vendor routes require Firebase authentication via `firebase.auth` middleware.

| Method | Route | Name | Description |
|--------|-------|------|-------------|
| GET | `/` | `dashboard` | Vendor dashboard |
| GET | `/bookings` | `bookings` | View bookings (pending/approved) |
| POST | `/vendor/bookings/{id}/approval` | `vendor.bookings.updateApproval` | Update booking approval status |
| GET | `/vendor/services` | `services` | List vendor services |
| POST | `/vendor/services` | `services.store` | Store new service |
| GET | `/services/create` | `services.create` | Service creation form |
| POST | `/services/create` | `services.create.post` | Submit service creation |
| GET | `/portfolio` | `portfolio` | Vendor portfolio page |
| GET | `/reviews` | `reviews` | View reviews |
| GET | `/financials` | `financials` | Financial dashboard |
| GET | `/activity/all` | `activity.all` | Activity log |
| GET | `/vendor/withdraw` | `vendor.withdraw.index` | Withdrawal request page |
| POST | `/vendor/withdraw` | `vendor.withdraw.store` | Submit withdrawal request |
| POST | `/logout` | `logout` | Vendor logout |

### Vendor Auth Routes (Guest)

| Method | Route | Name | Description |
|--------|-------|------|-------------|
| GET | `/login` | `login` | Login page |
| POST | `/login` | - | Process login |
| GET | `/register` | `register` | Registration page |
| POST | `/register` | `vendor.register` | Process registration |

### Admin Routes

All admin routes are prefixed with `/admin` and require `admin.auth` middleware.

| Method | Route | Name | Description |
|--------|-------|------|-------------|
| GET | `/admin/login` | `admin.login` | Admin login page |
| POST | `/admin/login` | - | Process admin login |
| GET | `/admin/dashboard` | `admin.dashboard` | Admin dashboard |
| GET | `/admin/vendors` | `admin.vendors.index` | List all vendors |
| GET | `/admin/vendor/{id}` | `admin.vendor.show` | View vendor details |
| GET | `/admin/vendors/{vendorId}/edit-status` | `admin.vendor.editStatus` | Edit vendor status |
| POST | `/admin/vendors/{vendorId}/approve` | `admin.vendor.approve` | Approve vendor |
| POST | `/admin/vendors/{vendorId}/reject` | `admin.vendor.reject` | Reject vendor |
| GET | `/admin/payments` | `admin.payments.index` | List payments |
| GET | `/admin/payments/approve/{id}` | `admin.payments.showApproveForm` | Payment approval form |
| POST | `/admin/payments/approve/{id}` | `admin.payments.approve` | Approve payment |
| POST | `/admin/payments/reject/{id}` | `admin.payments.reject` | Reject payment |
| GET | `/admin/users` | `admin.users.index` | List users |
| GET | `/admin/users/{id}` | `admin.users.show` | View user details |
| GET | `/admin/vendor-withdraw` | `admin.vendor-withdraw.index` | Withdrawal requests |
| POST | `/admin/vendor-withdraw/{id}/approve` | `admin.vendor-withdraw.approve` | Approve withdrawal |
| POST | `/admin/vendor-withdraw/{id}/reject` | `admin.vendor-withdraw.reject` | Reject withdrawal |
| POST | `/admin/logout` | `admin.logout` | Admin logout |

## Features

### Vendor Features

1. **Dashboard**
   - Pending inquiries count
   - Confirmed bookings count
   - Total revenue
   - Average rating
   - Calendar view of bookings

2. **Booking Management**
   - View pending and approved bookings
   - Approve or reject booking requests
   - Filter bookings by status

3. **Service Management**
   - Create and manage services
   - Service listing and editing

4. **Financial Management**
   - View revenue and payments
   - Request withdrawals
   - Track payment status

5. **Reviews**
   - View customer reviews
   - Track ratings and feedback

### Admin Features

1. **Vendor Management**
   - View all vendors
   - Approve/reject vendor applications
   - Edit vendor status

2. **User Management**
   - View all users
   - User details and activity

3. **Payment Management**
   - Approve/reject payments
   - Payment tracking

4. **Withdrawal Management**
   - Approve/reject vendor withdrawal requests
   - Track withdrawal status

5. **Activity Logging**
   - System-wide activity tracking
   - Filterable activity logs

## Middleware

The application uses the following custom middleware:

- **`firebase.auth`**: Validates Firebase authentication via session
- **`firebase.guest`**: Redirects authenticated users (for login/register pages)
- **`admin.auth`**: Validates admin authentication
- **`admin.role`**: Role-based access control (e.g., `admin.role:super_admin`)

## Project Structure

```
app/
├── Console/Commands/          # Artisan commands
├── Helper/                    # Helper classes (FirebaseHelper)
├── Http/
│   ├── Controllers/
│   │   ├── admin/            # Admin controllers
│   │   └── vendor/           # Vendor controllers
│   └── Middleware/           # Custom middleware
├── Models/                    # Eloquent models
├── Providers/                # Service providers
└── Services/                 # Business logic services (FirebaseService)
config/                       # Configuration files
database/
├── migrations/              # Database migrations
└── seeders/                 # Database seeders
resources/
├── views/
│   ├── admin/               # Admin views
│   └── vendor/              # Vendor views
routes/
└── web.php                  # Web routes
storage/
└── firebase/                # Firebase credentials (gitignored)
```

## Production Deployment

### 1. Environment Setup

Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`:

```env
APP_ENV=production
APP_DEBUG=false
```

### 2. Optimize Application

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### 3. Build Production Assets

```bash
npm run build
```

### 4. Set Up Queue Worker

For production, use a process manager like Supervisor to run the queue worker:

```bash
php artisan queue:work --tries=3
```

### 5. Web Server Configuration

Configure your web server (Nginx/Apache) to point to the `public` directory.

Example Nginx configuration:

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/Zevia_backend/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Security Considerations

1. **Firebase Credentials**: Never commit `storage/firebase/firebase.json` to version control
2. **Environment Variables**: Keep `.env` file secure and never commit it
3. **Session Security**: Configure secure session settings in production
4. **Firestore Rules**: Set up proper Firestore security rules in Firebase Console
5. **HTTPS**: Always use HTTPS in production

## Testing

Run the test suite:

```bash
composer test
```

Or using PHPUnit directly:

```bash
php artisan test
```

## Troubleshooting

### Firebase Connection Issues

1. Verify `storage/firebase/firebase.json` exists and is valid
2. Check `FIREBASE_CREDENTIALS` path in `.env`
3. Ensure Firebase project has Firestore enabled
4. Verify service account has proper permissions

### Session Issues

1. Check `storage/framework/sessions` directory is writable
2. Verify session driver in `.env` (default: `file`)
3. Clear session cache: `php artisan cache:clear`

### Permission Errors

Ensure these directories are writable:

```bash
chmod -R 775 storage bootstrap/cache
```

## Contributing

1. Create a feature branch
2. Make your changes
3. Ensure all tests pass
4. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For issues and questions, please open an issue in the repository.
