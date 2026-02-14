@extends('layouts.main.app')

@section('title', 'Perds Barbershop | About Us')

@section('content')

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            {{-- Hero --}}
            <div class="text-center mb-5">
                <img class="img-fluid mb-4" src="{{ asset('img/main/about.svg') }}" width="350" alt="About Us">
                <div class="page-header text-center">
                    <h2>About Perds Barbershop</h2>
                    <p>Your go-to destination for exceptional grooming in Davao City</p>
                </div>
            </div>

            {{-- About Card --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <p class="text-muted" style="font-size: 1rem; line-height: 1.8;">
                        Welcome to Perds Barbershop, your go-to destination for exceptional grooming services in Davao City. At
                        Perds, we pride ourselves on providing top-notch haircuts, shaves, and grooming experiences tailored to
                        meet the unique needs of each client. Our team of skilled barbers is dedicated to delivering precision
                        and style, ensuring that you leave our shop looking and feeling your best. Whether you're in for a quick
                        trim or a complete makeover, Perds Barbershop is committed to offering unparalleled service in a relaxed
                        and welcoming environment.
                    </p>
                </div>
            </div>

            {{-- Mission & Vision --}}
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body p-4">
                            <h4 class="font-weight-bold text-primary mb-3">
                                <i class="fas fa-bullseye mr-2"></i>Our Mission
                            </h4>
                            <p class="text-muted" style="line-height: 1.7;">
                                At Perds Barbershop, our mission is to elevate the grooming experience for every client through
                                exceptional service, skilled craftsmanship, and a commitment to creating a welcoming and inclusive
                                atmosphere. We strive to be the premier barbershop in Davao City, where every visit is a step
                                towards confidence and style.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body p-4">
                            <h4 class="font-weight-bold text-primary mb-3">
                                <i class="fas fa-eye mr-2"></i>Our Vision
                            </h4>
                            <p class="text-muted" style="line-height: 1.7;">
                                Our vision is to become a cornerstone of the Davao City community, known for our dedication to
                                quality, innovation, and customer satisfaction. We aim to continuously evolve with the latest trends
                                and techniques, fostering a culture of excellence that inspires both our clients and our team.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Info --}}
            <div class="card shadow-sm">
                <div class="card-body p-4 text-center">
                    <h5 class="font-weight-bold mb-3">Contact Us</h5>
                    <p class="text-muted mb-1"><i class="fas fa-phone mr-2"></i>0922 451 3582</p>
                    <p class="text-muted mb-0"><i class="fas fa-map-marker-alt mr-2"></i>Km.7 1, San Antonio, Buhangin, Davao City, 8000 Davao del Sur</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
