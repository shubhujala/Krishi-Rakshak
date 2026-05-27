@extends('layouts.app')

@section('title', __('messages.my_queries'))

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="section-title">{{ __('messages.my_queries') }}</h1>
            <p class="text-muted small">Track your submitted queries and admin replies</p>
        </div>
        <a href="{{ route('queries.create') }}" class="btn btn-green">
            <i class="bi bi-plus-circle me-1"></i>{{ __('messages.ask_query') }}
        </a>
    </div>

    @forelse($queries as $query)
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="fw-bold text-success mb-1">
                        <i class="bi bi-flower2 me-1"></i>
                        @if(session('locale') === 'hi') {{ $query->crop->name_hi }}
                        @elseif(session('locale') === 'pa') {{ $query->crop->name_pa }}
                        @else {{ $query->crop->name_en }}
                        @endif
                    </h6>
                    <p class="text-muted small mb-1">
                        <i class="bi bi-clock me-1"></i>{{ $query->created_at->format('d M, Y h:i A') }}
                    </p>
                </div>
                @if($query->status === 'answered')
                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>{{ __('messages.answered') }}</span>
                @else
                <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>{{ __('messages.pending') }}</span>
                @endif
            </div>

            <p class="mb-2 mt-2">{{ $query->description }}</p>

            @if($query->image)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $query->image) }}" alt="Query Image"
                     class="img-thumbnail" style="max-height:150px;">
            </div>
            @endif

            @if($query->admin_reply)
            <div class="alert alert-success mt-3 mb-0 py-2">
                <p class="small fw-bold mb-1"><i class="bi bi-shield-check me-1"></i>{{ __('messages.admin_reply') }}:</p>
                <p class="mb-0">{{ $query->admin_reply }}</p>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="text-center py-5 text-muted">
        <div style="font-size:4rem;">💬</div>
        <p>{{ __('messages.no_records') }}</p>
        <a href="{{ route('queries.create') }}" class="btn btn-green">
            <i class="bi bi-plus-circle me-1"></i>Submit Your First Query
        </a>
    </div>
    @endforelse
</div>
@endsection
