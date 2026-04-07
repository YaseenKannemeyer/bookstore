@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<style>
    .hero { text-align: center; padding: 4rem 2rem; background: #fff; border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08); }
    .hero h1 { font-size: 2.5rem; color: #3b1f0e; margin-bottom: 1rem; }
    .hero p { font-size: 1.1rem; color: #666; margin-bottom: 2rem; }
    .btn { display: inline-block; padding: .8rem 2rem; background: #3b1f0e; color: #fff;
           border-radius: 8px; text-decoration: none; font-weight: 600; }
    .btn:hover { background: #5a2f14; }
</style>

<div class="hero">
    <h1>📚 Welcome to BookStore</h1>
    <p>Discover your next favourite book from our curated collection.</p>
    <a href="/books" class="btn">Browse All Books →</a>
</div>
@endsection