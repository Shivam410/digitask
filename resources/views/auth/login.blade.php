@extends('layouts.app')

@section('content')
    <div class="card" style="max-width: 460px; margin: 40px auto;">
        <h2 style="margin-top:0;">Login</h2>
        <p class="muted">Use your account to access tasks.</p>

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="grid">
            @csrf
            <div>
                <label class="label">Email</label>
                <input class="input" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div>
                <label class="label">Password</label>
                <input class="input" type="password" name="password" required>
            </div>
            <button class="btn" type="submit">Login</button>
        </form>

        <p class="muted" style="margin-top:14px;">
            No account? <a href="{{ route('register') }}">Create one</a>
        </p>
    </div>
@endsection
