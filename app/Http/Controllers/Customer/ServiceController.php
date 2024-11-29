<?php

namespace App\Http\Controllers\Customer;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ServiceController extends Controller
{
    public function __invoke()
    {
        return view('customer.services.index', [
            'services' => Service::with('media')->get(),
        ]);
    }
}