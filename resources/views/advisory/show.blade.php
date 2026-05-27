@extends('layouts.app')

@section('title', $post->title_en)

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success">{{ __('messages.home') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('advisory.index') }}" class="text-success">{{ __('messages.advisory') }}</a></li>
            <li class="breadcrumb-item active text-truncate" style="max-width:200px;">{{ $post->title_en }}</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" alt="" class="card-img-top" style="height:320px; object-fit:cover; border-radius:13px 13px 0 0;">
                @endif
                <div class="card-body p-4">
                    <p class="text-muted small mb-2">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ __('messages.published') }}:
                        {{ $post->published_at ? $post->published_at->format('d F, Y') : $post->created_at->format('d F, Y') }}
                    </p>

                    <h1 class="section-title mb-4">
                        @if(session('locale') === 'hi') {{ $post->title_hi }}
                        @elseif(session('locale') === 'pa') {{ $post->title_pa }}
                        @else {{ $post->title_en }}
                        @endif
                    </h1>

                    <div class="article-body" style="line-height:1.85; font-size:1rem;">
                        {!! nl2br(e(
                            session('locale') === 'hi' ? $post->content_hi :
                            (session('locale') === 'pa' ? $post->content_pa : $post->content_en)
                        )) !!}
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('advisory.index') }}" class="btn btn-outline-green">
                    <i class="bi bi-arrow-left me-1"></i>{{ __('messages.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
