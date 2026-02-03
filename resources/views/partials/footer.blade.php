<footer class="text-white mt-5 pt-5 pb-4" style="background: linear-gradient(90deg,#0d6efd,#0a58ca);">
    <div class="container">
        <div class="row">

            <div class="col-md-6 mb-4 {{ app()->getLocale() == 'ar' ? 'text-end' : 'text-start' }}">
                <div class="footer-block d-flex flex-column justify-content-start">
                    <h5 class="mb-2 fw-bold">NephroSalivaX</h5>
                    <p class="mb-2 small">{{ __('auth.footer_about') }}</p>
                   <ul class="list-unstyled small mb-0">
    <li class="d-flex align-items-start mb-1">
        <i class="fa-solid fa-droplet {{ app()->getLocale() == 'ar' ? 'ms-2' : 'me-2' }} mt-1"></i>
        {{ __('auth.footer_detail_1') }}
    </li>
    <li class="d-flex align-items-start mb-1">
        <i class="fa-solid fa-chart-line {{ app()->getLocale() == 'ar' ? 'ms-2' : 'me-2' }} mt-1"></i>
        {{ __('auth.footer_detail_2') }}
    </li>
    <li class="d-flex align-items-start mb-1">
        <i class="fa-solid fa-file-medical {{ app()->getLocale() == 'ar' ? 'ms-2' : 'me-2' }} mt-1"></i>
        {{ __('auth.footer_detail_3') }}
    </li>
    <li class="d-flex align-items-start mb-1">
        <i class="fa-solid fa-brain {{ app()->getLocale() == 'ar' ? 'ms-2' : 'me-2' }} mt-1"></i>
        {{ __('auth.footer_detail_4') }}
    </li>
</ul>

                </div>
            </div>

            <div class="col-md-6 mb-4 {{ app()->getLocale() == 'ar' ? 'text-start' : 'text-end' }}">
                <div class="footer-block d-flex flex-column justify-content-start">
                    <h5 class="mb-2 fw-bold">{{ __('auth.footer_contact') }}</h5>
                    <p class="mb-1"><i class="fa-solid fa-envelope me-2"></i> {{ __('auth.footer_email') }}</p>
                    <p class="mb-1"><i class="fa-solid fa-phone me-2"></i> {{ __('auth.footer_phone') }}</p>
                    <p class="mb-1"><i class="fa-solid fa-location-dot me-2"></i> {{ __('auth.footer_location') }}</p>
                </div>
            </div>

        </div>

        <hr style="border-color: rgba(255,255,255,0.3);">

        <div class="text-center small">
            &copy; 2026 NephroSalivaX. {{ __('auth.footer_rights') }}
        </div>
    </div>
</footer>

<style>
footer a:hover {
    text-decoration: underline;
    color: #ffc107; 
}
ul li i {
    color: #ffd700;
}
.footer-block h5 {
    font-size: 1.1rem;
}
.footer-block p {
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
}
ul li {
    font-size: 0.85rem;
}
</style>
