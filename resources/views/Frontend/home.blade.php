@extends('layouts.frontend')
@section('title', 'TVFlix Pro — Compare Satellite TV & Internet Bundles by Phone')
@section('meta_description', 'Compare satellite TV packages, high-speed home internet plans, and TV & internet bundles available at your US address with TVFlix Pro. Call +1 (877) 347-7083.')
@section('meta_keywords', 'TVFlix Pro, satellite TV packages, home internet plans, TV and internet bundles, address availability check, compare TV plans, US internet providers')

@section('content')
<!-- HERO -->
<section id="hero" class="custom-hero relative isolate overflow-clip pb-(--section-space)" aria-labelledby="hero-title">
    <div class="glow-field" aria-hidden="true"><span class="glow custom-hero-glow -top-24 -left-96"></span></div>

    <div class="container custom-hero-grid grid gap-12 items-center">
        <div>
            <p class="custom-hero-chip" data-anim="fade" data-anim-offset="0">
                <span class="custom-dot custom-dot--ok" aria-hidden="true"></span>
                <span>Live US Specialists &middot; Available 24/7</span>
            </p>

            <h1 id="hero-title" class="custom-hero-title" data-anim="fade-up" data-anim-offset="0" data-anim-delay="80">
                TV &amp; Internet, <span class="block font-normal tracking-[-0.04em]">matched to your home.</span>
            </h1>

            <p class="custom-lead mt-6" data-anim="fade-up" data-anim-offset="0" data-anim-delay="160">
                Compare satellite TV lineups, high-speed internet plans, and bundled packages available at your address in one quick phone call. Clear options, zero assistance fees.
            </p>

            <div class="flex flex-wrap gap-3 mt-8" data-anim="fade-up" data-anim-offset="0" data-anim-delay="240">
                <a href="tel:+18773477083" class="btn btn-primary btn-lg btn-pill inline-flex items-center gap-2.5">
                    <i class="ph-bold ph-phone" aria-hidden="true"></i>
                    Call +1 (877) 347-7083
                </a>
                <a href="{{ route('services') }}" class="btn btn-lg btn-pill custom-btn-quiet">Explore Services</a>
            </div>

            <ul class="custom-hero-badges" role="list" data-anim="fade-up" data-anim-offset="0" data-anim-delay="320">
                <li><i class="ph ph-check-circle text-primary" aria-hidden="true"></i>No charge to call</li>
                <li><i class="ph ph-map-pin text-primary" aria-hidden="true"></i>Address-specific availability</li>
                <li><i class="ph ph-television text-primary" aria-hidden="true"></i>TV, Internet &amp; Bundles</li>
            </ul>
        </div>

        <div class="relative w-full max-w-176 justify-self-center" data-anim="fade" data-anim-offset="0" data-anim-delay="150">
            <figure class="aspect-[5/4] overflow-hidden bg-soft rounded-(--custom-radius-photo) max-sm:aspect-[4/3]">
                <img class="size-full object-cover" src="/frontend/assets/my-img/hero-specialist.jpg" alt="A customer specialist helping a caller compare home TV and internet plans" style="object-position: 50% 25%" fetchpriority="high" decoding="async">
            </figure>

            <div class="custom-hero-slot">
                <div class="custom-desk custom-hero-desk" data-desk-live>
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="custom-dot custom-dot--ok shrink-0" aria-hidden="true"></span>
                            <strong class="text-[1rem] max-sm:text-[0.9375rem] font-semibold text-(--custom-on-ink) truncate">Availability Desk Live</strong>
                        </div>
                        <span class="custom-desk-tag max-sm:hidden shrink-0">24/7 Support</span>
                    </div>
                    <dl class="custom-desk-stats grid grid-cols-3 py-4.5 max-sm:py-3.5">
                        <div class="custom-desk-stat px-1 sm:px-3">
                            <dt class="max-sm:text-[0.75rem] whitespace-nowrap">Bundles</dt>
                            <dd class="max-sm:text-[1.25rem] whitespace-nowrap">TV + Net</dd>
                        </div>
                        <div class="custom-desk-stat px-1 sm:px-3 border-s border-s-(--custom-line-ink)">
                            <dt class="max-sm:text-[0.75rem] whitespace-nowrap">Support</dt>
                            <dd class="max-sm:text-[1.25rem] whitespace-nowrap">24/7</dd>
                        </div>
                        <div class="custom-desk-stat px-1 sm:px-3 border-s border-s-(--custom-line-ink)">
                            <dt class="max-sm:text-[0.75rem] whitespace-nowrap">Quote</dt>
                            <dd class="max-sm:text-[1.25rem] whitespace-nowrap">Free</dd>
                        </div>
                    </dl>
                    <div class="flex items-center justify-between gap-3 text-[0.9375rem] max-sm:text-[0.8125rem]">
                        <span>Ready to check your ZIP code?</span>
                        <a href="{{ route('contact') }}" class="font-semibold text-(--custom-ok) hover:underline whitespace-nowrap shrink-0">Get in Touch &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section id="services" class="custom-section" aria-labelledby="services-title">
    <div class="container">
        <div class="custom-head custom-head--row" data-anim="fade-up">
            <h2 id="services-title" class="custom-title">Four ways we help <span class="custom-title-soft">your household.</span></h2>
            <p class="custom-lead">Instead of browsing dozens of confusing plan pages, call once and compare what actually works at your street address.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4" data-anim-stagger="100">
            <article class="icon-box icon-box--card custom-services-card" data-anim="fade-up">
                <figure class="custom-services-media aspect-[16/10] overflow-hidden bg-soft">
                    <img class="size-full object-cover" src="/frontend/assets/my-img/svc-satellite-tv.jpg" alt="Satellite TV packages and channel lineups" loading="lazy" decoding="async">
                </figure>
                <span class="icon-box-icon custom-services-icon" aria-hidden="true"><i class="ph ph-television"></i></span>
                <h3 class="custom-services-name">
                    <a href="{{ route('services') }}#satellite-tv" class="custom-services-link">Satellite TV Packages</a>
                </h3>
                <p class="custom-services-text">Compare local stations, sports networks, movie channels, and DVR storage options side by side.</p>
                <span class="custom-services-go" aria-hidden="true"><i class="ph ph-arrow-right"></i></span>
            </article>

            <article class="icon-box icon-box--card custom-services-card" data-anim="fade-up">
                <figure class="custom-services-media aspect-[16/10] overflow-hidden bg-soft">
                    <img class="size-full object-cover" src="/frontend/assets/my-img/svc-home-internet.jpg" alt="High-speed home and satellite internet plans" loading="lazy" decoding="async">
                </figure>
                <span class="icon-box-icon custom-services-icon" aria-hidden="true"><i class="ph ph-wifi-high"></i></span>
                <h3 class="custom-services-name">
                    <a href="{{ route('services') }}#internet-plans" class="custom-services-link">Home &amp; Satellite Internet</a>
                </h3>
                <p class="custom-services-text">Verify download speeds, data allowances, and rural or suburban internet coverage at your address.</p>
                <span class="custom-services-go" aria-hidden="true"><i class="ph ph-arrow-right"></i></span>
            </article>

            <article class="icon-box icon-box--card custom-services-card" data-anim="fade-up">
                <figure class="custom-services-media aspect-[16/10] overflow-hidden bg-soft">
                    <img class="size-full object-cover" src="/frontend/assets/my-img/svc-tv-internet-bundle.jpg" alt="Combined TV and internet bundles" loading="lazy" decoding="async">
                </figure>
                <span class="icon-box-icon custom-services-icon" aria-hidden="true"><i class="ph ph-package"></i></span>
                <h3 class="custom-services-name">
                    <a href="{{ route('services') }}#tv-internet-bundles" class="custom-services-link">TV &amp; Internet Bundles</a>
                </h3>
                <p class="custom-services-text">Pair television and internet together in one call to review multi-service discounts and promotional rates.</p>
                <span class="custom-services-go" aria-hidden="true"><i class="ph ph-arrow-right"></i></span>
            </article>

            <article class="icon-box icon-box--card custom-services-card" data-anim="fade-up">
                <figure class="custom-services-media aspect-[16/10] overflow-hidden bg-soft">
                    <img class="size-full object-cover" src="/frontend/assets/media/demos/it-services-1/its1-svc-strategy.webp" alt="Address availability lookup" loading="lazy" decoding="async">
                </figure>
                <span class="icon-box-icon custom-services-icon" aria-hidden="true"><i class="ph ph-map-pin"></i></span>
                <h3 class="custom-services-name">
                    <a href="{{ route('services') }}#availability-check" class="custom-services-link">Address Availability Check</a>
                </h3>
                <p class="custom-services-text">Give us your street address over the phone and we will confirm every eligible TV and internet option on the spot.</p>
                <span class="custom-services-go" aria-hidden="true"><i class="ph ph-arrow-right"></i></span>
            </article>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section id="how-it-works" class="custom-section" aria-labelledby="how-title">
    <div class="container">
        <div class="custom-head custom-head--row" data-anim="fade-up">
            <h2 id="how-title" class="custom-title">From first call to <span class="custom-title-soft">installation.</span></h2>
            <p class="custom-lead">We check real availability for your home, explain the fine print clearly, and submit your new order while you are on the line.</p>
        </div>

        <figure class="custom-onboarding-photo aspect-[21/8] overflow-hidden bg-soft rounded-(--custom-radius-photo) max-sm:aspect-[4/3]" data-anim="fade-up">
            <img class="size-full object-cover" src="/frontend/assets/my-img/about-team.jpg" alt="Order specialists checking provider availability across the United States" style="object-position: 50% 30%" loading="lazy" decoding="async">
        </figure>

        <ol class="custom-onboarding-steps sm:grid-cols-2 lg:grid-cols-4 lg:-mt-22 lg:mb-0 lg:mx-10 lg:pt-9 lg:pb-10 lg:px-10 lg:bg-(--custom-card) lg:rounded-(--custom-radius-photo)" data-anim="fade-up" data-anim-delay="120">
            <li class="custom-onboarding-step relative pt-6">
                <span class="custom-onboarding-days">Step 01</span>
                <span class="custom-onboarding-icon" aria-hidden="true"><i class="ph ph-phone-call"></i></span>
                <h3 class="custom-onboarding-name">Call Our Desk</h3>
                <p class="custom-onboarding-text">Dial +1 (877) 347-7083 to reach a live specialist with zero hold-time runaround.</p>
            </li>
            <li class="custom-onboarding-step relative pt-6">
                <span class="custom-onboarding-days">Step 02</span>
                <span class="custom-onboarding-icon" aria-hidden="true"><i class="ph ph-map-pin"></i></span>
                <h3 class="custom-onboarding-name">Check Your Address</h3>
                <p class="custom-onboarding-text">Share your ZIP code and street address so we only show plans actually available to you.</p>
            </li>
            <li class="custom-onboarding-step relative pt-6">
                <span class="custom-onboarding-days">Step 03</span>
                <span class="custom-onboarding-icon" aria-hidden="true"><i class="ph ph-sliders-horizontal"></i></span>
                <h3 class="custom-onboarding-name">Compare Plans</h3>
                <p class="custom-onboarding-text">Review channel lineups, speeds, equipment costs, and contract terms in plain English.</p>
            </li>
            <li class="custom-onboarding-step relative pt-6">
                <span class="custom-onboarding-days">Step 04</span>
                <span class="custom-onboarding-icon" aria-hidden="true"><i class="ph ph-check-circle"></i></span>
                <h3 class="custom-onboarding-name">Place Your Order</h3>
                <p class="custom-onboarding-text">Pick the package you want and schedule setup directly with the chosen provider.</p>
            </li>
        </ol>
    </div>
