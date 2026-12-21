@extends('layouts.frontend')
@section('title', 'About Us — TVFlix Pro Independent TV & Internet Order Desk')
@section('meta_description', 'Learn about TVFlix Pro, an independent authorized US retailer helping households compare satellite TV, home internet, and bundle plans in one phone call.')
@section('meta_keywords', 'about TVFlix Pro, Revive Pinnacle LLC, independent authorized retailer, TV and internet comparison, US order desk')
@section('og_image', 'https://tvflixpro.com/frontend/assets/my-img/about-team.jpg')

@section('content')
<!-- PAGE HEADER -->
<section class="custom-ph custom-ph--photo relative isolate overflow-clip pt-[clamp(2.25rem,1rem_+_3.5vw,4.5rem)] pb-(--section-space)" aria-labelledby="about-page-title">
    <div class="glow-field" aria-hidden="true"><span class="glow custom-ph-glow -top-24 -left-96"></span></div>

    <div class="container custom-ph-grid grid">
        <div>
            <nav class="custom-ph-crumb mb-[clamp(1.5rem,1rem_+_1.5vw,2.5rem)]" aria-label="Breadcrumb" data-anim="fade" data-anim-offset="0">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item" aria-current="page">About Us</li>
                </ol>
            </nav>

            <h1 id="about-page-title" class="custom-ph-title" data-anim="fade-up" data-anim-offset="0" data-anim-delay="80">
                Straightforward help, <span class="block font-normal tracking-[-0.04em]">without the sales maze.</span>
            </h1>

            <p class="custom-lead mt-6" data-anim="fade-up" data-anim-offset="0" data-anim-delay="160">
                We are an independent authorized US retailer built to make comparing satellite TV, home internet, and bundle packages as simple as one phone call.
            </p>

            <div class="flex flex-wrap gap-3 mt-8" data-anim="fade-up" data-anim-offset="0" data-anim-delay="240">
                <a href="tel:+18773477083" class="btn btn-primary btn-lg btn-pill inline-flex items-center gap-2.5">
                    <i class="ph-bold ph-phone" aria-hidden="true"></i>
                    Call +1 (877) 347-7083
                </a>
                <a href="{{ route('services') }}" class="btn btn-lg btn-pill custom-btn-quiet">View Services</a>
            </div>
        </div>

        <div class="relative w-full max-w-168" data-anim="fade" data-anim-offset="0" data-anim-delay="150">
            <figure class="aspect-[5/4] overflow-hidden bg-soft rounded-(--custom-radius-photo) max-sm:aspect-[4/3]">
                <img class="size-full object-cover" src="/frontend/assets/my-img/about-team.jpg" alt="Specialists assisting customers by phone" style="object-position: 50% 30%" fetchpriority="high" decoding="async">
            </figure>
        </div>
    </div>
</section>

<!-- OUR ROLE & TRANSPARENCY -->
<section class="custom-section" aria-labelledby="about-role-title">
    <div class="container grid grid-cols-1 gap-12 items-start lg:grid-cols-2 lg:gap-[clamp(3.5rem,6vw,6rem)]">
        <div data-anim="fade-up">
            <div class="custom-head">
                <h2 id="about-role-title" class="custom-title">How our <span class="custom-title-soft">service works.</span></h2>
                <p class="custom-lead">Shopping for TV and internet often means jumping between different websites and reading fine print. We bring those options into a single conversation.</p>
            </div>
            <ul class="custom-check custom-se-checks" role="list">
                <li>Independent third-party authorized retailer</li>
                <li>Zero charge to call our specialists</li>
                <li>No hidden assistance or consultation fees</li>
                <li>Address-level availability verification</li>
                <li>Side-by-side plan and bundle comparisons</li>
                <li>Live US order placement in minutes</li>
            </ul>
        </div>

        <div class="p-8 bg-(--custom-card) rounded-(--custom-radius-photo) border border-(--color-border)" data-anim="fade-up" data-anim-delay="120">
            <span class="eyebrow text-primary">Important Disclosure</span>
            <h3 class="mt-2 text-[1.5rem] font-bold tracking-[-0.025em]">Independent Authorized Retailer</h3>
            <p class="mt-4 text-[1rem] leading-[1.65] text-(--color-text-soft)">
                We are an independent comparison and order-placement retailer, not a direct satellite TV, cable, or internet service provider. We do not manage monthly billing, existing account changes, or technical troubleshooting.
            </p>
            <p class="mt-4 text-[1rem] leading-[1.65] text-(--color-text-soft)">
                Once you select a package and place a new order with us, your chosen provider handles installation, equipment delivery, ongoing customer support, and billing. We earn compensation from partner networks, so calling us never adds an extra fee for you.
            </p>
            <div class="mt-6 pt-6 border-t border-(--color-border)">
                <a href="tel:+18773477083" class="btn btn-primary btn-pill inline-flex items-center gap-2">
                    <i class="ph-bold ph-phone" aria-hidden="true"></i>
                    Speak With a Specialist: +1 (877) 347-7083
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CLOSING CALL CTA -->
<section class="custom-section" aria-labelledby="about-cta-title">
    <div class="container">
        <div class="custom-section--ink custom-end-card" style="--custom-light-x: 100%; --custom-light-y: 0%; --custom-light: .2" data-anim="fade-up">
            <div class="custom-end-copy">
                <h2 id="about-cta-title" class="custom-title max-w-[16ch]">Have a question about <span class="custom-title-soft">your address?</span></h2>
                <p class="custom-lead">Call our US toll-free desk anytime to see which satellite TV and internet plans are active in your area.</p>
                <div class="flex flex-wrap items-center gap-y-4 gap-x-7 mt-9">
                    <a href="tel:+18773477083" class="btn btn-primary btn-lg btn-pill inline-flex items-center gap-2.5">
                        <i class="ph-bold ph-phone" aria-hidden="true"></i>
                        Call +1 (877) 347-7083
                    </a>
                </div>
            </div>
            <ul class="custom-check custom-end-list" role="list">
                <li>24/7 phone support for new orders</li>
                <li>No obligation to buy</li>
                <li>Clear, plain-English answers</li>
            </ul>
        </div>
    </div>
</section>
@endsection
