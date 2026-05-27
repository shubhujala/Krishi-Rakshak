@extends('layouts.app')

@section('title', __('messages.crops'))

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="section-title">{{ __('messages.crops') }}</h1>
            <p class="text-muted small">Click on a crop to see its associated pests</p>
        </div>
        <span class="badge bg-success fs-6">{{ $crops->count() }} Crops</span>
    </div>

    <div class="row g-4">
        @forelse($crops as $crop)
        <div class="col-md-4 col-sm-6 fade-in-up">
            <a href="{{ route('crops.show', $crop->id) }}" class="text-decoration-none">
                <div class="card h-100">
                    @if($crop->image)
                    <img src="{{ asset('storage/' . $crop->image) }}" alt="{{ $crop->name_en }}" class="card-img-top">
                    @else
                    <div class="img-placeholder">🌱</div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title text-success fw-bold">
                            @if(session('locale') === 'hi') {{ $crop->name_hi }}
                            @elseif(session('locale') === 'pa') {{ $crop->name_pa }}
                            @else {{ $crop->name_en }}
                            @endif
                        </h5>
                        @if(session('locale') === 'hi' && $crop->description_hi)
                        <p class="card-text text-muted small">{{ Str::limit($crop->description_hi, 90) }}</p>
                        @elseif(session('locale') === 'pa' && $crop->description_pa)
                        <p class="card-text text-muted small">{{ Str::limit($crop->description_pa, 90) }}</p>
                        @elseif($crop->description_en)
                        <p class="card-text text-muted small">{{ Str::limit($crop->description_en, 90) }}</p>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent border-top-0 pb-3">
                        <span class="badge bg-success">
                            <i class="bi bi-bug-fill me-1"></i>{{ $crop->pests_count }} {{ __('messages.pests') }}
                        </span>
                        <span class="float-end text-success small fw-bold">
                            {{ __('messages.read_more') }} <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <div style="font-size:4rem;">🌾</div>
            <p>{{ __('messages.no_records') }}</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