</section>

<!-- FAQ -->
<section id="faq" class="custom-section" aria-labelledby="faq-title">
    <div class="container custom-faq-grid grid [align-items:start]">
        <div>
            <div class="custom-head" data-anim="fade-up">
                <h2 id="faq-title" class="custom-title">Common questions, <span class="custom-title-soft">answered clearly.</span></h2>
            </div>

            <div class="accordion accordion-card custom-faq-list" x-data="{ open: 1 }" data-anim="fade-up" data-anim-delay="100">
                <div class="accordion-item bg-(--custom-card) rounded-lg">
                    <button type="button" class="accordion-trigger text-[1.125rem]" :class="{ 'is-open': open === 1 }" @click="open = open === 1 ? null : 1" :aria-expanded="open === 1">
                        Do you charge a fee for calling or comparing plans?
                        <svg class="accordion-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="accordion-body" :class="{ 'is-open': open === 1 }">
                        <div>No. Calling our toll-free number and comparing available TV, internet, or bundle options is completely free. We do not add any assistance or service fees to your call.</div>
                    </div>
                </div>
                <div class="accordion-item bg-(--custom-card) rounded-lg">
                    <button type="button" class="accordion-trigger text-[1.125rem]" :class="{ 'is-open': open === 2 }" @click="open = open === 2 ? null : 2" :aria-expanded="open === 2">
                        Are you a direct TV or internet service provider?
                        <svg class="accordion-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="accordion-body" :class="{ 'is-open': open === 2 }">
                        <div>We operate as an independent authorized third-party retailer. We help you compare plans and place new service orders, while the provider you select delivers the service, installation, and monthly billing.</div>
                    </div>
                </div>
                <div class="accordion-item bg-(--custom-card) rounded-lg">
                    <button type="button" class="accordion-trigger text-[1.125rem]" :class="{ 'is-open': open === 3 }" @click="open = open === 3 ? null : 3" :aria-expanded="open === 3">
                        Can I check availability before committing to a plan?
                        <svg class="accordion-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="accordion-body" :class="{ 'is-open': open === 3 }">
                        <div>Yes. Just call +1 (877) 347-7083 with your address or ZIP code. We will walk you through every eligible TV and internet option with zero obligation to order.</div>
                    </div>
                </div>
                <div class="accordion-item bg-(--custom-card) rounded-lg">
                    <button type="button" class="accordion-trigger text-[1.125rem]" :class="{ 'is-open': open === 4 }" @click="open = open === 4 ? null : 4" :aria-expanded="open === 4">
                        What information should I have ready when I call?
                        <svg class="accordion-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <div class="accordion-body" :class="{ 'is-open': open === 4 }">
                        <div>Only your street address and ZIP code, plus a rough idea of how many TVs you watch, your must-have channels, or how many devices use Wi-Fi in your home.</div>
                    </div>
                </div>
            </div>
        </div>

        <figure class="[align-self:start]" data-anim="fade-up" data-anim-delay="150">
            <div class="custom-testimonials-media">
                <img class="size-full object-cover" src="/frontend/assets/my-img/customer-review.jpg" alt="Customer reviewing TV and internet bundle options at home" style="object-position: 50% 25%" loading="lazy" decoding="async">
                <span class="custom-testimonials-result"><span class="custom-dot custom-dot--ok" aria-hidden="true"></span>Ordered in one 10-minute call</span>
            </div>
            <blockquote class="custom-testimonials-quote">
                <p>&ldquo;One quick call showed us which satellite TV and internet bundle actually covered our rural address without any guesswork.&rdquo;</p>
            </blockquote>
            <figcaption class="grid gap-0.5">
                <strong class="text-[1rem] font-bold text-text">Megan Clarke</strong>
                <span class="text-[0.9375rem] text-(--custom-meta)">Homeowner &middot; Ohio</span>
            </figcaption>
        </figure>
    </div>
