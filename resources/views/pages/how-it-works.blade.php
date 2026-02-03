@extends('layouts.app')

@section('title', __('auth.how_it_works'))

@section('content')
<div class="container mt-5 mb-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">{{ __('auth.how_title') }}</h2>
        <p class="text-muted">{{ __('auth.how_subtitle') }}</p>
    </div>

    <div class="steps">

        <div class="step-card">
            <div class="step-number">{{ app()->getLocale() == 'ar' ? '1' : '1' }}</div>
            <div class="icon-circle">
                <i class="fa-solid fa-user-pen"></i>
            </div>
            <h5>{{ __('auth.step1_title') }}</h5>
            <p>{{ __('auth.step1_desc') }}</p>
        </div>

        <div class="step-card">
            <div class="step-number">2</div>
            <div class="icon-circle">
                <i class="fa-solid fa-vial"></i>
            </div>
            <h5>{{ __('auth.step2_title') }}</h5>
            <p>{{ __('auth.step2_desc') }}</p>
        </div>

        <div class="step-card">
            <div class="step-number">3</div>
            <div class="icon-circle">
                <i class="fa-solid fa-brain"></i>
            </div>
            <h5>{{ __('auth.step3_title') }}</h5>
            <p>{{ __('auth.step3_desc') }}</p>
        </div>

        <div class="step-card">
            <div class="step-number">4</div>
            <div class="icon-circle">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <h5>{{ __('auth.step4_title') }}</h5>
            <p>{{ __('auth.step4_desc') }}</p>
        </div>

    </div>

</div>

<style>
.steps{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
    gap:30px;
}

.step-card{
    background:white;
    border-radius:20px;
    padding:30px 20px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.3s;
    position: relative;
}

.step-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.12);
}

.step-number{
    position: absolute;
    top: -15px;
    right: {{ app()->getLocale() == 'ar' ? '15px' : 'auto' }};
    left: {{ app()->getLocale() == 'en' ? '15px' : 'auto' }};
    background: #0d6efd;
    color: white;
    font-weight: bold;
    font-size: 22px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

.icon-circle{
    width:70px;
    height:70px;
    margin:0 auto 20px;
    border-radius:50%;
    background:linear-gradient(90deg,#0d6efd,#0a58ca);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:28px;
}

.step-card h5{
    font-weight:600;
    margin-bottom:10px;
    color:#0d6efd;
}

.step-card p{
    color:#666;
    font-size:14px;
}
</style>
@endsection

