@extends('layouts.frontend')
@section('title', 'Privacy Policy | TVFlix Pro')
@section('meta_description', 'Read the TVFlix Pro Privacy Policy to learn how we collect, use, and protect your information when you visit tvflixpro.com or call our order desk.')
@section('meta_keywords', 'TVFlix Pro privacy policy, Revive Pinnacle LLC, data protection, tvflixpro.com')

@section('content')
<section class="custom-ph relative isolate overflow-clip pt-[clamp(2.25rem,1rem_+_3.5vw,4.5rem)] pb-(--section-space)" aria-labelledby="privacy-title">
    <div class="glow-field" aria-hidden="true"><span class="glow custom-ph-glow -top-24 -left-96"></span></div>

    <div class="container">
        <nav class="custom-ph-crumb mb-[clamp(1.5rem,1rem_+_1.5vw,2.5rem)]" aria-label="Breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Privacy Policy</li>
            </ol>
        </nav>

        <h1 id="privacy-title" class="custom-ph-title">Privacy Policy</h1>
        <p class="custom-lead mt-4">Last updated: {{ date('F Y') }}</p>
    </div>
</section>

<section class="custom-section">
    <div class="container max-w-4xl">
        <div class="p-8 sm:p-10 bg-(--custom-card) rounded-(--custom-radius-photo) border border-(--color-border) grid gap-8 text-[1rem] leading-[1.7] text-(--color-text-soft)">
            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">1. Overview</h2>
                <p>This Privacy Policy explains how <b>Revive Pinnacle LLC</b> (operating TVFlix Pro at tvflixpro.com) collects, uses, and protects information when you visit our website or call our toll-free order desk at <a href="tel:+18773477083" class="text-primary font-semibold">+1 (877) 347-7083</a> to compare satellite TV, home internet, and bundle services.</p>
            </div>

            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">2. Information You Provide</h2>
                <p>When you speak with our specialists by phone, you may share your name, service street address, ZIP code, phone number, email address, and package preferences so we can check provider availability and process a new service order at your request.</p>
            </div>

            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">3. How We Use Information</h2>
                <p>We use the information you provide strictly to verify which TV and internet plans serve your address, present accurate promotional pricing, and submit new orders to the provider you choose. We do not sell your personal contact details to unrelated third-party marketers.</p>
            </div>

            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">4. Sharing With Selected Providers</h2>
                <p>When you authorize an order, your contact and installation details are shared with the selected television or internet provider so they can complete scheduling, equipment delivery, activation, and ongoing billing under their own privacy policy.</p>
            </div>

            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">5. Cookies &amp; Browser Storage</h2>
                <p>Our website uses minimal browser session storage (such as remembering if you closed our call-specialist popup) to keep navigation smooth. You can clear or disable cookies and storage in your browser settings at any time.</p>
            </div>

            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">6. Contact Us</h2>
                <p>If you have questions about this Privacy Policy, please call <a href="tel:+18773477083" class="text-primary font-semibold">+1 (877) 347-7083</a>, email <a href="mailto:sales@tvflixpro.com" class="text-primary font-semibold">sales@tvflixpro.com</a>, or write to <b>Revive Pinnacle LLC</b>, 7101 Kaiser PL, Falls Church, VA 22042.</p>
            </div>
        </div>
    </div>
</section>
@endsection
