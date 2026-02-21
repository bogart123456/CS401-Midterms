Library Book Management System

Setup

1. Copy `.env.example` to `.env` and set your database credentials.
2. Install PHP dependencies:

```bash
composer install
```

3. Generate app key:

```bash
php artisan key:generate
```

4. Run migrations:

```bash
php artisan migrate
```

5. Serve the app:

```bash
php artisan serve
```

Routes

- `GET /books` - list books
- `GET /books/create` - add book form
- `POST /books` - store book
- `GET /books/{book}/edit` - edit form
- `PUT /books/{book}` - update
- `DELETE /books/{book}` - delete

Files added

- `app/Models/Book.php` (model)
- `app/Http/Controllers/BookController.php` (resource controller)
- `database/migrations/2026_02_21_000000_create_books_table.php` (migration)
  Library Book Management System

Setup

1. Copy `.env.example` to `.env` and set your database credentials.
2. Install dependencies:

```bash
composer install
```

3. Generate app key and run migrations:

```bash
php artisan key:generate
php artisan migrate
```

4. Serve the app:

```bash
php artisan serve
```

Submission

- Include the project zip and the `database/books.sql` schema export (if needed).

Routes

- `GET /` redirects to `/books`
- Resource routes available via `Route::resource('books', ...)`
