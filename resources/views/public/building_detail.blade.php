@extends('public.layout')
@section('title', $building->name . ' - TCHI')

@section('content')

<div class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">{{ $building->name }}</h1>
        <p class="opacity-80">{{ $building->description }}</p>
    </div>
</div>

<div class="container py-5">
    <a href="{{ route('facilities') }}" class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-1"></i>Back to Facilities
    </a>

    @if($building->photo)
        <img src="{{ Storage::url($building->photo) }}" class="img-fluid rounded-3 mb-5 w-100" style="max-height:420px;object-fit:cover;">
    @endif

    {{-- INTERIOR PHOTOS --}}
    @if($building->interior_photos)
    @php $iPhotos = array_filter(explode(',', $building->interior_photos)); @endphp
    @if(count($iPhotos))
    <h4 class="section-title mb-4">Inside {{ $building->name }}</h4>
    <div class="row g-3 mb-5">
        @foreach($iPhotos as $ip)
        <div class="col-sm-6 col-lg-4">
            <img src="{{ Storage::url(trim($ip)) }}" class="img-fluid rounded-3 w-100" style="height:220px;object-fit:cover;">
        </div>
        @endforeach
    </div>
    @endif
    @endif

    {{-- STAFF --}}
    <h4 class="section-title mb-4"><i class="bi bi-people me-2"></i>Staff in {{ $building->name }}</h4>
    @if($staff->count())
    <div class="row g-4 mb-5">
        @foreach($staff as $doc)
        <div class="col-sm-6 col-lg-4">
            <div class="card text-center border-0 shadow-sm">
                @if($doc->photo)
                    <img src="{{ Storage::url($doc->photo) }}" class="card-img-top" style="height:220px;object-fit:cover;">
                @else
                    <div style="height:220px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person fs-1 text-muted"></i>
                    </div>
                @endif
                <div class="card-body p-4">
                    <h5 class="section-title">{{ $doc->name }}</h5>
                    <p class="text-success fw-medium small mb-1">{{ $doc->position }}</p>
                    <p class="text-muted small">{{ $doc->specialization }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-muted mb-5">No staff assigned to this building yet.</p>
    @endif

    {{-- ROOMS --}}
    @if($rooms->count())
    <h4 class="section-title mb-4"><i class="bi bi-door-open me-2"></i>Rooms</h4>
    <div class="row g-4 mb-5">
        @foreach($rooms as $r)
        <div class="col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm">
                @if($r->photo)
                    <img src="{{ Storage::url($r->photo) }}" class="card-img-top" style="height:160px;object-fit:cover;">
                @else
                    <div style="height:160px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-door-open fs-1 text-muted"></i>
                    </div>
                @endif
                <div class="card-body p-3">
                    <h6 class="section-title mb-1">{{ $r->name }}</h6>
                    <span class="badge bg-secondary-subtle text-secondary small">{{ $r->type }}</span>
                    <p class="text-muted small mt-1 mb-0">{{ $r->floor }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- DEPARTMENTS --}}
    @if($departments->count())
    <h4 class="section-title mb-4"><i class="bi bi-map me-2"></i>Departments</h4>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-success">
                    <tr>
                        <th>Department</th>
                        <th>Floor</th>
                        <th>Room #</th>
                        <th>Nurse Station</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($departments as $d)
                    <tr>
                        <td class="fw-medium">{{ $d->department }}</td>
                        <td class="text-muted">{{ $d->floor }}</td>
                        <td class="text-muted">{{ $d->room_number }}</td>
                        <td class="text-muted">{{ $d->nurse_station }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>

@endsection