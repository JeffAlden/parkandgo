@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])

@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/parkandgo-dashboard.css') }}">
@endpush

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Dashboard'])
    <div class="pg-dashboard">
        <section class="pg-dashboard__metrics" aria-label="Dashboard metrics">
            <article class="pg-metric">
                <div><p class="pg-metric__label">Today's Money</p><h2>₱53,000</h2><p class="pg-metric__change"><strong class="pg-positive">+55%</strong> since yesterday</p></div>
                <span class="pg-metric__icon pg-metric__icon--primary" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M15 9H11a2 2 0 0 0 0 4h2a2 2 0 0 1 0 4H9m3-10v2m0 8v2"/></svg></span>
            </article>
            <article class="pg-metric">
                <div><p class="pg-metric__label">Today's Users</p><h2>2,300</h2><p class="pg-metric__change"><strong class="pg-positive">+3%</strong> since last week</p></div>
                <span class="pg-metric__icon pg-metric__icon--danger" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c5 5 5 13 0 18M12 3c-5 5-5 13 0 18"/></svg></span>
            </article>
            <article class="pg-metric">
                <div><p class="pg-metric__label">New Clients</p><h2>+3,462</h2><p class="pg-metric__change"><strong class="pg-negative">-2%</strong> since last quarter</p></div>
                <span class="pg-metric__icon pg-metric__icon--success" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 3h14v13H5zM8 7h8M8 11h5M9 16v5l3-2 3 2v-5"/></svg></span>
            </article>
            <article class="pg-metric">
                <div><p class="pg-metric__label">Sales</p><h2>₱103,430</h2><p class="pg-metric__change"><strong class="pg-positive">+5%</strong> than last month</p></div>
                <span class="pg-metric__icon pg-metric__icon--warning" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4h3l2 12h12l2-9H6"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg></span>
            </article>
        </section>

        <div class="pg-dashboard__grid">
            <section class="pg-panel pg-sales" aria-labelledby="pg-sales-title">
                <div class="pg-panel__header"><h2 id="pg-sales-title">Sales overview</h2><p><span class="pg-positive" aria-hidden="true">↑</span> <strong>4% more</strong> in 2023</p></div>
                <div class="pg-sales__chart"><canvas id="chart-line" role="img" aria-label="Sales overview line chart: mobile apps, April through December"></canvas></div>
            </section>
            <section class="pg-carousel" aria-label="Featured messages" aria-roledescription="carousel" data-pg-carousel>
                <div class="pg-carousel__slide is-active" aria-roledescription="slide" aria-label="1 of 3" style="background-image: url('{{ asset('img/carousel-1.jpg') }}')">
                    <div class="pg-carousel__caption"><span class="pg-carousel__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h4l2-3h6l2 3h4v13H3z"/><circle cx="12" cy="13" r="3"/></svg></span><h2>Get started with Park and Go</h2><p>There’s nothing I really wanted to do in life that I wasn’t able to get good at.</p></div>
                </div>
                <div class="pg-carousel__slide" aria-roledescription="slide" aria-label="2 of 3" style="background-image: url('{{ asset('img/carousel-2.jpg') }}')" hidden>
                    <div class="pg-carousel__caption"><span class="pg-carousel__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18h6m-5 3h4M8 16c0-3-3-4-3-8a7 7 0 0 1 14 0c0 4-3 5-3 8z"/></svg></span><h2>Faster way to create web pages</h2><p>That’s my skill. I’m not really specifically talented at anything except for the ability to learn.</p></div>
                </div>
                <div class="pg-carousel__slide" aria-roledescription="slide" aria-label="3 of 3" style="background-image: url('{{ asset('img/carousel-3.jpg') }}')" hidden>
                    <div class="pg-carousel__caption"><span class="pg-carousel__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 3h10v8a5 5 0 0 1-10 0zM7 5H3v3a4 4 0 0 0 4 4m10-7h4v3a4 4 0 0 1-4 4M12 16v4m-5 1h10"/></svg></span><h2>Share with us your design tips!</h2><p>Don’t be afraid to be wrong because you can’t learn anything from a compliment.</p></div>
                </div>
                <button class="pg-carousel__control pg-carousel__control--prev" type="button" data-pg-slide="prev" aria-label="Previous slide"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg></button>
                <button class="pg-carousel__control pg-carousel__control--next" type="button" data-pg-slide="next" aria-label="Next slide"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button>
            </section>
        </div>

        <div class="pg-dashboard__grid pg-dashboard__grid--lower">
            <section class="pg-panel pg-locations" aria-labelledby="pg-locations-title">
                <div class="pg-panel__header"><h2 id="pg-locations-title">Sales by Location</h2></div>
                <div class="pg-locations__scroll"><table class="pg-locations__table">
                    <thead><tr><th scope="col">Branch</th><th scope="col">Sales</th><th scope="col">Value</th><th scope="col">Bounce</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">Park and Go Carmona</th><td>2500</td><td>₱30,900</td><td>29.9%</td></tr>
                        <tr><th scope="row">Park and Go Makati</th><td>3.900</td><td>₱440,000</td><td>40.22%</td></tr>
                        <tr><th scope="row">Park and Go BGC</th><td>1.400</td><td>₱190,700</td><td>23.44%</td></tr>
                        <tr><th scope="row">Park and Go Laguna</th><td>562</td><td>₱143,960</td><td>32.14%</td></tr>
                    </tbody>
                </table></div>
            </section>
            <section class="pg-panel pg-categories" aria-labelledby="pg-categories-title">
                <div class="pg-panel__header"><h2 id="pg-categories-title">Categories</h2></div>
                <ul class="pg-categories__list">
                    <li><span class="pg-categories__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h9l9 9-9 9-9-9z"/><circle cx="8" cy="8" r="1"/></svg></span><div><h3>Tickets</h3><p>123 closed, <strong>15 open</strong></p></div></li>
                    <li><span class="pg-categories__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16v13H4zM2 4h20v3H2zM9 12h6"/></svg></span><div><h3>Error logs</h3><p>1 is active, <strong>40 closed</strong></p></div></li>
                    <li><span class="pg-categories__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M8 14a5 5 0 0 0 8 0M8 9h.01M16 9h.01"/></svg></span><div><h3>Happy users</h3><p><strong>+ 430</strong></p></div></li>
                </ul>
            </section>
        </div>
        @include('layouts.footers.auth.footer')
    </div>
@endsection

@push('js')
    <script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
    <script src="{{ asset('assets/js/parkandgo-dashboard.js') }}"></script>
@endpush
