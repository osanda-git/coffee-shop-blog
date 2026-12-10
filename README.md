# Coffee shop blog (Laravel)

## Setup

```bash
composer create-project laravel/laravel coffee-blog
cd coffee-blog
```

Copy everything from this folder into the project, merging folders and
replacing `routes/web.php` and `database/seeders/DatabaseSeeder.php`.

In `.env`, set the shop name (it appears in the nav and footer):

```
APP_NAME="Your Coffee Shop"
```

Then:

```bash
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000

## Where things are

- `app/Models/Post.php`, `app/Http/Controllers/BlogController.php`, `routes/web.php`: backend
- `database/seeders/PostSeeder.php`: sample posts (edit or replace)
- `resources/views/`: Blade templates (`home`, `blog/index`, `blog/show`)
- `public/css/site.css`, `public/js/site.js`: styling and scroll animation (no npm build needed)

The `roast` column on a post (`green`, `light`, `medium`, `dark`) sets its
cover colour and the page colour while reading it.
