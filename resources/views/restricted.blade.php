@extends('layouts.app')
@section('title', 'Restricted Area')
@section('content')
<style>
    .restricted-box { background: #fff; border-radius: 12px; padding: 2.5rem; max-width: 500px;
                      box-shadow: 0 2px 12px rgba(0,0,0,.08); text-align: center; }
    h1 { color: #991b1b; margin-bottom: 1rem; }
    p { color: #555; line-height: 1.7; }
    .note { margin-top: 1.5rem; padding: 1rem; background: #fef2f2;
            border-radius: 8px; font-size: .9rem; color: #991b1b; }
</style>
<div class="restricted-box">
    <h1>🔞 Restricted Area</h1>
    <p>Welcome! You are old enough to access this page.</p>
    <div class="note">
        This page is protected by <strong>CheckAgeMiddleware</strong>.<br>
        Try accessing with <code>?age=15</code> to be redirected.
    </div>
</div>
@endsection