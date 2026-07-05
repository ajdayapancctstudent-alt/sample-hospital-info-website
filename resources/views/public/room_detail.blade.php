@extends('public.layout')
@section('title', $room->name . ' - TCHI')

@section('content')

<div class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">{{ $room->name }}</h1>
        <div class="d-flex justify-content-center align-items-center gap-3 opacity-80">
            <span class="badge bg-light text-dark">{{ $room->type }}</span>
            <span><i class="bi bi-geo-alt me-1"></i>{{ $room->building }} · {{ $room->floor }}</span>
        </div>
    </div>
</div>

<div class="container py-5">
    <a href="{{ route('facilities') }}" class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-1"></i>Back to Facilities
    </a>

    @if($room->photo)
        <img src="{{ Storage::url($room->photo) }}" class="img-fluid rounded-3 mb-4 w-100" style="max-height:420px;object-fit:cover;">
    @endif

    @if($room->description)
    <div class="mb-5" style="max-width:800px">
        <h4 class="section-title mb-3">Room Details</h4>
        <p class="text-muted fs-5">{{ $room->description }}</p>
    </div>
    @endif

    <div class="card border-0 shadow-sm mb-5" style="max-width:360px">
        <div class="card-body p-4">
            <h6 class="section-title mb-3">Room Information</h6>
            <p class="small mb-1">
                <span class="fw-semibold">Type:</span>
                <span class="text-muted">{{ $room->type }}</span>
            </p>
            <p class="small mb-1">
                <span class="fw-semibold">Building:</span>
                <span class="text-muted">{{ $room->building }}</span>
            </p>
            <p class="small mb-0">
                <span class="fw-semibold">Floor:</span>
                <span class="text-muted">{{ $room->floor }}</span>
            </p>
        </div>
    </div>

    @if($room->additional_photos)
    @php $rPhotos = array_filter(explode(',', $room->additional_photos)); @endphp
    @if(count($rPhotos))
    <h4 class="section-title mb-4">Gallery</h4>
    <div class="row g-3">
        @foreach($rPhotos as $rp)
        <div class="col-sm-6 col-lg-4">
            <img src="{{ Storage::url(trim($rp)) }}" class="img-fluid rounded-3 w-100" style="height:220px;object-fit:cover;">
        </div>
        @endforeach
    </div>
    @endif
    @endif

</div>

@endsection