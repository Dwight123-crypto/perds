@extends('layouts.admin.app')

@section('title', 'Admin | Edit Service')

@section('content')

    {{-- CONTAINER --}}
    <div class="container-fluid py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.services.index') }}">
                        All Services
                    </a>
                </li>
                <li class="breadcrumb-item " aria-current="page">
                    {{ $service->name }}
                </li>
                <li class="breadcrumb-item " aria-current="page">
                    Edit
                </li>
            </ol>
        </nav>
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <br>
                                @include('layouts.includes.alert')
                                <form class="row" action="{{ route('admin.services.update', $service) }}" method="post"
                                    enctype="multipart/form-data" id="service_form">
                                    @csrf @method('PUT')
                                    <div class="col-md-10">

                                        <div class="form-group mb-3">
                                            <label class="form-label">Service *</label>
                                            <input type="text" class="form-control" name="name"
                                                value="{{ $service->name }}" required>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="form-label">Description *</label>
                                            <textarea class="form-control" name="description" rows="5" placeholder="Add description about the service">{{ $service->description }}</textarea>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="form-label">Fee *</label>
                                            <input type="text" class="form-control" name="fee"
                                                value="{{ $service->fee }}">
                                        </div>

                                        <div class="form-group mb-3">
                                            <input type="file" class="featured_photo" name="image">
                                        </div>


                                        <div class="form-group">
                                            <button type="button" class="btn btn-primary"
                                                onclick="promptUpdate(event,'#service_form')">
                                                Save
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-4">
                                <img class="img-fluid" src="{{ asset('img/crud/default.svg') }}" alt="manage">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- End CONTAINER --}}

@endsection

@section('script')
    <script>
        initiateFilePond('.featured_photo', ["image/png", "image/jpeg", "image/jpg", "image/webp"],
            'Drag & Drop or <span class="filepond--label-action"> Browse Featured Photo </span>')
    </script>
@endsection
