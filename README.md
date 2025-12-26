# Simple E-commerce Shopping Cart

A simple e-commerce shopping cart system built with Laravel, Vue 3, Inertia.js, and Tailwind CSS.

## Features

- **Product Browsing**: Browse available products with details (name, price, stock quantity)
- **Shopping Cart**: Add products to cart, update quantities, and remove items
- **User Authentication**: Cart is associated with authenticated users (not session-based)
- **Low Stock Notifications**: Automatic email notifications to admin when products run low on stock
- **Daily Sales Report**: Scheduled job that sends daily sales reports via email every evening

## Tech Stack

- **Backend**: Laravel 12
- **Frontend**: Vue 3 with Inertia.js
- **Styling**: Tailwind CSS
- **Authentication**: Laravel Fortify
- **Queue System**: Laravel Queues for background jobs
- **Scheduled Tasks**: Laravel Task Scheduler

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite (default) or MySQL/PostgreSQL

## Installation

1. **Clone the repository** (if applicable) or navigate to the project directory

2. **Install PHP dependencies**:
   ```bash
   composer install
   ```

3. **Install Node dependencies**:
   ```bash
   npm install
   ```

4. **Set up environment file**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database** (if using SQLite, the database file should already exist):
   - For SQLite: Ensure `database/database.sqlite` exists
   - For MySQL/PostgreSQL: Update `.env` with your database credentials

6. **Configure email settings** in `.env`:
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=your_username
   MAIL_PASSWORD=your_password
   MAIL_ENCRYPTION=tls
   MAIL_FROM_ADDRESS=noreply@example.com
   MAIL_FROM_NAME="${APP_NAME}"
   ```
   
   For local development, you can use [Mailtrap](https://mailtrap.io) or Laravel's log driver:
   ```env
   MAIL_MAILER=log
   ```

7. **Run migrations**:
   ```bash
   php artisan migrate
   ```

8. **Seed the database**:
   ```bash
   php artisan db:seed
   ```

9. **Create admin user**:
   ```bash
   php artisan app:create-admin-user
   ```
   
   This creates an admin user with:
   - Email: `admin@example.com`
   - Password: `password`

10. **Build frontend assets**:
    ```bash
    npm run build
    ```

## Running the Application

### Development Mode

Run the development server with queue worker and other services:

```bash
composer run dev
```

This command runs:
- Laravel development server
- Queue worker
- Log viewer (Pail)
- Vite dev server

Or run them separately:

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Queue worker
php artisan queue:work

# Terminal 3: Vite dev server
npm run dev
```

### Production Mode

```bash
# Build assets
npm run build

# Start queue worker
php artisan queue:work

# Set up task scheduler (add to crontab)
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Usage

1. **Register/Login**: Create an account or login with existing credentials
2. **Browse Products**: Navigate to the Products page to see all available products
3. **Add to Cart**: Click "Add to Cart" on any product
4. **Manage Cart**: 
   - View cart by clicking "View Cart" in navigation
   - Update quantities using +/- buttons
   - Remove items using the "Remove" button
5. **Low Stock Alerts**: When a product's stock goes below 10 units, an email notification is sent to the admin
6. **Daily Sales Report**: Every evening at 8 PM, a sales report is automatically sent to the admin email

## Project Structure

```
app/
├── Console/Commands/
│   └── CreateAdminUser.php      # Command to create admin user
├── Http/Controllers/
│   ├── CartController.php        # Cart operations
│   └── ProductController.php     # Product listing
├── Jobs/
│   ├── SendDailySalesReport.php  # Daily sales report job
│   └── SendLowStockNotification.php  # Low stock notification job
├── Mail/
│   ├── DailySalesReport.php      # Daily sales report email
│   └── LowStockNotification.php   # Low stock notification email
└── Models/
    ├── Cart.php                   # Cart model
    ├── Order.php                  # Order model
    ├── OrderItem.php              # Order item model
    └── Product.php                # Product model

database/
├── migrations/                    # Database migrations
└── seeders/
    └── ProductSeeder.php          # Product seeder

resources/
├── js/
│   ├── Pages/
│   │   ├── Cart/
│   │   │   └── Index.vue         # Cart page component
│   │   ├── Products/
│   │   │   └── Index.vue         # Products listing page
│   │   └── Dashboard.vue         # Dashboard page
│   └── Layouts/
│       └── Authenticated.vue     # Authenticated layout
└── views/
    └── emails/                    # Email templates
        ├── daily-sales-report.blade.php
        └── low-stock-notification.blade.php
```

## Key Features Implementation

### Low Stock Notification

When a product's stock quantity is 10 or less, a job is dispatched to send an email notification to the admin user. The job is queued and processed asynchronously.

**Trigger**: When adding items to cart (if stock becomes low)

### Daily Sales Report

A scheduled task runs every evening at 8 PM to generate and send a daily sales report email to the admin user. The report includes:
- Products sold during the day
- Quantity sold per product
- Total revenue per product
- Overall total revenue

**Schedule**: Defined in `AppServiceProvider::boot()`

## Testing

Run the test suite:

```bash
php artisan test
```

## Queue Configuration

The application uses Laravel's queue system. Make sure to:

1. Set `QUEUE_CONNECTION` in `.env`:
   ```env
   QUEUE_CONNECTION=database
   ```

2. Run migrations to create jobs table (already included)

3. Start queue worker:
   ```bash
   php artisan queue:work
   ```

## Scheduled Tasks

The daily sales report is scheduled to run at 8 PM every day. To test it manually:

```bash
php artisan schedule:run
```

Or trigger the job directly:

```bash
php artisan tinker
>>> \App\Jobs\SendDailySalesReport::dispatch();
```

## Admin User

The admin user is used for receiving notifications. Create it using:

```bash
php artisan app:create-admin-user
```

Default credentials:
- Email: `admin@example.com`
- Password: `password`

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
