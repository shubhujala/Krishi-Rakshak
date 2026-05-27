@extends('layouts.app')

@section('title', __('messages.register'))

@section('content')
<div class="container">
    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm fade-in-up">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div style="font-size:3rem;">👨‍🌾</div>
                        <h2 class="section-title text-center" style="font-size:1.4rem;">{{ __('messages.register') }}</h2>
                        <p class="text-muted small">Join Krishi Rakshak as a Farmer</p>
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

                    <form method="POST" action="{{ route('register.post') }}" id="registerForm">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ __('messages.name') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-person-fill text-success"></i></span>
                                <input type="text" class="form-control" id="name" name="name"
                                       value="{{ old('name') }}" placeholder="Your full name" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('messages.email') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-envelope-fill text-success"></i></span>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="{{ old('email') }}" placeholder="you@example.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('messages.password') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-lock-fill text-success"></i></span>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="Min. 6 characters" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-lock-fill text-success"></i></span>
                                <input type="password" class="form-control" id="password_confirmation"
                                       name="password_confirmation" placeholder="Repeat password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-green w-100 py-2" id="registerBtn">
                            <i class="bi bi-person-plus-fill me-2"></i>{{ __('messages.register') }}
                        </button>
                    </form>

                    <hr class="my-3">
                    <p class="text-center text-muted small mb-0">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-success fw-bold">{{ __('messages.login') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
