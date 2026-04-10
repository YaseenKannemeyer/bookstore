# Laravel Setup Cheat Sheet

---

## Create Project

```bash
composer create-project laravel/laravel myapp
cd myapp
php artisan serve
```

---

## Configure Database (XAMPP) → `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookstore
DB_USERNAME=root
DB_PASSWORD=
```

---

## Generate Files

```bash
php artisan make:controller BookController
php artisan make:middleware CheckAge
php artisan make:model Book
php artisan make:migration create_books_table
php artisan make:seeder BookSeeder
```

---

## File Structure

```
app/Http/Controllers/BookController.php
app/Http/Middleware/CheckAgeMiddleware.php
app/Models/Book.php
database/migrations/...create_books_table.php
database/seeders/BookSeeder.php
resources/views/books.blade.php
resources/views/book-details.blade.php
resources/views/layouts/app.blade.php
routes/web.php
bootstrap/app.php          ← Laravel 11 middleware
```

---

## Routes → `web.php`

```php
use App\Http\Controllers\BookController;

Route::get('/', fn() => view('welcome'));

Route::get('/contact', fn() => view('contact'))->name('contact');

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);
Route::get('/books/{id}/{category?}', [BookController::class, 'show']);

Route::get('/restricted', fn() => view('restricted'))
    ->middleware('check.age');
```

---

## Middleware

### Logic

```php
public function handle(Request $request, Closure $next): Response
{
    if ((int) $request->query('age') < 18) {
        return redirect('/')->with('error', 'Must be 18+');
    }
    return $next($request);
}
```

### Register (Laravel 11 → `bootstrap/app.php`)

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'check.age' => CheckAgeMiddleware::class,
    ]);
})
```

---

## Controller

```php
use App\Models\Book;
use Illuminate\Http\Request;

public function index(Request $request)
{
    $books = Book::all();
    return view('books', compact('books'));
}

public function show($id, $category = null)
{
    $book = Book::findOrFail($id);
    return view('book-details', compact('book', 'category'));
}
```

---

## Model

```php
class Book extends Model
{
    protected $fillable = ['title', 'author', 'category', 'price'];
}
```

---

## Eloquent

```php
Book::all();
Book::findOrFail($id);
Book::where('category', $cat)->get();
Book::select('category')->distinct()->pluck('category');
```

---

## Blade

### Layout (child view)

```blade
@extends('layouts.app')

@section('title', 'Books')

@section('content')
@endsection
```

### Layout file (parent)

```blade
@yield('content')
@stack('styles')
```

### Output & directives

```blade
{{ $book->title }}
{!! $html !!}

@foreach($books as $book)
@endforeach

@if($condition)
@endif
```

### Routes in Blade

```blade
{{ route('contact') }}
{{ route('book.show', ['id' => 1]) }}
```

### Flash message

```blade
@if(session('error'))
    <div>{{ session('error') }}</div>
@endif
```

### Passing data

```php
return view('books', compact('books'));
return view('books')->with('books', $books);
return view('books', ['books' => $books]);
```

---

## Migrations

```bash
php artisan migrate
php artisan migrate:rollback
php artisan migrate:fresh --seed
```

---

## Seeders

```bash
php artisan db:seed --class=BookSeeder
php artisan db:seed
```

---

## Tips

- Always use `php artisan make:*` to generate files — never create them manually.
- Use `findOrFail()` instead of `find()` to automatically return a 404 when a record doesn't exist.
- Use named routes (`->name('...')`) and reference them with `route()` so URLs never break on path changes.
- Use middleware for access control — keep that logic out of controllers.
- Use `compact()` for clean, concise data passing to views.
