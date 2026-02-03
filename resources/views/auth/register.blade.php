@extends('layouts.app')

@section('title', __('auth.register'))

@section('content')

<div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 80px);">
    <div class="card p-4 shadow" style="width: 600px; max-width: 90%; border-radius: 20px;">
        <h3 class="text-center text-primary mb-4">{{ __('auth.register') }}</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">{{ __('auth.full_name') }}</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('auth.email') }}</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('auth.phone') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('auth.national_id') }}</label>
                <input type="text" name="national_id" class="form-control" value="{{ old('national_id') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('auth.password') }}</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('auth.confirm_password') }}</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">{{ __('auth.chronic_disease_question') }}</label>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="diseases[]" value="none" id="diseaseNone" checked>
                    <label class="form-check-label" for="diseaseNone">{{ __('auth.no_disease') }}</label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="diseases[]" value="diabetes" id="diseaseDiabetes">
                    <label class="form-check-label" for="diseaseDiabetes">{{ __('auth.diabetes') }}</label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="diseases[]" value="hypertension" id="diseaseHypertension">
                    <label class="form-check-label" for="diseaseHypertension">{{ __('auth.hypertension') }}</label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="diseases[]" value="autoimmune" id="diseaseAutoimmune">
                    <label class="form-check-label" for="diseaseAutoimmune">{{ __('auth.autoimmune') }}</label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="diseases[]" value="dehydration" id="diseaseDehydration">
                    <label class="form-check-label" for="diseaseDehydration">{{ __('auth.dehydration') }}</label>
                </div>
            </div>

            <div class="mb-3">
                <textarea name="other_diseases" class="form-control" rows="2" placeholder="{{ __('auth.other_diseases') }}">{{ old('other_diseases') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('auth.previous_kidney_test') }}</label><br>
                <div class="form-check form-check-inline">
                    <input type="radio" name="previous_test" value="yes" class="form-check-input" id="prevYes" {{ old('previous_test') == 'yes' ? 'checked' : '' }}>
                    <label class="form-check-label" for="prevYes">{{ __('auth.yes') }}</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" name="previous_test" value="no" class="form-check-input" id="prevNo" {{ old('previous_test', 'no') == 'no' ? 'checked' : '' }}>
                    <label class="form-check-label" for="prevNo">{{ __('auth.no') }}</label>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100">{{ __('auth.register') }}</button>
        </form>

        <p class="text-center mt-3">
            {{ __('auth.have_account') }}
            <a href="{{ route('login') }}">{{ __('auth.login') }}</a>
        </p>
    </div>
</div>

@endsection
