@extends('layouts.app')

@section('title', 'All Books')

@push('styles')
<style>
    h1 { color: #3b1f0e; margin-bottom: 1.5rem; }
    .filters { display: flex; gap: .5rem; margin-bottom: 1.5rem; flex-wrap: wrap; }
    .filter-btn { padding: .4rem .9rem; border-radius: 20px; background: #fff; border: 2px solid #d6bfa0;
                  color: #5a2f14; text-decoration: none; font-size: .9rem; }
    .filter-btn.active, .filter-btn:hover { background: #3b1f0e; color: #fff; border-color: #3b1f0e; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 1.5rem; }
    .card { background: #fff; border-radius: 10px; padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.08); transition: transform .2s; }
    .card:hover { transform: translateY(-4px); }
    .card h3 { color: #3b1f0e; margin-bottom: .4rem; font-size: 1.1rem; }
    .card .author { color: #888; font-size: .9rem; margin-bottom: .6rem; }
    .card .badge { display: inline-block; padding: .2rem .6rem; background: #fef3c7;
                   color: #92400e; border-radius: 12px; font-size: .8rem; margin-bottom: .8rem; }
    .card .price { font-size: 1.2rem; font-weight: bold; color: #15803d; margin-bottom: 1rem; }
    .card a { display: block; text-align: center; padding: .5rem; background: #3b1f0e;
              color: #fff; border-radius: 6px; text-decoration: none; font-size: .9rem; }
    .card a:hover { background: #5a2f14; }
    .empty { text-align: center; padding: 3rem; color: #888; }
</style>
@endpush

@section('content')
<h1>📖 Book Collection</h1>

{{-- Category filters --}}
<div class="filters">
    <a href="/books" class="filter-btn {{ !$category ? 'active' : '' }}">All</a>
    @foreach($categories as $cat)
        <a href="/books?category={{ $cat }}"
           class="filter-btn {{ $category === $cat ? 'active' : '' }}">
            {{ ucfirst($cat) }}
        </a>
    @endforeach
</div>

@if($books->isEmpty())
    <div class="empty">No books found in this category.</div>
@else
    <div class="grid">
        @foreach($books as $book)
            <div class="card">
                <h3>{{ $book->title }}</h3>
                <p class="author">by {{ $book->author }}</p>
                <span class="badge">{{ ucfirst($book->category) }}</span>
                <p class="price">R{{ number_format($book->price, 2) }}</p>
               
                <a href="/books/{{ $book->id }}/{{ $book->category }}">View Details</a>
            </div>
        @endforeach
    </div>
@endif
@endsection