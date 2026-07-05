@extends('public.layout')
@section('title', 'Services - TCHI')

@section('content')

{{-- HERO BANNER --}}
<div class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Our Services</h1>
        <p class="lead opacity-80">Comprehensive healthcare services for the community</p>
    </div>
</div>

{{-- SERVICES GRID --}}
<section class="py-5">
    <div class="container">
        @if($services->count())
        <div class="row g-4">
            @foreach($services as $service)
            <div class="col-sm-6 col-lg-3">
                <div class="card h-100 border shadow-sm service-card"
                     onclick="openServiceModal({{ $service->id }})"
                     style="cursor:pointer; border-radius:14px; overflow:hidden; transition: box-shadow .2s;">

                    {{-- PHOTO OR ICON --}}
                    @if($service->photo)
                        <img src="{{ Storage::url($service->photo) }}"
                             class="card-img-top"
                             style="height:130px;object-fit:cover;"
                             alt="{{ $service->name }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center"
                             style="height:130px;background:#f0fdf4;">
                            <i class="bi bi-activity text-success" style="font-size:2.5rem;"></i>
                        </div>
                    @endif

                    <div class="card-body p-4">
                        <h5 class="fw-semibold section-title mb-2">{{ $service->name }}</h5>
                        <p class="text-muted small mb-3">{{ $service->short_desc }}</p>
                        <p class="small text-success fw-semibold mb-0">Click for details →</p>
                    </div>
                </div>
            </div>

            {{-- MODAL FOR EACH SERVICE --}}
            <div class="modal fade" id="serviceModal{{ $service->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content" style="border-radius:16px;overflow:hidden;">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title section-title d-flex align-items-center gap-2">
                                <i class="bi bi-activity text-success"></i>
                                {{ $service->name }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            {{-- PHOTO --}}
                            @if($service->photo)
                                <img src="{{ Storage::url($service->photo) }}"
                                     class="img-fluid rounded-3 w-100 mb-4"
                                     style="height:220px;object-fit:cover;"
                                     alt="{{ $service->name }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center rounded-3 mb-4"
                                     style="height:220px;background:#f0fdf4;">
                                    <i class="bi bi-activity text-success" style="font-size:3rem;"></i>
                                </div>
                            @endif

                            {{-- DESCRIPTION --}}
                            <p class="text-muted lh-lg">
                                {{ $service->full_desc ?? $service->short_desc }}
                            </p>

                            {{-- ADDITIONAL PHOTOS GALLERY --}}
                            @if($service->additional_photos)
                            @php $photos = array_filter(explode(',', $service->additional_photos)); @endphp
                            @if(count($photos))
                            <h6 class="section-title mt-4 mb-3">Gallery</h6>
                            <div class="row g-2">
                                @foreach($photos as $photo)
                                <div class="col-6 col-md-4">
                                    <img src="{{ Storage::url(trim($photo)) }}"
                                         class="img-fluid rounded-3 w-100"
                                         style="height:120px;object-fit:cover;"
                                         alt="Gallery">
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
        <div class="text-center py-5">
            <i class="bi bi-activity fs-1 text-muted"></i>
            <p class="text-muted mt-3">No services listed yet. Please check back soon.</p>
        </div>
        @endif
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Hover effect
    document.querySelectorAll('.service-card').forEach(card => {
        card.addEventListener('mouseenter', () => card.style.boxShadow = '0 8px 24px rgba(0,0,0,.12)');
        card.addEventListener('mouseleave', () => card.style.boxShadow = '');
    });

    // Open modal
    function openServiceModal(id) {
        const modal = new bootstrap.Modal(document.getElementById('serviceModal' + id));
        modal.show();
    }
</script>
@endpush