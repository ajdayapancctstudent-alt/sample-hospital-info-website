@extends('public.layout')
@section('title', 'History - TCHI')

@section('content')

<div class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Our History</h1>
        <p class="lead opacity-80">The story of TCHI — serving Tayabas since 1976.</p>
    </div>
</div>

{{-- FOUNDER --}}
@if($founders->count())
<section class="py-5 bg-light">
    <div class="container" style="max-width:800px">
        <h2 class="section-title text-center mb-5">In Honor of Our Founder</h2>
        @foreach($founders as $f)
        <div class="card border-0 shadow-sm">
            <div class="card-body p-5 d-flex flex-column flex-md-row align-items-center gap-4">
                @if($f->photo)
                    <img src="{{ Storage::url($f->photo) }}" style="width:180px;height:180px;border-radius:50%;object-fit:cover;border:4px solid rgba(45,106,79,.2);flex-shrink:0;">
                @else
                    <div style="width:180px;height:180px;border-radius:50%;background:#e9ecef;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-person fs-1 text-muted"></i>
                    </div>
                @endif
                <div class="text-center text-md-start">
                    <h3 class="section-title">{{ $f->name }}</h3>
                    <p class="text-success fw-medium mb-3">{{ $f->title }}</p>
                    <p class="text-muted">{{ $f->bio }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- TIMELINE --}}
@if($entries->count())
<section class="py-5">
    <div class="container" style="max-width:800px">
        <h2 class="section-title text-center mb-5">Hospital Timeline</h2>
        @foreach($entries as $i => $entry)
        <div class="d-flex gap-4 mb-4 {{ $i % 2 === 1 ? 'flex-row-reverse' : '' }}">
            <div class="text-center flex-shrink-0" style="width:80px;margin-top:1rem">
                <span class="timeline-year">{{ $entry->year }}</span>
            </div>
            <div class="card flex-fill border-0 shadow-sm">
                @if($entry->photo)
                    <img src="{{ Storage::url($entry->photo) }}" class="card-img-top rounded-top-3" style="height:200px;object-fit:cover;">
                @endif
                <div class="card-body p-4">
                    <h5 class="section-title mb-2">{{ $entry->title }}</h5>
                    <p class="text-muted mb-0">{{ $entry->content }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

@endsection