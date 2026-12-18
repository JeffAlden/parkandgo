@extends('layouts.app')

@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/parkandgo-auth.css') }}">
@endpush

@section('content')
<main class="pg-auth pg-auth--split">
    <section class="pg-auth__panel" aria-labelledby="login-title">
        <div class="pg-auth__form-wrap">
            <header class="pg-auth__header">
                <h1 id="login-title">Park and Go</h1>
                <p>Enter your email and password to sign in</p>
            </header>
            @if (session('error'))
                <p class="pg-auth__notice" role="alert">{{ session('error') }}</p>
            @endif
            <form method="POST" action="{{ route('login.perform') }}">
                @csrf
                <div class="pg-auth__field">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @error('email') aria-describedby="email-error" @enderror>
                    @error('email') <p class="pg-auth__error" id="email-error">{{ $message }}</p> @enderror
                </div>
                <div class="pg-auth__field">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" @error('password') aria-describedby="password-error" @enderror>
                    @error('password') <p class="pg-auth__error" id="password-error">{{ $message }}</p> @enderror
                </div>
                <label class="pg-auth__remember" for="rememberMe">
                    <input name="remember" type="checkbox" id="rememberMe" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Remember me</span>
                </label>
                <button type="submit" class="pg-auth__button">Sign in</button>
            </form>
            @include('auth.partials.social-options')
            <p class="pg-auth__footnote">Forgot your password? <a href="{{ route('reset-password') }}">Reset it</a></p>
            <p class="pg-auth__footnote pg-auth__footnote--register">New to Park and Go? <a href="{{ route('register') }}">Create an account</a></p>
        </div>
    </section>
    <aside class="pg-auth__visual" aria-hidden="true">
        <div class="pg-auth__photo" style="background-image: url('{{ asset('img/parking1.jpg') }}')"></div>
    </aside>
</main>
<script>
    var emailInput = document.getElementById('email');
    var rememberMeCheckbox = document.getElementById('rememberMe');

    // Laravel's remember-me cookie handles authentication; never persist passwords in browser storage.
    localStorage.removeItem('password');
    if (localStorage.getItem('rememberMe') === 'true') {
        rememberMeCheckbox.checked = true;
        emailInput.value = localStorage.getItem('email') || '';
    }

    rememberMeCheckbox.addEventListener('change', function() {
        localStorage.setItem('rememberMe', rememberMeCheckbox.checked);
        if (rememberMeCheckbox.checked) {
            localStorage.setItem('email', emailInput.value);
        } else {
            localStorage.removeItem('email');
        }
    });

    emailInput.addEventListener('input', function() {
        if (rememberMeCheckbox.checked) {
            localStorage.setItem('email', emailInput.value);
        }
    });
</script>
@endsection
