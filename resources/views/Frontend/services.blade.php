@extends('layouts.frontend')
@section('title', 'Services — Satellite TV, Internet & Bundles | TVFlix Pro')
@section('meta_description', 'Explore TVFlix Pro services: satellite TV packages, home & satellite internet plans, TV & internet bundles, and instant address availability checks across all 50 US states.')
@section('meta_keywords', 'TVFlix Pro services, satellite TV packages, home internet, satellite internet, TV and internet bundles, address availability check')
@section('og_image', 'https://tvflixpro.com/frontend/assets/my-img/svc-tv-internet-bundle.jpg')

@section('content')
<!-- PAGE HEADER -->
<section class="custom-ph relative isolate overflow-clip pt-[clamp(2.25rem,1rem_+_3.5vw,4.5rem)] pb-(--section-space)" aria-labelledby="services-page-title">
    <div class="glow-field" aria-hidden="true"><span class="glow custom-ph-glow -top-24 -left-96"></span></div>

    <div class="container">
        <nav class="custom-ph-crumb mb-[clamp(1.5rem,1rem_+_1.5vw,2.5rem)]" aria-label="Breadcrumb" data-anim="fade" data-anim-offset="0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Services</li>
            </ol>
        </nav>

        <h1 id="services-page-title" class="custom-ph-title" data-anim="fade-up" data-anim-offset="0" data-anim-delay="80">
            TV, Internet &amp; Bundles, <span class="block font-normal tracking-[-0.04em]">compared in one call.</span>
        </h1>

        <p class="custom-lead mt-6" data-anim="fade-up" data-anim-offset="0" data-anim-delay="160">
            We help US households verify address availability, review real channel lineups and internet speeds, and place new service orders with zero assistance fees.
        </p>

        <div class="flex flex-wrap gap-3 mt-8" data-anim="fade-up" data-anim-offset="0" data-anim-delay="240">
            <a href="tel:+18773477083" class="btn btn-primary btn-lg btn-pill inline-flex items-center gap-2.5">
                <i class="ph-bold ph-phone" aria-hidden="true"></i>
                Call +1 (877) 347-7083
            </a>
            <a href="{{ route('contact') }}" class="btn btn-lg btn-pill custom-btn-quiet">Contact Us</a>
        </div>
    </div>
</section>

