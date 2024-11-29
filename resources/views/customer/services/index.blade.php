@extends('layouts.customer.app')

@section('title', "Ped's Barbershop | Services")


@section('content')

    {{-- CONTAINER --}}
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-9">
                <div class="row">
                    @foreach ($services as $service)
                        <div class="col-6 col-md-4 col-lg-3 d-flex services align-self-stretch">
                            <div class="card w-100 card-shadow-none hoverable rounded">
                                <div class="card-body d-flex and flex-column text-center text-small p-0">
                                    <img class="img-fluid d-block mx-auto w-100 h-100" src="{{ $service->featured_photo }}"
                                        width="200" alt="service">

                                </div>
                                <div class="card-footer border-0 pt-1 pb-2 text-center">
                                    <h3 class="text-primary font-weight-bold">
                                        <a href="{{ route('customer.services.bookings.create', $service) }}">{{ $service->name }}
                                            <i class="fas fa-cut ml-1"></i></a>
                                    </h3>
                                    <h4 class="font-weight-normal text-muted">
                                        <q>
                                            {{ $service->description }}
                                        </q>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-md-3 d-none d-lg-block">
                <div class="card">
                    <div class="card-header">
                        <h2 class="text-center font-weight-normal">Ped's </h2>
                        <h5 class="text-center font-weight-normal">
                            <img class="img-fluid" width="25" src="{{ asset('img/scissors-right.png') }}"
                                alt="">
                            <span class="text-danger">Barber</span> <span class="text-blue">Shop</span>
                            <img class="img-fluid" width="25" src="{{ asset('img/scissors-left.png') }}" alt="">
                        </h5>
                    </div>
                    <div class="card-body">
                        <span class="d-flex justify-content-center text-center badge bg-light text-primary">Price
                            List</span>

                        <div class="mt-2">
                            <ul class="list-group">
                                @foreach ($services as $service)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <a
                                            href="{{ route('customer.services.bookings.create', $service) }}">{{ $service->name }}</a>
                                        <span class="badge badge-primary badge-pill">₱{{ $service->fee }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End CONTAINER --}}

@endsection
