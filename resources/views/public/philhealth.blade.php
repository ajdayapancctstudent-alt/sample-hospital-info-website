@extends('public.layout')
@section('title', 'PhilHealth & HMO - TCHI')

@section('content')

<div class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">PhilHealth & HMO</h1>
        <p class="lead opacity-80">Accredited insurance and HMO partners</p>
    </div>
</div>

<section class="py-5">
    <div class="container" style="max-width:800px">

        {{-- PHILHEALTH BADGE --}}
        <div class="text-center p-5 rounded-3 mb-5" style="background:#f0fdf4;">
            <i class="bi bi-patch-check text-success mb-3 d-block" style="font-size:3rem;"></i>
            <h2 class="section-title mb-2">PhilHealth Accredited</h2>
            <p class="text-muted">TCHI is a fully accredited PhilHealth hospital, ensuring affordable healthcare for all Filipino families.</p>
        </div>

        {{-- HMO GRID --}}
        <h2 class="section-title text-center mb-5">Accepted HMOs & Insurance</h2>
        @if($hmos->count())
        <div class="row g-4">
            @foreach($hmos as $hmo)
            <div class="col-sm-6 col-md-4">
                <div class="card text-center border-0 shadow-sm p-4 h-100">
                    <i class="bi bi-shield-check text-success mb-3" style="font-size:2rem;"></i>
                    <h5 class="section-title mb-1">{{ $hmo->name }}</h5>
                    <p class="text-muted small mb-0">{{ $hmo->type }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-shield fs-1 text-muted"></i>
            <p class="text-muted mt-3">No HMOs listed yet. Please check back soon.</p>
        </div>
        @endif

    </div>
</section>

@endsection