@extends('layouts.admin.app')

@section('title', 'Admin | Manage Schedules')

@section('content')

    {{-- CONTAINER --}}
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <a class="float-right btn btn-sm btn-primary me-3" href="{{ route('admin.schedules.create') }}">Create
                            Schedule +</a><br><br>
                        <div class="table-responsive">
                            <table class="table table-flush table-hover schedule_dt">
                                <caption>Perds Barbershop Schedules <i class="far fa-calendar-alt ml-1"></i></caption>
                                <thead class="thead-light">
                                    <tr>
                                        <th>Date Time Start</th>
                                        <th>Date Time End</th>
                                        <th>Day Type</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Display Schedules --}}
                                </tbody>
                            </table>
                            <br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End CONTAINER --}}

@endsection
