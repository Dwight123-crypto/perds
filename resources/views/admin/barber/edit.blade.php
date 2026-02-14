@extends('layouts.admin.app')

@section('title', 'Admin | Edit Barber')

@section('content')

    {{-- CONTAINER --}}
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h2 class="font-weight-normal text-primary">
                            <a class="text-primary float-left" href="{{ route('admin.barbers.index') }}">
                                <i class='fas fa-arrow-left'></i>
                            </a>
                            <span class="ml-3"> Edit Barber <i class="fas fa-edit ml-1"></i></span>
                        </h2>
                        <div class="row">
                            <div class="col-md-8">
                                <br>
                                @include('layouts.includes.alert')
                                <form class="row" action="{{ route('admin.barbers.update', $barber) }}" method="post"
                                    id="barber_form">
                                    @csrf @method('PUT')
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                            <label class="form-label">First Name *</label>
                                            <input type="text" class="form-control" name="first_name"
                                                value="{{ $barber->first_name }}" required>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label">Middle Name *</label>
                                            <input type="text" class="form-control" name="middle_name"
                                                value="{{ $barber->middle_name }}" required>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label">Last Name *</label>
                                            <input type="text" class="form-control" name="last_name"
                                                value="{{ $barber->last_name }}" required>
                                        </div>
                                        <div class="form-group mb-2">
                                            <label class="form-label">Sex *</label>
                                            <select class="form-control" name="sex">
                                                <option value=""></option>
                                                <option value="male" @if ($barber->sex === 'male') selected @endif>
                                                    Male</option>
                                                <option value="female" @if ($barber->sex === 'female') selected @endif>
                                                    Female</option>
                                            </select>
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label">Birth Date *</label>
                                            <input type="date" max="2008-01-01" class="form-control" name="birth_date"
                                                value="{{ formatDate($barber->birth_date, 'dateInput') }}" required>
                                        </div>

                                        <div class="form-group mb-4">
                                            <label class="form-label">Address *</label>
                                            <input type="text" class="form-control" name="address"
                                                value="{{ $barber->address }}" required>
                                        </div>


                                        <div class="form-group">
                                            <button type="button" class="btn btn-primary"
                                                onclick="promptUpdate(event, '#barber_form')">Save</button>
                                        </div>
                                    </div>
                                    <div class="col-md-6">

                                        <div class="form-g  roup mb-2">
                                            <label class="form-label">Barangay</label>
                                            <select class="form-control" name="barangay_id">
                                                <option value=""></option>
                                                @foreach ($barangays as $id => $barangay)
                                                    <option value="{{ $id }}"
                                                        @if ($barber->barangay_id == $id) selected @endif>
                                                        {{ $barangay }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>


                                        <div class="form-group mb-2">
                                            <label class="form-label">Contact *</label>
                                            <div class="input-group">
                                                <span class="input-group-text">+63</span>
                                                <input type="tel" class="form-control" name="contact"
                                                    placeholder="9659312005" maxlength="10"
                                                    pattern="[0-9]{10}"
                                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                                    value="{{ ltrim($barber->contact, '+63') }}" required>
                                            </div>
                                        </div>

                                        <div class="form-group mb-2">
                                            <label class="form-label">Bio *</label>
                                            <textarea class="form-control" name="bio" rows="5" placeholder="Add Bio here">{{ $barber->bio }}</textarea>
                                        </div>

                                        <div>
                                            <input type="file" id="avatar" name="avatar">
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
        initiateFilePond('#avatar', ["image/png", "image/jpeg", "image/jpg", "image/webp"],
            'Select or <span class="filepond--label-action"> Browse Avatar *</span>')
    </script>
@endsection
