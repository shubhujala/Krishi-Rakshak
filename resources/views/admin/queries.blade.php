@extends('layouts.app')
@section('title', 'Admin — Queries')
@section('content')
<div class="container-fluid">
<div class="row">
<div class="col-md-2 px-0">
    <div class="admin-sidebar py-3">
        <div class="text-center mb-4 px-3"><div style="font-size:2.5rem;">🛡️</div><p class="text-white-50 small mb-0">Admin Panel</p></div>
        <nav class="nav flex-column">
            <a href="{{ route('admin.dashboard') }}" class="nav-link" id="sidebarDash"><i class="bi bi-speedometer2"></i>{{ __('messages.dashboard') }}</a>
            <a href="{{ route('admin.crops') }}" class="nav-link" id="sidebarCrops"><i class="bi bi-flower2"></i>{{ __('messages.crops') }}</a>
            <a href="{{ route('admin.pests') }}" class="nav-link" id="sidebarPests"><i class="bi bi-bug-fill"></i>{{ __('messages.pests') }}</a>
            <a href="{{ route('admin.advisory') }}" class="nav-link" id="sidebarAdvisory"><i class="bi bi-newspaper"></i>{{ __('messages.advisory') }}</a>
            <a href="{{ route('admin.queries') }}" class="nav-link active" id="sidebarQueries"><i class="bi bi-chat-dots-fill"></i>{{ __('messages.queries') }}</a>
            <hr style="border-color:rgba(255,255,255,0.15); margin:10px 16px;">
            <a href="{{ route('home') }}" class="nav-link" id="sidebarHome"><i class="bi bi-house"></i>{{ __('messages.home') }}</a>
            <a href="{{ route('logout') }}" class="nav-link text-danger" id="sidebarLogout"><i class="bi bi-box-arrow-right"></i>{{ __('messages.logout') }}</a>
        </nav>
    </div>
</div>
<div class="col-md-10 py-4 px-4">
    <h1 class="section-title mb-4">{{ __('messages.queries') }}</h1>

    @forelse($queries as $query)
    <div class="card mb-3 shadow-sm {{ $query->status === 'pending' ? 'border-warning' : 'border-success' }}">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background: {{ $query->status === 'pending' ? '#fff8e1' : '#e8f5e9' }};">
            <div>
                <strong class="text-dark">{{ $query->user->name }}</strong>
                <span class="text-muted small ms-2">{{ $query->user->email }}</span>
                <span class="ms-2 badge bg-success">{{ $query->crop->name_en }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small">{{ $query->created_at->format('d M, Y h:i A') }}</span>
                @if($query->status === 'answered')
                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>{{ __('messages.answered') }}</span>
                @else
                <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>{{ __('messages.pending') }}</span>
                @endif
            </div>
        </div>
        <div class="card-body">
            <p class="mb-2">{{ $query->description }}</p>

            @if($query->image)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $query->image) }}" alt="Query Image" class="img-thumbnail" style="max-height:150px;">
            </div>
            @endif

            @if($query->admin_reply)
            <div class="alert alert-success py-2 mb-3">
                <strong><i class="bi bi-shield-check me-1"></i>Your Reply:</strong> {{ $query->admin_reply }}
            </div>
            @endif

            @if($query->status === 'pending')
            <form method="POST" action="{{ route('admin.queries.reply', $query->id) }}" class="mt-2">
                @csrf
                <div class="input-group">
                    <input type="text" class="form-control" name="admin_reply"
                           placeholder="Type your reply..." required id="reply_{{ $query->id }}">
                    <button type="submit" class="btn btn-green" id="replyBtn_{{ $query->id }}">
                        <i class="bi bi-send-fill me-1"></i>{{ __('messages.send_reply') }}
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>
    @empty
    <div class="text-center py-5 text-muted">
        <div style="font-size:4rem;">💬</div>
        <p>{{ __('messages.no_records') }}</p>
    </div>
    @endforelse
</div>
</div>
</div>
@endsection
