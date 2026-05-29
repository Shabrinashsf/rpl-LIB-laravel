# RPLibrary Backend API - Laravel

RPLibrary Backend API untuk sistem manajemen perpustakaan Lab RPL. Rewrite dari Go (Gin + GORM) ke Laravel (PHP) dengan Action Pattern.

## Fitur

- Autentikasi & Autorisasi (JWT via Sanctum, email verification, forgot/reset password)
- Manajemen katalog buku (CRUD + filter/pagination + search by tag)
- Manajemen tag (CRUD, admin only)
- Peminjaman buku (request, approve, return, overdue detection)
- Waitlist buku (join, claim, queue processing)
- Upload file (cover buku, foto profil) - local & R2/S3
- Background scheduler (waitlist queue setiap 15 menit, overdue check harian)
- Email notification (verification, reset password, overdue, waitlist)

## Prasyarat

- PHP 8.2+
- PostgreSQL 12+
- Composer

## Setup

```bash
# 1. Install dependencies
composer install

# 2. Copy environment file
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Configure .env (database, mail, storage, etc.)
#    - DB_CONNECTION=pgsql
#    - DB_DATABASE=rplibrary
#    - Set SMTP credentials
#    - Set BE_URL (backend URL)

# 5. Run migrations
php artisan migrate

# 6. Run seeders
php artisan db:seed

# 7. Create storage link (for local file serving)
php artisan storage:link

# 8. Start the server
php artisan serve
```

## API Endpoints

Base URL: `/api/v1`

### Auth

| Method | Path                          | Auth | Deskripsi                     |
| ------ | ----------------------------- | ---- | ----------------------------- |
| POST   | /auth                         | No   | Register user                 |
| POST   | /auth/login                   | No   | Login                         |
| POST   | /auth/send-verification-email | No   | Kirim ulang email verifikasi  |
| GET    | /auth/verify-email            | No   | Verifikasi email (signed URL) |
| POST   | /auth/forgot-password         | No   | Lupa password                 |
| POST   | /auth/reset-password          | No   | Reset password (signed URL)   |
| GET    | /auth/me                      | Yes  | Get profile                   |
| PATCH  | /auth/update                  | Yes  | Update profile                |

### Books

| Method | Path        | Auth | Role  | Deskripsi             |
| ------ | ----------- | ---- | ----- | --------------------- |
| GET    | /books      | Yes  | Any   | List buku (paginated) |
| GET    | /books/{id} | Yes  | Any   | Detail buku           |
| POST   | /books      | Yes  | Admin | Tambah buku           |
| PATCH  | /books/{id} | Yes  | Admin | Update buku           |
| DELETE | /books/{id} | Yes  | Admin | Hapus buku            |

### Tags (Admin Only)

| Method | Path       | Auth  | Deskripsi  |
| ------ | ---------- | ----- | ---------- |
| POST   | /tags      | Admin | Buat tag   |
| GET    | /tags      | Admin | List tag   |
| GET    | /tags/{id} | Admin | Detail tag |
| PUT    | /tags/{id} | Admin | Update tag |
| DELETE | /tags/{id} | Admin | Hapus tag  |

### Borrows

| Method | Path          | Auth | Role  | Deskripsi              |
| ------ | ------------- | ---- | ----- | ---------------------- |
| POST   | /borrows      | Yes  | Any   | Request pinjam buku    |
| GET    | /borrows/me   | Yes  | Any   | Pinjaman saya          |
| GET    | /borrows      | Yes  | Admin | Semua pinjaman         |
| GET    | /borrows/{id} | Yes  | Admin | Detail pinjaman        |
| PATCH  | /borrows/{id} | Yes  | Admin | Update status pinjaman |

### Waitlists

| Method | Path                  | Auth | Role  | Deskripsi           |
| ------ | --------------------- | ---- | ----- | ------------------- |
| POST   | /waitlists            | Yes  | Any   | Join waitlist       |
| GET    | /waitlists/me         | Yes  | Any   | Waitlist saya       |
| PATCH  | /waitlists/{id}/claim | Yes  | Any   | Claim waitlist slot |
| GET    | /waitlists            | Yes  | Admin | Semua waitlist      |
| GET    | /waitlists/{id}       | Yes  | Admin | Detail waitlist     |

### Others

| Method | Path           | Auth | Deskripsi            |
| ------ | -------------- | ---- | -------------------- |
| GET    | /assets/{path} | Yes  | Serve uploaded files |
| GET    | /ping          | No   | Health check         |

## Query Parameters (Pagination)

All list endpoints support:

- `page` (default 1)
- `take` (default 10, per page)
- `sort` (asc/desc, default asc)
- `sort_by` (field name, default id)
- `filter` (filter value)
- `filter_by` (field to filter on)

### Example filter for books:

- `filter_by=title&filter=clean architecture`
- `filter_by=author&filter=martin`
- `filter_by=published_year&filter=2023`
- `filter_by=tag_name&filter=backend,go`

## Background Jobs

```bash
# Process waitlist queue (run every 15 minutes)
php artisan waitlist:process

# Process overdue borrows (run daily at midnight Jakarta time)
php artisan borrows:process-overdue
```

These are automatically scheduled via Laravel's task scheduler. Make sure to set up the cron:

```
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

## Response Format

```json
{
  "status_code": 200,
  "success": true,
  "message": "berhasil mendapatkan data",
  "data": { ... }
}
```

Paginated responses include `meta`:

```json
{
  "status_code": 200,
  "success": true,
  "message": "berhasil mendapatkan data",
  "data": [ ... ],
  "meta": {
    "take": 10,
    "page": 1,
    "total_data": 50,
    "total_page": 5,
    "sort": "asc",
    "sort_by": "id"
  }
}
```

Error responses:

```json
{
  "status_code": 400,
  "success": false,
  "message": "gagal menambahkan buku",
  "error": "isbn buku sudah terdaftar"
}
```

## Architecture

- **Action Pattern**: Each business operation is a single Action class with `execute()` method
- **Controllers**: Thin - only handle request/response, delegate to Actions
- **FormRequests**: Handle input validation
- **Resources**: Transform Eloquent models into API responses
- **DomainException/DomainError**: Centralized domain error handling

## Database

PostgreSQL with UUID primary keys. Run migrations:

```bash
php artisan migrate
php artisan db:seed
```
