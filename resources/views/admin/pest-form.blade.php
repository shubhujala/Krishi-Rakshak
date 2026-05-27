@extends('layouts.app')
@section('title', 'Add Pest')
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
    <h1 class="section-title mb-4">{{ __('messages.add_new') }} {{ __('messages.pests') }}</h1>

    @if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ route('admin.pests.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card shadow-sm mb-3">
            <div class="card-header fw-bold text-success" style="background: var(--green-pale);">Basic Info</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('messages.crop') }} *</label>
                        <select class="form-select" name="crop_id" required>
                            <option value="">-- Select --</option>
                            @foreach($crops as $crop)
                            <option value="{{ $crop->id }}" {{ old('crop_id') == $crop->id ? 'selected' : '' }}>{{ $crop->name_en }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('messages.scientific_name') }}</label>
                        <input type="text" class="form-control" name="scientific_name" value="{{ old('scientific_name') }}" placeholder="e.g. Nilaparvata lugens">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('messages.severity') }} *</label>
                        <select class="form-select" name="severity" required>
                            <option value="high"   {{ old('severity') == 'high'   ? 'selected' : '' }}>High</option>
                            <option value="medium" {{ old('severity') == 'medium' ? 'selected' : '' }} selected>Medium</option>
                            <option value="low"    {{ old('severity') == 'low'    ? 'selected' : '' }}>Low</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Name (English) *</label>
                        <input type="text" class="form-control" name="name_en" value="{{ old('name_en') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">नाम (हिन्दी) *</label>
                        <input type="text" class="form-control" name="name_hi" value="{{ old('name_hi') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ਨਾਮ (ਪੰਜਾਬੀ) *</label>
                        <input type="text" class="form-control" name="name_pa" value="{{ old('name_pa') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Description (EN)</label>
                        <textarea class="form-control" name="description_en" rows="2">{{ old('description_en') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">विवरण (हिन्दी)</label>
                        <textarea class="form-control" name="description_hi" rows="2">{{ old('description_hi') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ਵਿਵਰਣ (ਪੰਜਾਬੀ)</label>
                        <textarea class="form-control" name="description_pa" rows="2">{{ old('description_pa') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Symptoms (EN)</label>
                        <textarea class="form-control" name="symptoms_en" rows="2">{{ old('symptoms_en') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">लक्षण (हिन्दी)</label>
                        <textarea class="form-control" name="symptoms_hi" rows="2">{{ old('symptoms_hi') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ਲੱਛਣ (ਪੰਜਾਬੀ)</label>
                        <textarea class="form-control" name="symptoms_pa" rows="2">{{ old('symptoms_pa') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('messages.image') }}</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                    </div>
                </div>
            </div>
        </div>

        {{-- Management Methods --}}
        @foreach(['chemical' => ['danger', 'droplet-fill'], 'biological' => ['success', 'bug-fill'], 'cultural' => ['primary', 'tree-fill']] as $type => $meta)
        <div class="card shadow-sm mb-3">
            <div class="card-header fw-bold text-{{ $meta[0] }}" style="background: #f8f9fa;">
                <i class="bi bi-{{ $meta[1] }} me-1"></i>{{ ucfirst($type) }} {{ __('messages.management') }}
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Recommendation (EN)</label>
                        <textarea class="form-control" name="rec_en_{{ $type }}" rows="2">{{ old("rec_en_$type") }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">सिफारिश (हिन्दी)</label>
                        <textarea class="form-control" name="rec_hi_{{ $type }}" rows="2">{{ old("rec_hi_$type") }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ਸਿਫਾਰਸ਼ (ਪੰਜਾਬੀ)</label>
                        <textarea class="form-control" name="rec_pa_{{ $type }}" rows="2">{{ old("rec_pa_$type") }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('messages.dosage') }}</label>
                        <input type="text" class="form-control" name="dosage_{{ $type }}" value="{{ old("dosage_$type") }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Precautions (EN)</label>
                        <textarea class="form-control" name="prec_en_{{ $type }}" rows="2">{{ old("prec_en_$type") }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">सावधानी (हिन्दी)</label>
                        <textarea class="form-control" name="prec_hi_{{ $type }}" rows="2">{{ old("prec_hi_$type") }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        <div class="d-flex gap-2 mt-2 mb-4">
            <button type="submit" class="btn btn-green px-4" id="savePestBtn">
                <i class="bi bi-save me-1"></i>{{ __('messages.save') }}
            </button>
            <a href="{{ route('admin.pests') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
        </div>
    </form>
</div>
</div>
</div>
@endsection
