<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('April Store')) | {{ __('April Store') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --brand: #c97b7b; --brand-dark: #a85f5f; --soft: #fbf1ef; }
        body { font-family: 'Poppins', sans-serif; background: #fffdfc; }
        html[lang="km"] body { font-family: 'Noto Sans Khmer', 'Poppins', sans-serif; }
        .navbar-brand { font-weight: 600; color: var(--brand-dark) !important; letter-spacing: .5px; }
        .header-actions { gap: 1.25rem; }
        .header-search {
            width: clamp(240px, 32vw, 400px);
            height: 46px;
            align-items: center;
            overflow: hidden;
            padding: 3px 6px 3px 16px;
            border: 1px solid #e7e9e8;
            border-radius: 999px;
            background: #f8f9f8;
        }
        .header-search .form-control,
        .header-search .search-submit { height: 38px; }
        .header-search .form-control {
            min-width: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
            padding-left: 0;
        }
        .header-search .form-control:focus { background: transparent; box-shadow: none; }
        .header-search .search-submit {
            border: 0;
            background: transparent;
            color: #138b70;
            padding: 0 .6rem;
        }
        .header-search .search-submit:hover,
        .header-search .search-submit:focus { background: transparent; color: #087b59; }
        @media (min-width: 992px) {
            .header-search { margin-right: -.75rem; }
        }
        .header-action {
            min-width: 46px;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: .2rem;
            padding: .25rem;
            color: #343a40;
            text-decoration: none;
            line-height: 1.2;
        }
        .header-action svg { width: 21px; height: 21px; }
        .header-action-label { font-size: .68rem; white-space: nowrap; }
        .header-action:hover { color: var(--brand-dark); }
        .language-switch {
            display: inline-flex;
            gap: .5rem;
        }
        .language-switch form { display: flex; }
        .language-switch button {
            width: 56px;
            height: 56px;
            min-width: 56px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #dee2e6;
            border-radius: 50%;
            padding: 0;
            background: #fff;
            color: #495057;
            font-size: .9rem;
        }
        .language-switch button.active { border-color: #a85f5f; background: #a85f5f; color: #fff; }
        .language-switch button:focus-visible,
        .header-action:focus-visible { outline: 2px solid  #a85f5f; outline-offset: 2px; }
        @media (max-width: 991.98px) {
            .header-actions { align-items: center; justify-content: flex-start; flex-wrap: wrap; margin-top: .75rem; }
            .header-search { width: 100%; max-width: 360px; }
        }
        .btn-brand { background: var(--brand); color: #fff; border: 0; }
        .btn-brand:hover { background: var(--brand-dark); color: #fff; }
        .hero { background: var(--soft); border-radius: 1.5rem; padding: 4rem 2rem; }
        .hero-banner {
            min-height: clamp(280px, 32vw, 420px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            color: #f7cce0;
        }
        .hero-doodle {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            fill: none;
            stroke: rgba(10, 10, 10, .85);
            stroke-width: 3;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .hero-banner h1 {
            max-width: 900px;
            font-size: clamp(2rem, 2.8vw, 2.5rem);
            margin-bottom: .75rem;
        }
        html[lang="km"] .hero-banner h1 {
            font-size: clamp(2rem, 4vw, 3rem);
        }
        .hero-copy {
            position: absolute;
            left: 2.5rem;
            top: 2.5rem;
            right: 2.5rem;
            max-width: 565px;
            z-index: 1;
            text-align: left;
        }
        .hero-banner h1 span,
        .hero-banner h1 b {
            display: block;
        }
        .hero-banner h1 b {
            margin-top: .25rem;
        }
        .hero-banner .hero-subtitle {
            max-width: 680px;
            margin: 0;
            color: rgba(255,255,255,.95);
            font-size: clamp(1rem, 1.5vw, 1.25rem);
            line-height: 1.5;
        }
        @media (max-width: 575.98px) {
            .hero-copy {
                left: 1rem;
                top: 1.25rem;
                right: 1rem;
            }
        }
        .hero-actions {
            position: absolute;
            left: 2rem;
            bottom: 1.5rem;
            display: flex;
            gap: .75rem;
            align-items: center;
        }
        @media (max-width: 575.98px) {
            .hero-actions {
                left: 1rem;
                right: 1rem;
                justify-content: center;
            }
            .hero-actions .btn {
                font-size: 1rem;
            }
        }
        .hero-actions {
            width: 100%;
        }
        .hero-actions .btn {
            min-width: 150px;
        }
        .hero-banner .text-muted { color: rgba(255,255,255,.9) !important; }
        .hero-banner .btn-outline-secondary { color: #fff; border-color: rgba(255,255,255,.8); }
        .hero-banner .btn-outline-secondary:hover { color: #212529; background: #fff; border-color: #fff; }
        .product-card { border: 0; box-shadow: 0 2px 12px rgba(0,0,0,.06); border-radius: 1rem; overflow: hidden; }
        .product-card img { aspect-ratio: 1/1; object-fit: cover; }
        .badge-skin { background: var(--soft); color: var(--brand-dark); }
        footer { background: var(--soft); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">✿ {{ __('April Store') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="{{ __('Toggle navigation') }}"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('shop.index') }}">{{ __('Shop') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('quiz.show') }}">{{ __('Skin Quiz') }}</a></li>
                @auth @if(auth()->user()->is_admin)
                    <li class="nav-item">
                        <a class="nav-link d-inline-flex align-items-center gap-1" href="{{ route('admin.report') }}" aria-label="{{ __('Admin report') }}" title="{{ __('Admin report') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-1.8 1.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.2h-2.6V20a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L7.6 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 6.4 14H6.2v-2.6h.2A1.7 1.7 0 0 0 8 10.4a1.7 1.7 0 0 0-.3-1.9L7.6 8.4l1.8-1.8.1.1a1.7 1.7 0 0 0 1.9.3A1.7 1.7 0 0 0 12.4 5v-.2H15V5a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1 1.8 1.8-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.2V14H21a1.7 1.7 0 0 0-1.6 1z"></path>
                            </svg>
                            <span>{{ __('Admin report') }}</span>
                        </a>
                    </li>
                @endif @endauth
            </ul>
            <div class="header-actions d-flex ms-lg-auto">
                <form id="product-search" class="header-search input-group input-group-sm" action="{{ route('shop.index') }}">
                    <input class="form-control" name="q" placeholder="{{ __('Search products') }}" aria-label="{{ __('Search products') }}" value="{{ request('q') }}">
                    <button class="search-submit btn d-inline-flex align-items-center justify-content-center" type="submit" aria-label="{{ __('Search products') }}" title="{{ __('Search products') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>
                    </button>
                </form>
                <a class="header-action" href="{{ route('cart.index') }}" aria-label="{{ __('Cart (:count items)', ['count' => \App\Services\Cart::count()]) }}" title="{{ __('Cart') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="20" r="1"></circle>
                        <circle cx="19" cy="20" r="1"></circle>
                        <path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L21 7H6"></path>
                    </svg>
                    <span class="header-action-label">{{ app()->getLocale() === 'km' ? 'កន្ត្រក' : __('Cart') }} ({{ \App\Services\Cart::count() }})</span>
                </a>
                @auth
                    <a class="header-action" href="{{ route('orders.index') }}" aria-label="{{ auth()->user()->name }}" title="{{ auth()->user()->name }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M5 21a7 7 0 0 1 14 0"></path>
                        </svg>
                        <span class="header-action-label">{{ app()->getLocale() === 'km' ? 'គណនី' : __('Account') }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="header-action border-0 bg-transparent" aria-label="{{ __('Logout') }}" title="{{ __('Logout') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10 17l5-5-5-5"></path>
                                <path d="M15 12H3"></path>
                                <path d="M14 4h4a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-4"></path>
                            </svg>
                            <span class="header-action-label">{{ __('Logout') }}</span>
                        </button>
                    </form>
                @else
                    <a class="header-action" href="{{ route('login') }}" aria-label="{{ __('Login') }}" title="{{ __('Login') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M5 21a7 7 0 0 1 14 0"></path>
                        </svg>
                        <span class="header-action-label">{{ app()->getLocale() === 'km' ? 'ចូលគណនី' : __('Login') }}</span>
                    </a>
                @endauth
                <div class="language-switch" role="group" aria-label="{{ __('Choose language') }}">
                    @foreach(['km' => 'ខ្មែរ', 'en' => 'EN'] as $locale => $label)
                        <form method="POST" action="{{ route('language.switch') }}">
                            @csrf
                            <input type="hidden" name="return_to" value="{{ request()->getRequestUri() }}">
                            <input type="hidden" name="locale" value="{{ $locale }}">
                            <button type="submit" class="@if(app()->getLocale() === $locale) active @endif" aria-pressed="{{ app()->getLocale() === $locale ? 'true' : 'false' }}">{{ $label }}</button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @yield('content')
</main>

<footer class="py-4 mt-5 text-center text-muted small">
    © {{ date('Y') }} {{ __('April Store') }} · {{ __('Skincare E-commerce') }}
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
