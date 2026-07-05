@extends('public.layout')
@section('title', 'Home - TCHI')

@section('content')

{{-- HERO --}}
<section class="hero-section" style="{{ $heroCoverPhoto ? 'background-image: linear-gradient(rgba(27,67,50,0.80), rgba(45,106,79,0.80)), url(' . Storage::url($heroCoverPhoto) . '); background-size: cover; background-position: center;' : '' }}">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <p class="text-warning fw-semibold mb-2 small">Since 1976</p>
                <h1 class="fw-bold mb-4">We Serve,<br>We Care</h1>
                <p class="lead mb-5 opacity-80">Tayabas Community Hospital Inc. — delivering compassionate, quality, and affordable healthcare for nearly 50 years.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('services') }}" class="btn btn-warning btn-lg fw-semibold px-4">Our Services</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-4">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3 CARDS BELOW HERO --}}
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <div class="row g-3">
            <div class="col-sm-4">
                <div class="p-4 rounded-3 d-flex align-items-center gap-3">
                    <div style="width:52px;height:52px;background:rgba(45,106,79,.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-heart-pulse fs-4 text-success"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">Compassionate Care</div>
                        <div class="small text-muted">Patient-centered approach</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="p-4 rounded-3 d-flex align-items-center gap-3">
                    <div style="width:52px;height:52px;background:rgba(45,106,79,.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-shield-check fs-4 text-success"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">Trusted Since 1976</div>
                        <div class="small text-muted">Decades of service</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="p-4 rounded-3 d-flex align-items-center gap-3">
                    <div style="width:52px;height:52px;background:rgba(45,106,79,.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-clock fs-4 text-success"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">24/7 Emergency</div>
                        <div class="small text-muted">Always ready for you</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- MISSION / VISION --}}
@if($missionVisions->count())
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Mission & Vision</h2>
        <div class="row g-4 justify-content-center">
            @foreach($missionVisions as $mv)
            <div class="col-md-5">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:48px;height:48px;background:rgba(45,106,79,.1);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                            <i class="bi {{ $mv->type === 'mission' ? 'bi-bullseye' : 'bi-eye' }} fs-4 text-success"></i>
                        </div>
                        <h5 class="mb-0 section-title">{{ $mv->title }}</h5>
                    </div>
                    <p class="text-muted">{{ $mv->content }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- SERVICES --}}
@if($services->count())
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-2">Our Services</h2>
        <p class="text-center text-muted mb-5">We offer a wide range of medical services to serve you and your family.</p>
        <div class="row g-4">
            @foreach($services as $service)
            <div class="col-sm-6 col-lg-4">
                <a href="{{ route('services.show', $service) }}" class="text-decoration-none">
                    <div class="service-card card h-100 p-4">
                        <div class="service-icon">
                            <i class="bi bi-activity"></i>
                        </div>
                        <h5 class="section-title">{{ $service->name }}</h5>
                        <p class="text-muted small">{{ $service->short_desc }}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('services') }}" class="btn btn-tchi px-5">View All Services</a>
        </div>
    </div>
</section>
@endif

{{-- BUILDINGS PREVIEW --}}
@if($buildings->count())
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-2">Our Facilities</h2>
        <p class="text-center text-muted mb-5">Explore the buildings and facilities of TCHI</p>
        <div class="row g-4">
            @foreach($buildings as $b)
            <div class="col-md-4">
                <a href="{{ route('facilities.show', $b) }}" class="text-decoration-none">
                    <div class="facility-card card h-100">
                        @if($b->photo)
                            <img src="{{ Storage::url($b->photo) }}" class="card-img-top" style="height:200px;object-fit:cover;" alt="{{ $b->name }}">
                        @else
                            <div style="height:200px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-building fs-1 text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="section-title">{{ $b->name }}</h5>
                            <p class="text-muted small">{{ Str::limit($b->description, 100) }}</p>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('facilities') }}" class="btn btn-tchi px-5">View All Facilities</a>
        </div>
    </div>
</section>
@endif

{{-- NEWS & ANNOUNCEMENTS --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-2">News & Announcements</h2>
        <p class="text-center text-muted mb-5">Stay updated with the latest from TCHI</p>
        <div class="row g-4">
            <div class="col-md-6">
                <h5 class="section-title mb-3"><i class="bi bi-briefcase me-2"></i>Job Openings & News</h5>
                @forelse($news as $item)
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-body d-flex gap-3">
                        @if($item->photo)
                            <img src="{{ Storage::url($item->photo) }}" style="width:64px;height:64px;object-fit:cover;border-radius:8px;">
                        @endif
                        <div>
                            <span class="badge badge-{{ $item->type }} small mb-1">{{ $item->type === 'job' ? 'Job Opening' : 'General' }}</span>
                            <h6 class="mb-1">{{ $item->title }}</h6>
                            <p class="text-muted small mb-1">{{ Str::limit($item->content, 80) }}</p>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $item->date }}</small>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted small">No news posted yet.</p>
                @endforelse
            </div>
            <div class="col-md-6">
                <h5 class="section-title mb-3"><i class="bi bi-megaphone me-2"></i>Announcements & Events</h5>
                @forelse($announcements as $item)
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-body d-flex gap-3">
                        @if($item->photo)
                            <img src="{{ Storage::url($item->photo) }}" style="width:64px;height:64px;object-fit:cover;border-radius:8px;">
                        @endif
                        <div>
                            <span class="badge badge-{{ $item->category }} small mb-1">{{ ucfirst($item->category) }}</span>
                            <h6 class="mb-1">{{ $item->title }}</h6>
                            <p class="text-muted small mb-1">{{ Str::limit($item->content, 80) }}</p>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $item->date }}</small>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted small">No announcements posted yet.</p>
                @endforelse
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('news') }}" class="btn btn-tchi px-5">View All News</a>
        </div>
    </div>
</section>

@endsection