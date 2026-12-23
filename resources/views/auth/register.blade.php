@extends('layouts.app')

@section('title', "Register — Paddler's Coffee Hauz")

@push('styles')
<style>
    .auth-wrapper {
        max-width: 460px;
        margin: 3rem auto;
        padding: 2rem;
        background: var(--coffee-surface);
        border: 1px solid var(--coffee-border);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-soft);
    }
    .auth-wrapper h1 {
        font-family: var(--font-heading);
        color: var(--espresso);
        margin-bottom: 0.35rem;
        font-size: 1.75rem;
    }
    .auth-subtitle {
        color: var(--coffee-muted);
        margin-bottom: 1.5rem;
        font-size: var(--text-sm);
    }
    .form-group {
        margin-bottom: 1.1rem;
    }
    .form-group label {
        display: block;
        font-weight: 700;
        color: var(--espresso);
        margin-bottom: 0.35rem;
        font-size: var(--text-sm);
    }
    .form-control {
        width: 100%;
        padding: 0.7rem 0.9rem;
        border: 1px solid var(--coffee-border);
        border-radius: var(--radius-sm);
        font-family: var(--font-body);
        font-size: var(--text-base);
        background: var(--white);
        color: var(--espresso);
    }
    .form-control:focus {
        outline: 2px solid var(--mocha);
        border-color: var(--mocha);
    }
    .form-error {
        color: #b42318;
        font-size: var(--text-xs);
        margin-top: 0.35rem;
        font-weight: 600;
    }
    .btn-primary {
        width: 100%;
        padding: 0.8rem 1.2rem;
        border: none;
        border-radius: var(--radius-pill);
        background: var(--espresso);
        color: var(--white);
        font-family: var(--font-heading);
        font-size: var(--text-base);
        cursor: pointer;
        transition: var(--transition);
    }
    .btn-primary:hover {
        background: var(--mocha);
    }
    .auth-switch {
        margin-top: 1.25rem;
        text-align: center;
        font-size: var(--text-sm);
        color: var(--coffee-muted);
    }
    .auth-switch a {
        color: var(--espresso);
        font-weight: 700;
        text-decoration: underline;
    }
</style>
@endpush

@section('content')
<section class="auth-wrapper">
    <h1>Staff Registration</h1>
    <p class="auth-subtitle">Create a staff account for Paddler's Coffee Hauz operations.</p>

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <div class="form-group">
            <label for="name">Full Name</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="form-control"
                required
                autofocus
                autocomplete="name"
            >
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control"
                required
                autocomplete="email"
            >
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                class="form-control"
                required
                autocomplete="new-password"
            >
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                class="form-control"
                required
                autocomplete="new-password"
            >
        </div>

        <button type="submit" class="btn-primary">Create Staff Account</button>
    </form>

    <p class="auth-switch">
        Already have an account? <a href="{{ route('login') }}">Sign In</a>
    </p>
</section>
@endsection
