@extends('public.layout')
@section('title', 'Doctors & Staff - TCHI')

@section('content')

<div class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Our Doctors & Staff</h1>
        <p class="lead opacity-80">Meet the dedicated professionals caring for you.</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        @if($doctors->count())
        <div class="row g-4">
            @foreach($doctors as $doc)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card text-center h-100 border-0 shadow-sm">
                    @if($doc->photo)
                        <img src="{{ Storage::url($doc->photo) }}"
                             class="card-img-top"
                             style="height:320px;object-fit:cover;object-position:top;">
                    @else
                        <div style="height:320px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-person fs-1 text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body p-4">
                        <h5 class="section-title">{{ $doc->name }}</h5>
                        <p class="text-success fw-medium small mb-1">{{ $doc->position }}</p>
                        <p class="text-muted small mb-1">{{ $doc->specialization }}</p>
                        @if($doc->building)
                        <p class="text-muted small">
                            <i class="bi bi-geo-alt me-1"></i>{{ $doc->building }}
                        </p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-people fs-1 text-muted"></i>
            <p class="text-muted mt-3">No doctors or staff listed yet.</p>
        </div>
        @endif
    </div>
</section>

@endsection