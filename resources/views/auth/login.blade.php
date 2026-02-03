@extends('layouts.app')

@section('title', __('auth.login'))

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 70px);">
    <div class="card p-4 shadow" style="width: 400px; border-radius: 20px;">
        <h3 class="text-center text-primary mb-4">{{ __('auth.login') }}</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">{{ __('auth.email') }}</label>
                <input type="email" name="email" class="form-control" placeholder="example@gmail.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('auth.password') }}</label>
                <input type="password" name="password" class="form-control" placeholder="********" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                {{ __('auth.login') }}
            </button>
        </form>

        <p class="text-center mt-3">
            {{ __('auth.no_account') }} <a href="{{ route('register') }}">{{ __('auth.register') }}</a>
        </p>
    </div>
</div>
@endsection
