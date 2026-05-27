@extends('layouts.app')

@section('title', __('messages.advisory'))

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="section-title">{{ __('messages.advisory') }}</h1>
        <p class="text-muted small">Latest agricultural pest advisories and news</p>
    </div>

    <div class="row g-4">
        @forelse($posts as $post)
        <div class="col-md-4 fade-in-up">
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
                        {{ Str::limit(
                            session('locale') === 'hi' ? $post->content_hi :
                            (session('locale') === 'pa' ? $post->content_pa : $post->content_en),
                            120
                        ) }}
                    </p>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                    <a href="{{ route('advisory.show', $post->id) }}" class="btn btn-green btn-sm">
                        {{ __('messages.read_more') }} <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <div style="font-size:4rem;">📭</div>
            <p>{{ __('messages.no_records') }}</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
