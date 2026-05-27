@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- ══════════════════════════════════ HERO ══════════════════════════════════ --}}
<section class="hero-section">
    <div class="container position-relative" style="z-index:1;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <p class="text-white-50 text-uppercase fw-bold small mb-2 letter-spacing-1">
                    <i class="bi bi-leaf-fill me-1"></i> Agricultural Pest Advisory
                </p>
                <h1>{{ __('messages.welcome') }}</h1>
                <p class="lead mt-3 mb-4" style="color: rgba(255,255,255,0.85);">
                    {{ __('messages.welcome_sub') }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('crops.index') }}" class="btn btn-light btn-lg fw-bold">
                        <i class="bi bi-flower2 me-2"></i>{{ __('messages.browse_crops') }}
                    </a>
                    <a href="{{ route('pests.index') }}" class="btn btn-outline-light btn-lg fw-bold">
                        <i class="bi bi-bug-fill me-2"></i>{{ __('messages.view_pests') }}
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <div style="font-size: 9rem; opacity: 0.85; animation: fadeInUp 0.8s ease;">🌾</div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="row g-3 mt-5">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $totalCrops }}</div>
                    <div class="small text-white-75">{{ __('messages.total_crops') }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $totalPests }}</div>
                    <div class="small text-white-75">{{ __('messages.total_pests') }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number">3</div>
                    <div class="small text-white-75">Languages</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="small text-white-75">Advisory</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════ CROPS PREVIEW ══════════════════════════ --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title">{{ __('messages.crops') }}</h2>
                <p class="text-muted small">Browse crops to identify associated pests</p>
            </div>
            <a href="{{ route('crops.index') }}" class="btn btn-outline-green">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($crops as $crop)
            <div class="col-md-4 col-6">
                <a href="{{ route('crops.show', $crop->id) }}" class="text-decoration-none">
                    <div class="card h-100">
                        @if($crop->image)
                        <img src="{{ asset('storage/' . $crop->image) }}" alt="{{ $crop->name_en }}" class="card-img-top">
                        @else
                        <div class="img-placeholder">🌱</div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title text-success fw-bold mb-1">
                                @if(session('locale') === 'hi') {{ $crop->name_hi }}
                                @elseif(session('locale') === 'pa') {{ $crop->name_pa }}
                                @else {{ $crop->name_en }}
                                @endif
                            </h5>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-bug-fill me-1"></i>
                                {{ $crop->pests_count }} {{ __('messages.pests') }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-4">{{ __('messages.no_records') }}</div>
            @endforelse
        </div>
    </div>
</section>

{{-- ══════════════════════════════════ ADVISORY PREVIEW ══════════════════════ --}}
@if($latestPosts->count() > 0)
<section class="py-5" style="background: var(--green-pale);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title">{{ __('messages.latest_advisory') }}</h2>
                <p class="text-muted small">Stay updated with latest pest advisories</p>
            </div>
            <a href="{{ route('advisory.index') }}" class="btn btn-outline-green">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($latestPosts as $post)
            <div class="col-md-4">
                <div class="card h-100">
                    @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="" class="card-img-top">
                    @else
                    <div class="img-placeholder">📰</div>
                    @endif
                    <div class="card-body">
                        <p class="text-muted small mb-1">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $post->published_at ? $post->published_at->format('d M, Y') : $post->created_at->format('d M, Y') }}
                        </p>
                        <h5 class="card-title fw-bold text-success">
                            @if(session('locale') === 'hi') {{ $post->title_hi }}
                            @elseif(session('locale') === 'pa') {{ $post->title_pa }}
                            @else {{ $post->title_en }}
                            @endif
                        </h5>
                        <p class="card-text text-muted small">
                            {{ Str::limit(session('locale') === 'hi' ? $post->content_hi : (session('locale') === 'pa' ? $post->content_pa : $post->content_en), 100) }}
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <a href="{{ route('advisory.show', $post->id) }}" class="btn btn-green btn-sm">
                            {{ __('messages.read_more') }} <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══════════════════════════════════ CTA ══════════════════════════════════ --}}
@guest
<section class="py-5 text-center">
    <div class="container">
        <div class="card p-5" style="background: linear-gradient(135deg, #e8f5e9, #f1f8e9); border: 2px solid #a5d6a7;">
            <h2 class="fw-bold text-success mb-3">🌿 Have a Query About Your Crop?</h2>
            <p class="text-muted mb-4">Register as a farmer and ask our agricultural experts directly!</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('register') }}" class="btn btn-green btn-lg">
                    <i class="bi bi-person-plus-fill me-2"></i>{{ __('messages.register') }}
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-green btn-lg">
                    {{ __('messages.login') }}
                </a>
            </div>
        </div>
    </div>
</section>
@endguest

@endsection
