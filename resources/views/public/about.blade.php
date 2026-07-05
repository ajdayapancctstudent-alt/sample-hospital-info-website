@extends('public.layout')
@section('title', 'About - TCHI')

@section('content')

<div class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">About TCHI</h1>
        <p class="lead opacity-80">Serving the Tayabas community with compassion since 1976.</p>
    </div>
</div>

<section class="py-5">
    <div class="container" style="max-width:860px">
        <div class="d-flex flex-column flex-md-row align-items-center gap-4 mb-5">
            <div style="width:100px;height:100px;background:#e8f5e9;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-hospital fs-1 text-success"></i>
            </div>
            <div>
                <h2 class="section-title mb-3">Our Story</h2>
                <p class="text-muted">Tayabas Community Hospital Inc. was established in 1976 with a simple yet powerful commitment: to provide accessible, affordable, and quality healthcare to the people of Tayabas City and the surrounding communities of Quezon Province. For nearly five decades, TCHI has grown from a small community clinic into a trusted healthcare institution.</p>
            </div>
        </div>
    </div>
</section>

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
                            <i class="bi {{ $mv->type==='mission'?'bi-bullseye':'bi-eye' }} fs-4 text-success"></i>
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

@endsection