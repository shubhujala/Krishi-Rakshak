@extends('layouts.app')

@section('title', $pest->name_en)

@section('content')
<div class="container">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success">{{ __('messages.home') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pests.index') }}" class="text-success">{{ __('messages.pests') }}</a></li>
            <li class="breadcrumb-item active">{{ $pest->name_en }}</li>
        </ol>
    </nav>

    {{-- Pest Header --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3 mb-md-0">
            @if($pest->image)
            <img src="{{ asset('storage/' . $pest->image) }}" alt="{{ $pest->name_en }}"
                 class="img-fluid rounded shadow-sm" style="width:100%; height:250px; object-fit:cover;">
            @else
            <div class="img-placeholder rounded shadow-sm" style="height:250px; font-size:5rem;">🪲</div>
            @endif
        </div>
        <div class="col-md-8">
            <div class="d-flex align-items-start gap-2 mb-2">
                <h1 class="section-title mb-0">
                    @if(session('locale') === 'hi') {{ $pest->name_hi }}
                    @elseif(session('locale') === 'pa') {{ $pest->name_pa }}
                    @else {{ $pest->name_en }}
                    @endif
                </h1>
                <span class="badge badge-severity-{{ $pest->severity }} fs-6 mt-1">
                    {{ __('messages.severity') }}: {{ __('messages.' . $pest->severity) }}
                </span>
            </div>

            {{-- Multilingual Names --}}
            <div class="mb-3">
                <span class="badge bg-light text-dark border me-1">EN: {{ $pest->name_en }}</span>
                <span class="badge bg-light text-dark border me-1">हिन्दी: {{ $pest->name_hi }}</span>
                <span class="badge bg-light text-dark border">ਪੰਜਾਬੀ: {{ $pest->name_pa }}</span>
            </div>

            @if($pest->scientific_name)
            <p class="text-muted fst-italic mb-2">
                <i class="bi bi-journal-medical me-1"></i>
                <strong>{{ __('messages.scientific_name') }}:</strong> {{ $pest->scientific_name }}
            </p>
            @endif

            <p class="mb-2">
                <i class="bi bi-flower2 me-1 text-success"></i>
                <strong>{{ __('messages.crop') }}:</strong>
                <a href="{{ route('crops.show', $pest->crop->id) }}" class="text-success fw-bold">
                    @if(session('locale') === 'hi') {{ $pest->crop->name_hi }}
                    @elseif(session('locale') === 'pa') {{ $pest->crop->name_pa }}
                    @else {{ $pest->crop->name_en }}
                    @endif
                </a>
            </p>

            @if($pest->description_en)
            <div class="p-3 rounded" style="background: var(--green-pale);">
                <h6 class="fw-bold text-success mb-1">Description</h6>
                <p class="mb-0 small">
                    @if(session('locale') === 'hi') {{ $pest->description_hi ?? $pest->description_en }}
                    @elseif(session('locale') === 'pa') {{ $pest->description_pa ?? $pest->description_en }}
                    @else {{ $pest->description_en }}
                    @endif
                </p>
            </div>
            @endif
        </div>
    </div>

    {{-- Symptoms --}}
    @if($pest->symptoms_en)
    <div class="card mb-4 border-warning">
        <div class="card-header" style="background:#fff8e1; border-bottom: 2px solid #ffca28;">
            <h5 class="mb-0 fw-bold text-warning"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ __('messages.symptoms') }}</h5>
        </div>
        <div class="card-body">
            @if(session('locale') === 'hi' && $pest->symptoms_hi)
            <p class="mb-0">{{ $pest->symptoms_hi }}</p>
            @elseif(session('locale') === 'pa' && $pest->symptoms_pa)
            <p class="mb-0">{{ $pest->symptoms_pa }}</p>
            @else
            <p class="mb-0">{{ $pest->symptoms_en }}</p>
            @endif
        </div>
    </div>
    @endif

    {{-- Management Tabs --}}
    <h2 class="section-title mb-3">{{ __('messages.management_tips') }}</h2>

    <ul class="nav nav-tabs mb-0" id="managementTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="chemical-tab" data-bs-toggle="tab"
                    data-bs-target="#chemicalPanel" type="button" role="tab">
                <i class="bi bi-droplet-fill me-1 text-danger"></i>{{ __('messages.chemical') }}
                @if($chemical->count()) <span class="badge bg-danger ms-1">{{ $chemical->count() }}</span> @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="biological-tab" data-bs-toggle="tab"
                    data-bs-target="#biologicalPanel" type="button" role="tab">
                <i class="bi bi-bug-fill me-1 text-success"></i>{{ __('messages.biological') }}
                @if($biological->count()) <span class="badge bg-success ms-1">{{ $biological->count() }}</span> @endif
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="cultural-tab" data-bs-toggle="tab"
                    data-bs-target="#culturalPanel" type="button" role="tab">
                <i class="bi bi-tree-fill me-1 text-primary"></i>{{ __('messages.cultural') }}
                @if($cultural->count()) <span class="badge bg-primary ms-1">{{ $cultural->count() }}</span> @endif
            </button>
        </li>
    </ul>

    <div class="tab-content border border-top-0 rounded-bottom p-4 mb-4"
         style="background: var(--earth-card);" id="managementTabContent">

        {{-- Chemical --}}
        <div class="tab-pane fade show active" id="chemicalPanel" role="tabpanel">
            @forelse($chemical as $m)
            <div class="card mb-3 border-danger-subtle">
                <div class="card-body">
                    <h6 class="fw-bold text-danger mb-2"><i class="bi bi-droplet-fill me-1"></i>{{ __('messages.recommendation') }}</h6>
                    <p class="mb-2">
                        @if(session('locale') === 'hi') {{ $m->recommendation_hi }}
                        @elseif(session('locale') === 'pa') {{ $m->recommendation_pa }}
                        @else {{ $m->recommendation_en }}
                        @endif
                    </p>
                    @if($m->dosage)
                    <p class="small mb-1"><strong><i class="bi bi-eyedropper me-1"></i>{{ __('messages.dosage') }}:</strong> {{ $m->dosage }}</p>
                    @endif
                    @if($m->precautions_en)
                    <div class="alert alert-warning py-2 mt-2 mb-0">
                        <strong><i class="bi bi-shield-exclamation me-1"></i>{{ __('messages.precautions') }}:</strong>
                        @if(session('locale') === 'hi') {{ $m->precautions_hi }}
                        @elseif(session('locale') === 'pa') {{ $m->precautions_pa }}
                        @else {{ $m->precautions_en }}
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-3">
                <i class="bi bi-info-circle me-1"></i> No chemical management data available.
            </div>
            @endforelse
        </div>

        {{-- Biological --}}
        <div class="tab-pane fade" id="biologicalPanel" role="tabpanel">
            @forelse($biological as $m)
            <div class="card mb-3 border-success-subtle">
                <div class="card-body">
                    <h6 class="fw-bold text-success mb-2"><i class="bi bi-bug-fill me-1"></i>{{ __('messages.recommendation') }}</h6>
                    <p class="mb-2">
                        @if(session('locale') === 'hi') {{ $m->recommendation_hi }}
                        @elseif(session('locale') === 'pa') {{ $m->recommendation_pa }}
                        @else {{ $m->recommendation_en }}
                        @endif
                    </p>
                    @if($m->precautions_en)
                    <div class="alert alert-success py-2 mt-2 mb-0">
                        <strong><i class="bi bi-shield-check me-1"></i>{{ __('messages.precautions') }}:</strong>
                        @if(session('locale') === 'hi') {{ $m->precautions_hi }}
                        @elseif(session('locale') === 'pa') {{ $m->precautions_pa }}
                        @else {{ $m->precautions_en }}
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-3">
                <i class="bi bi-info-circle me-1"></i> No biological management data available.
            </div>
            @endforelse
        </div>

        {{-- Cultural --}}
        <div class="tab-pane fade" id="culturalPanel" role="tabpanel">
            @forelse($cultural as $m)
            <div class="card mb-3 border-primary-subtle">
                <div class="card-body">
                    <h6 class="fw-bold text-primary mb-2"><i class="bi bi-tree-fill me-1"></i>{{ __('messages.recommendation') }}</h6>
                    <p class="mb-2">
                        @if(session('locale') === 'hi') {{ $m->recommendation_hi }}
                        @elseif(session('locale') === 'pa') {{ $m->recommendation_pa }}
                        @else {{ $m->recommendation_en }}
                        @endif
                    </p>
                    @if($m->precautions_en)
                    <div class="alert alert-info py-2 mt-2 mb-0">
                        <strong><i class="bi bi-info-circle me-1"></i>{{ __('messages.precautions') }}:</strong>
                        @if(session('locale') === 'hi') {{ $m->precautions_hi }}
                        @elseif(session('locale') === 'pa') {{ $m->precautions_pa }}
                        @else {{ $m->precautions_en }}
                        @endif
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-3">
                <i class="bi bi-info-circle me-1"></i> No cultural management data available.
            </div>
            @endforelse
        </div>
    </div>

    <div class="d-flex gap-2 mt-2">
        <a href="{{ route('pests.index') }}" class="btn btn-outline-green">
            <i class="bi bi-arrow-left me-1"></i>{{ __('messages.back') }}
        </a>
        @auth
        <a href="{{ route('queries.create') }}" class="btn btn-green">
            <i class="bi bi-chat-question me-1"></i>{{ __('messages.ask_query') }}
        </a>
        @endauth
    </div>
</div>
@endsection
