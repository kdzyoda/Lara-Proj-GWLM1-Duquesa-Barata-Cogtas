@extends('layouts.app')

@section('title', "Login — Paddler's Coffee Hauz")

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
    .form-remember {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
        font-size: var(--text-sm);
        color: var(--espresso);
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
    .demo-box {
        margin-top: 1.5rem;
        padding: 1rem;
        background: var(--cream);
        border: 1px dashed var(--caramel);
        border-radius: var(--radius-md);
        font-size: var(--text-xs);
        color: var(--espresso);
    }
    .demo-box strong {
        display: block;
        margin-bottom: 0.35rem;
    }
</style>
@endpush

@section('content')
<section class="auth-wrapper">
    <h1>Staff Sign In</h1>
    <p class="auth-subtitle">Sign in to access Paddler's Coffee Hauz branch operations.</p>

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control"
                required
                autofocus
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
                autocomplete="current-password"
            >
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <label class="form-remember">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
            <span>Remember me</span>
        </label>

        <button type="submit" class="btn-primary">Sign In</button>
    </form>

    <div class="demo-box">
        <strong>Seeded Demo Accounts (password: <code>password</code>)</strong>
        <div>Admin: <code>admin@paddlerscoffee.test</code></div>
        <div>Manager: <code>manager@paddlerscoffee.test</code></div>
        <div>Cashier: <code>cashier@paddlerscoffee.test</code></div>
    </div>

    <p style="margin-top: 1.25rem; text-align: center; font-size: var(--text-sm); color: var(--coffee-muted);">
        New staff member? <a href="{{ route('register') }}" style="color: var(--espresso); font-weight: 700; text-decoration: underline;">Create an account</a>
    </p>
</section>
@endsection
