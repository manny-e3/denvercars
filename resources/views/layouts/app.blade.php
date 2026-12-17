<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Colorado Mountain & Resorts Trips | Denver to Colorado Resort Trips')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet"/>
    
    <!-- Material Symbols Outlined -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "outline": "#9a8f80",
                        "inverse-on-surface": "#303030",
                        "on-secondary": "#313030",
                        "primary-fixed-dim": "#e9c176",
                        "on-tertiary-container": "#3b3b3b",
                        "surface-tint": "#e9c176",
                        "primary-fixed": "#ffdea5",
                        "tertiary-container": "#a7a5a5",
                        "inverse-primary": "#775a19",
                        "primary": "#c5a059",
                        "on-secondary-fixed-variant": "#474646",
                        "tertiary-fixed": "#e5e2e1",
                        "on-secondary-container": "#bab8b7",
                        "surface": "#131313",
                        "surface-container": "#1f1f1f",
                        "surface-container-high": "#2a2a2a",
                        "on-surface": "#e2e2e2",
                        "secondary": "#c8c6c5",
                        "on-tertiary": "#313030",
                        "primary-container": "#c5a059",
                        "on-tertiary-fixed": "#1c1b1b",
                        "inverse-surface": "#e2e2e2",
                        "secondary-fixed": "#e5e2e1",
                        "surface-variant": "#353535",
                        "error-container": "#93000a",
                        "on-error-container": "#ffdad6",
                        "background": "#131313",
                        "secondary-fixed-dim": "#c8c6c5",
                        "on-primary-container": "#4e3700",
                        "surface-dim": "#131313",
                        "on-primary-fixed-variant": "#5d4201",
                        "secondary-container": "#4a4949",
                        "error": "#ffb4ab",
                        "on-surface-variant": "#d1c5b4",
                        "surface-container-highest": "#353535",
                        "on-primary": "#412d00",
                        "surface-container-low": "#1b1b1b",
                        "tertiary": "#c8c6c5",
                        "on-secondary-fixed": "#1c1b1b",
                        "surface-container-lowest": "#0e0e0e",
                        "tertiary-fixed-dim": "#c8c6c5",
                        "on-primary-fixed": "#261900",
                        "on-background": "#e2e2e2",
                        "outline-variant": "#4e4639",
                        "on-tertiary-fixed-variant": "#474746",
                        "surface-bright": "#393939",
                        "on-error": "#690005"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "margin-mobile": "20px",
                        "unit-md": "16px",
                        "unit-sm": "8px",
                        "unit-xs": "4px",
                        "margin-desktop": "64px",
                        "unit-lg": "32px",
                        "unit-xl": "64px",
                        "container-max": "1280px"
                    },
                    "fontFamily": {
                        "body-lg": ["Montserrat"],
                        "label-sm": ["Montserrat"],
                        "headline-lg": ["Playfair Display"],
                        "headline-md": ["Playfair Display"],
                        "display-lg-mobile": ["Playfair Display"],
                        "display-lg": ["Playfair Display"],
                        "label-lg": ["Montserrat"],
                        "body-md": ["Montserrat"]
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }
        /* Custom Input styling for the booking widget */
        .widget-input {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            color: #1a202c;
            border-radius: 0.25rem;
            transition: all 0.3s ease;
        }
        .widget-input:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(197, 160, 89, 0.2);
            border-color: #c5a059;
        }
        /* Custom input styling for the dark/gold luxury forms */
        .luxury-input {
            background-color: #1a1a1a;
            border: none;
            border-bottom: 2px solid #333;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }
        .luxury-input:focus {
            outline: none;
            box-shadow: none;
            border-bottom-color: #c5a059;
            background-color: #222;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        /* ===== Footer ===== */
        .site-footer { background:#0a0a0a; color:#bfb6a8; font-family:Montserrat,sans-serif; border-top:1px solid rgba(201,168,106,.15); }
        .ft-wrap { max-width:1200px; margin:0 auto; padding:0 24px; }
        .ft-cta { background:linear-gradient(135deg,#17140f 0%,#0d0d0f 60%); border-bottom:1px solid rgba(201,168,106,.15); }
        .ft-cta-inner { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:24px; padding-top:44px; padding-bottom:44px; }
        .ft-eyebrow { font-size:.7rem; letter-spacing:.2em; text-transform:uppercase; color:#c9a86a; font-weight:600; margin-bottom:8px; }
        .ft-cta-title { font-family:'Playfair Display',serif; font-size:2rem; line-height:1.15; color:#f5f0e6; font-weight:700; }
        .ft-cta-text { margin-top:8px; max-width:520px; font-size:.9rem; color:#a59d90; }
        .ft-cta-actions { display:flex; flex-wrap:wrap; gap:12px; }
        .ft-btn { display:inline-flex; align-items:center; gap:8px; padding:13px 24px; border-radius:3px; font-size:.78rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; text-decoration:none; transition:all .2s; }
        .ft-btn-gold { background:#c9a86a; color:#0d0d0f; }
        .ft-btn-gold:hover { background:#d8b97d; }
        .ft-btn-ghost { border:1px solid rgba(201,168,106,.5); color:#f5f0e6; }
        .ft-btn-ghost:hover { border-color:#c9a86a; color:#c9a86a; }
        .ft-grid { display:grid; grid-template-columns:1fr; gap:40px; padding-top:56px; padding-bottom:48px; }
        @media (min-width:640px) { .ft-grid { grid-template-columns:1fr 1fr; } }
        @media (min-width:1024px) { .ft-grid { grid-template-columns:1.5fr 1fr 1fr 1.4fr; gap:48px; } }
        .ft-logo { display:inline-flex; flex-direction:column; align-items:center; text-decoration:none; line-height:1; }
        .ft-logo-top { font-family:'Playfair Display',serif; font-weight:700; font-size:1.3rem; color:#c9a86a; letter-spacing:.14em; }
        .ft-logo-line { width:150px; height:1px; background:#c9a86a; margin:4px 0; }
        .ft-logo-sub { font-size:.6rem; color:#f5f0e6; letter-spacing:.18em; font-weight:600; }
        .ft-about { margin-top:18px; font-size:.86rem; line-height:1.7; color:#a59d90; max-width:340px; }
        .ft-social { display:flex; gap:10px; margin-top:20px; }
        .ft-icon { width:38px; height:38px; display:flex; align-items:center; justify-content:center; border-radius:50%; border:1px solid rgba(201,168,106,.25); color:#f5f0e6; transition:all .2s; }
        .ft-icon:hover { border-color:#c9a86a; color:#0d0d0f; background:#c9a86a; }
        .ft-heading { font-size:.74rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:#c9a86a; margin-bottom:18px; padding-bottom:10px; position:relative; }
        .ft-heading::after { content:""; position:absolute; left:0; bottom:0; width:28px; height:2px; background:#c9a86a; }
        .ft-links li { margin-bottom:10px; }
        .ft-links a { font-size:.88rem; color:#bfb6a8; text-decoration:none; transition:color .2s, padding-left .2s; }
        .ft-links a:hover { color:#c9a86a; padding-left:4px; }
        .ft-contact li { display:flex; align-items:flex-start; gap:10px; margin-bottom:12px; font-size:.88rem; }
        .ft-contact .material-symbols-outlined { color:#c9a86a; font-size:19px; font-variation-settings:'FILL' 1; }
        .ft-contact a { color:#bfb6a8; text-decoration:none; word-break:break-all; }
        .ft-contact a:hover { color:#c9a86a; }
        .ft-areas-label { margin-top:20px; margin-bottom:10px; font-size:.68rem; letter-spacing:.18em; text-transform:uppercase; color:#7d766b; font-weight:600; }
        .ft-areas { display:flex; flex-wrap:wrap; gap:6px; }
        .ft-areas span { font-size:.72rem; padding:4px 10px; border:1px solid rgba(255,255,255,.08); border-radius:999px; color:#bfb6a8; background:rgba(255,255,255,.02); }
        .ft-bottom { border-top:1px solid rgba(255,255,255,.06); }
        .ft-bottom-inner { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px; padding-top:22px; padding-bottom:22px; font-size:.76rem; color:#7d766b; }
        .ft-bottom-right { display:flex; flex-wrap:wrap; align-items:center; gap:18px; }
        .ft-bottom-right a { color:#a59d90; text-decoration:none; }
        .ft-bottom-right a:hover { color:#c9a86a; }
        @media (max-width:640px) { .ft-cta-title { font-size:1.6rem; } .ft-bottom-inner { flex-direction:column; text-align:center; } .ft-bottom-right { justify-content:center; } }
    </style>
</head>
<body class="bg-[#131313] text-on-background font-body-md antialiased min-h-screen flex flex-col selection:bg-primary/30 selection:text-primary-fixed">

    <!-- TopNavBar -->
    <nav style="background:rgba(0,0,0,.92);position:fixed;top:0;width:100%;z-index:50;border-bottom:1px solid rgba(197,160,89,.12);">
        <div class="flex justify-between items-center px-6 md:px-16 max-w-6xl mx-auto" style="height:68px;">
            
            <!-- Brand Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3" style="text-decoration:none;" aria-label="DenverLimo Car Services LLC home">
                <img src="{{ asset('assets/img/denverlimo-mark.jpg') }}?v=2" alt="DenverLimo Car Services LLC" style="height:48px;width:auto;object-fit:contain;display:block;mix-blend-mode:lighten;">
                <span class="flex flex-col items-center leading-none text-center">
                    <span style="font-family:'Playfair Display',serif;font-weight:700;font-size:1.08rem;color:#c9a86a;letter-spacing:.14em;text-transform:uppercase;">DENVERLIMO</span>
                    <span style="width:100%;height:1px;background:#c9a86a;margin:3px 0;display:block;"></span>
                    <span style="font-family:Montserrat,sans-serif;font-size:.5rem;color:#f5f0e6;text-transform:uppercase;letter-spacing:.16em;font-weight:600;">CAR SERVICES LLC</span>
                </span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden lg:flex items-center" style="gap:1.5rem;">
                <a href="{{ url('/') }}" style="font-family:Montserrat,sans-serif;font-size:.82rem;color:{{ request()->is('/') ? '#c9a86a' : '#f5f0e6' }};font-weight:{{ request()->is('/') ? '700' : '500' }};text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#c9a86a'" onmouseout="this.style.color='{{ request()->is('/') ? '#c9a86a' : '#f5f0e6' }}'">Home</a>
                <a href="{{ url('/services') }}" style="font-family:Montserrat,sans-serif;font-size:.82rem;color:{{ request()->is('services') || request()->is('fleet') ? '#c9a86a' : '#f5f0e6' }};font-weight:{{ request()->is('services') || request()->is('fleet') ? '700' : '500' }};text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#c9a86a'" onmouseout="this.style.color='{{ request()->is('services') || request()->is('fleet') ? '#c9a86a' : '#f5f0e6' }}'">Services &amp; Fleet</a>
                <a href="{{ url('/aspen-chauffeur') }}" style="font-family:Montserrat,sans-serif;font-size:.82rem;color:{{ request()->is('aspen-chauffeur') ? '#c9a86a' : '#f5f0e6' }};font-weight:{{ request()->is('aspen-chauffeur') ? '700' : '500' }};text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#c9a86a'" onmouseout="this.style.color='{{ request()->is('aspen-chauffeur') ? '#c9a86a' : '#f5f0e6' }}'">Aspen Rates</a>
                <a href="{{ url('/mountain-transfers') }}" style="font-family:Montserrat,sans-serif;font-size:.82rem;color:{{ request()->is('mountain-transfers') ? '#c9a86a' : '#f5f0e6' }};font-weight:{{ request()->is('mountain-transfers') ? '700' : '500' }};text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#c9a86a'" onmouseout="this.style.color='{{ request()->is('mountain-transfers') ? '#c9a86a' : '#f5f0e6' }}'">Mountain Transfers</a>
                <a href="{{ url('/about') }}" style="font-family:Montserrat,sans-serif;font-size:.82rem;color:{{ request()->is('about') ? '#c9a86a' : '#f5f0e6' }};font-weight:{{ request()->is('about') ? '700' : '500' }};text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#c9a86a'" onmouseout="this.style.color='{{ request()->is('about') ? '#c9a86a' : '#f5f0e6' }}'">About</a>
                <a href="{{ url('/faq') }}" style="font-family:Montserrat,sans-serif;font-size:.82rem;color:{{ request()->is('faq') ? '#c9a86a' : '#f5f0e6' }};font-weight:{{ request()->is('faq') ? '700' : '500' }};text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#c9a86a'" onmouseout="this.style.color='{{ request()->is('faq') ? '#c9a86a' : '#f5f0e6' }}'">FAQ</a>
                <a href="{{ url('/book') }}" style="font-family:Montserrat,sans-serif;font-size:.76rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;background:#c9a86a;color:#0d0d0f;padding:9px 18px;border-radius:3px;text-decoration:none;transition:opacity .2s;" onmouseover="this.style.opacity='.9'" onmouseout="this.style.opacity='1'">Book Now</a>
            </div>
            
            <!-- Trailing Actions -->
            <div class="flex items-center space-x-3 lg:hidden">
                <a href="{{ url('/book') }}" style="font-family:Montserrat,sans-serif;font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;background:#c9a86a;color:#0d0d0f;padding:7px 12px;border-radius:3px;text-decoration:none;">Book</a>
                <!-- Mobile Burger Menu -->
                <button onclick="toggleMobileMenu()" class="text-primary p-2 focus:outline-none" aria-label="Toggle menu">
                    <span class="material-symbols-outlined text-3xl">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu" class="hidden lg:hidden" style="background:#0d0d0f;border-top:1px solid rgba(201,168,106,.15);">
            <a href="{{ url('/') }}" style="display:flex;align-items:center;gap:10px;font-family:Montserrat,sans-serif;font-size:.92rem;color:{{ request()->is('/') ? '#c9a86a' : '#f5f0e6' }};padding:13px 24px;border-bottom:1px solid rgba(255,255,255,.05);">Home</a>
            <a href="{{ url('/services') }}" style="display:flex;align-items:center;gap:10px;font-family:Montserrat,sans-serif;font-size:.92rem;color:{{ request()->is('services') ? '#c9a86a' : '#f5f0e6' }};padding:13px 24px;border-bottom:1px solid rgba(255,255,255,.05);">Services &amp; Fleet</a>
            <a href="{{ url('/aspen-chauffeur') }}" style="display:flex;align-items:center;gap:10px;font-family:Montserrat,sans-serif;font-size:.92rem;color:{{ request()->is('aspen-chauffeur') ? '#c9a86a' : '#f5f0e6' }};padding:13px 24px;border-bottom:1px solid rgba(255,255,255,.05);">Aspen Rates</a>
            <a href="{{ url('/mountain-transfers') }}" style="display:flex;align-items:center;gap:10px;font-family:Montserrat,sans-serif;font-size:.92rem;color:{{ request()->is('mountain-transfers') ? '#c9a86a' : '#f5f0e6' }};padding:13px 24px;border-bottom:1px solid rgba(255,255,255,.05);">Mountain Transfers</a>
            <a href="{{ url('/about') }}" style="display:flex;align-items:center;gap:10px;font-family:Montserrat,sans-serif;font-size:.92rem;color:{{ request()->is('about') ? '#c9a86a' : '#f5f0e6' }};padding:13px 24px;border-bottom:1px solid rgba(255,255,255,.05);">About</a>
            <a href="{{ url('/faq') }}" style="display:flex;align-items:center;gap:10px;font-family:Montserrat,sans-serif;font-size:.92rem;color:{{ request()->is('faq') ? '#c9a86a' : '#f5f0e6' }};padding:13px 24px;border-bottom:1px solid rgba(255,255,255,.05);">FAQ</a>
            <a href="{{ url('/book') }}" style="display:flex;align-items:center;gap:10px;font-family:Montserrat,sans-serif;font-size:.92rem;color:#c9a86a;padding:13px 24px;font-weight:700;">Book Now</a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow" style="padding-top:68px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer mt-auto">
        <!-- CTA band -->
        <div class="ft-cta">
            <div class="ft-wrap ft-cta-inner">
                <div>
                    <p class="ft-eyebrow">Winter 2026-27 &bull; Flat, all-in rates</p>
                    <h2 class="ft-cta-title">Ready for the mountains?</h2>
                    <p class="ft-cta-text">Denver airport to Aspen, Vail, Breckenridge and beyond &mdash; or a private chauffeur by the hour in Aspen.</p>
                </div>
                <div class="ft-cta-actions">
                    <a href="{{ url('/book') }}" class="ft-btn ft-btn-gold">Book Your Trip</a>
                    <a href="tel:+17206714118" class="ft-btn ft-btn-ghost">
                        <span class="material-symbols-outlined" style="font-size:18px;">call</span> +1-720-671-4118
                    </a>
                </div>
            </div>
        </div>

        <!-- Main columns -->
        <div class="ft-wrap ft-grid">
            <!-- Brand -->
            <div class="ft-brand">
                <a href="{{ url('/') }}" class="ft-logo" aria-label="DenverLimo Car Services LLC home">
                    <img src="{{ asset('assets/img/denverlimo-logo.jpg') }}?v=2" alt="DenverLimo Car Services LLC" style="height:110px;width:auto;object-fit:contain;display:block;mix-blend-mode:lighten;">
                </a>
                <p class="ft-about">Private luxury SUVs and professional chauffeurs for Colorado's mountain resorts. Flight-tracked pickups, ski racks and flat prices &mdash; gratuity included.</p>
                <div class="ft-social">
                    <a href="https://wa.me/17206714118" target="_blank" rel="noopener" aria-label="WhatsApp" class="ft-icon">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.6-.92-2.2-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.75-.72 2-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35M12.05 21.5h-.01a9.4 9.4 0 0 1-4.8-1.32l-.34-.2-3.56.93.95-3.47-.22-.36a9.4 9.4 0 0 1-1.44-5.02c0-5.2 4.24-9.43 9.44-9.43a9.4 9.4 0 0 1 9.42 9.44c0 5.2-4.23 9.43-9.44 9.43M20.08 3.9A11.3 11.3 0 0 0 12.05.58C5.79.58.69 5.67.69 11.94c0 2 .52 3.96 1.52 5.68L.6 23.5l6.02-1.58a11.3 11.3 0 0 0 5.43 1.38h.01c6.26 0 11.36-5.1 11.36-11.36 0-3.03-1.18-5.89-3.33-8.03"/></svg>
                    </a>
                    <a href="mailto:booking@denverlimocars.com" aria-label="Email" class="ft-icon"><span class="material-symbols-outlined" style="font-size:18px;">mail</span></a>
                    <a href="tel:+17206714118" aria-label="Call" class="ft-icon"><span class="material-symbols-outlined" style="font-size:18px;">call</span></a>
                </div>
            </div>

            <!-- Services -->
            <div>
                <h3 class="ft-heading">Services</h3>
                <ul class="ft-links">
                    <li><a href="{{ url('/aspen-chauffeur') }}">Aspen Private Chauffeur</a></li>
                    <li><a href="{{ url('/mountain-transfers') }}">Mountain Transfers</a></li>
                    <li><a href="{{ url('/services') }}">Services &amp; Fleet</a></li>
                    <li><a href="{{ url('/book?service=Ski+week') }}">Ski Week Packages</a></li>
                    <li><a href="{{ url('/book?service=Wedding+or+event') }}">Weddings &amp; Events</a></li>
                </ul>
            </div>

            <!-- Company -->
            <div>
                <h3 class="ft-heading">Company</h3>
                <ul class="ft-links">
                    <li><a href="{{ url('/about') }}">About Us</a></li>
                    <li><a href="{{ url('/faq') }}">FAQ</a></li>
                    <li><a href="{{ url('/contact') }}">Contact</a></li>
                    <li><a href="{{ url('/book') }}">Book Now</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="ft-heading">Get in Touch</h3>
                <ul class="ft-contact">
                    <li><span class="material-symbols-outlined">call</span><a href="tel:+17206714118">+1-720-671-4118</a></li>
                    <li><span class="material-symbols-outlined">mail</span><a href="mailto:booking@denverlimocars.com">booking@denverlimocars.com</a></li>
                    <li><span class="material-symbols-outlined">schedule</span><span>Available 24/7 &bull; Flight-tracked pickups</span></li>
                </ul>
                <p class="ft-areas-label">Areas we serve</p>
                <div class="ft-areas">
                    @foreach (['Denver','Aspen','Snowmass','Vail','Beaver Creek','Avon','Breckenridge','Winter Park'] as $area)
                        <span>{{ $area }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="ft-bottom">
            <div class="ft-wrap ft-bottom-inner">
                <p>&copy; {{ date('Y') }} Colorado Mountain &amp; Resorts Trips. Rates effective Winter 2026-27, subject to availability.</p>
                <div class="ft-bottom-right">
                    <a href="{{ url('/privacy') }}">Privacy Policy</a>
                    <a href="{{ url('/terms') }}">Terms</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <div class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-2 group">
        <!-- Message bubble -->
        <div id="whatsapp-bubble" class="bg-black/90 backdrop-blur-md border border-[#c5a059]/30 text-white text-xs px-4 py-2.5 rounded-xl shadow-2xl transition-all duration-500 transform translate-y-4 opacity-0 pointer-events-none flex items-center gap-2 max-w-[250px] relative group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto">
            <span class="w-2.5 h-2.5 bg-green-500 rounded-full relative flex">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
            </span>
            <div class="flex flex-col">
                <span class="font-bold text-[#c5a059] uppercase tracking-wider text-[9px] mb-0.5">Colorado Mountain &amp; Resorts Trips</span>
                <span class="font-body-md text-gray-200">Resort trips from Denver — How can we help?</span>
            </div>
            <!-- Close Button for Bubble -->
            <button onclick="closeWhatsappBubble(event)" class="absolute -top-1.5 -right-1.5 bg-neutral-900 border border-[#c5a059]/20 hover:border-[#c5a059] rounded-full w-4 h-4 flex items-center justify-center text-[10px] text-gray-400 hover:text-white transition-colors pointer-events-auto" aria-label="Close message">
                <span class="material-symbols-outlined text-[10px]" style="font-variation-settings: 'wght' 600;">close</span>
            </button>
        </div>
        <!-- Button -->
        <a href="https://wa.me/17206714118?text=Hello%20Colorado%20Mountain%20and%20Resorts%20Trips,%20I'd%20like%20to%20inquire%20about%20a%20resort%20booking."
           target="_blank"
           rel="noopener noreferrer"
           class="flex items-center justify-center w-14 h-14 bg-[#25D366] text-white rounded-full shadow-[0_8px_30px_rgba(37,211,102,0.4)] hover:shadow-[0_8px_30px_rgba(37,211,102,0.7)] hover:bg-[#20ba5a] transform hover:scale-105 active:scale-95 transition-all duration-300 relative"
           aria-label="Chat on WhatsApp">
            <!-- Pulsing outer ring -->
            <span class="absolute inset-0 rounded-full bg-[#25D366]/40 animate-ping -z-10"></span>
            
            <!-- WhatsApp SVG Icon -->
            <svg class="w-8 h-8 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M12.012 2C6.48 2 2 6.48 2 12.012c0 1.764.468 3.48 1.344 5.004L2 22l5.124-1.344c1.476.804 3.144 1.236 4.884 1.236 5.532 0 10.02-4.488 10.02-10.012C22.028 6.48 17.54 2 12.012 2zm6.072 13.908c-.264.744-1.284 1.356-1.788 1.416-.48.06-1.08.312-3.216-.528-2.736-1.08-4.488-3.864-4.62-4.044-.132-.18-1.044-1.392-1.044-2.652 0-1.26.66-1.872.9-2.136.24-.264.528-.324.7-.324.18 0 .36 0 .516.012.168.012.396-.06.624.492.24.576.816 1.992.888 2.136.072.144.12.312.024.504-.096.192-.144.312-.288.48-.144.168-.312.384-.444.516-.144.144-.3.3-.132.588.168.288.756 1.248 1.62 2.016.9 2.016.9.792 1.62 1.668.72.876.84 1.008 1.224 1.308.384.3.72.396.984.096.264-.3.984-1.152 1.248-1.548.264-.396.528-.324.888-.192.36.132 2.292 1.08 2.688 1.284.396.204.66.3.756.468.096.168.096.96-.168 1.704z"/>
            </svg>
        </a>
    </div>

    <script>
        function toggleMobileMenu() {
            var menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Check if the WhatsApp bubble was previously closed
        if (localStorage.getItem('whatsapp_bubble_closed')) {
            var bubble = document.getElementById('whatsapp-bubble');
            if (bubble) bubble.style.display = 'none';
        } else {
            // Entrance delay for WhatsApp bubble
            setTimeout(function() {
                var bubble = document.getElementById('whatsapp-bubble');
                if (bubble && !localStorage.getItem('whatsapp_bubble_closed')) {
                    bubble.classList.remove('opacity-0', 'translate-y-4', 'pointer-events-none');
                    bubble.classList.add('opacity-100', 'translate-y-0');
                }
            }, 4000);
        }

        function closeWhatsappBubble(e) {
            e.preventDefault();
            e.stopPropagation();
            var bubble = document.getElementById('whatsapp-bubble');
            if (bubble) {
                bubble.style.display = 'none';
                localStorage.setItem('whatsapp_bubble_closed', 'true');
            }
        }
    </script>

    {{-- Forms marked data-lock-submit: once they submit, lock the button and show a spinner
         so a double click can't send the request twice. Optional data-loading-text sets the label. --}}
    <script>
    (function () {
        // Bubble-phase listener on document: runs after the form's own submit handlers,
        // so a form whose script cancels the submit (AJAX, validation) is left alone.
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form.matches || !form.matches('form[data-lock-submit]')) return;
            if (form.dataset.submitting === '1') { e.preventDefault(); return; }  // Enter pressed again
            if (e.defaultPrevented) return;

            form.dataset.submitting = '1';
            var btn = form.querySelector('button[type="submit"]');
            if (!btn) return;
            btn.dataset.originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.setAttribute('aria-busy', 'true');
            btn.style.opacity = '.75';
            btn.style.cursor = 'not-allowed';
            btn.innerHTML = '<span class="material-symbols-outlined animate-spin" style="font-size:20px" aria-hidden="true">progress_activity</span> '
                + (form.dataset.loadingText || 'Please wait…');
        });

        // Back button restores the page from cache with the spinner still showing: unlock it.
        window.addEventListener('pageshow', function () {
            document.querySelectorAll('form[data-lock-submit]').forEach(function (form) {
                delete form.dataset.submitting;
                var btn = form.querySelector('button[type="submit"]');
                if (btn && btn.dataset.originalHtml) {
                    btn.innerHTML = btn.dataset.originalHtml;
                    btn.disabled = false;
                    btn.removeAttribute('aria-busy');
                    btn.style.opacity = '';
                    btn.style.cursor = '';
                }
            });
        });
    })();
    </script>
</body>
</html>