<!-- SERVICE CARDS -->
<section class="custom-section" aria-label="Available services">
    <div class="container grid gap-8">

        <!-- Satellite TV -->
        <article id="satellite-tv" class="custom-sv-card" data-anim="fade-up">
            <figure class="custom-sv-media overflow-hidden bg-soft">
                <img class="size-full object-cover" src="/frontend/assets/my-img/svc-satellite-tv.jpg" alt="Satellite TV packages" loading="lazy" decoding="async">
            </figure>
            <div class="custom-sv-body">
                <div class="custom-sv-top">
                    <span class="custom-sv-icon" aria-hidden="true"><i class="ph ph-television"></i></span>
                </div>
                <h2 class="custom-sv-name">Satellite TV Packages</h2>
                <p class="custom-sv-text">Compare residential satellite television packages built around the channels your household actually watches, from local broadcasts to live sports and family entertainment.</p>
                <ul class="custom-check custom-sv-checks" role="list">
                    <li>Local channels &amp; national networks</li>
                    <li>Regional &amp; national sports tiers</li>
                    <li>Whole-home DVR &amp; receiver options</li>
                    <li>Clear breakdown of promotional pricing</li>
                </ul>
                <div class="custom-sv-foot">
                    <span class="custom-sv-plan"><span class="custom-dot custom-dot--ok" aria-hidden="true"></span>Available across all 50 US states</span>
                    <a href="tel:+18773477083" class="btn btn-primary btn-pill inline-flex items-center gap-2">
                        <i class="ph-bold ph-phone" aria-hidden="true"></i>
                        Call +1 (877) 347-7083
                    </a>
                </div>
            </div>
        </article>

        <!-- Home & Satellite Internet -->
        <article id="internet-plans" class="custom-sv-card" data-anim="fade-up">
            <figure class="custom-sv-media overflow-hidden bg-soft">
                <img class="size-full object-cover" src="/frontend/assets/my-img/svc-home-internet.jpg" alt="Home and satellite internet plans" loading="lazy" decoding="async">
            </figure>
            <div class="custom-sv-body">
                <div class="custom-sv-top">
                    <span class="custom-sv-icon" aria-hidden="true"><i class="ph ph-wifi-high"></i></span>
                </div>
                <h2 class="custom-sv-name">Home &amp; Satellite Internet</h2>
                <p class="custom-sv-text">Whether you live in a metro neighborhood or a rural zip code, we check which high-speed or satellite internet plans reach your property and match your daily usage.</p>
                <ul class="custom-check custom-sv-checks" role="list">
                    <li>Download &amp; upload speed comparison</li>
                    <li>Rural &amp; remote satellite internet options</li>
                    <li>Wi-Fi router &amp; equipment details</li>
                    <li>Data policy &amp; contract term review</li>
                </ul>
                <div class="custom-sv-foot">
                    <span class="custom-sv-plan"><span class="custom-dot custom-dot--ok" aria-hidden="true"></span>Address-level speed verification</span>
                    <a href="tel:+18773477083" class="btn btn-primary btn-pill inline-flex items-center gap-2">
                        <i class="ph-bold ph-phone" aria-hidden="true"></i>
                        Call +1 (877) 347-7083
                    </a>
                </div>
            </div>
        </article>

        <!-- TV & Internet Bundles -->
        <article id="tv-internet-bundles" class="custom-sv-card" data-anim="fade-up">
            <figure class="custom-sv-media overflow-hidden bg-soft">
                <img class="size-full object-cover" src="/frontend/assets/my-img/svc-tv-internet-bundle.jpg" alt="TV and internet bundle packages" loading="lazy" decoding="async">
            </figure>
            <div class="custom-sv-body">
                <div class="custom-sv-top">
                    <span class="custom-sv-icon" aria-hidden="true"><i class="ph ph-package"></i></span>
                </div>
                <h2 class="custom-sv-name">TV &amp; Internet Bundles</h2>
                <p class="custom-sv-text">Combine television and home internet on a single order to compare multi-service bundle promotions, installation timelines, and total monthly costs.</p>
                <ul class="custom-check custom-sv-checks" role="list">
                    <li>Side-by-side bundle savings comparison</li>
                    <li>Single call for both TV and internet setup</li>
                    <li>Transparent equipment &amp; activation terms</li>
                    <li>Coordinated installation scheduling</li>
                </ul>
                <div class="custom-sv-foot">
                    <span class="custom-sv-plan"><span class="custom-dot custom-dot--ok" aria-hidden="true"></span>Zero assistance fee</span>
                    <a href="tel:+18773477083" class="btn btn-primary btn-pill inline-flex items-center gap-2">
                        <i class="ph-bold ph-phone" aria-hidden="true"></i>
                        Call +1 (877) 347-7083
                    </a>
                </div>
            </div>
        </article>

        <!-- Address Availability Check -->
        <article id="availability-check" class="custom-sv-card" data-anim="fade-up">
            <figure class="custom-sv-media overflow-hidden bg-soft">
                <img class="size-full object-cover" src="/frontend/assets/media/demos/it-services-1/its1-svc-strategy.webp" alt="Address availability lookup" loading="lazy" decoding="async">
            </figure>
            <div class="custom-sv-body">
                <div class="custom-sv-top">
                    <span class="custom-sv-icon" aria-hidden="true"><i class="ph ph-map-pin"></i></span>
                </div>
                <h2 class="custom-sv-name">Address Availability Check</h2>
                <p class="custom-sv-text">Moving to a new home or switching providers? Give us your street address over the phone and we will confirm every eligible TV and internet option on the spot.</p>
                <ul class="custom-check custom-sv-checks" role="list">
                    <li>Instant ZIP &amp; street-level lookup</li>
                    <li>New mover &amp; homeowner setup help</li>
                    <li>No obligation to place an order</li>
                    <li>Live US specialists available 24/7</li>
                </ul>
                <div class="custom-sv-foot">
                    <span class="custom-sv-plan"><span class="custom-dot custom-dot--ok" aria-hidden="true"></span>Takes under 5 minutes</span>
                    <a href="tel:+18773477083" class="btn btn-primary btn-pill inline-flex items-center gap-2">
                        <i class="ph-bold ph-phone" aria-hidden="true"></i>
                        Call +1 (877) 347-7083
                    </a>
                </div>
            </div>
        </article>

    </div>
</section>

<!-- CLOSING CALL CTA -->
<section class="custom-section" aria-labelledby="services-cta-title">
    <div class="container">
        <div class="custom-section--ink custom-end-card" style="--custom-light-x: 100%; --custom-light-y: 0%; --custom-light: .2" data-anim="fade-up">
            <div class="custom-end-copy">
                <h2 id="services-cta-title" class="custom-title max-w-[16ch]">Ready to compare <span class="custom-title-soft">your options?</span></h2>
                <p class="custom-lead">Call our toll-free US order line to check availability and lock in a package that fits your household.</p>
                <div class="flex flex-wrap items-center gap-y-4 gap-x-7 mt-9">
                    <a href="tel:+18773477083" class="btn btn-primary btn-lg btn-pill inline-flex items-center gap-2.5">
                        <i class="ph-bold ph-phone" aria-hidden="true"></i>
                        Call +1 (877) 347-7083
                    </a>
                </div>
            </div>
            <ul class="custom-check custom-end-list" role="list">
                <li>No charge to call</li>
                <li>Independent comparison guidance</li>
                <li>Direct order placement by phone</li>
            </ul>
        </div>
    </div>
</section>
@endsection
