@extends('layouts.frontend')
@section('title', 'Terms & Conditions | TVFlix Pro')
@section('meta_description', 'Review the Terms & Conditions for using TVFlix Pro (tvflixpro.com) and our independent TV and internet comparison and ordering service.')
@section('meta_keywords', 'TVFlix Pro terms and conditions, Revive Pinnacle LLC, independent authorized retailer, tvflixpro.com')

@section('content')
<section class="custom-ph relative isolate overflow-clip pt-[clamp(2.25rem,1rem_+_3.5vw,4.5rem)] pb-(--section-space)" aria-labelledby="terms-title">
    <div class="glow-field" aria-hidden="true"><span class="glow custom-ph-glow -top-24 -left-96"></span></div>

    <div class="container">
        <nav class="custom-ph-crumb mb-[clamp(1.5rem,1rem_+_1.5vw,2.5rem)]" aria-label="Breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Terms &amp; Conditions</li>
            </ol>
        </nav>

        <h1 id="terms-title" class="custom-ph-title">Terms &amp; Conditions</h1>
        <p class="custom-lead mt-4">Last updated: {{ date('F Y') }}</p>
    </div>
</section>

<section class="custom-section">
    <div class="container max-w-4xl">
        <div class="p-8 sm:p-10 bg-(--custom-card) rounded-(--custom-radius-photo) border border-(--color-border) grid gap-8 text-[1rem] leading-[1.7] text-(--color-text-soft)">
            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">1. Independent Authorized Retailer</h2>
                <p>This website (tvflixpro.com) is operated by <b>Revive Pinnacle LLC</b>, an independent authorized third-party retailer. We are not a direct satellite TV, cable, or internet service provider. We assist customers in comparing available plans and placing new service orders by phone at <a href="tel:+18773477083" class="text-primary font-semibold">+1 (877) 347-7083</a>.</p>
            </div>

            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">2. Availability &amp; Pricing</h2>
                <p>Plan availability, channel lineups, internet speeds, promotional rates, equipment fees, and contract terms depend on your specific US street address and credit/service eligibility with the selected provider. Offers are subject to change without prior notice.</p>
            </div>

            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">3. No Assistance Fee</h2>
                <p>We do not charge callers a fee to compare packages or place orders through our phone desk. We receive compensation from participating provider networks when qualifying orders are completed.</p>
            </div>

            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">4. Service Delivery &amp; Billing</h2>
                <p>Once an order is submitted, installation, hardware, service quality, customer support, and monthly billing are managed solely by the provider you selected, subject to that provider's customer agreement.</p>
            </div>

            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">5. Limitation of Liability</h2>
                <p>Information on this website is provided for general comparison purposes. To the fullest extent permitted by law, we are not liable for provider service outages, installation delays, or changes made by third-party telecommunications carriers.</p>
            </div>

            <div>
                <h2 class="text-[1.375rem] font-bold text-(--color-text) mb-2">6. Contact</h2>
                <p>Questions regarding these Terms &amp; Conditions may be directed to <a href="tel:+18773477083" class="text-primary font-semibold">+1 (877) 347-7083</a>, <a href="mailto:sales@tvflixpro.com" class="text-primary font-semibold">sales@tvflixpro.com</a>, or <b>Revive Pinnacle LLC</b>, 7101 Kaiser PL, Falls Church, VA 22042.</p>
            </div>
        </div>
    </div>
</section>
@endsection
