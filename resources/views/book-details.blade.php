@extends('layouts.app')

@section('title', $book->title)

@push('styles')
<style>
    .back { display: inline-block; margin-bottom: 1.5rem; color: #5a2f14; text-decoration: none; }
    .back:hover { text-decoration: underline; }
    .detail-card { background: #fff; border-radius: 12px; padding: 2.5rem;
                   box-shadow: 0 2px 12px rgba(0,0,0,.08); display: grid;
                   grid-template-columns: 1fr 1fr; gap: 2rem; }
    @media (max-width: 600px) { .detail-card { grid-template-columns: 1fr; } }
    .book-cover { background: linear-gradient(135deg, #3b1f0e, #8b4513);
                  border-radius: 8px; height: 280px; display: flex; align-items: center;
                  justify-content: center; font-size: 5rem; }
    h1 { color: #3b1f0e; font-size: 1.8rem; margin-bottom: .5rem; }
    .author { color: #888; font-size: 1rem; margin-bottom: 1rem; }
    .badge { display: inline-block; padding: .3rem .8rem; background: #fef3c7;
             color: #92400e; border-radius: 12px; font-size: .85rem; margin-bottom: 1rem; }
    .price { font-size: 2rem; font-weight: bold; color: #15803d; margin: 1rem 0; }
    .desc { color: #555; line-height: 1.7; margin-bottom: 1.5rem; }
    .meta { font-size: .85rem; color: #aaa; border-top: 1px solid #f0e8df; padding-top: 1rem; }
    .btn-buy { display: inline-block; padding: .8rem 2rem; background: #15803d;
               color: #fff; border-radius: 8px; text-decoration: none; font-weight: 600; }
    .btn-buy:hover { background: #166534; }
    .category-note { font-size: .85rem; color: #888; margin-top: .5rem; }
</style>
@endpush

@section('content')
<a href="/books" class="back">← Back to Books</a>

<div class="detail-card">
    <div class="book-cover">📚</div>

    <div>
        <h1>{{ $book->title }}</h1>
        <p class="author">by <strong>{{ $book->author }}</strong></p>
        <span class="badge">{{ ucfirst($book->category) }}</span>

        @if($category)
            <p class="category-note">Browsing in category: <em>{{ ucfirst($category) }}</em></p>
        @endif

        <p class="price">R{{ number_format($book->price, 2) }}</p>
        <p class="desc">{{ $book->description }}</p>
        <a href="#" class="btn-buy">🛒 Add to Cart</a>

        <p class="meta">
            Book ID: #{{ $book->id }} &nbsp;|&nbsp;
            Added: {{ $book->created_at->format('d M Y') }}
        </p>
    </div>
</div>
@endsection