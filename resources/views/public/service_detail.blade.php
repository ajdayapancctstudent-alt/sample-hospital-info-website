@extends('public.layout')
@section('title', $service->name . ' - TCHI')

@section('content')

<div class="page-banner">
    <div class="container text-center">
        <i class="bi bi-activity fs-1 text-warning mb-3 d-block"></i>
        <h1 class="fw-bold mb-2">{{ $service->name }}</h1>
        <p class="opacity-80">{{ $service->short_desc }}</p>
    </div>
</div>

<div class="container py-5">
    <a href="{{ route('services') }}" class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-1"></i>Back to Services
    </a>

    @if($service->photo)
        <img src="{{ Storage::url($service->photo) }}" class="img-fluid rounded-3 mb-4 w-100" style="max-height:420px;object-fit:cover;">
    @endif

    @if($service->full_desc)
    <div class="mb-5" style="max-width:800px">
        <h4 class="section-title mb-3">About This Service</h4>
        <p class="text-muted fs-5 lh-lg">{{ $service->full_desc }}</p>
    </div>
    @endif

    @if($service->additional_photos)
    @php $photos = array_filter(explode(',', $service->additional_photos)); @endphp
    @if(count($photos))
    <h4 class="section-title mb-4">Gallery</h4>
    <div class="row g-3 mb-5">
        @foreach($photos as $photo)
        <div class="col-sm-6 col-lg-4">
            <img src="{{ Storage::url(trim($photo)) }}" class="img-fluid rounded-3 w-100" style="height:220px;object-fit:cover;">
        </div>
        @endforeach
    </div>
    @endif
    @endif
</div>

@endsection