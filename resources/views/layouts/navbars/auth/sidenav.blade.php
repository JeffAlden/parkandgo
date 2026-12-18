<aside class="pg-sidebar" id="sidenav-main" aria-label="Primary navigation">
    <div class="pg-sidebar-head">
        <a class="pg-brand" href="{{ route('home') }}">Park and Go</a>
        <button type="button" class="pg-sidebar-close" id="iconSidenav" aria-label="Close navigation">&times;</button>
    </div>
    <nav class="pg-sidebar-links" id="sidenav-collapse-main" aria-label="Main menu">
        <a class="pg-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18M9 10v10"/></svg>
            <span>Dashboard</span>
        </a>
        <a class="pg-nav-link {{ request()->routeIs('vehicles.index') ? 'active' : '' }}" href="{{ route('vehicles.index') }}" @if(request()->routeIs('vehicles.index')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 16V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8H4Z"/><path d="M4 12h16M7 16v2m10-2v2M7 9h2m6 0h2"/></svg>
            <span>Parked Fleet Overview</span>
        </a>
        <a class="pg-nav-link {{ request()->routeIs('getCheckedOutVehicles') ? 'active' : '' }}" href="{{ route('getCheckedOutVehicles') }}" @if(request()->routeIs('getCheckedOutVehicles')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 13V8a2 2 0 0 1 2-2h10v11H3v-4Zm12-3h3l3 3v4h-6v-7Z"/><circle cx="7" cy="18" r="2"/><circle cx="18" cy="18" r="2"/></svg>
            <span>Checked Out Vehicles</span>
        </a>
        <a class="pg-nav-link {{ request()->routeIs('showReportGenerator') ? 'active' : '' }}" href="{{ route('showReportGenerator') }}" @if(request()->routeIs('showReportGenerator')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 3h8l4 4v14H5V5a2 2 0 0 1 2-2Z"/><path d="M15 3v5h4M8 12h8M8 16h8"/></svg>
            <span>Report Generator</span>
        </a>
        <a class="pg-nav-link {{ request()->routeIs('income-report') ? 'active' : '' }}" href="{{ route('income-report') }}" @if(request()->routeIs('income-report')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18m-9 3v2"/></svg>
            <span>Income Generator</span>
        </a>
    </nav>
</aside>
