<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> BookStore — @yield('title', 'Home')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f0eb; color: #333; }
        nav { background: #3b1f0e; padding: 1rem 2rem; display: flex; gap: 1.5rem; align-items: center; }
        nav a { color: #f5deb3; text-decoration: none; font-weight: 500; }
        nav a:hover { color: #fff; }
        nav .brand { font-size: 1.3rem; font-weight: bold; color: #f5deb3; margin-right: auto; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }
        .alert { padding: .8rem 1.2rem; border-radius: 6px; margin-bottom: 1.5rem; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        footer { text-align: center; padding: 2rem; color: #888; font-size: .9rem; margin-top: 3rem; }
    </style>
    @stack('styles')
</head>
<body>

<nav>
    <span class="brand">📚 BookStore</span>
    <a href="/">Home</a>
    <a href="/books">All Books</a>
    {{-- Task 2: Using the named route() helper --}}
    <a href="{{ route('contact') }}">Contact Us</a>
    <a href="/restricted?age=20">Restricted (age=20)</a>
   
</nav>

<div class="container">
    {{-- Flash messages from middleware redirect --}}
    @if(session('error'))
        <div class="alert alert-error">⚠️ {{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    @yield('content')
</div>

<footer>&copy; {{ date('Y') }} BookStore. Built with Laravel.</footer>
</body>
</html>