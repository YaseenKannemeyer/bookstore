@extends('layouts.app')
@section('title', 'Contact Us')
@section('content')
<style>
    .contact-box { background: #fff; border-radius: 12px; padding: 2.5rem;
                   max-width: 550px; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
    h1 { color: #3b1f0e; margin-bottom: 1rem; }
    p { color: #555; line-height: 1.7; margin-bottom: .5rem; }
    .url-demo { margin-top: 1.5rem; padding: 1rem; background: #fef3c7;
                border-radius: 8px; font-size: .9rem; color: #92400e; }
    code { background: #f5f0eb; padding: .1rem .4rem; border-radius: 4px; font-family: monospace; }
</style>
<div class="contact-box">
    <h1>📬 Contact Us</h1>
    <p>📧 Email: books@bookstore.co.za</p>
    <p>📞 Phone: +27 21 000 0000</p>
    <p>📍 Address: 1 Book Street, Cape Town, 8001</p>

    {{-- Task 2: Demonstrating route() helper usage --}}
    <div class="url-demo">
        <strong>Named route demo:</strong><br>
        This page URL was generated using:<br>
        <code>{{ "{{ route('contact') }}" }}</code><br>
        which resolves to: <strong>{{ route('contact') }}</strong>
    </div>
</div>
@endsection