
@if ($socialFirst ?? false)
    <p class="pg-auth__providers-label">Sign up with</p>
@else
    <div class="pg-auth__separator"><span>or continue with</span></div>
@endif
<div class="pg-auth__providers" aria-label="Social sign-in options">
    <a class="pg-auth__oauth" href="{{ route('google.redirect') }}" @unless(config('services.google.client_id') && config('services.google.client_secret')) aria-describedby="google-setup" @endunless>
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path fill="#4285F4" d="M21.6 12.23c0-.71-.06-1.39-.19-2.05H12v3.87h5.38a4.6 4.6 0 0 1-2 3.02v2.5h3.23c1.9-1.75 2.99-4.34 2.99-7.34Z"/>
            <path fill="#34A853" d="M12 22c2.7 0 4.96-.89 6.61-2.43l-3.23-2.5c-.89.6-2.03.97-3.38.97-2.6 0-4.8-1.75-5.59-4.1H3.08v2.58A10 10 0 0 0 12 22Z"/>
            <path fill="#FBBC05" d="M6.41 13.94a6.01 6.01 0 0 1 0-3.88V7.48H3.08a10 10 0 0 0 0 9.04l3.33-2.58Z"/>
            <path fill="#EA4335" d="M12 5.96c1.43 0 2.72.49 3.73 1.47l2.8-2.8A9.55 9.55 0 0 0 12 2a10 10 0 0 0-8.92 5.48l3.33 2.58c.79-2.35 2.99-4.1 5.59-4.1Z"/>
        </svg>
        <span>Continue with Google</span>
    </a>
    <a class="pg-auth__oauth" href="{{ route('github.redirect') }}" @unless(config('services.github.client_id') && config('services.github.client_secret')) aria-describedby="github-setup" @endunless>
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12 .75a11.25 11.25 0 0 0-3.558 21.924c.563.105.769-.245.769-.544 0-.267-.01-.974-.015-1.913-3.128.68-3.789-1.507-3.789-1.507-.512-1.301-1.249-1.648-1.249-1.648-1.021-.698.078-.684.078-.684 1.13.08 1.724 1.16 1.724 1.16 1.004 1.722 2.633 1.224 3.276.936.102-.728.393-1.224.714-1.505-2.497-.284-5.123-1.249-5.123-5.56 0-1.228.439-2.231 1.159-3.018-.116-.285-.502-1.429.11-2.979 0 0 .945-.302 3.094 1.153a10.78 10.78 0 0 1 5.632 0c2.148-1.455 3.092-1.153 3.092-1.153.614 1.55.228 2.694.112 2.979.722.787 1.157 1.79 1.157 3.018 0 4.322-2.63 5.272-5.136 5.551.404.35.764 1.04.764 2.095 0 1.512-.014 2.73-.014 3.101 0 .302.203.655.774.544A11.25 11.25 0 0 0 12 .75Z"/></svg>
        <span>Continue with GitHub</span>
    </a>
</div>
@if (!config('services.google.client_id') || !config('services.google.client_secret') || !config('services.github.client_id') || !config('services.github.client_secret'))
    <p class="pg-auth__setup-note">Social sign-in needs provider setup.
        @if (!config('services.google.client_id') || !config('services.google.client_secret'))<span id="google-setup"> Google is not configured.</span>@endif
        @if (!config('services.github.client_id') || !config('services.github.client_secret'))<span id="github-setup"> GitHub is not configured.</span>@endif
    </p>
@endif
