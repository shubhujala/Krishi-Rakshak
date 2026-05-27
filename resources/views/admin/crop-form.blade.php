@extends('layouts.app')
@section('title', $crop ? 'Edit Crop' : 'Add Crop')
@section('content')
<div class="container-fluid">
<div class="row">
<div class="col-md-2 px-0">
    <div class="admin-sidebar py-3">
        <div class="text-center mb-4 px-3"><div style="font-size:2.5rem;">🛡️</div><p class="text-white-50 small mb-0">Admin Panel</p></div>
        <nav class="nav flex-column">
            <a href="{{ route('admin.dashboard') }}" class="nav-link" id="sidebarDash"><i class="bi bi-speedometer2"></i>{{ __('messages.dashboard') }}</a>
            <a href="{{ route('admin.crops') }}" class="nav-link active" id="sidebarCrops"><i class="bi bi-flower2"></i>{{ __('messages.crops') }}</a>
            <a href="{{ route('admin.pests') }}" class="nav-link" id="sidebarPests"><i class="bi bi-bug-fill"></i>{{ __('messages.pests') }}</a>
            <a href="{{ route('admin.advisory') }}" class="nav-link" id="sidebarAdvisory"><i class="bi bi-newspaper"></i>{{ __('messages.advisory') }}</a>
            <a href="{{ route('admin.queries') }}" class="nav-link" id="sidebarQueries"><i class="bi bi-chat-dots-fill"></i>{{ __('messages.queries') }}</a>
            <hr style="border-color:rgba(255,255,255,0.15); margin:10px 16px;">
            <a href="{{ route('home') }}" class="nav-link" id="sidebarHome"><i class="bi bi-house"></i>{{ __('messages.home') }}</a>
            <a href="{{ route('logout') }}" class="nav-link text-danger" id="sidebarLogout"><i class="bi bi-box-arrow-right"></i>{{ __('messages.logout') }}</a>
        </nav>
    </div>
</div>
<div class="col-md-10 py-4 px-4">
    <h1 class="section-title mb-4">{{ $crop ? __('messages.edit') : __('messages.add_new') }} {{ __('messages.crop') }}</h1>

    @if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="POST"
                  action="{{ $crop ? route('admin.crops.update', $crop->id) : route('admin.crops.store') }}"
                  enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Name (English) *</label>
                        <input type="text" class="form-control" name="name_en" value="{{ old('name_en', $crop->name_en ?? '') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">नाम (हिन्दी) *</label>
                        <input type="text" class="form-control" name="name_hi" value="{{ old('name_hi', $crop->name_hi ?? '') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ਨਾਮ (ਪੰਜਾਬੀ) *</label>
                        <input type="text" class="form-control" name="name_pa" value="{{ old('name_pa', $crop->name_pa ?? '') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Description (English)</label>
                        <textarea class="form-control" name="description_en" rows="3">{{ old('description_en', $crop->description_en ?? '') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">विवरण (हिन्दी)</label>
                        <textarea class="form-control" name="description_hi" rows="3">{{ old('description_hi', $crop->description_hi ?? '') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ਵਿਵਰਣ (ਪੰਜਾਬੀ)</label>
                        <textarea class="form-control" name="description_pa" rows="3">{{ old('description_pa', $crop->description_pa ?? '') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('messages.image') }} (Optional)</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                        @if($crop && $crop->image)
                        <div class="mt-2"><img src="{{ asset('storage/' . $crop->image) }}" class="img-thumbnail" style="max-height:80px;"></div>
                        @endif
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-green px-4" id="saveCropBtn">
                        <i class="bi bi-save me-1"></i>{{ __('messages.save') }}
                    </button>
                    <a href="{{ route('admin.crops') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>
@endsection
