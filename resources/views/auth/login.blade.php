@extends('layouts.app')

@section('title', __('messages.login'))

@section('content')
<div class="container">
    <div class="row justify-content-center mt-4">
        <div class="col-md-5">
            <div class="card shadow-sm fade-in-up">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div style="font-size:3rem;">🌾</div>
                        <h2 class="section-title text-center" style="font-size:1.4rem;">{{ __('messages.login') }}</h2>
                        <p class="text-muted small">Krishi Rakshak — Pest Advisory</p>
                    </div>

                    @if($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('messages.email') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-envelope-fill text-success"></i></span>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">{{ __('messages.password') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-lock-fill text-success"></i></span>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-green w-100 py-2" id="loginBtn">
                            <i class="bi bi-box-arrow-in-right me-2"></i>{{ __('messages.login') }}
                        </button>
                    </form>

                    <hr class="my-3">
                    <p class="text-center text-muted small mb-0">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-success fw-bold">{{ __('messages.register') }}</a>
                    </p>

                    <!-- Demo Credentials -->
                    <div class="mt-3 p-3 rounded" style="background: var(--green-pale);">
                        <p class="small fw-bold text-success mb-1"><i class="bi bi-info-circle me-1"></i>Demo Credentials:</p>
                        <p class="small mb-1">Admin: <code>admin@pest.com</code> / <code>admin123</code></p>
                        <p class="small mb-0">Farmer: <code>farmer@pest.com</code> / <code>farmer123</code></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
