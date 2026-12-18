@extends('layouts.app')

@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/parkandgo-auth.css') }}">
@endpush

@section('content')
<main class="pg-auth pg-auth--split">
    <section class="pg-auth__panel" aria-labelledby="change-title">
        <div class="pg-auth__form-wrap">
            <header class="pg-auth__header">
                <h1 id="change-title">Change password</h1>
                <p>Set a new password for your email</p>
            </header>
            <form method="POST" action="{{ route('change.perform') }}">
                @csrf
                <div class="pg-auth__field">
                    <label for="change-email">Email</label>
                    <input type="email" id="change-email" name="email" placeholder="Email" value="{{ old('email') }}" autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @error('email') aria-describedby="change-email-error" @enderror>
                    @error('email') <p class="pg-auth__error" id="change-email-error">{{ $message }}</p> @enderror
                </div>
                <div class="pg-auth__field">
                    <label for="new-password">Password</label>
                    <input type="password" id="new-password" name="password" placeholder="Password" autocomplete="new-password" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" @error('password') aria-describedby="new-password-error" @enderror>
                    @error('password') <p class="pg-auth__error" id="new-password-error">{{ $message }}</p> @enderror
                </div>
                <div class="pg-auth__field">
                    <label for="confirm-password">Confirm password</label>
                    <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm password" autocomplete="new-password" aria-invalid="{{ $errors->has('confirm-password') ? 'true' : 'false' }}" @error('confirm-password') aria-describedby="confirm-password-error" @enderror>
                    @error('confirm-password') <p class="pg-auth__error" id="confirm-password-error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="pg-auth__button">Change password</button>
            </form>
            <div class="pg-auth__alerts" id="alert">
                @include('components.alert')
            </div>
        </div>
    </section>
    <aside class="pg-auth__visual pg-auth__visual--tinted" aria-hidden="true">
        <div class="pg-auth__photo" style="background-image: url('{{ asset('img/parking1.jpg') }}')"></div>
        <div class="pg-auth__visual-copy">
            <h2>"Attention is the new currency"</h2>
            <p>The more effortless the writing looks, the more effort the writer actually put into the process.</p>
        </div>
    </aside>
</main>
@endsection
