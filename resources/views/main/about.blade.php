@extends('layouts.main.app')

@section('content')

@section('title', 'Peds Barbershop | About Us')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/svg-with-js.min.css"
    integrity="sha512-W3ZfgmZ5g1rCPFiCbOb+tn7g7sQWOQCB1AkDqrBG1Yp3iDjY9KYFh/k1AWxrt85LX5BRazEAuv+5DV2YZwghag=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

<div class="container mt-5"><br><br>
    <div class="row">
        <div class="col-md-12">
            <img class="img-fluid d-block mx-auto" src="{{ asset('img/main/about.svg') }}" width="400" alt="">
            <h2 class="font-weight-normal">
                <span class="text-primary font-weight-bold">Perds Barbershop</span> -
                Welcome to Perds Barbershop, your go-to destination for exceptional grooming services in Davao City. At
                Perds, we pride ourselves on providing top-notch haircuts, shaves, and grooming experiences tailored to
                meet the unique needs of each client. Our team of skilled barbers is dedicated to delivering precision
                and style, ensuring that you leave our shop looking and feeling your best. Whether you're in for a quick
                trim or a complete makeover, Perds Barbershop is committed to offering unparalleled service in a relaxed
                and welcoming environment.
            </h2>
            <h3 class="font-weight-normal">
                Contact Us - 0922 451 3582
                Located at, Km.7 1, San Antonio, Buhangin, Davao City, 8000 Davao del Sur
            </h3>

            <h2 class="font-weight-normal">
                <span class="text-primary font-weight-bold">Mission</span> - At Perds Barbershop, our mission is to
                elevate the grooming experience for every client through exceptional service, skilled craftsmanship, and
                a commitment to creating a welcoming and inclusive atmosphere. We strive to be the premier barbershop in
                Davao City, where every visit is a step towards confidence and style.
            </h2>
            <h2 class="font-weight-normal">
                <span class="text-primary font-weight-bold">Vision</span> - Our vision is to become a cornerstone of the
                Davao City community, known for our dedication to quality, innovation, and customer satisfaction. We aim
                to continuously evolve with the latest trends and techniques, fostering a culture of excellence that
                inspires both our clients and our team.
            </h2>

        </div>
    </div>
</div>



<style type="text/css">
    body {
        margin-top: 20px;
    }

    .py-5 {
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
    }

    .pt-5 {
        padding-top: 3rem !important;
    }

    .my-5 {
        margin-top: 3rem !important;
        margin-bottom: 3rem !important;
    }

    .border-0 {
        border: 0 !important;
    }

    .position-relative {
        position: relative !important;
    }

    .shadow-lg {
        box-shadow: 0 1rem 3rem rgb(0 0 0 / 18%) !important;
    }

    .card {
        position: relative;
        display: -webkit-flex;
        display: flex;
        -webkit-flex-direction: column;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border: 1px solid rgba(0, 0, 0, 0.125);
        border-radius: .25rem;
    }

    .member-profile {
        top: -50px;
        left: 0;
    }

    .text-center {
        text-align: center !important;
    }

    .w-100 {
        width: 100% !important;
    }

    .position-absolute {
        position: absolute !important;
    }

    .member-profile img {
        width: 100px;
        height: 100px;
    }

    .rounded-circle {
        border-radius: 50% !important;
    }

    .mx-auto {
        margin-right: auto !important;
        margin-left: auto !important;
    }

    .shadow-sm {
        box-shadow: 0 0.125rem 0.25rem rgb(0 0 0 / 8%) !important;
    }

    .team-pics {
        border: 2px solid #3490dc !important;
    }
</style>

<script type="text/javascript"></script>

@endsection
