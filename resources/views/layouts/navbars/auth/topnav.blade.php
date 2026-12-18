<header class="pg-topnav" aria-label="Page header">
    <div>
        <p class="pg-breadcrumb">Pages / {{ $title ?? 'Dashboard' }}</p>
        <h1 class="pg-page-title">{{ $title ?? 'Dashboard' }}</h1>
    </div>
    <div class="pg-topnav-actions">
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="pg-logout" type="submit">Log out</button>
        </form>
        <button type="button" class="pg-menu-button" id="iconNavbarSidenav" aria-label="Open navigation" aria-controls="sidenav-main" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
