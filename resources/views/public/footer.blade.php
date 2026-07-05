</main>
    <footer class="py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-hospital fs-3"></i>
                        <span class="fw-bold fs-5">TCHI</span>
                    </div>
                    <p class="small opacity-75">Tayabas Community Hospital Inc. has been serving the community since 1976 with compassion, quality, and dedication.</p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Contact Info</h6>
                    <ul class="list-unstyled small opacity-75">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Tayabas City, Quezon Province, Philippines</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i>(042) 793-1234</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i>info@tchi.ph</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Hours</h6>
                    <ul class="list-unstyled small opacity-75">
                        <li class="mb-1"><i class="bi bi-clock me-2"></i>Emergency: 24/7</li>
                        <li class="mb-1">OPD: Mon–Sat, 8AM–5PM</li>
                        <li>Pharmacy: 24/7</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary mt-4">
            <p class="text-center small opacity-50 mb-0">
                © {{ date('Y') }} Tayabas Community Hospital Inc. All rights reserved.
            </p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>