<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Home') | CAZS — TETFund Centre of Excellence in Arid Zone Studies, University of Maiduguri</title>
    <meta name="description" content="The TETFund Centre of Excellence – Centre for Arid Zone Studies (CAZS) at the University of Maiduguri advances research, training and partnerships for sustainable development in the arid and semi-arid zones of Nigeria and the Lake Chad Basin.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,400;8..60,600;8..60,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon-180.png') }}">
    <link rel="stylesheet" href="{{ asset('css/cazs.css') }}">
</head>
<body>
    <div class="topbar">
        <div class="container topbar-inner">
            <span>University of Maiduguri, Borno State, Nigeria</span>
            <span class="topbar-right">
                <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'cazs@unimaid.edu.ng') }}">{{ \App\Models\Setting::get('contact_email', 'cazs@unimaid.edu.ng') }}</a>
                <span class="sep">|</span>
                <a href="/admin">Staff Login</a>
            </span>
        </div>
    </div>

    <header class="site-header">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="University of Maiduguri crest" class="brand-logo">
                <span class="brand-text">
                    <strong>Centre for Arid Zone Studies</strong>
                    <small>TETFund Centre of Excellence · University of Maiduguri</small>
                </span>
            </a>
            <button class="nav-toggle" onclick="document.body.classList.toggle('nav-open')" aria-label="Menu">☰</button>
            <nav class="main-nav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ route('projects') }}" class="{{ request()->routeIs('projects*') ? 'active' : '' }}">Projects</a>
                <a href="{{ route('partners') }}" class="{{ request()->routeIs('partners') ? 'active' : '' }}">Partnerships</a>
                <a href="{{ route('publications') }}" class="{{ request()->routeIs('publications') ? 'active' : '' }}">Publications</a>
                <a href="{{ route('news') }}" class="{{ request()->routeIs('news*') ? 'active' : '' }}">News</a>
                <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a>
                <a href="{{ route('contact') }}" class="nav-cta {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <div class="brand footer-brand">
                    <img src="{{ asset('images/logo.png') }}" alt="University of Maiduguri crest" class="brand-logo">
                    <span class="brand-text">
                        <strong>Centre for Arid Zone Studies</strong>
                        <small>TETFund Centre of Excellence</small>
                    </span>
                </div>
                <p>{{ \App\Models\Setting::get('footer_about', 'Advancing research, innovation and partnerships for sustainable livelihoods and environmental resilience in the arid and semi-arid zones of Nigeria and the Lake Chad Basin.') }}</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="{{ route('about') }}">About the Centre</a></li>
                    <li><a href="{{ route('projects') }}">Research Projects</a></li>
                    <li><a href="{{ route('partners') }}">Partnerships</a></li>
                    <li><a href="{{ route('publications') }}">Publications</a></li>
                    <li><a href="{{ route('news') }}">News & Events</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact</h4>
                <ul class="contact-list">
                    <li>{{ \App\Models\Setting::get('address', 'University of Maiduguri, P.M.B. 1069, Maiduguri, Borno State, Nigeria') }}</li>
                    <li><a href="mailto:{{ \App\Models\Setting::get('contact_email', 'cazs@unimaid.edu.ng') }}">{{ \App\Models\Setting::get('contact_email', 'cazs@unimaid.edu.ng') }}</a></li>
                    <li>{{ \App\Models\Setting::get('contact_phone', '+234 (0) 800 000 0000') }}</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <span>&copy; {{ date('Y') }} TETFund Centre of Excellence – Centre for Arid Zone Studies, University of Maiduguri. All rights reserved.</span>
            </div>
        </div>
    </footer>
</body>
</html>
