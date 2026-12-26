<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Bookify setup

This project uses Laravel with PostgreSQL. Create an empty PostgreSQL database,
copy `.env.example` to `.env`, and set the database host, database name, username,
password, and SSL mode provided by your PostgreSQL host.

```powershell
composer install
npm install
php artisan key:generate
php artisan migrate
```

Run the application and Vite in separate terminals:

```powershell
php artisan serve
```

```powershell
npm run dev
```

Open `http://127.0.0.1:8000`. Existing MySQL records are not imported by these
migrations; they create a fresh schema.

## Neon Object Storage for images

Book covers and profile pictures can use Neon Object Storage instead of the
application server's local disk. Create a `bookify-media` bucket in the Neon
Console on the same project branch and set its access to **Public** (`public_read`).
Bucket access cannot be changed after creation.

Create a Neon Object Storage credential with read and write access, then set the
following values in `.env`. These are object-storage credentials, separate from
the PostgreSQL database credentials:

```dotenv
MEDIA_DISK=neon
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_REGION=ap-southeast-1
AWS_ENDPOINT_URL_S3=
AWS_BUCKET=bookify-media
```

After saving `.env`, clear Laravel's cached configuration and copy the existing
local image files to the bucket:

```powershell
php artisan config:clear
php artisan media:sync-local-to-neon
```

The copy command keeps the local originals. Once the Neon bucket and credentials
are configured, new book covers and profile pictures are uploaded to the bucket,
and image URLs are served directly from it. Neon Free currently includes 5 GB of
object storage per project; see [Neon's storage limits](https://neon.com/docs/storage/overview#limits)
and [Object Storage setup guide](https://neon.com/docs/storage/get-started) for current details.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.