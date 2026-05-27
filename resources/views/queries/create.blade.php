@extends('layouts.app')

@section('title', __('messages.ask_query'))

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="mb-4">
                <h1 class="section-title">{{ __('messages.ask_query') }}</h1>
                <p class="text-muted small">Describe your crop problem and our expert will respond</p>
            </div>

            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('queries.store') }}" enctype="multipart/form-data" id="queryForm">
                        @csrf
                        <div class="mb-3">
                            <label for="crop_id" class="form-label">{{ __('messages.crop') }}</label>
                            <select class="form-select" id="crop_id" name="crop_id" required>
                                <option value="">-- {{ __('messages.select_crop') }} --</option>
                                @foreach($crops as $crop)
                                <option value="{{ $crop->id }}" {{ old('crop_id') == $crop->id ? 'selected' : '' }}>
                                    {{ $crop->name_en }}
                                    @if(session('locale') === 'hi') ({{ $crop->name_hi }})
                                    @elseif(session('locale') === 'pa') ({{ $crop->name_pa }})
                                    @endif
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">{{ __('messages.description') }}</label>
                            <textarea class="form-control" id="description" name="description"
                                      rows="5" placeholder="Describe the problem you are facing with your crop..."
                                      required>{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="queryImage" class="form-label">{{ __('messages.upload_image') }}</label>
                            <input type="file" class="form-control" id="queryImage" name="image"
                                   accept="image/*">
                            <div class="form-text">Upload a photo of the affected crop (JPG, PNG, max 2MB)</div>
                        </div>

                        <button type="submit" class="btn btn-green w-100 py-2" id="submitQueryBtn">
                            <i class="bi bi-send-fill me-2"></i>{{ __('messages.submit') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
