@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 520px; margin: 40px auto;">
        <h2 style="margin-top:0;">Register</h2>
        <p class="muted">Create a new account.</p>

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}" class="grid">
            @csrf
            <div>
                <label class="label">Name</label>
                <input class="input" type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div>
                <label class="label">Email</label>
                <input class="input" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div>
                <label class="label">Password</label>
                <input class="input" type="password" name="password" required>
            </div>
            <div>
                <label class="label">Confirm Password</label>
                <input class="input" type="password" name="password_confirmation" required>
            </div>
            <button class="btn" type="submit">Register</button>
        </form>

        <p class="muted" style="margin-top:14px;">
            Already have an account? <a href="{{ route('login') }}">Login</a>
        </p>
    </div>
@endsection
