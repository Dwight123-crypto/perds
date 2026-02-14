@extends('layouts.customer.app')

@section('title', "Perds Barbershop | Services")

@section('content')

    <div class="container-fluid py-4">
        {{-- Page Header --}}
        <div class="page-header">
            <h2><i class="fas fa-cut mr-2"></i>Our Services</h2>
            <p>Choose a service and book your appointment today</p>
        </div>

        <div class="row">
            {{-- Service Cards --}}
            <div class="col-lg-8 col-xl-9">
                <div class="row">
                    @foreach ($services as $service)
                        <div class="col-sm-6 col-md-4 col-xl-3 mb-4">
                            <div class="card service-card shadow-sm h-100">
                                <img class="card-img-top" src="{{ $service->featured_photo }}" alt="{{ $service->name }}">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="service-name">
                                        <a href="{{ route('customer.services.bookings.create', $service) }}">
                                            {{ $service->name }}
                                        </a>
                                    </h5>
                                    <p class="service-desc">{{ $service->description }}</p>
                                    <div class="service-footer mt-auto">
                                        <span class="service-price">₱{{ number_format($service->fee) }}</span>
                                        <a href="{{ route('customer.services.bookings.create', $service) }}" class="btn btn-sm btn-primary btn-book">
                                            Book Now
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Price List Sidebar --}}
            <div class="col-lg-4 col-xl-3 d-none d-lg-block">
                <div class="card price-sidebar shadow-sm">
                    <div class="card-header text-center">
                        <div class="brand-name">Perds</div>
                        <div class="brand-tagline">
                            <i class="fas fa-cut mr-1"></i> Barber Shop <i class="fas fa-cut ml-1"></i>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @foreach ($services as $service)
                                <li class="list-group-item d-flex justify-content-between align-items-center"
                                    style="cursor: pointer"
                                    onclick="window.location.href='{{ route('customer.services.bookings.create', $service) }}'">
                                    <a href="{{ route('customer.services.bookings.create', $service) }}">{{ $service->name }}</a>
                                    <span class="badge badge-primary badge-pill">₱{{ number_format($service->fee) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
