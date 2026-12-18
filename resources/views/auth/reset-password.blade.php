@extends('layouts.app')

@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/parkandgo-auth.css') }}">
@endpush

@section('content')
<main class="pg-auth pg-auth--split">
    <section class="pg-auth__panel" aria-labelledby="reset-title">
        <div class="pg-auth__form-wrap">
            <header class="pg-auth__header">
                <h1 id="reset-title">Reset your password</h1>
                <p>Enter your email and please wait a few seconds</p>
            </header>
            @if (session('status'))
                <p class="pg-auth__notice pg-auth__notice--success" role="status">{{ session('status') }}</p>
            @endif
            <form method="POST" action="{{ route('reset.perform') }}">
                @csrf
                <div class="pg-auth__field">
                    <label for="reset-email">Email</label>
                    <input type="email" id="reset-email" name="email" placeholder="Email" value="{{ old('email') }}" autocomplete="email" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @error('email') aria-describedby="reset-email-error" @enderror>
                    @error('email') <p class="pg-auth__error" id="reset-email-error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="pg-auth__button">Send Reset Link</button>
                @if ($errors->any())
                    <p class="pg-auth__notice" role="alert">@foreach ($errors->all() as $error)<span class="pg-auth__error">{{ $error }}</span><br>@endforeach</p>
                @endif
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
