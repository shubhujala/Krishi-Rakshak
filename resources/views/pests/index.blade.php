@extends('layouts.app')

@section('title', __('messages.pests'))

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="section-title">{{ __('messages.pests') }}</h1>
            <p class="text-muted small">Search and identify crop pests</p>
        </div>
    </div>

    {{-- Search/Filter --}}
    <div class="card mb-4 border-0 shadow-sm" style="background: var(--green-pale);">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('pests.index') }}" id="pestSearchForm">
                <div class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label for="search" class="form-label">{{ __('messages.search') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search text-success"></i></span>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="{{ request('search') }}" placeholder="Search pest name...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="severity" class="form-label">{{ __('messages.severity') }}</label>
                        <select class="form-select" id="severity" name="severity">
                            <option value="">All Severities</option>
                            <option value="high"   {{ request('severity') == 'high'   ? 'selected' : '' }}>{{ __('messages.high') }}</option>
                            <option value="medium" {{ request('severity') == 'medium' ? 'selected' : '' }}>{{ __('messages.medium') }}</option>
                            <option value="low"    {{ request('severity') == 'low'    ? 'selected' : '' }}>{{ __('messages.low') }}</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-green w-100" id="searchBtn">
                            <i class="bi bi-search me-1"></i>{{ __('messages.search') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Pests Grid --}}
    <div class="row g-4">
        @forelse($pests as $pest)
        <div class="col-md-4 col-sm-6 fade-in-up">
            <a href="{{ route('pests.show', $pest->id) }}" class="text-decoration-none">
                <div class="card h-100">
                    @if($pest->image)
                    <img src="{{ asset('storage/' . $pest->image) }}" alt="{{ $pest->name_en }}" class="card-img-top">
                    @else
                    <div class="img-placeholder">🪲</div>
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="card-title fw-bold text-dark mb-1">
                                @if(session('locale') === 'hi') {{ $pest->name_hi }}
                                @elseif(session('locale') === 'pa') {{ $pest->name_pa }}
                                @else {{ $pest->name_en }}
                                @endif
                            </h5>
                            <span class="badge badge-severity-{{ $pest->severity }}">
                                {{ __('messages.' . $pest->severity) }}
                            </span>
                        </div>
                        @if($pest->scientific_name)
                        <p class="text-muted small fst-italic mb-1">{{ $pest->scientific_name }}</p>
                        @endif
                        <p class="text-muted small mb-0">
                            <i class="bi bi-flower2 me-1 text-success"></i>
                            @if(session('locale') === 'hi') {{ $pest->crop->name_hi }}
                            @elseif(session('locale') === 'pa') {{ $pest->crop->name_pa }}
                            @else {{ $pest->crop->name_en }}
                            @endif
                        </p>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <div style="font-size:4rem;">🔍</div>
            <p>{{ __('messages.no_records') }}</p>
            <a href="{{ route('pests.index') }}" class="btn btn-outline-green btn-sm">Clear Filters</a>
        </div>
        @endforelse
    </div>
</div>
@endsection
