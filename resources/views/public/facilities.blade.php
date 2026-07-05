@extends('public.layout')
@section('title', 'Facilities - TCHI')

@section('content')

<div class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Facilities & Directory</h1>
        <p class="lead opacity-80">Explore our buildings, rooms, equipment, and department directory.</p>
    </div>
</div>

{{-- BUILDINGS --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5"><i class="bi bi-building me-2"></i>Our Buildings</h2>
        @if($buildings->count())
        <div class="row g-4">
            @foreach($buildings as $b)
            <div class="col-md-4">
                <a href="{{ route('facilities.show', $b) }}" class="text-decoration-none">
                    <div class="facility-card card h-100">
                        @if($b->photo)
                            <img src="{{ Storage::url($b->photo) }}" class="card-img-top" style="height:200px;object-fit:cover;">
                        @else
                            <div style="height:200px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-building fs-1 text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="section-title">{{ $b->name }}</h5>
                            <p class="text-muted small">{{ Str::limit($b->description, 100) }}</p>
                            <span class="text-success small fw-semibold">View Details →</span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-center text-muted">No buildings listed yet.</p>
        @endif
    </div>
</section>

{{-- ROOMS --}}
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5"><i class="bi bi-door-open me-2"></i>Room Accommodations</h2>
        @if($rooms->count())
        <div class="row g-4">
            @foreach($rooms as $r)
            <div class="col-md-4">
                <div class="card h-100 facility-card" data-bs-toggle="modal" data-bs-target="#roomModal{{ $r->id }}" style="cursor:pointer;">
                    @if($r->photo)
                        <img src="{{ Storage::url($r->photo) }}" class="card-img-top" style="height:180px;object-fit:cover;">
                    @else
                        <div style="height:180px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-door-open fs-1 text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="section-title">{{ $r->name }}</h5>
                        <span class="badge bg-secondary-subtle text-secondary mb-2">{{ $r->type }}</span>
                        <p class="text-muted small">{{ $r->building }} · {{ $r->floor }}</p>
                        <span class="text-success small fw-semibold">View Details →</span>
                    </div>
                </div>
            </div>

            {{-- Room Modal --}}
            <div class="modal fade" id="roomModal{{ $r->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title section-title">{{ $r->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @if($r->photo)
                                <img src="{{ Storage::url($r->photo) }}" class="img-fluid rounded-3 mb-3 w-100" style="max-height:300px;object-fit:cover;">
                            @endif
                            <div class="d-flex gap-2 mb-3">
                                <span class="badge bg-secondary-subtle text-secondary">{{ $r->type }}</span>
                                <span class="text-muted small"><i class="bi bi-geo-alt me-1"></i>{{ $r->building }} · {{ $r->floor }}</span>
                            </div>
                            @if($r->description)
                                <p class="text-muted">{{ $r->description }}</p>
                            @endif
                            @if($r->additional_photos)
                            @php $rPhotos = array_filter(explode(',', $r->additional_photos)); @endphp
                            @if(count($rPhotos))
                            <h6 class="section-title mb-3">Gallery</h6>
                            <div class="row g-2">
                                @foreach($rPhotos as $rp)
                                <div class="col-6">
                                    <img src="{{ Storage::url(trim($rp)) }}" class="img-fluid rounded" style="height:160px;object-fit:cover;width:100%;">
                                </div>
                                @endforeach
                            </div>
                            @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-center text-muted">No rooms listed yet.</p>
        @endif
    </div>
</section>

{{-- EQUIPMENT --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5"><i class="bi bi-tools me-2"></i>Medical Equipment</h2>
        @if($equipment->count())
        <div class="row g-4 justify-content-center" style="max-width:900px;margin:0 auto;">
            @foreach($equipment as $eq)
            <div class="col-md-6">
                <div class="card h-100 d-flex flex-row overflow-hidden border-0 shadow-sm">
                    @if($eq->photo)
                        <img src="{{ Storage::url($eq->photo) }}" style="width:120px;height:120px;object-fit:cover;flex-shrink:0;">
                    @else
                        <div style="width:120px;height:120px;background:#e9ecef;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-tools fs-2 text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body p-3">
                        <h6 class="section-title mb-1">{{ $eq->name }}</h6>
                        <p class="text-muted small mb-1">{{ $eq->description }}</p>
                        @if($eq->location)
                            <small class="text-success"><i class="bi bi-geo-alt me-1"></i>{{ $eq->location }}</small>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-center text-muted">No equipment listed yet.</p>
        @endif
    </div>
</section>

{{-- DIRECTORY --}}
<section class="py-5 bg-light">
    <div class="container" style="max-width:900px">
        <h2 class="section-title text-center mb-5"><i class="bi bi-map me-2"></i>Building Directory</h2>
        @if($directory->count())
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>Department</th>
                            <th>Building</th>
                            <th>Floor</th>
                            <th>Room #</th>
                            <th>Nurse Station</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($directory as $d)
                        <tr>
                            <td class="fw-medium">{{ $d->department }}</td>
                            <td class="text-muted">{{ $d->building }}</td>
                            <td class="text-muted">{{ $d->floor }}</td>
                            <td class="text-muted">{{ $d->room_number }}</td>
                            <td class="text-muted">{{ $d->nurse_station }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <p class="text-center text-muted">No directory entries yet.</p>
        @endif
    </div>
</section>

@endsection