@extends('layouts.app')

@section('title', $crop->name_en)

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success">{{ __('messages.home') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('crops.index') }}" class="text-success">{{ __('messages.crops') }}</a></li>
            <li class="breadcrumb-item active">{{ $crop->name_en }}</li>
        </ol>
    </nav>

    {{-- Crop Header --}}
    <div class="card mb-4 border-0 shadow-sm" style="background: linear-gradient(135deg, #e8f5e9, #f1f8e9);">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-2 text-center mb-3 mb-md-0">
                    @if($crop->image)
                    <img src="{{ asset('storage/' . $crop->image) }}" alt="{{ $crop->name_en }}"
                         class="img-fluid rounded" style="max-height:120px; object-fit:cover;">
                    @else
                    <div style="font-size:5rem;">🌱</div>
                    @endif
                </div>
                <div class="col-md-10">
                    <h1 class="section-title mb-1">
                        @if(session('locale') === 'hi') {{ $crop->name_hi }}
                        @elseif(session('locale') === 'pa') {{ $crop->name_pa }}
                        @else {{ $crop->name_en }}
                        @endif
                    </h1>
                    <p class="text-muted mb-0">
                        EN: {{ $crop->name_en }} | हिन्दी: {{ $crop->name_hi }} | ਪੰਜਾਬੀ: {{ $crop->name_pa }}
                    </p>
                    @if($crop->description_en)
                    <p class="mt-2 mb-0 text-secondary">
                        @if(session('locale') === 'hi') {{ $crop->description_hi }}
                        @elseif(session('locale') === 'pa') {{ $crop->description_pa }}
                        @else {{ $crop->description_en }}
                        @endif
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Pests in this Crop --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title" style="font-size:1.3rem;">
            {{ __('messages.pests_in') }} {{ $crop->name_en }}
        </h2>
        <span class="badge bg-success">{{ $pests->count() }} {{ __('messages.pests') }}</span>
    </div>

    <div class="row g-3">
        @forelse($pests as $pest)
        <div class="col-md-4 col-sm-6">
            <a href="{{ route('pests.show', $pest->id) }}" class="text-decoration-none">
                <div class="card h-100">
                    @if($pest->image)
                    <img src="{{ asset('storage/' . $pest->image) }}" alt="{{ $pest->name_en }}" class="card-img-top">
                    @else
                    <div class="img-placeholder">🪲</div>
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h6 class="card-title fw-bold text-dark mb-0">
                                @if(session('locale') === 'hi') {{ $pest->name_hi }}
                                @elseif(session('locale') === 'pa') {{ $pest->name_pa }}
                                @else {{ $pest->name_en }}
                                @endif
                            </h6>
                            <span class="badge badge-severity-{{ $pest->severity }} ms-1">
                                {{ __(  'messages.' . $pest->severity) }}
                            </span>
                        </div>
                        @if($pest->scientific_name)
                        <p class="text-muted small fst-italic mb-0">{{ $pest->scientific_name }}</p>
                        @endif
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12 text-center py-4 text-muted">
            <div style="font-size:3rem;">🔍</div>
            <p>{{ __('messages.no_records') }}</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        <a href="{{ route('crops.index') }}" class="btn btn-outline-green">
            <i class="bi bi-arrow-left me-1"></i>{{ __('messages.back') }}
        </a>
    </div>
</div>
@endsection
