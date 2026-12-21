@extends('layouts.frontend')
@section('title', 'Contact Us — Call TVFlix Pro at +1 (877) 347-7083')
@section('meta_description', 'Contact TVFlix Pro 24/7 by calling +1 (877) 347-7083 or emailing sales@tvflixpro.com for address-level TV and internet plan availability.')
@section('meta_keywords', 'contact TVFlix Pro, +1 877 347 7083, sales@tvflixpro.com, Revive Pinnacle LLC, TV and internet order desk')

@section('content')
<!-- PAGE HEADER -->
<section class="custom-ph relative isolate overflow-clip pt-[clamp(2.25rem,1rem_+_3.5vw,4.5rem)] pb-(--section-space)" aria-labelledby="contact-page-title">
    <div class="glow-field" aria-hidden="true"><span class="glow custom-ph-glow -top-24 -left-96"></span></div>

    <div class="container">
        <nav class="custom-ph-crumb mb-[clamp(1.5rem,1rem_+_1.5vw,2.5rem)]" aria-label="Breadcrumb" data-anim="fade" data-anim-offset="0">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page">Contact Us</li>
            </ol>
        </nav>

        <h1 id="contact-page-title" class="custom-ph-title" data-anim="fade-up" data-anim-offset="0" data-anim-delay="80">
            Talk to a specialist <span class="block font-normal tracking-[-0.04em]">right now.</span>
        </h1>

        <p class="custom-lead mt-6" data-anim="fade-up" data-anim-offset="0" data-anim-delay="160">
            Our service is built around direct phone support so you get accurate address-level pricing and availability in minutes—never automated ticket queues.
        </p>
    </div>
</section>

<!-- CONTACT CARDS -->
<section class="custom-section" aria-label="Contact options">
    <div class="container grid grid-cols-1 gap-8 lg:grid-cols-2">

        <!-- Primary Call Card -->
        <div class="custom-section--ink p-8 sm:p-10 rounded-(--custom-radius-photo)" style="--custom-light-x: 100%; --custom-light-y: 0%; --custom-light: .2" data-anim="fade-up">
            <div class="flex items-center gap-3">
                <span class="custom-dot custom-dot--ok" aria-hidden="true"></span>
                <span class="text-[0.9375rem] font-semibold uppercase tracking-[0.06em] text-(--custom-on-ink)">US Toll-Free Sales &amp; Availability</span>
            </div>
            <h2 class="mt-4 text-[clamp(2rem,1.5rem_+_1.5vw,2.75rem)] font-bold tracking-[-0.035em] text-(--custom-on-ink)">
                <a href="tel:+18773477083" class="hover:underline">+1 (877) 347-7083</a>
            </h2>
            <p class="mt-4 text-[1.0625rem] leading-[1.6] text-(--custom-on-ink-soft)">
                Call anytime, 24/7, to check satellite TV packages, internet speeds, and bundle promotions at your street address. There is no charge to call and no assistance fee.
            </p>
            <div class="mt-8">
                <a href="tel:+18773477083" class="btn btn-primary btn-lg btn-pill inline-flex items-center gap-2.5">
                    <i class="ph-bold ph-phone" aria-hidden="true"></i>
                    Call +1 (877) 347-7083 Now
                </a>
            </div>
        </div>

        <!-- Additional Contact Info -->
        <div class="p-8 sm:p-10 bg-(--custom-card) rounded-(--custom-radius-photo) border border-(--color-border) grid gap-6 content-start" data-anim="fade-up" data-anim-delay="120">
            <div>
                <span class="eyebrow text-primary">Other Ways to Reach Us</span>
                <h2 class="mt-2 text-[1.625rem] font-bold tracking-[-0.03em]">Support &amp; Inquiries</h2>
            </div>

            <div class="grid gap-4">
                <div class="flex items-start gap-4 p-4 rounded-xl bg-(--color-bg)">
                    <span class="grid place-items-center size-10 rounded-lg bg-primary text-(--color-on-primary) shrink-0">
                        <i class="ph ph-envelope-simple text-xl" aria-hidden="true"></i>
                    </span>
                    <div>
                        <strong class="block text-[1rem] font-semibold">Email Inquiries</strong>
                        <a href="mailto:sales@tvflixpro.com" class="text-[0.9375rem] text-(--color-text-soft) hover:underline">sales@tvflixpro.com</a>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-4 rounded-xl bg-(--color-bg)">
                    <span class="grid place-items-center size-10 rounded-lg bg-primary text-(--color-on-primary) shrink-0">
                        <i class="ph ph-map-pin text-xl" aria-hidden="true"></i>
                    </span>
                    <div>
                        <strong class="block text-[1rem] font-semibold">Revive Pinnacle LLC</strong>
                        <span class="text-[0.9375rem] text-(--color-text-soft)">7101 Kaiser PL, Falls Church, VA 22042</span>
                    </div>
                </div>


                <div class="flex items-start gap-4 p-4 rounded-xl bg-(--color-bg)">
                    <span class="grid place-items-center size-10 rounded-lg bg-primary text-(--color-on-primary) shrink-0">
                        <i class="ph ph-info text-xl" aria-hidden="true"></i>
                    </span>
                    <div>
                        <strong class="block text-[1rem] font-semibold">Existing Account &amp; Billing</strong>
                        <span class="text-[0.9375rem] text-(--color-text-soft)">We assist with new plan comparisons and orders. For existing service billing or technical support, please contact your provider directly.</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
