@extends('layouts.app')

@section('title', 'Our Services')
@section('nav-services', 'active')

@section('content')
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-dark">Our Packages</h1>
            <p class="lead text-muted">Choose the perfect photobooth package for your special moment</p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($packages as $package)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 @if($package['highlight']) border-warning shadow border-2 @else border-0 shadow-sm @endif">
                        <div class="card-header {{ $package['header_class'] }} text-center py-3 @if($package['highlight']) position-relative @endif">
                            @if($package['badge'])
                                <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-dark text-warning border border-warning px-3 py-2 shadow-sm">{{ $package['badge'] }}</span>
                            @endif
                            <h4 class="my-0 @if($package['highlight']) fw-bold mt-2 @else fw-normal @endif">{{ $package['name'] }}</h4>
                        </div>
                        <div class="card-body bg-white text-center d-flex flex-column">
                            <h1 class="card-title pricing-card-title h3">{{ $package['price'] }}<small class="text-muted fw-light">{{ $package['duration'] }}</small></h1>
                            <ul class="list-unstyled mt-3 mb-4 text-start">
                                @foreach($package['features'] as $feature)
                                    @if($loop->last)
                                        <li class="py-2 {{ $package['feature_class'] }}">✔️ {{ $feature }}</li>
                                    @else
                                        <li class="py-2 border-bottom {{ $package['feature_class'] }}">✔️ {{ $feature }}</li>
                                    @endif
                                @endforeach
                            </ul>
                            <button type="button" class="w-100 btn btn-lg {{ $package['btn_class'] }} mt-auto">{{ $package['btn_text'] }}</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
