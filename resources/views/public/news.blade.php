@extends('public.layout')
@section('title', 'News & Announcements - TCHI')

@section('content')

<div class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">News & Announcements</h1>
        <p class="lead opacity-80">Stay updated with job openings, events, and the latest from TCHI.</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="row g-5">

            {{-- NEWS --}}
            <div class="col-lg-6">
                <h4 class="section-title mb-2"><i class="bi bi-briefcase me-2"></i>Job Openings & News</h4>
                <p class="text-muted small mb-4">Career opportunities and general updates</p>
                <form method="GET" class="mb-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search news..." value="{{ $search }}">
                        <button class="btn btn-tchi">Search</button>
                    </div>
                </form>
                @forelse($news as $item)
                <div class="card mb-3 border-0 shadow-sm">
                    @if($item->photo)
                        <img src="{{ Storage::url($item->photo) }}" class="card-img-top" style="height:200px;object-fit:cover;">
                    @endif
                    <div class="card-body p-4">
                        <span class="badge badge-{{ $item->type }} mb-2">
                            {{ $item->type === 'job' ? 'Job Opening' : 'General' }}
                        </span>
                        <h5 class="section-title">{{ $item->title }}</h5>
                        <p class="text-muted">{{ $item->content }}</p>
                        <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>{{ $item->date }}
                        </small>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="bi bi-newspaper fs-1 text-muted"></i>
                    <p class="text-muted mt-2">No news found.</p>
                </div>
                @endforelse
            </div>

            {{-- ANNOUNCEMENTS --}}
            <div class="col-lg-6">
                <h4 class="section-title mb-2"><i class="bi bi-megaphone me-2"></i>Announcements & Events</h4>
                <p class="text-muted small mb-4">Events, notices, and important updates</p>
                <form method="GET" class="mb-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="ann_search" class="form-control" placeholder="Search announcements..." value="{{ $annSearch }}">
                        <button class="btn btn-tchi">Search</button>
                    </div>
                </form>
                @forelse($announcements as $item)
                <div class="card mb-3 border-0 shadow-sm">
                    @if($item->photo)
                        <img src="{{ Storage::url($item->photo) }}" class="card-img-top" style="height:200px;object-fit:cover;">
                    @endif
                    <div class="card-body p-4">
                        <span class="badge badge-{{ $item->category }} mb-2">
                            {{ ucfirst($item->category) }}
                        </span>
                        <h5 class="section-title">{{ $item->title }}</h5>
                        <p class="text-muted">{{ $item->content }}</p>
                        <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>{{ $item->date }}
                        </small>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="bi bi-megaphone fs-1 text-muted"></i>
                    <p class="text-muted mt-2">No announcements found.</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>
</section>

@endsection