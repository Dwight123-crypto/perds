# Ped's Barbershop Management System

A Laravel-based barbershop booking and management system with admin dashboard, customer booking portal, and payment integration (PayMongo).

## Tech Stack

- **Framework:** Laravel 9
- **PHP:** 8.2+
- **Database:** MySQL 8.0
- **Frontend:** Blade templates, Bootstrap, Laravel Mix

## Local Development Setup (LocalWP)

### Prerequisites

- [LocalWP](https://localwp.com/) installed on your machine

### Step 1: Create a LocalWP Site

1. Open LocalWP and click **"Create a new site"**
2. Set the site name (e.g. `perds`)
3. Choose **Custom** environment:
   - PHP: **8.2.x**
   - Web Server: **nginx**
   - Database: **MySQL 8.0.x**
4. Set database credentials:
   - Username: `root`
   - Password: `root`
5. Click **"Add Site"** and wait for it to finish

### Step 2: Clone the Repository

Replace the contents of the `app/public` folder with this repo:

```bash
cd ~/Local\ Sites/perds/app
rm -rf public
git clone https://github.com/Dwight123-crypto/perds.git public
cd public
```

### Step 3: Install Dependencies

Open **LocalWP > Site Shell** (or use the LocalWP PHP binary directly):

```bash
composer install
```

### Step 4: Configure Environment

Copy the example env file and update it:

```bash
cp .env.example .env
```

Edit `.env` with your LocalWP settings. You can find the ports in **LocalWP > Database tab**:

```env
APP_NAME="Ped's Barbershop"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://perds.local

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=<YOUR_MYSQL_PORT>
DB_DATABASE=perds
DB_USERNAME=root
DB_PASSWORD=root
DB_SOCKET="<YOUR_MYSQL_SOCKET_PATH>"
```

**Finding your MySQL port and socket:**
- Open LocalWP, click your site, go to the **Database** tab — the port is shown there
- Socket path format: `~/Library/Application Support/Local/run/<SITE_ID>/mysql/mysqld.sock`
- Your Site ID is in: `~/Library/Application Support/Local/sites.json`

### Step 5: Generate App Key

```bash
php artisan key:generate
```

### Step 6: Create the Database

Open **LocalWP > Database > Open Adminer** and create a database named `perds`.

Or via the LocalWP MySQL binary:

```bash
mysql -u root -proot --socket="<YOUR_SOCKET_PATH>" -e "CREATE DATABASE perds;"
```

### Step 7: Run Migrations & Seeders

```bash
php artisan migrate
php artisan db:seed
```

### Step 8: Create Storage Link

```bash
php artisan storage:link
```

### Step 9: Update Nginx Config for Laravel

LocalWP's default nginx config is built for WordPress. You need to update it for Laravel.

Edit `~/Local Sites/perds/conf/nginx/site.conf.hbs`:

1. Change the root to point to Laravel's public directory:
   ```
   root "{{root}}/public";
   ```

2. Replace the WordPress rewrite rules with Laravel's:
   ```nginx
   location / {
       try_files $uri $uri/ /index.php?$query_string;
   }
   ```

3. Remove or comment out the WordPress includes (`wordpress-single.conf`, `wordpress-multi.conf`)

4. **Restart the site** in LocalWP (Stop → Start)

### Step 10: Fix Carbon / PHP 8.2 Compatibility

If you get a `Carbon::setLastErrors()` type error, patch this file:

`vendor/nesbot/carbon/src/Carbon/Traits/Creator.php` — line ~928:

```php
// Change:
private static function setLastErrors(array $lastErrors)

// To:
private static function setLastErrors(array|false $lastErrors)
```

And update the body:
```php
if (\is_array($lastErrors)) {
    static::$lastErrors = $lastErrors;
}
```

> This is a known issue with older Carbon versions on PHP 8.2+. Alternatively, run `composer update nesbot/carbon --with-all-dependencies` if you have internet access.

## Login Credentials (Seeded)

| Role     | Email              | Password   |
|----------|--------------------|------------|
| Admin    | admin@gmail.com    | test1234   |

Visit `http://perds.local` to access the application.

## License

MIT
