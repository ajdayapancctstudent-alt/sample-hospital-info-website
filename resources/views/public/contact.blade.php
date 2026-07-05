@extends('public.layout')
@section('title', 'Contact - TCHI')

@section('content')

<div class="page-banner">
    <div class="container text-center">
        <h1 class="fw-bold mb-3">Contact Us</h1>
        <p class="lead opacity-80">We're here to help. Reach out to us anytime.</p>
    </div>
</div>

<section class="py-5">
    <div class="container" style="max-width:900px">
        <div class="row g-5">

            {{-- CONTACT INFO --}}
            <div class="col-md-5">
                <h4 class="section-title mb-4">Get In Touch</h4>
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div style="width:44px;height:44px;background:rgba(45,106,79,.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-geo-alt text-success fs-5"></i>
                    </div>
                    <div>
                        <p class="fw-semibold mb-0 small">Address</p>
                        <p class="text-muted small mb-0">Tayabas City, Quezon Province, Philippines</p>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div style="width:44px;height:44px;background:rgba(45,106,79,.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-telephone text-success fs-5"></i>
                    </div>
                    <div>
                        <p class="fw-semibold mb-0 small">Phone</p>
                        <p class="text-muted small mb-0">(042) 793-1234</p>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div style="width:44px;height:44px;background:rgba(45,106,79,.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-envelope text-success fs-5"></i>
                    </div>
                    <div>
                        <p class="fw-semibold mb-0 small">Email</p>
                        <p class="text-muted small mb-0">info@tchi.ph</p>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div style="width:44px;height:44px;background:rgba(45,106,79,.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-clock text-success fs-5"></i>
                    </div>
                    <div>
                        <p class="fw-semibold mb-0 small">Emergency</p>
                        <p class="text-muted small mb-0">24/7 Available</p>
                    </div>
                </div>
            </div>

            {{-- CONTACT FORM --}}
            <div class="col-md-7">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="section-title mb-4">Send a Message</h5>
                    @if(session('msg_success'))
                    <div class="alert alert-success py-2">
                        <i class="bi bi-check-circle me-2"></i>{{ session('msg_success') }}
                    </div>
                    @endif
                    @if($errors->any())
                    <div class="alert alert-danger py-2">
                        @foreach($errors->all() as $e)
                        <div><i class="bi bi-exclamation-triangle me-2"></i>{{ $e }}</div>
                        @endforeach
                    </div>
                    @endif
                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Your Name *</label>
                            <input type="text" name="name" class="form-control" placeholder="Juan dela Cruz" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address *</label>
                            <input type="email" name="email" class="form-control" placeholder="juan@email.com" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Subject *</label>
                            <input type="text" name="subject" class="form-control" placeholder="How can we help?" value="{{ old('subject') }}" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Message *</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="Your message here..." required>{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-tchi w-100">
                            <i class="bi bi-send me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection