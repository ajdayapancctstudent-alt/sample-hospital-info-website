<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TCHI - Tayabas Community Hospital Inc.')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tchi-green: #2d6a4f;
            --tchi-green-dark: #1b4332;
            --tchi-green-light: #52b788;
        }
        body { font-family: 'Segoe UI', sans-serif; }
        .topbar-strip { background: var(--tchi-green-dark); color: #fff; font-size: .82rem; padding: .35rem 0; }
        .navbar { background: #fff; border-bottom: 1px solid #e9ecef; box-shadow: 0 1px 6px rgba(0,0,0,.06); }
        .navbar-brand .brand-name { font-weight: 700; color: var(--tchi-green); font-size: 1.15rem; }
        .navbar-brand .brand-sub { font-size: .7rem; color: #666; }
        .nav-link { font-weight: 500; color: #444 !important; padding: .5rem .8rem !important; border-radius: 6px; transition: all .15s; }
        .nav-link:hover, .nav-link.active { background: var(--tchi-green); color: #fff !important; }
        .hero-section { background: linear-gradient(135deg, var(--tchi-green-dark), var(--tchi-green)); color: #fff; padding: 5rem 0; }
        .hero-section h1 { font-size: 3rem; font-weight: 700; }
        .section-title { color: var(--tchi-green); font-weight: 700; }
        .facility-card, .service-card { border: 1px solid #e9ecef; border-radius: 12px; overflow: hidden; transition: box-shadow .2s; }
        .facility-card:hover, .service-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,.1); }
        .service-icon { width: 56px; height: 56px; background: rgba(45,106,79,.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
        .service-icon i { font-size: 1.4rem; color: var(--tchi-green); }
        .page-banner { background: linear-gradient(135deg, var(--tchi-green-dark), var(--tchi-green)); color: #fff; padding: 3.5rem 0; }
        footer { background: var(--tchi-green-dark); color: #fff; }
        footer a { color: rgba(255,255,255,.7); text-decoration: none; }
        footer a:hover { color: #fff; }
        .btn-tchi { background: var(--tchi-green); color: #fff; border: none; }
        .btn-tchi:hover { background: var(--tchi-green-dark); color: #fff; }
        .badge-job { background: #d1fae5; color: #065f46; }
        .badge-general { background: #dbeafe; color: #1e40af; }
        .badge-event { background: #fef3c7; color: #92400e; }
        .badge-promo { background: #fce7f3; color: #9d174d; }
        .timeline-year { background: var(--tchi-green); color: #fff; font-weight: 700; border-radius: 50px; padding: .4rem 1rem; display: inline-block; }
    </style>
</head>
<body>
    <div class="topbar-strip">
        <div class="container d-flex justify-content-between align-items-center">
            <span><i class="bi bi-telephone me-1"></i>(042) 793-1234</span>
            <span class="d-none d-sm-block">We Serve, We Care</span>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-hospital fs-3 text-success"></i>
                <div>
                    <div class="brand-name">TCHI</div>
                    <div class="brand-sub">Tayabas Community Hospital Inc.</div>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto gap-1">
                    @php
                    $navLinks = [
                        ['Home',       route('home')],
                        ['About',      route('about')],
                        ['Services',   route('services')],
                        ['Facilities', route('facilities')],
                        ['Doctors',    route('doctors')],
                        ['News',       route('news')],
                        ['History',    route('history')],
                        ['Contact',    route('contact')],
                        ['PhilHealth', route('philhealth')],
                    ];
                    @endphp
                    @foreach($navLinks as [$label,$url])
                    <li class="nav-item">
                        <a class="nav-link {{ request()->url() === $url ? 'active' : '' }}" href="{{ $url }}">{{ $label }}</a>
                    </li>
                    @endforeach
                    
                </ul>
            </div>
        </div>
    </nav>
    <main>