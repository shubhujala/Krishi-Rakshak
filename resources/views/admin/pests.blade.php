@extends('layouts.app')
@section('title', 'Admin — Pests')
@section('content')
<div class="container-fluid">
<div class="row">
<div class="col-md-2 px-0">
    <div class="admin-sidebar py-3">
        <div class="text-center mb-4 px-3"><div style="font-size:2.5rem;">🛡️</div><p class="text-white-50 small mb-0">Admin Panel</p></div>
        <nav class="nav flex-column">
            <a href="{{ route('admin.dashboard') }}" class="nav-link" id="sidebarDash"><i class="bi bi-speedometer2"></i>{{ __('messages.dashboard') }}</a>
            <a href="{{ route('admin.crops') }}" class="nav-link" id="sidebarCrops"><i class="bi bi-flower2"></i>{{ __('messages.crops') }}</a>
            <a href="{{ route('admin.pests') }}" class="nav-link active" id="sidebarPests"><i class="bi bi-bug-fill"></i>{{ __('messages.pests') }}</a>
            <a href="{{ route('admin.advisory') }}" class="nav-link" id="sidebarAdvisory"><i class="bi bi-newspaper"></i>{{ __('messages.advisory') }}</a>
            <a href="{{ route('admin.queries') }}" class="nav-link" id="sidebarQueries"><i class="bi bi-chat-dots-fill"></i>{{ __('messages.queries') }}</a>
            <hr style="border-color:rgba(255,255,255,0.15); margin:10px 16px;">
            <a href="{{ route('home') }}" class="nav-link" id="sidebarHome"><i class="bi bi-house"></i>{{ __('messages.home') }}</a>
            <a href="{{ route('logout') }}" class="nav-link text-danger" id="sidebarLogout"><i class="bi bi-box-arrow-right"></i>{{ __('messages.logout') }}</a>
        </nav>
    </div>
</div>
<div class="col-md-10 py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title">{{ __('messages.pests') }}</h1>
        <a href="{{ route('admin.pests.create') }}" class="btn btn-green" id="addPestBtn">
            <i class="bi bi-plus-circle me-1"></i>{{ __('messages.add_new') }}
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('messages.name') }} (EN)</th>
                            <th>{{ __('messages.scientific_name') }}</th>
                            <th>{{ __('messages.crop') }}</th>
                            <th>{{ __('messages.severity') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pests as $pest)
                        <tr>
                            <td>{{ $pest->id }}</td>
                            <td class="fw-bold">{{ $pest->name_en }}</td>
                            <td class="fst-italic text-muted small">{{ $pest->scientific_name ?? '—' }}</td>
                            <td>
                                <span class="badge bg-success">{{ $pest->crop->name_en }}</span>
                            </td>
                            <td>
                                <span class="badge badge-severity-{{ $pest->severity }}">
                                    {{ ucfirst($pest->severity) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pests.show', $pest->id) }}" class="btn btn-sm btn-outline-success me-1">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">{{ __('messages.no_records') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
</div>
@endsection
