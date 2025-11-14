# TrackTik Integration

A **Laravel 12+** web application that integrates with **TrackTik** for employee management. It provides endpoints for importing employees from multiple providers, mapping their data, validating input, and syncing with TrackTik.  

<br>

## Requirements

- PHP 8.2+
- Composer
- SQLite **or** MySQL
- Git

<br>

## Installation

**1. Clone the repository**
   
```
git clone https://github.com/igor-krsteski/tracktik-integration.git
```

**2. Navigate to the folder**
    
```
cd tracktik-integration
```

**3. Install dependencies**
    
```
composer install
```

<br>

## Environment Setup

**1. Copy the example .env file**
    
```
cp .env.example .env
```

**2. Open .env and configure your database**

For SQLite (if \database\database.sqlite file not generated automatically):

```
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

For MySQL (create database manually):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

**3. Configure TrackTik Api details in .env**

```
TRACKTIK_CLIENT_ID=
TRACKTIK_CLIENT_SECRET=
```

**4. Generate the Laravel app key**
   
```
php artisan key:generate
```
<br>

## Database Migration & Seeding

**1. Run database migrations**
    
```
php artisan migrate
```
<br>

**2. Seed the database**
    
```
php artisan db:seed
```

**Note:** The seeder generates API tokens for the providers that will be used for testing.
Copy and save these tokens for later use in testing your endpoints.

<br>

## Run the Application

**Option A — Local development server:**
    
```
php artisan serve
```

Then open http://localhost:8000

<br>

**Option B — Using your own web server:**

Point your domain to /book-stacks/public
Update APP_URL in .env to match your domain

<br>

## Run Tests
  
```
php artisan test
```