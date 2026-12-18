@extends('layouts.app')

@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/parkandgo-auth.css') }}">
@endpush

@section('content')
<main class="pg-auth pg-auth--split pg-auth--register">
    <section class="pg-auth__panel" aria-labelledby="register-title">
        <div class="pg-auth__form-wrap pg-auth__form-wrap--register">
            <header class="pg-auth__header">
                <h1 id="register-title">Create your account</h1>
                <p>Sign up with email, Google or GitHub.</p>
            </header>
        @include('auth.partials.social-options', ['socialFirst' => true])
        <div class="pg-auth__separator"><span>or sign up with email</span></div>
        <form method="POST" action="{{ route('register.perform') }}">
            @csrf
            <div class="pg-auth__field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Username" value="{{ old('username') }}" autocomplete="username" aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}" @error('username') aria-describedby="username-error" @enderror>
                @error('username') <p class="pg-auth__error" id="username-error">{{ $message }}</p> @enderror
            </div>
            <div class="pg-auth__field">
                <label for="register-email">Email</label>
                <input type="email" id="register-email" name="email" placeholder="Email" value="{{ old('email') }}" autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @error('email') aria-describedby="register-email-error" @enderror>
                @error('email') <p class="pg-auth__error" id="register-email-error">{{ $message }}</p> @enderror
            </div>
            <div class="pg-auth__field">
                <label for="register-password">Password</label>
                <input type="password" id="register-password" name="password" placeholder="Password" autocomplete="new-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" @error('password') aria-describedby="register-password-error" @enderror>
                @error('password') <p class="pg-auth__error" id="register-password-error">{{ $message }}</p> @enderror
            </div>
            <div class="pg-auth__terms">
                <label for="terms"><input type="checkbox" name="terms" id="terms" value="1" {{ old('terms') ? 'checked' : '' }} aria-invalid="{{ $errors->has('terms') ? 'true' : 'false' }}" @error('terms') aria-describedby="terms-error" @enderror> <span>I agree the Terms and Conditions</span></label>
                @error('terms') <p class="pg-auth__error" id="terms-error">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="pg-auth__button pg-auth__button--dark">Sign up with email</button>
        </form>
        <p class="pg-auth__signin">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
        </div>
    </section>
    <aside class="pg-auth__visual pg-auth__visual--tinted" aria-hidden="true">
        <div class="pg-auth__photo" style="background-image: url('{{ asset('img/parking1.jpg') }}')"></div>
        <div class="pg-auth__visual-copy">
            <h2>Welcome!</h2>
            <p>Manage your parking activity with one account.</p>
        </div>
    </aside>
</main>
@endsection
