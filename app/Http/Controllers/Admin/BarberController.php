<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use App\Models\Barber;
use App\Models\Barangay;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use App\Http\Requests\Barber\BarberRequest;
use App\Services\ImageUploadService;

class BarberController extends Controller
{
    public function index()
    {
        if(request()->ajax())
        {
            return DataTables::of(Barber::all())
                   ->addIndexColumn()
                   ->addColumn('actions', function($row) {

                    $route_show = route('admin.barbers.show', $row);
                    $route_edit = route('admin.barbers.edit', $row);

                    // <a class='dropdown-item' href='$route_show'>View</a>


                    $btn = "
                        <div class='dropdown'>
                            <a class='btn btn-sm btn-icon-only text-light' href='#' role='button' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                            <i class='fas fa-ellipsis-v'></i>
                            </a>
                            <div class='dropdown-menu dropdown-menu-right dropdown-menu-arrow'>

                                <a class='dropdown-item' href='$route_edit'>Edit</a>

                                <a class='dropdown-item' href='javascript:void(0)' onclick='c_destroy($row->id,`admin.barbers.destroy`,`.barber_dt`)'>Delete</a>
                            </div>
                        </div> ";
    
                    return $btn;
    
                   })
                   ->rawColumns(['actions'])
                   ->make(true);
        }

        return view('admin.barber.index');
    }

    public function create()
    {
        return view('admin.barber.create', [
            'barangays' => Barangay::pluck('name', 'id'),
        ]);
    }

    public function store(BarberRequest $request, ImageUploadService $service)
    {
        $barber = Barber::create($request->validated());

        if($request->avatar) 
        {
            $service->handleImageUpload(model:$barber, images: $request->avatar, collection:'avatar', conversion_name:'card', action:'create');
        }

        return to_route('admin.barbers.index')->with(['success' => 'Barber Added Successfully']);
    }

    public function show(Barber $barber)
    {
        return view('admin.barber.show', [
            'barber' => $barber->load('user.avatar'),
        ]);
    }
    
    public function edit(Barber $barber)
    {
        return view('admin.barber.edit', [
            'barber' => $barber,
            'barangays' => Barangay::pluck('name', 'id'),
        ]);
    }

    public function update(BarberRequest $request, Barber $barber, ImageUploadService $service)
    {
        $barber->update($request->validated());

        if($request->avatar) 
        {
            $service->handleImageUpload(model:$barber, images: $request->avatar, collection:'avatar', conversion_name:'card', action:'update');
        }

        return to_route('admin.barbers.index')->with(['success' => 'Barber Updated Successfully']);
    }
    
    public function destroy(Barber $barber)
    {
        $barber->delete();

       return $this->res(['success' => 'Barber Deleted Successfully']);
    }
}