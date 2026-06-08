# Contact Manager

Standalone Laravel extension with contact management (CRUD, search).

Requires PostgreSQL. Create the database first:

```bash
createdb contact_manager
```

Then set up the app:

```bash
composer install
cp .env.example .env
php artisan key:generate
# Set DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env
php artisan migrate
php artisan serve --port=3005
```