</section>

<!-- CLOSING CALL CTA -->
<section id="call-cta" class="custom-section" aria-labelledby="call-cta-title">
    <div class="container">
        <div class="custom-section--ink custom-end-card" style="--custom-light-x: 100%; --custom-light-y: 0%; --custom-light: .2" data-anim="fade-up">
            <span class="custom-cta-time top-[clamp(1.5rem,1rem_+_2vw,2.5rem)] end-[clamp(1.5rem,1rem_+_2vw,2.5rem)] max-sm:hidden" aria-hidden="true"><span>24/7</span>live</span>

            <div class="custom-end-copy pe-18 max-sm:pe-0">
                <h2 id="call-cta-title" class="custom-title max-w-[14ch]">Compare plans at <span class="custom-title-soft">your address.</span></h2>
                <p class="custom-lead">Speak with a live US order specialist right now to check satellite TV, internet, and bundle pricing where you live.</p>
                <div class="flex flex-wrap items-center gap-y-4 gap-x-7 mt-9">
                    <a href="tel:+18773477083" class="btn btn-primary btn-lg btn-pill inline-flex items-center gap-2.5">
                        <i class="ph-bold ph-phone" aria-hidden="true"></i>
                        Call +1 (877) 347-7083
                    </a>
                    <a href="{{ route('contact') }}" class="custom-end-call inline-flex items-center gap-3 font-semibold">
                        <span class="custom-dot custom-dot--ok" aria-hidden="true"></span>
                        Contact Us
                    </a>
                </div>
            </div>

            <ul class="custom-check custom-end-list" role="list">
                <li>No charge to call</li>
                <li>Zero assistance or hidden fees</li>
                <li>Nationwide US address check</li>
            </ul>
        </div>
    </div>
</section>
@endsection
