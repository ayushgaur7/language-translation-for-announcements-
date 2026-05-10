@extends('layouts.app')

@section('content')
<div style="max-width: 400px; margin: 5rem auto;">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h1 class="page-title">Admin Login</h1>
        <p class="page-subtitle">Sign in to manage announcements</p>
    </div>

    <div class="card">
        <div style="padding: 2rem;">
            @if ($errors->any())
                <div class="alert alert-error">
                    Invalid credentials.
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="field-label" for="email">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="field-label" for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    Log In
                </button>
            </form>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 2rem; font-size: 0.8rem; color: var(--gray-400);">
        admin@station.com / admin123
    </div>
</div>
@endsection
