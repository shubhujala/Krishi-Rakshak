@extends('layouts.app')
@section('title', 'Admin — Advisory')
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
            <a href="{{ route('admin.advisory') }}" class="nav-link active" id="sidebarAdvisory"><i class="bi bi-newspaper"></i>{{ __('messages.advisory') }}</a>
            <a href="{{ route('admin.queries') }}" class="nav-link" id="sidebarQueries"><i class="bi bi-chat-dots-fill"></i>{{ __('messages.queries') }}</a>
            <hr style="border-color:rgba(255,255,255,0.15); margin:10px 16px;">
            <a href="{{ route('home') }}" class="nav-link" id="sidebarHome"><i class="bi bi-house"></i>{{ __('messages.home') }}</a>
            <a href="{{ route('logout') }}" class="nav-link text-danger" id="sidebarLogout"><i class="bi bi-box-arrow-right"></i>{{ __('messages.logout') }}</a>
        </nav>
    </div>
</div>
<div class="col-md-10 py-4 px-4">
    <h1 class="section-title mb-4">{{ __('messages.advisory') }}</h1>

    @if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    {{-- Add New Post Form --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold text-success" style="background: var(--green-pale);">
            <i class="bi bi-plus-circle me-1"></i>{{ __('messages.add_new') }} Advisory Post
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.advisory.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Title (EN) *</label>
                        <input type="text" class="form-control" name="title_en" value="{{ old('title_en') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">शीर्षक (हिन्दी) *</label>
                        <input type="text" class="form-control" name="title_hi" value="{{ old('title_hi') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ਸਿਰਲੇਖ (ਪੰਜਾਬੀ) *</label>
                        <input type="text" class="form-control" name="title_pa" value="{{ old('title_pa') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Content (EN) *</label>
                        <textarea class="form-control" name="content_en" rows="4" required>{{ old('content_en') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">सामग्री (हिन्दी) *</label>
                        <textarea class="form-control" name="content_hi" rows="4" required>{{ old('content_hi') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ਸਮੱਗਰੀ (ਪੰਜਾਬੀ) *</label>
                        <textarea class="form-control" name="content_pa" rows="4" required>{{ old('content_pa') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('messages.image') }}</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                    </div>
                </div>
                <button type="submit" class="btn btn-green mt-3 px-4" id="saveAdvisoryBtn">
                    <i class="bi bi-send me-1"></i>Publish Advisory
                </button>
            </form>
        </div>
    </div>

    {{-- Existing Posts --}}
    <div class="card shadow-sm">
        <div class="card-header fw-bold" style="background: #f8f9fa;">Published Posts</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title (EN)</th>
                            <th>{{ __('messages.published') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                        <tr>
                            <td>{{ $post->id }}</td>
                            <td class="fw-bold">{{ Str::limit($post->title_en, 50) }}</td>
                            <td>{{ $post->published_at ? $post->published_at->format('d M, Y') : '—' }}</td>
                            <td>
                                <a href="{{ route('advisory.show', $post->id) }}" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-eye-fill"></i> View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">{{ __('messages.no_records') }}</td></tr>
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
