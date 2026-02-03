@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')

<div class="d-flex flex-column justify-content-center align-items-center text-center" style="height: 80vh;">
    
    <h1 class="mb-3" style="font-size: 3rem; font-weight: 700; color: #0d6efd;">
        {{ __('auth.home_welcome') }} 
    </h1>
    
    <p class="mb-4" style="font-size: 1.2rem; color: #555;">
        {{ __('auth.subtitle') }} 
    </p>

    @guest
        <a href="{{ url('/login') }}" class="btn btn-lg btn-gradient px-5 py-3" 
           style="background: linear-gradient(90deg, #0d6efd, #0a58ca); color: white; border-radius: 50px; font-weight: 600; text-transform: uppercase; transition: 0.3s;">
              {{ __('auth.start_now') }} 
        </a>
    @endguest

    
</div>

@endsection
