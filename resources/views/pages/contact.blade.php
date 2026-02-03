@extends('layouts.app')

@section('title', __('auth.contact_us'))

@section('content')
<div class="container d-flex justify-content-center align-items-center mt-5 mb-5">
    <div class="contact-card shadow-lg">

        <h2 class="text-center mb-3">{{ __('auth.contact_title') }}</h2>
        <p class="text-center text-muted mb-4">{{ __('auth.contact_subtitle') }}</p>

        <div class="contact-items">

            <a href="mailto:{{ __('auth.footer_email') }}" class="contact-item">
                <i class="fa-solid fa-envelope"></i>
                <div>
                    <strong>{{ __('auth.contact_email') }}</strong>
                    <span>{{ __('auth.footer_email') }}</span>
                </div>
            </a>

<a href="https://wa.me/{{ __('auth.whatsapp_raw') }}?text=Hello%20NephroSalivaX" target="_blank" class="contact-item">
                <i class="fa-brands fa-whatsapp"></i>
                <div>
                    <strong>{{ __('auth.contact_phone') }}</strong>
                    <span>{{ __('auth.whatsapp_raw') }}</span>
                </div>
            </a>

            <div class="contact-item">
                <i class="fa-solid fa-location-dot"></i>
                <div>
                    <strong>{{ __('auth.contact_location') }}</strong>
                    <span>{{ __('auth.footer_location') }}</span>
                </div>
            </div>

        </div>

        <div class="social mt-4 text-center">
            <p class="mb-2">{{ __('auth.follow_us') }}</p>
            <a href="#" class="social-icon"><i class="fab fa-facebook"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-linkedin"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
        </div>

    </div>
</div>

<style>
.contact-card{
    background:white;
    border-radius:20px;
    padding:40px;
    max-width:650px;
    width:100%;
}

.contact-items{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.contact-item{
    display:flex;
    align-items:center;
    gap:20px;
    padding:15px 20px;
    border-radius:12px;
    text-decoration:none;
    color:#333;
    transition:0.3s;
    border:1px solid #eee;
}

.contact-item i{
    font-size:24px;
    color:#0d6efd;
    width:30px;
    text-align:center;
}

.contact-item:hover{
    background:#f4f8fb;
    transform:translateY(-3px);
}

.contact-item div{
    display:flex;
    flex-direction:column;
}

.social-icon{
    font-size:22px;
    margin:0 10px;
    color:#0d6efd;
    transition:0.3s;
}

.social-icon:hover{
    color:#0a58ca;
    transform:scale(1.2);
}
</style>
@endsection
