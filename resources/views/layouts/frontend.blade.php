<!DOCTYPE html>
<html lang="en" data-demo="it-services-1">
<head>
        <meta charset="UTF-8">
        <script data-entrance>(()=>{function p(){let t=document.querySelectorAll("[data-text-reveal]");if(!t.length)return;let d=window.matchMedia("(prefers-reduced-motion: reduce)").matches;if(t.forEach(a=>E(a)),d){t.forEach(a=>a.classList.add("visible","chars-done"));return}t.forEach(a=>{let e=a.querySelectorAll(".char").length;a.addEventListener("animationend",n=>{n.target.classList?.contains("char")&&--e===0&&a.classList.add("chars-done")})});let o=new IntersectionObserver(a=>{a.forEach(e=>{e.isIntersecting&&(e.target.classList.add("visible"),o.unobserve(e.target))})},{threshold:.12,rootMargin:"0px 0px -120px 0px"});t.forEach(a=>o.observe(a))}function E(t){if(t.dataset.textRevealSplit!==void 0)return;let d=t.textContent;t.setAttribute("aria-label",d.trim()),t.textContent="";let o=0,a=d.split(" ");a.forEach((n,i)=>{if(n.length){let r=document.createElement("span");r.className="word";for(let c of n){let s=document.createElement("span");s.className="char",s.setAttribute("aria-hidden","true"),s.style.setProperty("--char-index",o),s.textContent=c,r.append(s),o+=1}t.append(r)}i<a.length-1&&t.append(document.createTextNode(" "))});let e=parseInt(t.dataset.stagger,10);Number.isFinite(e)&&t.style.setProperty("--char-stagger",`${e}ms`),t.dataset.textRevealSplit=""}function h(){let t=document.querySelectorAll("[data-anim], .reveal");if(!t.length)return;if(window.matchMedia("(prefers-reduced-motion: reduce)").matches){t.forEach(e=>e.classList.add("visible","anim-done"));return}let d=e=>{let n=e.currentTarget;e.target===n&&e.animationName.startsWith("nx-")&&n.classList.contains("visible")&&n.classList.add("anim-done")};document.querySelectorAll("[data-anim-stagger]").forEach(e=>{let n=parseInt(e.dataset.animStagger,10);if(!Number.isFinite(n))return;let i=e.dataset.animStaggerBase!==void 0?parseInt(e.dataset.animStaggerBase,10):0;e.querySelectorAll("[data-anim]").forEach((c,s)=>{c.dataset.animDelay===void 0&&c.style.setProperty("--anim-delay",`${i+s*n}ms`)})});let o=new Map,a=(e,n)=>{let i=`${e}|${n}`;if(o.has(i))return o.get(i);let r=new IntersectionObserver(c=>{c.forEach(s=>{let l=s.target,f=l.hasAttribute("data-anim-repeat");if(s.isIntersecting)l.classList.add("visible"),f||r.unobserve(l);else if(f){let m=s.rootBounds,u=s.boundingClientRect;(!m||u.bottom<=m.top||u.top>=m.bottom)&&l.classList.remove("visible","anim-done")}})},{threshold:e,rootMargin:`0px 0px -${n}px 0px`});return o.set(i,r),r};t.forEach(e=>{let{animDuration:n,animDelay:i,animOffset:r,animThreshold:c}=e.dataset,s=r!==void 0?parseInt(r,10):120,l=c!==void 0?parseFloat(c):.12;n&&e.style.setProperty("--anim-duration",`${n}ms`),i&&e.style.setProperty("--anim-delay",`${i}ms`),e.addEventListener("animationend",d),a(l,s).observe(e)})}function g(){p(),h()}document.readyState==="loading"?document.addEventListener("readystatechange",g,{once:!0}):g();})();</script>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="framo-font-files" content="/frontend/assets/fonts/">
        <title>@yield('title', 'TVFlix Pro — Compare Satellite TV & Internet Bundles')</title>
        <meta name="description" content="@yield('meta_description', 'TVFlix Pro helps US households compare satellite TV packages, high-speed home internet plans, and bundled deals available at your address in one quick phone call.')">
        <meta name="keywords" content="@yield('meta_keywords', 'TVFlix Pro, satellite TV packages, home internet plans, TV and internet bundles, address availability check, compare TV and internet plans, US satellite internet')">
        <meta name="author" content="TVFlix Pro (Revive Pinnacle LLC)">
        <meta name="robots" content="@yield('meta_robots', 'index, follow')">
        <meta name="theme-color" content="#ff5630">
        <link rel="canonical" href="@yield('canonical', 'https://tvflixpro.com' . (request()->getPathInfo() === '/' ? '' : request()->getPathInfo()))">

        <!-- Open Graph -->
        <meta property="og:locale" content="en_US">
        <meta property="og:type" content="@yield('og_type', 'website')">
        <meta property="og:site_name" content="TVFlix Pro">
        <meta property="og:title" content="@yield('title', 'TVFlix Pro — Compare Satellite TV & Internet Bundles')">
        <meta property="og:description" content="@yield('meta_description', 'TVFlix Pro helps US households compare satellite TV packages, high-speed home internet plans, and bundled deals available at your address in one quick phone call.')">
        <meta property="og:url" content="@yield('canonical', 'https://tvflixpro.com' . (request()->getPathInfo() === '/' ? '' : request()->getPathInfo()))">
        <meta property="og:image" content="@yield('og_image', 'https://tvflixpro.com/frontend/assets/my-img/hero-specialist.jpg')">
        <meta property="og:image:alt" content="@yield('og_image_alt', 'TVFlix Pro — Satellite TV, Home Internet & Bundles')">

        <!-- Twitter Card -->
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="@yield('title', 'TVFlix Pro — Compare Satellite TV & Internet Bundles')">
        <meta name="twitter:description" content="@yield('meta_description', 'TVFlix Pro helps US households compare satellite TV packages, high-speed home internet plans, and bundled deals available at your address in one quick phone call.')">
        <meta name="twitter:image" content="@yield('og_image', 'https://tvflixpro.com/frontend/assets/my-img/hero-specialist.jpg')">
        <meta name="twitter:image:alt" content="@yield('og_image_alt', 'TVFlix Pro — Satellite TV, Home Internet & Bundles')">

        <!-- Structured Data -->
        <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@graph": [
                {
                    "@@type": "Organization",
                    "name": "TVFlix Pro",
                    "legalName": "Revive Pinnacle LLC",
                    "url": "https://tvflixpro.com",
                    "logo": "https://tvflixpro.com/frontend/assets/my-img/logo.png",
                    "email": "sales@tvflixpro.com",
                    "telephone": "+1-877-347-7083",
                    "address": {
                        "@@type": "PostalAddress",
                        "streetAddress": "7101 Kaiser PL",
                        "addressLocality": "Falls Church",
                        "addressRegion": "VA",
                        "postalCode": "22042",
                        "addressCountry": "US"
                    },
                    "contactPoint": {
                        "@@type": "ContactPoint",
                        "telephone": "+1-877-347-7083",
                        "contactType": "sales",
                        "areaServed": "US",
                        "availableLanguage": "English"
                    }
                },
                {
                    "@@type": "WebSite",
                    "name": "TVFlix Pro",
                    "url": "https://tvflixpro.com"
                }
            ]
        }
        </script>
        <link rel="icon" href="/frontend/assets/my-img/favicon.png" sizes="32x32">
        <link rel="icon" href="/frontend/assets/my-img/favicon.png" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/frontend/assets/my-img/favicon.png">

        <script fetchpriority="low" type="module" crossorigin src="/frontend/assets/demos-DLc63qO_.js"></script>
        <script fetchpriority="low" type="module" crossorigin src="/frontend/assets/main-BNI8PJFr.js"></script>
        <link rel="stylesheet" crossorigin href="/frontend/assets/icons-OUFrZPq8.css">
        <link rel="stylesheet" crossorigin href="/frontend/assets/main-Cww1zcCr.css">
        <link rel="preload" as="style" href="/frontend/assets/fonts/inter_jetbrains-mono-098f3eeb87ad.css?from=https%3A%2F%2Ffonts.googleapis.com%2Fcss2%3Ffamily%3DInter%3Aopsz%2Cwght%4014..32%2C400%3B14..32%2C500%3B14..32%2C600%3B14..32%2C700%26family%3DJetBrains%2BMono%3Awght%40400%3B500%26display%3Dswap" data-theme-fonts>
        <link rel="stylesheet" href="/frontend/assets/css/demos/demo-it-services-1.css">
        <link rel="stylesheet" href="/frontend/assets/css/themes/demo-it-services-1.css" data-theme-file>
        <link rel="stylesheet" href="/frontend/assets/css/custom.css">
        <style>
            .call-popup-backdrop {
                position: fixed;
                inset: 0;
                z-index: 9999;
                display: none;
                align-items: center;
                justify-content: center;
                padding: 1.25rem;
                background: rgba(22, 24, 29, 0.58);
                backdrop-filter: blur(4px);
                opacity: 0;
                transition: opacity 0.25s ease;
            }
            .call-popup-backdrop.is-open {
                display: flex;
                opacity: 1;
            }
            .call-popup-card {
                position: relative;
                width: 100%;
                max-width: 440px;
                padding: 0;
                overflow: hidden;
                text-align: center;
                background: #ffffff;
                color: var(--color-text, #16181d);
                border-radius: 1.5rem;
                box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.28);
            }
            .call-popup-link {
                display: block;
                padding: 2.5rem 2rem 2rem;
                color: inherit;
                text-decoration: none;
                cursor: pointer;
            }
            .call-popup-close {
                position: absolute;
                top: 1rem;
                right: 1rem;
                z-index: 2;
                display: grid;
                place-items: center;
                width: 2.25rem;
                height: 2.25rem;
                border: 0;
                border-radius: 9999px;
                background: transparent;
                color: #62666f;
                font-size: 1.25rem;
                cursor: pointer;
                transition: background 0.15s ease, color 0.15s ease;
            }
            .call-popup-close:hover {
                background: #f1f5f9;
                color: #16181d;
            }
            .call-popup-brand {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.625rem;
                margin-bottom: 1.25rem;
            }
            .call-popup-brand img {
                height: 30px;
                width: auto;
            }
            .call-popup-title {
                margin: 0 0 0.75rem;
                font-size: 1.625rem;
                font-weight: 700;
                line-height: 1.2;
                letter-spacing: -0.03em;
                color: #16181d;
            }
            .call-popup-text {
                margin: 0 0 1.75rem;
                font-size: 1rem;
                line-height: 1.55;
                color: #62666f;
            }
            .call-popup-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.625rem;
                width: 100%;
                padding: 1rem 1.5rem;
                font-size: 1.125rem;
                font-weight: 700;
                color: #ffffff;
                background: var(--color-primary, #ff5630);
                border-radius: 9999px;
                text-decoration: none;
                transition: transform 0.15s ease, filter 0.15s ease;
            }
            .call-popup-card:hover .call-popup-btn,
            .call-popup-btn:hover {
                color: #ffffff;
                filter: brightness(0.94);
                transform: translateY(-1px);
            }
            .call-popup-note {
                margin: 1rem 0 0;
                font-size: 0.875rem;
                color: #62666f;
            }
            @media (max-width: 1023px) {
                .custom-nav-action {
                    display: none !important;
                }
            }
            @media (max-width: 639px) {
                .site-topbar-aside {
                    display: none;
                }
                .custom-hero-desk {
                    padding: 1rem 1.125rem !important;
                    max-width: 100%;
                }
                .custom-hero-desk .custom-desk-stat {
                    padding-inline: 0.5rem;
                }
                .custom-hero-desk .custom-desk-stat:first-child {
                    padding-inline-start: 0;
                }
                .custom-hero-desk .custom-desk-stat:last-child {
                    padding-inline-end: 0;
                }
                .custom-hero-desk .custom-desk-stat dt {
                    font-size: 0.75rem;
                    white-space: nowrap;
                }
                .custom-hero-desk .custom-desk-stat dd {
                    font-size: 1.1875rem;
                    line-height: 1.2;
                    white-space: nowrap;
                }
            }
            .floating-call-btn {
                position: fixed;
                bottom: 2rem;
                left: 2rem;
                z-index: 990;
                display: inline-flex;
                align-items: center;
                gap: 0.625rem;
                text-decoration: none;
                color: #ffffff;
            }
            .floating-call-icon {
                position: relative;
                display: grid;
                place-items: center;
                width: 3.25rem;
                height: 3.25rem;
                border-radius: 9999px;
                background: var(--color-primary, #ff5630);
                color: #ffffff;
                font-size: 1.375rem;
                box-shadow: 0 10px 25px -5px rgba(255, 86, 48, 0.45);
                transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, filter 0.25s ease;
            }
            .floating-call-icon::before {
                content: "";
                position: absolute;
                inset: 0;
                border-radius: 9999px;
                background: var(--color-primary, #ff5630);
                opacity: 0.35;
                z-index: -1;
                animation: floating-call-pulse 2.2s ease-out infinite;
            }
            .floating-call-btn:hover .floating-call-icon {
                transform: translateY(-3px) scale(1.06);
                box-shadow: 0 16px 32px -6px rgba(255, 86, 48, 0.55);
                filter: brightness(1.04);
            }
            .floating-call-btn:hover .floating-call-icon::before {
                animation: none;
                opacity: 0;
            }
            .floating-call-label {
                padding: 0.5rem 0.9rem;
                border-radius: 9999px;
                background: #16181d;
                color: #ffffff;
                font-size: 0.875rem;
                font-weight: 600;
                white-space: nowrap;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
                opacity: 0;
                transform: translateX(-8px);
                pointer-events: none;
                transition: opacity 0.22s ease, transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .floating-call-btn:hover .floating-call-label,
            .floating-call-btn:focus-visible .floating-call-label {
                opacity: 1;
                transform: translateX(0);
            }
            @keyframes floating-call-pulse {
                0% { transform: scale(1); opacity: 0.45; }
                75%, 100% { transform: scale(1.55); opacity: 0; }
            }
            @media (max-width: 639px) {
                .floating-call-btn {
                    bottom: 1.25rem;
                    left: 1.25rem;
                }
                .floating-call-label {
                    display: none;
                }
            }
        </style>
    </head>
    <body>

        <header class="site-header header-utility header-topbar nav-style-underline" data-header>

            <!-- Topbar -->
            <div class="site-topbar site-topbar--contact custom-topbar">
                <div class="site-topbar-inner container">
                    <div class="site-topbar-meta">
                        <a href="tel:+18773477083" class="site-topbar-meta-item custom-topbar-desk gap-2 text-[0.9375rem]">
                            <span class="custom-dot custom-dot--ok" aria-hidden="true"></span>
                            <span>24/7 Order &amp; Availability Desk <strong class="font-semibold text-(--custom-on-ink) tabular-nums">+1 (877) 347-7083</strong></span>
                        </a>
                        <span class="site-topbar-meta-item gap-2 text-[0.9375rem] max-md:hidden">
                            <i class="ph ph-phone-call text-[1.0625rem]" aria-hidden="true"></i>
                            Free US Consultation
                        </span>
                        <span class="site-topbar-meta-item gap-2 text-[0.9375rem] max-md:hidden">
                            <i class="ph ph-check-circle text-[1.0625rem]" aria-hidden="true"></i>
                            No Assistance Fee
                        </span>
                    </div>

                    <div class="site-topbar-aside">
                        <a href="tel:+18773477083" class="site-topbar-meta-item gap-1.5 text-[0.875rem] font-semibold text-(--custom-on-ink)">
                            <i class="ph ph-phone text-[1rem]" aria-hidden="true"></i>
                            <span>Call Now</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main navbar -->
            <nav class="navbar" role="navigation" aria-label="Main navigation">
                <div class="navbar-inner container">

                    <!-- Brand (Current logo kept for later replacement) -->
                    <a href="{{ route('home') }}" class="brand">
                        <img class="brand-logo" src="/frontend/assets/my-img/logo.png" alt="TVFlix Pro Logo" width="120" height="32" style="--logo-tint: url(#logo-tint-header)">
                        <svg class="brand-tint" aria-hidden="true" focusable="false">
                            <filter id="logo-tint-header" color-interpolation-filters="sRGB">
                                <feFlood flood-color="currentColor" />
                                <feComposite in2="SourceAlpha" operator="in" />
                            </filter>
                        </svg>
                    </a>

                    <!-- Desktop navigation links -->
                    <ul class="nav-links" role="list">
                        <li>
                            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                        </li>
                        <li>
                            <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
                        </li>
                        <li>
                            <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
                        </li>
                        <li>
                            <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a>
                        </li>
                    </ul>

                    <!-- Right-side actions -->
                    <div class="nav-actions">
                        <a href="tel:+18773477083" class="btn btn-primary btn-pill custom-nav-action whitespace-nowrap inline-flex items-center gap-2">
                            <i class="ph-bold ph-phone" aria-hidden="true"></i>
                            Call +1 (877) 347-7083
                        </a>

                        <button class="hamburger" data-toggle aria-expanded="false" aria-controls="mobile-nav" aria-label="Open navigation menu">
                            <i class="ph ph-list text-xl nav-toggle-open" aria-hidden="true"></i>
                            <i class="ph ph-x text-xl nav-toggle-close" aria-hidden="true"></i>
                        </button>
                    </div>

                </div>

                <!-- Mobile navigation panel -->
                <div id="mobile-nav" class="mobile-nav" data-mobile-nav data-lenis-prevent role="dialog" aria-modal="true" aria-label="Site navigation">
                    <div class="nav-panel-menu">
                        <div data-mobile-links></div>

                        <div class="nav-panel-cta grid gap-4 mt-6">
                            <a href="tel:+18773477083" class="btn btn-primary btn-pill inline-flex items-center justify-center gap-2">
                                <i class="ph-bold ph-phone" aria-hidden="true"></i>
                                Call +1 (877) 347-7083
                            </a>
                            <span class="inline-flex items-center justify-center gap-2 text-[0.9375rem] font-medium text-text">
                                <span class="custom-dot custom-dot--ok" aria-hidden="true"></span>
                                Available 24/7 · No Charge to Call
                            </span>
                        </div>
                    </div>
                </div>

            </nav>

        </header>

        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="site-footer site-footer--dark footer-contact custom-footer [background:var(--custom-ink)]">

            <span class="footer-contact-glow -right-56 -bottom-72 opacity-20" aria-hidden="true"></span>

            <!-- Help-now line -->
            <div class="footer-contact-cta py-[clamp(2.25rem,4vw,3rem)] text-start">
                <div class="container flex flex-wrap items-center justify-between gap-y-5 gap-x-8">
                    <p class="footer-contact-cta-text custom-footer-cta-text justify-start gap-4 text-[clamp(1.625rem,1.2rem_+_1.6vw,2.5rem)] font-bold tracking-[-0.035em]" data-anim="fade-up">
                        <span class="custom-dot custom-dot--ok" aria-hidden="true"></span>
                        <span>Ready to check TV &amp; internet plans at your address?</span>
                    </p>
                    <div class="flex flex-wrap items-center gap-y-4 gap-x-7" data-anim="fade-up" data-anim-delay="100">
                        <a href="tel:+18773477083" class="footer-contact-cta-link text-[1.0625rem] tabular-nums">
                            +1 (877) 347-7083
                            <span class="footer-contact-cta-go"><i class="ph ph-phone" aria-hidden="true"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="footer-main">
                <div class="container">
                    <div class="grid grid-cols-1 gap-y-12 gap-x-8 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,0.8fr)_minmax(0,0.8fr)_minmax(0,1.1fr)]" data-anim-stagger="80">

                        <!-- Brand -->
                        <div data-anim="fade-up">
                            <a href="{{ route('home') }}" class="brand footer-contact-brand">
                                <img class="brand-logo" src="/frontend/assets/my-img/logo.png" alt="TVFlix Pro Logo" width="120" height="32" style="--logo-tint: url(#logo-tint-footer)">
                                <svg class="brand-tint" aria-hidden="true" focusable="false">
                                    <filter id="logo-tint-footer" color-interpolation-filters="sRGB">
                                        <feFlood flood-color="currentColor" />
                                        <feComposite in2="SourceAlpha" operator="in" />
                                    </filter>
                                </svg>
                            </a>
                            <p class="footer-detail max-w-[34ch] mt-5 mb-6 text-[1rem] leading-[1.6]">An independent US authorized retailer helping households compare satellite TV packages, high-speed internet plans, and bundled deals in one quick phone call.</p>
                            <ul class="flex flex-wrap gap-2" role="list">
                                <li class="inline-flex items-center gap-[0.4rem] py-1.5 px-3 text-[0.9375rem] text-(--footer-title) border border-(--footer-rule) rounded-pill"><i class="ph ph-phone-call text-(--footer-em)" aria-hidden="true"></i>Phone-first ordering</li>
                                <li class="inline-flex items-center gap-[0.4rem] py-1.5 px-3 text-[0.9375rem] text-(--footer-title) border border-(--footer-rule) rounded-pill"><i class="ph ph-shield-check text-(--footer-em)" aria-hidden="true"></i>No assistance fee</li>
                            </ul>
                        </div>

                        <!-- Services -->
                        <nav aria-label="Services" data-anim="fade-up">
                            <span class="footer-eyebrow mb-4">Services</span>
                            <ul class="custom-footer-links grid gap-2.5" role="list">
                                <li><a class="text-[1rem]" href="{{ route('services') }}#satellite-tv">Satellite TV Packages</a></li>
                                <li><a class="text-[1rem]" href="{{ route('services') }}#internet-plans">Home &amp; Satellite Internet</a></li>
                                <li><a class="text-[1rem]" href="{{ route('services') }}#tv-internet-bundles">TV &amp; Internet Bundles</a></li>
                                <li><a class="text-[1rem]" href="{{ route('services') }}#availability-check">Address Availability Check</a></li>
                            </ul>
                        </nav>

                        <!-- Company -->
                        <nav aria-label="Company" data-anim="fade-up">
                            <span class="footer-eyebrow mb-4">Company</span>
                            <ul class="custom-footer-links grid gap-2.5" role="list">
                                <li><a class="text-[1rem]" href="{{ route('home') }}">Home</a></li>
                                <li><a class="text-[1rem]" href="{{ route('about') }}">About Us</a></li>
                                <li><a class="text-[1rem]" href="{{ route('services') }}">Services</a></li>
                                <li><a class="text-[1rem]" href="{{ route('contact') }}">Contact Us</a></li>
                            </ul>
                        </nav>

                        <!-- Call & Support -->
                        <div data-anim="fade-up">
                            <span class="footer-eyebrow mb-4">Call Our Desk</span>
                            <a href="tel:+18773477083" class="footer-contact-item">
                                <i class="ph ph-phone-call" aria-hidden="true"></i>
                                <span><strong class="block mb-0.5 font-semibold text-(--footer-title)">US Toll-Free Sales Line</strong>+1 (877) 347-7083<br>Available 24/7 for New Orders</span>
                            </a>
                            <a href="mailto:sales@tvflixpro.com" class="footer-contact-item mt-2">
                                <i class="ph ph-envelope-simple" aria-hidden="true"></i>
                                <span>sales@tvflixpro.com</span>
                            </a>
                            <div class="footer-contact-item mt-2">
                                <i class="ph ph-map-pin" aria-hidden="true"></i>
                                <span><strong class="block mb-0.5 font-semibold text-(--footer-title)">Revive Pinnacle LLC</strong>7101 Kaiser PL<br>Falls Church, VA 22042</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Legal row -->
            <div class="footer-bottom">
                <div class="container footer-bottom-inner">
                    <span>&copy; {{ date('Y') }} TVFlix Pro (Revive Pinnacle LLC). All rights reserved.</span>
                    <ul class="footer-nav" role="list">
                        <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                    </ul>
                </div>
            </div>

        </footer>

        <!-- Floating Call Button (Left) -->
        <a href="tel:+18773477083" class="floating-call-btn" aria-label="Call +1 (877) 347-7083">
            <span class="floating-call-icon" aria-hidden="true">
                <i class="ph-bold ph-phone"></i>
            </span>
            <span class="floating-call-label">Call +1 (877) 347-7083</span>
        </a>

        <!-- Back to top button -->
        <button data-back-top aria-label="Back to top" class="back-to-top fixed bottom-8 right-8 w-11 h-11 rounded-full flex items-center justify-center cursor-pointer border-0 bg-primary shadow-token-lg z-sticky">
            <i class="ph ph-arrow-up"></i>
        </button>

        <!-- Call Specialist Popup Modal -->
        <div id="call-specialist-popup" class="call-popup-backdrop" role="dialog" aria-modal="true" aria-labelledby="call-popup-title">
            <div class="call-popup-card">
                <button type="button" class="call-popup-close" id="call-popup-close" aria-label="Close popup">
                    <i class="ph ph-x" aria-hidden="true"></i>
                </button>
                <a href="tel:+18773477083" class="call-popup-link">
                    <div class="call-popup-brand">
                        <img src="/frontend/assets/my-img/logo.png" alt="TVFlix Pro Logo" width="120" height="30">
                    </div>
                    <h2 id="call-popup-title" class="call-popup-title">Need TV or Internet Service?</h2>
                    <p class="call-popup-text">Speak with a real specialist to compare satellite TV packages, internet plans, and bundles available at your address.</p>
                    <span class="call-popup-btn">
                        <i class="ph-bold ph-phone" aria-hidden="true"></i>
                        Call +1 (877) 347-7083
                    </span>
                    <p class="call-popup-note">No charge to call &middot; No assistance fee</p>
                </a>
            </div>
        </div>

        <script defer src="/frontend/assets/js/demos/demo-it-services-1.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var popup = document.getElementById('call-specialist-popup');
                var closeBtn = document.getElementById('call-popup-close');
                if (!popup || !closeBtn) return;

                function openPopup() {
                    popup.classList.add('is-open');
                }
                function closePopup() {
                    popup.classList.remove('is-open');
                }

                setTimeout(openPopup, 5000);

                closeBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    closePopup();
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && popup.classList.contains('is-open')) closePopup();
                });

                document.querySelectorAll('[data-open-call-popup]').forEach(function (el) {
                    el.addEventListener('click', function (e) {
                        e.preventDefault();
                        openPopup();
                    });
                });
            });
        </script>
    </body>
</html>
