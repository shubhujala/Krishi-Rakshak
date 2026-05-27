@extends('layouts.app')

@section('title', __('messages.admin_panel') . ' — ' . __('messages.dashboard'))

@section('content')
<div class="container-fluid">
    <div class="row">
        {{-- Admin Sidebar --}}
        <div class="col-md-2 px-0">
            <div class="admin-sidebar py-3">
                <div class="text-center mb-4 px-3">
                    <div style="font-size:2.5rem;">🛡️</div>
                    <p class="text-white-50 small mb-0">Admin Panel</p>
                </div>
                <nav class="nav flex-column">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link active" id="sidebarDashboard">
                        <i class="bi bi-speedometer2"></i>{{ __('messages.dashboard') }}
                    </a>
                    <a href="{{ route('admin.crops') }}" class="nav-link" id="sidebarCrops">
                        <i class="bi bi-flower2"></i>{{ __('messages.crops') }}
                    </a>
                    <a href="{{ route('admin.pests') }}" class="nav-link" id="sidebarPests">
                        <i class="bi bi-bug-fill"></i>{{ __('messages.pests') }}
                    </a>
                    <a href="{{ route('admin.advisory') }}" class="nav-link" id="sidebarAdvisory">
                        <i class="bi bi-newspaper"></i>{{ __('messages.advisory') }}
                    </a>
                    <a href="{{ route('admin.queries') }}" class="nav-link" id="sidebarQueries">
                        <i class="bi bi-chat-dots-fill"></i>{{ __('messages.queries') }}
                    </a>
                    <hr style="border-color:rgba(255,255,255,0.15); margin: 10px 16px;">
                    <a href="{{ route('home') }}" class="nav-link" id="sidebarHome">
                        <i class="bi bi-house"></i>{{ __('messages.home') }}
                    </a>
                    <a href="{{ route('logout') }}" class="nav-link text-danger" id="sidebarLogout">
                        <i class="bi bi-box-arrow-right"></i>{{ __('messages.logout') }}
                    </a>
                </nav>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="col-md-10 py-4 px-4">
            <h1 class="section-title mb-4">{{ __('messages.dashboard') }}</h1>

            <div class="row g-4 mb-4">
                <div class="col-md-3 col-6">
                    <div class="card text-center border-0" style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9);">
                        <div class="card-body py-4">
                            <div style="font-size:2.5rem;">🌱</div>
                            <div class="display-6 fw-bold text-success">{{ $totalCrops }}</div>
                            <div class="text-muted small">{{ __('messages.total_crops') }}</div>
                            <a href="{{ route('admin.crops') }}" class="btn btn-green btn-sm mt-2">Manage</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card text-center border-0" style="background: linear-gradient(135deg, #fff3e0, #ffe0b2);">
                        <div class="card-body py-4">
                            <div style="font-size:2.5rem;">🪲</div>
                            <div class="display-6 fw-bold text-warning">{{ $totalPests }}</div>
                            <div class="text-muted small">{{ __('messages.total_pests') }}</div>
                            <a href="{{ route('admin.pests') }}" class="btn btn-warning btn-sm mt-2">Manage</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card text-center border-0" style="background: linear-gradient(135deg, #e3f2fd, #bbdefb);">
                        <div class="card-body py-4">
                            <div style="font-size:2.5rem;">📰</div>
                            <div class="display-6 fw-bold text-primary">{{ $totalAdvisory }}</div>
                            <div class="text-muted small">{{ __('messages.total_advisory') }}</div>
                            <a href="{{ route('admin.advisory') }}" class="btn btn-primary btn-sm mt-2">Manage</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card text-center border-0" style="background: linear-gradient(135deg, #fce4ec, #f8bbd9);">
                        <div class="card-body py-4">
                            <div style="font-size:2.5rem;">💬</div>
                            <div class="display-6 fw-bold text-danger">{{ $pendingQueries }}</div>
                            <div class="text-muted small">Pending {{ __('messages.queries') }}</div>
                            <a href="{{ route('admin.queries') }}" class="btn btn-danger btn-sm mt-2">Reply</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <h5 class="text-muted">Welcome, <strong class="text-success">{{ Auth::user()->name }}</strong>!</h5>
                    <p class="text-muted mb-0">You have <strong class="text-danger">{{ $pendingQueries }}</strong> pending queries to answer out of <strong>{{ $totalQueries }}</strong> total.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
